<?php
/**
 * Rules for the files of the theme, without WordPress: php tests/files.php
 *
 * @package shaderbit-dev
 */

// phpcs:disable WordPress.WP.AlternativeFunctions, WordPress.Security.EscapeOutput, WordPress.WP.GlobalVariablesOverride

define( 'ABSPATH', __DIR__ );
$dir    = dirname( __DIR__ );
$failed = 0;
$check  = static function ( bool $ok, string $what ) use ( &$failed ) {
	if ( ! $ok ) {
		++$failed;
		echo "FAIL $what\n";
	}
};
$files  = static function ( string $type, string ...$folders ) use ( $dir ): array {
	$found = array();
	foreach ( $folders as $folder ) {
		foreach ( new RecursiveIteratorIterator( new RecursiveDirectoryIterator( "$dir/$folder", FilesystemIterator::SKIP_DOTS ) ) as $file ) {
			if ( $type === $file->getExtension() && ! str_contains( $file->getFilename(), '.min.' ) ) {
				$found[ substr( $file, strlen( $dir ) + 1 ) ] = file_get_contents( $file );
			}
		}
	}
	return $found;
};

// Sizes are smooth steps of 0.25rem, pixels only as hairlines. Unitless factors have at most two digits.
$styles  = $files( 'scss', 'src', 'shaderbit-dev-blocks' ) + $files( 'css', 'assets', 'shaderbit-dev-blocks' ) + $files( 'json', 'styles' );
$styles += array( 'theme.json' => file_get_contents( "$dir/theme.json" ) );
$check( count( $styles ) > 40, 'the style files were found' );
foreach ( $styles as $name => $code ) {
	$code = preg_replace( '#/\*.*?\*/|^\s*//.*$#ms', '', $code );
	preg_match_all( '/(?<![\w#.])(\d*\.?\d+)(px|rem|em|vw|vh|svh|dvh|s|%)?(?![\w.])/', $code, $sizes, PREG_SET_ORDER );
	foreach ( $sizes as $size ) {
		$number = (float) $size[1];
		$unit   = $size[2] ?? '';
		$smooth = match ( $unit ) {
			'px'    => 1.0 === $number || 2.0 === $number,
			// The smallest size of the theme is the only half step.
			'rem'   => ! fmod( $number, 0.25 ) || ( 'theme.json' === $name && in_array( $number, array( 0.875, 1.125 ), true ) ),
			'em'    => in_array( $number, array( 0.03, 0.12 ), true ) || round( $number ) === $number,
			default => round( $number, 2 ) === $number,
		};
		$check( $smooth, "$name has the size $size[0]" );
	}
	$check( ! str_contains( $code, '!important' ), "$name uses !important" );
	if ( ! str_ends_with( $name, '.json' ) ) {
		$check( ! preg_match( '/#[0-9a-f]{3,8}\b(?!\))|rgb\(|hsl\(/i', $code ), "$name has a color outside theme.json" );
	}
}

// Motion never changes the size or place of other things on the page. How long and how it slows down is written once.
foreach ( $files( 'scss', 'src', 'shaderbit-dev-blocks' ) as $name => $code ) {
	$code = preg_replace( '#^\s*//.*$#m', '', $code );
	preg_match_all( '/@include transition\(([a-z-]+)/', $code, $moved );
	$check( array() === array_diff( $moved[1], array( 'opacity', 'color', 'transform', 'translate', 'scale', 'rotate', 'background-size', 'clip-path', 'stroke-dashoffset' ) ), "$name moves something that shifts the page" );
	$check( str_ends_with( $name, '_tools.scss' ) || ! preg_match( '/^\s*transition[a-z-]*:(?! none|$)|cubic-bezier|\dm?s\b/m', $code ), "$name has its own motion, use the values in _tools.scss" );
	preg_match_all( '/@keyframes [a-z-]+ (\{(?:[^{}]|(?1))*\})/', $code, $steps );
	$check( ! preg_match( '/^\s*(?!opacity|translate|scale|rotate|clip-path|background-size|stroke-dashoffset)[a-z-]+:/m', implode( $steps[1] ) ), "$name has keyframes with something that shifts the page" );
}

// Nested: one root per block, everything about it stands inside. The same name twice at the left edge is a flat list.
foreach ( $files( 'scss', 'src', 'shaderbit-dev-blocks' ) as $name => $code ) {
	preg_match_all( '/^\.([a-z][a-z0-9]*(?:-[a-z0-9]+)*)/m', $code, $roots );
	foreach ( array_filter( array_count_values( $roots[1] ), static fn( $times ) => $times > 1 ) as $root => $times ) {
		$check( false, "$name begins $times times with .$root, nest it" );
	}
	$check( ! preg_match( '/^@(media|container|supports)(?![^{]*\{\s*(:root|@view-transition))/m', $code ), "$name collects media queries at the left edge, put them into the element" );
}

// A block brings everything it needs in its own folder, so the folder works in any plugin or theme with Easy Fields.
$blocks = glob( "$dir/shaderbit-dev-blocks/blocks/*", GLOB_ONLYDIR );
$check( count( $blocks ) > 15, 'the blocks were found' );
foreach ( $blocks as $folder ) {
	$name = basename( $folder );
	$code = (string) file_get_contents( "$folder/block.php" );
	if ( str_contains( $code, "'extends'" ) ) {
		continue; // Adds a field to a block of WordPress and is no block itself.
	}
	foreach ( array( 'block.php', 'render.php', 'style.scss', 'style.css' ) as $file ) {
		$check( is_file( "$folder/$file" ), "$name has a $file" );
	}
	foreach ( array( 'api_version', 'title', 'description', 'icon', 'category', 'example', 'version' ) as $key ) {
		$check( (bool) preg_match( "/^\t'$key'\s*=>/m", $code ), "$name has the entry $key" );
	}
	$check( str_contains( $code, "=> 'uwp-shaderbit/$name'" ), "$name has its full name, or stored pages lose it" );
	$check( (bool) preg_match( "#'style'\s*=> .*'file:./style.css'#", $code ), "$name loads the style in its folder" );
	$check( ! str_contains( $code, 'render_callback' ), "$name prints with its render.php" );
	$check( is_file( "$folder/view.js" ) === (bool) preg_match( "#'view_script_module'\s*=> 'file:./view.js'#", $code ), "$name loads the view.js in its folder" );
	$check( is_file( "$folder/view.js" ) === is_file( "$folder/view.asset.php" ), "$name names what its view.js needs" );
	$check( ! str_contains( $code, "'easy_fields'" ) || ! str_contains( $code, 'autoRegister' ), "$name has fields and must not use autoRegister" );

	foreach ( array( 'block.php', 'render.php' ) as $file ) {
		$code = (string) file_get_contents( "$folder/$file" );
		$check( ! preg_match( '/\buwp_shaderbit_\w+\(/', $code ) || str_contains( $code, "function_exists( 'uwp_shaderbit_" ), "$name/$file uses the plugin without function_exists()" );
	}
	$style = is_file( "$folder/style.css" ) ? file_get_contents( "$folder/style.css" ) : '';
	$check( ! preg_match( '/var\(--(?!uwp-shaderbit-)[\w-]+\)/', $style ), "$name has a value of the theme without a fallback" );
	$check( ! preg_match( '/(?<![\w-])margin(-block|-block-start|-block-end|-top|-bottom)?: (?!0;|0 0)/', $style ), "$name makes space with a margin, use gap" );
	$check( ! preg_match( '/@media \([^)]*width/', $style ), "$name looks at the screen, not at its own width" );
}

// And nothing about a block stands outside of it.
foreach ( $files( 'scss', 'src' ) + $files( 'css', 'assets' ) + $files( 'js', 'assets' ) as $name => $code ) {
	$check( ! str_contains( $code, 'wp-block-uwp-shaderbit-' ) && ! preg_match( '#(^|/)blocks/#', $name ), "$name has code of a block, it belongs into shaderbit-dev-blocks/blocks/" );
}

// The theme is only the look, all data and blocks are in the plugin. Neither needs the other to run.
foreach ( $files( 'php', 'inc', 'patterns' ) as $name => $code ) {
	$check( ! preg_match( '/register_(post_type|taxonomy|block_type|block_bindings_source)|easy_fields_\w+\(/', $code ), "$name registers something that belongs into the plugin" );
	$check( ! preg_match( '/\buwp_shaderbit_(block|detail|project|inquiry)\w*\(/', $code ), "$name calls the plugin" );
}
foreach ( $files( 'php', 'shaderbit-dev-blocks' ) as $name => $code ) {
	$check( ! preg_match( '/\bget_(theme_file|template_directory|stylesheet_directory)/', $code ), "$name reads a file of the theme" );
}

// Saved pages hold these names. A page that uses a name that is gone shows nothing or loses a text.
$names = json_decode( (string) file_get_contents( __DIR__ . '/names.json' ), true );
$code  = implode( $files( 'php', 'patterns' ) );
foreach ( $names['patterns'] as $slug ) {
	$check( preg_match( "#^ \* Slug: $slug$#m", $code ) || is_file( "$dir/shaderbit-dev-blocks/patterns/" . basename( $slug ) . '.php' ), "the pattern $slug keeps its name" );
}
foreach ( $names['blocks'] as $name => $fields ) {
	$file = "$dir/shaderbit-dev-blocks/blocks/" . ( 'core/navigation-link' === $name ? 'menu-badge' : basename( $name ) ) . '/block.php';
	$code = is_file( $file ) ? (string) file_get_contents( $file ) : '';
	$check( str_contains( $code, "'$name'" ), "the block $name keeps its name" );
	foreach ( $fields as $field ) {
		$check( (bool) preg_match( "/^\t{1,2}'$field'\s*=>/m", $code ), "the field $field of $name keeps its name" );
	}
}

// A pattern is a copy in the page, so it holds blocks and presets and nothing that only fits this website.
foreach ( $files( 'php', 'patterns', 'shaderbit-dev-blocks/patterns' ) as $name => $code ) {
	foreach ( str_starts_with( $name, 'patterns/' ) ? array( 'Title', 'Slug', 'Description', 'Categories', 'Viewport Width' ) : array() as $header ) {
		$check( str_contains( $code, "\n * $header: " ), "$name has the header $header" );
	}
	$check( ! preg_match( '/"(ref|id|mediaId)":\s*\d|wp-image-\d|get_(posts|option|post)\(|WP_Query|\$wpdb/', $code ), "$name holds a number or data of one website" );
	$check( ! preg_match( '/\b(_e|__|esc_(html|attr)_(e|_))\(/', $code ), "$name has texts without context for translators" );
	$check( ! preg_match( '#<p[^>]*></p>#', $code ), "$name has an empty paragraph" );
}

// Sass leaves its functions as they are in a custom property without #{ }, then the browser drops the whole value.
preg_match_all( '/@function ([\w-]+)/', file_get_contents( "$dir/src/scss/_tools.scss" ), $functions );
foreach ( $files( 'css', 'assets', 'shaderbit-dev-blocks' ) as $name => $code ) {
	$check( ! preg_match( '/(?<![\w-])(' . implode( '|', $functions[1] ) . ')\(/', $code, $left ), "$name still has the Sass function " . ( $left[1] ?? '' ) );
}

// The browser gets the small files. Their version comes from the readable ones, so both have to be from the same build.
foreach ( array( '', 'shaderbit-dev-blocks/' ) as $part ) {
	$versions = require "$dir/{$part}assets/versions.php";
	$folders  = '' === $part ? array( 'assets' ) : array( 'shaderbit-dev-blocks' );
	$sources  = $files( 'css', ...$folders ) + $files( 'js', ...$folders );
	$check( count( $sources ) > 5 && count( $sources ) === count( $versions ), "{$part}assets/versions.php names every file, run npm run build" );
	foreach ( $sources as $name => $code ) {
		$check( substr( hash( 'sha256', $code ), 0, 12 ) === ( $versions[ substr( $name, strlen( $part ) ) ] ?? '' ), "$name changed after the last npm run build" );
		$check( is_file( preg_replace( '/\.(css|js)$/', '.min.$1', "$dir/$name" ) ), "$name has no small file" );
	}
}

// Scripts are files. Nothing is written into the page but the structured data, which no browser runs.
foreach ( $files( 'php', 'inc', 'shaderbit-dev-blocks', 'patterns' ) as $name => $code ) {
	$code = str_ends_with( $name, 'inc/schema.php' ) ? preg_replace( "#wp_print_inline_script_tag\((?=.*array\( 'type' => 'application/ld\+json' \)\s*\);)#s", '', $code, 1 ) : $code;
	$check( ! preg_match( '/<script|inline_script|\son(click|load|error|change)=/i', $code ), "$name writes a script into the page" );
}

// The text component takes the color of its parent, on the same element it would take away the color of the ground.
foreach ( $files( 'php', 'shaderbit-dev-blocks/blocks', 'shaderbit-dev-blocks/inc' ) as $name => $code ) {
	$check( ! preg_match( "/'class' => '[^']*uwp-ground[^']*uwp-text/", $code ), "$name has ground and text on one element" );
}

// A new website claims nothing about its owner, the menu shows the hours or nothing.
$check( ! str_contains( implode( $files( 'php', 'patterns' ) ), 'uwp-shaderbit/status {"kind":"text"' ), 'a pattern of the theme says something about the time of the owner' );

// WordPress.org must never replace these with something else of the same name.
foreach ( array( 'style.css', 'shaderbit-dev-blocks/shaderbit-dev-blocks.php' ) as $name ) {
	$check( 1 === preg_match( '#^[\s*]*Update URI:\s+https://github\.com/unleash-wp/shaderbit-dev$#m', file_get_contents( "$dir/$name" ) ), "$name has no Update URI" );
}

// Texts and PHP files.
$php = $files( 'php', 'inc', 'shaderbit-dev-blocks', 'patterns', 'demo' ) + array( 'functions.php' => file_get_contents( "$dir/functions.php" ) );
foreach ( $php + $files( 'html', 'templates', 'parts' ) as $name => $code ) {
	$check( ! preg_match( '/[\x{2013}\x{2014}\x{00B7}\x{1F300}-\x{1FAFF}]/u', $code ), "$name has a dash, a middot or an emoji" );
	// The header of the plugin names its website and license. The legal pages of UnleashWP belong to the demo only.
	$own = match ( true ) {
		str_ends_with( $name, 'credit/render.php' ) => '|www\.unleash-wp\.com/plugins/easy-fields\'|claude\.com\'|www\.kreo-pulse\.com/en/\?utm_source=uwp-shaderbit&',
		str_ends_with( $name, 'demo/content.php' )  => '|www\.unleash-wp\.com/en/(?:imprint|privacy-policy)/',
		str_ends_with( $name, 'demo/credits.php' )  => '|wordpress\.org/photos/photo/|commons\.wikimedia\.org/wiki/File:|unsplash\.com/photos/', // phpcs:ignore WordPress.WP.CapitalPDangit -- an address.
		str_ends_with( $name, 'demo/setup.php' )    => '|creativecommons\.org/publicdomain/zero/|github\.com/Instrument/|openfontlicense\.org/|unsplash\.com/license',
		str_ends_with( $name, 'inc/icons.php' )     => '|www\.unleash-wp\.com/en/plugins/easy-svg-pro/\?utm_source=uwp-shaderbit&',
		str_ends_with( $name, 'inc/schema.php' )    => '|schema\.org',
		str_ends_with( $name, 'notice.php' )        => '|www\.unleash-wp\.com/plugins/easy-fields',
		default                                     => '',
	};
	$check( str_ends_with( $name, 'shaderbit-dev-blocks.php' ) || ! preg_match( '#https?://(?!schemas\.wp\.org|www\.(?:instagram|linkedin|behance)\.|example\.com' . $own . ')#', $code ), "$name has an outside address" );
	// The product page opens in a new tab and says so.
	foreach ( array_slice( explode( 'href="https://www.unleash-wp.com/plugins/easy-fields', $code ), 1 ) as $rest ) {
		$check( str_starts_with( $rest, '" target="_blank" rel="noopener"' ) && str_contains( $rest, 'opens in a new tab' ), "$name links to the product page without a new tab" );
	}
	if ( str_ends_with( $name, '.php' ) ) {
		preg_match_all( "/\b(?:__|_e|_x|_n|esc_html__|esc_html_e|esc_attr__|esc_attr_e)\((?:[^()']|'(?:[^'\\\\]|\\\\.)*')*'([a-z-]+)'\s*\)/", $code, $domains );
		$check( array() === array_diff( $domains[1], array( str_starts_with( $name, 'shaderbit-dev-blocks/' ) ? 'shaderbit-dev-blocks' : 'shaderbit-dev' ) ), "$name has a foreign text domain" );
		if ( ! str_contains( $name, 'patterns/' ) ) {
			$check( str_contains( $code, "defined( 'ABSPATH' )" ) || 'functions.php' === $name, "$name can be opened directly" );
		}
	}
}

// Contrast of text on every section color, WCAG 2.2 AA, in the default and every variation.
$light = static function ( string $hex ): float {
	$parts = array_map(
		static function ( string $pair ): float {
			$value = hexdec( $pair ) / 255;
			return 0.04045 >= $value ? $value / 12.92 : ( ( $value + 0.055 ) / 1.055 ) ** 2.4;
		},
		str_split( ltrim( $hex, '#' ), 2 )
	);
	return 0.2126 * $parts[0] + 0.7152 * $parts[1] + 0.0722 * $parts[2];
};
foreach ( array( "$dir/theme.json", ...glob( "$dir/styles/*.json" ) ) as $file ) {
	$colors = array_column( json_decode( file_get_contents( $file ), true )['settings']['color']['palette'], 'color', 'slug' );
	foreach ( array( 'light', 'dark' ) as $index => $mode ) {
		$shade = static function ( string $slug ) use ( $colors, $index ): string {
			preg_match_all( '/#[0-9a-f]{6}/', $colors[ $slug ], $shades );
			return $shades[0][ $index ] ?? $shades[0][0];
		};
		foreach ( array( 'contrast base', 'contrast accent-5', 'contrast accent-2', 'on-accent-3 accent-3', 'on-accent-1 accent-1', 'accent-4 base', 'accent-4 accent-5' ) as $pair ) {
			list( $text, $ground, $least ) = explode( ' ', "$pair 4.5" );

			$both  = array( $light( $shade( $text ) ), $light( $shade( $ground ) ) );
			$ratio = ( max( $both ) + 0.05 ) / ( min( $both ) + 0.05 );
			$check( $ratio >= (float) $least, sprintf( '%s, %s: %s has a contrast of %.1f', basename( $file ), $mode, $pair, $ratio ) );
		}
	}
}

// Photos: each is used and stands on the page "Credits", and the page names no other.
if ( is_file( "$dir/demo/credits.php" ) ) {
	defined( 'ABSPATH' ) || define( 'ABSPATH', $dir );
	$credits = require "$dir/demo/credits.php";
	$photos  = array_map( static fn( string $file ): string => basename( $file, '.webp' ), glob( "$dir/demo/images/*.webp" ) );
	$content = (string) file_get_contents( "$dir/demo/content.php" );
	$check( count( $photos ) <= 38, 'more than 32 photos and 6 portraits' );
	foreach ( array_unique( array_merge( $photos, array_keys( $credits ) ) ) as $photo ) {
		$check( in_array( $photo, $photos, true ) && str_contains( $content, "'@$photo'" ), "$photo is named or stored, but not used" );
		// phpcs:ignore WordPress.WP.CapitalPDangit -- an address.
		$check( '' !== ( $credits[ $photo ][0] ?? '' ) && preg_match( '#^https://(wordpress\.org/photos/photo/|unsplash\.com/photos/|commons\.wikimedia\.org/wiki/File:)#', $credits[ $photo ][1] ?? '' ), "$photo has no photographer or source" );
	}
}

// In the phone menu one rule moves the entries and the rows of their submenus. A rule with a transition of its own would end the other.
preg_match( '/overlay__menu > \.wp-block-navigation__container > [^{]*\{[^}]*transition:([^;]*);/s', file_get_contents( "$dir/assets/css/core/navigation.css" ), $moves );
$check( str_contains( $moves[1] ?? '', 'grid-template-rows' ), 'a submenu in the phone menu jumps open' );

// A duration that a style asks for arrives in its CSS.
foreach ( $files( 'scss', 'src/scss', 'shaderbit-dev-blocks' ) as $name => $code ) {
	preg_match_all( '/@include transition\(([a-z-]+),[^)]*\$duration: \$([a-z]+)/', $code, $asked, PREG_SET_ORDER );
	$css = str_starts_with( basename( $name ), '_' ) ? '' : file_get_contents( $dir . '/' . str_replace( array( 'src/scss/', '.scss' ), array( 'assets/css/', '.css' ), $name ) );
	foreach ( '' === $css ? array() : $asked as list( , $property, $duration ) ) {
		$check( str_contains( $css, "transition: $property var(--wp--custom--motion--$duration," ), "$name moves $property in another time than $duration" );
	}
}

// Every text can be translated: it stands in the template of its part.
foreach ( array(
	'shaderbit-dev'        => array( 'languages/shaderbit-dev.pot', array( 'inc', 'patterns' ) ),
	'shaderbit-dev-blocks' => array( 'shaderbit-dev-blocks/languages/shaderbit-dev-blocks.pot', array( 'shaderbit-dev-blocks' ) ),
) as $domain => list( $pot, $folders ) ) {
	$known = is_file( "$dir/$pot" ) ? file_get_contents( "$dir/$pot" ) : '';
	$known = str_replace( "\"\n\"", '', $known );
	foreach ( $files( 'php', ...$folders ) as $name => $code ) {
		preg_match_all( "/\\b(?:esc_html|esc_attr)?_(?:_|e|x|ex|html__|attr__)\\(\\s*'((?:[^'\\\\\\\\]|\\\\\\\\.)*)'/", $code, $texts );
		foreach ( $texts[1] as $text ) {
			$check( str_contains( $known, 'msgid "' . addcslashes( stripslashes( $text ), '"\\' ) . '"' ), "$pot misses a text of $name, run npm run pot: $text" );
		}
	}
}

// Every part names its maker and the same license, and both texts are beside it.
foreach ( array( 'style.css', 'readme.txt', 'shaderbit-dev-blocks/readme.txt', 'shaderbit-dev-blocks/shaderbit-dev-blocks.php' ) as $name ) {
	$head = preg_replace( '/^ \* |(?<=:) +/m', '', file_get_contents( "$dir/$name" ) );
	$check( str_contains( $head, "Author:UnleashWP\nAuthor URI:https://www.unleash-wp.com\n" ), "$name does not name UnleashWP as the author" );
	$check( str_contains( $head, "License:UnleashWP Starter Theme License, PHP code GPL-2.0-or-later\nLicense URI:https://github.com/unleash-wp/shaderbit-dev/blob/main/LICENSE.md\n" ), "$name names another license" );
}
foreach ( array( '', 'shaderbit-dev-blocks/' ) as $part ) {
	$check( str_starts_with( (string) file_get_contents( "$dir/{$part}LICENSE.md" ), "# UnleashWP Starter Theme License\n\nCopyright" ), "{$part}LICENSE.md is not our license" );
	$check( str_contains( (string) file_get_contents( "$dir/{$part}licenses/GPL-2.0.txt" ), 'GNU GENERAL PUBLIC LICENSE' ), "{$part}licenses/GPL-2.0.txt is not the GPL" );
}
// The simple rule of the license stands wherever somebody reads about it, with the same words.
foreach ( array( 'README.md', 'AGENTS.md', 'readme.txt', 'shaderbit-dev-blocks/readme.txt' ) as $name ) {
	foreach ( array( 'Your own website, private or for your own company: free.', 'Free projects for the community: free.', 'Websites for clients, a paid product or SaaS: Enterprise License, business@unleash-wp.com.' ) as $rule ) {
		$check( str_contains( file_get_contents( "$dir/$name" ), $rule ), "$name misses the rule: $rule" );
	}
}

// The only file for Claude Code in the repository names the marketplace with the skills. Settings of a person stay out.
$check( is_array( json_decode( (string) file_get_contents( "$dir/.claude/settings.json" ), true ) ), '.claude/settings.json is no valid JSON' );
if ( file_exists( "$dir/.git" ) ) {
	exec( 'git -C ' . escapeshellarg( $dir ) . ' ls-files .claude', $tracked ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.system_calls_exec -- a test on the command line.
	$check( array( '.claude/settings.json' ) === $tracked, 'the repository has more or less than settings.json in .claude: ' . implode( ' ', $tracked ) );
}

echo $failed ? "$failed file checks failed\n" : "Files ok\n";
exit( $failed ? 1 : 0 );
