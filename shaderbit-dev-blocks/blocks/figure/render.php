<?php
/**
 * Output of the block "Figure".
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$value = trim( $attributes['value'] ?? '' );
if ( '' === $value ) {
	return;
}
$label  = trim( $attributes['label'] ?? '' );
$text   = trim( $attributes['text'] ?? '' );
$source = trim( $attributes['source'] ?? '' );
$url    = esc_url( $attributes['source_url'] ?? '' );
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'uwp-line' ) ); ?>>
	<p class="uwp-title uwp-title--section wp-block-uwp-shaderbit-figure__value"><?php echo esc_html( $value ); ?></p>
	<?php if ( '' !== $label ) : ?>
		<p class="wp-block-uwp-shaderbit-figure__label uwp-text uwp-text--large uwp-text--strong"><?php echo esc_html( $label ); ?></p>
	<?php endif; ?>
	<?php if ( '' !== $text ) : ?>
		<p class="uwp-text uwp-text--small uwp-text--quiet"><?php echo nl2br( esc_html( $text ), false ); ?></p>
	<?php endif; ?>
	<?php if ( '' !== $source ) : ?>
		<p class="uwp-text uwp-text--small uwp-text--quiet">
			<?php esc_html_e( 'Source:', 'shaderbit-dev-blocks' ); ?>
			<?php if ( '' === $url ) : ?>
				<?php echo esc_html( $source ); ?>
			<?php else : ?>
				<a href="<?php echo $url; ?>"><?php echo esc_html( $source ); ?></a>
			<?php endif; ?>
		</p>
	<?php endif; ?>
</div>
