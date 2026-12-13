<?php
namespace TrxWcext\Core\Api\Woocommerce\Modules\WooTemplate;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

/**
 * Pretty permalinks for standalone singleton templates (Wishlist / Compare).
 *
 * Most woo-template posts are either embedded inside product / shop pages or override a
 * native WooCommerce page, so they never need a URL of their own. Two singleton types —
 * Wishlist and Compare — ARE linked to directly (from their header buttons), and a plain
 * CPT permalink reads as /woo-template/<slug>. This component drops that prefix so those
 * two pages resolve at a top-level /<slug>/ like an ordinary page.
 *
 * Only types whose descriptor sets 'public_url' => true are handled (see {@see Types}).
 * For each such type the post chosen in its plugin option gets:
 *   - a top-level rewrite rule  ^<post_name>/?$  →  the woo-template single query,
 *   - a filtered permalink so get_permalink() (and every link built from it) yields
 *     /<post_name>/ instead of /woo-template/<post_name>/.
 *
 * No conflict with the My Account "Wishlist" / "Compare" tabs: those account endpoints
 * are registered with EP_PAGES only (never EP_ROOT — see each module's MyAccount), so they
 * add no top-level rule that could shadow /<slug>/ and they live exclusively under
 * /my-account/<slug>/. Old /woo-template/<slug>/ requests 301-redirect to the pretty URL
 * automatically via WordPress' redirect_canonical, since get_permalink() now agrees.
 *
 * @since 1.0
 */
class Permalink {

	/**
	 * Option storing an md5 signature of the selected public-url singleton map
	 * (slug => post_id), so rewrite rules are only flushed when that selection changes.
	 *
	 * Stored as a fixed-length hash (not the raw map) and registered as autoloaded:
	 * it is read on every 'init' (see {@see self::add_rewrite_rules()}), so keeping it in
	 * the autoloaded set avoids a per-request standalone query, while the hash keeps the
	 * always-loaded payload tiny regardless of how many public-url types exist.
	 */
	const SIGNATURE_OPTION = 'trx_wcext_wt_public_url_signature';

	/**
	 * Per-request cache of the slug => post_id map of selected public-url singletons.
	 *
	 * @var array<string,int>|null
	 */
	private $map = null;

	/**
	 * Constructor — register hooks.
	 *
	 * @since 1.0
	 * @access public
	 */
	public function __construct() {
		// Priority 20: after the CPT is registered (init, 5) and after WooCommerce account
		// endpoints register their rewrite endpoints (init, 10).
		add_action( 'init', array( $this, 'add_rewrite_rules' ), 20 );
		add_filter( 'post_type_link', array( $this, 'filter_permalink' ), 10, 2 );
	}

	/**
	 * Build (once per request) the slug => post_id map of selected public-url singletons.
	 *
	 * Returns an empty map under plain (non-pretty) permalinks: without a permalink
	 * structure a top-level rewrite rule cannot resolve, so the default
	 * ?post_type=woo-template permalink must be left untouched.
	 *
	 * @return array<string,int>
	 *
	 * @since 1.0
	 * @access private
	 */
	private function get_map() {
		if ( null !== $this->map ) {
			return $this->map;
		}

		$map = array();

		if ( '' !== (string) get_option( 'permalink_structure' ) ) {
			foreach ( Types::option_types() as $slug => $descriptor ) {
				if ( empty( $descriptor['public_url'] ) ) {
					continue;
				}
				$post_id = Resolver::option_singleton( $slug );
				if ( $post_id <= 0 ) {
					continue;
				}
				$post = get_post( $post_id );
				if ( ! $post || '' === $post->post_name ) {
					continue;
				}
				$map[ $post->post_name ] = (int) $post_id;
			}
		}

		$this->map = $map;
		return $map;
	}

	/**
	 * Register a top-level rewrite rule for each selected public-url singleton and flush
	 * the rules once whenever the set changes.
	 *
	 * @hook action 'init', 20
	 *
	 * @since 1.0
	 * @access public
	 */
	public function add_rewrite_rules() {
		$map = $this->get_map();

		foreach ( $map as $slug => $post_id ) {
			add_rewrite_rule(
				'^' . preg_quote( $slug, '/' ) . '/?$',
				'index.php?post_type=' . PostType::POST_TYPE . '&name=' . $slug,
				'top'
			);
		}

		// Flush when the registered singleton set differs from the last applied one, OR
		// when the CPT's own rewrite rules are missing from the persisted set (self-heal —
		// see {@see self::cpt_rules_missing()}). Both cases rebuild the rules for the
		// currently registered post types, so a single flush covers them.
		//
		// The signature is an md5 of the map (a fixed 32-char string) and the option is
		// autoloaded, so this per-request read costs nothing extra beyond the bulk options
		// load. Passing autoload = true also migrates the row on the first value-changing
		// write for installs where it was previously stored non-autoloaded.
		$signature = md5( (string) wp_json_encode( $map ) );
		if ( get_option( self::SIGNATURE_OPTION ) !== $signature || $this->cpt_rules_missing() ) {
			flush_rewrite_rules( false );
			update_option( self::SIGNATURE_OPTION, $signature, true );
		}
	}

	/**
	 * Detect that the 'woo-template' CPT's own rewrite rules are absent from the persisted set.
	 *
	 * The CPT registers with a rewrite slug, but its rules only reach the saved
	 * `rewrite_rules` option once something flushes them. On a normal install the one-time
	 * migration flush handles it; however the rules can later go missing without any of the
	 * plugin's flush paths re-adding them — e.g. the plugin is updated by copying files
	 * (no deactivate/activate cycle), a database is imported, or another plugin regenerates
	 * the rules at a point our CPT is not yet registered. When that happens the pretty
	 * /woo-template/<slug>/ permalinks 404, which breaks the Elementor editor preview for
	 * every template (the preview iframe loads that URL and cannot find the `.elementor-<id>`
	 * wrapper). This detects the condition so {@see self::add_rewrite_rules()} can rebuild
	 * the rules once; the next request then finds them present and does not flush again.
	 *
	 * An empty rules option is left alone: WordPress regenerates the rules by itself in that
	 * case, so forcing a flush would be redundant.
	 *
	 * @return bool  True when rules are persisted but contain no woo-template rule.
	 *
	 * @since 1.0
	 * @access private
	 */
	private function cpt_rules_missing() {
		$rules = get_option( 'rewrite_rules' );
		if ( empty( $rules ) || ! is_array( $rules ) ) {
			return false;
		}
		// The regex keys in `rewrite_rules` are built from the CPT's rewrite SLUG, not its
		// post-type name — and the two differ (underscores are illegal in a slug). Matching
		// on the post-type name here never found a rule, so this method always reported the
		// rules "missing" and add_rewrite_rules() flushed on every request. Match on the slug.
		$prefix = PostType::REWRITE_SLUG . '/';
		foreach ( $rules as $regex => $query ) {
			if ( 0 === strpos( (string) $regex, $prefix ) ) {
				return false;
			}
		}
		return true;
	}

	/**
	 * Return /<post_name>/ for public-url singleton posts.
	 *
	 * @hook filter 'post_type_link', 10, 2
	 *
	 * @param string   $permalink Default permalink.
	 * @param \WP_Post $post      Post object.
	 * @return string
	 *
	 * @since 1.0
	 * @access public
	 */
	public function filter_permalink( $permalink, $post ) {
		if ( ! $post instanceof \WP_Post || PostType::POST_TYPE !== $post->post_type ) {
			return $permalink;
		}
		$map = $this->get_map();
		if ( isset( $map[ $post->post_name ] ) && $map[ $post->post_name ] === (int) $post->ID ) {
			return home_url( user_trailingslashit( $post->post_name ) );
		}
		return $permalink;
	}

}
