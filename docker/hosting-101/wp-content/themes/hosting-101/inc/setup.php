<?php
/**
 * Theme Setup, Cache-Friendly Asset Enqueues, Security Headers & Clean Head
 *
 * @package Hosting101
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

add_action('after_setup_theme', static function (): void {
    load_theme_textdomain('hosting-101', H101_DIR . '/languages');

    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('responsive-embeds');
    add_theme_support('align-wide');
    add_theme_support('editor-styles');
    add_theme_support('html5', [
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ]);

    register_nav_menus([
        'primary'         => __('Primary Header Menu', 'hosting-101'),
        'footer_hosting'  => __('Footer — Hosting', 'hosting-101'),
        'footer_guides'   => __('Footer — 101 Guides', 'hosting-101'),
        'footer_company'  => __('Footer — Company & Lab', 'hosting-101'),
    ]);

    add_image_size('h101-card', 720, 440, true);
    add_image_size('h101-hero', 1200, 700, true);
});

/**
 * Compute deterministic content hash for CloudFront + S3 long-TTL asset caching.
 */
function h101_asset_ver(string $relative_path): string
{
    $file = H101_DIR . $relative_path;
    if (file_exists($file)) {
        return H101_VERSION . '.' . substr(md5_file($file) ?: '0', 0, 8);
    }
    return H101_VERSION;
}

/**
 * Resolve static theme asset URL (supports dedicated CloudFront/S3 CDN URL or same-domain CloudFront S3 path behavior).
 */
function h101_asset_url(string $relative_path): string
{
    $rel = '/' . ltrim($relative_path, '/');
    if (defined('H101_STATIC_CDN_URL') && H101_STATIC_CDN_URL !== '') {
        return H101_STATIC_CDN_URL . '/wp-content/themes/hosting-101' . $rel;
    }
    return H101_URI . $rel;
}

add_action('wp_enqueue_scripts', static function (): void {
    // Strip unnecessary frontend jQuery & emoji overhead for Core Web Vitals
    if (!is_admin() && !is_customize_preview()) {
        wp_deregister_script('jquery');
        wp_deregister_script('wp-embed');
    }

    // Refined Typography: Plus Jakarta Sans (Display) + Inter (UI) + JetBrains Mono (Specs/TTFB)
    wp_enqueue_style(
        'h101-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap',
        [],
        null
    );

    // Modular CSS Layers with deterministic hashes
    $styles = [
        'h101-tokens'     => '/assets/css/tokens.css',
        'h101-base'       => '/assets/css/base.css',
        'h101-layout'     => '/assets/css/layout.css',
        'h101-components' => '/assets/css/components.css',
        'h101-animations' => '/assets/css/animations.css',
    ];

    $prev = ['h101-fonts'];
    foreach ($styles as $handle => $rel) {
        wp_enqueue_style($handle, h101_asset_url($rel), $prev, h101_asset_ver($rel));
        $prev = [$handle];
    }

    // Modular Vanilla ES6+ JavaScript (deferred, zero jQuery)
    $scripts = [
        'h101-main'        => '/assets/js/main.js',
        'h101-interactive' => '/assets/js/interactive-hub.js',
    ];

    if (h101_is_holiday_enabled()) {
        $scripts['h101-holiday'] = '/assets/js/holiday-canvas.js';
    }

    if (is_single()) {
        $scripts['h101-article'] = '/assets/js/article-tools.js';
    }

    foreach ($scripts as $handle => $rel) {
        wp_enqueue_script(
            $handle,
            h101_asset_url($rel),
            [],
            h101_asset_ver($rel),
            [
                'in_footer' => true,
                'strategy'  => 'defer',
            ]
        );
    }

    // Pass runtime config & nonces safely to Vanilla JS
    wp_localize_script('h101-main', 'H101_CONFIG', [
        'restUrl'        => esc_url_raw(rest_url('hosting101/v1/')),
        'nonce'          => wp_create_nonce('wp_rest'),
        'formNonce'      => wp_create_nonce('h101_form_action'),
        'holidayEnabled' => h101_is_holiday_enabled(),
        'holidayEndIso'  => h101_get_holiday_end_iso(),
        'currency'       => h101_get_default_currency(),
        'homeUrl'        => esc_url_raw(home_url('/')),
        'compareUrl'     => esc_url_raw(h101_page_url('compare')),
        'benchmarksUrl'  => esc_url_raw(h101_page_url('benchmarks')),
        'dealsUrl'       => esc_url_raw(h101_page_url('deals')),
        'guidesUrl'      => esc_url_raw(h101_guides_url()),
    ]);
});

// Add preconnect hints for Google Fonts and optional dedicated Static CDN origin
add_filter('wp_resource_hints', static function (array $urls, string $relation_type): array {
    if ($relation_type === 'preconnect') {
        $urls[] = ['href' => 'https://fonts.googleapis.com', 'crossorigin' => false];
        $urls[] = ['href' => 'https://fonts.gstatic.com', 'crossorigin' => true];
        if (defined('H101_STATIC_CDN_URL') && H101_STATIC_CDN_URL !== '') {
            $urls[] = ['href' => H101_STATIC_CDN_URL, 'crossorigin' => true];
        }
    }
    return $urls;
}, 10, 2);

// Clean unnecessary WordPress head tags (emojis, generator version, wlwmanifest)
add_action('init', static function (): void {
    remove_action('wp_head', 'wp_generator');
    remove_action('wp_head', 'wlwmanifest_link');
    remove_action('wp_head', 'rsd_link');
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_action('admin_print_scripts', 'print_emoji_detection_script');
    remove_action('admin_print_styles', 'print_emoji_styles');
});

// CloudFront-friendly security & cache headers on dynamic HTML responses
add_action('send_headers', static function (): void {
    if (is_admin()) {
        return;
    }
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: geolocation=(), microphone=(), camera=()');

    // Allow CloudFront edge caching for anonymous GET requests on public pages
    if (!is_user_logged_in() && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') {
        header('Cache-Control: public, max-age=60, s-maxage=300, stale-while-revalidate=600');
    } else {
        header('Cache-Control: private, no-store, no-cache, must-revalidate');
    }
});

// Add holiday class to body when enabled
add_filter('body_class', static function (array $classes): array {
    $classes[] = 'h101-theme';
    if (h101_is_holiday_enabled()) {
        $classes[] = 'h101-holiday-2027';
    }
    return $classes;
});
