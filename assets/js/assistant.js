document.addEventListener( 'DOMContentLoaded', () => {
	const { translations, endpoint, nonce } = window.innovlatuqueData || {};
	if ( ! endpoint || ! nonce ) {
		return;
	}

	function bindAssistant( task ) {
		const form = document.getElementById( task + '-form' );
		if ( ! form ) {
			return;
		}
		const field = form.querySelector( 'input, textarea' );
		const button = form.querySelector( '[type="submit"]' );
		const output = form.querySelector( '[role="status"]' );
		form.closest( 'section, dialog' ).hidden = false;

		form.addEventListener( 'submit', async ( event ) => {
			event.preventDefault();
			if ( button.disabled ) {
				return;
			}
			const text = field.value.trim();
			const lang = document.documentElement.lang === 'en-CA' ? 'en' : 'fr';
			const labels = translations[ lang ].assistant;
			if ( ! text ) {
				output.textContent = labels.empty;
				field.focus();
				return;
			}
			button.disabled = true;
			output.textContent = labels.loading;
			const controller = new AbortController();
			const timeout = setTimeout( () => controller.abort(), 30000 );
			try {
				const response = await fetch( endpoint, {
					method: 'POST',
					mode: 'same-origin',
					redirect: 'error',
					signal: controller.signal,
					headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': nonce },
					body: JSON.stringify( { task, text, lang } ),
				} );
				if ( response.status === 429 ) {
					output.textContent = labels.rateLimit;
					return;
				}
				if ( ! response.ok ) {
					output.textContent = [ 401, 403 ].includes( response.status ) ? labels.expired : labels.error;
					return;
				}
				const result = await response.json();
				output.textContent = typeof result.text === 'string' && result.text.trim() ? result.text : labels.error;
			} catch {
				output.textContent = labels.error;
			} finally {
				clearTimeout( timeout );
				button.disabled = false;
			}
		} );
	}

	bindAssistant( 'ideas' );
	bindAssistant( 'improve' );
} );
