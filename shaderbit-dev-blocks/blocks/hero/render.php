<?php
/**
 * Output of the block "Hero".
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$title  = trim( $attributes['title'] ?? '' );
$text   = trim( $attributes['text'] ?? '' );
$layout = $attributes['layout'] ?? 'behind';
$css    = 'wp-block-uwp-shaderbit-hero';
$behind = 'behind' === $layout;
$media  = "{$css}__media uwp-media uwp-media--" . ( $attributes['focus'] ?? 'center' ) . ( empty( $attributes['mono'] ) ? '' : ' uwp-media--mono' )
	. ( $behind ? ' uwp-media--fill uwp-media--parallax uwp-veil uwp-veil--start uwp-veil--' . ( $attributes['shade'] ?? 'medium' ) : ' uwp-arrive' );
$image  = wp_get_attachment_image(
	(int) ( $attributes['image'] ?? 0 ),
	'full',
	false,
	array(
		'class'         => 'uwp-media__image',
		'sizes'         => '(min-width: 64rem) 100vw, (min-width: 48rem) 135vw, 190vw',
		'loading'       => 'eager',
		'fetchpriority' => 'high',
		'decoding'      => 'sync',
	)
);
if ( '' === $title . $text . $image ) {
	return;
}

$credit = '' === $image || ! function_exists( 'uwp_shaderbit_credit' ) ? '' : uwp_shaderbit_credit( (int) ( $attributes['image'] ?? 0 ) );
$ready  = wp_unique_id( 'uwp-shaderbit-hero-' );
if ( '' !== $image ) {
	// WordPress does not count this picture, so it would load the next one at once too.
	wp_increase_content_media_count();
	// Without this a slow connection shows the header over an empty page for a moment. Blocks are printed before wp_head runs.
	add_action(
		'wp_head',
		static function () use ( $ready ) {
			printf( '<link rel="expect" href="#%s" blocking="render">' . "\n", esc_attr( $ready ) );
		}
	);
}

$classes = "$css--$layout";
$ground  = '';
if ( $behind ) {
	$color    = (string) ( $attributes['ground'] ?? '' );
	$ground   = function_exists( 'uwp_shaderbit_ground' ) ? uwp_shaderbit_ground( $color ) : '';
	$classes .= " uwp-ground uwp-ground--dark $css--" . ( $attributes['height'] ?? 'screen' ) . ' ' . ( function_exists( 'uwp_shaderbit_start' ) ? uwp_shaderbit_start( $color ) : 'starts-dark' );
}

$button = '';
if ( function_exists( 'uwp_shaderbit_button' ) ) {
	$action = $attributes['action'] ?? 'inquiry';
	$link   = 'link' === $action ? ( $attributes['link'] ?? array() ) : array();
	$button = uwp_shaderbit_button( 'inquiry' === $action ? uwp_shaderbit_inquiry( trim( $attributes['label'] ?? '' ) ) : $link, 'accent', 'forward' )
		. uwp_shaderbit_button( $attributes['link_second'] ?? array(), 'outline', 'forward' );
}
?>
<section 
<?php
echo get_block_wrapper_attributes(
	array_filter(
		array(
			'class' => $classes,
			'style' => $ground,
		)
	)
);
?>
>
	<?php if ( '' !== $image && 'below' !== $layout ) : ?>
		<div class="<?php echo esc_attr( $media ); ?>"><?php echo $image . ( $behind ? '' : $credit ); ?></div>
	<?php endif; ?>
	<div id="<?php echo esc_attr( $ready ); ?>" class="wp-block-uwp-shaderbit-hero__inner">
		<?php if ( '' !== $title ) : ?>
			<?php echo is_front_page() ? '' : do_blocks( '<!-- wp:breadcrumbs {"separator":"›"} /-->' ); ?>
			<h1 class="uwp-title uwp-title--display wp-block-uwp-shaderbit-hero__title uwp-arrive"><?php echo nl2br( esc_html( $title ), false ); ?></h1>
		<?php endif; ?>
		<div class="wp-block-uwp-shaderbit-hero__foot uwp-arrive">
			<?php if ( '' !== $text ) : ?>
				<p class="wp-block-uwp-shaderbit-hero__text uwp-text uwp-text--<?php echo $behind ? 'medium uwp-text--balance' : 'lead'; ?>"><?php echo nl2br( esc_html( $text ), false ); ?></p>
			<?php endif; ?>
			<?php if ( '' !== $button ) : ?>
				<div class="wp-block-uwp-shaderbit-hero__links"><?php echo $button; ?></div>
			<?php endif; ?>
		</div>
	</div>
	<?php if ( '' !== $image && 'below' === $layout ) : ?>
		<div class="<?php echo esc_attr( $media ); ?>"><?php echo $image . $credit; ?></div>
	<?php endif; ?>
	<?php echo $behind ? $credit : ''; // Above the words, which lie over the picture. ?>
</section>
