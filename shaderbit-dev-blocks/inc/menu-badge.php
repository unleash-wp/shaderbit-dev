<?php
/**
 * Prints the badge of a menu link. The field is in blocks/menu-badge/block.php.
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Inside the link and after a space, so screen readers read "About 2 open roles" as one link.
 */
function uwp_shaderbit_menu_badge( string $html, array $block ): string {
	$badge = $block['attrs']['badge'] ?? '';
	$badge = is_string( $badge ) ? trim( $badge ) : '';
	$end   = strrpos( $html, '</a>' );
	if ( '' === $badge || false === $end ) {
		return $html;
	}
	wp_enqueue_style( 'uwp-shaderbit-menu-badge' );
	return substr_replace( $html, ' <span class="uwp-shaderbit-menu-badge uwp-text uwp-text--body uwp-text--tiny uwp-text--strong">' . esc_html( $badge ) . '</span>', $end, 0 );
}
add_filter( 'render_block_core/navigation-link', 'uwp_shaderbit_menu_badge', 10, 2 );

/**
 * Only registered here. The blocks run before the head is printed, so a page with a badge can still ask for it.
 */
function uwp_shaderbit_menu_badge_style(): void {
	$asset = uwp_shaderbit_asset( 'blocks/menu-badge/style.css' );
	wp_register_style( 'uwp-shaderbit-menu-badge', $asset['src'], array( 'uwp-text' ), $asset['ver'] );
	wp_style_add_data( 'uwp-shaderbit-menu-badge', 'path', $asset['path'] );
}
add_action( 'init', 'uwp_shaderbit_menu_badge_style' );
