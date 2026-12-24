<?php
/**
 * Block: Service.
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'name'        => 'uwp-shaderbit/service',
	'api_version' => 3,
	'version'     => '1.0.0',
	'title'       => __( 'Service', 'shaderbit-dev-blocks' ),
	'description' => __( 'One service as a wide row. Add one block for each service.', 'shaderbit-dev-blocks' ),
	'category'    => 'unleashwp',
	'icon'        => 'hammer',
	'supports'    => array(
		'align'  => array( 'wide' ),
		'anchor' => true,
	),
	'edit_mode'   => 'panel',
	'easy_fields' => array(
		'tab_content' => array(
			'type'  => 'tab',
			'label' => __( 'Content', 'shaderbit-dev-blocks' ),
		),
		'title'       => array(
			'type'  => 'string',
			'label' => __( 'Name', 'shaderbit-dev-blocks' ),
		),
		'text'        => array(
			'type'  => 'textarea',
			'label' => __( 'Description', 'shaderbit-dev-blocks' ),
			'rows'  => 3,
		),
		'includes'    => array(
			'type'  => 'textarea',
			'label' => __( 'What is included', 'shaderbit-dev-blocks' ),
			'help'  => __( 'One entry per line.', 'shaderbit-dev-blocks' ),
			'rows'  => 4,
		),
		'tab_image'   => array(
			'type'  => 'tab',
			'label' => __( 'Image', 'shaderbit-dev-blocks' ),
		),
		'image'       => array(
			'type'       => 'image',
			'label'      => __( 'Picture', 'shaderbit-dev-blocks' ),
			'help'       => __( 'Optional.', 'shaderbit-dev-blocks' ),
			'mime_types' => array( 'image/jpeg', 'image/png', 'image/webp', 'image/avif' ),
		),
		'tab_link'    => array(
			'type'  => 'tab',
			'label' => __( 'Link', 'shaderbit-dev-blocks' ),
		),
		'link'        => array(
			'type'       => 'link',
			'label'      => __( 'Link', 'shaderbit-dev-blocks' ),
			'help'       => __( 'For example to the projects of this service. The whole row leads there. The title stays the text of the link.', 'shaderbit-dev-blocks' ),
			'with_title' => true,
			'appearance' => 'button',
		),
	),
	'example'     => array(
		'attributes' => array(
			'title'    => __( 'New buildings', 'shaderbit-dev-blocks' ),
			'text'     => __( 'From the plot to the finished house.', 'shaderbit-dev-blocks' ),
			'includes' => __( "Sketch and model\nPermits\nCost plan", 'shaderbit-dev-blocks' ),
		),
	),
	'style'       => array( 'uwp-line', 'uwp-list', 'uwp-media', 'uwp-text', 'uwp-tile', 'uwp-title', 'file:./style.css' ),
);
