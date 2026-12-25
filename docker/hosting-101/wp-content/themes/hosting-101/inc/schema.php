<?php
/**
 * Schema.org JSON-LD Structured Data (Organization, WebSite, FAQPage, TechArticle, Review)
 *
 * @package Hosting101
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

add_action('wp_head', static function (): void {
    $graph = [];

    // 1. Organization + WebSite (Global)
    $graph[] = [
        '@type' => 'Organization',
        '@id'   => home_url('/#organization'),
        'name'  => 'Hosting 101',
        'url'   => home_url('/'),
        'sameAs' => [],
    ];

    $graph[] = [
        '@type'           => 'WebSite',
        '@id'             => home_url('/#website'),
        'url'             => home_url('/'),
        'name'            => 'Hosting 101 — Independent Web Hosting Benchmarks & 101 Guides',
        'publisher'       => ['@id' => home_url('/#organization')],
        'potentialAction' => [
            '@type'       => 'SearchAction',
            'target'      => home_url('/?s={search_term_string}'),
            'query-input' => 'required name=search_term_string',
        ],
    ];

    // 2. FAQPage schema on Homepage & Compare page
    if (is_front_page() || is_page('compare')) {
        $faq_entities = [];
        foreach (h101_get_faqs() as $faq) {
            $faq_entities[] = [
                '@type'          => 'Question',
                'name'           => $faq['question'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text'  => $faq['answer'],
                ],
            ];
        }
        $graph[] = [
            '@type'      => 'FAQPage',
            'mainEntity' => $faq_entities,
        ];
    }

    // 3. Single Editorial Guide or Hosting Provider Review
    if (is_singular('post')) {
        $post = get_post();
        if ($post instanceof WP_Post) {
            $graph[] = [
                '@type'         => 'TechArticle',
                'headline'      => get_the_title($post),
                'description'   => wp_strip_all_tags(get_the_excerpt($post)),
                'datePublished' => get_the_date('c', $post),
                'dateModified'  => get_the_modified_date('c', $post),
                'author'        => [
                    '@type' => 'Person',
                    'name'  => get_the_author_meta('display_name', (int) $post->post_author) ?: 'Hosting 101 Editorial Lab',
                ],
                'publisher'     => ['@id' => home_url('/#organization')],
                'mainEntityOfPage' => get_permalink($post),
            ];
        }
    } elseif (is_singular('hosting_provider')) {
        $post = get_post();
        if ($post instanceof WP_Post) {
            $rating = (float) (get_post_meta($post->ID, '_h101_rating', true) ?: 4.7);
            $price  = (float) (get_post_meta($post->ID, '_h101_price_annual', true) ?: 2.99);
            $graph[] = [
                '@type'        => 'Product',
                'name'         => get_the_title($post) . ' Web Hosting',
                'description'  => wp_strip_all_tags(get_the_excerpt($post)),
                'offers'       => [
                    '@type'         => 'Offer',
                    'priceCurrency' => 'USD',
                    'price'         => number_format($price, 2, '.', ''),
                    'availability'  => 'https://schema.org/InStock',
                ],
                'review'       => [
                    '@type'        => 'Review',
                    'reviewRating' => [
                        '@type'       => 'Rating',
                        'ratingValue' => number_format($rating, 1, '.', ''),
                        'bestRating'  => '5',
                        'worstRating' => '1',
                    ],
                    'author'       => ['@id' => home_url('/#organization')],
                ],
            ];
        }
    }

    $schema = [
        '@context' => 'https://schema.org',
        '@graph'   => $graph,
    ];

    echo "\n<script type=\"application/ld+json\">" . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "</script>\n";
}, 5);
