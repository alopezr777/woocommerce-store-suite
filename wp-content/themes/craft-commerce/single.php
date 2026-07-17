<?php
/**
 * Single post template.
 *
 * @package CraftCommerce
 */

get_header();
?>
<main id="primary" class="site-main content-main">
	<div class="container prose">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article <?php post_class(); ?>>
				<header class="entry-header">
					<p class="entry-meta"><?php craft_commerce_posted_on(); ?></p>
					<h1><?php the_title(); ?></h1>
				</header>
				<?php if ( has_post_thumbnail() ) : ?><div class="entry-image"><?php the_post_thumbnail( 'full' ); ?></div><?php endif; ?>
				<div class="entry-content"><?php the_content(); ?></div>
			</article>
			<?php
		endwhile;
		?>
	</div>
</main>
<?php
get_footer();
