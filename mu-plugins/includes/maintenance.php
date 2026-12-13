<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function kaaijkwebdesign_maintenance_mode() {
    if ( ! kaaijkwebdesign_get_option( 'maintenance_mode' ) ) {
        return;
    }

    // Ingelogde gebruikers en inlogpagina gewoon doorlaten
    if ( is_user_logged_in() || is_admin() ) {
        return;
    }

    $title     = kaaijkwebdesign_get_option( 'maintenance_title', 'Binnenkort online' );
    $text      = kaaijkwebdesign_get_option( 'maintenance_text', 'Er wordt op dit moment gewerkt aan deze nieuwe website.' );
    $email     = kaaijkwebdesign_get_option( 'support_email', 'info@kaaijkwebdesign.nl' );
    $wallpaper = KAAIJK_CORE_URL . 'assets/kaaijkwebdesign-login-wallpaper.jpg';
    $logo      = KAAIJK_CORE_URL . 'assets/logo-kaaijkwebdesign-big-white.svg';
    $favicon   = KAAIJK_CORE_URL . 'assets/logo-kaaijkwebdesign-klein.svg';

    status_header( 503 );
    header( 'Retry-After: 3600' );
    header( 'Content-Type: text/html; charset=utf-8' );
    ?>
    <!DOCTYPE html>
    <html lang="nl">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?php echo esc_html( get_bloginfo( 'name' ) . ' — ' . $title ); ?></title>
        <link rel="icon" type="image/svg+xml" href="<?php echo esc_url( $favicon ); ?>">
        <style>
            * { box-sizing: border-box; margin: 0; padding: 0; }
            body {
                font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
                min-height: 100vh;
                display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: center;
                padding: 24px;
                color: #ffffff;
                overflow: hidden;
            }
            body::before {
                content: "";
                position: fixed;
                inset: -20px;
                background-image: linear-gradient(rgba(0, 0, 0, 0.48), rgba(0, 0, 0, 0.48)),
                                  url('<?php echo esc_url( $wallpaper ); ?>');
                background-size: cover;
                background-position: center;
                filter: blur(8px);
                z-index: -1;
            }
            .logo {
                width: 240px;
                max-width: 75vw;
                height: auto;
                margin-bottom: 28px;
                filter: brightness(0) invert(1);
            }
            .card {
                width: 100%;
                max-width: 460px;
                background: rgba(15, 23, 42, 0.58);
                backdrop-filter: blur(18px);
                -webkit-backdrop-filter: blur(18px);
                border: 1px solid rgba(255, 255, 255, 0.14);
                border-radius: 18px;
                box-shadow: 0 24px 48px rgba(0, 0, 0, 0.45);
                padding: 36px 32px;
                text-align: center;
            }
            h1 {
                font-size: 24px;
                font-weight: 600;
                margin-bottom: 12px;
            }
            p {
                font-size: 15px;
                line-height: 1.6;
                color: rgba(255, 255, 255, 0.8);
            }
            .contact {
                margin-top: 22px;
                font-size: 13px;
                color: rgba(255, 255, 255, 0.65);
            }
            .contact a {
                color: #ffffff;
                text-decoration: none;
                border-bottom: 1px solid rgba(255, 255, 255, 0.35);
            }
            .login-link {
                margin-top: 20px;
                font-size: 12px;
                color: rgba(255, 255, 255, 0.5);
                text-decoration: none;
            }
            .login-link:hover { color: #ffffff; }
        </style>
    </head>
    <body>
        <img src="<?php echo esc_url( $logo ); ?>" alt="Kaaijk Webdesign" class="logo">
        <div class="card">
            <h1><?php echo esc_html( $title ); ?></h1>
            <p><?php echo nl2br( esc_html( $text ) ); ?></p>
            <?php if ( $email ) : ?>
                <p class="contact">Vragen? Mail naar <a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a></p>
            <?php endif; ?>
        </div>
        <a class="login-link" href="<?php echo esc_url( wp_login_url() ); ?>">Beheerder inloggen</a>
    </body>
    </html>
    <?php
    exit;
}
add_action( 'template_redirect', 'kaaijkwebdesign_maintenance_mode' );