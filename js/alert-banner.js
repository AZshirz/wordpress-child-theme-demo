( function () {
	'use strict';

	document.addEventListener( 'DOMContentLoaded', function () {
		var banners = document.querySelectorAll( '.alert-banner' );

		banners.forEach( function ( banner ) {
			var message = banner.querySelector( '.alert-banner__message' );
			if ( ! message ) {
				return;
			}

			var storageKey = 'alert-dismissed-' +
				message.textContent.trim().substring( 0, 50 ).replace( /\s+/g, '-' ).toLowerCase();

			if ( localStorage.getItem( storageKey ) === 'true' ) {
				banner.hidden = true;
				return;
			}

			var closeBtn = document.createElement( 'button' );
			closeBtn.type = 'button';
			closeBtn.className = 'alert-banner__close';
			closeBtn.setAttribute( 'aria-label', 'Dismiss alert' );
			closeBtn.innerHTML = '<span aria-hidden="true">&times;</span>';

			closeBtn.addEventListener( 'click', function () {
				banner.hidden = true;
				localStorage.setItem( storageKey, 'true' );
			} );

			banner.appendChild( closeBtn );
			banner.setAttribute( 'role', 'alert' );
		} );
	} );
} )();
