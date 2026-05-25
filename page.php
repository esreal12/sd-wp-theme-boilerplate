<?php
/**
 * Template: static page.
 *
 * @package THEME_NAME
 * @since   1.0.0
 */

get_header();
?>

<main id="main" class="site-main">
	<?php while ( have_posts() ) : the_post(); ?>

	<article id="post-<?php the_ID(); ?>" <?php post_class( 'page-content' ); ?>>

		<header class="page-content__header">
			<h1 class="page-content__title"><?php the_title(); ?></h1>
		</header>

		<div class="page-content__body">
			<?php the_content(); ?>
		</div>

	</article>

	<?php endwhile; ?>
</main>

<?php
get_footer();
