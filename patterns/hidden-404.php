<?php
/**
 * Title: Page not found
 * Slug: uwp-shaderbit/hidden-404
 * Description: Content of the 404 page.
 * Categories: uwp-shaderbit-sections
 * Viewport Width: 1440
 * Inserter: no
 *
 * @package shaderbit-dev
 */

// The list of projects brings its own space. Without one the search would stand on the footer.
$uwp_shaderbit_space = post_type_exists( 'uwp_project' ) && wp_count_posts( 'uwp_project' )->publish ? '20' : '60';
?>
<!-- wp:group {"style":{"spacing":{"blockGap":"2rem","padding":{"top":"calc(5rem + var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dspacing\u002d\u002d50))","bottom":"var:preset|spacing|<?php echo esc_attr( $uwp_shaderbit_space ); ?>"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:calc(5rem + var(--wp--preset--spacing--50));padding-bottom:var(--wp--preset--spacing--<?php echo esc_attr( $uwp_shaderbit_space ); ?>)"><!-- wp:breadcrumbs {"separator":"›","align":"wide"} /-->

<!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:heading {"level":1,"className":"uwp-title uwp-title--display"} -->
<h1 class="wp-block-heading uwp-title uwp-title--display"><?php echo esc_html_x( 'This room is not in the plan', 'Pattern text', 'shaderbit-dev' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size"><?php echo esc_html_x( 'The page has moved or never existed. The line in the plan leads back to the door, and the search finds the rest.', 'Pattern text', 'shaderbit-dev' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html_x( 'Back to the start page', 'Pattern text', 'shaderbit-dev' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:pattern {"slug":"uwp-shaderbit/hidden-search"} /--></div>
<!-- /wp:column -->
<?php if ( WP_Block_Type_Registry::get_instance()->is_registered( 'uwp-shaderbit/plan' ) ) : ?>

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:uwp-shaderbit/plan {"rooms":true} /--></div>
<!-- /wp:column -->
<?php endif; ?></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:uwp-shaderbit/project-list {"layout":"rows","count":3,"align":"full"} /-->
