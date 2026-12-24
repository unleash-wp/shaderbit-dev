<?php
/**
 * Output of the block "Page opening".
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'uwp_shaderbit_focus_class' ) ) {
	return; // The data comes from the plugin Shaderbit Blocks.
}

$current = get_post( (int) ( $block->context['postId'] ?? 0 ) );
if ( ! $current ) {
	return;
}
$locked = post_password_required( $current );
if ( ! $locked && uwp_shaderbit_begins_with_hero( $current->post_content ) ) {
	return;
}
$excerpt = $locked ? '' : trim( wp_strip_all_tags( $current->post_excerpt ) );
$image   = $locked ? '' : get_the_post_thumbnail(
	$current,
	'2048x2048',
	uwp_shaderbit_first_image( (int) get_post_thumbnail_id( $current ) ) + array(
		'class' => 'uwp-media__image',
		'sizes' => '(min-width: 48rem) 100vw, 190vw',
	)
);
$class   = '' === $image ? 'wp-block-uwp-shaderbit-page-intro--no-picture' : 'wp-block-uwp-shaderbit-page-intro--picture';
$is_post = 'post' === $current->post_type;
?>
<header <?php echo get_block_wrapper_attributes( array( 'class' => $class . ( $is_post ? ' wp-block-uwp-shaderbit-page-intro--post' : '' ) ) ); ?>>
	<div class="wp-block-uwp-shaderbit-page-intro__inner">
		<?php echo do_blocks( '<!-- wp:breadcrumbs {"separator":"›"} /-->' ); ?>
		<?php if ( $is_post ) : ?>
			<time class="wp-block-uwp-shaderbit-page-intro__date uwp-text uwp-text--small uwp-text--strong" datetime="<?php echo esc_attr( (string) get_the_date( 'c', $current ) ); ?>"><?php echo esc_html( (string) get_the_date( '', $current ) ); ?></time>
		<?php endif; ?>
		<h1 class="uwp-title uwp-title--<?php echo $is_post ? 'section' : 'display'; ?>"><?php echo esc_html( get_the_title( $current ) ); ?></h1>
		<?php if ( '' !== $excerpt ) : ?>
			<p class="wp-block-uwp-shaderbit-page-intro__text uwp-text uwp-text--lead"><?php echo nl2br( esc_html( $excerpt ), false ); ?></p>
		<?php endif; ?>
	</div>
	<?php if ( '' !== $image ) : ?>
		<div class="wp-block-uwp-shaderbit-page-intro__media uwp-media uwp-media--drift uwp-media--grow<?php echo esc_attr( uwp_shaderbit_focus_class( $current->ID ) ); ?>"><?php echo $image . uwp_shaderbit_credit( (int) get_post_thumbnail_id( $current ) ); ?></div>
	<?php endif; ?>
</header>
