<?php
/**
 * Tells administrators that the plugin with the blocks is missing.
 *
 * @package shaderbit-dev
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function uwp_shaderbit_plugin_notice(): void {
	if ( function_exists( 'uwp_shaderbit_register_projects' ) || ! current_user_can( 'activate_plugins' ) ) {
		return;
	}
	wp_admin_notice(
		esc_html__( 'Shaderbit shows its sections, projects and contact details with the plugin Shaderbit Blocks. Install and activate it under Plugins.', 'shaderbit-dev' ),
		array( 'type' => 'warning' )
	);
}
add_action( 'admin_notices', 'uwp_shaderbit_plugin_notice' );
