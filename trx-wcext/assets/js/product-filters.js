/**
 * Product Filters Controller
 *
 * Central coordinator for all product filter widgets on the page.
 * Discovers filter widgets via [data-trx-wcext-filter], collects their state,
 * sends a single AJAX request to update the Product Grid, and broadcasts
 * updated counts back to filter widgets.
 *
 * @since 1.1.0
 */

/* global jQuery, TRX_WCEXT_STORAGE */

(function( $ ) {

	"use strict";

	// IntersectionObserver instances for built-in grid infinite scroll
	var gridInfiniteObservers = [];



	/**
	 * Drop the <link> tags of an AJAX payload for the stylesheets already present on the page:
	 * reloading such a file moves it to the end of the cascade and breaks the page rules that
	 * override it with selectors of the same specificity. Implemented in trx-wcext-utils.js.
	 *
	 * @param {string} html  Markup returned by the server.
	 *
	 * @return {string}  The same markup without the already-loaded stylesheet links.
	 */
	function removeDuplicatedLinks( html ) {
		return typeof window.trx_wcext_remove_duplicated_links == 'function'
				? window.trx_wcext_remove_duplicated_links( html )
				: html;
	}

	/**
	 * Apply loading state: show icon + loading text inside button, show standalone indicator.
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
	 * Trigger loading from the built-in (non-external) pagination inside the grid.
	 *
	 * @param {jQuery} $pagination  The grid's .trx-wcext-product-grid-pagination element.
	 */
	function triggerGridLoadMore( $pagination ) {
		if ( ! window.TrxWcextProductFilters || ! TrxWcextProductFilters.initialized ) {
			return;
		}

		// Load more products into the grid this pagination belongs to
		var controller = TrxWcextProductFilters.getControllerForGrid(
			$pagination.closest( '.trx-wcext-product-grid' ).closest( '.elementor-widget' ).data( 'id' ) || ''
		);

		if ( controller.loading ) {
			return;
		}

		var $wrap      = $pagination.find( '.trx-wcext-pf-load-more-wrap' ),
			$btn       = $pagination.find( '.trx-wcext-pf-load-more-btn' ),
			$indicator = $pagination.find( '.trx-wcext-pf-loading-indicator' );

		setLoadingState( $wrap, $btn, $indicator );

		controller.loadMorePage( function( result ) {
			clearLoadingState( $wrap, $btn, $indicator );

			if ( result.hasMore ) {
				if ( $btn.length ) {
					$btn.prop( 'disabled', false ).show();
				}
				$pagination.show();
			} else {
				$pagination.hide();
			}
		} );
	}


	/**
	 * Initialize IntersectionObserver for built-in (non-external) infinite scroll pagination.
	 */
	function initGridInfiniteScroll() {
		// Disconnect existing grid observers
		gridInfiniteObservers.forEach( function( obs ) {
			obs.disconnect();
		} );
		gridInfiniteObservers = [];

		$( '.trx-wcext-product-grid-pagination-type-infinite_scroll' ).each( function() {
			var $pagination = $( this ),
				$sentinel   = $pagination.find( '.trx-wcext-pf-scroll-sentinel' );

			if ( ! $sentinel.length || $pagination.hasClass( 'trx-wcext-product-grid-pagination-external' ) ) {
				return;
			}

			var observer = new IntersectionObserver( function( entries ) {
				entries.forEach( function( entry ) {
					if ( entry.isIntersecting ) {
						triggerGridLoadMore( $pagination );
					}
				} );
			}, {
				root: null,
				rootMargin: '200px',
				threshold: 0
			} );

			observer.observe( $sentinel[0] );
			gridInfiniteObservers.push( observer );
		} );
	}


	/**
	 * Handle "Load More" button click in the built-in grid pagination (non-external).
	 */
	$( document ).on( 'click', '.trx-wcext-product-grid-pagination .trx-wcext-pf-load-more-btn', function( e ) {
		e.preventDefault();
		var $pagination = $( this ).closest( '.trx-wcext-product-grid-pagination' );

		// Skip if this pagination is external (handled by the Product Pagination widget)
		if ( $pagination.hasClass( 'trx-wcext-product-grid-pagination-external' ) ) {
			return;
		}

		triggerGridLoadMore( $pagination );
	} );


	/**
	 * Drill into a category tile without leaving the page.
	 *
	 * The tiles come from the WooCommerce "Shop page display" / "Category display" settings and
	 * link straight to the category archive. Inside a Product Grid that step is the category
	 * filter, so the click is turned into one: the grid, the filter widgets bound to it and the
	 * address bar all stay in sync. Without a controller the link keeps working as WooCommerce
	 * built it.
	 */
	$( document ).on( 'click', '.trx-wcext-product-grid li.product-category[data-pf-category] a', function( e ) {
		if ( ! window.TrxWcextProductFilters || ! TrxWcextProductFilters.initialized ) {
			return;
		}

		var $tile = $( this ).closest( '[data-pf-category]' ),
			slug  = $tile.attr( 'data-pf-category' );

		if ( ! slug ) {
			return;
		}

		e.preventDefault();

		var controller = TrxWcextProductFilters.getControllerForGrid(
			$tile.closest( '.trx-wcext-product-grid' ).closest( '.elementor-widget' ).data( 'id' ) || ''
		);

		if ( controller.loading ) {
			return;
		}

		controller.setFilter( 'category', slug );
	} );


	/**
	 * Reinitialize built-in grid infinite scroll after AJAX updates.
	 */
	$( document ).on( 'trx_wcext_action/product_filters_updated', function( e, data ) {
		if ( ! data || data.pagination === undefined ) {
			return;
		}
		setTimeout( function() {
			initGridInfiniteScroll();
		}, 50 );
	} );

	$( document ).on( 'trx_wcext_action/product_filters_ready', function() {
		initGridInfiniteScroll();
	} );

	$( document ).on( 'trx_wcext_action/product_filters_restored', function() {
		setTimeout( function() {
			initGridInfiniteScroll();
		}, 150 );
	} );

	$( document ).ready( function() {
		setTimeout( function() {
			initGridInfiniteScroll();
		}, 200 );
	} );


	/**
	 * Update a count badge without triggering childList DOM mutations.
	 *
	 * jQuery .text() replaces the text node (a childList mutation). Elementor's
	 * anchor-scroll-margin module observes document.body (childList, subtree) and
	 * re-scans sticky/anchor positions for EVERY mutation record — with thousands
	 * of badges updated after an AJAX filter this froze the page for tens of
	 * seconds. Writing nodeValue is a characterData mutation, which that observer
	 * does not listen to; data-count is not in its attributeFilter either.
	 * Unchanged badges are skipped entirely.
	 *
	 * @param {jQuery} $count  The .trx-wcext-pf-count element.
	 * @param {number} count   New count value.
	 * @param {string} mask    Display mask containing '%d' (defaults to '%d').
	 */
	window.trxWcextSetCountBadge = function( $count, count, mask ) {
		var node = $count[0];
		if ( ! node ) {
			return;
		}
		var text = ( mask || '%d' ).replace( '%d', count );
		if ( node.getAttribute( 'data-count' ) === String( count ) && node.textContent === text ) {
			return;
		}
		node.setAttribute( 'data-count', count );
		if ( node.childNodes.length === 1 && node.firstChild.nodeType === 3 ) {
			node.firstChild.nodeValue = text;
		} else {
			node.textContent = text;
		}
	};


	// Cache for resolveGridElemId(), dropped whenever the controller re-initializes
	var gridElemIdCache = {};


	/**
	 * Find the Product Grid a "Product Grid ID" value points at.
	 *
	 * The value is normally the CSS ID given to the grid in Elementor (Advanced > CSS ID) —
	 * that is the only ID a page editor has at hand — so it is looked up first, with or
	 * without the leading "#". Elementor's own element ID (rendered as data-id) is accepted
	 * as well. Either ID may sit on a container wrapping the grid instead of the grid widget
	 * itself, in which case the first grid inside it wins; candidates holding no grid at all
	 * are skipped, so an unrelated element with a matching data-id cannot shadow the CSS ID.
	 *
	 * @param {string} gridId  Raw field value.
	 * @return {jQuery}  The .trx-wcext-product-grid element (empty when nothing matches).
	 */
	function findGridById( gridId ) {
		gridId = gridId ? String( gridId ).replace( /^#/, '' ) : '';

		if ( ! gridId ) {
			return $();
		}

		// A CSS ID can be any valid HTML id — look it up without building a selector
		var candidates = [ document.getElementById( gridId ) ];

		$( '[data-id="' + gridId + '"]' ).each( function() {
			candidates.push( this );
		} );

		for ( var i = 0; i < candidates.length; i++ ) {
			var $el = $( candidates[ i ] );

			if ( ! $el.length ) {
				continue;
			}

			var $grid = $el.hasClass( 'trx-wcext-product-grid' )
				? $el
				: $el.find( '.trx-wcext-product-grid' ).first();

			if ( $grid.length ) {
				return $grid;
			}
		}

		return $();
	}


	/**
	 * Resolve a "Product Grid ID" value to the Elementor element ID of that grid's widget.
	 *
	 * Controllers, widget grouping and the grid-linking CSS classes are all keyed by this
	 * ID, so the same grid maps to the same controller no matter which of the accepted ID
	 * forms a widget was configured with. Returns '' when no such grid is on the page.
	 *
	 * @param {string} gridId  Raw field value.
	 * @return {string}
	 */
	function resolveGridElemId( gridId ) {
		gridId = gridId ? String( gridId ) : '';

		if ( ! gridId ) {
			return '';
		}

		if ( gridElemIdCache[ gridId ] === undefined ) {
			var $grid = findGridById( gridId );
			gridElemIdCache[ gridId ] = $grid.length
				? String( $grid.closest( '.elementor-widget' ).data( 'id' ) || '' )
				: '';
		}

		return gridElemIdCache[ gridId ];
	}


	/**
	 * Resolve the Product Grid a filter widget works with.
	 *
	 * Widgets can be bound to a specific grid with data-trx-wcext-grid-id; an unbound
	 * widget works with the main (first) grid on the page. Both forms resolve to the
	 * same element ID, so widgets can be grouped by the grid they drive.
	 *
	 * @param {jQuery} $widget  The filter widget element (carrying data-trx-wcext-filter).
	 * @return {string}  Elementor element ID of the target Product Grid.
	 */
	window.trxWcextFilterWidgetGridId = function( $widget ) {
		var elemId = resolveGridElemId( $widget.attr( 'data-trx-wcext-grid-id' ) || '' );

		// No binding — or one pointing at a grid that is not on the page — means the main grid
		if ( ! elemId && window.TrxWcextProductFilters ) {
			elemId = String( TrxWcextProductFilters.gridElemID || '' );
		}

		return elemId;
	};


	/**
	 * Read the raw grid binding of the filter widget an element belongs to.
	 *
	 * Unlike trxWcextFilterWidgetGridId() this does NOT fall back to the main grid:
	 * an empty result means "no explicit binding", which is what decides whether the
	 * widget behaves as a shop page filter (URL-backed) or filters a grid in place.
	 *
	 * @param {jQuery} $el  Any element inside a filter widget.
	 * @return {string}
	 */
	window.trxWcextFilterWidgetBinding = function( $el ) {
		return $el.closest( '[data-trx-wcext-filter]' ).attr( 'data-trx-wcext-grid-id' ) || '';
	};


	/**
	 * Get the controller driving the grid the element's filter widget works with.
	 *
	 * @param {jQuery} $el  Any element inside a filter widget.
	 * @return {object|null}  Controller instance, or null when none is ready.
	 */
	window.trxWcextFilterWidgetController = function( $el ) {
		if ( ! window.TrxWcextProductFilters || ! TrxWcextProductFilters.initialized ) {
			return null;
		}

		return TrxWcextProductFilters.getControllerForGrid( trxWcextFilterWidgetBinding( $el ) );
	};


	/**
	 * Build the extra params for setFilter()/removeFilter() calls made by a filter widget.
	 *
	 * A widget bound to a specific grid filters it in place and keeps the address bar
	 * untouched; an unbound widget filters the page as usual and stores its state in the URL.
	 *
	 * @param {jQuery} $el  Any element inside a filter widget.
	 * @return {object|undefined}
	 */
	window.trxWcextFilterWidgetExtra = function( $el ) {
		return trxWcextFilterWidgetBinding( $el ) ? { skipUrl: true } : undefined;
	};


	/**
	 * Find the Product Grid element a filter widget works with.
	 *
	 * @param {jQuery} $el  Any element inside a filter widget.
	 * @return {jQuery}  The .trx-wcext-product-grid element (possibly empty).
	 */
	window.trxWcextFilterWidgetGrid = function( $el ) {
		var $bound = findGridById( trxWcextFilterWidgetBinding( $el ) );

		return $bound.length ? $bound : $( '.trx-wcext-product-grid' ).first();
	};


	/**
	 * ProductFiltersController — singleton per page
	 */
	window.TrxWcextProductFilters = {

		// Whether the controller has been initialized
		initialized: false,

		// Reference to the product grid element
		$grid: null,

		// Grid metadata
		gridPageID: 0,
		gridElemID: '',

		// Current filter state
		filters: {},

		// Current columns override: { index: N, responsive: { desktop: N, tablet: N, ... } }
		columns: { index: -1, responsive: {} },

		// Current per-page override (0 = use widget default)
		perPage: 0,

		// Current page number
		paged: 1,

		// Whether AJAX is currently in progress
		loading: false,

		// Current filter XHR (so it can be aborted on rapid filter changes)
		_filterXhr: null,

		// Debounce timer for search
		searchTimer: null,

		// All discovered filter widgets on the page
		filterWidgets: [],

		// Whether this instance is a secondary controller (see getControllerForGrid)
		isSecondary: false,

		// Secondary controllers for the other Product Grids on the page, keyed by grid element ID
		_secondary: {},


		/**
		 * Initialize the controller.
		 * Discovers the Product Grid and all filter widgets on the page.
		 */
		init: function() {
			if ( this.initialized ) {
				return;
			}

			var self = this;

			// Secondary controllers and resolved grid IDs hold references to the previous
			// DOM — drop them, they are rebuilt on demand (init() re-runs on Elementor
			// editor renders)
			self._secondary = {};
			gridElemIdCache = {};

			// Find the product grid on the page
			self.$grid = $( '.trx-wcext-product-grid' ).first();
			if ( self.$grid.length === 0 ) {
				return;
			}

			self.gridPageID = self.$grid.data( 'page-id' ) || 0;

			// The elem ID is on the parent .elementor-widget wrapper
			var $widgetWrapper = self.$grid.closest( '.elementor-widget' );
			self.gridElemID = $widgetWrapper.data( 'id' ) || '';

			if ( ! self.gridPageID || ! self.gridElemID ) {
				return;
			}

			// Discover all filter widgets
			self.discoverFilterWidgets();

			// Bind click handler for built-in pagination links inside the grid.
			// init() can run many times (Elementor fires element_ready/global per
			// widget, and re-renders reset `initialized`), so use a namespaced
			// off-before-on to guarantee exactly one handler per grid element.
			self.$grid.off( 'click.trxWcextPf' ).on( 'click.trxWcextPf', '.trx-wcext-product-grid-pagination a.page-numbers', function( e ) {
				e.preventDefault();
				self.handlePaginationClick( $( this ) );
			} );

			self._shopTemplateID = ( typeof TRX_WCEXT_STORAGE !== 'undefined' && TRX_WCEXT_STORAGE.shop_template_id )
							? TRX_WCEXT_STORAGE.shop_template_id
							: 0;

			// Use the main shop page permalink as the base URL for "All Categories"
			self._baseUrl = ( typeof TRX_WCEXT_STORAGE !== 'undefined' && TRX_WCEXT_STORAGE.shop_url )
							? TRX_WCEXT_STORAGE.shop_url
							: window.location.pathname;
			self._categoryUrl = '';

			self.initialized = true;

			// Spin up the controllers of the grids that filter widgets are explicitly
			// bound to, so their own pagination is wired before the first filter click
			$( '[data-trx-wcext-filter][data-trx-wcext-grid-id]' ).each( function() {
				self.getControllerForGrid( $( this ).attr( 'data-trx-wcext-grid-id' ) );
			} );

			// Trigger event so filter widgets know the controller is ready
			$( document ).trigger( 'trx_wcext_action/product_filters_ready', [ self ] );
		},


		/**
		 * Discover the filter widgets driven by this controller.
		 *
		 * Widgets bound to another Product Grid (data-trx-wcext-grid-id) are skipped —
		 * they are handled by that grid's own controller.
		 */
		discoverFilterWidgets: function() {
			var self = this;

			self.filterWidgets = [];

			$( '[data-trx-wcext-filter]' ).each( function() {
				var $widget = $( this ),
					type    = $widget.data( 'trx-wcext-filter' ),
					gridId  = $widget.attr( 'data-trx-wcext-grid-id' ) || '';

				if ( gridId ) {
					if ( trxWcextFilterWidgetGridId( $widget ) !== String( self.gridElemID ) ) {
						return;
					}
				} else if ( self.isSecondary ) {
					// Unbound widgets always belong to the main (first) grid
					return;
				}

				self.filterWidgets.push( {
					$el:  $widget,
					type: type
				} );
			} );
		},


		/**
		 * Get the controller that drives the given Product Grid.
		 *
		 * An empty ID — or the ID of the main grid — returns the main controller, so
		 * widgets without an explicit binding keep working with the first grid on the
		 * page. Any other ID returns a secondary controller: a lightweight clone with
		 * its own filter state, created on demand and cached, which lets several grids
		 * on one page be filtered independently. An ID with no matching grid in the
		 * DOM falls back to the main controller.
		 *
		 * @param {string} gridId  Elementor element ID of the target Product Grid.
		 * @return {object}  Controller instance (never null).
		 */
		getControllerForGrid: function( gridId ) {
			// Always operate on the main controller, even when called on a secondary one
			var main = this.isSecondary ? Object.getPrototypeOf( this ) : this;

			// Both accepted ID forms of one grid must map to a single controller
			var elemId = resolveGridElemId( gridId );

			if ( ! elemId || elemId === String( main.gridElemID ) ) {
				return main;
			}

			if ( main._secondary[ elemId ] ) {
				return main._secondary[ elemId ];
			}

			var $grid = findGridById( gridId );
			if ( $grid.length === 0 || ! $grid.data( 'page-id' ) ) {
				return main;
			}

			var ctrl = Object.create( main );

			ctrl.isSecondary   = true;
			ctrl.$grid         = $grid;
			ctrl.gridElemID    = elemId;
			ctrl.gridPageID    = $grid.data( 'page-id' );
			ctrl.filters       = {};
			ctrl.columns       = { index: -1, responsive: {} };
			ctrl.perPage       = 0;
			ctrl.paged         = 1;
			ctrl.loading       = false;
			ctrl._filterXhr    = null;
			ctrl.searchTimer   = null;
			ctrl.filterWidgets = [];

			ctrl.discoverFilterWidgets();

			// Built-in pagination of this grid must page it in place, not the main grid
			$grid.off( 'click.trxWcextPf' ).on( 'click.trxWcextPf', '.trx-wcext-product-grid-pagination a.page-numbers', function( e ) {
				e.preventDefault();
				ctrl.handlePaginationClick( $( this ) );
			} );

			ctrl.initialized = true;

			main._secondary[ elemId ] = ctrl;

			return ctrl;
		},


		/**
		 * Handle a pagination link click (from built-in or external pagination).
		 *
		 * @param {jQuery} $link  The clicked <a> element.
		 */
		handlePaginationClick: function( $link ) {
			var self = this,
				href = $link.attr( 'href' ),
				page = 1;

			if ( $link.hasClass( 'next' ) ) {
				page = self.paged + 1;
			} else if ( $link.hasClass( 'prev' ) ) {
				page = Math.max( 1, self.paged - 1 );
			} else {
				// Try to extract from the URL
				var match = href.match( /[?&]paged=(\d+)/ ) || href.match( /\/page\/(\d+)/ );
				if ( match ) {
					page = parseInt( match[1], 10 );
				} else {
					// Try to get from the link text
					var text = parseInt( $link.text(), 10 );
					if ( ! isNaN( text ) ) {
						page = text;
					}
				}
			}

			self.setPage( page );
		},


		/**
		 * Set a filter value and trigger AJAX update.
		 *
		 * @param {string} type   Filter type (e.g., 'category', 'tags', 'attribute', etc.)
		 * @param {*}      value  Filter value (string, array, or object)
		 * @param {object} extra  Optional extra params: { attribute: 'pa_color' } for attribute
		 *                        filters, { skipUrl: true } to filter without touching the address bar.
		 */
		setFilter: function( type, value, extra ) {
			var self = this;

			switch ( type ) {
				case 'category':
					self.filters.category = value || '';
					break;

				case 'tags':
					self.filters.tags = value || [];
					break;

				case 'brands':
					self.filters.brands = value || [];
					break;

				case 'attribute':
					if ( ! self.filters.attributes ) {
						self.filters.attributes = {};
					}
					if ( extra && extra.attribute ) {
						self.filters.attributes[ extra.attribute ] = value || [];
					}
					break;

				case 'price':
					if ( value && typeof value === 'object' ) {
						self.filters.price_min = value.min !== undefined ? value.min : '';
						self.filters.price_max = value.max !== undefined ? value.max : '';
					}
					break;

				case 'rating':
					self.filters.rating = value || [];
					break;

				case 'stock_status':
					self.filters.stock_status = value || [];
					break;

				case 'search':
					self.filters.search = value || '';
					break;

				case 'sorting':
					if ( value && typeof value === 'object' ) {
						self.filters.orderby = value.orderby || '';
						self.filters.order   = value.order || '';
					} else {
						self.filters.orderby = value || '';
					}
					break;

				case 'columns':
					if ( typeof value === 'object' && value && value.responsive ) {
						self.columns = {
							index:      parseInt( value.index ) >= 0 ? parseInt( value.index ) : -1,
							responsive: value.responsive || {}
						};
					} else {
						self.columns = { index: -1, responsive: {} };
					}
					// Apply column classes immediately without AJAX
					self.applyColumnsClass();
					if ( ! ( extra && extra.skipUrl ) ) {
						self.updateUrl();
					}
					return;

				case 'per_page':
					self.perPage = parseInt( value ) || 0;
					break;
			}

			// Reset to page 1 when filters change
			self.paged = 1;

			self.applyFilters( extra );
		},


		/**
		 * Remove a specific filter.
		 *
		 * @param {string} type   Filter type.
		 * @param {object} extra  Optional extra params: { attribute: 'pa_color' } for attribute
		 *                        filters, { skipUrl: true } to filter without touching the address bar.
		 */
		removeFilter: function( type, extra ) {
			var self = this;

			switch ( type ) {
				case 'category':
					delete self.filters.category;
					break;
				case 'tags':
					delete self.filters.tags;
					break;
				case 'brands':
					delete self.filters.brands;
					break;
				case 'attribute':
					if ( extra && extra.attribute && self.filters.attributes ) {
						delete self.filters.attributes[ extra.attribute ];
					}
					break;
				case 'price':
					delete self.filters.price_min;
					delete self.filters.price_max;
					break;
				case 'rating':
					delete self.filters.rating;
					break;
				case 'stock_status':
					delete self.filters.stock_status;
					break;
				case 'search':
					delete self.filters.search;
					break;
				case 'sorting':
					delete self.filters.orderby;
					delete self.filters.order;
					break;
				case 'columns':
					self.columns = { index: -1, responsive: {} };
					self.applyColumnsClass();
					if ( ! ( extra && extra.skipUrl ) ) {
						self.updateUrl();
					}
					return;
				case 'per_page':
					self.perPage = 0;
					break;
			}

			// Clearing the category on a non-shop template normally means leaving the page.
			// Callers that filter in place (skipUrl) must never be navigated away, and
			// neither must a secondary grid — it only ever filters in place. On a locked
			// archive the page is defined by its own term, not by the category, so dropping
			// the category just filters in place too.
			if ( type == 'category' && ! ( extra && extra.skipUrl ) && ! this.isSecondary && ! this.isLockedArchive() && this.gridPageID != this._shopTemplateID ) {
				window.location = this._baseUrl;
			} else {
				self.paged = 1;
				self.applyFilters( extra );
			}
		},


		/**
		 * Reset all filters.
		 *
		 * @param {object} extra  Optional extra params: { skipUrl: true } to reset without
		 *                        touching the address bar (in-place filtering).
		 */
		resetFilters: function( extra ) {
			// Preserve display settings: sorting, category.
			// The category survives a reset because on a shop or category page it is the page
			// itself. On a locked archive that role belongs to the archive term, so a category
			// selected there is an ordinary filter and "Clear All" has to clear it too.
			var orderby  = this.filters.orderby || '';
			var order    = this.filters.order || '';
			var category = this.isLockedArchive() ? '' : ( this.filters.category || '' );

			this.filters = {};
			this.paged   = 1;

			if ( orderby ) {
				this.filters.orderby = orderby;
			}
			if ( order ) {
				this.filters.order = order;
			}
			if ( category ) {
				this.filters.category = category;
			}

			// In-place resets (skipUrl) and secondary grids never navigate away, and neither
			// does a locked archive: "Clear All" there clears the filters of the brand page,
			// it does not mean "take me to the shop".
			if ( ! this.filters.category && ! ( extra && extra.skipUrl ) && ! this.isSecondary && ! this.isLockedArchive() && this.gridPageID != this._shopTemplateID ) {
				window.location = this._baseUrl;
			} else {
				this.applyFilters( extra );
			}
		},


		/**
		 * Set page number and fetch results.
		 *
		 * @param {number} page  Page number.
		 */
		setPage: function( page ) {
			this.paged = Math.max( 1, parseInt( page ) || 1 );
			// { scroll: true } - switching pages always scrolls to the grid, regardless of the
			// "Scroll to the products after filtering" plugin setting
			this.applyFilters( { scroll: true } );
		},


		/**
		 * Send AJAX request with current filter state to update the product grid.
		 */
		applyFilters: function( opts ) {
			var self = this;

			// { skipUrl: true } keeps the address bar untouched for in-place filtering
			var skipUrl = !! ( opts && opts.skipUrl );

			// { scroll: true } forces the scroll to the grid even if it's disabled in the plugin settings
			var forceScroll = !! ( opts && opts.scroll );

			if ( typeof TRX_WCEXT_STORAGE === 'undefined' ) {
				return;
			}

			// If a request is already in progress — abort it and start a fresh one
			if ( self.loading && self._filterXhr ) {
				self._filterXhr.abort();
				self._filterXhr = null;
				self.loading = false;
			}

			self.loading = true;

			// Show loading indicator (only add if not already present)
			self.$grid.addClass( 'trx-wcext-pf-loading' );
			if ( ! self.$grid.find( '.trx-wcext-pf-loader' ).length ) {
				self.$grid.find( 'ul.products' ).after( '<div class="trx-wcext-loading trx-wcext-pf-loader"></div>' );
			}

			// Update URL immediately so it reflects the current filter state
			if ( ! skipUrl ) {
				self.updateUrl();
			}

			// Determine if any filter widget wants counts
			var showCounts = false;
			self.filterWidgets.forEach( function( w ) {
				if ( w.$el.data( 'trx-wcext-show-count' ) === 1 || w.$el.data( 'trx-wcext-show-count' ) === '1' ) {
					showCounts = true;
				}
			} );

			var requestData = {
				action:          'trx_wcext_product_grid_filter',
				nonce:           TRX_WCEXT_STORAGE.products_filter_nonce,
				pageID:          self.gridPageID,
				elemID:          self.gridElemID,
				filters:         self.filters,
				brand:           self.getArchiveBrand(),
				catalog_context: self.getCatalogContext(),
				columns:         self.getColumnsForCurrentBreakpoint(),
				per_page:        self.perPage,
				paged:           self.paged,
				show_counts:     showCounts ? 1 : 0
			};

			self._filterXhr = $.ajax( {
				url:      TRX_WCEXT_STORAGE.ajax_url,
				type:     'POST',
				data:     requestData,
				dataType: 'json',
				success:  function( response ) {
					self.loading = false;
					self._filterXhr = null;
					self.$grid.removeClass( 'trx-wcext-pf-loading' );
					self.$grid.find( '.trx-wcext-pf-loader' ).remove();

					self.$grid.addClass( 'trx-wcext-pf-updating' );

					// Update column classes after AJAX
					self.applyColumnsClass();

					if ( response.success && response.data ) {
						self.updateGrid( response.data, { scroll: forceScroll } );
						self.updateFilterCounts( response.data.counts || {} );
						self.updateBreadcrumbs( response.data.breadcrumb || null );
						if ( ! skipUrl ) {
							self.updateUrl();
						}

						// Trigger event so other components can react
						$( document ).trigger( 'trx_wcext_action/product_filters_updated', [ response.data, self ] );

						self.$grid.removeClass( 'trx-wcext-pf-updating' );
					}
				},
				error: function( xhr, status, error ) {
					// Ignore aborted requests — a new one is already in progress
					if ( status === 'abort' ) {
						return;
					}

					self.loading = false;
					self._filterXhr = null;
					self.$grid.removeClass( 'trx-wcext-pf-loading' );
					self.$grid.find( '.trx-wcext-pf-loader' ).remove();
					console.error( 'Product filter AJAX error:', error );
				}
			} );
		},


		/**
		 * Update the product grid HTML with AJAX response data.
		 *
		 * @param {object} data  Response data with html and pagination.
		 * @param {object} opts  Optional params: { scroll: true } to scroll to the grid top even
		 *                       when the "Scroll to the products after filtering" setting is off.
		 */
		updateGrid: function( data, opts ) {
			var self = this;

			if ( data.html ) {
				var gridHtml         = removeDuplicatedLinks( data.html );
				var $currentProducts = self.$grid.find( 'ul.products' );
				if ( $currentProducts.length ) {
					$currentProducts.replaceWith( gridHtml );
				} else {
					self.$grid.find( '.trx-wcext-product-grid-inner' ).prepend( gridHtml );
				}
			}

			// A grid showing category tiles instead of products is not an empty result — keep the
			// "no products found" message out of it.
			var listsCategories = typeof data.display_mode !== 'undefined' && data.display_mode !== 'products';

			if ( typeof data.display_mode !== 'undefined' ) {
				self.$grid
					.attr( 'data-display-mode', data.display_mode )
					.removeClass( 'trx-wcext-product-grid-display-products trx-wcext-product-grid-display-subcategories trx-wcext-product-grid-display-both' )
					.addClass( 'trx-wcext-product-grid-display-' + data.display_mode );
			}

			// Show or hide empty message
			var $emptyMsg = self.$grid.find( '.trx-wcext-product-grid-empty' );
			if ( ! listsCategories && typeof data.total !== 'undefined' && data.total === 0 ) {
				if ( ! $emptyMsg.length ) {
					self.$grid.find( 'ul.products' ).after( '<div class="trx-wcext-product-grid-empty"><p>' + ( self.$grid.data( 'empty-msg' ) || '' ) + '</p></div>' );
				} else {
					$emptyMsg.show();
				}
			} else if ( $emptyMsg.length ) {
				$emptyMsg.hide();
			}

			if ( data.pagination !== undefined ) {
				var paginationHtml     = removeDuplicatedLinks( data.pagination );
				var $currentPagination = self.$grid.find( '.trx-wcext-product-grid-pagination' );
				if ( $currentPagination.length ) {
					$currentPagination.replaceWith( paginationHtml );
				} else if ( paginationHtml ) {
					self.$grid.find( '.trx-wcext-product-grid-inner' ).append( paginationHtml );
				}
			}

			// Update data attributes for the "Show Results" button
			if ( typeof data.total !== 'undefined' ) {
				self.$grid.data( 'total-products', data.total ).attr( 'data-total-products', data.total );
			}
			if ( typeof data.per_page !== 'undefined' ) {
				self.$grid.data( 'per-page', data.per_page ).attr( 'data-per-page', data.per_page );
			}
			if ( typeof data.paged !== 'undefined' ) {
				var perPage = data.per_page || parseInt( self.$grid.data( 'per-page' ), 10 ) || 0;
				var firstProduct = data.total > 0 ? ( data.paged - 1 ) * perPage + 1 : 0;
				self.$grid.data( 'first-product', firstProduct ).attr( 'data-first-product', firstProduct );
			}

			// Scroll to grid top. Can be disabled in the plugin settings ("General" tab, section
			// "Product Grid"), except for the calls that request it explicitly (pagination).
			var scrollAllowed = typeof TRX_WCEXT_STORAGE === 'undefined'
								|| typeof TRX_WCEXT_STORAGE.grid_scroll_on_filter === 'undefined'
								|| parseInt( TRX_WCEXT_STORAGE.grid_scroll_on_filter, 10 ) > 0;
			if ( scrollAllowed || ( opts && opts.scroll ) ) {
				$( 'html, body' ).animate( {
					scrollTop: self.$grid.offset().top - 100
				}, 'slow' );
			}

			// Re-init masonry if needed
			if ( self.$grid.hasClass( 'trx-wcext-product-grid-masonry' ) ) {
				var $products = self.$grid.find( 'ul.products' );
				$products.imagesLoaded( function() {
					$products.isotope( {
						itemSelector: 'li.product',
						percentPosition: true,
						layoutMode: 'masonry'
					} );
				} );
			}
		},


		/**
		 * Get the ordered list of Elementor breakpoints { name: maxWidth } sorted descending.
		 *
		 * @return {object}
		 */
		getBreakpoints: function() {
			if ( typeof TRX_WCEXT_STORAGE !== 'undefined' && TRX_WCEXT_STORAGE['elementor_breakpoints'] ) {
				return TRX_WCEXT_STORAGE['elementor_breakpoints'];
			}
			// Fallback
			return { desktop: 999999, tablet: 1279, mobile: 767 };
		},


		/**
		 * Determine the current Elementor breakpoint name based on window width.
		 * Breakpoints are sorted descending (e.g. widescreen → desktop → tablet → mobile).
		 * Each value is the max-width threshold for that breakpoint.
		 *
		 * @return {string}  Breakpoint name (e.g. 'desktop', 'tablet', 'mobile').
		 */
		getCurrentBreakpoint: function() {
			var breakpoints = this.getBreakpoints(),
				ww          = $( window ).width(),
				result      = 'desktop';

			// Walk from largest to smallest; the last breakpoint whose threshold >= ww is the current one
			for ( var name in breakpoints ) {
				if ( breakpoints.hasOwnProperty( name ) ) {
					if ( breakpoints[ name ] >= ww ) {
						result = name;
					}
				}
			}

			return result;
		},


		/**
		 * The brand archive ("author page") the grid lives on, published by the
		 * widget as data-brand. It is a locked context, not a removable filter:
		 * it is sent with every AJAX request so pagination and filtering stay
		 * inside the brand, and it never appears among the active filter chips.
		 *
		 * @return {string}  Brand term slug, or '' outside a brand archive.
		 */
		getArchiveBrand: function() {
			if ( ! this.$grid || ! this.$grid.length ) {
				return '';
			}
			return this.$grid.data( 'brand' ) || '';
		},


		/**
		 * The catalog context of the page the grid lives on ('', 'shop' or 'category:<term_id>').
		 *
		 * admin-ajax is never the shop or category archive, so the server cannot detect the
		 * context it has to read the WooCommerce display settings from — the grid publishes it
		 * and every request carries it back.
		 *
		 * @return {string}
		 */
		getCatalogContext: function() {
			if ( ! this.$grid || ! this.$grid.length ) {
				return '';
			}
			return this.$grid.attr( 'data-catalog-context' ) || '';
		},


		/**
		 * Whether the grid sits on an archive whose context cannot be expressed as a
		 * removable filter — currently a brand archive.
		 *
		 * A category archive does not qualify: its term travels in filters.category, so the
		 * controller already keeps it across resets and writes it into the URL as a permalink.
		 * A brand archive has no such carrier — the context lives on the page itself, which is
		 * why clearing filters here must never navigate away and the address bar must stay put.
		 *
		 * @return {boolean}
		 */
		isLockedArchive: function() {
			return '' !== this.getArchiveBrand();
		},


		/**
		 * Permalink of the locked archive, published by the widget as data-archive-url.
		 *
		 * @return {string}  Archive URL, falling back to the current path.
		 */
		getArchiveUrl: function() {
			var url = this.$grid && this.$grid.length ? this.$grid.data( 'archive-url' ) : '';
			return url || window.location.pathname;
		},


		/**
		 * Determine the column count for the current viewport breakpoint
		 * from the responsive columns map (with inheritance from larger breakpoints).
		 *
		 * @return {number}  Column count (0 = no override).
		 */
		getColumnsForCurrentBreakpoint: function() {
			var responsive = this.columns.responsive || {};

			if ( ! Object.keys( responsive ).length ) {
				return 0;
			}

			var breakpoints = this.getBreakpoints(),
				bpName      = this.getCurrentBreakpoint(),
				bpNames     = Object.keys( breakpoints ),
				currentIdx  = bpNames.indexOf( bpName ),
				cols        = 0;

			if ( currentIdx >= 0 ) {
				// Walk from current breakpoint towards larger (earlier in the sorted array) to inherit
				for ( var j = currentIdx; j >= 0; j-- ) {
					if ( responsive[ bpNames[ j ] ] ) {
						cols = parseInt( responsive[ bpNames[ j ] ] ) || 0;
						break;
					}
				}
			}

			// If nothing found (e.g. breakpoint names mismatch), try desktop directly
			if ( ! cols && responsive.desktop ) {
				cols = parseInt( responsive.desktop ) || 0;
			}

			return cols;
		},


		/**
		 * Apply column CSS classes to the grid wrapper and products list.
		 * Determines the correct column count for the current viewport breakpoint.
		 */
		applyColumnsClass: function() {
			var self = this,
				$products = self.$grid.find( 'ul.products' ),
				cols = self.getColumnsForCurrentBreakpoint(),
				i;

			// Remove all column override classes
			for ( i = 1; i <= 6; i++ ) {
				self.$grid.removeClass( 'trx-wcext-product-grid-columns-' + i );
				$products.removeClass( 'columns-' + i );
			}

			// Apply the column count for the current breakpoint
			if ( cols > 0 ) {
				self.$grid.addClass( 'trx-wcext-product-grid-columns-' + cols );
				$products.addClass( 'columns-' + cols );
			}

			// Re-layout masonry if active
			if ( self.$grid.hasClass( 'trx-wcext-product-grid-masonry' ) && $products.data( 'isotope' ) ) {
				$products.isotope( 'layout' );
			}
		},


		/**
		 * Broadcast updated counts to all filter widgets on the page.
		 *
		 * @param {object} counts  Counts object from server response.
		 */
		updateFilterCounts: function( counts ) {
			// The controller is passed along so widgets bound to another grid can skip these counts
			$( document ).trigger( 'trx_wcext_action/product_filter_counts_updated', [ counts, this ] );
		},


		/**
		 * Update the breadcrumbs widget with the selected category info.
		 *
		 * @param {object|null} breadcrumb  Breadcrumb data from AJAX or null.
		 */
		updateBreadcrumbs: function( breadcrumb ) {
			// Breadcrumbs describe the page, i.e. the main grid — a secondary grid
			// filters in place and must not rewrite them
			if ( this.isSecondary ) {
				return;
			}

			var $breadcrumbWrapper = $( '.trx-wcext-product-breadcrumbs' );
			var $breadcrumbNav = $breadcrumbWrapper.find( '.woocommerce-breadcrumb' );
			if ( $breadcrumbNav.length === 0 ) {
				this._categoryUrl = breadcrumb ? breadcrumb.url : '';
				return;
			}

			// Store original breadcrumb HTML on first call
			if ( ! this._originalBreadcrumb ) {
				this._originalBreadcrumb = $breadcrumbNav.html();
			}

			if ( ! breadcrumb ) {
				// Reset breadcrumbs to the shop page state: "Home / Shop"
				// where Shop is the current (non-linked) item.
				this._categoryUrl = '';
				var baseCrumbs = $breadcrumbWrapper.attr( 'data-base-breadcrumb' ) || '';
				if ( baseCrumbs ) {
					var $base = $( '<div>' + baseCrumbs + '</div>' );
					var $links = $base.find( 'a' );
					if ( $links.length > 0 ) {
						// Remove the last link (Shop) and its trailing separator,
						// then append Shop as a non-linked current item
						var $lastLink = $links.last();
						var shopText = $lastLink.text();
						$lastLink.nextAll( '.trx-wcext-breadcrumb-sep' ).first().remove();
						$lastLink.remove();
						$breadcrumbNav.html( $base.html() + '<span class="trx-wcext-breadcrumb-current">' + shopText + '</span>' );
					} else {
						$breadcrumbNav.html( this._originalBreadcrumb );
					}
				} else {
					$breadcrumbNav.html( this._originalBreadcrumb );
				}
				return;
			}

			// Store category URL for use in updateUrl()
			this._categoryUrl = breadcrumb.url || '';

			// Get the separator from the original breadcrumb
			var $orig = $( '<div>' + this._originalBreadcrumb + '</div>' );
			var $sep = $orig.find( '.trx-wcext-breadcrumb-sep' ).first();
			var sepHtml = $sep.length ? $sep.prop( 'outerHTML' ) : ' <span class="trx-wcext-breadcrumb-sep">/</span> ';

			// Use the base breadcrumb HTML from the data attribute (Home + Shop only)
			// to avoid including category ancestors from the page we started on
			var baseCrumbs = $breadcrumbWrapper.attr( 'data-base-breadcrumb' ) || '';

			// Build new breadcrumb: Home > Shop > [Ancestors...] > Category
			var html = '';

			if ( baseCrumbs ) {
				html = baseCrumbs;
			} else {
				// Fallback: use all links from original breadcrumb
				$orig.find( 'a' ).each( function() {
					html += $( this ).prop( 'outerHTML' ) + sepHtml;
				} );
			}

			// Add ancestor categories
			if ( breadcrumb.ancestors && breadcrumb.ancestors.length ) {
				for ( var i = 0; i < breadcrumb.ancestors.length; i++ ) {
					html += '<a href="' + breadcrumb.ancestors[ i ].url + '">' + breadcrumb.ancestors[ i ].name + '</a>' + sepHtml;
				}
			}

			// Add current category as the last (non-linked) item
			html += '<span class="trx-wcext-breadcrumb-current">' + breadcrumb.name + '</span>';

			$breadcrumbNav.html( html );
		},


		/**
		 * Sync current filter state to URL query parameters.
		 */
		updateUrl: function() {
			if ( ! window.history || ! window.history.replaceState ) {
				return;
			}

			// The address bar reflects the main grid only: a secondary grid always
			// filters in place, so its state stays out of the URL
			if ( this.isSecondary ) {
				return;
			}

			var params = new URLSearchParams( window.location.search );
			var isMainQuery = this.$grid.hasClass( 'trx-wcext-product-grid-query-main' );
			var lockedArchive = this.isLockedArchive();

			// Category — for main query grids, use permalink URL;
			// for custom query grids, use pf_category query param.
			// On a locked archive the permalink belongs to the archive term, so the category
			// has to travel as a parameter there as well — swapping in the category permalink
			// would drop the archive context the grid is actually filtering inside.
			if ( isMainQuery && ! lockedArchive ) {
				params.delete( 'pf_category' );
			} else {
				if ( this.filters.category ) {
					params.set( 'pf_category', this.filters.category );
				} else {
					params.delete( 'pf_category' );
				}
			}

			// Tags
			if ( this.filters.tags && this.filters.tags.length > 0 ) {
				params.set( 'pf_tags', this.filters.tags.join( ',' ) );
			} else {
				params.delete( 'pf_tags' );
			}

			// Brands
			if ( this.filters.brands && this.filters.brands.length > 0 ) {
				params.set( 'pf_brands', this.filters.brands.join( ',' ) );
			} else {
				params.delete( 'pf_brands' );
			}

			// Attributes — first remove all existing pf_attr_* params from URL
			var keysToDelete = [];
			params.forEach( function( value, key ) {
				if ( key.indexOf( 'pf_attr_' ) === 0 ) {
					keysToDelete.push( key );
				}
			} );
			for ( var d = 0; d < keysToDelete.length; d++ ) {
				params.delete( keysToDelete[ d ] );
			}
			// Then set only the active attribute filters
			if ( this.filters.attributes ) {
				for ( var attr in this.filters.attributes ) {
					if ( this.filters.attributes.hasOwnProperty( attr ) ) {
						var values = this.filters.attributes[ attr ];
						if ( values && values.length > 0 ) {
							params.set( 'pf_attr_' + attr, values.join( ',' ) );
						}
					}
				}
			}

			// Price
			if ( this.filters.price_min !== undefined && this.filters.price_min !== '' ) {
				params.set( 'pf_price_min', this.filters.price_min );
			} else {
				params.delete( 'pf_price_min' );
			}
			if ( this.filters.price_max !== undefined && this.filters.price_max !== '' ) {
				params.set( 'pf_price_max', this.filters.price_max );
			} else {
				params.delete( 'pf_price_max' );
			}

			// Rating
			if ( this.filters.rating && this.filters.rating.length > 0 ) {
				params.set( 'pf_rating', this.filters.rating.join( ',' ) );
			} else {
				params.delete( 'pf_rating' );
			}

			// Stock status
			if ( this.filters.stock_status && this.filters.stock_status.length > 0 ) {
				params.set( 'pf_stock_status', this.filters.stock_status.join( ',' ) );
			} else {
				params.delete( 'pf_stock_status' );
			}

			// Search
			if ( this.filters.search ) {
				params.set( 'pf_search', this.filters.search );
			} else {
				params.delete( 'pf_search' );
			}

			// Sorting
			if ( this.filters.orderby ) {
				params.set( 'pf_orderby', this.filters.orderby );
			} else {
				params.delete( 'pf_orderby' );
			}
			if ( this.filters.order ) {
				params.set( 'pf_order', this.filters.order );
			} else {
				params.delete( 'pf_order' );
			}

			// Columns — store only the button index in the URL
			if ( this.columns.index >= 0 ) {
				params.set( 'pf_columns', this.columns.index );
			} else {
				params.delete( 'pf_columns' );
			}

			// Per page
			if ( this.perPage > 0 ) {
				params.set( 'pf_per_page', this.perPage );
			} else {
				params.delete( 'pf_per_page' );
			}

			// Page
			if ( this.paged > 1 ) {
				params.set( 'pf_page', this.paged );
			} else {
				params.delete( 'pf_page' );
			}

			// A locked archive owns the address bar: the visitor stays on the brand page and the
			// filters are appended to it. Otherwise, for main query grids the category permalink
			// is the base URL; for custom query grids we stay on the current page URL.
			var baseUrl;
			if ( lockedArchive ) {
				baseUrl = this.getArchiveUrl();
			} else if ( isMainQuery && this.filters.category && this._categoryUrl ) {
				baseUrl = this._categoryUrl;
			} else {
				baseUrl = this._baseUrl || window.location.pathname;
			}

			var newUrl = baseUrl;
			var paramString = params.toString();
			if ( paramString ) {
				newUrl += ( newUrl.indexOf( '?' ) !== -1 ? '&' : '?' ) + paramString;
			}

			window.history.replaceState( null, '', newUrl );
		},


		/**
		 * Restore filter state from URL query parameters.
		 * Filters are already applied server-side on initial page load,
		 * so this only restores the JS state and updates filter widget UIs
		 * without triggering an AJAX request.
		 */
		restoreFromUrl: function() {
			var params = new URLSearchParams( window.location.search );

			if ( params.has( 'pf_category' ) ) {
				this.filters.category = params.get( 'pf_category' );
			}

			if ( params.has( 'pf_tags' ) ) {
				this.filters.tags = params.get( 'pf_tags' ).split( ',' );
			}

			if ( params.has( 'pf_brands' ) ) {
				this.filters.brands = params.get( 'pf_brands' ).split( ',' );
			}

			// Restore attributes
			params.forEach( function( value, key ) {
				if ( key.indexOf( 'pf_attr_' ) === 0 ) {
					var attr = key.replace( 'pf_attr_', '' );
					if ( ! this.filters.attributes ) {
						this.filters.attributes = {};
					}
					this.filters.attributes[ attr ] = value.split( ',' );
				}
			}.bind( this ) );

			if ( params.has( 'pf_price_min' ) ) {
				this.filters.price_min = params.get( 'pf_price_min' );
			}
			if ( params.has( 'pf_price_max' ) ) {
				this.filters.price_max = params.get( 'pf_price_max' );
			}

			if ( params.has( 'pf_rating' ) ) {
				this.filters.rating = params.get( 'pf_rating' ).split( ',' ).map( Number );
			}

			if ( params.has( 'pf_stock_status' ) ) {
				this.filters.stock_status = params.get( 'pf_stock_status' ).split( ',' );
			}

			if ( params.has( 'pf_search' ) ) {
				this.filters.search = params.get( 'pf_search' );
			}

			if ( params.has( 'pf_orderby' ) ) {
				this.filters.orderby = params.get( 'pf_orderby' );
			}
			if ( params.has( 'pf_order' ) ) {
				this.filters.order = params.get( 'pf_order' );
			}

			if ( params.has( 'pf_columns' ) ) {
				var colIndex = parseInt( params.get( 'pf_columns' ) );
				if ( ! isNaN( colIndex ) && colIndex >= 0 ) {
					// Find the button by index and read responsive data from data-responsive attribute
					var $el = $( '.trx-wcext-pf-columns-btn[data-index="' + colIndex + '"]' );
					if ( ! $el.length ) {
						$el = $( '.trx-wcext-pf-columns-select option[data-index="' + colIndex + '"]' );
					}
					if ( $el.length ) {
						var responsive = $el.data( 'responsive' ) || {};
						if ( typeof responsive === 'string' ) {
							try { responsive = JSON.parse( responsive ); } catch ( e ) { responsive = {}; }
						}
						this.columns = {
							index:      colIndex,
							responsive: responsive
						};
					}
				}
			}

			if ( params.has( 'pf_per_page' ) ) {
				this.perPage = parseInt( params.get( 'pf_per_page' ) ) || 0;
			}

			if ( params.has( 'pf_page' ) ) {
				this.paged = parseInt( params.get( 'pf_page' ) ) || 1;
			}

			// If any filters were restored from URL, update filter widget UIs.
			// No AJAX request needed — filters are already applied server-side on initial page load.
			var hasFilters = Object.keys( this.filters ).length > 0 || this.columns.index >= 0 || this.perPage > 0 || this.paged > 1;
			if ( hasFilters ) {
				// Trigger event to let filter widgets update their UI from restored state
				$( document ).trigger( 'trx_wcext_action/product_filters_restored', [ this.filters, this.columns, this.paged, this.perPage ] );

				// Apply columns class if restored from URL
				this.applyColumnsClass();
			}
		},


		/**
		 * Load next page and append products to the grid (for Load More / Infinite Scroll).
		 *
		 * @param {function} callback  Called with { success: bool, hasMore: bool } when done.
		 */
		loadMorePage: function( callback ) {
			var self = this;

			if ( self.loading ) {
				if ( callback ) {
					callback( { success: false, hasMore: true } );
				}
				return;
			}

			if ( typeof TRX_WCEXT_STORAGE === 'undefined' ) {
				if ( callback ) {
					callback( { success: false, hasMore: false } );
				}
				return;
			}

			// Check if there are more pages
			var total   = parseInt( self.$grid.attr( 'data-total-products' ) ) || 0;
			var perPage = parseInt( self.$grid.attr( 'data-per-page' ) ) || 12;
			var maxPage = Math.ceil( total / perPage );

			if ( self.paged >= maxPage ) {
				if ( callback ) {
					callback( { success: true, hasMore: false } );
				}
				return;
			}

			self.paged++;
			self.loading = true;

			// Determine if any filter widget wants counts
			var showCounts = false;
			self.filterWidgets.forEach( function( w ) {
				if ( w.$el.data( 'trx-wcext-show-count' ) === 1 || w.$el.data( 'trx-wcext-show-count' ) === '1' ) {
					showCounts = true;
				}
			} );

			var requestData = {
				action:          'trx_wcext_product_grid_filter',
				nonce:           TRX_WCEXT_STORAGE.products_filter_nonce,
				pageID:          self.gridPageID,
				elemID:          self.gridElemID,
				filters:         self.filters,
				brand:           self.getArchiveBrand(),
				catalog_context: self.getCatalogContext(),
				columns:         self.getColumnsForCurrentBreakpoint(),
				per_page:        self.perPage,
				paged:           self.paged,
				show_counts:     showCounts ? 1 : 0
			};

			$.ajax( {
				url:      TRX_WCEXT_STORAGE.ajax_url,
				type:     'POST',
				data:     requestData,
				dataType: 'json',
				success:  function( response ) {
					self.loading = false;

					// Apply column classes
					self.applyColumnsClass();

					if ( response.success && response.data ) {
						// Append products instead of replacing
						self.appendToGrid( response.data );

						// Update data attributes
						if ( typeof response.data.total !== 'undefined' ) {
							self.$grid.data( 'total-products', response.data.total ).attr( 'data-total-products', response.data.total );
						}
						if ( typeof response.data.per_page !== 'undefined' ) {
							self.$grid.data( 'per-page', response.data.per_page ).attr( 'data-per-page', response.data.per_page );
						}
						// Do not update data-first-product for load more / infinite scroll:
						// all products remain visible, so the first product is always #1.

						// Do not update URL with pf_page for load more / infinite scroll:
						// reloading the page at page N would show only page N products
						// with no way to go back to earlier ones.

						// Trigger event
						$( document ).trigger( 'trx_wcext_action/product_filters_updated', [ response.data, self ] );

						// Check if more pages available
						var newTotal   = parseInt( self.$grid.attr( 'data-total-products' ) ) || 0;
						var newPerPage = parseInt( self.$grid.attr( 'data-per-page' ) ) || 12;
						var newMaxPage = Math.ceil( newTotal / newPerPage );
						var hasMore    = self.paged < newMaxPage;

						if ( callback ) {
							callback( { success: true, hasMore: hasMore } );
						}
					} else {
						if ( callback ) {
							callback( { success: false, hasMore: false } );
						}
					}
				},
				error: function() {
					self.loading = false;
					self.paged--;
					if ( callback ) {
						callback( { success: false, hasMore: true } );
					}
				}
			} );
		},


		/**
		 * Append products from AJAX response to the existing grid (for Load More / Infinite Scroll).
		 *
		 * @param {object} data  Response data with html.
		 */
		appendToGrid: function( data ) {
			var self = this;

			if ( ! data.html ) {
				return;
			}

			var $newProducts = $( removeDuplicatedLinks( data.html ) );
			var $currentProducts = self.$grid.find( 'ul.products' );

			if ( $currentProducts.length ) {
				// Extract <li> items from the new <ul> and append them. Category tiles are skipped:
				// they belong to the first page of the listing and are already on screen.
				var $items = ( $newProducts.is( 'ul' ) ? $newProducts.children( 'li' ) : $newProducts.find( 'li.product' ) ).not( '.product-category' );
				$currentProducts.append( $items );

				// Re-init masonry if needed
				if ( self.$grid.hasClass( 'trx-wcext-product-grid-masonry' ) ) {
					$currentProducts.imagesLoaded( function() {
						if ( $currentProducts.data( 'isotope' ) ) {
							$currentProducts.isotope( 'appended', $items ).isotope( 'layout' );
						} else {
							$currentProducts.isotope( {
								itemSelector: 'li.product',
								percentPosition: true,
								layoutMode: 'masonry'
							} );
						}
					} );
				}
			}

			// Update built-in pagination in the grid (hidden but used for state)
			if ( data.pagination !== undefined ) {
				var paginationHtml     = removeDuplicatedLinks( data.pagination );
				var $currentPagination = self.$grid.find( '.trx-wcext-product-grid-pagination' );
				if ( $currentPagination.length ) {
					$currentPagination.replaceWith( paginationHtml );
				} else if ( paginationHtml ) {
					self.$grid.find( '.trx-wcext-product-grid-inner' ).append( paginationHtml );
				}
			}
		},


		/**
		 * Get current filter state (for external access).
		 *
		 * @return {object}
		 */
		getState: function() {
			return {
				filters: $.extend( true, {}, this.filters ),
				columns: this.columns,
				perPage: this.perPage,
				paged:   this.paged,
				loading: this.loading
			};
		}
	};


	// Auto-initialize when document is ready
	$( document ).ready( function() {
		// Small delay to ensure Elementor widgets are rendered
		setTimeout( function() {
			TrxWcextProductFilters.init();

			// Restore state from URL if present
			if ( TrxWcextProductFilters.initialized ) {
				TrxWcextProductFilters.restoreFromUrl();
			}
		}, 100 );

		// Re-apply column class on window resize (breakpoint may change → different column count).
		// Every grid keeps its own column override, so each controller is checked separately.
		var resizeTimer, lastAppliedCols = {};
		$( window ).on( 'resize', function() {
			clearTimeout( resizeTimer );
			resizeTimer = setTimeout( function() {
				if ( ! TrxWcextProductFilters.initialized ) {
					return;
				}

				var controllers = [ TrxWcextProductFilters ],
					secondary   = TrxWcextProductFilters._secondary;

				for ( var gridId in secondary ) {
					if ( secondary.hasOwnProperty( gridId ) ) {
						controllers.push( secondary[ gridId ] );
					}
				}

				controllers.forEach( function( ctrl ) {
					if ( ctrl.columns.index < 0 ) {
						return;
					}
					var key     = String( ctrl.gridElemID ),
						newCols = ctrl.getColumnsForCurrentBreakpoint();
					if ( newCols !== lastAppliedCols[ key ] ) {
						lastAppliedCols[ key ] = newCols;
						ctrl.applyColumnsClass();
					}
				} );
			}, 20 );
		} );
	} );

	// Re-initialize on Elementor frontend init (for editor preview)
	$( window ).on( 'elementor/frontend/init', function() {
		if ( typeof elementorFrontend !== 'undefined' && elementorFrontend.isEditMode() ) {
			elementorFrontend.hooks.addAction( 'frontend/element_ready/global', function() {
				TrxWcextProductFilters.initialized = false;
				TrxWcextProductFilters.init();
			} );
		}
	} );


	// Toggle (collapse/expand) handler for filter widget titles
	$( document ).on( 'click', '.trx-wcext-pf-title-toggle', function( e ) {
		e.preventDefault();
		var $widget    = $( this ).closest( '.trx-wcext-pf-widget' ),
			collapsed  = $widget.hasClass( 'trx-wcext-pf-collapsed' );

		$widget.toggleClass( 'trx-wcext-pf-collapsed' );
		$widget.attr(
			'data-trx-wcext-toggle-state',
			collapsed ? 'expanded' : 'collapsed'
		);
	} );


	// Handle children collapse toggle click
	$( document ).on( 'click', '.trx-wcext-pf-children-toggle', function( e ) {
		e.preventDefault();
		e.stopPropagation();

		var $parent = $( this ).closest( '.trx-wcext-pf-parent' );
		$parent.toggleClass( 'trx-wcext-pf-children-collapsed' );
	} );


	// Handle keyboard activation (Enter / Space) — items are focusable (role="button" tabindex="0").
	// Re-trigger a click on the focused item so the existing click handlers (custom link / list item) run unchanged.
	$( document ).on( 'keydown', '.trx-wcext-pf-title-toggle, .trx-wcext-pf-children-toggle', function( e ) {
		if ( e.which === 13 || e.which === 32 ) {
			e.stopPropagation();
			e.stopImmediatePropagation();
			e.preventDefault();
			$( this ).trigger( 'click' );
		}
	} );

	// Show/hide items with specified keywords ('filter' style)
	$( document ).on( 'keyup', '.trx-wcext-pf-items-filter-text', function(e) {
		var $self = jQuery( this ),
			value = $self.val().toLowerCase(),
			wrap  = $self.parents('.trx-wcext-pf-widget');
		wrap.find('.trx-wcext-pf-item,.trx-wcext-pf-cloud-item').each( function() {
			var $item = jQuery(this);
			$item.toggleClass( 'trx-wcext-pf-items-filter-hidden', value !== '' && ( '' + $item.data( 'value' ) ).toLowerCase().indexOf( value ) === -1 );
		} );
		wrap.find( '.trx-wcext-pf-children' ).each( function() {
			var $block = jQuery(this);
			$block.toggleClass( 'trx-wcext-pf-items-filter-hidden', $block.find('.trx-wcext-pf-item:not(.trx-wcext-pf-items-filter-hidden)').length == 0 );
		} );
		wrap.find( '.trx-wcext-pf-parent' ).each( function() {
			var $block = jQuery(this);
			$block.toggleClass( 'trx-wcext-pf-items-filter-hidden', $block.find('.trx-wcext-pf-item:not(.trx-wcext-pf-items-filter-hidden)').length == 0 );
		} );
	} );

})( jQuery );
