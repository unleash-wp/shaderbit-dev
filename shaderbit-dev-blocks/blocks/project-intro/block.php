<?php
/**
 * Block: Project opening.
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'name'         => 'uwp-shaderbit/project-intro',
	'api_version'  => 3,
	'version'      => '1.0.0',
	'title'        => __( 'Project opening', 'shaderbit-dev-blocks' ),
	'description'  => __( 'Title, summary, details and picture of a project, in the color of the project. Edit them in the project itself.', 'shaderbit-dev-blocks' ),
	'category'     => 'unleashwp',
	'icon'         => 'id-alt',
	'supports'     => array(
		// No fields of its own, so autoRegister cannot lose content.
		'autoRegister' => true,
		'align'        => array( 'full' ),
	),
	'uses_context' => array( 'postId' ),
	'example'      => array(),
	'style'        => array( 'uwp-ground', 'uwp-line', 'uwp-link', 'uwp-media', 'uwp-text', 'uwp-title', 'file:./style.css' ),
);
