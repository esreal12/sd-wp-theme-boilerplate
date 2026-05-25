<?php
/**
 * Theme bootstrap — loader only. No logic lives here.
 *
 * @package THEME_NAME
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'THEME_PREFIX_VERSION', 'THEME_VERSION' );
define( 'THEME_PREFIX_DIR', get_template_directory() );
define( 'THEME_PREFIX_URI', get_template_directory_uri() );

// Theme feature registration and nav menus.
require_once THEME_PREFIX_DIR . '/inc/hooks/theme-setup.php';

// Asset enqueuing — Vite HMR in dev, manifest in production.
require_once THEME_PREFIX_DIR . '/inc/hooks/enqueue.php';
