<?php
/**
 * Pattern "Services". Its title is in inc/patterns.php.
 *
 * @package shaderbit-dev-blocks
 */

// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup, escaped by the blocks.
echo uwp_shaderbit_block(
	'section-title',
	array(
		'title' => _x( 'What we do', 'Pattern text', 'shaderbit-dev-blocks' ),
		'text'  => _x( 'Three services that work alone or together.', 'Pattern text', 'shaderbit-dev-blocks' ),
	)
);
echo uwp_shaderbit_block(
	'service',
	array(
		'title' => _x( 'Brand', 'Pattern text', 'shaderbit-dev-blocks' ),
		'text'  => _x( 'A name, a look and a voice that hold together everywhere.', 'Pattern text', 'shaderbit-dev-blocks' ),
	)
);
echo uwp_shaderbit_block(
	'service',
	array(
		'title' => _x( 'Websites', 'Pattern text', 'shaderbit-dev-blocks' ),
		'text'  => _x( 'Websites your team keeps up to date without help.', 'Pattern text', 'shaderbit-dev-blocks' ),
	)
);
echo uwp_shaderbit_block(
	'service',
	array(
		'title' => _x( 'Campaigns', 'Pattern text', 'shaderbit-dev-blocks' ),
		'text'  => _x( 'Posters, films and pages, planned as one idea.', 'Pattern text', 'shaderbit-dev-blocks' ),
	)
);
