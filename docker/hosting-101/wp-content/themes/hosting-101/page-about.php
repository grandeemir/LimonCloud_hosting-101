<?php
/**
 * Template Name: About Hosting 101
 * Clean Editorial Mission & Independence Pledge.
 *
 * @package Hosting101
 */

declare(strict_types=1);

get_header();

$milestones = [
    ['year' => '2024', 'title' => 'Independent Testing Lab', 'desc' => 'Began purchasing standard retail plans across top web hosts to verify real-world speed objectively.'],
    ['year' => '2025', 'title' => 'Global Speed Monitoring', 'desc' => 'Expanded automated speed and uptime monitoring across North America, Europe, and Asia Pacific.'],
    ['year' => '2026', 'title' => 'Renewal Price Audits', 'desc' => 'Introduced upfront introductory vs. renewal rate verification on every comparison table.'],
    ['year' => '2027', 'title' => 'The 2027 Benchmark Edition', 'desc' => 'Refined our side-by-side matrix and 101 Guides hub to help builders launch faster in minutes.'],
];
?>

<section class="h101-section h101-section--compact" style="border-bottom:1px solid var(--h101-border);">
    <div class="h101-container">
        <span class="h101-pill h101-pill--evergreen"><?php echo h101_icon('shield', 13); ?> Independent Research</span>
        <h1 class="h101-hero__title" style="font-size:clamp(2.1rem,3.8vw,3.1rem);max-width:20ch;">
            <?php esc_html_e('Built for Clarity in a Noisy Hosting Market.', 'hosting-101'); ?>
        </h1>
        <p class="h101-hero__lead">
            <?php esc_html_e('Hosting 101 helps founders, creators, and teams choose reliable web hosting using independent speed data and transparent pricing.', 'hosting-101'); ?>
        </p>
    </div>
</section>

<section class="h101-section">
    <div class="h101-container">
        <div class="h101-section-head" data-reveal>
            <span class="h101-pill h101-pill--gold">Our Story</span>
            <h2 class="h101-section-title"><?php esc_html_e('How Hosting 101 Evolved', 'hosting-101'); ?></h2>
        </div>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:20px;">
            <?php foreach ($milestones as $i => $m) : ?>
                <div class="h101-bento__card" data-spotlight data-reveal data-reveal-delay="<?php echo esc_attr((string) min(3, $i + 1)); ?>">
                    <div>
                        <span class="h101-pill h101-pill--gold h101-mono"><?php echo esc_html($m['year']); ?></span>
                        <h3 style="margin-top:16px;font-size:1.2rem;"><?php echo esc_html($m['title']); ?></h3>
                        <p style="margin-top:8px;font-size:0.9rem;color:var(--h101-ink-muted);"><?php echo esc_html($m['desc']); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="h101-bm-shell" id="disclosure" style="margin-top:44px;" data-reveal>
            <h2 style="font-size:1.45rem;"><?php esc_html_e('Editorial Independence & Disclosure', 'hosting-101'); ?></h2>
            <p style="margin-top:10px;color:var(--h101-ink-muted);max-width:74ch;">
                <?php esc_html_e('Some outbound links on hosting-101.com may earn a standard referral commission at zero extra cost to you. Commissions never influence rankings, scores, or recommendations—every host is evaluated solely on measured speed, reliability, and pricing clarity.', 'hosting-101'); ?>
            </p>
        </div>
    </div>
</section>

<?php
get_footer();
