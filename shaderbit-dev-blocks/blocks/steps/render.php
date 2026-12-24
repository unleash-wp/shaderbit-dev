<?php
/**
 * Output of the block "Steps".
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$css   = 'wp-block-uwp-shaderbit-steps';
$title = trim( $attributes['title'] ?? '' );
$steps = '';
foreach ( range( 1, 6 ) as $number ) {
	$name = trim( $attributes[ "name_$number" ] ?? '' );
	if ( '' === $name ) {
		continue;
	}
	$slug = (string) ( $attributes[ "icon_$number" ] ?? '' );
	$text = trim( $attributes[ "text_$number" ] ?? '' );
	// Every line gets the length 1, so all of them draw at one pace.
	$icon = function_exists( 'uwp_shaderbit_icon' ) ? uwp_shaderbit_icon( $slug ) : wp_get_icon( $slug );
	$icon = new WP_HTML_Tag_Processor( $icon );
	while ( $icon->next_tag( 'path' ) ) {
		$icon->set_attribute( 'pathLength', '1' );
	}
	$icon   = $icon->get_updated_html();
	$steps .= '<li class="' . $css . '__step uwp-reveal" data-wp-interactive="uwp-shaderbit/steps" data-wp-on--pointerenter="actions.again">'
		. ( '' === $icon ? '' : sprintf( '<div class="%1$s__icon %1$s__icon--%2$s" data-wp-init="callbacks.wait">%3$s</div>', $css, sanitize_html_class( basename( $slug ) ), $icon ) )
		. sprintf( '<h3 class="uwp-title uwp-title--card">%s</h3>', esc_html( $name ) )
		. ( '' === $text ? '' : sprintf( '<p class="%s__text">%s</p>', $css, nl2br( esc_html( $text ), false ) ) )
		. '</li>';
}
if ( '' === $steps ) {
	return;
}
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'uwp-section' ) ); ?>>
	<div class="wp-block-uwp-shaderbit-steps__inner">
		<?php if ( '' !== $title ) : ?>
			<h2 class="uwp-title uwp-title--section uwp-reveal"><?php echo esc_html( $title ); ?></h2>
		<?php endif; ?>
		<ul class="wp-block-uwp-shaderbit-steps__list uwp-list" role="list"><?php echo $steps; ?></ul>
	</div>
</section>
