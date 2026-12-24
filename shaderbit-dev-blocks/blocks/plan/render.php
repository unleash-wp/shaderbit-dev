<?php
/**
 * Output of the block "Floor plan".
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$title = trim( $attributes['title'] ?? '' );
$text  = trim( $attributes['text'] ?? '' );
$walls = array( 'M20 20H680V440H420M340 440H20V20', 'M260 20V170M260 250V440M260 210H20M460 20V130M460 210V300H680' );
$lines = array(
	'M340 440A80 80 0 0 1 420 360V440',
	'M260 170A80 80 0 0 1 340 250H260',
	'M60 60h120v90H60zM60 90h120',
	'M300 60h120v50H300z',
	'M520 340h110v60H520z',
	'M60 270h70v120H60z',
	'M500 60h140v90H500z',
	'M480 220h180M480 235h180M480 250h180M480 265h180M480 280h180',
);
$rooms = empty( $attributes['rooms'] ) ? array() : array(
	array( 140, 190, __( 'Bedroom', 'shaderbit-dev-blocks' ) ),
	array( 160, 420, __( 'Study', 'shaderbit-dev-blocks' ) ),
	array( 360, 150, __( 'Bath', 'shaderbit-dev-blocks' ) ),
	array( 570, 190, __( 'Kitchen', 'shaderbit-dev-blocks' ) ),
	array( 575, 425, __( 'Living room', 'shaderbit-dev-blocks' ) ),
);
// A section needs a heading.
$tag = '' === $title ? 'div' : 'section';
?>
<<?php echo $tag; ?> <?php echo get_block_wrapper_attributes( array( 'class' => 'uwp-section' . ( '' === $title . $text ? ' wp-block-uwp-shaderbit-plan--alone' : '' ) ) ); ?>>
	<div class="wp-block-uwp-shaderbit-plan__inner">
		<?php if ( '' !== $title . $text ) : ?>
		<div class="wp-block-uwp-shaderbit-plan__words uwp-reveal">
			<?php if ( '' !== $title ) : ?>
				<h2 class="uwp-title uwp-title--section"><?php echo nl2br( esc_html( $title ), false ); ?></h2>
			<?php endif; ?>
			<?php if ( '' !== $text ) : ?>
				<p class="wp-block-uwp-shaderbit-plan__text"><?php echo nl2br( esc_html( $text ), false ); ?></p>
			<?php endif; ?>
			<?php echo function_exists( 'uwp_shaderbit_link' ) ? uwp_shaderbit_link( $attributes['link'] ?? '', 'uwp-link' ) : ''; ?>
		</div>
		<?php endif; ?>
		<svg class="wp-block-uwp-shaderbit-plan__drawing uwp-reveal" viewBox="0 0 700 460" role="img" aria-label="<?php esc_attr_e( 'Floor plan of a house', 'shaderbit-dev-blocks' ); ?>" focusable="false">
			<?php foreach ( $walls as $path ) : ?>
				<path class="wp-block-uwp-shaderbit-plan__wall" pathLength="1" d="<?php echo esc_attr( $path ); ?>"/>
			<?php endforeach; ?>
			<?php foreach ( $lines as $path ) : ?>
				<path class="wp-block-uwp-shaderbit-plan__line" pathLength="1" d="<?php echo esc_attr( $path ); ?>"/>
			<?php endforeach; ?>
			<?php if ( $attributes['route'] ?? true ) : ?>
				<path class="wp-block-uwp-shaderbit-plan__route" pathLength="1" d="M380 440V230H220V120"/>
			<?php endif; ?>
			<?php foreach ( $rooms as $room ) : ?>
				<text class="wp-block-uwp-shaderbit-plan__room uwp-text uwp-text--small" x="<?php echo (int) $room[0]; ?>" y="<?php echo (int) $room[1]; ?>"><?php echo esc_html( $room[2] ); ?></text>
			<?php endforeach; ?>
		</svg>
	</div>
</<?php echo $tag; ?>>
