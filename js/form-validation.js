( function () {
	'use strict';

	document.addEventListener( 'DOMContentLoaded', function () {
		var form = document.querySelector( '.contact-form' );
		if ( ! form ) {
			return;
		}

		var liveRegion = document.getElementById( 'contact-live-region' );

		var fields = {
			name: {
				input: document.getElementById( 'contact-name' ),
				validate: function ( value ) {
					if ( ! value.trim() ) {
						return 'Name is required.';
					}
					return '';
				},
			},
			email: {
				input: document.getElementById( 'contact-email' ),
				validate: function ( value ) {
					if ( ! value.trim() ) {
						return 'Email is required.';
					}
					if ( ! /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test( value.trim() ) ) {
						return 'Please enter a valid email address.';
					}
					return '';
				},
			},
			subject: {
				input: document.getElementById( 'contact-subject' ),
				validate: function ( value ) {
					if ( ! value ) {
						return 'Please select a subject.';
					}
					return '';
				},
			},
			message: {
				input: document.getElementById( 'contact-message' ),
				validate: function ( value ) {
					if ( ! value.trim() ) {
						return 'Message is required.';
					}
					return '';
				},
			},
		};

		function getErrorElement( input ) {
			var errorId = input.id + '-error';
			return document.getElementById( errorId );
		}

		function showError( input, message ) {
			var errorId = input.id + '-error';
			var errorEl = document.getElementById( errorId );

			input.setAttribute( 'aria-invalid', 'true' );

			if ( ! errorEl ) {
				errorEl = document.createElement( 'p' );
				errorEl.id = errorId;
				errorEl.className = 'contact-form__error';
				errorEl.setAttribute( 'role', 'alert' );
				input.parentNode.appendChild( errorEl );
			}

			errorEl.textContent = message;
			input.setAttribute( 'aria-describedby', errorId );
		}

		function clearError( input ) {
			var errorEl = getErrorElement( input );

			input.removeAttribute( 'aria-invalid' );
			input.removeAttribute( 'aria-describedby' );

			if ( errorEl ) {
				errorEl.remove();
			}
		}

		function validateField( key ) {
			var field   = fields[ key ];
			var value   = field.input.value;
			var message = field.validate( value );

			if ( message ) {
				showError( field.input, message );
				return false;
			}

			clearError( field.input );
			return true;
		}

		Object.keys( fields ).forEach( function ( key ) {
			var field = fields[ key ];
			var event = field.input.tagName === 'SELECT' ? 'change' : 'blur';

			field.input.addEventListener( event, function () {
				validateField( key );
			} );
		} );

		form.addEventListener( 'submit', function ( e ) {
			var allValid    = true;
			var firstInvalid = null;
			var errorMessages = [];

			Object.keys( fields ).forEach( function ( key ) {
				var valid = validateField( key );
				if ( ! valid ) {
					allValid = false;
					errorMessages.push( fields[ key ].validate( fields[ key ].input.value ) );
					if ( ! firstInvalid ) {
						firstInvalid = fields[ key ].input;
					}
				}
			} );

			if ( ! allValid ) {
				e.preventDefault();

				if ( firstInvalid ) {
					firstInvalid.focus();
				}

				if ( liveRegion ) {
					liveRegion.textContent = errorMessages.length +
						( errorMessages.length === 1 ? ' error' : ' errors' ) +
						' found. Please correct ' +
						( errorMessages.length === 1 ? 'it' : 'them' ) +
						' and try again.';
				}
			}
		} );
	} );
} )();
