/**
 * Light/dark switch. The site opens in the mode chosen by the administrator (Appearance →
 * Light / dark); the visitor's choice is kept while browsing (sessionStorage, no cookies) and
 * applied before painting by the inline script in <head> (see functions.php).
 */
( function () {
	const KEY = 'acsScheme';
	const root = document.documentElement;

	function set( scheme ) {
		root.dataset.scheme = scheme;
		try {
			window.sessionStorage.setItem( KEY, scheme );
		} catch ( e ) {}
		document.querySelectorAll( '.acs-scheme-toggle' ).forEach( function ( button ) {
			button.setAttribute( 'aria-pressed', 'dark' === scheme ? 'true' : 'false' );
		} );
	}

	set( 'dark' === root.dataset.scheme ? 'dark' : 'light' );

	document.addEventListener( 'click', function ( e ) {
		if ( e.target.closest( '.acs-scheme-toggle' ) ) {
			set( 'dark' === root.dataset.scheme ? 'light' : 'dark' );
		}
	} );
} )();
