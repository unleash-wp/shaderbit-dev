// SCSS into readable CSS. More words go to Sass, such as --watch.
import { spawnSync } from 'node:child_process';
import { plugin } from './plugin.mjs';

const parts = [ 'blocks', 'assets', 'components', 'objects' ];
const folders = parts.map( ( part ) => `${ plugin }/${ part }` );
const { status } = spawnSync(
	process.execPath,
	[
		'node_modules/sass/sass.js',
		'--no-source-map',
		'--style=expanded',
		'--load-path=src/scss',
		'src/scss:assets/css',
		...( plugin ? folders.map( ( folder ) => `${ folder }:${ folder }` ) : [] ),
		...process.argv.slice( 2 ),
	],
	{ stdio: 'inherit' },
);
process.exit( status ?? 1 );
