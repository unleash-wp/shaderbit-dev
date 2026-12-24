<?php
/**
 * Output of the block "Social links".
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'uwp_shaderbit_social_fields' ) ) {
	return; // The data comes from the plugin Shaderbit Blocks.
}

$css   = 'wp-block-uwp-shaderbit-social';
$links = '';
foreach ( uwp_shaderbit_social_fields() as $name => $field ) {
	$url = esc_url( uwp_shaderbit_detail( $name ) );
	if ( '' === $url ) {
		continue;
	}
	// A network without an icon in the set shows its name.
	$icon   = WP_Icons_Registry::get_instance()->is_registered( "uwp-shaderbit/$name" ) ? wp_get_icon( "uwp-shaderbit/$name", array( 'size' => 24 ) ) : '';
	$links .= '' === $icon
		? sprintf( '<li><a class="uwp-link" href="%2$s">%3$s</a></li>', $css, $url, esc_html( $field['label'] ) )
		: sprintf( '<li><a class="%1$s__link uwp-round uwp-round--soft" href="%2$s" aria-label="%3$s">%4$s</a></li>', $css, $url, esc_attr( $field['label'] ), $icon );
}
if ( '' === $links ) {
	return;
}
?>
<ul <?php echo get_block_wrapper_attributes( array( 'class' => 'uwp-list uwp-text uwp-text--small' ) ); ?>><?php echo $links; ?></ul>
