<?php
/**
 * Interactive Searchable & Filterable FAQ Accordion
 *
 * @package Hosting101
 */

declare(strict_types=1);

$faqs = h101_get_faqs();
?>
<section class="h101-section" id="faq">
    <div class="h101-container">
        <div class="h101-section-head h101-section-head--center" data-reveal>
            <span class="h101-pill"><?php esc_html_e('Questions & Answers', 'hosting-101'); ?></span>
            <h2 class="h101-section-title"><?php esc_html_e('Frequently Asked Questions', 'hosting-101'); ?></h2>
            <p class="h101-section-lead"><?php esc_html_e('Straight answers on testing methodology, renewal pricing, and switching hosts smoothly.', 'hosting-101'); ?></p>
        </div>

        <div class="h101-faq-list" data-faq-accordion>
            <?php foreach ($faqs as $i => $faq) :
                $open = ($i === 0);
                ?>
                <div class="h101-faq-item <?php echo $open ? 'is-open' : ''; ?>" data-faq-item data-category="<?php echo esc_attr($faq['category']); ?>">
                    <button type="button" class="h101-faq-trigger" aria-expanded="<?php echo $open ? 'true' : 'false'; ?>">
                        <span><?php echo esc_html($faq['question']); ?></span>
                        <?php echo h101_icon('chevron-down', 18); ?>
                    </button>
                    <div class="h101-faq-panel">
                        <div class="h101-faq-panel__inner">
                            <div class="h101-faq-panel__body">
                                <?php echo esc_html($faq['answer']); ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
