<?php
namespace TrxWcext\Core\Api\Woocommerce\Modules\SingleProductTemplate;

use TrxWcext\Core\Api\Woocommerce\Base;
use TrxWcext\Core\Api\Woocommerce\Modules\WooTemplate\Resolver;
use TrxWcext\Core\Api\Woocommerce\Modules\WooTemplate\MetaBox;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Single Product Template module (Single Product renderer).
 *
 * A thin renderer over the shared WooExt Templates system. It registers the "Single
 * Product" template type and, when a single product page is rendered and a matching
 * woo-template post exists, renders the post's Elementor content instead of the default
 * WooCommerce output.
 *
 * Templates are configured per post (Include/Exclude product categories), not in the
 * plugin options. Resolution: the product's categories are checked (each walking up its
 * parent chain), the first chain hit wins; otherwise the global ("All Products",
 * Include = 'all') template — see {@see Resolver::match_single()}.
 *
 * @since 1.0
 */
class SingleProductTemplate extends Base {

	/**
	 * Template type slug in the WooExt Templates catalog.
	 */
	const TYPE_SLUG = 'single-product';

	/**
	 * Legacy option key (kept as a constant for back-compat references; no longer a
	 * plugin option — Single Product templates are now woo-template posts).
	 */
	const OPTION_KEY = 'single_product_template';

	/**
	 * Add hooks
	 *
	 * @hook action 'trx_wcext_action/hooks'
	 *
	 * @since 1.0
	 * @access public
	 */
	public function hooks() {
		add_filter( 'trx_wcext_filter/woo_template_types', array( $this, 'register_type' ) );
		add_filter( 'template_include', array( $this, 'override_single_product_template' ), 999 );
		add_filter( 'body_class', array( $this, 'add_woocommerce_body_class' ) );
		add_filter( 'trx_wcext_filter/woocommerce_single_product_template_id', array( $this, 'get_single_product_template_id' ) );
	}

	/**
	 * Register the "Single Product" template type.
	 *
	 * @hook filter 'trx_wcext_filter/woo_template_types'
	 *
	 * @param array $types Current type catalog.
	 * @return array
	 *
	 * @since 1.0
	 * @access public
	 */
	public function register_type( $types ) {
		$types[ self::TYPE_SLUG ] = array(
			'slug'                => self::TYPE_SLUG,
			'label'               => __( 'Single Product', 'trx-wcext' ),
			'order'               => 20,
			'use_include_exclude' => true,
			'selection'           => 'auto',
		);
		return $types;
	}

	/**
	 * Add 'woocommerce' class to <body> when editing a Single Product template in Elementor.
	 *
	 * @param array $classes  Current body classes.
	 *
	 * @return array Modified body classes.
	 *
	 * @since 1.0
	 * @access public
	 */
	public function add_woocommerce_body_class( $classes ) {
		if ( ! class_exists( '\Elementor\Plugin' ) ) {
			return $classes;
		}
		if ( ! \Elementor\Plugin::instance()->preview->is_preview_mode() ) {
			return $classes;
		}

		$preview_id = (int) \Elementor\Plugin::instance()->preview->get_post_id();
		if ( $preview_id < 1 ) {
			return $classes;
		}

		if ( self::TYPE_SLUG === (string) get_post_meta( $preview_id, MetaBox::META_TYPE, true )
			&& ! in_array( 'woocommerce', $classes, true ) ) {
			$classes[] = 'woocommerce';
		}

		return $classes;
	}

	/**
	 * Override the single product page template when a custom template page is
	 * configured for the current product.
	 *
	 * @hook 'template_include', 999
	 *
	 * @param string $template  Current template path.
	 *
	 * @return string  Modified or original template path.
	 *
	 * @since 1.0
	 * @access public
	 */
	public function override_single_product_template( $template ) {

		$page_id = $this->get_single_product_template_id();
		if ( $page_id < 1 ) {
			return $template;
		}

		// Verify the page is published
		if ( 'publish' !== get_post_status( $page_id ) ) {
			return $template;
		}

		// Verify Elementor is available and the page has Elementor content
		if ( ! class_exists( '\Elementor\Plugin' )
			|| ! \Elementor\Plugin::instance()->documents->get( $page_id )
		) {
			return $template;
		}

		$custom_template = TRX_WCEXT_DIR . TRX_WCEXT_API_WOOCOMMERCE . 'modules/single-product-template/templates/single-product.php';
		if ( file_exists( $custom_template ) ) {
			return $custom_template;
		}

		return $template;
	}

	/**
	 * Return the template page ID for the current product context.
	 *
	 * @hooked trx_wcext_filter/woocommerce_single_product_template_id
	 *
	 * @param int $id  Current template page ID (default 0).
	 *
	 * @return int Page ID or 0 if no template configured for the current context.
	 */
	public function get_single_product_template_id( $id = 0 ) {
		if ( is_product() ) {
			$id = $this->get_template_page_id( get_queried_object() );
		}
		return $id;
	}

	/**
	 * Get the template page ID for the given product.
	 *
	 * Iterates over the product's categories (walking up each parent chain) looking for
	 * a configured template; if none is found, falls back to the global ("All Products")
	 * template.
	 *
	 * @param \WP_Post|\WC_Product $product  The current product (WP_Post or WC_Product object).
	 *
	 * @return int  Page ID or 0 if not set.
	 *
	 * @since 1.0
	 * @access public
	 */
	public function get_template_page_id( $product ) {
		return (int) Resolver::match_single( $product, self::TYPE_SLUG );
	}

	/**
	 * Get the global ("All Products") Single Product template.
	 *
	 * Used for any product whose categories do not have their own template assigned.
	 *
	 * @return int  Page ID or 0 if not set.
	 *
	 * @since 1.0
	 * @access public
	 */
	public function get_single_product_template_page_id() {
		return (int) Resolver::match_global( self::TYPE_SLUG );
	}
}
