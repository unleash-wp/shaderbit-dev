<?php
/**
 * Title: Menu on small screens
 * Slug: uwp-shaderbit/hidden-navigation-overlay
 * Description: The menu as a page of its own, with status, switch and contact.
 * Categories: header
 * Viewport Width: 1440
 * Inserter: no
 *
 * @package shaderbit-dev
 */

?>
<!-- wp:group {"className":"uwp-shaderbit-overlay","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch","flexWrap":"nowrap"}} -->
<div class="wp-block-group uwp-shaderbit-overlay"><!-- wp:group {"layout":{"type":"flex","justifyContent":"space-between","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:pattern {"slug":"uwp-shaderbit/hidden-brand"} /-->

<!-- wp:navigation-overlay-close /--></div>
<!-- /wp:group -->

<?php
// phpcs:ignore WordPress.Security.EscapeOutput -- block markup, escaped there.
echo uwp_shaderbit_menu(
	'main-menu',
	array(
		'overlayMenu' => 'never',
		'className'   => 'uwp-shaderbit-overlay__menu',
		'layout'      => array(
			'type'           => 'flex',
			'orientation'    => 'vertical',
			'justifyContent' => 'stretch',
		),
	)
);
?>


<!-- wp:group {"layout":{"type":"flex","justifyContent":"space-between","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:uwp-shaderbit/status /-->

<!-- wp:uwp-shaderbit/color-mode /--></div>
<!-- /wp:group -->

<!-- wp:uwp-shaderbit/inquiry /--></div>
<!-- /wp:group -->
