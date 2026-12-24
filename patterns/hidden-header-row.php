<?php
/**
 * Title: Row of the header
 * Slug: uwp-shaderbit/hidden-header-row
 * Description: Site title, menu, switch for dark colors, inquiry button.
 * Categories: header
 * Viewport Width: 1440
 * Inserter: no
 *
 * @package shaderbit-dev
 */

?>
<!-- wp:group {"align":"wide","className":"uwp-shaderbit-header__inner","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide uwp-shaderbit-header__inner"><!-- wp:pattern {"slug":"uwp-shaderbit/hidden-brand"} /-->

<?php
// phpcs:ignore WordPress.Security.EscapeOutput -- block markup, escaped there.
echo uwp_shaderbit_menu(
	'main-menu',
	array(
		'overlayMenu' => 'never',
		'className'   => 'uwp-shaderbit-header__row',
		'layout'      => array(
			'type'           => 'flex',
			'justifyContent' => 'center',
			'flexWrap'       => 'nowrap',
		),
	)
);
?>


<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"right"}} -->
<div class="wp-block-group"><!-- wp:uwp-shaderbit/color-mode {"className":"uwp-shaderbit-header__switch"} /-->

<!-- wp:uwp-shaderbit/inquiry {"className":"uwp-shaderbit-header__inquiry"} /-->

<?php
// phpcs:ignore WordPress.Security.EscapeOutput -- block markup, escaped there.
echo uwp_shaderbit_menu(
	'main-menu',
	array(
		'overlayMenu' => 'always',
		'overlay'     => 'navigation-overlay',
		'icon'        => 'menu',
		'className'   => 'uwp-shaderbit-header__button',
		'layout'      => array(
			'type'           => 'flex',
			'justifyContent' => 'right',
		),
	)
);
?>
</div>
<!-- /wp:group --></div>
<!-- /wp:group -->
