<?php
/**
 * Custom Post Types, Taxonomies, and Admin Meta Boxes
 * Allows editing Hosting Providers, Pricing, Ratings, Deals, and Benchmark Runs from WP Admin.
 *
 * @package Hosting101
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

add_action('init', static function (): void {
    // CPT 1: Hosting Provider
    register_post_type('hosting_provider', [
        'labels' => [
            'name'               => __('Hosting Providers', 'hosting-101'),
            'singular_name'      => __('Hosting Provider', 'hosting-101'),
            'add_new_item'       => __('Add Hosting Provider', 'hosting-101'),
            'edit_item'          => __('Edit Hosting Provider', 'hosting-101'),
            'menu_name'          => __('Hosting Providers', 'hosting-101'),
        ],
        'public'             => true,
        'show_in_rest'       => true,
        'menu_icon'          => 'dashicons-cloud-saved',
        'supports'           => ['title', 'editor', 'excerpt', 'thumbnail', 'custom-fields'],
        'has_archive'        => 'providers',
        'rewrite'            => ['slug' => 'hosting-review', 'with_front' => false],
    ]);

    // CPT 2: Benchmark Run
    register_post_type('benchmark_run', [
        'labels' => [
            'name'               => __('Benchmark Runs', 'hosting-101'),
            'singular_name'      => __('Benchmark Run', 'hosting-101'),
            'add_new_item'       => __('Add Benchmark Run', 'hosting-101'),
            'edit_item'          => __('Edit Benchmark Run', 'hosting-101'),
            'menu_name'          => __('Benchmarks', 'hosting-101'),
        ],
        'public'             => true,
        'show_in_rest'       => true,
        'menu_icon'          => 'dashicons-chart-bar',
        'supports'           => ['title', 'editor', 'custom-fields'],
        'has_archive'        => false,
        'rewrite'            => ['slug' => 'benchmark-run', 'with_front' => false],
    ]);

    // Taxonomy 1: Hosting Category (Shared, Managed WordPress, Cloud Hosting, VPS)
    register_taxonomy('hosting_category', ['hosting_provider'], [
        'labels' => [
            'name'          => __('Hosting Categories', 'hosting-101'),
            'singular_name' => __('Hosting Category', 'hosting-101'),
        ],
        'hierarchical'      => true,
        'show_in_rest'      => true,
        'show_admin_column' => true,
        'rewrite'           => ['slug' => 'hosting-type', 'with_front' => false],
    ]);

    // Taxonomy 2: Guide Topic (WordPress, Performance, Cloud & AWS, Security)
    register_taxonomy('guide_topic', ['post'], [
        'labels' => [
            'name'          => __('Guide Topics', 'hosting-101'),
            'singular_name' => __('Guide Topic', 'hosting-101'),
        ],
        'hierarchical'      => true,
        'show_in_rest'      => true,
        'show_admin_column' => true,
        'rewrite'           => ['slug' => 'topic', 'with_front' => false],
    ]);

    // Taxonomy 3: Difficulty Level (Beginner, Intermediate, Architect)
    register_taxonomy('difficulty_level', ['post'], [
        'labels' => [
            'name'          => __('Difficulty Levels', 'hosting-101'),
            'singular_name' => __('Difficulty Level', 'hosting-101'),
        ],
        'hierarchical'      => false,
        'show_in_rest'      => true,
        'show_admin_column' => true,
        'rewrite'           => ['slug' => 'level', 'with_front' => false],
    ]);
});

/**
 * Meta Box for Hosting Provider structured attributes.
 */
add_action('add_meta_boxes', static function (): void {
    add_meta_box(
        'h101_provider_specs',
        __('Hosting 101 — Provider Specs, Pricing & Benchmarks', 'hosting-101'),
        'h101_render_provider_metabox',
        'hosting_provider',
        'normal',
        'high'
    );

    add_meta_box(
        'h101_benchmark_specs',
        __('Benchmark Metrics (US East / EU Central / Asia Pacific)', 'hosting-101'),
        'h101_render_benchmark_metabox',
        'benchmark_run',
        'normal',
        'high'
    );
});

function h101_provider_meta_fields(): array
{
    return [
        '_h101_plan_name'         => ['label' => 'Featured Plan Name', 'type' => 'text'],
        '_h101_price_monthly'     => ['label' => 'Monthly Price (USD)', 'type' => 'number', 'step' => '0.01'],
        '_h101_price_annual'      => ['label' => 'Annual Effective Monthly Price (USD)', 'type' => 'number', 'step' => '0.01'],
        '_h101_renewal_price'     => ['label' => 'Renewal Monthly Price (USD)', 'type' => 'number', 'step' => '0.01'],
        '_h101_rating'            => ['label' => 'Editor Score (0.0 - 5.0)', 'type' => 'number', 'step' => '0.1'],
        '_h101_ttfb_ms'           => ['label' => 'Global Avg TTFB (ms)', 'type' => 'number', 'step' => '1'],
        '_h101_lcp_s'             => ['label' => 'Largest Contentful Paint (s)', 'type' => 'number', 'step' => '0.01'],
        '_h101_uptime'            => ['label' => '12-Month Uptime (%)', 'type' => 'number', 'step' => '0.01'],
        '_h101_concurrent_users'  => ['label' => 'Concurrent Users Passed', 'type' => 'number', 'step' => '1'],
        '_h101_storage'           => ['label' => 'Storage Spec (e.g., 100 GB NVMe)', 'type' => 'text'],
        '_h101_stack'             => ['label' => 'Server Stack (e.g., LiteSpeed + HTTP/3)', 'type' => 'text'],
        '_h101_free_cdn'          => ['label' => 'Includes Free Global CDN', 'type' => 'checkbox'],
        '_h101_daily_backups'     => ['label' => 'Includes Automated Daily Backups', 'type' => 'checkbox'],
        '_h101_editors_choice'    => ['label' => '2027 Editor\'s Choice Highlight', 'type' => 'checkbox'],
        '_h101_deal_badge'        => ['label' => 'New Year 2027 Deal Badge (e.g., Save 72%)', 'type' => 'text'],
        '_h101_promo_code'        => ['label' => 'Promo Code (Optional)', 'type' => 'text'],
        '_h101_pro_chip'          => ['label' => 'Key Pro Highlight Chip', 'type' => 'text'],
        '_h101_affiliate_url'     => ['label' => 'Provider Official / Deal URL', 'type' => 'url'],
        '_h101_features_list'     => ['label' => 'Feature Bullet List (one per line)', 'type' => 'textarea'],
        '_h101_pros_list'         => ['label' => 'Pros (one per line)', 'type' => 'textarea'],
        '_h101_cons_list'         => ['label' => 'Cons (one per line)', 'type' => 'textarea'],
    ];
}

function h101_render_provider_metabox(WP_Post $post): void
{
    wp_nonce_field('h101_save_provider_meta', 'h101_provider_nonce');
    $fields = h101_provider_meta_fields();
    echo '<div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px;padding:8px 0;">';
    foreach ($fields as $key => $cfg) {
        $val = get_post_meta($post->ID, $key, true);
        echo '<div style="display:flex;flex-direction:column;gap:4px;">';
        echo '<label for="' . esc_attr($key) . '" style="font-weight:600;font-size:12px;">' . esc_html($cfg['label']) . '</label>';
        if ($cfg['type'] === 'textarea') {
            echo '<textarea id="' . esc_attr($key) . '" name="' . esc_attr($key) . '" rows="3" style="width:100%;">' . esc_textarea((string) $val) . '</textarea>';
        } elseif ($cfg['type'] === 'checkbox') {
            echo '<label><input type="checkbox" id="' . esc_attr($key) . '" name="' . esc_attr($key) . '" value="1" ' . checked($val, '1', false) . ' /> ' . esc_html__('Enabled', 'hosting-101') . '</label>';
        } else {
            $step = isset($cfg['step']) ? ' step="' . esc_attr($cfg['step']) . '"' : '';
            echo '<input type="' . esc_attr($cfg['type']) . '" id="' . esc_attr($key) . '" name="' . esc_attr($key) . '" value="' . esc_attr((string) $val) . '"' . $step . ' style="width:100%;" />';
        }
        echo '</div>';
    }
    echo '</div>';
}

function h101_render_benchmark_metabox(WP_Post $post): void
{
    wp_nonce_field('h101_save_benchmark_meta', 'h101_benchmark_nonce');
    $keys = [
        '_h101_bm_provider'   => 'Provider Display Name',
        '_h101_bm_us_ttfb'    => 'US East TTFB (ms)',
        '_h101_bm_eu_ttfb'    => 'EU Central TTFB (ms)',
        '_h101_bm_ap_ttfb'    => 'Asia Pacific TTFB (ms)',
        '_h101_bm_us_lcp'     => 'US East LCP (s)',
        '_h101_bm_eu_lcp'     => 'EU Central LCP (s)',
        '_h101_bm_ap_lcp'     => 'Asia Pacific LCP (s)',
        '_h101_bm_uptime'     => 'Uptime (%)',
        '_h101_bm_users'      => 'Max Concurrent Users (0% errors)',
        '_h101_bm_php_ops'    => 'PHP 8.4 Benchmark Score (ops/sec)',
    ];
    echo '<div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;">';
    foreach ($keys as $key => $label) {
        $val = get_post_meta($post->ID, $key, true);
        echo '<div><label for="' . esc_attr($key) . '" style="display:block;font-weight:600;font-size:12px;">' . esc_html($label) . '</label>';
        echo '<input type="text" id="' . esc_attr($key) . '" name="' . esc_attr($key) . '" value="' . esc_attr((string) $val) . '" style="width:100%;" /></div>';
    }
    echo '</div>';
}

add_action('save_post_hosting_provider', static function (int $post_id): void {
    if (!isset($_POST['h101_provider_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['h101_provider_nonce'])), 'h101_save_provider_meta')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    foreach (h101_provider_meta_fields() as $key => $cfg) {
        if ($cfg['type'] === 'checkbox') {
            update_post_meta($post_id, $key, isset($_POST[$key]) ? '1' : '0');
            continue;
        }
        if (!isset($_POST[$key])) {
            continue;
        }
        $raw = wp_unslash($_POST[$key]);
        $clean = match ($cfg['type']) {
            'url'      => esc_url_raw((string) $raw),
            'textarea' => sanitize_textarea_field((string) $raw),
            'number'   => (string) floatval($raw),
            default    => sanitize_text_field((string) $raw),
        };
        update_post_meta($post_id, $key, $clean);
    }

    wp_cache_delete('h101_providers_all', 'hosting101');
});

add_action('save_post_benchmark_run', static function (int $post_id): void {
    if (!isset($_POST['h101_benchmark_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['h101_benchmark_nonce'])), 'h101_save_benchmark_meta')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    $keys = [
        '_h101_bm_provider', '_h101_bm_us_ttfb', '_h101_bm_eu_ttfb', '_h101_bm_ap_ttfb',
        '_h101_bm_us_lcp', '_h101_bm_eu_lcp', '_h101_bm_ap_lcp', '_h101_bm_uptime',
        '_h101_bm_users', '_h101_bm_php_ops',
    ];
    foreach ($keys as $key) {
        if (isset($_POST[$key])) {
            update_post_meta($post_id, $key, sanitize_text_field((string) wp_unslash($_POST[$key])));
        }
    }

    wp_cache_delete('h101_benchmarks_all', 'hosting101');
});
