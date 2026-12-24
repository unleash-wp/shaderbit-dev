<?php
/**
 * Output of the block "Headline with drawing".
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'uwp_shaderbit_button' ) ) {
	return; // The data comes from the plugin Shaderbit Blocks.
}

$css     = 'wp-block-uwp-shaderbit-drawing';
$lines   = array_filter( array_map( 'trim', explode( "\n", $attributes['title'] ?? '' ) ), 'strlen' );
$target  = array_filter( array( 'url' => $attributes['link'] ?? '' ) ) + uwp_shaderbit_inquiry( trim( $attributes['label'] ?? '' ) );
$phone   = trim( $attributes['phone_label'] ?? '' );
$buttons = uwp_shaderbit_button( $target, 'accent', 'forward' );
if ( '' !== $phone ) {
	$call     = array(
		'url'   => uwp_shaderbit_phone_url( uwp_shaderbit_detail( 'phone' ) ),
		'title' => $phone,
	);
	$buttons .= uwp_shaderbit_button( $call, 'outline' );
}
?>
<div 
<?php
echo get_block_wrapper_attributes(
	array(
		'data-wp-interactive' => 'uwp-shaderbit/drawing',
		'data-wp-init'        => 'callbacks.watch',
	)
);
?>
>
	<div class="<?php echo esc_attr( $css ); ?>__stage">
		<div class="<?php echo esc_attr( $css ); ?>__words">
			<?php if ( $lines ) : ?>
				<h2 class="uwp-title uwp-title--display">
					<?php foreach ( $lines as $line ) : ?>
						<span class="<?php echo esc_attr( $css ); ?>__row"><span class="<?php echo esc_attr( $css ); ?>__line"><?php echo esc_html( $line ); ?></span> </span>
					<?php endforeach; ?>
				</h2>
			<?php endif; ?>
			<?php if ( '' !== $buttons ) : ?>
				<div class="<?php echo esc_attr( $css ); ?>__buttons"><?php echo $buttons; ?></div>
			<?php endif; ?>
		</div>
		<?php echo file_get_contents( __DIR__ . '/drawing.svg' ); // phpcs:ignore WordPress.WP.AlternativeFunctions -- a file of this plugin. ?>
	</div>
</div>
