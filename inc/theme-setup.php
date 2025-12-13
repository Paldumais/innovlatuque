<?php
/**
 * Theme Setup Functions
 * 
 * @package InnovLaTuque_Thème
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

/**
 * Configure les fonctionnalités de base du thème.
 */
function innovlatuque_setup() {
    // Add default posts and comments RSS feed links to head.
    add_theme_support( 'automatic-feed-links' );

    // Let WordPress manage the document title.
    add_theme_support( 'title-tag' );

    // Enable support for Post Thumbnails on posts and pages.
    add_theme_support( 'post-thumbnails' );

    // Register navigation menus.
    register_nav_menus( [
        'primary' => esc_html__( 'Menu Principal', 'innovlatuquetheme' ),
    ] );

    // Switch default core markup to output valid HTML5.
    add_theme_support( 'html5', [
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ] );

    // Add theme support for custom logo.
    add_theme_support( 'custom-logo', [
        'height'      => 100,
        'width'       => 400,
        'flex-height' => true,
        'flex-width'  => true,
    ] );

    // Add support for full and wide align images.
    add_theme_support( 'align-wide' );

    // Add support for editor styles.
    add_theme_support( 'editor-styles' );

    // Add support for responsive embeds.
    add_theme_support( 'responsive-embeds' );

    // Make theme available for translation.
    load_theme_textdomain( 'innovlatuquetheme', get_template_directory() . '/languages' );
}
add_action( 'after_setup_theme', 'innovlatuque_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function innovlatuque_content_width() {
    $GLOBALS['content_width'] = apply_filters( 'innovlatuque_content_width', 1200 );
}
add_action( 'after_setup_theme', 'innovlatuque_content_width', 0 );

/**
 * Exclut les articles à la une de la requête principale sur la page du blogue.
 *
 * @param WP_Query $query The WP_Query instance.
 */
function innovlatuque_exclude_featured_posts( $query ) {
    if ( $query->is_home() && $query->is_main_query() ) {
        $featured_posts_query = new WP_Query([
            'posts_per_page' => 4,
            'post_status'    => 'publish',
        ]);
        
        if ( $featured_posts_query->have_posts() ) {
            $featured_ids = wp_list_pluck( $featured_posts_query->posts, 'ID' );
            $query->set( 'post__not_in', $featured_ids );
        }
        
        wp_reset_postdata();
    }
}
add_action( 'pre_get_posts', 'innovlatuque_exclude_featured_posts' );
