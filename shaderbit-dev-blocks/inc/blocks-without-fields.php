<?php
/**
 * Keeps the website whole while Easy Fields is off: visitors see every block, only the fields to edit it are missing.
 * The editor leaves the stored values alone then.
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function uwp_shaderbit_register_blocks_without_fields(): void {
	// Other plugins bring some functions of Easy Fields. The version belongs to the plugin alone.
	if ( defined( 'EASY_FIELDS_VERSION' ) ) {
		return;
	}
	foreach ( glob( dirname( __DIR__ ) . '/blocks/*/block.php' ) as $file ) {
		$block = require $file;
		// Some files only add fields to a block of WordPress.
		if ( isset( $block['name'] ) ) {
			register_block_type( $block['name'], uwp_shaderbit_block_without_fields( $block, $file ) );
		}
	}
}
add_action( 'init', 'uwp_shaderbit_register_blocks_without_fields' );

/**
 * WordPress reads "file:" addresses only from a block.json, so they become handles here.
 *
 * @param array $block What block.php returns.
 */
function uwp_shaderbit_block_without_fields( array $block, string $file ): array {
	$metadata = array(
		'name'             => $block['name'],
		'file'             => $file,
		'version'          => $block['version'] ?? false,
		'supports'         => $block['supports'] ?? array(),
		'style'            => (array) ( $block['style'] ?? array() ),
		'viewScriptModule' => $block['view_script_module'] ?? '',
	);

	$block['render_callback'] = 'uwp_shaderbit_render_block_file';
	$block['style_handles']   = array();
	foreach ( array_keys( $metadata['style'] ) as $index ) {
		$block['style_handles'][] = register_block_style_handle( $metadata, 'style', $index );
	}
	if ( '' !== $metadata['viewScriptModule'] ) {
		$block['view_script_module_ids'] = array( register_block_script_module_id( $metadata, 'viewScriptModule' ) );
	}
	// With a type WordPress drops a stored value of any other shape.
	foreach ( $block['easy_fields'] ?? array() as $name => $field ) {
		$block['attributes'][ $name ] = array(
			'type' => match ( $field['type'] ) {
				'image', 'integer' => 'integer',
				'true_false' => 'boolean',
				'checkbox' => 'array',
				'link' => empty( $field['with_title'] ) ? 'string' : array( 'object', 'string' ),
				default => 'string',
			},
		) + array_intersect_key( $field, array( 'default' => true ) );
	}
	unset( $block['name'], $block['style'], $block['view_script_module'], $block['easy_fields'], $block['edit_mode'] );
	return $block;
}

/**
 * Prints the render.php of a block, which reads $attributes, $content and $block.
 */
function uwp_shaderbit_render_block_file( array $attributes, string $content, WP_Block $block ): string {
	ob_start();
	require dirname( __DIR__ ) . '/blocks/' . basename( $block->name ) . '/render.php';
	return (string) ob_get_clean();
}
