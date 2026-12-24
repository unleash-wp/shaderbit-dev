<?php
/**
 * Output of the block "Service".
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$title    = trim( $attributes['title'] ?? '' );
$text     = trim( $attributes['text'] ?? '' );
$includes = array_filter( array_map( 'trim', explode( "\n", $attributes['includes'] ?? '' ) ), 'strlen' );
if ( '' === $title . $text && ! $includes ) {
	return;
}
$link    = $attributes['link'] ?? '';
$image   = wp_get_attachment_image(
	(int) ( $attributes['image'] ?? 0 ),
	'2048x2048',
	false,
	array(
		'class' => 'uwp-media__image',
		'alt'   => '',
		'sizes' => '(min-width: 80rem) 25vw, (min-width: 48rem) 46vw, calc(100vw - 3rem)',
	)
);
$heading = function_exists( 'uwp_shaderbit_linked' ) ? uwp_shaderbit_linked( $link, $title, 'uwp-tile__link' ) : esc_html( $title );
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'uwp-line uwp-tile fills' ) ); ?>>
	<div class="wp-block-uwp-shaderbit-service__inner uwp-reveal">
		<?php if ( '' !== $title ) : ?>
			<h3 class="uwp-title uwp-title--card"><?php echo $heading; ?></h3>
		<?php endif; ?>
		<?php if ( '' !== $text ) : ?>
			<p class="uwp-text uwp-text--large uwp-text--balance"><?php echo nl2br( esc_html( $text ), false ); ?></p>
		<?php endif; ?>
		<?php if ( $includes ) : ?>
			<ul class="uwp-list uwp-text uwp-text--medium uwp-text--quiet">
				<?php foreach ( $includes as $line ) : ?>
					<li><?php echo esc_html( $line ); ?></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
		<?php if ( '' !== $image ) : ?>
			<div class="wp-block-uwp-shaderbit-service__picture uwp-media uwp-media--wide"><?php echo $image . ( function_exists( 'uwp_shaderbit_credit' ) ? uwp_shaderbit_credit( (int) $attributes['image'], str_starts_with( $heading, '<a ' ) ) : '' ); ?></div>
		<?php endif; ?>
	</div>
</div>
