<?php
/**
 * Template Helper Functions
 * 
 * @package InnovLaTuque_Thème
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

/**
 * Get the current year for copyright display.
 * 
 * @return string Current year.
 */
function innovlatuque_get_current_year() {
    return date_i18n( 'Y' );
}

/**
 * Display posted on date.
 * 
 * @param string $format Date format.
 * @return void
 */
function innovlatuque_posted_on( $format = '' ) {
    if ( empty( $format ) ) {
        $format = get_option( 'date_format' );
    }
    
    $time_string = '<time class="entry-date published updated" datetime="%1$s">%2$s</time>';
    
    $time_string = sprintf(
        $time_string,
        esc_attr( get_the_date( DATE_W3C ) ),
        esc_html( get_the_date( $format ) )
    );
    
    echo $time_string; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

/**
 * Display posted by author.
 * 
 * @return void
 */
function innovlatuque_posted_by() {
    $byline = sprintf(
        esc_html_x( 'par %s', 'post author', 'innovlatuquetheme' ),
        '<span class="author vcard"><a class="url fn n" href="' . esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ) . '">' . esc_html( get_the_author() ) . '</a></span>'
    );

    echo '<span class="byline"> ' . $byline . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

/**
 * Display entry footer with categories and tags.
 * 
 * @return void
 */
function innovlatuque_entry_footer() {
    // Hide category and tag text for pages.
    if ( 'post' === get_post_type() ) {
        $categories_list = get_the_category_list( esc_html__( ', ', 'innovlatuquetheme' ) );
        if ( $categories_list ) {
            printf(
                '<span class="cat-links">' . esc_html__( 'Publié dans %1$s', 'innovlatuquetheme' ) . '</span>',
                $categories_list // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
            );
        }

        $tags_list = get_the_tag_list( '', esc_html_x( ', ', 'list item separator', 'innovlatuquetheme' ) );
        if ( $tags_list ) {
            printf(
                '<span class="tags-links">' . esc_html__( 'Étiquettes: %1$s', 'innovlatuquetheme' ) . '</span>',
                $tags_list // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
            );
        }
    }

    if ( ! is_single() && ! post_password_required() && ( comments_open() || get_comments_number() ) ) {
        echo '<span class="comments-link">';
        comments_popup_link(
            sprintf(
                wp_kses(
                    /* translators: %s: post title */
                    __( 'Laisser un commentaire<span class="screen-reader-text"> sur %s</span>', 'innovlatuquetheme' ),
                    [
                        'span' => [
                            'class' => [],
                        ],
                    ]
                ),
                wp_kses_post( get_the_title() )
            )
        );
        echo '</span>';
    }
}

/**
 * Get the excerpt length.
 * 
 * @param int $length Word count.
 * @return string Trimmed excerpt.
 */
function innovlatuque_custom_excerpt( $length = 20 ) {
    return wp_trim_words( get_the_excerpt(), $length, '...' );
}

/**
 * Check if we're on a blog-related page.
 * 
 * @return bool True if on blog page.
 */
function innovlatuque_is_blog() {
    return ( is_archive() || is_author() || is_category() || is_home() || is_single() || is_tag() ) && 'post' === get_post_type();
}

/**
 * Pagination for archive pages.
 * 
 * @return void
 */
function innovlatuque_pagination() {
    the_posts_pagination( [
        'mid_size'  => 2,
        'prev_text' => __( '&larr; Précédent', 'innovlatuquetheme' ),
        'next_text' => __( 'Suivant &rarr;', 'innovlatuquetheme' ),
    ] );
}
