<?php
/**
 * Pattern "Call to action". Its title is in inc/patterns.php.
 *
 * @package shaderbit-dev-blocks
 */

// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup, escaped by the blocks.
echo uwp_shaderbit_block(
	'cta',
	array(
		'title'     => _x( 'Tell us what you are building', 'Pattern text', 'shaderbit-dev-blocks' ),
		'text'      => _x( 'Say what happens after a visitor writes to you, and how fast.', 'Pattern text', 'shaderbit-dev-blocks' ),
		'className' => 'is-style-section-soft',
	)
);
