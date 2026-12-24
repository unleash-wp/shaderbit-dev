/**
 * Elements with the class "uwp-reveal" fade in once when they come into view. Without this file the style sheet shows them.
 */
import { getElement, store } from '@wordpress/interactivity';

const LAST_STEP = 5;
const EDGE = 0.06; // An element begins when it is this far in the window, so the movement is seen.
const PAUSE = 300; // What stands below the first section waits a moment for it.
const isStill = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

const show = ( entries ) => {
	const seen = entries.filter( ( { isIntersecting } ) => isIntersecting );
	// In the order of reading, so a heading comes before its tiles.
	seen.sort( ( { boundingClientRect: a }, { boundingClientRect: b } ) => Math.round( a.top - b.top ) || a.left - b.left );
	let step = 0;
	for ( const { target, boundingClientRect: { bottom } } of seen ) {
		observer.unobserve( target );
		// What is already passed comes at once.
		if ( bottom > 0 ) {
			target.style.setProperty( '--uwp-reveal-step', Math.min( step++, LAST_STEP ) );
			target.classList.add( 'is-coming' );
		}
		target.classList.remove( 'is-waiting' );
	}
};

// The room above counts as seen, so nothing stays hidden after a jump to an anchor or the end of the page.
const observer = new window.IntersectionObserver( show, { rootMargin: `1000000px 0px -${ EDGE * 100 }%` } );

// At the very end of a page nothing could bring an element far enough into the window. Beside the window waits the rest of a
// slider, which must not fade while somebody swipes.
const canCome = ( { left, right, top } ) => {
	const { clientWidth, scrollHeight } = document.documentElement;
	return left < clientWidth && right > 0 && top + window.scrollY < scrollHeight - ( EDGE * window.innerHeight );
};

// Afterwards the element has only its own transitions again.
const finish = ( { target, currentTarget, propertyName } ) => {
	if ( target === currentTarget && propertyName === 'opacity' ) {
		target.classList.remove( 'is-coming' );
		target.removeEventListener( 'transitionend', finish );
	}
};

store( 'uwp/reveal', {
	callbacks: {
		wait() {
			const { ref } = getElement();
			// A block that sets a class of its own at the start writes the whole attribute again. This comes after it.
			window.requestAnimationFrame( () => {
				if ( ! isStill && canCome( ref.getBoundingClientRect() ) ) {
					ref.classList.add( 'is-waiting' );
					ref.addEventListener( 'transitionend', finish );
					window.setTimeout( () => observer.observe( ref ), PAUSE );
				}
				// From here on only the marked elements are hidden, see style.scss.
				window.requestAnimationFrame( () => document.documentElement.classList.add( 'is-revealing' ) );
			} );
		},
	},
} );
