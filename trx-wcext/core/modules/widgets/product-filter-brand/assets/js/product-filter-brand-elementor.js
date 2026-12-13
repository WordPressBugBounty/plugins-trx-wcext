/**
 * Product Filter: Brand — Filter Widget JS
 *
 * Handles list and inline item clicks for the brand filter (multi-select),
 * delegates to the shared TrxWcextProductFilters controller.
 *
 * @since 1.0
 */

/* global jQuery, TrxWcextProductFilters */

(function( $ ) {

	"use strict";

	/**
	 * Collect all currently active brand slugs from a single brand filter widget.
	 *
	 * @param {jQuery} $wrapper  The .trx-wcext-pf-widget wrapper.
	 * @return {Array}  Array of selected brand slugs.
	 */
	function getSelectedBrands( $wrapper ) {
		var brands = [];
		$wrapper.find( '.trx-wcext-pf-active[data-value]' ).each( function() {
			var val = $( this ).data( 'value' );
			if ( val ) {
				brands.push( val );
			}
		} );
		return brands;
	}


	/**
	 * Apply filter for the brand widget.
	 *
	 * @param {jQuery} $wrapper  The widget wrapper.
	 */
	function applyBrandFilter( $wrapper ) {
		var brands = getSelectedBrands( $wrapper );

		if ( window.TrxWcextProductFilters && TrxWcextProductFilters.initialized ) {
			if ( brands.length > 0 ) {
				TrxWcextProductFilters.setFilter( 'brands', brands );
			} else {
				TrxWcextProductFilters.removeFilter( 'brands' );
			}
		}
	}


	/**
	 * Toggle a brand item and re-apply the filter.
	 *
	 * @param {jQuery} $item  The clicked/activated item (list or inline).
	 */
	function toggleBrandItem( $item ) {
		var $wrapper = $item.closest( '.trx-wcext-pf-widget' );

		$item.toggleClass( 'trx-wcext-pf-active' );
		applyBrandFilter( $wrapper );
	}


	// Handle list / inline item click (multi-select toggle)
	$( document ).on( 'click', '.trx-wcext-pf-brand .trx-wcext-pf-item, .trx-wcext-pf-brand .trx-wcext-pf-inline-item', function( e ) {
		e.preventDefault();
		toggleBrandItem( $( this ) );
	} );


	// Handle keyboard activation (Enter / Space) — items are focusable (role="button" tabindex="0")
	$( document ).on( 'keydown', '.trx-wcext-pf-brand .trx-wcext-pf-item, .trx-wcext-pf-brand .trx-wcext-pf-inline-item', function( e ) {
		if ( e.which === 13 || e.which === 32 ) {
			e.preventDefault();
			toggleBrandItem( $( this ) );
		}
	} );


	// Update counts when they arrive from AJAX
	$( document ).on( 'trx_wcext_action/product_filter_counts_updated', function( e, counts, controller ) {
		// This widget can't be bound to a grid, so it always works with the main one —
		// the counts of another Product Grid on the page are none of its business
		if ( controller && controller.isSecondary ) {
			return;
		}

		if ( ! counts || ! counts.brands ) {
			return;
		}

		// Update list items
		$( '.trx-wcext-pf-brand .trx-wcext-pf-item[data-value]' ).each( function() {
			var $item  = $( this ),
				slug   = $item.data( 'value' ),
				$count = $item.find( '.trx-wcext-pf-count' );

			if ( ! slug ) {
				return;
			}

			var $widget  = $item.closest( '.trx-wcext-pf-widget' );
			var newCount = ( counts.brands[ slug ] !== undefined ) ? counts.brands[ slug ] : 0;

			if ( $count.length > 0 ) {
				trxWcextSetCountBadge( $count, newCount, $widget.attr( 'data-trx-wcext-count-mask' ) || '%d' );
			}

			// "Hide Empty Brands": hide items whose count dropped to zero, reveal them when it grows back
			if ( $widget.attr( 'data-trx-wcext-hide-empty' ) === '1' ) {
				$item.toggleClass( 'trx-wcext-hidden-important', newCount === 0 );
			}
		} );

		// Update inline items
		$( '.trx-wcext-pf-brand .trx-wcext-pf-inline-item[data-value]' ).each( function() {
			var $item  = $( this ),
				slug   = $item.data( 'value' ),
				$count = $item.find( '.trx-wcext-pf-count' );

			if ( ! slug ) {
				return;
			}

			var $widget  = $item.closest( '.trx-wcext-pf-widget' );
			var newCount = ( counts.brands[ slug ] !== undefined ) ? counts.brands[ slug ] : 0;

			if ( $count.length > 0 ) {
				trxWcextSetCountBadge( $count, newCount, $widget.attr( 'data-trx-wcext-count-mask' ) || '%d' );
			}

			// Update title attribute
			var name = $item.find( '.trx-wcext-pf-brand-name' ).text() || slug;
			$item.attr( 'title', name + ' (' + newCount + ')' );

			// "Hide Empty Brands": hide items whose count dropped to zero, reveal them when it grows back
			if ( $widget.attr( 'data-trx-wcext-hide-empty' ) === '1' ) {
				$item.toggleClass( 'trx-wcext-hidden-important', newCount === 0 );
			}
		} );
	} );


	// Restore UI state from URL
	$( document ).on( 'trx_wcext_action/product_filters_restored', function( e, filters ) {
		if ( ! filters || ! filters.brands ) {
			return;
		}

		// Reset all brand items
		$( '.trx-wcext-pf-brand .trx-wcext-pf-item, .trx-wcext-pf-brand .trx-wcext-pf-inline-item' ).removeClass( 'trx-wcext-pf-active' );

		// Activate matching items
		var values = filters.brands || [];
		for ( var i = 0; i < values.length; i++ ) {
			$( '.trx-wcext-pf-brand [data-value="' + values[ i ] + '"]' ).addClass( 'trx-wcext-pf-active' );
		}
	} );

})( jQuery );
