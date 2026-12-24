/**
 * Filters and pages the project list without a new page. Without this file the choices are normal links.
 */
import { getElement, store, withSyncEvent } from '@wordpress/interactivity';

const router = () => import( '@wordpress/interactivity-router' );

const isPlainClick = ( event ) =>
	0 === event.button &&
	! event.metaKey &&
	! event.ctrlKey &&
	! event.shiftKey &&
	! event.altKey;

const { state } = store( 'uwp-shaderbit/project-list', {
	state: { isLoading: false },
	actions: {
		show: withSyncEvent( function* ( event ) {
			if ( ! isPlainClick( event ) ) {
				return;
			}
			event.preventDefault();
			const { ref } = getElement();
			const list = ref.closest( '[data-wp-router-region]' );
			const isPage = ref.matches( '.page-numbers' );
			state.isLoading = true;
			try {
				const { actions } = yield router();
				yield actions.navigate( ref.href, { loadingAnimation: false } );
				if ( isPage ) {
					// On to the first project of the new page, also for the keyboard.
					list.querySelector( 'li a' )?.focus();
				}
			} finally {
				state.isLoading = false;
			}
		} ),
	},
	callbacks: {
		*prefetch() {
			const { ref } = getElement();
			const { actions } = yield router();
			yield actions.prefetch( ref.href );
		},
	},
} );
