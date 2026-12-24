/**
 * Keeps the opening status right on a cached page and while the page stays open.
 */
import { getContext, store, withScope } from '@wordpress/interactivity';

const MINUTE = 60000;

store( 'uwp-shaderbit/status', {
	callbacks: {
		keepCurrent() {
			const context = getContext();
			const update = () => {
				const now = Date.now();
				const latest = context.changes.findLast(
					( { from } ) => from <= now,
				);
				if ( latest ) {
					context.text = latest.text;
				}
			};
			update();
			const timer = setInterval( withScope( update ), MINUTE );
			return () => clearInterval( timer );
		},
	},
} );
