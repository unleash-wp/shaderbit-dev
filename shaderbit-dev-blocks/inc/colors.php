<?php
/**
 * Which text can be read on which color of the theme.
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * @param string $value What a color field stores, such as "var:preset|color|accent-1".
 * @return string Two CSS properties, or nothing without a color.
 */
function uwp_shaderbit_ground( string $value ): string {
	if ( ! preg_match( '/^var:preset\|color\|([a-z0-9-]+)$/', $value, $found ) ) {
		return '';
	}
	$text = array(
		'accent-1'    => 'on-accent-1',
		'accent-3'    => 'on-accent-3',
		'accent-4'    => 'base',
		'contrast'    => 'base',
		'on-accent-1' => 'accent-1',
		'on-accent-3' => 'accent-3',
	)[ $found[1] ] ?? 'contrast';
	return "--uwp-ground:var(--wp--preset--color--$found[1]);--uwp-ground-text:var(--wp--preset--color--$text)";
}

/**
 * What the header has to know about a first section in this color: "starts-dark" for one that is always dark, "starts-page" for
 * one that is light on a light page and dark on a dark page.
 */
function uwp_shaderbit_start( string $value ): string {
	return match ( str_replace( 'var:preset|color|', '', $value ) ) {
		'', 'accent-1', 'accent-3'     => 'starts-dark',
		'base', 'accent-2', 'accent-5' => 'starts-page',
		default                        => '',
	};
}
