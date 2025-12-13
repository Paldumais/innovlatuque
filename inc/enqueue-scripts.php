<?php
/**
 * Enqueue Scripts and Styles
 * 
 * @package InnovLaTuque_Thème
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

/**
 * Enqueue les scripts et les styles du thème.
 */
function innovlatuque_enqueue_scripts() {
    // Enqueue Google Fonts
    wp_enqueue_style( 
        'google-fonts', 
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap', 
        [], 
        null 
    );

    // Enqueue main stylesheet
    wp_enqueue_style( 
        'innovlatuque-style', 
        get_stylesheet_uri(), 
        [], 
        INNOVLATUQUE_VERSION 
    );

    // Enqueue theme CSS
    wp_enqueue_style( 
        'innovlatuque-theme-css', 
        get_template_directory_uri() . '/assets/css/theme.css', 
        [], 
        INNOVLATUQUE_VERSION 
    );

    // Enqueue Leaflet CSS
    wp_enqueue_style( 
        'leaflet-css', 
        'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css', 
        [], 
        '1.9.4' 
    );

    // Enqueue Swiper CSS
    wp_enqueue_style( 
        'swiper-css', 
        'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css', 
        [], 
        '11.0.0'
    );

    // Enqueue typography CSS for specific pages
    if ( is_singular() || is_archive() || is_home() ) {
        wp_enqueue_style( 
            'innovlatuque-typography', 
            get_template_directory_uri() . '/assets/css/typography.css', 
            [], 
            INNOVLATUQUE_VERSION 
        );
    }

    // Enqueue editor styles for Gutenberg
    add_editor_style( 'assets/css/editor-style.css' );

    // Enqueue TailwindCSS
    wp_enqueue_script( 
        'tailwindcss', 
        'https://cdn.tailwindcss.com', 
        [], 
        null, 
        false 
    );

    // Enqueue Leaflet JS
    wp_enqueue_script( 
        'leaflet-js', 
        'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js', 
        [], 
        '1.9.4', 
        true 
    );

    // Enqueue Tone.js
    wp_enqueue_script( 
        'tone-js', 
        'https://cdnjs.cloudflare.com/ajax/libs/tone/14.7.77/Tone.js', 
        [], 
        '14.7.77', 
        true 
    );

    // Enqueue Swiper JS
    wp_enqueue_script( 
        'swiper-js', 
        'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', 
        [], 
        '11.0.0', 
        true 
    );

    // Enqueue theme JavaScript files
    wp_enqueue_script( 
        'innovlatuque-dark-mode', 
        get_template_directory_uri() . '/assets/js/dark-mode.js', 
        [], 
        INNOVLATUQUE_VERSION, 
        true 
    );

    wp_enqueue_script( 
        'innovlatuque-modal', 
        get_template_directory_uri() . '/assets/js/modal.js', 
        [], 
        INNOVLATUQUE_VERSION, 
        true 
    );

    wp_enqueue_script( 
        'innovlatuque-aos', 
        get_template_directory_uri() . '/assets/js/aos-init.js', 
        [], 
        INNOVLATUQUE_VERSION, 
        true 
    );

    // Enqueue adventure planner on front page
    if ( is_front_page() ) {
        wp_enqueue_script( 
            'innovlatuque-adventure-planner', 
            get_template_directory_uri() . '/assets/js/adventure-planner.js', 
            [], 
            INNOVLATUQUE_VERSION, 
            true 
        );
    }

    // Enqueue Swiper initialization on blog pages
    if ( is_home() || is_archive() ) {
        wp_enqueue_script( 
            'innovlatuque-swiper-init', 
            get_template_directory_uri() . '/assets/js/swiper-init.js', 
            ['swiper-js'], 
            INNOVLATUQUE_VERSION, 
            true 
        );
    }

    // Enqueue main JS
    wp_enqueue_script( 
        'innovlatuque-main-js', 
        get_template_directory_uri() . '/assets/js/main.js', 
        ['leaflet-js', 'tone-js', 'swiper-js'], 
        INNOVLATUQUE_VERSION, 
        true 
    );
    
    // Pass PHP data to JavaScript securely
    $translations_file = get_template_directory() . '/assets/js/translations.json';
    $translations_data = '{}';
    
    if ( file_exists( $translations_file ) ) {
        $file_content = file_get_contents( $translations_file );
        $decoded = json_decode( $file_content, true );
        
        if ( json_last_error() === JSON_ERROR_NONE && is_array( $decoded ) ) {
            $translations_data = wp_json_encode( $decoded );
        }
    }
    
    wp_localize_script('innovlatuque-main-js', 'wpData', [
        'rest_url'     => esc_url_raw( rest_url() ),
        'nonce'        => wp_create_nonce( 'wp_rest' ),
        'translations' => $translations_data,
    ]);

    // Enqueue comment reply script
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'innovlatuque_enqueue_scripts' );
