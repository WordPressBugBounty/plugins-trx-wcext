/**
 * Product Filter: Search — Filter Widget JS
 *
 * Handles debounced text input for the product search filter,
 * delegates to the shared TrxWcextProductFilters controller.
 *
 * @since 1.3.0
 */

/* global jQuery, TrxWcextProductFilters, trxWcextFilterWidgetController, trxWcextFilterWidgetExtra */

(function( $ ) {

	"use strict";

	/**
	 * Cancel the pending debounced search of a controller.
	 *
	 * @param {object|null} controller  Controller instance.
	 */
	function clearSearchTimer( controller ) {
		if ( controller && controller.searchTimer ) {
			clearTimeout( controller.searchTimer );
			controller.searchTimer = null;
		}
	}


	// Handle input with debounce
	$( document ).on( 'input', '.trx-wcext-pf-search .trx-wcext-pf-search-input', function() {
		var $input     = $( this ),
			$wrapper   = $input.closest( '.trx-wcext-pf-widget' ),
			$clear     = $wrapper.find( '.trx-wcext-pf-search-clear' ),
			value      = $.trim( $input.val() ),
			minChars   = parseInt( $wrapper.data( 'trx-wcext-min-chars' ) ) || 3,
			debounce   = parseInt( $wrapper.data( 'trx-wcext-debounce' ) ) || 500,
			controller = trxWcextFilterWidgetController( $input ),
			extra      = trxWcextFilterWidgetExtra( $input );

		// Toggle clear button visibility
		if ( $clear.length ) {
			$clear.toggle( value.length > 0 );
		}

		if ( ! controller ) {
			return;
		}

		// Clear existing debounce timer
		clearSearchTimer( controller );

		// If value is empty — remove the search filter
		if ( value.length === 0 ) {
			controller.removeFilter( 'search', extra );
			return;
		}

		if ( value.length < minChars ) {
			return;
		}

		// Debounced search
		controller.searchTimer = setTimeout( function() {
			controller.setFilter( 'search', value, extra );
		}, debounce );
	} );


	// Handle Enter key — immediate search
	$( document ).on( 'keydown', '.trx-wcext-pf-search .trx-wcext-pf-search-input', function( e ) {
		if ( e.keyCode !== 13 ) {
			return;
		}

		e.preventDefault();

		var $input     = $( this ),
			$wrapper   = $input.closest( '.trx-wcext-pf-widget' ),
			value      = $.trim( $input.val() ),
			minChars   = parseInt( $wrapper.data( 'trx-wcext-min-chars' ) ) || 3,
			controller = trxWcextFilterWidgetController( $input ),
			extra      = trxWcextFilterWidgetExtra( $input );

		// Cancel debounce timer
		clearSearchTimer( controller );

		if ( controller ) {
			if ( value.length >= minChars ) {
				controller.setFilter( 'search', value, extra );
			} else if ( value.length === 0 ) {
				controller.removeFilter( 'search', extra );
			}
		}
	} );


	// Handle clear button click
	$( document ).on( 'click', '.trx-wcext-pf-search .trx-wcext-pf-search-clear', function( e ) {
		e.preventDefault();

		var $clear     = $( this ),
			$wrapper   = $clear.closest( '.trx-wcext-pf-widget' ),
			$input     = $wrapper.find( '.trx-wcext-pf-search-input' ),
			controller = trxWcextFilterWidgetController( $clear );

		// Cancel debounce timer
		clearSearchTimer( controller );

		$input.val( '' ).trigger( 'focus' );
		$clear.hide();

		if ( controller ) {
			controller.removeFilter( 'search', trxWcextFilterWidgetExtra( $clear ) );
		}
	} );


	// Restore UI state from URL.
	// Widgets bound to a specific grid search it in place, so their state never
	// lives in the URL — they are left alone here.
	$( document ).on( 'trx_wcext_action/product_filters_restored', function( e, filters ) {
		var search = filters.search || '';

		var $input = $( '.trx-wcext-pf-search:not([data-trx-wcext-grid-id]) .trx-wcext-pf-search-input' );
		if ( $input.length ) {
			$input.val( search );

			// Toggle clear button
			var $clear = $input.closest( '.trx-wcext-pf-widget' ).find( '.trx-wcext-pf-search-clear' );
			if ( $clear.length ) {
				$clear.toggle( search.length > 0 );
			}
		}
	} );

})( jQuery );
