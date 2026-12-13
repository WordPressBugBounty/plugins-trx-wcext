<?php
/**
 * Base class for the field types
 *
 * @package ThemeREX Woocommerce Extension
 * @since v1.0
 */

namespace TrxWcext\Core\Api\Elementor;

use TrxWcext\Core\Api\Elementor\Base;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class BaseType extends Base {

	/**
	 * Get the name of the module
	 *
	 * @return string  The name of the module.
	 */
	public function get_name() {}

	/**
	 * Gets autocomplete values
	 *
	 * @return array  Autocomplete values.
	 */
	protected function get_autocomplete_values( array $data ) {}

	/**
	 * Gets control values titles
	 *
	 * @return array  Control values titles.
	 */
	protected function get_value_titles( array $request ) {}
}
