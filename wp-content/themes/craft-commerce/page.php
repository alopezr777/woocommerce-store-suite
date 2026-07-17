<?php
/**
 * Page template.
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
				<header class="entry-header"><h1><?php the_title(); ?></h1></header>
				<div class="entry-content"><?php the_content(); ?></div>
			</article>
			<?php
		endwhile;
		?>
	</div>
</main>
<?php
get_footer();
