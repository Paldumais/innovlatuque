<?php
/**
 * Custom Post Type: Organisation
 * 
 * @package InnovLaTuque_Thème
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

/**
 * Register Organisation Custom Post Type
 */
function innovlatuque_register_organisation_cpt() {
    $labels = [
        'name'                  => _x( 'Organisations', 'Post Type General Name', 'innovlatuquetheme' ),
        'singular_name'         => _x( 'Organisation', 'Post Type Singular Name', 'innovlatuquetheme' ),
        'menu_name'             => __( 'Organisations', 'innovlatuquetheme' ),
        'name_admin_bar'        => __( 'Organisation', 'innovlatuquetheme' ),
        'archives'              => __( 'Archives des organisations', 'innovlatuquetheme' ),
        'attributes'            => __( 'Attributs de l\'organisation', 'innovlatuquetheme' ),
        'parent_item_colon'     => __( 'Organisation parente:', 'innovlatuquetheme' ),
        'all_items'             => __( 'Toutes les organisations', 'innovlatuquetheme' ),
        'add_new_item'          => __( 'Ajouter une nouvelle organisation', 'innovlatuquetheme' ),
        'add_new'               => __( 'Ajouter', 'innovlatuquetheme' ),
        'new_item'              => __( 'Nouvelle organisation', 'innovlatuquetheme' ),
        'edit_item'             => __( 'Modifier l\'organisation', 'innovlatuquetheme' ),
        'update_item'           => __( 'Mettre à jour l\'organisation', 'innovlatuquetheme' ),
        'view_item'             => __( 'Voir l\'organisation', 'innovlatuquetheme' ),
        'view_items'            => __( 'Voir les organisations', 'innovlatuquetheme' ),
        'search_items'          => __( 'Rechercher une organisation', 'innovlatuquetheme' ),
        'not_found'             => __( 'Aucune organisation trouvée', 'innovlatuquetheme' ),
        'not_found_in_trash'    => __( 'Aucune organisation trouvée dans la corbeille', 'innovlatuquetheme' ),
        'featured_image'        => __( 'Image à la une', 'innovlatuquetheme' ),
        'set_featured_image'    => __( 'Définir l\'image à la une', 'innovlatuquetheme' ),
        'remove_featured_image' => __( 'Retirer l\'image à la une', 'innovlatuquetheme' ),
        'use_featured_image'    => __( 'Utiliser comme image à la une', 'innovlatuquetheme' ),
        'insert_into_item'      => __( 'Insérer dans l\'organisation', 'innovlatuquetheme' ),
        'uploaded_to_this_item' => __( 'Téléversé vers cette organisation', 'innovlatuquetheme' ),
        'items_list'            => __( 'Liste des organisations', 'innovlatuquetheme' ),
        'items_list_navigation' => __( 'Navigation de la liste des organisations', 'innovlatuquetheme' ),
        'filter_items_list'     => __( 'Filtrer la liste des organisations', 'innovlatuquetheme' ),
    ];

    $args = [
        'label'                 => __( 'Organisation', 'innovlatuquetheme' ),
        'description'           => __( 'Organisations et entreprises locales', 'innovlatuquetheme' ),
        'labels'                => $labels,
        'supports'              => [ 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ],
        'taxonomies'            => [],
        'hierarchical'          => false,
        'public'                => true,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_position'         => 5,
        'menu_icon'             => 'dashicons-building',
        'show_in_admin_bar'     => true,
        'show_in_nav_menus'     => true,
        'can_export'            => true,
        'has_archive'           => true,
        'exclude_from_search'   => false,
        'publicly_queryable'    => true,
        'capability_type'       => 'post',
        'show_in_rest'          => true,
    ];

    register_post_type( 'organisation', $args );
}
add_action( 'init', 'innovlatuque_register_organisation_cpt', 0 );
