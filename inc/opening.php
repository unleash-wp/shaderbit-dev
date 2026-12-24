<?php
/**
 * The top of a page or a post. The plugin Shaderbit Blocks has a block for it. Without the plugin the same parts come from
 * blocks of WordPress, so no page is ever without its title.
 *
 * @package shaderbit-dev
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function uwp_shaderbit_has_blocks(): bool {
	return WP_Block_Type_Registry::get_instance()->is_registered( 'uwp-shaderbit/page-intro' );
}

function uwp_shaderbit_opening( bool $has_date = false ): string {
	if ( uwp_shaderbit_has_blocks() ) {
		return '<!-- wp:uwp-shaderbit/page-intro {"align":"full"} /-->';
	}
	return '<!-- wp:group {"style":{"spacing":{"padding":{"top":"calc(5rem + var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dspacing\u002d\u002d50))","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:calc(5rem + var(--wp--preset--spacing--50));padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"2rem"}},"layout":{"type":"constrained","justifyContent":"left"}} -->
<div class="wp-block-group alignwide"><!-- wp:breadcrumbs {"separator":"›","align":"wide"} /-->

' . ( $has_date ? '<!-- wp:post-date /-->

' : '' ) . '<!-- wp:post-title {"level":1,"align":"wide"} /-->

<!-- wp:post-excerpt {"fontSize":"large"} /-->

<!-- wp:post-featured-image {"aspectRatio":"16/9","align":"wide"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->';
}

/**
 * The template of the start page leaves the title to the first block of the page. Without the plugin the plain page shows it.
 * With "latest posts" under Settings, Reading the journal is the start page.
 */
function uwp_shaderbit_front_page_templates( array $templates ): array {
	return uwp_shaderbit_has_blocks() && 'page' === get_option( 'show_on_front' ) ? $templates : array();
}
add_filter( 'frontpage_template_hierarchy', 'uwp_shaderbit_front_page_templates' );
