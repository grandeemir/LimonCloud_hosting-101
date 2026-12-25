<?php
/**
 * Unified Archive Template (Topics, Difficulty Levels, Categories, Hosting Providers)
 *
 * @package Hosting101
 */

declare(strict_types=1);

get_header();
?>

<section class="h101-section h101-section--compact h101-bg-grid" style="border-bottom:1px solid var(--h101-border);">
    <div class="h101-container">
        <span class="h101-pill"><?php esc_html_e('Archive', 'hosting-101'); ?></span>
        <h1 class="h101-hero__title" style="font-size:clamp(1.9rem,3.4vw,2.8rem);margin-top:14px;">
            <?php the_archive_title(); ?>
        </h1>
        <?php if (get_the_archive_description()) : ?>
            <p class="h101-hero__lead"><?php echo wp_kses_post(get_the_archive_description()); ?></p>
        <?php endif; ?>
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
            <div style="margin-top:40px;display:flex;justify-content:center;">
                <?php the_posts_pagination(); ?>
            </div>
        <?php else : ?>
            <div class="h101-bm-shell" style="text-align:center;">
                <h2><?php esc_html_e('No articles found in this archive yet.', 'hosting-101'); ?></h2>
                <p style="margin-top:10px;color:var(--h101-ink-muted);"><?php esc_html_e('Browse our full 101 Learning Hub or compare audited hosting providers.', 'hosting-101'); ?></p>
                <a href="<?php echo esc_url(h101_guides_url()); ?>" class="h101-btn h101-btn--primary" style="margin-top:20px;"><?php esc_html_e('Back to 101 Guides', 'hosting-101'); ?></a>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php
get_footer();
