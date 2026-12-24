/**
 * The header leaves while the visitor scrolls down and returns with the first scroll up. Without this file it stays.
 */

// Smaller movements of the page are no change of direction.
const THRESHOLD = 8;

const header = document.querySelector( '.uwp-shaderbit-header--overlay' );

if ( header ) {
	const { classList, previousElementSibling: notice } = header;
	let turn = 0;
	let isWaiting = false;

	// A trackpad pulls the page beyond both ends and lets it swing back. That is no scrolling.
	const position = () => Math.max( 0, Math.min( window.scrollY, document.documentElement.scrollHeight - window.innerHeight ) );
	const isAtTop = () => position() <= ( notice?.offsetHeight ?? 0 ) + THRESHOLD;

	const update = () => {
		isWaiting = false;
		const now = position();
		// The first row of the phone menu lies exactly on the header.
		header.style.setProperty( '--uwp-shaderbit-header-top', `${ header.offsetTop - window.scrollY }px` );

		if ( isAtTop() ) {
			classList.remove( 'is-away', 'is-solid' );
			turn = now;
			return;
		}

		// The farthest point since the last change of direction.
		const isAway = classList.contains( 'is-away' );
		turn = isAway ? Math.max( turn, now ) : Math.min( turn, now );
		if ( Math.abs( now - turn ) > THRESHOLD ) {
			turn = now;
			classList.toggle( 'is-away', ! isAway );
			// It also gets its ground at once when it stays: with reduced motion, an open menu or the keyboard in it.
			if ( isAway || 'none' === window.getComputedStyle( header ).translate ) {
				classList.add( 'is-solid' );
			}
		}
	};

	window.addEventListener( 'scroll', () => {
		if ( ! isWaiting ) {
			isWaiting = true;
			window.requestAnimationFrame( update );
		}
	}, { passive: true } );
	header.addEventListener( 'click', update, true );

	// The ground changes out of sight, so the header returns finished.
	header.addEventListener( 'transitionend', ( { target, propertyName } ) => {
		if ( target === header && 'translate' === propertyName && classList.contains( 'is-away' ) ) {
			classList.add( 'is-solid' );
		}
	} );

	turn = position();
	update();
	classList.toggle( 'is-solid', ! isAtTop() );

	// After going back the page starts further down. The ground is then there without a fade.
	header.getAnimations( { subtree: true } ).forEach( ( animation ) => animation.finish() );
}
