/**
 * A row that scrolls. Arrows, keys and dragging with the mouse end at a tile. Swiping and the wheel belong to the browser,
 * because any stop we add there starts while the row still runs out. The file knows only the row and its list items, so it works for any block with the same attributes.
 */
import { getContext, getElement, store, withScope, withSyncEvent } from '@wordpress/interactivity';

const CLICK = 5; // Pixels the mouse may move and it is still a click.
const SPRING = 9; // A spring that never swings: a step begins and ends softly and takes about 0.8 seconds.
const FOLLOW = 16; // How closely the row follows the mouse. Lower is softer.
const REACH = 320; // How far the row runs on after letting go, in milliseconds of its last speed.

const isStill = window.matchMedia( '(prefers-reduced-motion: reduce)' );

const rows = new WeakMap();
const row = ( track ) => rows.get( track ) ?? rows.set( track, {} ).get( track );

// Languages that run from right to left count below zero.
const stops = ( track ) => {
	const room = track.scrollWidth - track.clientWidth;
	const [ first, ...others ] = track.querySelectorAll( 'li' );
	return [ first, ...others ].map( ( { offsetLeft } ) => {
		const place = offsetLeft - first.offsetLeft;
		return Math.sign( place ) * Math.min( Math.abs( place ), room );
	} );
};

const nearest = ( track, place ) => stops( track ).reduce( ( best, stop ) => ( Math.abs( stop - place ) < Math.abs( best - place ) ? stop : best ) );

const halt = ( track ) => {
	window.cancelAnimationFrame( row( track ).frame );
	rows.delete( track );
	track.classList.remove( 'is-gliding' );
};

// "push" is the speed of the hand in pixels per millisecond. The row goes on with it and slows down until it rests at the target.
const glide = ( track, target, push = 0 ) => {
	const way = target - track.scrollLeft;
	if ( isStill.matches || Math.abs( way ) < 1 ) {
		halt( track );
		track.scrollLeft = target;
		return;
	}
	const before = row( track );
	window.cancelAnimationFrame( before.frame );
	// Faster than this the spring would swing beyond the target.
	const speed = Math.sign( way ) * Math.min( Math.max( push * 1000 * Math.sign( way ), 0 ), Math.abs( way ) * SPRING );
	const state = { target, place: before.place ?? track.scrollLeft, speed: before.speed ?? speed };
	rows.set( track, state );
	track.classList.add( 'is-gliding' );
	let last;
	const draw = ( now ) => {
		const time = Math.min( now - ( last ?? now ), 32 ) / 1000;
		last = now;
		const away = state.place - target;
		const drift = state.speed + ( SPRING * away );
		const fade = Math.exp( -SPRING * time );
		state.place = target + ( ( away + ( drift * time ) ) * fade );
		state.speed = ( state.speed - ( SPRING * drift * time ) ) * fade;
		if ( Math.abs( state.place - target ) < 0.5 && Math.abs( state.speed ) < 5 ) {
			halt( track );
			track.scrollLeft = target;
			return;
		}
		track.scrollLeft = state.place;
		state.frame = window.requestAnimationFrame( draw );
	};
	state.frame = window.requestAnimationFrame( draw );
};

// Quick clicks add up, because the next step begins at the goal of the last one.
const move = ( track, direction ) => {
	const place = row( track ).target ?? track.scrollLeft;
	const ahead = stops( track ).filter( ( stop ) => ( stop - place ) * direction > 2 );
	if ( ahead.length ) {
		glide( track, direction > 0 ? Math.min( ...ahead ) : Math.max( ...ahead ) );
	}
};

const forward = ( track ) => ( window.getComputedStyle( track ).direction === 'rtl' ? -1 : 1 );
const trackOf = ( ref ) => ref.closest( '[data-wp-interactive]' ).querySelector( '[data-wp-on--scroll]' );

const measure = ( track, context ) => {
	const room = track.scrollWidth - track.clientWidth;
	const place = Math.abs( track.scrollLeft );
	context.canScroll = room > 1;
	context.atStart = place < 2;
	context.atEnd = place > room - 2;
	context.progress = `${ ( place + track.clientWidth ) / track.scrollWidth } 1`;
};

store( 'uwp-shaderbit/team', {
	actions: {
		previous() {
			const track = trackOf( getElement().ref );
			move( track, -forward( track ) );
		},
		next() {
			const track = trackOf( getElement().ref );
			move( track, forward( track ) );
		},
		press: withSyncEvent( ( event ) => {
			const direction = { ArrowLeft: -1, ArrowRight: 1 }[ event.key ];
			const { ref } = getElement();
			if ( direction && event.target === ref ) {
				event.preventDefault();
				move( ref, direction );
			}
		} ),
		wheel() {
			halt( getElement().ref );
		},
		follow() {
			measure( getElement().ref, getContext() );
		},
		drag( { button, clientX: from, pointerType } ) {
			if ( pointerType !== 'mouse' || button !== 0 ) {
				return;
			}
			const { ref } = getElement();
			halt( ref );
			const place = ref.scrollLeft;
			let goal = place;
			let shown = place;
			let speed = 0;
			let last;
			let frame;
			ref.classList.add( 'is-held' );

			// The mouse reports in steps. The row follows frame by frame, so nobody sees them.
			const draw = ( now ) => {
				const time = Math.min( now - ( last ?? now ), 32 );
				last = now;
				const way = ( goal - shown ) * ( 1 - Math.exp( ( -FOLLOW * time ) / 1000 ) );
				shown += way;
				speed = time ? way / time : speed;
				ref.scrollLeft = shown;
				frame = window.requestAnimationFrame( draw );
			};
			const follow = ( { clientX } ) => {
				if ( ! frame && Math.abs( clientX - from ) > CLICK ) {
					ref.classList.add( 'is-dragged' );
					frame = window.requestAnimationFrame( draw );
				}
				const room = forward( ref ) * ( ref.scrollWidth - ref.clientWidth );
				goal = Math.max( Math.min( 0, room ), Math.min( place - ( clientX - from ), Math.max( 0, room ) ) );
			};
			const stop = () => {
				window.cancelAnimationFrame( frame );
				window.removeEventListener( 'pointermove', follow );
				window.removeEventListener( 'pointerup', stop );
				window.removeEventListener( 'pointercancel', stop );
				ref.classList.remove( 'is-held', 'is-dragged' );
				if ( ! frame ) {
					return;
				}
				// Letting go after dragging is no click on a link below the mouse.
				const block = ( click ) => {
					click.preventDefault();
					click.stopPropagation();
				};
				ref.addEventListener( 'click', block, { capture: true } );
				window.setTimeout( () => ref.removeEventListener( 'click', block, { capture: true } ) );

				glide( ref, nearest( ref, shown + ( speed * REACH ) ), speed );
			};
			window.addEventListener( 'pointermove', follow );
			window.addEventListener( 'pointerup', stop );
			window.addEventListener( 'pointercancel', stop );
		},
	},
	callbacks: {
		watch() {
			const { ref } = getElement();
			const context = getContext();
			const observer = new window.ResizeObserver( withScope( () => measure( ref, context ) ) );
			observer.observe( ref );
			const still = ( event ) => event.preventDefault();
			ref.addEventListener( 'dragstart', still );
			return () => {
				halt( ref );
				observer.disconnect();
				ref.removeEventListener( 'dragstart', still );
			};
		},
	},
} );
