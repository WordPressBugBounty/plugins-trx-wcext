<?php
namespace TrxWcext\Core\Modules\Widgets\SingleProductPrice;

use TrxWcext\Core\Modules\BaseElementor;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

class SingleProductPriceElementor extends BaseElementor {
	public function __construct() {
		$this->assets['js'] = false;
		parent::__construct();
	}
}
