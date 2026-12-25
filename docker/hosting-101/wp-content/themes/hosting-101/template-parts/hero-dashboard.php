<?php
/**
 * Luxury Minimal Hero Speed Showcase Card (Zero Overlapping Badges, Zero Jargon)
 *
 * @package Hosting101
 */

declare(strict_types=1);
?>
<div class="h101-dash-stage" data-tilt-stage data-hero-stagger="5">
    <div class="h101-dash" data-tilt-card>
        <div class="h101-dash__topbar">
            <span style="font-family:var(--h101-font-display);font-weight:700;font-size:0.95rem;color:var(--h101-ink);">
                <?php esc_html_e('2027 Global Speed Index', 'hosting-101'); ?>
            </span>
            <span class="h101-pill h101-pill--evergreen" style="font-size:0.72rem;padding:4px 10px;">
                <span class="h101-dot h101-pulse"></span> <?php esc_html_e('Live Verified', 'hosting-101'); ?>
            </span>
        </div>

        <div class="h101-dash__main">
            <div class="h101-ring-box">
                <svg viewBox="0 0 120 120" aria-hidden="true">
                    <circle cx="60" cy="60" r="50" fill="none" stroke="#EAECEF" stroke-width="7"/>
                    <circle class="h101-ring-progress" data-ring-percent="98" cx="60" cy="60" r="50" fill="none" stroke="url(#h101HeroGold)" stroke-width="7" stroke-linecap="round" stroke-dasharray="314.16" stroke-dashoffset="314.16"/>
                    <defs>
                        <linearGradient id="h101HeroGold" x1="0" y1="0" x2="1" y2="1">
                            <stop offset="0%" stop-color="#0F5132"/>
                            <stop offset="60%" stop-color="#C6A14A"/>
                            <stop offset="100%" stop-color="#E8CE88"/>
                        </linearGradient>
                    </defs>
                </svg>
                <div class="h101-ring-box__label">
                    <strong>98</strong>
                    <span>Grade A+</span>
                </div>
            </div>

            <div class="h101-dash__bars">
                <div class="h101-dash__metric">
                    <div class="h101-dash__metric-top">
                        <span><?php esc_html_e('Global Response', 'hosting-101'); ?></span>
                        <strong>94 ms</strong>
                    </div>
                    <div class="h101-dash__track">
                        <div class="h101-dash__fill h101-dash__fill--gold" data-bar-width="94%" style="width:0%;"></div>
                    </div>
                </div>

                <div class="h101-dash__metric">
                    <div class="h101-dash__metric-top">
                        <span><?php esc_html_e('Page Load Speed', 'hosting-101'); ?></span>
                        <strong>0.68 s</strong>
                    </div>
                    <div class="h101-dash__track">
                        <div class="h101-dash__fill" data-bar-width="91%" style="width:0%;"></div>
                    </div>
                </div>

                <div class="h101-dash__metric">
                    <div class="h101-dash__metric-top">
                        <span><?php esc_html_e('12-Month Uptime', 'hosting-101'); ?></span>
                        <strong>99.99%</strong>
                    </div>
                    <div class="h101-dash__track">
                        <div class="h101-dash__fill h101-dash__fill--green" data-bar-width="99%" style="width:0%;"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="h101-dash__latency-grid">
            <div class="h101-latency-chip">
                <span><?php esc_html_e('Americas', 'hosting-101'); ?></span>
                <strong>89 ms</strong>
            </div>
            <div class="h101-latency-chip">
                <span><?php esc_html_e('Europe', 'hosting-101'); ?></span>
                <strong>82 ms</strong>
            </div>
            <div class="h101-latency-chip">
                <span><?php esc_html_e('Asia Pacific', 'hosting-101'); ?></span>
                <strong>108 ms</strong>
            </div>
        </div>
    </div>
</div>
