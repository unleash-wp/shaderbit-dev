<?php
/**
 * Styles and scripts as the browser gets them: the small file, or the readable one with SCRIPT_DEBUG, like WordPress itself.
 * "npm run build" writes the small files and assets/versions.php.
 *
 * @package shaderbit-dev
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The version comes from the content, so a browser may keep the file for a year.
 *
 * @param string $file For example "assets/css/base.css".
 * @return array{src:string,path:string,ver:string} The names wp_enqueue_block_style() uses.
 */
function uwp_shaderbit_theme_asset( string $file ): array {
	static $versions = null;
	$versions      ??= require get_template_directory() . '/assets/versions.php';
	// A file somebody just added has only its readable form.
	$is_small = ! SCRIPT_DEBUG && isset( $versions[ $file ] );
	$served   = $is_small ? preg_replace( '/\.(css|js)$/', '.min.$1', $file ) : $file;
	$path     = get_template_directory() . "/$served";
	return array(
		'src'  => get_template_directory_uri() . "/$served",
		'path' => $path,
		'ver'  => $is_small ? $versions[ $file ] : (string) filemtime( $path ),
	);
}
