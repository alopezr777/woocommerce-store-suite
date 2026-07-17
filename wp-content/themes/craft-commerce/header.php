<?php
/**
 * Site header.
 *
 * @package CraftCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$announcement = get_theme_mod(
	'craft_commerce_announcement',
	__( 'Complimentary delivery on orders over €120', 'craft-commerce' )
);
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'craft-commerce' ); ?></a>

<?php if ( $announcement ) : ?>
	<div class="announcement-bar">
		<div class="container"><?php echo esc_html( $announcement ); ?></div>
	</div>
<?php endif; ?>

<header class="site-header">
	<div class="container site-header__inner">
		<div class="site-brand">
			<?php craft_commerce_brand(); ?>
		</div>

		<button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation">
			<span class="menu-toggle__line"></span>
			<span class="menu-toggle__line"></span>
			<span class="screen-reader-text"><?php esc_html_e( 'Open menu', 'craft-commerce' ); ?></span>
		</button>

		<nav id="primary-navigation" class="primary-navigation" aria-label="<?php esc_attr_e( 'Primary navigation', 'craft-commerce' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'menu_class'     => 'primary-menu',
					'container'      => false,
					'fallback_cb'    => 'craft_commerce_primary_menu_fallback',
				)
			);
			?>
		</nav>

		<div class="header-actions">
			<?php if ( class_exists( 'WooCommerce' ) ) : ?>
				<a class="header-account" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>">
					<?php esc_html_e( 'Account', 'craft-commerce' ); ?>
				</a>
				<?php craft_commerce_cart_link(); ?>
			<?php endif; ?>
		</div>
	</div>
</header>

<div class="mobile-search container">
	<?php get_search_form(); ?>
</div>
