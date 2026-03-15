<?php
/**
 * luisnode functions and definitions
 */

/* Enqueue theme styles */
function luisnode_scripts() {
    wp_enqueue_style( 'luisnode-style', get_stylesheet_uri() );
}
add_action( 'wp_enqueue_scripts', 'luisnode_scripts' );

/* Add core theme support */
add_theme_support( 'post-thumbnails' );
add_theme_support( 'title-tag' );
add_theme_support( 'woocommerce' );

/* Register navigation menu locations */
function luisnode_register_menus() {
    register_nav_menus( array(
        'primary' => __( 'Primary Menu', 'luisnode' ),
        'footer'  => __( 'Footer Menu', 'luisnode' ),
    ) );
}
add_action( 'init', 'luisnode_register_menus' );

/* Remove WooCommerce default sidebar */
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
