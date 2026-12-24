<?php
/**
 * No block of its own: a field for the menu link of WordPress. inc/menu-badge.php prints it.
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'extends'     => 'core/navigation-link',
	'title'       => __( 'Badge', 'shaderbit-dev-blocks' ),
	'easy_fields' => array(
		'badge' => array(
			'type'  => 'string',
			'label' => __( 'Text beside the link', 'shaderbit-dev-blocks' ),
			'help'  => __( 'Two or three words, for example "New" or "2 open roles".', 'shaderbit-dev-blocks' ),
		),
	),
);
