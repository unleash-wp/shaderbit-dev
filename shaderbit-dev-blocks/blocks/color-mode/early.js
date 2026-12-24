/**
 * Sets the stored choice before the first paint, so no page flashes in the wrong colors.
 */
try {
	const mode = window.localStorage.getItem( 'uwp-shaderbit-color-mode' );
	if ( mode === 'light' || mode === 'dark' ) {
		document.documentElement.dataset.colorMode = mode;
	}
} catch {
	// Storage is blocked, the device decides.
}
