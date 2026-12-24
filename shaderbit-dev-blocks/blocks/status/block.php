<?php
/**
 * Block: Opening status.
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'name'               => 'uwp-shaderbit/status',
	'api_version'        => 3,
	'version'            => '1.0.0',
	'title'              => __( 'Status', 'shaderbit-dev-blocks' ),
	'description'        => __( 'Says whether you can be reached now, from the hours under "Company details", or shows a short text of yours.', 'shaderbit-dev-blocks' ),
	'category'           => 'unleashwp',
	'icon'               => 'clock',
	'supports'           => array(
		'interactivity' => true,
		'align'         => array( 'wide' ),
	),
	'edit_mode'          => 'sidebar',
	'easy_fields'        => array(
		'kind' => array(
			'type'    => 'radio',
			'label'   => __( 'Shows', 'shaderbit-dev-blocks' ),
			'choices' => array(
				'hours' => __( 'Opening status', 'shaderbit-dev-blocks' ),
				'text'  => __( 'Your own text', 'shaderbit-dev-blocks' ),
			),
			'default' => 'hours',
		),
		'text' => array(
			'type'       => 'string',
			'label'      => __( 'Text', 'shaderbit-dev-blocks' ),
			'help'       => __( 'A few words about your time, for example "Taking new projects".', 'shaderbit-dev-blocks' ),
			'conditions' => array(
				array(
					array(
						'field'    => 'kind',
						'operator' => '==',
						'value'    => 'text',
					),
				),
			),
		),
	),
	'example'            => array(),
	'style'              => array( 'uwp-text', 'file:./style.css' ),
	'view_script_module' => 'file:./view.js',
);
