<?php
namespace TrxWcext\Core\Api\Woocommerce\Modules\WooTemplate;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

/**
 * WooExt Templates admin list screen.
 *
 * Adds Type navigation to the `woo-template` list table:
 * - A `.subsubsub` tab row ("All Templates" first, then one tab per registered Type,
 *   each with a post count) via the `views_edit-woo-template` filter. The Trash view is
 *   preserved when it has posts.
 * - A `pre_get_posts` filter that narrows the list to the active Type (`?wt_type=<slug>`).
 * - A "Type" column showing each template's human-readable type label, plus the
 *   Include/Exclude columns for category-resolved types. Renderer modules can append
 *   their own type-specific columns via {@see self::FILTER_COLUMNS} / {@see self::ACTION_COLUMN}.
 *
 * The "WooExt Templates" menu label itself is provided by {@see PostType} via the CPT
 * labels.
 *
 * @since 1.0
 */
class AdminList {

	/**
	 * Query var carrying the active Type slug on the list screen.
	 */
	const QUERY_VAR = 'wt_type';

	/**
	 * List-table column keys.
	 */
	const COLUMN_KEY     = 'trx_wcext_wt_type';
	const COLUMN_INCLUDE = 'trx_wcext_wt_include';
	const COLUMN_EXCLUDE = 'trx_wcext_wt_exclude';

	/**
	 * Filter applied to the extra columns injected after the title, so renderer modules
	 * can append their own type-specific columns (e.g. Size Guide "Attribute").
	 * Receives ( array $extra_columns, string $active_type ) where $active_type is the
	 * currently selected Type tab ('' on "All Templates").
	 */
	const FILTER_COLUMNS = 'trx_wcext_filter/woo_template_list_columns';

	/**
	 * Action fired for columns this class doesn't own, so renderer modules can render
	 * their own cells. Receives ( string $column, int $post_id ).
	 */
	const ACTION_COLUMN = 'trx_wcext_action/woo_template_list_column';

	/**
	 * Per-request cache of Type post counts, keyed by slug ('' = all).
	 *
	 * @var array<string, int>
	 */
	private $counts = array();

	/**
	 * Constructor — register hooks.
	 *
	 * @since 1.0
	 * @access public
	 */
	public function __construct() {
		add_action( 'pre_get_posts', array( $this, 'filter_list_by_type' ) );
		add_filter( 'views_edit-' . PostType::POST_TYPE, array( $this, 'render_type_tabs' ) );
		add_filter( 'manage_' . PostType::POST_TYPE . '_posts_columns', array( $this, 'add_type_column' ) );
		add_action( 'manage_' . PostType::POST_TYPE . '_posts_custom_column', array( $this, 'render_type_column' ), 10, 2 );
	}

	/**
	 * Narrow the list table to the active Type.
	 *
	 * @hook action 'pre_get_posts'
	 *
	 * @param \WP_Query $query Current query.
	 *
	 * @since 1.0
	 * @access public
	 */
	public function filter_list_by_type( $query ) {
		if ( ! is_admin() || ! $query->is_main_query() ) {
			return;
		}
		global $pagenow;
		if ( 'edit.php' !== $pagenow ) {
			return;
		}
		if ( PostType::POST_TYPE !== $query->get( 'post_type' ) ) {
			return;
		}
		$type = $this->get_active_type();
		if ( '' === $type ) {
			return;
		}
		$meta_query   = (array) $query->get( 'meta_query' );
		$meta_query[] = array(
			'key'   => MetaBox::META_TYPE,
			'value' => $type,
		);
		$query->set( 'meta_query', $meta_query );
	}

	/**
	 * Render the Type tabs as the list-table `.subsubsub` views.
	 *
	 * @hook filter 'views_edit-woo-template'
	 *
	 * @param array $views Default status views.
	 * @return array
	 *
	 * @since 1.0
	 * @access public
	 */
	public function render_type_tabs( $views ) {

		$active_type   = $this->get_active_type();
		$is_trash_view = isset( $_GET['post_status'] ) && 'trash' === $_GET['post_status']; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$base_url      = admin_url( 'edit.php?post_type=' . PostType::POST_TYPE );

		$tabs = array();

		// "All Templates" (no type filter).
		$tabs['all_templates'] = $this->build_tab_link(
			$base_url,
			esc_html__( 'All Templates', 'trx-wcext' ),
			$this->count_for_type( '' ),
			( '' === $active_type && ! $is_trash_view )
		);

		// One tab per registered type.
		foreach ( Types::all() as $slug => $descriptor ) {
			$count = $this->count_for_type( $slug );
			$tabs[ 'type_' . $slug ] = $this->build_tab_link(
				add_query_arg( self::QUERY_VAR, $slug, $base_url ),
				$descriptor['label'],
				$count,
				( $slug === $active_type && ! $is_trash_view )
			);
		}

		// Preserve the Trash view (when present) so trashed templates stay reachable.
		if ( isset( $views['trash'] ) ) {
			$tabs['trash'] = $views['trash'];
		}

		return $tabs;
	}

	/**
	 * Build a single `.subsubsub` tab anchor with a count badge.
	 *
	 * @param string $url     Tab URL.
	 * @param string $label   Tab label.
	 * @param int    $count   Post count.
	 * @param bool   $current Whether this tab is active.
	 * @return string
	 *
	 * @since 1.0
	 * @access private
	 */
	private function build_tab_link( $url, $label, $count, $current ) {
		return sprintf(
			'<a href="%1$s"%2$s>%3$s <span class="count">(%4$d)</span></a>',
			esc_url( $url ),
			$current ? ' class="current" aria-current="page"' : '',
			esc_html( $label ),
			(int) $count
		);
	}

	/**
	 * Read and validate the active Type slug from the request.
	 *
	 * @return string  Valid type slug, or '' for "All Templates".
	 *
	 * @since 1.0
	 * @access private
	 */
	private function get_active_type() {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$raw = isset( $_GET[ self::QUERY_VAR ] ) ? sanitize_key( wp_unslash( $_GET[ self::QUERY_VAR ] ) ) : '';
		return Types::exists( $raw ) ? $raw : '';
	}

	/**
	 * Count templates for a Type (all non-trash statuses). '' counts every type.
	 *
	 * @param string $type_slug Type slug, or '' for all.
	 * @return int
	 *
	 * @since 1.0
	 * @access private
	 */
	private function count_for_type( $type_slug ) {
		if ( isset( $this->counts[ $type_slug ] ) ) {
			return $this->counts[ $type_slug ];
		}
		$args = array(
			'post_type'        => PostType::POST_TYPE,
			'post_status'      => array( 'publish', 'future', 'draft', 'pending', 'private' ),
			'posts_per_page'   => 1,
			'fields'           => 'ids',
			'no_found_rows'    => false,
			'suppress_filters' => false,
		);
		if ( '' !== $type_slug ) {
			$args['meta_query'] = array(
				array(
					'key'   => MetaBox::META_TYPE,
					'value' => $type_slug,
				),
			);
		}
		$q = new \WP_Query( $args );
		$this->counts[ $type_slug ] = (int) $q->found_posts;
		return $this->counts[ $type_slug ];
	}

	/**
	 * Insert the "Type", "Include" and "Exclude" columns right after the title column.
	 *
	 * @hook filter 'manage_woo-template_posts_columns'
	 *
	 * @param array $columns Existing columns.
	 * @return array
	 *
	 * @since 1.0
	 * @access public
	 */
	public function add_type_column( $columns ) {
		$extra = array(
			self::COLUMN_KEY => esc_html__( 'Type', 'trx-wcext' ),
		);

		// Include/Exclude columns only make sense for category-resolved types. Skip them
		// entirely when a singleton-type tab is active; keep them on "All Templates" (mixed)
		// and on category-type tabs.
		$active_type = $this->get_active_type();
		if ( '' === $active_type || Types::uses_include_exclude( $active_type ) ) {
			$extra[ self::COLUMN_INCLUDE ] = esc_html__( 'Include', 'trx-wcext' );
			$extra[ self::COLUMN_EXCLUDE ] = esc_html__( 'Exclude', 'trx-wcext' );
		}

		// Let renderer modules append their own type-specific columns.
		$extra = apply_filters( self::FILTER_COLUMNS, $extra, $active_type );
		if ( ! is_array( $extra ) ) {
			$extra = array();
		}

		$new      = array();
		$inserted = false;
		foreach ( $columns as $key => $label ) {
			$new[ $key ] = $label;
			if ( 'title' === $key ) {
				$new     += $extra;
				$inserted = true;
			}
		}
		// Fallback when there is no title column for some reason.
		if ( ! $inserted ) {
			$new += $extra;
		}
		return $new;
	}

	/**
	 * Render the custom column values (Type / Include / Exclude).
	 *
	 * @hook action 'manage_woo-template_posts_custom_column'
	 *
	 * @param string $column  Column key.
	 * @param int    $post_id Post ID.
	 *
	 * @since 1.0
	 * @access public
	 */
	public function render_type_column( $column, $post_id ) {
		if ( self::COLUMN_KEY === $column ) {
			$slug = (string) get_post_meta( $post_id, MetaBox::META_TYPE, true );
			$type = '' !== $slug ? Types::get( $slug ) : null;
			echo esc_html( $type ? $type['label'] : '—' );
			return;
		}
		if ( self::COLUMN_INCLUDE === $column || self::COLUMN_EXCLUDE === $column ) {
			// Include/Exclude are meaningless for singleton types — leave the cells blank
			// so they don't mislead the user.
			$slug = (string) get_post_meta( $post_id, MetaBox::META_TYPE, true );
			if ( ! Types::uses_include_exclude( $slug ) ) {
				return;
			}
			if ( self::COLUMN_INCLUDE === $column ) {
				// Empty Include = inactive template — surface that explicitly (dark red).
				echo wp_kses( $this->format_categories_meta( get_post_meta( $post_id, MetaBox::META_INCLUDE, true ), true, __( 'Not used', 'trx-wcext' ), true ), 'trx-wcext-kses-content' );
			} else {
				echo wp_kses( $this->format_categories_meta( get_post_meta( $post_id, MetaBox::META_EXCLUDE, true ), false, '—', false ), 'trx-wcext-kses-content' );
			}
			return;
		}
		// Columns registered by renderer modules via self::FILTER_COLUMNS.
		do_action( self::ACTION_COLUMN, $column, (int) $post_id );
	}

	/**
	 * Format an Include/Exclude meta value as a comma-separated list of full category paths.
	 *
	 * Returns escaped, ready-to-echo HTML (category names are escaped; the only markup is
	 * the optional coloured wrapper for the empty label).
	 *
	 * @param mixed  $value       Stored meta (array of term IDs, or array('all') for Include).
	 * @param bool   $allow_all   Whether the 'all' sentinel ("All products") is meaningful.
	 * @param string $empty_label Text shown when no categories are stored.
	 * @param bool   $color_empty Whether to render the empty label in dark red.
	 * @return string  Escaped HTML.
	 *
	 * @since 1.0
	 * @access private
	 */
	private function format_categories_meta( $value, $allow_all, $empty_label = '—', $color_empty = false ) {
		$value = (array) $value;
		if ( empty( $value ) ) {
			return $color_empty
				? '<span style="color:#a00;">' . esc_html( $empty_label ) . '</span>'
				: esc_html( $empty_label );
		}
		if ( $allow_all && in_array( MetaBox::ALL_PRODUCTS, $value, true ) ) {
			return esc_html__( 'All products', 'trx-wcext' );
		}
		$paths = array();
		foreach ( $value as $term_id ) {
			if ( ! is_numeric( $term_id ) ) {
				continue;
			}
			$path = $this->category_path( (int) $term_id );
			if ( '' !== $path ) {
				$paths[] = $path;
			}
		}
		return empty( $paths ) ? esc_html( $empty_label ) : esc_html( implode( ', ', $paths ) );
	}

	/**
	 * Build the full hierarchical path of a product category, e.g. "Clothing > Hoodie".
	 *
	 * @param int $term_id Category term ID.
	 * @return string  Path joined by " > ", or '' when the term is missing.
	 *
	 * @since 1.0
	 * @access private
	 */
	private function category_path( $term_id ) {
		$term = get_term( $term_id, 'product_cat' );
		if ( ! $term || is_wp_error( $term ) ) {
			return '';
		}
		$parts = array( $term->name );
		// get_ancestors returns IDs from the immediate parent up to the root; unshifting
		// each in turn yields root → … → parent → term order.
		foreach ( get_ancestors( $term_id, 'product_cat', 'taxonomy' ) as $ancestor_id ) {
			$ancestor = get_term( $ancestor_id, 'product_cat' );
			if ( $ancestor && ! is_wp_error( $ancestor ) ) {
				array_unshift( $parts, $ancestor->name );
			}
		}
		return implode( ' > ', $parts );
	}

}
