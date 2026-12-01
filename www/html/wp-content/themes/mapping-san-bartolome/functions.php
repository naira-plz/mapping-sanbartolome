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

/**
 * Cargar Leaflet y el mapa interactivo de San Bartolomé.
 */

function mapping_san_bartolome_map_scripts() {

    // Cargar los estilos de Leaflet.
    wp_enqueue_style(
        'leaflet-css',
        'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css',
        array(),
        '1.9.4'
    );

    // Cargar la biblioteca Leaflet.
    wp_enqueue_script(
        'leaflet-js',
        'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js',
        array(),
        '1.9.4',
        true
    );

    wp_enqueue_script(
        'mapping-map-js',
        get_stylesheet_directory_uri() . '/assets/js/mapping-map.js',
        array('leaflet-js'),
        '1.0.0',
        true
    );
}

add_action('wp_enqueue_scripts', 'mapping_san_bartolome_map_scripts');
