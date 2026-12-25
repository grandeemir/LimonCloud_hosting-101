<?php
/**
 * Command Search Modal (⌘K / '/')
 *
 * @package Hosting101
 */

declare(strict_types=1);
?>
<div class="h101-modal" id="h101-cmd-modal" role="dialog" aria-modal="true" aria-labelledby="h101-cmd-label" hidden>
    <div class="h101-modal__dialog">
        <div class="h101-cmd__head">
            <?php echo h101_icon('search', 18); ?>
            <label for="h101-cmd-input" id="h101-cmd-label" class="sr-only"><?php esc_html_e('Search Hosting 101', 'hosting-101'); ?></label>
            <input type="search" id="h101-cmd-input" class="h101-cmd__input" placeholder="<?php esc_attr_e('Search hosts, speed benchmarks, or guides...', 'hosting-101'); ?>" autocomplete="off">
            <button type="button" class="h101-btn h101-btn--ghost h101-btn--sm" id="h101-cmd-close" aria-label="<?php esc_attr_e('Close search', 'hosting-101'); ?>">ESC</button>
        </div>
        <div class="h101-cmd__results" id="h101-cmd-results">
            <a class="h101-cmd__item" href="<?php echo esc_url(h101_page_url('compare')); ?>">
                <span><strong><?php esc_html_e('Compare All Hosts', 'hosting-101'); ?></strong><br><small style="color:var(--h101-ink-muted);"><?php esc_html_e('Filter & sort all 8 audited providers', 'hosting-101'); ?></small></span>
                <span class="h101-pill">Matrix</span>
            </a>
            <a class="h101-cmd__item" href="<?php echo esc_url(h101_page_url('benchmarks')); ?>">
                <span><strong><?php esc_html_e('2027 Speed Benchmarks', 'hosting-101'); ?></strong><br><small style="color:var(--h101-ink-muted);"><?php esc_html_e('Americas, Europe & Asia Pacific speed data', 'hosting-101'); ?></small></span>
                <span class="h101-pill h101-pill--evergreen">Speed</span>
            </a>
            <a class="h101-cmd__item" href="<?php echo esc_url(h101_page_url('deals')); ?>">
                <span><strong><?php esc_html_e('New Year 2027 Verified Deals', 'hosting-101'); ?></strong><br><small style="color:var(--h101-ink-muted);"><?php esc_html_e('Savings up to 78% + budget estimator', 'hosting-101'); ?></small></span>
                <span class="h101-pill h101-pill--gold">2027</span>
            </a>
        </div>
        <div class="h101-cmd__foot">
            <span><?php esc_html_e('Type to search providers & guides instantly', 'hosting-101'); ?></span>
            <span><kbd class="h101-kbd">ESC</kbd> <?php esc_html_e('to close', 'hosting-101'); ?></span>
        </div>
    </div>
</div>
