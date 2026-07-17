<?php
/**
 * Plugin Name: Store Suite Core
 * Plugin URI: https://github.com/alopezr777/woocommerce-store-suite
 * Description: Business functionality for the CraftCommerce WooCommerce showcase.
 * Version: 1.0.0
 * Author: Alejandro Lopez Rodriguez
 * Author URI: https://github.com/alopezr777
 * License: MIT
 * License URI: https://opensource.org/licenses/MIT
 * Text Domain: store-suite-core
 * Requires at least: 6.6
 * Requires PHP: 8.2
 * Requires Plugins: woocommerce
 * WC requires at least: 9.0
 * WC tested up to: 10.0
 *
 * @package StoreSuiteCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'STORE_SUITE_CORE_VERSION', '1.0.0' );
define( 'STORE_SUITE_CORE_FILE', __FILE__ );
define( 'STORE_SUITE_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'STORE_SUITE_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once STORE_SUITE_CORE_DIR . 'includes/class-plugin.php';

function store_suite_core_activate(): void {
	add_option( 'store_suite_free_shipping_threshold', '120' );
	add_option( 'store_suite_show_badges', 'yes' );
	add_option( 'store_suite_support_email', get_option( 'admin_email' ) );
}
register_activation_hook( __FILE__, 'store_suite_core_activate' );

function store_suite_core_boot(): void {
	Store_Suite_Core_Plugin::instance();
}
add_action( 'plugins_loaded', 'store_suite_core_boot', 20 );
