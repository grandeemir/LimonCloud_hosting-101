<?php
/**
 * Template Name: New Year 2027 Deals
 * Curated Holiday Deals Showcase + Interactive Traffic & Savings Estimator Slider.
 *
 * @package Hosting101
 */

declare(strict_types=1);

get_header();
$providers = h101_get_providers();
$holiday   = h101_is_holiday_enabled();
?>

<section class="h101-section h101-section--compact" style="border-bottom:1px solid var(--h101-gold-border);background:linear-gradient(180deg,#FCF8EE 0%,#FFFFFF 100%);">
    <div class="h101-container">
        <span class="h101-pill h101-pill--gold">
            <?php echo h101_icon('sparkle', 13); ?>
            <?php echo esc_html($holiday ? __('New Year 2027 Verified Deals', 'hosting-101') : __('Verified Annual Hosting Deals', 'hosting-101')); ?>
        </span>
        <h1 class="h101-hero__title" style="font-size:clamp(2.1rem,3.8vw,3.15rem);max-width:20ch;">
            <?php esc_html_e('Verified 2027 Hosting Offers.', 'hosting-101'); ?>
        </h1>
        <p class="h101-hero__lead">
            <?php esc_html_e('Estimate the right tier for your monthly traffic and compare genuine seasonal savings with transparent renewals.', 'hosting-101'); ?>
        </p>
    </div>
</section>

<!-- Interactive Cost & Savings Estimator -->
<section class="h101-section h101-section--compact" id="estimator">
    <div class="h101-container">
        <div class="h101-bm-shell" data-cost-estimator>
            <div style="display:grid;grid-template-columns:1.08fr 0.92fr;gap:36px;align-items:center;">
                <div>
                    <span class="h101-pill h101-pill--evergreen"><?php echo h101_icon('sliders', 12); ?> Budget Estimator</span>
                    <h2 style="margin-top:14px;font-size:1.65rem;"><?php esc_html_e('Estimate Your Ideal Plan', 'hosting-101'); ?></h2>
                    <p style="margin-top:8px;color:var(--h101-ink-muted);font-size:0.94rem;">
                        <?php esc_html_e('Slide to match your expected monthly visitors and see the best-value tier for 2027.', 'hosting-101'); ?>
                    </p>

                    <div style="margin-top:28px;">
                        <div style="display:flex;justify-content:space-between;align-items:baseline;margin-bottom:10px;">
                            <label for="h101-traffic-slider" style="font-weight:600;color:var(--h101-ink);"><?php esc_html_e('Monthly Visitors', 'hosting-101'); ?></label>
                            <strong class="h101-mono" style="font-size:1.2rem;color:var(--h101-ink);" id="h101-traffic-readout">35,000 / mo</strong>
                        </div>
                        <input type="range" id="h101-traffic-slider" class="h101-range" min="1" max="5" step="1" value="2">
                        <div style="display:flex;justify-content:space-between;font-size:0.74rem;color:var(--h101-ink-muted);margin-top:6px;" class="h101-mono">
                            <span>10k</span><span>35k</span><span>120k</span><span>400k</span><span>1M+</span>
                        </div>
                    </div>
                </div>

                <div style="padding:28px;border-radius:var(--h101-radius-md);background:linear-gradient(155deg,#FFFFFF 0%,#FCF8EE 100%);border:1px solid var(--h101-gold-border);">
                    <span class="h101-pill h101-pill--gold" id="h101-est-tier">Recommended Tier</span>
                    <h3 style="margin-top:14px;font-size:1.45rem;" id="h101-est-provider">Hostinger Business NVMe</h3>
                    <p style="margin-top:6px;font-size:0.9rem;color:var(--h101-ink-muted);" id="h101-est-reason">Fast global speeds and generous NVMe capacity at the lowest verified annual cost.</p>

                    <div class="h101-specs-strip" style="margin-top:20px;margin-bottom:16px;padding-bottom:16px;">
                        <div class="h101-spec-mini"><strong id="h101-est-monthly">$2.99/mo</strong><span>2027 Deal</span></div>
                        <div class="h101-spec-mini"><strong id="h101-est-savings" style="color:var(--h101-evergreen);">$132/yr</strong><span>Est. Saved</span></div>
                        <div class="h101-spec-mini"><strong id="h101-est-stack">NVMe Edge</strong><span>Platform</span></div>
                    </div>

                    <a href="<?php echo esc_url(h101_page_url('compare')); ?>" class="h101-btn h101-btn--primary h101-btn--full">
                        <?php esc_html_e('Compare Full Matrix', 'hosting-101'); ?> <?php echo h101_icon('arrow-right', 15); ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Curated Deal Cards -->
<section class="h101-section h101-section--alt">
    <div class="h101-container">
        <div class="h101-section-head">
            <h2 class="h101-section-title"><?php esc_html_e('All Audited 2027 Promotions', 'hosting-101'); ?></h2>
        </div>

        <div class="h101-cards-grid">
            <?php foreach ($providers as $p) : ?>
                <article class="h101-provider-card <?php echo !empty($p['editors_choice']) ? 'is-featured h101-glint' : ''; ?>" data-spotlight>
                    <div class="h101-provider-card__tagrow">
                        <span class="h101-pill <?php echo !empty($p['editors_choice']) ? 'h101-pill--gold' : ''; ?>" style="font-size:0.72rem;padding:4px 10px;">
                            <?php echo esc_html((string) ($p['deal_badge'] ?: $p['pro_chip'])); ?>
                        </span>
                        <span class="h101-score-badge"><?php echo h101_icon('star', 13); ?> <?php echo esc_html(number_format((float) $p['rating'], 1)); ?></span>
                    </div>
                    <h3 class="h101-provider-card__name"><?php echo esc_html((string) $p['name']); ?></h3>
                    <p class="h101-provider-card__plan"><?php echo esc_html((string) $p['plan_name']); ?></p>
                    <div class="h101-price-box">
                        <div class="h101-price-line">
                            <span class="h101-price-value" data-price-display data-usd="<?php echo esc_attr(number_format((float) $p['price_annual'], 2, '.', '')); ?>">$<?php echo esc_html(number_format((float) $p['price_annual'], 2)); ?></span>
                            <span class="h101-price-period">/mo</span>
                        </div>
                        <p class="h101-price-meta">Regular <span data-price-display data-usd="<?php echo esc_attr(number_format((float) $p['price_monthly'], 2, '.', '')); ?>">$<?php echo esc_html(number_format((float) $p['price_monthly'], 2)); ?>/mo</span> &middot; Renews <span data-price-display data-usd="<?php echo esc_attr(number_format((float) $p['renewal_price'], 2, '.', '')); ?>">$<?php echo esc_html(number_format((float) $p['renewal_price'], 2)); ?>/mo</span></p>
                    </div>
                    <?php if (!empty($p['promo_code'])) : ?>
                        <button type="button" class="h101-btn h101-btn--secondary h101-btn--sm h101-btn--full" style="margin-bottom:10px;" data-copy-text="<?php echo esc_attr((string) $p['promo_code']); ?>">
                            <?php echo h101_icon('copy', 14); ?> Code: <span class="h101-mono"><?php echo esc_html((string) $p['promo_code']); ?></span>
                        </button>
                    <?php endif; ?>
                    <a href="<?php echo esc_url((string) $p['permalink']); ?>" class="h101-btn <?php echo !empty($p['editors_choice']) ? 'h101-btn--gold' : 'h101-btn--primary'; ?> h101-btn--full" style="margin-top:auto;">
                        <?php esc_html_e('View Full Review', 'hosting-101'); ?>
                    </a>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php
get_footer();
