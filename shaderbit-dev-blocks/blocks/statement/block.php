<?php
/**
 * Block: Text with pictures.
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'name'        => 'uwp-shaderbit/statement',
	'api_version' => 3,
	'version'     => '1.0.0',
	'title'       => __( 'Text with pictures', 'shaderbit-dev-blocks' ),
	'description' => __( 'A large statement with a text and one to three pictures.', 'shaderbit-dev-blocks' ),
	'category'    => 'unleashwp',
	'icon'        => 'align-pull-left',
	'supports'    => array(
		'align'  => array( 'wide', 'full' ),
		'anchor' => true,
	),
	'edit_mode'   => 'panel',
	'easy_fields' => array(
		'tab_content' => array(
			'type'  => 'tab',
			'label' => __( 'Content', 'shaderbit-dev-blocks' ),
		),
		'title'       => array(
			'type'  => 'textarea',
			'label' => __( 'Heading', 'shaderbit-dev-blocks' ),
			'rows'  => 2,
		),
		'text'        => array(
			'type'  => 'textarea',
			'label' => __( 'Text', 'shaderbit-dev-blocks' ),
			'help'  => __( 'An empty line starts a new paragraph.', 'shaderbit-dev-blocks' ),
			'rows'  => 6,
		),
		'tab_image'   => array(
			'type'  => 'tab',
			'label' => __( 'Image', 'shaderbit-dev-blocks' ),
		),
		'image'       => array(
			'type'       => 'image',
			'label'      => __( 'Main picture', 'shaderbit-dev-blocks' ),
			'help'       => __( 'Landscape works best.', 'shaderbit-dev-blocks' ),
			'mime_types' => array( 'image/jpeg', 'image/png', 'image/webp', 'image/avif' ),
		),
		'image_tall'  => array(
			'type'       => 'image',
			'label'      => __( 'Tall picture', 'shaderbit-dev-blocks' ),
			'help'       => __( 'Portrait, beside the heading.', 'shaderbit-dev-blocks' ),
			'mime_types' => array( 'image/jpeg', 'image/png', 'image/webp', 'image/avif' ),
			'conditions' => array(
				array(
					array(
						'field'    => 'layout',
						'operator' => '==',
						'value'    => 'collage',
					),
				),
			),
		),
		'image_small' => array(
			'type'       => 'image',
			'label'      => __( 'Small picture', 'shaderbit-dev-blocks' ),
			'help'       => __( 'Square, next to the main picture.', 'shaderbit-dev-blocks' ),
			'mime_types' => array( 'image/jpeg', 'image/png', 'image/webp', 'image/avif' ),
			'conditions' => array(
				array(
					array(
						'field'    => 'layout',
						'operator' => '==',
						'value'    => 'collage',
					),
				),
			),
		),
		'tab_link'    => array(
			'type'  => 'tab',
			'label' => __( 'Link', 'shaderbit-dev-blocks' ),
		),
		'link'        => array(
			'type'       => 'link',
			'label'      => __( 'Link', 'shaderbit-dev-blocks' ),
			'with_title' => true,
			'appearance' => 'button',
		),
		'tab_display' => array(
			'type'  => 'tab',
			'label' => __( 'Display', 'shaderbit-dev-blocks' ),
		),
		'layout'      => array(
			'type'    => 'radio',
			'label'   => __( 'Layout', 'shaderbit-dev-blocks' ),
			'help'    => __( 'Collage shows up to three pictures.', 'shaderbit-dev-blocks' ),
			'choices' => array(
				'collage' => __( 'Collage', 'shaderbit-dev-blocks' ),
				'side'    => __( 'Side by side', 'shaderbit-dev-blocks' ),
			),
			'toolbar' => array( 'icon' => 'columns' ),
			'default' => 'collage',
		),
		'side'        => array(
			'type'       => 'button_group',
			'label'      => __( 'Picture is on the', 'shaderbit-dev-blocks' ),
			'choices'    => array(
				'left'  => __( 'Left', 'shaderbit-dev-blocks' ),
				'right' => __( 'Right', 'shaderbit-dev-blocks' ),
			),
			'default'    => 'left',
			'conditions' => array(
				array(
					array(
						'field'    => 'layout',
						'operator' => '==',
						'value'    => 'side',
					),
				),
			),
		),
	),
	'example'     => array(
		'attributes' => array(
			'title' => __( 'Buildings that can be repaired', 'shaderbit-dev-blocks' ),
			'text'  => __( 'You talk to the people who do the work.', 'shaderbit-dev-blocks' ),
		),
	),
	'style'       => array( 'uwp-section', 'uwp-media', 'uwp-text', 'uwp-title', 'uwp-button', 'file:./style.css' ),
);
