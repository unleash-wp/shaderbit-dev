<?php
/**
 * Title: More from the journal
 * Slug: uwp-shaderbit/hidden-more-posts
 * Description: Three posts below a post.
 * Categories: uwp-shaderbit-sections
 * Viewport Width: 1440
 * Inserter: no
 *
 * @package shaderbit-dev
 */

?>
<!-- wp:group {"className":"uwp-section is-style-section-light uwp-shaderbit-more","layout":{"type":"constrained"}} -->
<div class="wp-block-group uwp-section is-style-section-light uwp-shaderbit-more"><!-- wp:heading {"align":"wide","className":"uwp-title uwp-title--section uwp-reveal"} -->
<h2 class="wp-block-heading alignwide uwp-title uwp-title--section uwp-reveal"><?php echo esc_html_x( 'More from the journal', 'Pattern text', 'shaderbit-dev' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:query {"query":{"perPage":3,"postType":"post","order":"desc","orderBy":"date","inherit":false},"align":"wide"} -->
<div class="wp-block-query alignwide"><!-- wp:post-template {"className":"is-style-lead","layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"12rem"}} -->
<!-- wp:post-featured-image /-->

<!-- wp:post-date /-->

<!-- wp:post-title {"isLink":true,"level":3,"className":"uwp-title uwp-title--card uwp-reveal"} /-->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
