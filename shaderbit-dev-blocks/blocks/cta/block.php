<?php
/**
 * Block: Call to action.
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// The inquiry button needs the page "Company details" of the plugin Shaderbit Blocks.
$inquiry = function_exists( 'uwp_shaderbit_inquiry' );

return array(
	'name'        => 'uwp-shaderbit/cta',
	'api_version' => 3,
	'version'     => '1.0.0',
	'title'       => __( 'Call to action', 'shaderbit-dev-blocks' ),
	'description' => __( 'A large invitation at the end of a page.', 'shaderbit-dev-blocks' ),
	'category'    => 'unleashwp',
	'icon'        => 'megaphone',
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
			'type'  => 'string',
			'label' => __( 'Heading', 'shaderbit-dev-blocks' ),
		),
		'text'        => array(
			'type'  => 'textarea',
			'label' => __( 'Text', 'shaderbit-dev-blocks' ),
			'rows'  => 3,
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
	),
	'example'     => array(
		'attributes' => array(
			'title' => __( 'Tell us what has to work', 'shaderbit-dev-blocks' ),
			'text'  => __( 'A few lines are enough to start.', 'shaderbit-dev-blocks' ),
		),
	),
	'style'       => array( 'uwp-section', 'uwp-text', 'uwp-title', 'uwp-button', 'file:./style.css' ),
);
