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

    // Bewegung im Kopf einhängen: die Klasse md-motion muss vor dem ersten
    // Aufbau sitzen, sonst blitzt der Hero kurz auf. Ohne die Datei bleibt
    // die Seite ruhig stehen.
    $js = get_stylesheet_directory() . '/assets/js/motion.js';
    if ( file_exists( $js ) ) {
        wp_enqueue_script(
            'mittendrin-motion',
            get_stylesheet_directory_uri() . '/assets/js/motion.js',
            array(),
            (string) filemtime( $js ),
            array( 'in_footer' => false )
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

/**
 * Newsletter: Anmeldung über Brevo, im Stil des Themes.
 * [mittendrin_newsletter]
 *
 * Der Endpunkt ist das Formular der alten Website, damit beide Seiten in
 * dieselbe Liste schreiben. Wird die Anmeldung in Brevo neu gebaut, ändert
 * sich die Adresse; dann nur hier ersetzen. Die Gestaltung liegt in
 * assets/css/mittendrin.css, das Absenden ohne Seitenwechsel in
 * assets/js/anmeldung.js.
 */
add_shortcode( 'mittendrin_newsletter', function () {
    $js = get_stylesheet_directory() . '/assets/js/anmeldung.js';
    if ( file_exists( $js ) ) {
        wp_enqueue_script(
            'mittendrin-anmeldung',
            get_stylesheet_directory_uri() . '/assets/js/anmeldung.js',
            array(),
            (string) filemtime( $js ),
            true
        );
    }

    $action  = esc_url( 'https://sibforms.com/serve/MUIFADsfWKyVDE5UsnrVMgCyCaw6cp4Lhptg6XglNfcvVtYrcasmTvj7xNLTD41XyKbrfniZOMPoCuYsrNQFvbrap20dp8uH9n2RLUK41dWTdu7KnD05p0I8kIqCYDrTXbMtrDGfpP2x_ScfkLcJW1_fTmoqFZXSw2BTLjNQEOwWvRnqMyPoRx_3IBu6Xp7ksMUMZpx6C_Y662Ru' );
    $feld    = esc_attr( wp_unique_id( 'md-anmeldung-email-' ) );
    $optin   = esc_attr( wp_unique_id( 'md-anmeldung-opt-in-' ) );
    $hinweis = esc_attr( wp_unique_id( 'md-anmeldung-hinweis-' ) );

    $html = <<<HTML
        <form class="md-anmeldung-form" method="post" action="{$action}">
            <div class="md-anmeldung-field">
                <label class="md-anmeldung-label" for="{$feld}">E-Mail-Adresse</label>
                <div class="md-anmeldung-row">
                    <input id="{$feld}" class="md-anmeldung-input" name="EMAIL" type="email" autocomplete="email" placeholder="abc@xyz.com" aria-describedby="{$hinweis}" required>
                    <button class="md-anmeldung-submit" type="submit">Anmelden</button>
                </div>
            </div>
            <div class="md-anmeldung-consent">
                <input id="{$optin}" type="checkbox" name="OPT_IN" value="1" required>
                <span><label for="{$optin}">Ich möchte deinen Newsletter erhalten und akzeptiere die</label> <a href="%s">Datenschutzerklärung</a>.</span>
            </div>
            <p class="md-form-hint" id="{$hinweis}">Du kannst den Newsletter jederzeit über den Link in unserem Newsletter abbestellen.</p>
            <p class="md-anmeldung-note">Wir verwenden Brevo als unsere Marketing-Plattform. Indem du das Formular absendest, erklärst du dich einverstanden, dass die von dir angegebenen persönlichen Informationen an Brevo zur Bearbeitung übertragen werden gemäß den <a href="https://www.brevo.com/de/legal/privacypolicy/" target="_blank" rel="noopener noreferrer">Datenschutzrichtlinien von Brevo</a>.</p>
            <p class="md-anmeldung-status" role="status" aria-live="polite" data-success="Deine Anmeldung war erfolgreich." data-error="Deine Anmeldung konnte nicht gespeichert werden. Bitte versuche es erneut."></p>
            <input class="md-anmeldung-trap" type="text" name="email_address_check" value="" tabindex="-1" autocomplete="off" aria-hidden="true">
            <input type="hidden" name="locale" value="de">
        </form>
        HTML;

    return sprintf( $html, esc_url( home_url( '/datenschutz/' ) ) );
} );

/**
 * Zeichen aus dem Theme statt aus der Mediathek.
 * [mittendrin_zeichen variante="gelb"]          Marke für den Hero
 * [mittendrin_zeichen variante="orange" klasse="md-card-mark"]  kleine Marke in Karten
 *
 * Die Marke liegt als Vektor im Theme (assets/img/zeichen.svg, zwei Pfade
 * direkt aus dem Marken-PDF, Stand 1.1.3). Sie ist in jeder Größe scharf, und
 * weil sie als Markup in die Seite kommt, kann CSS sie malen (siehe
 * .md-hero-mark in assets/css/mittendrin.css). Frühere Uploads waren enger
 * beschnitten und trugen rechts noch einen Rest des „M" aus dem Schriftzug; als
 * Bild aus der Mediathek wanderte dieser Strich in den Hero.
 *
 * Die Farbe kommt von außen: die Pfade stehen auf currentColor, der Shortcode
 * setzt sie auf die passende Markenfarbe.
 */
add_shortcode( 'mittendrin_zeichen', function ( $atts ) {
    $a = shortcode_atts(
        array(
            'variante' => 'gelb',
            'klasse'   => 'md-hero-mark',
        ),
        $atts
    );

    static $datei = null;
    if ( null === $datei ) {
        $pfad  = get_stylesheet_directory() . '/assets/img/zeichen.svg';
        $datei = file_exists( $pfad ) ? (string) file_get_contents( $pfad ) : '';
    }
    if ( '' === $datei ) {
        return '';
    }

    $farben = array(
        'gelb'   => 'var(--md-lemon)',
        'orange' => 'var(--md-orange)',
        'tinte'  => 'var(--md-ink)',
    );
    $farbe = isset( $farben[ $a['variante'] ] ) ? $farben[ $a['variante'] ] : 'currentColor';

    $klasse = trim( 'wp-block-image size-full ' . $a['klasse'] );
    $svg    = preg_replace( '/<svg\s/', '<svg style="color:' . esc_attr( $farbe ) . '" ', $datei, 1 );

    // Das SVG trägt aria-hidden: Die Marke ist Schmuck, die Aussage steht in
    // der Überschrift.
    return sprintf( '<figure class="%s">%s</figure>', esc_attr( $klasse ), $svg );
} );

/**
 * Einmalige Migration: Hero-Marke aus der Mediathek durch den Shortcode ersetzen.
 *
 * Das Hero-Pattern hängt das Zeichen seit 1.3.1 an [mittendrin_zeichen]. Bereits
 * gespeicherte Seiten tragen aber weiter den Bild-Block mit dem alten Upload.
 * Diese Migration tauscht genau diesen Block einmalig in Beiträgen, Seiten und
 * Vorlagen gegen den Shortcode und merkt sich das in einer Option.
 */
add_action( 'init', function () {
    $stand = '1.3.1';
    if ( get_option( 'mittendrin_zeichen_migration' ) === $stand ) {
        return;
    }

    global $wpdb;
    $ids = $wpdb->get_col(
        "SELECT ID FROM {$wpdb->posts}
         WHERE post_type IN ( 'post', 'page', 'wp_block', 'wp_template', 'wp_template_part' )
           AND post_status NOT IN ( 'auto-draft', 'trash' )
           AND post_content LIKE '%md-hero-mark%'"
    );

    $muster = '~<!-- wp:image (?=[^>]*"className":"[^"]*md-hero-mark[^"]*")[^>]*-->'
        . '(?:(?!<!-- /wp:image -->).)*<!-- /wp:image -->~s';
    $ersatz = '<!-- wp:shortcode -->[mittendrin_zeichen variante="gelb"]<!-- /wp:shortcode -->';

    foreach ( $ids as $id ) {
        $alt = get_post_field( 'post_content', $id );
        $neu = preg_replace( $muster, $ersatz, $alt );
        if ( is_string( $neu ) && $neu !== $alt ) {
            wp_update_post( array(
                'ID'           => (int) $id,
                'post_content' => wp_slash( $neu ),
            ) );
        }
    }

    update_option( 'mittendrin_zeichen_migration', $stand );
} );
