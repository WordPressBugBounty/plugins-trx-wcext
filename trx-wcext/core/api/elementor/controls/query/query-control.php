<?php
/**
 * Query Control
 *
 * @package ThemeREX Woocommerce Extension
 * @since v1.0
 */

namespace TrxWcext\Core\Api\Elementor\Controls\Query;

use \Elementor\Control_Select2;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * A control for querying posts, terms, users, etc.
 */
class QueryControl extends Control_Select2 {

	/**
	 * Retrieve the control type, in this case `trx-wcext-query`.
	 *
	 * @return string  Control type.
	 */
	public function get_type() {
		return 'trx-wcext-query';
	}
}