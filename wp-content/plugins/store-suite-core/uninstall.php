<?php
/**
 * Plugin uninstall cleanup.
 *
 * @package StoreSuiteCore
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'store_suite_free_shipping_threshold' );
delete_option( 'store_suite_show_badges' );
delete_option( 'store_suite_support_email' );
delete_option( 'store_suite_demo_seeded_at' );
