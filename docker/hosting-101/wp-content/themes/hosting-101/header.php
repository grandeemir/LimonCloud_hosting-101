<?php
/**
 * Global Site Header — Holiday 2027 Countdown Bar, Sticky Glassmorphic Navbar, Mega Menus & Snow Canvas
 *
 * @package Hosting101
 */

declare(strict_types=1);

$holiday = h101_is_holiday_enabled();
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#FFFFFF">
    <script>document.documentElement.classList.add('js-ready');</script>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="screen-reader-text" href="#main-content"><?php esc_html_e('Skip to main content', 'hosting-101'); ?></a>

<?php if ($holiday) : ?>
    <canvas id="h101-holiday-canvas" aria-hidden="true"></canvas>

    <div class="h101-holiday-bar h101-holiday-bar--garland" id="h101-holiday-bar" role="region" aria-label="<?php esc_attr_e('New Year 2027 Holiday Promotion', 'hosting-101'); ?>">
        <!-- Luxury Evergreen Garland Vine & Twinkling Champagne Fairy Lights -->
        <div class="h101-garland" aria-hidden="true">
            <svg class="h101-garland__svg" viewBox="0 0 1440 34" preserveAspectRatio="xMidYMin slice" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <radialGradient id="h101BulbWarm" cx="50%" cy="50%" r="50%">
                        <stop offset="0%" stop-color="#FFFDF4" stop-opacity="1"/>
                        <stop offset="38%" stop-color="#F6D377" stop-opacity="0.92"/>
                        <stop offset="72%" stop-color="#D4A43C" stop-opacity="0.32"/>
                        <stop offset="100%" stop-color="#D4A43C" stop-opacity="0"/>
                    </radialGradient>
                    <radialGradient id="h101BulbIvory" cx="50%" cy="50%" r="50%">
                        <stop offset="0%" stop-color="#FFFFFF" stop-opacity="1"/>
                        <stop offset="42%" stop-color="#FDECC0" stop-opacity="0.88"/>
                        <stop offset="78%" stop-color="#E5C470" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#E5C470" stop-opacity="0"/>
                    </radialGradient>
                    <linearGradient id="h101VineGrad" x1="0" y1="0" x2="1" y2="0">
                        <stop offset="0%" stop-color="#0D472B"/>
                        <stop offset="50%" stop-color="#1A6542"/>
                        <stop offset="100%" stop-color="#0D472B"/>
                    </linearGradient>
                </defs>

                <!-- Graceful Sweeping Pine Garland Vine + Gold Twine -->
                <path d="M-10,4 Q90,22 180,5 T360,5 T540,5 T720,5 T900,5 T1080,5 T1260,5 T1450,5" fill="none" stroke="url(#h101VineGrad)" stroke-width="3.2" stroke-linecap="round"/>
                <path d="M-10,6 Q90,24 180,7 T360,7 T540,7 T720,7 T900,7 T1080,7 T1260,7 T1450,7" fill="none" stroke="#C6A14A" stroke-width="1" stroke-opacity="0.65" stroke-dasharray="4 3"/>

                <!-- Delicate Frosted Evergreen Pine Sprigs Along the Vine -->
                <g fill="#125536" opacity="0.85">
                    <?php
                    for ($x = 24; $x <= 1416; $x += 48) :
                        $arch = abs((($x % 180) - 90) / 90);
                        $y = round(14 - $arch * 8, 1);
                        $rot = (($x / 48) % 2 === 0) ? -24 : 24;
                        ?>
                        <ellipse cx="<?php echo esc_attr((string) $x); ?>" cy="<?php echo esc_attr((string) $y); ?>" rx="7.5" ry="2.4" transform="rotate(<?php echo esc_attr((string) $rot); ?> <?php echo esc_attr((string) $x); ?> <?php echo esc_attr((string) $y); ?>)"/>
                        <ellipse cx="<?php echo esc_attr((string) ($x + 9)); ?>" cy="<?php echo esc_attr((string) ($y - 1)); ?>" rx="6" ry="2" fill="#1E6F49" transform="rotate(<?php echo esc_attr((string) (-$rot)); ?> <?php echo esc_attr((string) ($x + 9)); ?> <?php echo esc_attr((string) ($y - 1)); ?>)"/>
                    <?php endfor; ?>
                </g>

                <!-- Subtle Champagne Gold Berries & Glowing Fairy Light Bulbs -->
                <g>
                    <?php
                    $bulb_xs = [42, 118, 198, 276, 356, 434, 514, 592, 672, 750, 830, 908, 988, 1066, 1146, 1224, 1304, 1384];
                    foreach ($bulb_xs as $bi => $bx) :
                        $arch = abs((($bx % 180) - 90) / 90);
                        $by = round(20 - $arch * 9, 1);
                        $twinkle_cls = 'h101-bulb--' . (($bi % 4) + 1);
                        $grad_id = ($bi % 2 === 0) ? 'h101BulbWarm' : 'h101BulbIvory';
                        ?>
                        <g class="h101-bulb <?php echo esc_attr($twinkle_cls); ?>">
                            <rect x="<?php echo esc_attr((string) ($bx - 1.5)); ?>" y="<?php echo esc_attr((string) ($by - 5.5)); ?>" width="3" height="3.2" rx="0.8" fill="#5C4A1E"/>
                            <circle cx="<?php echo esc_attr((string) $bx); ?>" cy="<?php echo esc_attr((string) $by); ?>" r="11.5" fill="url(#<?php echo esc_attr($grad_id); ?>)"/>
                            <ellipse cx="<?php echo esc_attr((string) $bx); ?>" cy="<?php echo esc_attr((string) $by); ?>" rx="2.6" ry="3.4" fill="#FFF9E6" stroke="#D4A43C" stroke-width="0.6"/>
                        </g>
                    <?php endforeach; ?>
                </g>
            </svg>
        </div>

        <div class="h101-container h101-holiday-bar__inner">
            <span class="h101-holiday-bar__tag">
                <?php echo h101_icon('sparkle', 12); ?>
                <?php esc_html_e('New Year 2027', 'hosting-101'); ?>
            </span>
            <span class="h101-holiday-bar__msg"><?php echo esc_html(h101_get_holiday_bar_text()); ?></span>
            <span class="h101-countdown" id="h101-countdown" data-target="<?php echo esc_attr(h101_get_holiday_end_iso()); ?>" aria-live="off">
                <?php esc_html_e('--d --h --m --s left', 'hosting-101'); ?>
            </span>
            <a class="h101-holiday-bar__cta" href="<?php echo esc_url(h101_page_url('deals')); ?>">
                <?php esc_html_e('View Verified Deals', 'hosting-101'); ?>
                <?php echo h101_icon('arrow-right', 14); ?>
            </a>
        </div>
        <button type="button" class="h101-holiday-bar__close" id="h101-holiday-close" aria-label="<?php esc_attr_e('Dismiss holiday bar', 'hosting-101'); ?>">
            <?php echo h101_icon('x', 16); ?>
        </button>
    </div>
<?php endif; ?>

<header class="h101-header" id="h101-header">
    <div class="h101-container h101-header__inner">
        <a class="h101-brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="Hosting 101 Home">
            <svg width="34" height="34" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <rect x="1" y="1" width="34" height="34" rx="9" fill="#0F172A"/>
                <rect x="1.5" y="1.5" width="33" height="33" rx="8.5" stroke="#C8A24A" stroke-opacity="0.55"/>
                <path d="M10 11.5V24.5M17.5 11.5V24.5M10 18H17.5" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round"/>
                <path d="M22.5 14L25.5 11.5V24.5" stroke="#E5C97B" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <span>hosting-101<span style="color:var(--h101-ink-muted);font-weight:600;">.com</span></span>
            <?php if ($holiday) : ?>
                <span class="h101-brand__badge">2027</span>
            <?php endif; ?>
        </a>

        <?php get_template_part('template-parts/header-megamenu'); ?>

        <div class="h101-header__actions">
            <button type="button" class="h101-search-trigger" id="h101-cmd-open" aria-label="<?php esc_attr_e('Open command search', 'hosting-101'); ?>">
                <?php echo h101_icon('search', 15); ?>
                <span class="h101-search-trigger__label"><?php esc_html_e('Search...', 'hosting-101'); ?></span>
                <kbd class="h101-kbd">⌘K</kbd>
            </button>
            <a href="<?php echo esc_url(h101_page_url('compare')); ?>" class="h101-btn h101-btn--primary h101-btn--sm">
                <?php esc_html_e('Compare Hosts', 'hosting-101'); ?>
            </a>
            <button type="button" class="h101-mobile-toggle" id="h101-mobile-toggle" aria-expanded="false" aria-controls="h101-mobile-drawer" aria-label="<?php esc_attr_e('Toggle menu', 'hosting-101'); ?>">
                <?php echo h101_icon('menu', 20); ?>
            </button>
        </div>
    </div>

    <div class="h101-scroll-progress" id="h101-scroll-progress" aria-hidden="true"></div>

    <div class="h101-mobile-drawer" id="h101-mobile-drawer">
        <nav class="h101-mobile-nav" aria-label="<?php esc_attr_e('Mobile Navigation', 'hosting-101'); ?>">
            <a href="<?php echo esc_url(h101_page_url('compare')); ?>"><?php esc_html_e('Compare Hosts', 'hosting-101'); ?></a>
            <a href="<?php echo esc_url(h101_page_url('benchmarks')); ?>"><?php esc_html_e('2027 Benchmarks', 'hosting-101'); ?></a>
            <a href="<?php echo esc_url(h101_guides_url()); ?>"><?php esc_html_e('101 Guides Hub', 'hosting-101'); ?></a>
            <a href="<?php echo esc_url(h101_page_url('deals')); ?>"><?php esc_html_e('New Year 2027 Deals', 'hosting-101'); ?></a>
            <a href="<?php echo esc_url(h101_page_url('about')); ?>"><?php esc_html_e('About & Lab', 'hosting-101'); ?></a>
            <a href="<?php echo esc_url(h101_page_url('contact')); ?>"><?php esc_html_e('Contact', 'hosting-101'); ?></a>
        </nav>
    </div>
</header>

<?php get_template_part('template-parts/command-palette'); ?>

<main id="main-content">
