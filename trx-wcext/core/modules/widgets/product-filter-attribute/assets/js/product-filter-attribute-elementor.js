/**
 * Product Filter: Attribute — Filter Widget JS
 *
 * Handles list and inline item clicks for the attribute filter (multi-select per attribute),
 * delegates to the shared TrxWcextProductFilters controller.
 *
 * @since 1.3.0
 */

/* global jQuery, TrxWcextProductFilters */

(function( $ ) {

	"use strict";

	/**
	 * Collect all currently active term slugs from a single attribute widget.
	 *
	 * @param {jQuery} $wrapper  The .trx-wcext-pf-widget wrapper.
	 * @return {Array}  Array of selected term slugs.
	 */
	function getSelectedTerms( $wrapper ) {
		var terms = [];
		$wrapper.find( '.trx-wcext-pf-active[data-value]' ).each( function() {
			var val = $( this ).data( 'value' );
			if ( val ) {
				terms.push( val );
			}
		} );
		return terms;
	}


	/**
	 * Get the attribute taxonomy from the widget wrapper.
	 *
	 * @param {jQuery} $wrapper  The .trx-wcext-pf-widget wrapper.
	 * @return {string}  Taxonomy name (e.g. 'pa_color').
	 */
	function getAttributeTaxonomy( $wrapper ) {
		return $wrapper.data( 'trx-wcext-attribute' ) || '';
	}


	/**
	 * Apply filter for a given attribute widget.
	 *
	 * @param {jQuery} $wrapper  The widget wrapper.
	 */
	function applyAttributeFilter( $wrapper ) {
		var attribute = getAttributeTaxonomy( $wrapper ),
			terms     = getSelectedTerms( $wrapper );

		if ( ! attribute ) {
			return;
		}

		if ( window.TrxWcextProductFilters && TrxWcextProductFilters.initialized ) {
			if ( terms.length > 0 ) {
				TrxWcextProductFilters.setFilter( 'attribute', terms, { attribute: attribute } );
			} else {
				TrxWcextProductFilters.removeFilter( 'attribute', { attribute: attribute } );
			}
		}
	}


	/**
	 * Toggle an attribute item and re-apply the filter.
	 *
	 * @param {jQuery} $item  The clicked/activated item (list or inline).
	 */
	function toggleAttributeItem( $item ) {
		var $wrapper = $item.closest( '.trx-wcext-pf-widget' );

		$item.toggleClass( 'trx-wcext-pf-active' );
		applyAttributeFilter( $wrapper );
	}


	// Shared attribute-filter behaviour. Bound once globally, regardless of whether this script or
	// the "Attributes (Auto)" widget's script loads first (both use the same delegated handlers on
	// the `.trx-wcext-pf-attribute` blocks, so binding twice would toggle items twice).
	if ( ! window.trxWcextAttrFilterBound ) {
		window.trxWcextAttrFilterBound = true;

		// Handle list / inline item click (multi-select toggle)
		$( document ).on( 'click', '.trx-wcext-pf-attribute .trx-wcext-pf-item, .trx-wcext-pf-attribute .trx-wcext-pf-inline-item', function( e ) {
			e.preventDefault();
			toggleAttributeItem( $( this ) );
		} );


		// Handle keyboard activation (Enter / Space) — items are focusable (role="button" tabindex="0")
		$( document ).on( 'keydown', '.trx-wcext-pf-attribute .trx-wcext-pf-item, .trx-wcext-pf-attribute .trx-wcext-pf-inline-item', function( e ) {
			if ( e.which === 13 || e.which === 32 ) {
				e.preventDefault();
				toggleAttributeItem( $( this ) );
			}
		} );


		// Update counts when they arrive from AJAX
		$( document ).on( 'trx_wcext_action/product_filter_counts_updated', function( e, counts, controller ) {
			// This widget can't be bound to a grid, so it always works with the main one —
			// the counts of another Product Grid on the page are none of its business
			if ( controller && controller.isSecondary ) {
				return;
			}

			if ( ! counts || ! counts.attributes ) {
				return;
			}

			// Update list items
			$( '.trx-wcext-pf-attribute .trx-wcext-pf-item[data-attribute]' ).each( function() {
				var $item     = $( this ),
					slug      = $item.data( 'value' ),
					attribute = $item.data( 'attribute' ),
					$count    = $item.find( '.trx-wcext-pf-count' );

				if ( ! slug || ! attribute ) {
					return;
				}

				var $widget    = $item.closest( '.trx-wcext-pf-widget' );
				var attrCounts = counts.attributes[ attribute ];
				var newCount   = ( attrCounts && attrCounts[ slug ] !== undefined ) ? attrCounts[ slug ] : 0;

				if ( $count.length > 0 ) {
					trxWcextSetCountBadge( $count, newCount, $widget.attr( 'data-trx-wcext-count-mask' ) || '%d' );
				}

				// "Hide Empty": hide items whose count dropped to zero, reveal them when it grows back
				if ( $widget.attr( 'data-trx-wcext-hide-empty' ) === '1' ) {
					$item.toggleClass( 'trx-wcext-hidden-important', newCount === 0 );
				}
			} );

			// Update inline items
			$( '.trx-wcext-pf-attribute .trx-wcext-pf-inline-item[data-attribute]' ).each( function() {
				var $item     = $( this ),
					slug      = $item.data( 'value' ),
					attribute = $item.data( 'attribute' ),
					$count    = $item.find( '.trx-wcext-pf-count' );

				if ( ! slug || ! attribute ) {
					return;
				}

				var $widget    = $item.closest( '.trx-wcext-pf-widget' );
				var attrCounts = counts.attributes[ attribute ];
				var newCount   = ( attrCounts && attrCounts[ slug ] !== undefined ) ? attrCounts[ slug ] : 0;

				if ( $count.length > 0 ) {
					trxWcextSetCountBadge( $count, newCount, $widget.attr( 'data-trx-wcext-count-mask' ) || '%d' );
				}

				// Update title attribute
				var name  = $item.find( '.trx-wcext-pf-swatch, .trx-wcext-pf-inline-label' ).attr( 'title' ) || slug;
				$item.attr( 'title', name + ' (' + newCount + ')' );

				// "Hide Empty": hide items whose count dropped to zero, reveal them when it grows back
				if ( $widget.attr( 'data-trx-wcext-hide-empty' ) === '1' ) {
					$item.toggleClass( 'trx-wcext-hidden-important', newCount === 0 );
				}
			} );
		} );


		// Restore UI state from URL
		$( document ).on( 'trx_wcext_action/product_filters_restored', function( e, filters ) {
			if ( ! filters.attributes ) {
				return;
			}

			// Reset all attribute items
			$( '.trx-wcext-pf-attribute .trx-wcext-pf-item, .trx-wcext-pf-attribute .trx-wcext-pf-inline-item' ).removeClass( 'trx-wcext-pf-active' );

			// Activate matching items per attribute
			for ( var attr in filters.attributes ) {
				if ( ! filters.attributes.hasOwnProperty( attr ) ) {
					continue;
				}
				var values = filters.attributes[ attr ] || [];
				for ( var i = 0; i < values.length; i++ ) {
					$( '.trx-wcext-pf-attribute [data-attribute="' + attr + '"][data-value="' + values[ i ] + '"]' )
						.addClass( 'trx-wcext-pf-active' );
				}
			}
		} );
	}

})( jQuery );
