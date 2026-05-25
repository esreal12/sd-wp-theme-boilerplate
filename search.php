<?php
/**
 * Template: search results.
 *
 * @package THEME_NAME
 * @since   1.0.0
 */

get_header();
?>

<main id="main" class="site-main">

	<header class="archive-header">
		<h1 class="archive-header__title">
			<?php
			printf(
				/* translators: %s: search query */
				esc_html__( 'Search results for: %s', 'THEME_TEXTDOMAIN' ),
				'<span>' . esc_html( get_search_query() ) . '</span>'
			);
			?>
		</h1>
	</header>

	<div class="post-grid">
		<?php if ( have_posts() ) : ?>

			<?php while ( have_posts() ) : the_post(); ?>

			<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>

				<div class="post-card__body">
					<div class="post-card__meta">
						<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
							<?php echo esc_html( get_the_date() ); ?>
						</time>
					</div>

					<h2 class="post-card__title">
						<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
					</h2>

					<div class="post-card__excerpt">
						<?php the_excerpt(); ?>
					</div>
				</div>

			</article>

			<?php endwhile; ?>

			<?php the_posts_navigation(); ?>

		<?php else : ?>

			<p><?php esc_html_e( 'Nothing matched your search. Try different keywords.', 'THEME_TEXTDOMAIN' ); ?></p>

			<?php get_search_form(); ?>

		<?php endif; ?>
	</div>

</main>

<?php
get_footer();
