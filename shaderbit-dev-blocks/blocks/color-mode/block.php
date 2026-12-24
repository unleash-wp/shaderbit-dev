<?php
/**
 * Block: Light and dark.
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'name'               => 'uwp-shaderbit/color-mode',
	'api_version'        => 3,
	'version'            => '1.0.0',
	'title'              => __( 'Light and dark', 'shaderbit-dev-blocks' ),
	'description'        => __( 'A switch between light and dark colors. Until a visitor uses it, the device decides.', 'shaderbit-dev-blocks' ),
	'category'           => 'unleashwp',
	'icon'               => 'lightbulb',
	'supports'           => array( 'interactivity' => true ),
	'easy_fields'        => array(
		'label'      => array(
			'type'  => 'string',
			'label' => __( 'Name', 'shaderbit-dev-blocks' ),
			'help'  => __( 'Screen readers say it. Leave empty for "Dark colors".', 'shaderbit-dev-blocks' ),
		),
		'show_label' => array(
			'type'    => 'true_false',
			'label'   => __( 'Name beside the switch', 'shaderbit-dev-blocks' ),
			'message' => __( 'Show the name', 'shaderbit-dev-blocks' ),
		),
	),
	'example'            => array(),
	'style'              => array( 'uwp-generic', 'file:./style.css' ),
	'view_script_module' => 'file:./view.js',
);
