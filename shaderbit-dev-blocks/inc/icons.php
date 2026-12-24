<?php
/**
 * The icons of this plugin, as collections of WordPress. A new SVG in assets/icons is all it takes, and a new folder there is a new
 * collection.
 *
 * Easy SVG Pro reads the folders itself and keeps the result. Without it the plugin registers the same icons under the same
 * names, so pages look the same either way.
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The folder itself is a set, and so is every folder in it.
 *
 * @return string[]
 */
function uwp_shaderbit_icon_folders(): array {
	$folder = dirname( __DIR__ ) . '/assets/icons';
	return array( $folder, ...glob( "$folder/*", GLOB_ONLYDIR ) );
}

/**
 * @param string[] $folders
 * @return string[]
 */
function uwp_shaderbit_add_icon_folders( array $folders ): array {
	return array_merge( $folders, uwp_shaderbit_icon_folders() );
}
add_filter( 'easy_svg_pro_source_dirs', 'uwp_shaderbit_add_icon_folders' );

/**
 * Every SVG in a folder is an icon. The manifest only gives better labels. Names follow the rule of Easy SVG Pro.
 *
 * @return array<string,array{label:string,folder:string,icons:array<string,string>}> set => its icons as name => label
 */
function uwp_shaderbit_icon_sets(): array {
	static $sets = array();
	foreach ( $sets ? array() : uwp_shaderbit_icon_folders() as $folder ) {
		$manifest = is_file( "$folder/manifest.json" ) ? wp_json_file_decode( "$folder/manifest.json", array( 'associative' => true ) ) : array();
		$label    = static fn( string $name ): string => ucwords( trim( preg_replace( '/[-_]+/', ' ', $name ) ) );
		$names    = preg_grep( '/^[a-z0-9_-]+$/', array_map( static fn( string $file ): string => basename( $file, '.svg' ), glob( "$folder/*.svg" ) ) );
		$slug     = $manifest['slug'] ?? basename( $folder );
		$icons    = array();
		// In the order of the manifest, new files after them.
		foreach ( array_unique( array_merge( array_intersect( array_keys( $manifest['icons'] ?? array() ), $names ), $names ) ) as $name ) {
			$icons[ $name ] = $manifest['icons'][ $name ]['label'] ?? $label( $name );
		}
		$sets[ $slug ] = array(
			'label'  => $manifest['label'] ?? $label( $slug ),
			'folder' => $folder,
			'icons'  => $icons,
		);
	}
	return $sets;
}

/**
 * What an icon says when its picture is made of words, the AI signs of the EU. All others are decoration, '' then.
 */
function uwp_shaderbit_icon_words( string $icon ): string {
	if ( ! preg_match( '#^ai-labels/ai(?:-(generated|modified))?(?:-light)?$#', $icon, $found ) ) {
		return '';
	}
	return uwp_shaderbit_ai_labels()[ $found[1] ?? '' ] ?? __( 'AI', 'shaderbit-dev-blocks' );
}

/**
 * An icon in the size of its place. Without the square of WordPress a wide one keeps its form.
 */
function uwp_shaderbit_icon( string $icon ): string {
	return wp_get_icon(
		$icon,
		array(
			'size'  => null,
			'label' => uwp_shaderbit_icon_words( $icon ),
		)
	);
}

/**
 * The block "Icon" of WordPress stays silent for screen readers until somebody fills in a label.
 */
function uwp_shaderbit_name_icon( array $block ): array {
	if ( 'core/icon' === $block['blockName'] && empty( $block['attrs']['ariaLabel'] ) && is_string( $block['attrs']['icon'] ?? null ) ) {
		$block['attrs']['ariaLabel'] = uwp_shaderbit_icon_words( $block['attrs']['icon'] );
	}
	return $block;
}
add_filter( 'render_block_data', 'uwp_shaderbit_name_icon' );

/**
 * Easy SVG Pro is a paid plugin. It brings the icon picker.
 */
function uwp_shaderbit_has_icon_picker(): bool {
	$types = apply_filters( 'unleashwp_fields_types', array() ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals -- a filter of Easy Fields.
	return ! empty( $types['icon']['active'] );
}

function uwp_shaderbit_icon_help(): string {
	return uwp_shaderbit_has_icon_picker()
		? __( 'This icon picker is part of Easy SVG Pro, a paid plugin.', 'shaderbit-dev-blocks' )
		: __( 'Easy SVG Pro, a paid plugin, replaces this list with an icon picker.', 'shaderbit-dev-blocks' );
}

/**
 * Without Easy SVG Pro the same names stand in a list, and the stored value stays the same.
 *
 * @return array A field for a block. Its name has to be "icon" or "icon_1" and so on, see uwp_shaderbit_icon_notice().
 */
function uwp_shaderbit_icon_field(): array {
	$field = array(
		'label' => __( 'Icon', 'shaderbit-dev-blocks' ),
		'help'  => uwp_shaderbit_icon_help(),
	);
	if ( uwp_shaderbit_has_icon_picker() ) {
		return $field + array(
			'type'        => 'icon',
			'collections' => array_keys( uwp_shaderbit_icon_sets() ),
		);
	}
	$icons = array();
	foreach ( uwp_shaderbit_icon_sets() as $slug => $set ) {
		foreach ( $set['icons'] as $name => $label ) {
			$icons[ "$slug/$name" ] = $label;
		}
	}
	return $field + array(
		'type'       => 'select',
		'choices'    => $icons,
		'allow_null' => true,
	);
}

/**
 * For the sidebar of the editor. The address says where the click came from, nothing about the site or the person.
 */
function uwp_shaderbit_icon_notice(): array {
	$blocks = array_filter(
		WP_Block_Type_Registry::get_instance()->get_all_registered(),
		static fn( WP_Block_Type $type ): bool => str_starts_with( $type->name, 'uwp-shaderbit/' ) && preg_grep( '/^icon(_\d+)?$/', array_keys( $type->attributes ?? array() ) )
	);
	return array(
		'blocks' => array_keys( $blocks ),
		'text'   => uwp_shaderbit_icon_help(),
		'link'   => __( 'View Easy SVG Pro', 'shaderbit-dev-blocks' ),
		'url'    => 'https://www.unleash-wp.com/en/plugins/easy-svg-pro/?utm_source=uwp-shaderbit&utm_medium=theme&utm_campaign=icon-picker&utm_content=' . ( uwp_shaderbit_has_icon_picker() ? 'with-pro' : 'without-pro' ),
	);
}

/**
 * Easy SVG Pro is done at 11. The free Easy SVG keeps only the icons that pages use, so every icon is checked on its own.
 */
function uwp_shaderbit_register_icons(): void {
	foreach ( uwp_shaderbit_icon_sets() as $slug => $set ) {
		if ( ! WP_Icon_Collections_Registry::get_instance()->is_registered( $slug ) ) {
			wp_register_icon_collection( $slug, array( 'label' => $set['label'] ) );
		}
		foreach ( $set['icons'] as $name => $label ) {
			if ( WP_Icons_Registry::get_instance()->is_registered( "$slug/$name" ) ) {
				continue;
			}
			wp_register_icon(
				"$slug/$name",
				array(
					'label'     => $label,
					'file_path' => "{$set['folder']}/$name.svg",
				)
			);
		}
	}
}
add_action( 'init', 'uwp_shaderbit_register_icons', 20 );
