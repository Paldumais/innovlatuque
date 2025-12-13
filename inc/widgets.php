<?php
/**
 * Widget Registration
 * 
 * @package InnovLaTuque_Thème
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

/**
 * Enregistre les zones de widgets.
 */
function innovlatuque_widgets_init() {
    // Footer Widget Area 1
    register_sidebar( [
        'name'          => esc_html__( 'Pied de page - Colonne 1', 'innovlatuquetheme' ),
        'id'            => 'footer-1',
        'description'   => esc_html__( 'Widgets pour la première colonne du pied de page.', 'innovlatuquetheme' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="text-lg font-semibold text-white mb-4">',
        'after_title'   => '</h4>',
    ] );

    // Footer Widget Area 2
    register_sidebar( [
        'name'          => esc_html__( 'Pied de page - Colonne 2', 'innovlatuquetheme' ),
        'id'            => 'footer-2',
        'description'   => esc_html__( 'Widgets pour la deuxième colonne du pied de page.', 'innovlatuquetheme' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="text-lg font-semibold text-white mb-4">',
        'after_title'   => '</h4>',
    ] );

    // Footer Widget Area 3
    register_sidebar( [
        'name'          => esc_html__( 'Pied de page - Colonne 3', 'innovlatuquetheme' ),
        'id'            => 'footer-3',
        'description'   => esc_html__( 'Widgets pour la troisième colonne du pied de page.', 'innovlatuquetheme' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="text-lg font-semibold text-white mb-4">',
        'after_title'   => '</h4>',
    ] );

    // Footer Widget Area 4
    register_sidebar( [
        'name'          => esc_html__( 'Pied de page - Colonne 4', 'innovlatuquetheme' ),
        'id'            => 'footer-4',
        'description'   => esc_html__( 'Widgets pour la quatrième colonne du pied de page.', 'innovlatuquetheme' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="text-lg font-semibold text-white mb-4">',
        'after_title'   => '</h4>',
    ] );
}
add_action( 'widgets_init', 'innovlatuque_widgets_init' );
