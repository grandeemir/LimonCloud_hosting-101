<?php
/**
 * Clean Interactive Header Mega-Menus (Zero Technical Jargon)
 *
 * @package Hosting101
 */

declare(strict_types=1);
?>
<nav class="h101-nav" aria-label="<?php esc_attr_e('Primary Navigation', 'hosting-101'); ?>">
    <!-- Hosting -->
    <div class="h101-nav__item" data-megamenu>
        <button type="button" class="h101-nav__trigger" aria-expanded="false">
            <?php esc_html_e('Hosting', 'hosting-101'); ?>
            <?php echo h101_icon('chevron-down', 14); ?>
        </button>
        <div class="h101-megamenu" role="region" aria-label="<?php esc_attr_e('Hosting Categories', 'hosting-101'); ?>">
            <div class="h101-megamenu__grid">
                <div class="h101-megamenu__list">
                    <a class="h101-megamenu__link" href="<?php echo esc_url(h101_page_url('compare') . '#shared'); ?>">
                        <span class="h101-megamenu__icon"><?php echo h101_icon('server', 17); ?></span>
                        <span>
                            <span class="h101-megamenu__title"><?php esc_html_e('Shared Hosting', 'hosting-101'); ?></span>
                            <span class="h101-megamenu__desc"><?php esc_html_e('Fast everyday plans starting at $2.99/mo.', 'hosting-101'); ?></span>
                        </span>
                    </a>
                    <a class="h101-megamenu__link" href="<?php echo esc_url(h101_page_url('compare') . '#managed-wordpress'); ?>">
                        <span class="h101-megamenu__icon"><?php echo h101_icon('zap', 17); ?></span>
                        <span>
                            <span class="h101-megamenu__title"><?php esc_html_e('Managed WordPress', 'hosting-101'); ?></span>
                            <span class="h101-megamenu__desc"><?php esc_html_e('Hands-off speed, backups & global edge caching.', 'hosting-101'); ?></span>
                        </span>
                    </a>
                    <a class="h101-megamenu__link" href="<?php echo esc_url(h101_page_url('compare') . '#cloud'); ?>">
                        <span class="h101-megamenu__icon"><?php echo h101_icon('globe', 17); ?></span>
                        <span>
                            <span class="h101-megamenu__title"><?php esc_html_e('Cloud & VPS', 'hosting-101'); ?></span>
                            <span class="h101-megamenu__desc"><?php esc_html_e('Dedicated resources for high-traffic growth.', 'hosting-101'); ?></span>
                        </span>
                    </a>
                </div>
                <div class="h101-megamenu__spotlight">
                    <div>
                        <span class="h101-pill h101-pill--gold"><?php echo h101_icon('award', 12); ?> 2027 Matrix</span>
                        <h4 style="margin-top:10px;font-size:1rem;"><?php esc_html_e('Compare All 8 Hosts', 'hosting-101'); ?></h4>
                        <p style="margin-top:6px;font-size:0.82rem;color:var(--h101-ink-muted);"><?php esc_html_e('Filter by speed, free CDN, backups, and renewal price.', 'hosting-101'); ?></p>
                    </div>
                    <a class="h101-btn h101-btn--primary h101-btn--sm" href="<?php echo esc_url(h101_page_url('compare')); ?>">
                        <?php esc_html_e('Open Matrix', 'hosting-101'); ?> <?php echo h101_icon('arrow-right', 14); ?>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Benchmarks -->
    <div class="h101-nav__item" data-megamenu>
        <button type="button" class="h101-nav__trigger" aria-expanded="false">
            <?php esc_html_e('Benchmarks', 'hosting-101'); ?>
            <?php echo h101_icon('chevron-down', 14); ?>
        </button>
        <div class="h101-megamenu" role="region" aria-label="<?php esc_attr_e('Benchmarks', 'hosting-101'); ?>">
            <div class="h101-megamenu__grid">
                <div class="h101-megamenu__list">
                    <a class="h101-megamenu__link" href="<?php echo esc_url(h101_page_url('benchmarks')); ?>">
                        <span class="h101-megamenu__icon"><?php echo h101_icon('globe', 17); ?></span>
                        <span>
                            <span class="h101-megamenu__title"><?php esc_html_e('2027 Global Speed Lab', 'hosting-101'); ?></span>
                            <span class="h101-megamenu__desc"><?php esc_html_e('Compare Americas, Europe & Asia response times.', 'hosting-101'); ?></span>
                        </span>
                    </a>
                    <a class="h101-megamenu__link" href="<?php echo esc_url(h101_page_url('benchmarks') . '#methodology'); ?>">
                        <span class="h101-megamenu__icon"><?php echo h101_icon('shield', 17); ?></span>
                        <span>
                            <span class="h101-megamenu__title"><?php esc_html_e('How We Test', 'hosting-101'); ?></span>
                            <span class="h101-megamenu__desc"><?php esc_html_e('Anonymous retail accounts, tested year-round.', 'hosting-101'); ?></span>
                        </span>
                    </a>
                </div>
                <div class="h101-megamenu__spotlight">
                    <div>
                        <span class="h101-pill h101-pill--evergreen"><span class="h101-dot"></span> Updated Weekly</span>
                        <h4 style="margin-top:10px;font-size:1rem;"><?php esc_html_e('Real-World Speed Data', 'hosting-101'); ?></h4>
                        <p style="margin-top:6px;font-size:0.82rem;color:var(--h101-ink-muted);"><?php esc_html_e('Zero sponsored scores or vendor-tuned servers.', 'hosting-101'); ?></p>
                    </div>
                    <a class="h101-btn h101-btn--secondary h101-btn--sm" href="<?php echo esc_url(h101_page_url('benchmarks')); ?>">
                        <?php esc_html_e('View Benchmarks', 'hosting-101'); ?>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- 101 Guides -->
    <div class="h101-nav__item" data-megamenu>
        <button type="button" class="h101-nav__trigger" aria-expanded="false">
            <?php esc_html_e('101 Guides', 'hosting-101'); ?>
            <?php echo h101_icon('chevron-down', 14); ?>
        </button>
        <div class="h101-megamenu" role="region" aria-label="<?php esc_attr_e('101 Guides', 'hosting-101'); ?>">
            <div class="h101-megamenu__grid">
                <div class="h101-megamenu__list">
                    <a class="h101-megamenu__link" href="<?php echo esc_url(h101_guides_url()); ?>">
                        <span class="h101-megamenu__icon"><?php echo h101_icon('book', 17); ?></span>
                        <span>
                            <span class="h101-megamenu__title"><?php esc_html_e('All 101 Guides', 'hosting-101'); ?></span>
                            <span class="h101-megamenu__desc"><?php esc_html_e('Clear playbooks for choosing, speeding up & migrating sites.', 'hosting-101'); ?></span>
                        </span>
                    </a>
                    <a class="h101-megamenu__link" href="<?php echo esc_url(h101_page_url('about')); ?>">
                        <span class="h101-megamenu__icon"><?php echo h101_icon('award', 17); ?></span>
                        <span>
                            <span class="h101-megamenu__title"><?php esc_html_e('Editorial Independence', 'hosting-101'); ?></span>
                            <span class="h101-megamenu__desc"><?php esc_html_e('Our promise to stay 100% reader-first.', 'hosting-101'); ?></span>
                        </span>
                    </a>
                </div>
                <div class="h101-megamenu__spotlight">
                    <div>
                        <span class="h101-pill"><?php esc_html_e('Reader Favorite', 'hosting-101'); ?></span>
                        <h4 style="margin-top:10px;font-size:1rem;"><?php esc_html_e('Zero-Downtime Migration', 'hosting-101'); ?></h4>
                        <p style="margin-top:6px;font-size:0.82rem;color:var(--h101-ink-muted);"><?php esc_html_e('Move your website cleanly in four verified steps.', 'hosting-101'); ?></p>
                    </div>
                    <a class="h101-btn h101-btn--secondary h101-btn--sm" href="<?php echo esc_url(h101_guides_url()); ?>">
                        <?php esc_html_e('Browse Guides', 'hosting-101'); ?>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <a class="h101-nav__trigger" href="<?php echo esc_url(h101_page_url('deals') . '#estimator'); ?>">
        <?php esc_html_e('Estimator', 'hosting-101'); ?>
    </a>
    <a class="h101-nav__trigger" href="<?php echo esc_url(h101_page_url('deals')); ?>" style="color:var(--h101-gold-ink);font-weight:600;">
        <?php echo h101_icon('sparkle', 13); ?>
        <?php esc_html_e('Deals', 'hosting-101'); ?>
    </a>
</nav>
