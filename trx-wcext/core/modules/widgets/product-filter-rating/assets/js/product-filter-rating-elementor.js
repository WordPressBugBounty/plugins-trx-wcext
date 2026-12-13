/**
 * Product Filter: Rating — Filter Widget JS
 *
 * Single row of 5 clickable stars. Click a star to filter by that rating
 * and above. Click the same star again to deselect.
 * Delegates to the shared TrxWcextProductFilters controller.
 *
 * @since 1.3.0
 */

/* global jQuery, TrxWcextProductFilters */

(function( $ ) {

	"use strict";

	/**
	 * Update the visual state of stars in a widget.
	 *
	 * @param {jQuery} $wrapper  The .trx-wcext-pf-widget wrapper.
	 * @param {number} rating    Active rating (0 = none selected).
	 */
	function updateStars( $wrapper, rating ) {
		$wrapper.find( '.trx-wcext-pf-star' ).each( function() {
			var starVal = parseInt( $( this ).data( 'value' ), 10 );
			$( this ).toggleClass( 'trx-wcext-pf-star-active', starVal <= rating );
		} );

		// Show/hide label and count
		var $label = $wrapper.find( '.trx-wcext-pf-rating-label' );
		var $count = $wrapper.find( '.trx-wcext-pf-count' );

		if ( rating > 0 && $label.length ) {
			if ( rating < 5 ) {
				var template = $label.data( 'label-template' ) || '& up';
				$label.text( rating + ' ' + template ).show();
			} else {
				$label.text( rating ).show();
			}
		} else {
			$label.hide();
		}

		if ( rating > 0 && $count.text() !== '' ) {
			$count.show();
		} else {
			$count.hide();
		}
	}


	/**
	 * Select (or toggle off) a rating star.
	 *
	 * @param {jQuery} $star  The clicked/activated .trx-wcext-pf-star.
	 */
	function selectStar( $star ) {
		var $wrapper = $star.closest( '.trx-wcext-pf-widget' ),
			value    = parseInt( $star.data( 'value' ), 10 ),
			current  = parseInt( $wrapper.data( 'trx-wcext-active-rating' ) ) || 0;

		// Toggle: activate the same star again to deselect
		var newRating = ( value === current ) ? 0 : value;
		$wrapper.data( 'trx-wcext-active-rating', newRating );

		updateStars( $wrapper, newRating );

		if ( window.TrxWcextProductFilters && TrxWcextProductFilters.initialized ) {
			if ( newRating > 0 ) {
				// Send all ratings from selected level up to 5
				var ratings = [];
				for ( var i = newRating; i <= 5; i++ ) {
					ratings.push( i );
				}
				TrxWcextProductFilters.setFilter( 'rating', ratings );
			} else {
				TrxWcextProductFilters.removeFilter( 'rating' );
			}
		}
	}


	// Handle star click
	$( document ).on( 'click', '.trx-wcext-pf-rating .trx-wcext-pf-star', function( e ) {
		e.preventDefault();
		selectStar( $( this ) );
	} );


	// Handle keyboard activation (Enter / Space) — stars are focusable (role="button" tabindex="0")
	$( document ).on( 'keydown', '.trx-wcext-pf-rating .trx-wcext-pf-star', function( e ) {
		if ( e.which === 13 || e.which === 32 ) {
			e.preventDefault();
			selectStar( $( this ) );
		}
	} );


	// Hover preview: highlight stars up to hovered one
	$( document ).on( 'mouseenter', '.trx-wcext-pf-rating .trx-wcext-pf-star', function() {
		var $star    = $( this ),
			$stars   = $star.closest( '.trx-wcext-pf-rating-stars' ),
			hoverVal = parseInt( $star.data( 'value' ), 10 );

		$stars.find( '.trx-wcext-pf-star' ).each( function() {
			$( this ).toggleClass( 'trx-wcext-pf-star-hover', parseInt( $( this ).data( 'value' ), 10 ) <= hoverVal );
		} );
	} );

	$( document ).on( 'mouseleave', '.trx-wcext-pf-rating .trx-wcext-pf-rating-stars', function() {
		$( this ).find( '.trx-wcext-pf-star' ).removeClass( 'trx-wcext-pf-star-hover' );
	} );


	// Update count when it arrives from AJAX
	$( document ).on( 'trx_wcext_action/product_filter_counts_updated', function( e, counts, controller ) {
		// This widget can't be bound to a grid, so it always works with the main one —
		// the counts of another Product Grid on the page are none of its business
		if ( controller && controller.isSecondary ) {
			return;
		}

		if ( ! counts || ! counts.ratings ) {
			return;
		}

		$( '.trx-wcext-pf-rating' ).each( function() {
			var $wrapper = $( this ),
				rating   = parseInt( $wrapper.data( 'trx-wcext-active-rating' ) ) || 0,
				$count   = $wrapper.find( '.trx-wcext-pf-count' );

			if ( rating > 0 && $count.length ) {
				// Sum counts for selected rating and above
				var total = 0;
				for ( var i = rating; i <= 5; i++ ) {
					total += ( counts.ratings[ String( i ) ] !== undefined ? counts.ratings[ String( i ) ] : 0 );
				}
				var mask = $wrapper.closest( '.trx-wcext-pf-widget' ).attr( 'data-trx-wcext-count-mask' ) || '%d';
				trxWcextSetCountBadge( $count, total, mask );
				$count.show();
			} else {
				$count.hide();
			}
		} );
	} );


	// Restore UI state from URL
	$( document ).on( 'trx_wcext_action/product_filters_restored', function( e, filters ) {
		var ratings = filters.rating || [];
		if ( ratings.length === 0 ) {
			return;
		}

		// The minimum rating in the array is the selected star
		var minRating = Math.min.apply( null, ratings );

		$( '.trx-wcext-pf-rating' ).each( function() {
			var $wrapper = $( this );
			$wrapper.data( 'trx-wcext-active-rating', minRating );
			updateStars( $wrapper, minRating );
		} );
	} );

})( jQuery );
