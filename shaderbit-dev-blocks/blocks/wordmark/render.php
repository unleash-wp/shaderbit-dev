<?php
/**
 * Output of the block "Large site name".
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$name = trim( html_entity_decode( wp_strip_all_tags( get_bloginfo( 'name' ) ), ENT_QUOTES ) );
if ( '' === $name ) {
	return;
}
// The width of the letters is estimated for a font size of 100, textLength evens out the rest.
$narrow = (int) preg_match_all( '/[fijlrt.,\'I1 -]/u', $name );
$broad  = (int) preg_match_all( '/[mwMW]/u', $name );
$width  = max( 200, 55 * ( mb_strlen( $name ) - $narrow - $broad ) + 31 * $narrow + 84 * $broad );
// Letters such as "g" need room below the line.
$height = preg_match( '/[gjpqyQ,]/u', $name ) ? 98 : 76;
?>
<div <?php echo get_block_wrapper_attributes( array( 'aria-hidden' => 'true' ) ); ?>>
	<svg class="wp-block-uwp-shaderbit-wordmark__svg" viewBox="0 0 <?php echo (int) $width; ?> <?php echo (int) $height; ?>" focusable="false"><text font-size="100" x="-4" y="74" textLength="<?php echo (int) $width; ?>" lengthAdjust="spacing"><?php echo esc_html( $name ); ?></text></svg>
</div>
