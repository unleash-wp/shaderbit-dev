/**
 * Tells the style where the mouse came in or went out, and how far the farthest corner is from there. Without this file, and
 * for the keyboard, the color opens from the middle.
 */
import { getElement, store, withSyncEvent } from '@wordpress/interactivity';

store( 'uwp-shaderbit/fill', {
	actions: {
		follow: withSyncEvent( ( { clientX, clientY } ) => {
			const { ref } = getElement();
			const { left, top, width, height } = ref.getBoundingClientRect();
			const x = clientX - left;
			const y = clientY - top;
			const reach = Math.hypot( Math.max( x, width - x ), Math.max( y, height - y ) );
			ref.style.setProperty( '--uwp-shaderbit-x', `${ x }px` );
			ref.style.setProperty( '--uwp-shaderbit-y', `${ y }px` );
			ref.style.setProperty( '--uwp-shaderbit-reach', `${ reach }px` );
		} ),
	},
} );
