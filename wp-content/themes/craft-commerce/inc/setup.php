<?php
/**
 * Theme setup.
 *
 * @package CraftCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function craft_commerce_setup(): void {
	load_theme_textdomain( 'craft-commerce', CRAFT_COMMERCE_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/app.css' );

	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 64,
			'width'       => 240,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Primary navigation', 'craft-commerce' ),
			'footer'  => __( 'Footer navigation', 'craft-commerce' ),
		)
	);

	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	add_image_size( 'craft-commerce-card', 720, 820, true );
}
add_action( 'after_setup_theme', 'craft_commerce_setup' );

function craft_commerce_content_width(): void {
	$GLOBALS['content_width'] = apply_filters( 'craft_commerce_content_width', 760 );
}
add_action( 'after_setup_theme', 'craft_commerce_content_width', 0 );

function craft_commerce_widgets_init(): void {
	register_sidebar(
		array(
			'name'          => __( 'Shop filters', 'craft-commerce' ),
			'id'            => 'shop-filters',
			'description'   => __( 'Widgets displayed beside the product catalog.', 'craft-commerce' ),
			'before_widget' => '<section id="%1$s" class="shop-filter %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="shop-filter__title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'craft_commerce_widgets_init' );
