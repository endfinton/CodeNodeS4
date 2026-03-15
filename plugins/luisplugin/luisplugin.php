<?php
/**
 * Plugin Name: Proyecto
 * Description: Plugin personalizado para CodeNode Semana 4.
 * Version: 1.0
 * Author: Luis
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'init', function() {
    register_post_type( 'proyecto', [
        'public'       => true,
        'label'        => 'Proyecto',
        'menu_icon'    => 'dashicons-portfolio',
        'show_in_rest' => true, 
        'supports'     => [ 'title', 'editor', 'thumbnail', 'excerpt' ], 
        'has_archive'  => true,
    ]);
});


add_action( 'rest_api_init', function () {
    register_rest_route( 'luisplugin/v1', '/titulos', array(
        'methods'  => 'GET',
        'callback' => 'luisplugin_obtener_titulos_proyectos',
        'permission_callback' => '__return_true', // Público
    ) );
} );

function luisplugin_obtener_titulos_proyectos() {
    $proyectos = get_posts( array(
        'post_type'      => 'proyecto',
        'posts_per_page' => -1, // Traer todos
        'status'         => 'publish',
    ) );

    if ( empty( $proyectos ) ) {
        return new WP_Error( 'no_proyectos', 'No se encontraron proyectos', array( 'status' => 404 ) );
    }

    $titulos = array();
    foreach ( $proyectos as $p ) {
        $titulos[] = $p->post_title;
    }

    return rest_ensure_response( $titulos );
}
