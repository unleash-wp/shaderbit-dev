<?php
/**
 * Block: Boxes. One block with room for six boxes, so nothing in it can be moved or taken apart.
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$fields = array();
foreach ( range( 1, 6 ) as $number ) {
	$fields += array(
		"box_$number"        => array(
			'type'  => 'tab',
			/* translators: %d: number of the box */
			'label' => sprintf( __( 'Box %d', 'shaderbit-dev-blocks' ), $number ),
		),
		"title_$number"      => array(
			'type'  => 'string',
			'label' => __( 'Title', 'shaderbit-dev-blocks' ),
			'help'  => __( 'A box without a title is not shown. The sizes follow from the order.', 'shaderbit-dev-blocks' ),
		),
		"text_$number"       => array(
			'type'  => 'textarea',
			'label' => __( 'Text', 'shaderbit-dev-blocks' ),
			'help'  => __( 'One sentence is enough.', 'shaderbit-dev-blocks' ),
			'rows'  => 3,
		),
		"link_$number"       => array(
			'type'       => 'link',
			'label'      => __( 'Link', 'shaderbit-dev-blocks' ),
			'help'       => __( 'Makes the whole box a link and shows a chevron. The title of the box stays the text of the link.', 'shaderbit-dev-blocks' ),
			'with_title' => true,
			'appearance' => 'button',
		),
		"icon_$number"       => function_exists( 'uwp_shaderbit_icon_field' ) ? uwp_shaderbit_icon_field() : array( 'type' => 'string' ),
		"background_$number" => array(
			'type'  => 'color',
			'label' => __( 'Background', 'shaderbit-dev-blocks' ),
			'help'  => __( 'The text gets the color that is easy to read on it.', 'shaderbit-dev-blocks' ),
		),
		"image_$number"      => array(
			'type'       => 'image',
			'label'      => __( 'Picture', 'shaderbit-dev-blocks' ),
			'help'       => __( 'Lies on the background color, which darkens or lightens it behind the text. At least 1600 pixels wide.', 'shaderbit-dev-blocks' ),
			'mime_types' => array( 'image/jpeg', 'image/png', 'image/webp', 'image/avif' ),
		),
	);
}

return array(
	'name'        => 'uwp-shaderbit/boxes',
	'api_version' => 3,
	'version'     => '1.0.0',
	'title'       => __( 'Boxes', 'shaderbit-dev-blocks' ),
	'description' => __( 'Up to six boxes of different sizes that fill the rows together. A whole box can be clicked.', 'shaderbit-dev-blocks' ),
	'category'    => 'unleashwp',
	'icon'        => 'screenoptions',
	'supports'    => array(
		'align'  => array( 'full', 'wide' ),
		'anchor' => true,
	),
	'edit_mode'   => 'panel',
	'easy_fields' => $fields,
	'example'     => array(
		'attributes' => array(
			'title_1'      => __( 'New buildings', 'shaderbit-dev-blocks' ),
			'text_1'       => __( 'From the plot to the finished house.', 'shaderbit-dev-blocks' ),
			'background_1' => 'var:preset|color|accent-1',
			'title_2'      => __( 'Conversions', 'shaderbit-dev-blocks' ),
			'text_2'       => __( 'We keep what still works.', 'shaderbit-dev-blocks' ),
			'title_3'      => __( 'Interiors', 'shaderbit-dev-blocks' ),
			'text_3'       => __( 'Stairs, shelves and light.', 'shaderbit-dev-blocks' ),
		),
	),
	'style'       => array( 'uwp-section', 'uwp-ground', 'uwp-media', 'uwp-text', 'uwp-tile', 'uwp-title', 'uwp-veil', 'file:./style.css' ),
);
