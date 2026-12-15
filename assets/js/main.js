document.addEventListener( 'DOMContentLoaded', () => {
	const { translations, endpoint, nonce } = window.innovlatuqueData || {};
	const root = document.documentElement;
	let language = 'fr';

	function remember( key, value ) {
		try {
			localStorage.setItem( key, value );
		} catch {
			// Le choix reste actif pour cette page.
		}
	}

	function translate( lang ) {
		const labels = translations?.[ lang ];
		if ( ! labels ) {
			return;
		}
		language = lang;
		root.lang = lang === 'fr' ? 'fr-CA' : 'en-CA';
		document.querySelectorAll( '[data-lang]' ).forEach( ( element ) => {
			const label = labels[ element.dataset.lang ];
			if ( typeof label === 'string' ) {
				element.textContent = label;
			}
		} );
		document.querySelectorAll( '[data-lang-switcher]' ).forEach( ( button ) => {
			button.textContent = lang === 'fr' ? 'EN' : 'FR';
			button.hidden = false;
		} );
	}

	try {
		language = localStorage.getItem( 'lang' ) === 'en' ? 'en' : 'fr';
	} catch {
		// Conserver le français si le stockage est désactivé.
	}
	translate( language );
	document.querySelectorAll( '[data-lang-switcher]' ).forEach( ( button ) => {
		button.addEventListener( 'click', () => {
			translate( language === 'fr' ? 'en' : 'fr' );
			remember( 'lang', language );
		} );
	} );

	const mode = document.getElementById( 'dark-mode-toggle' );
	if ( mode ) {
		mode.hidden = false;
		mode.setAttribute( 'aria-pressed', root.classList.contains( 'dark' ) );
		mode.addEventListener( 'click', () => {
			const dark = root.classList.toggle( 'dark' );
			mode.setAttribute( 'aria-pressed', dark );
			remember( 'innovlatuque-mode', dark ? 'dark' : 'light' );
		} );
	}

	function bindDialog( button, dialog ) {
		if ( ! button || ! dialog?.showModal ) {
			return;
		}
		button.hidden = false;
		button.addEventListener( 'click', () => {
			dialog.showModal();
			button.setAttribute( 'aria-expanded', 'true' );
		} );
		dialog.addEventListener( 'close', () => button.setAttribute( 'aria-expanded', 'false' ) );
		dialog.addEventListener( 'click', ( event ) => {
			const box = dialog.getBoundingClientRect();
			if ( event.target.closest( 'a, [data-lang-switcher]' ) ||
				( event.target === dialog && ( event.clientX < box.left || event.clientX > box.right ||
					event.clientY < box.top || event.clientY > box.bottom ) ) ) {
				dialog.close();
			}
		} );
	}

	bindDialog( document.getElementById( 'mobile-menu-button' ), document.getElementById( 'mobile-menu-panel' ) );
	bindDialog( document.querySelector( '.js-open-modal' ), document.getElementById( 'project-modal' ) );

	const track = document.querySelector( '.featured-posts' );
	const controls = document.getElementById( 'featured-controls' );
	if ( track && controls && track.children.length > 1 ) {
		const update = () => {
			controls.hidden = track.scrollWidth <= track.clientWidth + 1;
			controls.firstElementChild.disabled = track.scrollLeft <= 1;
			controls.lastElementChild.disabled = track.scrollLeft + track.clientWidth >= track.scrollWidth - 1;
		};
		const slide = ( direction ) => {
			const step = track.children[ 1 ].offsetLeft - track.children[ 0 ].offsetLeft;
			track.scrollBy( { left: direction * step } );
		};
		controls.firstElementChild.addEventListener( 'click', () => slide( -1 ) );
		controls.lastElementChild.addEventListener( 'click', () => slide( 1 ) );
		track.addEventListener( 'scroll', update, { passive: true } );
		window.addEventListener( 'resize', update );
		update();
	}

	function bindAssistant( task ) {
		const form = document.getElementById( task + '-form' );
		if ( ! form || ! endpoint || ! nonce || ! translations?.[ language ] ) {
			return;
		}
		const field = form.querySelector( 'input, textarea' );
		const button = form.querySelector( '[type="submit"]' );
		const output = form.querySelector( '[role="status"]' );
		form.closest( 'section, dialog' ).hidden = false;

		form.addEventListener( 'submit', async ( event ) => {
			event.preventDefault();
			const text = field.value.trim();
			const labels = translations[ language ];
			if ( ! text ) {
				output.textContent = labels.empty;
				field.focus();
				return;
			}
			button.disabled = true;
			output.textContent = labels.loading;
			try {
				const response = await fetch( endpoint, {
					method: 'POST',
					credentials: 'same-origin',
					headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': nonce },
					body: JSON.stringify( { task, text, lang: language } ),
				} );
				if ( ! response.ok ) {
					output.textContent = [ 401, 403 ].includes( response.status ) ? labels.expired : labels.error;
					return;
				}
				const result = await response.json();
				output.textContent = typeof result.text === 'string' && result.text.trim() ? result.text : labels.error;
			} catch {
				output.textContent = labels.error;
			} finally {
				button.disabled = false;
			}
		} );
	}

	bindAssistant( 'ideas' );
	bindAssistant( 'improve' );
} );
