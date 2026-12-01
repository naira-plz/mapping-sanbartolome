<?php
/**
 * Funciones del tema hijo Mapping San Bartolomé.
 */

add_action('wp_enqueue_scripts', 'mapping_san_bartolome_styles');

function mapping_san_bartolome_styles() {
    wp_enqueue_style(
        'astra-theme-css',
        get_template_directory_uri() . '/style.css'
    );

    wp_enqueue_style(
        'mapping-san-bartolome-style',
        get_stylesheet_uri(),
        array('astra-theme-css'),
        '1.0.0'
    );
}