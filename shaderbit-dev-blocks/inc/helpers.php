<?php
/**
 * Helpers for the patterns and for the blocks that show data of the theme.
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * @param int    $id    Attachment ID.
 * @param string $sizes Value of the sizes attribute.
 * @param array  $attr  Further attributes of the img element.
 */
function uwp_shaderbit_image( int $id, string $sizes, array $attr = array() ): string {
	return $id ? wp_get_attachment_image( $id, '2048x2048', false, $attr + array( 'sizes' => $sizes ) ) : '';
}

/**
 * Attributes for the main picture of a page, which should load first. WordPress does not count it, so it would load the next one at once too.
 */
function uwp_shaderbit_first_image( int $id ): array {
	if ( ! $id ) {
		return array();
	}
	wp_increase_content_media_count();
	return array(
		'loading'       => 'eager',
		'fetchpriority' => 'high',
	);
}

/**
 * An element with escaped text and line breaks, '' when the text is empty.
 */
function uwp_shaderbit_tag( string $tag, string $css_class, string $text ): string {
	return '' === $text ? '' : sprintf( '<%1$s class="%2$s">%3$s</%1$s>', tag_escape( $tag ), esc_attr( $css_class ), nl2br( esc_html( $text ), false ) );
}

/**
 * The value of a link field as markup, '' when it has no usable address.
 *
 * @param mixed $link An address, or the array of a field "with_title". What is stored can have any other shape too.
 */
function uwp_shaderbit_link( mixed $link, string $css_class ): string {
	$link = array_filter( is_array( $link ) ? $link : array( 'url' => $link ), 'is_scalar' );
	return uwp_shaderbit_anchor( $link['url'] ?? '', $link['title'] ?? '', $css_class, ! empty( $link['opensInNewTab'] ) );
}

/**
 * A text inside the link of a field, as in a tile that is clickable as a whole. Without a usable address the text alone.
 */
function uwp_shaderbit_linked( mixed $link, string $text, string $css_class ): string {
	$html = uwp_shaderbit_link( array( 'title' => $text ) + ( is_array( $link ) ? $link : array( 'url' => $link ) ), $css_class );
	return '' === $html ? esc_html( $text ) : $html;
}

/**
 * Every character as an entity. antispambot() picks some at random, so a number can stay readable and no page is ever twice the same.
 */
function uwp_shaderbit_hide( string $text ): string {
	return (string) preg_replace_callback( '/[!-~]/', static fn( array $found ): string => '&#' . ord( $found[0] ) . ';', $text );
}

/**
 * Email addresses and phone numbers as entities. People and screen readers get them as they are, programs that collect them do not.
 */
function uwp_shaderbit_protect_url( string $url ): string {
	return preg_match( '/^(mailto|tel|fax|sms):(.+)$/is', $url, $parts ) ? $parts[1] . ':' . uwp_shaderbit_hide( $parts[2] ) : $url;
}

function uwp_shaderbit_anchor( string $url, string $text, string $css_class, bool $new_tab = false ): string {
	$is_contact = (bool) preg_match( '/^(mailto|tel|fax|sms):/i', $url );
	$url        = esc_url( uwp_shaderbit_protect_url( $url ) );
	if ( '' === $url ) {
		return '';
	}
	return sprintf(
		'<a class="%1$s" href="%2$s"%3$s>%4$s%5$s</a>',
		esc_attr( $css_class ),
		$url,
		$new_tab ? ' target="_blank" rel="noopener"' : '',
		esc_html( '' === trim( $text ) ? __( 'Read more', 'shaderbit-dev-blocks' ) : ( $is_contact && preg_match( '/@|\d/', $text ) ? uwp_shaderbit_hide( trim( $text ) ) : trim( $text ) ) ),
		$new_tab ? '<span class="screen-reader-text"> ' . esc_html__( '(opens in a new tab)', 'shaderbit-dev-blocks' ) . '</span>' : ''
	);
}

/**
 * Whether a page shows its own title in a hero, at any depth and also as a pattern that is not resolved yet.
 */
function uwp_shaderbit_begins_with_hero( string $content ): bool {
	$blocks = resolve_pattern_blocks( parse_blocks( $content ) );
	while ( $blocks ) {
		$block = array_shift( $blocks );
		$title = $block['attrs']['title'] ?? '';
		if ( 'uwp-shaderbit/hero' === $block['blockName'] && is_string( $title ) && '' !== trim( $title ) ) {
			return true;
		}
		array_push( $blocks, ...$block['innerBlocks'] );
	}
	return false;
}

/**
 * Block markup for the patterns. Empty values are left out.
 */
function uwp_shaderbit_block( string $name, array $attributes = array() ): string {
	$attributes = array_filter( $attributes, static fn( $value ) => '' !== $value && 0 !== $value && null !== $value );
	return get_comment_delimited_block_content( 'uwp-shaderbit/' . $name, $attributes, '' ) . "\n";
}

/**
 * A heading above a gallery whose pictures open large, both blocks of WordPress. For the pattern "Gallery" and the demo.
 *
 * @param int[] $images Ids of attachments. Without them the editor asks for pictures.
 */
function uwp_shaderbit_gallery( string $title, array $images = array() ): string {
	$figures = '';
	foreach ( $images as $id ) {
		$figures .= sprintf(
			'<!-- wp:image {"lightbox":{"enabled":true},"id":%1$d,"sizeSlug":"full","linkDestination":"none","className":"uwp-reveal"} -->
<figure class="wp-block-image size-full uwp-reveal"><img src="%2$s" alt="%3$s" class="wp-image-%1$d"/></figure>
<!-- /wp:image -->

',
			$id,
			esc_url( (string) wp_get_attachment_image_url( $id, 'full' ) ),
			esc_attr( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) )
		);
	}
	return sprintf(
		'<!-- wp:group {"tagName":"section","align":"full","className":"uwp-section","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull uwp-section"><!-- wp:heading {"align":"wide","className":"uwp-title uwp-title\u002d\u002dsection uwp-reveal"} -->
<h2 class="wp-block-heading alignwide uwp-title uwp-title--section uwp-reveal">%1$s</h2>
<!-- /wp:heading -->

<!-- wp:gallery {"linkTo":"lightbox","sizeSlug":"full","align":"wide"} -->
<figure class="wp-block-gallery alignwide has-nested-images columns-default is-cropped">%2$s</figure>
<!-- /wp:gallery --></section>
<!-- /wp:group -->
',
		esc_html( $title ),
		$figures
	);
}
