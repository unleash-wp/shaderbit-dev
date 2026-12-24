<?php
/**
 * Menus. Every menu of this theme is a normal menu of WordPress, this file only finds it by its name in the address.
 *
 * @package shaderbit-dev
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * A menu block for a pattern. Without a menu of this slug the block has no choice yet, and WordPress decides.
 */
function uwp_shaderbit_menu( string $slug, array $attributes ): string {
	return get_comment_delimited_block_content( 'core/navigation', uwp_shaderbit_menu_ref( $slug ) + $attributes, '' );
}

function uwp_shaderbit_menu_ref( string $slug ): array {
	$menu = get_page_by_path( $slug, OBJECT, 'wp_navigation' );
	return $menu && 'publish' === $menu->post_status ? array( 'ref' => $menu->ID ) : array();
}

/**
 * A column of the footer: a heading and its menu. Without that menu nothing, because WordPress would repeat the main menu.
 */
function uwp_shaderbit_footer_menu( string $slug, string $title ): string {
	if ( ! uwp_shaderbit_menu_ref( $slug ) ) {
		return '';
	}
	$menu = uwp_shaderbit_menu(
		$slug,
		array(
			'overlayMenu' => 'never',
			'ariaLabel'   => $title,
			'fontSize'    => 'small',
			'layout'      => array(
				'type'        => 'flex',
				'orientation' => 'vertical',
			),
		)
	);
	return '<!-- wp:group {"className":"uwp-shaderbit-footer__cell","layout":{"type":"default"}} -->' .
		'<div class="wp-block-group uwp-shaderbit-footer__cell"><!-- wp:heading {"className":"uwp-title uwp-title--small"} -->' .
		'<h2 class="wp-block-heading uwp-title uwp-title--small">' . esc_html( $title ) . '</h2><!-- /wp:heading -->' .
		$menu . '</div><!-- /wp:group -->';
}

/**
 * The menu "legal". Without one the privacy page of WordPress is linked, if there is one.
 */
function uwp_shaderbit_legal_menu(): string {
	$attributes = array(
		'overlayMenu' => 'never',
		'className'   => 'uwp-shaderbit-footer__legal',
		'ariaLabel'   => __( 'Legal', 'shaderbit-dev' ),
		'fontSize'    => 'small',
	);
	if ( uwp_shaderbit_menu_ref( 'legal' ) ) {
		return uwp_shaderbit_menu( 'legal', $attributes );
	}
	$url = get_privacy_policy_url();
	if ( '' === $url ) {
		return '';
	}
	$link = array(
		'label' => get_the_title( (int) get_option( 'wp_page_for_privacy_policy' ) ),
		'url'   => $url,
	);
	return get_comment_delimited_block_content( 'core/navigation', $attributes, get_comment_delimited_block_content( 'core/navigation-link', $link, '' ) );
}

/**
 * A menu block without a chosen menu shows the newest one. A second menu, such as "Legal", would take over the header.
 */
function uwp_shaderbit_first_menu( WP_Query $query ): void {
	if ( 'wp_navigation' === $query->get( 'post_type' ) && 1 === (int) $query->get( 'posts_per_page' ) && 'date' === $query->get( 'orderby' ) ) {
		$query->set( 'order', 'ASC' );
	}
}
add_action( 'pre_get_posts', 'uwp_shaderbit_first_menu' );

/**
 * A single project belongs to "Projects" and an article to "Journal". WordPress marks only the page itself, so the menu
 * link of the section gets a class, and "true" for screen readers. "page" stays with the page itself.
 */
function uwp_shaderbit_current_section( string $html, array $block ): string {
	$link    = $block['attrs'] ?? array();
	$archive = is_singular( 'uwp_project' ) || is_tax( 'uwp_service' ) ? get_post_type_archive_link( 'uwp_project' ) : '';
	$journal = is_singular( 'post' ) || is_category() || is_tag() ? (int) get_option( 'page_for_posts' ) : 0;
	$is_link = ( $archive && ( $link['url'] ?? '' ) === $archive ) || ( $journal && (int) ( $link['id'] ?? 0 ) === $journal );
	if ( ! $is_link && ! str_contains( $html, 'is-current-section' ) ) {
		return $html;
	}
	$tags = new WP_HTML_Tag_Processor( $html );
	$tags->next_tag( 'li' );
	$tags->add_class( 'is-current-section' );
	if ( $is_link && $tags->next_tag( 'a' ) && null === $tags->get_attribute( 'aria-current' ) ) {
		$tags->set_attribute( 'aria-current', 'true' );
	}
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/navigation-link', 'uwp_shaderbit_current_section', 10, 2 );
add_filter( 'render_block_core/navigation-submenu', 'uwp_shaderbit_current_section', 10, 2 );

/**
 * The word a second time as an attribute. The style sheet keeps room for it in bold, so the current page moves nothing.
 */
function uwp_shaderbit_menu_label( string $html, array $block ): string {
	$label = $block['attrs']['label'] ?? '';
	$tags  = new WP_HTML_Tag_Processor( $html );
	if ( is_string( $label ) && $tags->next_tag( array( 'class_name' => 'wp-block-navigation-item__label' ) ) ) {
		$tags->set_attribute( 'data-label', html_entity_decode( wp_strip_all_tags( $label ), ENT_QUOTES ) );
	}
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/navigation-link', 'uwp_shaderbit_menu_label', 10, 2 );
add_filter( 'render_block_core/navigation-submenu', 'uwp_shaderbit_menu_label', 10, 2 );

/**
 * Says that a link opens a new tab. WordPress sets only the target.
 */
function uwp_shaderbit_new_tab_hint( string $html ): string {
	if ( ! str_contains( $html, 'target="_blank"' ) ) {
		return $html;
	}
	$hint = '<span class="screen-reader-text"> ' . esc_html__( '(opens in a new tab)', 'shaderbit-dev' ) . '</span>';
	return (string) preg_replace_callback(
		'#<a\b[^>]*target="_blank".*?(?=</a>)#s',
		static fn( array $found ): string => $found[0] . $hint,
		$html
	);
}
add_filter( 'render_block_core/navigation-link', 'uwp_shaderbit_new_tab_hint' );
add_filter( 'render_block_core/paragraph', 'uwp_shaderbit_new_tab_hint' );
