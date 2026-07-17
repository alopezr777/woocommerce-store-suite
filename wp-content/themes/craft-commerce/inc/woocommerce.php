<?php
/**
 * WooCommerce integration.
 *
 * @package CraftCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function craft_commerce_woocommerce_setup(): void {
	remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
	remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );

	add_action( 'woocommerce_before_main_content', 'craft_commerce_wrapper_start', 10 );
	add_action( 'woocommerce_after_main_content', 'craft_commerce_wrapper_end', 10 );

	remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
}
add_action( 'after_setup_theme', 'craft_commerce_woocommerce_setup' );

function craft_commerce_wrapper_start(): void {
	echo '<main id="primary" class="site-main shop-main"><div class="container">';
}

function craft_commerce_wrapper_end(): void {
	echo '</div></main>';
}

function craft_commerce_loop_columns(): int {
	return 4;
}
add_filter( 'loop_shop_columns', 'craft_commerce_loop_columns' );

function craft_commerce_products_per_page(): int {
	return 12;
}
add_filter( 'loop_shop_per_page', 'craft_commerce_products_per_page' );

function craft_commerce_related_products( array $args ): array {
	$args['posts_per_page'] = 4;
	$args['columns']        = 4;

	return $args;
}
add_filter( 'woocommerce_output_related_products_args', 'craft_commerce_related_products' );

function craft_commerce_cart_fragments( array $fragments ): array {
	ob_start();
	craft_commerce_cart_link();
	$fragments['a.header-cart'] = ob_get_clean();

	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'craft_commerce_cart_fragments' );

function craft_commerce_product_craft_details(): void {
	global $product;

	if ( ! $product instanceof WC_Product ) {
		return;
	}

	$artisan  = $product->get_meta( '_store_suite_artisan' );
	$leadtime = $product->get_meta( '_store_suite_lead_time' );

	if ( ! $artisan && ! $leadtime ) {
		return;
	}
	?>
	<div class="product-craft-details">
		<?php if ( $artisan ) : ?>
			<p><span><?php esc_html_e( 'Crafted by', 'craft-commerce' ); ?></span><?php echo esc_html( $artisan ); ?></p>
		<?php endif; ?>
		<?php if ( $leadtime ) : ?>
			<p><span><?php esc_html_e( 'Lead time', 'craft-commerce' ); ?></span><?php echo esc_html( $leadtime ); ?></p>
		<?php endif; ?>
	</div>
	<?php
}
add_action( 'woocommerce_single_product_summary', 'craft_commerce_product_craft_details', 35 );
