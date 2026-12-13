/**
 * Product Sorting — Filter Widget JS
 *
 * Handles dropdown changes and list item clicks for the sorting filter,
 * delegates to the shared TrxWcextProductFilters controller.
 *
 * @since 1.1.0
 */

/* global jQuery, TrxWcextProductFilters, trxWcextFilterWidgetController, trxWcextFilterWidgetExtra, trxWcextFilterWidgetGrid */

(function( $ ) {

	"use strict";

	/**
	 * Parse a sort value string into the {orderby, order} object
	 * expected by the controller.
	 *
	 * @param {string} value  Sort option key.
	 * @return {object}
	 */
	function parseSortValue( value ) {
		if ( value === 'price-desc' ) {
			return { orderby: 'price', order: 'DESC' };
		}
		if ( value === 'price' ) {
			return { orderby: 'price', order: 'ASC' };
		}
		return { orderby: value, order: '' };
	}


	/**
	 * Compose the combined sort key from orderby + order.
	 *
	 * @param {string} orderby
	 * @param {string} order
	 * @return {string}
	 */
	function composeSortKey( orderby, order ) {
		if ( orderby === 'price' && order === 'DESC' ) {
			return 'price-desc';
		}
		return orderby;
	}


	/**
	 * Send the new sorting to the controller of the grid this widget works with.
	 *
	 * @param {jQuery} $el    Any element inside the widget.
	 * @param {string} value  Sort option key.
	 */
	function applySorting( $el, value ) {
		var controller = trxWcextFilterWidgetController( $el );

		if ( controller ) {
			controller.setFilter( 'sorting', parseSortValue( value ), trxWcextFilterWidgetExtra( $el ) );
		}
	}


	/**
	 * Show the ordering of the bound grid instead of the widget default.
	 *
	 * The grid publishes it as data-orderby in the same keys this widget uses; it stays
	 * empty when the grid is ordered by something this widget cannot express (title,
	 * random, list order). Only widgets bound to a grid are synced — the unbound ones
	 * are shop page filters whose state comes from the URL.
	 */
	function syncBoundWidgets() {
		$( '.trx-wcext-pf-sorting[data-trx-wcext-grid-id]' ).each( function() {
			var $widget = $( this ),
				$grid   = trxWcextFilterWidgetGrid( $widget ),
				sortKey = $grid.length ? ( $grid.attr( 'data-orderby' ) || '' ) : '';

			if ( ! sortKey ) {
				return;
			}

			// List — leave the widget as rendered when the grid's ordering is not among the options
			var $item = $widget.find( '.trx-wcext-pf-item[data-value="' + sortKey + '"]' );
			if ( $item.length ) {
				$widget.find( '.trx-wcext-pf-item' ).removeClass( 'trx-wcext-pf-active' );
				$item.addClass( 'trx-wcext-pf-active' );
			}

			// Dropdown
			var $select = $widget.find( '.trx-wcext-pf-sorting-select' );
			if ( $select.length && $select.find( 'option[value="' + sortKey + '"]' ).length ) {
				$select.val( sortKey );
			}
		} );
	}


	// Adopt the state of the bound grids as soon as the controller knows about them
	$( document ).on( 'trx_wcext_action/product_filters_ready', function() {
		syncBoundWidgets();
	} );


	// Handle dropdown change
	$( document ).on( 'change', '.trx-wcext-pf-sorting-select', function() {
		var $select = $( this );

		applySorting( $select, $select.val() );
	} );


	// Handle list item click
	$( document ).on( 'click', '.trx-wcext-pf-sorting .trx-wcext-pf-item', function( e ) {
		e.preventDefault();

		var $item    = $( this ),
			value    = $item.data( 'value' ),
			$wrapper = $item.closest( '.trx-wcext-pf-widget' );

		// Update active state
		$wrapper.find( '.trx-wcext-pf-item' ).removeClass( 'trx-wcext-pf-active' );
		$item.addClass( 'trx-wcext-pf-active' );

		applySorting( $item, value );
	} );


	// Restore UI state from URL.
	// Widgets bound to a specific grid sort it in place, so their state never
	// lives in the URL — they are left alone here.
	$( document ).on( 'trx_wcext_action/product_filters_restored', function( e, filters ) {
		if ( filters.orderby ) {
			var sortKey  = composeSortKey( filters.orderby, filters.order || '' ),
				$widgets = $( '.trx-wcext-pf-sorting:not([data-trx-wcext-grid-id])' );

			// Update dropdown
			$widgets.find( '.trx-wcext-pf-sorting-select' ).val( sortKey );

			// Update list
			$widgets.find( '.trx-wcext-pf-item' ).removeClass( 'trx-wcext-pf-active' );
			$widgets.find( '.trx-wcext-pf-item[data-value="' + sortKey + '"]' ).addClass( 'trx-wcext-pf-active' );
		}
	} );

})( jQuery );
