<?php
/**
 * Main plugin coordinator.
 *
 * @package StoreSuiteCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Store_Suite_Core_Plugin {
	private static ?self $instance = null;

	public static function instance(): self {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	private function __construct() {
		load_plugin_textdomain( 'store-suite-core', false, dirname( plugin_basename( STORE_SUITE_CORE_FILE ) ) . '/languages' );

		if ( ! class_exists( 'WooCommerce' ) ) {
			add_action( 'admin_notices', array( $this, 'woocommerce_required_notice' ) );
			return;
		}

		$this->declare_woocommerce_compatibility();
		$this->load_components();
		$this->enqueue_assets();
	}

	private function load_components(): void {
		$files = array(
			'class-product-meta.php',
			'class-checkout.php',
			'class-settings.php',
			'class-dashboard.php',
			'class-demo-data.php',
			'class-cli-command.php',
		);

		foreach ( $files as $file ) {
			require_once STORE_SUITE_CORE_DIR . 'includes/' . $file;
		}

		new Store_Suite_Product_Meta();
		new Store_Suite_Checkout();
		new Store_Suite_Settings();
		new Store_Suite_Dashboard();
		new Store_Suite_Demo_Data();

		if ( defined( 'WP_CLI' ) && WP_CLI ) {
			WP_CLI::add_command( 'store-suite seed', 'Store_Suite_CLI_Command' );
		}
	}

	private function enqueue_assets(): void {
		add_action(
			'wp_enqueue_scripts',
			static function (): void {
				wp_enqueue_style(
					'store-suite-core',
					STORE_SUITE_CORE_URL . 'assets/css/public.css',
					array(),
					STORE_SUITE_CORE_VERSION
				);
			}
		);

		add_action(
			'admin_enqueue_scripts',
			static function (): void {
				wp_enqueue_style(
					'store-suite-core-admin',
					STORE_SUITE_CORE_URL . 'assets/css/admin.css',
					array(),
					STORE_SUITE_CORE_VERSION
				);
			}
		);
	}

	private function declare_woocommerce_compatibility(): void {
		add_action(
			'before_woocommerce_init',
			static function (): void {
				if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
					\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', STORE_SUITE_CORE_FILE, true );
					\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', STORE_SUITE_CORE_FILE, true );
				}
			}
		);
	}

	public function woocommerce_required_notice(): void {
		if ( ! current_user_can( 'activate_plugins' ) ) {
			return;
		}
		?>
		<div class="notice notice-error"><p><?php esc_html_e( 'Store Suite Core requires WooCommerce to be installed and active.', 'store-suite-core' ); ?></p></div>
		<?php
	}
}
