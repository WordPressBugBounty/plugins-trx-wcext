<?php
namespace TrxWcext\Core\Api\Woocommerce\Modules\WooTemplate;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

/**
 * Page override for singleton WooCommerce pages.
 *
 * When a Cart / Checkout / My Account template is selected in the plugin options, this
 * replaces the default WooCommerce page output with the chosen woo-template post's
 * Elementor content (the post is expected to contain the matching Cart / Checkout /
 * My Account widget). Checkout endpoints (order-received / order-pay) are left untouched;
 * the My Account page is overridden for all of its endpoints because the My Account
 * widget renders them.
 *
 * @since 1.0
 */
class PageOverride {

	/**
	 * Resolved override post ID for the current request (set during template_include),
	 * read by the page-override template.
	 *
	 * @var int
	 */
	private static $resolved_post_id = 0;

	/**
	 * Constructor — register hooks.
	 *
	 * @since 1.0
	 * @access public
	 */
	public function __construct() {
		add_filter( 'template_include', array( $this, 'override_template' ), 999 );
		add_filter( 'body_class', array( $this, 'add_woocommerce_body_class' ) );
		add_filter( 'trx_wcext_filter/woocommerce_singleton_template_id', array( $this, 'get_singleton_template_id' ) );
	}

	/**
	 * Resolve the template type slug for the current WooCommerce page context.
	 *
	 * @return string  'cart' | 'checkout' | 'my-account' | ''.
	 *
	 * @since 1.0
	 * @access private
	 */
	private function get_context_type() {
		if ( function_exists( 'is_cart' ) && is_cart() ) {
			return 'cart';
		}
		if ( function_exists( 'is_checkout' ) && is_checkout()
			&& ! ( function_exists( 'is_wc_endpoint_url' ) && is_wc_endpoint_url() ) ) {
			return 'checkout';
		}
		if ( function_exists( 'is_account_page' ) && is_account_page() ) {
			return 'my-account';
		}
		return '';
	}

	/**
	 * Override the WooCommerce page template when a matching template is configured.
	 *
	 * @hook filter 'template_include', 999
	 *
	 * @param string $template Current template path.
	 * @return string
	 *
	 * @since 1.0
	 * @access public
	 */
	public function override_template( $template ) {
		$post_id = $this->get_singleton_template_id();
		if ( $post_id < 1 ) {
			return $template;
		}

		// Need Elementor with an actual document for this post.
		if ( ! class_exists( '\\Elementor\\Plugin' )
			|| ! \Elementor\Plugin::instance()->documents->get( $post_id ) ) {
			return $template;
		}

		$custom = TRX_WCEXT_DIR . TRX_WCEXT_API_WOOCOMMERCE . 'modules/woo-template/templates/page-override.php';
		if ( ! file_exists( $custom ) ) {
			return $template;
		}

		self::$resolved_post_id = $post_id;
		return $custom;
	}

	/**
	 * Return the singleton template post ID configured for the current WooCommerce page
	 * context (Cart / Checkout / My Account).
	 *
	 * Mirrors the resolution used by {@see self::override_template()} but without the
	 * Elementor-document check, so it answers "is a template configured for this page",
	 * not "will it render". Relies on WooCommerce conditional tags, which are only
	 * reliable once the main query has been parsed.
	 *
	 * @hooked trx_wcext_filter/woocommerce_singleton_template_id
	 *
	 * @param int $id  Incoming template page ID (default 0). Returned as-is when the
	 *                 current context is not a Cart/Checkout/My-Account page with a
	 *                 configured template.
	 *
	 * @return int  Published woo-template post ID, or the incoming $id.
	 *
	 * @since 1.0
	 * @access public
	 */
	public function get_singleton_template_id( $id = 0 ) {
		$type = $this->get_context_type();
		if ( '' === $type ) {
			return $id;
		}
		$post_id = (int) Resolver::option_singleton( $type );
		return $post_id > 0 ? $post_id : $id;
	}

	/**
	 * Resolved override post ID for the current request.
	 *
	 * @return int
	 *
	 * @since 1.0
	 * @access public
	 * @static
	 */
	public static function get_resolved_post_id() {
		return (int) self::$resolved_post_id;
	}

	/**
	 * Add the 'woocommerce' body class when editing a Cart/Checkout/My-Account template
	 * in Elementor's preview, so WooCommerce styles apply during authoring.
	 *
	 * @hook filter 'body_class'
	 *
	 * @param array $classes Current body classes.
	 * @return array
	 *
	 * @since 1.0
	 * @access public
	 */
	public function add_woocommerce_body_class( $classes ) {
		if ( ! class_exists( '\\Elementor\\Plugin' ) ) {
			return $classes;
		}
		if ( ! \Elementor\Plugin::instance()->preview->is_preview_mode() ) {
			return $classes;
		}
		$preview_id = (int) \Elementor\Plugin::instance()->preview->get_post_id();
		if ( $preview_id < 1 ) {
			return $classes;
		}
		$type = (string) get_post_meta( $preview_id, MetaBox::META_TYPE, true );
		if ( in_array( $type, Options::OWNED_TYPES, true ) && ! in_array( 'woocommerce', $classes, true ) ) {
			$classes[] = 'woocommerce';
		}
		return $classes;
	}

}
