<?php
/**
 * Fonctions et définitions du thème InnovLaTuque.
 * @package InnovLaTuque_Thème
 */

if ( ! defined( 'INNOVLATUQUE_VERSION' ) ) {
	define( 'INNOVLATUQUE_VERSION', wp_get_theme( get_template() )->get( 'Version' ) );
}

/**
 * Configure les fonctionnalités de base du thème.
 */
function innovlatuque_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	register_nav_menus( array( 'primary' => esc_html__( 'Menu Principal', 'innovlatuquetheme' ) ) );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo' );
}
add_action( 'after_setup_theme', 'innovlatuque_setup' );

/**
 * Enregistre les zones de widgets.
 */
function innovlatuque_widgets_init() {
	for ( $column = 1; $column <= 4; $column++ ) {
		register_sidebar(
			array(
				/* translators: %d: numéro de colonne du pied de page. */
				'name'          => sprintf( __( 'Pied de page - Colonne %d', 'innovlatuquetheme' ), $column ),
				'id'            => 'footer-' . $column,
				'before_widget' => '<div id="%1$s" class="widget %2$s">',
				'after_widget'  => '</div>',
				'before_title'  => '<h4 class="text-lg font-semibold text-white mb-4">',
				'after_title'   => '</h4>',
			)
		);
	}
}
add_action( 'widgets_init', 'innovlatuque_widgets_init' );

/**
 * Le module compagnon est facultatif. Ne pas afficher de formulaire inutilisable.
 */
function innovlatuque_has_assistant() {
	return function_exists( 'innovlatuque_gemini_can_generate' ) && innovlatuque_gemini_can_generate();
}

/**
 * Charge les ressources locales et les libellés de l'interface.
 */
function innovlatuque_enqueue_scripts() {
	$uri = get_template_directory_uri();

	wp_enqueue_style( 'innovlatuque-utilities', $uri . '/assets/css/theme.min.css', array(), INNOVLATUQUE_VERSION );
	wp_enqueue_style( 'innovlatuque-style', $uri . '/style.css', array( 'innovlatuque-utilities' ), INNOVLATUQUE_VERSION );
	if ( is_child_theme() ) {
		wp_enqueue_style( 'innovlatuque-child', get_stylesheet_uri(), array( 'innovlatuque-style' ), wp_get_theme()->get( 'Version' ) );
	}

	wp_enqueue_script( 'innovlatuque-mode', $uri . '/assets/js/mode.js', array(), INNOVLATUQUE_VERSION, false );
	wp_enqueue_script( 'innovlatuque-main-js', $uri . '/assets/js/main.js', array(), INNOVLATUQUE_VERSION, true );

	$file = get_template_directory() . '/assets/js/translations.json';
	$data = array(
		'translations' => is_readable( $file ) ? json_decode( file_get_contents( $file ), true ) : array(),
	);

	if ( is_front_page() && innovlatuque_has_assistant() ) {
		$data['endpoint'] = rest_url( 'innovlatuque/v1/generate' );
		$data['nonce']    = wp_create_nonce( 'wp_rest' );
	}

	wp_add_inline_script(
		'innovlatuque-main-js',
		'window.innovlatuqueData = ' . wp_json_encode( $data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ) . ';',
		'before'
	);
}
add_action( 'wp_enqueue_scripts', 'innovlatuque_enqueue_scripts' );

require_once get_template_directory() . '/inc/customizer.php';
