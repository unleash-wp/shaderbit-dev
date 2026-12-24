<?php
/**
 * Pattern "Contact". Its title is in inc/patterns.php.
 *
 * @package shaderbit-dev-blocks
 */

// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup, escaped by the blocks.
echo uwp_shaderbit_block(
	'contact',
	array(
		'parts' => array( 'email', 'phone', 'address', 'hours' ),
		'size'  => 'large',
	)
);
echo uwp_shaderbit_block( 'status' );
