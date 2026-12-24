// Writes a small file beside every stylesheet and script, and the version of each from its content. Theme and plugin each have their list.
import { createHash } from 'node:crypto';
import { globSync, readFileSync, writeFileSync } from 'node:fs';
import { transformSync } from 'esbuild';
import { compileString } from 'sass';
import { plugin } from './plugin.mjs';

const small = ( file, source ) =>
	file.endsWith( '.css' )
		? compileString( source, { syntax: 'css', style: 'compressed' } ).css
		: transformSync( source, { minify: true } ).code;

for ( const [ folder, pattern ] of [
	[ '.', 'assets/**/*.{css,js}' ],
	...( plugin
		? [ [ plugin, '{assets,blocks,components,objects}/**/*.{css,js}' ] ]
		: [] ),
] ) {
	const versions = globSync( pattern, { cwd: folder } )
		.filter( ( file ) => ! file.includes( '.min.' ) )
		.sort()
		.map( ( file ) => {
			const source = readFileSync( `${ folder }/${ file }`, 'utf8' );
			writeFileSync(
				`${ folder }/${ file.replace( /\.(css|js)$/, '.min.$1' ) }`,
				small( file, source ).trimEnd() + '\n',
			);
			const hash = createHash( 'sha256' ).update( source ).digest( 'hex' );
			return `\t'${ file }' => '${ hash.slice( 0, 12 ) }',\n`;
		} );
	writeFileSync(
		`${ folder }/assets/versions.php`,
		`<?php\n/** Written by \`npm run build\`. */\nif ( ! defined( 'ABSPATH' ) ) {\n\texit;\n}\nreturn array(\n${ versions.join( '' ) });\n`,
	);
}
