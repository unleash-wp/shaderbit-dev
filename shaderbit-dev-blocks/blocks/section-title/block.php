<?php
/**
 * Block: Section heading.
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'name'        => 'uwp-shaderbit/section-title',
	'api_version' => 3,
	'version'     => '1.0.0',
	'title'       => __( 'Section heading', 'shaderbit-dev-blocks' ),
	'description' => __( 'A large heading with a short text beside it. Services, questions or people follow below.', 'shaderbit-dev-blocks' ),
	'category'    => 'unleashwp',
	'icon'        => 'heading',
	'supports'    => array(
		'align'  => array( 'wide' ),
		'anchor' => true,
	),
	'edit_mode'   => 'sidebar',
	'easy_fields' => array(
		'title' => array(
			'type'  => 'string',
			'label' => __( 'Heading', 'shaderbit-dev-blocks' ),
			'help'  => __( 'Two to five words work best.', 'shaderbit-dev-blocks' ),
		),
		'text'  => array(
			'type'  => 'textarea',
			'label' => __( 'Text', 'shaderbit-dev-blocks' ),
			'help'  => __( 'Optional, one or two sentences.', 'shaderbit-dev-blocks' ),
			'rows'  => 3,
		),
	),
	'example'     => array(
		'attributes' => array(
			'title' => __( 'What we do', 'shaderbit-dev-blocks' ),
			'text'  => __( 'Four services that work alone or together.', 'shaderbit-dev-blocks' ),
		),
	),
	'style'       => array( 'uwp-section', 'uwp-text', 'uwp-title', 'file:./style.css' ),
);
