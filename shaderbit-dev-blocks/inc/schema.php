<?php
/**
 * What search engines, AI and social networks read about a page: description, preview and one block of structured data. All of it
 * comes from what visitors see and is left to an SEO plugin when there is one.
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function uwp_shaderbit_prints_seo(): bool {
	$is_free = ! array_filter( array( 'WPSEO_VERSION', 'RANK_MATH_VERSION', 'AIOSEO_VERSION', 'THE_SEO_FRAMEWORK_VERSION', 'SEOPRESS_VERSION' ), 'defined' );
	/**
	 * Whether description, Open Graph and structured data are printed. Return false when something else does it.
	 *
	 * @param bool $is_free No known SEO plugin is active.
	 */
	return (bool) apply_filters( 'uwp_shaderbit_prints_seo', $is_free );
}

/**
 * Remembers what the blocks of this page show. A block theme prints its blocks before the head, so the head knows them.
 *
 * @param mixed $item Without it nothing is added.
 */
function uwp_shaderbit_seen( string $kind, mixed $item = null ): array {
	static $seen = array();
	if ( null !== $item ) {
		$seen[ $kind ][] = $item;
	}
	return $seen[ $kind ] ?? array();
}

function uwp_shaderbit_collect_blocks( string $html, array $block ): string {
	if ( '' === $html ) {
		return $html;
	}
	$name   = $block['blockName'];
	$values = $block['attrs'];
	if ( in_array( $name, array( 'uwp-shaderbit/service', 'uwp-shaderbit/person', 'uwp-shaderbit/hero' ), true ) ) {
		uwp_shaderbit_seen( $name, $values );
	} elseif ( 'core/breadcrumbs' === $name ) {
		uwp_shaderbit_seen( $name, $html );
	} elseif ( 'core/accordion' === $name && ! empty( $values['questions'] ) ) {
		foreach ( $block['innerBlocks'] as $item ) {
			uwp_shaderbit_seen( $name, $item );
		}
	}
	return $html;
}
add_filter( 'render_block', 'uwp_shaderbit_collect_blocks', 10, 2 );

/**
 * Only the words. A block may hold anything in its attributes, what is no text counts as empty.
 */
function uwp_shaderbit_plain( mixed $html ): string {
	return is_scalar( $html ) ? trim( (string) preg_replace( '/\s+/u', ' ', html_entity_decode( wp_strip_all_tags( (string) $html ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) ) ) : '';
}

/**
 * A stored block with the blocks inside it.
 */
function uwp_shaderbit_block_html( array $block ): string {
	$html  = '';
	$inner = 0;
	foreach ( $block['innerContent'] as $part ) {
		$html .= is_string( $part ) ? $part : ' ' . uwp_shaderbit_block_html( $block['innerBlocks'][ $inner++ ] ) . ' ';
	}
	// The plus sign of a question is no word.
	return (string) preg_replace( '#<span[^>]*__toggle-icon.*?</span>#s', '', $html );
}

/**
 * Address, title, description and picture of the page, null where there is nothing to say (search, 404, locked pages).
 *
 * @return array{url:string,title:string,text:string,image:int}|null
 */
function uwp_shaderbit_page_facts(): ?array {
	$object = get_queried_object();
	$hero   = uwp_shaderbit_seen( 'uwp-shaderbit/hero' )[0] ?? array();
	$text   = '';
	$image  = 0;
	if ( is_404() || is_search() || ( $object instanceof WP_Post && post_password_required( $object ) ) ) {
		return null;
	}
	if ( is_front_page() ) {
		$url  = home_url( '/' );
		$text = get_bloginfo( 'description', 'display' );
	} elseif ( is_tax() || is_category() || is_tag() ) {
		$url  = (string) get_term_link( $object );
		$text = $object->description;
	} elseif ( is_post_type_archive() ) {
		$url  = (string) get_post_type_archive_link( $object->name );
		$text = $object->description;
	} elseif ( $object instanceof WP_Post ) {
		$url = (string) get_permalink( $object );
	} else {
		return null; // Lists by date or author say nothing of their own.
	}
	if ( $object instanceof WP_Post ) {
		$text  = '' === $object->post_excerpt ? uwp_shaderbit_plain( $hero['text'] ?? $text ) : $object->post_excerpt;
		$text  = '' === trim( $text ) ? wp_html_excerpt( uwp_shaderbit_plain( strip_shortcodes( $object->post_content ) ), 155, '…' ) : $text;
		$image = (int) get_post_thumbnail_id( $object );
	}
	$text = uwp_shaderbit_plain( $text );
	return array(
		'url'   => $url,
		'title' => wp_get_document_title(),
		'text'  => '' === $text && ! is_singular() ? uwp_shaderbit_list_in_words( $object ) : $text,
		'image' => $image ? $image : absint( $hero['image'] ?? 0 ),
	);
}

/**
 * What a list without a description shows, for example "Conversions by Elmward Architects: Attic Studio, Stair House".
 */
function uwp_shaderbit_list_in_words( WP_Post|WP_Term|WP_Post_Type|null $shown ): string {
	$titles = array_filter( array_map( static fn( WP_Post $post ): string => uwp_shaderbit_plain( get_the_title( $post ) ), $GLOBALS['wp_query']->posts ) );
	if ( ! $shown || ! $titles ) {
		return '';
	}
	$name = match ( true ) {
		$shown instanceof WP_Post => get_the_title( $shown ),
		$shown instanceof WP_Term => $shown->name,
		default => $shown->labels->name,
	};
	/* translators: 1: name of the list, such as Projects, 2: name of the website, 3: titles of the entries */
	$text = sprintf( __( '%1$s by %2$s: %3$s', 'shaderbit-dev-blocks' ), uwp_shaderbit_plain( $name ), uwp_shaderbit_plain( get_bloginfo( 'name' ) ), implode( ', ', $titles ) );
	return mb_strlen( $text ) > 155 ? wp_html_excerpt( $text, 154, '…' ) : $text;
}

/**
 * The picture of the start page, for pages without one of their own: its featured image or the photo of its hero.
 */
function uwp_shaderbit_front_image(): int {
	$front = get_post( (int) get_option( 'page_on_front' ) );
	$image = $front ? (int) get_post_thumbnail_id( $front ) : 0;
	foreach ( $front && ! $image ? parse_blocks( $front->post_content ) : array() as $block ) {
		$photo = 'uwp-shaderbit/hero' === $block['blockName'] ? $block['attrs']['image'] ?? 0 : 0;
		if ( is_numeric( $photo ) && $photo ) {
			return (int) $photo;
		}
	}
	return $image;
}

/**
 * A topic of the journal may have the name of a service, so the title says that this list shows projects.
 */
function uwp_shaderbit_service_title( array $parts ): array {
	if ( is_tax( 'uwp_service' ) ) {
		/** This filter is documented in wp-includes/general-template.php */
		$separator       = apply_filters( 'document_title_separator', '-' ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals -- a filter of WordPress.
		$parts['title'] .= " $separator " . get_post_type_object( 'uwp_project' )->labels->name;
	}
	return $parts;
}
add_filter( 'document_title_parts', 'uwp_shaderbit_service_title' );

/**
 * A file that every network can show. Many of them do not know AVIF yet, the uploaded file is mostly something else.
 *
 * @return array{url:string,width:int,height:int}|null
 */
function uwp_shaderbit_preview_image( int $id ): ?array {
	$image = $id ? wp_get_attachment_image_src( $id, '1536x1536' ) : false;
	if ( ! $image ) {
		return null;
	}
	list( $url, $width, $height ) = $image;
	if ( str_ends_with( $url, '.avif' ) ) {
		$url                    = (string) wp_get_original_image_url( $id );
		$size                   = wp_get_attachment_metadata( $id );
		list( $width, $height ) = array( $size['width'] ?? $width, $size['height'] ?? $height );
	}
	return array(
		'url'    => $url,
		'width'  => (int) $width,
		'height' => (int) $height,
	);
}

function uwp_shaderbit_print_seo(): void {
	$page = uwp_shaderbit_prints_seo() ? uwp_shaderbit_page_facts() : null;
	if ( null === $page ) {
		return;
	}
	$photo   = $page['image'] ? $page['image'] : uwp_shaderbit_front_image();
	$image   = uwp_shaderbit_preview_image( $photo );
	$is_post = is_singular( 'post' );
	$open    = array(
		'og:type'                => $is_post ? 'article' : 'website',
		'og:site_name'           => get_bloginfo( 'name', 'display' ),
		'og:locale'              => get_locale(),
		'og:url'                 => $page['url'],
		'og:title'               => $page['title'],
		'og:description'         => $page['text'],
		'og:image'               => $image['url'] ?? '',
		'og:image:width'         => (string) ( $image['width'] ?? '' ),
		'og:image:height'        => (string) ( $image['height'] ?? '' ),
		'og:image:alt'           => $image ? trim( (string) get_post_meta( $photo, '_wp_attachment_image_alt', true ) ) : '',
		'article:published_time' => $is_post ? (string) get_the_date( 'c', get_queried_object() ) : '',
		'article:modified_time'  => $is_post ? (string) get_the_modified_date( 'c', get_queried_object() ) : '',
	);
	if ( '' !== $page['text'] ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $page['text'] ) );
	}
	foreach ( array_filter( $open, 'strlen' ) as $name => $value ) {
		printf( '<meta property="%s" content="%s">' . "\n", esc_attr( $name ), esc_attr( html_entity_decode( $value, ENT_QUOTES | ENT_HTML5, 'UTF-8' ) ) );
	}
	printf( '<meta name="twitter:card" content="%s">' . "\n", $image ? 'summary_large_image' : 'summary' );
	wp_print_inline_script_tag(
		(string) wp_json_encode(
			array(
				'@context' => 'https://schema.org',
				'@graph'   => uwp_shaderbit_graph( $page ),
			),
			JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
		),
		array( 'type' => 'application/ld+json' )
	);
}
add_action( 'wp_head', 'uwp_shaderbit_print_seo', 5 );

/**
 * All facts of the page as a list whose entries point to each other by their @id.
 */
function uwp_shaderbit_graph( array $page ): array {
	$home   = home_url( '/' );
	$url    = $page['url'];
	$ref    = static fn( string $id ): array => array( '@id' => $id );
	$studio = $ref( "{$home}#organization" );
	$graph  = array( uwp_shaderbit_schema_studio( $studio['@id'] ) );

	$graph[] = array(
		'@type'      => 'WebSite',
		'@id'        => "{$home}#website",
		'url'        => $home,
		'name'       => uwp_shaderbit_plain( get_bloginfo( 'name' ) ),
		'inLanguage' => get_bloginfo( 'language' ),
		'publisher'  => $studio,
	);

	$images = array( $page['image'], ...uwp_shaderbit_seen( 'image' ) );
	$trail  = uwp_shaderbit_schema_trail( uwp_shaderbit_seen( 'core/breadcrumbs' )[0] ?? '', $url );
	$main   = $page['image'] ? $ref( "{$home}#image-{$page['image']}" ) : null;

	$graph[] = array(
		'@type'              => is_singular() ? 'WebPage' : 'CollectionPage',
		'@id'                => "{$url}#webpage",
		'url'                => $url,
		'name'               => $page['title'],
		'description'        => $page['text'],
		'inLanguage'         => get_bloginfo( 'language' ),
		'isPartOf'           => $ref( "{$home}#website" ),
		'about'              => is_front_page() ? $studio : null,
		'breadcrumb'         => $trail ? $ref( $trail['@id'] ) : null,
		'primaryImageOfPage' => $main,
	);
	$graph[] = $trail;

	$object = get_queried_object();
	if ( is_singular( 'post' ) ) {
		$graph[] = array(
			'@type'            => 'BlogPosting',
			'@id'              => "{$url}#article",
			'headline'         => uwp_shaderbit_plain( get_the_title( $object ) ),
			'description'      => $page['text'],
			'datePublished'    => get_the_date( 'c', $object ),
			'dateModified'     => get_the_modified_date( 'c', $object ),
			'image'            => $main,
			// The page names no author, so the office speaks.
			'author'           => $studio,
			'publisher'        => $studio,
			'mainEntityOfPage' => $ref( "{$url}#webpage" ),
		);
	} elseif ( is_singular( 'uwp_project' ) ) {
		$project = uwp_shaderbit_project( $object );
		$graph[] = array(
			'@type'            => 'CreativeWork',
			'@id'              => "{$url}#project",
			'name'             => uwp_shaderbit_plain( $project['title'] ),
			'description'      => $page['text'],
			'genre'            => $project['kind'],
			'contentLocation'  => '' === $project['place'] ? null : array(
				'@type' => 'Place',
				'name'  => $project['place'],
			),
			'dateCreated'      => preg_match( '/^\d{4}$/', $project['year'] ) ? $project['year'] : null,
			'image'            => $main,
			'creator'          => $studio,
			'mainEntityOfPage' => $ref( "{$url}#webpage" ),
		);
	}

	foreach ( uwp_shaderbit_seen( 'uwp-shaderbit/service' ) as $index => $service ) {
		$link    = $service['link'] ?? '';
		$graph[] = array(
			'@type'       => 'Service',
			'@id'         => "{$url}#service-" . ( $index + 1 ),
			'name'        => uwp_shaderbit_plain( $service['title'] ?? '' ),
			'description' => uwp_shaderbit_plain( $service['text'] ?? '' ),
			'url'         => sanitize_url( uwp_shaderbit_plain( is_array( $link ) ? $link['url'] ?? '' : $link ) ),
			'provider'    => $studio,
		);
	}
	foreach ( uwp_shaderbit_seen( 'uwp-shaderbit/person' ) as $index => $person ) {
		$photo    = absint( $person['photo'] ?? 0 );
		$images[] = $photo;
		$graph[]  = array(
			'@type'       => 'Person',
			'@id'         => "{$url}#person-" . ( $index + 1 ),
			'name'        => uwp_shaderbit_plain( $person['name'] ?? '' ),
			'jobTitle'    => uwp_shaderbit_plain( $person['role'] ?? '' ),
			'description' => uwp_shaderbit_plain( $person['text'] ?? '' ),
			'image'       => $photo ? $ref( "{$home}#image-$photo" ) : null,
			'worksFor'    => $studio,
		);
	}
	$graph[] = uwp_shaderbit_schema_questions( uwp_shaderbit_seen( 'core/accordion' ), $url );
	foreach ( array_unique( array_filter( $images ) ) as $id ) {
		$graph[] = uwp_shaderbit_schema_image( $id, "{$home}#image-$id" );
	}

	$graph = array_map( static fn( ?array $node ): array => array_filter( (array) $node, static fn( $value ): bool => null !== $value && '' !== $value && array() !== $value ), $graph );
	$graph = array_values( array_filter( $graph ) );
	/**
	 * The structured data of the page, for facts that only your website knows.
	 *
	 * @param array[] $graph Entries with @type and @id.
	 */
	return array_values( (array) apply_filters( 'uwp_shaderbit_schema', $graph ) );
}

/**
 * Email and phone are left out, here every program that collects addresses could read them.
 */
function uwp_shaderbit_schema_studio( string $id ): array {
	$hours = uwp_shaderbit_hours();
	return array(
		'@type'                     => 'ProfessionalService',
		'@id'                       => $id,
		'name'                      => uwp_shaderbit_plain( get_bloginfo( 'name' ) ),
		'url'                       => home_url( '/' ),
		'description'               => uwp_shaderbit_plain( uwp_shaderbit_detail( 'claim' ) ),
		'logo'                      => get_site_icon_url(),
		'image'                     => get_site_icon_url(),
		'address'                   => uwp_shaderbit_schema_address( uwp_shaderbit_detail( 'address' ) ),
		'openingHoursSpecification' => null === $hours ? null : array(
			'@type'     => 'OpeningHoursSpecification',
			'dayOfWeek' => array_map( static fn( int $day ): string => gmdate( 'l', strtotime( "Sunday +$day days" ) ), $hours['days'] ),
			'opens'     => $hours['opens'],
			'closes'    => $hours['closes'],
		),
		'sameAs'                    => array_values(
			array_filter(
				array_map( static fn( string $name ): string => sanitize_url( uwp_shaderbit_detail( $name ) ), array_keys( uwp_shaderbit_social_fields() ) ),
				// The front page of a network is no profile.
				static fn( string $url ): bool => '' !== trim( (string) wp_parse_url( $url, PHP_URL_PATH ), '/' )
			)
		),
	);
}

/**
 * Postal code and town stand apart only when the last line is clearly made of both, such as "10119 Berlin".
 */
function uwp_shaderbit_schema_address( string $address ): ?array {
	$lines = array_values( array_filter( array_map( 'trim', explode( "\n", $address ) ) ) );
	$town  = count( $lines ) > 1 && preg_match( '/^(\d{4,5}) (\D+)$/u', end( $lines ), $found ) ? $found : array();
	return ! $lines ? null : array_filter(
		array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => implode( ', ', $town ? array_slice( $lines, 0, -1 ) : $lines ),
			'postalCode'      => $town[1] ?? '',
			'addressLocality' => $town[2] ?? '',
		)
	);
}

/**
 * The breadcrumbs as they stand on the page.
 */
function uwp_shaderbit_schema_trail( string $html, string $url ): ?array {
	$steps = array();
	$tags  = new WP_HTML_Tag_Processor( $html );
	while ( $tags->next_token() ) {
		if ( 'LI' === $tags->get_tag() && ! $tags->is_tag_closer() ) {
			$steps[] = array(
				'@type'    => 'ListItem',
				'position' => count( $steps ) + 1,
				'name'     => '',
			);
		} elseif ( $steps && 'A' === $tags->get_tag() && ! $tags->is_tag_closer() ) {
			$steps[ array_key_last( $steps ) ]['item'] = sanitize_url( (string) $tags->get_attribute( 'href' ) );
		} elseif ( $steps && '#text' === $tags->get_token_name() ) {
			$last                   = array_key_last( $steps );
			$steps[ $last ]['name'] = trim( $steps[ $last ]['name'] . $tags->get_modifiable_text() );
		}
	}
	return count( $steps ) < 2 ? null : array(
		'@type'           => 'BreadcrumbList',
		'@id'             => "{$url}#breadcrumb",
		'itemListElement' => $steps,
	);
}

/**
 * Only an accordion that is marked as questions and answers comes here.
 *
 * @param array[] $items Stored blocks "core/accordion-item".
 */
function uwp_shaderbit_schema_questions( array $items, string $url ): ?array {
	$questions = array();
	foreach ( $items as $item ) {
		$texts = array_map( static fn( array $part ): string => uwp_shaderbit_plain( uwp_shaderbit_block_html( $part ) ), $item['innerBlocks'] );
		if ( 2 === count( $texts ) && '' !== $texts[0] && '' !== $texts[1] ) {
			$questions[] = array(
				'@type'          => 'Question',
				'name'           => $texts[0],
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => $texts[1],
				),
			);
		}
	}
	return $questions ? array(
		'@type'      => 'FAQPage',
		'@id'        => "{$url}#questions",
		'isPartOf'   => array( '@id' => "{$url}#webpage" ),
		'mainEntity' => $questions,
	) : null;
}

function uwp_shaderbit_schema_image( int $id, string $name ): ?array {
	// The size the blocks print, so the address is one that stands in the page.
	$image = wp_get_attachment_image_src( $id, '2048x2048' );
	if ( ! $image ) {
		return null;
	}
	$credit = uwp_shaderbit_credit_data( $id );
	$ai     = array(
		'generated' => 'TrainedAlgorithmicMediaDigitalSource',
		'modified'  => 'CompositeWithTrainedAlgorithmicMediaDigitalSource',
	)[ $credit['ai'] ] ?? '';
	return array(
		'@type'             => 'ImageObject',
		'@id'               => $name,
		'contentUrl'        => $image[0],
		'width'             => $image[1],
		'height'            => $image[2],
		'caption'           => trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) ),
		'creditText'        => $credit['text'],
		'digitalSourceType' => '' === $ai ? '' : "https://schema.org/$ai",
	);
}
