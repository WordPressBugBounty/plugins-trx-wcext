<?php
namespace TrxWcext\Core\Modules\Widgets\ProductFilterAttribute;

use TrxWcext\Core\Modules\BaseElementor;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ProductFilterAttributeElementor extends BaseElementor {

	public function __construct() {
		$this->assets['css'] = true;
		$this->assets['js']  = true;
		parent::__construct();
	}
}
