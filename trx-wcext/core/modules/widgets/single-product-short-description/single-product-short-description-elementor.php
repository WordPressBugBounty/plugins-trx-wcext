<?php
namespace TrxWcext\Core\Modules\Widgets\SingleProductShortDescription;

use TrxWcext\Core\Modules\BaseElementor;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

class SingleProductShortDescriptionElementor extends BaseElementor {
	public function __construct() {
		$this->assets['js'] = false;
		parent::__construct();
	}
}
