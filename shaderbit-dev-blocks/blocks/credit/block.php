<?php
/**
 * Block: Built with.
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'name'        => 'uwp-shaderbit/credit',
	'api_version' => 3,
	'version'     => '1.0.0',
	'title'       => __( 'Built with', 'shaderbit-dev-blocks' ),
	'description' => __( 'One line that names the tools behind this website. Made for the footer.', 'shaderbit-dev-blocks' ),
	'category'    => 'unleashwp',
	'icon'        => 'heart',
	'edit_mode'   => 'sidebar',
	'easy_fields' => array(
		'show_kreo_pulse' => array(
			'type'    => 'true_false',
			'label'   => 'Kreo Pulse',
			'message' => __( 'Name the agency', 'shaderbit-dev-blocks' ),
			'help'    => __( 'Kreo Pulse designs and builds websites like this one. The line links to them.', 'shaderbit-dev-blocks' ),
			'default' => false,
		),
		'text'            => array(
			'type'    => 'string',
			'label'   => __( 'Text before the names', 'shaderbit-dev-blocks' ),
			'default' => __( 'Built with', 'shaderbit-dev-blocks' ),
		),
		'show_fields'     => array(
			'type'    => 'true_false',
			'label'   => 'Easy Fields',
			'message' => __( 'Show the logo', 'shaderbit-dev-blocks' ),
			'default' => true,
		),
		'show_claude'     => array(
			'type'    => 'true_false',
			'label'   => 'Claude',
			'message' => __( 'Show the name', 'shaderbit-dev-blocks' ),
			'default' => true,
		),
	),
	'example'     => array(),
	'style'       => array( 'uwp-link', 'uwp-text', 'file:./style.css' ),
);
