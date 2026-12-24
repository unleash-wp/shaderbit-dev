<?php
/**
 * Styles, font and small settings of the theme.
 *
 * @package shaderbit-dev
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function uwp_shaderbit_setup(): void {
	load_theme_textdomain( 'shaderbit-dev', get_template_directory() . '/languages' );
	add_editor_style( 'assets/css/base.css' );
}
add_action( 'after_setup_theme', 'uwp_shaderbit_setup' );

function uwp_shaderbit_enqueue_base(): void {
	$asset = uwp_shaderbit_theme_asset( 'assets/css/base.css' );
	wp_enqueue_style( 'uwp-shaderbit-base', $asset['src'], array(), $asset['ver'] );
}
add_action( 'wp_enqueue_scripts', 'uwp_shaderbit_enqueue_base' );

/**
 * Styles for core blocks, loaded only on pages that show the block.
 */
function uwp_shaderbit_core_block_styles(): void {
	foreach ( glob( get_template_directory() . '/assets/css/core/*.min.css' ) as $file ) {
		$name = basename( $file, '.min.css' );
		wp_enqueue_block_style(
			"core/$name",
			array( 'handle' => "uwp-shaderbit-core-$name" ) + uwp_shaderbit_theme_asset( "assets/css/core/$name.css" )
		);
	}
}
add_action( 'init', 'uwp_shaderbit_core_block_styles' );

function uwp_shaderbit_post_styles(): void {
	register_block_style(
		'core/post-template',
		array(
			'name'  => 'lead',
			'label' => __( 'First post large', 'shaderbit-dev' ),
		)
	);
	register_block_style(
		'core/media-text',
		array(
			'name'  => 'credit',
			'label' => __( 'Small picture', 'shaderbit-dev' ),
		)
	);
}
add_action( 'init', 'uwp_shaderbit_post_styles' );

/**
 * Leaves out of the list "More from the journal" what the page shows already.
 */
function uwp_shaderbit_skip_shown_posts( array $query ): array {
	if ( is_singular( 'post' ) || is_archive() || is_search() ) {
		$query['post__not_in'] = array_merge( $query['post__not_in'] ?? array(), wp_list_pluck( $GLOBALS['wp_query']->posts, 'ID' ) );
	}
	return $query;
}
add_filter( 'query_loop_block_query_vars', 'uwp_shaderbit_skip_shown_posts' );

/**
 * An archive with a full row of posts needs no others below. Without any other post the heading would stand alone.
 *
 * @param string|null $html
 */
function uwp_shaderbit_more_posts( $html, array $block ) {
	$css_class = $block['attrs']['className'] ?? '';
	if ( ! is_string( $css_class ) || ! str_contains( $css_class, 'uwp-shaderbit-more' ) ) {
		return $html;
	}
	$shown = is_page() ? 0 : $GLOBALS['wp_query']->post_count;
	$total = (int) wp_count_posts()->publish;
	return ( ! is_singular() && $shown > 2 ) || $total <= $shown ? '' : $html;
}
add_filter( 'pre_render_block', 'uwp_shaderbit_more_posts', 10, 2 );

function uwp_shaderbit_title_separator(): string {
	return '|';
}
add_filter( 'document_title_separator', 'uwp_shaderbit_title_separator' );

/**
 * Both font families come from one file. Loading it early keeps the large headings from jumping.
 */
function uwp_shaderbit_preload_font( array $resources ): array {
	$resources[] = array(
		'href'        => get_theme_file_uri( 'assets/fonts/instrument-sans.woff2' ),
		'as'          => 'font',
		'type'        => 'font/woff2',
		'crossorigin' => 'anonymous',
	);
	return $resources;
}
add_filter( 'wp_preload_resources', 'uwp_shaderbit_preload_font' );

function uwp_shaderbit_header_script(): void {
	$asset = uwp_shaderbit_theme_asset( 'assets/js/header.js' );
	wp_enqueue_script_module( 'uwp-shaderbit-header', $asset['src'], array(), $asset['ver'] );
}
add_action( 'wp_enqueue_scripts', 'uwp_shaderbit_header_script' );

/**
 * Only the first photo of a page loads at once. Without this three of them would compete with it for the line of a phone.
 */
function uwp_shaderbit_first_photo_only(): int {
	return 1;
}
add_filter( 'wp_omit_loading_attr_threshold', 'uwp_shaderbit_first_photo_only' );

/**
 * The neighbors of a large picture load ahead. Only a page with such pictures gets the script.
 */
function uwp_shaderbit_lightbox_script( string $html ): string {
	if ( str_contains( $html, 'wp-lightbox-container' ) ) {
		$asset = uwp_shaderbit_theme_asset( 'assets/js/lightbox.js' );
		wp_enqueue_script_module( 'uwp/lightbox', $asset['src'], array( '@wordpress/interactivity' ), $asset['ver'] );
	}
	return $html;
}
add_filter( 'render_block_core/image', 'uwp_shaderbit_lightbox_script', 20 ); // WordPress adds its button at 15.

/**
 * WordPress leaves out the list an archive belongs to: the journal above a topic, the projects above a service.
 */
function uwp_shaderbit_breadcrumbs( array $items ): array {
	if ( is_tax( 'uwp_service' ) ) {
		$name = get_post_type_object( 'uwp_project' )->labels->name;
		$url  = get_post_type_archive_link( 'uwp_project' );
	} elseif ( ( is_category() || is_tag() || is_date() || is_author() ) && get_option( 'page_for_posts' ) ) {
		$name = get_the_title( get_option( 'page_for_posts' ) );
		$url  = get_permalink( get_option( 'page_for_posts' ) );
	} else {
		return $items;
	}
	array_splice(
		$items,
		1,
		0,
		array(
			array(
				'label' => $name,
				'url'   => $url,
			),
		)
	);
	return $items;
}
add_filter( 'block_core_breadcrumbs_items', 'uwp_shaderbit_breadcrumbs' );

/**
 * The next page loads while the mouse is still on its link. Null keeps this off, and what a plugin has set stays.
 *
 * @param array<string,string>|null $config
 */
function uwp_shaderbit_speculation_rules( $config ) {
	$is_default = is_array( $config ) && 'auto' === ( $config['mode'] ?? 'auto' ) && 'auto' === ( $config['eagerness'] ?? 'auto' );
	return $is_default ? array(
		'mode'      => 'prefetch',
		'eagerness' => 'moderate',
	) : $config;
}
add_filter( 'wp_speculation_rules_configuration', 'uwp_shaderbit_speculation_rules' );
