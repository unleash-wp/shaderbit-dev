<?php
/**
 * Block: Team member.
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'name'        => 'uwp-shaderbit/person',
	'api_version' => 3,
	'version'     => '1.0.0',
	'title'       => __( 'Team member', 'shaderbit-dev-blocks' ),
	'description' => __( 'One person of the team. Works with and without a photo.', 'shaderbit-dev-blocks' ),
	'category'    => 'unleashwp',
	'icon'        => 'businessperson',
	'supports'    => array(
		'align'  => array( 'wide' ),
		'anchor' => true,
	),
	'edit_mode'   => 'panel',
	'easy_fields' => array(
		'tab_content' => array(
			'type'  => 'tab',
			'label' => __( 'Content', 'shaderbit-dev-blocks' ),
		),
		'name'        => array(
			'type'  => 'string',
			'label' => __( 'Name', 'shaderbit-dev-blocks' ),
		),
		'role'        => array(
			'type'  => 'string',
			'label' => __( 'Role', 'shaderbit-dev-blocks' ),
		),
		'text'        => array(
			'type'  => 'textarea',
			'label' => __( 'About', 'shaderbit-dev-blocks' ),
			'help'  => __( 'One or two sentences.', 'shaderbit-dev-blocks' ),
			'rows'  => 3,
		),
		'tab_image'   => array(
			'type'  => 'tab',
			'label' => __( 'Image', 'shaderbit-dev-blocks' ),
		),
		'photo'       => array(
			'type'         => 'image',
			'label'        => __( 'Photo', 'shaderbit-dev-blocks' ),
			'help'         => __( 'Optional, portrait. Use photos for all people or for none.', 'shaderbit-dev-blocks' ),
			'mime_types'   => array( 'image/jpeg', 'image/png', 'image/webp', 'image/avif' ),
			'alt_required' => true,
		),
		'tab_link'    => array(
			'type'  => 'tab',
			'label' => __( 'Link', 'shaderbit-dev-blocks' ),
		),
		'link'        => array(
			'type'       => 'link',
			'label'      => __( 'Link', 'shaderbit-dev-blocks' ),
			'help'       => __( 'Optional. The photo and the text then lead to this page. The name stays the text of the link.', 'shaderbit-dev-blocks' ),
			'with_title' => true,
			'appearance' => 'button',
		),
		'email'       => array(
			'type'  => 'email',
			'label' => __( 'Email', 'shaderbit-dev-blocks' ),
			'help'  => __( 'Shown to everyone. Leave empty if you do not want that.', 'shaderbit-dev-blocks' ),
		),
	),
	'example'     => array(
		'attributes' => array(
			'name' => __( 'Mara Lindt', 'shaderbit-dev-blocks' ),
			'role' => __( 'Founder, architect', 'shaderbit-dev-blocks' ),
			'text' => __( 'Draws the first sketch on the plot, not at the desk.', 'shaderbit-dev-blocks' ),
		),
	),
	'style'       => array( 'uwp-line', 'uwp-link', 'uwp-media', 'uwp-text', 'uwp-tile', 'uwp-title', 'uwp-veil', 'file:./style.css' ),
);
