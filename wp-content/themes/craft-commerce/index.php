<?php
/**
 * Main content template.
 *
 * @package CraftCommerce
 */

get_header();
?>
<main id="primary" class="site-main content-main">
	<div class="container content-layout">
		<header class="archive-header">
			<h1><?php single_post_title(); ?></h1>
		</header>

		<?php if ( have_posts() ) : ?>
			<div class="post-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article <?php post_class( 'post-card' ); ?>>
						<?php if ( has_post_thumbnail() ) : ?>
							<a class="post-card__image" href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'large' ); ?></a>
						<?php endif; ?>
						<div class="post-card__body">
							<p class="post-card__meta"><?php craft_commerce_posted_on(); ?></p>
							<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<?php the_excerpt(); ?>
						</div>
					</article>
					<?php
				endwhile;
				?>
			</div>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<p><?php esc_html_e( 'No content was found.', 'craft-commerce' ); ?></p>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
