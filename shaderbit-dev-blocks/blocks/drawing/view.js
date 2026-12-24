/**
 * The drawing comes when a third of it is on the screen, and goes when it leaves. Without this file it is simply there.
 */
import { getElement, store } from '@wordpress/interactivity';

const PART = 0.35;

store( 'uwp-shaderbit/drawing', {
	callbacks: {
		watch() {
			const { ref } = getElement();
			const observer = new window.IntersectionObserver(
				( [ { intersectionRatio } ] ) => ref.classList.toggle( 'is-away', intersectionRatio < PART ),
				{ threshold: PART },
			);
			observer.observe( ref );
			return () => observer.disconnect();
		},
	},
} );
