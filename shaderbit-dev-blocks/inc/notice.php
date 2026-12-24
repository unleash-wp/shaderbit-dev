<?php
/**
 * Tells administrators that Easy Fields is missing.
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function uwp_shaderbit_easy_fields_notice(): void {
	// Other plugins bring some functions of Easy Fields. The version belongs to the plugin alone.
	if ( defined( 'EASY_FIELDS_VERSION' ) || ! current_user_can( 'activate_plugins' ) ) {
		return;
	}
	wp_admin_notice(
		esc_html__( 'Visitors see your pages as before, but you can edit the sections only with the plugin Easy Fields. Activate it under Plugins.', 'shaderbit-dev-blocks' ),
		array( 'type' => 'warning' )
	);
}
add_action( 'admin_notices', 'uwp_shaderbit_easy_fields_notice' );
