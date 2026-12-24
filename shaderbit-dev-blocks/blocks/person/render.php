<?php
/**
 * Output of the block "Team member".
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$name = trim( $attributes['name'] ?? '' );
if ( '' === $name ) {
	return;
}
$job     = trim( $attributes['role'] ?? '' );
$text    = trim( $attributes['text'] ?? '' );
$email   = sanitize_email( $attributes['email'] ?? '' );
$link    = $attributes['link'] ?? '';
$photo   = wp_get_attachment_image(
	(int) ( $attributes['photo'] ?? 0 ),
	'2048x2048',
	false,
	array(
		'class' => 'uwp-media__image',
		'sizes' => '(min-width: 64rem) 26rem, (min-width: 48rem) 40vw, 75vw',
	)
);
$heading = function_exists( 'uwp_shaderbit_linked' ) ? uwp_shaderbit_linked( $link, $name, 'uwp-tile__link' ) : esc_html( $name );
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'uwp-tile' ) ); ?>>
	<div class="wp-block-uwp-shaderbit-person__inner uwp-line">
		<?php if ( '' !== $photo ) : ?>
			<div class="wp-block-uwp-shaderbit-person__photo uwp-media uwp-veil uwp-veil--link"><?php echo $photo . ( function_exists( 'uwp_shaderbit_credit' ) ? uwp_shaderbit_credit( (int) $attributes['photo'], str_starts_with( $heading, '<a ' ) ) : '' ); ?></div>
		<?php endif; ?>
		<h3 class="uwp-title uwp-title--small wp-block-uwp-shaderbit-person__name uwp-reveal"><?php echo $heading; ?></h3>
		<?php if ( '' !== $job ) : ?>
			<p class="uwp-text uwp-text--strong uwp-reveal"><?php echo esc_html( $job ); ?></p>
		<?php endif; ?>
		<div class="wp-block-uwp-shaderbit-person__body uwp-reveal">
			<?php if ( '' !== $text ) : ?>
				<p class="wp-block-uwp-shaderbit-person__text uwp-text uwp-text--quiet"><?php echo nl2br( esc_html( $text ), false ); ?></p>
			<?php endif; ?>
			<?php if ( '' !== $email ) : ?>
				<?php echo function_exists( 'uwp_shaderbit_anchor' ) ? uwp_shaderbit_anchor( "mailto:$email", $email, 'wp-block-uwp-shaderbit-person__email uwp-link' ) : ''; ?>
			<?php endif; ?>
		</div>
	</div>
</div>
