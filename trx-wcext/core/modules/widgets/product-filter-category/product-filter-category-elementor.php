<?php
namespace TrxWcext\Core\Modules\Widgets\ProductFilterCategory;

use TrxWcext\Core\Modules\BaseElementor;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ProductFilterCategoryElementor extends BaseElementor {

	public function __construct() {
		$this->assets['css'] = true;
		$this->assets['js']  = true;
		$this->assets['lib'] = array(
			'css' => array(
				'swiper'                    => true,
				'trx-wcext-product-filters' => true,
			),
			'js'  => array(
				'swiper'                     => true,
				'trx-wcext-product-filters'  => true,
			),
		);
		parent::__construct();
	}
}
