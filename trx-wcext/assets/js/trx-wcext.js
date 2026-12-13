/**
 * JS init
 *
 * @since v1.0
 */

/* global jQuery:false */
/* global TRX_WCEXT_STORAGE:false */

(function() {

	"use strict";

	var $window   = jQuery( window ),
		$document = jQuery( document ),
		$body;

	$document.ready( function() {
		$body = jQuery('body');

		// Trigger internal event 'trx_wcext_action/init' on page init
		$document.trigger( 'trx_wcext_action/init' );
	} );

	// Page init actions
	$document.on( 'trx_wcext_action/init', function() {
		// Trigger internal event 'trx_wcext_action/init_hidden_elements' on page init
		$document.trigger( 'trx_wcext_action/init_hidden_elements', [ $body ] );
	} );

	// Trigger internal event 'trx_wcext_action/init_hidden_elements' on any module is added in the Elementor Editor
	$window.on( 'elementor/frontend/init', function() {
		if ( typeof window.elementorFrontend !== 'undefined'
			&& typeof window.elementorFrontend.hooks !== 'undefined'
			&& elementorFrontend.isEditMode()
		) {
			// Prevent many calls on first init elements - trottle with 2.5s is used
			var init_hidden_elements_immediately = false,

				// Run this function after 2.5s after last call
				init_hidden_elements_immediately_start = trx_wcext_throttle( function() {
					init_hidden_elements_immediately = true;
					init_hidden_elements( $body );
				}, 2500, true ),

				// Run after any element is added
				init_hidden_elements = function( $cont ) {
					// Init hidden elements (widgets, shortcodes) when its added to the preview area
					$document.trigger( 'trx_wcext_action/init_hidden_elements', [$cont] );
				};

			// Init elements after creation
			elementorFrontend.hooks.addAction( 'frontend/element_ready/global', function( $cont ) {
				if ( init_hidden_elements_immediately ) {
					init_hidden_elements( $cont );
				} else {
					init_hidden_elements_immediately_start();
				}
			} );
		}
	} );

	// Trigger internal event 'trx_wcext_action/got_ajax_response' on 'ajaxComplete'
	$document.on( 'ajaxComplete', function(e) {
		// Trigger event after timeout to allow other scripts add elements on the page
		setTimeout( function() {
			$document.trigger( 'trx_wcext_action/got_ajax_response' );
		}, 100 );
	} );

	// Trigger internal event 'trx_wcext_action/activate_tab' on 'action.activate_tab'
	$document.on( 'action.activate_tab', function( e, $cont ) {
		$document.trigger( 'trx_wcext_action/activate_tab', [$cont] );
	} );

	// Trigger internal event 'trx_wcext_action/deactivate_tab' on 'action.deactivate_tab'
	$document.on( 'action.deactivate_tab', function( e, $cont ) {
		$document.trigger( 'trx_wcext_action/deactivate_tab', [$cont] );
	} );

})();