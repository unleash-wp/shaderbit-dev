// Where the plugin is: inside the theme in the repository, beside it on a website that was set up from the two ZIP files.
import { existsSync } from 'node:fs';

export const plugin = [
	'shaderbit-dev-blocks',
	'../../plugins/shaderbit-dev-blocks',
].find( ( folder ) => existsSync( folder ) );

if ( ! plugin ) {
	console.log( 'The plugin shaderbit-dev-blocks was not found, only the theme is built.' ); // eslint-disable-line no-console
}
