<?php
/**
 * Pattern "Team". Its title is in inc/patterns.php.
 *
 * @package shaderbit-dev-blocks
 */

// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup, escaped by the blocks.
echo uwp_shaderbit_block(
	'section-title',
	array(
		'title' => _x( 'The team', 'Pattern text', 'shaderbit-dev-blocks' ),
	)
);
echo uwp_shaderbit_block(
	'person',
	array(
		'name' => _x( 'First person', 'Pattern text', 'shaderbit-dev-blocks' ),
		'role' => _x( 'Strategy', 'Pattern text', 'shaderbit-dev-blocks' ),
		'text' => _x( 'One sentence about this person.', 'Pattern text', 'shaderbit-dev-blocks' ),
	)
);
echo uwp_shaderbit_block(
	'person',
	array(
		'name' => _x( 'Second person', 'Pattern text', 'shaderbit-dev-blocks' ),
		'role' => _x( 'Design', 'Pattern text', 'shaderbit-dev-blocks' ),
		'text' => _x( 'One sentence about this person.', 'Pattern text', 'shaderbit-dev-blocks' ),
	)
);
echo uwp_shaderbit_block(
	'person',
	array(
		'name' => _x( 'Third person', 'Pattern text', 'shaderbit-dev-blocks' ),
		'role' => _x( 'Development', 'Pattern text', 'shaderbit-dev-blocks' ),
		'text' => _x( 'One sentence about this person.', 'Pattern text', 'shaderbit-dev-blocks' ),
	)
);
