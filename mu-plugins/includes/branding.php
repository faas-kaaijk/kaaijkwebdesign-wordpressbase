<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Eigen Favicon (SVG) op loginpagina en in wp-admin
function kaaijkwebdesign_admin_favicon() {
    $icon_url = KAAIJK_CORE_URL . 'assets/logo-kaaijkwebdesign-klein.svg';
    echo '<link rel="icon" type="image/svg+xml" href="' . esc_url( $icon_url ) . '">' . "\n";
}
add_action( 'admin_head', 'kaaijkwebdesign_admin_favicon' );
add_action( 'login_head', 'kaaijkwebdesign_admin_favicon' );

// Eigen CSS op inlogscherm (alleen als ingeschakeld)
function kaaijkwebdesign_login_styles() {
    if ( ! kaaijkwebdesign_get_option( 'custom_login' ) ) {
        return;
    }

    wp_enqueue_style(
        'kaaijkwebdesign-login-css',
        KAAIJK_CORE_URL . 'assets/login.css',
        array( 'login' ),
        KAAIJK_CORE_VERSION
    );
}
add_action( 'login_enqueue_scripts', 'kaaijkwebdesign_login_styles' );

function kaaijkwebdesign_login_logo_url() {
    return 'https://kaaijkwebdesign.nl';
}
add_filter( 'login_headerurl', 'kaaijkwebdesign_login_logo_url' );

function kaaijkwebdesign_login_logo_text() {
    return 'Kaaijk Webdesign';
}
add_filter( 'login_headertext', 'kaaijkwebdesign_login_logo_text' );

// Eigen CSS in wp-admin (alleen als ingeschakeld)
function kaaijkwebdesign_admin_styles() {
    if ( ! kaaijkwebdesign_get_option( 'custom_admin' ) ) {
        return;
    }

    wp_enqueue_style(
        'kaaijkwebdesign-admin-css',
        KAAIJK_CORE_URL . 'assets/admin.css',
        array(),
        KAAIJK_CORE_VERSION
    );

        wp_enqueue_script(
        'kaaijkwebdesign-admin-js',
        KAAIJK_CORE_URL . 'assets/admin.js',
        array(),
        KAAIJK_CORE_VERSION,
        true
    );
}
add_action( 'admin_enqueue_scripts', 'kaaijkwebdesign_admin_styles', 999 );

// Eigen klein logo linksboven + WordPress W-logo weg
function kaaijkwebdesign_add_admin_logo( $wp_admin_bar ) {
    $logo_url = KAAIJK_CORE_URL . 'assets/logo-kaaijkwebdesign-klein.svg';

    $wp_admin_bar->add_node( array(
        'id'    => 'kaaijk-logo',
        'title' => '<img src="' . esc_url( $logo_url ) . '" alt="Kaaijk Webdesign" class="kaaijk-admin-logo" />',
        'href'  => admin_url(),
        'meta'  => array( 'title' => 'Kaaijk Webdesign' ),
    ) );
}
add_action( 'admin_bar_menu', 'kaaijkwebdesign_add_admin_logo', 5 );

function kaaijkwebdesign_remove_wp_logo( $wp_admin_bar ) {
    $wp_admin_bar->remove_node( 'wp-logo' );
}
add_action( 'admin_bar_menu', 'kaaijkwebdesign_remove_wp_logo', 999 );

// Bovenbalk aan de voorkant van de website in dezelfde stijl (alleen als ingelogd)
function kaaijkwebdesign_frontend_admin_bar_styles() {
    if ( ! is_admin_bar_showing() || ! kaaijkwebdesign_get_option( 'custom_admin' ) ) {
        return;
    }

    $css = '
        #wpadminbar {
            background: #0f172a !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }
        #wpadminbar .ab-item,
        #wpadminbar a.ab-item,
        #wpadminbar > #wp-toolbar span.ab-label,
        #wpadminbar .ab-icon:before {
            color: rgba(255, 255, 255, 0.82) !important;
        }
        #wpadminbar .ab-top-menu > li.hover > .ab-item,
        #wpadminbar .ab-top-menu > li:hover > .ab-item {
            background: rgba(255, 255, 255, 0.08) !important;
            color: #ffffff !important;
        }
        #wpadminbar .menupop .ab-sub-wrapper {
            background: #1e293b !important;
            border-radius: 0 0 10px 10px;
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.35);
        }
        #wpadminbar #wp-admin-bar-kaaijk-logo > .ab-item {
            display: flex;
            align-items: center;
            padding: 0 10px;
        }
        #wpadminbar .kaaijk-admin-logo {
            height: 18px;
            width: auto;
            display: block;
            filter: brightness(0) invert(1);
        }
    ';
    wp_add_inline_style( 'admin-bar', $css );
}
add_action( 'wp_enqueue_scripts', 'kaaijkwebdesign_frontend_admin_bar_styles' );

// Eigen voettekst in wp-admin
function kaaijkwebdesign_admin_footer() {
    return 'Beheerd door <strong><a href="https://kaaijkwebdesign.nl" target="_blank" rel="noopener">Kaaijk Webdesign</a></strong>';
}
add_filter( 'admin_footer_text', 'kaaijkwebdesign_admin_footer' );

function kaaijkwebdesign_admin_version() {
    return 'KaaijkWebdesign Core ' . KAAIJK_CORE_VERSION;
}
add_filter( 'update_footer', 'kaaijkwebdesign_admin_version', 99 );

// Dashboard opruimen + eigen welkomstkaart
function kaaijkwebdesign_setup_dashboard() {
    remove_meta_box( 'dashboard_primary', 'dashboard', 'side' );
    remove_meta_box( 'dashboard_quick_press', 'dashboard', 'side' );

    wp_add_dashboard_widget(
        'kaaijkwebdesign_support_widget',
        'Welkom bij Kaaijk Webdesign',
        'kaaijkwebdesign_support_widget_content'
    );
}
add_action( 'wp_dashboard_setup', 'kaaijkwebdesign_setup_dashboard' );

function kaaijkwebdesign_support_widget_content() {
    $email = kaaijkwebdesign_get_option( 'support_email', 'info@kaaijkwebdesign.nl' );
    echo '<p>Welkom in het beheerpaneel van je website.</p>';
    echo '<p>Hulp nodig of een aanpassing laten doen? Neem gerust contact op:</p>';
    echo '<p>';
    echo '<strong>Website:</strong> <a href="https://kaaijkwebdesign.nl" target="_blank" rel="noopener">kaaijkwebdesign.nl</a><br>';
    echo '<strong>E-mail:</strong> <a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a>';
    echo '</p>';
}

// Standaard e-mailafzender "WordPress" aanpassen naar websitenaam
function kaaijkwebdesign_mail_from_name( $name ) {
    if ( $name === 'WordPress' ) {
        return get_bloginfo( 'name' );
    }
    return $name;
}
add_filter( 'wp_mail_from_name', 'kaaijkwebdesign_mail_from_name' );