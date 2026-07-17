<?php
/**
 * Search results template.
 *
 * @package CraftCommerce
 */

get_header();
?>
<main id="primary" class="site-main content-main">
	<div class="container content-layout">
		<header class="archive-header">
			<p class="eyebrow"><?php esc_html_e( 'Search', 'craft-commerce' ); ?></p>
			<h1><?php echo esc_html( sprintf( __( 'Results for “%s”', 'craft-commerce' ), get_search_query() ) ); ?></h1>
		</header>
		<?php get_search_form(); ?>
		<?php if ( have_posts() ) : ?>
			<div class="search-results">
				<?php
				while ( have_posts() ) :
					the_post();
					$post_type_object = get_post_type_object( get_post_type() );
					$post_type_label  = $post_type_object ? $post_type_object->labels->singular_name : '';
					?>
					<article <?php post_class( 'search-result' ); ?>>
						<p class="search-result__type"><?php echo esc_html( $post_type_label ); ?></p>
						<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<?php the_excerpt(); ?>
					</article>
				<?php endwhile; ?>
			</div>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<p><?php esc_html_e( 'Try another search term or browse the full collection.', 'craft-commerce' ); ?></p>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
