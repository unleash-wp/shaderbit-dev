<?php
/**
 * Pattern "Hero". Its title is in inc/patterns.php.
 *
 * @package shaderbit-dev-blocks
 */

// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup, escaped by the blocks.
echo uwp_shaderbit_block(
	'hero',
	array(
		'title' => _x( 'Say what you do in five words', 'Pattern text', 'shaderbit-dev-blocks' ),
		'text'  => _x( 'One or two sentences about who you work for and why they come to you.', 'Pattern text', 'shaderbit-dev-blocks' ),
		'focus' => 'center',
	)
);
