/* global jQuery:false */

( function() {

	"use strict";

	var isEditMode = false;

	var CartHandler = function( $scope, $ ) {
		// Remove all events with the namespace 'trxWcext' to prevent duplicate event handlers in edit mode
		if ( isEditMode ) {
			$scope.off( '.trxWcext' );
		}

		// Get the settings of the current element
		var settings = trx_wcext_elementor_get_settings( $scope );

		// Add animation class to the buttons
		if ( settings && settings.buttons_animation_hover ) {
			$scope.find( '.trx-wcext-cart-section .button' ).addClass( 'elementor-animation-' + settings.buttons_animation_hover );
		}
	};

	jQuery( window ).on( 'elementor/frontend/init', function () {
		if ( elementorFrontend.isEditMode() ) {
			isEditMode = true;
		}
		elementorFrontend.hooks.addAction( 'frontend/element_ready/trx-wcext-cart.default', CartHandler );
	} );

} )();