<?php
/**
 * Hands the blocks in blocks/ to Easy Fields.
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Easy Fields registers every blocks/<name>/block.php in this folder, with its fields, styles and scripts.
 */
function uwp_shaderbit_blocks_folder( array $folders ): array {
	$folders[] = dirname( __DIR__ ) . '/blocks';
	return $folders;
}
add_filter( 'easy_fields_block_folders', 'uwp_shaderbit_blocks_folder' );

/**
 * Section blocks span the screen unless the editor chose otherwise. Runs after core has added the align attribute.
 */
function uwp_shaderbit_default_align(): void {
	foreach ( WP_Block_Type_Registry::get_instance()->get_all_registered() as $name => $type ) {
		if ( str_starts_with( $name, 'uwp-shaderbit/' ) && isset( $type->attributes['align'] ) && ! isset( $type->attributes['align']['default'] ) ) {
			$type->attributes['align']['default'] = in_array( 'full', (array) $type->supports['align'], true ) ? 'full' : 'wide';
		}
	}
}
add_action( 'init', 'uwp_shaderbit_default_align', 100 );

/**
 * The block "Page opening" prints the excerpt of a page.
 */
function uwp_shaderbit_page_excerpt(): void {
	add_post_type_support( 'page', 'excerpt' );
}
add_action( 'init', 'uwp_shaderbit_page_excerpt' );
