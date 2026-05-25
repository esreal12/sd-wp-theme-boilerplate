<?php
/**
 * Template: archive (category, tag, date, author).
 *
 * @package THEME_NAME
 * @since   1.0.0
 */

get_header();
?>

<main id="main" class="site-main">

	<header class="archive-header">
		<h1 class="archive-header__title">
			<?php the_archive_title(); ?>
		</h1>
		<?php if ( get_the_archive_description() ) : ?>
		<div class="archive-header__description">
			<?php the_archive_description(); ?>
		</div>
		<?php endif; ?>
	</header>

	<div class="post-grid">
		<?php if ( have_posts() ) : ?>

			<?php while ( have_posts() ) : the_post(); ?>

			<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>

				<?php if ( has_post_thumbnail() ) : ?>
				<a class="post-card__thumbnail-link" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
					<?php the_post_thumbnail( 'medium_large', [ 'class' => 'post-card__thumbnail' ] ); ?>
				</a>
				<?php endif; ?>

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

			<p><?php esc_html_e( 'No posts found.', 'THEME_TEXTDOMAIN' ); ?></p>

		<?php endif; ?>
	</div>

</main>

<?php
get_footer();
