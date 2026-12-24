<?php
/**
 * Block: Questions and answers. One block with room for eight questions, edited in one window.
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$fields = array(
	'title' => array(
		'type'  => 'string',
		'label' => __( 'Heading', 'shaderbit-dev-blocks' ),
	),
	'text'  => array(
		'type'  => 'textarea',
		'label' => __( 'Text', 'shaderbit-dev-blocks' ),
		'rows'  => 3,
	),
);
foreach ( range( 1, 8 ) as $number ) {
	$fields += array(
		"entry_$number"    => array(
			'type'  => 'tab',
			/* translators: %d: number of the question */
			'label' => sprintf( __( 'Question %d', 'shaderbit-dev-blocks' ), $number ),
		),
		"question_$number" => array(
			'type'  => 'string',
			'label' => __( 'Question', 'shaderbit-dev-blocks' ),
			'help'  => __( 'Only a question with an answer is shown.', 'shaderbit-dev-blocks' ),
		),
		"answer_$number"   => array(
			'type'  => 'textarea',
			'label' => __( 'Answer', 'shaderbit-dev-blocks' ),
			'rows'  => 4,
		),
	);
}

return array(
	'name'        => 'uwp-shaderbit/questions',
	'api_version' => 3,
	'version'     => '1.0.0',
	'title'       => __( 'Questions and answers', 'shaderbit-dev-blocks' ),
	'description' => __( 'A heading beside up to eight questions. Each opens to show its answer, and search engines read them as questions and answers.', 'shaderbit-dev-blocks' ),
	'category'    => 'unleashwp',
	'icon'        => 'editor-help',
	'supports'    => array(
		'align'  => array( 'full', 'wide' ),
		'anchor' => true,
	),
	'edit_mode'   => 'panel',
	'easy_fields' => $fields,
	'example'     => array(
		'attributes' => array(
			'title'      => __( 'Common questions', 'shaderbit-dev-blocks' ),
			'question_1' => __( 'What does a project cost?', 'shaderbit-dev-blocks' ),
			'answer_1'   => __( 'Name a range. Visitors who know it ask better questions.', 'shaderbit-dev-blocks' ),
			'question_2' => __( 'How long does it take?', 'shaderbit-dev-blocks' ),
			'answer_2'   => __( 'Say how long most projects take and what it depends on.', 'shaderbit-dev-blocks' ),
		),
	),
	'style'       => array( 'uwp-section', 'uwp-title', 'uwp-text', 'file:./style.css' ),
);
