<?php
/**
 * CraftCommerce theme bootstrap.
 *
 * @package CraftCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CRAFT_COMMERCE_VERSION', '1.0.0' );
define( 'CRAFT_COMMERCE_DIR', get_template_directory() );
define( 'CRAFT_COMMERCE_URI', get_template_directory_uri() );

require_once CRAFT_COMMERCE_DIR . '/inc/setup.php';
require_once CRAFT_COMMERCE_DIR . '/inc/assets.php';
require_once CRAFT_COMMERCE_DIR . '/inc/template-tags.php';
require_once CRAFT_COMMERCE_DIR . '/inc/customizer.php';
require_once CRAFT_COMMERCE_DIR . '/inc/woocommerce.php';
