<?php
/**
 * Asset enqueuing — Vite HMR in development, manifest-based in production.
 *
 * @package THEME_NAME
 * @since   1.0.0
 */

// Enqueue scripts and styles on the front-end.
add_action( 'wp_enqueue_scripts', 'THEME_PREFIX_enqueue_assets' );

/**
 * Returns true when Vite's dev server is active (no built manifest present).
 *
 * We infer dev mode from the absence of the Vite manifest rather than
 * connecting to localhost, which would add latency to every page request.
 *
 * @since  1.0.0
 * @return bool
 */
function THEME_PREFIX_is_vite_dev(): bool {
	static $cached = null;

	if ( null === $cached ) {
		$cached = ! file_exists( THEME_PREFIX_DIR . '/assets/dist/.vite/manifest.json' );
	}

	return $cached;
}

/**
 * Enqueues theme assets. Delegates to Vite HMR in dev, hashed files in prod.
 *
 * @since  1.0.0
 * @return void
 */
function THEME_PREFIX_enqueue_assets(): void {
	if ( THEME_PREFIX_is_vite_dev() ) {
		// Vite dev server — inject HMR client and main entry as ES modules.
		wp_enqueue_script_module(
			'vite-client',
			'http://localhost:5173/@vite/client',
			[],
			null
		);
		wp_enqueue_script_module(
			'THEME_SLUG-main',
			'http://localhost:5173/src/js/main.js',
			[ 'vite-client' ],
			null
		);
		return;
	}

	// Production — read Vite manifest for content-hashed filenames.
	$manifest_path = THEME_PREFIX_DIR . '/assets/dist/.vite/manifest.json';

	if ( ! file_exists( $manifest_path ) ) {
		return; // npm run build hasn't been executed yet.
	}

	// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	$manifest = json_decode( file_get_contents( $manifest_path ), true );

	if ( isset( $manifest['src/scss/main.scss']['file'] ) ) {
		wp_enqueue_style(
			'THEME_SLUG-style',
			THEME_PREFIX_URI . '/assets/dist/' . $manifest['src/scss/main.scss']['file'],
			[],
			THEME_PREFIX_VERSION
		);
	}

	if ( isset( $manifest['src/js/main.js']['file'] ) ) {
		wp_enqueue_script(
			'THEME_SLUG-main',
			THEME_PREFIX_URI . '/assets/dist/' . $manifest['src/js/main.js']['file'],
			[],
			THEME_PREFIX_VERSION,
			true
		);
	}
}
