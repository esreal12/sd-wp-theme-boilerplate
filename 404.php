<?php
/**
 * Template: 404 not found.
 *
 * @package THEME_NAME
 * @since   1.0.0
 */

get_header();
?>

<main id="main" class="site-main">
	<section class="error-404">
		<header class="error-404__header">
			<h1 class="error-404__title"><?php esc_html_e( 'Page not found.', 'THEME_TEXTDOMAIN' ); ?></h1>
			<p class="error-404__description">
				<?php esc_html_e( "The page you're looking for doesn't exist or has been moved.", 'THEME_TEXTDOMAIN' ); ?>
			</p>
		</header>

		<div class="error-404__actions">
			<a class="button" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php esc_html_e( 'Back to home', 'THEME_TEXTDOMAIN' ); ?>
			</a>
		</div>
	</section>
</main>

<?php
get_footer();
