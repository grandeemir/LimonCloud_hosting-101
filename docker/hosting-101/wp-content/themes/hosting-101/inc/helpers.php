<?php
/**
 * Theme Helpers, Cached Queries, SVG Icons, Reading Time & TOC Utilities
 *
 * @package Hosting101
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

function h101_is_holiday_enabled(): bool
{
    return (bool) get_theme_mod('h101_enable_holiday_2027', true);
}

function h101_get_holiday_end_iso(): string
{
    return (string) get_theme_mod('h101_holiday_end_iso', '2027-01-01T23:59:59Z');
}

function h101_get_holiday_bar_text(): string
{
    return (string) get_theme_mod(
        'h101_holiday_bar_text',
        'New Year 2027 — Verified Hosting Savings up to 78% + Free Migrations'
    );
}

function h101_get_default_currency(): string
{
    return (string) get_theme_mod('h101_default_currency', 'USD');
}

function h101_page_url(string $slug): string
{
    $page = get_page_by_path($slug);
    if ($page instanceof WP_Post) {
        return (string) get_permalink($page->ID);
    }
    return home_url('/' . ltrim($slug, '/') . '/');
}

function h101_guides_url(): string
{
    $posts_page_id = (int) get_option('page_for_posts');
    if ($posts_page_id > 0) {
        return (string) get_permalink($posts_page_id);
    }
    return h101_page_url('guides');
}

/**
 * Fetch all published Hosting Providers (Object-cached with safe permalink fallback).
 *
 * @return array<int, array<string, mixed>>
 */
function h101_get_providers(): array
{
    $cached = wp_cache_get('h101_providers_all_v2', 'hosting101');
    if (is_array($cached) && !empty($cached)) {
        return $cached;
    }

    $posts = get_posts([
        'post_type'      => 'hosting_provider',
        'post_status'    => 'publish',
        'posts_per_page' => 24,
        'orderby'        => 'menu_order',
        'order'          => 'ASC',
    ]);

    if (empty($posts)) {
        $fallback = h101_default_providers_seed_data();
        foreach ($fallback as &$item) {
            $item['permalink'] = h101_page_url('compare');
        }
        unset($item);
        return $fallback;
    }

    $providers = [];
    foreach ($posts as $post) {
        $terms = wp_get_post_terms($post->ID, 'hosting_category', ['fields' => 'slugs']);
        $cats  = is_array($terms) ? $terms : ['shared'];

        $features_raw = (string) get_post_meta($post->ID, '_h101_features_list', true);
        $pros_raw     = (string) get_post_meta($post->ID, '_h101_pros_list', true);
        $cons_raw     = (string) get_post_meta($post->ID, '_h101_cons_list', true);

        $providers[] = [
            'id'               => $post->ID,
            'slug'             => $post->post_name,
            'name'             => $post->post_title,
            'permalink'        => get_permalink($post->ID),
            'excerpt'          => $post->post_excerpt ?: wp_trim_words(wp_strip_all_tags($post->post_content), 20),
            'categories'       => $cats,
            'primary_category' => $cats[0] ?? 'shared',
            'plan_name'        => (string) (get_post_meta($post->ID, '_h101_plan_name', true) ?: 'Business Cloud'),
            'price_monthly'    => (float) (get_post_meta($post->ID, '_h101_price_monthly', true) ?: 9.99),
            'price_annual'     => (float) (get_post_meta($post->ID, '_h101_price_annual', true) ?: 2.99),
            'renewal_price'    => (float) (get_post_meta($post->ID, '_h101_renewal_price', true) ?: 7.99),
            'rating'           => (float) (get_post_meta($post->ID, '_h101_rating', true) ?: 4.7),
            'ttfb_ms'          => (int) (get_post_meta($post->ID, '_h101_ttfb_ms', true) ?: 140),
            'lcp_s'            => (float) (get_post_meta($post->ID, '_h101_lcp_s', true) ?: 0.85),
            'uptime'           => (float) (get_post_meta($post->ID, '_h101_uptime', true) ?: 99.98),
            'concurrent_users' => (int) (get_post_meta($post->ID, '_h101_concurrent_users', true) ?: 1000),
            'storage'          => (string) (get_post_meta($post->ID, '_h101_storage', true) ?: '100 GB NVMe'),
            'stack'            => (string) (get_post_meta($post->ID, '_h101_stack', true) ?: 'Global Edge Network'),
            'free_cdn'         => get_post_meta($post->ID, '_h101_free_cdn', true) === '1',
            'daily_backups'    => get_post_meta($post->ID, '_h101_daily_backups', true) === '1',
            'editors_choice'   => get_post_meta($post->ID, '_h101_editors_choice', true) === '1',
            'deal_badge'       => (string) get_post_meta($post->ID, '_h101_deal_badge', true),
            'promo_code'       => (string) get_post_meta($post->ID, '_h101_promo_code', true),
            'pro_chip'         => (string) (get_post_meta($post->ID, '_h101_pro_chip', true) ?: 'Best Overall Value'),
            'affiliate_url'    => (string) (get_post_meta($post->ID, '_h101_affiliate_url', true) ?: get_permalink($post->ID)),
            'features'         => array_values(array_filter(array_map('trim', explode("\n", $features_raw)))),
            'pros'             => array_values(array_filter(array_map('trim', explode("\n", $pros_raw)))),
            'cons'             => array_values(array_filter(array_map('trim', explode("\n", $cons_raw)))),
        ];
    }

    wp_cache_set('h101_providers_all_v2', $providers, 'hosting101', 600);
    return $providers;
}

/**
 * Fetch Benchmark Runs (cached, uses $wpdb->prepare).
 *
 * @return array<int, array<string, mixed>>
 */
function h101_get_benchmarks(): array
{
    $cached = wp_cache_get('h101_benchmarks_all_v2', 'hosting101');
    if (is_array($cached) && !empty($cached)) {
        return $cached;
    }

    global $wpdb;
    $ids = $wpdb->get_col(
        $wpdb->prepare(
            "SELECT ID FROM {$wpdb->posts} WHERE post_type = %s AND post_status = %s ORDER BY menu_order ASC, ID ASC LIMIT %d",
            'benchmark_run',
            'publish',
            12
        )
    );

    if (empty($ids)) {
        return h101_default_benchmarks_seed_data();
    }

    $runs = [];
    foreach ($ids as $id) {
        $pid = (int) $id;
        $runs[] = [
            'id'       => $pid,
            'provider' => (string) (get_post_meta($pid, '_h101_bm_provider', true) ?: get_the_title($pid)),
            'us_ttfb'  => (int) (get_post_meta($pid, '_h101_bm_us_ttfb', true) ?: 110),
            'eu_ttfb'  => (int) (get_post_meta($pid, '_h101_bm_eu_ttfb', true) ?: 105),
            'ap_ttfb'  => (int) (get_post_meta($pid, '_h101_bm_ap_ttfb', true) ?: 145),
            'us_lcp'   => (float) (get_post_meta($pid, '_h101_bm_us_lcp', true) ?: 0.78),
            'eu_lcp'   => (float) (get_post_meta($pid, '_h101_bm_eu_lcp', true) ?: 0.75),
            'ap_lcp'   => (float) (get_post_meta($pid, '_h101_bm_ap_lcp', true) ?: 0.92),
            'uptime'   => (float) (get_post_meta($pid, '_h101_bm_uptime', true) ?: 99.98),
            'users'    => (int) (get_post_meta($pid, '_h101_bm_users', true) ?: 1400),
            'php_ops'  => (int) (get_post_meta($pid, '_h101_bm_php_ops', true) ?: 4200),
        ];
    }

    wp_cache_set('h101_benchmarks_all_v2', $runs, 'hosting101', 600);
    return $runs;
}

/**
 * Clean, human-friendly FAQ items (shared with FAQPage JSON-LD schema).
 *
 * @return array<int, array<string, string>>
 */
function h101_get_faqs(): array
{
    return [
        [
            'category' => 'methodology',
            'question' => 'How does Hosting 101 test web hosting speed independently?',
            'answer'   => 'We purchase every hosting plan anonymously using standard customer accounts and deploy an identical test website on each host. Automated global monitors across North America, Europe, and Asia measure response speed, page load times, and uptime every 15 minutes year-round.',
        ],
        [
            'category' => 'pricing',
            'question' => 'Why are annual hosting plans cheaper, and what happens at renewal?',
            'answer'   => 'Most providers discount your first 12 to 48 months by up to 78%. To keep billing completely transparent, every card and comparison row on Hosting 101 shows both the introductory rate and the exact renewal rate upfront.',
        ],
        [
            'category' => 'architecture',
            'question' => 'Should I choose Shared, Managed WordPress, or Cloud Hosting?',
            'answer'   => 'Modern shared hosting comfortably handles blogs, portfolios, and business sites up to 50,000 monthly visits. Choose Managed WordPress for hands-off care and high-conversion online stores, or Cloud/VPS when your traffic demands dedicated resources.',
        ],
        [
            'category' => 'migration',
            'question' => 'Can I move my existing website without any downtime?',
            'answer'   => 'Yes. Top-rated providers include free guided or automated migration. By staging your site on the new host first and updating your domain DNS during quiet hours, visitors transition seamlessly without interruption.',
        ],
        [
            'category' => 'holiday',
            'question' => 'Are the New Year 2027 hosting deals verified and current?',
            'answer'   => 'Every seasonal promotion is audited weekly through January 1, 2027. Verified offers carry our gold seal and reflect real checkout pricing with zero hidden fees.',
        ],
    ];
}

function h101_reading_time(string $content): int
{
    $words = str_word_count(wp_strip_all_tags($content));
    return max(2, (int) ceil($words / 220));
}

/**
 * Parse H2/H3 headings in post content to inject anchor IDs and return a Table of Contents array.
 *
 * @return array{content: string, toc: array<int, array{id: string, text: string, level: int}>}
 */
function h101_prepare_toc_content(string $html): array
{
    $toc = [];
    $used_ids = [];

    $processed = preg_replace_callback(
        '/<h([23])([^>]*)>(.*?)<\/h\1>/is',
        static function (array $m) use (&$toc, &$used_ids): string {
            $level = (int) $m[1];
            $attrs = $m[2];
            $inner = $m[3];
            $plain = trim(wp_strip_all_tags($inner));

            if ($plain === '') {
                return $m[0];
            }

            if (preg_match('/id=["\']([^"\']+)["\']/i', $attrs, $id_match)) {
                $slug = $id_match[1];
            } else {
                $slug = sanitize_title($plain);
                if ($slug === '') {
                    $slug = 'section-' . (count($toc) + 1);
                }
                $base = $slug;
                $i = 2;
                while (isset($used_ids[$slug])) {
                    $slug = $base . '-' . $i;
                    $i++;
                }
                $attrs .= ' id="' . esc_attr($slug) . '"';
            }

            $used_ids[$slug] = true;
            $toc[] = [
                'id'    => $slug,
                'text'  => $plain,
                'level' => $level,
            ];

            return sprintf('<h%d%s>%s</h%d>', $level, $attrs, $inner, $level);
        },
        $html
    );

    return [
        'content' => is_string($processed) ? $processed : $html,
        'toc'     => $toc,
    ];
}

/**
 * Crisp inline SVG icons.
 */
function h101_icon(string $name, int $size = 18, string $class = ''): string
{
    $paths = [
        'arrow-right' => '<path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>',
        'check'       => '<path d="M20 6 9 17l-5-5"/>',
        'check-circle'=> '<circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/>',
        'sparkle'     => '<path d="M12 3l1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9L12 3z"/>',
        'snowflake'   => '<path d="M12 2v20"/><path d="m17 5-5 3-5-3"/><path d="m17 19-5-3-5 3"/><path d="M2 12h20"/><path d="m5 7 3 5-3 5"/><path d="m19 7-3 5 3 5"/>',
        'search'      => '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>',
        'chevron-down'=> '<path d="m6 9 6 6 6-6"/>',
        'server'      => '<rect width="20" height="8" x="2" y="2" rx="2"/><rect width="20" height="8" x="2" y="14" rx="2"/><line x1="6" x2="6.01" y1="6" y2="6"/><line x1="6" x2="6.01" y1="18" y2="18"/>',
        'shield'      => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/>',
        'zap'         => '<polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>',
        'globe'       => '<circle cx="12" cy="12" r="10"/><path d="M2 12h20"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>',
        'book'        => '<path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/>',
        'award'       => '<circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/>',
        'sliders'     => '<line x1="4" x2="4" y1="21" y2="14"/><line x1="4" x2="4" y1="10" y2="3"/><line x1="12" x2="12" y1="21" y2="12"/><line x1="12" x2="12" y1="8" y2="3"/><line x1="20" x2="20" y1="21" y2="16"/><line x1="20" x2="20" y1="12" y2="3"/><line x1="2" x2="6" y1="14" y2="14"/><line x1="10" x2="14" y1="8" y2="8"/><line x1="18" x2="22" y1="16" y2="16"/>',
        'copy'        => '<rect width="14" height="14" x="8" y="8" rx="2"/><path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/>',
        'clock'       => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
        'star'        => '<polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" fill="currentColor"/>',
        'x'           => '<path d="M18 6 6 18"/><path d="m6 6 12 12"/>',
        'menu'        => '<line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="18" y2="18"/>',
        'cpu'         => '<rect width="16" height="16" x="4" y="4" rx="2"/><rect width="6" height="6" x="9" y="9" rx="1"/><path d="M15 2v2"/><path d="M15 20v2"/><path d="M2 15h2"/><path d="M2 9h2"/><path d="M20 15h2"/><path d="M20 9h2"/><path d="M9 2v2"/><path d="M9 20v2"/>',
        'database'    => '<ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5v14a9 3 0 0 0 18 0V5"/><path d="M3 12a9 3 0 0 0 18 0"/>',
    ];

    $inner = $paths[$name] ?? $paths['arrow-right'];
    $cls   = $class !== '' ? ' class="' . esc_attr($class) . '"' : '';

    return sprintf(
        '<svg xmlns="http://www.w3.org/2000/svg" width="%d" height="%d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"%s>%s</svg>',
        $size,
        $size,
        $cls,
        $inner
    );
}

/**
 * Refined architectural SVG editorial artwork for 101 Guide Cards (minimal luxury white & champagne gold).
 */
function h101_guide_cover_svg(string $topic_slug, int $seed = 1): string
{
    $label = match ($topic_slug) {
        'cloud-aws'   => 'Cloud Guide',
        'performance' => 'Speed Guide',
        'security'    => 'Security Guide',
        default       => 'Hosting 101',
    };

    $waveY = 128 + (($seed % 3) * 10);

    return sprintf(
        '<svg viewBox="0 0 400 210" class="h101-guide-svg" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="%s">
            <defs>
                <linearGradient id="gbg-%d" x1="0" y1="0" x2="1" y2="1">
                    <stop offset="0%%" stop-color="#FFFFFF"/>
                    <stop offset="100%%" stop-color="#F8FAFC"/>
                </linearGradient>
                <linearGradient id="ggold-%d" x1="0" y1="0" x2="1" y2="0">
                    <stop offset="0%%" stop-color="#E5C97B"/>
                    <stop offset="100%%" stop-color="#B89135"/>
                </linearGradient>
                <linearGradient id="garea-%d" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0%%" stop-color="#C8A24A" stop-opacity="0.16"/>
                    <stop offset="100%%" stop-color="#C8A24A" stop-opacity="0"/>
                </linearGradient>
            </defs>
            <rect width="400" height="210" fill="url(#gbg-%d)"/>
            <circle cx="340" cy="36" r="76" fill="#FBF7EC" opacity="0.7"/>
            <rect x="28" y="28" width="344" height="154" rx="16" fill="#FFFFFF" stroke="#E2E8F0" stroke-width="1"/>
            <rect x="46" y="46" width="96" height="24" rx="12" fill="#FBF7EC" stroke="#E5C97B" stroke-opacity="0.6"/>
            <text x="94" y="61" text-anchor="middle" font-family="Inter, sans-serif" font-size="10.5" font-weight="600" fill="#7A5C18">%s</text>
            <rect x="46" y="88" width="160" height="8" rx="4" fill="#0F172A" opacity="0.82"/>
            <rect x="46" y="104" width="110" height="6" rx="3" fill="#CBD5E1"/>
            <path d="M46 156 C 110 %d, 175 112, 238 126 C 288 136, 320 96, 354 84 L 354 166 L 46 166 Z" fill="url(#garea-%d)"/>
            <path d="M46 156 C 110 %d, 175 112, 238 126 C 288 136, 320 96, 354 84" fill="none" stroke="url(#ggold-%d)" stroke-width="2.2" stroke-linecap="round"/>
            <circle cx="354" cy="84" r="4" fill="#FFFFFF" stroke="#B89135" stroke-width="2"/>
        </svg>',
        esc_attr($label),
        $seed,
        $seed,
        $seed,
        $seed,
        esc_html($label),
        $waveY,
        $seed,
        $waveY,
        $seed
    );
}
