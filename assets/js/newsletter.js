/*
 * Newsletter: Absenden über Brevo, ohne die Seite zu verlassen.
 *
 * Ohne JavaScript schickt das Formular normal an Brevo ab (action am Formular).
 * Mit JavaScript läuft der Versand im Hintergrund; die Meldungen stehen als
 * data-success/data-error am Statusfeld im Formular.
 */
( function () {
	var forms = document.querySelectorAll( '.md-newsletter-form' );

	Array.prototype.forEach.call( forms, function ( form ) {
		var status = form.querySelector( '.md-newsletter-status' );
		var button = form.querySelector( '.md-newsletter-submit' );
		if ( ! status || ! button ) {
			return;
		}

		form.addEventListener( 'submit', function ( event ) {
			var data = new FormData( form );

			// Honigtopf: gefüllt nur von Bots. Nichts senden, Erfolg vortäuschen.
			if ( data.get( 'email_address_check' ) ) {
				event.preventDefault();
				status.textContent = status.dataset.success || '';
				status.dataset.state = 'success';
				return;
			}

			if ( form.dataset.sending === '1' ) {
				event.preventDefault();
				return;
			}

			event.preventDefault();
			form.dataset.sending = '1';
			form.setAttribute( 'aria-busy', 'true' );
			button.disabled = true;
			status.textContent = '';
			status.dataset.state = '';

			// Brevo antwortet fremd, daher no-cors: Die Antwort ist nicht lesbar.
			fetch( form.action, { method: 'POST', mode: 'no-cors', body: data } )
				.then( function () {
					status.textContent = status.dataset.success || '';
					status.dataset.state = 'success';
					form.reset();
				} )
				.catch( function () {
					status.textContent = status.dataset.error || '';
					status.dataset.state = 'error';
				} )
				.then( function () {
					delete form.dataset.sending;
					form.removeAttribute( 'aria-busy' );
					button.disabled = false;
				} );
		} );
	} );
}() );
