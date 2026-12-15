<?php
/**
 * Compatibilité avec la clé enregistrée par les versions 4.2.x.
 *
 * @package InnovLaTuque
 */

function innovlatuque_customize_register( $wp_customize ) {
	if ( defined( 'INNOVLATUQUE_GEMINI_API_KEY' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$wp_customize->add_section(
		'innovlatuque_settings',
		array(
			'title'    => __( 'Paramètres InnovLaTuque', 'innovlatuquetheme' ),
			'priority' => 30,
		)
	);
	$wp_customize->add_setting(
		'gemini_api_key',
		array(
			'capability'        => 'manage_options',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'gemini_api_key',
		array(
			'label'       => __( 'Clé API Gemini', 'innovlatuquetheme' ),
			'description' => __( 'Nécessite l’extension InnovLaTuque Gemini. La clé sera enregistrée dans la base de données. En production, privilégiez la constante INNOVLATUQUE_GEMINI_API_KEY.', 'innovlatuquetheme' ),
			'section'     => 'innovlatuque_settings',
			'type'        => 'password',
		)
	);
}
add_action( 'customize_register', 'innovlatuque_customize_register' );
