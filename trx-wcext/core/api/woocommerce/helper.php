<?php
namespace TrxWcext\Core\Api\Woocommerce;

use TrxWcext\Plugin;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

class Helper {

	/**
	 * Option key for the "Search products by unique ID" switch on the "Shop page" tab.
	 *
	 * @since 1.0
	 */
	const OPTION_SEARCH_BY_UNIQUE_ID = 'shop_search_by_unique_id';

	/**
	 * Option key for the "Scroll to the product grid after filtering" switch on the "General" tab.
	 *
	 * @since 1.0
	 */
	const OPTION_GRID_SCROLL_ON_FILTER = 'product_grid_scroll_on_filter';

	/**
	 * Option key for the "Sort product categories alphabetically in the admin area" switch on the "General" tab.
	 *
	 * @since 1.0
	 */
	const OPTION_SORT_PRODUCT_CATS = 'admin_sort_product_categories';

	/**
	 * Postmeta key where WooCommerce stores a product's unique id (GTIN, UPC, EAN, ISBN).
	 *
	 * @since 1.0
	 */
	const UNIQUE_ID_META_KEY = '_global_unique_id';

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
	 * @since 1.0
	 * @access public
	 */
	public function __construct() {
		add_action( 'trx_wcext_action/load', array( $this, 'load' ), 1 );	// Priority 1 is used to allow module adds own handler for this action with priority > 1
		add_action( 'trx_wcext_action/init', array( $this, 'init' ) );
		add_filter( 'trx_wcext_filter/options_list', array( $this, 'add_options' ), 20 );

		// Disable loading the widget "WooCommerce Product Search" in the plugin 'trx_addons' since we're adds own set of widgets
		add_filter( 'trx_addons_filter_woocommerce_load_woocommerce_search', '__return_false' );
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

		// Always load the shared WooExt Templates infrastructure (the 'woo-template'
		// CPT, its type catalog and resolver). The template renderer modules below
		// depend on it, so it has no on/off toggle in the WooCommerce Modules list.
		if ( ! isset( $this->modules['woo-template'] ) ) {
			$this->modules['woo-template'] = new Modules\WooTemplate\WooTemplate();
		}

		// Modules whose key, when absent from a previously-saved options set, should be treated
		// as enabled (their intended default) rather than off. The checklist persists every
		// then-existing module with an explicit 0/1, so an absent key means "added after the last
		// save", not "user-disabled". Scoped to newly-added modules so an upgrade never silently
		// flips older modules on; everything else keeps the legacy absent-means-off behaviour.
		$default_on_when_absent = array( 'use-as-filter' );

		foreach( $this->get_list_modules() as $slug => $title ) {
			$module_default = (int)in_array( $slug, $default_on_when_absent, true );
			if ( ! isset( $this->modules[ $slug ] ) && (int) Plugin::instance()->options->get_option( "woo_modules[{$slug}]", $module_default ) > 0 ) {
				$class_name = join( '', array_map( 'ucwords', explode( '-', $slug ) ) );
				$class_path = "TrxWcext\\Core\\Api\\Woocommerce\\Modules\\{$class_name}\\{$class_name}";
				$this->modules[ $slug ] = new $class_path();
			}
		}
	}

	/**
	 * Return the shared WooExt Templates module instance.
	 *
	 * @return Modules\WooTemplate\WooTemplate|false
	 *
	 * @since 1.0
	 * @access public
	 */
	public function get_woo_template() {
		return $this->get_module( 'woo-template' );
	}

	/**
	 * Initialize module.
	 *
	 * @hook action 'trx_wcext_action/init'
	 *
	 * @since 1.0
	 * @access public
	 */
	public function init() {

		// Check if Elementor and Woocommerce are active and initialized. If not, do not initialize the plugin's functionality
		if ( ! Plugin::instance()->woocommerce->exists() ) {
			return;
		}

		// Load common frontend scripts and styles for the modules.
		add_action( 'trx_wcext_action/load_scripts', array( $this, 'load_scripts' ), 10, 1 );
		if ( Plugin::instance()->elementor->is_preview_mode() ) {
			add_action( 'wp_enqueue_scripts', array( $this, 'load_scripts' ) );
		}

		// Extend the WooCommerce product search on shop pages to also match a product's
		// unique id (GTIN, UPC, EAN, ISBN) stored in postmeta, if enabled in the options.
		if ( ! is_admin() && $this->is_search_by_unique_id_enabled() ) {
			add_filter( 'posts_search', array( $this, 'search_products_by_unique_id' ), 10, 2 );
			// When a search term exactly matches a single product's unique id, jump straight
			// to that product — so the behaviour is the same no matter which page the search
			// was started from (product archive or single product page).
			add_action( 'template_redirect', array( $this, 'redirect_search_to_unique_id_product' ) );
		}

		// Sort the product categories checklist alphabetically instead of using the WooCommerce
		// custom category order. Affects the "Product categories" metabox in the product editor
		// and the same checklist rendered inside the "Quick Edit" row of the products list.
		if ( is_admin() && $this->is_sort_product_categories_enabled() ) {
			add_filter( 'wp_terms_checklist_args', array( $this, 'sort_product_categories_checklist' ), 20, 2 );
		}
	}

	/**
	 * Load scripts and styles
	 *
	 * Enqueue module-specific scripts and styles
	 *
	 * @hook action 'wp_enqueue_scripts'
	 * @hook action 'trx_wcext_action/load_scripts'
	 * 
	 * @param string $module  Module name to load scripts for
	 * @param string $type    Type of scripts to load
	 *
	 * @since 1.0
	 * @access public
	 */
	public function load_scripts( $module = '', $type = 'all' ) {
		static $loaded = false;
		if ( $loaded ) {
			return;
		}
		wp_enqueue_style( 'trx-wcext-woocommerce-common', Plugin::instance()->files->get_file_url( TRX_WCEXT_API_WOOCOMMERCE . 'assets/css/woocommerce.css' ), array(), null );
		$loaded = true;
	}

	/**
	 * Add WooCommerce options
	 *
	 * Fills two tabs: the store-wide settings go to the "General" tab, and the modules checklist
	 * goes to the "Modules" tab, next to the widgets checklist.
	 *
	 * @hook filter 'trx_wcext_filter/options_list', 20
	 *
	 * @param array  $options  Current settings array.
	 *
	 * @return array Modified settings array.
	 *
	 * @since 1.0
	 * @access public
	 */
	public function add_options( $options ) {

		$woo_modules = Plugin::instance()->woocommerce->get_list_modules();
		$woo_keys = array();
		foreach( $woo_modules as $k => $v ) {
			$woo_keys[ $k ] = 1;
		}

		// "Modules" tab: the WooCommerce modules checklist, right above the widgets one.
		Plugin::instance()->utils->array_insert_before( $options, 'modules_info', array(
			'woo_info' => array(
				"title" => esc_html__('WooCommerce Modules', 'trx-wcext'),
				"desc" => esc_html__( 'List of available WooCommerce modules to load. Attention! After making changes to the list, be sure to save your settings before switching to other tabs, because different modules may add their own tabs to the settings page.', 'trx-wcext' ),
				"type" => "info"
			),
			'woo_modules' => array(
				"title" => esc_html__('WooCommerce Modules', 'trx-wcext'),
				"desc" => esc_html__( 'List of the available WooCommerce modules to load. Attention! If you disable a module, its settings are reset to the default values.', 'trx-wcext' ),
				"options" => $woo_modules,
				"std" => $woo_keys,
				// These modules are required and cannot be disabled in the list
				"locked" => array( 'archive-product-template', 'single-product-template' ),
				"type" => "checklist"
			),
		) );

		// "General" tab with the global shop/archive related settings.
		Plugin::instance()->utils->array_insert_after( $options, 'general_section', array(
			'search_info' => array(
				"title" => esc_html__('Search Settings', 'trx-wcext'),
				"desc" => esc_html__( 'Extending the Standard WooCommerce Search', 'trx-wcext' ),
				"type" => "info"
			),
			self::OPTION_SEARCH_BY_UNIQUE_ID => array(
				"title" => esc_html__( 'Enchance Product Search', 'trx-wcext' ),
				"label" => esc_html__( 'Add GTIN, UPC, EAN and ISBN search support', 'trx-wcext' ),
				"desc"  => esc_html__( 'Allow search products by unique id (GTIN, UPC, EAN, or ISBN) on shop pages', 'trx-wcext' ),
				"std"   => 0,
				"type"  => "checkbox"
			),
			'product_grid_info' => array(
				"title" => esc_html__('Product Grid', 'trx-wcext'),
				"desc" => esc_html__( 'Behaviour of the product grid when its list is updated', 'trx-wcext' ),
				"type" => "info"
			),
			self::OPTION_GRID_SCROLL_ON_FILTER => array(
				"title" => esc_html__( 'Scroll to the Products After Filtering', 'trx-wcext' ),
				"label" => esc_html__( 'Scroll the page to the top of the product grid', 'trx-wcext' ),
				"desc"  => esc_html__( 'Scroll the page to the top of the product grid after the filter widgets have updated the product list. Switching pages always scrolls to the grid regardless of this option', 'trx-wcext' ),
				"std"   => 0,
				"type"  => "checkbox"
			),
			'product_admin_info' => array(
				"title" => esc_html__('Product Editor', 'trx-wcext'),
				"desc" => esc_html__( 'Behaviour of the WooCommerce product editing screens in the admin area', 'trx-wcext' ),
				"type" => "info"
			),
			self::OPTION_SORT_PRODUCT_CATS => array(
				"title" => esc_html__( 'Sort Product Categories Alphabetically', 'trx-wcext' ),
				"label" => esc_html__( 'Sort the categories list by name', 'trx-wcext' ),
				"desc"  => esc_html__( 'Sort the product categories checklist alphabetically in the product editor and in the "Quick Edit" mode. If disabled, the categories are listed in the custom order defined on the "Products - Categories" page', 'trx-wcext' ),
				"std"   => 0,
				"type"  => "checkbox"
			),
		) );

		return $options;
	}

	/**
	 * Extend the WooCommerce product search to also match the unique id meta field.
	 *
	 * When a search is performed on a product archive / shop page — whether the default
	 * WooCommerce page or one substituted by a WooExt Template — the OR-ed sub-query below
	 * widens the main query so products are also found by their unique id (GTIN, UPC, EAN,
	 * ISBN) stored in postmeta under '_global_unique_id'. Non-search queries are untouched.
	 *
	 * @hook filter 'posts_search'
	 *
	 * @param string    $search  The search SQL clause (' AND ( ... )') or an empty string.
	 * @param \WP_Query $query   The current query object.
	 *
	 * @return string  The (possibly extended) search SQL clause.
	 *
	 * @since 1.0
	 * @access public
	 */
	public function search_products_by_unique_id( $search, $query ) {

		// Act only on the main front-end product search: this site-wide filter must never widen
		// sub-queries. Standalone queries (e.g. the WooCommerce Search widget's AJAX query) opt in
		// explicitly through {@see self::extend_product_search_by_unique_id()}.
		if ( ! ( $query instanceof \WP_Query ) || ! $query->is_main_query() ) {
			return $search;
		}

		return $this->extend_product_search_by_unique_id( $search, $query );
	}

	/**
	 * Whether the "Search products by unique id" option is enabled.
	 *
	 * @return bool
	 *
	 * @since 1.0
	 * @access public
	 */
	public function is_search_by_unique_id_enabled() {
		// strict_mode = false: the option may not be registered yet on early reads.
		return (int) Plugin::instance()->options->get_option( self::OPTION_SEARCH_BY_UNIQUE_ID, 0, false ) > 0;
	}

	/**
	 * Whether the product grid should be scrolled into view after the filters update its list.
	 *
	 * @return bool
	 *
	 * @since 1.0
	 * @access public
	 */
	public function is_scroll_to_grid_on_filter_enabled() {
		// strict_mode = false: the option may not be registered yet on early reads.
		return (int) Plugin::instance()->options->get_option( self::OPTION_GRID_SCROLL_ON_FILTER, 1, false ) > 0;
	}

	/**
	 * Whether the product categories checklist should be sorted alphabetically in the admin area.
	 *
	 * @return bool
	 *
	 * @since 1.0
	 * @access public
	 */
	public function is_sort_product_categories_enabled() {
		// strict_mode = false: the option may not be registered yet on early reads.
		return (int) Plugin::instance()->options->get_option( self::OPTION_SORT_PRODUCT_CATS, 0, false ) > 0;
	}

	/**
	 * Switch the product categories checklist to the alphabetical order.
	 *
	 * WooCommerce marks 'product_cat' as a sortable taxonomy, so 'wc_change_get_terms_defaults()'
	 * makes 'menu_order' (the custom order stored in the term meta 'order') the default sorting of
	 * every 'get_terms()' call that does not ask for a specific one. The checklist rendered by
	 * 'wp_terms_checklist()' - both in the "Product categories" metabox of the product editor and in
	 * the "Quick Edit" row of the products list - is exactly such a call, and it builds its own
	 * 'get_terms()' arguments internally, so the arguments filtered here cannot carry an 'orderby'.
	 *
	 * Therefore this callback only marks the beginning of the checklist rendering and installs a
	 * 'get_terms_defaults' filter that replaces the WooCommerce default with the alphabetical one for
	 * the queries made while the checklist is being built. Overriding the default (rather than the
	 * final arguments) keeps 'wc_change_pre_get_terms()' from adding its term meta join at all.
	 *
	 * @hook filter 'wp_terms_checklist_args', 20
	 *
	 * @param array|string $args     An array or string of the checklist arguments.
	 * @param int          $post_id  The post ID.
	 *
	 * @return array|string  The checklist arguments, unchanged.
	 *
	 * @since 1.0
	 * @access public
	 */
	public function sort_product_categories_checklist( $args, $post_id = 0 ) {
		if ( is_array( $args ) && ! empty( $args['taxonomy'] ) && 'product_cat' === $args['taxonomy'] ) {
			add_filter( 'get_terms_defaults', array( $this, 'sort_product_categories_terms_defaults' ), 20, 2 );
			add_filter( 'get_terms_args', array( $this, 'sort_product_categories_terms_done' ), 20, 2 );
		}
		return $args;
	}

	/**
	 * Make the alphabetical order the default one for the product categories queries of the checklist.
	 *
	 * Registered by {@see self::sort_product_categories_checklist()} only for the duration of the
	 * checklist rendering. Queries that request a specific order (e.g. the "most used" list, ordered
	 * by count) are not affected, since these arguments are defaults only.
	 *
	 * @hook filter 'get_terms_defaults', 20
	 *
	 * @param array    $defaults    An array of the default 'get_terms()' arguments.
	 * @param string[] $taxonomies  An array of the queried taxonomy names.
	 *
	 * @return array  The modified defaults.
	 *
	 * @since 1.0
	 * @access public
	 */
	public function sort_product_categories_terms_defaults( $defaults, $taxonomies ) {
		if ( in_array( 'product_cat', (array) $taxonomies, true ) ) {
			$defaults['orderby'] = 'name';
			$defaults['order']   = 'ASC';
		}
		return $defaults;
	}

	/**
	 * Detach the checklist sorting filters once the checklist has got its terms.
	 *
	 * The 'get' => 'all' query is the one 'wp_terms_checklist()' uses to fetch the full list of the
	 * terms to walk, and it is the last one it makes. This filter runs after the defaults above have
	 * already been applied to that very query, so both filters can be removed right here - keeping
	 * the alphabetical order strictly inside the checklist and out of the rest of the request.
	 *
	 * @hook filter 'get_terms_args', 20
	 *
	 * @param array    $args        An array of the 'get_terms()' arguments.
	 * @param string[] $taxonomies  An array of the queried taxonomy names.
	 *
	 * @return array  The arguments, unchanged.
	 *
	 * @since 1.0
	 * @access public
	 */
	public function sort_product_categories_terms_done( $args, $taxonomies ) {
		if ( in_array( 'product_cat', (array) $taxonomies, true ) && isset( $args['get'] ) && 'all' === $args['get'] ) {
			remove_filter( 'get_terms_defaults', array( $this, 'sort_product_categories_terms_defaults' ), 20 );
			remove_filter( 'get_terms_args', array( $this, 'sort_product_categories_terms_done' ), 20 );
		}
		return $args;
	}

	/**
	 * Extend a product search query's SQL to also match the unique id meta field.
	 *
	 * The reusable core of {@see self::search_products_by_unique_id()} without the main-query
	 * guard, so any product search query can opt in — the shop main query (via that filter) and
	 * standalone queries such as the WooCommerce Search widget's AJAX query, which register this
	 * as a scoped 'posts_search' filter around their own \WP_Query.
	 *
	 * @param string    $search  The search SQL clause (' AND ( ... )') or an empty string.
	 * @param \WP_Query $query   The query object being searched.
	 *
	 * @return string  The (possibly extended) search SQL clause.
	 *
	 * @since 1.0
	 * @access public
	 */
	public function extend_product_search_by_unique_id( $search, $query ) {
		global $wpdb;

		// Act only on a product search that actually has a search clause.
		if ( '' === $search || ! ( $query instanceof \WP_Query ) || ! $query->is_search() ) {
			return $search;
		}
		if ( ! $this->search_includes_products( $query ) ) {
			return $search;
		}

		$term = trim( (string) $query->get( 's' ) );
		if ( '' === $term ) {
			return $search;
		}

		// Build an EXISTS sub-query matching the unique id meta. A sub-query (instead of a
		// JOIN) keeps the result set free of duplicate rows and needs no extra GROUP BY.
		$like   = '%' . $wpdb->esc_like( wp_unslash( $term ) ) . '%';
		$exists = $wpdb->prepare(
			"EXISTS ( SELECT 1 FROM {$wpdb->postmeta} AS trx_wcext_uid"
			. " WHERE trx_wcext_uid.post_id = {$wpdb->posts}.ID"
			. " AND trx_wcext_uid.meta_key = %s"
			. " AND trx_wcext_uid.meta_value LIKE %s )",
			self::UNIQUE_ID_META_KEY,
			$like
		);

		// WordPress wraps the search clause in an outer group: " AND ( ... )" and may append
		// a separate " AND (post_password = '')" group after it. Insert the EXISTS right after
		// the opening parenthesis of the search group (anchored at the start, so the trailing
		// password group is never touched) to OR it with the standard title/content search.
		$search = preg_replace_callback(
			'/^(\s*AND\s*\()/i',
			function( $matches ) use ( $exists ) {
				return $matches[1] . $exists . ' OR ';
			},
			$search,
			1
		);

		return $search;
	}

	/**
	 * Determine whether a search query includes WooCommerce products in its result set.
	 *
	 * Covers three contexts where extending the search by unique id is meaningful:
	 *  - the shop / product archive search (post_type explicitly 'product') — both the default
	 *    WooCommerce page and our WooExt Template pages, whose main query resolves to 'product';
	 *  - a site-wide search form submitted from any page (no explicit post type, or 'any'),
	 *    which WordPress runs against every post type not excluded from search — and the
	 *    'product' post type is registered with exclude_from_search = false, so products are
	 *    part of that result set.
	 *
	 * Searches restricted to other post types (e.g. only 'post') return false: the OR-ed
	 * EXISTS sub-query could never surface a product there anyway, so there is nothing to add.
	 *
	 * @param \WP_Query $query  The query object.
	 *
	 * @return bool  true if products can appear in the query's results.
	 *
	 * @since 1.0
	 * @access private
	 */
	private function search_includes_products( $query ) {
		$post_type = $query->get( 'post_type' );
		// A generic search with no explicit post type (or 'any') searches every post type
		// that is not excluded from search, which includes WooCommerce products.
		if ( empty( $post_type ) || 'any' === $post_type ) {
			return true;
		}
		return 'product' === $post_type || ( is_array( $post_type ) && in_array( 'product', $post_type, true ) );
	}

	/**
	 * Redirect a search to the matching product when the search term exactly matches a
	 * single product's unique id.
	 *
	 * A unique id (GTIN, UPC, EAN, ISBN) identifies exactly one product, so when a visitor
	 * searches for a full code there is no ambiguity — send them straight to that product's
	 * page instead of a single-result listing. This makes the outcome identical regardless of
	 * where the search was started (a product archive / Product Grid page or a single product
	 * page) and regardless of the template (default WooCommerce or a WooExt Template).
	 *
	 * Only an exact, unambiguous match (one published product) triggers the redirect; partial
	 * matches fall through to the normal search results, where {@see self::search_products_by_unique_id()}
	 * still surfaces the product in the list.
	 *
	 * @hook action 'template_redirect'
	 *
	 * @return void
	 *
	 * @since 1.0
	 * @access public
	 */
	public function redirect_search_to_unique_id_product() {
		if ( is_admin() || ! is_search() ) {
			return;
		}

		global $wp_query;
		if ( ! ( $wp_query instanceof \WP_Query ) || ! $wp_query->is_main_query() ) {
			return;
		}
		if ( ! $this->search_includes_products( $wp_query ) ) {
			return;
		}

		$term = trim( (string) $wp_query->get( 's' ) );
		if ( '' === $term ) {
			return;
		}

		$product_id = $this->find_product_id_by_unique_id( $term );
		if ( $product_id > 0 ) {
			wp_safe_redirect( get_permalink( $product_id ) );
			exit;
		}
	}

	/**
	 * Find the published product whose unique id exactly matches the given value.
	 *
	 * @param string $unique_id  The unique id value (GTIN, UPC, EAN, ISBN) to look up.
	 *
	 * @return int  The product post ID, or 0 when there is no match or more than one match
	 *              (an ambiguous result is left for the normal search results to handle).
	 *
	 * @since 1.0
	 * @access private
	 */
	private function find_product_id_by_unique_id( $unique_id ) {
		global $wpdb;

		// LIMIT 2 so a non-unique value (which should not happen for a unique id) can be
		// detected and skipped rather than redirecting to an arbitrary one of several matches.
		$ids = $wpdb->get_col( $wpdb->prepare(
			"SELECT p.ID FROM {$wpdb->posts} AS p"
			. " INNER JOIN {$wpdb->postmeta} AS pm ON pm.post_id = p.ID"
			. " WHERE p.post_type = 'product' AND p.post_status = 'publish'"
			. " AND pm.meta_key = %s AND pm.meta_value = %s"
			. " LIMIT 2",
			self::UNIQUE_ID_META_KEY,
			wp_unslash( $unique_id )
		) );

		return ( is_array( $ids ) && 1 === count( $ids ) ) ? (int) $ids[0] : 0;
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
					"archive-product-template" => __( 'Archive Product Template', 'trx-wcext' ),
					"single-product-template" => __( 'Single Product Template', 'trx-wcext' ),
					"swatches" => __( 'Swatches', 'trx-wcext' ),
					"use-as-filter" => __( 'Use Attribute as Filter', 'trx-wcext' ),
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

	/**
	 * Check if plugin Woocommerce is active
	 *
	 * @return bool  true if a plugin Woocommerce is installed and activated
	 *
	 * @since 1.0
	 * @access public
	 */
	public function exists() {
		return class_exists( 'Woocommerce' );
	}

	/**
	 * Load the WooCommerce frontend session/cart if it is not initialized yet.
	 *
	 * In the Elementor editor widgets are rendered inside the wp-admin request
	 * (post.php?action=elementor), where WooCommerce does not create the frontend
	 * cart. Shortcodes like [woocommerce_checkout] and [woocommerce_cart] abort
	 * when WC()->cart is null, so such widgets show no content in the editor.
	 *
	 * @since 1.0
	 * @access public
	 */
	public function maybe_load_cart() {
		if ( $this->exists() && is_null( WC()->cart ) && function_exists( 'wc_load_cart' ) ) {
			wc_load_cart();
		}
	}

}
