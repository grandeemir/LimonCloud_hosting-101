<?php
/**
 * Search Results Template
 *
 * @package Hosting101
 */

declare(strict_types=1);

get_header();
?>
<section class="h101-section h101-section--compact h101-bg-grid" style="border-bottom:1px solid var(--h101-border);">
    <div class="h101-container">
        <span class="h101-pill"><?php esc_html_e('Search Results', 'hosting-101'); ?></span>
        <h1 class="h101-hero__title" style="font-size:clamp(1.85rem,3.2vw,2.6rem);margin-top:12px;">
            <?php
            printf(
                /* translators: %s: search query */
                esc_html__('Results for "%s"', 'hosting-101'),
                esc_html(get_search_query())
            );
            ?>
        </h1>
    </div>
</section>

<section class="h101-section h101-section--compact">
    <div class="h101-container">
        <?php if (have_posts()) : ?>
            <div class="h101-guides-grid">
                <?php
                $idx = 1;
                while (have_posts()) :
                    the_post();
                    get_template_part('template-parts/guide-card', null, ['post' => get_post(), 'index' => $idx]);
                    $idx++;
                endwhile;
                ?>
            </div>
        <?php else : ?>
            <div class="h101-bm-shell" style="text-align:center;">
                <h2><?php esc_html_e('No matching providers or guides found.', 'hosting-101'); ?></h2>
                <p style="margin-top:8px;color:var(--h101-ink-muted);"><?php esc_html_e('Try searching for "TTFB", "Memcached", "Hostinger", or "AWS".', 'hosting-101'); ?></p>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php
get_footer();
