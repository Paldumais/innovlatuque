document.addEventListener( 'DOMContentLoaded', () => {
	const schedules = document.querySelectorAll( '#transport details' );
	if ( schedules.length === 2 ) {
		const day = new Intl.DateTimeFormat( 'en-US', { timeZone: 'America/Toronto', weekday: 'short' } ).format();
		if ( day !== 'Sat' ) {
			schedules[ day === 'Fri' || day === 'Sun' ? 1 : 0 ].open = true;
		}
	}

	const rides = Array.from( document.querySelectorAll( '#transport .transport-routes dl' ),
		( list, i ) => installRide( list, i % 2 ) );
	const lists = document.querySelectorAll( '#transport .transport-routes dl' );
	if ( lists.length === 4 ) {
		const bindStops = installTripPlanner( document.querySelector( '#transport .bus-info' ), ( period, reverse ) => {
			const times = Array.from( lists[ period * 2 + Number( reverse ) ].querySelectorAll( 'dd' ), dd => dd.textContent );
			return reverse ? times.reverse() : times;
		} );
		lists.forEach( ( list, i ) => bindStops( list, i % 2, Math.floor( i / 2 ) ) );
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
		rides.forEach( ride => ride.draw() );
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

// Simulation accélérée, sans géolocalisation.
function installRide( list, reverse ) {
	const rows = Array.from( list.children );
	const panel = document.createElement( 'div' );
	panel.className = 'ride';
	panel.innerHTML = `<div class="ride-track" aria-hidden="true">
		<div class="ride-line"></div>
		<div class="ride-bus"><svg viewBox="0 0 50 26" width="50" height="26">
			<rect x="1" y="1" width="48" height="21" rx="5" fill="#123d35"/>
			<path fill="#adf4dc" d="M4 4h8v8H4zm10 0h8v8h-8zm10 0h8v8h-8zm11 0h5v15h-5zm7 0h4v9h-4z"/>
			<path stroke="#ffc659" stroke-width="3" d="M1 16H33M43 16h6"/>
			<g stroke="#112b28" stroke-width="3" fill="white"><circle cx="10" cy="22" r="3"/><circle cx="39" cy="22" r="3"/></g>
		</svg></div></div>
		<div class="ride-controls"><button type="button"></button><span></span></div>`;
	list.before( panel );
	const track = panel.firstElementChild;
	const button = panel.querySelector( 'button' );
	const status = panel.querySelector( 'span' );
	const reduced = matchMedia( '(prefers-reduced-motion: reduce)' );
	if ( reverse ) track.style.transform = 'scaleX(-1)';
	const dots = rows.map( ( row, index ) => {
		const dot = document.createElement( 'i' );
		dot.style.left = 100 * index / ( rows.length - 1 ) + '%';
		track.append( dot );
		return dot;
	} );
	let elapsed = 0, last = 0, frame = 0;
	const end = ( rows.length - 1 ) * 2200;

	function draw() {
		const index = Math.floor( elapsed / 2200 );
		const t = reduced.matches ? 0 : Math.max( 0, ( elapsed % 2200 - 800 ) / 1400 );
		const position = index + t * t * ( 3 - 2 * t );
		track.style.setProperty( '--progress', 100 * position / ( rows.length - 1 ) + '%' );
		rows.forEach( ( row, i ) => {
			dots[i].classList.toggle( 'passed', i <= index );
			row.classList.toggle( 'ride-current', elapsed > 0 && i === index );
		} );
		const english = document.documentElement.lang.startsWith( 'en' );
		const labels = english ? [ '▶ Simulate trip', 'Ⅱ Pause', '▶ Resume', '↻ Replay' ]
			: [ '▶ Simuler le trajet', 'Ⅱ Pause', '▶ Reprendre', '↻ Rejouer' ];
		const label = labels[ frame ? 1 : elapsed === end ? 3 : elapsed ? 2 : 0 ];
		if ( button.textContent !== label ) button.textContent = label;
		const text = ( english ? 'Stop ' : 'Arrêt ' ) + ( index + 1 ) + '/' + rows.length;
		if ( status.textContent !== text ) status.textContent = text;
	}

	function pause() {
		cancelAnimationFrame( frame );
		frame = 0;
		draw();
	}

	function tick( now ) {
		elapsed = Math.min( end, elapsed + Math.max( 0, now - last ) );
		last = now;
		frame = elapsed < end ? requestAnimationFrame( tick ) : 0;
		draw();
	}

	button.onclick = () => {
		if ( frame ) return pause();
		if ( elapsed === end ) elapsed = 0;
		last = performance.now();
		frame = requestAnimationFrame( tick );
		draw();
	};
	const details = list.closest( 'details' );
	details?.addEventListener( 'toggle', () => { if ( ! details.open ) pause(); } );
	document.addEventListener( 'visibilitychange', () => { if ( document.hidden ) pause(); } );
	draw();
	return { draw, reset() { elapsed = 0; pause(); } };
}

// Les indices suivent l’ordre des arrêts de La Tuque à Trois-Rivières.
function installTripPlanner( info, getTimes ) {
	const [ fares, places ] = info.querySelectorAll( '.bus-grid' );
	const names = Array.from( places.querySelectorAll( 'h4' ), h => h.textContent );
	const dialog = document.createElement( 'dialog' );
	dialog.className = 'trip-sheet';
	dialog.setAttribute( 'aria-labelledby', 'trip-title' );
	document.body.append( dialog );

	function openTrip( destination, origin, period ) {
		const en = document.documentElement.lang.startsWith( 'en' );
		const title = en ? 'Your trip' : 'Votre trajet';
		dialog.innerHTML = `<form method="dialog"><button aria-label="${ en ? 'Close' : 'Fermer' }">×</button></form>
			<h2 id="trip-title">${ title }</h2>
			<div class="trip-pair"><label>${ en ? 'From' : 'Départ' }<select></select></label>
			<label>Destination<select></select></label></div>
			<label>${ en ? 'Travel days' : 'Jours de déplacement' }<select>
			<option>${ en ? 'Monday to Thursday' : 'Du lundi au jeudi' }</option>
			<option>${ en ? 'Friday and Sunday' : 'Vendredi et dimanche' }</option>
			</select></label><div aria-live="polite"></div>`;
		const [ from, to, days ] = dialog.querySelectorAll( 'select' );
		const result = dialog.lastElementChild;
		for ( const field of [ from, to ] ) {
			names.forEach( name => field.add( new Option( name ) ) );
		}
		from.selectedIndex = origin;
		to.selectedIndex = destination;
		days.selectedIndex = period;
		function update() {
			const a = from.selectedIndex, b = to.selectedIndex;
			Array.from( from.options ).forEach( ( option, i ) => option.disabled = i === b );
			Array.from( to.options ).forEach( ( option, i ) => option.disabled = i === a );
			const times = getTimes( days.selectedIndex, a > b );
			const minutes = time => {
				const [ h, m ] = time.match( /\d+/g ).map( Number );
				return h * 60 + m;
			};
			const duration = minutes( times[b] ) - minutes( times[a] );
			const length = ( duration >= 60 ? Math.floor( duration / 60 ) + ' h ' : '' ) +
				( duration % 60 ? duration % 60 + ' min' : '' );
			result.innerHTML = `<h3>${ times[a] } → ${ times[b] } · ${ length }</h3>`;
			const pair = document.createElement( 'div' );
			pair.className = 'trip-pair';
			for ( const i of [ a, b ] ) {
				const stop = places.children[i].cloneNode( true );
				stop.querySelector( 'h4' ).textContent = ( i === a ?
					( en ? 'Board' : 'Monter' ) : ( en ? 'Exit' : 'Descendre' ) ) + ' · ' + names[i];
				pair.append( stop );
			}
			result.append( pair );
			// Ne pas extrapoler les tarifs entre arrêts intermédiaires.
			const low = Math.min( a, b ), high = Math.max( a, b );
			let group;
			if ( low === 0 ) group = high <= 2 ? 2 : 0;
			else if ( high === 5 ) group = low <= 2 ? 2 : 1;
			const heading = document.createElement( 'h4' );
			heading.textContent = en ? 'Fares · Cash only' : 'Tarifs · Argent comptant seulement';
			result.append( heading );
			if ( group !== undefined ) {
				fares.children[group].querySelectorAll( '.bus-price' ).forEach( row => result.append( row.cloneNode( true ) ) );
				result.append( info.querySelector( '[data-lang="busKids"]' ).cloneNode( true ) );
			} else {
				result.append( en ? 'Call to confirm the fare for this trip.' : 'Appelez pour confirmer le tarif de ce trajet.' );
			}
			result.append( document.createElement( 'br' ), info.querySelector( 'a[href^="tel:"]' ).cloneNode( true ) );
		}
		dialog.onchange = update;
		update();
		dialog.showModal();
		dialog.scrollTop = 0;
	}

	return ( list, reverse, period ) => {
		Array.from( list.children ).forEach( ( row, i ) => {
			const destination = reverse ? names.length - 1 - i : i;
			const origin = ( i === 0 ) !== Boolean( reverse ) ? names.length - 1 : 0;
			const cell = row.querySelector( 'dt' ) || row;
			const button = document.createElement( 'button' );
			button.type = 'button';
			button.className = 'trip-stop';
			button.setAttribute( 'aria-haspopup', 'dialog' );
			button.textContent = cell.firstChild.textContent;
			cell.firstChild.replaceWith( button );
			button.onclick = () => openTrip( destination, origin, period );
		} );
	};
}
