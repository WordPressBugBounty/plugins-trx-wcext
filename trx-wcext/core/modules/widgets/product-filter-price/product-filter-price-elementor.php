<?php
namespace TrxWcext\Core\Modules\Widgets\ProductFilterPrice;

use TrxWcext\Core\Modules\BaseElementor;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ProductFilterPriceElementor extends BaseElementor {

	public function __construct() {
		$this->assets['css'] = true;
		$this->assets['js']  = true;
		parent::__construct();
	}
}
