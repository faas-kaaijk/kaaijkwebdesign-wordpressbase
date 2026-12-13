<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// 1. Thema- en plugin-code-editor uitschakelen
if ( ! defined( 'DISALLOW_FILE_EDIT' ) ) {
    define( 'DISALLOW_FILE_EDIT', true );
}

// 2. XML-RPC uitschakelen + WordPress-versienummer verbergen
add_filter( 'xmlrpc_enabled', '__return_false' );
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );

// 3. Neutrale inlogfoutmelding (verklapt geen bestaande gebruikersnamen)
function kaaijkwebdesign_generic_login_error() {
    return 'Onjuiste inloggegevens. Probeer het opnieuw.';
}
add_filter( 'login_errors', 'kaaijkwebdesign_generic_login_error' );

// 4. Gebruikersnamen verbergen in REST API voor niet-ingelogde bezoekers
function kaaijkwebdesign_hide_users_rest_api( $endpoints ) {
    if ( ! is_user_logged_in() ) {
        unset( $endpoints['/wp/v2/users'] );
        unset( $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
    }
    return $endpoints;
}
add_filter( 'rest_endpoints', 'kaaijkwebdesign_hide_users_rest_api' );

// 5. SVG-uploads toestaan (alleen voor Administrators)
function kaaijkwebdesign_allow_svg_upload( $mimes ) {
    if ( current_user_can( 'manage_options' ) ) {
        $mimes['svg'] = 'image/svg+xml';
    }
    return $mimes;
}
add_filter( 'upload_mimes', 'kaaijkwebdesign_allow_svg_upload' );

// 6. Snelheid & schone database: revisies beperken (max 5) + max fotobreedte 2048px
add_filter( 'wp_revisions_to_keep', function () {
    return 5;
} );

add_filter( 'big_image_size_threshold', function () {
    return 2048;
} );

// 7. Oude WordPress-emoji scripts uitschakelen
function kaaijkwebdesign_disable_emojis() {
    remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
    remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
    remove_action( 'wp_print_styles', 'print_emoji_styles' );
    remove_action( 'admin_print_styles', 'print_emoji_styles' );
    remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
    remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
    remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
}
add_action( 'init', 'kaaijkwebdesign_disable_emojis' );

// 8. Reacties (Comments) volledig uitschakelen wanneer aangevinkt in instellingen
function kaaijkwebdesign_init_disable_comments() {
    if ( ! kaaijkwebdesign_get_option( 'disable_comments' ) ) {
        return;
    }

    // Voorkant: reacties en pings sluiten
    add_filter( 'comments_open', '__return_false', 20, 2 );
    add_filter( 'pings_open', '__return_false', 20, 2 );
    add_filter( 'comments_array', '__return_empty_array', 10, 2 );

    // Reacties-ondersteuning weghalen bij alle berichttypes + directe pagina blokkeren
    add_action( 'admin_init', function () {
        global $pagenow;
        if ( $pagenow === 'edit-comments.php' ) {
            wp_safe_redirect( admin_url() );
            exit;
        }
        remove_meta_box( 'dashboard_recent_comments', 'dashboard', 'normal' );
        foreach ( get_post_types() as $post_type ) {
            if ( post_type_supports( $post_type, 'comments' ) ) {
                remove_post_type_support( $post_type, 'comments' );
                remove_post_type_support( $post_type, 'trackbacks' );
            }
        }
    } );

    // Menu-item links en ballonnetje bovenin verwijderen
    add_action( 'admin_menu', function () {
        remove_menu_page( 'edit-comments.php' );
    } );

    add_action( 'admin_bar_menu', function ( $wp_admin_bar ) {
        $wp_admin_bar->remove_node( 'comments' );
    }, 999 );
}
add_action( 'plugins_loaded', 'kaaijkwebdesign_init_disable_comments' );