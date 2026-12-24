<?php
/**
 * Plugin Name:       Shaderbit Blocks
 * Plugin URI:        https://www.unleash-wp.com/
 * Description:       The blocks, projects and company details of the theme Shaderbit, built with Easy Fields. Works with every block theme.
 * Version:           1.0.1
 * Requires at least: 7.2
 * Requires PHP:      8.1
 * Author:            UnleashWP
 * Author URI:        https://www.unleash-wp.com
 * License:           UnleashWP Starter Theme License, PHP code GPL-2.0-or-later
 * License URI:       https://github.com/unleash-wp/shaderbit-dev/blob/main/LICENSE.md
 * Update URI:        https://github.com/unleash-wp/shaderbit-dev
 * Text Domain:       shaderbit-dev-blocks
 * Domain Path:       /languages
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/inc/assets.php';
require_once __DIR__ . '/inc/helpers.php';
require_once __DIR__ . '/inc/components.php';
require_once __DIR__ . '/inc/fields.php';
require_once __DIR__ . '/inc/blocks.php';
require_once __DIR__ . '/inc/blocks-without-fields.php';
require_once __DIR__ . '/inc/editor.php';
require_once __DIR__ . '/inc/patterns.php';
require_once __DIR__ . '/inc/projects.php';
require_once __DIR__ . '/inc/picture.php';
require_once __DIR__ . '/inc/credit.php';
require_once __DIR__ . '/inc/details.php';
require_once __DIR__ . '/inc/schema.php';
require_once __DIR__ . '/inc/site-plan.php';
require_once __DIR__ . '/inc/hours.php';
require_once __DIR__ . '/inc/bindings.php';
require_once __DIR__ . '/inc/menu-badge.php';
require_once __DIR__ . '/inc/icons.php';
require_once __DIR__ . '/inc/submenu.php';
require_once __DIR__ . '/inc/notice.php';
require_once __DIR__ . '/inc/effects.php';
require_once __DIR__ . '/inc/place.php';
require_once __DIR__ . '/inc/colors.php';

/**
 * WordPress works the addresses out anew with the next page, so the projects open without a visit to Settings, Permalinks.
 * With the whole network this has to happen on every website of it.
 */
function uwp_shaderbit_forget_addresses( bool $network_wide ): void {
	if ( ! $network_wide ) {
		delete_option( 'rewrite_rules' );
		return;
	}
	$sites = get_sites(
		array(
			'fields' => 'ids',
			'number' => 0,
		)
	);
	foreach ( $sites as $site ) {
		delete_blog_option( $site, 'rewrite_rules' );
	}
}
register_activation_hook( __FILE__, 'uwp_shaderbit_forget_addresses' );
register_deactivation_hook( __FILE__, 'uwp_shaderbit_forget_addresses' );
