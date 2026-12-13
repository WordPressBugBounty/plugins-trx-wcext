<?php
namespace TrxWcext\Core\Modules\Widgets\ProductFilterButton;

use TrxWcext\Plugin;
use TrxWcext\Core\Modules\BaseElementor;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ProductFilterButtonElementor extends BaseElementor {

	public function __construct() {
		$this->assets['css'] = true;
		$this->assets['js']  = true;
		$this->assets['localize'] = array(
			'pfb_breakpoints' => array()
		);
		parent::__construct();
	}

	/**
	 * Load scripts and styles
	 *
	 * @param string $module  Module name to load scripts for
	 * @param string $type    Type of scripts to load
	 */
	public function load_scripts( $module = '', $type = 'all' ) {
		if ( current_action() == 'wp_enqueue_scripts' || $module == $this->module_slug ) {
			$this->assets['localize']['pfb_breakpoints'] = Plugin::instance()->elementor->get_breakpoints();
		}
		parent::load_scripts( $module, $type );
	}
}
