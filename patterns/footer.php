<?php
/**
 * Title: Footer
 * Slug: uwp-shaderbit/footer
 * Description: Headline with buttons and a drawing, name and social links, two menus, contact, copyright, legal links and credit.
 * Categories: footer
 * Viewport Width: 1440
 * Block Types: core/template-part/footer
 *
 * @package shaderbit-dev
 */

?>
<!-- wp:group {"className":"uwp-shaderbit-footer is-style-section-brand","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group uwp-shaderbit-footer is-style-section-brand">
<?php
// phpcs:ignore WordPress.Security.EscapeOutput -- block markup, escaped there.
echo get_comment_delimited_block_content(
	'uwp-shaderbit/drawing',
	array(
		'align'       => 'wide',
		'title'       => _x( "Every house\nstarts with a line", 'Pattern text', 'shaderbit-dev' ),
		'phone_label' => _x( 'Call the office', 'Pattern text', 'shaderbit-dev' ),
	),
	''
);
?>


<!-- wp:group {"align":"full","className":"uwp-shaderbit-footer__cells","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull uwp-shaderbit-footer__cells"><!-- wp:group {"className":"uwp-shaderbit-footer__cell","layout":{"type":"default"}} -->
<div class="wp-block-group uwp-shaderbit-footer__cell"><!-- wp:pattern {"slug":"uwp-shaderbit/hidden-brand"} /-->

<!-- wp:site-tagline {"fontSize":"small"} /-->

<!-- wp:uwp-shaderbit/social /--></div>
<!-- /wp:group -->

<?php
echo uwp_shaderbit_footer_menu( 'footer-office', _x( 'Office', 'Pattern text', 'shaderbit-dev' ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- block markup, escaped there.
echo uwp_shaderbit_footer_menu( 'footer-services', _x( 'Services', 'Pattern text', 'shaderbit-dev' ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- block markup, escaped there.
?>

<?php // Without any detail the heading would stand alone. ?>
<?php if ( function_exists( 'uwp_shaderbit_detail' ) && '' !== implode( '', array_map( 'uwp_shaderbit_detail', array( 'address', 'phone', 'email' ) ) ) ) : ?>
<!-- wp:group {"className":"uwp-shaderbit-footer__cell","layout":{"type":"default"}} -->
<div class="wp-block-group uwp-shaderbit-footer__cell"><!-- wp:heading {"className":"uwp-title uwp-title--small"} -->
<h2 class="wp-block-heading uwp-title uwp-title--small"><?php echo esc_html_x( 'Contact', 'Pattern text', 'shaderbit-dev' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:uwp-shaderbit/contact {"parts":["address","phone","email","hours"],"size":"lines"} /--></div>
<!-- /wp:group -->
<?php endif; ?></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","className":"uwp-shaderbit-footer__end","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide uwp-shaderbit-footer__end"><!-- wp:group {"className":"uwp-shaderbit-footer__rights","layout":{"type":"default"}} -->
<div class="wp-block-group uwp-shaderbit-footer__rights"><!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"uwp-shaderbit/detail","args":{"key":"copyright"}}}},"fontSize":"small"} -->
<p class="has-small-font-size"><?php echo esc_html_x( 'All rights reserved', 'Pattern text', 'shaderbit-dev' ); ?></p>
<!-- /wp:paragraph -->

<?php echo uwp_shaderbit_legal_menu(); // phpcs:ignore WordPress.Security.EscapeOutput -- block markup, escaped there. ?></div>
<!-- /wp:group -->

<!-- wp:uwp-shaderbit/credit /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
