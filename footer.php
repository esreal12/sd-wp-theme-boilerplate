<?php
/**
 * Template part: site footer.
 *
 * @package THEME_NAME
 * @since   1.0.0
 */
?>

<footer class="site-footer">
	<div class="site-footer__inner">

		<div class="site-footer__brand">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
				<?php echo esc_html( get_bloginfo( 'name' ) ); ?>
			</a>
		</div>

		<nav class="site-footer__nav" aria-label="<?php esc_attr_e( 'Footer navigation', 'THEME_TEXTDOMAIN' ); ?>">
			<?php
			wp_nav_menu( [
				'theme_location' => 'footer',
				'container'      => false,
				'menu_class'     => 'site-footer__nav-list',
				'fallback_cb'    => false,
				'depth'          => 1,
			] );
			?>
		</nav>

		<p class="site-footer__copy">
			&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?>
			<?php echo esc_html( get_bloginfo( 'name' ) ); ?>.
			<?php esc_html_e( 'All rights reserved.', 'THEME_TEXTDOMAIN' ); ?>
		</p>

	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
