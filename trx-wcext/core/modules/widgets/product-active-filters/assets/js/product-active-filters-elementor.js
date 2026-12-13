/**
 * Product Active Filters — Widget JS
 *
 * Renders chips for every active filter and handles removal of individual
 * filters or "Clear All". Listens to the shared TrxWcextProductFilters
 * controller events.
 *
 * Each widget works with one Product Grid: the one it is bound to through
 * "Product Grid ID", or the first grid on the page when the field is empty.
 * Chips, labels and the UI resets are therefore always scoped to the filter
 * widgets that drive the same grid.
 *
 * @since 1.3.0
 */

/* global jQuery, TrxWcextProductFilters, trxWcextFilterWidgetController, trxWcextFilterWidgetExtra, trxWcextFilterWidgetGridId */

(function( $ ) {

	"use strict";

	/**
	 * Collect the filter widgets of a given kind that drive a given Product Grid.
	 *
	 * @param {string} selector  CSS selector for the filter widget wrapper.
	 * @param {string} gridId    Elementor element ID of the Product Grid.
	 * @return {jQuery}
	 */
	function widgetsForGrid( selector, gridId ) {
		return $( selector ).filter( function() {
			return trxWcextFilterWidgetGridId( $( this ) ) === gridId;
		} );
	}


	/**
	 * Build an array of chip descriptors from the current filter state.
	 *
	 * Each chip: { type, value, label, extra }
	 *   - type:  filter type for removeFilter / setFilter
	 *   - value: the specific value to remove (for multi-value filters)
	 *   - label: human-readable text shown on the chip
	 *   - extra: optional extra data (e.g. { attribute: 'pa_color' })
	 *
	 * The current page category (from the archive context) is excluded from chips
	 * because it cannot be cleared — it is intrinsic to the page.
	 *
	 * @param {object} controller  Controller driving the widget's Product Grid.
	 * @param {string} gridId      Element ID of that grid (for label lookup).
	 * @return {Array}
	 */
	function buildChips( controller, gridId ) {
		var filters = controller.filters,
			chips   = [];

		// Category — normally not a chip: on a shop or category page the category IS the page
		// (it travels as a permalink, and removing it would mean navigating elsewhere).
		// On a locked archive (a brand page) the page is defined by its own term instead, so a
		// category picked there is an ordinary filter and gets a removable chip like any other.
		if ( filters.category && controller.isLockedArchive && controller.isLockedArchive() ) {
			var catLabel = resolveLabel( '.trx-wcext-pf-category', filters.category, '', gridId );
			chips.push( {
				type:  'category',
				value: filters.category,
				label: catLabel || filters.category
			} );
		}

		// Tags (multi-value)
		if ( filters.tags && filters.tags.length ) {
			for ( var i = 0; i < filters.tags.length; i++ ) {
				var tagLabel = resolveLabel( '.trx-wcext-pf-tag', filters.tags[ i ], '', gridId );
				chips.push( {
					type:  'tags',
					value: filters.tags[ i ],
					label: tagLabel || filters.tags[ i ]
				} );
			}
		}

		// Brands (multi-value)
		if ( filters.brands && filters.brands.length ) {
			for ( var b = 0; b < filters.brands.length; b++ ) {
				var brandLabel = resolveLabel( '.trx-wcext-pf-brand', filters.brands[ b ], '', gridId );
				if ( ! brandLabel ) {
					// Brand widget can hide the name label; fall back to the data-name attribute.
					var $brand = widgetsForGrid( '.trx-wcext-pf-brand', gridId ).find( '[data-value="' + filters.brands[ b ] + '"]' ).first();
					if ( $brand.length ) {
						brandLabel = $brand.data( 'name' );
					}
				}
				chips.push( {
					type:  'brands',
					value: filters.brands[ b ],
					label: brandLabel || filters.brands[ b ]
				} );
			}
		}

		// Attributes (multi-value per attribute)
		if ( filters.attributes ) {
			for ( var attr in filters.attributes ) {
				if ( ! filters.attributes.hasOwnProperty( attr ) ) {
					continue;
				}
				var values = filters.attributes[ attr ] || [];
				for ( var j = 0; j < values.length; j++ ) {
					var attrLabel = resolveLabel( '.trx-wcext-pf-attribute', values[ j ], attr, gridId );
					chips.push( {
						type:  'attribute',
						value: values[ j ],
						label: attrLabel || values[ j ],
						extra: { attribute: attr }
					} );
				}
			}
		}

		// Price
		if ( ( filters.price_min !== undefined && filters.price_min !== '' ) ||
			 ( filters.price_max !== undefined && filters.price_max !== '' ) ) {
			var priceLabel = '';
			if ( filters.price_min !== undefined && filters.price_min !== '' &&
				 filters.price_max !== undefined && filters.price_max !== '' ) {
				priceLabel = filters.price_min + ' — ' + filters.price_max;
			} else if ( filters.price_min !== undefined && filters.price_min !== '' ) {
				priceLabel = filters.price_min + '+';
			} else {
				priceLabel = '0 — ' + filters.price_max;
			}
			chips.push( {
				type:  'price',
				value: 'price',
				label: priceLabel
			} );
		}

		// Rating — single chip showing the minimum selected level
		if ( filters.rating && filters.rating.length ) {
			var minRating = Math.min.apply( null, filters.rating );
			chips.push( {
				type:  'rating',
				value: 'rating',
				label: minRating + ( minRating < 5 ? '+' : '' ) + ' ★'
			} );
		}

		// Stock status (multi-value)
		if ( filters.stock_status && filters.stock_status.length ) {
			for ( var s = 0; s < filters.stock_status.length; s++ ) {
				var stockLabel = resolveLabel( '.trx-wcext-pf-stock', filters.stock_status[ s ], '', gridId );
				chips.push( {
					type:  'stock_status',
					value: filters.stock_status[ s ],
					label: stockLabel || filters.stock_status[ s ]
				} );
			}
		}

		// Search
		if ( filters.search ) {
			chips.push( {
				type:  'search',
				value: filters.search,
				label: '"' + filters.search + '"'
			} );
		}

		return chips;
	}


	/**
	 * Try to resolve a human-readable label from an existing filter widget of the same grid.
	 *
	 * @param {string} widgetSelector  CSS selector for the filter widget wrapper.
	 * @param {string} value           The data-value to look for.
	 * @param {string} attribute       Optional attribute taxonomy for attribute filters.
	 * @param {string} gridId          Element ID of the Product Grid the widgets drive.
	 * @return {string|null}
	 */
	function resolveLabel( widgetSelector, value, attribute, gridId ) {
		var selector = '[data-value="' + value + '"]';

		if ( attribute ) {
			selector = '[data-attribute="' + attribute + '"][data-value="' + value + '"]';
		}

		var $item = widgetsForGrid( widgetSelector, gridId ).find( selector ).first();
		if ( $item.length === 0 ) {
			return null;
		}

		// Try .trx-wcext-pf-item-label first, then .trx-wcext-pf-inline-label, then text content
		var $label = $item.find( '.trx-wcext-pf-item-label, .trx-wcext-pf-inline-label' ).first();
		if ( $label.length ) {
			return $.trim( $label.text() );
		}

		// For cloud items — use direct text (minus count)
		var text = $.trim( $item.clone().children( '.trx-wcext-pf-count' ).remove().end().text() );
		return text || null;
	}


	/**
	 * Render chips into every widget, each from the state of its own Product Grid.
	 */
	function renderActiveFilters() {
		$( '.trx-wcext-pf-active-filters' ).each( function() {
			var $widget    = $( this ),
				controller = trxWcextFilterWidgetController( $widget ),
				chips      = controller ? buildChips( controller, trxWcextFilterWidgetGridId( $widget ) ) : [],
				$container = $widget.find( '.trx-wcext-pf-af-chips' ),
				$clearAll  = $widget.find( '.trx-wcext-pf-af-clear-all' ),
				hideEmpty  = $widget.data( 'trx-wcext-hide-empty' ),
				showClear  = $widget.data( 'trx-wcext-show-clear' ),
				$removeTpl = $widget.find( '.trx-wcext-pf-af-remove-icon-tpl' ),
				removeIcon = $removeTpl.length ? $removeTpl.html() : '';

			// Clear current chips
			$container.empty();

			if ( chips.length === 0 ) {
				if ( hideEmpty === 1 || hideEmpty === '1' ) {
					// $widget.hide();
					$widget.closest( '.elementor-element' ).removeClass( 'trx-wcext-product-active-filters-present' );
				}
				$clearAll.hide();
				return;
			}

			//$widget.show();
			$widget.closest( '.elementor-element' ).addClass( 'trx-wcext-product-active-filters-present' );


			// Build chip elements
			for ( var i = 0; i < chips.length; i++ ) {
				var chip  = chips[ i ],
					$chip = $( '<span class="trx-wcext-pf-af-chip"></span>' );

				$chip.attr( 'data-filter-type', chip.type );
				$chip.attr( 'data-filter-value', chip.value );

				if ( chip.extra && chip.extra.attribute ) {
					$chip.attr( 'data-filter-attribute', chip.extra.attribute );
				}

				$chip.append( '<span class="trx-wcext-pf-af-label">' + chip.label + '</span>' );
				$chip.append( '<span class="trx-wcext-pf-af-remove trx-wcext-icon">' + ( removeIcon || '&times;' ) + '</span>' );

				$container.append( $chip );
			}

			// Show/hide clear all
			if ( showClear === 1 || showClear === '1' ) {
				$clearAll.toggle( chips.length > 0 );
			}
		} );
	}


	/**
	 * Remove a single filter value and update the corresponding filter widget UI.
	 *
	 * @param {string} type       Filter type.
	 * @param {string} value      The specific value to remove.
	 * @param {object} extraData  Optional extra (e.g. { attribute: 'pa_color' }).
	 * @param {jQuery} $chip      The clicked chip (identifies the target grid).
	 */
	function removeSingleFilter( type, value, extraData, $chip ) {
		var controller = trxWcextFilterWidgetController( $chip );

		if ( ! controller ) {
			return;
		}

		var filters = controller.filters,
			gridId  = trxWcextFilterWidgetGridId( $chip ),
			extra   = trxWcextFilterWidgetExtra( $chip );

		switch ( type ) {
			case 'category':
				// Deactivate category item in the category widget
				var $categories = widgetsForGrid( '.trx-wcext-pf-category', gridId );
				$categories.find( '.trx-wcext-pf-item[data-value="' + value + '"]' ).removeClass( 'trx-wcext-pf-active' );
				$categories.find( '.trx-wcext-pf-item[data-value=""]' ).addClass( 'trx-wcext-pf-active' );
				controller.removeFilter( 'category', extra );
				break;

			case 'tags':
				// Remove single tag from the array
				widgetsForGrid( '.trx-wcext-pf-tag', gridId ).find( '[data-value="' + value + '"]' ).removeClass( 'trx-wcext-pf-active' );
				if ( filters.tags ) {
					var newTags = [];
					for ( var i = 0; i < filters.tags.length; i++ ) {
						if ( filters.tags[ i ] !== value ) {
							newTags.push( filters.tags[ i ] );
						}
					}
					if ( newTags.length > 0 ) {
						controller.setFilter( 'tags', newTags, extra );
					} else {
						controller.removeFilter( 'tags', extra );
					}
				}
				break;

			case 'brands':
				// Remove single brand from the array
				widgetsForGrid( '.trx-wcext-pf-brand', gridId ).find( '[data-value="' + value + '"]' ).removeClass( 'trx-wcext-pf-active' );
				if ( filters.brands ) {
					var newBrands = [];
					for ( var b = 0; b < filters.brands.length; b++ ) {
						if ( filters.brands[ b ] !== value ) {
							newBrands.push( filters.brands[ b ] );
						}
					}
					if ( newBrands.length > 0 ) {
						controller.setFilter( 'brands', newBrands, extra );
					} else {
						controller.removeFilter( 'brands', extra );
					}
				}
				break;

			case 'attribute':
				var attr = extraData && extraData.attribute ? extraData.attribute : '';
				if ( attr && filters.attributes && filters.attributes[ attr ] ) {
					var attrExtra = $.extend( { attribute: attr }, extra );
					widgetsForGrid( '.trx-wcext-pf-attribute', gridId ).find( '[data-attribute="' + attr + '"][data-value="' + value + '"]' ).removeClass( 'trx-wcext-pf-active' );
					var newVals = [];
					for ( var j = 0; j < filters.attributes[ attr ].length; j++ ) {
						if ( filters.attributes[ attr ][ j ] !== value ) {
							newVals.push( filters.attributes[ attr ][ j ] );
						}
					}
					if ( newVals.length > 0 ) {
						controller.setFilter( 'attribute', newVals, attrExtra );
					} else {
						controller.removeFilter( 'attribute', attrExtra );
					}
				}
				break;

			case 'price':
				// Reset price slider UI via its API
				widgetsForGrid( '.trx-wcext-pf-price', gridId ).each( function() {
					var api = $( this ).data( 'trx-wcext-price-api' );
					if ( api && api.reset ) {
						api.reset();
					}
				} );
				controller.removeFilter( 'price', extra );
				break;

			case 'rating':
				// Reset rating widget stars and internal state
				widgetsForGrid( '.trx-wcext-pf-rating', gridId ).each( function() {
					var $w = $( this );
					$w.data( 'trx-wcext-active-rating', 0 );
					$w.find( '.trx-wcext-pf-star' ).removeClass( 'trx-wcext-pf-star-active' );
					$w.find( '.trx-wcext-pf-rating-label' ).hide();
					$w.find( '.trx-wcext-pf-count' ).hide();
				} );
				controller.removeFilter( 'rating', extra );
				break;

			case 'stock_status':
				// Remove single stock status from the array
				widgetsForGrid( '.trx-wcext-pf-stock', gridId ).find( '.trx-wcext-pf-item[data-value="' + value + '"]' ).removeClass( 'trx-wcext-pf-active' );
				if ( filters.stock_status ) {
					var newStatuses = [];
					for ( var k = 0; k < filters.stock_status.length; k++ ) {
						if ( filters.stock_status[ k ] !== value ) {
							newStatuses.push( filters.stock_status[ k ] );
						}
					}
					if ( newStatuses.length > 0 ) {
						controller.setFilter( 'stock_status', newStatuses, extra );
					} else {
						controller.removeFilter( 'stock_status', extra );
					}
				}
				break;

			case 'search':
				// Clear search input
				var $search = widgetsForGrid( '.trx-wcext-pf-search', gridId );
				$search.find( '.trx-wcext-pf-search-input' ).val( '' );
				$search.find( '.trx-wcext-pf-search-clear' ).hide();
				controller.removeFilter( 'search', extra );
				break;
		}
	}


	/**
	 * Clear all filters of one Product Grid and reset the UI of its filter widgets.
	 *
	 * The current page category (from the archive context) is preserved
	 * because it is intrinsic to the page and cannot be cleared.
	 *
	 * @param {jQuery} $el  The clicked "Clear All" button (identifies the target grid).
	 */
	function clearAllFilters( $el ) {
		var controller = trxWcextFilterWidgetController( $el );

		if ( ! controller ) {
			return;
		}

		var gridId = trxWcextFilterWidgetGridId( $el );

		// Reset category — only where it is a real filter (a locked archive); on a shop or
		// category page the current category is the page context and stays untouched, which is
		// also what controller.resetFilters() does with it.
		if ( controller.isLockedArchive && controller.isLockedArchive() ) {
			var $categoryWidgets = widgetsForGrid( '.trx-wcext-pf-category', gridId );
			$categoryWidgets.find( '.trx-wcext-pf-item' ).removeClass( 'trx-wcext-pf-active' );
			$categoryWidgets.find( '.trx-wcext-pf-item[data-value=""]' ).addClass( 'trx-wcext-pf-active' );
			$categoryWidgets.find( '.trx-wcext-pf-category-select' ).val( '' );
		}
		// Reset tags
		widgetsForGrid( '.trx-wcext-pf-tag', gridId ).find( '.trx-wcext-pf-item, .trx-wcext-pf-cloud-item' ).removeClass( 'trx-wcext-pf-active' );
		// Reset brands
		widgetsForGrid( '.trx-wcext-pf-brand', gridId ).find( '.trx-wcext-pf-item, .trx-wcext-pf-inline-item' ).removeClass( 'trx-wcext-pf-active' );
		// Reset attributes
		widgetsForGrid( '.trx-wcext-pf-attribute', gridId ).find( '.trx-wcext-pf-item, .trx-wcext-pf-inline-item' ).removeClass( 'trx-wcext-pf-active' );
		// Reset rating widget stars and internal state
		widgetsForGrid( '.trx-wcext-pf-rating', gridId ).each( function() {
			var $w = $( this );
			$w.data( 'trx-wcext-active-rating', 0 );
			$w.find( '.trx-wcext-pf-star' ).removeClass( 'trx-wcext-pf-star-active' );
			$w.find( '.trx-wcext-pf-rating-label' ).hide();
			$w.find( '.trx-wcext-pf-count' ).hide();
		} );
		// Reset price slider via its API
		widgetsForGrid( '.trx-wcext-pf-price', gridId ).each( function() {
			var api = $( this ).data( 'trx-wcext-price-api' );
			if ( api && api.reset ) {
				api.reset();
			}
		} );
		// Reset search
		var $search = widgetsForGrid( '.trx-wcext-pf-search', gridId );
		$search.find( '.trx-wcext-pf-search-input' ).val( '' );
		$search.find( '.trx-wcext-pf-search-clear' ).hide();
		// Reset stock status
		widgetsForGrid( '.trx-wcext-pf-stock', gridId ).find( '.trx-wcext-pf-item' ).removeClass( 'trx-wcext-pf-active' );

		controller.resetFilters( trxWcextFilterWidgetExtra( $el ) );
	}


	// Handle chip remove click
	$( document ).on( 'click', '.trx-wcext-pf-af-chip', function( e ) {
		e.preventDefault();

		var $chip = $( this ),
			type  = $chip.data( 'filter-type' ),
			value = String( $chip.data( 'filter-value' ) ),
			attr  = $chip.data( 'filter-attribute' ) || '';

		var extra = attr ? { attribute: attr } : null;
		removeSingleFilter( type, value, extra, $chip );
	} );


	// Handle "Clear All" click
	$( document ).on( 'click', '.trx-wcext-pf-af-clear-all', function( e ) {
		e.preventDefault();
		clearAllFilters( $( this ) );
	} );


	// Re-render chips after AJAX completes
	$( document ).on( 'trx_wcext_action/product_filters_updated', function() {
		renderActiveFilters();
	} );


	// Render chips after URL state is restored
	$( document ).on( 'trx_wcext_action/product_filters_restored', function() {
		// Small delay to let filter widgets update their UI first
		setTimeout( function() {
			renderActiveFilters();
		}, 50 );
	} );


	// Initial render when the controller is ready
	$( document ).on( 'trx_wcext_action/product_filters_ready', function() {
		renderActiveFilters();
	} );

})( jQuery );
