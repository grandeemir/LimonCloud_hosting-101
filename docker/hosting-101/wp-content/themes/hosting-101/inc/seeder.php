<?php
/**
 * Clean, Auto-Running Idempotent Content Seeder for hosting-101.com
 * Ensures pretty permalinks, removes default "Hello world!", and seeds
 * clean, jargon-free Providers, Benchmarks, 101 Guides, and Core Pages automatically.
 *
 * @package Hosting101
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

function h101_default_providers_seed_data(): array
{
    return [
        [
            'slug'             => 'hostinger',
            'name'             => 'Hostinger',
            'plan_name'        => 'Business NVMe',
            'categories'       => ['shared', 'managed-wordpress', 'cloud'],
            'primary_category' => 'shared',
            'price_monthly'    => 13.99,
            'price_annual'     => 2.99,
            'renewal_price'    => 7.99,
            'rating'           => 4.9,
            'ttfb_ms'          => 112,
            'lcp_s'            => 0.72,
            'uptime'           => 99.99,
            'concurrent_users' => 1450,
            'storage'          => '200 GB NVMe',
            'stack'            => 'Global NVMe Edge',
            'free_cdn'         => true,
            'daily_backups'    => true,
            'editors_choice'   => true,
            'deal_badge'       => 'Save 78%',
            'promo_code'       => 'H101NY27',
            'pro_chip'         => 'Best Overall Value',
            'affiliate_url'    => '#hostinger',
            'excerpt'          => 'Fast NVMe servers, effortless dashboard polish, and consistent global speed at an accessible price.',
            'features'         => [
                '200 GB fast NVMe storage for up to 100 sites',
                'Free global CDN & SSL certificates',
                'Automated daily backups & 1-click staging',
                'Free zero-downtime site migration',
            ],
            'pros' => [
                'Fastest global response speed under $5/mo',
                'Clean, intuitive control panel for any skill level',
                '99.99% verified uptime across 12 months',
            ],
            'cons' => [
                'Lowest price requires multi-year introductory term',
                'Live chat support only (no phone line)',
            ],
        ],
        [
            'slug'             => 'kinsta',
            'name'             => 'Kinsta',
            'plan_name'        => 'Managed WordPress',
            'categories'       => ['managed-wordpress', 'cloud'],
            'primary_category' => 'managed-wordpress',
            'price_monthly'    => 35.00,
            'price_annual'     => 29.17,
            'renewal_price'    => 35.00,
            'rating'           => 4.8,
            'ttfb_ms'          => 96,
            'lcp_s'            => 0.66,
            'uptime'           => 99.99,
            'concurrent_users' => 2400,
            'storage'          => '10 GB Cloud SSD',
            'stack'            => 'Premium Cloud Edge',
            'free_cdn'         => true,
            'daily_backups'    => true,
            'editors_choice'   => false,
            'deal_badge'       => '2 Months Free',
            'promo_code'       => '',
            'pro_chip'         => 'Fastest Managed',
            'affiliate_url'    => '#kinsta',
            'excerpt'          => 'Isolated cloud containers backed by a 260+ city edge network built for mission-critical sites.',
            'features'         => [
                'Isolated high-speed cloud containers',
                'Enterprise global edge caching & firewall',
                'Automated daily backups & staging clones',
                '24/7 expert engineering chat support',
            ],
            'pros' => [
                'Sub-100 ms response times worldwide',
                'Zero noisy-neighbor slowdowns under traffic spikes',
                'Refined analytics and performance dashboard',
            ],
            'cons' => [
                'Premium entry price point',
                'Email hosting is not bundled',
            ],
        ],
        [
            'slug'             => 'cloudways',
            'name'             => 'Cloudways',
            'plan_name'        => 'Flexible Cloud 2GB',
            'categories'       => ['cloud', 'vps', 'managed-wordpress'],
            'primary_category' => 'cloud',
            'price_monthly'    => 28.00,
            'price_annual'     => 24.50,
            'renewal_price'    => 28.00,
            'rating'           => 4.8,
            'ttfb_ms'          => 121,
            'lcp_s'            => 0.77,
            'uptime'           => 99.98,
            'concurrent_users' => 1900,
            'storage'          => '50 GB NVMe',
            'stack'            => 'Managed Multi-Cloud',
            'free_cdn'         => true,
            'daily_backups'    => true,
            'editors_choice'   => false,
            'deal_badge'       => '40% Off 4 Months',
            'promo_code'       => 'NY2027CW',
            'pro_chip'         => 'Best Cloud Control',
            'affiliate_url'    => '#cloudways',
            'excerpt'          => 'Pay-as-you-go managed cloud hosting with instant vertical scaling and zero renewal hikes.',
            'features'         => [
                'Deploy in 65+ global data center regions',
                '1-click vertical RAM & CPU scaling',
                'Transparent pay-as-you-go monthly billing',
                'Automated off-site backups & free staging',
            ],
            'pros' => [
                'No steep renewal price jumps',
                'Ideal for agencies managing multiple client sites',
                'Consistent performance during checkout peaks',
            ],
            'cons' => [
                'Slightly more technical setup for beginners',
                'Premium edge add-on billed separately',
            ],
        ],
        [
            'slug'             => 'siteground',
            'name'             => 'SiteGround',
            'plan_name'        => 'GrowBig',
            'categories'       => ['shared', 'managed-wordpress'],
            'primary_category' => 'shared',
            'price_monthly'    => 17.99,
            'price_annual'     => 4.99,
            'renewal_price'    => 27.99,
            'rating'           => 4.6,
            'ttfb_ms'          => 138,
            'lcp_s'            => 0.88,
            'uptime'           => 99.98,
            'concurrent_users' => 980,
            'storage'          => '20 GB Cloud SSD',
            'stack'            => 'Managed Cloud SSD',
            'free_cdn'         => true,
            'daily_backups'    => true,
            'editors_choice'   => false,
            'deal_badge'       => 'Save 73%',
            'promo_code'       => '',
            'pro_chip'         => 'Top Customer Care',
            'affiliate_url'    => '#siteground',
            'excerpt'          => 'Beginner-friendly cloud hosting paired with rapid support and automated 30-day rolling backups.',
            'features'         => [
                'Unlimited websites & effortless staging',
                'Free global CDN & 30-day daily backups',
                'Built-in speed optimization & security shield',
                'Rapid 24/7 specialist support team',
            ],
            'pros' => [
                'Consistently fast and helpful customer support',
                'Clean Site Tools interface for effortless setup',
                'Strong built-in email and staging features',
            ],
            'cons' => [
                'High renewal increase after year one',
                '20 GB storage cap on the GrowBig tier',
            ],
        ],
        [
            'slug'             => 'hetzner',
            'name'             => 'Hetzner Cloud',
            'plan_name'        => 'Dedicated NVMe VPS',
            'categories'       => ['vps', 'cloud'],
            'primary_category' => 'vps',
            'price_monthly'    => 14.90,
            'price_annual'     => 14.90,
            'renewal_price'    => 14.90,
            'rating'           => 4.9,
            'ttfb_ms'          => 88,
            'lcp_s'            => 0.63,
            'uptime'           => 99.99,
            'concurrent_users' => 3100,
            'storage'          => '160 GB NVMe',
            'stack'            => 'Dedicated Cloud VPS',
            'free_cdn'         => false,
            'daily_backups'    => false,
            'editors_choice'   => false,
            'deal_badge'       => 'Flat Transparent Rate',
            'promo_code'       => '',
            'pro_chip'         => 'Best Raw Power',
            'affiliate_url'    => '#hetzner',
            'excerpt'          => 'Dedicated high-frequency virtual servers with huge NVMe capacity and flat, honest monthly pricing.',
            'features'         => [
                '4 dedicated vCPUs & 8 GB high-speed RAM',
                '160 GB enterprise NVMe storage',
                '20 TB monthly traffic allowance included',
                'US, Europe & Singapore data center regions',
            ],
            'pros' => [
                'Unmatched speed-per-dollar across every test',
                'Zero intro-to-renewal pricing surprises',
                'Handles 3,000+ concurrent visitors effortlessly',
            ],
            'cons' => [
                'Self-managed: best suited for developers',
                'Automated backups add 20% to monthly cost',
            ],
        ],
        [
            'slug'             => 'rocket-net',
            'name'             => 'Rocket.net',
            'plan_name'        => 'Starter Edge',
            'categories'       => ['managed-wordpress'],
            'primary_category' => 'managed-wordpress',
            'price_monthly'    => 30.00,
            'price_annual'     => 25.00,
            'renewal_price'    => 30.00,
            'rating'           => 4.8,
            'ttfb_ms'          => 84,
            'lcp_s'            => 0.61,
            'uptime'           => 99.99,
            'concurrent_users' => 2600,
            'storage'          => '10 GB NVMe',
            'stack'            => 'Full-Page Global Edge',
            'free_cdn'         => true,
            'daily_backups'    => true,
            'editors_choice'   => false,
            'deal_badge'       => '$1 First Month',
            'promo_code'       => '',
            'pro_chip'         => 'Fastest Worldwide',
            'affiliate_url'    => '#rocket',
            'excerpt'          => 'All-in-one edge-accelerated hosting delivering instant global page loads with zero plugin setup.',
            'features'         => [
                'Global full-page edge caching built in',
                'Enterprise firewall & real-time malware shield',
                'Automated daily backups & 1-click staging',
                'Zero manual speed tuning required',
            ],
            'pros' => [
                'Fastest global response time in our 2027 tests (84 ms)',
                'Everything configured automatically out of the box',
                'Instant cache refresh on every publish',
            ],
            'cons' => [
                'Single website included on entry plan',
                '50 GB monthly bandwidth tier on Starter',
            ],
        ],
        [
            'slug'             => 'digitalocean',
            'name'             => 'DigitalOcean',
            'plan_name'        => 'Premium 4GB Cloud',
            'categories'       => ['vps', 'cloud'],
            'primary_category' => 'vps',
            'price_monthly'    => 28.00,
            'price_annual'     => 28.00,
            'renewal_price'    => 28.00,
            'rating'           => 4.7,
            'ttfb_ms'          => 108,
            'lcp_s'            => 0.71,
            'uptime'           => 99.98,
            'concurrent_users' => 2250,
            'storage'          => '80 GB NVMe',
            'stack'            => 'Developer Cloud',
            'free_cdn'         => false,
            'daily_backups'    => true,
            'editors_choice'   => false,
            'deal_badge'       => '$200 Cloud Credit',
            'promo_code'       => '',
            'pro_chip'         => 'Developer Favorite',
            'affiliate_url'    => '#digitalocean',
            'excerpt'          => 'Clean, predictable cloud servers across 15 global regions with instant deployment and scaling.',
            'features'         => [
                '80 GB fast NVMe cloud storage',
                '15 global regions with private networking',
                'Built-in cloud firewalls & uptime alerts',
                'Predictable flat monthly billing caps',
            ],
            'pros' => [
                'Effortless developer experience and clean API',
                'Strong global network routing',
                'New servers deploy in under 45 seconds',
            ],
            'cons' => [
                'Self-managed server administration',
                'Managed backups billed separately',
            ],
        ],
        [
            'slug'             => 'a2-hosting',
            'name'             => 'Hosting.com',
            'plan_name'        => 'Turbo NVMe',
            'categories'       => ['shared'],
            'primary_category' => 'shared',
            'price_monthly'    => 15.99,
            'price_annual'     => 5.99,
            'renewal_price'    => 15.99,
            'rating'           => 4.5,
            'ttfb_ms'          => 152,
            'lcp_s'            => 0.91,
            'uptime'           => 99.96,
            'concurrent_users' => 890,
            'storage'          => 'Unlimited NVMe',
            'stack'            => 'Turbo NVMe Shared',
            'free_cdn'         => true,
            'daily_backups'    => true,
            'editors_choice'   => false,
            'deal_badge'       => 'Save 62%',
            'promo_code'       => '',
            'pro_chip'         => 'Classic cPanel',
            'affiliate_url'    => '#hostingcom',
            'excerpt'          => 'Familiar cPanel management upgraded with high-speed Turbo NVMe hardware for multi-site owners.',
            'features'         => [
                'Unlimited NVMe storage (fair use policy)',
                'Classic cPanel dashboard & free migration',
                'Free SSL & automated scheduled backups',
                'Prorated anytime money-back guarantee',
            ],
            'pros' => [
                'Familiar cPanel tools on modern NVMe servers',
                'Fair prorated refund policy',
                'Solid multi-site allowance',
            ],
            'cons' => [
                'Slower Asia-Pacific speeds without an external CDN',
                'Dashboard feels less modern than newer rivals',
            ],
        ],
    ];
}

function h101_default_benchmarks_seed_data(): array
{
    return [
        ['provider' => 'Rocket.net',      'us_ttfb' => 84,  'eu_ttfb' => 89,  'ap_ttfb' => 104, 'us_lcp' => 0.61, 'eu_lcp' => 0.63, 'ap_lcp' => 0.72, 'uptime' => 99.99, 'users' => 2600, 'php_ops' => 4580],
        ['provider' => 'Hetzner Cloud',   'us_ttfb' => 98,  'eu_ttfb' => 76,  'ap_ttfb' => 115, 'us_lcp' => 0.65, 'eu_lcp' => 0.58, 'ap_lcp' => 0.76, 'uptime' => 99.99, 'users' => 3100, 'php_ops' => 5240],
        ['provider' => 'Kinsta',          'us_ttfb' => 96,  'eu_ttfb' => 101, 'ap_ttfb' => 116, 'us_lcp' => 0.66, 'eu_lcp' => 0.69, 'ap_lcp' => 0.79, 'uptime' => 99.99, 'users' => 2400, 'php_ops' => 4820],
        ['provider' => 'Hostinger',       'us_ttfb' => 112, 'eu_ttfb' => 114, 'ap_ttfb' => 129, 'us_lcp' => 0.73, 'eu_lcp' => 0.74, 'ap_lcp' => 0.85, 'uptime' => 99.99, 'users' => 1450, 'php_ops' => 4190],
        ['provider' => 'Cloudways',       'us_ttfb' => 121, 'eu_ttfb' => 126, 'ap_ttfb' => 141, 'us_lcp' => 0.77, 'eu_lcp' => 0.80, 'ap_lcp' => 0.91, 'uptime' => 99.98, 'users' => 1900, 'php_ops' => 4360],
        ['provider' => 'SiteGround',      'us_ttfb' => 138, 'eu_ttfb' => 132, 'ap_ttfb' => 162, 'us_lcp' => 0.88, 'eu_lcp' => 0.85, 'ap_lcp' => 1.02, 'uptime' => 99.98, 'users' => 980,  'php_ops' => 3840],
    ];
}

function h101_run_seeder(bool $force = false): array
{
    if (!$force && get_option('h101_seeded_v2027_clean') === '1') {
        return ['status' => 'already_seeded'];
    }

    $created = ['pages' => 0, 'providers' => 0, 'benchmarks' => 0, 'guides' => 0];

    // Ensure pretty permalinks are active so /compare/, /benchmarks/, /deals/, /guides/ never 404
    if (get_option('permalink_structure') !== '/%postname%/') {
        update_option('permalink_structure', '/%postname%/');
    }

    // Remove default WordPress "Hello world!" sample post if still published
    $hello = get_page_by_path('hello-world', OBJECT, 'post');
    if ($hello instanceof WP_Post && $hello->post_status === 'publish') {
        wp_trash_post($hello->ID);
    }

    // 1. Taxonomies
    foreach (['shared' => 'Shared Hosting', 'managed-wordpress' => 'Managed WordPress', 'cloud' => 'Cloud Hosting', 'vps' => 'VPS Hosting'] as $slug => $label) {
        if (!term_exists($slug, 'hosting_category')) {
            wp_insert_term($label, 'hosting_category', ['slug' => $slug]);
        }
    }
    foreach (['wordpress' => 'WordPress', 'performance' => 'Performance', 'cloud-aws' => 'Cloud', 'security' => 'Security'] as $slug => $label) {
        if (!term_exists($slug, 'guide_topic')) {
            wp_insert_term($label, 'guide_topic', ['slug' => $slug]);
        }
    }
    foreach (['beginner' => 'Beginner', 'intermediate' => 'Intermediate', 'architect' => 'Advanced'] as $slug => $label) {
        if (!term_exists($slug, 'difficulty_level')) {
            wp_insert_term($label, 'difficulty_level', ['slug' => $slug]);
        }
    }

    // 2. Core Pages
    $pages = [
        'home'       => ['title' => 'Home', 'template' => ''],
        'guides'     => ['title' => '101 Guides', 'template' => ''],
        'compare'    => ['title' => 'Compare Hosts', 'template' => 'page-compare.php'],
        'benchmarks' => ['title' => '2027 Speed Benchmarks', 'template' => 'page-benchmarks.php'],
        'deals'      => ['title' => 'New Year 2027 Deals', 'template' => 'page-deals.php'],
        'about'      => ['title' => 'About Hosting 101', 'template' => 'page-about.php'],
        'contact'    => ['title' => 'Contact', 'template' => 'page-contact.php'],
    ];

    $page_ids = [];
    foreach ($pages as $slug => $cfg) {
        $existing = get_page_by_path($slug);
        if ($existing instanceof WP_Post) {
            $page_ids[$slug] = $existing->ID;
        } else {
            $pid = wp_insert_post([
                'post_title'   => $cfg['title'],
                'post_name'    => $slug,
                'post_status'  => 'publish',
                'post_type'    => 'page',
                'post_content' => '',
            ]);
            if (!is_wp_error($pid)) {
                $page_ids[$slug] = (int) $pid;
                $created['pages']++;
            }
        }
        if (!empty($page_ids[$slug]) && $cfg['template'] !== '') {
            update_post_meta($page_ids[$slug], '_wp_page_template', $cfg['template']);
        }
    }

    if (!empty($page_ids['home']) && !empty($page_ids['guides'])) {
        update_option('show_on_front', 'page');
        update_option('page_on_front', $page_ids['home']);
        update_option('page_for_posts', $page_ids['guides']);
    }

    // 3. Hosting Providers (upsert cleanly)
    $order = 1;
    foreach (h101_default_providers_seed_data() as $p) {
        $body = sprintf(
            "<h2>2027 Independent Review: %s</h2>\n<p>%s</p>\n<h3>Speed &amp; Reliability Results</h3>\n<p>Across year-round monitoring in North America, Europe, and Asia, %s (%s) averaged a <strong>%d ms response time</strong>, <strong>%.2fs page load</strong>, and <strong>%.2f%% uptime</strong> while serving up to <strong>%s concurrent visitors</strong> smoothly.</p>\n<h3>Pricing &amp; Renewal Transparency</h3>\n<p>Plans start at <strong>$%.2f/mo</strong> on annual billing and renew transparently at <strong>$%.2f/mo</strong>. Included storage: <strong>%s</strong>.</p>",
            esc_html($p['name']),
            esc_html($p['excerpt']),
            esc_html($p['name']),
            esc_html($p['plan_name']),
            $p['ttfb_ms'],
            $p['lcp_s'],
            $p['uptime'],
            number_format($p['concurrent_users']),
            $p['price_annual'],
            $p['renewal_price'],
            esc_html($p['storage'])
        );

        $existing = get_page_by_path($p['slug'], OBJECT, 'hosting_provider');
        if ($existing instanceof WP_Post) {
            $pid = $existing->ID;
            wp_update_post([
                'ID'           => $pid,
                'post_title'   => $p['name'],
                'post_excerpt' => $p['excerpt'],
                'post_content' => $body,
                'menu_order'   => $order,
            ]);
        } else {
            $pid = wp_insert_post([
                'post_title'   => $p['name'],
                'post_name'    => $p['slug'],
                'post_excerpt' => $p['excerpt'],
                'post_content' => $body,
                'post_status'  => 'publish',
                'post_type'    => 'hosting_provider',
                'menu_order'   => $order,
            ]);
            if (!is_wp_error($pid)) {
                $created['providers']++;
            }
        }

        if (!is_wp_error($pid)) {
            wp_set_object_terms($pid, $p['categories'], 'hosting_category');
            update_post_meta($pid, '_h101_plan_name', $p['plan_name']);
            update_post_meta($pid, '_h101_price_monthly', (string) $p['price_monthly']);
            update_post_meta($pid, '_h101_price_annual', (string) $p['price_annual']);
            update_post_meta($pid, '_h101_renewal_price', (string) $p['renewal_price']);
            update_post_meta($pid, '_h101_rating', (string) $p['rating']);
            update_post_meta($pid, '_h101_ttfb_ms', (string) $p['ttfb_ms']);
            update_post_meta($pid, '_h101_lcp_s', (string) $p['lcp_s']);
            update_post_meta($pid, '_h101_uptime', (string) $p['uptime']);
            update_post_meta($pid, '_h101_concurrent_users', (string) $p['concurrent_users']);
            update_post_meta($pid, '_h101_storage', $p['storage']);
            update_post_meta($pid, '_h101_stack', $p['stack']);
            update_post_meta($pid, '_h101_free_cdn', $p['free_cdn'] ? '1' : '0');
            update_post_meta($pid, '_h101_daily_backups', $p['daily_backups'] ? '1' : '0');
            update_post_meta($pid, '_h101_editors_choice', $p['editors_choice'] ? '1' : '0');
            update_post_meta($pid, '_h101_deal_badge', $p['deal_badge']);
            update_post_meta($pid, '_h101_promo_code', $p['promo_code']);
            update_post_meta($pid, '_h101_pro_chip', $p['pro_chip']);
            update_post_meta($pid, '_h101_affiliate_url', $p['affiliate_url']);
            update_post_meta($pid, '_h101_features_list', implode("\n", $p['features']));
            update_post_meta($pid, '_h101_pros_list', implode("\n", $p['pros']));
            update_post_meta($pid, '_h101_cons_list', implode("\n", $p['cons']));
        }
        $order++;
    }

    // 4. Benchmark Runs
    $bm_order = 1;
    foreach (h101_default_benchmarks_seed_data() as $bm) {
        $slug = 'bm-2027-' . sanitize_title($bm['provider']);
        $existing = get_page_by_path($slug, OBJECT, 'benchmark_run');
        $bid = ($existing instanceof WP_Post) ? $existing->ID : wp_insert_post([
            'post_title'  => $bm['provider'],
            'post_name'   => $slug,
            'post_status' => 'publish',
            'post_type'   => 'benchmark_run',
            'menu_order'  => $bm_order,
        ]);
        if (!is_wp_error($bid)) {
            update_post_meta($bid, '_h101_bm_provider', $bm['provider']);
            update_post_meta($bid, '_h101_bm_us_ttfb', (string) $bm['us_ttfb']);
            update_post_meta($bid, '_h101_bm_eu_ttfb', (string) $bm['eu_ttfb']);
            update_post_meta($bid, '_h101_bm_ap_ttfb', (string) $bm['ap_ttfb']);
            update_post_meta($bid, '_h101_bm_us_lcp', (string) $bm['us_lcp']);
            update_post_meta($bid, '_h101_bm_eu_lcp', (string) $bm['eu_lcp']);
            update_post_meta($bid, '_h101_bm_ap_lcp', (string) $bm['ap_lcp']);
            update_post_meta($bid, '_h101_bm_uptime', (string) $bm['uptime']);
            update_post_meta($bid, '_h101_bm_users', (string) $bm['users']);
            update_post_meta($bid, '_h101_bm_php_ops', (string) $bm['php_ops']);
            if (!($existing instanceof WP_Post)) {
                $created['benchmarks']++;
            }
        }
        $bm_order++;
    }

    // 5. Clean, Editorial 101 Guides
    $guides = [
        [
            'slug'    => 'how-to-choose-web-hosting-2027',
            'title'   => 'Shared vs. Managed vs. Cloud Hosting: The 2027 Buyer\'s Guide',
            'topic'   => 'wordpress',
            'level'   => 'beginner',
            'excerpt' => 'Match your monthly visitors, budget, and growth plans to the right hosting tier without overpaying.',
            'content' => '<h2>Start With Your Real Traffic, Not Marketing Hype</h2>
<p>Most new websites launch with fewer than 15,000 monthly visits yet pay for oversized servers they do not need. Conversely, busy e-commerce stores outgrow entry-level shared plans quickly during seasonal sales.</p>
<h2>Tier 1: Modern Shared Hosting ($3 – $6/mo)</h2>
<p>Today\'s best shared plans run on fast NVMe storage with built-in caching and free SSL. They are ideal for blogs, company sites, and portfolios up to 50,000 monthly visits.</p>
<h2>Tier 2: Managed Hosting ($25 – $35/mo)</h2>
<p>Choose managed hosting when uptime and checkout speed directly impact revenue. Automatic backups, global edge caching, and staging come configured out of the box.</p>
<h2>Tier 3: Cloud &amp; VPS ($14 – $60/mo)</h2>
<p>Once your site requires dedicated compute, custom traffic scaling, or global redundancy, cloud VPS gives you predictable performance with flat monthly pricing.</p>',
        ],
        [
            'slug'    => 'sub-second-website-speed-checklist',
            'title'   => 'How to Make Any Website Load Under 1 Second Globally',
            'topic'   => 'performance',
            'level'   => 'intermediate',
            'excerpt' => 'The four highest-impact changes—edge caching, modern image compression, clean fonts, and fast hosting.',
            'content' => '<h2>1. Serve Pages Closer to Your Visitors</h2>
<p>Distance is the single biggest driver of slow first loads. Enabling a global edge CDN serves static assets and cached pages from cities right next to your reader rather than crossing an ocean.</p>
<div class="h101-callout h101-callout--tip"><strong>Quick Win:</strong> Moving from an uncached single-region server to edge caching regularly cuts global load times by more than 60%.</div>
<h2>2. Eliminate Heavy Assets Above the Fold</h2>
<p>Convert hero imagery to WebP or AVIF, preload only the font weights you actually display, and defer non-essential third-party scripts until after the first paint.</p>
<h2>3. Audit Server Response Speed</h2>
<p>If your server takes more than 300 ms to respond before sending a single byte, no front-end tweak can fully hide it. Benchmark your host across multiple continents before renewing.</p>',
        ],
        [
            'slug'    => 'zero-downtime-website-migration-guide',
            'title'   => 'Zero-Downtime Website Migration Checklist',
            'topic'   => 'wordpress',
            'level'   => 'beginner',
            'excerpt' => 'Move your site to a faster host in four calm steps—without losing visitors, emails, or SSL.',
            'content' => '<h2>Step 1: Lower DNS TTL 24 Hours Before Moving</h2>
<p>Log in to your domain registrar and lower the TTL on your main records to 300 seconds. This ensures the internet recognizes your new host within minutes once you switch.</p>
<h2>Step 2: Stage &amp; Preview on the New Host</h2>
<p>Copy your files and database to the destination provider and verify every page, form, and checkout flow on a temporary preview link before changing live DNS.</p>
<div class="h101-callout h101-callout--warn"><strong>Store Owners:</strong> Pause new orders for five minutes during the final sync so no customer purchase lands on the old server mid-transfer.</div>
<h2>Step 3: Pre-Issue Your SSL Certificate</h2>
<p>Activate SSL on the destination host ahead of cutover so visitors always see a seamless encrypted connection during transition.</p>',
        ],
        [
            'slug'    => 'cloud-scaling-blueprint-high-traffic',
            'title'   => 'Scaling High-Traffic Sites in the Cloud Without Slowdowns',
            'topic'   => 'cloud-aws',
            'level'   => 'architect',
            'excerpt' => 'How modern cloud architectures separate web compute, databases, caching, and media for effortless scale.',
            'content' => '<h2>Why Single-Server Setups Hit a Ceiling</h2>
<p>When web traffic, database queries, and file storage all compete on one server, sudden promotions or viral posts can slow everything to a crawl.</p>
<h2>Decoupling Compute, Cache, and Media</h2>
<p>By running stateless application containers behind a global CDN, placing relational data on a dedicated managed database, and offloading frequent lookups to an in-memory object cache, you can scale capacity seamlessly during traffic spikes.</p>
<h3>Health Checks &amp; Automated Failover</h3>
<p>Route load balancer health probes to a lightweight status endpoint so temporary database spikes never trigger unnecessary restarts.</p>',
        ],
        [
            'slug'    => 'website-security-essentials-2027',
            'title'   => 'Website Security Essentials: Firewalls, SSL & Backups Done Right',
            'topic'   => 'security',
            'level'   => 'intermediate',
            'excerpt' => 'A practical protection checklist covering web firewalls, automatic off-site backups, and login hardening.',
            'content' => '<h2>Layer 1: Edge Firewall &amp; Bot Filtering</h2>
<p>Stop brute-force login attempts and scraper surges at the network edge before they ever consume your hosting server\'s memory or CPU.</p>
<h2>Layer 2: Verified Off-Site Daily Backups</h2>
<p>A backup stored on the same disk as your website is not a true backup. Ensure your host keeps automated daily snapshots off-site with one-click restore.</p>
<h2>Layer 3: Strict Access &amp; Update Discipline</h2>
<p>Enable two-factor authentication for every administrator, enforce HTTPS across all routes, and remove unused themes or plugins regularly.</p>',
        ],
        [
            'slug'    => 'understanding-hosting-renewal-pricing',
            'title'   => 'Understanding Hosting Renewal Pricing: How to Avoid Bill Shock',
            'topic'   => 'performance',
            'level'   => 'beginner',
            'excerpt' => 'Decode introductory discounts, multi-year lock-ins, and add-on fees so you know your real 3-year cost.',
            'content' => '<h2>Introductory Rate vs. True 3-Year Cost</h2>
<p>A $2.99/mo plan that renews at $7.99/mo after 48 months often costs far less over three years than a $4.99/mo plan that jumps to $27.99/mo after just 12 months.</p>
<h2>Watch Out for Paid Essentials</h2>
<p>Always check whether daily backups, SSL certificates, and CDN access are genuinely included or silently billed as recurring extras in checkout.</p>',
        ],
    ];

    foreach ($guides as $idx => $g) {
        $existing = get_page_by_path($g['slug'], OBJECT, 'post');
        $post_date = gmdate('Y-m-d H:i:s', strtotime('-' . (($idx + 1) * 3) . ' days'));
        if ($existing instanceof WP_Post) {
            $gid = $existing->ID;
            wp_update_post([
                'ID'           => $gid,
                'post_title'   => $g['title'],
                'post_excerpt' => $g['excerpt'],
                'post_content' => $g['content'],
            ]);
        } else {
            $gid = wp_insert_post([
                'post_title'   => $g['title'],
                'post_name'    => $g['slug'],
                'post_excerpt' => $g['excerpt'],
                'post_content' => $g['content'],
                'post_status'  => 'publish',
                'post_type'    => 'post',
                'post_date'    => $post_date,
            ]);
            if (!is_wp_error($gid)) {
                $created['guides']++;
            }
        }
        if (!is_wp_error($gid)) {
            wp_set_object_terms($gid, [$g['topic']], 'guide_topic');
            wp_set_object_terms($gid, [$g['level']], 'difficulty_level');
        }
    }

    wp_cache_delete('h101_providers_all_v2', 'hosting101');
    wp_cache_delete('h101_benchmarks_all_v2', 'hosting101');
    update_option('h101_seeded_v2027_clean', '1');
    flush_rewrite_rules();

    return ['status' => 'seeded', 'created' => $created];
}

// Auto-seed automatically on first frontend/admin boot even when activated via WP_DEFAULT_THEME
add_action('init', static function (): void {
    if (get_option('h101_seeded_v2027_clean') === '1') {
        return;
    }
    if (get_transient('h101_seeding_lock')) {
        return;
    }
    set_transient('h101_seeding_lock', '1', 30);
    h101_run_seeder(false);
    delete_transient('h101_seeding_lock');
}, 20);

add_action('after_switch_theme', static function (): void {
    h101_run_seeder(true);
});

add_action('admin_menu', static function (): void {
    add_management_page(
        __('Hosting 101 Sample Data', 'hosting-101'),
        __('Hosting 101 Seeder', 'hosting-101'),
        'manage_options',
        'h101-seeder',
        static function (): void {
            $notice = '';
            if (isset($_POST['h101_seed_now']) && check_admin_referer('h101_seed_nonce')) {
                $res = h101_run_seeder(true);
                $notice = sprintf(
                    'Seeder refreshed cleanly: %d pages, %d providers, %d benchmarks, %d guides added.',
                    $res['created']['pages'] ?? 0,
                    $res['created']['providers'] ?? 0,
                    $res['created']['benchmarks'] ?? 0,
                    $res['created']['guides'] ?? 0
                );
            }
            echo '<div class="wrap"><h1>Hosting 101 — Content Seeder</h1>';
            if ($notice !== '') {
                echo '<div class="notice notice-success"><p>' . esc_html($notice) . '</p></div>';
            }
            echo '<p>Refresh pages, pretty permalinks, providers, benchmarks, and 101 guides.</p>';
            echo '<form method="post">';
            wp_nonce_field('h101_seed_nonce');
            submit_button(__('Refresh Hosting 101 Content', 'hosting-101'), 'primary', 'h101_seed_now');
            echo '</form></div>';
        }
    );
});
