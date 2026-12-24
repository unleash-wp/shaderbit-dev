<?php
/**
 * Output of the block "Inquiry button".
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'uwp_shaderbit_button' ) ) {
	return; // The data comes from the plugin Shaderbit Blocks.
}

$look   = $attributes['look'] ?? 'filled';
$label  = trim( $attributes['label'] ?? '' );
$target = array_filter( array( 'url' => $attributes['link'] ?? '' ) ) + uwp_shaderbit_inquiry( $label );
$link   = 'text' === $look ? uwp_shaderbit_link( $target, 'wp-block-uwp-shaderbit-inquiry__link uwp-link uwp-link--quiet' ) : uwp_shaderbit_button( $target, 'outline' === $look ? 'outline' : 'accent', 'small' );
if ( '' === $link ) {
	return;
}
?>
<div <?php echo get_block_wrapper_attributes(); ?>><?php echo $link; ?></div>
