<?php
/**
 * No block of its own: a switch for the accordion of WordPress, as an example of how to extend one. inc/schema.php reads it.
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'extends'     => 'core/accordion',
	'title'       => __( 'Questions and answers', 'shaderbit-dev-blocks' ),
	'easy_fields' => array(
		'questions' => array(
			'type'    => 'true_false',
			'label'   => __( 'Questions and answers', 'shaderbit-dev-blocks' ),
			'message' => __( 'These are questions with their answers. Search engines and AI then read them as such.', 'shaderbit-dev-blocks' ),
		),
	),
);
