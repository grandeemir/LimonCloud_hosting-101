<?php
/**
 * Clean Luxury Multi-Column Footer
 *
 * @package Hosting101
 */

declare(strict_types=1);

$holiday = h101_is_holiday_enabled();
?>
</main>

<footer class="h101-footer">
    <div class="h101-container">
        <div class="h101-footer__top">
            <div>
                <a class="h101-brand" href="<?php echo esc_url(home_url('/')); ?>">
                    <svg width="30" height="30" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <rect x="1" y="1" width="34" height="34" rx="9" fill="#0B1220"/>
                        <path d="M10 11.5V24.5M17.5 11.5V24.5M10 18H17.5" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round"/>
                        <path d="M22.5 14L25.5 11.5V24.5" stroke="#E8CE88" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span>hosting-101.com</span>
                </a>
                <p style="margin-top:14px;color:var(--h101-ink-muted);font-size:0.92rem;max-width:36ch;">
                    <?php esc_html_e('Independent web hosting speed tests, transparent pricing audits, and clear guides for faster launches.', 'hosting-101'); ?>
                </p>

                <form class="h101-newsletter" id="h101-newsletter-form" novalidate>
                    <label for="h101-newsletter-email" class="sr-only"><?php esc_html_e('Email address', 'hosting-101'); ?></label>
                    <input type="email" id="h101-newsletter-email" name="email" placeholder="you@company.com" required autocomplete="email">
                    <button type="submit" class="h101-btn h101-btn--primary h101-btn--sm">
                        <?php esc_html_e('Subscribe', 'hosting-101'); ?>
                    </button>
                </form>
            </div>

            <div>
                <h3 class="h101-footer__heading"><?php esc_html_e('Compare', 'hosting-101'); ?></h3>
                <ul class="h101-footer__links">
                    <li><a href="<?php echo esc_url(h101_page_url('compare')); ?>"><?php esc_html_e('All Hosting Providers', 'hosting-101'); ?></a></li>
                    <li><a href="<?php echo esc_url(h101_page_url('compare') . '#shared'); ?>"><?php esc_html_e('Shared Hosting', 'hosting-101'); ?></a></li>
                    <li><a href="<?php echo esc_url(h101_page_url('compare') . '#managed-wordpress'); ?>"><?php esc_html_e('Managed WordPress', 'hosting-101'); ?></a></li>
                    <li><a href="<?php echo esc_url(h101_page_url('compare') . '#cloud'); ?>"><?php esc_html_e('Cloud & VPS', 'hosting-101'); ?></a></li>
                    <li><a href="<?php echo esc_url(h101_page_url('deals')); ?>"><?php esc_html_e('New Year 2027 Deals', 'hosting-101'); ?></a></li>
                </ul>
            </div>

            <div>
                <h3 class="h101-footer__heading"><?php esc_html_e('Resources', 'hosting-101'); ?></h3>
                <ul class="h101-footer__links">
                    <li><a href="<?php echo esc_url(h101_page_url('benchmarks')); ?>"><?php esc_html_e('2027 Speed Benchmarks', 'hosting-101'); ?></a></li>
                    <li><a href="<?php echo esc_url(h101_guides_url()); ?>"><?php esc_html_e('101 Guides Hub', 'hosting-101'); ?></a></li>
                    <li><a href="<?php echo esc_url(h101_page_url('deals') . '#estimator'); ?>"><?php esc_html_e('Cost Estimator', 'hosting-101'); ?></a></li>
                </ul>
            </div>

            <div>
                <h3 class="h101-footer__heading"><?php esc_html_e('Company', 'hosting-101'); ?></h3>
                <ul class="h101-footer__links">
                    <li><a href="<?php echo esc_url(h101_page_url('about')); ?>"><?php esc_html_e('About & Methodology', 'hosting-101'); ?></a></li>
                    <li><a href="<?php echo esc_url(h101_page_url('about') . '#disclosure'); ?>"><?php esc_html_e('Editorial Policy', 'hosting-101'); ?></a></li>
                    <li><a href="<?php echo esc_url(h101_page_url('contact')); ?>"><?php esc_html_e('Contact Us', 'hosting-101'); ?></a></li>
                </ul>
            </div>
        </div>

        <div class="h101-footer__bottom">
            <div style="display:flex;align-items:center;gap:14px;flex-wrap:wrap;">
                <span>&copy; 2027 Hosting 101. <?php esc_html_e('All rights reserved.', 'hosting-101'); ?></span>
                <span class="h101-pill h101-pill--evergreen" style="font-size:0.74rem;padding:4px 10px;">
                    <span class="h101-dot h101-pulse" aria-hidden="true"></span>
                    <?php esc_html_e('All Systems Operational', 'hosting-101'); ?>
                </span>
            </div>

            <div class="h101-footer__controls">
                <label for="h101-currency-select" class="sr-only"><?php esc_html_e('Display Currency', 'hosting-101'); ?></label>
                <select id="h101-currency-select" class="h101-select-pill" aria-label="<?php esc_attr_e('Currency Switcher', 'hosting-101'); ?>">
                    <option value="USD" <?php selected(h101_get_default_currency(), 'USD'); ?>>USD ($)</option>
                    <option value="EUR" <?php selected(h101_get_default_currency(), 'EUR'); ?>>EUR (€)</option>
                    <option value="GBP" <?php selected(h101_get_default_currency(), 'GBP'); ?>>GBP (£)</option>
                </select>

                <?php if ($holiday) : ?>
                    <button type="button" class="h101-snow-toggle" id="h101-snow-toggle" aria-pressed="true" title="<?php esc_attr_e('Toggle ambient winter shimmer', 'hosting-101'); ?>">
                        <?php echo h101_icon('snowflake', 13); ?>
                        <span><?php esc_html_e('Snowfall: On', 'hosting-101'); ?></span>
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</footer>

<div class="h101-toast-stack" id="h101-toast-stack" aria-live="polite" aria-atomic="true"></div>

<?php wp_footer(); ?>
</body>
</html>
