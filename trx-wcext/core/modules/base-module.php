<?php
namespace TrxWcext\Core\Modules;

use TrxWcext\Core\Modules\Base;


if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

abstract class BaseModule extends Base {

	/**
	 * Builders support to load
	 * 
	 * @access protected
	 * 
	 * @var array $builders
	 */
	protected $builders = array(
		'elementor'
	);

	/**
	 * Holds the object(s) with Builder support.
	 *
	 * @access protected
	 *
	 * @var modules
	 */
	protected $modules = array();

	/**
	 * Create instance of modules for each builder
	 *
	 * @hook action 'trx_wcext_action/load', 2  // Action 2 is used in the parent class Base because all modules are loaded inside priority 1 in the manager
	 *
	 * @since 1.0
	 * @access public
	 */
	public function load() {

		// Don't call a parent method parent::load() to avoid recursive load modules!

		foreach ( $this->builders as $builder ) {
			$module_class = __NAMESPACE__ . '\\Widgets\\' . $this->module_class . '\\' . $this->module_class . ucfirst( $builder );
			if ( class_exists( $module_class ) ) {
				$this->modules[ $builder ] = new $module_class();
			}
		}
	}

	/**
	 * Return a builder module specified by slug
	 *
	 * @return (object)  Builder Module object
	 * 
	 * @since 1.0
	 * @access public
	 */
	public function get_builder( $builder ) {
		return ! empty( $this->modules[ $builder ] ) ? $this->modules[ $builder ] : false;
	}

}
