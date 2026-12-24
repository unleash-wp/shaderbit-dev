<?php
/**
 * Block: Contact details.
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'name'        => 'uwp-shaderbit/contact',
	'api_version' => 3,
	'version'     => '1.0.0',
	'title'       => __( 'Contact details', 'shaderbit-dev-blocks' ),
	'description' => __( 'Email, phone, address and hours from the page "Company details".', 'shaderbit-dev-blocks' ),
	'category'    => 'unleashwp',
	'icon'        => 'phone',
	'supports'    => array(
		'align'  => array( 'wide' ),
		'anchor' => true,
	),
	'edit_mode'   => 'sidebar',
	'easy_fields' => array(
		'parts' => array(
			'type'    => 'checkbox',
			'label'   => __( 'Show', 'shaderbit-dev-blocks' ),
			'help'    => __( 'What is empty under "Company details" is left out.', 'shaderbit-dev-blocks' ),
			'choices' => array(
				'email'   => __( 'Email', 'shaderbit-dev-blocks' ),
				'phone'   => __( 'Phone', 'shaderbit-dev-blocks' ),
				'address' => __( 'Address', 'shaderbit-dev-blocks' ),
				'hours'   => __( 'Hours', 'shaderbit-dev-blocks' ),
			),
			'default' => array( 'email', 'phone', 'address', 'hours' ),
		),
		'size'  => array(
			'type'    => 'button_group',
			'label'   => __( 'Size', 'shaderbit-dev-blocks' ),
			'help'    => __( 'Large is made for the contact page, Lines for the footer.', 'shaderbit-dev-blocks' ),
			'choices' => array(
				'normal' => __( 'Normal', 'shaderbit-dev-blocks' ),
				'large'  => __( 'Large', 'shaderbit-dev-blocks' ),
				'lines'  => __( 'Lines', 'shaderbit-dev-blocks' ),
			),
			'default' => 'normal',
		),
	),
	'example'     => array(),
	'style'       => array( 'uwp-line', 'uwp-link', 'uwp-text', 'uwp-title', 'file:./style.css' ),
);
