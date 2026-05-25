<?php
/**
 * Theme setup hooks — feature registration and nav menus.
 *
 * @package THEME_NAME
 * @since   1.0.0
 */

// Run after WordPress has loaded its own defaults so we extend, not replace.
add_action( 'after_setup_theme', 'THEME_PREFIX_setup' );

/**
 * Registers theme supports and navigation menus.
 *
 * @since  1.0.0
 * @return void
 */
function THEME_PREFIX_setup(): void {
	load_theme_textdomain( 'THEME_TEXTDOMAIN', THEME_PREFIX_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'html5', [
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'style',
		'script',
	] );
	add_theme_support( 'custom-logo', [
		'height'      => 60,
		'width'       => 200,
		'flex-height' => true,
		'flex-width'  => true,
	] );

	register_nav_menus( [
		'primary' => __( 'Primary Menu', 'THEME_TEXTDOMAIN' ),
		'footer'  => __( 'Footer Menu', 'THEME_TEXTDOMAIN' ),
	] );
}
