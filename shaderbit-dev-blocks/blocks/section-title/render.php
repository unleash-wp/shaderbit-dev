<?php
/**
 * Output of the block "Section heading".
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$title = trim( $attributes['title'] ?? '' );
if ( '' === $title ) {
	return;
}
$text = trim( $attributes['text'] ?? '' );
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'uwp-section uwp-section--head' ) ); ?>>
	<div class="wp-block-uwp-shaderbit-section-title__inner uwp-reveal">
		<h2 class="uwp-title uwp-title--section"><?php echo esc_html( $title ); ?></h2>
		<?php if ( '' !== $text ) : ?>
			<p class="uwp-text uwp-text--lead"><?php echo nl2br( esc_html( $text ), false ); ?></p>
		<?php endif; ?>
	</div>
</div>
