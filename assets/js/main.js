document.addEventListener( 'DOMContentLoaded', () => {
	const schedules = document.querySelectorAll( '#transport details' );
	if ( schedules.length === 2 ) {
		const day = new Intl.DateTimeFormat( 'en-US', { timeZone: 'America/Toronto', weekday: 'short' } ).format();
		if ( day !== 'Sat' ) {
			schedules[ day === 'Fri' || day === 'Sun' ? 1 : 0 ].open = true;
		}
	}

	const { translations } = window.innovlatuqueData || {};
	const root = document.documentElement;
	const switcher = document.querySelector( '[data-lang-switcher]' );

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
		root.lang = lang === 'fr' ? 'fr-CA' : 'en-CA';
		document.querySelectorAll( '[data-lang]' ).forEach( ( element ) => {
			const key = element.dataset.lang;
			const label = labels[ key ] ?? labels.assistant?.[ key ];
			if ( typeof label === 'string' && element.textContent.trim() !== label ) {
				element.textContent = label;
			}
		} );
		document.querySelectorAll( '[data-label]' ).forEach( ( element ) => {
			const label = labels[ element.dataset.label ];
			if ( typeof label === 'string' ) {
				element.setAttribute( 'aria-label', label );
			}
		} );
		if ( switcher ) {
			switcher.textContent = lang === 'fr' ? 'EN' : 'FR';
			switcher.setAttribute( 'aria-label', switcher.textContent + ' — ' + labels.switchLanguage );
			switcher.hidden = false;
		}
	}

	let language = 'fr';
	let manualMode = false;
	try {
		language = localStorage.getItem( 'lang' ) === 'en' ? 'en' : 'fr';
		manualMode = [ 'light', 'dark' ].includes( localStorage.getItem( 'innovlatuque-mode' ) );
	} catch {
		// Conserver les valeurs par défaut si le stockage est désactivé.
	}
	translate( language );
	switcher?.addEventListener( 'click', () => {
		language = language === 'fr' ? 'en' : 'fr';
		translate( language );
		remember( 'lang', language );
	} );

	const mode = document.getElementById( 'dark-mode-toggle' );
	if ( mode ) {
		const applyMode = ( dark ) => {
			root.classList.toggle( 'dark', dark );
			mode.setAttribute( 'aria-pressed', dark );
		};
		mode.hidden = false;
		applyMode( root.classList.contains( 'dark' ) );
		window.matchMedia( '(prefers-color-scheme: dark)' ).addEventListener?.( 'change', ( event ) => {
			if ( ! manualMode ) {
				applyMode( event.matches );
			}
		} );
		mode.addEventListener( 'click', () => {
			const dark = ! root.classList.contains( 'dark' );
			manualMode = true;
			applyMode( dark );
			remember( 'innovlatuque-mode', dark ? 'dark' : 'light' );
		} );
	}

	function bindDialog( button, dialog, beforeOpen, afterClose ) {
		if ( ! button || ! dialog?.showModal ) {
			return;
		}
		button.hidden = false;
		button.addEventListener( 'click', () => {
			beforeOpen?.();
			dialog.showModal();
			button.setAttribute( 'aria-expanded', 'true' );
			dialog.querySelector( 'input[type="search"]' )?.focus();
		} );
		dialog.addEventListener( 'close', () => {
			button.setAttribute( 'aria-expanded', 'false' );
			afterClose?.();
		} );
		dialog.addEventListener( 'click', ( event ) => {
			if ( event.target.closest( 'a' ) ) {
				dialog.close();
			} else if ( event.target === dialog ) {
				const box = dialog.getBoundingClientRect();
				if ( event.clientX < box.left || event.clientX > box.right ||
					event.clientY < box.top || event.clientY > box.bottom ) {
					dialog.close();
				}
			}
		} );
	}

	const button = document.getElementById( 'mobile-menu-button' );
	const panel = document.getElementById( 'mobile-menu-panel' );
	const menu = document.getElementById( 'primary-menu' );
	const slot = document.getElementById( 'menu-slot' );
	if ( slot && menu && button && panel?.showModal ) {
		slot.classList.add( 'collapsible' );
		bindDialog( button, panel, () => panel.append( menu ), () => slot.append( menu ) );
		window.matchMedia( '(min-width: 900px)' ).addEventListener?.( 'change', ( event ) => {
			if ( event.matches && panel.open ) {
				panel.close();
			}
		} );
	}
	bindDialog( document.getElementById( 'search-toggle' ), document.getElementById( 'search-panel' ) );
	bindDialog( document.querySelector( '.js-open-modal' ), document.getElementById( 'project-modal' ) );

	const track = document.querySelector( '.featured-posts' );
	const controls = document.getElementById( 'featured-controls' );
	if ( track && controls && track.children.length > 1 ) {
		const [ previous, next ] = controls.children;
		let frame;
		let step;
		let end;
		const update = () => {
			frame = null;
			const left = track.scrollLeft;
			previous.disabled = left <= 1;
			next.disabled = left >= end - 1;
		};
		const measure = () => {
			end = track.scrollWidth - track.clientWidth;
			step = track.children[ 1 ].offsetLeft - track.children[ 0 ].offsetLeft;
			controls.hidden = end <= 1;
			update();
		};
		previous.addEventListener( 'click', () => track.scrollBy( { left: -step } ) );
		next.addEventListener( 'click', () => track.scrollBy( { left: step } ) );
		track.addEventListener( 'scroll', () => {
			frame ??= requestAnimationFrame( update );
		}, { passive: true } );
		if ( window.ResizeObserver ) {
			new ResizeObserver( measure ).observe( track );
		} else {
			window.addEventListener( 'resize', measure );
		}
		measure();
	}
} );
