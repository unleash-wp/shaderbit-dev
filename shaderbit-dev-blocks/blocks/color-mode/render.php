<?php
/**
 * Output of the block "Light and dark".
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// The choice has to be known before the first paint, and a module comes later. A small file in the head also works with
// a page cache, a cookie read by PHP does not: the cache would show the colors of one visitor to all others.
wp_enqueue_script( 'uwp-shaderbit-color-mode', plugins_url( 'early.js', __FILE__ ), array(), (string) filemtime( __DIR__ . '/early.js' ), array( 'in_footer' => false ) );

$label = trim( $attributes['label'] ?? '' );
$label = '' === $label ? __( 'Dark colors', 'shaderbit-dev-blocks' ) : $label;
// Without a value here WordPress takes the attribute aria-checked away. The browser sets the real one.
wp_interactivity_state( 'uwp-shaderbit/color-mode', array( 'isDark' => false ) );
$class = empty( $attributes['show_label'] ) ? '' : 'has-label';
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => $class ) ); ?> data-wp-interactive="uwp-shaderbit/color-mode" data-wp-init="callbacks.follow">
	<button class="wp-block-uwp-shaderbit-color-mode__switch" type="button" role="switch" aria-checked="false" data-wp-bind--aria-checked="state.isDark" data-wp-on--click="actions.toggle">
		<span class="wp-block-uwp-shaderbit-color-mode__label"><?php echo esc_html( $label ); ?></span>
		<span class="wp-block-uwp-shaderbit-color-mode__track">
			<span class="wp-block-uwp-shaderbit-color-mode__knob">
				<svg class="wp-block-uwp-shaderbit-color-mode__sun" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 3v2M12 19v2M3 12h2M19 12h2M5.6 5.6 7 7M17 17l1.4 1.4M5.6 18.4 7 17M17 7l1.4-1.4"/></svg>
				<svg class="wp-block-uwp-shaderbit-color-mode__moon" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 14.5A7.5 7.5 0 0 1 9.5 5a7.5 7.5 0 1 0 9.5 9.5Z"/></svg>
			</span>
		</span>
	</button>
</div>
