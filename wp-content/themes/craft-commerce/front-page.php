<?php
/**
 * Storefront home page.
 *
 * @package CraftCommerce
 */

get_header();

$shop_url = class_exists( 'WooCommerce' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
$eyebrow  = get_theme_mod( 'craft_commerce_hero_eyebrow', __( 'Made slowly. Designed to last.', 'craft-commerce' ) );
$title    = get_theme_mod( 'craft_commerce_hero_title', __( 'Objects with purpose, crafted for home.', 'craft-commerce' ) );
$text     = get_theme_mod( 'craft_commerce_hero_text', __( 'A considered collection of small-batch furniture and everyday pieces made by independent craftspeople.', 'craft-commerce' ) );
$button   = get_theme_mod( 'craft_commerce_hero_button', __( 'Explore the collection', 'craft-commerce' ) );
?>
<main id="primary" class="site-main storefront">
	<section class="hero">
		<div class="container hero__grid">
			<div class="hero__content">
				<p class="eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
				<h1><?php echo esc_html( $title ); ?></h1>
				<p class="hero__text"><?php echo esc_html( $text ); ?></p>
				<a class="button button--primary" href="<?php echo esc_url( $shop_url ); ?>"><?php echo esc_html( $button ); ?></a>
			</div>
			<div class="hero__visual" aria-hidden="true">
				<div class="hero__panel hero__panel--large"><span><?php esc_html_e( 'Oak collection', 'craft-commerce' ); ?></span></div>
				<div class="hero__panel hero__panel--small"><span><?php esc_html_e( 'Natural forms', 'craft-commerce' ); ?></span></div>
			</div>
		</div>
	</section>

	<?php if ( class_exists( 'WooCommerce' ) ) : ?>
		<section class="section collections">
			<div class="container">
				<div class="section-heading">
					<div>
						<p class="eyebrow"><?php esc_html_e( 'Shop by collection', 'craft-commerce' ); ?></p>
						<h2><?php esc_html_e( 'Made for the rhythm of daily life.', 'craft-commerce' ); ?></h2>
					</div>
					<a class="text-link" href="<?php echo esc_url( $shop_url ); ?>"><?php esc_html_e( 'View all products', 'craft-commerce' ); ?></a>
				</div>

				<div class="collection-grid">
					<?php
					$categories = get_terms(
						array(
							'taxonomy'   => 'product_cat',
							'hide_empty' => false,
							'parent'     => 0,
							'number'     => 4,
						)
					);

					if ( ! is_wp_error( $categories ) ) :
						foreach ( $categories as $index => $category ) :
							?>
							<a class="collection-card collection-card--<?php echo esc_attr( (string) ( ( $index % 4 ) + 1 ) ); ?>" href="<?php echo esc_url( get_term_link( $category ) ); ?>">
								<span class="collection-card__number"><?php echo esc_html( str_pad( (string) ( $index + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
								<span class="collection-card__title"><?php echo esc_html( $category->name ); ?></span>
								<span class="collection-card__count"><?php echo esc_html( sprintf( _n( '%d piece', '%d pieces', $category->count, 'craft-commerce' ), $category->count ) ); ?></span>
							</a>
							<?php
						endforeach;
					endif;
					?>
				</div>
			</div>
		</section>

		<section class="section featured-products">
			<div class="container">
				<div class="section-heading">
					<div>
						<p class="eyebrow"><?php esc_html_e( 'Selected pieces', 'craft-commerce' ); ?></p>
						<h2><?php esc_html_e( 'The current edit.', 'craft-commerce' ); ?></h2>
					</div>
				</div>
				<?php echo do_shortcode( '[products limit="8" columns="4" visibility="featured"]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		</section>
	<?php else : ?>
		<section class="section"><div class="container notice-card"><h2><?php esc_html_e( 'WooCommerce is required', 'craft-commerce' ); ?></h2><p><?php esc_html_e( 'Activate WooCommerce to display the store catalog.', 'craft-commerce' ); ?></p></div></section>
	<?php endif; ?>

	<section class="section story-section">
		<div class="container story-section__grid">
			<div class="story-section__visual" aria-hidden="true"><span><?php esc_html_e( 'Material. Process. Patience.', 'craft-commerce' ); ?></span></div>
			<div class="story-section__content">
				<p class="eyebrow"><?php esc_html_e( 'A more considered store', 'craft-commerce' ); ?></p>
				<h2><?php esc_html_e( 'Good objects become part of your story.', 'craft-commerce' ); ?></h2>
				<p><?php esc_html_e( 'We work with independent studios that value responsible sourcing, practical design and the character of natural materials. Every piece is selected for how it feels today and how it will age tomorrow.', 'craft-commerce' ); ?></p>
				<a class="text-link" href="<?php echo esc_url( home_url( '/our-story/' ) ); ?>"><?php esc_html_e( 'Read our approach', 'craft-commerce' ); ?></a>
			</div>
		</div>
	</section>

	<section class="service-strip">
		<div class="container service-strip__grid">
			<div><strong><?php esc_html_e( 'Independent makers', 'craft-commerce' ); ?></strong><span><?php esc_html_e( 'Direct relationships with small studios.', 'craft-commerce' ); ?></span></div>
			<div><strong><?php esc_html_e( 'Responsible materials', 'craft-commerce' ); ?></strong><span><?php esc_html_e( 'Selected for origin, quality and longevity.', 'craft-commerce' ); ?></span></div>
			<div><strong><?php esc_html_e( 'Helpful delivery', 'craft-commerce' ); ?></strong><span><?php esc_html_e( 'Clear lead times and careful packaging.', 'craft-commerce' ); ?></span></div>
		</div>
	</section>
</main>
<?php
get_footer();
