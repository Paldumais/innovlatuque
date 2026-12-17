<?php
/**
 * Fonctions et définitions du thème InnovLaTuque.
 * @package InnovLaTuque_Thème
 */

require_once __DIR__ . '/transport.php';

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
	// Conserver le nom de dépendance utilisé par les thèmes enfants.
	wp_register_style( 'innovlatuque-style', false, array( 'innovlatuque-utilities' ), INNOVLATUQUE_VERSION );
	wp_enqueue_style( 'innovlatuque-style' );
	if ( is_child_theme() ) {
		wp_enqueue_style( 'innovlatuque-child', get_stylesheet_uri(), array( 'innovlatuque-style' ), wp_get_theme()->get( 'Version' ) );
	}

	// WordPress 6.3+ applique defer. Les versions antérieures gardent le pied de page.
	wp_enqueue_script( 'innovlatuque-main-js', $uri . '/assets/js/main.js', array(), INNOVLATUQUE_VERSION, true );
	wp_script_add_data( 'innovlatuque-main-js', 'strategy', 'defer' );

	$file = get_template_directory() . '/assets/js/translations.json';
	$data = array(
		'translations' => is_readable( $file ) ? json_decode( file_get_contents( $file ), true ) : array(),
	);

	if ( is_front_page() && ! is_paged() && innovlatuque_has_assistant() ) {
		wp_enqueue_script( 'innovlatuque-assistant', $uri . '/assets/js/assistant.js', array( 'innovlatuque-main-js' ), INNOVLATUQUE_VERSION, true );
		wp_script_add_data( 'innovlatuque-assistant', 'strategy', 'defer' );
		$data['endpoint'] = rest_url( 'innovlatuque/v1/generate' );
		$data['nonce']    = wp_create_nonce( 'wp_rest' );
	} elseif ( is_array( $data['translations'] ) ) {
		// Les libellés de rédaction sont inutiles sur les pages publiques.
		foreach ( $data['translations'] as $locale => $labels ) {
			unset( $data['translations'][ $locale ]['assistant'] );
		}
	}

	wp_add_inline_script(
		'innovlatuque-main-js',
		'window.innovlatuqueData = ' . wp_json_encode( $data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ) . ';',
		'before'
	);
}
add_action( 'wp_enqueue_scripts', 'innovlatuque_enqueue_scripts' );

/**
 * Appliquer le mode de couleur avant le premier rendu, sans requête bloquante.
 */
function innovlatuque_critical_assets() {
	printf(
		'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
		esc_url( get_template_directory_uri() . '/assets/fonts/dm-sans-latin.woff2' )
	);
	$file = get_template_directory() . '/assets/js/mode.js';
	if ( is_readable( $file ) ) {
		wp_print_inline_script_tag( file_get_contents( $file ), array( 'id' => 'innovlatuque-mode' ) );
	}
}
add_action( 'wp_head', 'innovlatuque_critical_assets', 1 );

/**
 * WordPress ajoute par défaut les anciens articles épinglés après la pagination.
 * Les classer dans la requête du blogue évite de les répéter aux pages suivantes.
 */
function innovlatuque_prepare_blog( $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! $query->is_home() || $query->is_feed()
		|| $query->get( 'ignore_sticky_posts' ) || $query->get( 'suppress_filters' ) ) {
		return;
	}

	$sticky = wp_parse_id_list( get_option( 'sticky_posts', array() ) );
	if ( $sticky ) {
		$query->set( 'ignore_sticky_posts', true );
		$query->set( 'innovlatuque_sticky_ids', $sticky );
	}
}
add_action( 'pre_get_posts', 'innovlatuque_prepare_blog', 20 );

function innovlatuque_blog_order( $orderby, $query ) {
	global $wpdb;

	$sticky = $query->get( 'innovlatuque_sticky_ids' );
	if ( ! $sticky || ! $query->is_main_query() || ! $query->is_home() ) {
		return $orderby;
	}

	$ids   = implode( ',', array_map( 'absint', $sticky ) );
	$order = "CASE WHEN $wpdb->posts.ID IN ($ids) THEN 0 ELSE 1 END";
	if ( $orderby ) {
		$order .= ', ' . $orderby;
	}
	return $order . ", $wpdb->posts.ID DESC";
}
add_filter( 'posts_orderby', 'innovlatuque_blog_order', 10, 2 );
