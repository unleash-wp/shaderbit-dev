<?php
/**
 * Block: Social links.
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'name'        => 'uwp-shaderbit/social',
	'api_version' => 3,
	'version'     => '1.0.0',
	'title'       => __( 'Social links', 'shaderbit-dev-blocks' ),
	'description' => __( 'The profiles from the page "Company details" as round buttons.', 'shaderbit-dev-blocks' ),
	'category'    => 'unleashwp',
	'icon'        => 'share',
	'supports'    => array(
		// No fields of its own, so autoRegister cannot lose content.
		'autoRegister' => true,
		'align'        => array( 'wide' ),
	),
	'example'     => array(),
	'style'       => array( 'uwp-link', 'uwp-list', 'uwp-round', 'uwp-text', 'file:./style.css' ),
);
