/* global jQuery:false */

( function() {

	"use strict";

	var isEditMode = false;

	/**
	 * Editor only: display the preview block of the specified account page.
	 *
	 * @param {object} $scope    Widget wrapper.
	 * @param {string} page      Endpoint slug of the page to display (see the "data-my-account-page" attribute).
	 * @param {object} $navItem  Menu item to mark as the active one (optional).
	 *
	 * @return {boolean}  false when there is no preview block for the requested page.
	 */
	var showPreviewPage = function( $scope, page, $navItem ) {
		var $content = $scope.find( '.woocommerce-MyAccount-content[data-my-account-page="' + page + '"]' );

		if ( ! $content.length ) {
			return false;
		}

		$content.show().siblings( '.woocommerce-MyAccount-content' ).hide();

		if ( $navItem && $navItem.length ) {
			$navItem.addClass( 'is-active' ).siblings().removeClass( 'is-active' );
		}

		return true;
	};

	var MyAccountHandler = function( $scope, $ ) {
		// Remove all events with the namespace 'trxWcext' to prevent duplicate event handlers in edit mode
		if ( isEditMode ) {
			$scope.off( '.trxWcext' );
		}

		// Get the settings of the current element
		var settings = trx_wcext_elementor_get_settings( $scope );

		// Add animation class to the buttons
		if ( settings && settings.buttons_animation_hover ) {
			$scope.find( '.button' ).addClass( 'elementor-animation-' + settings.buttons_animation_hover );
		}

		// Editor only: switch tabs in the My Account widget when clicking on the menu items in the editor
		if ( isEditMode ) {
			$scope.find( '.woocommerce-MyAccount-navigation-link a' ).on( 'click.trxWcext', function( e ) {
				e.preventDefault();
				var $link = $( this ),
					$li = $link.parent(),
					classes = $li.attr( 'class' );
				if ( classes ) {
					var page = classes.split( ' ' ).find( function( className ) {
						return className.startsWith( 'woocommerce-MyAccount-navigation-link--' );
					} ).replace( 'woocommerce-MyAccount-navigation-link--', '' );
					// Some tabs (for example, added by the Wishlist / Compare modules) have no
					// preview content in the editor - leave the currently displayed tab as is
					showPreviewPage( $scope, page, $li );
				}
				return false;
			} );

			// Editor only: open the order details ("view-order" page) when clicking on the order
			// number or on the "View" button in the orders list. That page has no menu item of
			// its own, so its preview block - rendered by the widget for the most recent order -
			// is not reachable through the navigation, while Elementor blocks the links inside
			// the preview and never lets the browser follow them.
			$scope.find( '.woocommerce-MyAccount-content[data-my-account-page="orders"]' )
				.find( '.woocommerce-orders-table__cell-order-number a, .woocommerce-orders-table__cell-order-actions a.view' )
				.on( 'click.trxWcext', function( e ) {
					e.preventDefault();
					// The "Orders" item stays active, the same way it does in the frontend
					showPreviewPage( $scope, 'view-order', $scope.find( '.woocommerce-MyAccount-navigation-link--orders' ) );
					return false;
				} );
		}
	};

	jQuery( window ).on( 'elementor/frontend/init', function () {
		if ( elementorFrontend.isEditMode() ) {
			isEditMode = true;
		}
		elementorFrontend.hooks.addAction( 'frontend/element_ready/trx-wcext-my-account.default', MyAccountHandler );
	} );

} )();
