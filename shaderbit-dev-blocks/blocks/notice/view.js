/**
 * Hides the notice after its last day. The page may come from a cache and may stay open for long.
 */
import { getContext, store, withScope } from '@wordpress/interactivity';

const MINUTE = 60000;

store( 'uwp-shaderbit/notice', {
	callbacks: {
		end() {
			const context = getContext();
			const check = () => {
				context.isOver = Date.now() >= context.end;
			};
			check();
			const timer = setInterval( withScope( check ), MINUTE );
			return () => clearInterval( timer );
		},
	},
} );
