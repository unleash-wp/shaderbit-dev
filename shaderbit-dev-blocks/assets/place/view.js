/**
 * Marks the link in a menu whose section is being read. The server cannot do it, it never sees the part of an address after "#".
 */
import { getElement, store } from '@wordpress/interactivity';

// The part of the window where reading happens: from below the header, in pixels, down to 40 percent. The first section in it
// counts. A clicked one wins while the page is on its way there.
const HEADER = 130;
const DEPTH = 40;
const ARRIVED = 1200;
const links = new Map();
const inView = new Set();
let isTraveling = false;

const mark = ( id ) => {
	for ( const [ link, section ] of links ) {
		if ( section.id === id ) {
			link.setAttribute( 'aria-current', 'location' );
		} else if ( 'location' === link.getAttribute( 'aria-current' ) ) {
			link.removeAttribute( 'aria-current' );
		}
	}
};

const update = () => {
	if ( ! isTraveling ) {
		mark( [ ...links.values() ].find( ( { id } ) => inView.has( id ) )?.id );
	}
};

const observer = new window.IntersectionObserver(
	( entries ) => {
		for ( const { target, isIntersecting } of entries ) {
			inView[ isIntersecting ? 'add' : 'delete' ]( target.id );
		}
		update();
	},
	{ rootMargin: `-${ HEADER }px 0px -${ 100 - DEPTH }%` },
);

const follow = () => {
	const id = decodeURIComponent( window.location.hash.slice( 1 ) );
	if ( ! [ ...links.values() ].some( ( section ) => section.id === id ) ) {
		return;
	}
	isTraveling = true;
	mark( id );
	setTimeout( () => {
		isTraveling = false;
		update();
	}, ARRIVED );
};
window.addEventListener( 'hashchange', follow );

store( 'uwp-shaderbit/place', {
	callbacks: {
		watch() {
			const { ref } = getElement();
			const { hash, origin, pathname } = new URL( ref.href );
			const section = document.getElementById( decodeURIComponent( hash.slice( 1 ) ) );
			if ( ! section || origin + pathname !== window.location.origin + window.location.pathname ) {
				return;
			}
			links.set( ref, section );
			observer.observe( section );
			follow();
		},
	},
	actions: {
		// Also when the address already ends with this section and does not change.
		go() {
			setTimeout( follow );
		},
	},
} );
