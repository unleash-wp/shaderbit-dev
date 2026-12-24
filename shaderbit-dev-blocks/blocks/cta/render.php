<?php
/**
 * Output of the block "Call to action".
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$title = trim( $attributes['title'] ?? '' );
$text  = trim( $attributes['text'] ?? '' );
if ( '' === $title . $text ) {
	return;
}
$button = '';
if ( function_exists( 'uwp_shaderbit_button' ) ) {
	$action = $attributes['action'] ?? 'inquiry';
	$link   = 'link' === $action ? ( $attributes['link'] ?? array() ) : array();
	$button = uwp_shaderbit_button( 'inquiry' === $action ? uwp_shaderbit_inquiry( trim( $attributes['label'] ?? '' ) ) : $link, 'large' );
}
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'uwp-section' ) ); ?>>
	<div class="wp-block-uwp-shaderbit-cta__inner">
		<?php if ( '' !== $title ) : ?>
			<h2 class="uwp-title uwp-title--section uwp-reveal"><?php echo esc_html( $title ); ?></h2>
		<?php endif; ?>
		<div class="wp-block-uwp-shaderbit-cta__foot uwp-reveal">
			<?php if ( '' !== $text ) : ?>
				<p class="uwp-text uwp-text--lead"><?php echo nl2br( esc_html( $text ), false ); ?></p>
			<?php endif; ?>
			<?php echo $button; ?>
		</div>
	</div>
</section>
