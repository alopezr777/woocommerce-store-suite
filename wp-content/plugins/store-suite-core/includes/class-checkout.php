<?php
/**
 * Checkout gift and delivery fields.
 *
 * @package StoreSuiteCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Store_Suite_Checkout {
	public function __construct() {
		add_action( 'woocommerce_init', array( $this, 'register_block_fields' ) );
		add_action( 'woocommerce_after_order_notes', array( $this, 'render_classic_fields' ) );
		add_action( 'woocommerce_checkout_create_order', array( $this, 'save_classic_fields' ), 10, 2 );
		add_action( 'woocommerce_admin_order_data_after_shipping_address', array( $this, 'render_admin_fields' ) );
		add_action( 'woocommerce_email_after_order_table', array( $this, 'render_email_fields' ), 20, 4 );
	}

	public function register_block_fields(): void {
		if ( ! function_exists( 'woocommerce_register_additional_checkout_field' ) ) {
			return;
		}

		woocommerce_register_additional_checkout_field(
			array(
				'id'                => 'store-suite/gift-note',
				'label'             => __( 'Gift note', 'store-suite-core' ),
				'optionalLabel'     => __( 'Gift note (optional)', 'store-suite-core' ),
				'location'          => 'order',
				'type'              => 'text',
				'sanitize_callback' => 'sanitize_text_field',
			)
		);

		woocommerce_register_additional_checkout_field(
			array(
				'id'                => 'store-suite/delivery-instructions',
				'label'             => __( 'Delivery instructions', 'store-suite-core' ),
				'optionalLabel'     => __( 'Delivery instructions (optional)', 'store-suite-core' ),
				'location'          => 'order',
				'type'              => 'text',
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
	}

	public function render_classic_fields( WC_Checkout $checkout ): void {
		if ( function_exists( 'woocommerce_register_additional_checkout_field' ) ) {
			return;
		}
		?>
		<div class="store-suite-order-notes">
			<h3><?php esc_html_e( 'Make the delivery personal', 'store-suite-core' ); ?></h3>
			<?php
			woocommerce_form_field(
				'store_suite_gift_note',
				array(
					'type'        => 'textarea',
					'class'       => array( 'form-row-wide' ),
					'label'       => __( 'Gift note', 'store-suite-core' ),
					'placeholder' => __( 'A short message to include with the order', 'store-suite-core' ),
				),
				$checkout->get_value( 'store_suite_gift_note' )
			);

			woocommerce_form_field(
				'store_suite_delivery_instructions',
				array(
					'type'        => 'textarea',
					'class'       => array( 'form-row-wide' ),
					'label'       => __( 'Delivery instructions', 'store-suite-core' ),
					'placeholder' => __( 'Access details or a safe place for the parcel', 'store-suite-core' ),
				),
				$checkout->get_value( 'store_suite_delivery_instructions' )
			);
			?>
		</div>
		<?php
	}

	public function save_classic_fields( WC_Order $order, array $data ): void {
		unset( $data );

		if ( function_exists( 'woocommerce_register_additional_checkout_field' ) ) {
			return;
		}

		if ( isset( $_POST['store_suite_gift_note'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			$order->update_meta_data( '_store_suite_gift_note', sanitize_textarea_field( wp_unslash( $_POST['store_suite_gift_note'] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
		}

		if ( isset( $_POST['store_suite_delivery_instructions'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			$order->update_meta_data( '_store_suite_delivery_instructions', sanitize_textarea_field( wp_unslash( $_POST['store_suite_delivery_instructions'] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
		}
	}

	public function render_admin_fields( WC_Order $order ): void {
		$gift_note   = $order->get_meta( '_store_suite_gift_note' );
		$instructions = $order->get_meta( '_store_suite_delivery_instructions' );

		if ( $gift_note ) {
			printf( '<p><strong>%1$s</strong><br>%2$s</p>', esc_html__( 'Gift note:', 'store-suite-core' ), nl2br( esc_html( $gift_note ) ) );
		}

		if ( $instructions ) {
			printf( '<p><strong>%1$s</strong><br>%2$s</p>', esc_html__( 'Delivery instructions:', 'store-suite-core' ), nl2br( esc_html( $instructions ) ) );
		}
	}

	public function render_email_fields( WC_Order $order, bool $sent_to_admin, bool $plain_text, WC_Email $email ): void {
		unset( $sent_to_admin, $email );

		$gift_note = $order->get_meta( '_store_suite_gift_note' );

		if ( ! $gift_note ) {
			return;
		}

		if ( $plain_text ) {
			echo "\n" . esc_html__( 'Gift note:', 'store-suite-core' ) . ' ' . esc_html( $gift_note ) . "\n";
			return;
		}

		printf( '<p><strong>%1$s</strong><br>%2$s</p>', esc_html__( 'Gift note:', 'store-suite-core' ), nl2br( esc_html( $gift_note ) ) );
	}
}
