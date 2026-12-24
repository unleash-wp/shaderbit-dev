<?php
/**
 * Pattern "Text with pictures". Its title is in inc/patterns.php.
 *
 * @package shaderbit-dev-blocks
 */

// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup, escaped by the blocks.
echo uwp_shaderbit_block(
	'statement',
	array(
		'title' => _x( 'What makes you different', 'Pattern text', 'shaderbit-dev-blocks' ),
		'text'  => _x( 'Tell visitors how you work. Two short paragraphs are enough.', 'Pattern text', 'shaderbit-dev-blocks' ),
	)
);
