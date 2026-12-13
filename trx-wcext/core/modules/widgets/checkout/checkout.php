<?php
namespace TrxWcext\Core\Modules\Widgets\Checkout;

use TrxWcext\Plugin;
use TrxWcext\Core\Modules\BaseModule;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

class Checkout extends BaseModule {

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

		add_action( 'wp_ajax_trx_wcext_woocommerce_checkout_login_user', [ $this, 'woocommerce_checkout_login_user' ] );
		add_action( 'wp_ajax_nopriv_trx_wcext_woocommerce_checkout_login_user', [ $this, 'woocommerce_checkout_login_user' ] );
	}

	/**
	 * Woocommerce Checkout Login User. Handle the Ajax call for the custom login form on the Checkout Widget
	 */
	public function woocommerce_checkout_login_user() {
		if ( is_user_logged_in() ) {
			wp_logout();
		}

		$error = false;
		$error_message = '';

		if ( ! wp_verify_nonce( Plugin::instance()->html->get_value_gp( 'nonce' ), 'woocommerce-login' ) ) {
			$error = true;
			$error_message = sprintf(
				// translators: 1: Bold text opening tag, 2: Bold text closing tag.
				esc_html__( '%1$sError:%2$s The security check didn\'t pass. Please reload the page and try again. You may want to try clearing your browser cache as a last attempt.', 'trx-wcext' ),
				'<strong>',
				'</strong>'
			);
		} else {
			$info = array(
				'user_login'    => trim( Plugin::instance()->html->get_value_gp( 'username' ) ),
				'user_password' => Plugin::instance()->html->get_value_gp( 'password' ),
				'remember'      => Plugin::instance()->html->get_value_gp( 'remember' )
			);

			$user_signon = wp_signon( $info, false );

			if ( is_wp_error( $user_signon ) ) {
				$error = true;
				$error_message = $user_signon->get_error_message();
			}
		}

		if ( $error ) {
			wc_add_notice( $error_message, 'error' );
			$response = array(
				'logged_in' => false,
				'message' => wc_print_notices( true )
			);
		} else {
			$response = array( 'logged_in' => true );
		}

		echo wp_json_encode( $response );
		wp_die();
	}
}
