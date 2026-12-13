/**
 * Product Filter: Category — Filter Widget JS
 *
 * Handles dropdown changes and list item clicks for the category filter,
 * delegates to the shared TrxWcextProductFilters controller.
 *
 * @since 1.3.0
 */

/* global jQuery, TrxWcextProductFilters, trxWcextFilterWidgetController, trxWcextFilterWidgetGridId */

(function( $ ) {

	"use strict";

	var isEditMode = false;

	/**
	 * Collect the category filter widgets that work with a given Product Grid.
	 *
	 * @param {string|undefined} gridId  Elementor element ID of the Product Grid.
	 *                                   Undefined means "every category widget on the page".
	 * @return {jQuery}
	 */
	function categoryWidgets( gridId ) {
		var $all = $( '.trx-wcext-pf-category' );

		if ( gridId === undefined || gridId === null ) {
			return $all;
		}

		gridId = String( gridId );

		return $all.filter( function() {
			return trxWcextFilterWidgetGridId( $( this ) ) === gridId;
		} );
	}


	/**
	 * Get the Product Grid ID a category widget is bound to (empty binding resolves
	 * to the main grid on the page).
	 *
	 * @param {jQuery} $el  Any element inside the category filter widget.
	 * @return {string}
	 */
	function getWidgetGridId( $el ) {
		return trxWcextFilterWidgetGridId( $el.closest( '.trx-wcext-pf-category' ) );
	}


	/**
	 * Get the filters controller driving the grid this widget is bound to.
	 *
	 * @param {jQuery} $el  Any element inside the category filter widget.
	 * @return {object|null}  Controller instance, or null when none is ready.
	 */
	function getWidgetController( $el ) {
		return trxWcextFilterWidgetController( $el );
	}


	/**
	 * Sync active category state across the category filter widgets of one Product Grid.
	 *
	 * @param {string}           value   The selected category slug (empty string for "All").
	 * @param {string|undefined} gridId  Only sync widgets bound to this grid (all of them when omitted).
	 */
	function syncAllCategoryWidgets( value, gridId ) {
		var $widgets = categoryWidgets( gridId );

		// Update list/simple/grid items (skip custom link items — they manage their own active state)
		$widgets.find( '.trx-wcext-pf-item:not(.trx-wcext-pf-item-custom-link)' ).removeClass( 'trx-wcext-pf-active' );
		if ( value ) {
			$widgets.each( function() {
				var $widget    = $( this ),
					activeSlug = value,
					map        = $widget.data( 'trx-wcext-descendant-map' );

				// If this widget has a descendant map and the value is a child category,
				// resolve it to the displayed parent slug
				if ( map ) {
					if ( typeof map === 'string' ) {
						try { map = JSON.parse( map ); } catch( e ) { map = null; }
					}
					if ( map && map[ value ] ) {
						activeSlug = map[ value ];
					}
				}

				$widget.find( '.trx-wcext-pf-item[data-value="' + activeSlug + '"]:not(.trx-wcext-pf-item-custom-link)' ).addClass( 'trx-wcext-pf-active' );
			} );
		} else {
			$widgets.find( '.trx-wcext-pf-item[data-value=""]:not(.trx-wcext-pf-item-custom-link)' ).addClass( 'trx-wcext-pf-active' );
		}

		// Update dropdowns
		$widgets.find( '.trx-wcext-pf-category-select' ).val( value );
	}


	/**
	 * Check if the selected category belongs to a different template page
	 * and redirect instead of AJAX filtering if so.
	 *
	 * @param {number|string} templateId  The template page ID of the selected category.
	 * @param {string}        termLink    The URL of the category page.
	 * @return {boolean}  True if redirect was triggered, false otherwise.
	 */
	function maybeRedirectToTemplate( templateId, termLink ) {
		if ( ! window.TrxWcextProductFilters || ! TrxWcextProductFilters.initialized ) {
			return false;
		}

		// On a locked archive (a brand page) the category is a filter applied *inside* that
		// archive, so the visitor stays put: leaving for the category's own template would
		// silently drop the brand they are browsing. An explicit "Category Links" behaviour
		// or a custom link still navigates — those are asked for, not inferred.
		if ( TrxWcextProductFilters.isLockedArchive && TrxWcextProductFilters.isLockedArchive() ) {
			return false;
		}

		var currentPageId = TrxWcextProductFilters.gridPageID;

		if ( templateId && currentPageId && String( templateId ) !== String( currentPageId ) && termLink ) {
			window.location.href = termLink;
			return true;
		}

		return false;
	}


	/**
	 * Get the configured click behaviour for the widget containing the given element.
	 *
	 * @param {jQuery} $el  Any element inside the category filter widget.
	 * @return {string}  'links' for direct navigation, 'filter-only' for in-place AJAX filtering
	 *                   (no template check, no URL change), otherwise 'filter'.
	 */
	function getWidgetBehaviour( $el ) {
		var behaviour = $el.closest( '.trx-wcext-pf-category' ).data( 'trx-wcext-behaviour' );

		return behaviour === 'links' || behaviour === 'filter-only' ? behaviour : 'filter';
	}


	/**
	 * Build the extra params for the shared filters controller.
	 *
	 * @param {string} behaviour  The widget click behaviour.
	 * @return {object|undefined}  { skipUrl: true } for 'filter-only', undefined otherwise.
	 */
	function getFilterExtra( behaviour ) {
		return behaviour === 'filter-only' ? { skipUrl: true } : undefined;
	}


	// Handle dropdown change
	$( document ).on( 'change', '.trx-wcext-pf-category-select', function() {

		// Disable change category in the editor
		if ( isEditMode ) {
			return;
		}

		var $select  = $( this ),
			value    = $select.val(),
			$option  = $select.find( 'option:selected' ),
			customLink = $option.data( 'custom-link' ),
			templateId = $option.data( 'template-id' ),
			termLink   = $option.data( 'term-link' );

		// Custom link — navigate directly
		if ( customLink ) {
			window.location.href = customLink;
			return;
		}

		var behaviour = getWidgetBehaviour( $select );

		// "Category Links" behaviour — navigate directly to the category page
		if ( behaviour === 'links' && termLink ) {
			window.location.href = termLink;
			return;
		}

		// Redirect to another page if the template differs
		// ("Product Grid Filter" always filters in place, so it skips the template check)
		if ( behaviour !== 'filter-only' && maybeRedirectToTemplate( templateId, termLink ) ) {
			return;
		}

		// Sync active state across the category widgets of the same grid
		syncAllCategoryWidgets( value, getWidgetGridId( $select ) );

		var controller = getWidgetController( $select );
		if ( controller ) {
			var extra = getFilterExtra( behaviour );
			if ( value ) {
				controller.setFilter( 'category', value, extra );
			} else {
				controller.removeFilter( 'category', extra );
			}
		}
	} );


	// Handle custom link click — navigate directly to the URL
	$( document ).on( 'click', '.trx-wcext-pf-category .trx-wcext-pf-item-custom-link', function( e ) {
		e.preventDefault();
		e.stopPropagation();

		if ( isEditMode ) {
			return;
		}

		var url = $( this ).data( 'custom-link' );
		if ( url ) {
			window.location.href = url;
		}
	} );


	// Handle list item click
	$( document ).on( 'click', '.trx-wcext-pf-category .trx-wcext-pf-item:not(.trx-wcext-pf-item-custom-link)', function( e ) {
		e.preventDefault();

		// Disable change category in the editor
		if ( isEditMode ) {
			return;
		}

		var $item      = $( this ),
			value      = $item.data( 'value' ),
			templateId = $item.data( 'template-id' ),
			termLink   = $item.data( 'term-link' );

		var behaviour = getWidgetBehaviour( $item );

		// "Category Links" behaviour — navigate directly to the category page
		if ( behaviour === 'links' && termLink ) {
			window.location.href = termLink;
			return;
		}

		// Redirect to another page if the template differs
		// ("Product Grid Filter" always filters in place, so it skips the template check)
		if ( behaviour !== 'filter-only' && maybeRedirectToTemplate( templateId, termLink ) ) {
			return;
		}

		// Sync active state across the category widgets of the same grid
		syncAllCategoryWidgets( value, getWidgetGridId( $item ) );

		var controller = getWidgetController( $item );
		if ( controller ) {
			var extra = getFilterExtra( behaviour );
			if ( value ) {
				controller.setFilter( 'category', value, extra );
			} else {
				controller.removeFilter( 'category', extra );
			}
		}
	} );


	// Handle keyboard activation (Enter / Space) — items are focusable (role="button" tabindex="0").
	// Re-trigger a click on the focused item so the existing click handlers (custom link / list item) run unchanged.
	$( document ).on( 'keydown', '.trx-wcext-pf-category .trx-wcext-pf-item', function( e ) {
		if ( e.which === 13 || e.which === 32 ) {
			e.preventDefault();
			$( this ).trigger( 'click' );
		}
	} );


	// Update counts when they arrive from AJAX
	// Skip custom link items — their counts are calculated server-side and don't change with AJAX filters
	$( document ).on( 'trx_wcext_action/product_filter_counts_updated', function( e, counts, controller ) {
		if ( ! counts || ! counts.categories ) {
			return;
		}

		var totalCount = 0;

		// Counts describe one Product Grid — leave the widgets of the other grids alone
		var $widgets = categoryWidgets( controller ? controller.gridElemID : undefined );

		$widgets.find( '.trx-wcext-pf-item:not(.trx-wcext-pf-item-custom-link)' ).each( function() {
			var $item  = $( this ),
				slug   = $item.data( 'value' ),
				$count = $item.find( '.trx-wcext-pf-count' );

			// Skip "All Categories" item (data-value=""), update it after the loop
			if ( slug === '' || slug === undefined ) {
				return;
			}

			var $widget  = $item.closest( '.trx-wcext-pf-widget' );
			var newCount = counts.categories[ slug ] !== undefined ? counts.categories[ slug ] : 0;

			if ( $count.length > 0 ) {
				trxWcextSetCountBadge( $count, newCount, $widget.attr( 'data-trx-wcext-count-mask' ) || '%d' );
			totalCount += newCount;
			}

			// "Hide Empty Categories": hide items whose count dropped to zero, reveal them when it grows back
			if ( $widget.attr( 'data-trx-wcext-hide-empty' ) === '1' ) {
				$item.toggleClass( 'trx-wcext-hidden-important', newCount === 0 );
			}
		} );

		// After the per-item pass, hide hierarchy wrappers that no longer contain
		// visible items (and reveal them again when their items are back)
		$widgets.filter( '[data-trx-wcext-hide-empty="1"]' ).find( '.trx-wcext-pf-children, .trx-wcext-pf-parent' ).each( function() {
			var $block = $( this );
			$block.toggleClass( 'trx-wcext-hidden-important', $block.find( '.trx-wcext-pf-item:not(.trx-wcext-hidden-important)' ).length === 0 );
		} );

		// Update "All Categories" counter using total_count from server
		var allCount = counts.total_count !== undefined ? counts.total_count : 0;
		$widgets.find( '.trx-wcext-pf-item[data-value=""]:not(.trx-wcext-pf-item-custom-link)' ).each( function() {
			var $allCount = $( this ).find( '.trx-wcext-pf-count' );
			if ( $allCount.length ) {
				var mask = $( this ).closest( '.trx-wcext-pf-widget' ).attr( 'data-trx-wcext-count-mask' ) || '%d';
				trxWcextSetCountBadge( $allCount, allCount, mask );
			}
		} );

		// Update dropdown option labels if present (skip custom link options)
		$widgets.find( '.trx-wcext-pf-category-select option:not([data-custom-link])' ).each( function() {
			var $option = $( this ),
				slug    = $option.val();

			if ( ! slug ) {
				return;
			}

			var newCount = counts.categories[ slug ] !== undefined ? counts.categories[ slug ] : 0;
			var text     = $option.attr( 'data-label' ) || $option.text();

			// Only update if the widget shows counts
			var $widget = $option.closest( '.trx-wcext-pf-widget' );
			if ( $widget.attr( 'data-trx-wcext-show-count' ) === '1' ) {
				var mask = $widget.attr( 'data-trx-wcext-count-mask' ) || '%d';
				var newText = text + ' ' + mask.replace( '%d', newCount );
				// Write via nodeValue (characterData mutation) — see trxWcextSetCountBadge.
				var node = $option[0];
				if ( node.textContent !== newText ) {
					if ( node.childNodes.length === 1 && node.firstChild.nodeType === 3 ) {
						node.firstChild.nodeValue = newText;
					} else {
						node.textContent = newText;
					}
				}
			}
		} );
	} );


	// Initialize the current category from the page context (category archive pages)
	$( document ).on( 'trx_wcext_action/product_filters_ready', function( e, controller ) {
		var $widget = categoryWidgets( controller.gridElemID ).filter( '[data-trx-wcext-current-category]' ).first();
		if ( $widget.length === 0 ) {
			return;
		}

		var currentCategory = $widget.data( 'trx-wcext-current-category' );
		if ( currentCategory && controller.initialized ) {
			// Set the filter state without triggering AJAX (the page already shows the right products)
			controller.filters.category = currentCategory;
		}
	} );


	// Keep the active state in step with the grid, and apply the refreshed widget HTML when the
	// response carries it.
	$( document ).on( 'trx_wcext_action/product_filters_updated', function( e, data, controller ) {
		if ( ! data ) {
			return;
		}

		// Only the widgets whose item set depends on the selection (source "child" + parent
		// "current") are re-rendered server-side; every other one lists a fixed set and just needs
		// its active class moved. A category picked inside a widget syncs itself right away, but a
		// category picked elsewhere — a category tile inside the grid, for instance — has to be
		// reflected here. Runs before the HTML swap below so the server-rendered active state of a
		// re-rendered widget stays the last word on that widget.
		if ( controller && controller.filters ) {
			syncAllCategoryWidgets( controller.filters.category || '', String( controller.gridElemID ) );
		}

		if ( ! data.category_widgets ) {
			return;
		}

		// The server re-renders every category widget of the page — apply only the ones
		// driven by the grid this response belongs to
		var gridId = controller ? String( controller.gridElemID ) : null;

		for ( var widgetId in data.category_widgets ) {
			if ( ! data.category_widgets.hasOwnProperty( widgetId ) ) {
				continue;
			}

			var $widgetEl = $( '.elementor-element-' + widgetId + ' .trx-wcext-pf-category' );
			if ( $widgetEl.length === 0 ) {
				continue;
			}

			if ( null !== gridId && trxWcextFilterWidgetGridId( $widgetEl ) !== gridId ) {
				continue;
			}

			// Replace the items container (list/simple/grid) or the select (dropdown)
			var $oldContent = $widgetEl.find( '.trx-wcext-pf-items, .trx-wcext-pf-category-select' );
			if ( $oldContent.length ) {
				$oldContent.replaceWith( data.category_widgets[ widgetId ] );
				$widgetEl.closest( '.elementor-widget' ).toggleClass( 'trx-wcext-hidden', $widgetEl.find( '.trx-wcext-pf-item' ).length === 0 );
			}
		}
	} );


	// Restore UI state from URL (skip custom link items — their active state is set server-side).
	// Only the main grid state lives in the URL, so only its widgets are restored.
	$( document ).on( 'trx_wcext_action/product_filters_restored', function( e, filters ) {
		var category = filters.category || '',
			gridId   = window.TrxWcextProductFilters ? TrxWcextProductFilters.gridElemID : undefined;

		// Use syncAllCategoryWidgets to handle ancestor mapping for parent-source widgets
		// (it updates both the items and the dropdowns)
		syncAllCategoryWidgets( category, gridId );
	} );

	// =========================================
	// Carousel (Swiper) initialization
	// =========================================

	/**
	 * Initialize Swiper carousel for a category filter widget container.
	 *
	 * @param {jQuery} $container  The .trx-wcext-swiper-container-wrap element.
	 */
	function initCategoryCarousel( $container ) {
		if ( $container.hasClass( 'trx-wcext-slider-inited' ) ) {
			return;
		}

		var sliderOptions = $container.data( 'slider-settings' );
		if ( ! sliderOptions ) {
			return;
		}

		var $carousel = $container.find( '.trx-wcext-pfc-carousel' ).eq( 0 );
		if ( $carousel.length === 0 ) {
			return;
		}

		// The Elementor frontend engine may not have populated its utils yet
		// (e.g. on a minimal page where 'load' fires before Elementor init).
		// In that case defer until the async Swiper loader is available.
		if ( typeof elementorFrontend === 'undefined' || ! elementorFrontend.utils || ! elementorFrontend.utils.swiper ) {
			$( window ).one( 'elementor/frontend/init', function() {
				initCategoryCarousel( $container );
			} );
			return;
		}

		// Use Elementor's async Swiper loader (bundled with Elementor)
		var asyncSwiper = elementorFrontend.utils.swiper;

		new asyncSwiper( $carousel, sliderOptions ).then( function( swiperInstance ) {
			$container.addClass( 'trx-wcext-slider-inited' );

			// Compatibility classes
			if ( $container.hasClass( 'swiper' ) && ! $container.hasClass( 'swiper-initialized' ) ) {
				$container.addClass( 'swiper-initialized' );
			}
			if ( $carousel.hasClass( 'swiper-container' ) && ! $carousel.hasClass( 'swiper-container-initialized' ) ) {
				$carousel.addClass( 'swiper-container-initialized' );
			}

			// Pause on hover
			if ( sliderOptions.autoplay && sliderOptions.autoplay.pauseOnHover ) {
				$carousel.on( 'mouseover', function() {
					swiperInstance.autoplay.stop();
				} );
				$carousel.on( 'mouseout', function() {
					swiperInstance.autoplay.start();
				} );
			}

			// Update on tabs/accordion/popup switch
			var triggers = [
				'trx-wcext-action-tabs-switched',
				'trx-wcext-action-toggle-switched',
				'trx-wcext-action-accordion-switched',
				'trx-wcext-action-popup-opened',
			];

			triggers.forEach( function( trigger ) {
				$( document ).on( trigger, function( e, wrap ) {
					if ( wrap.find( '.trx-wcext-swiper-slider' ).length > 0 ) {
						setTimeout( function() {
							swiperInstance.update();
						}, 100 );
					}
				} );
			} );
		} );
	}

	/**
	 * Initialize all category carousels on the page.
	 */
	function initAllCategoryCarousels() {
		$( '.trx-wcext-pf-category .trx-wcext-swiper-container-wrap' ).each( function() {
			initCategoryCarousel( $( this ) );
		} );
	}

	// Initialize carousels on page load
	// $( window ).on( 'load', function() {
	//	initAllCategoryCarousels();
	// } );

	// Re-initialize after AJAX content replacement
	$( document ).on( 'trx_wcext_action/product_filters_updated', function() {
		setTimeout( function() {
			initAllCategoryCarousels();
		}, 100 );
	} );

	$( window ).on( 'elementor/frontend/init', function () {
		if ( elementorFrontend.isEditMode() ) {
			isEditMode = true;
		}

		// Initialize carousels for Elementor frontend (including editor preview)
		elementorFrontend.hooks.addAction( 'frontend/element_ready/trx-wcext-product-filter-category.default', function( $scope ) {
			var $container = $scope.find( '.trx-wcext-swiper-container-wrap' );
			if ( $container.length ) {
				initCategoryCarousel( $container );
			}
		} );
	} );

})( jQuery );
