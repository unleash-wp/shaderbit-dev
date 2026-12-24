/**
 * The icon of a step draws itself once it stands well inside the window, and again when the mouse comes. Without this file it is simply there.
 */
import { getElement, store } from '@wordpress/interactivity';

// How far above the lower edge of the window an icon starts, as a part of its height.
const START = 0.2;
const isStill = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

const draw = ( icon, step ) => {
	icon.style.setProperty( '--uwp-reveal-step', step );
	icon.classList.remove( 'is-waiting' );
	icon.classList.add( 'is-drawing' );
};

// The room above counts as seen, so nothing stays hidden after a jump.
const observer = new window.IntersectionObserver(
	( entries ) => {
		const seen = entries.filter( ( { isIntersecting } ) => isIntersecting );
		seen.forEach( ( { target }, step ) => {
			observer.unobserve( target );
			draw( target, step );
		} );
	},
	{ rootMargin: `1000000px 0px -${ START * 100 }%` },
);

store( 'uwp-shaderbit/steps', {
	actions: {
		again() {
			const icon = getElement().ref.querySelector( '.wp-block-uwp-shaderbit-steps__icon' );
			if ( isStill || ! icon || icon.classList.contains( 'is-waiting' ) ) {
				return;
			}
			const moves = icon.getAnimations( { subtree: true } );
			if ( moves.some( ( { playState } ) => 'running' === playState ) ) {
				return;
			}
			icon.classList.remove( 'is-drawing' );
			void icon.offsetWidth; // Lets the browser forget the finished animation.
			draw( icon, 0 );
		},
	},
	callbacks: {
		wait() {
			const { ref } = getElement();
			const { top } = ref.getBoundingClientRect();
			const line = window.innerHeight * ( 1 - START );
			// Already seen, or so low on the page that it never reaches the line.
			const { scrollHeight } = document.documentElement;
			if ( isStill || top < line || top + window.scrollY > scrollHeight - ( window.innerHeight * START ) ) {
				return;
			}
			ref.classList.add( 'is-waiting' );
			observer.observe( ref );
		},
	},
} );
