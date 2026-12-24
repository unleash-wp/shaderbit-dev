<?php
/**
 * Block: Hero.
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// The inquiry button needs the page "Company details" of the plugin Shaderbit Blocks.
$inquiry = function_exists( 'uwp_shaderbit_inquiry' );

return array(
	'name'        => 'uwp-shaderbit/hero',
	'api_version' => 3,
	'version'     => '1.1.0',
	'title'       => __( 'Hero', 'shaderbit-dev-blocks' ),
	'description' => __( 'The first screen of the site: a picture, a large statement and two buttons.', 'shaderbit-dev-blocks' ),
	'category'    => 'unleashwp',
	'icon'        => 'cover-image',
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
			'label' => __( 'Statement', 'shaderbit-dev-blocks' ),
			'help'  => __( 'Two to six words work best. A line break stays.', 'shaderbit-dev-blocks' ),
			'rows'  => 2,
		),
		'text'        => array(
			'type'  => 'textarea',
			'label' => __( 'Introduction', 'shaderbit-dev-blocks' ),
			'help'  => __( 'One or two sentences.', 'shaderbit-dev-blocks' ),
			'rows'  => 3,
		),
		'tab_image'   => array(
			'type'  => 'tab',
			'label' => __( 'Image', 'shaderbit-dev-blocks' ),
		),
		'image'       => array(
			'type'       => 'image',
			'label'      => __( 'Picture', 'shaderbit-dev-blocks' ),
			'help'       => __( 'At least 2400 pixels wide. Without a picture the area shows the theme color.', 'shaderbit-dev-blocks' ),
			'mime_types' => array( 'image/jpeg', 'image/png', 'image/webp', 'image/avif' ),
		),
		'layout'      => array(
			'type'       => 'radio',
			'label'      => __( 'Place of the picture', 'shaderbit-dev-blocks' ),
			'choices'    => array(
				'above'  => __( 'Above the text', 'shaderbit-dev-blocks' ),
				'below'  => __( 'Below the text', 'shaderbit-dev-blocks' ),
				'behind' => __( 'Behind the text', 'shaderbit-dev-blocks' ),
			),
			'default'    => 'behind',
			'conditions' => array(
				array(
					array(
						'field'    => 'image',
						'operator' => '!=empty',
					),
				),
			),
		),
		'mono'        => array(
			'type'       => 'true_false',
			'label'      => __( 'Black and white', 'shaderbit-dev-blocks' ),
			'message'    => __( 'Show the picture without colors', 'shaderbit-dev-blocks' ),
			'conditions' => array(
				array(
					array(
						'field'    => 'image',
						'operator' => '!=empty',
					),
				),
			),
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
		'ground'      => array(
			'type'       => 'color',
			'label'      => __( 'Color over the picture', 'shaderbit-dev-blocks' ),
			'help'       => __( 'The text gets the color that is easy to read on it. Background goes with light and dark pages.', 'shaderbit-dev-blocks' ),
			'conditions' => array(
				array(
					array(
						'field'    => 'layout',
						'operator' => '==',
						'value'    => 'behind',
					),
				),
			),
		),
		'shade'       => array(
			'type'       => 'button_group',
			'label'      => __( 'Strength of the color', 'shaderbit-dev-blocks' ),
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
					array(
						'field'    => 'layout',
						'operator' => '==',
						'value'    => 'behind',
					),
				),
			),
		),
		'tab_link'    => array(
			'type'  => 'tab',
			'label' => __( 'Link', 'shaderbit-dev-blocks' ),
		),
		'action'      => array(
			'type'    => 'button_group',
			'label'   => __( 'Main button', 'shaderbit-dev-blocks' ),
			'help'    => __( 'Inquiry uses the way set on the page "Company details".', 'shaderbit-dev-blocks' ),
			'choices' => ( $inquiry ? array( 'inquiry' => __( 'Inquiry', 'shaderbit-dev-blocks' ) ) : array() ) + array(
				'link' => __( 'Link', 'shaderbit-dev-blocks' ),
				'none' => __( 'None', 'shaderbit-dev-blocks' ),
			),
			'default' => $inquiry ? 'inquiry' : 'link',
		),
		'label'       => array(
			'type'       => 'string',
			'label'      => __( 'Text on the button', 'shaderbit-dev-blocks' ),
			'help'       => __( 'Leave empty to use the text from "Company details".', 'shaderbit-dev-blocks' ),
			'conditions' => array(
				array(
					array(
						'field'    => 'action',
						'operator' => '==',
						'value'    => 'inquiry',
					),
				),
			),
		),
		'link'        => array(
			'type'       => 'link',
			'label'      => __( 'Main link', 'shaderbit-dev-blocks' ),
			'with_title' => true,
			'appearance' => 'button',
			'conditions' => array(
				array(
					array(
						'field'    => 'action',
						'operator' => '==',
						'value'    => 'link',
					),
				),
			),
		),
		'link_second' => array(
			'type'       => 'link',
			'label'      => __( 'Second link', 'shaderbit-dev-blocks' ),
			'with_title' => true,
			'appearance' => 'button',
		),
		'tab_display' => array(
			'type'  => 'tab',
			'label' => __( 'Display', 'shaderbit-dev-blocks' ),
		),
		'height'      => array(
			'type'       => 'button_group',
			'label'      => __( 'Height', 'shaderbit-dev-blocks' ),
			'choices'    => array(
				'screen'  => __( 'Tall', 'shaderbit-dev-blocks' ),
				'compact' => __( 'Compact', 'shaderbit-dev-blocks' ),
			),
			'default'    => 'screen',
			'conditions' => array(
				array(
					array(
						'field'    => 'image',
						'operator' => '!=empty',
					),
					array(
						'field'    => 'layout',
						'operator' => '==',
						'value'    => 'behind',
					),
				),
			),
		),
	),
	'example'     => array(
		'attributes' => array(
			'title' => __( 'Homes made of wood and light', 'shaderbit-dev-blocks' ),
			'text'  => __( 'We plan homes, schools and libraries.', 'shaderbit-dev-blocks' ),
		),
	),
	'style'       => array( 'uwp-arrive', 'uwp-ground', 'uwp-media', 'uwp-text', 'uwp-title', 'uwp-button', 'uwp-veil', 'file:./style.css' ),
);
