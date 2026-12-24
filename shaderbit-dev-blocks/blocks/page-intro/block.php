<?php
/**
 * Block: Page opening.
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'name'         => 'uwp-shaderbit/page-intro',
	'api_version'  => 3,
	'version'      => '1.0.0',
	'title'        => __( 'Page opening', 'shaderbit-dev-blocks' ),
	'description'  => __( 'Title, excerpt and featured image of the page. Edit them in the page itself.', 'shaderbit-dev-blocks' ),
	'category'     => 'unleashwp',
	'icon'         => 'welcome-widgets-menus',
	'supports'     => array(
		// No fields of its own, so autoRegister cannot lose content.
		'autoRegister' => true,
		'align'        => array( 'full' ),
	),
	'uses_context' => array( 'postId' ),
	'example'      => array(),
	'style'        => array( 'uwp-media', 'uwp-text', 'uwp-title', 'file:./style.css' ),
);
