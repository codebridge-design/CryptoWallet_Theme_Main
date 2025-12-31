<?php

//basic theme features
add_action( 'after_setup_theme', function () {
    load_theme_textdomain( 'cryptowallet', get_template_directory() . '/languages' );

    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', [ 'search-form', 'gallery', 'caption' ] );

    add_theme_support( 'custom-logo', [
        'height'      => 40,
        'width'       => 160,
        'flex-height' => true,
        'flex-width'  => true,
    ] );

    register_nav_menus( [
        'primary' => __( 'Primary Menu', 'cryptowallet' ),
        'footer'  => __( 'Footer Menu', 'cryptowallet' ),
    ] );

    if ( function_exists( 'pll_register_string' ) ) {
        pll_register_string(
            'header_cta',
            'Create a wallet',
            'Header'
        );
    }
} );

// styles/scripts
add_action( 'wp_enqueue_scripts', function () {
    $theme_dir = get_template_directory();
    $theme_uri = get_template_directory_uri();
    $css_path = $theme_dir . '/assets/dist/css/main.min.css';

    wp_enqueue_style(
        'cryptowallet-main',
        $theme_uri . '/assets/dist/css/main.min.css',
        [],
        file_exists( $css_path ) ? filemtime( $css_path ) : null
    );

    // Slick JS
    $slick_path = $theme_dir . '/assets/js/slick.min.js';

    if ( file_exists( $slick_path ) ) {
        wp_enqueue_script(
            'slick',
            $theme_uri . '/assets/js/slick.min.js',
            [ 'jquery' ],
            filemtime( $slick_path ),
            true
        );
    }
    $main_js_path = $theme_dir . '/assets/js/main.js';

    wp_enqueue_script(
        'cryptowallet-main',
        $theme_uri . '/assets/js/main.js',
        file_exists( $slick_path ) ? [ 'jquery', 'slick' ] : [ 'jquery' ],
        file_exists( $main_js_path ) ? filemtime( $main_js_path ) : null,
        true
    );
} );

//(optional) remove the admin bar on the front
add_filter( 'show_admin_bar', '__return_false' );

//hides the active language in all language menus
add_filter( 'pll_the_languages_args', function ( $args ) {
    $args['hide_current'] = true;
    return $args;
});

/**
 * CPT
 */
function cw_register_card_cpt() {
    $labels = [
        'name'          => __( 'Content Cards', 'cryptowallet' ),
        'singular_name' => __( 'Content Card', 'cryptowallet' ),
        'menu_name'     => __( 'Content Cards', 'cryptowallet' ),
    ];

    $args = [
        'labels'             => $labels,
        'public'             => false,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'menu_icon'          => 'dashicons-screenoptions',
        'supports'           => [ 'title', 'editor', 'thumbnail', 'page-attributes' ],
        'hierarchical'       => false,
        'has_archive'        => false,
        'publicly_queryable' => false,
        'rewrite'            => false,
    ];

    register_post_type( 'cw_card', $args );

    // taxonomy for grouping cards into blocks
    register_taxonomy(
        'cw_card_group',
        'cw_card',
        [
            'label'        => __( 'Card Groups', 'cryptowallet' ),
            'public'       => false,
            'show_ui'      => true,
            'hierarchical' => false,
        ]
    );
}
add_action( 'init', 'cw_register_card_cpt' );

add_filter( 'pll_get_post_types', function( $post_types, $is_settings ) {
    $post_types['cw_card'] = 'cw_card';
    return $post_types;
}, 10, 2 );
