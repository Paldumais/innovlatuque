// Appliquer le choix avant le premier rendu, même si le stockage est bloqué.
( () => {
	let dark = window.matchMedia( '(prefers-color-scheme: dark)' ).matches;
	try {
		const saved = localStorage.getItem( 'innovlatuque-mode' );
		if ( saved === 'dark' || saved === 'light' ) {
			dark = saved === 'dark';
		}
	} catch {
		// Conserver le choix du système.
	}
	document.documentElement.classList.toggle( 'dark', dark );
} )();
