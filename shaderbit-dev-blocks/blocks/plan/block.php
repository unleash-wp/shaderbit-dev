<?php
/**
 * Block: Floor plan.
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'name'        => 'uwp-shaderbit/plan',
	'api_version' => 3,
	'version'     => '1.0.0',
	'title'       => __( 'Floor plan', 'shaderbit-dev-blocks' ),
	'description' => __( 'A floor plan that draws itself once, with or without a text beside it.', 'shaderbit-dev-blocks' ),
	'category'    => 'unleashwp',
	'icon'        => 'layout',
	'supports'    => array(
		'align'  => array( 'full', 'wide' ),
		'anchor' => true,
	),
	'edit_mode'   => 'panel',
	'easy_fields' => array(
		'title' => array(
			'type'  => 'textarea',
			'label' => __( 'Heading', 'shaderbit-dev-blocks' ),
			'rows'  => 2,
		),
		'text'  => array(
			'type'  => 'textarea',
			'label' => __( 'Text', 'shaderbit-dev-blocks' ),
			'rows'  => 4,
		),
		'rooms' => array(
			'type'    => 'true_false',
			'label'   => __( 'Names of the rooms', 'shaderbit-dev-blocks' ),
			'message' => __( 'Write the names into the plan', 'shaderbit-dev-blocks' ),
		),
		'route' => array(
			'type'    => 'true_false',
			'label'   => __( 'Way through the house', 'shaderbit-dev-blocks' ),
			'message' => __( 'Draw the way from the door in the accent color', 'shaderbit-dev-blocks' ),
			'default' => true,
		),
		'link'  => array(
			'type'       => 'link',
			'label'      => __( 'Link', 'shaderbit-dev-blocks' ),
			'with_title' => true,
			'appearance' => 'button',
		),
	),
	'example'     => array(
		'attributes' => array(
			'title' => __( 'We plan around your day', 'shaderbit-dev-blocks' ),
			'text'  => __( 'We walk through your day first, then we draw.', 'shaderbit-dev-blocks' ),
			'rooms' => true,
		),
	),
	'style'       => array( 'uwp-section', 'uwp-link', 'uwp-text', 'uwp-title', 'file:./style.css' ),
);
