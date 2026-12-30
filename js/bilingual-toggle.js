( function () {
	'use strict';

	document.addEventListener( 'DOMContentLoaded', function () {
		var toggles = document.querySelectorAll( '.bilingual-toggle' );

		toggles.forEach( function ( container ) {
			var primary   = container.querySelector( '.bilingual-toggle__content--primary' );
			var alternate = container.querySelector( '.bilingual-toggle__content--alternate' );

			if ( ! primary || ! alternate ) {
				return;
			}

			var primaryLang   = primary.getAttribute( 'lang' ) || 'en';
			var alternateLang = alternate.getAttribute( 'lang' ) || 'es';

			alternate.hidden = true;

			var btn = document.createElement( 'button' );
			btn.type = 'button';
			btn.className = 'bilingual-toggle__btn';
			btn.setAttribute( 'aria-pressed', 'false' );
			btn.innerHTML = '<span class="bilingual-toggle__btn-label">Show alternate language</span>';
			container.insertBefore( btn, primary );

			var liveRegion = document.createElement( 'div' );
			liveRegion.setAttribute( 'aria-live', 'polite' );
			liveRegion.setAttribute( 'class', 'bilingual-toggle__live-region' );
			container.appendChild( liveRegion );

			btn.addEventListener( 'click', function () {
				var showingAlternate = btn.getAttribute( 'aria-pressed' ) === 'true';

				if ( showingAlternate ) {
					primary.hidden   = false;
					alternate.hidden = true;
					btn.setAttribute( 'aria-pressed', 'false' );
					btn.querySelector( '.bilingual-toggle__btn-label' ).textContent =
						'Show alternate language';
					liveRegion.textContent = 'Now showing content in ' + primaryLang + '.';
				} else {
					primary.hidden   = true;
					alternate.hidden = false;
					btn.setAttribute( 'aria-pressed', 'true' );
					btn.querySelector( '.bilingual-toggle__btn-label' ).textContent =
						'Show primary language';
					liveRegion.textContent = 'Now showing content in ' + alternateLang + '.';
				}
			} );
		} );
	} );
} )();
