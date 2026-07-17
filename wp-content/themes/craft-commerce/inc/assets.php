<?php
/**
 * Theme assets.
 *
 * @package CraftCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function craft_commerce_asset_version( string $relative_path ): string {
	$path = CRAFT_COMMERCE_DIR . $relative_path;

	return file_exists( $path ) ? (string) filemtime( $path ) : CRAFT_COMMERCE_VERSION;
}

function craft_commerce_enqueue_assets(): void {
	wp_enqueue_style(
		'craft-commerce-style',
		get_stylesheet_uri(),
		array(),
		CRAFT_COMMERCE_VERSION
	);

	wp_enqueue_style(
		'craft-commerce-app',
		CRAFT_COMMERCE_URI . '/assets/css/app.css',
		array( 'craft-commerce-style' ),
		craft_commerce_asset_version( '/assets/css/app.css' )
	);

	wp_enqueue_script(
		'craft-commerce-app',
		CRAFT_COMMERCE_URI . '/assets/js/app.js',
		array(),
		craft_commerce_asset_version( '/assets/js/app.js' ),
		true
	);

	wp_localize_script(
		'craft-commerce-app',
		'craftCommerce',
		array(
			'openMenu'  => __( 'Open menu', 'craft-commerce' ),
			'closeMenu' => __( 'Close menu', 'craft-commerce' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'craft_commerce_enqueue_assets' );
