<?php
/**
 * The post type "Project", its services and its fields.
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// First the number under "Order", then the newest.
const UWP_SHADERBIT_PROJECT_ORDER = array(
	'menu_order' => 'ASC',
	'date'       => 'DESC',
);

function uwp_shaderbit_register_projects(): void {
	// Before the post type, so work/service/<name>/ is matched before work/<name>/.
	register_taxonomy(
		'uwp_service',
		'uwp_project',
		array(
			'labels'            => array(
				'name'          => __( 'Services', 'shaderbit-dev-blocks' ),
				'singular_name' => __( 'Service', 'shaderbit-dev-blocks' ),
				'add_new_item'  => __( 'Add service', 'shaderbit-dev-blocks' ),
				'edit_item'     => __( 'Edit service', 'shaderbit-dev-blocks' ),
			),
			'hierarchical'      => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'rewrite'           => array(
				'slug'       => 'work/service',
				'with_front' => false,
			),
		)
	);

	register_post_type(
		'uwp_project',
		array(
			'labels'       => array(
				'name'          => __( 'Projects', 'shaderbit-dev-blocks' ),
				'singular_name' => __( 'Project', 'shaderbit-dev-blocks' ),
				'add_new'       => __( 'Add project', 'shaderbit-dev-blocks' ),
				'add_new_item'  => __( 'Add project', 'shaderbit-dev-blocks' ),
				'edit_item'     => __( 'Edit project', 'shaderbit-dev-blocks' ),
				'all_items'     => __( 'All projects', 'shaderbit-dev-blocks' ),
				'archives'      => __( 'Projects', 'shaderbit-dev-blocks' ),
			),
			'public'       => true,
			'has_archive'  => 'work',
			'rewrite'      => array(
				'slug'       => 'work',
				'with_front' => false,
			),
			'menu_icon'    => 'dashicons-portfolio',
			'show_in_rest' => true,
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'page-attributes', 'custom-fields' ),
		)
	);

	if ( defined( 'EASY_FIELDS_VERSION' ) ) {
		easy_fields_register_group(
			'uwp_project',
			uwp_shaderbit_project_fields(),
			array(
				'title' => __( 'Project details', 'shaderbit-dev-blocks' ),
				'style' => 'panel',
			)
		);
	}
}
// Before the blocks, one of them offers the services as a choice.
add_action( 'init', 'uwp_shaderbit_register_projects', 5 );

function uwp_shaderbit_project_fields(): array {
	return array(
		'uwp_shaderbit_client'     => array(
			'type'  => 'string',
			'label' => __( 'Client', 'shaderbit-dev-blocks' ),
		),
		'uwp_shaderbit_year'       => array(
			'type'  => 'string',
			'label' => __( 'Year', 'shaderbit-dev-blocks' ),
			'help'  => __( 'For example 2026, or 2025 to 2026.', 'shaderbit-dev-blocks' ),
		),
		'uwp_shaderbit_place'      => array(
			'type'  => 'string',
			'label' => __( 'Place', 'shaderbit-dev-blocks' ),
		),
		'uwp_shaderbit_kind'       => array(
			'type'       => 'select',
			'label'      => __( 'Building', 'shaderbit-dev-blocks' ),
			'choices'    => uwp_shaderbit_kinds(),
			'allow_null' => true,
		),
		'uwp_shaderbit_area'       => array(
			'type'    => 'integer',
			'label'   => __( 'Floor area in square meters', 'shaderbit-dev-blocks' ),
			'minimum' => 1,
		),
		'uwp_shaderbit_status'     => array(
			'type'    => 'radio',
			'label'   => __( 'Status', 'shaderbit-dev-blocks' ),
			'choices' => uwp_shaderbit_statuses(),
			'default' => 'done',
		),
		'uwp_shaderbit_opens'      => array(
			'type'       => 'date_picker',
			'label'      => __( 'Handover', 'shaderbit-dev-blocks' ),
			'help'       => __( 'The day the keys are handed over, as planned today.', 'shaderbit-dev-blocks' ),
			'conditions' => uwp_shaderbit_when( 'uwp_shaderbit_status', 'site' ),
		),
		'uwp_shaderbit_color'      => array(
			'type'  => 'color',
			'label' => __( 'Project color', 'shaderbit-dev-blocks' ),
			'help'  => __( 'Optional. Fills the top of the project page. The text turns dark or white by itself.', 'shaderbit-dev-blocks' ),
		),
		'uwp_shaderbit_live'       => array(
			'type'    => 'true_false',
			'label'   => __( 'Link to the result', 'shaderbit-dev-blocks' ),
			'message' => __( 'The project can be visited online', 'shaderbit-dev-blocks' ),
		),
		'uwp_shaderbit_link'       => array(
			'type'       => 'url',
			'label'      => __( 'Address of the result', 'shaderbit-dev-blocks' ),
			'conditions' => uwp_shaderbit_when( 'uwp_shaderbit_live', '1' ),
		),
		'uwp_shaderbit_link_label' => array(
			'type'       => 'string',
			'label'      => __( 'Link text', 'shaderbit-dev-blocks' ),
			'help'       => __( 'Leave empty for "Visit the project".', 'shaderbit-dev-blocks' ),
			'conditions' => uwp_shaderbit_when( 'uwp_shaderbit_live', '1' ),
		),
	);
}

function uwp_shaderbit_kinds(): array {
	return array(
		'home'    => __( 'Home', 'shaderbit-dev-blocks' ),
		'housing' => __( 'Housing', 'shaderbit-dev-blocks' ),
		'school'  => __( 'School', 'shaderbit-dev-blocks' ),
		'library' => __( 'Library', 'shaderbit-dev-blocks' ),
		'baths'   => __( 'Baths', 'shaderbit-dev-blocks' ),
		'studio'  => __( 'Studio', 'shaderbit-dev-blocks' ),
		'culture' => __( 'Culture', 'shaderbit-dev-blocks' ),
	);
}

function uwp_shaderbit_statuses(): array {
	return array(
		'done' => __( 'Finished', 'shaderbit-dev-blocks' ),
		'site' => __( 'Under construction', 'shaderbit-dev-blocks' ),
		'plan' => __( 'In planning', 'shaderbit-dev-blocks' ),
	);
}

/**
 * What the blocks show of a project. A locked project gives only its title and address.
 *
 * @return array{id:int,title:string,url:string,summary:string,service:string,client:string,year:string,place:string,kind:string,area:string,status:string,opens:string,link:string,link_label:string,image:int,style:string}
 */
function uwp_shaderbit_project( WP_Post $post ): array {
	$locked = post_password_required( $post );
	$meta   = static fn( string $key ): string => $locked ? '' : trim( (string) get_post_meta( $post->ID, "uwp_shaderbit_$key", true ) );
	$terms  = $locked ? array() : get_the_terms( $post, 'uwp_service' );

	return array(
		'id'         => $post->ID,
		'title'      => get_the_title( $post ),
		'url'        => (string) get_permalink( $post ),
		'summary'    => $locked ? '' : trim( wp_strip_all_tags( $post->post_excerpt ) ),
		'service'    => is_array( $terms ) ? implode( ', ', wp_list_pluck( $terms, 'name' ) ) : '',
		'client'     => $meta( 'client' ),
		'year'       => $meta( 'year' ),
		'place'      => $meta( 'place' ),
		'kind'       => uwp_shaderbit_kinds()[ $meta( 'kind' ) ] ?? '',
		/* translators: %s: number of square meters */
		'area'       => $meta( 'area' ) ? sprintf( __( '%s m²', 'shaderbit-dev-blocks' ), number_format_i18n( (int) $meta( 'area' ) ) ) : '',
		'status'     => $locked ? '' : uwp_shaderbit_statuses()[ $meta( 'status' ) ] ?? uwp_shaderbit_statuses()['done'],
		'opens'      => 'site' === $meta( 'status' ) && $meta( 'opens' ) ? (string) wp_date( 'F Y', (int) strtotime( $meta( 'opens' ) . ' UTC' ), new DateTimeZone( 'UTC' ) ) : '',
		'link'       => $meta( 'live' ) ? $meta( 'link' ) : '',
		'link_label' => $meta( 'link_label' ),
		'image'      => $locked ? 0 : (int) get_post_thumbnail_id( $post ),
		'style'      => uwp_shaderbit_project_style( $meta( 'color' ) ),
	);
}

/**
 * Gives a project page the color of the project, so the header of a theme can take it too.
 */
function uwp_shaderbit_project_page_style(): void {
	if ( is_singular( 'uwp_project' ) ) {
		$style = uwp_shaderbit_project( get_queried_object() )['style'];
		wp_add_inline_style( 'global-styles', '' === $style ? '' : ":root{{$style}}" );
	}
}
add_action( 'wp_enqueue_scripts', 'uwp_shaderbit_project_page_style', 20 );

/**
 * Custom properties with the project color and a text color that is readable on it.
 *
 * @param string $color A hex value or "var:preset|color|<slug>".
 */
function uwp_shaderbit_project_style( string $color ): string {
	if ( preg_match( '/^var:preset\|color\|([a-z0-9-]+)$/', $color, $preset ) ) {
		$palette = array_merge( ...array_values( (array) wp_get_global_settings( array( 'color', 'palette' ) ) ) );
		$color   = (string) ( array_column( $palette, 'color', 'slug' )[ $preset[1] ] ?? '' );
	}
	// Palette colors have a light and a dark version.
	preg_match_all( '/#[0-9a-f]{6}\b/i', $color, $shades );
	$shades = $shades[0] ? $shades[0] : array_filter( array( sanitize_hex_color( $color ) ) );
	if ( ! $shades ) {
		return '';
	}
	$text = array_map( static fn( string $shade ): string => uwp_shaderbit_luminance( $shade ) > 0.179 ? '#000' : '#fff', $shades );
	$pair = static fn( array $values ): string => count( $values ) > 1 ? "light-dark($values[0], $values[1])" : $values[0];
	return '--uwp-shaderbit-project:' . $pair( $shades ) . ';--uwp-shaderbit-project-text:' . $pair( $text ) . ';--uwp-button-accent:var(--uwp-shaderbit-project-text);--uwp-button-on-accent:var(--uwp-shaderbit-project);--uwp-button-tone:88%';
}

/**
 * Relative luminance as WCAG defines it. Above 0.179 black text has more contrast than white.
 */
function uwp_shaderbit_luminance( string $hex ): float {
	$hex = ltrim( $hex, '#' );
	$hex = 3 === strlen( $hex ) ? preg_replace( '/(.)/', '$1$1', $hex ) : $hex;
	$sum = 0.0;
	foreach ( array( 0.2126, 0.7152, 0.0722 ) as $i => $weight ) {
		$channel = hexdec( substr( $hex, $i * 2, 2 ) ) / 255;
		$sum    += $weight * ( $channel <= 0.04045 ? $channel / 12.92 : ( ( $channel + 0.055 ) / 1.055 ) ** 2.4 );
	}
	return $sum;
}

/**
 * The projects of a list block.
 *
 * @param array $values The fields of the block: source, picked, service, status, orderby, direction and count.
 * @return WP_Post[]
 */
function uwp_shaderbit_projects( array $values ): array {
	$source = $values['source'] ?? 'latest';
	if ( 'archive' === $source && ( is_post_type_archive( 'uwp_project' ) || is_tax( 'uwp_service' ) ) ) {
		return $GLOBALS['wp_query']->posts;
	}
	$picked = 'picked' === $source ? array_map( 'absint', (array) ( $values['picked'] ?? array() ) ) : array();
	if ( 'picked' === $source && ! $picked ) {
		return array();
	}
	// The other sources hide the fields for number and status, but the block keeps what somebody chose there before.
	$values   += array( 'orderby' => 'order' );
	$narrow    = in_array( $source, array( 'latest', 'service' ), true );
	$count     = $narrow ? absint( $values['count'] ?? 0 ) : 0;
	$status    = $narrow && ! empty( $values['status'] ) ? $values['status'] : 'all';
	$by_area   = 'area' === $values['orderby'];
	$direction = 'down' === ( $values['direction'] ?? 'up' ) ? 'DESC' : 'ASC';
	$orderby   = array(
		'title' => array( 'title' => $direction ),
		'date'  => array( 'date' => $direction ),
	)[ $values['orderby'] ] ?? UWP_SHADERBIT_PROJECT_ORDER;
	$args      = array(
		'post_type'   => 'uwp_project',
		'numberposts' => $count && ! $by_area ? $count : 100,
		'orderby'     => $orderby,
		'include'     => $picked,
		'exclude'     => is_singular( 'uwp_project' ) && ! $picked ? array( get_queried_object_id() ) : array(), // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams -- one ID.
		'meta_query'  => array_filter( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- a list of a few projects.
			array(
				'status' => 'all' === $status ? null : array_filter(
					array(
						'relation' => 'OR',
						array(
							'key'   => 'uwp_shaderbit_status',
							'value' => $status,
						),
						// The editor stores only what somebody changed, and "Finished" is the start.
						'done' === $status ? array(
							'key'     => 'uwp_shaderbit_status',
							'compare' => 'NOT EXISTS',
						) : null,
					)
				),
			)
		),
	);
	if ( 'service' === $source && ! empty( $values['service'] ) ) {
		$args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
			array(
				'taxonomy' => 'uwp_service',
				'field'    => 'slug',
				'terms'    => $values['service'],
			),
		);
	}
	$posts = get_posts( $args );
	if ( $by_area ) {
		// The database would leave out a project without an area. Here it comes last.
		$area = static fn( WP_Post $post ): int => (int) get_post_meta( $post->ID, 'uwp_shaderbit_area', true );
		$sign = 'DESC' === $direction ? -1 : 1;
		usort( $posts, static fn( WP_Post $a, WP_Post $b ): int => array( ! $area( $a ), $sign * $area( $a ) ) <=> array( ! $area( $b ), $sign * $area( $b ) ) );
	}
	return $count ? array_slice( $posts, 0, $count ) : $posts;
}

/**
 * Whether somebody may be editing. Visitors do not pay for the queries behind the choices of a field. Blocks register before
 * WordPress knows that a request is for REST, so the address decides.
 */
function uwp_shaderbit_needs_choices(): bool {
	// phpcs:ignore WordPress.Security -- only compared.
	return is_admin() || defined( 'WP_CLI' ) || isset( $_GET['rest_route'] ) || str_contains( $_SERVER['REQUEST_URI'] ?? '', '/' . rest_get_url_prefix() . '/' );
}

/**
 * Choices for the field "Projects to show".
 */
function uwp_shaderbit_project_choices(): array {
	if ( ! uwp_shaderbit_needs_choices() ) {
		return array( 'none' => '' );
	}
	$posts = get_posts(
		array(
			'post_type'              => 'uwp_project',
			'numberposts'            => 100,
			'orderby'                => UWP_SHADERBIT_PROJECT_ORDER,
			'update_post_meta_cache' => false,
			'update_post_term_cache' => false,
		)
	);
	return $posts ? array_column( $posts, 'post_title', 'ID' ) : array( 'none' => __( 'No projects yet', 'shaderbit-dev-blocks' ) );
}

/**
 * Links to the pages of the project archive, '' when there is only one. The list changes them without a new page.
 */
function uwp_shaderbit_project_pages(): string {
	$links = new WP_HTML_Tag_Processor(
		(string) paginate_links(
			array(
				'prev_text' => __( 'Previous', 'shaderbit-dev-blocks' ),
				'next_text' => __( 'Next', 'shaderbit-dev-blocks' ),
			)
		)
	);
	while ( $links->next_tag( array( 'class_name' => 'page-numbers' ) ) ) {
		if ( 'A' === $links->get_tag() ) {
			$links->add_class( 'uwp-link' );
			$links->set_attribute( 'data-wp-on--click', 'actions.show' );
		} else {
			$links->add_class( 'uwp-text uwp-text--strong' );
		}
	}
	return $links->get_updated_html();
}

function uwp_shaderbit_archive_order( WP_Query $query ): void {
	if ( ! is_admin() && $query->is_main_query() && ( $query->is_post_type_archive( 'uwp_project' ) || $query->is_tax( 'uwp_service' ) ) ) {
		$query->set( 'orderby', UWP_SHADERBIT_PROJECT_ORDER );
	}
}
add_action( 'pre_get_posts', 'uwp_shaderbit_archive_order' );

/**
 * The project after this one in the list, the first one after the last.
 */
function uwp_shaderbit_next_project( int $post_id ): ?WP_Post {
	$ids  = get_posts(
		array(
			'post_type'   => 'uwp_project',
			'numberposts' => 100,
			'fields'      => 'ids',
			'orderby'     => UWP_SHADERBIT_PROJECT_ORDER,
		)
	);
	$at   = array_search( $post_id, $ids, true );
	$next = false === $at ? 0 : ( $ids[ $at + 1 ] ?? $ids[0] );
	return $next && $next !== $post_id ? get_post( $next ) : null;
}

/**
 * Choices for the service field of the list block.
 */
function uwp_shaderbit_service_choices(): array {
	if ( ! uwp_shaderbit_needs_choices() ) {
		return array( 'none' => '' );
	}
	$terms = get_terms(
		array(
			'taxonomy'   => 'uwp_service',
			'hide_empty' => false,
		)
	);
	return $terms && is_array( $terms ) ? wp_list_pluck( $terms, 'name', 'slug' ) : array( 'none' => __( 'No services yet', 'shaderbit-dev-blocks' ) );
}

/**
 * Links to all projects and to each service that has some.
 *
 * @return array<int,array{url:string,label:string,current:bool}>
 */
function uwp_shaderbit_service_links(): array {
	$links = array(
		array(
			'url'     => (string) get_post_type_archive_link( 'uwp_project' ),
			'label'   => __( 'All', 'shaderbit-dev-blocks' ),
			'current' => ! is_tax( 'uwp_service' ),
		),
	);
	$terms = get_terms( array( 'taxonomy' => 'uwp_service' ) );
	foreach ( is_array( $terms ) ? $terms : array() as $term ) {
		$links[] = array(
			'url'     => (string) get_term_link( $term ),
			'label'   => $term->name,
			'current' => is_tax( 'uwp_service', $term->term_id ),
		);
	}
	return $links;
}
