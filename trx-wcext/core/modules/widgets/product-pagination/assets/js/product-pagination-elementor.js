/**
 * Product Pagination — Filter Widget JS
 *
 * Moves pagination content from the Product Grid into this external widget.
 * Supports all pagination types configured in the Product Grid:
 * - "numbers" / "numbers_arrow" — Classic numbered pagination
 * - "load_more"                 — A button that loads the next batch of products
 * - "infinite_scroll"           — Automatically loads the next batch when scrolling near the end
 *
 * @since 1.1.0
 */

/* global jQuery, TrxWcextProductFilters, trxWcextFilterWidgetGrid, trxWcextFilterWidgetController */

(function( $ ) {

	"use strict";

	var infiniteObservers = [];


	/**
	 * Find the Product Grid element for a given pagination widget.
	 *
	 * @param {jQuery} $widget  The pagination widget element.
	 * @return {jQuery|null}
	 */
	function findGrid( $widget ) {
		return trxWcextFilterWidgetGrid( $widget );
	}


	/**
	 * Get the filters controller driving the grid this pagination widget belongs to.
	 *
	 * @param {jQuery} $widget  The pagination widget element.
	 * @return {object|null}  Controller instance, or null when none is ready.
	 */
	function getWidgetController( $widget ) {
		return trxWcextFilterWidgetController( $widget );
	}


	/**
	 * Detect pagination type from the grid's pagination element.
	 *
	 * @param {jQuery} $pagination  The grid's .trx-wcext-product-grid-pagination element.
	 * @return {string}  'numbers', 'load_more', 'infinite_scroll'
	 */
	function detectPaginationType( $pagination ) {
		return $pagination.data( 'pagination-type' ) || 'numbers';
	}


	/**
	 * Move pagination content from the Product Grid into the external pagination widget.
	 */
	function movePagination() {
		$( '.trx-wcext-pf-pagination' ).each( function() {
			var $widget   = $( this ),
				$elWidget = $widget.closest( '.elementor-widget-trx-wcext-product-pagination' ),
				$nav      = $widget.find( '.trx-wcext-pf-pagination-nav' ),
				$grid     = findGrid( $widget );

			if ( $nav.length === 0 ) {
				return;
			}

			if ( ! $grid || $grid.length === 0 ) {
				$elWidget.hide();
				return;
			}

			// Find the built-in pagination inside the grid
			var $pagination = $grid.find( '.trx-wcext-product-grid-pagination' );

			if ( $pagination.length === 0 ) {
				$nav.html( '' );
				$elWidget.hide();
				return;
			}

			// Only move if the grid pagination has the external class
			if ( ! $pagination.hasClass( 'trx-wcext-product-grid-pagination-external' ) ) {
				return;
			}

			var paginationType = detectPaginationType( $pagination );

			// Add a grid-linking class so Product Grid style controls can target this wrapper.
			// Those selectors are built from the Elementor element ID, so it is always read
			// from the grid itself — the widget's field may hold a CSS ID instead.
			var gridElemId = $grid.closest( '.elementor-widget' ).data( 'id' ) || '';
			if ( gridElemId ) {
				$widget[0].className = $widget[0].className.replace( /\btrx-wcext-pf-grid-\S+/g, '' );
				$widget.addClass( 'trx-wcext-pf-grid-' + gridElemId );
			}

			if ( paginationType === 'load_more' || paginationType === 'infinite_scroll' ) {
				// Move load more / infinite scroll content
				var $loadMoreWrap = $pagination.find( '.trx-wcext-pf-load-more-wrap' );
				if ( $loadMoreWrap.length ) {
					$nav.html( '' ).append( $loadMoreWrap.clone() );
					$elWidget.show();

					// Check if there are more pages
					updateLoadMoreVisibility( $widget );
				} else {
					$nav.html( '' );
					$elWidget.hide();
				}
			} else {
				// Classic numbered pagination — move page numbers list
				var $list = $pagination.find( 'ul.page-numbers' );
				if ( $list.length ) {
					$nav.html( '' ).append( $list.clone() );
					$elWidget.show();
				} else {
					$nav.html( '' );
					$elWidget.hide();
				}
			}
		} );
	}


	/**
	 * Update visibility of load more / infinite scroll widget based on remaining pages.
	 *
	 * @param {jQuery} $widget  The pagination widget element.
	 */
	function updateLoadMoreVisibility( $widget ) {
		var $grid = findGrid( $widget );
		if ( ! $grid || ! $grid.length ) {
			return;
		}

		var controller = getWidgetController( $widget );
		var total   = parseInt( $grid.attr( 'data-total-products' ) ) || 0;
		var perPage = parseInt( $grid.attr( 'data-per-page' ) ) || 12;
		var maxPage = Math.ceil( total / perPage );
		var paged   = controller ? controller.paged : 1;

		var hasMore    = paged < maxPage;
		var $elWidget  = $widget.closest( '.elementor-widget-trx-wcext-product-pagination' );

		if ( hasMore ) {
			$elWidget.show();
		} else {
			$elWidget.hide();
		}
	}


	/**
	 * Apply loading state: show icon + loading text inside button, show standalone indicator.
	 * All elements are pre-rendered in PHP — JS only toggles visibility.
	 *
	 * @param {jQuery} $wrap       The .trx-wcext-pf-load-more-wrap element.
	 * @param {jQuery} $btn        The .trx-wcext-pf-load-more-btn element (may be empty).
	 * @param {jQuery} $indicator  The .trx-wcext-pf-loading-indicator element (may be empty).
	 */
	function setLoadingState( $wrap, $btn, $indicator ) {
		$wrap.addClass( 'trx-wcext-pf-load-more-loading' );

		if ( $btn.length ) {
			$btn.prop( 'disabled', true );
			$btn.find( '.trx-wcext-pf-btn-text' ).hide();
			$btn.find( '.trx-wcext-pf-loading-icon' ).show();
			$btn.find( '.trx-wcext-pf-loading-text' ).show();
		}

		if ( $indicator.length ) {
			$indicator.show();
		}
	}


	/**
	 * Clear loading state: restore button text, hide indicator.
	 *
	 * @param {jQuery} $wrap       The .trx-wcext-pf-load-more-wrap element.
	 * @param {jQuery} $btn        The .trx-wcext-pf-load-more-btn element (may be empty).
	 * @param {jQuery} $indicator  The .trx-wcext-pf-loading-indicator element (may be empty).
	 */
	function clearLoadingState( $wrap, $btn, $indicator ) {
		$wrap.removeClass( 'trx-wcext-pf-load-more-loading' );

		if ( $btn.length ) {
			$btn.prop( 'disabled', false );
			$btn.find( '.trx-wcext-pf-btn-text' ).show();
			$btn.find( '.trx-wcext-pf-loading-icon' ).hide();
			$btn.find( '.trx-wcext-pf-loading-text' ).hide();
		}

		if ( $indicator.length ) {
			$indicator.hide();
		}
	}


	/**
	 * Trigger loading the next page (used by both load_more button click and infinite scroll).
	 *
	 * @param {jQuery} $widget  The pagination widget element.
	 */
	function triggerLoadMore( $widget ) {
		var controller = getWidgetController( $widget );

		if ( ! controller || controller.loading ) {
			return;
		}

		var $wrap      = $widget.find( '.trx-wcext-pf-load-more-wrap' ),
			$btn       = $widget.find( '.trx-wcext-pf-load-more-btn' ),
			$indicator = $widget.find( '.trx-wcext-pf-loading-indicator' );

		setLoadingState( $wrap, $btn, $indicator );

		controller.loadMorePage( function( result ) {
			clearLoadingState( $wrap, $btn, $indicator );

			if ( result.hasMore ) {
				if ( $btn.length ) {
					$btn.prop( 'disabled', false ).show();
				}
			} else {
				$widget.closest( '.elementor-widget-trx-wcext-product-pagination' ).hide();
			}
		} );
	}


	// -----------------------------------------------------------------------
	// Click handlers
	// -----------------------------------------------------------------------

	/**
	 * Handle page number click inside the external pagination widget (numbers mode).
	 */
	$( document ).on( 'click', '.trx-wcext-pf-pagination .trx-wcext-pf-pagination-nav a.page-numbers', function( e ) {
		e.preventDefault();

		var controller = getWidgetController( $( this ).closest( '.trx-wcext-pf-pagination' ) );
		if ( ! controller ) {
			return;
		}

		controller.handlePaginationClick( $( this ) );
	} );


	/**
	 * Handle "Load More" button click in the external pagination widget.
	 */
	$( document ).on( 'click', '.trx-wcext-pf-pagination .trx-wcext-pf-load-more-btn', function( e ) {
		e.preventDefault();
		var $widget = $( this ).closest( '.trx-wcext-pf-pagination' );
		triggerLoadMore( $widget );
	} );




	// -----------------------------------------------------------------------
	// Infinite Scroll — IntersectionObserver
	// -----------------------------------------------------------------------

	/**
	 * Initialize IntersectionObserver for all infinite_scroll pagination elements.
	 */
	function initInfiniteScroll() {
		// Disconnect existing observers
		infiniteObservers.forEach( function( obs ) {
			obs.disconnect();
		} );
		infiniteObservers = [];

		// External pagination widgets
		$( '.trx-wcext-pf-pagination' ).each( function() {
			var $widget   = $( this ),
				$grid     = findGrid( $widget ),
				$sentinel = $widget.find( '.trx-wcext-pf-scroll-sentinel' );

			if ( ! $sentinel.length || ! $grid || ! $grid.length ) {
				return;
			}

			var $pagination = $grid.find( '.trx-wcext-product-grid-pagination' );
			if ( ! $pagination.length || detectPaginationType( $pagination ) !== 'infinite_scroll' ) {
				return;
			}

			var observer = new IntersectionObserver( function( entries ) {
				entries.forEach( function( entry ) {
					if ( entry.isIntersecting ) {
						triggerLoadMore( $widget );
					}
				} );
			}, {
				root: null,
				rootMargin: '200px',
				threshold: 0
			} );

			observer.observe( $sentinel[0] );
			infiniteObservers.push( observer );
		} );

	}


	// -----------------------------------------------------------------------
	// Initialization & Events
	// -----------------------------------------------------------------------

	/**
	 * Full initialization: move pagination and set up infinite scroll observers.
	 */
	function initAll() {
		movePagination();
		initInfiniteScroll();
	}


	/**
	 * Update external pagination widget when AJAX response arrives.
	 */
	$( document ).on( 'trx_wcext_action/product_filters_updated', function( e, data ) {
		if ( ! data || data.pagination === undefined ) {
			return;
		}

		// Wait a tick for the grid to update its DOM, then move pagination
		setTimeout( function() {
			initAll();
		}, 50 );
	} );


	/**
	 * On controller ready, move initial pagination.
	 */
	$( document ).on( 'trx_wcext_action/product_filters_ready', function() {
		initAll();
	} );


	/**
	 * On restored state from URL, reinitialize.
	 */
	$( document ).on( 'trx_wcext_action/product_filters_restored', function() {
		setTimeout( function() {
			initAll();
		}, 150 );
	} );


	/**
	 * On initial load, move pagination if controller is already initialized.
	 */
	$( document ).ready( function() {
		setTimeout( function() {
			initAll();
		}, 200 );
	} );

})( jQuery );
