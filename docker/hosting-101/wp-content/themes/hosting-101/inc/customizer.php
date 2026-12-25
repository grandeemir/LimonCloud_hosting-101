<?php
/**
 * WordPress Customizer — Hosting 101 Settings & New Year 2027 Holiday Toggle
 *
 * @package Hosting101
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

add_action('customize_register', static function (WP_Customize_Manager $wp_customize): void {
    $wp_customize->add_panel('h101_panel', [
        'title'       => __('Hosting 101 Theme Settings', 'hosting-101'),
        'description' => __('Control New Year 2027 Holiday Edition, Hero Copy, and Global Defaults.', 'hosting-101'),
        'priority'    => 25,
    ]);

    $wp_customize->add_section('h101_holiday_section', [
        'title' => __('New Year 2027 Holiday Theme', 'hosting-101'),
        'panel' => 'h101_panel',
    ]);

    $wp_customize->add_setting('h101_enable_holiday_2027', [
        'default'           => true,
        'type'              => 'theme_mod',
        'sanitize_callback' => 'rest_sanitize_boolean',
    ]);

    $wp_customize->add_control('h101_enable_holiday_2027', [
        'label'       => __('Enable New Year 2027 Holiday Theme', 'hosting-101'),
        'description' => __('Single toggle for the holiday announcement bar, countdown, champagne-gold accents, and ambient winter shimmer.', 'hosting-101'),
        'section'     => 'h101_holiday_section',
        'type'        => 'checkbox',
    ]);

    $wp_customize->add_setting('h101_holiday_bar_text', [
        'default'           => 'New Year 2027 — Verified Hosting Savings up to 78% + Free Migrations',
        'type'              => 'theme_mod',
        'sanitize_callback' => 'sanitize_text_field',
    ]);

    $wp_customize->add_control('h101_holiday_bar_text', [
        'label'   => __('Announcement Bar Message', 'hosting-101'),
        'section' => 'h101_holiday_section',
        'type'    => 'text',
    ]);

    $wp_customize->add_setting('h101_holiday_end_iso', [
        'default'           => '2027-01-01T23:59:59Z',
        'type'              => 'theme_mod',
        'sanitize_callback' => 'sanitize_text_field',
    ]);

    $wp_customize->add_control('h101_holiday_end_iso', [
        'label'   => __('Countdown Target Date (ISO 8601 UTC)', 'hosting-101'),
        'section' => 'h101_holiday_section',
        'type'    => 'text',
    ]);

    $wp_customize->add_section('h101_hero_section', [
        'title' => __('Homepage Hero & Defaults', 'hosting-101'),
        'panel' => 'h101_panel',
    ]);

    $wp_customize->add_setting('h101_hero_headline', [
        'default'           => 'Find Faster, More Reliable Web Hosting.',
        'type'              => 'theme_mod',
        'sanitize_callback' => 'sanitize_text_field',
    ]);

    $wp_customize->add_control('h101_hero_headline', [
        'label'   => __('Hero Headline', 'hosting-101'),
        'section' => 'h101_hero_section',
        'type'    => 'text',
    ]);

    $wp_customize->add_setting('h101_hero_subheadline', [
        'default'           => 'Independent speed benchmarks, verified uptime, and transparent renewal pricing—so you choose the right host in minutes.',
        'type'              => 'theme_mod',
        'sanitize_callback' => 'sanitize_textarea_field',
    ]);

    $wp_customize->add_control('h101_hero_subheadline', [
        'label'   => __('Hero Subheadline', 'hosting-101'),
        'section' => 'h101_hero_section',
        'type'    => 'textarea',
    ]);

    $wp_customize->add_setting('h101_default_currency', [
        'default'           => 'USD',
        'type'              => 'theme_mod',
        'sanitize_callback' => static function ($val): string {
            return in_array($val, ['USD', 'EUR', 'GBP'], true) ? $val : 'USD';
        },
    ]);

    $wp_customize->add_control('h101_default_currency', [
        'label'   => __('Default Display Currency', 'hosting-101'),
        'section' => 'h101_hero_section',
        'type'    => 'select',
        'choices' => [
            'USD' => 'USD ($)',
            'EUR' => 'EUR (€)',
            'GBP' => 'GBP (£)',
        ],
    ]);
});
