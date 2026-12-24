<?php
/**
 * Title: Header with centered title
 * Slug: uwp-shaderbit/header-centered
 * Description: Site title in the middle, menu below, on the brand color.
 * Categories: header
 * Viewport Width: 1440
 * Block Types: core/template-part/header
 *
 * @package shaderbit-dev
 */

?>
<!-- wp:group {"className":"uwp-shaderbit-header is-style-section-brand","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|30"},"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
<div class="wp-block-group uwp-shaderbit-header is-style-section-brand" style="padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--30)"><!-- wp:site-title {"level":0,"fontSize":"x-large"} /-->

<?php
// phpcs:ignore WordPress.Security.EscapeOutput -- block markup, escaped there.
echo uwp_shaderbit_menu(
	'main-menu',
	array(
		'layout' => array(
			'type'           => 'flex',
			'justifyContent' => 'center',
		),
	)
);
?>
</div>
<!-- /wp:group -->
