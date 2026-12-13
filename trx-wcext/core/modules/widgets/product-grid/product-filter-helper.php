<?php
namespace TrxWcext\Core\Modules\Widgets\ProductGrid;

use TrxWcext\Core\Api\Woocommerce\Modules\ArchiveProductTemplate\ArchiveProductTemplate;
use TrxWcext\Core\Api\Woocommerce\Modules\UseAsFilter\UseAsFilter;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Product Filter Helper
 *
 * Provides methods for building filtered product queries and calculating
 * product counts per filter item (category, tag, attribute, rating, price range).
 *
 * @since 1.0
 */
class ProductFilterHelper {

	/**
	 * Transient cache group name.
	 *
	 * @since 1.0
	 */
	const CACHE_GROUP = 'trx_wcext_fc_';

	/**
	 * Transient cache expiration in seconds (1 hour).
	 *
	 * @since 1.0
	 */
	const CACHE_EXPIRATION = HOUR_IN_SECONDS;

	/**
	 * In-memory cache for product ID queries within a single request.
	 *
	 * @since 1.0
	 * @var array
	 */
	private static $query_cache = array();

	/**
	 * Build tax_query and meta_query arrays from filter parameters.
	 *
	 * @param array $filters  Filter parameters from AJAX request.
	 * @param array $query_args  Existing query args to modify.
	 *
	 * @return array  Modified query args.
	 */
	public static function apply_filters_to_query( $filters, $query_args ) {
		if ( empty( $filters ) || ! is_array( $filters ) ) {
			return $query_args;
		}

		if ( ! isset( $query_args['tax_query'] ) ) {
			$query_args['tax_query'] = array();
		}
		if ( ! isset( $query_args['meta_query'] ) ) {
			$query_args['meta_query'] = array();
		}

		// Category filter (single selection)
		if ( ! empty( $filters['category'] ) ) {
			$query_args['tax_query'][] = array(
				'taxonomy' => 'product_cat',
				'field'    => 'slug',
				'terms'    => sanitize_text_field( $filters['category'] ),
				'operator' => 'IN'
			);
		}

		// Tags filter (multi-selection)
		if ( ! empty( $filters['tags'] ) && is_array( $filters['tags'] ) ) {
			$query_args['tax_query'][] = array(
				'taxonomy' => 'product_tag',
				'field'    => 'slug',
				'terms'    => array_map( 'sanitize_text_field', $filters['tags'] ),
				'operator' => 'IN'
			);
		}

		// Brands filter (multi-selection)
		if ( ! empty( $filters['brands'] ) && is_array( $filters['brands'] ) && taxonomy_exists( 'product_brand' ) ) {
			$query_args['tax_query'][] = array(
				'taxonomy' => 'product_brand',
				'field'    => 'slug',
				'terms'    => array_map( 'sanitize_text_field', $filters['brands'] ),
				'operator' => 'IN'
			);
		}

		// Attributes filter (multi-selection per attribute)
		if ( ! empty( $filters['attributes'] ) && is_array( $filters['attributes'] ) ) {
			foreach ( $filters['attributes'] as $taxonomy => $terms ) {
				if ( empty( $terms ) || ! is_array( $terms ) ) {
					continue;
				}
				$taxonomy = sanitize_text_field( $taxonomy );
				// Ensure it starts with 'pa_'
				if ( strpos( $taxonomy, 'pa_' ) !== 0 ) {
					$taxonomy = 'pa_' . $taxonomy;
				}
				if ( taxonomy_exists( $taxonomy ) ) {
					$query_args['tax_query'][] = array(
						'taxonomy' => $taxonomy,
						'field'    => 'slug',
						'terms'    => array_map( 'sanitize_text_field', $terms ),
						'operator' => 'IN'
					);
				}
			}
		}

		// Price range filter
		if ( isset( $filters['price_min'] ) && '' !== $filters['price_min'] ) {
			$query_args['meta_query'][] = array(
				'key'     => '_price',
				'value'   => floatval( $filters['price_min'] ),
				'compare' => '>=',
				'type'    => 'NUMERIC'
			);
		}
		if ( isset( $filters['price_max'] ) && '' !== $filters['price_max'] ) {
			$query_args['meta_query'][] = array(
				'key'     => '_price',
				'value'   => floatval( $filters['price_max'] ),
				'compare' => '<=',
				'type'    => 'NUMERIC'
			);
		}

		// Stock status filter (multi-selection: onsale, instock, onbackorder)
		if ( ! empty( $filters['stock_status'] ) && is_array( $filters['stock_status'] ) ) {
			$stock_statuses = array_map( 'sanitize_text_field', $filters['stock_status'] );

			// Separate "onsale" from WooCommerce stock statuses
			$has_onsale      = in_array( 'onsale', $stock_statuses, true );
			$wc_statuses     = array_filter( $stock_statuses, function( $s ) { return 'onsale' !== $s; } );

			if ( $has_onsale && ! empty( $wc_statuses ) ) {
				// Need OR logic: (on sale) OR (stock status IN wc_statuses)
				$sale_ids = wc_get_product_ids_on_sale();
				$stock_meta = array(
					'key'     => '_stock_status',
					'value'   => array_values( $wc_statuses ),
					'compare' => 'IN',
				);
				if ( ! empty( $sale_ids ) ) {
					// Use a sub-meta_query with OR relation
					$query_args['meta_query'][] = array(
						'relation' => 'OR',
						$stock_meta,
						array(
							'key'     => '_price',
							'compare' => 'EXISTS',
						),
					);
					// Also limit to (sale IDs + stock status matching IDs) via post__in
					// We combine with existing post__in if any
					$stock_ids = get_posts( array(
						'post_type'      => 'product',
						'post_status'    => 'publish',
						'posts_per_page' => -1,
						'fields'         => 'ids',
						'no_found_rows'  => true,
						'meta_query'     => array( $stock_meta ),
					) );
					$combined_ids = array_unique( array_merge( $sale_ids, $stock_ids ) );
					if ( ! empty( $query_args['post__in'] ) ) {
						$combined_ids = array_intersect( $combined_ids, $query_args['post__in'] );
					}
					$query_args['post__in'] = ! empty( $combined_ids ) ? $combined_ids : array( 0 );
				} else {
					// No products on sale — only filter by stock status
					$query_args['meta_query'][] = $stock_meta;
				}
			} elseif ( $has_onsale ) {
				// Only "On Sale" selected
				$sale_ids = wc_get_product_ids_on_sale();
				if ( ! empty( $query_args['post__in'] ) ) {
					$sale_ids = array_intersect( $sale_ids, $query_args['post__in'] );
				}
				$query_args['post__in'] = ! empty( $sale_ids ) ? $sale_ids : array( 0 );
			} elseif ( ! empty( $wc_statuses ) ) {
				// Only stock statuses selected (instock, onbackorder)
				$query_args['meta_query'][] = array(
					'key'     => '_stock_status',
					'value'   => array_values( $wc_statuses ),
					'compare' => 'IN',
				);
			}
		}

		// Rating filter (multi-selection: e.g. [4, 5] means 4-star and 5-star)
		if ( ! empty( $filters['rating'] ) && is_array( $filters['rating'] ) ) {
			$min_rating = min( array_map( 'intval', $filters['rating'] ) );
			$query_args['meta_query'][] = array(
				'key'     => '_wc_average_rating',
				'value'   => max( 0, $min_rating - 0.5 ),
				'compare' => '>=',
				'type'    => 'DECIMAL(3,2)'
			);
		}

		// Search filter
		if ( ! empty( $filters['search'] ) ) {
			$query_args['s'] = sanitize_text_field( $filters['search'] );
		}

		// Ordering
		if ( ! empty( $filters['orderby'] ) ) {
			$orderby = sanitize_text_field( $filters['orderby'] );
			$order   = ! empty( $filters['order'] ) ? sanitize_text_field( $filters['order'] ) : 'ASC';

			switch ( $orderby ) {
				case 'popularity':
					$query_args['meta_key'] = 'total_sales';
					$query_args['orderby']  = 'meta_value_num';
					$query_args['order']    = 'DESC';
					break;
				case 'rating':
					$query_args['meta_key'] = '_wc_average_rating';
					$query_args['orderby']  = 'meta_value_num';
					$query_args['order']    = 'DESC';
					break;
				case 'date':
					$query_args['orderby'] = 'date';
					$query_args['order']   = 'DESC';
					break;
				case 'price':
					$query_args['meta_key'] = '_price';
					$query_args['orderby']  = 'meta_value_num';
					$query_args['order']    = strtoupper( $order );
					break;
				case 'price-desc':
					$query_args['meta_key'] = '_price';
					$query_args['orderby']  = 'meta_value_num';
					$query_args['order']    = 'DESC';
					break;
				default:
					$query_args['orderby'] = 'menu_order title';
					$query_args['order']   = 'ASC';
					break;
			}
		}

		// Ensure tax_query uses AND relation by default
		if ( count( $query_args['tax_query'] ) > 1 ) {
			$query_args['tax_query']['relation'] = 'AND';
		}
		if ( count( $query_args['meta_query'] ) > 1 ) {
			$query_args['meta_query']['relation'] = 'AND';
		}

		return $query_args;
	}


	/**
	 * Calculate product counts for all filter types.
	 *
	 * Builds a base query from current filters (excluding the filter being counted),
	 * then counts products per term/value.
	 *
	 * @param array $filters      Current active filters.
	 * @param array $base_query_args  Base query args from the Product Grid widget settings.
	 *
	 * @return array  Counts keyed by filter type.
	 */
	public static function get_filter_counts( $filters, $base_query_args ) {
		// Check transient cache first
		$cache_key = self::build_cache_key( $filters, $base_query_args );
		$cached = get_transient( $cache_key );
		if ( false !== $cached ) {
			return $cached;
		}

		$counts = array(
			'categories'   => array(),
			'total_count'  => 0,
			'tags'         => array(),
			'brands'       => array(),
			'attributes'   => array(),
			'ratings'      => array(),
			'price_range'  => array( 'min' => 0, 'max' => 0 ),
			'stock_status' => array(),
		);

		// Get all product IDs matching the current filters (without pagination)
		$all_product_ids = self::get_filtered_product_ids( $filters, $base_query_args );

		if ( empty( $all_product_ids ) ) {
			set_transient( $cache_key, $counts, self::CACHE_EXPIRATION );
			return $counts;
		}

		// Category counts — reuse base IDs if no category filter is active
		if ( ! empty( $filters['category'] ) ) {
			$filters_without_category = $filters;
			unset( $filters_without_category['category'] );
			$ids_without_category = self::get_filtered_product_ids( $filters_without_category, $base_query_args );
		} else {
			$ids_without_category = $all_product_ids;
		}
		$counts['categories']  = self::count_category_terms_with_children( $ids_without_category );
		$counts['total_count'] = count( $ids_without_category );

		// Tag counts — reuse base IDs if no tag filter is active
		if ( ! empty( $filters['tags'] ) ) {
			$filters_without_tags = $filters;
			unset( $filters_without_tags['tags'] );
			$ids_without_tags = self::get_filtered_product_ids( $filters_without_tags, $base_query_args );
		} else {
			$ids_without_tags = $all_product_ids;
		}
		$counts['tags'] = self::count_terms_batch( $ids_without_tags, 'product_tag' );

		// Brand counts — reuse base IDs if no brand filter is active
		if ( taxonomy_exists( 'product_brand' ) ) {
			if ( ! empty( $filters['brands'] ) ) {
				$filters_without_brands = $filters;
				unset( $filters_without_brands['brands'] );
				$ids_without_brands = self::get_filtered_product_ids( $filters_without_brands, $base_query_args );
			} else {
				$ids_without_brands = $all_product_ids;
			}
			$counts['brands'] = self::count_terms_batch( $ids_without_brands, 'product_brand' );
		}

		// Attribute counts
		$attribute_taxonomies = wc_get_attribute_taxonomies();
		if ( ! empty( $attribute_taxonomies ) ) {
			foreach ( $attribute_taxonomies as $tax ) {
				$taxonomy = wc_attribute_taxonomy_name( $tax->attribute_name );

				// Only count attributes that are relevant to the current products
				$term_counts = self::count_terms_batch( $all_product_ids, $taxonomy );
				if ( ! empty( $term_counts ) ) {
					// If this attribute is actively filtered, recalculate with cross-counts
					if ( ! empty( $filters['attributes'][ $taxonomy ] ) ) {
						$filters_without_attr = $filters;
						unset( $filters_without_attr['attributes'][ $taxonomy ] );
						$ids_without_attr = self::get_filtered_product_ids( $filters_without_attr, $base_query_args );
						$term_counts = self::count_terms_batch( $ids_without_attr, $taxonomy );
					}
					$counts['attributes'][ $taxonomy ] = $term_counts;
				}
			}
		}

		// Rating counts — single query instead of 5 separate queries
		$counts['ratings'] = self::count_ratings_batch( $filters, $base_query_args );

		// Price range (min/max across all filtered products)
		$counts['price_range'] = self::get_price_range( $all_product_ids );

		// Stock status counts — exclude stock_status filter itself for cross-counting
		$counts['stock_status'] = self::count_stock_statuses( $filters, $base_query_args );

		// Cache the result
		set_transient( $cache_key, $counts, self::CACHE_EXPIRATION );

		return $counts;
	}


	/**
	 * Get filtered product IDs with in-memory caching.
	 *
	 * Avoids running the same query multiple times within a single request.
	 *
	 * @since 1.0
	 *
	 * @param array $filters         Filter parameters.
	 * @param array $base_query_args Base query args.
	 *
	 * @return array Product IDs.
	 */
	private static function get_filtered_product_ids( $filters, $base_query_args ) {
		$key = md5( wp_json_encode( array( $filters, $base_query_args ) ) );

		if ( isset( self::$query_cache[ $key ] ) ) {
			return self::$query_cache[ $key ];
		}

		$query_args = $base_query_args;
		$query_args['posts_per_page'] = -1;
		$query_args['fields']         = 'ids';
		$query_args['no_found_rows']  = true;
		unset( $query_args['paged'] );

		$query_args = self::apply_filters_to_query( $filters, $query_args );

		$ids = get_posts( $query_args );

		self::$query_cache[ $key ] = $ids;

		return $ids;
	}


	/**
	 * Count products per category including all descendant subcategories.
	 *
	 * Uses a single SQL query to fetch all category–product relationships,
	 * then aggregates counts in PHP so that parent categories include
	 * products from children at any nesting level.
	 *
	 * @since 1.0
	 *
	 * @param array $product_ids Product IDs to count categories for.
	 *
	 * @return array Category slug => count (distinct products).
	 */
	public static function count_category_terms_with_children( $product_ids ) {
		global $wpdb;

		if ( empty( $product_ids ) ) {
			return array();
		}

		$ids_placeholder = implode( ',', array_map( 'intval', $product_ids ) );

		// Get all category–product relationships for the given products in one query
		$results = $wpdb->get_results( $wpdb->prepare(
			"SELECT tt.term_id, t.slug, tr.object_id
			 FROM {$wpdb->term_relationships} tr
			 INNER JOIN {$wpdb->term_taxonomy} tt ON tt.term_taxonomy_id = tr.term_taxonomy_id
			 INNER JOIN {$wpdb->terms} t ON t.term_id = tt.term_id
			 WHERE tt.taxonomy = %s
			   AND tr.object_id IN ({$ids_placeholder})",
			'product_cat'
		) );

		if ( empty( $results ) ) {
			return array();
		}

		// Build term_id => product IDs map and term_id => slug map
		$term_products = array();
		$term_slugs    = array();
		foreach ( $results as $row ) {
			$term_products[ $row->term_id ][ $row->object_id ] = true;
			$term_slugs[ $row->term_id ] = $row->slug;
		}

		// Build parent => children map and term_id => slug lookup from the full category hierarchy
		$all_cats     = get_terms( array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => false,
			'fields'     => 'all',
		) );
		$children_map = array();
		$all_cat_data = array();
		if ( ! is_wp_error( $all_cats ) ) {
			foreach ( $all_cats as $cat ) {
				$all_cat_data[ $cat->term_id ] = $cat;
				if ( $cat->parent > 0 ) {
					$children_map[ $cat->parent ][] = $cat->term_id;
				}
			}
		}

		// Add ancestor categories that aren't in the results yet —
		// parents that have no direct products but should still show counts via descendants
		foreach ( array_keys( $term_slugs ) as $tid ) {
			$parent_id = isset( $all_cat_data[ $tid ] ) ? $all_cat_data[ $tid ]->parent : 0;
			while ( $parent_id > 0 ) {
				if ( isset( $term_slugs[ $parent_id ] ) ) {
					break;
				}
				if ( isset( $all_cat_data[ $parent_id ] ) ) {
					$term_slugs[ $parent_id ] = $all_cat_data[ $parent_id ]->slug;
				}
				$parent_id = isset( $all_cat_data[ $parent_id ] ) ? $all_cat_data[ $parent_id ]->parent : 0;
			}
		}

		// For each term present in the results, aggregate products from all descendants
		$counts = array();
		foreach ( $term_slugs as $term_id => $slug ) {
			$all_descendant_ids = self::collect_descendants( $term_id, $children_map );
			$all_descendant_ids[] = $term_id;

			$product_set = array();
			foreach ( $all_descendant_ids as $tid ) {
				if ( isset( $term_products[ $tid ] ) ) {
					$product_set += $term_products[ $tid ]; // merge preserving keys = distinct
				}
			}
			$counts[ $slug ] = count( $product_set );
		}

		return $counts;
	}


	/**
	 * Recursively collect all descendant term IDs for a given term.
	 *
	 * @param int   $term_id      The parent term ID.
	 * @param array $children_map Parent term ID => array of child term IDs.
	 *
	 * @return array All descendant term IDs.
	 */
	private static function collect_descendants( $term_id, &$children_map ) {
		$descendants = array();
		if ( isset( $children_map[ $term_id ] ) ) {
			foreach ( $children_map[ $term_id ] as $child_id ) {
				$descendants[] = $child_id;
				$descendants   = array_merge( $descendants, self::collect_descendants( $child_id, $children_map ) );
			}
		}
		return $descendants;
	}


	/**
	 * Count terms for a taxonomy using a single SQL query.
	 *
	 * Replaces the previous per-term get_objects_in_term approach
	 * with a single grouped query for all terms at once.
	 *
	 * @since 1.0
	 *
	 * @param array  $product_ids Product IDs to count terms for.
	 * @param string $taxonomy    Taxonomy name.
	 *
	 * @return array Term slug => count.
	 */
	private static function count_terms_batch( $product_ids, $taxonomy ) {
		global $wpdb;

		if ( empty( $product_ids ) ) {
			return array();
		}

		$ids_placeholder = implode( ',', array_map( 'intval', $product_ids ) );

		$results = $wpdb->get_results( $wpdb->prepare(
			"SELECT t.slug, COUNT( DISTINCT tr.object_id ) AS cnt
			 FROM {$wpdb->term_relationships} tr
			 INNER JOIN {$wpdb->term_taxonomy} tt ON tt.term_taxonomy_id = tr.term_taxonomy_id
			 INNER JOIN {$wpdb->terms} t ON t.term_id = tt.term_id
			 WHERE tt.taxonomy = %s
			   AND tr.object_id IN ({$ids_placeholder})
			 GROUP BY t.slug
			 HAVING cnt > 0",
			$taxonomy
		) );

		$counts = array();
		if ( $results ) {
			foreach ( $results as $row ) {
				$counts[ $row->slug ] = (int) $row->cnt;
			}
		}

		return $counts;
	}


	/**
	 * Count products per rating level using a single query.
	 *
	 * Replaces 5 separate get_posts queries with one direct SQL query
	 * that groups by rating level.
	 *
	 * @since 1.0
	 *
	 * @param array $filters         Current active filters.
	 * @param array $base_query_args Base query args.
	 *
	 * @return array Rating level (string) => count.
	 */
	private static function count_ratings_batch( $filters, $base_query_args ) {
		global $wpdb;

		// Get product IDs without the rating filter for cross-counting
		$filters_without_rating = $filters;
		unset( $filters_without_rating['rating'] );
		$product_ids = self::get_filtered_product_ids( $filters_without_rating, $base_query_args );

		$ratings = array();
		for ( $i = 1; $i <= 5; $i++ ) {
			$ratings[ (string) $i ] = 0;
		}

		if ( empty( $product_ids ) ) {
			return $ratings;
		}

		$ids_placeholder = implode( ',', array_map( 'intval', $product_ids ) );

		$results = $wpdb->get_results(
			"SELECT FLOOR( CAST( meta_value AS DECIMAL(3,2) ) + 0.5 ) AS rating_level,
			        COUNT(*) AS cnt
			 FROM {$wpdb->postmeta}
			 WHERE meta_key = '_wc_average_rating'
			   AND post_id IN ({$ids_placeholder})
			   AND CAST( meta_value AS DECIMAL(3,2) ) > 0
			 GROUP BY rating_level
			 ORDER BY rating_level DESC"
		);

		if ( $results ) {
			foreach ( $results as $row ) {
				$level = max( 1, min( 5, (int) $row->rating_level ) );
				$ratings[ (string) $level ] += (int) $row->cnt;
			}
		}

		return $ratings;
	}


	/**
	 * Count products per stock status (onsale, instock, onbackorder).
	 *
	 * @since 1.4.0
	 *
	 * @param array $filters         Current active filters.
	 * @param array $base_query_args Base query args.
	 *
	 * @return array Status key => count.
	 */
	private static function count_stock_statuses( $filters, $base_query_args ) {
		// Get product IDs without the stock_status filter for cross-counting
		$filters_without_stock = $filters;
		unset( $filters_without_stock['stock_status'] );
		$product_ids = self::get_filtered_product_ids( $filters_without_stock, $base_query_args );

		$statuses = array(
			'onsale'      => 0,
			'instock'     => 0,
			'onbackorder' => 0,
		);

		if ( empty( $product_ids ) ) {
			return $statuses;
		}

		// Count "On Sale" products
		$sale_ids = wc_get_product_ids_on_sale();
		$statuses['onsale'] = count( array_intersect( $product_ids, $sale_ids ) );

		// Count by stock status meta
		global $wpdb;
		$ids_placeholder = implode( ',', array_map( 'intval', $product_ids ) );

		$results = $wpdb->get_results(
			"SELECT meta_value AS stock_status, COUNT(*) AS cnt
			 FROM {$wpdb->postmeta}
			 WHERE meta_key = '_stock_status'
			   AND post_id IN ({$ids_placeholder})
			 GROUP BY meta_value"
		);

		if ( $results ) {
			foreach ( $results as $row ) {
				if ( isset( $statuses[ $row->stock_status ] ) ) {
					$statuses[ $row->stock_status ] = (int) $row->cnt;
				}
			}
		}

		return $statuses;
	}


	/**
	 * Build a transient cache key for filter counts.
	 *
	 * @since 1.0
	 *
	 * @param array $filters         Filter parameters.
	 * @param array $base_query_args Base query args.
	 *
	 * @return string Cache key.
	 */
	private static function build_cache_key( $filters, $base_query_args ) {
		$data = array(
			'f' => $filters,
			'q' => $base_query_args
		);
		return self::CACHE_GROUP . md5( wp_json_encode( $data ) );
	}


	/**
	 * Get min/max price range for a set of product IDs.
	 *
	 * @param array $product_ids  Product IDs.
	 *
	 * @return array  Array with 'min' and 'max' keys.
	 */
	private static function get_price_range( $product_ids ) {
		global $wpdb;

		if ( empty( $product_ids ) ) {
			return array( 'min' => 0, 'max' => 0 );
		}

		$ids_placeholder = implode( ',', array_map( 'intval', $product_ids ) );

		$result = $wpdb->get_row(
			"SELECT MIN( CAST( meta_value AS DECIMAL(10,2) ) ) as min_price,
			        MAX( CAST( meta_value AS DECIMAL(10,2) ) ) as max_price
			 FROM {$wpdb->postmeta}
			 WHERE meta_key = '_price'
			   AND post_id IN ({$ids_placeholder})
			   AND meta_value != ''"
		);

		return array(
			'min' => $result ? floatval( $result->min_price ) : 0,
			'max' => $result ? floatval( $result->max_price ) : 0
		);
	}


	/**
	 * Build the full filter context of the current request for the initial render.
	 *
	 * Combines pf_* GET parameters with the current archive context: on a category
	 * (tag or brand) archive the queried term is part of the filter set, exactly like
	 * the category a visitor picks in the filter widget during AJAX. This keeps counts
	 * rendered on page load identical to the counts the AJAX pipeline returns.
	 *
	 * @return array  Filters array, empty when there is no filter context at all.
	 */
	public static function get_request_filters() {
		$filters = self::parse_url_filters();

		// A pf_* parameter for the same taxonomy is what the visitor picked themselves — it
		// replaces the archive context rather than stacking on top of it.
		foreach ( self::get_archive_context_filters() as $key => $value ) {
			if ( empty( $filters[ $key ] ) ) {
				$filters[ $key ] = $value;
			}
		}

		return $filters;
	}


	/**
	 * The filter context contributed by the archive the request renders — no pf_* parameters.
	 *
	 * This is the part of the filter set the visitor cannot remove: the term whose archive they
	 * are on. Widgets whose UI has to stay stable while filtering (the price slider's own bounds)
	 * count against this instead of the full request context, which would otherwise shrink around
	 * the very filter the widget publishes.
	 *
	 * @return array  Filters array, empty when the request is not a product archive.
	 */
	public static function get_archive_context_filters() {
		$filters = array();

		if ( is_product_category() ) {
			$queried = get_queried_object();
			if ( $queried && ! empty( $queried->slug ) ) {
				$filters['category'] = $queried->slug;
			}
		}

		if ( is_product_tag() ) {
			$queried = get_queried_object();
			if ( $queried && ! empty( $queried->slug ) ) {
				$filters['tags'] = array( $queried->slug );
			}
		}

		$brand_slug = self::get_archive_brand_slug();
		if ( '' !== $brand_slug ) {
			$filters['brands'] = array( $brand_slug );
		}

		return $filters;
	}


	/**
	 * The brand whose archive page the current request renders, if any.
	 *
	 * Read from the archive query the brand-archive template stored before Elementor took the
	 * global query over; on a native (non-substituted) page it falls back to the queried
	 * object. Returns an empty string on every other page.
	 *
	 * A hierarchical brand archive puts the whole term path into the query var
	 * ("publisher/imprint"), while a `field => slug` tax query needs the term's own slug — so
	 * only the last segment is returned. Child terms are still included, because a slug-based
	 * tax query on a hierarchical taxonomy includes children by default.
	 *
	 * @return string  Brand term slug, or '' when the page is not a brand archive.
	 */
	public static function get_archive_brand_slug() {

		if ( ! taxonomy_exists( 'product_brand' ) ) {
			return '';
		}

		$slug = '';

		$archive_query = ArchiveProductTemplate::get_original_query();
		if ( $archive_query && ! empty( $archive_query->query_vars['product_brand'] ) ) {
			$slug = (string) $archive_query->query_vars['product_brand'];
		} elseif ( function_exists( 'is_tax' ) && is_tax( 'product_brand' ) ) {
			$queried = get_queried_object();
			if ( $queried && ! empty( $queried->slug ) ) {
				$slug = (string) $queried->slug;
			}
		}

		if ( '' === $slug ) {
			return '';
		}

		$segments = array_filter( explode( '/', $slug ), 'strlen' );

		return empty( $segments ) ? '' : sanitize_text_field( (string) end( $segments ) );
	}


	/**
	 * Permalink of the brand archive the current request renders.
	 *
	 * Published to the client so the address bar can stay on the brand while filtering: without
	 * it the controller falls back to the shop page permalink, which silently moves the visitor
	 * out of the brand context on the very first filter change.
	 *
	 * @return string  Brand archive URL, or '' when the page is not a brand archive.
	 */
	public static function get_brand_archive_url() {
		$slug = self::get_archive_brand_slug();
		if ( '' === $slug ) {
			return '';
		}

		$term = get_term_by( 'slug', $slug, 'product_brand' );
		if ( ! $term || is_wp_error( $term ) ) {
			return '';
		}

		$link = get_term_link( $term, 'product_brand' );

		return is_wp_error( $link ) ? '' : (string) $link;
	}


	/**
	 * Filter keys that narrow the catalog down to a hand-picked set of products.
	 *
	 * The category is deliberately missing: picking one is navigation, not filtering — the grid
	 * then behaves as if it were rendering that category's own archive, exactly like following
	 * the category permalink would (see {@see self::get_display_context()}).
	 *
	 * @since 1.0
	 * @var array
	 */
	private static $narrowing_filter_keys = array(
		'tags',
		'brands',
		'attributes',
		'price_min',
		'price_max',
		'rating',
		'stock_status',
		'search',
	);


	/**
	 * Whether the grid is narrowed down by a filter other than the category.
	 *
	 * WooCommerce drops to a products-only listing as soon as the visitor narrows the catalog
	 * down ("is_filtered"); the same rule keeps the category tiles out of a filtered grid.
	 *
	 * @param array $filters  Filters currently applied to the grid.
	 *
	 * @return bool
	 */
	public static function has_narrowing_filters( $filters ) {

		if ( empty( $filters ) || ! is_array( $filters ) ) {
			return false;
		}

		foreach ( self::$narrowing_filter_keys as $key ) {

			if ( ! isset( $filters[ $key ] ) ) {
				continue;
			}

			$value = $filters[ $key ];

			if ( is_array( $value ) ) {
				// 'attributes' is a map of taxonomy => terms, so an empty term list does not count.
				foreach ( $value as $item ) {
					if ( is_array( $item ) ? ! empty( $item ) : '' !== (string) $item ) {
						return true;
					}
				}
				continue;
			}

			if ( '' !== (string) $value ) {
				return true;
			}
		}

		return false;
	}


	/**
	 * The catalog context of the page the current request renders.
	 *
	 * Only the shop page and a product category archive carry a WooCommerce display setting;
	 * every other page — tag and brand archives included, exactly as in WooCommerce — is a
	 * products-only listing.
	 *
	 * @return array  array( 'context' => ''|'shop'|'category', 'parent_id' => int )
	 */
	public static function get_page_context() {

		// On a substituted archive template the global query belongs to the template page by the
		// time the widgets render, so the archive query stored before the swap is the source of
		// truth; the conditional tags are the fallback for a native (non-substituted) page.
		$archive_query = ArchiveProductTemplate::get_original_query();

		if ( $archive_query instanceof \WP_Query ) {

			$queried = $archive_query->get_queried_object();

			if ( $queried instanceof \WP_Term && 'product_cat' === $queried->taxonomy ) {
				return array(
					'context'   => 'category',
					'parent_id' => (int) $queried->term_id,
				);
			}

			$shop_id = function_exists( 'wc_get_page_id' ) ? (int) wc_get_page_id( 'shop' ) : 0;

			if ( $archive_query->is_post_type_archive( 'product' )
				|| ( $shop_id > 0 && $queried instanceof \WP_Post && $shop_id === (int) $queried->ID )
			) {
				return array(
					'context'   => 'shop',
					'parent_id' => 0,
				);
			}

			return array(
				'context'   => '',
				'parent_id' => 0,
			);
		}

		if ( function_exists( 'is_product_category' ) && is_product_category() ) {
			return array(
				'context'   => 'category',
				'parent_id' => (int) get_queried_object_id(),
			);
		}

		if ( function_exists( 'is_shop' ) && is_shop() ) {
			return array(
				'context'   => 'shop',
				'parent_id' => 0,
			);
		}

		return array(
			'context'   => '',
			'parent_id' => 0,
		);
	}


	/**
	 * The page context packed into a single string for the client.
	 *
	 * An AJAX re-render runs outside the archive query, so the grid publishes its page context as
	 * `data-catalog-context` and the JS echoes it back — the same round trip the brand archive
	 * uses (see {@see self::get_archive_brand_slug()}).
	 *
	 * @return string  '', 'shop' or 'category:<term_id>'.
	 */
	public static function get_page_context_token() {

		$context = self::get_page_context();

		if ( 'category' === $context['context'] ) {
			return 'category:' . $context['parent_id'];
		}

		return (string) $context['context'];
	}


	/**
	 * Resolve the catalog context the display settings have to be read for.
	 *
	 * A category chosen in the filters wins over the page context: the visitor drilled into it,
	 * so the grid mirrors that category's archive settings and lists its own children.
	 *
	 * @param array       $filters  Filters currently applied to the grid.
	 * @param string|null $token    Page context echoed back by the client, or null to detect it
	 *                              from the current request.
	 *
	 * @return array  array( 'context' => ''|'shop'|'category', 'parent_id' => int )
	 */
	public static function get_display_context( $filters = array(), $token = null ) {

		if ( ! empty( $filters['category'] ) ) {
			$term = get_term_by( 'slug', sanitize_text_field( $filters['category'] ), 'product_cat' );
			if ( $term && ! is_wp_error( $term ) ) {
				return array(
					'context'   => 'category',
					'parent_id' => (int) $term->term_id,
				);
			}
		}

		if ( null === $token ) {
			return self::get_page_context();
		}

		// An AJAX re-render does not reproduce the archive context: on a category archive the term
		// lives in filters['category'] alone (see ProductGridElementorWidget::render_query()), and
		// it has already been checked above. Reaching this point with a category token therefore
		// means the visitor dropped the category and is back to browsing the whole catalog — which
		// is exactly the product set the query builds, so the shop settings apply.
		if ( 0 === strpos( (string) $token, 'category:' ) ) {
			return array(
				'context'   => 'shop',
				'parent_id' => 0,
			);
		}

		return 'shop' === $token
			? array(
				'context'   => 'shop',
				'parent_id' => 0,
			)
			: array(
				'context'   => '',
				'parent_id' => 0,
			);
	}


	/**
	 * Direct child categories of the given parent, as WooCommerce lists them.
	 *
	 * @param int $parent_id  Parent term ID (0 for the top level).
	 *
	 * @return array  Array of term objects, empty when there is nothing to show.
	 */
	public static function get_subcategories( $parent_id = 0 ) {

		if ( ! function_exists( 'woocommerce_get_product_subcategories' ) ) {
			return array();
		}

		$categories = woocommerce_get_product_subcategories( (int) $parent_id );

		return is_array( $categories ) ? $categories : array();
	}


	/**
	 * Resolve what a catalog grid has to show: products, category tiles, or both.
	 *
	 * Mirrors woocommerce_get_loop_display_mode() so a Product Grid bound to the catalog obeys
	 * the "Shop page display" / "Category display" settings the store owner already configured.
	 * The plugin has to resolve this itself: WooCommerce reads the conditional tags of the
	 * current request, which an AJAX re-render of the grid no longer satisfies.
	 *
	 * @param string $context    Catalog context: '', 'shop' or 'category'.
	 * @param int    $parent_id  Category term ID when $context is 'category'.
	 * @param array  $filters    Filters currently applied to the grid.
	 * @param int    $paged      Current page number.
	 *
	 * @return string  'products', 'subcategories' or 'both'.
	 */
	public static function get_loop_display_mode( $context, $parent_id = 0, $filters = array(), $paged = 1 ) {

		$display_type = 'products';
		$parent_id    = (int) $parent_id;
		$paged        = max( 1, (int) $paged );

		if ( '' !== $context && ! self::has_narrowing_filters( $filters ) ) {

			if ( 'shop' === $context ) {
				$display_type = (string) get_option( 'woocommerce_shop_page_display', '' );
			} elseif ( 'category' === $context && $parent_id > 0 ) {
				$display_type = (string) get_term_meta( $parent_id, 'display_type', true );
				if ( '' === $display_type ) {
					$display_type = (string) get_option( 'woocommerce_category_archive_display', '' );
				}
			}

			// Page 2 and beyond is always a product listing — except on a shop page set to show
			// categories only, which has no product pages to walk through at all.
			if ( $paged > 1 && ( 'shop' !== $context || 'subcategories' !== $display_type ) ) {
				$display_type = 'products';
			}

			if ( ! in_array( $display_type, array( 'products', 'subcategories', 'both' ), true ) ) {
				$display_type = 'products';
			}

			// Nothing to list — fall back to the products so the grid never comes out empty.
			if ( 'products' !== $display_type && ! self::get_subcategories( $parent_id ) ) {
				$display_type = 'products';
			}
		}

		/**
		 * Filter the display mode resolved for a catalog Product Grid.
		 *
		 * @param string $display_type  'products', 'subcategories' or 'both'.
		 * @param string $context       Catalog context: '', 'shop' or 'category'.
		 * @param int    $parent_id     Category term ID when $context is 'category'.
		 * @param array  $filters       Filters currently applied to the grid.
		 * @param int    $paged         Current page number.
		 */
		return apply_filters( 'trx_wcext_filter/product_grid_display_mode', $display_type, $context, $parent_id, $filters, $paged );
	}


	/**
	 * Parse pf_* GET parameters from the URL into a filters array.
	 *
	 * Returns the same structure expected by apply_filters_to_query():
	 * category, tags, attributes, price_min, price_max, rating, search, orderby, order.
	 *
	 * @return array  Filters array, empty if no pf_* params found.
	 */
	public static function parse_url_filters() {
		$filters = array();

		// Category
		if ( ! empty( $_GET['pf_category'] ) ) {
			$filters['category'] = sanitize_text_field( wp_unslash( $_GET['pf_category'] ) );
		}

		// Tags
		if ( ! empty( $_GET['pf_tags'] ) ) {
			$filters['tags'] = array_map( 'sanitize_text_field', explode( ',', wp_unslash( $_GET['pf_tags'] ) ) );
		}

		// Brands
		if ( ! empty( $_GET['pf_brands'] ) ) {
			$filters['brands'] = array_map( 'sanitize_text_field', explode( ',', wp_unslash( $_GET['pf_brands'] ) ) );
		}

		// Attributes (pf_attr_pa_color=red,blue)
		foreach ( $_GET as $key => $value ) {
			if ( strpos( $key, 'pf_attr_' ) === 0 && '' !== $value ) {
				$attr = sanitize_text_field( substr( $key, 8 ) ); // Remove 'pf_attr_' prefix
				if ( ! isset( $filters['attributes'] ) ) {
					$filters['attributes'] = array();
				}
				$filters['attributes'][ $attr ] = array_map( 'sanitize_text_field', explode( ',', wp_unslash( $value ) ) );
			}
		}

		// Price range
		if ( isset( $_GET['pf_price_min'] ) && '' !== $_GET['pf_price_min'] ) {
			$filters['price_min'] = sanitize_text_field( wp_unslash( $_GET['pf_price_min'] ) );
		}
		if ( isset( $_GET['pf_price_max'] ) && '' !== $_GET['pf_price_max'] ) {
			$filters['price_max'] = sanitize_text_field( wp_unslash( $_GET['pf_price_max'] ) );
		}

		// Rating
		if ( ! empty( $_GET['pf_rating'] ) ) {
			$filters['rating'] = array_map( 'intval', explode( ',', wp_unslash( $_GET['pf_rating'] ) ) );
		}

		// Stock status
		if ( ! empty( $_GET['pf_stock_status'] ) ) {
			$filters['stock_status'] = array_map( 'sanitize_text_field', explode( ',', wp_unslash( $_GET['pf_stock_status'] ) ) );
		}

		// Search
		if ( ! empty( $_GET['pf_search'] ) ) {
			$filters['search'] = sanitize_text_field( wp_unslash( $_GET['pf_search'] ) );
		}

		// Ordering
		if ( ! empty( $_GET['pf_orderby'] ) ) {
			$filters['orderby'] = sanitize_text_field( wp_unslash( $_GET['pf_orderby'] ) );
		}
		if ( ! empty( $_GET['pf_order'] ) ) {
			$filters['order'] = sanitize_text_field( wp_unslash( $_GET['pf_order'] ) );
		}

		return $filters;
	}


	/**
	 * Check if any pf_* GET parameters are present in the URL.
	 *
	 * @return bool
	 */
	public static function has_url_filters() {
		$pf_keys = array( 'pf_category', 'pf_tags', 'pf_brands', 'pf_price_min', 'pf_price_max', 'pf_rating', 'pf_stock_status', 'pf_search', 'pf_orderby', 'pf_order', 'pf_columns', 'pf_per_page', 'pf_page' );
		foreach ( $pf_keys as $key ) {
			if ( isset( $_GET[ $key ] ) && '' !== $_GET[ $key ] ) {
				return true;
			}
		}
		// Check for pf_attr_* params
		foreach ( $_GET as $key => $value ) {
			if ( strpos( $key, 'pf_attr_' ) === 0 && '' !== $value ) {
				return true;
			}
		}
		return false;
	}


	/**
	 * Invalidate all filter count transients.
	 *
	 * Called when products or taxonomy terms are created, updated, or deleted.
	 *
	 * @since 1.0
	 */
	public static function invalidate_cache() {
		global $wpdb;

		// Delete all transients with our prefix
		$wpdb->query(
			$wpdb->prepare(
				"DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s",
				$wpdb->esc_like( '_transient_' . self::CACHE_GROUP ) . '%',
				$wpdb->esc_like( '_transient_timeout_' . self::CACHE_GROUP ) . '%'
			)
		);

		// Clear in-memory cache
		self::$query_cache = array();
	}


	/**
	 * Register cache invalidation hooks.
	 *
	 * @since 1.0
	 */
	public static function register_cache_hooks() {
		// Invalidate on product changes
		add_action( 'save_post_product', array( __CLASS__, 'invalidate_cache' ) );
		add_action( 'delete_post', array( __CLASS__, 'invalidate_cache' ) );
		add_action( 'woocommerce_update_product', array( __CLASS__, 'invalidate_cache' ) );

		// Invalidate on taxonomy term changes
		add_action( 'created_term', array( __CLASS__, 'invalidate_cache' ) );
		add_action( 'edited_term', array( __CLASS__, 'invalidate_cache' ) );
		add_action( 'delete_term', array( __CLASS__, 'invalidate_cache' ) );

		// Invalidate on product stock status change
		add_action( 'woocommerce_product_set_stock_status', array( __CLASS__, 'invalidate_cache' ) );
	}


	/**
	 * Detect which product attributes are used by products in a given category.
	 *
	 * Used for the "autodetect" mode in the attribute filter widget.
	 *
	 * @param string $category_slug  Category slug.
	 *
	 * @return array  Array of attribute taxonomy objects that have terms used by products in the category.
	 */
	/**
	 * Detect which product attributes are used by the products matching the current filters.
	 *
	 * Used by the "Attributes (Auto)" filter widget during AJAX so the set of attribute blocks
	 * tracks the current category / query. Detection ignores the attribute selections themselves
	 * (so choosing a term within one attribute does not drop sibling attribute blocks); it is based
	 * on the non-attribute filters (category, price, rating, search, stock, ...).
	 *
	 * @since 2.4
	 *
	 * @param array $filters          Current active filters.
	 * @param array $base_query_args  Base query args (post_type, visibility, ...).
	 *
	 * @return array  Map: taxonomy => array( slug => count ), for attributes actually in use.
	 */
	public static function detect_query_attributes( $filters, $base_query_args ) {
		$filters_wo_attr = $filters;
		unset( $filters_wo_attr['attributes'] );

		$product_ids = self::get_filtered_product_ids( $filters_wo_attr, $base_query_args );
		if ( empty( $product_ids ) ) {
			return array();
		}

		$result = array();
		$attribute_taxonomies = wc_get_attribute_taxonomies();
		if ( ! empty( $attribute_taxonomies ) ) {
			foreach ( $attribute_taxonomies as $tax ) {
				// Skip attributes the "Use as a filter" flag disables: the auto widget never renders
				// them, so counting their terms would only run an extra query per attribute per AJAX
				// request for a result that is discarded.
				if ( ! UseAsFilter::is_attribute_used_as_filter( $tax->attribute_name ) ) {
					continue;
				}
				$taxonomy    = wc_attribute_taxonomy_name( $tax->attribute_name );
				$term_counts = self::count_terms_batch( $product_ids, $taxonomy );
				if ( ! empty( $term_counts ) ) {
					$result[ $taxonomy ] = $term_counts;
				}
			}
		}

		return $result;
	}


	public static function autodetect_attributes_for_category( $category_slug ) {
		if ( empty( $category_slug ) ) {
			return array();
		}

		$product_ids = get_posts( array(
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'tax_query'      => array(
				array(
					'taxonomy' => 'product_cat',
					'field'    => 'slug',
					'terms'    => $category_slug
				)
			)
		) );

		if ( empty( $product_ids ) ) {
			return array();
		}

		$attribute_taxonomies = wc_get_attribute_taxonomies();
		$detected = array();

		foreach ( $attribute_taxonomies as $tax ) {
			$taxonomy = wc_attribute_taxonomy_name( $tax->attribute_name );
			$terms = wp_get_object_terms( $product_ids, $taxonomy, array(
				'fields' => 'all',
				'hide_empty' => true
			) );
			if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
				$detected[] = $tax;
			}
		}

		return $detected;
	}
}
