<?php
/**
 * Site footer.
 *
 * @package CraftCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<footer class="site-footer">
	<div class="container site-footer__grid">
		<div class="site-footer__about">
			<p class="site-footer__brand"><?php bloginfo( 'name' ); ?></p>
			<p><?php esc_html_e( 'Small-batch objects made with honest materials and a commitment to lasting design.', 'craft-commerce' ); ?></p>
		</div>

		<div>
			<h2><?php esc_html_e( 'Customer care', 'craft-commerce' ); ?></h2>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer',
					'menu_class'     => 'footer-menu',
					'container'      => false,
					'fallback_cb'    => false,
				)
			);
			?>
		</div>

		<div>
			<h2><?php esc_html_e( 'Visit the workshop', 'craft-commerce' ); ?></h2>
			<p><?php esc_html_e( 'Barcelona, Spain', 'craft-commerce' ); ?><br><?php esc_html_e( 'Monday–Friday, by appointment', 'craft-commerce' ); ?></p>
			<a href="mailto:hello@example.com">hello@example.com</a>
		</div>
	</div>

	<div class="container site-footer__bottom">
		<p>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>.</p>
		<p><?php esc_html_e( 'Built with WordPress and WooCommerce.', 'craft-commerce' ); ?></p>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
