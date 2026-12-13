/**
 * Product Filter: Tag — Filter Widget JS
 *
 * Handles list item clicks and cloud item clicks for the tag filter (multi-select),
 * delegates to the shared TrxWcextProductFilters controller.
 *
 * @since 1.3.0
 */

/* global jQuery, TrxWcextProductFilters */

(function( $ ) {

	"use strict";

	/**
	 * Collect all currently active tag slugs from the widget.
	 *
	 * @param {jQuery} $wrapper  The .trx-wcext-pf-widget wrapper.
	 * @return {Array}  Array of selected tag slugs.
	 */
	function getSelectedTags( $wrapper ) {
		var tags = [];
		$wrapper.find( '.trx-wcext-pf-active[data-value]' ).each( function() {
			var val = $( this ).data( 'value' );
			if ( val ) {
				tags.push( val );
			}
		} );
		return tags;
	}


	/**
	 * Toggle a tag item and re-apply the filter.
	 *
	 * @param {jQuery} $item  The clicked/activated item (list or cloud).
	 */
	function toggleTagItem( $item ) {
		var $wrapper = $item.closest( '.trx-wcext-pf-widget' );

		// Toggle active state
		$item.toggleClass( 'trx-wcext-pf-active' );

		var tags = getSelectedTags( $wrapper );

		if ( window.TrxWcextProductFilters && TrxWcextProductFilters.initialized ) {
			if ( tags.length > 0 ) {
				TrxWcextProductFilters.setFilter( 'tags', tags );
			} else {
				TrxWcextProductFilters.removeFilter( 'tags' );
			}
		}
	}


	// Handle list / cloud item click (multi-select toggle)
	$( document ).on( 'click', '.trx-wcext-pf-tag .trx-wcext-pf-item, .trx-wcext-pf-tag .trx-wcext-pf-cloud-item', function( e ) {
		e.preventDefault();
		toggleTagItem( $( this ) );
	} );


	// Handle keyboard activation (Enter / Space) — items are focusable (role="button" tabindex="0")
	$( document ).on( 'keydown', '.trx-wcext-pf-tag .trx-wcext-pf-item, .trx-wcext-pf-tag .trx-wcext-pf-cloud-item', function( e ) {
		if ( e.which === 13 || e.which === 32 ) {
			e.preventDefault();
			toggleTagItem( $( this ) );
		}
	} );


	// Update counts when they arrive from AJAX
	$( document ).on( 'trx_wcext_action/product_filter_counts_updated', function( e, counts, controller ) {
		// This widget can't be bound to a grid, so it always works with the main one —
		// the counts of another Product Grid on the page are none of its business
		if ( controller && controller.isSecondary ) {
			return;
		}

		if ( ! counts || ! counts.tags ) {
			return;
		}

		// Update list items
		$( '.trx-wcext-pf-tag .trx-wcext-pf-item' ).each( function() {
			var $item  = $( this ),
				slug   = $item.data( 'value' ),
				$count = $item.find( '.trx-wcext-pf-count' );

			if ( ! slug ) {
				return;
			}

			var $widget  = $item.closest( '.trx-wcext-pf-widget' );
			var newCount = counts.tags[ slug ] !== undefined ? counts.tags[ slug ] : 0;

			if ( $count.length > 0 ) {
				trxWcextSetCountBadge( $count, newCount, $widget.attr( 'data-trx-wcext-count-mask' ) || '%d' );
			}

			// "Hide Empty Tags": hide items whose count dropped to zero, reveal them when it grows back
			if ( $widget.attr( 'data-trx-wcext-hide-empty' ) === '1' ) {
				$item.toggleClass( 'trx-wcext-hidden-important', newCount === 0 );
			}
		} );

		// Update cloud items
		$( '.trx-wcext-pf-tag .trx-wcext-pf-cloud-item' ).each( function() {
			var $item  = $( this ),
				slug   = $item.data( 'value' ),
				$count = $item.find( '.trx-wcext-pf-count' );

			if ( ! slug ) {
				return;
			}

			var $widget  = $item.closest( '.trx-wcext-pf-widget' );
			var newCount = counts.tags[ slug ] !== undefined ? counts.tags[ slug ] : 0;

			if ( $count.length > 0 ) {
				trxWcextSetCountBadge( $count, newCount, $widget.attr( 'data-trx-wcext-count-mask' ) || '%d' );
			}

			// Update title attribute
			if ( $item.attr( 'title' ) ) {
				$item.attr( 'title', newCount + ' products' );
			}

			// "Hide Empty Tags": hide items whose count dropped to zero, reveal them when it grows back
			if ( $widget.attr( 'data-trx-wcext-hide-empty' ) === '1' ) {
				$item.toggleClass( 'trx-wcext-hidden-important', newCount === 0 );
			}
		} );
	} );


	// Restore UI state from URL
	$( document ).on( 'trx_wcext_action/product_filters_restored', function( e, filters ) {
		var tags = filters.tags || [];

		// Reset all items
		$( '.trx-wcext-pf-tag .trx-wcext-pf-item, .trx-wcext-pf-tag .trx-wcext-pf-cloud-item' ).removeClass( 'trx-wcext-pf-active' );

		// Activate matching items
		for ( var i = 0; i < tags.length; i++ ) {
			$( '.trx-wcext-pf-tag [data-value="' + tags[ i ] + '"]' ).addClass( 'trx-wcext-pf-active' );
		}
	} );

})( jQuery );
