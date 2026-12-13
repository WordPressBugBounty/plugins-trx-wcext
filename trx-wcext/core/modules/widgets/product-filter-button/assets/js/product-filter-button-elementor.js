/**
 * Product Filter Button - Off-canvas toggle for filter widgets
 */
(function( $ ) {
	'use strict';

	var instances = [];

	function TrxWcextPfb( wrapper ) {
		this.wrapper        = wrapper;
		this.$wrapper       = $( wrapper );
		this.$widget        = this.$wrapper.closest( '.elementor-widget' );
		this.widgetId       = this.$wrapper.data( 'trx-wcext-pfb-id' );
		this.selector       = this.$wrapper.data( 'trx-wcext-pfb-container' );
		this.breakpoint     = parseInt( this.$wrapper.data( 'trx-wcext-pfb-breakpoint' ), 10 ) || 1279;
		this.position       = this.$wrapper.data( 'trx-wcext-pfb-position' ) || 'left';
		this.showClose      = this.$wrapper.data( 'trx-wcext-pfb-show-close' ) !== 0;
		this.showResults    = this.$wrapper.data( 'trx-wcext-pfb-show-results' ) === 1;
		this.showResultsCounter = this.$wrapper.data( 'trx-wcext-pfb-show-results-counter' ) === 1;
		this.showResultsText = this.$wrapper.data( 'trx-wcext-pfb-show-results-text' ) || 'Show Results (%d)';
		this.$container     = null;
		this.$overlay       = null;
		this.$close         = null;
		this.$showResults   = null;
		this.$button        = this.$wrapper.find( '.trx-wcext-pfb-button' );
		this.isOpen         = false;
		this.mql            = null;

		this.init();
	}

	TrxWcextPfb.prototype.init = function() {
		if ( ! this.selector ) {
			return;
		}

		this.$container = $( this.selector ).first();
		if ( ! this.$container.length ) {
			return;
		}

		// Mark the container with the owner widget ID
		this.$container.attr( 'data-trx-wcext-pfb-owner', this.widgetId );

		// Create overlay
		this.$overlay = $( '<div class="trx-wcext-pfb-overlay" data-trx-wcext-pfb-owner="' + this.widgetId + '"></div>' );
		$( 'body' ).append( this.$overlay );

		// Create close button (if enabled)
		if ( this.showClose ) {
			var closeIconHtml = '';
			var $tpl = this.$wrapper.find( '.trx-wcext-pfb-close-icon-tpl' );
			if ( $tpl.length ) {
				closeIconHtml = $tpl.html();
			}
			this.$close = $( '<span class="trx-wcext-pfb-close" tabindex="0" aria-label="Close"></span>' );
			if ( closeIconHtml ) {
				this.$close.addClass( 'trx-wcext-pfb-close-custom-icon' ).html( closeIconHtml );
			}
			this.$container.prepend( this.$close );
		}

		// Create "Show Results" button (if enabled)
		if ( this.showResults ) {
			this.$showResults = $( '<span class="trx-wcext-pfb-show-results" tabindex="0" role="button"></span>' );
			this.$container.append( this.$showResults );
			this.updateShowResultsText();
		}

		this.bindEvents();
		this.setupResponsive();
	};

	TrxWcextPfb.prototype.bindEvents = function() {
		var self = this;

		this.$button.on( 'click.trx-wcext-pfb', function( e ) {
			e.preventDefault();
			self.open();
		});

		if ( this.$close ) {
			this.$close.on( 'click.trx-wcext-pfb', function( e ) {
				e.preventDefault();
				self.close();
			});
		}

		this.$overlay.on( 'click.trx-wcext-pfb', function() {
			self.close();
		});

		if ( this.$showResults ) {
			this.$showResults.on( 'click.trx-wcext-pfb', function( e ) {
				e.preventDefault();
				self.close();
			});
		}

		$( document ).on( 'keydown.trx-wcext-pfb-' + this.widgetId, function( e ) {
			if ( e.key === 'Escape' && self.isOpen ) {
				self.close();
			}
		});

		// Listen for filter updates to refresh the counter
		if ( this.showResults && this.showResultsCounter ) {
			$( document ).on( 'trx_wcext_action/product_filters_updated.trx-wcext-pfb-' + this.widgetId, function( e, data, controller ) {
				// The counter tracks the main grid — skip the totals of the other grids on the page
				if ( controller && controller.isSecondary ) {
					return;
				}
				if ( data && typeof data.total !== 'undefined' ) {
					self.updateShowResultsText( data.total );
				}
			});
		}
	};

	TrxWcextPfb.prototype.setupResponsive = function() {
		var self = this;

		// Use matchMedia for responsive behavior
		this.mql = window.matchMedia( '(max-width: ' + this.breakpoint + 'px)' );

		var handler = function( e ) {
			if ( e.matches ) {
				// Hide the container initially to prevent flash of content on small screens when window is resized from large to small
				self.$container.addClass( 'trx-wcext-invisible' );
				setTimeout( function() {
					self.$container.removeClass( 'trx-wcext-invisible' );
				}, 500 );
				self.enableOffcanvas();
			} else {
				self.disableOffcanvas();
				self.$container.removeClass( 'trx-wcext-invisible' );
			}
		};

		// Modern browsers
		if ( this.mql.addEventListener ) {
			this.mql.addEventListener( 'change', handler );
		} else {
			this.mql.addListener( handler );
		}

		// Initial check
		handler( this.mql );
	};

	TrxWcextPfb.prototype.enableOffcanvas = function() {
		this.$wrapper.addClass( 'trx-wcext-pfb-visible' );
		this.$widget.removeClass( 'trx-wcext-hidden' );
		this.$container.addClass( 'trx-wcext-pfb-offcanvas' );
		this.$container.addClass( 'trx-wcext-pfb-position-' + this.position );
		if ( this.$close ) {
			this.$close.show();
		}
		if ( this.$showResults ) {
			this.$showResults.show();
			this.$container.addClass( 'trx-wcext-pfb-has-show-results' );
		}
	};

	TrxWcextPfb.prototype.disableOffcanvas = function() {
		this.close();
		this.$wrapper.removeClass( 'trx-wcext-pfb-visible' );
		this.$widget.addClass( 'trx-wcext-hidden' );
		this.$container.removeClass( 'trx-wcext-pfb-offcanvas trx-wcext-pfb-position-left trx-wcext-pfb-position-right trx-wcext-pfb-active trx-wcext-pfb-has-show-results' );
		if ( this.$close ) {
			this.$close.hide();
		}
		if ( this.$showResults ) {
			this.$showResults.hide();
		}
	};

	TrxWcextPfb.prototype.open = function() {
		if ( this.isOpen ) {
			return;
		}
		this.isOpen = true;

		this.$container.addClass( 'trx-wcext-pfb-active' );
		this.$overlay.addClass( 'trx-wcext-pfb-active' );
		this.$wrapper.addClass( 'trx-wcext-pfb-active' );
		this.$button.attr( 'aria-expanded', 'true' );
		$( 'body' ).addClass( 'trx-wcext-pfb-body-lock' );
	};

	TrxWcextPfb.prototype.close = function() {
		if ( ! this.isOpen ) {
			return;
		}
		this.isOpen = false;

		this.$container.removeClass( 'trx-wcext-pfb-active' );
		this.$overlay.removeClass( 'trx-wcext-pfb-active' );
		this.$wrapper.removeClass( 'trx-wcext-pfb-active' );
		this.$button.attr( 'aria-expanded', 'false' );
		$( 'body' ).removeClass( 'trx-wcext-pfb-body-lock' );
	};

	/**
	 * Update the "Show Results" button text with the current product count.
	 *
	 * @param {number|undefined} total - Product count. If undefined, read from grid data attributes.
	 */
	TrxWcextPfb.prototype.updateShowResultsText = function( total ) {
		if ( ! this.$showResults ) {
			return;
		}

		var text = this.showResultsText;

		if ( this.showResultsCounter ) {
			if ( typeof total === 'undefined' ) {
				// Read from the product grid data attributes
				var $grid = $( '.trx-wcext-product-grid' ).first();
				total = $grid.length ? parseInt( $grid.data( 'total-products' ), 10 ) || 0 : 0;
			}
			text = text.replace( '%d', total );
		} else {
			// Remove %d placeholder if counter is disabled
			text = text.replace( /\s*\(?%d\)?\s*/g, '' ).trim();
		}

		this.$showResults.text( text );
	};

	TrxWcextPfb.prototype.destroy = function() {
		this.close();
		this.$button.off( '.trx-wcext-pfb' );
		$( document ).off( 'keydown.trx-wcext-pfb-' + this.widgetId );
		$( document ).off( 'trx_wcext_action/product_filters_updated.trx-wcext-pfb-' + this.widgetId );
		if ( this.$overlay ) {
			this.$overlay.off( '.trx-wcext-pfb' ).remove();
		}
		if ( this.$close ) {
			this.$close.off( '.trx-wcext-pfb' ).remove();
		}
		if ( this.$showResults ) {
			this.$showResults.off( '.trx-wcext-pfb' ).remove();
		}
		if ( this.$container ) {
			this.$container.removeClass( 'trx-wcext-pfb-offcanvas trx-wcext-pfb-position-left trx-wcext-pfb-position-right trx-wcext-pfb-active trx-wcext-pfb-has-show-results' );
			this.$container.removeAttr( 'data-trx-wcext-pfb-owner' );
		}
		this.$wrapper.removeClass( 'trx-wcext-pfb-visible trx-wcext-pfb-active' );
		this.$widget.removeClass( 'trx-wcext-hidden' );
	};

	// Initialize
	function initPfb() {
		// Destroy existing instances
		for ( var i = 0; i < instances.length; i++ ) {
			instances[ i ].destroy();
		}
		instances = [];

		$( '.trx-wcext-pfb-wrapper' ).each( function() {
			instances.push( new TrxWcextPfb( this ) );
		});
	}

	// DOM ready
	$( function() {
		initPfb();
	});

	// Elementor frontend support - re-init when widget is loaded in editor
	$( window ).on( 'elementor/frontend/init', function() {
		if ( typeof elementorFrontend !== 'undefined' && typeof elementorFrontend.hooks !== 'undefined' ) {
			elementorFrontend.hooks.addAction( 'frontend/element_ready/trx-wcext-product-filter-button.default', function( $scope ) {
				initPfb();
			});
		}
	});

})( jQuery );
