<?php
/**
 * Pattern "Recent work". Its title is in inc/patterns.php.
 *
 * @package shaderbit-dev-blocks
 */

// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup, escaped by the blocks.
echo uwp_shaderbit_block(
	'project-list',
	array(
		'title' => _x( 'Recent work', 'Pattern text', 'shaderbit-dev-blocks' ),
		'count' => 4,
	)
);
