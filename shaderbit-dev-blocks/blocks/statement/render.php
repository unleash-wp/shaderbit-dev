<?php
/**
 * Output of the block "Text with pictures".
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$layout = $attributes['layout'] ?? 'collage';
$title  = trim( $attributes['title'] ?? '' );
$text   = trim( $attributes['text'] ?? '' );
$link   = array_filter( (array) ( $attributes['link'] ?? array() ), 'is_scalar' );
$url    = esc_url( $link['url'] ?? '' );
$fields = 'side' === $layout ? array( 'main' => 'image' ) : array(
	'main'  => 'image',
	'tall'  => 'image_tall',
	'small' => 'image_small',
);
$images = array();
foreach ( $fields as $place => $field ) {
	$images[ $place ] = wp_get_attachment_image(
		(int) ( $attributes[ $field ] ?? 0 ),
		'2048x2048',
		false,
		array(
			'class' => 'uwp-media__image',
			'sizes' => 'main' === $place ? '(min-width: 64rem) 62vw, (min-width: 48rem) 90vw, 100vw' : '(min-width: 48rem) 25vw, 50vw',
		)
	);
}
$images = array_filter( $images );
if ( '' === $title . $text . $url && ! $images ) {
	return;
}

$css   = 'wp-block-uwp-shaderbit-statement';
$class = "uwp-section $css--$layout";
if ( 'side' === $layout ) {
	$class .= " $css--picture-" . ( $attributes['side'] ?? 'left' );
}
if ( ! $images ) {
	$class .= " $css--no-picture";
}
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => $class ) ); ?>>
	<div class="wp-block-uwp-shaderbit-statement__inner">
		<?php if ( '' !== $title ) : ?>
			<h2 class="uwp-title uwp-title--section wp-block-uwp-shaderbit-statement__title uwp-reveal"><?php echo nl2br( esc_html( $title ), false ); ?></h2>
		<?php endif; ?>
		<?php foreach ( $images as $place => $image ) : ?>
			<div class="wp-block-uwp-shaderbit-statement__picture uwp-media uwp-reveal wp-block-uwp-shaderbit-statement__picture--<?php echo esc_attr( $place ); ?>"><?php echo $image . ( function_exists( 'uwp_shaderbit_credit' ) ? uwp_shaderbit_credit( (int) $attributes[ $fields[ $place ] ] ) : '' ); ?></div>
		<?php endforeach; ?>
		<div class="wp-block-uwp-shaderbit-statement__text uwp-reveal">
			<?php if ( '' !== $text ) : ?>
				<div class="wp-block-uwp-shaderbit-statement__words uwp-text"><?php echo wpautop( esc_html( $text ) ); ?></div>
			<?php endif; ?>
			<?php echo function_exists( 'uwp_shaderbit_button' ) ? uwp_shaderbit_button( $link, 'outline', 'forward' ) : ''; ?>
		</div>
	</div>
</section>
