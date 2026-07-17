<?php
/**
 * Product craft metadata and merchandising badges.
 *
 * @package StoreSuiteCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Store_Suite_Product_Meta {
	public function __construct() {
		add_action( 'woocommerce_product_options_general_product_data', array( $this, 'render_fields' ) );
		add_action( 'woocommerce_admin_process_product_object', array( $this, 'save_fields' ) );
		add_action( 'woocommerce_before_shop_loop_item_title', array( $this, 'render_badge' ), 8 );
		add_action( 'woocommerce_single_product_summary', array( $this, 'render_badge' ), 4 );
	}

	public function render_fields(): void {
		echo '<div class="options_group">';

		woocommerce_wp_text_input(
			array(
				'id'          => '_store_suite_artisan',
				'label'       => __( 'Artisan or studio', 'store-suite-core' ),
				'description' => __( 'Displayed as part of the product craft details.', 'store-suite-core' ),
				'desc_tip'    => true,
			)
		);

		woocommerce_wp_text_input(
			array(
				'id'          => '_store_suite_lead_time',
				'label'       => __( 'Lead time', 'store-suite-core' ),
				'placeholder' => __( 'For example: Ships in 3–5 days', 'store-suite-core' ),
			)
		);

		woocommerce_wp_select(
			array(
				'id'      => '_store_suite_badge',
				'label'   => __( 'Store badge', 'store-suite-core' ),
				'options' => array(
					''           => __( 'None', 'store-suite-core' ),
					'new'        => __( 'New', 'store-suite-core' ),
					'bestseller' => __( 'Bestseller', 'store-suite-core' ),
					'limited'    => __( 'Limited edition', 'store-suite-core' ),
				),
			)
		);

		echo '</div>';
	}

	public function save_fields( WC_Product $product ): void {
		$fields = array(
			'_store_suite_artisan',
			'_store_suite_lead_time',
			'_store_suite_badge',
		);

		foreach ( $fields as $field ) {
			$value = isset( $_POST[ $field ] ) ? sanitize_text_field( wp_unslash( $_POST[ $field ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
			$product->update_meta_data( $field, $value );
		}
	}

	public function render_badge(): void {
		global $product;

		if ( 'yes' !== get_option( 'store_suite_show_badges', 'yes' ) || ! $product instanceof WC_Product ) {
			return;
		}

		$badge  = $product->get_meta( '_store_suite_badge' );
		$labels = array(
			'new'        => __( 'New', 'store-suite-core' ),
			'bestseller' => __( 'Bestseller', 'store-suite-core' ),
			'limited'    => __( 'Limited edition', 'store-suite-core' ),
		);

		if ( ! isset( $labels[ $badge ] ) ) {
			return;
		}

		printf(
			'<span class="store-suite-badge store-suite-badge--%1$s">%2$s</span>',
			esc_attr( $badge ),
			esc_html( $labels[ $badge ] )
		);
	}
}
