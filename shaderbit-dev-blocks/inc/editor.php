<?php
/**
 * What the editor needs: one category, colored icons, buttons in the toolbar and the values of the bindings.
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Other plugins of UnleashWP use the same category, the first one adds it.
 */
function uwp_shaderbit_block_category( array $categories ): array {
	if ( ! in_array( 'unleashwp', array_column( $categories, 'slug' ), true ) ) {
		array_unshift(
			$categories,
			array(
				'slug'  => 'unleashwp',
				'title' => 'UnleashWP',
			)
		);
	}
	return $categories;
}
add_filter( 'block_categories_all', 'uwp_shaderbit_block_category' );

/**
 * PHP takes only the name of an icon, its colors need JavaScript. Early, so the filter waits before a block is registered.
 */
function uwp_shaderbit_editor_script(): void {
	$asset = uwp_shaderbit_asset( 'assets/editor.js' );
	wp_enqueue_script( 'shaderbit-dev-blocks-editor', $asset['src'], array( 'wp-block-editor', 'wp-blocks', 'wp-components', 'wp-compose', 'wp-data', 'wp-element', 'wp-hooks', 'wp-i18n' ), $asset['ver'], true );
	$details = array();
	foreach ( uwp_shaderbit_binding_keys() as $key => $label ) {
		$details[ $key ] = array(
			'label' => $label,
			'value' => uwp_shaderbit_binding_value( array( 'key' => $key ) ),
		);
	}
	$languages = dirname( __DIR__ ) . '/languages';
	wp_set_script_translations( 'shaderbit-dev-blocks-editor', 'shaderbit-dev-blocks', $languages );
	wp_set_script_translations( generate_block_asset_handle( 'uwp-shaderbit/team', 'editorScript' ), 'shaderbit-dev-blocks', $languages );
	wp_localize_script(
		'shaderbit-dev-blocks-editor',
		'uwpShaderbitBlocks',
		array(
			'logo'    => plugins_url( 'assets/unleashwp.svg', __DIR__ ),
			'details' => $details,
			'icons'   => uwp_shaderbit_icon_notice(),
		)
	);
}
add_action( 'enqueue_block_editor_assets', 'uwp_shaderbit_editor_script', 1 );

/**
 * Into the frame of the editor, where the blocks are.
 */
function uwp_shaderbit_editor_style(): void {
	if ( is_admin() ) {
		$asset = uwp_shaderbit_asset( 'assets/editor/style.css' );
		wp_enqueue_style( 'shaderbit-dev-blocks-editor', $asset['src'], array(), $asset['ver'] );
	}
}
add_action( 'enqueue_block_assets', 'uwp_shaderbit_editor_style' );

/**
 * A block that has nothing to show here says so, but only in the editor. Without a word it could not be seen or selected.
 */
function uwp_shaderbit_empty_note( string $text ): string {
	$route = (string) ( $GLOBALS['wp']->query_vars['rest_route'] ?? '' );
	if ( ! str_starts_with( $route, '/wp/v2/block-renderer/' ) ) {
		return '';
	}
	return '<p ' . get_block_wrapper_attributes( array( 'class' => 'uwp-shaderbit-note uwp-text uwp-text--small' ) ) . '>' . esc_html( $text ) . '</p>';
}
