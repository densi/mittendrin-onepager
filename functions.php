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
 * Zeichen (Bildmarke ohne Schriftzug) als SVG. Das ist ein Vektor: in jeder
 * Größe scharf, ohne Upload in die Mediathek.
 * [mittendrin_zeichen variante="gelb" hoehe="0"]
 * variante: gelb (Standard), orange, tinte. hoehe="0" heißt: Breite gibt das
 * Layout vor, die Höhe folgt dem Seitenverhältnis.
 */
add_shortcode( 'mittendrin_zeichen', function ( $atts ) {
    $a = shortcode_atts( array( 'variante' => 'gelb', 'hoehe' => '0' ), $atts );

    static $svg = null;
    if ( null === $svg ) {
        $pfad = get_stylesheet_directory() . '/assets/img/zeichen.svg';
        $svg  = file_exists( $pfad ) ? (string) file_get_contents( $pfad ) : '';
    }
    if ( '' === $svg ) {
        return '';
    }

    $farben = array(
        'gelb'   => 'var(--md-lemon)',
        'orange' => 'var(--md-orange)',
        'tinte'  => 'var(--md-ink)',
    );
    $farbe = isset( $farben[ $a['variante'] ] ) ? $farben[ $a['variante'] ] : 'currentColor';

    $stil = 'color:' . $farbe;
    if ( (int) $a['hoehe'] > 0 ) {
        $stil .= ';height:' . (int) $a['hoehe'] . 'px;width:auto';
    }

    return preg_replace( '/<svg\s/', '<svg style="' . esc_attr( $stil ) . '" ', $svg, 1 );
} );

/**
 * Logo aus dem Theme, damit es beim Domainwechsel nicht bricht.
 * [mittendrin_logo variante="violett" hoehe="56" link="nein"]
 * Standard ist link="ja": Das Logo verlinkt auf die Startseite. Mit link="nein"
 * bleibt es ein reines Bild (z. B. im Fuß).
 */
add_shortcode( 'mittendrin_logo', function ( $atts ) {
    $a = shortcode_atts( array( 'variante' => 'violett', 'hoehe' => '56', 'link' => 'ja' ), $atts );
    $datei = 'gelb' === $a['variante'] ? 'logo-gelb.png' : 'logo-violett.png';
    $pfad = get_stylesheet_directory() . '/assets/img/' . $datei;
    if ( ! file_exists( $pfad ) ) {
        return '';
    }
    $url = get_stylesheet_directory_uri() . '/assets/img/' . $datei;
    $name = get_bloginfo( 'name' );
    $img = sprintf(
        '<img class="md-logo-bild" src="%s" alt="%s" style="height:%dpx;width:auto" />',
        esc_url( $url ),
        esc_attr( $name ? $name : 'Mittendrin Weimar' ),
        (int) $a['hoehe']
    );

    if ( 'ja' === $a['link'] ) {
        return sprintf(
            '<a class="md-logo-link" href="%s" rel="home">%s</a>',
            esc_url( home_url( '/' ) ),
            $img
        );
    }

    return $img;
} );
