<?php
/**
 * Output of the block "Contact details".
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'uwp_shaderbit_detail' ) ) {
	return; // The data comes from the plugin Shaderbit Blocks.
}

$parts = array_filter( (array) ( $attributes['parts'] ?? array( 'email', 'phone', 'address', 'hours' ) ), 'is_string' );
$size  = $attributes['size'] ?? 'normal';
$look  = array(
	'lines' => '',
	'large' => 'uwp-title uwp-title--part',
)[ $size ] ?? 'uwp-text uwp-text--strong uwp-text--balance';
$css   = 'wp-block-uwp-shaderbit-contact__link uwp-link' . ( 'lines' === $size ? ' uwp-link--quiet' : '' );
$email = sanitize_email( uwp_shaderbit_detail( 'email' ) );
$phone = uwp_shaderbit_detail( 'phone' );
$rows  = array(
	'email'   => array( __( 'Email', 'shaderbit-dev-blocks' ), '' === $email ? '' : uwp_shaderbit_anchor( "mailto:$email", $email, $css ) ),
	'phone'   => array( __( 'Phone', 'shaderbit-dev-blocks' ), uwp_shaderbit_anchor( uwp_shaderbit_phone_url( $phone ), $phone, $css ) ),
	'address' => array( __( 'Address', 'shaderbit-dev-blocks' ), nl2br( esc_html( uwp_shaderbit_detail( 'address' ) ), false ) ),
	'hours'   => array( __( 'Hours', 'shaderbit-dev-blocks' ), esc_html( uwp_shaderbit_hours_text() ) ),
);
// An address that is too long breaks after the @, never inside a word.
$rows['email'][1] = preg_replace( '/&#0*64;(?!.*&#0*64;)/s', '$0<wbr>', $rows['email'][1] );
if ( '' !== $rows['hours'][1] && 'large' === $size ) {
	$rows['hours'][1] .= render_block(
		array(
			'blockName'    => 'uwp-shaderbit/status',
			'attrs'        => array(),
			'innerBlocks'  => array(),
			'innerHTML'    => '',
			'innerContent' => array(),
		)
	);
}
$shown = array();
foreach ( $parts as $part ) {
	if ( '' !== ( $rows[ $part ][1] ?? '' ) ) {
		$shown[ $part ] = $rows[ $part ];
	}
}
if ( ! $shown ) {
	return;
}
?>
<dl <?php echo get_block_wrapper_attributes( array( 'class' => "wp-block-uwp-shaderbit-contact--$size uwp-text" . ( 'lines' === $size ? '' : ' uwp-text--small' ) ) ); ?>>
	<?php foreach ( $shown as [ $label, $value ] ) : ?>
		<div class="wp-block-uwp-shaderbit-contact__item uwp-line<?php echo 'large' === $size ? ' uwp-reveal' : ''; ?>">
			<dt class="wp-block-uwp-shaderbit-contact__label uwp-text uwp-text--quiet"><?php echo esc_html( $label ); ?></dt>
			<dd class="wp-block-uwp-shaderbit-contact__value <?php echo $look; ?>"><?php echo $value; ?></dd>
		</div>
	<?php endforeach; ?>
</dl>
