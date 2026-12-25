<?php
/**
 * Run inside WordPress: wp --url=<site> eval-file tests/site.php
 * With --skip-plugins=easy-fields it checks that visitors see the same without the plugin.
 *
 * @package shaderbit-dev
 */

// phpcs:disable WordPress.Security.EscapeOutput, WordPress.WP.GlobalVariablesOverride, WordPress.NamingConventions.PrefixAllGlobals

$failed = 0;
$check  = static function ( bool $ok, string $what ) use ( &$failed ) {
	if ( ! $ok ) {
		++$failed;
		echo "FAIL $what\n";
	}
};
$plugin = defined( 'EASY_FIELDS_VERSION' );
$render = static fn( string $name, array $values = array(), array $context = array() ): string => ( new WP_Block(
	array(
		'blockName'    => "uwp-shaderbit/$name",
		'attrs'        => $values,
		'innerBlocks'  => array(),
		'innerHTML'    => '',
		'innerContent' => array(),
	),
	$context
) )->render();

// Every block stands on the page, with or without Easy Fields.
foreach ( glob( WP_PLUGIN_DIR . '/shaderbit-dev-blocks/blocks/*/block.php' ) as $file ) {
	$name = ( include $file )['name'] ?? '';
	$check( '' === $name || WP_Block_Type_Registry::get_instance()->is_registered( $name ), "$name is registered" );
}
$house = get_posts( array( 'post_type' => 'uwp_project' ) )[0];
foreach ( array(
	'page-intro'    => '<h1 ',
	'project-intro' => '<h1 ',
	'project-list'  => '<img ',
	'hero'          => 'style-handle',
) as $name => $part ) {
	$html = 'hero' === $name ? implode( ' ', WP_Block_Type_Registry::get_instance()->get_registered( 'uwp-shaderbit/hero' )->style_handles ?? array() ) : $render( $name, array(), array( 'postId' => $house->ID ) );
	$check( str_contains( $html, 'hero' === $name ? 'uwp-shaderbit-hero-style' : $part ), "$name has its content and its look" );
}

// Projects: the status nobody clicked, a month in every time zone, and a list in which one project is gone.
$fresh = wp_insert_post(
	array(
		'post_type'   => 'uwp_project',
		'post_status' => 'publish',
		'post_title'  => 'Fresh project',
	)
);
$check( in_array( $fresh, wp_list_pluck( uwp_shaderbit_projects( array( 'status' => 'done' ) ), 'ID' ), true ), 'a project whose status nobody changed counts as finished' );
$check( ! in_array( $fresh, wp_list_pluck( uwp_shaderbit_projects( array( 'status' => 'site' ) ), 'ID' ), true ), 'it is not under construction' );
$check( '' !== uwp_shaderbit_project( get_post( $fresh ) )['status'], 'its page says so' );
$every = wp_list_pluck( uwp_shaderbit_projects( array() ), 'ID' );
$check(
	count( $every ) === count(
		uwp_shaderbit_projects(
			array(
				'source' => 'picked',
				'picked' => $every,
				'count'  => 1,
				'status' => 'site',
			)
		)
	),
	'number and status of another source do not shorten a list chosen by hand'
);
foreach ( array( 'up', 'down' ) as $direction ) {
	$sorted = wp_list_pluck(
		uwp_shaderbit_projects(
			array(
				'orderby'   => 'area',
				'direction' => $direction,
			)
		),
		'ID'
	);
	$areas  = array_filter( array_map( static fn( int $id ): int => (int) get_post_meta( $id, 'uwp_shaderbit_area', true ), $sorted ) );
	$right  = $areas;
	'up' === $direction ? sort( $right ) : rsort( $right );
	$check( end( $sorted ) === $fresh && count( $sorted ) === count( $every ) && array_values( $areas ) === $right, "a project without an area comes last, sorted $direction" );
}
$largest = array(
	'orderby'   => 'area',
	'direction' => 'down',
	'count'     => 2,
);
$check( array_slice( $sorted, 0, 2 ) === wp_list_pluck( uwp_shaderbit_projects( $largest ), 'ID' ), 'the two largest projects are the first two of all' );
// One query for the pictures of a list, not two for each.
wp_cache_flush();
$listed  = uwp_shaderbit_projects( array() );
$queries = $GLOBALS['wpdb']->num_queries;
$render( 'project-list' );
$check( $GLOBALS['wpdb']->num_queries - $queries < count( $listed ), 'the pictures of the projects load together, ' . ( $GLOBALS['wpdb']->num_queries - $queries ) . ' queries' );
update_post_meta( $fresh, 'uwp_shaderbit_status', 'site' );
update_post_meta( $fresh, 'uwp_shaderbit_opens', '2027-05-01' );
$zone = static fn(): string => 'America/Los_Angeles';
add_filter( 'pre_option_timezone_string', $zone );
$check( str_contains( uwp_shaderbit_project( get_post( $fresh ) )['opens'], (string) $GLOBALS['wp_locale']->get_month( 5 ) ), 'the first of May is in May west of Greenwich' );
remove_filter( 'pre_option_timezone_string', $zone );
$check(
	str_contains(
		$render(
			'project-list',
			array(
				'source' => 'picked',
				'picked' => array( (string) $house->ID, '999999' ),
			)
		),
		esc_html( $house->post_title )
	),
	'a chosen project stays when another one is gone'
);
$check(
	! str_contains(
		$render(
			'project-list',
			array(
				'source'  => 'service',
				'service' => 'gone',
			)
		),
		'Fresh project'
	),
	'a service that is gone does not show all projects'
);
wp_delete_post( $fresh, true );

// Small things around the pages.
$links = apply_filters( 'render_block_core/paragraph', '<p><a href="/a">A</a> <a href="/b" target="_blank">B</a> <a href="/c">C</a></p>', array() ); // phpcs:ignore WordPress.NamingConventions -- a filter of WordPress.
$check( 1 === substr_count( $links, 'screen-reader-text' ) && str_contains( $links, 'B<span' ), 'only the link with a new tab says so' );
$check( array( 1, 2 ) === uwp_shaderbit_skip_shown_posts( array( 'post__not_in' => array( 1, 2 ) ) )['post__not_in'], 'a list keeps the posts it leaves out itself' );
$GLOBALS['wp_query']->is_archive = true;
$GLOBALS['wp_query']->posts      = array( $house );
$check( array( 1, $house->ID ) === uwp_shaderbit_skip_shown_posts( array( 'post__not_in' => array( 1 ) ) )['post__not_in'], 'and adds what the page shows' );
wp_reset_query(); // phpcs:ignore WordPress.WP.DiscouragedFunctions.wp_reset_query_wp_reset_query
$none = static fn() => (object) array( 'publish' => 0 );
add_filter( 'wp_count_posts', $none );
$check( '' === trim( do_blocks( '<!-- wp:pattern {"slug":"uwp-shaderbit/journal"} /-->' ) ), 'without a post there is no heading of the journal' );
remove_filter( 'wp_count_posts', $none );
$check( '' !== trim( do_blocks( '<!-- wp:pattern {"slug":"uwp-shaderbit/journal"} /-->' ) ), 'with posts there is one' );
$before = wp_increase_content_media_count( 0 );
$render( 'hero', array( 'title' => 'No picture' ) );
$check( wp_increase_content_media_count( 0 ) === $before, 'a hero without a picture leaves the first place to the next one' );
$render(
	'hero',
	array(
		'title' => 'Picture',
		'image' => get_post_thumbnail_id( $house ),
	)
);
$check( wp_increase_content_media_count( 0 ) > $before, 'a hero with a picture takes it' );
$sign  = static fn(): string => 'A &amp; B';
$width = static fn(): int => preg_match( '/viewBox="0 0 (\d+)/', $render( 'wordmark' ), $found ) ? (int) $found[1] : 0;
add_filter( 'pre_option_blogname', $sign );
$check( 227 === $width(), 'an ampersand is one letter wide, ' . $width() );
remove_filter( 'pre_option_blogname', $sign );

// Stored attributes may have any shape. Whatever an author writes there, the page stays up for everybody else.
$survives = static function ( callable $show, string $what ) use ( $check ) {
	try {
		$show();
	} catch ( Throwable $error ) {
		// WordPress itself may fail over a wrong shape. Ours is what one of our files began.
		$files = array( $error->getFile(), ...array_column( $error->getTrace(), 'file' ) );
		$check( ! preg_grep( '#shaderbit-dev(?!.*/tests/)#', $files ), "$what: " . $error->getMessage() );
	}
};
$shapes   = array(
	'x',
	array( 'x' ),
	array(
		'url'   => array( 'x' ),
		'title' => array( 'x' ),
	),
	7,
	true,
);
foreach ( glob( WP_PLUGIN_DIR . '/shaderbit-dev-blocks/blocks/*/block.php' ) as $file ) {
	$block  = include $file;
	$fields = array_filter( $block['easy_fields'] ?? array(), static fn( array $field ): bool => 'tab' !== $field['type'] );
	$filled = array_map(
		static fn( array $field ) => match ( $field['type'] ) {
		'image' => (int) get_post_thumbnail_id( $house ),
		'link', 'url' => home_url( '/' ),
		'true_false' => true,
		default => $field['default'] ?? 'x',
		},
		$fields
	);
	foreach ( isset( $block['name'] ) ? array_keys( $fields ) : array() as $name ) {
		foreach ( $shapes as $shape ) {
			$survives( static fn() => $render( basename( $block['name'] ), array( $name => $shape ) + $filled ), "{$block['name']} $name as " . wp_json_encode( $shape ) );
		}
	}
}
$keys = array( 'className', 'badge', 'label', 'url', 'id', 'mediaId', 'icon', 'ariaLabel', 'questions', 'text', 'image', 'title', 'metadata' );
foreach ( array( 'paragraph', 'image', 'media-text', 'cover', 'icon', 'accordion', 'breadcrumbs', 'navigation', 'navigation-link', 'navigation-submenu', 'post-featured-image', 'group' ) as $name ) {
	$odd = array( array( 'metadata' => array( 'bindings' => 'x' ) ), array( 'metadata' => array( 'bindings' => array( 'content' => 'x' ) ) ) );
	foreach ( array( 'x', array( 'key' => array( 'x' ) ), 7 ) as $args ) {
		$odd[] = array(
			'metadata' => array(
				'bindings' => array(
					'content' => array(
						'source' => 'uwp-shaderbit/detail',
						'args'   => $args,
					),
				),
			),
		);
	}
	$odd[] = array( 'metadata' => array( 'bindings' => array( 'content' => array( 'source' => array( 'x' ) ) ) ) );
	foreach ( $keys as $key ) {
		foreach ( $shapes as $shape ) {
			$odd[] = array( $key => $shape );
		}
	}
	foreach ( $odd as $attributes ) {
		$content = '<div class="wp-block"><figure><a href="#"><span class="wp-block-navigation-item__label">x</span></a></figure></div>';
		$survives( static fn() => do_blocks( get_comment_delimited_block_content( "core/$name", $attributes, $content ) ), "core/$name " . wp_json_encode( $attributes ) );
	}
}

// A row of buttons has two to four short words, or it breaks in the sidebar. Everything longer is a radio field.
$rows = $plugin ? array_merge( uwp_shaderbit_project_fields(), ...array_map( static fn( $file ) => array_values( ( require $file )['easy_fields'] ?? array() ), glob( WP_PLUGIN_DIR . '/shaderbit-dev-blocks/blocks/*/block.php' ) ) ) : array();
foreach ( $rows as $field ) {
	$words = 'button_group' === $field['type'] ? array_map( 'wp_strip_all_tags', $field['choices'] ) : array();
	$check( count( $words ) < 5 && ! preg_grep( '/\s|.{11}/', $words ), 'a row of buttons is too long: ' . implode( ', ', $words ) );
}

// All fields of a block are in one place: up to four in the sidebar, up to twelve short ones in the block, all others in a window.
foreach ( $plugin ? glob( WP_PLUGIN_DIR . '/shaderbit-dev-blocks/blocks/*/block.php' ) : array() as $file ) {
	$block  = include $file;
	$types  = array_column( $block['easy_fields'] ?? array(), 'type' );
	$fields = array_diff( $types, array( 'tab', 'accordion', 'message' ) );
	$mode   = match ( true ) {
		count( $fields ) < 5 => 'sidebar',
		count( $fields ) > 12 || array_intersect( $types, array( 'tab', 'image', 'link' ) ) => 'panel',
		default => 'inline',
	};
	$check( ! $fields || ( $block['edit_mode'] ?? 'sidebar' ) === $mode, basename( dirname( $file ) ) . ' has ' . count( $fields ) . " fields and belongs into $mode" );
}

// The strip at the top of a page keeps the chosen part of its picture.
$page = wp_insert_post(
	array(
		'post_title' => 'Focus',
		'post_type'  => 'page',
	)
);
foreach ( array(
	'top'    => ' uwp-media--top',
	'bottom' => ' uwp-media--bottom',
	'middle' => '',
	'x"><b>' => '',
) as $focus => $class ) {
	update_post_meta( $page, 'uwp_shaderbit_focus', $focus );
	$check( uwp_shaderbit_focus_class( $page ) === $class, "a picture keeps its part in view: $focus" );
}
wp_delete_post( $page, true );

// The credit of a picture: what is stored, where it is shown, and what the file says about AI.
$folder  = wp_upload_dir();
$pixel   = base64_decode( 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==' ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions -- a picture of one pixel.
$source  = 'http://cv.iptc.org/newscodes/digitalsourcetype/';
$picture = static function ( string $extra ) use ( $folder, $pixel ): int {
	$file = $folder['path'] . '/' . wp_unique_filename( $folder['path'], 'uwp-credit-test.png' );
	file_put_contents( $file, $pixel . $extra ); // phpcs:ignore WordPress.WP.AlternativeFunctions -- a test file, deleted below.
	return wp_insert_attachment( array( 'post_mime_type' => 'image/png' ), $file );
};
foreach ( array(
	$source . 'trainedAlgorithmicMedia'              => 'generated',
	$source . 'compositeWithTrainedAlgorithmicMedia' => 'modified',
	$source . 'digitalCapture'                       => '',
	'trainedAlgorithmicMedia'                        => '',
) as $words => $ai ) {
	$made = $picture( $words );
	$check( get_post_meta( $made, 'uwp_credit_ai', true ) === $ai, "a file that says $words" );
	wp_delete_attachment( $made, true );
}
// A large file is not read as a whole, the words stand near its start or its end.
foreach ( array(
	'start'  => array( 0, 'generated' ),
	'middle' => array( 1536, '' ),
	'end'    => array( 3071, 'generated' ),
) as $place => list( $before, $ai ) ) {
	$made = $picture( str_repeat( ' ', $before * KB_IN_BYTES ) . $source . 'trainedAlgorithmicMedia' . str_repeat( ' ', ( 3072 - $before ) * KB_IN_BYTES ) );
	$check( get_post_meta( $made, 'uwp_credit_ai', true ) === $ai, "a large file with the words at the $place" );
	wp_delete_attachment( $made, true );
}
$photo = $picture( '' );
$save  = static fn( array $values ) => apply_filters( 'attachment_fields_to_save', array( 'ID' => $photo ), $values );
$check( '' === uwp_shaderbit_credit( $photo ), 'a picture without a credit has no sign' );
$save(
	array(
		'uwp_credit'    => 'Mara <script>alert(1)</script>"Lindt',
		'uwp_credit_ai' => 'invented',
	)
);
$check( '' === get_post_meta( $photo, 'uwp_credit_ai', true ), 'a wrong word is not stored' );
$sign = uwp_shaderbit_credit( $photo );
$check( str_contains( $sign, 'Photo: Mara &quot;Lindt' ) && ! str_contains( $sign, 'script' ) && ! str_contains( $sign, '<a ' ) && ! str_contains( $sign, '__ai' ), 'a credit is only words' );
$check( '' === uwp_shaderbit_credit( $photo, true ), 'a tile has no button' );
$save( array( 'uwp_credit_ai' => 'modified' ) );
$sign = uwp_shaderbit_credit( $photo );
$check( str_contains( $sign, 'Mara' ) && str_contains( $sign, 'ai-modified.svg" alt="AI modified"' ), 'only what was sent is changed' );
$tile = uwp_shaderbit_credit( $photo, true );
$check( str_contains( $tile, '__ai' ) && ! str_contains( $tile, '<button' ) && ! str_contains( $tile, '<a ' ), 'the sign for AI stands on a tile, nothing else' );
$image  = static fn( string $inner, string $attrs = '' ): string => do_blocks( sprintf( '<!-- wp:image {"id":%1$d%3$s} --><figure class="wp-block-image">%2$s</figure><!-- /wp:image -->', $photo, $inner, $attrs ) );
$check( str_contains( $image( '<img src="a.png" alt=""/>' ), '__sign' ), 'an image of WordPress has the sign' );
$linked = $image( '<a href="/"><img src="a.png" alt=""/></a>' );
$check( ! str_contains( $linked, '<button' ) && strpos( $linked, '</a>' ) < strpos( $linked, '__ai' ), 'nothing stands inside the link of an image' );
$check( (bool) preg_match( '#Stairs Photo: Mara &quot;Lindt <img [^>]*ai-modified[^>]*></figcaption>#', $image( '<img src="a.png" alt=""/><figcaption class="wp-element-caption">Stairs</figcaption>' ) ), 'a caption names the credit' );
$save(
	array(
		'uwp_credit'    => '',
		'uwp_credit_ai' => '',
	)
);
$check( ! array_filter( array_keys( get_post_meta( $photo ) ), static fn( string $key ): bool => str_starts_with( $key, 'uwp_credit' ) ), 'an empty credit leaves nothing' );
wp_delete_attachment( $photo, true );
// The signs are pictures of words. As an icon they need a name, all other icons stay silent.
foreach ( array(
	'ai-labels/ai'                 => 'AI',
	'ai-labels/ai-generated-light' => 'AI generated',
	'ai-labels/ai-modified'        => 'AI modified',
	'uwp-shaderbit/tree'           => '',
) as $icon => $name ) {
	$svg = do_blocks( '<!-- wp:icon {"icon":"' . $icon . '"} /-->' );
	$check( str_contains( $svg, '<svg' ) && ( '' === $name ? ! str_contains( $svg, 'aria-label' ) : str_contains( $svg, "aria-label=\"$name\"" ) ), "the icon $icon says: $name" );
}
$check( str_contains( do_blocks( '<!-- wp:icon {"icon":"ai-labels/ai","ariaLabel":"Made by AI"} /-->' ), 'aria-label="Made by AI"' ), 'an own name of an icon stays' );

// Fields that repeat with a number. Saved pages hold these names.
$names = wp_json_file_decode( __DIR__ . '/names.json', array( 'associative' => true ) );
foreach ( $plugin ? $names['numbered'] : array() as $name => $fields ) {
	$type = WP_Block_Type_Registry::get_instance()->get_registered( $name );
	foreach ( $fields as $field ) {
		foreach ( range( 1, 6 ) as $number ) {
			$check( isset( $type->attributes[ "{$field}_$number" ] ), "$name keeps its field {$field}_$number" );
		}
	}
}

foreach ( $plugin ? glob( get_template_directory() . '/shaderbit-dev-blocks/blocks/*', GLOB_ONLYDIR ) : array() as $folder ) {
	$name = basename( $folder );
	if ( ! is_file( "$folder/render.php" ) ) {
		continue; // Adds a field to a block of WordPress.
	}
	$type  = WP_Block_Type_Registry::get_instance()->get_registered( "uwp-shaderbit/$name" );
	$paths = array_map( static fn( string $handle ): string => (string) wp_styles()->get_data( $handle, 'path' ), $type->style_handles ?? array() );
	$check( (bool) preg_grep( "#/blocks/$name/style\.min\.css$#", $paths ), "$name is registered with its style" );
	$check( array() === array_filter( $paths, static fn( string $path ): bool => ! is_readable( $path ) ), "$name has only styles that WordPress can put into the page" );
	$check( $type && is_file( "$folder/view.js" ) === (bool) $type->view_script_module_ids, "$name loads its view.js" );
}

if ( $plugin ) {
	// Every block with hostile values: nothing executable may come out.
	$bad                  = 'Marker123 "><script>alert(1)</script><img src=x onerror=alert(2)>';
	$texts                = array_fill_keys( array( 'title', 'text', 'includes', 'name', 'role', 'value', 'label', 'source', 'quote', 'question', 'answer' ), $bad );
	$texts['link']        = array(
		'url'   => 'javascript:alert(3)',
		'title' => $bad,
	);
	$texts['link_second'] = $texts['link'];
	$texts['source_url']  = 'javascript:alert(3)';
	$texts['email']       = 'javascript:alert(3)';
	$texts['action']      = 'link';
	foreach ( array( 'hero', 'statement', 'section-title', 'service', 'person', 'figure', 'quote', 'cta', 'inquiry', 'project-list', 'questions' ) as $name ) {
		// The text of an inquiry by email is written as entities.
		$html = $render( $name, 'inquiry' === $name ? array( 'link' => '/contact/' ) + $texts : $texts );
		$check( ! str_contains( $html, '<script' ) && ! str_contains( $html, '<img src=x' ) && ! str_contains( $html, 'href="javascript' ), "$name escapes" );
		$check( str_contains( $html, 'Marker123' ) && ! str_contains( $html, 'Marker123 "' ), "$name prints its text escaped" );
	}
	$page = array(
		'url'           => 'https://example.com/a',
		'title'         => 'Page name',
		'opensInNewTab' => true,
	);
	foreach ( array( 'inquiry', 'drawing' ) as $name ) {
		$check( str_contains( $render( $name, array( 'link' => '/contact/' ) ), 'href="/contact/"' ), "the address in $name counts" );
		$check(
			str_contains(
				$render(
					$name,
					array(
						'link'  => $page,
						'label' => 'Own',
					)
				),
				'>Own<span'
			),
			"the text of $name goes before the one of its link"
		);
		$check( str_contains( $render( $name, array( 'link' => $page ) ), '>Page name<span' ), "$name takes the text of its link" );
		foreach ( array( 'example.com/a', '/contact/', '#top', 'example.org', 'https://example.org/b', 'mailto:a@example.org' ) as $typed ) {
			$check( ! str_contains( $render( $name, array( 'link' => array( 'title' => $typed ) + $page ) ), '>' . $typed ), "$name shows no typed address as its text, $typed" );
		}
		$plain = array(
			'url'   => 'http://contact',
			'title' => 'contact',
		);
		$check( ! str_contains( $render( $name, array( 'link' => $plain ) ), '>contact' ), "$name shows no address without a dot as its text" );
		foreach ( array( 'Contact', 'Ask us: now', 'Prices/Dates', 'Call Dr. No' ) as $text ) {
			$check( str_contains( $render( $name, array( 'link' => array( 'title' => $text ) + $page ) ), '>' . $text . '<span' ), "$name keeps the text $text" );
		}
		$check( str_contains( $render( $name, array( 'link' => $page ) ), 'target="_blank" rel="noopener"' ), "$name opens a new tab" );
	}
	$box = array( 'title_1' => 'A' );
	$check( ! str_contains( $render( 'boxes', $box ), 'uwp-tile__chevron' ), 'a box without a link has no chevron' );
	$check( str_contains( $render( 'boxes', array( 'link_1' => $page ) + $box ), 'uwp-tile__chevron' ), 'a box with a link has a chevron' );
	foreach ( array(
		'boxes'   => array( 'title_1', 'link_1' ),
		'person'  => array( 'name', 'link' ),
		'service' => array( 'title', 'link' ),
	) as $name => list( $title, $link ) ) {
		$check(
			str_contains(
				$render(
					$name,
					array(
						$title => 'A & B',
						$link  => 'https://example.com/a',
					)
				),
				'<a class="uwp-tile__link" href="https://example.com/a">A &amp; B</a>'
			),
			"$name reads an address alone"
		);
		$check(
			str_contains(
				$render(
					$name,
					array(
						$title => 'A & B',
						$link  => $page,
					)
				),
				'target="_blank" rel="noopener">A &amp; B<span'
			),
			"$name keeps its title as the text and opens a new tab"
		);
		$check(
			! str_contains(
				$render(
					$name,
					array(
						$title => 'A & B',
						$link  => array( 'url' => 'javascript:alert(1)' ),
					)
				),
				'uwp-tile__link'
			),
			"$name links no script"
		);
	}
	foreach ( array( 'hero', 'statement', 'section-title', 'service', 'person', 'figure', 'quote', 'cta', 'questions' ) as $name ) {
		$check( '' === trim( $render( $name ) ), "$name prints nothing without values" );
	}
}

// Authors choose from the palette, the presets and named variants. No control asks for a CSS value.
$off = array(
	'color'      => array( 'custom', 'customGradient', 'customDuotone', 'defaultPalette', 'link', 'heading', 'button', 'caption' ),
	'typography' => array( 'customFontSize', 'lineHeight', 'letterSpacing', 'fontStyle', 'fontWeight', 'textTransform', 'textDecoration', 'textColumns', 'textIndent', 'dropCap', 'writingMode' ),
	'spacing'    => array( 'padding', 'margin', 'blockGap', 'customSpacingSize' ),
	'border'     => array( 'color', 'radius', 'style', 'width' ),
	'dimensions' => array( 'aspectRatio', 'height', 'minHeight', 'minWidth', 'width' ),
	'background' => array( 'backgroundImage', 'backgroundSize', 'gradient' ),
	'position'   => array( 'sticky' ),
	'layout'     => array( 'allowCustomContentAndWideSize' ),
);
foreach ( array( '', 'core/group', 'core/button', 'core/image', 'core/pullquote', 'core/paragraph', 'core/cover' ) as $name ) {
	$settings = wp_get_global_settings( array(), '' === $name ? array() : array( 'block_name' => $name ) );
	foreach ( $off as $group => $keys ) {
		foreach ( $keys as $key ) {
			$check( false === ( $settings[ $group ][ $key ] ?? false ), "$group.$key is off " . ( $name ? "for $name" : '' ) );
		}
	}
}
$check( false === ( wp_get_global_settings( array( 'spacing', 'blockGap' ) ) ), 'the block gap is off and not missing, else WordPress drops the space between blocks' );
$check( ! $plugin || ! isset( WP_Block_Type_Registry::get_instance()->get_registered( 'uwp-shaderbit/inquiry' )->supports['color'] ), 'the inquiry button takes the color of its section' );
$check( empty( uwp_shaderbit_project_fields()['uwp_shaderbit_color']['custom'] ), 'a project color comes from the palette' );

// Text on the color of a project turns dark or white.
$check( array( 'image/webp' => 'x' ) === apply_filters( 'image_editor_output_format', array( 'image/webp' => 'x' ), '', 'image/webp' ) && 82 === apply_filters( 'wp_editor_set_quality', 82, 'image/webp' ) && 2048 === apply_filters( 'max_srcset_image_width', 2048, array( 1, 1 ) ), 'pictures of the site keep the settings of WordPress' );
$check( str_contains( uwp_shaderbit_project_style( '#ffffff' ), 'text:#000' ), 'dark text on white' );
$check( str_contains( uwp_shaderbit_project_style( '#000000' ), 'text:#fff' ), 'white text on black' );
$check( '' === uwp_shaderbit_project_style( 'red;}body{display:none' ), 'no foreign CSS as a color' );

if ( $plugin ) {
	// Monday to Friday, 9:00 to 17:30.
	$at = static fn( string $time ): array => (array) uwp_shaderbit_status( new DateTimeImmutable( $time, wp_timezone() ) );
	$check( true === $at( '2026-12-21 10:00' )['open'], 'open on Monday at 10' );
	$check( false === $at( '2026-12-21 08:59' )['open'], 'closed on Monday at 8:59' );
	$check( true === $at( '2026-12-21 09:00' )['open'], 'open from 9:00' );
	$check( false === $at( '2026-12-21 17:30' )['open'], 'closed from 17:30' );
	$check( str_contains( $at( '2026-12-25 18:00' )['text'], 'Monday' ), 'on Friday evening the next day is Monday' );
	$changes = uwp_shaderbit_status_changes( new DateTimeImmutable( '2026-12-21 10:00', wp_timezone() ) );
	$times   = array_column( $changes, 'from' );
	$sorted  = $times;
	sort( $sorted );
	$check( count( $changes ) > 5 && $times === $sorted, 'the changes of the week are in order' );

	// The setup may run again and adds nothing.
	define( 'UWP_SHADERBIT_DEMO_NO_RUN', true );
	require get_template_directory() . '/demo/setup.php';

	foreach ( array( '', 'all', 'permalinks front-page settings drafts', 'kreo-pulse', 'all kreo-pulse' ) as $words ) {
		$steps = uwp_shaderbit_demo_steps( uwp_shaderbit_demo_allowed( array_filter( explode( ' ', $words ) ) ) );
		$check( in_array( 'uwp_shaderbit_demo_footer', $steps, true ) === str_contains( $words, 'kreo-pulse' ), "the demo shows Kreo Pulse only when it is named, not with \"$words\"" );
	}
	$count  = static fn(): array => array_map( static fn( $type ) => (int) wp_count_posts( $type )->publish, array( 'page', 'post', 'uwp_project', 'wp_navigation' ) );
	$before = $count();
	$check( true === uwp_shaderbit_demo_setup(), 'the setup runs again' );
	$check( $before === $count() && $before[2] > 0, 'the second run adds nothing' );
	$check( true === ( wp_get_ability( 'easy-fields/check-content' ) instanceof WP_Ability ), 'the ability check-content exists' );
}

if ( $plugin ) {
	// Without data the page stays empty, but the editor needs something to click on.
	$notice = get_option( 'uwp_shaderbit_notice_show' );
	update_option( 'uwp_shaderbit_notice_show', '' );
	foreach ( array( 'notice', 'project-intro', 'project-next' ) as $name ) {
		$check( '' === trim( $render( $name ) ), "$name is empty on the page without data" );
		$GLOBALS['wp']->query_vars['rest_route'] = "/wp/v2/block-renderer/uwp-shaderbit/$name";
		$check( str_contains( $render( $name ), 'uwp-text' ), "$name says in the editor why it is empty" );
		$GLOBALS['wp']->query_vars['rest_route'] = '/wp/v2/pages';
		$check( '' === trim( $render( $name ) ), "$name is empty in the content of the REST API" );
		unset( $GLOBALS['wp']->query_vars['rest_route'] );
	}
	update_option( 'uwp_shaderbit_notice_show', $notice );

	// A password protected project keeps its details to itself.
	$id    = wp_insert_post(
		array(
			'post_type'     => 'uwp_project',
			'post_status'   => 'publish',
			'post_title'    => 'Locked check',
			'post_excerpt'  => 'SecretSummary',
			'post_password' => 'x',
			'menu_order'    => -1,
			'meta_input'    => array(
				'uwp_shaderbit_client' => 'SecretClient',
				'uwp_shaderbit_year'   => 'SecretYear',
			),
		)
	);
	$intro = static fn(): string => $render( 'project-intro', array(), array( 'postId' => $id ) );
	$check( ! str_contains( $render( 'project-list' ) . $intro(), 'Secret' ), 'a locked project shows no details' );
	wp_update_post(
		array(
			'ID'            => $id,
			'post_password' => '',
		)
	);
	$check( str_contains( $render( 'project-list' ), 'SecretYear' ) && str_contains( $intro(), 'SecretClient' ), 'an open project shows its details' );
	wp_delete_post( $id, true );
}

// The free Easy SVG keeps a set with only the icons that pages use. The missing ones have to come back.
if ( function_exists( 'uwp_shaderbit_register_icons' ) ) {
	$registry = WP_Icons_Registry::get_instance();
	$registry->unregister( 'uwp-shaderbit/tree' );
	$registry->unregister( 'ai-labels/ai' );
	uwp_shaderbit_register_icons();
	$folder = dirname( ( new ReflectionFunction( 'uwp_shaderbit_icon_sets' ) )->getFileName(), 2 ) . '/assets/icons';
	foreach ( array(
		'uwp-shaderbit' => "$folder/*.svg",
		'ai-labels'     => "$folder/ai-labels/*.svg",
	) as $slug => $files ) {
		$names = array_map( static fn( string $file ): string => $slug . '/' . basename( $file, '.svg' ), glob( $files ) );
		$check( count( $names ) > 5 && array() === array_filter( $names, static fn( string $name ): bool => ! $registry->is_registered( $name ) ), "every file of the set $slug is an icon, also when the set was not complete" );
		$there = array_filter( array_column( $registry->get_registered_icons(), 'name' ), static fn( string $name ): bool => str_starts_with( $name, "$slug/" ) );
		$check( ! array_diff( $there, $names ), "the set $slug holds nothing else: " . implode( ' ', array_diff( $there, $names ) ) );
	}
}

// A new page with one of the page patterns, in the template it gets by itself.
foreach ( wp_list_filter( WP_Block_Patterns_Registry::get_instance()->get_all_registered(), array( 'postTypes' => array( 'page' ) ) ) as $pattern ) {
	$new  = wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => 'New page',
			'post_content' => wp_slash( $pattern['content'] ),
		)
	);
	$body = wp_remote_retrieve_body( wp_remote_get( get_permalink( $new ), array( 'timeout' => 30 ) ) );
	$check( 1 === preg_match_all( '/<h1[\s>]/', $body ), "a new page with {$pattern['name']} has one h1, " . preg_match_all( '/<h1[\s>]/', $body ) );
	$check( 1 === preg_match_all( '/<nav[^>]*wp-block-breadcrumbs/', $body ), "a new page with {$pattern['name']} has the way back once" );
	wp_delete_post( $new, true );
}

// A menu without a badge loads no style for it.
foreach ( array( '', '3 new' ) as $badge ) {
	$new  = wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => 'New page',
			'post_content' => '<!-- wp:navigation-link {"label":"About","url":"https://example.org/","badge":"' . $badge . '"} /-->',
		)
	);
	$body = wp_remote_retrieve_body( wp_remote_get( get_permalink( $new ), array( 'timeout' => 30 ) ) );
	$head = (string) strstr( $body, '</head>', true );
	$check( (bool) preg_match( '/id=[\'"]uwp-shaderbit-menu-badge-/', $head ) === str_contains( $body, '<span class="uwp-shaderbit-menu-badge' ), 'the style of the badge is in the head exactly when a badge is there: ' . $badge );
	wp_delete_post( $new, true );
}

// Links in a new tab say so, wherever a block prints them.
foreach ( array(
	'plan'         => array( 'title' => 'Plan' ),
	'project-list' => array(),
	'hero'         => array(
		'title'  => 'Hero',
		'action' => 'link',
	),
) as $name => $values ) {
	$values['link'] = array(
		'url'           => 'https://example.org/',
		'title'         => 'Elsewhere',
		'opensInNewTab' => true,
	);
	$check( (bool) preg_match( '#Elsewhere<span class="screen-reader-text"> [^<]+</span></a>#', $render( $name, $values ) ), "$name says that its link opens a new tab" );
}
$check( str_contains( do_blocks( '<!-- wp:navigation-link {"label":"About","url":"https://example.org/","badge":"2 open roles"} /-->' ), '2 open roles' ), 'the badge of a menu link stays without Easy Fields' );
if ( $plugin ) {
	uwp_shaderbit_editor_script();
	$script = wp_scripts()->query( generate_block_asset_handle( 'uwp-shaderbit/team', 'editorScript' ) );
	$check( $script && 'shaderbit-dev-blocks' === $script->textdomain, 'the script of the team has its translation' );
}

// The office in structured data: street and town apart only when the last line is clearly a town, and only profiles that lead somewhere.
foreach ( array(
	array( "Bridge Street 12\n10119 Berlin", array( 'Bridge Street 12', '10119', 'Berlin' ) ),
	array( "Old bakery\nBridge Street 12\r\n1010 Wien", array( 'Old bakery, Bridge Street 12', '1010', 'Wien' ) ),
	array( "12 High Street\nLondon SW1A 1AA", array( '12 High Street, London SW1A 1AA', null, null ) ),
	array( '1200 Main Street', array( '1200 Main Street', null, null ) ),
	array( '', null ),
) as list( $address, $parts ) ) {
	$value = static fn(): string => $address;
	add_filter( 'pre_option_uwp_shaderbit_address', $value );
	$given = uwp_shaderbit_schema_studio( '#test' )['address'];
	remove_filter( 'pre_option_uwp_shaderbit_address', $value );
	$check( null === $parts ? null === $given : 'PostalAddress' === ( $given['@type'] ?? '' ) && array( $given['streetAddress'], $given['postalCode'] ?? null, $given['addressLocality'] ?? null ) === $parts, 'the address has its parts: ' . wp_json_encode( $given ) );
}
$social = array_keys( uwp_shaderbit_social_fields() )[0];
foreach ( array(
	'https://www.instagram.com/'        => false,
	'https://www.instagram.com'         => false,
	'https://www.instagram.com/elmward' => true,
) as $address => $is_named ) {
	$value = static fn(): string => $address;
	add_filter( "pre_option_uwp_shaderbit_$social", $value );
	$check( in_array( $address, uwp_shaderbit_schema_studio( '#test' )['sameAs'], true ) === $is_named, "$address is " . ( $is_named ? 'a profile' : 'no profile' ) );
	remove_filter( "pre_option_uwp_shaderbit_$social", $value );
}
$several = $render( 'project-intro', array(), array( 'postId' => get_page_by_path( 'stair-house', OBJECT, 'uwp_project' )->ID ) );
$check( 2 === substr_count( $several, '/work/service/' ), 'a project links to both of its services' );

// The pages over HTTP.
$titles = array_filter( WP_Block_Patterns_Registry::get_instance()->get_all_registered(), static fn( array $pattern ): bool => str_starts_with( $pattern['name'], 'uwp-shaderbit/' ) && '' !== trim( $pattern['content'] ) );
$check( 32 === count( $titles ), 'the patterns of theme and plugin are there, ' . count( $titles ) );
$check( is_post_type_viewable( 'uwp_project' ), 'the projects stay without Easy Fields' );
add_filter( 'http_request_host_is_external', '__return_true' );
// Structured data: every entry has what its type needs, one @id each, and every reference leads to an entry.
$needs  = array(
	'ProfessionalService' => array( 'name', 'url', 'address', 'openingHoursSpecification' ),
	'WebSite'             => array( 'name', 'url', 'publisher' ),
	'WebPage'             => array( 'name', 'url', 'isPartOf' ),
	'CollectionPage'      => array( 'name', 'url', 'isPartOf' ),
	'BreadcrumbList'      => array( 'itemListElement' ),
	'BlogPosting'         => array( 'headline', 'image', 'datePublished', 'dateModified', 'author', 'publisher' ),
	'CreativeWork'        => array( 'name', 'image', 'creator' ),
	'Service'             => array( 'name', 'description', 'provider' ),
	'Person'              => array( 'name', 'jobTitle', 'worksFor' ),
	'ImageObject'         => array( 'contentUrl', 'width', 'height' ),
	'FAQPage'             => array( 'mainEntity', 'isPartOf' ),
);
$graph  = static function ( string $page, string $body ) use ( $check, $needs ): array {
	preg_match_all( '#<script type="application/ld\+json">(.*?)</script>#s', $body, $found );
	$check( 1 === count( $found[1] ), "$page has one block of structured data" );
	$nodes = json_decode( $found[1][0] ?? '', true )['@graph'] ?? array();
	$ids   = array_column( $nodes, '@id' );
	$check( $nodes && count( $nodes ) === count( array_unique( $ids ) ), "$page has every @id once" );
	foreach ( $nodes as     $node ) {
		$missing = array_diff( $needs[ $node['@type'] ] ?? array( 'a known type' ), array_keys( $node ) );
		$check( ! $missing, "$page {$node['@type']} has no " . implode( ', ', $missing ) );
		foreach ( $node as $value ) {
			$check( ! is_array( $value ) || array( '@id' ) !== array_keys( $value ) || in_array( $value['@id'], $ids, true ), "$page {$node['@type']} points to nothing: " . wp_json_encode( $value ) );
		}
	}
	foreach ( array( 'name="description"', 'property="og:title"', 'property="og:description"', 'property="og:image"' ) as $tag ) {
		$check( substr_count( $body, $tag ) <= 1, "$page has $tag twice" );
	}
	return $nodes;
};
$words  = static fn( string $html ): string => (string) preg_replace( '/\s+/u', ' ', html_entity_decode( wp_strip_all_tags( $html ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
$types  = array(
	'/'                                  => array( 'Person' ),
	'/work/attic-studio/'                => array( 'CreativeWork', 'BreadcrumbList', 'ImageObject' ),
	'/services/'                         => array( 'Service', 'FAQPage', 'BreadcrumbList' ),
	'/about/'                            => array( 'Person', 'FAQPage' ),
	'/what-to-bring-to-a-first-meeting/' => array( 'BlogPosting', 'BreadcrumbList' ),
);
$titles = array();
$pages  = array( '/', '/work/', '/work/attic-studio/', '/work/service/conversions/', '/category/conversions/', '/services/', '/about/', '/contact/', '/journal/', '/what-to-bring-to-a-first-meeting/', '/?s=color', '/nothing-here/' );
foreach ( $pages as $page ) {
	$response = wp_remote_get( home_url( $page ), array( 'timeout' => 30 ) );
	$body     = is_wp_error( $response ) ? '' : wp_remote_retrieve_body( $response );
	$status   = is_wp_error( $response ) ? $response->get_error_message() : wp_remote_retrieve_response_code( $response );
	$check( ( '/nothing-here/' === $page ? 404 : 200 ) === $status, "$page has the status $status" );
	preg_match_all( '/<h([1-6])[\s>]/', $body, $levels );
	$check( 1 === count( array_keys( $levels[1], '1', true ) ), "$page has one h1" );
	$previous = 0;
	foreach ( $levels[1] as $level ) {
		$check( (int) $level <= $previous + 1, "$page skips from h$previous to h$level" );
		$previous = (int) $level;
	}
	if ( '/nothing-here/' === $page || str_contains( $page, '?s=' ) ) {
		$check( ! str_contains( $body, 'ld+json' ) && ! str_contains( $body, 'property="og:' ), "$page says nothing to search engines" );
	} else {
		$nodes = $graph( $page, $body );
		foreach ( array( 'name="description"', 'property="og:description"', 'property="og:image"' ) as $tag ) {
			$check( str_contains( $body, $tag ), "$page has no $tag" );
		}
		foreach ( wp_list_filter( $nodes, array( '@type' => 'ImageObject' ) ) as $node ) {
			$check( str_contains( (string) strstr( $body, '<body' ), $node['contentUrl'] ), "$page names a picture file it does not show: {$node['contentUrl']}" );
		}
		preg_match( '/<title>(.*?)<\/title>/s', $body, $title );
		$check( ! in_array( $title[1] ?? '', $titles, true ), "$page has the title of another page: " . ( $title[1] ?? '' ) );
		$titles[] = $title[1] ?? '';
		// Services and persons are blocks of Easy Fields.
		$there = array_merge( array_column( $nodes, '@type' ), $plugin ? array() : array( 'Service', 'Person' ) );
		$check( ! array_diff( array( 'ProfessionalService', 'WebSite', ...( $types[ $page ] ?? array() ) ), $there ), "$page names all its types, " . implode( ' ', $there ) );
		$text = $words( $body );
		foreach ( array_merge( ...array_column( $nodes, 'mainEntity' ) ) as $question ) {
			$check( str_contains( $text, $question['name'] ) && str_contains( $text, $question['acceptedAnswer']['text'] ), "$page shows the question {$question['name']}" );
		}
	}
	$check( ! str_contains( $body, 'sizes="auto, (min-width' ), "$page lets no browser guess the width of a cropped photo" );
	$check( str_contains( $body, 'js/lightbox.min.js' ) === str_contains( $body, 'lightbox-trigger' ), "$page loads neighbors ahead only with large pictures" );
	preg_match_all( '/<img (?=[^>]*srcset)[^>]*>/', $body, $photos );
	$check( count( preg_grep( '/loading="lazy"/', $photos[0], PREG_GREP_INVERT ) ) <= 1, "$page loads only its first photo at once" );
	$check( count( preg_grep( '/fetchpriority="high"/', $photos[0] ) ) <= 1, "$page puts one photo first" );
	if ( '/work/' === $page || '/journal/' === $page ) {
		preg_match( '/<li class="[^"]*(?:wp-block-post |project-list__item)[^"]*".*?<\/li>/s', $body, $first );
		$check( str_contains( $first[0] ?? '', 'fetchpriority="high"' ) && ! str_contains( $first[0], 'uwp-reveal' ) && str_contains( $first[0], '/journal/' === $page ? '61vw' : '55vw' ), "$page shows its first photo at once in the right size" );
	}
	preg_match_all( '#[^"\'\s]*/shaderbit-dev(?:-blocks)?/[^"\'\s]*\.(?:css|js)[^"\'\s]*#', $body, $loaded );
	// Styles that WordPress prints into the page only name their file.
	$raw = preg_grep( '/^sourceURL=.*\.min\.css$|\.min\.(css|js)\?ver=[0-9a-f]{12}$/', $loaded[0], PREG_GREP_INVERT );
	$check( count( $loaded[0] ) > 5 && ! $raw, "$page loads small files with a version from their content: " . implode( ' ', $raw ) );
	$check( ! preg_match( '/<[a-z][^>]*="[^">]*"[a-z][a-z-]*=/', $body, $glued ), "$page has a space between all attributes: " . ( $glued[0] ?? '' ) );
	$check( substr_count( $body, 'role="switch"' ) === preg_match_all( '/<button [^>]*(?=[^>]*role="switch")[^>]* aria-checked="false"/', $body ), "$page says whether its switch is on" );
	$check( ! preg_match( '/(Fatal error|Warning:|Notice:|Deprecated:)/', $body ), "$page prints a PHP message" );
	// Two stores on one element: the outer one would silence all directives of the block.
	$tags = new WP_HTML_Tag_Processor( $body );
	while ( $tags->next_tag() ) {
		$is_inside = null !== $tags->get_attribute( 'data-wp-init' ) && null !== $tags->get_attribute( 'data-wp-init---reveal' );
		$check( ! $is_inside || 'uwp-shaderbit' !== $tags->get_attribute( 'data-wp-interactive' ), "$page has an effect that hides the store of a block" );
	}
	$check( substr_count( $body, 'fetchpriority="high"' ) <= 1, "$page has more than one urgent picture" );
}

// A picture that cannot be enlarged brings no script for the large view.
$figure = '<figure class="wp-block-image"><img src="' . esc_url( home_url( '/a.webp' ) ) . '" alt=""/></figure>';
do_blocks( "<!-- wp:image -->$figure<!-- /wp:image -->" );
$check( ! in_array( 'uwp/lightbox', wp_script_modules()->get_queue(), true ), 'a plain picture loads nothing for the large view' );
do_blocks( '<!-- wp:image {"id":1,"lightbox":{"enabled":true}} -->' . $figure . '<!-- /wp:image -->' );
$check( in_array( 'uwp/lightbox', wp_script_modules()->get_queue(), true ), 'a picture that can be enlarged loads its neighbors ahead' );

// The same for values that stand in the stored markup of a picture.
$photo  = (int) get_post_thumbnail_id( $house );
$credit = static fn( mixed $value, int $id, string $key ) => $photo === $id && 'uwp_credit' === $key ? 'Mara Lindt' : $value;
add_filter( 'get_post_metadata', $credit, 10, 3 );
foreach ( $plugin ? array( ...$shapes, array( 'imageId' => 'x' ), ...array_map( static fn( $shape ): array => array( 'imageId' => $shape ), $shapes ) ) : array() as $context ) {
	$content = '<figure class="wp-block-image wp-lightbox-container" data-wp-context="' . esc_attr( wp_json_encode( $context ) ) . '"><img src="https://e.test/a.jpg" alt=""/></figure>';
	$survives( static fn() => do_blocks( get_comment_delimited_block_content( 'core/image', array( 'id' => $photo ), $content ) ), 'the large view with ' . wp_json_encode( $context ) );
}
remove_filter( 'get_post_metadata', $credit );

// The two filters of the README.
$check( uwp_shaderbit_prints_seo(), 'without an SEO plugin the website describes itself' );
add_filter( 'uwp_shaderbit_prints_seo', '__return_false' );
$check( ! uwp_shaderbit_prints_seo(), 'a filter turns the description off' );
remove_filter( 'uwp_shaderbit_prints_seo', '__return_false' );
$founded = static fn( array $graph ): array => array_map( static fn( array $entry ): array => 'ProfessionalService' === $entry['@type'] ? $entry + array( 'foundingDate' => '1998' ) : $entry, $graph );
add_filter( 'uwp_shaderbit_schema', $founded );
query_posts( array( 'page_id' => (int) get_option( 'page_on_front' ) ) ); // phpcs:ignore WordPress.WP.DiscouragedFunctions.query_posts_query_posts -- the head asks for the page of the request.
ob_start();
uwp_shaderbit_print_seo();
$check( str_contains( (string) ob_get_clean(), '"foundingDate":"1998"' ), 'a filter adds a fact to the structured data' );
remove_filter( 'uwp_shaderbit_schema', $founded );
wp_reset_query(); // phpcs:ignore WordPress.WP.DiscouragedFunctions.wp_reset_query_wp_reset_query

// The plan of the website names everything an assistant needs and nothing about people.
if ( $plugin ) {
	$plan = wp_get_ability( 'uwp-shaderbit/get-site-plan' );
	$user = get_current_user_id();
	wp_set_current_user( 0 );
	$check( true !== $plan->check_permissions(), 'a visitor cannot read the plan' );
	wp_set_current_user(
		(int) get_users(
			array(
				'role'   => 'administrator',
				'number' => 1,
				'fields' => 'ID',
			)
		)[0]
	);
	$page_id = wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => 'Plan test',
			'post_excerpt' => 'What it is for',
			'post_content' => '<!-- wp:uwp-shaderbit/cta /-->',
		)
	);
	update_post_meta( $page_id, UWP_SHADERBIT_SAMPLE, '1' );
	$answer = $plan->execute();
	$check( ! is_wp_error( $answer ), 'the plan fits its schema: ' . ( is_wp_error( $answer ) ? $answer->get_error_message() : '' ) );
	$entry = array_column( $answer['pages'], null, 'id' )[ $page_id ];
	$check( 'What it is for' === $entry['purpose'] && array( 'uwp-shaderbit/cta' ) === $entry['blocks'] && $entry['sample'], 'the plan names purpose, blocks and sample of a page' );
	$check( ! array_filter( $answer['blocks'], static fn( array $block ): bool => '' === $block['purpose'] ) && count( $answer['blocks'] ) > 20, 'the plan says what every block is for' );
	$check( ! array_diff( array( 'email', 'phone', 'address' ), array_column( $answer['details'], 'key' ) ) && ! str_contains( (string) wp_json_encode( $answer ), (string) wp_json_encode( uwp_shaderbit_detail( 'email' ) ) ), 'the plan names the details and not what stands in them' );
	foreach ( $answer['menus'] as $menu ) {
		$name = sanitize_title( $menu['name'] );
		$check( (bool) preg_grep( "/'$name'/", array_map( 'file_get_contents', array_merge( glob( get_template_directory() . '/patterns/*.php' ), array( get_template_directory() . '/inc/menus.php' ) ) ) ), "the theme shows the menu $name" );
	}
	// The command in the README deletes what has the mark, so a change has to take it away.
	foreach ( array(
		static fn() => wp_update_post(
			array(
				'ID'         => $page_id,
				'post_title' => 'Mine',
			)
		),
		static fn() => update_post_meta( $page_id, 'own', '1' ),
		static fn() => update_post_meta( $page_id, 'own', '2' ),
	) as $change ) {
		update_post_meta( $page_id, UWP_SHADERBIT_SAMPLE, '1' );
		$change();
		$check( ! metadata_exists( 'post', $page_id, UWP_SHADERBIT_SAMPLE ), 'a changed page is no sample any more' );
	}
	wp_delete_post( $page_id, true );
	wp_set_current_user( $user );
}

// Nothing in a page belongs to one visitor or one moment, so it may come from a page cache.
$contact = static fn(): string => wp_remote_retrieve_body( wp_remote_get( home_url( '/contact/' ), array( 'timeout' => 30 ) ) );
$check( $contact() === $contact(), 'a page is the same every time' );
$check( ! str_contains( html_entity_decode( uwp_shaderbit_protect_url( 'tel:+49301234' ) ), '&' ) && '&#43;&#52;' === uwp_shaderbit_hide( '+4' ), 'a phone number is written in code' );

// Questions: the accordion of WordPress shows the filled ones, the first is open.
if ( $plugin ) {
	$html = $render(
		'questions',
		array(
			'title'      => 'Good to know',
			'question_2' => 'Dogs & "cats"?',
			'answer_2'   => "Yes.\n\nBoth.",
			'question_3' => 'No answer?',
			'answer_4'   => 'No question.',
			'question_8' => 'Last?',
			'answer_8'   => 'Shown.',
		)
	);
	$check( 2 === substr_count( $html, 'data-wp-on--click' ) && 2 === substr_count( $html, 'role="region"' ) && ! preg_match( '/No (answer|question)/', $html ), 'only a question with an answer is shown, and it opens' );
	$check( 1 === substr_count( $html, 'aria-expanded="true"' ) && strpos( $html, 'aria-expanded="true"' ) < strpos( $html, 'Last?' ), 'the first question is open' );
	$check( str_contains( $html, 'Dogs &amp; &quot;cats&quot;?' ) && str_contains( $html, '<p>Yes.</p>' ) && ! str_contains( $html, '<!--' ), 'a question is plain text, an answer keeps its paragraphs' );
	$check( ! str_contains( $render( 'questions', array( 'title' => 'Alone' ) ), 'accordion' ), 'without questions only the heading stays' );
}

// Only the block and a marked accordion are questions, each stands there once, and no text ends the script.
$ask   = static fn( string $attrs, string $question ): string => "<!-- wp:accordion $attrs --><div class=\"wp-block-accordion\"><!-- wp:accordion-item --><div class=\"wp-block-accordion-item\"><!-- wp:accordion-heading --><h3 class=\"wp-block-accordion-heading\"><button type=\"button\" class=\"wp-block-accordion-heading__toggle\"><span class=\"wp-block-accordion-heading__toggle-title\">$question</span><span class=\"wp-block-accordion-heading__toggle-icon\" aria-hidden=\"true\">+</span></button></h3><!-- /wp:accordion-heading --><!-- wp:accordion-panel --><div class=\"wp-block-accordion-panel\"><!-- wp:paragraph --><p>One &amp; two</p><!-- /wp:paragraph --><!-- wp:paragraph --><p>&lt;/script&gt; three</p><!-- /wp:paragraph --></div><!-- /wp:accordion-panel --></div><!-- /wp:accordion-item --></div><!-- /wp:accordion -->";
$entry = array(
	'post_type'    => 'page',
	'post_status'  => 'publish',
	'post_title'   => 'Schema check',
	'post_excerpt' => 'SecretSummary "quoted"',
	'post_content' => $ask( '{"questions":true}', 'Marked?' ) . $ask( '', 'Unmarked?' ) . wp_slash( '<!-- wp:uwp-shaderbit/questions {"question_1":"Block?","answer_1":"Yes.\n\nBoth."} /-->' ),
);
$id    = wp_insert_post( $entry );
$read  = static fn(): string => wp_remote_retrieve_body( wp_remote_get( get_permalink( $id ), array( 'timeout' => 30 ) ) );
$body  = $read();
$found = array_merge( ...array_column( $graph( 'a page with questions', $body ), 'mainEntity' ) );
$check( array( 'Marked?', 'Block?' ) === array_column( $found, 'name' ), 'the marked accordion and the block are read, the other accordion is not' );
$check( 'Yes. Both.' === ( $found[1]['acceptedAnswer']['text'] ?? '' ), 'paragraphs of an answer stay apart' );
$check( 'One & two </script> three' === ( $found[0]['acceptedAnswer']['text'] ?? '' ), 'an answer is its words, nothing else' );
$check( str_contains( $body, 'name="description" content="SecretSummary &quot;quoted&quot;"' ), 'the excerpt is the description' );
wp_update_post(
	array(
		'ID'            => $id,
		'post_password' => 'x',
	)
);
$body = $read();
$check( str_contains( $body, '</html>' ) && ! str_contains( $body, 'Secret' ) && ! str_contains( $body, 'Marked?' ), 'a locked page says nothing in its head' );
wp_delete_post( $id, true );

// With an SEO plugin nothing is there twice.
$GLOBALS['wp_query'] = new WP_Query( array( 'page_id' => (int) get_option( 'page_on_front' ) ) );
$print               = static function (): string {
	ob_start();
	uwp_shaderbit_print_seo();
	return (string) ob_get_clean();
};
$check( str_contains( $print(), 'og:title' ), 'without an SEO plugin the page describes itself' );
define( 'WPSEO_VERSION', '1' );
$check( '' === $print(), 'an SEO plugin has the word' );
$twice = get_posts(
	array(
		'post_type'   => 'attachment',
		'numberposts' => 1,
		'fields'      => 'ids',
	)
)[0];
uwp_shaderbit_seen( 'image', $twice );
uwp_shaderbit_seen( 'image', $twice );
$check( 1 === count( preg_grep( "/#image-$twice$/", array_column( uwp_shaderbit_graph( uwp_shaderbit_page_facts() ), '@id' ) ) ), 'a picture that stands twice on a page is named once' );
$node = static fn( string $name, array $values ): array => array_values( array_filter( uwp_shaderbit_graph( uwp_shaderbit_page_facts() ), static fn( array $entry ): bool => uwp_shaderbit_plain( $values['title'] ?? $values['name'] ) === ( $entry['name'] ?? '' ) && $name === $entry['@type'] ) )[0] ?? array();
foreach ( array( 'https://example.org/a', array( 'url' => 'https://example.org/a' ) ) as $index => $link ) {
	$values = array(
		'title' => "Service $index",
		'link'  => $link,
		'text'  => array( 'no text' ),
	);
	uwp_shaderbit_seen( 'uwp-shaderbit/service', $values );
	$entry = $node( 'Service', $values );
	$check( 'https://example.org/a' === ( $entry['url'] ?? '' ) && ! isset( $entry['description'] ), 'a service has its address, however the link is stored' );
}

echo $failed ? "$failed site checks failed" : 'Site ok', $plugin ? "\n" : ", without Easy Fields\n";
exit( $failed ? 1 : 0 );
