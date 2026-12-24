<?php
/**
 * Output of the block "Built with".
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$link  = static fn( string $url, string $name ): string => sprintf(
	'<a class="wp-block-uwp-shaderbit-credit__link uwp-link uwp-link--quiet" href="%1$s" target="_blank" rel="noopener">%2$s<span class="screen-reader-text"> %3$s</span></a>',
	esc_url( $url ),
	$name,
	esc_html__( '(opens in a new tab)', 'shaderbit-dev-blocks' )
);
$maker = empty( $attributes['show_kreo_pulse'] ) ? '' : $link( 'https://www.kreo-pulse.com/en/?utm_source=uwp-shaderbit&utm_medium=demo&utm_campaign=footer', 'Kreo Pulse' );
$names = array();
if ( $attributes['show_fields'] ?? true ) {
	$names[] = $link( 'https://www.unleash-wp.com/plugins/easy-fields', (string) file_get_contents( __DIR__ . '/logo.svg' ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions -- a file of this plugin.
}
if ( $attributes['show_claude'] ?? true ) {
	$names[] = $link( 'https://claude.com', 'Claude' );
}
if ( '' === $maker && ! $names ) {
	return;
}
$end = '' === $maker ? '' : '.'; // Two sentences need their full stops, a single line does not.
?>
<p <?php echo get_block_wrapper_attributes( array( 'class' => 'uwp-text uwp-text--small' ) ); ?>>
	<?php if ( '' !== $maker ) : ?>
		<span class="wp-block-uwp-shaderbit-credit__part"><?php echo esc_html_x( 'Website by', 'followed by the name of an agency', 'shaderbit-dev-blocks' ) . ' ' . $maker . $end; ?></span>
	<?php endif; ?>
	<?php if ( $names ) : ?>
		<span class="wp-block-uwp-shaderbit-credit__part"><?php echo esc_html( trim( $attributes['text'] ?? __( 'Built with', 'shaderbit-dev-blocks' ) ) ) . ' ' . implode( ' ' . esc_html__( 'and', 'shaderbit-dev-blocks' ) . ' ', $names ) . $end; ?></span>
	<?php endif; ?>
</p>
