<?php
/**
 * WooCommerce Store Suite settings.
 *
 * @package StoreSuiteCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Store_Suite_Settings {
	private static bool $notice_rendered = false;

	public function __construct() {
		add_filter( 'woocommerce_settings_tabs_array', array( $this, 'add_tab' ), 50 );
		add_action( 'woocommerce_settings_tabs_store_suite', array( $this, 'render_tab' ) );
		add_action( 'woocommerce_update_options_store_suite', array( $this, 'save_tab' ) );
		add_action( 'woocommerce_before_cart', array( $this, 'render_shipping_progress' ) );
		add_action( 'woocommerce_before_checkout_form', array( $this, 'render_shipping_progress' ), 8 );
	}

	public function add_tab( array $tabs ): array {
		$tabs['store_suite'] = __( 'Store Suite', 'store-suite-core' );

		return $tabs;
	}

	public function render_tab(): void {
		WC_Admin_Settings::output_fields( $this->get_settings() );
	}

	public function save_tab(): void {
		WC_Admin_Settings::save_fields( $this->get_settings() );
	}

	private function get_settings(): array {
		return array(
			array(
				'title' => __( 'Store Suite presentation', 'store-suite-core' ),
				'type'  => 'title',
				'desc'  => __( 'Configure reusable merchandising and customer service behaviour.', 'store-suite-core' ),
				'id'    => 'store_suite_options',
			),
			array(
				'title'             => __( 'Free-shipping threshold', 'store-suite-core' ),
				'id'                => 'store_suite_free_shipping_threshold',
				'type'              => 'price',
				'default'           => '120',
				'css'               => 'width:120px;',
				'desc_tip'          => true,
				'description'       => __( 'Shows customers how much remains before complimentary delivery.', 'store-suite-core' ),
				'custom_attributes' => array( 'min' => '0' ),
			),
			array(
				'title'   => __( 'Product badges', 'store-suite-core' ),
				'id'      => 'store_suite_show_badges',
				'type'    => 'checkbox',
				'default' => 'yes',
				'desc'    => __( 'Display custom merchandising badges in the catalog.', 'store-suite-core' ),
			),
			array(
				'title'   => __( 'Customer support email', 'store-suite-core' ),
				'id'      => 'store_suite_support_email',
				'type'    => 'email',
				'default' => get_option( 'admin_email' ),
			),
			array(
				'type' => 'sectionend',
				'id'   => 'store_suite_options',
			),
		);
	}

	public function render_shipping_progress(): void {
		if ( self::$notice_rendered || ! function_exists( 'WC' ) || ! WC()->cart ) {
			return;
		}

		$threshold = (float) get_option( 'store_suite_free_shipping_threshold', 120 );
		$subtotal  = (float) WC()->cart->get_displayed_subtotal();

		if ( $threshold <= 0 || $subtotal >= $threshold ) {
			return;
		}

		self::$notice_rendered = true;
		$remaining             = $threshold - $subtotal;
		$progress              = min( 100, ( $subtotal / $threshold ) * 100 );
		?>
		<div class="store-suite-shipping-progress" role="status">
			<p><?php echo wp_kses_post( sprintf( __( 'Add %s more for complimentary delivery.', 'store-suite-core' ), wc_price( $remaining ) ) ); ?></p>
			<div class="store-suite-shipping-progress__track"><span style="width: <?php echo esc_attr( (string) $progress ); ?>%"></span></div>
		</div>
		<?php
	}
}
