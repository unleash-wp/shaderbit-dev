<?php
/**
 * Title: Compact footer
 * Slug: uwp-shaderbit/footer-compact
 * Description: One line with contact, social links and copyright.
 * Categories: footer
 * Viewport Width: 1440
 * Block Types: core/template-part/footer
 *
 * @package shaderbit-dev
 */

?>
<!-- wp:group {"className":"is-style-section-light","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-section-light" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:group {"align":"wide","layout":{"type":"flex","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"uwp-shaderbit/detail","args":{"key":"copyright"}}}},"fontSize":"small"} -->
<p class="has-small-font-size"><?php echo esc_html_x( 'All rights reserved', 'Pattern text', 'shaderbit-dev' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:uwp-shaderbit/social /-->

<!-- wp:uwp-shaderbit/inquiry /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
