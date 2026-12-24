<?php
/**
 * Block: Client quote.
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'name'        => 'uwp-shaderbit/quote',
	'api_version' => 3,
	'version'     => '1.0.0',
	'title'       => __( 'Client quote', 'shaderbit-dev-blocks' ),
	'description' => __( 'What a client says about you, on a color or over a picture.', 'shaderbit-dev-blocks' ),
	'category'    => 'unleashwp',
	'icon'        => 'format-quote',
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
		'quote'       => array(
			'type'  => 'textarea',
			'label' => __( 'Quote', 'shaderbit-dev-blocks' ),
			'help'  => __( 'Without quotation marks, they are added.', 'shaderbit-dev-blocks' ),
			'rows'  => 4,
		),
		'name'        => array(
			'type'  => 'string',
			'label' => __( 'Name', 'shaderbit-dev-blocks' ),
		),
		'role'        => array(
			'type'  => 'string',
			'label' => __( 'Role and company', 'shaderbit-dev-blocks' ),
		),
		'tab_image'   => array(
			'type'  => 'tab',
			'label' => __( 'Image', 'shaderbit-dev-blocks' ),
		),
		'image'       => array(
			'type'       => 'image',
			'label'      => __( 'Picture behind the quote', 'shaderbit-dev-blocks' ),
			'help'       => __( 'Optional. A calm picture works best.', 'shaderbit-dev-blocks' ),
			'mime_types' => array( 'image/jpeg', 'image/png', 'image/webp', 'image/avif' ),
		),
		'focus'       => array(
			'type'       => 'button_group',
			'label'      => __( 'Keep in view', 'shaderbit-dev-blocks' ),
			'help'       => __( 'The part of the picture that stays visible when it is cropped.', 'shaderbit-dev-blocks' ),
			'choices'    => array(
				'center' => __( 'Center', 'shaderbit-dev-blocks' ),
				'top'    => __( 'Top', 'shaderbit-dev-blocks' ),
				'bottom' => __( 'Bottom', 'shaderbit-dev-blocks' ),
			),
			'default'    => 'center',
			'conditions' => array(
				array(
					array(
						'field'    => 'image',
						'operator' => '!=empty',
					),
				),
			),
		),
		'shade'       => array(
			'type'       => 'button_group',
			'label'      => __( 'Shade over the picture', 'shaderbit-dev-blocks' ),
			'help'       => __( 'Choose Strong when the text is hard to read.', 'shaderbit-dev-blocks' ),
			'choices'    => array(
				'medium' => __( 'Medium', 'shaderbit-dev-blocks' ),
				'strong' => __( 'Strong', 'shaderbit-dev-blocks' ),
			),
			'default'    => 'medium',
			'conditions' => array(
				array(
					array(
						'field'    => 'image',
						'operator' => '!=empty',
					),
				),
			),
		),
	),
	'example'     => array(
		'attributes' => array(
			'quote' => __( 'They asked better questions than we did.', 'shaderbit-dev-blocks' ),
			'name'  => __( 'Client name', 'shaderbit-dev-blocks' ),
			'role'  => __( 'Role, company', 'shaderbit-dev-blocks' ),
		),
	),
	'style'       => array( 'uwp-section', 'uwp-ground', 'uwp-media', 'uwp-text', 'uwp-title', 'uwp-veil', 'file:./style.css' ),
);
