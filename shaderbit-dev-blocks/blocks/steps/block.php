<?php
/**
 * Block: Steps. One block with room for six steps, so nothing in it can be moved or taken apart.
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
);
foreach ( range( 1, 6 ) as $number ) {
	$fields += array(
		"entry_$number" => array(
			'type'  => 'tab',
			/* translators: %d: number of the entry */
			'label' => sprintf( __( 'Entry %d', 'shaderbit-dev-blocks' ), $number ),
		),
		"icon_$number"  => function_exists( 'uwp_shaderbit_icon_field' ) ? uwp_shaderbit_icon_field() : array( 'type' => 'string' ),
		"name_$number"  => array(
			'type'  => 'string',
			'label' => __( 'Name', 'shaderbit-dev-blocks' ),
			'help'  => __( 'An entry without a name is not shown.', 'shaderbit-dev-blocks' ),
		),
		"text_$number"  => array(
			'type'  => 'textarea',
			'label' => __( 'Description', 'shaderbit-dev-blocks' ),
			'rows'  => 3,
		),
	);
}

return array(
	'name'               => 'uwp-shaderbit/steps',
	'api_version'        => 3,
	'version'            => '1.0.0',
	'title'              => __( 'Steps', 'shaderbit-dev-blocks' ),
	'description'        => __( 'A heading above up to six steps with an icon each.', 'shaderbit-dev-blocks' ),
	'category'           => 'unleashwp',
	'icon'               => 'editor-ol',
	'supports'           => array(
		'align'  => array( 'full', 'wide' ),
		'anchor' => true,
	),
	'edit_mode'          => 'panel',
	'easy_fields'        => $fields,
	'example'            => array(
		'attributes' => array(
			'title'  => __( 'From the first sketch to the keys', 'shaderbit-dev-blocks' ),
			'icon_1' => 'uwp-shaderbit/draw',
			'name_1' => __( 'Draw', 'shaderbit-dev-blocks' ),
			'text_1' => __( 'You see plans and models you can read.', 'shaderbit-dev-blocks' ),
			'icon_2' => 'uwp-shaderbit/build',
			'name_2' => __( 'Build', 'shaderbit-dev-blocks' ),
			'text_2' => __( 'One of us is on site every week.', 'shaderbit-dev-blocks' ),
		),
	),
	'view_script_module' => 'file:./view.js',
	'style'              => array( 'uwp-section', 'uwp-list', 'uwp-title', 'file:./style.css' ),
);
