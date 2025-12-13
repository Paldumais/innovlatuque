<?php
/**
 * REST API Customizations
 * 
 * @package InnovLaTuque_Thème
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

/**
 * Add custom REST API endpoints for the theme.
 */
function innovlatuque_register_rest_routes() {
    // Register a custom endpoint for project submissions
    register_rest_route( 'innovlatuque/v1', '/submit-project', [
        'methods'             => 'POST',
        'callback'            => 'innovlatuque_handle_project_submission',
        'permission_callback' => '__return_true',
        'args'                => [
            'name' => [
                'required'          => true,
                'sanitize_callback' => 'sanitize_text_field',
            ],
            'email' => [
                'required'          => true,
                'sanitize_callback' => 'sanitize_email',
                'validate_callback' => 'is_email',
            ],
            'project_name' => [
                'required'          => true,
                'sanitize_callback' => 'sanitize_text_field',
            ],
            'description' => [
                'required'          => true,
                'sanitize_callback' => 'sanitize_textarea_field',
            ],
        ],
    ] );
}
add_action( 'rest_api_init', 'innovlatuque_register_rest_routes' );

/**
 * Handle project submission via REST API.
 * 
 * @param WP_REST_Request $request Request object.
 * @return WP_REST_Response|WP_Error Response object or error.
 */
function innovlatuque_handle_project_submission( $request ) {
    // Get parameters
    $name         = $request->get_param( 'name' );
    $email        = $request->get_param( 'email' );
    $project_name = $request->get_param( 'project_name' );
    $description  = $request->get_param( 'description' );

    // Validate email
    if ( ! is_email( $email ) ) {
        return new WP_Error(
            'invalid_email',
            __( 'Adresse email invalide.', 'innovlatuquetheme' ),
            [ 'status' => 400 ]
        );
    }

    // Create the email content
    $to      = get_option( 'admin_email' );
    $subject = sprintf(
        __( 'Nouvelle soumission de projet: %s', 'innovlatuquetheme' ),
        $project_name
    );
    
    $message = sprintf(
        __( "Nom: %s\nEmail: %s\nNom du projet: %s\nDescription:\n%s", 'innovlatuquetheme' ),
        $name,
        $email,
        $project_name,
        $description
    );

    $headers = [
        'Content-Type: text/plain; charset=UTF-8',
        'Reply-To: ' . $email,
    ];

    // Send email
    $sent = wp_mail( $to, $subject, $message, $headers );

    if ( ! $sent ) {
        return new WP_Error(
            'email_failed',
            __( 'Échec de l\'envoi de l\'email.', 'innovlatuquetheme' ),
            [ 'status' => 500 ]
        );
    }

    // Return success response
    return new WP_REST_Response( [
        'success' => true,
        'message' => __( 'Votre projet a été soumis avec succès!', 'innovlatuquetheme' ),
    ], 200 );
}

/**
 * Add custom fields to REST API responses.
 */
function innovlatuque_register_rest_fields() {
    // Add featured image URL to post responses
    register_rest_field( 'post', 'featured_image_url', [
        'get_callback' => function( $post ) {
            return get_the_post_thumbnail_url( $post['id'], 'large' );
        },
        'schema'       => [
            'description' => __( 'URL de l\'image à la une', 'innovlatuquetheme' ),
            'type'        => 'string',
        ],
    ] );

    // Add author name to post responses
    register_rest_field( 'post', 'author_name', [
        'get_callback' => function( $post ) {
            return get_the_author_meta( 'display_name', $post['author'] );
        },
        'schema'       => [
            'description' => __( 'Nom de l\'auteur', 'innovlatuquetheme' ),
            'type'        => 'string',
        ],
    ] );
}
add_action( 'rest_api_init', 'innovlatuque_register_rest_fields' );
