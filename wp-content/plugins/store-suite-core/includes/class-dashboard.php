<?php
/**
 * Store overview dashboard widget.
 *
 * @package StoreSuiteCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Store_Suite_Dashboard {
	public function __construct() {
		add_action( 'wp_dashboard_setup', array( $this, 'register_widget' ) );
	}

	public function register_widget(): void {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			return;
		}

		wp_add_dashboard_widget(
			'store_suite_overview',
			__( 'Store Suite overview', 'store-suite-core' ),
			array( $this, 'render_widget' )
		);
	}

	public function render_widget(): void {
		$processing = wc_orders_count( 'processing' );
		$completed  = wc_get_orders(
			array(
				'status'       => 'completed',
				'date_created' => '>' . strtotime( '-30 days' ),
				'limit'        => -1,
				'return'       => 'objects',
			)
		);
		$revenue    = array_reduce(
			$completed,
			static fn ( float $carry, WC_Order $order ): float => $carry + (float) $order->get_total(),
			0.0
		);
		$products   = wc_get_products( array( 'limit' => -1, 'status' => 'publish', 'return' => 'ids' ) );
		?>
		<div class="store-suite-metrics">
			<div><span><?php esc_html_e( '30-day revenue', 'store-suite-core' ); ?></span><strong><?php echo wp_kses_post( wc_price( $revenue ) ); ?></strong></div>
			<div><span><?php esc_html_e( 'Processing orders', 'store-suite-core' ); ?></span><strong><?php echo esc_html( (string) $processing ); ?></strong></div>
			<div><span><?php esc_html_e( 'Active products', 'store-suite-core' ); ?></span><strong><?php echo esc_html( (string) count( $products ) ); ?></strong></div>
		</div>
		<p class="store-suite-dashboard-link"><a href="<?php echo esc_url( admin_url( 'edit.php?post_type=shop_order' ) ); ?>"><?php esc_html_e( 'Manage store orders', 'store-suite-core' ); ?></a></p>
		<?php
	}
}
