<?php
/**
 * Custom REST API Endpoints:
 * 1. /wp-json/hosting101/v1/health  — Lightweight ALB liveness (0 DB queries) & optional ?deep=1 readiness
 * 2. /wp-json/hosting101/v1/search  — Instant Command Palette (⌘K) search across Providers & Guides
 * 3. /wp-json/hosting101/v1/subscribe — Nonce-protected Newsletter signup
 * 4. /wp-json/hosting101/v1/contact   — Nonce-protected Contact form submission
 *
 * @package Hosting101
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

add_action('rest_api_init', static function (): void {
    // 1. ALB / CloudFront Target Group Health Endpoint
    register_rest_route('hosting101/v1', '/health', [
        'methods'             => WP_REST_Server::READABLE,
        'permission_callback' => '__return_true',
        'callback'            => static function (WP_REST_Request $request): WP_REST_Response {
            $deep = $request->get_param('deep') === '1';

            $payload = [
                'status'    => 'ok',
                'service'   => 'hosting-101',
                'php'       => PHP_VERSION,
                'theme'     => H101_VERSION,
                'holiday'   => h101_is_holiday_enabled(),
                'timestamp' => gmdate('c'),
            ];

            // Default liveness check executes ZERO database queries for sub-5ms ALB health checks.
            if ($deep) {
                global $wpdb, $wp_object_cache;
                $db_ok = (int) $wpdb->get_var('SELECT 1') === 1;
                $cache_status = (is_object($wp_object_cache) && method_exists($wp_object_cache, 'get_status'))
                    ? $wp_object_cache->get_status()
                    : ['backend' => 'default', 'connected' => false];

                $payload['checks'] = [
                    'mariadb'   => $db_ok ? 'up' : 'down',
                    'memcached' => !empty($cache_status['connected']) ? 'up' : 'fallback_local',
                ];
                if (!$db_ok) {
                    $payload['status'] = 'degraded';
                    $resp = new WP_REST_Response($payload, 503);
                    $resp->header('Cache-Control', 'no-store, no-cache');
                    return $resp;
                }
            }

            $response = new WP_REST_Response($payload, 200);
            $response->header('Cache-Control', 'no-store, no-cache, must-revalidate');
            return $response;
        },
    ]);

    // 2. Command Palette Live Search
    register_rest_route('hosting101/v1', '/search', [
        'methods'             => WP_REST_Server::READABLE,
        'permission_callback' => '__return_true',
        'args'                => [
            'q' => [
                'type'              => 'string',
                'required'          => false,
                'sanitize_callback' => 'sanitize_text_field',
            ],
        ],
        'callback'            => static function (WP_REST_Request $request): WP_REST_Response {
            $q = trim((string) $request->get_param('q'));
            $results = [];

            // Match hosting providers
            foreach (h101_get_providers() as $p) {
                if ($q === '' || stripos($p['name'] . ' ' . $p['stack'] . ' ' . $p['plan_name'], $q) !== false) {
                    $results[] = [
                        'type'  => 'Provider',
                        'title' => $p['name'] . ' — ' . $p['plan_name'],
                        'meta'  => sprintf('$%.2f/mo · %d ms TTFB · %.1f/5', $p['price_annual'], $p['ttfb_ms'], $p['rating']),
                        'url'   => $p['permalink'],
                    ];
                }
                if (count($results) >= 4) {
                    break;
                }
            }

            // Match editorial 101 guides
            $guide_query = new WP_Query([
                'post_type'      => 'post',
                'post_status'    => 'publish',
                's'              => $q,
                'posts_per_page' => 5,
                'no_found_rows'  => true,
            ]);

            foreach ($guide_query->posts as $post) {
                $results[] = [
                    'type'  => '101 Guide',
                    'title' => $post->post_title,
                    'meta'  => h101_reading_time($post->post_content) . ' min read',
                    'url'   => get_permalink($post->ID),
                ];
            }

            return new WP_REST_Response(['results' => $results], 200);
        },
    ]);

    // 3. Newsletter Subscribe Endpoint (Nonce-Protected)
    register_rest_route('hosting101/v1', '/subscribe', [
        'methods'             => WP_REST_Server::CREATABLE,
        'permission_callback' => '__return_true',
        'callback'            => static function (WP_REST_Request $request): WP_REST_Response {
            $nonce = (string) $request->get_param('nonce');
            if (!wp_verify_nonce($nonce, 'h101_form_action')) {
                return new WP_REST_Response(['message' => __('Security token expired. Please refresh and try again.', 'hosting-101')], 403);
            }

            $email = sanitize_email((string) $request->get_param('email'));
            if (!is_email($email)) {
                return new WP_REST_Response(['message' => __('Please enter a valid email address.', 'hosting-101')], 400);
            }

            // Persist subscriber cleanly in WordPress options (stateless-safe in MariaDB, zero local files)
            $list = get_option('h101_newsletter_subscribers', []);
            if (!is_array($list)) {
                $list = [];
            }
            if (!in_array($email, $list, true)) {
                $list[] = $email;
                update_option('h101_newsletter_subscribers', array_slice($list, -5000), false);
            }

            return new WP_REST_Response([
                'ok'      => true,
                'message' => __('You are subscribed to monthly Hosting 101 benchmark briefings.', 'hosting-101'),
            ], 200);
        },
    ]);

    // 4. Contact Form Endpoint (Nonce-Protected)
    register_rest_route('hosting101/v1', '/contact', [
        'methods'             => WP_REST_Server::CREATABLE,
        'permission_callback' => '__return_true',
        'callback'            => static function (WP_REST_Request $request): WP_REST_Response {
            $nonce = (string) $request->get_param('nonce');
            if (!wp_verify_nonce($nonce, 'h101_form_action')) {
                return new WP_REST_Response(['message' => __('Security check failed. Please reload the page.', 'hosting-101')], 403);
            }

            // Honeypot check
            if (trim((string) $request->get_param('company_website')) !== '') {
                return new WP_REST_Response(['ok' => true, 'message' => __('Thank you. Your inquiry has been received.', 'hosting-101')], 200);
            }

            $name    = sanitize_text_field((string) $request->get_param('name'));
            $email   = sanitize_email((string) $request->get_param('email'));
            $topic   = sanitize_text_field((string) $request->get_param('topic'));
            $message = sanitize_textarea_field((string) $request->get_param('message'));

            if (strlen($name) < 2 || !is_email($email) || strlen($message) < 10) {
                return new WP_REST_Response([
                    'message' => __('Please provide your name, a valid email address, and a message of at least 10 characters.', 'hosting-101'),
                ], 400);
            }

            $admin_email = get_option('admin_email');
            if (is_email($admin_email)) {
                wp_mail(
                    $admin_email,
                    sprintf('[Hosting 101 Contact] %s — %s', $topic ?: 'General', $name),
                    sprintf("From: %s <%s>\nTopic: %s\n\n%s", $name, $email, $topic, $message),
                    ['Reply-To: ' . $name . ' <' . $email . '>']
                );
            }

            return new WP_REST_Response([
                'ok'      => true,
                'message' => __('Message received. Our editorial engineering team replies within 1 business day.', 'hosting-101'),
            ], 200);
        },
    ]);
});
