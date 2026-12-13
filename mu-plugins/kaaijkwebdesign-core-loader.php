<?php
/**
 * Plugin Name: KaaijkWebdesign Core
 * Description: Essential core functionality, branding, security and system settings.
 * Version: 2.2.1
 * Author: KaaijkWebdesign
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'KAAIJK_CORE_VERSION', '2.2.1' );
define( 'KAAIJK_CORE_PATH', plugin_dir_path( __FILE__ ) );
define( 'KAAIJK_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once KAAIJK_CORE_PATH . 'includes/settings.php';
require_once KAAIJK_CORE_PATH . 'includes/branding.php';
require_once KAAIJK_CORE_PATH . 'includes/security.php';
require_once KAAIJK_CORE_PATH . 'includes/maintenance.php';
