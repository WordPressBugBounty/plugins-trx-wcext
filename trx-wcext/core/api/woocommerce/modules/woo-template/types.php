<?php
namespace TrxWcext\Core\Api\Woocommerce\Modules\WooTemplate;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

/**
 * WooExt Templates type catalog.
 *
 * Central, filterable registry of template types. Each `woo-template` post is
 * classified by a Type (stored in the `_trx_wcext_wt_type` meta) which decides:
 * - how it is resolved for a request (by category, or as a singleton page),
 * - whether the Include/Exclude category controls apply,
 * - and (for singletons) which plugin option holds the chosen post ID.
 *
 * The base catalog owned by the WooExt Templates module is the three page
 * singletons that have no module of their own: Cart, Checkout, My Account.
 * Renderer modules (Shop Page, Single Product, Custom Tab, Size Guide, Wishlist,
 * Compare) add their own type via the `trx_wcext_filter/woo_template_types`
 * filter, so disabling a renderer module also removes its type from every
 * dropdown, list tab and options select.
 *
 * Descriptor shape:
 *   array(
 *       'slug'                => 'cart',          // = meta value = /templates/<slug>/ folder
 *       'label'               => 'Cart',          // human label
 *       'order'               => 30,              // order in dropdowns / list tabs
 *       'use_include_exclude' => false,           // show Include/Exclude + category resolver
 *       'selection'           => 'option',        // 'auto' (context/category) | 'option' (single select)
 *       'option_key'          => 'woo_template_cart', // plugin option for selection='option'
 *       'public_url'          => false,           // singleton accessed by its own top-level URL
 *       'label_meta_key'      => '',              // post-meta key for a frontend "Label" override ('' = none)
 *   )
 *
 * @since 1.0
 */
class Types {

	/**
	 * Filter used to assemble the type catalog.
	 */
	const FILTER = 'trx_wcext_filter/woo_template_types';

	/**
	 * Per-request cache of the assembled catalog.
	 *
	 * @var array<string, array>|null
	 */
	private static $cache = null;

	/**
	 * Base catalog owned by the WooExt Templates module itself.
	 *
	 * @return array<string, array>
	 *
	 * @since 1.0
	 * @access public
	 * @static
	 */
	public static function defaults() {
		return array(
			'cart' => array(
				'slug'                => 'cart',
				'label'               => __( 'Cart', 'trx-wcext' ),
				'order'               => 30,
				'use_include_exclude' => false,
				'selection'           => 'option',
				'option_key'          => 'woo_template_cart',
			),
			'checkout' => array(
				'slug'                => 'checkout',
				'label'               => __( 'Checkout', 'trx-wcext' ),
				'order'               => 40,
				'use_include_exclude' => false,
				'selection'           => 'option',
				'option_key'          => 'woo_template_checkout',
			),
			'my-account' => array(
				'slug'                => 'my-account',
				'label'               => __( 'My Account', 'trx-wcext' ),
				'order'               => 50,
				'use_include_exclude' => false,
				'selection'           => 'option',
				'option_key'          => 'woo_template_my_account',
			),
		);
	}

	/**
	 * Return the full, ordered type catalog (slug => descriptor).
	 *
	 * @return array<string, array>
	 *
	 * @since 1.0
	 * @access public
	 * @static
	 */
	public static function all() {
		if ( null === self::$cache ) {
			$raw = apply_filters( self::FILTER, self::defaults() );
			$types = array();
			if ( is_array( $raw ) ) {
				foreach ( $raw as $slug => $descriptor ) {
					$normalized = self::normalize( $slug, $descriptor );
					if ( null !== $normalized ) {
						$types[ $normalized['slug'] ] = $normalized;
					}
				}
			}
			uasort( $types, function ( $a, $b ) {
				if ( $a['order'] === $b['order'] ) {
					return strcmp( $a['label'], $b['label'] );
				}
				return $a['order'] < $b['order'] ? -1 : 1;
			} );
			self::$cache = $types;
		}
		return self::$cache;
	}

	/**
	 * Reset the per-request cache (mainly for tests / dynamic registration).
	 *
	 * @since 1.0
	 * @access public
	 * @static
	 */
	public static function flush_cache() {
		self::$cache = null;
	}

	/**
	 * Normalize a descriptor, applying defaults and basic validation.
	 *
	 * @param string $slug       Array key from the catalog.
	 * @param mixed  $descriptor Raw descriptor.
	 * @return array|null  Normalized descriptor, or null when invalid.
	 *
	 * @since 1.0
	 * @access private
	 * @static
	 */
	private static function normalize( $slug, $descriptor ) {
		if ( ! is_array( $descriptor ) ) {
			return null;
		}
		$slug = isset( $descriptor['slug'] ) ? sanitize_key( $descriptor['slug'] ) : sanitize_key( $slug );
		if ( '' === $slug ) {
			return null;
		}
		$selection = isset( $descriptor['selection'] ) && 'option' === $descriptor['selection'] ? 'option' : 'auto';
		return array(
			'slug'                => $slug,
			'label'               => isset( $descriptor['label'] ) && '' !== $descriptor['label']
										? (string) $descriptor['label']
										: $slug,
			'order'               => isset( $descriptor['order'] ) ? (int) $descriptor['order'] : 100,
			'use_include_exclude' => ! empty( $descriptor['use_include_exclude'] ),
			'selection'           => $selection,
			'option_key'          => isset( $descriptor['option_key'] ) ? (string) $descriptor['option_key'] : '',
			'public_url'          => ! empty( $descriptor['public_url'] ),
			// Post-meta key holding a frontend "Label" override for this type ('' = no Label field).
			'label_meta_key'      => isset( $descriptor['label_meta_key'] ) ? (string) $descriptor['label_meta_key'] : '',
		);
	}

	/**
	 * Get a single type descriptor.
	 *
	 * @param string $slug Type slug.
	 * @return array|null
	 *
	 * @since 1.0
	 * @access public
	 * @static
	 */
	public static function get( $slug ) {
		$all = self::all();
		return isset( $all[ $slug ] ) ? $all[ $slug ] : null;
	}

	/**
	 * Whether a type slug exists in the catalog.
	 *
	 * @param string $slug Type slug.
	 * @return bool
	 *
	 * @since 1.0
	 * @access public
	 * @static
	 */
	public static function exists( $slug ) {
		$all = self::all();
		return isset( $all[ $slug ] );
	}

	/**
	 * Ordered map of slug => label for every type.
	 *
	 * @return array<string, string>
	 *
	 * @since 1.0
	 * @access public
	 * @static
	 */
	public static function labels() {
		$labels = array();
		foreach ( self::all() as $slug => $descriptor ) {
			$labels[ $slug ] = $descriptor['label'];
		}
		return $labels;
	}

	/**
	 * Whether a type uses the Include/Exclude category controls.
	 *
	 * @param string $slug Type slug.
	 * @return bool
	 *
	 * @since 1.0
	 * @access public
	 * @static
	 */
	public static function uses_include_exclude( $slug ) {
		$type = self::get( $slug );
		return $type ? (bool) $type['use_include_exclude'] : false;
	}

	/**
	 * Return only the singleton ('option'-selected) types.
	 *
	 * @return array<string, array>
	 *
	 * @since 1.0
	 * @access public
	 * @static
	 */
	public static function option_types() {
		$result = array();
		foreach ( self::all() as $slug => $descriptor ) {
			if ( 'option' === $descriptor['selection'] ) {
				$result[ $slug ] = $descriptor;
			}
		}
		return $result;
	}

}
