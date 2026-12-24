<?php
/**
 * Output of the block "Client quote".
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$quote = trim( $attributes['quote'] ?? '' );
if ( '' === $quote ) {
	return;
}
$name  = trim( $attributes['name'] ?? '' );
$job   = trim( $attributes['role'] ?? '' );
$image = wp_get_attachment_image(
	(int) ( $attributes['image'] ?? 0 ),
	'full',
	false,
	array(
		'class' => 'uwp-media__image',
		'alt'   => '',
		// Less than the screen, so phones take the smaller file. The tint hides the difference.
		'sizes' => '(min-width: 48rem) 100vw, 95vw',
	)
);
$media = 'uwp-media uwp-media--fill uwp-media--' . ( $attributes['focus'] ?? 'center' ) . ' uwp-veil uwp-veil--foot uwp-veil--' . ( $attributes['shade'] ?? 'medium' );
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'uwp-section' . ( '' === $image ? '' : ' wp-block-uwp-shaderbit-quote--picture uwp-ground uwp-ground--dark' ) ) ); ?>>
	<?php if ( '' !== $image ) : ?>
		<div class="<?php echo esc_attr( $media ); ?>"><?php echo $image; ?></div>
	<?php endif; ?>
	<figure class="wp-block-uwp-shaderbit-quote__inner uwp-reveal">
		<blockquote class="wp-block-uwp-shaderbit-quote__text">
			<p class="uwp-title uwp-title--section"><?php echo nl2br( esc_html( $quote ), false ); ?></p>
		</blockquote>
		<?php if ( '' !== $name . $job ) : ?>
			<figcaption class="wp-block-uwp-shaderbit-quote__by uwp-text uwp-text--small">
				<?php if ( '' !== $name ) : ?>
					<span class="uwp-text uwp-text--strong"><?php echo esc_html( $name ); ?></span>
				<?php endif; ?>
				<?php if ( '' !== $job ) : ?>
					<span><?php echo esc_html( $job ); ?></span>
				<?php endif; ?>
			</figcaption>
		<?php endif; ?>
	</figure>
	<?php echo '' !== $image && function_exists( 'uwp_shaderbit_credit' ) ? uwp_shaderbit_credit( (int) ( $attributes['image'] ?? 0 ) ) : ''; ?>
</div>
