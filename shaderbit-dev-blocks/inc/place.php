<?php
/**
 * Shows in every menu which section of the page is being read.
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function uwp_shaderbit_register_place(): void {
	wp_register_script_module( 'uwp-shaderbit-place', plugins_url( 'assets/place/view.js', __DIR__ ), array( '@wordpress/interactivity' ) );
}
add_action( 'init', 'uwp_shaderbit_register_place' );

/**
 * Connects the links that lead to a section with the script.
 */
function uwp_shaderbit_place( string $html ): string {
	if ( ! str_contains( $html, '#' ) ) {
		return $html;
	}
	$tags  = new WP_HTML_Tag_Processor( $html );
	$found = false;
	// A menu without submenus has no store of its own, and directives only work inside one.
	if ( $tags->next_tag( 'nav' ) && null === $tags->get_attribute( 'data-wp-interactive' ) ) {
		$tags->set_attribute( 'data-wp-interactive', 'uwp-shaderbit' );
	}
	while ( $tags->next_tag( 'a' ) ) {
		if ( '' !== (string) wp_parse_url( (string) $tags->get_attribute( 'href' ), PHP_URL_FRAGMENT ) ) {
			$tags->set_attribute( 'data-wp-init---place', 'uwp-shaderbit/place::callbacks.watch' );
			$tags->set_attribute( 'data-wp-on--click---place', 'uwp-shaderbit/place::actions.go' );
			$found = true;
		}
	}
	if ( ! $found ) {
		return $html;
	}
	wp_enqueue_script_module( 'uwp-shaderbit-place' );
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/navigation', 'uwp_shaderbit_place' );
