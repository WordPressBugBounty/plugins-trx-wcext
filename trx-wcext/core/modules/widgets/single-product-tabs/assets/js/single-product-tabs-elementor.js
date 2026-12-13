( function() {
	"use strict";

	var isEditMode = false;

	// Popup review modal: open trigger, close handlers (overlay click,
	// close button, Escape key). Sticky variant relies on CSS position:
	// sticky and needs no JS.
	var bindReviewPopup = function( $scope, $ ) {
		var $popup = $scope.find( '.trx-wcext-reviews-popup-modal' );
		if ( ! $popup.length ) {
			return;
		}

		var openPopup = function() {
			$popup.addClass( 'is-open' ).attr( 'aria-hidden', 'false' );
			$( 'body' ).addClass( 'trx-wcext-reviews-popup-open' );
		};
		var closePopup = function() {
			$popup.removeClass( 'is-open' ).attr( 'aria-hidden', 'true' );
			$( 'body' ).removeClass( 'trx-wcext-reviews-popup-open' );
		};

		$scope.off( 'click.trx-wcext-reviews-popup' ).on(
			'click.trx-wcext-reviews-popup',
			'.trx-wcext-reviews-popup-trigger',
			function( e ) {
				e.preventDefault();
				openPopup();
			}
		);

		$popup.off( 'click.trx-wcext-reviews-popup' ).on(
			'click.trx-wcext-reviews-popup',
			'[data-popup-close]',
			function( e ) {
				e.preventDefault();
				closePopup();
			}
		);

		$( document ).off( 'keydown.trx-wcext-reviews-popup' ).on(
			'keydown.trx-wcext-reviews-popup',
			function( e ) {
				if ( e.key === 'Escape' && $popup.hasClass( 'is-open' ) ) {
					closePopup();
				}
			}
		);
	};

	var SingleProductTabsHandler = function( $scope, $ ) {
		// Review popup modal — applies regardless of accordion / tabs mode.
		bindReviewPopup( $scope, $ );

		// Accordion mode: bind toggle handlers and skip WC tabs init
		var $accordion = $scope.find( '.trx-wcext-accordion' );
		if ( $accordion.length ) {
			// Sync initial visibility with the .active class so jQuery's slide
			// animations have a consistent inline starting state. Using direct
			// .css('display', ...) (not .show()/.hide()) guarantees the inline
			// value wins over any matching CSS rule — without it, slideUp/Down
			// can no-op when computed display already matches the target state.
			$accordion.find( '.trx-wcext-accordion-item' ).each( function() {
				var $item  = $( this );
				var $panel = $item.children( '.woocommerce-Tabs-panel' );
				$panel.css( 'display', $item.hasClass( 'active' ) ? 'block' : 'none' );
			} );

			// Read the animation duration from the CSS variable set by the
			// widget control. Falls back to 300ms when the variable is unset
			// or unparseable. Supports both ms and s units.
			var getDuration = function() {
				var raw = window.getComputedStyle( $accordion.get( 0 ) )
					.getPropertyValue( '--trx-wcext-accordion-duration' )
					.trim();
				if ( ! raw ) {
					return 300;
				}
				var value = parseFloat( raw );
				if ( isNaN( value ) ) {
					return 300;
				}
				return raw.indexOf( 'ms' ) === -1 && raw.indexOf( 's' ) !== -1 ? value * 1000 : value;
			};

			$accordion.off( 'click.trx-wcext-accordion' ).on(
				'click.trx-wcext-accordion',
				'.trx-wcext-accordion-toggle',
				function( e ) {
					e.preventDefault();
					var $item      = $( this ).closest( '.trx-wcext-accordion-item' );
					var $panel     = $item.children( '.woocommerce-Tabs-panel' );
					var toggleMode = $accordion.data( 'toggle-mode' ) === 'yes';
					var wasActive  = $item.hasClass( 'active' );
					var duration   = getDuration();

					if ( ! toggleMode ) {
						// Single-open mode: collapse other items first
						$accordion
							.find( '.trx-wcext-accordion-item.active' )
							.not( $item )
							.each( function() {
								var $other = $( this );
								$other.removeClass( 'active' );
								$other.children( '.woocommerce-Tabs-panel' ).stop( true, false ).slideUp( duration );
							} );
					}

					if ( wasActive ) {
						$item.removeClass( 'active' );
						$panel.stop( true, false ).slideUp( duration );
					} else {
						$item.addClass( 'active' );
						$panel.stop( true, false ).slideDown( duration );
					}
				}
			);
			return;
		}

		var $tabs = $scope.find( '.woocommerce-tabs' );
		if ( ! $tabs.length ) {
			return;
		}

		// In the editor, reinitialize tab click handlers
		if ( isEditMode ) {
			$scope.find( '.wc-tabs-wrapper, .woocommerce-tabs, #rating' ).trigger( 'init' );
		}

		// WC tabs init: trigger click on first tab to activate it
		$tabs.find( 'ul.tabs li:first a' ).trigger( 'click' );

		return;

		// In the editor, reinitialize tab click handlers
		if ( isEditMode ) {
			$tabs.find( 'ul.tabs li a' ).off( 'click.trx-wcext-tabs' ).on( 'click.trx-wcext-tabs', function( e ) {
				e.preventDefault();
				var $tab    = $( this ),
					$li     = $tab.closest( 'li' ),
					target  = $tab.attr( 'href' );

				$tabs.find( 'ul.tabs li' ).removeClass( 'active' );
				$li.addClass( 'active' );

				$tabs.find( '.woocommerce-Tabs-panel' ).hide();
				$tabs.find( target ).show();
			} );
		}
	};

	jQuery( window ).on( 'elementor/frontend/init', function() {
		if ( elementorFrontend.isEditMode() ) {
			isEditMode = true;
		}
		elementorFrontend.hooks.addAction(
			'frontend/element_ready/trx-wcext-single-product-tabs.default',
			SingleProductTabsHandler
		);
	} );
} )();
