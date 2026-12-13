/**
 * Product Showing — Filter Widget JS
 *
 * Displays "Showing X-Y of Z results" info based on
 * Product Grid data attributes and updates after AJAX filtering.
 *
 * @since 1.2.0
 */

/* global jQuery, trxWcextFilterWidgetGrid */

(function( $ ) {

	"use strict";

	/**
	 * Read product grid data attributes and update all showing widgets.
	 * Every widget describes the grid it is bound to, or the first one on the page.
	 */
	function updateShowing() {
		$( '.trx-wcext-pf-showing' ).each( function() {
			var $widget  = $( this ),
				$grid    = trxWcextFilterWidgetGrid( $widget ),
				template = $widget.attr( 'data-trx-wcext-showing-text' ) || 'Showing %start-%end of %total results',
				$text    = $widget.find( '.trx-wcext-pf-showing-text' );

			if ( ! $grid.length ) {
				return;
			}

			var total        = parseInt( $grid.attr( 'data-total-products' ), 10 ) || 0,
				first        = parseInt( $grid.attr( 'data-first-product' ), 10 ) || 1,
				// Category tiles carry the `product` class too (wc_get_product_cat_class), but they
				// are not part of the product count the widget reports.
				visibleCount = $grid.find( 'ul.products li.product' ).not( '.product-category' ).length;

			if ( total < 1 ) {
				$text.text( '' );
				return;
			}

			var start = first,
				end   = Math.min( first + visibleCount - 1, total );

			var output = template
				.replace( '%start', start )
				.replace( '%end', end )
				.replace( '%total', total );

			$text.text( output );
		} );
	}

	// Initial load
	$( document ).ready( function() {
		updateShowing();
	} );

	// Update after AJAX filtering
	$( document ).on( 'trx_wcext_action/got_ajax_response', function() {
		updateShowing();
	} );

	// Elementor editor support
	$( window ).on( 'elementor/frontend/init', function() {
		if ( window.elementorFrontend && elementorFrontend.hooks ) {
			elementorFrontend.hooks.addAction(
				'frontend/element_ready/trx-wcext-product-showing.default',
				function() {
					updateShowing();
				}
			);
		}
	} );

})( jQuery );
