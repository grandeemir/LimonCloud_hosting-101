<?php
/**
 * Template Name: Contact
 * Clean Contact Form backed by nonce-protected REST endpoint.
 *
 * @package Hosting101
 */

declare(strict_types=1);

get_header();
?>

<section class="h101-section h101-section--compact" style="border-bottom:1px solid var(--h101-border);">
    <div class="h101-container">
        <span class="h101-pill"><?php echo h101_icon('globe', 13); ?> Get in Touch</span>
        <h1 class="h101-hero__title" style="font-size:clamp(2.1rem,3.6vw,3rem);max-width:20ch;">
            <?php esc_html_e('Contact Hosting 101', 'hosting-101'); ?>
        </h1>
        <p class="h101-hero__lead">
            <?php esc_html_e('Suggest a host for testing, flag a pricing change, or ask a question about our 2027 reviews.', 'hosting-101'); ?>
        </p>
    </div>
</section>

<section class="h101-section">
    <div class="h101-container">
        <div style="display:grid;grid-template-columns:1.15fr 0.85fr;gap:36px;align-items:start;">
            <form class="h101-bm-shell" id="h101-contact-form" novalidate style="display:grid;gap:18px;">
                <input type="text" name="company_website" tabindex="-1" autocomplete="off" class="sr-only" aria-hidden="true">

                <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px;">
                    <div class="h101-field">
                        <label for="h101-c-name"><?php esc_html_e('Full Name', 'hosting-101'); ?> *</label>
                        <input class="h101-input" type="text" id="h101-c-name" name="name" required placeholder="Alex Rivera">
                    </div>
                    <div class="h101-field">
                        <label for="h101-c-email"><?php esc_html_e('Email Address', 'hosting-101'); ?> *</label>
                        <input class="h101-input" type="email" id="h101-c-email" name="email" required placeholder="alex@company.com">
                    </div>
                </div>

                <div class="h101-field">
                    <label for="h101-c-topic"><?php esc_html_e('Topic', 'hosting-101'); ?></label>
                    <select class="h101-select" id="h101-c-topic" name="topic">
                        <option value="Host Review Request"><?php esc_html_e('Suggest a Host to Test', 'hosting-101'); ?></option>
                        <option value="Deal Update"><?php esc_html_e('Report a Deal or Price Change', 'hosting-101'); ?></option>
                        <option value="Hosting Advice"><?php esc_html_e('General Hosting Question', 'hosting-101'); ?></option>
                        <option value="Editorial Feedback"><?php esc_html_e('Editorial Feedback', 'hosting-101'); ?></option>
                    </select>
                </div>

                <div class="h101-field">
                    <label for="h101-c-message"><?php esc_html_e('Message', 'hosting-101'); ?> *</label>
                    <textarea class="h101-textarea" id="h101-c-message" name="message" rows="5" required placeholder="<?php esc_attr_e('Tell us how we can help...', 'hosting-101'); ?>"></textarea>
                </div>

                <div id="h101-contact-feedback" role="status" aria-live="polite" style="display:none;padding:12px 14px;border-radius:var(--h101-radius-sm);font-size:0.9rem;"></div>

                <button type="submit" class="h101-btn h101-btn--primary h101-btn--lg">
                    <?php esc_html_e('Send Message', 'hosting-101'); ?> <?php echo h101_icon('arrow-right', 16); ?>
                </button>
            </form>

            <aside class="h101-bento__card">
                <div>
                    <span class="h101-pill h101-pill--evergreen"><span class="h101-dot"></span> Typical Reply &lt; 24 Hours</span>
                    <h2 style="margin-top:16px;font-size:1.35rem;"><?php esc_html_e('Editorial Standards', 'hosting-101'); ?></h2>
                    <ul class="h101-feature-list" style="margin-top:16px;margin-bottom:0;">
                        <li><?php echo h101_icon('check', 16); ?><span>We never accept paid placements or sponsored rankings.</span></li>
                        <li><?php echo h101_icon('check', 16); ?><span>Every pricing or spec update is verified before publishing.</span></li>
                        <li><?php echo h101_icon('check', 16); ?><span>Reader privacy is respected—your email is never shared.</span></li>
                    </ul>
                </div>
            </aside>
        </div>
    </div>
</section>

<?php
get_footer();
