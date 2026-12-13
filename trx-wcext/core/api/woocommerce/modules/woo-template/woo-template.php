<?php
namespace TrxWcext\Core\Api\Woocommerce\Modules\WooTemplate;

use TrxWcext\Core\Api\Woocommerce\Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

/**
 * WooExt Templates module — shared infrastructure.
 *
 * Owns the single 'woo-template' custom post type and the type catalog ({@see Types})
 * that the template renderer modules (Shop Page, Single Product, Custom Tab, Size
 * Guide, Wishlist, Compare) all consume. Further components added in later subtasks:
 * meta-box, admin list tabs, "Add New" popup + template library, the shared resolver,
 * the Templates options section, the Cart/Checkout/My-Account page overrides, and the
 * data migration.
 *
 * Unlike the renderer modules this module is always loaded (it is infrastructure the
 * renderers depend on), so it has no on/off toggle in the WooCommerce Modules list.
 *
 * @since 1.0
 */
class WooTemplate extends Base {

	/**
	 * Per-request cache of the current page's resolved woo-template ID.
	 *
	 * `null` until first resolved. The result is cached once it is definitive — either a
	 * matching template was found (> 0), or the main query has been parsed (so a 0 is
	 * final and not just "the query isn't ready yet").
	 *
	 * @var int|null
	 */
	private static $current_template_id = null;

	/**
	 * Load module components.
	 *
	 * @hook action 'trx_wcext_action/load', 2
	 *
	 * @since 1.0
	 * @access public
	 */
	public function load() {
		$this->add_component( 'post_type',     new PostType() );
		$this->add_component( 'meta_box',      new MetaBox() );
		$this->add_component( 'admin_list',    new AdminList() );
		$this->add_component( 'add_new',       new AddNew() );
		$this->add_component( 'options',       new Options() );
		$this->add_component( 'page_override', new PageOverride() );
		$this->add_component( 'permalink',     new Permalink() );
		$this->add_component( 'migration',     new Migration() );
	}

	/**
	 * Register hooks.
	 *
	 * @hook action 'trx_wcext_action/hooks'
	 *
	 * @since 1.0
	 * @access public
	 */
	public function hooks() {
		add_filter( 'trx_wcext_filter/is_woocommerce_template', array( $this, 'is_woocommerce_template' ) );
		add_filter( 'trx_wcext_filter/woocommerce_template_id', array( $this, 'woocommerce_template_id' ) );

		// Prime the substituting template's Elementor assets before Elementor enqueues
		// frontend styles (its own `enqueue_styles` runs on `wp_enqueue_scripts` at
		// priority 20), so the Atomic (V4) styles manager picks them up. See
		// {@see self::prime_template_assets()}.
		add_action( 'wp_enqueue_scripts', array( $this, 'prime_template_assets' ), 9 );

		// Rebuild Elementor's generated CSS once after the site is moved to a new
		// environment (different domain / uploads path). See {@see self::maybe_flush_elementor_cache_on_move()}.
		add_action( 'wp_loaded', array( $this, 'maybe_flush_elementor_cache_on_move' ) );
	}

	/**
	 * Option storing the environment fingerprint Elementor's CSS cache was last built for.
	 *
	 * @var string
	 */
	const ENV_FINGERPRINT_OPTION = 'trx_wcext_elementor_env';

	/**
	 * Regenerate Elementor's generated CSS once when the site is moved to a new environment.
	 *
	 * Elementor's Atomic (V4) styles manager tracks whether a generated CSS file is up to date
	 * with a cache-validity flag stored in the options table ({@see \Elementor\Modules\
	 * AtomicWidgets\Styles\CacheValidity\Cache_Validity}), separately from the actual file in
	 * `uploads/elementor/css/`. When a site is copied to another domain — the database (with the
	 * flags) comes over but the generated `uploads` files do not — the flag still says "valid"
	 * while the `local-{id}-frontend-*.css` file is gone. In that state
	 * {@see \Elementor\Modules\AtomicWidgets\Styles\CSS_Files_Manager::get()} returns null and
	 * does NOT regenerate the file, so atomic base + local styles silently disappear (unlike the
	 * V3 per-post CSS, which self-heals). Our substituted Cart/Checkout/Shop/etc. templates are
	 * the visible victims.
	 *
	 * We fingerprint the environment (home URL + uploads base dir); when it changes we run
	 * Elementor's own cache flush — the programmatic equivalent of "Elementor → Tools →
	 * Regenerate Files & Data" — which fires `elementor/core/files/clear_cache`. Elementor's
	 * atomic style modules listen for that and invalidate their cache, so every file (V3, atomic
	 * base and local) is rebuilt on the next view. Runs at most once per environment.
	 *
	 * @hook action 'wp_loaded'
	 *
	 * @since 1.0
	 * @access public
	 */
	public function maybe_flush_elementor_cache_on_move() {
		if ( ! class_exists( '\\Elementor\\Plugin' ) ) {
			return;
		}

		$upload      = wp_upload_dir();
		$fingerprint = md5( home_url() . '|' . ( isset( $upload['basedir'] ) ? $upload['basedir'] : '' ) );
		$stored      = (string) get_option( self::ENV_FINGERPRINT_OPTION, '' );

		if ( $stored === $fingerprint ) {
			return;
		}

		// First run on this install (no stored fingerprint): just record it. There is no stale
		// cache of ours to clear — freshly imported templates regenerate their CSS lazily.
		if ( '' !== $stored
			&& isset( \Elementor\Plugin::$instance->files_manager )
			&& method_exists( \Elementor\Plugin::$instance->files_manager, 'clear_cache' ) ) {
			\Elementor\Plugin::$instance->files_manager->clear_cache();
		}

		update_option( self::ENV_FINGERPRINT_OPTION, $fingerprint, false );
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
	}

	/**
	 * Return true if the specified (or current) page is one of this plugin's template pages.
	 *
	 * When an ID is given, it is a direct post-type check. When no ID is given, the current
	 * page qualifies in two ways: it is itself a woo-template post (e.g. a Wishlist/Compare
	 * page reached by a direct link), OR it is a WooCommerce page (shop, single product,
	 * cart, checkout, my account) whose output is replaced by a woo-template via
	 * `template_include` — in which case {@see self::woocommerce_template_id()} resolves the
	 * substituting post.
	 *
	 * @hooked trx_wcext_filter/is_woocommerce_template
	 *
	 * @param int $id  Checking page ID (default 0 = current page).
	 *
	 * @return bool
	 */
	public function is_woocommerce_template( $id = 0 ) {
		if ( 0 !== (int) $id ) {
			return PostType::POST_TYPE === get_post_type( (int) $id );
		}
		return $this->woocommerce_template_id() > 0;
	}

	/**
	 * Resolve the woo-template post ID used to render the current page, or 0.
	 *
	 * Aggregates every way a woo-template can back the current request:
	 * - the current page IS a woo-template post (viewed directly);
	 * - a Shop Page template overrides a product archive (shop / category / tag);
	 * - a Single Product template overrides a product page;
	 * - a Cart / Checkout / My Account template overrides that singleton page.
	 *
	 * The result is cached for the rest of the request. Because these filters are often
	 * called early (e.g. on `after_setup_theme`) — before the main query is parsed and the
	 * conditional tags it relies on are reliable — the cache is only frozen once the answer
	 * is definitive: a positive match, or any result after the `wp` action has run.
	 *
	 * @hooked trx_wcext_filter/woocommerce_template_id
	 *
	 * @param int $id  Incoming template page ID (default 0). Returned as-is when the current
	 *                 page is not backed by a woo-template.
	 *
	 * @return int  woo-template post ID, or the incoming $id.
	 */
	public function woocommerce_template_id( $id = 0 ) {
		if ( null === self::$current_template_id ) {
			$resolved = $this->resolve_current_template_id();
			if ( $resolved > 0 || did_action( 'wp' ) ) {
				self::$current_template_id = $resolved;
			} else {
				// Query not parsed yet — the answer isn't reliable, so don't cache a 0.
				return (int) $id;
			}
		}
		return self::$current_template_id > 0 ? self::$current_template_id : (int) $id;
	}

	/**
	 * Register the substituting woo-template post with Elementor's render pipeline so its
	 * Atomic (V4) styles are enqueued.
	 *
	 * When a renderer module replaces a WooCommerce page via `template_include`, the page
	 * actually queried (Shop / product / Cart / Checkout / My Account) is what Elementor
	 * "renders" during `wp_enqueue_scripts` — it fires `elementor/post/render` for the
	 * queried post and then `elementor/frontend/after_enqueue_post_styles`, which is when
	 * {@see \Elementor\Modules\AtomicWidgets\Styles\Atomic_Styles_Manager} enqueues atomic
	 * styles. That manager only enqueues styles for posts that fired `elementor/post/render`
	 * before that point; it even skips its base styles entirely when no post did. Our
	 * woo-template content is only rendered later, in the page-override template body (via
	 * `get_builder_content_for_display()`), which does not fire `elementor/post/render` — so
	 * the queried WooCommerce page, built without the atomic editor, never primes the atomic
	 * base styles nor our template's per-element style overrides, and they go missing.
	 *
	 * Firing `elementor/post/render` for our template here (priority 9, before Elementor's
	 * `enqueue_styles` at 20) adds it to the manager's post list in time, so both the atomic
	 * base styles and the template's local styles are rendered and enqueued.
	 *
	 * @hook action 'wp_enqueue_scripts', 9
	 *
	 * @since 1.0
	 * @access public
	 */
	public function prime_template_assets() {
		if ( ! class_exists( '\\Elementor\\Plugin' ) ) {
			return;
		}

		// In the editor/preview Elementor primes the previewed post itself.
		if ( \Elementor\Plugin::instance()->preview->is_preview_mode() ) {
			return;
		}

		$template_id = (int) apply_filters( 'trx_wcext_filter/woocommerce_template_id', 0 );
		if ( $template_id < 1 ) {
			return;
		}

		// When the woo-template post is the queried object itself (viewed directly),
		// Elementor already primes it through the main query — nothing to add.
		if ( $template_id === (int) get_the_ID() ) {
			return;
		}

		$document = \Elementor\Plugin::instance()->documents->get( $template_id );
		if ( ! $document || ! $document->is_built_with_elementor() ) {
			return;
		}

		do_action( 'elementor/post/render', $template_id );
	}

	/**
	 * Compute the woo-template post ID backing the current page (uncached).
	 *
	 * @return int  woo-template post ID, or 0.
	 *
	 * @since 1.0
	 * @access private
	 */
	private function resolve_current_template_id() {
		// The current page is itself a woo-template post (direct link, e.g. Wishlist/Compare).
		if ( is_singular( PostType::POST_TYPE ) ) {
			return (int) get_queried_object_id();
		}

		// A renderer module substitutes a woo-template for the current WooCommerce context.
		$candidates = array(
			'trx_wcext_filter/woocommerce_archive_template_id',
			'trx_wcext_filter/woocommerce_single_product_template_id',
			'trx_wcext_filter/woocommerce_singleton_template_id',
		);
		foreach ( $candidates as $filter ) {
			$post_id = (int) apply_filters( $filter, 0 );
			if ( $post_id > 0 ) {
				return $post_id;
			}
		}

		return 0;
	}

}
