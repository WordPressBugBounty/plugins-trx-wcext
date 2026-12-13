<?php
namespace TrxWcext\Core\Api\Woocommerce\Modules\WooTemplate;

use TrxWcext\Plugin;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

/**
 * WooExt Templates "Template Settings" meta-box.
 *
 * Renders the shared controls on the 'woo-template' post edit screen:
 * - Type:    which kind of template this post is (drives resolution & UI). Always shown.
 * - Include: product categories (with a leading "All products" option) — multi.
 * - Exclude: product categories — multi.
 *
 * Include/Exclude are only meaningful for category-resolved types ({@see Types}); the
 * admin JS hides them for singleton types (Cart / Checkout / My Account / Wishlist /
 * Compare). After the core fields it fires an action so each renderer module can inject
 * its own type-specific fields (e.g. Custom Tab "Priority", Size Guide attribute/label/
 * icon), wrapped in a `[data-trx-wcext-wt-type]` container so the JS shows them only for
 * the matching Type.
 *
 * Stored in post meta:
 * - `_trx_wcext_wt_type`    — type slug
 * - `_trx_wcext_wt_include` — array of term IDs, or array( 'all' )
 * - `_trx_wcext_wt_exclude` — array of term IDs
 *
 * @since 1.0
 */
class MetaBox {

	/**
	 * Meta-box ID.
	 */
	const META_BOX_ID = 'trx_wcext_woo_template_settings';

	/**
	 * Nonce action / field name.
	 */
	const NONCE_ACTION = 'trx_wcext_wt_meta_save';
	const NONCE_FIELD  = 'trx_wcext_wt_meta_nonce';

	/**
	 * Meta keys.
	 */
	const META_TYPE    = '_trx_wcext_wt_type';
	const META_INCLUDE = '_trx_wcext_wt_include';
	const META_EXCLUDE = '_trx_wcext_wt_exclude';

	/**
	 * Sentinel value for the "All products" Include entry.
	 */
	const ALL_PRODUCTS = 'all';

	/**
	 * Action fired inside the meta-box so renderer modules can append type-specific fields.
	 * Receives ( \WP_Post $post, string $current_type ).
	 */
	const ACTION_FIELDS = 'trx_wcext_action/woo_template_meta_box_fields';

	/**
	 * Action fired on save so renderer modules can persist their type-specific fields.
	 * Receives ( int $post_id, \WP_Post $post ). The shared nonce + capability are
	 * already verified before it fires.
	 */
	const ACTION_SAVE = 'trx_wcext_action/woo_template_save_meta';

	/**
	 * Constructor — register hooks.
	 *
	 * @since 1.0
	 * @access public
	 */
	public function __construct() {
		add_action( 'add_meta_boxes_' . PostType::POST_TYPE, array( $this, 'add_meta_box' ) );
		add_action( 'save_post_' . PostType::POST_TYPE, array( $this, 'save' ), 10, 2 );
		// Priority 100: run after WooCommerce has registered its admin scripts/styles
		// (WC registers them on 'admin_init' and 'admin_enqueue_scripts' priority 10), so the
		// selectWoo / wc-enhanced-select handles and the select2 styles are available to enqueue.
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ), 100 );
	}

	/**
	 * Register the meta-box.
	 *
	 * @hook action 'add_meta_boxes_woo-template'
	 *
	 * @since 1.0
	 * @access public
	 */
	public function add_meta_box() {
		add_meta_box(
			self::META_BOX_ID,
			esc_html__( 'Template Settings', 'trx-wcext' ),
			array( $this, 'render' ),
			PostType::POST_TYPE,
			'side',
			'default'
		);
	}

	/**
	 * Render the meta-box content.
	 *
	 * @param \WP_Post $post Current post object.
	 *
	 * @since 1.0
	 * @access public
	 */
	public function render( $post ) {

		wp_nonce_field( self::NONCE_ACTION, self::NONCE_FIELD );

		$current_type = (string) get_post_meta( $post->ID, self::META_TYPE, true );
		$include      = (array) get_post_meta( $post->ID, self::META_INCLUDE, true );
		$exclude      = (array) get_post_meta( $post->ID, self::META_EXCLUDE, true );

		$type_labels = Types::labels();
		// Fall back to the first available type for brand-new posts created without the popup.
		if ( '' === $current_type && ! empty( $type_labels ) ) {
			$current_type = (string) key( $type_labels );
		}

		$categories = $this->get_product_categories_tree();

		?>
		<p class="trx-wcext-wt-field trx-wcext-wt-field-type">
			<label for="trx_wcext_wt_type"><strong><?php esc_html_e( 'Type', 'trx-wcext' ); ?></strong></label><br>
			<select
				name="<?php echo esc_attr( self::META_TYPE ); ?>"
				id="trx_wcext_wt_type"
				style="width: 100%;"
			>
				<?php if ( empty( $type_labels ) ) : ?>
					<option value=""><?php esc_html_e( '— No template types available —', 'trx-wcext' ); ?></option>
				<?php endif; ?>
				<?php foreach ( $type_labels as $slug => $label ) : ?>
					<option value="<?php echo esc_attr( $slug ); ?>"<?php selected( $slug, $current_type ); ?>>
						<?php echo esc_html( $label ); ?>
					</option>
				<?php endforeach; ?>
			</select>
			<span class="description"><?php esc_html_e( 'What this template is used for.', 'trx-wcext' ); ?></span>
		</p>

		<p class="trx-wcext-wt-field trx-wcext-wt-field-categories">
			<label for="trx_wcext_wt_include"><strong><?php esc_html_e( 'Include', 'trx-wcext' ); ?></strong></label><br>
			<select
				name="<?php echo esc_attr( self::META_INCLUDE ); ?>[]"
				id="trx_wcext_wt_include"
				class="wc-enhanced-select"
				multiple="multiple"
				style="width: 100%;"
				data-placeholder="<?php esc_attr_e( 'Choose categories…', 'trx-wcext' ); ?>"
			>
				<option value="<?php echo esc_attr( self::ALL_PRODUCTS ); ?>"<?php selected( in_array( self::ALL_PRODUCTS, $include, true ) ); ?>>
					<?php esc_html_e( 'All products', 'trx-wcext' ); ?>
				</option>
				<?php $this->render_category_options( $categories, $include ); ?>
			</select>
			<span class="description"><?php esc_html_e( 'Product categories this template applies to. Leave empty to keep it inactive (not used); choose "All products" to apply it globally.', 'trx-wcext' ); ?></span>
		</p>

		<p class="trx-wcext-wt-field trx-wcext-wt-field-categories">
			<label for="trx_wcext_wt_exclude"><strong><?php esc_html_e( 'Exclude', 'trx-wcext' ); ?></strong></label><br>
			<select
				name="<?php echo esc_attr( self::META_EXCLUDE ); ?>[]"
				id="trx_wcext_wt_exclude"
				class="wc-enhanced-select"
				multiple="multiple"
				style="width: 100%;"
				data-placeholder="<?php esc_attr_e( 'Choose categories…', 'trx-wcext' ); ?>"
			>
				<?php $this->render_category_options( $categories, $exclude ); ?>
			</select>
			<span class="description"><?php esc_html_e( 'Product categories this template does NOT apply to (overrides Include).', 'trx-wcext' ); ?></span>
		</p>

		<?php
		/**
		 * Let renderer modules append type-specific fields (e.g. Custom Tab "Priority",
		 * Size Guide attribute/label/icon). Each module should wrap its fields in a
		 * container carrying data-trx-wcext-wt-type="<slug>" so the admin JS shows them
		 * only for the matching Type.
		 *
		 * @param \WP_Post $post         Current post.
		 * @param string   $current_type Currently selected type slug.
		 */
		do_action( self::ACTION_FIELDS, $post, $current_type );
	}

	/**
	 * Save meta-box values.
	 *
	 * @hook action 'save_post_woo-template'
	 *
	 * @param int      $post_id Post ID.
	 * @param \WP_Post $post    Post object.
	 *
	 * @since 1.0
	 * @access public
	 */
	public function save( $post_id, $post ) {

		// Skip autosave / revisions / requests without our nonce.
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}
		if ( wp_is_post_revision( $post_id ) ) {
			return;
		}
		if ( empty( $_POST[ self::NONCE_FIELD ] ) ) {
			return;
		}
		if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST[ self::NONCE_FIELD ] ) ), self::NONCE_ACTION ) ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		// Type — must be a known type slug; unknown values are stored empty.
		$raw_type = isset( $_POST[ self::META_TYPE ] ) ? sanitize_key( wp_unslash( $_POST[ self::META_TYPE ] ) ) : '';
		$type     = Types::exists( $raw_type ) ? $raw_type : '';
		update_post_meta( $post_id, self::META_TYPE, $type );

		// Include — accept array; if it contains 'all', store array('all'), else cast IDs.
		$raw_include = isset( $_POST[ self::META_INCLUDE ] ) ? (array) wp_unslash( $_POST[ self::META_INCLUDE ] ) : array();
		if ( in_array( self::ALL_PRODUCTS, $raw_include, true ) ) {
			$include = array( self::ALL_PRODUCTS );
		} else {
			$include = array_values( array_filter( array_map( 'absint', $raw_include ) ) );
		}
		update_post_meta( $post_id, self::META_INCLUDE, $include );

		// Exclude — array of term IDs.
		$raw_exclude = isset( $_POST[ self::META_EXCLUDE ] ) ? (array) wp_unslash( $_POST[ self::META_EXCLUDE ] ) : array();
		$exclude     = array_values( array_filter( array_map( 'absint', $raw_exclude ) ) );
		update_post_meta( $post_id, self::META_EXCLUDE, $exclude );

		/**
		 * Let renderer modules persist their type-specific fields. The shared nonce and
		 * capability have already been verified, so modules only sanitize + store.
		 *
		 * @param int      $post_id Post ID.
		 * @param \WP_Post $post    Post object.
		 */
		do_action( self::ACTION_SAVE, $post_id, $post );
	}

	/**
	 * Enqueue selectWoo assets and admin styles/script on the woo-template edit screen.
	 *
	 * @hook action 'admin_enqueue_scripts'
	 *
	 * @param string $hook_suffix Current admin page hook.
	 *
	 * @since 1.0
	 * @access public
	 */
	public function enqueue_assets( $hook_suffix ) {
		if ( ! in_array( $hook_suffix, array( 'post.php', 'post-new.php' ), true ) ) {
			return;
		}
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( ! $screen || PostType::POST_TYPE !== $screen->post_type ) {
			return;
		}

		// selectWoo (multi-select) and WC admin styles are registered by WooCommerce on
		// every admin page but only enqueued on WC admin screens. Force them on ours.
		if ( wp_script_is( 'selectWoo', 'registered' ) ) {
			wp_enqueue_script( 'selectWoo' );
		}
		if ( wp_script_is( 'wc-enhanced-select', 'registered' ) ) {
			wp_enqueue_script( 'wc-enhanced-select' );
		}
		if ( wp_style_is( 'select2', 'registered' ) ) {
			wp_enqueue_style( 'select2' );
		}
		if ( wp_style_is( 'woocommerce_admin_styles', 'registered' ) ) {
			wp_enqueue_style( 'woocommerce_admin_styles' );
		}

		wp_enqueue_style(
			'trx-wcext-woocommerce-woo-template-admin',
			Plugin::instance()->files->get_file_url( TRX_WCEXT_API_WOOCOMMERCE . 'modules/woo-template/assets/css/woo-template-admin.css' ),
			array(),
			null
		);

		wp_enqueue_script(
			'trx-wcext-woocommerce-woo-template-admin',
			Plugin::instance()->files->get_file_url( TRX_WCEXT_API_WOOCOMMERCE . 'modules/woo-template/assets/js/woo-template-admin.js' ),
			array( 'jquery' ),
			null,
			true
		);
		wp_localize_script(
			'trx-wcext-woocommerce-woo-template-admin',
			'TRX_WCEXT_WOO_TEMPLATE_ADMIN',
			array(
				'types' => $this->get_types_js_map(),
			)
		);
	}

	/**
	 * Build a JS-friendly map of type slug => { use_include_exclude }.
	 *
	 * @return array<string, array>
	 *
	 * @since 1.0
	 * @access private
	 */
	private function get_types_js_map() {
		$map = array();
		foreach ( Types::all() as $slug => $descriptor ) {
			$map[ $slug ] = array(
				'use_include_exclude' => (bool) $descriptor['use_include_exclude'],
			);
		}
		return $map;
	}

	/**
	 * Build a hierarchical list of product categories.
	 *
	 * Each item: array( 'id' => int, 'name' => string, 'depth' => int ).
	 *
	 * @return array
	 *
	 * @since 1.0
	 * @access private
	 */
	private function get_product_categories_tree() {
		$terms = get_terms( array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => false,
		) );
		if ( is_wp_error( $terms ) || empty( $terms ) ) {
			return array();
		}
		return $this->flatten_terms( $terms, 0, 0 );
	}

	/**
	 * Recursively flatten terms with depth markers.
	 *
	 * @param array $terms  All term objects.
	 * @param int   $parent Parent term ID.
	 * @param int   $depth  Current depth.
	 * @return array
	 *
	 * @since 1.0
	 * @access private
	 */
	private function flatten_terms( $terms, $parent, $depth ) {
		$result = array();
		foreach ( $terms as $term ) {
			if ( (int) $term->parent !== (int) $parent ) {
				continue;
			}
			$result[] = array(
				'id'    => (int) $term->term_id,
				'name'  => (string) $term->name,
				'depth' => (int) $depth,
			);
			$children = $this->flatten_terms( $terms, $term->term_id, $depth + 1 );
			if ( ! empty( $children ) ) {
				$result = array_merge( $result, $children );
			}
		}
		return $result;
	}

	/**
	 * Render <option> elements for product categories.
	 *
	 * @param array $tree     Output of get_product_categories_tree().
	 * @param array $selected Currently selected term IDs (or 'all').
	 *
	 * @since 1.0
	 * @access private
	 */
	private function render_category_options( $tree, $selected ) {
		$selected_ids = array_map( 'intval', array_filter( $selected, 'is_numeric' ) );
		foreach ( $tree as $item ) {
			$prefix = str_repeat( '— ', $item['depth'] );
			?>
			<option value="<?php echo esc_attr( $item['id'] ); ?>"<?php selected( in_array( $item['id'], $selected_ids, true ) ); ?>>
				<?php echo esc_html( $prefix . $item['name'] ); ?>
			</option>
			<?php
		}
	}

}
