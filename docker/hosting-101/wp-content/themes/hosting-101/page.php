<?php
/**
 * Default Page Template
 *
 * @package Hosting101
 */

declare(strict_types=1);

get_header();
while (have_posts()) :
    the_post();
?>
<section class="h101-section h101-section--compact h101-bg-grid" style="border-bottom:1px solid var(--h101-border);">
    <div class="h101-container" style="max-width:860px;">
        <h1 class="h101-hero__title" style="font-size:clamp(2rem,3.6vw,2.9rem);margin-top:0;"><?php the_title(); ?></h1>
    </div>
</section>
<section class="h101-section h101-section--compact">
    <div class="h101-container h101-prose" style="max-width:860px;">
        <?php the_content(); ?>
    </div>
</section>
<?php
endwhile;
get_footer();
