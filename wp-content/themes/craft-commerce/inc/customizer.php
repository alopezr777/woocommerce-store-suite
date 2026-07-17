<?php
/**
 * Theme Customizer settings.
 *
 * @package CraftCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function craft_commerce_customize_register( WP_Customize_Manager $customizer ): void {
	$customizer->add_section(
		'craft_commerce_storefront',
		array(
			'title'    => __( 'Storefront content', 'craft-commerce' ),
			'priority' => 30,
		)
	);

	$settings = array(
		'announcement' => array(
			'label'   => __( 'Announcement', 'craft-commerce' ),
			'default' => __( 'Complimentary delivery on orders over €120', 'craft-commerce' ),
		),
		'hero_eyebrow' => array(
			'label'   => __( 'Hero eyebrow', 'craft-commerce' ),
			'default' => __( 'Made slowly. Designed to last.', 'craft-commerce' ),
		),
		'hero_title' => array(
			'label'   => __( 'Hero title', 'craft-commerce' ),
			'default' => __( 'Objects with purpose, crafted for home.', 'craft-commerce' ),
		),
		'hero_text' => array(
			'label'   => __( 'Hero description', 'craft-commerce' ),
			'default' => __( 'A considered collection of small-batch furniture and everyday pieces made by independent craftspeople.', 'craft-commerce' ),
		),
		'hero_button' => array(
			'label'   => __( 'Hero button label', 'craft-commerce' ),
			'default' => __( 'Explore the collection', 'craft-commerce' ),
		),
	);

	foreach ( $settings as $key => $setting ) {
		$customizer->add_setting(
			'craft_commerce_' . $key,
			array(
				'default'           => $setting['default'],
				'sanitize_callback' => 'sanitize_text_field',
				'transport'         => 'refresh',
			)
		);

		$customizer->add_control(
			'craft_commerce_' . $key,
			array(
				'label'   => $setting['label'],
				'section' => 'craft_commerce_storefront',
				'type'    => 'text',
			)
		);
	}
}
add_action( 'customize_register', 'craft_commerce_customize_register' );
