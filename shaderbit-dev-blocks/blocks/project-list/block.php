<?php
/**
 * Block: Project list.
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'name'               => 'uwp-shaderbit/project-list',
	'api_version'        => 3,
	'version'            => '1.0.0',
	'title'              => __( 'Project list', 'shaderbit-dev-blocks' ),
	'description'        => __( 'Shows projects with their picture. They come from the menu "Projects".', 'shaderbit-dev-blocks' ),
	'category'           => 'unleashwp',
	'icon'               => 'portfolio',
	'supports'           => array(
		'interactivity' => true,
		'align'         => array( 'wide', 'full' ),
		'anchor'        => true,
	),
	'edit_mode'          => 'panel',
	'easy_fields'        => array(
		'tab_content' => array(
			'type'  => 'tab',
			'label' => __( 'Content', 'shaderbit-dev-blocks' ),
		),
		'title'       => array(
			'type'  => 'textarea',
			'label' => __( 'Heading', 'shaderbit-dev-blocks' ),
			'help'  => __( 'Optional.', 'shaderbit-dev-blocks' ),
			'rows'  => 2,
		),
		'source'      => array(
			'type'    => 'select',
			'label'   => __( 'Projects', 'shaderbit-dev-blocks' ),
			'help'    => __( 'Choose "Of the current page" only in the template of the project archive.', 'shaderbit-dev-blocks' ),
			'choices' => array(
				'latest'  => __( 'All projects', 'shaderbit-dev-blocks' ),
				'picked'  => __( 'Chosen by hand', 'shaderbit-dev-blocks' ),
				'service' => __( 'One service', 'shaderbit-dev-blocks' ),
				'archive' => __( 'Of the current page', 'shaderbit-dev-blocks' ),
			),
			'default' => 'latest',
		),
		'service'     => array(
			'type'       => 'select',
			'label'      => __( 'Service', 'shaderbit-dev-blocks' ),
			'choices'    => function_exists( 'uwp_shaderbit_service_choices' ) ? uwp_shaderbit_service_choices() : array(),
			'allow_null' => true,
			'conditions' => array(
				array(
					array(
						'field'    => 'source',
						'operator' => '==',
						'value'    => 'service',
					),
				),
			),
		),
		'picked'      => array(
			'type'       => 'checkbox',
			'label'      => __( 'Projects to show', 'shaderbit-dev-blocks' ),
			'choices'    => function_exists( 'uwp_shaderbit_project_choices' ) ? uwp_shaderbit_project_choices() : array(),
			'conditions' => array(
				array(
					array(
						'field'    => 'source',
						'operator' => '==',
						'value'    => 'picked',
					),
				),
			),
		),
		'status'      => array(
			'type'       => 'select',
			'label'      => __( 'Status', 'shaderbit-dev-blocks' ),
			'choices'    => array( 'all' => __( 'Every status', 'shaderbit-dev-blocks' ) ) + ( function_exists( 'uwp_shaderbit_statuses' ) ? uwp_shaderbit_statuses() : array() ),
			'default'    => 'all',
			'conditions' => array(
				array(
					array(
						'field'    => 'source',
						'operator' => '==',
						'value'    => 'latest',
					),
				),
				array(
					array(
						'field'    => 'source',
						'operator' => '==',
						'value'    => 'service',
					),
				),
			),
		),
		'orderby'     => array(
			'type'       => 'select',
			'label'      => __( 'Sort by', 'shaderbit-dev-blocks' ),
			'choices'    => array(
				'order' => __( 'Number under "Order"', 'shaderbit-dev-blocks' ),
				'title' => __( 'Title', 'shaderbit-dev-blocks' ),
				'date'  => __( 'Date', 'shaderbit-dev-blocks' ),
				'area'  => __( 'Floor area', 'shaderbit-dev-blocks' ),
			),
			'default'    => 'order',
			'conditions' => array(
				array(
					array(
						'field'    => 'source',
						'operator' => '==',
						'value'    => 'latest',
					),
				),
				array(
					array(
						'field'    => 'source',
						'operator' => '==',
						'value'    => 'picked',
					),
				),
				array(
					array(
						'field'    => 'source',
						'operator' => '==',
						'value'    => 'service',
					),
				),
			),
		),
		'direction'   => array(
			'type'       => 'button_group',
			'label'      => __( 'Direction', 'shaderbit-dev-blocks' ),
			'choices'    => array(
				'up'   => __( 'Ascending', 'shaderbit-dev-blocks' ),
				'down' => __( 'Descending', 'shaderbit-dev-blocks' ),
			),
			'default'    => 'up',
			'conditions' => array(
				array(
					array(
						'field'    => 'source',
						'operator' => '!=',
						'value'    => 'archive',
					),
					array(
						'field'    => 'orderby',
						'operator' => '!=',
						'value'    => 'order',
					),
				),
			),
		),
		'filter'      => array(
			'type'       => 'true_false',
			'label'      => __( 'Filter', 'shaderbit-dev-blocks' ),
			'message'    => __( 'Let visitors choose a service', 'shaderbit-dev-blocks' ),
			'conditions' => array(
				array(
					array(
						'field'    => 'source',
						'operator' => '==',
						'value'    => 'archive',
					),
				),
			),
		),
		'tab_link'    => array(
			'type'  => 'tab',
			'label' => __( 'Link', 'shaderbit-dev-blocks' ),
		),
		'link'        => array(
			'type'       => 'link',
			'label'      => __( 'Link below the list', 'shaderbit-dev-blocks' ),
			'help'       => __( 'For example to all projects.', 'shaderbit-dev-blocks' ),
			'with_title' => true,
			'appearance' => 'button',
		),
		'tab_display' => array(
			'type'  => 'tab',
			'label' => __( 'Display', 'shaderbit-dev-blocks' ),
		),
		'layout'      => array(
			'type'    => 'button_group',
			'label'   => __( 'Layout', 'shaderbit-dev-blocks' ),
			'choices' => array(
				'pictures' => __( 'Pictures', 'shaderbit-dev-blocks' ),
				'rows'     => __( 'Rows', 'shaderbit-dev-blocks' ),
			),
			'toolbar' => array( 'icon' => 'grid-view' ),
			'default' => 'pictures',
		),
		'count'       => array(
			'type'       => 'integer',
			'label'      => __( 'Number of projects', 'shaderbit-dev-blocks' ),
			'help'       => __( 'Leave empty to show all.', 'shaderbit-dev-blocks' ),
			'minimum'    => 1,
			'maximum'    => 24,
			'conditions' => array(
				array(
					array(
						'field'    => 'source',
						'operator' => '==',
						'value'    => 'latest',
					),
				),
				array(
					array(
						'field'    => 'source',
						'operator' => '==',
						'value'    => 'service',
					),
				),
			),
		),
	),
	'example'            => array(
		'attributes' => array(
			'title' => __( 'Recent projects', 'shaderbit-dev-blocks' ),
		),
	),
	'style'              => array( 'uwp-section', 'uwp-line', 'uwp-link', 'uwp-list', 'uwp-button', 'uwp-media', 'uwp-text', 'uwp-tile', 'uwp-title', 'file:./style.css' ),
	'view_script_module' => 'file:./view.js',
);
