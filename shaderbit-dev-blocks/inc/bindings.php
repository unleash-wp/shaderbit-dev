<?php
/**
 * Block Bindings: values of "Company details" inside core blocks.
 *
 * In a template: "metadata":{"bindings":{"content":{"source":"uwp-shaderbit/detail","args":{"key":"claim"}}}}
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// What can be shown, with the name in the editor.
function uwp_shaderbit_binding_keys(): array {
	return array(
		'claim'       => __( 'One sentence about you', 'shaderbit-dev-blocks' ),
		'address'     => __( 'Address', 'shaderbit-dev-blocks' ),
		'hours'       => __( 'Hours', 'shaderbit-dev-blocks' ),
		'copyright'   => __( 'Copyright line', 'shaderbit-dev-blocks' ),
		'inquiry_url' => __( 'Address of the inquiry button', 'shaderbit-dev-blocks' ),
	);
}

function uwp_shaderbit_register_bindings(): void {
	register_block_bindings_source(
		'uwp-shaderbit/detail',
		array(
			'label'              => __( 'Company details', 'shaderbit-dev-blocks' ),
			'get_value_callback' => 'uwp_shaderbit_binding_value',
		)
	);
}
add_action( 'init', 'uwp_shaderbit_register_bindings' );

function uwp_shaderbit_binding_value( array $args ): string {
	$key = $args['key'] ?? '';
	switch ( is_string( $key ) ? $key : '' ) {
		case 'claim':
		case 'address':
			return nl2br( esc_html( uwp_shaderbit_detail( $key ) ), false );
		case 'hours':
			return esc_html( uwp_shaderbit_hours_text() );
		case 'copyright':
			return esc_html( '© ' . wp_date( 'Y' ) . ' ' . get_bloginfo( 'name', 'display' ) );
		case 'inquiry_url':
			return esc_url( uwp_shaderbit_protect_url( uwp_shaderbit_inquiry_url() ) );
		default:
			return '';
	}
}

/**
 * A detail that is not filled in leaves no empty paragraph or button on the page.
 */
function uwp_shaderbit_hide_empty_detail( string $html, array $block ): string {
	$bindings = $block['attrs']['metadata']['bindings'] ?? array();
	// Stored attributes can have any shape, and a wrong one must not break the page.
	foreach ( is_array( $bindings ) ? $bindings : array() as $binding ) {
		$args = $binding['args'] ?? array();
		if ( 'uwp-shaderbit/detail' === ( $binding['source'] ?? '' ) && is_array( $args ) && '' === uwp_shaderbit_binding_value( $args ) ) {
			return '';
		}
	}
	return $html;
}
add_filter( 'render_block', 'uwp_shaderbit_hide_empty_detail', 10, 2 );
