<?php
/**
 * Block: Large site name.
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'name'        => 'uwp-shaderbit/wordmark',
	'api_version' => 3,
	'version'     => '1.0.0',
	'title'       => __( 'Large site name', 'shaderbit-dev-blocks' ),
	'description' => __( 'The site title across the full width. Made for the end of the footer.', 'shaderbit-dev-blocks' ),
	'category'    => 'unleashwp',
	'icon'        => 'editor-textcolor',
	'supports'    => array(
		// No fields of its own, so autoRegister cannot lose content.
		'autoRegister' => true,
		'align'        => array( 'wide', 'full' ),
	),
	'example'     => array(),
	'style'       => array( 'uwp-generic', 'file:./style.css' ),
);
