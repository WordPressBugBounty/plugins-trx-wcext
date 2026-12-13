<?php
/**
 * Transition Control Module
 *
 * @package ThemeREX Woocommerce Extension
 * @since v1.0
 */

namespace TrxWcext\Core\Api\Elementor\Controls\Transition;

use TrxWcext\Core\Api\Elementor\BaseControl;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Transition Control module
 */
class Transition extends BaseControl {

	/**
	 * Get the name of the module
	 *
	 * @return string  The name of the module.
	 */
	public function get_name() {
		return 'transition-control';
	}

	/**
	 * Get the type of the control
	 *
	 * @return string  The type of the control: control | group
	 */
	public function get_type() {
		return 'group';
	}

}
