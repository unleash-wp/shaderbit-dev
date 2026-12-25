<?php
/**
 * Sample content for Shaderbit, built with the abilities of Easy Fields. Not part of the theme ZIP.
 *
 * WP-CLI:  wp --url=<site> eval-file demo/setup.php [permalinks] [front-page] [settings] [drafts] [all]
 *
 * Works on a single site or a subsite where the theme Shaderbit, Shaderbit Blocks and Easy Fields are active. It may run again: it only adds what is missing.
 * What changes something that is there already happens only when it is named, see uwp_shaderbit_demo_changes().
 *
 * @package shaderbit-dev
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// The entry that is being made and since when. After a break it is finished or made again.
const UWP_SHADERBIT_DEMO_MAKING = 'uwp_shaderbit_demo_making';

// What the word "all" stands for. The line about Kreo Pulse is not in it, it has to be named.
const UWP_SHADERBIT_DEMO_ALL = array( 'permalinks', 'front-page', 'settings', 'drafts' );

/**
 * Turns the words of the command into the changes they allow.
 *
 * @param string[] $words Words behind the file name.
 * @return string[]
 */
function uwp_shaderbit_demo_allowed( array $words ): array {
	return in_array( 'all', $words, true ) ? array_merge( $words, UWP_SHADERBIT_DEMO_ALL ) : $words;
}

/**
 * What has to be there first, in words for the person in front of the screen.
 *
 * @return string[]
 */
function uwp_shaderbit_demo_missing(): array {
	return array_values(
		array_filter(
			array(
				'shaderbit-dev' === get_template() ? '' : 'Activate the theme Shaderbit.',
				function_exists( 'wp_get_ability' ) && wp_get_ability( 'easy-fields/build-page' ) ? '' : 'Activate the plugin Easy Fields.',
				function_exists( 'uwp_shaderbit_block' ) ? '' : 'Activate the plugin Shaderbit Blocks.',
			)
		)
	);
}

/**
 * Creates the whole demo on the current site.
 *
 * @param string[] $allowed Keys of uwp_shaderbit_demo_changes() that may change what is there.
 * @return true|WP_Error
 */
function uwp_shaderbit_demo_setup( array $allowed = array() ) {
	// The abilities check rights, and WP-CLI starts without a user.
	$before = get_current_user_id();
	if ( ! current_user_can( 'manage_options' ) ) {
		$admins = get_users(
			array(
				'role'   => 'administrator',
				'number' => 1,
				'fields' => 'ID',
			)
		);
		wp_set_current_user( (int) ( $admins[0] ?? 0 ) );
	}
	$result = uwp_shaderbit_demo_run( 0, $allowed, INF );
	wp_set_current_user( $before );
	return is_wp_error( $result ) ? $result : true;
}

/**
 * Runs some of the steps. A step whose result is there already costs almost nothing, so a new start after a break is quick.
 *
 * @param int      $first   The first step.
 * @param string[] $allowed Keys of uwp_shaderbit_demo_changes().
 * @param float    $seconds After this time no further step begins.
 * @return array{next: int, total: int}|WP_Error
 */
function uwp_shaderbit_demo_run( int $first, array $allowed, float $seconds ) {
	$missing = uwp_shaderbit_demo_missing();
	if ( $missing ) {
		return new WP_Error( 'uwp_shaderbit_demo', implode( ' ', $missing ), array( 'status' => 409 ) );
	}
	// Two windows or a second click must not make everything twice.
	require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
	if ( ! WP_Upgrader::create_lock( 'uwp_shaderbit_demo', 2 * MINUTE_IN_SECONDS ) ) {
		return new WP_Error( 'uwp_shaderbit_demo', 'The last step is still running. Wait two minutes and click again.', array( 'status' => 409 ) );
	}
	$locked  = true;
	$release = static function () use ( &$locked ) {
		if ( $locked ) {
			$locked = false;
			WP_Upgrader::release_lock( 'uwp_shaderbit_demo' );
		}
	};
	register_shutdown_function( $release ); // Also when the server stops the script.

	add_filter( 'wp_editor_set_quality', 'uwp_shaderbit_demo_quality', 10, 2 );
	add_filter( 'image_editor_output_format', 'uwp_shaderbit_demo_format' );
	add_filter( 'big_image_size_threshold', 'uwp_shaderbit_demo_width' );
	$made    = array();
	$collect = static function ( int $id, ?WP_Post $post = null, bool $update = false ) use ( &$made ) {
		if ( ! $update && 'revision' !== $post?->post_type ) {
			$made[] = $id;
			update_option( UWP_SHADERBIT_DEMO_MAKING, array( $id, time() ), false );
		}
	};
	add_action( 'save_post', $collect, 10, 3 );
	add_action( 'add_attachment', $collect ); // WordPress leaves pictures out of the other hook.
	try {
		$begin = microtime( true );
		$steps = uwp_shaderbit_demo_steps( $allowed );
		$total = count( $steps );
		uwp_shaderbit_demo_tidy();
		$next = $first;
		while ( $next < $total && microtime( true ) - $begin < $seconds ) {
			$steps[ $next++ ]();
			// The mark leaves with the first change, see inc/site-plan.php of the plugin.
			foreach ( $made as $id ) {
				update_post_meta( $id, UWP_SHADERBIT_SAMPLE, '1' );
			}
			if ( $made ) {
				$made = array();
				delete_option( UWP_SHADERBIT_DEMO_MAKING );
			}
		}
	} catch ( RuntimeException $error ) {
		return new WP_Error( 'uwp_shaderbit_demo', $error->getMessage(), array( 'status' => 500 ) );
	} finally {
		$release();
		remove_action( 'save_post', $collect );
		remove_action( 'add_attachment', $collect );
		remove_filter( 'wp_editor_set_quality', 'uwp_shaderbit_demo_quality' );
		remove_filter( 'image_editor_output_format', 'uwp_shaderbit_demo_format' );
		remove_filter( 'big_image_size_threshold', 'uwp_shaderbit_demo_width' );
	}
	return array(
		'next'  => $next,
		'total' => $total,
	);
}

/**
 * After a break one entry can be half done. It goes to the trash and is made again, unless somebody has changed it since.
 * A picture stays, uwp_shaderbit_demo_image() adds the sizes that are missing.
 */
function uwp_shaderbit_demo_tidy(): void {
	list( $id, $since ) = get_option( UWP_SHADERBIT_DEMO_MAKING, array( 0, 0 ) );
	$post               = $id ? get_post( $id ) : null;
	if ( $post && 'attachment' === $post->post_type ) {
		return;
	}
	if ( $post && strtotime( $post->post_modified_gmt . ' UTC' ) < $since + 2 * MINUTE_IN_SECONDS ) {
		wp_trash_post( $id );
	}
	delete_option( UWP_SHADERBIT_DEMO_MAKING );
}

/**
 * Lighter pictures for the demo only. WordPress saves smaller sizes with a higher quality than these photos need.
 */
function uwp_shaderbit_demo_quality( int $quality, string $mime_type ): int {
	return array(
		'image/webp' => 80,
		'image/avif' => 65,
	)[ $mime_type ] ?? $quality;
}

/**
 * The first picture spans the screen, and a sharp display needs twice its width.
 */
function uwp_shaderbit_demo_width(): int {
	return 3200;
}

function uwp_shaderbit_demo_format( array $formats ): array {
	if ( wp_image_editor_supports( array( 'mime_type' => 'image/avif' ) ) ) {
		$formats['image/webp'] = 'image/avif';
	}
	return $formats;
}

/**
 * Everything the demo consists of, in small steps that each do nothing the second time.
 *
 * @param string[] $allowed Keys of uwp_shaderbit_demo_changes().
 * @return callable[]
 */
function uwp_shaderbit_demo_steps( array $allowed ): array {
	$content = require __DIR__ . '/content.php';
	$credits = require __DIR__ . '/credits.php';
	$steps   = in_array( 'permalinks', $allowed, true ) ? array( 'uwp_shaderbit_demo_permalinks' ) : array(); // First, because menus and texts keep the addresses.
	$steps[] = static fn() => uwp_shaderbit_demo_details( $content['details'] );

	// The large photos name who took them, all others are on the page "Credits".
	foreach ( $content['images'] as $name => $alt ) {
		$credit  = in_array( $name, $content['credited'], true ) ? $credits[ $name ][0] : '';
		$steps[] = static fn() => uwp_shaderbit_demo_image( "$name.webp", $alt, $credit );
	}
	$steps[] = static fn() => uwp_shaderbit_demo_terms( $content );

	$images = static fn(): array => array_combine(
		array_keys( $content['images'] ),
		array_map( static fn( string $name ): int => uwp_shaderbit_demo_find( 'attachment', "shaderbit-$name" ), array_keys( $content['images'] ) )
	);
	foreach ( array( 'uwp_project', 'post', 'page' ) as $type ) {
		foreach ( $content[ $type ] as $slug => $entry ) {
			$steps[] = static fn() => uwp_shaderbit_demo_find( $type, $slug ) || uwp_shaderbit_demo_entry( $type, $slug, $entry, $images() );
		}
	}
	$steps[] = static fn() => uwp_shaderbit_demo_find( 'page', 'credits' ) || uwp_shaderbit_demo_credits( $images() );

	foreach ( array( 'main-menu', 'footer-office', 'footer-services' ) as $slug ) {
		$steps[] = static fn() => uwp_shaderbit_demo_find( 'wp_navigation', $slug ) || uwp_shaderbit_demo_menu( $slug, $content['menu'] );
	}
	$steps[] = static fn() => uwp_shaderbit_demo_find( 'wp_navigation', 'legal' ) || uwp_shaderbit_demo_legal( $content['legal'] );

	$changes = array(
		'front-page' => 'uwp_shaderbit_demo_front_page',
		'settings'   => 'uwp_shaderbit_demo_settings',
		'drafts'     => 'uwp_shaderbit_demo_drafts',
		'kreo-pulse' => 'uwp_shaderbit_demo_footer', // Only for the demo of UnleashWP, so no question offers it.
	);
	return array_merge( $steps, array_values( array_intersect_key( $changes, array_flip( $allowed ) ) ) );
}

/**
 * What the demo would change on this site, each with what is there now. Nothing of it happens without a yes.
 *
 * @return array<string, array{label: string, help: string}>
 */
function uwp_shaderbit_demo_changes(): array {
	$changes = array();
	$front   = 'page' === get_option( 'show_on_front' ) ? (int) get_option( 'page_on_front' ) : 0;
	if ( ! get_option( 'permalink_structure' ) ) {
		$changes['permalinks'] = array(
			'label' => 'Use readable addresses',
			'help'  => 'The links in the samples need them. An address like /?p=12 becomes /name-of-the-page/, and the old one still leads there.',
		);
	}
	if ( ! $front || uwp_shaderbit_demo_find( 'page', 'start' ) !== $front ) {
		$changes['front-page'] = array(
			'label' => 'Show the sample start page on the front page',
			'help'  => $front
				? sprintf( 'It takes the place of “%s”. That page stays, only its address changes.', uwp_shaderbit_demo_plain( get_the_title( $front ) ) )
				: 'It takes the place of your latest posts. They move to the page “Journal”.',
		);
	}
	if ( 'Elmward Architects' !== get_option( 'blogname' ) ) {
		$changes['settings'] = array(
			'label' => 'Use the name of the sample office',
			'help'  => sprintf(
				'The site title “%s” becomes “Elmward Architects”. The tagline and the site icon change too, and a list shows 9 posts per page.',
				uwp_shaderbit_demo_plain( get_option( 'blogname' ) )
			),
		);
	}
	$untouched = uwp_shaderbit_demo_untouched();
	if ( $untouched ) {
		$changes['drafts'] = array(
			'label' => 'Put the examples of WordPress away',
			'help'  => sprintf( 'Nobody has changed them yet: “%s”. Posts and pages become drafts, a menu goes to the trash.', uwp_shaderbit_demo_plain( implode( '”, “', array_map( 'get_the_title', $untouched ) ) ) ),
		);
	}
	return $changes;
}

/**
 * A title for a sentence instead of a page.
 */
function uwp_shaderbit_demo_plain( string $title ): string {
	return html_entity_decode( wp_strip_all_tags( $title ), ENT_QUOTES, 'UTF-8' );
}

/**
 * The post, the page and the menu every new WordPress makes by itself, as long as nobody has changed them.
 *
 * @return int[]
 */
function uwp_shaderbit_demo_untouched(): array {
	// Known by what the installation puts in, because the titles and addresses are in the language of the website.
	$hello  = get_comments(
		array(
			'post_id'      => 1,
			'author_email' => 'wapuu@wordpress.example',
			'count'        => true,
		)
	);
	$sample = get_post( 2 );
	$found  = array(
		$hello ? 1 : 0,
		$sample && 'page' === $sample->post_type && str_contains( $sample->post_content, '/wp-admin/' ) ? 2 : 0,
	);
	// Somebody may have opened the website already. WordPress then made a menu of all pages, which would win as the oldest.
	foreach ( get_posts( array( 'post_type' => 'wp_navigation' ) ) as $menu ) {
		if ( '<!-- wp:page-list /-->' === trim( $menu->post_content ) ) {
			$found[] = $menu->ID;
		}
	}
	return array_values(
		array_filter(
			$found,
			static function ( int $id ): bool {
				$post = $id ? get_post( $id ) : null;
				return $post && 'publish' === $post->post_status && $post->post_modified_gmt === $post->post_date_gmt;
			}
		)
	);
}

/**
 * Entries of this website that have the address of a sample. They stay, and that sample is left out.
 *
 * @return string[] Titles.
 */
function uwp_shaderbit_demo_kept(): array {
	$content = require __DIR__ . '/content.php';
	$content = array_intersect_key( $content, array_flip( array( 'uwp_project', 'post', 'page' ) ) );

	$content['page']['credits'] = array();
	$kept                       = array();
	foreach ( $content as $type => $entries ) {
		foreach ( array_keys( $entries ) as $slug ) {
			$id = uwp_shaderbit_demo_find( $type, $slug );
			if ( $id && ! metadata_exists( 'post', $id, UWP_SHADERBIT_SAMPLE ) ) {
				$kept[] = uwp_shaderbit_demo_plain( get_the_title( $id ) );
			}
		}
	}
	return $kept;
}

function uwp_shaderbit_demo_drafts(): void {
	foreach ( uwp_shaderbit_demo_untouched() as $id ) {
		if ( 'wp_navigation' === get_post_type( $id ) ) {
			wp_trash_post( $id );
			continue;
		}
		wp_update_post(
			array(
				'ID'          => $id,
				'post_status' => 'draft',
			)
		);
	}
}

function uwp_shaderbit_demo_front_page(): void {
	update_option( 'page_on_front', uwp_shaderbit_demo_find( 'page', 'start' ) );
	update_option( 'page_for_posts', uwp_shaderbit_demo_find( 'page', 'journal' ) );
	update_option( 'show_on_front', 'page' );
}

function uwp_shaderbit_demo_permalinks(): void {
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/misc.php';
	$GLOBALS['wp_rewrite']->set_permalink_structure( '/%postname%/' );
	flush_rewrite_rules(); // Writes .htaccess, where the server has one.
	// With plain links WordPress leaves out the rules of the post types, so the next request builds them again.
	delete_option( 'rewrite_rules' );
}

/**
 * Site title, icon and tagline. No ability covers these.
 */
function uwp_shaderbit_demo_settings(): void {
	update_option( 'site_icon', uwp_shaderbit_demo_image( 'icon.png', 'Elmward Architects' ) );
	update_option( 'blogdescription', 'Drawn in Berlin, built to be repaired.' );
	update_option( 'posts_per_page', 9 );
	update_option( 'blogname', 'Elmward Architects' ); // Last, because uwp_shaderbit_demo_changes() looks at it.
}

/**
 * Fills the page "Company details" where it is empty. Once the start page is there, the details belong to the owner of the website.
 */
function uwp_shaderbit_demo_details( array $details ): void {
	$empty = array_filter( $details, static fn( string $key ): bool => ! get_option( "uwp_shaderbit_$key" ), ARRAY_FILTER_USE_KEY );
	if ( $empty && ! uwp_shaderbit_demo_find( 'page', 'start' ) ) {
		uwp_shaderbit_demo_ability(
			'update-options-values',
			array(
				'page'   => 'uwp-shaderbit',
				'values' => $empty,
			)
		);
	}
}

/**
 * Topics and services. No ability writes terms.
 */
function uwp_shaderbit_demo_terms( array $content ): void {
	foreach ( $content['topics'] as $name => $description ) {
		if ( ! term_exists( $name, 'category' ) ) {
			wp_insert_term( $name, 'category', array( 'description' => $description ) );
		}
	}
	foreach ( $content['services'] as $slug => list( $name, $description ) ) {
		if ( ! term_exists( $slug, 'uwp_service' ) ) {
			wp_insert_term(
				$name,
				'uwp_service',
				array(
					'slug'        => $slug,
					'description' => $description,
				)
			);
		}
	}
}

/**
 * The footer of the theme with the line about Kreo Pulse, which is off for everybody else.
 */
function uwp_shaderbit_demo_footer(): void {
	if ( uwp_shaderbit_demo_find( 'wp_template_part', 'footer' ) ) {
		return;
	}
	$blocks  = resolve_pattern_blocks( parse_blocks( '<!-- wp:pattern {"slug":"uwp-shaderbit/footer"} /-->' ) );
	$content = str_replace( '<!-- wp:uwp-shaderbit/credit /-->', '<!-- wp:uwp-shaderbit/credit {"show_kreo_pulse":true} /-->', serialize_blocks( $blocks ), $count );
	if ( 1 !== $count ) {
		throw new RuntimeException( 'The footer has no credit line.' );
	}
	$id = wp_insert_post(
		array(
			'post_type'    => 'wp_template_part',
			'post_status'  => 'publish',
			'post_title'   => 'Footer',
			'post_name'    => 'footer',
			'post_content' => wp_slash( $content ),
		)
	);
	wp_set_object_terms( $id, get_stylesheet(), 'wp_theme' );
	wp_set_object_terms( $id, 'footer', 'wp_template_part_area' );
}

/**
 * Calls an ability of Easy Fields and stops the setup when it refuses.
 *
 * @throws RuntimeException When the ability answers with an error.
 */
function uwp_shaderbit_demo_ability( string $name, array $input ): array {
	$result = wp_get_ability( "easy-fields/$name" )->execute( $input );
	if ( is_wp_error( $result ) ) {
		throw new RuntimeException( "$name: " . $result->get_error_message() . ' ' . wp_json_encode( $result->get_error_data() ) ); // phpcs:ignore WordPress.Security.EscapeOutput.ExceptionNotEscaped -- printed with esc_html() or on the command line.
	}
	$refused = array_filter( array( $result['errors'] ?? array(), $result['rejected'] ?? array() ) );
	if ( $refused ) {
		throw new RuntimeException( "$name: " . wp_json_encode( $refused ) ); // phpcs:ignore WordPress.Security.EscapeOutput.ExceptionNotEscaped -- printed with esc_html() or on the command line.
	}
	return $result;
}

function uwp_shaderbit_demo_find( string $type, string $slug ): int {
	$found = get_posts(
		array(
			'post_type'   => $type,
			'name'        => $slug,
			'post_status' => 'any',
			'fields'      => 'ids',
			'numberposts' => 1,
		)
	);
	return (int) ( $found[0] ?? 0 );
}

function uwp_shaderbit_demo_image( string $name, string $alt, string $credit = '' ): int {
	$id = uwp_shaderbit_demo_find( 'attachment', 'shaderbit-' . pathinfo( $name, PATHINFO_FILENAME ) );
	if ( $id && get_option( UWP_SHADERBIT_DEMO_MAKING, array( 0 ) )[0] !== $id ) {
		return $id;
	}
	if ( $id ) {
		require_once ABSPATH . 'wp-admin/includes/image.php';
		wp_update_image_subsizes( $id );
		update_post_meta( $id, '_wp_attachment_image_alt', $alt );
		delete_option( UWP_SHADERBIT_DEMO_MAKING );
	} else {
		// phpcs:disable WordPress.PHP.DiscouragedPHPFunctions, WordPress.WP.AlternativeFunctions -- a local file, sent as the ability takes it.
		$result = uwp_shaderbit_demo_ability(
			'import-media',
			array(
				'data'     => base64_encode( file_get_contents( __DIR__ . "/images/$name" ) ),
				'filename' => "shaderbit-$name",
				'alt'      => $alt,
			)
		);
		// phpcs:enable
		$id = (int) $result['id'];
	}
	if ( '' !== $credit ) {
		update_post_meta( $id, 'uwp_credit', $credit );
	}
	update_post_meta( $id, UWP_SHADERBIT_SAMPLE, '1' );
	return $id;
}

/**
 * Builds one page, post or project. "@name" in a value stands for the picture of that name.
 */
function uwp_shaderbit_demo_entry( string $type, string $slug, array $entry, array $images ): void {
	array_walk_recursive(
		$entry,
		static function ( &$value ) use ( $images ) {
			if ( is_string( $value ) && str_starts_with( $value, '@' ) ) {
				$value = $images[ substr( $value, 1 ) ];
			}
		}
	);
	$styles = array();
	$blocks = array();
	foreach ( $entry['blocks'] ?? array() as $block ) {
		$styles[] = array(
			'className' => empty( $block['style'] ) ? '' : 'is-style-section-' . $block['style'],
			'anchor'    => $block['anchor'] ?? '',
		);
		unset( $block['style'], $block['anchor'] ); // The abilities refuse both, uwp_shaderbit_demo_dress() adds them.
		$blocks[] = $block;
	}

	$input  = array(
		'title'     => $entry['title'],
		'slug'      => $slug,
		'post_type' => $type,
		'status'    => 'publish',
	);
	$input += array_filter(
		array(
			'fields' => $entry['fields'] ?? array(),
			'blocks' => $blocks,
		)
	);
	$id     = (int) uwp_shaderbit_demo_ability( 'build-page', $input )['post_id'];

	// The abilities know no excerpt, date, order, featured image or terms.
	$content = uwp_shaderbit_demo_dress( get_post( $id )->post_content, $styles );
	if ( ! empty( $entry['gallery'] ) ) {
		$content .= "\n\n" . uwp_shaderbit_gallery( $entry['gallery']['title'], $entry['gallery']['images'] );
	}
	$date = $entry['date'] ?? current_time( 'mysql' );
	wp_update_post(
		array(
			'ID'            => $id,
			'post_excerpt'  => $entry['excerpt'] ?? '',
			'post_date'     => $date,
			'post_date_gmt' => get_gmt_from_date( $date ),
			'menu_order'    => $entry['order'] ?? 0,
			'post_content'  => wp_slash( $content ),
		)
	);
	if ( ! empty( $entry['image'] ) ) {
		set_post_thumbnail( $id, $entry['image'] );
	}
	if ( ! empty( $entry['services'] ) ) {
		wp_set_object_terms( $id, $entry['services'], 'uwp_service' );
	}
	// A name that does not exist yet becomes a new category.
	if ( ! empty( $entry['topic'] ) ) {
		wp_set_object_terms( $id, $entry['topic'], 'category' );
	}
}

/**
 * The page "Credits" in blocks of WordPress, so everybody can change it in the editor. The abilities build no groups.
 */
function uwp_shaderbit_demo_credits( array $images ): void {
	$link = static fn( string $url, string $text ): string => sprintf( '<a href="%s" target="_blank" rel="noopener">%s</a>', esc_url( $url ), esc_html( $text ) );
	// Who published it, and under which license.
	$places = array(
		'wordpress.org'         => array( 'WordPress Photo Directory', $link( 'https://creativecommons.org/publicdomain/zero/1.0/', 'CC0 1.0' ) ),
		'commons.wikimedia.org' => array( 'Wikimedia Commons', $link( 'https://creativecommons.org/publicdomain/zero/1.0/', 'CC0 1.0' ) ),
		'unsplash.com'          => array( 'Unsplash', $link( 'https://unsplash.com/license', 'Unsplash License' ) ),
	);
	$title  = static fn( string $text ): string => "<!-- wp:heading {\"className\":\"uwp-title uwp-title\\u002d\\u002dsection\"} -->\n<h2 class=\"wp-block-heading uwp-title uwp-title--section\">$text</h2>\n<!-- /wp:heading -->\n\n";
	$text   = static fn( string $html ): string => "<!-- wp:paragraph -->\n<p>$html</p>\n<!-- /wp:paragraph -->\n\n";
	$part   = static fn( string $inner ): string => "<!-- wp:group {\"align\":\"wide\",\"style\":{\"spacing\":{\"blockGap\":\"2rem\",\"padding\":{\"top\":\"var:preset|spacing|50\"}}},\"layout\":{\"type\":\"constrained\",\"justifyContent\":\"left\"}} -->\n<div class=\"wp-block-group alignwide\" style=\"padding-top:var(--wp--preset--spacing--50)\">$inner</div>\n<!-- /wp:group -->\n\n";
	$cards  = array(
		'photo'  => '',
		'person' => '',
	);
	foreach ( require __DIR__ . '/credits.php' as $name => list( $by, $source ) ) {
		$kind                    = str_starts_with( $name, 'person-' ) ? 'person' : 'photo';
		list( $place, $license ) = $places[ wp_parse_url( $source, PHP_URL_HOST ) ];
		$cards[ $kind ]         .= sprintf(
			'<!-- wp:media-text {"mediaId":%1$d,"mediaType":"image","mediaWidth":35,"isStackedOnMobile":false,"className":"is-style-credit"} -->
<div class="wp-block-media-text is-style-credit" style="grid-template-columns:35%% auto"><figure class="wp-block-media-text__media"><img src="%2$s" alt="%3$s" class="wp-image-%1$d size-full"/></figure><div class="wp-block-media-text__content"><!-- wp:paragraph -->
<p><strong>%4$s</strong><br>%5$s<br>%6$s</p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:media-text -->

',
			$images[ $name ],
			esc_url( (string) wp_get_attachment_image_url( $images[ $name ], 'medium' ) ),
			esc_attr( (string) get_post_meta( $images[ $name ], '_wp_attachment_image_alt', true ) ),
			esc_html( $by ),
			$link( $source, $place ),
			$license
		);
	}
	$grid = static fn( string $cards ): string => "<!-- wp:group {\"align\":\"wide\",\"layout\":{\"type\":\"grid\",\"minimumColumnWidth\":\"20rem\"}} -->\n<div class=\"wp-block-group alignwide\">$cards</div>\n<!-- /wp:group -->\n\n";
	$font = $link( 'https://github.com/Instrument/instrument-sans', 'Instrument Sans' ) . ' by The Instrument Sans Project Authors, used under the ' . $link( 'https://openfontlicense.org/', 'SIL Open Font License 1.1' ) . '. The file is stored on this website, so no other server is asked.';
	$id   = wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => 'Credits',
			'post_name'    => 'credits',
			'post_excerpt' => 'Every photo on this website was made by somebody. Here you find their names, the places where we found the pictures and the licenses.',
			'post_content' => wp_slash(
				$part( $title( 'Photos' ) . $text( 'Elmward Architects and all of its projects are invented. The photos show real buildings and rooms that other people designed.' ) . $grid( $cards['photo'] ) )
				. $part( $title( 'Portraits' ) . $text( 'The names and jobs of our team are invented. They have nothing to do with the people in these pictures.' ) . $grid( $cards['person'] ) )
				. $part( $title( 'Font' ) . $text( $font ) )
			),
		),
		true
	);
	if ( is_wp_error( $id ) ) {
		throw new RuntimeException( 'credits: ' . $id->get_error_message() ); // phpcs:ignore WordPress.Security.EscapeOutput.ExceptionNotEscaped -- printed with esc_html() or on the command line.
	}
}

/**
 * Sets the colors and anchors of the sections, which build-page refuses.
 */
function uwp_shaderbit_demo_dress( string $content, array $styles ): string {
	$blocks = array_values( array_filter( parse_blocks( $content ), static fn( $block ) => null !== $block['blockName'] ) );
	foreach ( $blocks as $index => &$block ) {
		$block['attrs'] += array_filter( $styles[ $index ] ?? array() );
	}
	return serialize_blocks( $blocks );
}

/**
 * The menus by slug, the main menu first: a menu block without a choice shows the oldest one.
 */
function uwp_shaderbit_demo_menus( array $services ): array {
	$page     = static function ( string $slug, array $children = array() ): array {
		$id = uwp_shaderbit_demo_find( 'page', $slug );
		return array_filter(
			array(
				'title'    => get_the_title( $id ),
				'post_id'  => $id,
				'children' => $children,
			)
		);
	};
	$projects = array(
		'title' => 'Projects',
		'url'   => get_post_type_archive_link( 'uwp_project' ),
	);
	$ways     = array_map(
		static fn( string $title ): array => array(
			'title' => $title,
			'url'   => home_url( '/services/#' . sanitize_title( $title ) ),
		),
		array_keys( $services )
	);
	$people   = array(
		'title' => 'The people',
		'url'   => home_url( '/about/#people' ),
	);
	return array(
		'main-menu'       => array(
			'name'  => 'Main menu',
			'items' => array( $projects, $page( 'services', $ways ), $page( 'about', array( $people, $page( 'journal' ) ) ), $page( 'contact' ) ),
		),
		'footer-office'   => array(
			'name'  => 'Footer office',
			'items' => array( $projects, $page( 'about' ), $page( 'journal' ), $page( 'contact' ) ),
		),
		'footer-services' => array(
			'name'  => 'Footer services',
			'items' => $ways,
		),
	);
}

function uwp_shaderbit_demo_menu( string $slug, array $services ): void {
	uwp_shaderbit_demo_ability( 'set-menu', uwp_shaderbit_demo_menus( $services )[ $slug ] );
	uwp_shaderbit_demo_describe( $slug, $services );
}

/**
 * Adds a short line to the links of a submenu, which set-menu cannot.
 */
function uwp_shaderbit_demo_describe( string $slug, array $lines ): void {
	$lines += array(
		'The people' => 'Six architects and makers',
		'Journal'    => 'What we learn on site',
	);
	$menu   = get_post( uwp_shaderbit_demo_find( 'wp_navigation', $slug ) );
	$blocks = parse_blocks( $menu->post_content );
	foreach ( $blocks as &$block ) {
		foreach ( $block['innerBlocks'] as &$link ) {
			$link['attrs']['description'] = $lines[ $link['attrs']['label'] ] ?? '';
		}
	}
	wp_update_post(
		array(
			'ID'           => $menu->ID,
			'post_content' => wp_slash( serialize_blocks( $blocks ) ),
		)
	);
}

/**
 * The small menu in the footer. The theme finds it by its slug.
 */
function uwp_shaderbit_demo_legal( array $links ): void {
	$blocks = '';
	foreach ( $links as $label => $url ) {
		$blocks .= get_comment_delimited_block_content(
			'core/navigation-link',
			array(
				'label'         => $label,
				'url'           => $url,
				'kind'          => 'custom',
				'opensInNewTab' => true,
				'rel'           => 'noopener',
			),
			''
		);
	}
	$credits = uwp_shaderbit_demo_find( 'page', 'credits' );
	$blocks .= get_comment_delimited_block_content(
		'core/navigation-link',
		array(
			'label' => 'Credits',
			'url'   => get_permalink( $credits ),
			'type'  => 'page',
			'id'    => $credits,
			'kind'  => 'post-type',
		),
		''
	);
	wp_insert_post(
		array(
			'post_type'    => 'wp_navigation',
			'post_status'  => 'publish',
			'post_title'   => 'Legal',
			'post_name'    => 'legal',
			'post_content' => wp_slash( $blocks ),
		)
	);
}

if ( ! defined( 'UWP_SHADERBIT_DEMO_NO_RUN' ) ) {
	// WP-CLI hands the words behind the file over as $args.
	$uwp_shaderbit_demo_args    = $args ?? array();
	$uwp_shaderbit_demo_unknown = array_diff( $uwp_shaderbit_demo_args, UWP_SHADERBIT_DEMO_ALL, array( 'all', 'kreo-pulse' ) );
	if ( $uwp_shaderbit_demo_unknown ) {
		WP_CLI::error( 'Unknown: ' . implode( ', ', $uwp_shaderbit_demo_unknown ) . '. Use ' . implode( ', ', UWP_SHADERBIT_DEMO_ALL ) . ' or all.' );
	}
	$uwp_shaderbit_demo_missing = uwp_shaderbit_demo_missing();
	foreach ( $uwp_shaderbit_demo_missing ? array() : uwp_shaderbit_demo_kept() as $uwp_shaderbit_demo_title ) {
		WP_CLI::log( "Stays as it is, the sample with this address is left out: $uwp_shaderbit_demo_title" );
	}
	$uwp_shaderbit_demo_result = uwp_shaderbit_demo_setup( uwp_shaderbit_demo_allowed( $uwp_shaderbit_demo_args ) );
	if ( is_wp_error( $uwp_shaderbit_demo_result ) ) {
		WP_CLI::error( $uwp_shaderbit_demo_result->get_error_message() );
	}
	foreach ( uwp_shaderbit_demo_changes() as $uwp_shaderbit_demo_key => $uwp_shaderbit_demo_change ) {
		WP_CLI::log( "Not done, add \"$uwp_shaderbit_demo_key\" for it: {$uwp_shaderbit_demo_change['label']}. {$uwp_shaderbit_demo_change['help']}" );
	}
	WP_CLI::success( 'The demo is ready.' );
}
