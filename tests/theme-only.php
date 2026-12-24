<?php
/**
 * Run inside WordPress without the plugins: wp --url=<site> --skip-plugins eval-file tests/theme-only.php
 * The theme alone shows the title, the summary and the picture of every page and post.
 *
 * @package shaderbit-dev
 */

// phpcs:disable WordPress.WP.DiscouragedFunctions, WordPress.Security.EscapeOutput, WordPress.WP.GlobalVariablesOverride, WordPress.NamingConventions.PrefixAllGlobals

$failed = 0;
$photo  = get_post_thumbnail_id( get_posts( array( 'meta_key' => '_thumbnail_id' ) )[0] ); // phpcs:ignore WordPress.DB.SlowDBQuery -- a test.
foreach ( array( 'page', 'post' ) as $kind ) {
	$id = wp_insert_post(
		array(
			'post_type'    => $kind,
			'post_status'  => 'publish',
			'post_title'   => 'Theme alone',
			'post_excerpt' => 'One sentence about it',
			'post_content' => '<!-- wp:paragraph --><p>The words</p><!-- /wp:paragraph -->',
			'post_date'    => '2020-01-02 10:00:00',
		)
	);
	set_post_thumbnail( $id, $photo );
	query_posts(
		array(
			'p'         => $id,
			'post_type' => $kind,
		)
	);
	the_post();
	$template = get_block_template( get_stylesheet() . '//' . ( 'post' === $kind ? 'single' : 'page' ) );
	$html     = do_blocks( $template->content );
	foreach ( array( '/<h1[^>]*>Theme alone</', '/One sentence about it/', '/<img [^>]*aspect-ratio:16/', '/The words/', 'post' === $kind ? '/<time datetime="2020/' : '/<h1/' ) as $part ) {
		if ( 1 !== preg_match_all( $part, $html ) ) {
			++$failed;
			echo "FAIL a $kind without the plugin has once $part\n";
		}
	}
	wp_delete_post( $id, true );
}
$templates = get_query_template( 'frontpage', array( 'front-page.php' ) );
if ( str_contains( $GLOBALS['_wp_current_template_id'] ?? '', 'front-page' ) ) {
	++$failed;
	echo "FAIL the start page has no title without the plugin\n";
}
echo $failed ? "$failed checks failed" : 'Theme alone ok', "\n";
exit( $failed ? 1 : 0 );
