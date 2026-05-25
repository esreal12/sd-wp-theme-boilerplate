<?php
/**
 * Template: single post.
 *
 * @package THEME_NAME
 * @since   1.0.0
 */

get_header();
?>

<main id="main" class="site-main">
	<?php while ( have_posts() ) : the_post(); ?>

	<article id="post-<?php the_ID(); ?>" <?php post_class( 'article' ); ?>>

		<?php if ( has_post_thumbnail() ) : ?>
		<figure class="article__hero">
			<?php
			the_post_thumbnail( 'full', [
				'class'         => 'article__hero-image',
				'fetchpriority' => 'high',
				'loading'       => 'eager',
			] );
			?>
		</figure>
		<?php endif; ?>

		<header class="article__header">
			<div class="article__meta">
				<span class="article__category"><?php the_category( ', ' ); ?></span>
				<time class="article__date" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
					<?php echo esc_html( get_the_date() ); ?>
				</time>
			</div>

			<h1 class="article__title"><?php the_title(); ?></h1>

			<p class="article__byline">
				<?php
				printf(
					/* translators: %s: author display name */
					esc_html__( 'By %s', 'THEME_TEXTDOMAIN' ),
					'<span class="article__author">' . esc_html( get_the_author() ) . '</span>'
				);
				?>
			</p>
		</header>

		<div class="article__body">
			<?php the_content(); ?>
		</div>

		<footer class="article__footer">
			<?php the_tags( '<div class="article__tags">', ' ', '</div>' ); ?>
		</footer>

	</article>

	<?php endwhile; ?>
</main>

<?php
get_footer();
