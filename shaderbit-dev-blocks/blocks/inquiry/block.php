<?php
/**
 * Block: Inquiry button.
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'name'        => 'uwp-shaderbit/inquiry',
	'api_version' => 3,
	'version'     => '1.0.0',
	'title'       => __( 'Inquiry button', 'shaderbit-dev-blocks' ),
	'description' => __( 'Leads to your page, email or phone, as set under "Company details". Made for header and footer.', 'shaderbit-dev-blocks' ),
	'category'    => 'unleashwp',
	'icon'        => 'email',
	'edit_mode'   => 'sidebar',
	'easy_fields' => array(
		'label' => array(
			'type'  => 'string',
			'label' => __( 'Text on the button', 'shaderbit-dev-blocks' ),
			'help'  => __( 'Leave empty to use the text of the link, or the one from "Company details".', 'shaderbit-dev-blocks' ),
		),
		'look'  => array(
			'type'    => 'button_group',
			'label'   => __( 'Look', 'shaderbit-dev-blocks' ),
			'choices' => array(
				'filled'  => __( 'Filled', 'shaderbit-dev-blocks' ),
				'outline' => __( 'Outline', 'shaderbit-dev-blocks' ),
				'text'    => __( 'Text', 'shaderbit-dev-blocks' ),
			),
			'default' => 'filled',
		),
		'link'  => array(
			'type'       => 'link',
			'label'      => __( 'Leads to', 'shaderbit-dev-blocks' ),
			'help'       => __( 'Leave empty to use the inquiry from "Company details".', 'shaderbit-dev-blocks' ),
			'with_title' => true,
			'appearance' => 'button',
		),
	),
	'example'     => array(),
	'style'       => array( 'uwp-button', 'uwp-link', 'file:./style.css' ),
);
