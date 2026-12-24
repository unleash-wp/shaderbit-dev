<?php
/**
 * Block: Team.
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'name'               => 'uwp-shaderbit/team',
	'api_version'        => 3,
	'version'            => '1.0.0',
	'title'              => __( 'Team', 'shaderbit-dev-blocks' ),
	'description'        => __( 'The people of the office side by side. Visitors swipe, drag or use the arrows.', 'shaderbit-dev-blocks' ),
	'category'           => 'unleashwp',
	'icon'               => 'groups',
	'attributes'         => array(
		'title' => array(
			'type'    => 'string',
			'default' => '',
		),
	),
	'supports'           => array(
		'interactivity' => true,
		'align'         => array( 'full', 'wide' ),
		'anchor'        => true,
	),
	'skip_inner_blocks'  => true,
	'example'            => array(
		'attributes'  => array(
			'title' => __( 'The people who plan and build', 'shaderbit-dev-blocks' ),
		),
		'innerBlocks' => array(
			array(
				'name'       => 'uwp-shaderbit/person',
				'attributes' => array(
					'name' => __( 'Mara Lindt', 'shaderbit-dev-blocks' ),
					'role' => __( 'Founder, architect', 'shaderbit-dev-blocks' ),
				),
			),
			array(
				'name'       => 'uwp-shaderbit/person',
				'attributes' => array(
					'name' => __( 'Jonas Weber', 'shaderbit-dev-blocks' ),
					'role' => __( 'Architect', 'shaderbit-dev-blocks' ),
				),
			),
		),
	),
	'editor_script'      => 'file:./editor.js',
	'style'              => array( 'uwp-section', 'uwp-ground', 'uwp-list', 'uwp-round', 'uwp-title', 'file:./style.css' ),
	'view_script_module' => 'file:./view.js',
);
