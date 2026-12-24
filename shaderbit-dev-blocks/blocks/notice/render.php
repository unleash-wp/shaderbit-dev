<?php
/**
 * Output of the block "Notice".
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'uwp_shaderbit_notice' ) ) {
	return; // The data comes from the plugin Shaderbit Blocks.
}

$notice = uwp_shaderbit_notice();
if ( '' === $notice ) {
	echo uwp_shaderbit_empty_note( __( 'The notice is off. You switch it on under "Company details".', 'shaderbit-dev-blocks' ) );
	return;
}
$until = uwp_shaderbit_detail( 'notice_until' );
$end   = '' === $until ? '' : ' data-wp-interactive="uwp-shaderbit/notice" ' . wp_interactivity_data_wp_context(
	array(
		'isOver' => false,
		'end'    => ( new DateTimeImmutable( "$until +1 day", wp_timezone() ) )->getTimestamp() * 1000,
	)
) . ' data-wp-init="callbacks.end" data-wp-bind--hidden="context.isOver"';
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'uwp-ground uwp-ground--accent' ) ) . $end; ?>><?php echo $notice; ?></div>
