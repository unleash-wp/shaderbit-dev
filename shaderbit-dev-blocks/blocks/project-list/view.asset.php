<?php
/**
 * What view.js needs. The router loads only when a visitor uses the filter.
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'dependencies' => array(
		'@wordpress/interactivity',
		array(
			'id'     => '@wordpress/interactivity-router',
			'import' => 'dynamic',
		),
	),
);
