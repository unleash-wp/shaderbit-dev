<?php
/**
 * Pattern "Client quote". Its title is in inc/patterns.php.
 *
 * @package shaderbit-dev-blocks
 */

// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup, escaped by the blocks.
echo uwp_shaderbit_block(
	'quote',
	array(
		'quote'     => _x( 'They asked better questions than we did.', 'Pattern text', 'shaderbit-dev-blocks' ),
		'name'      => _x( 'Client name', 'Pattern text', 'shaderbit-dev-blocks' ),
		'role'      => _x( 'Role, company', 'Pattern text', 'shaderbit-dev-blocks' ),
		'className' => 'is-style-section-brand',
	)
);
