<?php
/**
 * Two effects that every block and pattern can use by a class: "uwp-reveal" fades in while the page scrolls, "fills" fills with the
 * accent color from the place where the mouse comes in. Each has its own folder in assets/.
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const UWP_SHADERBIT_EFFECTS = array(
	'uwp-reveal' => array(
		'folder'     => 'reveal',
		'directives' => array( 'data-wp-init---reveal' => 'uwp/reveal::callbacks.wait' ),
	),
	'fills'      => array(
		'folder'     => 'fill',
		'directives' => array(
			'data-wp-on--pointerenter---fill' => 'uwp-shaderbit/fill::actions.follow',
			'data-wp-on--pointerleave---fill' => 'uwp-shaderbit/fill::actions.follow',
		),
	),
);

function uwp_shaderbit_register_effects(): void {
	foreach ( array_column( UWP_SHADERBIT_EFFECTS, 'folder' ) as $name ) {
		$asset = uwp_shaderbit_asset( "assets/$name/style.css" );
		wp_register_style( "uwp-shaderbit-$name", $asset['src'], array(), $asset['ver'] );
		wp_style_add_data( "uwp-shaderbit-$name", 'path', $asset['path'] );
		wp_register_script_module( "uwp-shaderbit-$name", plugins_url( "assets/$name/view.js", __DIR__ ), array( '@wordpress/interactivity' ) );
	}
}
add_action( 'init', 'uwp_shaderbit_register_effects' );

/**
 * Connects the elements with the scripts. Only on the website, so nothing moves in the editor.
 */
function uwp_shaderbit_effects( string $html ): string {
	if ( wp_is_serving_rest_request() || is_admin() ) {
		return $html;
	}
	foreach ( UWP_SHADERBIT_EFFECTS as $css_class => $effect ) {
		if ( str_contains( $html, $css_class ) ) {
			$html = uwp_shaderbit_effect( $html, $css_class, $effect );
		}
	}
	return $html;
}
add_filter( 'render_block', 'uwp_shaderbit_effects' );

/**
 * The tiles of a post list follow each other. WordPress has no setting for a class on a single tile.
 */
function uwp_shaderbit_reveal_posts( string $html ): string {
	$tags = new WP_HTML_Tag_Processor( $html );
	while ( $tags->next_tag( array( 'class_name' => 'wp-block-post' ) ) ) {
		$tags->add_class( 'uwp-reveal' );
	}
	// WordPress marks the photo that decides how fast the page feels. Its whole tile is there at once, and the photo in the size it needs.
	$tags = new WP_HTML_Tag_Processor( $tags->get_updated_html() );
	if ( $tags->next_tag( array( 'class_name' => 'wp-block-post' ) ) && $tags->set_bookmark( 'tile' ) && $tags->next_tag( 'img' ) && 'high' === $tags->get_attribute( 'fetchpriority' ) ) {
		$tags->set_attribute( 'sizes', '(min-width: 48rem) 55vw, calc(100vw - 3rem)' );
		$tags->seek( 'tile' );
		do {
			$tags->remove_class( 'uwp-reveal' );
		} while ( $tags->next_tag() && ! $tags->has_class( 'wp-block-post' ) );
	}
	// The first tile of the style "First post large" is high, so its photo is wider than the tile.
	$tags = new WP_HTML_Tag_Processor( $tags->get_updated_html() );
	if ( $tags->next_tag( array( 'class_name' => 'is-style-lead' ) ) && $tags->next_tag( 'img' ) ) {
		$tags->set_attribute( 'sizes', '(min-width: 64rem) 61vw, (min-width: 48rem) 95vw, 160vw' );
	}
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/post-template', 'uwp_shaderbit_reveal_posts' );

/**
 * With "auto" the browser asks only for the width of the frame. A photo that is cut to a high frame needs more and gets blurred.
 * Sizes of ours begin with "min-width" and name what the photo needs, those of WordPress keep their "auto".
 */
function uwp_shaderbit_keep_sizes( string $image ): string {
	return str_replace( 'sizes="auto, (min-width', 'sizes="(min-width', $image );
}
add_filter( 'wp_content_img_tag', 'uwp_shaderbit_keep_sizes' );

function uwp_shaderbit_effect( string $html, string $css_class, array $effect ): string {
	$tags = new WP_HTML_Tag_Processor( $html );
	// Inside a block with a store of its own the name must not change, or the directives of that block find nothing.
	$has_store = $tags->next_tag() && ( null !== $tags->get_attribute( 'data-wp-interactive' ) || $tags->has_class( 'wp-block-accordion-item' ) );
	$tags      = new WP_HTML_Tag_Processor( $html );
	$found     = false;
	while ( $tags->next_tag( array( 'class_name' => $css_class ) ) ) {
		$found = true;
		// Done with the block itself. The block around it does not know the store inside.
		if ( null !== $tags->get_attribute( array_key_first( $effect['directives'] ) ) ) {
			continue;
		}
		if ( ! $has_store && null === $tags->get_attribute( 'data-wp-interactive' ) ) {
			$tags->set_attribute( 'data-wp-interactive', 'uwp-shaderbit' );
		}
		foreach ( $effect['directives'] as $directive => $value ) {
			$tags->set_attribute( $directive, $value );
		}
	}
	if ( $found ) {
		wp_enqueue_style( 'uwp-shaderbit-' . $effect['folder'] );
		wp_enqueue_script_module( 'uwp-shaderbit-' . $effect['folder'] );
	}
	return $tags->get_updated_html();
}
