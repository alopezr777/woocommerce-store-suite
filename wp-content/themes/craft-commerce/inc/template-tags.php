<?php
/**
 * Reusable theme presentation helpers.
 *
 * @package CraftCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function craft_commerce_brand(): void {
	if ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	?>
	<a class="site-brand__text" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
		<span><?php bloginfo( 'name' ); ?></span>
		<small><?php esc_html_e( 'Considered goods for everyday living', 'craft-commerce' ); ?></small>
	</a>
	<?php
}

function craft_commerce_cart_link(): void {
	if ( ! class_exists( 'WooCommerce' ) || ! function_exists( 'WC' ) || ! WC()->cart ) {
		return;
	}
	?>
	<a class="header-cart" href="<?php echo esc_url( wc_get_cart_url() ); ?>">
		<span><?php esc_html_e( 'Cart', 'craft-commerce' ); ?></span>
		<span class="header-cart__count"><?php echo esc_html( (string) WC()->cart->get_cart_contents_count() ); ?></span>
		<span class="screen-reader-text"><?php esc_html_e( 'View shopping cart', 'craft-commerce' ); ?></span>
	</a>
	<?php
}

function craft_commerce_primary_menu_fallback(): void {
	$shop_url = class_exists( 'WooCommerce' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
	?>
	<ul class="primary-menu">
		<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'craft-commerce' ); ?></a></li>
		<li><a href="<?php echo esc_url( $shop_url ); ?>"><?php esc_html_e( 'Shop', 'craft-commerce' ); ?></a></li>
		<li><a href="<?php echo esc_url( home_url( '/our-story/' ) ); ?>"><?php esc_html_e( 'Our story', 'craft-commerce' ); ?></a></li>
	</ul>
	<?php
}

function craft_commerce_posted_on(): void {
	printf(
		'<time datetime="%1$s">%2$s</time>',
		esc_attr( get_the_date( DATE_W3C ) ),
		esc_html( get_the_date() )
	);
}
