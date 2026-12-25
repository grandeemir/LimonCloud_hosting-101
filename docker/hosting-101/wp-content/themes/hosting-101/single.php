<?php
/**
 * Single Guide & Hosting Review Template
 *
 * @package Hosting101
 */

declare(strict_types=1);

get_header();

while (have_posts()) :
    the_post();
    $post_id    = get_the_ID();
    $is_review  = (get_post_type() === 'hosting_provider');
    $raw_html   = apply_filters('the_content', get_the_content());
    $prepared   = h101_prepare_toc_content((string) $raw_html);
    $toc        = $prepared['toc'];
    $body_html  = $prepared['content'];
    $read_mins  = h101_reading_time(get_the_content());

    $pros = $is_review ? array_filter(array_map('trim', explode("\n", (string) get_post_meta($post_id, '_h101_pros_list', true)))) : [];
    $cons = $is_review ? array_filter(array_map('trim', explode("\n", (string) get_post_meta($post_id, '_h101_cons_list', true)))) : [];

    $related = get_posts([
        'post_type'      => 'post',
        'post_status'    => 'publish',
        'posts_per_page' => 3,
        'post__not_in'   => [$post_id],
    ]);
?>

<article>
    <header class="h101-section h101-section--compact" style="border-bottom:1px solid var(--h101-border);">
        <div class="h101-container" style="max-width:960px;">
            <div style="display:flex;flex-wrap:wrap;gap:10px;align-items:center;margin-bottom:16px;">
                <span class="h101-pill <?php echo $is_review ? 'h101-pill--gold' : 'h101-pill--evergreen'; ?>">
                    <?php echo esc_html($is_review ? __('2027 Independent Review', 'hosting-101') : __('101 Guide', 'hosting-101')); ?>
                </span>
                <span class="h101-mono" style="font-size:0.82rem;color:var(--h101-ink-muted);">
                    Updated <?php echo esc_html(get_the_modified_date('M j, Y')); ?> &middot; <?php echo esc_html((string) $read_mins); ?> min read
                </span>
            </div>

            <h1 class="h101-hero__title" style="font-size:clamp(2rem,3.6vw,2.95rem);margin-top:0;">
                <?php the_title(); ?>
            </h1>

            <?php if (has_excerpt()) : ?>
                <p class="h101-hero__lead"><?php echo esc_html(get_the_excerpt()); ?></p>
            <?php endif; ?>

            <?php if ($is_review) :
                $ttfb   = (int) (get_post_meta($post_id, '_h101_ttfb_ms', true) ?: 112);
                $uptime = (float) (get_post_meta($post_id, '_h101_uptime', true) ?: 99.99);
                $rating = (float) (get_post_meta($post_id, '_h101_rating', true) ?: 4.8);
                $price  = (float) (get_post_meta($post_id, '_h101_price_annual', true) ?: 2.99);
                ?>
                <div class="h101-specs-strip" style="margin-top:28px;margin-bottom:0;border-bottom:0;padding-bottom:0;grid-template-columns:repeat(4,minmax(0,1fr));max-width:600px;">
                    <div class="h101-spec-mini"><strong><?php echo esc_html(number_format($rating, 1)); ?> / 5</strong><span>Rating</span></div>
                    <div class="h101-spec-mini"><strong><?php echo esc_html((string) $ttfb); ?> ms</strong><span>Speed</span></div>
                    <div class="h101-spec-mini"><strong><?php echo esc_html(number_format($uptime, 2)); ?>%</strong><span>Uptime</span></div>
                    <div class="h101-spec-mini"><strong>$<?php echo esc_html(number_format($price, 2)); ?></strong><span>Annual /mo</span></div>
                </div>
            <?php endif; ?>
        </div>
    </header>

    <section class="h101-section h101-section--compact">
        <div class="h101-container">
            <div class="h101-article-layout">
                <aside class="h101-toc" aria-label="<?php esc_attr_e('Table of Contents', 'hosting-101'); ?>">
                    <strong style="font-size:0.75rem;text-transform:uppercase;letter-spacing:0.08em;color:var(--h101-ink);">
                        <?php esc_html_e('On This Page', 'hosting-101'); ?>
                    </strong>
                    <?php if (!empty($toc)) : ?>
                        <ul class="h101-toc__list" data-toc-list>
                            <?php foreach ($toc as $item) : ?>
                                <li style="<?php echo $item['level'] === 3 ? 'padding-left:12px;' : ''; ?>">
                                    <a class="h101-toc__link" href="#<?php echo esc_attr($item['id']); ?>">
                                        <?php echo esc_html($item['text']); ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else : ?>
                        <p style="margin-top:10px;font-size:0.82rem;color:var(--h101-ink-muted);"><?php esc_html_e('Quick overview', 'hosting-101'); ?></p>
                    <?php endif; ?>

                    <div style="margin-top:20px;padding-top:16px;border-top:1px solid var(--h101-border);">
                        <a href="<?php echo esc_url(h101_page_url('compare')); ?>" class="h101-btn h101-btn--primary h101-btn--sm h101-btn--full">
                            <?php esc_html_e('Compare All Hosts', 'hosting-101'); ?>
                        </a>
                    </div>
                </aside>

                <div class="h101-prose" data-article-body>
                    <?php if (!empty($pros) || !empty($cons)) : ?>
                        <div class="h101-pros-cons">
                            <div class="h101-pros-box">
                                <h3 style="margin-top:0;font-size:1.02rem;color:var(--h101-evergreen);"><?php esc_html_e('What We Liked', 'hosting-101'); ?></h3>
                                <ul class="h101-feature-list" style="margin:12px 0 0;">
                                    <?php foreach ($pros as $pro) : ?>
                                        <li><?php echo h101_icon('check', 16); ?><span><?php echo esc_html($pro); ?></span></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                            <div class="h101-cons-box">
                                <h3 style="margin-top:0;font-size:1.02rem;color:var(--h101-gold-ink);"><?php esc_html_e('Things to Consider', 'hosting-101'); ?></h3>
                                <ul class="h101-feature-list" style="margin:12px 0 0;">
                                    <?php foreach ($cons as $con) : ?>
                                        <li><?php echo h101_icon('x', 16); ?><span><?php echo esc_html($con); ?></span></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php echo wp_kses_post($body_html); ?>

                    <div style="margin-top:44px;padding:24px;border-radius:var(--h101-radius-md);background:var(--h101-surface);border:1px solid var(--h101-border);display:flex;gap:18px;align-items:center;">
                        <span class="h101-megamenu__icon" style="width:46px;height:46px;background:var(--h101-navy);color:#E8CE88;border:0;font-weight:800;">
                            H1
                        </span>
                        <div>
                            <strong style="color:var(--h101-ink);font-size:0.98rem;"><?php esc_html_e('Hosting 101 Editorial Team', 'hosting-101'); ?></strong>
                            <p style="margin:4px 0 0;font-size:0.88rem;color:var(--h101-ink-muted);">
                                <?php esc_html_e('Independent researchers measuring real hosting speed, uptime, and renewal transparency across three continents.', 'hosting-101'); ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</article>

<?php if (!empty($related)) : ?>
<section class="h101-section h101-section--alt">
    <div class="h101-container">
        <div class="h101-section-head">
            <h2 class="h101-section-title"><?php esc_html_e('More 101 Guides', 'hosting-101'); ?></h2>
        </div>
        <div class="h101-guides-grid">
            <?php foreach ($related as $i => $rel) : ?>
                <?php get_template_part('template-parts/guide-card', null, ['post' => $rel, 'index' => $i + 1]); ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php
endwhile;
get_footer();
