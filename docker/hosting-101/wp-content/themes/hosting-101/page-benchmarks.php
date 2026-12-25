<?php
/**
 * Template Name: Benchmarks & Methodology
 * Clean 2027 Performance Lab with interactive regional charts & transparent methodology.
 *
 * @package Hosting101
 */

declare(strict_types=1);

get_header();
$benchmarks = h101_get_benchmarks();
$summary_json = wp_json_encode([
    'source'  => 'hosting-101.com 2027 Speed Benchmarks',
    'regions' => ['North America', 'Europe', 'Asia Pacific'],
    'results' => $benchmarks,
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
?>

<section class="h101-section h101-section--compact" style="border-bottom:1px solid var(--h101-border);">
    <div class="h101-container">
        <span class="h101-pill h101-pill--evergreen"><span class="h101-dot h101-pulse"></span> Updated Weekly</span>
        <h1 class="h101-hero__title" style="font-size:clamp(2.1rem,3.8vw,3.1rem);max-width:20ch;">
            <?php esc_html_e('2027 Global Speed Benchmarks', 'hosting-101'); ?>
        </h1>
        <p class="h101-hero__lead">
            <?php esc_html_e('Real-world response speed, page load times, and traffic capacity measured independently across three continents.', 'hosting-101'); ?>
        </p>
    </div>
</section>

<section class="h101-section h101-section--compact">
    <div class="h101-container">
        <div class="h101-bm-shell" data-benchmark-explorer data-benchmarks="<?php echo esc_attr((string) wp_json_encode($benchmarks)); ?>">
            <div class="h101-bm-toolbar">
                <div class="h101-segmented" data-bm-regions>
                    <button type="button" class="is-active" data-region="us"><?php esc_html_e('North America', 'hosting-101'); ?></button>
                    <button type="button" data-region="eu"><?php esc_html_e('Europe', 'hosting-101'); ?></button>
                    <button type="button" data-region="ap"><?php esc_html_e('Asia Pacific', 'hosting-101'); ?></button>
                </div>
                <div class="h101-segmented" data-bm-metrics>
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
                        <strong data-bm-curve-title>Response Time · North America</strong>
                        <span class="h101-pill h101-pill--gold" style="font-size:0.7rem;" data-bm-direction>Lower is faster</span>
                    </div>
                    <svg class="h101-bm-svg" viewBox="0 0 360 175" style="width:100%;height:auto;">
                        <defs>
                            <linearGradient id="h101LabFill" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#0F5132" stop-opacity="0.22"/>
                                <stop offset="100%" stop-color="#0F5132" stop-opacity="0"/>
                            </linearGradient>
                        </defs>
                        <line x1="20" y1="35" x2="345" y2="35" stroke="#E2E8F0" stroke-dasharray="3 4"/>
                        <line x1="20" y1="85" x2="345" y2="85" stroke="#E2E8F0" stroke-dasharray="3 4"/>
                        <line x1="20" y1="135" x2="345" y2="135" stroke="#E2E8F0" stroke-dasharray="3 4"/>
                        <path data-bm-area d="M 20 120 Q 90 112, 160 102 T 345 64 L 345 155 L 20 155 Z" fill="url(#h101LabFill)"/>
                        <path data-bm-path d="M 20 120 Q 90 112, 160 102 T 345 64" fill="none" stroke="#0F5132" stroke-width="2.75" stroke-linecap="round"/>
                        <g data-bm-dots></g>
                    </svg>
                    <p style="margin-top:14px;font-size:0.82rem;color:var(--h101-ink-muted);">
                        <?php esc_html_e('Leader:', 'hosting-101'); ?> <strong style="color:var(--h101-ink);" data-bm-leader>Rocket.net</strong>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="h101-section h101-section--alt" id="methodology">
    <div class="h101-container">
        <div class="h101-bento" style="grid-template-columns:repeat(2,minmax(0,1fr));">
            <div class="h101-bento__card" data-reveal>
                <div>
                    <span class="h101-pill">How We Measure</span>
                    <h2 style="margin-top:14px;font-size:1.5rem;"><?php esc_html_e('Identical Tests Across Every Host', 'hosting-101'); ?></h2>
                    <ul class="h101-feature-list" style="margin-top:18px;margin-bottom:0;">
                        <li><?php echo h101_icon('check', 16); ?><span>Every plan is purchased anonymously at standard retail pricing.</span></li>
                        <li><?php echo h101_icon('check', 16); ?><span>Identical test websites are monitored every 15 minutes year-round.</span></li>
                        <li><?php echo h101_icon('check', 16); ?><span>Global probes record response time across Americas, Europe, and Asia.</span></li>
                        <li><?php echo h101_icon('check', 16); ?><span>Sustained traffic ramps test real capacity without slowdowns.</span></li>
                    </ul>
                </div>
            </div>

            <div class="h101-bento__card" data-reveal data-reveal-delay="1">
                <div>
                    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;">
                        <span class="h101-pill h101-pill--gold">Export Dataset</span>
                        <button type="button" class="h101-btn h101-btn--secondary h101-btn--sm" data-copy-text="<?php echo esc_attr((string) $summary_json); ?>">
                            <?php echo h101_icon('copy', 14); ?> <?php esc_html_e('Copy Summary', 'hosting-101'); ?>
                        </button>
                    </div>
                    <p style="margin-top:14px;font-size:0.92rem;color:var(--h101-ink-muted);">
                        <?php esc_html_e('Download or copy our clean 2027 regional dataset to share with your team or compare against your current host.', 'hosting-101'); ?>
                    </p>
                    <pre style="margin-top:16px;max-height:185px;overflow:auto;padding:16px;border-radius:var(--h101-radius-sm);background:#0B1220;color:#E2E8F0;font-family:var(--h101-font-mono);font-size:0.76rem;"><code><?php echo esc_html((string) $summary_json); ?></code></pre>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
get_footer();
