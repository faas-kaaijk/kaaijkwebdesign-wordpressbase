<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function kaaijkwebdesign_get_option( $key, $default = '' ) {
    $defaults = array(
        'custom_login'      => 1,
        'custom_admin'      => 1,
        'disable_comments'  => 1,
        'maintenance_mode'  => 0,
        'maintenance_title' => 'Binnenkort online',
        'maintenance_text'  => 'Er wordt op dit moment gewerkt aan deze nieuwe website.',
        'support_email'     => 'info@kaaijkwebdesign.nl',
    );

    $options = get_option( 'kaaijkwebdesign_core_settings', array() );
    $merged  = wp_parse_args( $options, $defaults );

    return isset( $merged[ $key ] ) ? $merged[ $key ] : $default;
}

function kaaijkwebdesign_add_settings_page() {
    add_options_page(
        'KaaijkWebdesign Core',
        'KaaijkWebdesign',
        'manage_options',
        'kaaijkwebdesign-core',
        'kaaijkwebdesign_render_settings_page'
    );
}
add_action( 'admin_menu', 'kaaijkwebdesign_add_settings_page' );

function kaaijkwebdesign_register_settings() {
    register_setting(
        'kaaijkwebdesign_core_group',
        'kaaijkwebdesign_core_settings',
        'kaaijkwebdesign_sanitize_settings'
    );
}
add_action( 'admin_init', 'kaaijkwebdesign_register_settings' );

function kaaijkwebdesign_sanitize_settings( $input ) {
    return array(
        'disable_comments'  => ! empty( $input['disable_comments'] ) ? 1 : 0,
        'maintenance_mode'  => ! empty( $input['maintenance_mode'] ) ? 1 : 0,
        'maintenance_title' => sanitize_text_field( $input['maintenance_title'] ?? 'Binnenkort online' ),
        'maintenance_text'  => sanitize_textarea_field( $input['maintenance_text'] ?? '' ),
    );
}

function kaaijkwebdesign_render_settings_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }
    ?>
    <div class="wrap">
        <h1>KaaijkWebdesign — Website-instellingen</h1>
        <form method="post" action="options.php" style="max-width: 720px; margin-top: 20px;">
            <?php settings_fields( 'kaaijkwebdesign_core_group' ); ?>

            <div class="card" style="max-width: 100%; padding: 20px 24px;">
                <h2 style="margin-top: 0;">Onderhoudsmodus (Binnenkort online)</h2>
                <table class="form-table" role="presentation">
                    <tr>
                        <th scope="row">Onderhoudsmodus</th>
                        <td>
                            <label>
                                <input type="checkbox" name="kaaijkwebdesign_core_settings[maintenance_mode]" value="1" <?php checked( 1, kaaijkwebdesign_get_option( 'maintenance_mode' ) ); ?> />
                                <strong>Activeren</strong> — bezoekers zien het "Binnenkort online"-scherm
                            </label>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="kw-maint-title">Titel</label></th>
                        <td>
                            <input type="text" id="kw-maint-title" name="kaaijkwebdesign_core_settings[maintenance_title]" value="<?php echo esc_attr( kaaijkwebdesign_get_option( 'maintenance_title' ) ); ?>" class="regular-text" />
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="kw-maint-text">Tekst</label></th>
                        <td>
                            <textarea id="kw-maint-text" name="kaaijkwebdesign_core_settings[maintenance_text]" rows="3" class="large-text"><?php echo esc_textarea( kaaijkwebdesign_get_option( 'maintenance_text' ) ); ?></textarea>
                        </td>
                    </tr>
                </table>
            </div>

            <div class="card" style="max-width: 100%; padding: 20px 24px; margin-top: 16px;">
                <h2 style="margin-top: 0;">Functies</h2>
                <table class="form-table" role="presentation">
                    <tr>
                        <th scope="row">Reacties (Comments)</th>
                        <td>
                            <label>
                                <input type="checkbox" name="kaaijkwebdesign_core_settings[disable_comments]" value="1" <?php checked( 1, kaaijkwebdesign_get_option( 'disable_comments' ) ); ?> />
                                Reacties volledig uitschakelen en verbergen
                            </label>
                        </td>
                    </tr>
                </table>
            </div>

            <?php submit_button( 'Instellingen opslaan' ); ?>
        </form>
    </div>
    <?php
}

function kaaijkwebdesign_maintenance_admin_bar_notice( $wp_admin_bar ) {
    if ( ! kaaijkwebdesign_get_option( 'maintenance_mode' ) || ! current_user_can( 'manage_options' ) ) {
        return;
    }

    $wp_admin_bar->add_node( array(
        'id'    => 'kaaijk-maintenance-notice',
        'title' => '<span style="background:#f59e0b;color:#0f172a;padding:2px 8px;border-radius:6px;font-weight:600;font-size:12px;">Onderhoudsmodus AAN</span>',
        'href'  => admin_url( 'options-general.php?page=kaaijkwebdesign-core' ),
    ) );
}
add_action( 'admin_bar_menu', 'kaaijkwebdesign_maintenance_admin_bar_notice', 100 );