<?php
/**
 * 101 Guides Hub (Posts Index Page)
 *
 * @package Hosting101
 */

declare(strict_types=1);

get_header();

$topics = get_terms(['taxonomy' => 'guide_topic', 'hide_empty' => false]);
$levels = get_terms(['taxonomy' => 'difficulty_level', 'hide_empty' => false]);
$all_posts = $wp_query->posts ?? [];
$featured  = !empty($all_posts) ? $all_posts[0] : null;
$rest      = array_slice($all_posts, 1);
?>

<section class="h101-section h101-section--compact" style="border-bottom:1px solid var(--h101-border);">
    <div class="h101-container">
        <span class="h101-pill"><?php echo h101_icon('book', 13); ?> 101 Guides Hub</span>
        <h1 class="h101-hero__title" style="font-size:clamp(2.1rem,3.8vw,3.1rem);max-width:20ch;">
            <?php esc_html_e('Clear Hosting & Speed Guides for 2027.', 'hosting-101'); ?>
        </h1>
        <p class="h101-hero__lead">
            <?php esc_html_e('Practical, jargon-free playbooks covering plan selection, sub-second speed, migrations, and security.', 'hosting-101'); ?>
        </p>
    </div>
</section>

<section class="h101-section h101-section--compact" data-guides-hub>
    <div class="h101-container">
        <div class="h101-controls-bar">
            <div class="h101-segmented" data-guide-topic-filter>
                <button type="button" class="is-active" data-topic="all"><?php esc_html_e('All Topics', 'hosting-101'); ?></button>
                <?php if (!is_wp_error($topics)) : foreach ($topics as $t) : ?>
                    <button type="button" data-topic="<?php echo esc_attr($t->slug); ?>"><?php echo esc_html($t->name); ?></button>
                <?php endforeach; endif; ?>
            </div>

            <div class="h101-segmented" data-guide-level-filter>
                <button type="button" class="is-active" data-level="all"><?php esc_html_e('All Levels', 'hosting-101'); ?></button>
                <?php if (!is_wp_error($levels)) : foreach ($levels as $l) : ?>
                    <button type="button" data-level="<?php echo esc_attr(strtolower($l->name)); ?>"><?php echo esc_html($l->name); ?></button>
                <?php endforeach; endif; ?>
            </div>
        </div>

        <?php if ($featured instanceof WP_Post) :
            $f_topics = wp_get_post_terms($featured->ID, 'guide_topic');
            $f_topic_slug = (!is_wp_error($f_topics) && !empty($f_topics)) ? $f_topics[0]->slug : 'wordpress';
            $f_topic_name = (!is_wp_error($f_topics) && !empty($f_topics)) ? $f_topics[0]->name : 'Hosting 101';
            $f_levels = wp_get_post_terms($featured->ID, 'difficulty_level');
            $f_level_name = (!is_wp_error($f_levels) && !empty($f_levels)) ? $f_levels[0]->name : 'Beginner';
            ?>
            <article class="h101-bm-shell" style="margin-bottom:32px;display:grid;grid-template-columns:1.1fr 0.9fr;gap:34px;align-items:center;" data-guide-card data-topic="<?php echo esc_attr($f_topic_slug); ?>" data-level="<?php echo esc_attr(strtolower($f_level_name)); ?>">
                <div>
                    <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:14px;">
                        <span class="h101-pill h101-pill--gold"><?php echo h101_icon('sparkle', 12); ?> Featured Guide</span>
                        <span class="h101-pill"><?php echo esc_html($f_topic_name); ?></span>
                    </div>
                    <h2 style="font-size:clamp(1.5rem,2.4vw,2rem);">
                        <a href="<?php echo esc_url(get_permalink($featured)); ?>"><?php echo esc_html(get_the_title($featured)); ?></a>
                    </h2>
                    <p style="margin-top:12px;color:var(--h101-ink-muted);"><?php echo esc_html($featured->post_excerpt ?: wp_trim_words(wp_strip_all_tags($featured->post_content), 28)); ?></p>
                    <div style="margin-top:22px;display:flex;align-items:center;gap:16px;">
                        <a href="<?php echo esc_url(get_permalink($featured)); ?>" class="h101-btn h101-btn--primary">
                            <?php esc_html_e('Read Guide', 'hosting-101'); ?> <?php echo h101_icon('arrow-right', 15); ?>
                        </a>
                        <span class="h101-mono" style="font-size:0.82rem;color:var(--h101-ink-muted);"><?php echo esc_html((string) h101_reading_time($featured->post_content)); ?> min read</span>
                    </div>
                </div>
                <div style="border-radius:var(--h101-radius-md);overflow:hidden;border:1px solid var(--h101-border);">
                    <?php echo h101_guide_cover_svg($f_topic_slug, $featured->ID); ?>
                </div>
            </article>
        <?php endif; ?>

        <div class="h101-guides-grid">
            <?php foreach ($rest as $i => $guide) : ?>
                <?php get_template_part('template-parts/guide-card', null, ['post' => $guide, 'index' => $i + 2]); ?>
            <?php endforeach; ?>
        </div>

        <div style="margin-top:40px;display:flex;justify-content:center;">
            <?php the_posts_pagination(['mid_size' => 2, 'prev_text' => '&larr; Previous', 'next_text' => 'Next &rarr;']); ?>
        </div>
    </div>
</section>

<?php
get_footer();
