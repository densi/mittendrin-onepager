<?php
/**
 * Mittendrin OnePager: Theme-Setup.
 */

add_action( 'after_setup_theme', function () {
    add_theme_support( 'editor-styles' );
    add_editor_style( 'assets/css/mittendrin.css' );
} );

add_action( 'wp_enqueue_scripts', function () {
    $css = get_stylesheet_directory() . '/assets/css/mittendrin.css';
    if ( file_exists( $css ) ) {
        wp_enqueue_style(
            'mittendrin-onepager',
            get_stylesheet_directory_uri() . '/assets/css/mittendrin.css',
            array(),
            (string) filemtime( $css )
        );
    }
} );

add_action( 'init', function () {
    register_block_pattern_category(
        'mittendrin',
        array( 'label' => __( 'Mittendrin', 'mittendrin-onepager' ) )
    );
} );

/**
 * Logo aus dem Theme, damit es beim Domainwechsel nicht bricht.
 * [mittendrin_logo variante="violett" hoehe="56"]
 */
add_shortcode( 'mittendrin_logo', function ( $atts ) {
    $a = shortcode_atts( array( 'variante' => 'violett', 'hoehe' => '56' ), $atts );
    $datei = 'gelb' === $a['variante'] ? 'logo-gelb.png' : 'logo-violett.png';
    $pfad = get_stylesheet_directory() . '/assets/img/' . $datei;
    if ( ! file_exists( $pfad ) ) {
        return '';
    }
    $url = get_stylesheet_directory_uri() . '/assets/img/' . $datei;
    return sprintf(
        '<img class="md-logo-bild" src="%s" alt="Mittendrin Weimar" style="height:%dpx;width:auto" />',
        esc_url( $url ),
        (int) $a['hoehe']
    );
} );
