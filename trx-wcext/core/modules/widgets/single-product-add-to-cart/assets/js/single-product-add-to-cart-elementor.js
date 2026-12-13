( function() {
	"use strict";

	var SingleProductAddToCartHandler = function( $scope, $ ) {
		var $form = $scope.find( '.variations_form' );
		if ( $form.length ) {
			$form.wc_variation_form();
		}

		// Show price on the Add to Cart button for variable products: react to
		// variation selection and update the button text using the configured mask.
		var $wrapper = $scope.find( '.trx-wcext-single-product-add-to-cart' );
		if ( $wrapper.length && '1' === String( $wrapper.attr( 'data-trx-wcext-show-price' ) ) && $form.length ) {
			var priceMask = $wrapper.attr( 'data-trx-wcext-price-mask' ) || ' - %s';
			var baseText  = $wrapper.attr( 'data-trx-wcext-base-text' ) || '';
			var $atc      = $form.find( '.single_add_to_cart_button' ).first();

			var updateButtonText = function( priceHtml ) {
				var priceText = '';
				if ( priceHtml ) {
					var $tmp = $( '<div>' ).html( priceHtml );
					// On sale WooCommerce wraps the current price in <ins>; pick its
					// .woocommerce-Price-amount to avoid screen-reader text bleeding in.
					var $ins    = $tmp.find( 'ins' ).last();
					var $source = $ins.length ? $ins : $tmp;
					var $amount = $source.find( '.woocommerce-Price-amount' ).last();
					if ( ! $amount.length ) {
						$amount = $source;
						$amount.find( '.screen-reader-text, del' ).remove();
					}
					priceText = $amount.text().replace( /\s+/g, ' ' ).trim();
				}
				if ( priceText ) {
					$atc.text( baseText + priceMask.replace( '%s', priceText ) );
				} else {
					$atc.text( baseText );
				}
			};

			$form.on( 'found_variation.trx_wcext', function( e, variation ) {
				updateButtonText( variation && variation.price_html ? variation.price_html : '' );
			} );

			$form.on( 'reset_data.trx_wcext hide_variation.trx_wcext', function() {
				$atc.text( baseText );
			} );
		}

		// "Buy Now": post the cart form straight to the checkout URL so we land
		// on checkout even if the server-side redirect filter is short-circuited.
		// We use a native click on the standard submit button to keep variation
		// validation and any other handlers intact.
		$scope.find( '.trx-wcext-buy-now-button' ).on( 'click', function( e ) {
			var $button = $( this );
			var $cartForm = $button.closest( 'form.cart' );

			if ( ! $cartForm.length ) {
				return;
			}

			e.preventDefault();

			var checkoutUrl = $button.data( 'trx-wcext-checkout-url' );
			if ( checkoutUrl ) {
				$cartForm.attr( 'action', checkoutUrl );
			}

			var $flag = $cartForm.find( 'input[name="trx_wcext_buy_now"]' );
			if ( ! $flag.length ) {
				$flag = $( '<input type="hidden" name="trx_wcext_buy_now" value="1">' );
				$cartForm.append( $flag );
			} else {
				$flag.val( '1' );
			}

			var $atc = $cartForm.find( '.single_add_to_cart_button' ).first();
			if ( $atc.length && $atc[ 0 ] && ! $atc.is( ':disabled' ) && ! $atc.hasClass( 'disabled' ) ) {
				// Native DOM click triggers handlers AND the default form submission.
				$atc[ 0 ].click();
			} else if ( $cartForm[ 0 ] ) {
				$cartForm[ 0 ].submit();
			}
		} );
	};

	jQuery( window ).on( 'elementor/frontend/init', function() {
		elementorFrontend.hooks.addAction(
			'frontend/element_ready/trx-wcext-single-product-add-to-cart.default',
			SingleProductAddToCartHandler
		);
	} );
} )();
