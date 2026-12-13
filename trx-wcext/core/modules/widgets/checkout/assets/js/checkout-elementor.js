/* global jQuery:false */

( function() {

	"use strict";

	var isEditMode = false;

	var CheckoutHandler = function( $scope, $ ) {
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

		// Add processing class to the form when submit it, in order to show the loader and prevent multiple submits
		function startProcessing( $form ) {
			if ( $form.is( '.processing' ) ) {
				return;
			}
			// .block() is from a jQuery blockUI plugin loaded by WooCommerce
			$form.addClass( 'processing' ).block( {
				message: null,
				overlayCSS: {
					background: '#fff',
					opacity: 0.6
				}
			} );
		}

		// Hide fields
		if ( settings && settings.billing_details_form_fields ) {
			settings.billing_details_form_fields.forEach( function( field ) {
				if ( field.hide_field === 'yes' ) {
					$scope.find( '#' + field.field_key + '_field' ).hide();
					if ( field.field_key === 'billing_address_1' ) {
						$scope.find( '#billing_address_2_field' ).hide();
					}
				}
			} );
		}

		// Open/Close login form
		$scope.on( 'click.trxWcext', '.trx-wcext-show-login', function( e ) {
			e.preventDefault();
			$scope.find( '.trx-wcext-login-form' ).slideToggle();
		} );

		// Login user
		$scope.on( 'click.trxWcext', '.trx-wcext-woocommerce-form-login-submit', function( e ) {
			e.preventDefault();
			loginUser( jQuery( this ) );
		} );

		function loginUser( $loginButton ) {
			var $loginWrapper = $loginButton.closest( '.trx-wcext-checkout-section-woocommerce-login' ),
				$checkoutForm  = $loginWrapper.closest( 'form.woocommerce-checkout' );
			startProcessing( $loginWrapper );
			const data = {
				action: 'trx_wcext_woocommerce_checkout_login_user',
				username: $loginWrapper.find( 'input[name="username"]' ).val(),
				password: $loginWrapper.find( 'input[name="password"]' ).val(),
				nonce:    $loginWrapper.find( 'input[name="woocommerce-login-nonce"] ').val(),
				remember: $loginWrapper.find( 'input#rememberme' ).prop( 'checked' )
			};
			jQuery.ajax( {
				type: 'POST',
				url: TRX_WCEXT_STORAGE['ajax_url' ],
				context: this,
				data,
				success( code ) {
					code = JSON.parse( code );
					$loginWrapper.removeClass( 'processing' ).unblock();
					const messages = jQuery( '.woocommerce-error, .woocommerce-message' );
					messages.remove();
					if ( code.logged_in ) {
						location.reload();
					} else {
						$checkoutForm.before( code.message );
						elementorFrontend.elements.$body.trigger( 'checkout_error', [ code.message ] );
					}
				}
			} );
		}

		// Open/Close Signup and Login form
		$scope.on( 'change.trxWcext', '.woocommerce-account-fields #createaccount', function( e ) {
			if ( jQuery( this ).prop( 'checked' ) ) {
				$scope.find( '.woocommerce-account-fields div.create-account' ).slideDown();
			} else {
				$scope.find( '.woocommerce-account-fields div.create-account' ).slideUp();
			}
		} );

		// Open/Close coupon form
		$scope.on( 'click.trxWcext', '.trx-wcext-coupon-show', function( e ) {
			e.preventDefault();
			$scope.find( '.trx-wcext-coupon-form' ).slideToggle();
		} );

		// Apply coupon
		$scope.on( 'click.trxWcext', '.trx-wcext-apply-coupon', function( e ) {
			e.preventDefault();
			applyCoupon( jQuery( this ));
		} );

		function applyCoupon( $applyButton ) {
			// Variable wc_checkout_params is required to continue
			if ( ! wc_checkout_params ) {
				return;
			}
			var $couponWrapper = $applyButton.closest( '.trx-wcext-coupon-wrapper' ),
				// $couponForm    = $couponWrapper.find( '.trx-wcext-coupon-form' ),
				$checkoutForm  = $couponWrapper.closest( 'form.woocommerce-checkout' );
			startProcessing( $couponWrapper );
			const data = {
				security: wc_checkout_params.apply_coupon_nonce,
				coupon_code: $couponWrapper.find( 'input[name="coupon_code"]' ).val()
			};
			jQuery.ajax( {
				type: 'POST',
				url: wc_checkout_params.wc_ajax_url.toString().replace( '%%endpoint%%', 'apply_coupon' ),
				context: this,
				data,
				success( code ) {
					jQuery( '.woocommerce-error, .woocommerce-message' ).remove();
					$couponWrapper.removeClass( 'processing' ).unblock();
					if ( code.includes( 'woocommerce-error' ) || code.includes( 'does not exist' ) ) {
						jQuery( 'html, body' ).animate( {
							scrollTop: 0
						}, 'fast');
					}
					if ( code ) {
						$checkoutForm.before( code );
						// $couponForm.slideUp();
						elementorFrontend.elements.$body.trigger( 'applied_coupon_in_checkout', [data.coupon_code] );
						elementorFrontend.elements.$body.trigger( 'update_checkout', {
							update_shipping_method: false
						} );
					}
				},
				dataType: 'html'
			} );
		}

		// Open/Close shipping address form
		$scope.on( 'change.trxWcext', '#ship-to-different-address input[type="checkbox"]', function( e ) {
			if ( jQuery( this ).prop( 'checked' ) ) {
				$scope.find( '.shipping_address' ).slideDown();
			} else {
				$scope.find( '.shipping_address' ).slideUp();
			}
		} );

	};

	jQuery( window ).on( 'elementor/frontend/init', function () {
		if ( elementorFrontend.isEditMode() ) {
			isEditMode = true;
		}
		elementorFrontend.hooks.addAction( 'frontend/element_ready/trx-wcext-checkout.default', CheckoutHandler );
	} );

} )();