<?php
namespace TrxWcext\Core\Api\Woocommerce\Modules\WooTemplate;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

/**
 * WooExt Templates custom post type.
 *
 * Registers the shared 'woo-template' post type, enables Elementor editor support,
 * and places the admin submenu ("TRX Woo Templates") next to the plugin's own
 * "TRX Woo Extensions" item: under the ThemeREX Addons "Theme Panel" when that
 * plugin is active, otherwise under the WooCommerce menu. Every template — Shop
 * Page, Single Product, Cart, Checkout, My Account, Custom Tab, Size Guide,
 * Wishlist, Compare — is a post of this single type, distinguished by the
 * `_trx_wcext_wt_type` meta (see {@see Types}).
 *
 * @since 1.0
 */
class PostType {

	/**
	 * Post type name (the registered post-type identifier / query var).
	 */
	const POST_TYPE = 'trx_wcext_template';

	/**
	 * Rewrite slug used in the CPT's permalinks and, therefore, in the regex keys of the
	 * persisted `rewrite_rules` option. It is intentionally distinct from {@see self::POST_TYPE}
	 * (WordPress does not allow underscores in a rewrite slug), so any code that needs to
	 * recognise this CPT's rules in `rewrite_rules` MUST match against this slug, not the
	 * post-type name (see {@see Permalink::cpt_rules_missing()}).
	 */
	const REWRITE_SLUG = 'trx-wcext-template';

	/**
	 * Constructor — register hooks.
	 *
	 * @since 1.0
	 * @access public
	 */
	public function __construct() {
		add_action( 'init', array( $this, 'register' ), 5 );
		add_filter( 'template_include', array( $this, 'override_single_template' ), 999 );
		add_filter( 'elementor/cpt_support', array( $this, 'add_elementor_cpt_support' ) );
		add_action( 'trx_wcext_action/setup_elementor_options', array( $this, 'add_elementor_cpt_support_option' ) );
		// When ThemeREX Addons is active, add the admin submenu to its "Theme Panel"
		// right after the plugin's own "TRX Woo Extensions" item (registered at the
		// default priority 10 in core/options/customizer.php). When that plugin is
		// inactive the submenu is added to the bottom of the WooCommerce menu —
		// priority 99 runs after WooCommerce registers its own submenu items (which
		// it does at priorities up to 70), so the item is appended last.
		if ( defined( 'TRX_ADDONS_VERSION' ) ) {
			add_filter( 'trx_addons_filter_add_theme_panel_pages', array( $this, 'theme_menu' ), 11 );
		} else {
			add_action( 'admin_menu', array( $this, 'woocommerce_menu' ), 99 );
		}
	}

	/**
	 * Register the 'woo-template' post type.
	 *
	 * @hook action 'init', 5
	 *
	 * @since 1.0
	 * @access public
	 */
	public function register() {

		$labels = array(
			'name'               => _x( 'TRX Woo Templates', 'Post Type General Name', 'trx-wcext' ),
			'singular_name'      => _x( 'TRX Woo Template', 'Post Type Singular Name', 'trx-wcext' ),
			'menu_name'          => __( 'TRX Woo Templates', 'trx-wcext' ),
			'name_admin_bar'     => __( 'TRX Woo Template', 'trx-wcext' ),
			'all_items'          => __( 'TRX Woo Templates', 'trx-wcext' ),
			'add_new'            => __( 'Add New', 'trx-wcext' ),
			'add_new_item'       => __( 'Add New Template', 'trx-wcext' ),
			'new_item'           => __( 'New Template', 'trx-wcext' ),
			'edit_item'          => __( 'Edit Template', 'trx-wcext' ),
			'view_item'          => __( 'View Template', 'trx-wcext' ),
			'search_items'       => __( 'Search Templates', 'trx-wcext' ),
			'not_found'          => __( 'No templates found', 'trx-wcext' ),
			'not_found_in_trash' => __( 'No templates found in Trash', 'trx-wcext' ),
		);

		$args = array(
			'labels'              => $labels,
			// Public + publicly_queryable are required so Elementor's editor can load a
			// preview iframe, and so singleton template posts (Wishlist / Compare) have a
			// real front-end URL. Search and archives are disabled — most templates are
			// embedded inside product / shop pages, not consumed as standalone destinations.
			'public'              => true,
			'publicly_queryable'  => true,
			'exclude_from_search' => true,
			'show_ui'             => true,
			// The admin submenu is added manually — to the ThemeREX Addons "Theme
			// Panel" (theme_menu()) or to the WooCommerce menu (woocommerce_menu()) —
			// so the automatic placement is suppressed here.
			'show_in_menu'        => false,
			'show_in_rest'        => true,
			'capability_type'     => 'post',
			'map_meta_cap'        => true,
			'hierarchical'        => false,
			'has_archive'         => false,
			'rewrite'             => array(
				'slug'       => self::REWRITE_SLUG,
				'with_front' => false,
			),
			'query_var'           => true,
			'menu_icon'           => 'dashicons-welcome-widgets-menus',
			'supports'            => array( 'title', 'editor', 'revisions', 'author', 'page-attributes' ),
		);

		register_post_type( self::POST_TYPE, $args );

		// Explicit Elementor support — required even when 'editor' is in $supports
		// because Elementor maintains its own list of allowed post types.
		add_post_type_support( self::POST_TYPE, 'elementor' );
	}

	/**
	 * Add the "TRX Woo Templates" submenu to the ThemeREX Addons "Theme Panel".
	 *
	 * Mirrors how the plugin's own "TRX Woo Extensions" options page is added
	 * (see core/options/customizer.php). Registered at priority 11 so this item
	 * lands right after that one in the panel's submenu. The entry is a direct link
	 * to the post-type list table (empty callback), not a rendered page.
	 *
	 * @hooked filter 'trx_addons_filter_add_theme_panel_pages', 11
	 *
	 * @param array $list  List of theme panel pages.
	 * @return array  Updated list with the "TRX Woo Templates" item appended.
	 *
	 * @since 1.0
	 * @access public
	 */
	public function theme_menu( $list ) {
		$list[] = array(
			__( 'TRX Woo Templates', 'trx-wcext' ),       // page_title
			__( 'TRX Woo Templates', 'trx-wcext' ),       // menu_title
			'edit_posts',                                  // capability
			'edit.php?post_type=' . self::POST_TYPE,       // menu_slug (direct link)
			'',                                            // callback (unused for a link)
			'dashicons-welcome-widgets-menus',             // icon
		);
		return $list;
	}

	/**
	 * Add the "TRX Woo Templates" submenu to the bottom of the WooCommerce menu.
	 *
	 * Used when ThemeREX Addons is inactive. Hooked at a late priority (see the
	 * constructor) so the item is appended after WooCommerce's own submenu entries.
	 * The entry is a direct link to the post-type list table.
	 *
	 * @hook action 'admin_menu', 99
	 *
	 * @since 1.0
	 * @access public
	 */
	public function woocommerce_menu() {
		add_submenu_page(
			'woocommerce',                              // parent slug
			__( 'TRX Woo Templates', 'trx-wcext' ),     // page_title
			__( 'TRX Woo Templates', 'trx-wcext' ),     // menu_title
			'edit_posts',                               // capability
			'edit.php?post_type=' . self::POST_TYPE     // menu_slug (direct link)
		);
	}

	/**
	 * Override the singular template for woo-template posts.
	 *
	 * Elementor's editor requires a public preview URL whose template calls
	 * `the_content()`; without it the editor reports "the content area was not
	 * found in your page". This shared template also renders the public view of
	 * singleton templates (Wishlist / Compare) that the buttons link to.
	 *
	 * @hook filter 'template_include', 999
	 *
	 * @param string $template Resolved template path.
	 * @return string
	 *
	 * @since 1.0
	 * @access public
	 */
	public function override_single_template( $template ) {
		if ( ! is_singular( self::POST_TYPE ) ) {
			return $template;
		}
		$custom = TRX_WCEXT_DIR . TRX_WCEXT_API_WOOCOMMERCE . 'modules/woo-template/templates/single-woo-template.php';
		if ( file_exists( $custom ) ) {
			return $custom;
		}
		return $template;
	}

	/**
	 * Opt the 'woo-template' post type into Elementor's allowed CPT list.
	 *
	 * @hook filter 'elementor/cpt_support'
	 *
	 * @param array $cpts Currently supported CPTs.
	 * @return array
	 *
	 * @since 1.0
	 * @access public
	 */
	public function add_elementor_cpt_support( $cpts ) {
		if ( is_array( $cpts ) && ! in_array( self::POST_TYPE, $cpts, true ) ) {
			$cpts[] = self::POST_TYPE;
		}
		return $cpts;
	}

	/**
	 * Ensure the 'woo-template' post type is included in the saved Elementor CPT support options.
	 *
	 * @hooked action 'trx_wcext_action/setup_elementor_options'
	 */
	public function add_elementor_cpt_support_option() {
		if ( ( $cpts = get_option( 'elementor_cpt_support', false ) ) === false || ! is_array( $cpts ) ) {
			return;
		}
		if ( is_array( $cpts ) && ! in_array( self::POST_TYPE, $cpts, true ) ) {
			$cpts[] = self::POST_TYPE;
			update_option( 'elementor_cpt_support', $cpts );
		}
	}

}
