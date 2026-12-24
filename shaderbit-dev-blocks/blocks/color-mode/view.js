/**
 * Switches between light and dark. Without a choice, or when the choice is what the device shows anyway, the page
 * follows the device. The choice stays in the browser and counts in all open tabs.
 */
import { store } from '@wordpress/interactivity';

const KEY = 'uwp-shaderbit-color-mode';
const root = document.documentElement;
const device = window.matchMedia( '(prefers-color-scheme: dark)' );
const calm = window.matchMedia( '(prefers-reduced-motion: reduce)' );
const showsDark = () =>
	root.dataset.colorMode
		? root.dataset.colorMode === 'dark'
		: device.matches;

const { state } = store( 'uwp-shaderbit/color-mode', {
	state: {
		isDark: showsDark(),
	},
	actions: {
		toggle() {
			const isDark = ! showsDark();
			const choice = isDark ? 'dark' : 'light';
			const mode = isDark === device.matches ? '' : choice;
			try {
				window.localStorage.setItem( KEY, mode );
			} catch {
				// Storage is blocked, the choice counts for this page.
			}
			if ( calm.matches || ! document.startViewTransition ) {
				apply( mode );
			} else {
				document.startViewTransition( () => apply( mode ) );
			}
		},
	},
	callbacks: {
		follow() {
			const update = () => {
				state.isDark = showsDark();
			};
			const fromOtherTab = ( { key, newValue } ) =>
				key === KEY && apply( newValue );
			device.addEventListener( 'change', update );
			window.addEventListener( 'storage', fromOtherTab );
			return () => {
				device.removeEventListener( 'change', update );
				window.removeEventListener( 'storage', fromOtherTab );
			};
		},
	},
} );

function apply( mode ) {
	if ( mode ) {
		root.dataset.colorMode = mode;
	} else {
		delete root.dataset.colorMode;
	}
	state.isDark = showsDark();
}
