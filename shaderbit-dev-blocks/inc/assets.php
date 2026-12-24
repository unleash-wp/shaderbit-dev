<?php
/**
 * Styles and scripts as the browser gets them: the small file, or the readable one with SCRIPT_DEBUG, like WordPress itself.
 * "npm run build" writes the small files and assets/versions.php. Everything else here names the readable file.
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The version comes from the content, so a browser may keep the file for a year.
 *
 * @param string $file For example "blocks/hero/style.css".
 * @return array{src:string,path:string,ver:string}
 */
function uwp_shaderbit_asset( string $file ): array {
	static $versions = null;
	$folder          = dirname( __DIR__ );
	$versions      ??= require "$folder/assets/versions.php";
	// A block somebody just added has only the readable file.
	$is_small = ! SCRIPT_DEBUG && isset( $versions[ $file ] );
	$served   = $is_small ? preg_replace( '/\.(css|js)$/', '.min.$1', $file ) : $file;
	return array(
		'src'  => plugins_url( $served, __DIR__ ),
		'path' => "$folder/$served",
		'ver'  => $is_small ? $versions[ $file ] : (string) filemtime( "$folder/$served" ),
	);
}

/**
 * The file behind an address, '' when it is not from this plugin. Only the end counts, because the folder may be a link to another place.
 */
function uwp_shaderbit_asset_file( mixed $url ): string {
	$folder = preg_quote( basename( dirname( __DIR__ ) ), '#' );
	$found  = is_string( $url ) && preg_match( "#/$folder/((?:assets|blocks|components|objects)/[^?]+(?<!\.min)\.(?:css|js))(?:\?|$)#", $url, $parts ) ? $parts[1] : '';
	return is_file( dirname( __DIR__ ) . "/$found" ) ? $found : '';
}

/**
 * Blocks have registered their styles by now. WordPress prints small styles into the page, for that it needs the path.
 */
function uwp_shaderbit_serve_styles(): void {
	foreach ( wp_styles()->registered as $style ) {
		$file = uwp_shaderbit_asset_file( $style->src );
		if ( '' !== $file ) {
			$asset      = uwp_shaderbit_asset( $file );
			$style->src = $asset['src'];
			$style->ver = $asset['ver'];
			$style->add_data( 'path', $asset['path'] );
		}
	}
}
add_action( 'init', 'uwp_shaderbit_serve_styles', 100 );

/**
 * Scripts pass here on their way into the page, modules too.
 */
function uwp_shaderbit_serve_script( mixed $url ): mixed {
	$file = uwp_shaderbit_asset_file( $url );
	if ( '' === $file ) {
		return $url;
	}
	$asset = uwp_shaderbit_asset( $file );
	return add_query_arg( 'ver', $asset['ver'], $asset['src'] );
}
add_filter( 'script_loader_src', 'uwp_shaderbit_serve_script' );
add_filter( 'script_module_loader_src', 'uwp_shaderbit_serve_script' );
