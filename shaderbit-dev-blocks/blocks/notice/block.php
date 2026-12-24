<?php
/**
 * Block: Notice.
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'name'               => 'uwp-shaderbit/notice',
	'api_version'        => 3,
	'version'            => '1.0.0',
	'title'              => __( 'Notice', 'shaderbit-dev-blocks' ),
	'description'        => __( 'A line above the header, for holidays or news. You switch it on under "Company details".', 'shaderbit-dev-blocks' ),
	'category'           => 'unleashwp',
	'icon'               => 'info-outline',
	'supports'           => array(
		// No fields of its own, so autoRegister cannot lose content.
		'autoRegister' => true,
	),
	'example'            => array(),
	'style'              => array( 'uwp-ground', 'uwp-link', 'uwp-text', 'file:./style.css' ),
	'view_script_module' => 'file:./view.js',
);
