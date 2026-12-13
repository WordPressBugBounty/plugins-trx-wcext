/**
 * Product Filter: Price — Filter Widget JS
 *
 * Dual-handle range slider for filtering products by price.
 * Delegates to the shared TrxWcextProductFilters controller.
 *
 * @since 1.3.0
 */

/* global jQuery, TrxWcextProductFilters */

(function( $ ) {

	"use strict";

	/**
	 * Initialize a price slider widget.
	 *
	 * @param {jQuery} $wrapper  The .trx-wcext-pf-widget wrapper.
	 */
	function initSlider( $wrapper ) {
		if ( $wrapper.data( 'trx-wcext-price-initialized' ) ) {
			return;
		}
		$wrapper.data( 'trx-wcext-price-initialized', true );

		var globalMin     = parseFloat( $wrapper.data( 'trx-wcext-price-min' ) ) || 0,
			globalMax     = parseFloat( $wrapper.data( 'trx-wcext-price-max' ) ) || 100,
			step          = parseFloat( $wrapper.data( 'trx-wcext-price-step' ) ) || 1,
			applyTimeout  = parseInt( $wrapper.data( 'trx-wcext-apply-timeout' ), 10 ),
			currencyStr   = $wrapper.data( 'trx-wcext-currency' ) || '',
			currencyPos   = $wrapper.data( 'trx-wcext-currency-pos' ) || 'before',
			$track        = $wrapper.find( '.trx-wcext-pf-price-track' ),
			$range        = $wrapper.find( '.trx-wcext-pf-price-range' ),
			$handleMin    = $wrapper.find( '.trx-wcext-pf-price-handle-min' ),
			$handleMax    = $wrapper.find( '.trx-wcext-pf-price-handle-max' ),
			$inputMin     = $wrapper.find( '.trx-wcext-pf-price-input-min' ),
			$inputMax     = $wrapper.find( '.trx-wcext-pf-price-input-max' ),
			$labelMin     = $wrapper.find( '.trx-wcext-pf-price-label-min' ),
			$labelMax     = $wrapper.find( '.trx-wcext-pf-price-label-max' );

		if ( isNaN( applyTimeout ) ) {
			applyTimeout = 300;
		}

		var currentMin = globalMin,
			currentMax = globalMax,
			dragging   = null,
			debounceTimer = null;

		/**
		 * Snap a value to the nearest step.
		 */
		function snapToStep( value ) {
			return Math.round( ( value - globalMin ) / step ) * step + globalMin;
		}

		/**
		 * Clamp a value between min and max.
		 */
		function clamp( value, min, max ) {
			return Math.min( Math.max( value, min ), max );
		}

		/**
		 * Format a price value with currency symbol.
		 */
		function formatPrice( value ) {
			var num = Number( value );
			// Use integer display if step is whole, otherwise keep decimals
			var display = ( step % 1 === 0 ) ? num.toFixed( 0 ) : num.toString();
			if ( ! currencyStr || currencyPos === 'hide' || currencyPos === 'in_title' ) {
				return display;
			}
			if ( currencyPos === 'before' ) {
				return currencyStr + display;
			}
			return display + currencyStr;
		}

		/**
		 * Update the visual positions of handles and the active range bar.
		 */
		function updateUI() {
			var range   = globalMax - globalMin;
			if ( range <= 0 ) {
				return;
			}
			var leftPct  = ( ( currentMin - globalMin ) / range ) * 100,
				rightPct = ( ( currentMax - globalMin ) / range ) * 100;

			$handleMin.css( 'left', leftPct + '%' );
			$handleMax.css( 'left', rightPct + '%' );
			$range.css( {
				left:  leftPct + '%',
				width: ( rightPct - leftPct ) + '%'
			} );

			// Update inputs if they exist
			if ( $inputMin.length ) {
				$inputMin.val( currentMin );
			}
			if ( $inputMax.length ) {
				$inputMax.val( currentMax );
			}

			// Update labels if they exist
			if ( $labelMin.length ) {
				$labelMin.html( formatPrice( currentMin ) );
			}
			if ( $labelMax.length ) {
				$labelMax.html( formatPrice( currentMax ) );
			}
		}

		/**
		 * Convert a mouse/touch X position to a price value.
		 */
		function positionToValue( pageX ) {
			var trackOffset = $track.offset().left,
				trackWidth  = $track.width(),
				relX        = pageX - trackOffset,
				pct         = clamp( relX / trackWidth, 0, 1 ),
				rawValue    = globalMin + pct * ( globalMax - globalMin ),
				snapped     = snapToStep( rawValue );
			return clamp( snapped, globalMin, globalMax );
		}

		/**
		 * Apply the price filter.
		 */
		function applyFilter() {
			if ( window.TrxWcextProductFilters && TrxWcextProductFilters.initialized ) {
				if ( currentMin <= globalMin && currentMax >= globalMax ) {
					TrxWcextProductFilters.removeFilter( 'price' );
				} else {
					TrxWcextProductFilters.setFilter( 'price', {
						min: currentMin,
						max: currentMax
					} );
				}
			}
		}

		/**
		 * Apply filter with debounce (for auto-apply mode).
		 */
		function applyFilterDebounced() {
			if ( debounceTimer ) {
				clearTimeout( debounceTimer );
			}
			debounceTimer = setTimeout( applyFilter, applyTimeout );
		}

		// Mouse/touch drag handlers
		function onDragStart( e ) {
			e.preventDefault();
			var $handle = $( this );
			dragging = $handle.data( 'handle' ); // 'min' or 'max'
			$wrapper.addClass( 'trx-wcext-pf-price-dragging' );

			$( document ).on( 'mousemove.trxPriceFilter touchmove.trxPriceFilter', onDragMove );
			$( document ).on( 'mouseup.trxPriceFilter touchend.trxPriceFilter', onDragEnd );
		}

		function onDragMove( e ) {
			if ( ! dragging ) {
				return;
			}
			var pageX = e.pageX || ( e.originalEvent.touches && e.originalEvent.touches[0].pageX );
			if ( pageX === undefined ) {
				return;
			}
			var value = positionToValue( pageX );

			if ( dragging === 'min' ) {
				currentMin = Math.min( value, currentMax - step );
			} else {
				currentMax = Math.max( value, currentMin + step );
			}

			updateUI();
		}

		function onDragEnd() {
			if ( ! dragging ) {
				return;
			}
			dragging = null;
			$wrapper.removeClass( 'trx-wcext-pf-price-dragging' );
			$( document ).off( '.trxPriceFilter' );
			applyFilterDebounced();
		}

		// Click on track to jump the nearest handle
		$track.on( 'mousedown touchstart', function( e ) {
			if ( $( e.target ).hasClass( 'trx-wcext-pf-price-handle' ) ) {
				return; // Let the handle's own handler deal with it
			}
			var pageX = e.pageX || ( e.originalEvent.touches && e.originalEvent.touches[0].pageX );
			if ( pageX === undefined ) {
				return;
			}
			var value = positionToValue( pageX );

			// Move whichever handle is closer
			var distMin = Math.abs( value - currentMin ),
				distMax = Math.abs( value - currentMax );

			if ( distMin <= distMax ) {
				currentMin = Math.min( value, currentMax - step );
			} else {
				currentMax = Math.max( value, currentMin + step );
			}

			updateUI();
			applyFilterDebounced();
		} );

		// Bind handle drag events
		$handleMin.on( 'mousedown touchstart', onDragStart );
		$handleMax.on( 'mousedown touchstart', onDragStart );

		// Input change handlers
		if ( $inputMin.length ) {
			$inputMin.on( 'change', function() {
				var val = parseFloat( $( this ).val() ) || globalMin;
				val = snapToStep( val );
				currentMin = clamp( val, globalMin, currentMax - step );
				updateUI();
				applyFilterDebounced();
			} );
		}

		if ( $inputMax.length ) {
			$inputMax.on( 'change', function() {
				var val = parseFloat( $( this ).val() ) || globalMax;
				val = snapToStep( val );
				currentMax = clamp( val, currentMin + step, globalMax );
				updateUI();
				applyFilterDebounced();
			} );
		}

		// Store methods on the wrapper for external access
		$wrapper.data( 'trx-wcext-price-api', {
			setRange: function( min, max ) {
				currentMin = clamp( snapToStep( min ), globalMin, globalMax );
				currentMax = clamp( snapToStep( max ), globalMin, globalMax );
				if ( currentMin > currentMax ) {
					currentMin = currentMax;
				}
				updateUI();
			},
			setGlobalRange: function( min, max ) {
				globalMin = min;
				globalMax = max;
				currentMin = clamp( currentMin, globalMin, globalMax );
				currentMax = clamp( currentMax, globalMin, globalMax );
				if ( $inputMin.length ) {
					$inputMin.attr( 'min', globalMin ).attr( 'max', globalMax );
				}
				if ( $inputMax.length ) {
					$inputMax.attr( 'min', globalMin ).attr( 'max', globalMax );
				}
				updateUI();
			},
			reset: function() {
				currentMin = globalMin;
				currentMax = globalMax;
				updateUI();
			}
		} );

		// Initial UI render
		updateUI();
	}


	// Initialize all price filter widgets on page
	function initAllSliders() {
		$( '.trx-wcext-pf-price' ).each( function() {
			initSlider( $( this ) );
		} );
	}

	$( document ).ready( function() {
		setTimeout( initAllSliders, 150 );
	} );

	// Re-initialize on Elementor editor
	$( window ).on( 'elementor/frontend/init', function() {
		if ( typeof elementorFrontend !== 'undefined' && elementorFrontend.isEditMode() ) {
			elementorFrontend.hooks.addAction( 'frontend/element_ready/trx-wcext-product-filter-price.default', function( $scope ) {
				var $wrapper = $scope.find( '.trx-wcext-pf-price' );
				if ( $wrapper.length ) {
					$wrapper.data( 'trx-wcext-price-initialized', false );
					initSlider( $wrapper );
				}
			} );
		}
	} );


	// Update price range from AJAX counts response
	$( document ).on( 'trx_wcext_action/product_filter_counts_updated', function( e, counts, controller ) {
		// This widget can't be bound to a grid, so it always works with the main one —
		// the counts of another Product Grid on the page are none of its business
		if ( controller && controller.isSecondary ) {
			return;
		}

		if ( ! counts || ! counts.price_range ) {
			return;
		}

		$( '.trx-wcext-pf-price' ).each( function() {
			var $wrapper = $( this ),
				api = $wrapper.data( 'trx-wcext-price-api' );

			if ( ! api ) {
				return;
			}

			// Update the global range from server counts if needed
			// (The global range stays fixed to the initial product set)
		} );
	} );


	// Restore UI state from URL
	$( document ).on( 'trx_wcext_action/product_filters_restored', function( e, filters ) {
		var priceMin = filters.price_min,
			priceMax = filters.price_max;

		if ( priceMin === undefined && priceMax === undefined ) {
			return;
		}

		$( '.trx-wcext-pf-price' ).each( function() {
			var $wrapper = $( this ),
				api = $wrapper.data( 'trx-wcext-price-api' );

			if ( ! api ) {
				return;
			}

			var min = priceMin !== undefined ? parseFloat( priceMin ) : parseFloat( $wrapper.data( 'trx-wcext-price-min' ) ),
				max = priceMax !== undefined ? parseFloat( priceMax ) : parseFloat( $wrapper.data( 'trx-wcext-price-max' ) );

			api.setRange( min, max );
		} );
	} );

})( jQuery );
