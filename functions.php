<?php
/**
 * Fonctions et définitions du thème InnovLaTuque.
 * @package InnovLaTuque_Thème
 */

if ( ! defined( 'INNOVLATUQUE_VERSION' ) ) {
	define( 'INNOVLATUQUE_VERSION', '5.0.0' );
}

/**
 * Charge les fichiers additionnels du thème.
 */
$theme_inc_path = get_template_directory() . '/inc';

// Core theme setup
require_once $theme_inc_path . '/theme-setup.php';

// Scripts and styles enqueueing
require_once $theme_inc_path . '/enqueue-scripts.php';

// Widget areas
require_once $theme_inc_path . '/widgets.php';

// Template helper functions
require_once $theme_inc_path . '/template-functions.php';

// Customizer
require_once $theme_inc_path . '/customizer.php';

// Navigation walker
require_once $theme_inc_path . '/class-tailwind-nav-walker.php';

// Custom Post Types
require_once $theme_inc_path . '/cpt-organisation.php';

// REST API customizations
require_once $theme_inc_path . '/rest-api.php';

