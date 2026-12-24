<?php
/**
 * Block: Next project.
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'name'         => 'uwp-shaderbit/project-next',
	'api_version'  => 3,
	'version'      => '1.0.0',
	'title'        => __( 'Next project', 'shaderbit-dev-blocks' ),
	'description'  => __( 'A large link to the project that follows in the list.', 'shaderbit-dev-blocks' ),
	'category'     => 'unleashwp',
	'icon'         => 'arrow-right-alt',
	'supports'     => array(
		// No fields of its own, so autoRegister cannot lose content.
		'autoRegister' => true,
		'align'        => array( 'full' ),
	),
	'uses_context' => array( 'postId' ),
	'example'      => array(),
	'style'        => array( 'uwp-ground', 'uwp-media', 'uwp-round', 'uwp-text', 'uwp-title', 'uwp-veil', 'file:./style.css' ),
);
