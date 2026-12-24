<?php
/**
 * Which part of the featured image stays in view, for pages, posts and projects.
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function uwp_shaderbit_register_picture_field(): void {
	if ( ! defined( 'EASY_FIELDS_VERSION' ) ) {
		return;
	}
	foreach ( array( 'page', 'post', 'uwp_project' ) as $type ) {
		easy_fields_register_group(
			$type,
			array(
				'uwp_shaderbit_focus' => array(
					'type'    => 'button_group',
					'label'   => __( 'Keep in view', 'shaderbit-dev-blocks' ),
					'help'    => __( 'The top of the page shows a wide strip of the featured image.', 'shaderbit-dev-blocks' ),
					'choices' => array(
						'top'    => __( 'Top', 'shaderbit-dev-blocks' ),
						'middle' => __( 'Middle', 'shaderbit-dev-blocks' ),
						'bottom' => __( 'Bottom', 'shaderbit-dev-blocks' ),
					),
					'default' => 'middle',
				),
			),
			array(
				'name'  => "uwp-shaderbit-picture-$type",
				'title' => __( 'Picture at the top', 'shaderbit-dev-blocks' ),
				'style' => 'panel',
			)
		);
	}
}
add_action( 'init', 'uwp_shaderbit_register_picture_field', 6 );

/**
 * The class for the frame of the picture, '' for the middle.
 */
function uwp_shaderbit_focus_class( int $post_id ): string {
	$focus = get_post_meta( $post_id, 'uwp_shaderbit_focus', true );
	return in_array( $focus, array( 'top', 'bottom' ), true ) ? " uwp-media--$focus" : '';
}
