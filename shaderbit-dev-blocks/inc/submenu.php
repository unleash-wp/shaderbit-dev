<?php
/**
 * Keeps the menu on a phone still.
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * On a phone a submenu opens and closes by its button only. Under a mouse nothing may move, and closing the submenu above while
 * somebody presses the next button would pull that button away.
 */
function uwp_shaderbit_submenu_by_click( string $html, array $block ): string {
	$css_class = $block['attrs']['className'] ?? '';
	if ( ! is_string( $css_class ) || ! str_contains( $css_class, 'uwp-shaderbit-overlay__menu' ) ) {
		return $html;
	}
	$tags = new WP_HTML_Tag_Processor( $html );
	while ( $tags->next_tag( 'li' ) ) {
		$tags->remove_attribute( 'data-wp-on--pointerenter' );
		$tags->remove_attribute( 'data-wp-on--pointerleave' );
		$tags->remove_attribute( 'data-wp-on--focusout' );
	}
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/navigation', 'uwp_shaderbit_submenu_by_click', 10, 2 );
