( function () {
	'use strict';

	document.addEventListener( 'DOMContentLoaded', function () {
		var triggers = document.querySelectorAll( '.faq-item__trigger' );

		triggers.forEach( function ( button ) {
			button.addEventListener( 'click', function () {
				var expanded = button.getAttribute( 'aria-expanded' ) === 'true';
				var panelId  = button.getAttribute( 'aria-controls' );
				var panel    = document.getElementById( panelId );

				if ( ! panel ) {
					return;
				}

				button.setAttribute( 'aria-expanded', String( ! expanded ) );

				if ( expanded ) {
					panel.setAttribute( 'hidden', '' );
				} else {
					panel.removeAttribute( 'hidden' );
				}
			} );
		} );

		var filter = document.getElementById( 'faq-topic-filter' );
		if ( ! filter ) {
			return;
		}

		var items = document.querySelectorAll( '.faq-item' );
		var accordion = document.querySelector( '.faq-accordion' );

		filter.addEventListener( 'change', function () {
			var selected = filter.value;
			var visibleCount = 0;

			items.forEach( function ( item ) {
				if ( selected === 'all' || item.getAttribute( 'data-topic' ) === selected ) {
					item.style.display = '';
					visibleCount++;
				} else {
					item.style.display = 'none';
				}
			} );

			var noResults = accordion.querySelector( '.faq-accordion__no-results' );
			if ( visibleCount === 0 ) {
				if ( ! noResults ) {
					noResults = document.createElement( 'p' );
					noResults.className = 'faq-accordion__no-results';
					noResults.textContent = 'No FAQs found for this topic.';
					accordion.appendChild( noResults );
				}
			} else if ( noResults ) {
				noResults.remove();
			}
		} );
	} );
} )();
