<?php
/**
 * Block: Figure.
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'name'        => 'uwp-shaderbit/figure',
	'api_version' => 3,
	'version'     => '1.0.0',
	'title'       => __( 'Figure', 'shaderbit-dev-blocks' ),
	'description' => __( 'One number and what it stands for. Put several into a grid.', 'shaderbit-dev-blocks' ),
	'category'    => 'unleashwp',
	'icon'        => 'chart-bar',
	'supports'    => array(
		'anchor' => true,
	),
	'edit_mode'   => 'inline',
	'easy_fields' => array(
		'value'      => array(
			'type'  => 'string',
			'label' => __( 'Number', 'shaderbit-dev-blocks' ),
			'help'  => __( 'A number with an optional sign or unit, such as 98% or 12.', 'shaderbit-dev-blocks' ),
		),
		'label'      => array(
			'type'  => 'string',
			'label' => __( 'What it counts', 'shaderbit-dev-blocks' ),
		),
		'text'       => array(
			'type'  => 'textarea',
			'label' => __( 'More about it', 'shaderbit-dev-blocks' ),
			'help'  => __( 'One sentence, optional.', 'shaderbit-dev-blocks' ),
			'rows'  => 2,
		),
		'source'     => array(
			'type'  => 'string',
			'label' => __( 'Source', 'shaderbit-dev-blocks' ),
			'help'  => __( 'Where the number comes from, optional.', 'shaderbit-dev-blocks' ),
		),
		'source_url' => array(
			'type'       => 'url',
			'label'      => __( 'Link to the source', 'shaderbit-dev-blocks' ),
			'conditions' => array(
				array(
					array(
						'field'    => 'source',
						'operator' => '!=empty',
					),
				),
			),
		),
	),
	'example'     => array(
		'attributes' => array(
			'value' => __( '98%', 'shaderbit-dev-blocks' ),
			'label' => __( 'of clients come back', 'shaderbit-dev-blocks' ),
		),
	),
	'style'       => array( 'uwp-line', 'uwp-text', 'uwp-title', 'file:./style.css' ),
);
