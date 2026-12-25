<?php
/**
 * Template Name: Compare Hosts Matrix
 *
 * @package Hosting101
 */

declare(strict_types=1);

get_header();
$providers = h101_get_providers();
?>

<section class="h101-section h101-section--compact" style="border-bottom:1px solid var(--h101-border);">
    <div class="h101-container">
        <span class="h101-pill h101-pill--gold"><?php echo h101_icon('sliders', 13); ?> 2027 Comparison Matrix</span>
        <h1 class="h101-hero__title" style="font-size:clamp(2.1rem,3.8vw,3.1rem);max-width:22ch;">
            <?php esc_html_e('Compare Audited Web Hosting Side by Side.', 'hosting-101'); ?>
        </h1>
        <p class="h101-hero__lead">
            <?php esc_html_e('Filter by hosting type, free CDN, or daily backups—and sort by speed, rating, or price.', 'hosting-101'); ?>
        </p>
    </div>
</section>

<section class="h101-section h101-section--compact" data-compare-matrix>
    <div class="h101-container">
        <div class="h101-controls-bar">
            <div style="display:flex;flex-wrap:wrap;gap:10px;align-items:center;">
                <select id="h101-matrix-cat" class="h101-select-pill" aria-label="<?php esc_attr_e('Filter by hosting type', 'hosting-101'); ?>">
                    <option value="all"><?php esc_html_e('All Categories', 'hosting-101'); ?></option>
                    <option value="shared"><?php esc_html_e('Shared Hosting', 'hosting-101'); ?></option>
                    <option value="managed-wordpress"><?php esc_html_e('Managed WordPress', 'hosting-101'); ?></option>
                    <option value="cloud"><?php esc_html_e('Cloud Hosting', 'hosting-101'); ?></option>
                    <option value="vps"><?php esc_html_e('VPS', 'hosting-101'); ?></option>
                </select>

                <label class="h101-pill" style="cursor:pointer;">
                    <input type="checkbox" id="h101-filter-cdn"> <?php esc_html_e('Free CDN', 'hosting-101'); ?>
                </label>

                <label class="h101-pill" style="cursor:pointer;">
                    <input type="checkbox" id="h101-filter-backups"> <?php esc_html_e('Daily Backups', 'hosting-101'); ?>
                </label>
            </div>

            <div style="display:flex;align-items:center;gap:10px;">
                <label for="h101-matrix-sort" style="font-size:0.84rem;color:var(--h101-ink-muted);"><?php esc_html_e('Sort by:', 'hosting-101'); ?></label>
                <select id="h101-matrix-sort" class="h101-select-pill">
                    <option value="rating-desc"><?php esc_html_e('Highest Rating', 'hosting-101'); ?></option>
                    <option value="ttfb-asc"><?php esc_html_e('Fastest Response', 'hosting-101'); ?></option>
                    <option value="price-asc"><?php esc_html_e('Lowest Price', 'hosting-101'); ?></option>
                    <option value="users-desc"><?php esc_html_e('Highest Traffic Capacity', 'hosting-101'); ?></option>
                </select>
            </div>
        </div>

        <div class="h101-table-wrap">
            <table class="h101-matrix" id="h101-matrix-table">
                <thead>
                    <tr>
                        <th><?php esc_html_e('Provider', 'hosting-101'); ?></th>
                        <th><?php esc_html_e('Intro / Renewal', 'hosting-101'); ?></th>
                        <th><?php esc_html_e('Speed', 'hosting-101'); ?></th>
                        <th><?php esc_html_e('Uptime', 'hosting-101'); ?></th>
                        <th><?php esc_html_e('Storage', 'hosting-101'); ?></th>
                        <th><?php esc_html_e('Extras', 'hosting-101'); ?></th>
                        <th><?php esc_html_e('Rating', 'hosting-101'); ?></th>
                        <th><?php esc_html_e('Details', 'hosting-101'); ?></th>
                    </tr>
                </thead>
                <tbody id="h101-matrix-body">
                    <?php foreach ($providers as $idx => $p) :
                        $drawer_id = 'drawer-' . $idx;
                        $cats      = implode(' ', (array) $p['categories']);
                        ?>
                        <tr class="<?php echo !empty($p['editors_choice']) ? 'is-featured-row' : ''; ?>"
                            data-matrix-row
                            data-drawer="<?php echo esc_attr($drawer_id); ?>"
                            data-categories="<?php echo esc_attr($cats); ?>"
                            data-cdn="<?php echo !empty($p['free_cdn']) ? '1' : '0'; ?>"
                            data-backups="<?php echo !empty($p['daily_backups']) ? '1' : '0'; ?>"
                            data-rating="<?php echo esc_attr((string) $p['rating']); ?>"
                            data-ttfb="<?php echo esc_attr((string) $p['ttfb_ms']); ?>"
                            data-price="<?php echo esc_attr((string) $p['price_annual']); ?>"
                            data-users="<?php echo esc_attr((string) $p['concurrent_users']); ?>">
                            <td>
                                <strong style="color:var(--h101-ink);font-size:0.98rem;"><?php echo esc_html((string) $p['name']); ?></strong>
                                <?php if (!empty($p['editors_choice'])) : ?>
                                    <span class="h101-pill h101-pill--gold" style="font-size:0.66rem;padding:2px 7px;margin-left:6px;">2027 Pick</span>
                                <?php endif; ?>
                                <div style="font-size:0.8rem;color:var(--h101-ink-muted);"><?php echo esc_html((string) $p['plan_name']); ?></div>
                            </td>
                            <td>
                                <strong class="h101-mono" data-price-display data-usd="<?php echo esc_attr(number_format((float) $p['price_annual'], 2, '.', '')); ?>">$<?php echo esc_html(number_format((float) $p['price_annual'], 2)); ?>/mo</strong>
                                <div style="font-size:0.75rem;color:var(--h101-ink-muted);">Renews <span data-price-display data-usd="<?php echo esc_attr(number_format((float) $p['renewal_price'], 2, '.', '')); ?>">$<?php echo esc_html(number_format((float) $p['renewal_price'], 2)); ?>/mo</span></div>
                            </td>
                            <td class="h101-mono" style="font-weight:700;color:var(--h101-evergreen);"><?php echo esc_html((string) $p['ttfb_ms']); ?> ms</td>
                            <td class="h101-mono"><?php echo esc_html(number_format((float) $p['uptime'], 2)); ?>%</td>
                            <td>
                                <div style="font-weight:600;color:var(--h101-ink);"><?php echo esc_html((string) $p['storage']); ?></div>
                                <div style="font-size:0.76rem;color:var(--h101-ink-muted);"><?php echo esc_html((string) $p['stack']); ?></div>
                            </td>
                            <td style="font-size:0.82rem;">
                                <span>CDN: <strong><?php echo !empty($p['free_cdn']) ? 'Included' : 'Optional'; ?></strong></span><br>
                                <span>Backups: <strong><?php echo !empty($p['daily_backups']) ? 'Daily' : 'Add-on'; ?></strong></span>
                            </td>
                            <td>
                                <span class="h101-score-badge"><?php echo h101_icon('star', 13); ?> <?php echo esc_html(number_format((float) $p['rating'], 1)); ?></span>
                            </td>
                            <td>
                                <div style="display:flex;gap:6px;align-items:center;">
                                    <button type="button" class="h101-btn h101-btn--secondary h101-btn--sm" data-toggle-drawer="<?php echo esc_attr($drawer_id); ?>" aria-expanded="false">
                                        <?php esc_html_e('Specs', 'hosting-101'); ?>
                                    </button>
                                    <a href="<?php echo esc_url((string) $p['permalink']); ?>" class="h101-btn h101-btn--primary h101-btn--sm">
                                        <?php esc_html_e('Review', 'hosting-101'); ?>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <tr class="h101-matrix-drawer" id="<?php echo esc_attr($drawer_id); ?>" hidden>
                            <td colspan="8" style="padding:24px;">
                                <div style="display:grid;grid-template-columns:1.2fr 1fr 1fr;gap:22px;">
                                    <div>
                                        <strong style="color:var(--h101-ink);"><?php esc_html_e('Summary', 'hosting-101'); ?></strong>
                                        <p style="margin-top:6px;font-size:0.86rem;color:var(--h101-ink-muted);"><?php echo esc_html((string) $p['excerpt']); ?></p>
                                        <p class="h101-mono" style="margin-top:8px;font-size:0.8rem;">Traffic Capacity: <strong><?php echo esc_html(number_format((int) $p['concurrent_users'])); ?> concurrent</strong> &middot; Load: <strong><?php echo esc_html((string) $p['lcp_s']); ?>s</strong></p>
                                    </div>
                                    <div>
                                        <strong style="color:var(--h101-evergreen);"><?php esc_html_e('Highlights', 'hosting-101'); ?></strong>
                                        <ul style="margin:6px 0 0;padding-left:18px;font-size:0.84rem;">
                                            <?php foreach ((array) $p['pros'] as $pro) : ?>
                                                <li><?php echo esc_html((string) $pro); ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                    <div>
                                        <strong style="color:var(--h101-gold-ink);"><?php esc_html_e('Trade-Offs', 'hosting-101'); ?></strong>
                                        <ul style="margin:6px 0 0;padding-left:18px;font-size:0.84rem;">
                                            <?php foreach ((array) $p['cons'] as $con) : ?>
                                                <li><?php echo esc_html((string) $con); ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<?php
get_template_part('template-parts/faq-section');
get_footer();
