<?php
/**
 * The ability "uwp-shaderbit/get-site-plan" tells an assistant how this website is made: pages, blocks, details, menus and where the look
 * is set. It only reads. Writing is done by the abilities of Easy Fields.
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Marks sample content that nobody has changed yet.
const UWP_SHADERBIT_SAMPLE = '_uwp_shaderbit_sample';

function uwp_shaderbit_register_plan_category(): void {
	wp_register_ability_category(
		'uwp-shaderbit',
		array(
			'label'       => __( 'Shaderbit', 'shaderbit-dev-blocks' ),
			'description' => __( 'How the website made with the theme Shaderbit is built.', 'shaderbit-dev-blocks' ),
		)
	);
}
add_action( 'wp_abilities_api_categories_init', 'uwp_shaderbit_register_plan_category' );

function uwp_shaderbit_register_plan(): void {
	wp_register_ability(
		'uwp-shaderbit/get-site-plan',
		array(
			'label'               => __( 'Get the plan of the website', 'shaderbit-dev-blocks' ),
			'description'         => __( 'Returns how this website is built: its pages with purpose, template and blocks, what every block is for, the keys of the page "Company details", the menus with their fixed names, where colors, font and logo are set, and which sample content nobody has changed yet. Read it first when you turn the theme into another website. Then write with the abilities of Easy Fields: update-options-values, set-block-values, build-page and set-menu.', 'shaderbit-dev-blocks' ),
			'category'            => 'uwp-shaderbit',
			'output_schema'       => uwp_shaderbit_plan_schema(),
			'execute_callback'    => 'uwp_shaderbit_plan',
			'permission_callback' => 'uwp_shaderbit_can_read_plan',
			'meta'                => array(
				'show_in_rest' => true,
				'mcp'          => array( 'public' => true ),
				'annotations'  => array(
					'readonly'    => true,
					'destructive' => false,
					'idempotent'  => true,
				),
			),
		)
	);
}
add_action( 'wp_abilities_api_init', 'uwp_shaderbit_register_plan' );

function uwp_shaderbit_can_read_plan(): bool {
	return current_user_can( 'edit_pages' );
}

function uwp_shaderbit_plan_schema(): array {
	$text = array( 'type' => 'string' );
	$list = static fn( array $properties ): array => array(
		'type'  => 'array',
		'items' => array(
			'type'                 => 'object',
			'properties'           => $properties,
			'required'             => array_keys( $properties ),
			'additionalProperties' => false,
		),
	);

	$properties = array(
		'pages'   => $list(
			array(
				'id'       => array( 'type' => 'integer' ),
				'title'    => $text,
				'path'     => $text,
				'purpose'  => array(
					'type'        => 'string',
					'description' => __( 'The excerpt of the page, which also stands below its title.', 'shaderbit-dev-blocks' ),
				),
				'role'     => array(
					'type' => 'string',
					'enum' => array( 'front_page', 'posts_page', 'page' ),
				),
				'template' => $text,
				'blocks'   => array(
					'type'        => 'array',
					'items'       => $text,
					'description' => __( 'In the order of the page, without the blocks inside them.', 'shaderbit-dev-blocks' ),
				),
				'sample'   => array( 'type' => 'boolean' ),
			)
		),
		'blocks'  => $list(
			array(
				'name'    => $text,
				'title'   => $text,
				'purpose' => $text,
			)
		),
		'details' => $list(
			array(
				'key'    => $text,
				'label'  => $text,
				'help'   => $text,
				'filled' => array( 'type' => 'boolean' ),
			)
		),
		'menus'   => $list(
			array(
				'name'   => array(
					'type'        => 'string',
					'description' => __( 'The theme finds the menu by this name, send it to set-menu as it is.', 'shaderbit-dev-blocks' ),
				),
				'place'  => $text,
				'exists' => array( 'type' => 'boolean' ),
				'sample' => array( 'type' => 'boolean' ),
			)
		),
		'look'    => $list(
			array(
				'what'  => $text,
				'where' => $text,
			)
		),
		'samples' => $list(
			array(
				'type' => $text,
				'ids'  => array(
					'type'  => 'array',
					'items' => array( 'type' => 'integer' ),
				),
			)
		),
	);
	return array(
		'type'                 => 'object',
		'properties'           => $properties,
		'required'             => array_keys( $properties ),
		'additionalProperties' => false,
	);
}

/**
 * Says which details are filled, never what stands in them.
 */
function uwp_shaderbit_plan(): array {
	$pages = get_posts(
		array(
			'post_type'   => 'page',
			'numberposts' => 100,
			'orderby'     => 'menu_order title',
			'order'       => 'ASC',
		)
	);

	$blocks = array();
	foreach ( WP_Block_Type_Registry::get_instance()->get_all_registered() as $name => $type ) {
		if ( str_starts_with( $name, 'uwp-shaderbit/' ) ) {
			$blocks[] = array(
				'name'    => $name,
				'title'   => $type->title,
				'purpose' => $type->description,
			);
		}
	}

	$details = array();
	foreach ( uwp_shaderbit_detail_fields() as $key => $field ) {
		if ( ! in_array( $field['type'], array( 'tab', 'message' ), true ) ) {
			$details[] = array(
				'key'    => $key,
				'label'  => $field['label'],
				'help'   => $field['help'] ?? '',
				'filled' => ! empty( get_option( "uwp_shaderbit_$key" ) ),
			);
		}
	}

	$samples = array();
	foreach ( array( 'page', 'post', 'uwp_project', 'attachment' ) as $type ) {
		$samples[] = array(
			'type' => $type,
			'ids'  => get_posts(
				array(
					'post_type'   => $type,
					'post_status' => 'any',
					'numberposts' => 100,
					'fields'      => 'ids',
					'meta_key'    => UWP_SHADERBIT_SAMPLE, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- only when an assistant asks.
				)
			),
		);
	}

	return array(
		'pages'   => array_map( 'uwp_shaderbit_plan_page', $pages ),
		'blocks'  => $blocks,
		'details' => $details,
		'menus'   => uwp_shaderbit_plan_menus(),
		'look'    => array(
			array(
				'what'  => __( 'Colors', 'shaderbit-dev-blocks' ),
				'where' => __( 'settings.color.palette in theme.json of the theme, or Site Editor, Styles, Colors. Keep the slugs, every block uses them. A color made with light-dark() has a value for light and one for dark.', 'shaderbit-dev-blocks' ),
			),
			array(
				'what'  => __( 'Font', 'shaderbit-dev-blocks' ),
				'where' => __( 'settings.typography.fontFamilies in theme.json of the theme, or Site Editor, Styles, Typography. The slugs are body and display.', 'shaderbit-dev-blocks' ),
			),
			array(
				'what'  => __( 'Logo', 'shaderbit-dev-blocks' ),
				'where' => __( 'Site Editor, Patterns, Header: put the block Site Logo in the place of the drawn sign. The name beside it is the site title.', 'shaderbit-dev-blocks' ),
			),
			array(
				'what'  => __( 'Name', 'shaderbit-dev-blocks' ),
				'where' => __( 'Settings, General: site title and tagline.', 'shaderbit-dev-blocks' ),
			),
		),
		'samples' => array_values( array_filter( $samples, static fn( array $sample ): bool => (bool) $sample['ids'] ) ),
	);
}

function uwp_shaderbit_plan_page( WP_Post $page ): array {
	$roles = array(
		(int) get_option( 'page_on_front' )  => 'front_page',
		(int) get_option( 'page_for_posts' ) => 'posts_page',
	);
	return array(
		'id'       => $page->ID,
		'title'    => $page->post_title,
		'path'     => (string) wp_parse_url( (string) get_permalink( $page ), PHP_URL_PATH ),
		'purpose'  => $page->post_excerpt,
		'role'     => 'page' === get_option( 'show_on_front' ) ? $roles[ $page->ID ] ?? 'page' : 'page',
		'template' => get_page_template_slug( $page ) ? get_page_template_slug( $page ) : 'default',
		'blocks'   => array_values( array_filter( array_column( parse_blocks( $page->post_content ), 'blockName' ) ) ),
		'sample'   => metadata_exists( 'post', $page->ID, UWP_SHADERBIT_SAMPLE ),
	);
}

function uwp_shaderbit_plan_menus(): array {
	$places = array(
		'Main menu'       => __( 'Header, also as the menu of a phone', 'shaderbit-dev-blocks' ),
		'Footer office'   => __( 'Footer, column "Office"', 'shaderbit-dev-blocks' ),
		'Footer services' => __( 'Footer, column "Services"', 'shaderbit-dev-blocks' ),
		'Legal'           => __( 'Last line of the footer', 'shaderbit-dev-blocks' ),
	);
	$menus  = array();
	foreach ( $places as $name => $place ) {
		$menu    = get_page_by_path( sanitize_title( $name ), OBJECT, 'wp_navigation' );
		$menus[] = array(
			'name'   => $name,
			'place'  => $place,
			'exists' => $menu && 'publish' === $menu->post_status,
			'sample' => $menu && metadata_exists( 'post', $menu->ID, UWP_SHADERBIT_SAMPLE ),
		);
	}
	return $menus;
}

/**
 * Whatever somebody has changed is no sample any more, so the command that deletes the samples never takes it.
 */
function uwp_shaderbit_keep_changed( int $post_id ): void {
	delete_post_meta( $post_id, UWP_SHADERBIT_SAMPLE );
}
add_action( 'post_updated', 'uwp_shaderbit_keep_changed' );

function uwp_shaderbit_keep_changed_fields( mixed $meta_id, int $post_id, string $key ): void {
	if ( ! str_starts_with( $key, '_' ) || in_array( $key, array( '_thumbnail_id', '_wp_attachment_image_alt' ), true ) ) {
		uwp_shaderbit_keep_changed( $post_id );
	}
}
add_action( 'added_post_meta', 'uwp_shaderbit_keep_changed_fields', 10, 3 );
add_action( 'updated_post_meta', 'uwp_shaderbit_keep_changed_fields', 10, 3 );
