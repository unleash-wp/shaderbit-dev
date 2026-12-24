<?php
/**
 * Output of the block "Boxes".
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$css   = 'wp-block-uwp-shaderbit-boxes';
$boxes = array_values( array_filter( range( 1, 6 ), static fn( int $number ): bool => '' !== trim( $attributes[ "title_$number" ] ?? '' ) ) );
if ( ! $boxes ) {
	return;
}
// By the number of boxes, so every row is full.
$sizes = array(
	1 => array( 'full' ),
	2 => array( 'wide', 'small' ),
	3 => array( 'large', 'medium', 'medium' ),
	4 => array( 'large', 'medium', 'medium', 'full' ),
	5 => array( 'large', 'medium', 'medium', 'small', 'wide' ),
	6 => array( 'large', 'medium', 'medium', 'small', 'small', 'small' ),
)[ count( $boxes ) ];
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'uwp-section' ) ); ?>>
	<div class="wp-block-uwp-shaderbit-boxes__grid">
		<?php
		foreach ( $boxes as $index => $number ) :
			$size  = $sizes[ $index ];
			$title = esc_html( trim( $attributes[ "title_$number" ] ) );
			$text  = trim( $attributes[ "text_$number" ] ?? '' );
			$icon  = (string) ( $attributes[ "icon_$number" ] ?? '' );
			$url   = esc_url( $attributes[ "link_$number" ] ?? '' );
			$color = function_exists( 'uwp_shaderbit_ground' ) ? uwp_shaderbit_ground( (string) ( $attributes[ "background_$number" ] ?? '' ) ) : '';
			$image = wp_get_attachment_image(
				(int) ( $attributes[ "image_$number" ] ?? 0 ),
				'2048x2048',
				false,
				array(
					'class' => 'uwp-media__image',
					'alt'   => '',
					'sizes' => match ( $size ) {
						'medium', 'small' => '(min-width: 48rem) 45vw, 100vw',
						'large' => '(min-width: 64rem) 73vw, 112vw',
						'wide' => '(min-width: 48rem) 65vw, 125vw',
						default => '(min-width: 48rem) 100vw, 150vw',
					},
				)
			);
			?>
			<article class="<?php echo esc_attr( "{$css}__box {$css}__box--$size" . ( '' === $image ? '' : " {$css}__box--picture" ) . ' uwp-ground uwp-ground--soft uwp-tile uwp-reveal' ); ?>"<?php echo '' === $color ? '' : ' style="' . esc_attr( $color ) . '"'; ?>>
				<?php echo '' === $image ? '' : '<div class="wp-block-uwp-shaderbit-boxes__media uwp-media uwp-media--fill">' . $image . '</div>' . ( function_exists( 'uwp_shaderbit_credit' ) ? uwp_shaderbit_credit( (int) $attributes[ "image_$number" ], true ) : '' ); ?>
				<div class="wp-block-uwp-shaderbit-boxes__head<?php echo '' === $image ? '' : ' uwp-veil__head'; ?>">
					<?php echo '' === $icon ? '' : '<div class="wp-block-uwp-shaderbit-boxes__icon">' . ( function_exists( 'uwp_shaderbit_icon' ) ? uwp_shaderbit_icon( $icon ) : wp_get_icon( $icon ) ) . '</div>'; ?>
					<h3 class="uwp-title uwp-title--card"><?php echo '' === $url ? $title : sprintf( '<a class="uwp-tile__link" href="%s">%s</a>', $url, $title ); ?></h3>
				</div>
				<div class="wp-block-uwp-shaderbit-boxes__foot<?php echo '' === $image ? '' : ' uwp-veil__foot'; ?> uwp-reveal">
					<?php if ( '' !== $text ) : ?>
						<p class="wp-block-uwp-shaderbit-boxes__text uwp-text uwp-text--balance"><?php echo nl2br( esc_html( $text ), false ); ?></p>
					<?php endif; ?>
					<?php if ( '' !== $url ) : ?>
						<svg class="uwp-tile__chevron" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m9 5 7 7-7 7"/></svg>
					<?php endif; ?>
				</div>
			</article>
		<?php endforeach; ?>
	</div>
</div>
