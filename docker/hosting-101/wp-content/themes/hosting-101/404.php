<?php
/**
 * Clean 404 Error Template
 *
 * @package Hosting101
 */

declare(strict_types=1);

get_header();
?>
<section class="h101-section">
    <div class="h101-container" style="max-width:720px;">
        <div class="h101-cta-banner">
            <span class="h101-pill h101-pill--gold h101-mono">404</span>
            <h1 class="h101-hero__title" style="font-size:clamp(2.1rem,4vw,3.1rem);margin-top:0;">
                <?php esc_html_e('Page Not Found.', 'hosting-101'); ?>
            </h1>
            <p class="h101-section-lead">
                <?php esc_html_e('The page you are looking for may have moved. Search below or explore our top 2027 comparisons.', 'hosting-101'); ?>
            </p>

            <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>" style="display:flex;gap:8px;width:100%;max-width:440px;margin-top:6px;">
                <label for="h101-404-search" class="sr-only"><?php esc_html_e('Search Hosting 101', 'hosting-101'); ?></label>
                <input id="h101-404-search" class="h101-input" type="search" name="s" placeholder="<?php esc_attr_e('Search hosts or guides...', 'hosting-101'); ?>">
                <button type="submit" class="h101-btn h101-btn--primary"><?php esc_html_e('Search', 'hosting-101'); ?></button>
            </form>

            <div style="display:flex;flex-wrap:wrap;gap:10px;justify-content:center;margin-top:8px;">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="h101-btn h101-btn--secondary h101-btn--sm"><?php esc_html_e('Home', 'hosting-101'); ?></a>
                <a href="<?php echo esc_url(h101_page_url('compare')); ?>" class="h101-btn h101-btn--secondary h101-btn--sm"><?php esc_html_e('Compare Hosts', 'hosting-101'); ?></a>
                <a href="<?php echo esc_url(h101_page_url('benchmarks')); ?>" class="h101-btn h101-btn--secondary h101-btn--sm"><?php esc_html_e('Speed Lab', 'hosting-101'); ?></a>
                <a href="<?php echo esc_url(h101_page_url('deals')); ?>" class="h101-btn h101-btn--gold h101-btn--sm"><?php esc_html_e('2027 Deals', 'hosting-101'); ?></a>
            </div>
        </div>
    </div>
</section>
<?php
get_footer();
