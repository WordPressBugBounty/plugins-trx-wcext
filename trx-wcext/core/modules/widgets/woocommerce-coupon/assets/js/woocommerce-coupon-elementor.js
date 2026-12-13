/* global jQuery, elementorFrontend */

( function() {
	"use strict";

	// Copy text to the clipboard. Returns a promise resolved with true/false.
	var copyToClipboard = function( text ) {
		// Modern API: requires a secure context (HTTPS or localhost).
		if ( typeof navigator !== 'undefined' && navigator.clipboard && window.isSecureContext ) {
			return navigator.clipboard.writeText( text )
				.then( function() { return true; } )
				.catch( function() { return legacyCopy( text ); } );
		}
		return Promise.resolve( legacyCopy( text ) );
	};

	// Fallback for browsers / contexts without the Clipboard API.
	var legacyCopy = function( text ) {
		var textarea = document.createElement( 'textarea' );
		textarea.value = text;
		textarea.setAttribute( 'readonly', '' );
		textarea.style.position = 'fixed';
		textarea.style.top = 0;
		textarea.style.left = 0;
		textarea.style.opacity = 0;
		document.body.appendChild( textarea );
		textarea.select();

		var ok = false;
		try {
			ok = document.execCommand( 'copy' );
		} catch ( err ) {
			ok = false;
		}
		document.body.removeChild( textarea );
		return ok;
	};

	var WoocommerceCouponHandler = function( $scope, $ ) {
		var $button  = $scope.find( '.trx-wcext-woocommerce-coupon-button' );
		var $tooltip = $scope.find( '.trx-wcext-woocommerce-coupon-tooltip' );

		if ( ! $button.length || ! $tooltip.length ) {
			return;
		}

		// Stash any previous timer on the scope so a fast second click resets cleanly.
		$button.off( 'click.trx-wcext-coupon' ).on( 'click.trx-wcext-coupon', function( e ) {
			e.preventDefault();

			var btn      = this;
			var $btn     = $( btn );
			var code     = $btn.data( 'coupon-code' );
			var message  = $btn.data( 'message' );
			var timeout  = parseInt( $btn.data( 'timeout' ), 10 ) || 2500;

			if ( ! code ) {
				return;
			}

			$btn.addClass( 'is-busy' );

			copyToClipboard( String( code ) ).then( function( ok ) {
				$btn.removeClass( 'is-busy' );

				$tooltip
					.text( ok ? message : ( $tooltip.data( 'error-message' ) || message ) )
					.toggleClass( 'is-error', ! ok )
					.addClass( 'is-visible' );

				// Clear any previous hide-timer before starting a new one.
				var prev = $tooltip.data( 'hide-timer' );
				if ( prev ) {
					clearTimeout( prev );
				}
				var t = setTimeout( function() {
					$tooltip.removeClass( 'is-visible' );
				}, timeout );
				$tooltip.data( 'hide-timer', t );
			} );
		} );
	};

	jQuery( window ).on( 'elementor/frontend/init', function() {
		elementorFrontend.hooks.addAction(
			'frontend/element_ready/trx-wcext-woocommerce-coupon.default',
			WoocommerceCouponHandler
		);
	} );
} )();
