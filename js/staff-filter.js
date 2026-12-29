( function () {
	'use strict';

	document.addEventListener( 'DOMContentLoaded', function () {
		var filter = document.getElementById( 'staff-department-filter' );
		if ( ! filter ) {
			return;
		}

		var cards = document.querySelectorAll( '.staff-card' );
		var grid  = document.querySelector( '.staff-grid' );

		filter.addEventListener( 'change', function () {
			var selected = filter.value;
			var visibleCount = 0;

			cards.forEach( function ( card ) {
				if ( selected === 'all' || card.getAttribute( 'data-department' ) === selected ) {
					card.style.display = '';
					visibleCount++;
				} else {
					card.style.display = 'none';
				}
			} );

			var noResults = grid.querySelector( '.staff-grid__no-results' );
			if ( visibleCount === 0 ) {
				if ( ! noResults ) {
					noResults = document.createElement( 'p' );
					noResults.className = 'staff-grid__no-results';
					noResults.textContent = 'No staff members found in this department.';
					grid.appendChild( noResults );
				}
			} else if ( noResults ) {
				noResults.remove();
			}
		} );
	} );
} )();
