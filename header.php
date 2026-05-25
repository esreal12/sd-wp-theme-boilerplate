<?php
/**
 * Template part: site header with primary navigation.
 *
 * @package THEME_NAME
 * @since   1.0.0
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header" x-data="{ mobileOpen: false }" :class="{ 'is-open': mobileOpen }">
	<div class="site-header__inner">

		<a class="site-header__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
			<?php
			if ( has_custom_logo() ) {
				the_custom_logo();
			} else {
				echo esc_html( get_bloginfo( 'name' ) );
			}
			?>
		</a>

		<nav class="site-nav" aria-label="<?php esc_attr_e( 'Primary navigation', 'THEME_TEXTDOMAIN' ); ?>">
			<?php
			wp_nav_menu( [
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'site-nav__list',
				'fallback_cb'    => false,
			] );
			?>
		</nav>

		<button
			class="site-header__menu-toggle"
			@click="mobileOpen = ! mobileOpen"
			:aria-expanded="mobileOpen.toString()"
			aria-controls="mobile-menu"
			aria-label="<?php esc_attr_e( 'Toggle menu', 'THEME_TEXTDOMAIN' ); ?>"
			type="button"
		>
			<span class="site-header__bar" aria-hidden="true"></span>
			<span class="site-header__bar" aria-hidden="true"></span>
			<span class="site-header__bar" aria-hidden="true"></span>
		</button>

	</div>

	<div
		id="mobile-menu"
		class="site-header__mobile-menu"
		x-show="mobileOpen"
		x-transition
		@keydown.escape.window="mobileOpen = false"
	>
		<?php
		wp_nav_menu( [
			'theme_location' => 'primary',
			'container'      => false,
			'menu_class'     => 'site-nav__list site-nav__list--mobile',
			'fallback_cb'    => false,
		] );
		?>
	</div>
</header>
