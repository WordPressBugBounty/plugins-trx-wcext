<?php
namespace TrxWcext\Core\Api\Woocommerce\Modules\WooTemplate;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

/**
 * One-time data migration to the unified WooExt Templates system.
 *
 * Versioned and idempotent (guarded by the `trx_wcext_db_version` option). Converts the
 * legacy data — the archive / single product template plugin options — into `woo-template`
 * posts. In addition, the WooCommerce Shop /
 * Cart / Checkout / My Account pages are converted when they are built with Elementor and
 * contain our matching widget. Post IDs are preserved (only the post_type + meta change),
 * so per-product overrides and any other references stay valid.
 *
 * Meta keys are hard-coded (a migration is a snapshot in time and must not drift with later
 * constant renames).
 *
 * @since 1.0
 */
class Migration {

	/**
	 * DB version option + current target.
	 */
	const VERSION_OPTION = 'trx_wcext_db_version';
	const TARGET_VERSION = 2;

	/**
	 * The single WP option holding all plugin option values.
	 */
	const PLUGIN_OPTIONS_KEY = 'trx_wcext_options';

	/**
	 * Unified post type + meta keys (snapshot).
	 */
	const POST_TYPE    = 'trx_wcext_template';
	const META_TYPE    = '_trx_wcext_wt_type';
	const META_INCLUDE = '_trx_wcext_wt_include';
	const META_EXCLUDE = '_trx_wcext_wt_exclude';

	/**
	 * Constructor — register hooks.
	 *
	 * @since 1.0
	 * @access public
	 */
	public function __construct() {
		add_action( 'admin_init', array( $this, 'maybe_migrate' ) );
	}

	/**
	 * Run the migration when the stored DB version is behind the target.
	 *
	 * @hook action 'admin_init'
	 *
	 * @since 1.0
	 * @access public
	 */
	public function maybe_migrate() {
		$current = (int) get_option( self::VERSION_OPTION, 0 );
		if ( $current >= self::TARGET_VERSION ) {
			return;
		}

		if ( $current < 1 ) {
			$this->migrate_to_1();
		}

		if ( $current < 2 ) {
			$this->migrate_to_2();
		}

		update_option( self::VERSION_OPTION, self::TARGET_VERSION );
		flush_rewrite_rules();
	}

	/**
	 * Migration step → version 1: unify all legacy data onto `woo-template`.
	 *
	 * @since 1.0
	 * @access private
	 */
	private function migrate_to_1() {

		$saved = get_option( self::PLUGIN_OPTIONS_KEY, array() );
		if ( ! is_array( $saved ) ) {
			$saved = array();
		}

		// 1–2: archive / single category→page repeaters → shop-page / single-product templates.
		$this->convert_template_option( $saved, 'archive_product_template', 'shop-page' );
		$this->convert_template_option( $saved, 'single_product_template', 'single-product' );

		// 3: WooCommerce Shop / Cart / Checkout / My Account pages built with our Elementor widgets.
		$this->convert_wc_pages( $saved );

		update_option( self::PLUGIN_OPTIONS_KEY, $saved );
	}

	/**
	 * Migration step → version 2: re-home posts left under the pre-release CPT name.
	 *
	 * The template CPT was renamed from `woo-template` to `trx_wcext_template` for the
	 * WordPress.org release. Installs that ran a pre-rename build (manual templates, or
	 * migrate_to_1() output) hold posts under the old `woo-template` type and already have
	 * `trx_wcext_db_version` >= 1, so migrate_to_1() will not touch them again. Without this
	 * step those posts are orphaned by the rename. Re-point them at the current post type;
	 * IDs, meta and content are untouched.
	 *
	 * @since 1.0.1
	 * @access private
	 */
	private function migrate_to_2() {
		global $wpdb;

		$ids = $wpdb->get_col(
			$wpdb->prepare( "SELECT ID FROM {$wpdb->posts} WHERE post_type = %s", 'woo-template' )
		);
		if ( empty( $ids ) ) {
			return;
		}

		$wpdb->update(
			$wpdb->posts,
			array( 'post_type' => self::POST_TYPE ),
			array( 'post_type' => 'woo-template' )
		);

		// Drop the stale per-post caches so the new post type is seen immediately.
		foreach ( $ids as $id ) {
			clean_post_cache( (int) $id );
		}
	}

	/**
	 * Convert a category→page repeater option into woo-template posts.
	 *
	 * @param array  $saved      Plugin options blob (read-only here).
	 * @param string $option_key 'archive_product_template' | 'single_product_template'.
	 * @param string $new_type   Target template type slug.
	 *
	 * @since 1.0
	 * @access private
	 */
	private function convert_template_option( $saved, $option_key, $new_type ) {
		if ( empty( $saved[ $option_key ] ) || ! is_array( $saved[ $option_key ] ) ) {
			return;
		}

		// Group page id → list of categories (empty category → 'all').
		$page_cats = array();
		foreach ( $saved[ $option_key ] as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			$page = isset( $row['page'] ) ? (int) $row['page'] : 0;
			if ( $page <= 0 ) {
				continue;
			}
			$cat = isset( $row['category'] ) ? $row['category'] : '';
			if ( ! isset( $page_cats[ $page ] ) ) {
				$page_cats[ $page ] = array();
			}
			$page_cats[ $page ][] = ( '' === $cat || 0 === (int) $cat ) ? 'all' : (int) $cat;
		}

		foreach ( $page_cats as $page_id => $cats ) {
			$this->convert_page_to_template( (int) $page_id, $new_type, $cats );
		}
	}

	/**
	 * Convert a single page into a woo-template of a given type with the given Include cats.
	 *
	 * If the page was already converted to a woo-template of the SAME type, merge the Include
	 * categories. If it is a woo-template of a DIFFERENT type (used by two contexts), clone it.
	 *
	 * @param int   $page_id  Page ID.
	 * @param string $new_type Target template type slug.
	 * @param array  $cats     Category IDs / 'all' tokens.
	 *
	 * @since 1.0
	 * @access private
	 */
	private function convert_page_to_template( $page_id, $new_type, $cats ) {
		if ( $page_id <= 0 || ! get_post( $page_id ) ) {
			return;
		}

		if ( self::POST_TYPE === get_post_type( $page_id ) ) {
			$existing_type = (string) get_post_meta( $page_id, self::META_TYPE, true );
			if ( $existing_type === $new_type ) {
				$this->merge_include( $page_id, $cats );
			} else {
				$this->clone_page_as_template( $page_id, $new_type, $cats );
			}
			return;
		}

		$this->set_post_type_woo_template( $page_id );
		update_post_meta( $page_id, self::META_TYPE, $new_type );
		update_post_meta( $page_id, self::META_INCLUDE, $this->normalize_cats( $cats ) );
		update_post_meta( $page_id, self::META_EXCLUDE, array() );
	}

	/**
	 * Convert the WooCommerce Shop / Cart / Checkout / My Account pages.
	 *
	 * Each WooCommerce page is converted only when it is built with Elementor and contains
	 * the matching plugin widget — otherwise it is a native WooCommerce page and is left
	 * untouched. The Shop page becomes a `shop-page` template with Include = All products
	 * (auto-resolved); the singleton pages become their type and are written to the new
	 * plugin option.
	 *
	 * @param array &$saved Plugin options blob (mutated for the singleton option types).
	 *
	 * @since 1.0
	 * @access private
	 */
	private function convert_wc_pages( &$saved ) {
		if ( ! function_exists( 'wc_get_page_id' ) ) {
			return;
		}

		// WC page slug, widget name, target type, plugin option key ('' = auto-resolved type).
		$pages = array(
			array( 'shop',      'trx-wcext-product-grid', 'shop-page',  '' ),
			array( 'cart',      'trx-wcext-cart',         'cart',       'woo_template_cart' ),
			array( 'checkout',  'trx-wcext-checkout',     'checkout',   'woo_template_checkout' ),
			array( 'myaccount', 'trx-wcext-my-account',   'my-account', 'woo_template_my_account' ),
		);

		foreach ( $pages as $page ) {
			list( $wc_page, $widget, $new_type, $option_key ) = $page;

			$page_id = (int) wc_get_page_id( $wc_page );
			if ( $page_id <= 0 || ! get_post( $page_id ) ) {
				continue;
			}
			if ( ! $this->page_has_elementor_widget( $page_id, $widget ) ) {
				continue;
			}

			// Shop page is auto-resolved via Include = All products; singletons have no categories.
			$cats = ( 'shop-page' === $new_type ) ? array( 'all' ) : array();

			$target_id = $page_id;

			if ( self::POST_TYPE === get_post_type( $page_id ) ) {
				$existing_type = (string) get_post_meta( $page_id, self::META_TYPE, true );
				if ( $existing_type === $new_type ) {
					if ( ! empty( $cats ) ) {
						$this->merge_include( $page_id, $cats );
					}
				} else {
					$target_id = $this->clone_page_as_template( $page_id, $new_type, $cats );
				}
			} else {
				$this->set_post_type_woo_template( $page_id );
				update_post_meta( $page_id, self::META_TYPE, $new_type );
				update_post_meta( $page_id, self::META_INCLUDE, $this->normalize_cats( $cats ) );
				update_post_meta( $page_id, self::META_EXCLUDE, array() );
			}

			if ( '' !== $option_key && $target_id > 0 ) {
				$saved[ $option_key ] = $target_id;
			}
		}
	}

	/**
	 * Whether a page is built with Elementor and contains a given widget.
	 *
	 * @param int    $page_id Page ID.
	 * @param string $widget  Elementor widget name (e.g. 'trx-wcext-cart').
	 * @return bool
	 *
	 * @since 1.0
	 * @access private
	 */
	private function page_has_elementor_widget( $page_id, $widget ) {
		if ( 'builder' !== get_post_meta( $page_id, '_elementor_edit_mode', true ) ) {
			return false;
		}

		$data = get_post_meta( $page_id, '_elementor_data', true );
		if ( is_string( $data ) ) {
			$data = json_decode( $data, true );
		}
		if ( ! is_array( $data ) ) {
			return false;
		}

		return $this->elements_contain_widget( $data, $widget );
	}

	/**
	 * Recursively search an Elementor element tree for a widget by name.
	 *
	 * @param array  $elements Elementor elements (decoded `_elementor_data`).
	 * @param string $widget   Elementor widget name.
	 * @return bool
	 *
	 * @since 1.0
	 * @access private
	 */
	private function elements_contain_widget( $elements, $widget ) {
		foreach ( $elements as $element ) {
			if ( ! is_array( $element ) ) {
				continue;
			}
			if ( isset( $element['widgetType'] ) && $element['widgetType'] === $widget ) {
				return true;
			}
			if ( ! empty( $element['elements'] ) && is_array( $element['elements'] ) ) {
				if ( $this->elements_contain_widget( $element['elements'], $widget ) ) {
					return true;
				}
			}
		}
		return false;
	}

	/**
	 * Clone a page into a new woo-template post (used when one page serves two contexts).
	 *
	 * @param int    $source_id Source page ID.
	 * @param string $new_type  Target template type slug.
	 * @param array  $cats      Category IDs / 'all' tokens.
	 * @return int  New post ID, or 0 on failure.
	 *
	 * @since 1.0
	 * @access private
	 */
	private function clone_page_as_template( $source_id, $new_type, $cats ) {
		$source = get_post( $source_id );
		if ( ! $source ) {
			return 0;
		}

		$new_id = wp_insert_post( array(
			'post_type'    => self::POST_TYPE,
			'post_status'  => 'publish',
			'post_title'   => $source->post_title,
			'post_content' => $source->post_content,
		) );
		if ( is_wp_error( $new_id ) || ! $new_id ) {
			return 0;
		}

		update_post_meta( $new_id, self::META_TYPE, $new_type );
		update_post_meta( $new_id, self::META_INCLUDE, $this->normalize_cats( $cats ) );
		update_post_meta( $new_id, self::META_EXCLUDE, array() );

		// Copy Elementor data so the clone renders identically.
		foreach ( array( '_elementor_edit_mode', '_elementor_template_type', '_elementor_version', '_elementor_page_settings' ) as $key ) {
			if ( metadata_exists( 'post', $source_id, $key ) ) {
				update_post_meta( $new_id, $key, get_post_meta( $source_id, $key, true ) );
			}
		}
		if ( metadata_exists( 'post', $source_id, '_elementor_data' ) ) {
			// _elementor_data is stored slashed.
			update_metadata( 'post', $new_id, '_elementor_data', wp_slash( get_post_meta( $source_id, '_elementor_data', true ) ) );
		}

		return (int) $new_id;
	}

	/**
	 * Change a post's type to woo-template (direct, to avoid save_post side effects).
	 *
	 * @param int $post_id Post ID.
	 *
	 * @since 1.0
	 * @access private
	 */
	private function set_post_type_woo_template( $post_id ) {
		global $wpdb;
		$wpdb->update( $wpdb->posts, array( 'post_type' => self::POST_TYPE ), array( 'ID' => (int) $post_id ) );
		clean_post_cache( (int) $post_id );
	}

	/**
	 * Normalize a list of categories into the Include meta shape.
	 *
	 * @param array $cats Category IDs / 'all' tokens.
	 * @return array  array('all') or array<int>.
	 *
	 * @since 1.0
	 * @access private
	 */
	private function normalize_cats( $cats ) {
		if ( in_array( 'all', $cats, true ) ) {
			return array( 'all' );
		}
		$ids = array();
		foreach ( $cats as $c ) {
			$c = (int) $c;
			if ( $c > 0 && ! in_array( $c, $ids, true ) ) {
				$ids[] = $c;
			}
		}
		return $ids;
	}

	/**
	 * Merge categories into an existing template's Include meta.
	 *
	 * @param int   $page_id Post ID.
	 * @param array $cats    Category IDs / 'all' tokens to add.
	 *
	 * @since 1.0
	 * @access private
	 */
	private function merge_include( $page_id, $cats ) {
		$existing = (array) get_post_meta( $page_id, self::META_INCLUDE, true );
		update_post_meta( $page_id, self::META_INCLUDE, $this->normalize_cats( array_merge( $existing, $cats ) ) );
	}

}
