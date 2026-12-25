<?php
/**
 * Streamlined Luxury Hosting Provider Card (Perfectly Aligned, Zero Clipped Ribbons)
 *
 * @var array<string, mixed> $args['provider']
 * @package Hosting101
 */

declare(strict_types=1);

$p = $args['provider'] ?? null;
if (!is_array($p)) {
    return;
}

$is_featured = !empty($p['editors_choice']);
$cats_attr   = implode(' ', (array) ($p['categories'] ?? ['shared']));
$holiday     = h101_is_holiday_enabled();
?>
<article class="h101-provider-card <?php echo $is_featured ? 'is-featured h101-glint' : ''; ?>"
         data-provider-card
         data-spotlight
         data-categories="<?php echo esc_attr($cats_attr); ?>"
         data-price-annual="<?php echo esc_attr(number_format((float) $p['price_annual'], 2, '.', '')); ?>"
         data-price-monthly="<?php echo esc_attr(number_format((float) $p['price_monthly'], 2, '.', '')); ?>"
         data-price-renewal="<?php echo esc_attr(number_format((float) $p['renewal_price'], 2, '.', '')); ?>">

    <!-- Clean Single Top Badge Row (Inside Card — Never Clipped, Uniform Height Across All Cards) -->
    <div class="h101-provider-card__tagrow">
        <?php if ($is_featured) : ?>
            <span class="h101-pill h101-pill--gold" style="font-size:0.72rem;padding:4px 10px;">
                <?php echo h101_icon('sparkle', 12); ?>
                <?php esc_html_e("2027 Editor's Choice", 'hosting-101'); ?>
            </span>
        <?php else : ?>
            <span class="h101-pill" style="font-size:0.72rem;padding:4px 10px;color:var(--h101-ink-muted);">
                <?php echo esc_html((string) $p['pro_chip']); ?>
            </span>
        <?php endif; ?>

        <span class="h101-score-badge" title="<?php esc_attr_e('Hosting 101 Rating', 'hosting-101'); ?>">
            <?php echo h101_icon('star', 13); ?>
            <?php echo esc_html(number_format((float) $p['rating'], 1)); ?>
        </span>
    </div>

    <div class="h101-provider-card__head">
        <div>
            <h3 class="h101-provider-card__name"><?php echo esc_html((string) $p['name']); ?></h3>
            <p class="h101-provider-card__plan"><?php echo esc_html((string) $p['plan_name']); ?></p>
        </div>
        <?php if ($holiday && !empty($p['deal_badge'])) : ?>
            <span style="font-size:0.74rem;font-weight:600;color:var(--h101-gold-ink);white-space:nowrap;">
                <?php echo esc_html((string) $p['deal_badge']); ?>
            </span>
        <?php endif; ?>
    </div>

    <div class="h101-price-box">
        <div class="h101-price-line">
            <span class="h101-price-value" data-price-display data-usd="<?php echo esc_attr(number_format((float) $p['price_annual'], 2, '.', '')); ?>">
                $<?php echo esc_html(number_format((float) $p['price_annual'], 2)); ?>
            </span>
            <span class="h101-price-period">/mo</span>
        </div>
        <p class="h101-price-meta" data-billing-note>
            <?php esc_html_e('Annual billing · Renews at', 'hosting-101'); ?>
            <span data-price-display data-usd="<?php echo esc_attr(number_format((float) $p['renewal_price'], 2, '.', '')); ?>">$<?php echo esc_html(number_format((float) $p['renewal_price'], 2)); ?>/mo</span>
        </p>
    </div>

    <div class="h101-specs-strip">
        <div class="h101-spec-mini">
            <strong><?php echo esc_html((string) $p['ttfb_ms']); ?> ms</strong>
            <span><?php esc_html_e('Speed', 'hosting-101'); ?></span>
        </div>
        <div class="h101-spec-mini">
            <strong><?php echo esc_html(number_format((float) $p['uptime'], 2)); ?>%</strong>
            <span><?php esc_html_e('Uptime', 'hosting-101'); ?></span>
        </div>
        <div class="h101-spec-mini">
            <strong><?php echo esc_html((string) $p['lcp_s']); ?>s</strong>
            <span><?php esc_html_e('Load', 'hosting-101'); ?></span>
        </div>
    </div>

    <ul class="h101-feature-list">
        <?php foreach (array_slice((array) ($p['features'] ?? []), 0, 4) as $feat) : ?>
            <li>
                <?php echo h101_icon('check', 15); ?>
                <span><?php echo esc_html((string) $feat); ?></span>
            </li>
        <?php endforeach; ?>
    </ul>

    <a href="<?php echo esc_url((string) $p['permalink']); ?>" class="h101-btn <?php echo $is_featured ? 'h101-btn--gold' : 'h101-btn--primary'; ?> h101-btn--full">
        <?php esc_html_e('View Full Review', 'hosting-101'); ?>
        <?php echo h101_icon('arrow-right', 15); ?>
    </a>
</article>
