<?php
/**
 * Not found template.
 *
 * @package CraftCommerce
 */

get_header();
?>
<main id="primary" class="site-main error-page">
	<div class="container error-page__inner">
		<p class="eyebrow">404</p>
		<h1><?php esc_html_e( 'This page has moved on.', 'craft-commerce' ); ?></h1>
		<p><?php esc_html_e( 'Return to the collection or search for what you need.', 'craft-commerce' ); ?></p>
		<div class="error-page__actions">
			<a class="button button--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Return home', 'craft-commerce' ); ?></a>
			<?php get_search_form(); ?>
		</div>
	</div>
</main>
<?php
get_footer();
