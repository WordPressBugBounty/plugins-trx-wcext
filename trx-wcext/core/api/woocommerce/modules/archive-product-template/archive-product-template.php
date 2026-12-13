<?php
namespace TrxWcext\Core\Api\Woocommerce\Modules\ArchiveProductTemplate;

use TrxWcext\Plugin;
use TrxWcext\Core\Api\Woocommerce\Base;
use TrxWcext\Core\Api\Woocommerce\Modules\WooTemplate\Resolver;
use TrxWcext\Core\Api\Woocommerce\Modules\WooTemplate\MetaBox;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Archive Product Template module (Shop Page renderer).
 *
 * A thin renderer over the shared WooExt Templates system. It registers the "Shop Page"
 * template type and, when a product archive page (shop, category, tag) is rendered and a
 * matching woo-template post of that type exists, renders the post's Elementor content
 * instead of the default WooCommerce output.
 *
 * Templates are configured per post (Include/Exclude product categories), not in the
 * plugin options. Category resolution: the queried category's chain (self → parents) is
 * searched first, then the global ("All Products", Include = 'all') template — see
 * {@see Resolver::match_archive()}.
 *
 * @since 1.0
 */
class ArchiveProductTemplate extends Base {

	/**
	 * Template type slug in the WooExt Templates catalog.
	 */
	const TYPE_SLUG = 'shop-page';

	/**
	 * Legacy option key (kept as a constant for back-compat references; no longer a
	 * plugin option — Shop Page templates are now woo-template posts).
	 */
	const OPTION_KEY = 'archive_product_template';

	/**
	 * Stored original WooCommerce archive query.
	 *
	 * Saved before Elementor renders the template page content,
	 * so that Product Grid widgets with "Main Query" source can use it.
	 *
	 * @since 1.0
	 * @access private
	 *
	 * @var \WP_Query|null
	 */
	private static $original_query = null;

	/**
	 * Store the original WooCommerce archive query.
	 *
	 * @param \WP_Query $query  The original query to store.
	 *
	 * @since 1.0
	 * @access public
	 */
	public static function store_original_query( $query ) {
		self::$original_query = $query;
	}

	/**
	 * Get the stored original WooCommerce archive query.
	 *
	 * @return \WP_Query|null  The stored query or null.
	 *
	 * @since 1.0
	 * @access public
	 */
	public static function get_original_query() {
		return self::$original_query;
	}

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
		add_filter( 'template_include', array( $this, 'override_archive_template' ), 999 );
		add_filter( 'body_class', array( $this, 'add_woocommerce_body_class' ) );
		add_filter( 'trx_wcext_filter/woocommerce_archive_template_id', array( $this, 'get_archive_template_id' ) );
	}

	/**
	 * Register the "Shop Page" template type.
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
			'label'               => __( 'Shop Page', 'trx-wcext' ),
			'order'               => 10,
			'use_include_exclude' => true,
			'selection'           => 'auto',
		);
		return $types;
	}

	/**
	 * Add 'woocommerce' class to <body> when editing a Shop Page template in Elementor.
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
	 * Override the default WooCommerce archive template (shop, category, tag)
	 * when a custom template page is configured for the current context.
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
	public function override_archive_template( $template ) {
		$page_id = $this->get_archive_template_id();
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

		$custom_template = TRX_WCEXT_DIR . TRX_WCEXT_API_WOOCOMMERCE . 'modules/archive-product-template/templates/archive-product.php';
		if ( file_exists( $custom_template ) ) {
			return $custom_template;
		}

		return $template;
	}

	/**
	 * Return the template page ID for the current archive context.
	 *
	 * @hooked trx_wcext_filter/woocommerce_archive_template_id
	 *
	 * @param int $id  Current template page ID (default 0). Ignored if the current context is a product category, shop, or product tag page; otherwise returned as-is.
	 *
	 * @return int Page ID or 0 if no template configured for the current context.
	 */
	public function get_archive_template_id( $id = 0 ) {
		if ( is_product_category() ) {
			$id = $this->get_template_page_id( get_queried_object() );
		} else if ( is_shop() || is_product_tag() ) {
			$id = $this->get_archive_template_page_id();
		}
		return $id;
	}

	/**
	 * Get the template page ID for the given product category.
	 *
	 * Walks up the category parent chain looking for a configured template;
	 * if none is found, falls back to the global ("All Products") template.
	 *
	 * @param \WP_Term $cat  The current product category term object.
	 *
	 * @return int  Page ID or 0 if not set.
	 *
	 * @since 1.0
	 * @access public
	 */
	public function get_template_page_id( $cat ) {
		return (int) Resolver::match_archive( $cat, self::TYPE_SLUG );
	}

	/**
	 * Get the global ("All Products") Shop Page template.
	 *
	 * Used for the shop page, product tag pages, and any category that does not have
	 * its own template assigned.
	 *
	 * @return int  Page ID or 0 if not set.
	 *
	 * @since 1.0
	 * @access public
	 */
	public function get_archive_template_page_id() {
		return (int) Resolver::match_global( self::TYPE_SLUG );
	}
}
