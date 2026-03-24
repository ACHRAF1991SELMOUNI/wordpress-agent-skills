<?php
/**
 * MyRecipenest — Theme Functions
 */

defined('ABSPATH') || exit;

/* =============================================================
   1. ENQUEUE GOOGLE FONTS + THEME STYLESHEET
   ============================================================= */
function myrecipenest_enqueue_assets() {
    // Google Fonts — Playfair Display (headings) + Lato (body/nav)
    wp_enqueue_style(
        'myrecipenest-google-fonts',
        'https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;0,800;1,400;1,600&family=Lato:wght@300;400;600;700;900&display=swap',
        [],
        null
    );

    // Theme stylesheet
    wp_enqueue_style(
        'myrecipenest-style',
        get_stylesheet_uri(),
        ['myrecipenest-google-fonts'],
        wp_get_theme()->get('Version')
    );
}
add_action('enqueue_block_assets', 'myrecipenest_enqueue_assets');

/* =============================================================
   2. SCROLL ANIMATION OBSERVER
   ============================================================= */
function myrecipenest_enqueue_scripts() {
    wp_add_inline_script('myrecipenest-style', '
        document.addEventListener("DOMContentLoaded", function() {
            var observer = new IntersectionObserver(function(entries) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add("is-visible");
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.15, rootMargin: "0px 0px -40px 0px" });

            document.querySelectorAll(".fade-up").forEach(function(el) {
                observer.observe(el);
            });
        });
    ');
}
add_action('wp_enqueue_scripts', 'myrecipenest_enqueue_scripts');

/* =============================================================
   3. THEME SETUP
   ============================================================= */
function myrecipenest_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('responsive-embeds');
    add_theme_support('html5', ['search-form', 'comment-form', 'gallery', 'caption', 'style', 'script']);
    add_theme_support('block-template-parts');

    // Image sizes for recipe cards
    add_image_size('recipe-card',     800, 600, true);
    add_image_size('recipe-featured', 900, 675, true);
    add_image_size('recipe-hero',    1400, 780, true);
}
add_action('after_setup_theme', 'myrecipenest_setup');

/* =============================================================
   4. REGISTER BLOCK PATTERN CATEGORIES
   ============================================================= */
function myrecipenest_register_pattern_categories() {
    register_block_pattern_category('myrecipenest', [
        'label' => __('MyRecipenest', 'myrecipenest'),
    ]);
    register_block_pattern_category('myrecipenest-sections', [
        'label' => __('MyRecipenest — Sections', 'myrecipenest'),
    ]);
}
add_action('init', 'myrecipenest_register_pattern_categories');

/* =============================================================
   5. EXCERPT LENGTH
   ============================================================= */
function myrecipenest_excerpt_length() { return 20; }
add_filter('excerpt_length', 'myrecipenest_excerpt_length');

function myrecipenest_excerpt_more() { return '…'; }
add_filter('excerpt_more', 'myrecipenest_excerpt_more');
