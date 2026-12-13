<?php
namespace TrxWcext\Core\Modules\Widgets\SingleProductAddToCart;

use TrxWcext\Core\Modules\BaseModule;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

class SingleProductAddToCart extends BaseModule {

	/**
	 * Add hooks
	 *
	 * @hook action 'trx_wcext_action/hooks'
	 *
	 * @since 1.0
	 * @access public
	 */
	public function hooks() {
		parent::hooks();

		add_filter( 'woocommerce_add_to_cart_redirect', array( $this, 'buy_now_redirect_to_checkout' ), 9999 );
	}

	/**
	 * Redirect to checkout when "Buy Now" was clicked.
	 *
	 * @param  string $url
	 * @return string
	 */
	public function buy_now_redirect_to_checkout( $url ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( ! empty( $_REQUEST['trx_wcext_buy_now'] ) && function_exists( 'wc_get_checkout_url' ) ) {
			return wc_get_checkout_url();
		}
		return $url;
	}
}
