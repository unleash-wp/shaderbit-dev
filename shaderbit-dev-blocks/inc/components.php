<?php
/**
 * Parts several blocks share, in objects/ (order) and components/ (look). Each has its own small style sheet, and a block
 * names what it needs under "style" in its block.php. The names have no theme in them: a theme that registers its own
 * "uwp-title" gives our blocks its look.
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function uwp_shaderbit_register_components(): void {
	$folder = dirname( __DIR__ );
	foreach ( preg_grep( '/\.min\.css$/', array_merge( glob( "$folder/objects/*.css" ), glob( "$folder/components/*.css" ) ), PREG_GREP_INVERT ) as $file ) {
		$handle = 'uwp-' . basename( $file, '.css' );
		if ( wp_style_is( $handle, 'registered' ) ) {
			continue;
		}
		$asset = uwp_shaderbit_asset( substr( $file, strlen( "$folder/" ) ) );
		wp_register_style( $handle, $asset['src'], 'uwp-generic' === $handle ? array() : array( 'uwp-generic' ), $asset['ver'] );
		wp_style_add_data( $handle, 'path', $asset['path'] );
	}
	wp_enqueue_block_style( 'core/group', array( 'handle' => 'uwp-section' ) );
	// Headings of WordPress in templates and pages carry the same classes.
	foreach ( array( 'heading', 'post-title', 'query-title', 'accordion-heading' ) as $name ) {
		wp_enqueue_block_style( "core/$name", array( 'handle' => 'uwp-title' ) );
	}
}
add_action( 'init', 'uwp_shaderbit_register_components', 5 );

/**
 * A button from the value of a link field, '' when it has no usable address.
 *
 * @param string ...$variants accent or outline, small or large, forward for a chevron. See components/button.scss.
 */
function uwp_shaderbit_button( mixed $link, string ...$variants ): string {
	$css_class = 'wp-element-button uwp-button';
	foreach ( $variants as $variant ) {
		$css_class .= " uwp-button--$variant";
	}
	return uwp_shaderbit_link( $link, $css_class );
}
