<?php
/**
 * Pattern "Questions and answers". Its title is in inc/patterns.php.
 *
 * @package shaderbit-dev-blocks
 */

// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup, escaped by the blocks.
echo uwp_shaderbit_block(
	'questions',
	array(
		'align'      => 'full',
		'title'      => _x( 'Common questions', 'Pattern text', 'shaderbit-dev-blocks' ),
		'question_1' => _x( 'What does a project cost?', 'Pattern text', 'shaderbit-dev-blocks' ),
		'answer_1'   => _x( 'Name a range. Visitors who know it ask better questions.', 'Pattern text', 'shaderbit-dev-blocks' ),
		'question_2' => _x( 'How long does it take?', 'Pattern text', 'shaderbit-dev-blocks' ),
		'answer_2'   => _x( 'Say how long most projects take and what it depends on.', 'Pattern text', 'shaderbit-dev-blocks' ),
		'question_3' => _x( 'Can we edit everything ourselves?', 'Pattern text', 'shaderbit-dev-blocks' ),
		'answer_3'   => _x( 'Yes. Every text and picture can be changed in WordPress.', 'Pattern text', 'shaderbit-dev-blocks' ),
	)
);
