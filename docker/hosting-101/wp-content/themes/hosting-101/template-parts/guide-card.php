<?php
/**
 * Reusable 101 Guide Card
 *
 * @var WP_Post $args['post']
 * @var int     $args['index']
 * @package Hosting101
 */

declare(strict_types=1);

$post_obj = $args['post'] ?? get_post();
if (!($post_obj instanceof WP_Post)) {
    return;
}
$idx = (int) ($args['index'] ?? 1);

$topics = wp_get_post_terms($post_obj->ID, 'guide_topic');
$topic_name = (!is_wp_error($topics) && !empty($topics)) ? $topics[0]->name : 'Hosting 101';
$topic_slug = (!is_wp_error($topics) && !empty($topics)) ? $topics[0]->slug : 'wordpress';

$levels = wp_get_post_terms($post_obj->ID, 'difficulty_level');
$level_name = (!is_wp_error($levels) && !empty($levels)) ? $levels[0]->name : 'Beginner';
$read_mins  = h101_reading_time($post_obj->post_content);
?>
<article class="h101-guide-card" data-guide-card data-spotlight data-topic="<?php echo esc_attr($topic_slug); ?>" data-level="<?php echo esc_attr(strtolower($level_name)); ?>" data-reveal>
    <a class="h101-guide-card__media" href="<?php echo esc_url(get_permalink($post_obj)); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail($post_obj)) : ?>
            <?php echo get_the_post_thumbnail($post_obj, 'h101-card', ['loading' => 'lazy']); ?>
        <?php else : ?>
            <?php echo h101_guide_cover_svg($topic_slug, $post_obj->ID + $idx); ?>
        <?php endif; ?>
    </a>
    <div class="h101-guide-card__body">
        <div class="h101-guide-card__meta">
            <span class="h101-pill" style="font-size:0.72rem;padding:3px 9px;"><?php echo esc_html($topic_name); ?></span>
            <span class="h101-mono"><?php echo esc_html((string) $read_mins); ?> min read</span>
        </div>
        <h3 class="h101-guide-card__title">
            <a href="<?php echo esc_url(get_permalink($post_obj)); ?>"><?php echo esc_html(get_the_title($post_obj)); ?></a>
        </h3>
        <p class="h101-guide-card__excerpt">
            <?php echo esc_html(wp_trim_words($post_obj->post_excerpt ?: wp_strip_all_tags($post_obj->post_content), 20)); ?>
        </p>
        <a href="<?php echo esc_url(get_permalink($post_obj)); ?>" style="display:inline-flex;align-items:center;gap:6px;font-weight:600;font-size:0.88rem;color:var(--h101-ink);">
            <?php esc_html_e('Read Guide', 'hosting-101'); ?>
            <?php echo h101_icon('arrow-right', 14); ?>
        </a>
    </div>
</article>
