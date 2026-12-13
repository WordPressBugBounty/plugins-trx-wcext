<?php
namespace TrxWcext\Core\Api\Woocommerce\Modules\WooTemplate;

use TrxWcext\Plugin;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

/**
 * Shared WooExt Templates resolver.
 *
 * One matching service for every template Type. Renderer modules call the method that
 * fits their resolution model:
 *
 * - {@see self::match_archive()} / {@see self::match_single()} — page-level types
 *   (Shop Page, Single Product): return ONE post via most-specific category +
 *   parent-chain fallback + global ("All Products") template.
 * - {@see self::match_tabs()} — multi-match types (Custom Tab, Size Guide): return EVERY
 *   post whose Include/Exclude rules match the product's categories (incl. ancestors),
 *   ordered by menu_order.
 * - {@see self::option_singleton()} — singleton page types (Cart, Checkout, My Account,
 *   Wishlist, Compare): return the post chosen in the matching plugin option.
 *
 * All queries are per-request cached. The matching predicates mirror the archive/single
 * template logic.
 *
 * @since 1.0
 */
class Resolver {

	/**
	 * Per-request cache of published post IDs per type slug.
	 *
	 * @var array<string, int[]>
	 */
	private static $posts_cache = array();

	/**
	 * Per-request cache of match_tabs() results, keyed "slug|product_id".
	 *
	 * @var array<string, int[]>
	 */
	private static $tabs_cache = array();

	/**
	 * Reset all per-request caches.
	 *
	 * @since 1.0
	 * @access public
	 * @static
	 */
	public static function flush_cache() {
		self::$posts_cache = array();
		self::$tabs_cache  = array();
	}

	/**
	 * Published woo-template post IDs of a Type, ordered menu_order ASC, date DESC.
	 *
	 * @param string $slug Type slug.
	 * @return int[]
	 *
	 * @since 1.0
	 * @access public
	 * @static
	 */
	public static function posts_of_type( $slug ) {
		$slug = sanitize_key( $slug );
		if ( '' === $slug ) {
			return array();
		}
		if ( isset( self::$posts_cache[ $slug ] ) ) {
			return self::$posts_cache[ $slug ];
		}
		$ids = get_posts( array(
			'post_type'        => PostType::POST_TYPE,
			'post_status'      => 'publish',
			'posts_per_page'   => -1,
			'orderby'          => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
			'fields'           => 'ids',
			'suppress_filters' => false,
			'meta_query'       => array(
				array(
					'key'   => MetaBox::META_TYPE,
					'value' => $slug,
				),
			),
		) );
		$ids = array_map( 'intval', (array) $ids );
		self::$posts_cache[ $slug ] = $ids;
		return $ids;
	}

	/**
	 * Resolve a single page-level template for a product (Single Product).
	 *
	 * Iterates the product's categories; the first whose chain (self → parents) has a
	 * template wins. Falls back to the global ("All Products") template. Exclude is always
	 * evaluated against the product's full category set (own categories + their ancestors),
	 * so a template is skipped whenever the product belongs to any excluded category — even
	 * when the Include match happened on an ancestor category.
	 *
	 * @param \WC_Product|\WP_Post|int $product Product object or ID.
	 * @param string                   $slug    Type slug.
	 * @return int  Post ID, or 0 when nothing matches.
	 *
	 * @since 1.0
	 * @access public
	 * @static
	 */
	public static function match_single( $product, $slug ) {
		$product_id = self::resolve_product_id( $product );
		if ( $product_id <= 0 ) {
			return self::match_global( $slug );
		}
		$product_cats = self::product_category_ids( $product_id );
		$terms        = get_the_terms( $product_id, 'product_cat' );
		if ( $terms && ! is_wp_error( $terms ) ) {
			foreach ( $terms as $term ) {
				$hit = self::category_chain_match( (int) $term->term_id, $slug, $product_cats );
				if ( $hit > 0 ) {
					return $hit;
				}
			}
		}
		return self::match_global( $slug, $product_cats );
	}

	/**
	 * Resolve a single page-level template for an archive context (Shop Page).
	 *
	 * For a product category: walk self → parents for a template, else the global one.
	 * For shop / tag (no category): the global template. As in {@see self::match_single()},
	 * Exclude is evaluated against the queried category's full chain (self + ancestors), so a
	 * template that excludes the queried category is skipped even when Include matched on an
	 * ancestor.
	 *
	 * @param \WP_Term|int|null $category Queried product category (or null/0 for shop/tag).
	 * @param string            $slug     Type slug.
	 * @return int  Post ID, or 0 when nothing matches.
	 *
	 * @since 1.0
	 * @access public
	 * @static
	 */
	public static function match_archive( $category, $slug ) {
		$cat_id = 0;
		if ( is_object( $category ) && isset( $category->term_id ) ) {
			$cat_id = (int) $category->term_id;
		} elseif ( is_numeric( $category ) ) {
			$cat_id = (int) $category;
		}
		if ( $cat_id > 0 ) {
			$context_cats = self::category_and_ancestors( $cat_id );
			$hit          = self::category_chain_match( $cat_id, $slug, $context_cats );
			if ( $hit > 0 ) {
				return $hit;
			}
			return self::match_global( $slug, $context_cats );
		}
		return self::match_global( $slug );
	}

	/**
	 * Resolve the global ("All Products", Include contains 'all') template of a Type.
	 *
	 * When a context category set is supplied (the current product's / archive's categories,
	 * with ancestors), a global template whose Exclude intersects that set is skipped — so an
	 * "All Products" template can still be excluded for specific categories. Without a context
	 * (e.g. the shop or tag archive, which has no category) Exclude is not applicable.
	 *
	 * @param string $slug         Type slug.
	 * @param int[]  $context_cats Category IDs of the current context (self + ancestors).
	 * @return int  Post ID, or 0.
	 *
	 * @since 1.0
	 * @access public
	 * @static
	 */
	public static function match_global( $slug, $context_cats = array() ) {
		foreach ( self::posts_of_type( $slug ) as $post_id ) {
			$include = self::get_include( $post_id );
			if ( ! in_array( MetaBox::ALL_PRODUCTS, $include, true ) ) {
				continue;
			}
			if ( ! empty( $context_cats ) ) {
				$exclude_ids = array_map( 'intval', array_filter( self::get_exclude( $post_id ), 'is_numeric' ) );
				if ( ! empty( $exclude_ids ) && ! empty( array_intersect( $exclude_ids, $context_cats ) ) ) {
					continue;
				}
			}
			return (int) $post_id;
		}
		return 0;
	}

	/**
	 * Resolve every matching template for a product (Custom Tab / Size Guide).
	 *
	 * Empty Include means the template is inactive (not used anywhere) — to apply a
	 * template globally, set Include to the explicit "All products" sentinel.
	 *
	 * @param \WC_Product|\WP_Post|int $product Product object or ID.
	 * @param string                   $slug    Type slug.
	 * @return int[]  Matching post IDs in resolution order (menu_order ASC, date DESC).
	 *
	 * @since 1.0
	 * @access public
	 * @static
	 */
	public static function match_tabs( $product, $slug ) {
		$product_id = self::resolve_product_id( $product );
		if ( $product_id <= 0 ) {
			return array();
		}
		$cache_key = $slug . '|' . $product_id;
		if ( isset( self::$tabs_cache[ $cache_key ] ) ) {
			return self::$tabs_cache[ $cache_key ];
		}

		$product_cats = self::product_category_ids( $product_id );

		$matches = array();
		foreach ( self::posts_of_type( $slug ) as $post_id ) {
			if ( self::post_matches_categories( (int) $post_id, $product_cats ) ) {
				$matches[] = (int) $post_id;
			}
		}

		self::$tabs_cache[ $cache_key ] = $matches;
		return $matches;
	}

	/**
	 * Resolve a singleton template (Cart/Checkout/My Account/Wishlist/Compare) from its
	 * plugin option.
	 *
	 * @param string $slug Type slug.
	 * @return int  Published post ID of the correct type, or 0.
	 *
	 * @since 1.0
	 * @access public
	 * @static
	 */
	public static function option_singleton( $slug ) {
		$type = Types::get( $slug );
		if ( ! $type || '' === $type['option_key'] ) {
			return 0;
		}
		$post_id = (int) Plugin::instance()->options->get_option( $type['option_key'], 0, false );
		if ( $post_id <= 0 ) {
			return 0;
		}
		if ( PostType::POST_TYPE !== get_post_type( $post_id ) ) {
			return 0;
		}
		if ( 'publish' !== get_post_status( $post_id ) ) {
			return 0;
		}
		// Defensive: the post must actually be of this type.
		if ( $slug !== (string) get_post_meta( $post_id, MetaBox::META_TYPE, true ) ) {
			return 0;
		}
		return $post_id;
	}

	/**
	 * Read a template's Include meta as an array.
	 *
	 * @param int $post_id Post ID.
	 * @return array
	 *
	 * @since 1.0
	 * @access public
	 * @static
	 */
	public static function get_include( $post_id ) {
		return (array) get_post_meta( (int) $post_id, MetaBox::META_INCLUDE, true );
	}

	/**
	 * Read a template's Exclude meta as an array.
	 *
	 * @param int $post_id Post ID.
	 * @return array
	 *
	 * @since 1.0
	 * @access public
	 * @static
	 */
	public static function get_exclude( $post_id ) {
		return (array) get_post_meta( (int) $post_id, MetaBox::META_EXCLUDE, true );
	}

	/**
	 * Walk a category and its ancestors looking for a template whose Include lists it
	 * (and whose Exclude does not). No global fallback.
	 *
	 * @param int    $cat_id       Category term ID.
	 * @param string $slug         Type slug.
	 * @param int[]  $context_cats Full category set to test Exclude against (self + ancestors).
	 *                             Defaults to the single chain node when omitted.
	 * @return int  Post ID, or 0.
	 *
	 * @since 1.0
	 * @access private
	 * @static
	 */
	private static function category_chain_match( $cat_id, $slug, $context_cats = array() ) {
		$cat_id = (int) $cat_id;
		$guard  = 0;
		while ( $cat_id > 0 && $guard < 50 ) {
			$guard++;
			$hit = self::find_post_including_category( $cat_id, $slug, $context_cats );
			if ( $hit > 0 ) {
				return $hit;
			}
			$term = get_term( $cat_id, 'product_cat' );
			if ( ! $term || is_wp_error( $term ) || empty( $term->parent ) ) {
				break;
			}
			$cat_id = (int) $term->parent;
		}
		return 0;
	}

	/**
	 * Find the first template (by order) whose Include lists a specific category and
	 * whose Exclude does not.
	 *
	 * Include is matched on the given chain node ($cat_id), preserving the "most specific
	 * category wins" priority. Exclude, however, is tested against the whole context set
	 * (the product's / archive's own categories plus their ancestors) so that excluding a
	 * descendant category still suppresses a template that includes one of its ancestors.
	 *
	 * @param int    $cat_id       Category term ID to match Include against.
	 * @param string $slug         Type slug.
	 * @param int[]  $context_cats Full category set to test Exclude against (self + ancestors).
	 *                             Defaults to the single chain node when omitted.
	 * @return int  Post ID, or 0.
	 *
	 * @since 1.0
	 * @access private
	 * @static
	 */
	private static function find_post_including_category( $cat_id, $slug, $context_cats = array() ) {
		$exclude_against = ! empty( $context_cats ) ? $context_cats : array( (int) $cat_id );
		foreach ( self::posts_of_type( $slug ) as $post_id ) {
			$include_ids = array_map( 'intval', array_filter( self::get_include( $post_id ), 'is_numeric' ) );
			if ( ! in_array( $cat_id, $include_ids, true ) ) {
				continue;
			}
			$exclude_ids = array_map( 'intval', array_filter( self::get_exclude( $post_id ), 'is_numeric' ) );
			if ( ! empty( $exclude_ids ) && ! empty( array_intersect( $exclude_ids, $exclude_against ) ) ) {
				continue;
			}
			return (int) $post_id;
		}
		return 0;
	}

	/**
	 * Test whether a template matches a set of product categories.
	 *
	 * Match = (Include contains 'all' OR Include intersects the product categories) AND
	 * Exclude does not intersect. An empty Include means the template is inactive.
	 *
	 * @param int   $post_id      Template post ID.
	 * @param int[] $product_cats Product category IDs (incl. ancestors).
	 * @return bool
	 *
	 * @since 1.0
	 * @access private
	 * @static
	 */
	private static function post_matches_categories( $post_id, $product_cats ) {
		$include = self::get_include( $post_id );
		$exclude = self::get_exclude( $post_id );

		// Empty Include = inactive template (not used anywhere).
		if ( empty( $include ) ) {
			return false;
		}

		$include_all = in_array( MetaBox::ALL_PRODUCTS, $include, true );

		if ( ! $include_all ) {
			$include_ids = array_map( 'intval', array_filter( $include, 'is_numeric' ) );
			if ( empty( array_intersect( $include_ids, $product_cats ) ) ) {
				return false;
			}
		}

		$exclude_ids = array_map( 'intval', array_filter( $exclude, 'is_numeric' ) );
		if ( ! empty( $exclude_ids ) && ! empty( array_intersect( $exclude_ids, $product_cats ) ) ) {
			return false;
		}

		return true;
	}

	/**
	 * Resolve a product ID from a product object / post / id, mapping variations to parent.
	 *
	 * @param \WC_Product|\WP_Post|int $product Product object or ID.
	 * @return int
	 *
	 * @since 1.0
	 * @access private
	 * @static
	 */
	private static function resolve_product_id( $product ) {
		if ( is_numeric( $product ) ) {
			return (int) $product;
		}
		if ( $product instanceof \WC_Product ) {
			if ( method_exists( $product, 'is_type' ) && $product->is_type( 'variation' ) ) {
				$parent = (int) $product->get_parent_id();
				if ( $parent > 0 ) {
					return $parent;
				}
			}
			return (int) $product->get_id();
		}
		if ( $product instanceof \WP_Post ) {
			return (int) $product->ID;
		}
		if ( is_object( $product ) && method_exists( $product, 'get_id' ) ) {
			return (int) $product->get_id();
		}
		return 0;
	}

	/**
	 * Collect a product's category IDs, expanded with all ancestor categories.
	 *
	 * @param int $product_id Product ID.
	 * @return int[]
	 *
	 * @since 1.0
	 * @access private
	 * @static
	 */
	private static function product_category_ids( $product_id ) {
		$cats = function_exists( 'wc_get_product_term_ids' )
			? wc_get_product_term_ids( $product_id, 'product_cat' )
			: wp_get_post_terms( $product_id, 'product_cat', array( 'fields' => 'ids' ) );
		if ( is_wp_error( $cats ) ) {
			$cats = array();
		}
		$cats = array_map( 'intval', (array) $cats );

		$ancestors = array();
		foreach ( $cats as $term_id ) {
			$a = get_ancestors( $term_id, 'product_cat', 'taxonomy' );
			if ( ! empty( $a ) ) {
				$ancestors = array_merge( $ancestors, $a );
			}
		}
		if ( ! empty( $ancestors ) ) {
			$cats = array_values( array_unique( array_map( 'intval', array_merge( $cats, $ancestors ) ) ) );
		}
		return $cats;
	}

	/**
	 * A category ID expanded with all of its ancestor category IDs.
	 *
	 * Used as the Exclude context for archive (category) resolution, mirroring the product
	 * category set used for single-product resolution.
	 *
	 * @param int $cat_id Category term ID.
	 * @return int[]
	 *
	 * @since 1.0
	 * @access private
	 * @static
	 */
	private static function category_and_ancestors( $cat_id ) {
		$cat_id = (int) $cat_id;
		if ( $cat_id <= 0 ) {
			return array();
		}
		$ids       = array( $cat_id );
		$ancestors = get_ancestors( $cat_id, 'product_cat', 'taxonomy' );
		if ( ! empty( $ancestors ) ) {
			$ids = array_values( array_unique( array_map( 'intval', array_merge( $ids, $ancestors ) ) ) );
		}
		return $ids;
	}

}
