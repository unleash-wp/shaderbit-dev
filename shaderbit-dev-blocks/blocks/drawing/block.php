<?php
/**
 * Block: Headline with drawing.
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'name'               => 'uwp-shaderbit/drawing',
	'api_version'        => 3,
	'version'            => '1.0.0',
	'title'              => __( 'Headline with drawing', 'shaderbit-dev-blocks' ),
	'description'        => __( 'A headline whose last line runs on into the drawing of a house. Made for the footer.', 'shaderbit-dev-blocks' ),
	'category'           => 'unleashwp',
	'icon'               => 'admin-home',
	'edit_mode'          => 'sidebar',
	'supports'           => array(
		'align' => array( 'wide', 'full' ),
	),
	'easy_fields'        => array(
		'title'       => array(
			'type'     => 'textarea',
			'label'    => __( 'Headline', 'shaderbit-dev-blocks' ),
			'help'     => __( 'Two short lines look best. The line begins after the last one.', 'shaderbit-dev-blocks' ),
			'required' => true,
		),
		'label'       => array(
			'type'  => 'string',
			'label' => __( 'Text on the first button', 'shaderbit-dev-blocks' ),
			'help'  => __( 'Leave empty to use the text of the link, or the one from "Company details".', 'shaderbit-dev-blocks' ),
		),
		'link'        => array(
			'type'       => 'link',
			'label'      => __( 'The first button leads to', 'shaderbit-dev-blocks' ),
			'help'       => __( 'Leave empty to use the inquiry from "Company details".', 'shaderbit-dev-blocks' ),
			'with_title' => true,
			'appearance' => 'button',
		),
		'phone_label' => array(
			'type'  => 'string',
			'label' => __( 'Text on the phone button', 'shaderbit-dev-blocks' ),
			'help'  => __( 'It calls the number from "Company details". Leave empty for no second button.', 'shaderbit-dev-blocks' ),
		),
	),
	'example'            => array(
		'attributes' => array(
			'title' => __( "Every house\nstarts with a line", 'shaderbit-dev-blocks' ),
		),
	),
	'style'              => array( 'uwp-title', 'uwp-button', 'file:./style.css' ),
	'view_script_module' => 'file:./view.js',
);
