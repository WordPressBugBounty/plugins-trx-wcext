<?php
namespace TrxWcext\Core\Modules\Widgets\ProductActiveFilters;

use TrxWcext\Core\Modules\BaseElementor;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ProductActiveFiltersElementor extends BaseElementor {

	public function __construct() {
		$this->assets['css'] = true;
		$this->assets['js']  = true;
		// The widget JS talks to the shared product filters controller
		$this->assets['lib'] = array(
			'js' => array(
				'trx-wcext-product-filters' => true,
			),
		);
		parent::__construct();
	}
}
