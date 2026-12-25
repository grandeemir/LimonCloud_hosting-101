<?php
/**
 * Flagship Front Page — hosting-101.com
 * Refined Luxury White + New Year 2027 Champagne Gold Edition
 *
 * @package Hosting101
 */

declare(strict_types=1);

get_header();

$holiday    = h101_is_holiday_enabled();
$providers  = h101_get_providers();
$benchmarks = h101_get_benchmarks();

$hero_headline = (string) get_theme_mod(
    'h101_hero_headline',
    'Find Faster, More Reliable Web Hosting.'
);
$hero_sub = (string) get_theme_mod(
    'h101_hero_subheadline',
    'Independent speed benchmarks, verified uptime, and transparent renewal pricing—so you choose the right host in minutes.'
);

$recent_guides = get_posts([
    'post_type'      => 'post',
    'post_status'    => 'publish',
    'posts_per_page' => 3,
]);

$reviews = [
    [
        'quote' => 'Clear renewal pricing and real European speed results helped our studio choose the right managed host in ten minutes.',
        'name'  => 'Hannah Lindqvist',
        'role'  => 'Creative Director · Stockholm',
        'tag'   => 'Agency Lead',
    ],
    [
        'quote' => 'Moving our online store after reading Hosting 101 cut checkout load times in half before our biggest holiday launch.',
        'name'  => 'Marcus Alvarez',
        'role'  => 'E-Commerce Founder · Austin',
        'tag'   => 'Verified Reader',
    ],
    [
        'quote' => 'Finally an independent hosting comparison site without cluttered charts or paid rankings. Clean, fast, and genuinely helpful.',
        'name'  => 'Kenji Takahashi',
        'role'  => 'Product Architect · Tokyo',
        'tag'   => 'Verified Reader',
    ],
];
?>

<!-- 1. HERO SECTION -->
<section class="h101-hero">
    <div class="h101-container h101-hero__grid">
        <div>
            <span class="h101-pill <?php echo $holiday ? 'h101-pill--gold' : 'h101-pill--evergreen'; ?>" data-hero-stagger="1">
                <?php echo h101_icon($holiday ? 'sparkle' : 'shield', 13); ?>
                <?php echo esc_html($holiday ? __('New Year 2027 Edition', 'hosting-101') : __('2027 Independent Hosting Guide', 'hosting-101')); ?>
            </span>

            <h1 class="h101-hero__title" data-hero-stagger="2">
                <?php echo esc_html($hero_headline); ?>
            </h1>

            <p class="h101-hero__lead" data-hero-stagger="3">
                <?php echo esc_html($hero_sub); ?>
            </p>

            <div class="h101-hero__actions" data-hero-stagger="4">
                <a href="<?php echo esc_url(h101_page_url('compare')); ?>" class="h101-btn h101-btn--primary h101-btn--lg">
                    <?php esc_html_e('Compare Top Hosts', 'hosting-101'); ?>
                    <?php echo h101_icon('arrow-right', 16); ?>
                </a>
                <a href="<?php echo esc_url(h101_page_url('benchmarks')); ?>" class="h101-btn h101-btn--secondary h101-btn--lg">
                    <?php esc_html_e('View 2027 Speed Lab', 'hosting-101'); ?>
                </a>
            </div>

            <div class="h101-hero__proof" data-hero-stagger="4">
                <div class="h101-proof-item">
                    <strong data-counter="99.99" data-decimals="2" data-suffix="%">99.99%</strong>
                    <span><?php esc_html_e('Top Verified Uptime', 'hosting-101'); ?></span>
                </div>
                <div class="h101-proof-item">
                    <strong data-counter="94" data-decimals="0" data-suffix=" ms">94 ms</strong>
                    <span><?php esc_html_e('Median Speed', 'hosting-101'); ?></span>
                </div>
                <div class="h101-proof-item">
                    <strong data-counter="14" data-decimals="0" data-suffix="k+">14k+</strong>
                    <span><?php esc_html_e('Monthly Readers', 'hosting-101'); ?></span>
                </div>
            </div>
        </div>

        <div>
            <?php get_template_part('template-parts/hero-dashboard'); ?>
        </div>
    </div>
</section>

<!-- 2. SERENE EDITORIAL TRUST STRIP -->
<div class="h101-trust-strip">
    <div class="h101-container h101-trust-strip__inner">
        <span class="h101-trust-item"><?php echo h101_icon('shield', 16); ?> <?php esc_html_e('100% Independent Audits', 'hosting-101'); ?></span>
        <span class="h101-trust-item"><?php echo h101_icon('globe', 16); ?> <?php esc_html_e('3-Continent Speed Monitoring', 'hosting-101'); ?></span>
        <span class="h101-trust-item"><?php echo h101_icon('check-circle', 16); ?> <?php esc_html_e('Transparent Renewal Pricing', 'hosting-101'); ?></span>
        <span class="h101-trust-item"><?php echo h101_icon('zap', 16); ?> <?php esc_html_e('Updated Weekly for 2027', 'hosting-101'); ?></span>
    </div>
</div>

<!-- 3. INTERACTIVE HOSTING CATEGORIES & PLAN CARDS -->
<section class="h101-section" id="plans">
    <div class="h101-container">
        <div class="h101-section-head h101-section-head--row" data-reveal>
            <div>
                <span class="h101-pill <?php echo $holiday ? 'h101-pill--gold' : ''; ?>">
                    <?php esc_html_e('Top 2027 Picks', 'hosting-101'); ?>
                </span>
                <h2 class="h101-section-title" style="margin-top:14px;">
                    <?php esc_html_e('Compare Hosting Plans Clearly', 'hosting-101'); ?>
                </h2>
            </div>
            <p class="h101-section-lead">
                <?php esc_html_e('Filter by hosting type and toggle annual vs. monthly billing to see real introductory and renewal costs.', 'hosting-101'); ?>
            </p>
        </div>

        <div class="h101-controls-bar" data-reveal>
            <div class="h101-tabs" data-category-tabs role="tablist" aria-label="<?php esc_attr_e('Hosting Categories', 'hosting-101'); ?>">
                <span class="h101-tabs__indicator" aria-hidden="true"></span>
                <button type="button" class="h101-tab is-active" role="tab" aria-selected="true" data-cat-filter="all"><?php esc_html_e('All Top Picks', 'hosting-101'); ?></button>
                <button type="button" class="h101-tab" role="tab" aria-selected="false" data-cat-filter="shared"><?php esc_html_e('Shared', 'hosting-101'); ?></button>
                <button type="button" class="h101-tab" role="tab" aria-selected="false" data-cat-filter="managed-wordpress"><?php esc_html_e('Managed WordPress', 'hosting-101'); ?></button>
                <button type="button" class="h101-tab" role="tab" aria-selected="false" data-cat-filter="cloud"><?php esc_html_e('Cloud', 'hosting-101'); ?></button>
                <button type="button" class="h101-tab" role="tab" aria-selected="false" data-cat-filter="vps"><?php esc_html_e('VPS', 'hosting-101'); ?></button>
            </div>

            <div class="h101-billing-toggle">
                <span style="color:var(--h101-ink-muted);"><?php esc_html_e('Monthly', 'hosting-101'); ?></span>
                <button type="button" class="h101-switch" id="h101-billing-switch" role="switch" aria-checked="true" aria-label="<?php esc_attr_e('Toggle Annual Billing', 'hosting-101'); ?>">
                    <span class="h101-switch__knob"></span>
                </button>
                <span><?php esc_html_e('Annual', 'hosting-101'); ?></span>
                <span class="h101-pill h101-pill--gold" style="font-size:0.72rem;padding:3px 9px;"><?php esc_html_e('Save up to 78%', 'hosting-101'); ?></span>
            </div>
        </div>

        <div class="h101-cards-grid" id="h101-plans-grid">
            <?php foreach (array_slice($providers, 0, 6) as $provider) : ?>
                <?php get_template_part('template-parts/provider-card', null, ['provider' => $provider]); ?>
            <?php endforeach; ?>
        </div>

        <div style="text-align:center;margin-top:40px;">
            <a href="<?php echo esc_url(h101_page_url('compare')); ?>" class="h101-btn h101-btn--secondary">
                <?php esc_html_e('Open Full Side-by-Side Comparison', 'hosting-101'); ?>
                <?php echo h101_icon('arrow-right', 15); ?>
            </a>
        </div>
    </div>
</section>

<!-- 4. INTERACTIVE SPEED & BENCHMARK EXPLORER -->
<section class="h101-section h101-section--alt" id="benchmarks">
    <div class="h101-container">
        <div class="h101-section-head h101-section-head--row" data-reveal>
            <div>
                <span class="h101-pill h101-pill--evergreen">
                    <span class="h101-dot"></span> <?php esc_html_e('Live Speed Data', 'hosting-101'); ?>
                </span>
                <h2 class="h101-section-title" style="margin-top:14px;">
                    <?php esc_html_e('2027 Global Performance Benchmarks', 'hosting-101'); ?>
                </h2>
            </div>
            <p class="h101-section-lead">
                <?php esc_html_e('Switch continents and metrics to see how each provider performs under real global traffic.', 'hosting-101'); ?>
            </p>
        </div>

        <div class="h101-bm-shell" data-benchmark-explorer data-benchmarks="<?php echo esc_attr((string) wp_json_encode($benchmarks)); ?>" data-reveal>
            <div class="h101-bm-toolbar">
                <div class="h101-segmented" data-bm-regions role="tablist" aria-label="<?php esc_attr_e('Test Region', 'hosting-101'); ?>">
                    <button type="button" class="is-active" data-region="us"><?php esc_html_e('North America', 'hosting-101'); ?></button>
                    <button type="button" data-region="eu"><?php esc_html_e('Europe', 'hosting-101'); ?></button>
                    <button type="button" data-region="ap"><?php esc_html_e('Asia Pacific', 'hosting-101'); ?></button>
                </div>

                <div class="h101-segmented" data-bm-metrics role="tablist" aria-label="<?php esc_attr_e('Benchmark Metric', 'hosting-101'); ?>">
                    <button type="button" class="is-active" data-metric="ttfb"><?php esc_html_e('Response Time', 'hosting-101'); ?></button>
                    <button type="button" data-metric="lcp"><?php esc_html_e('Page Load', 'hosting-101'); ?></button>
                    <button type="button" data-metric="users"><?php esc_html_e('Traffic Capacity', 'hosting-101'); ?></button>
                    <button type="button" data-metric="uptime"><?php esc_html_e('Uptime', 'hosting-101'); ?></button>
                </div>
            </div>

            <div class="h101-bm-layout">
                <div class="h101-bm-bars" data-bm-bars></div>

                <div class="h101-bm-curve-card">
                    <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;margin-bottom:16px;">
                        <strong style="font-size:0.95rem;color:var(--h101-ink);" data-bm-curve-title>Response Time · North America</strong>
                        <span class="h101-pill h101-pill--gold" style="font-size:0.7rem;padding:3px 9px;" data-bm-direction>Lower is faster</span>
                    </div>
                    <svg class="h101-bm-svg" viewBox="0 0 360 175" style="width:100%;height:auto;" aria-label="<?php esc_attr_e('Performance trend curve', 'hosting-101'); ?>">
                        <defs>
                            <linearGradient id="h101CurveFill" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#C6A14A" stop-opacity="0.26"/>
                                <stop offset="100%" stop-color="#C6A14A" stop-opacity="0"/>
                            </linearGradient>
                        </defs>
                        <line x1="20" y1="35" x2="345" y2="35" stroke="#E2E8F0" stroke-dasharray="3 4"/>
                        <line x1="20" y1="85" x2="345" y2="85" stroke="#E2E8F0" stroke-dasharray="3 4"/>
                        <line x1="20" y1="135" x2="345" y2="135" stroke="#E2E8F0" stroke-dasharray="3 4"/>
                        <path data-bm-area d="M 20 120 Q 90 112, 160 102 T 345 64 L 345 155 L 20 155 Z" fill="url(#h101CurveFill)"/>
                        <path data-bm-path d="M 20 120 Q 90 112, 160 102 T 345 64" fill="none" stroke="#B08A30" stroke-width="2.75" stroke-linecap="round"/>
                        <g data-bm-dots></g>
                    </svg>
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-top:14px;font-size:0.8rem;color:var(--h101-ink-muted);">
                        <span><?php esc_html_e('Leader:', 'hosting-101'); ?> <strong style="color:var(--h101-ink);" data-bm-leader>Rocket.net</strong></span>
                        <a href="<?php echo esc_url(h101_page_url('benchmarks')); ?>" style="color:var(--h101-ink);font-weight:600;"><?php esc_html_e('Full Report', 'hosting-101'); ?> &rarr;</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 5. SERENE 3-PILLAR EDITORIAL STANDARDS -->
<section class="h101-section">
    <div class="h101-container">
        <div class="h101-section-head" data-reveal>
            <span class="h101-pill"><?php esc_html_e('Why Hosting 101', 'hosting-101'); ?></span>
            <h2 class="h101-section-title"><?php esc_html_e('Independent Testing. Zero Guesswork.', 'hosting-101'); ?></h2>
        </div>

        <div class="h101-bento">
            <div class="h101-bento__card" data-spotlight data-reveal>
                <div>
                    <span class="h101-pill h101-pill--evergreen"><span class="h101-dot h101-pulse"></span> 365-Day Monitoring</span>
                    <h3 style="margin-top:16px;font-size:1.3rem;"><?php esc_html_e('Continuous Uptime', 'hosting-101'); ?></h3>
                    <p style="margin-top:8px;font-size:0.93rem;color:var(--h101-ink-muted);"><?php esc_html_e('Every provider is checked every 15 minutes across North America, Europe, and Asia so short outages never hide.', 'hosting-101'); ?></p>
                </div>
                <div class="h101-uptime-bars" aria-hidden="true">
                    <?php foreach ([92, 99, 96, 100, 99, 97, 100, 95, 100, 99, 98, 100, 99, 97, 100, 100] as $h) : ?>
                        <span style="height:<?php echo esc_attr((string) $h); ?>%;"></span>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="h101-bento__card" data-spotlight data-reveal data-reveal-delay="1">
                <div>
                    <span class="h101-pill h101-pill--gold"><?php echo h101_icon('award', 12); ?> Reader First</span>
                    <h3 style="margin-top:16px;font-size:1.3rem;"><?php esc_html_e('No Paid Rankings', 'hosting-101'); ?></h3>
                    <p style="margin-top:8px;font-size:0.93rem;color:var(--h101-ink-muted);"><?php esc_html_e('We buy every plan anonymously like a regular customer. Scores are driven purely by verified speed and stability.', 'hosting-101'); ?></p>
                </div>
                <div style="display:flex;align-items:center;justify-content:space-between;padding-top:14px;border-top:1px solid var(--h101-border);font-size:0.84rem;">
                    <span style="color:var(--h101-ink-muted);"><?php esc_html_e('Sponsored slots', 'hosting-101'); ?></span>
                    <strong class="h101-mono" style="color:var(--h101-evergreen);">0 / 8 Hosts</strong>
                </div>
            </div>

            <div class="h101-bento__card" data-spotlight data-reveal data-reveal-delay="2">
                <div>
                    <span class="h101-pill"><?php echo h101_icon('check-circle', 12); ?> Clear Billing</span>
                    <h3 style="margin-top:16px;font-size:1.3rem;"><?php esc_html_e('Honest Renewals', 'hosting-101'); ?></h3>
                    <p style="margin-top:8px;font-size:0.93rem;color:var(--h101-ink-muted);"><?php esc_html_e('We display introductory discounts right next to long-term renewal rates so you never face surprise invoices.', 'hosting-101'); ?></p>
                </div>
                <div style="display:flex;align-items:center;justify-content:space-between;padding-top:14px;border-top:1px solid var(--h101-border);font-size:0.84rem;">
                    <span style="color:var(--h101-ink-muted);"><?php esc_html_e('Price transparency', 'hosting-101'); ?></span>
                    <strong class="h101-mono" style="color:var(--h101-ink);">100% Audited</strong>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 6. 3-STEP INTERACTIVE HOST FINDER -->
<section class="h101-section h101-section--alt" id="stack-finder">
    <div class="h101-container">
        <div class="h101-section-head h101-section-head--center" data-reveal>
            <span class="h101-pill h101-pill--gold"><?php echo h101_icon('sliders', 12); ?> Host Finder</span>
            <h2 class="h101-section-title"><?php esc_html_e('Find Your Ideal Host in 3 Steps', 'hosting-101'); ?></h2>
            <p class="h101-section-lead"><?php esc_html_e('Select your project and monthly traffic for an instant tailored recommendation.', 'hosting-101'); ?></p>
        </div>

        <div class="h101-stepper" data-stack-finder data-reveal>
            <div class="h101-step-list">
                <button type="button" class="h101-step-btn is-active" data-step-nav="1">
                    <span class="h101-step-num">01</span>
                    <span>
                        <strong style="display:block;font-size:1rem;color:var(--h101-ink);"><?php esc_html_e('Project Type', 'hosting-101'); ?></strong>
                        <span style="font-size:0.85rem;color:var(--h101-ink-muted);"><?php esc_html_e('Blog, online store, agency, or custom app.', 'hosting-101'); ?></span>
                    </span>
                </button>
                <button type="button" class="h101-step-btn" data-step-nav="2">
                    <span class="h101-step-num">02</span>
                    <span>
                        <strong style="display:block;font-size:1rem;color:var(--h101-ink);"><?php esc_html_e('Monthly Visitors', 'hosting-101'); ?></strong>
                        <span style="font-size:0.85rem;color:var(--h101-ink-muted);"><?php esc_html_e('Right-size capacity without overpaying.', 'hosting-101'); ?></span>
                    </span>
                </button>
                <button type="button" class="h101-step-btn" data-step-nav="3">
                    <span class="h101-step-num">03</span>
                    <span>
                        <strong style="display:block;font-size:1rem;color:var(--h101-ink);"><?php esc_html_e('Your Best Match', 'hosting-101'); ?></strong>
                        <span style="font-size:0.85rem;color:var(--h101-ink-muted);"><?php esc_html_e('Instant verified pick with transparent pricing.', 'hosting-101'); ?></span>
                    </span>
                </button>
            </div>

            <div class="h101-step-preview">
                <div data-step-panel="1" class="h101-step-enter">
                    <span class="h101-pill">Step 1 of 3</span>
                    <h3 style="margin-top:14px;font-size:1.45rem;"><?php esc_html_e('What are you launching?', 'hosting-101'); ?></h3>
                    <div class="h101-choice-grid" style="margin-top:22px;">
                        <button type="button" class="h101-choice-chip is-selected" data-pick-project="blog"><?php esc_html_e('Business Site or Blog', 'hosting-101'); ?></button>
                        <button type="button" class="h101-choice-chip" data-pick-project="woocommerce"><?php esc_html_e('Online Store', 'hosting-101'); ?></button>
                        <button type="button" class="h101-choice-chip" data-pick-project="agency"><?php esc_html_e('Client Agency Portfolio', 'hosting-101'); ?></button>
                        <button type="button" class="h101-choice-chip" data-pick-project="saas"><?php esc_html_e('High-Traffic Web App', 'hosting-101'); ?></button>
                    </div>
                </div>

                <div data-step-panel="2" hidden>
                    <span class="h101-pill">Step 2 of 3</span>
                    <h3 style="margin-top:14px;font-size:1.45rem;"><?php esc_html_e('Estimated monthly visits?', 'hosting-101'); ?></h3>
                    <div class="h101-choice-grid" style="margin-top:22px;">
                        <button type="button" class="h101-choice-chip is-selected" data-pick-traffic="starter">Under 25,000 / mo</button>
                        <button type="button" class="h101-choice-chip" data-pick-traffic="growth">25,000 – 150,000 / mo</button>
                        <button type="button" class="h101-choice-chip" data-pick-traffic="scale">150,000 – 1M / mo</button>
                        <button type="button" class="h101-choice-chip" data-pick-traffic="enterprise">1M+ / High Scale</button>
                    </div>
                </div>

                <div data-step-panel="3" hidden>
                    <span class="h101-pill h101-pill--evergreen"><span class="h101-dot"></span> Tailored 2027 Match</span>
                    <h3 style="margin-top:14px;font-size:1.5rem;" data-match-title>Hostinger Business NVMe</h3>
                    <p style="margin-top:8px;color:var(--h101-ink-muted);" data-match-desc>Fast global speed, generous NVMe storage, and effortless management at the best annual value.</p>
                    <div class="h101-specs-strip" style="margin-top:22px;margin-bottom:0;border-bottom:0;padding-bottom:0;">
                        <div class="h101-spec-mini"><strong data-match-price>$2.99/mo</strong><span>Annual Rate</span></div>
                        <div class="h101-spec-mini"><strong data-match-ttfb>112 ms</strong><span>Avg Speed</span></div>
                        <div class="h101-spec-mini"><strong data-match-tier>Shared NVMe</strong><span>Best Tier</span></div>
                    </div>
                </div>

                <div style="display:flex;justify-content:space-between;align-items:center;padding-top:18px;border-top:1px solid var(--h101-border);">
                    <button type="button" class="h101-btn h101-btn--ghost h101-btn--sm" data-step-prev>&larr; <?php esc_html_e('Back', 'hosting-101'); ?></button>
                    <button type="button" class="h101-btn h101-btn--primary h101-btn--sm" data-step-next><?php esc_html_e('Continue', 'hosting-101'); ?> &rarr;</button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 7. 101 GUIDES PREVIEW -->
<section class="h101-section" id="guides">
    <div class="h101-container">
        <div class="h101-section-head h101-section-head--row" data-reveal>
            <div>
                <span class="h101-pill"><?php echo h101_icon('book', 13); ?> 101 Learning Hub</span>
                <h2 class="h101-section-title" style="margin-top:14px;"><?php esc_html_e('Essential Hosting Guides', 'hosting-101'); ?></h2>
            </div>
            <a href="<?php echo esc_url(h101_guides_url()); ?>" class="h101-btn h101-btn--secondary h101-btn--sm">
                <?php esc_html_e('View All Guides', 'hosting-101'); ?> <?php echo h101_icon('arrow-right', 14); ?>
            </a>
        </div>

        <div class="h101-guides-grid">
            <?php foreach ($recent_guides as $i => $guide_post) : ?>
                <?php get_template_part('template-parts/guide-card', null, ['post' => $guide_post, 'index' => $i + 1]); ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 8. READER TESTIMONIALS -->
<section class="h101-section h101-section--alt">
    <div class="h101-container">
        <div class="h101-section-head h101-section-head--center" data-reveal>
            <span class="h101-pill"><?php esc_html_e('Community', 'hosting-101'); ?></span>
            <h2 class="h101-section-title"><?php esc_html_e('Trusted by Builders Worldwide', 'hosting-101'); ?></h2>
        </div>

        <div class="h101-reviews-grid">
            <?php foreach ($reviews as $idx => $rev) : ?>
                <blockquote class="h101-review-card" style="margin:0;" data-reveal data-reveal-delay="<?php echo esc_attr((string) ($idx + 1)); ?>">
                    <span class="h101-stars" aria-label="5 out of 5 stars">
                        <?php echo str_repeat(h101_icon('star', 14), 5); ?>
                    </span>
                    <p style="font-size:0.96rem;color:var(--h101-ink-body);flex:1;line-height:1.65;">&ldquo;<?php echo esc_html($rev['quote']); ?>&rdquo;</p>
                    <footer style="padding-top:14px;border-top:1px solid var(--h101-border);">
                        <strong style="display:block;font-size:0.92rem;color:var(--h101-ink);"><?php echo esc_html($rev['name']); ?></strong>
                        <span style="font-size:0.8rem;color:var(--h101-ink-muted);"><?php echo esc_html($rev['role']); ?></span>
                    </footer>
                </blockquote>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 9. INTERACTIVE FAQ ACCORDION -->
<?php get_template_part('template-parts/faq-section'); ?>

<!-- 10. REFINED CLOSING CTA -->
<section class="h101-section h101-section--compact">
    <div class="h101-container">
        <div class="h101-cta-banner" data-reveal>
            <span class="h101-pill <?php echo $holiday ? 'h101-pill--gold' : 'h101-pill--evergreen'; ?>">
                <?php echo h101_icon('sparkle', 13); ?>
                <?php echo esc_html($holiday ? __('New Year 2027 Verified Deals', 'hosting-101') : __('2027 Hosting Matrix', 'hosting-101')); ?>
            </span>
            <h2 class="h101-section-title" style="max-width:20ch;">
                <?php esc_html_e('Launch Faster in 2027.', 'hosting-101'); ?>
            </h2>
            <p class="h101-section-lead">
                <?php esc_html_e('Compare verified speed benchmarks, check real renewal costs, and claim seasonal savings with confidence.', 'hosting-101'); ?>
            </p>
            <div style="display:flex;flex-wrap:wrap;gap:12px;justify-content:center;margin-top:8px;">
                <a href="<?php echo esc_url(h101_page_url('deals')); ?>" class="h101-btn <?php echo $holiday ? 'h101-btn--gold' : 'h101-btn--primary'; ?> h101-btn--lg">
                    <?php esc_html_e('Explore 2027 Deals', 'hosting-101'); ?>
                    <?php echo h101_icon('arrow-right', 16); ?>
                </a>
                <a href="<?php echo esc_url(h101_page_url('compare')); ?>" class="h101-btn h101-btn--secondary h101-btn--lg">
                    <?php esc_html_e('Compare All Hosts', 'hosting-101'); ?>
                </a>
            </div>
        </div>
    </div>
</section>

<?php
get_footer();
