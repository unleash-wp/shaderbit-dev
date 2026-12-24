<?php
/**
 * Output of the block "Opening status".
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( 'text' === ( $attributes['kind'] ?? 'hours' ) ) {
	$text = trim( $attributes['text'] ?? '' );
	if ( '' !== $text ) {
		printf( '<p %1$s>%2$s</p>', get_block_wrapper_attributes( array( 'class' => 'has-dot uwp-reveal' ) ), esc_html( $text ) );
	}
	return;
}

if ( ! function_exists( 'uwp_shaderbit_status' ) ) {
	return; // The data comes from the plugin Shaderbit Blocks.
}

$status = uwp_shaderbit_status( current_datetime() );
if ( null === $status ) {
	return;
}
$context = array(
	'text'    => $status['text'],
	'changes' => uwp_shaderbit_status_changes( current_datetime() ),
);
?>
<p <?php echo get_block_wrapper_attributes( array( 'class' => 'uwp-text uwp-text--body uwp-text--small uwp-text--strong uwp-reveal' ) ); ?> data-wp-interactive="uwp-shaderbit/status" <?php echo wp_interactivity_data_wp_context( $context ); ?> data-wp-init="callbacks.keepCurrent" data-wp-text="context.text"><?php echo esc_html( $status['text'] ); ?></p>
