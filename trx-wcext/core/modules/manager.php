<?php
namespace TrxWcext\Core\Modules;

use TrxWcext\Plugin;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

class Manager {

	/**
	 * Modules
	 *
	 * Holds objects of the modules.
	 *
	 * @since 1.0
	 * @access private
	 *
	 * @var modules
	 */
	private $modules = array();

	/**
	 * Class constructor.
	 *
	 * Initializing modules manager.
	 *
	 * @since 1.0
	 * @access public
	 */
	public function __construct() {
		add_action( 'trx_wcext_action/load', array( $this, 'load' ), 1 );	// Priority 1 is used to allow module adds own handler for this action with priority > 1
	}

	/**
	 * Load modules and controls
	 *
	 * Create instance of modules and controls
	 *
	 * @hook action 'trx_wcext_action/load', 1
	 *
	 * @since 1.0
	 * @access public
	 */
	public function load() {
		foreach( $this->get_list_modules() as $slug => $title ) {
			if ( (int) Plugin::instance()->options->get_option( "modules[{$slug}]" ) > 0 ) {
				$class_name = join( '', array_map( 'ucwords', explode( '-', $slug ) ) );
				$class_path = "TrxWcext\\Core\\Modules\\Widgets\\{$class_name}\\{$class_name}";
				$this->modules[ $slug ] = new $class_path();
			}
		}
	}

	/**
	 * Available modules
	 *
	 * Return a list of available modules
	 *
	 * @return (array) list
	 * 
	 * @since 1.0
	 * @access public
	 */
	public function get_list_modules() {
		return array(

					// Product Archive
					"product-grid"                     => __( 'Product Grid', 'trx-wcext' ),
					"product-breadcrumbs"              => __( 'Product Grid Breadcrumbs', 'trx-wcext' ),
					"product-sorting"                  => __( 'Product Grid Sorting', 'trx-wcext' ),
					"product-pagination"               => __( 'Product Grid Pagination', 'trx-wcext' ),
					"product-search"                   => __( 'Product Grid Search', 'trx-wcext' ),
					"product-filter-category"          => __( 'Product Grid Filter: Category', 'trx-wcext' ),
					"product-filter-tag"               => __( 'Product Grid Filter: Tag', 'trx-wcext' ),
					"product-filter-brand"             => __( 'Product Grid Filter: Brand', 'trx-wcext' ),
					"product-filter-attribute"         => __( 'Product Grid Filter: Attribute', 'trx-wcext' ),
					"product-filter-price"             => __( 'Product Grid Filter: Price', 'trx-wcext' ),
					"product-filter-rating"            => __( 'Product Grid Filter: Rating', 'trx-wcext' ),
					"product-filter-stock"             => __( 'Product Grid Filter: Stock Status', 'trx-wcext' ),
					"product-active-filters"           => __( 'Product Grid Active Filters', 'trx-wcext' ),
					"product-showing"                  => __( 'Product Grid Showing', 'trx-wcext' ),
					"product-filter-button"            => __( 'Product Grid Filter: Button', 'trx-wcext' ),

					// Single Product
					"single-product-title"             => __( 'Single Product Title', 'trx-wcext' ),
					"single-product-price"             => __( 'Single Product Price', 'trx-wcext' ),
					"single-product-short-description" => __( 'Single Product Short Description', 'trx-wcext' ),
					"single-product-add-to-cart"       => __( 'Single Product Add to Cart', 'trx-wcext' ),
					"single-product-gallery"           => __( 'Single Product Gallery', 'trx-wcext' ),
					"single-product-rating"            => __( 'Single Product Rating', 'trx-wcext' ),
					"single-product-meta"              => __( 'Single Product Meta', 'trx-wcext' ),
					"single-product-stock"             => __( 'Single Product Stock', 'trx-wcext' ),
					"single-product-sale-badge"        => __( 'Single Product Sale Badge', 'trx-wcext' ),
					"single-product-brand"             => __( 'Single Product Brand', 'trx-wcext' ),
					"single-product-tabs"              => __( 'Single Product Tabs', 'trx-wcext' ),
					"single-product-related"           => __( 'Single Product Related', 'trx-wcext' ),
					"single-product-upsells"           => __( 'Single Product Upsells', 'trx-wcext' ),

					// General Widgets
					"cart"                             => __( 'WooCommerce Cart', 'trx-wcext' ),
					"checkout"                         => __( 'WooCommerce Checkout', 'trx-wcext' ),
					"my-account"                       => __( 'WooCommerce My Account', 'trx-wcext' ),
					"woocommerce-notices"              => __( 'WooCommerce Notices', 'trx-wcext' ),
					"woocommerce-coupon"               => __( 'WooCommerce Coupon', 'trx-wcext' ),
				);
	}

	/**
	 * Return a module specified by slug
	 *
	 * @return (object)  Module object
	 * 
	 * @since 1.0
	 * @access public
	 */
	public function get_module( $slug ) {
		return ! empty( $this->modules[ $slug ] ) ? $this->modules[ $slug ] : false;
	}
}
