<?php
namespace TrxWcext\Core\Api\Woocommerce\Modules\WooTemplate;

use TrxWcext\Plugin;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

/**
 * "Add New" pre-creation popup for WooExt Templates.
 *
 * On the woo-template list screen the default "Add New" action is intercepted and a
 * popup is shown first, collecting:
 * - Title,
 * - Type (preselected from the active list tab),
 * - Include / Exclude product categories (only for category-resolved types),
 * - a prebuilt template (a 3-column image grid; shown only when the selected Type has
 *   starter templates under /templates/<slug>/).
 *
 * Two actions submit the popup:
 * - "Edit with Elementor" — create the post (importing the chosen template) and open it
 *   in the Elementor editor in a new tab.
 * - "Create Template" — create the post and open its WP edit screen.
 *
 * Both routes go through one AJAX endpoint that creates the post, stores Type +
 * Include/Exclude, and imports the chosen template via {@see TemplateLibrary}.
 *
 * @since 1.0
 */
class AddNew {

	/**
	 * AJAX action / nonce.
	 */
	const AJAX_ACTION  = 'trx_wcext_woo_template_create';
	const NONCE_ACTION = 'trx_wcext_woo_template_create';

	/**
	 * Constructor — register hooks.
	 *
	 * @since 1.0
	 * @access public
	 */
	public function __construct() {
		// Priority 100: run after WooCommerce has registered its admin scripts/styles
		// (WC registers them on 'admin_init' and 'admin_enqueue_scripts' priority 10), so the
		// selectWoo / wc-enhanced-select handles and the select2 styles are available to enqueue.
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ), 100 );
		add_action( 'admin_footer', array( $this, 'render_popup' ) );
		add_action( 'wp_ajax_' . self::AJAX_ACTION, array( $this, 'ajax_create' ) );
	}

	/**
	 * Whether the current admin screen is the woo-template list table.
	 *
	 * @param string $hook_suffix Current admin page hook.
	 * @return bool
	 *
	 * @since 1.0
	 * @access private
	 */
	private function is_list_screen( $hook_suffix ) {
		if ( 'edit.php' !== $hook_suffix ) {
			return false;
		}
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		return $screen && PostType::POST_TYPE === $screen->post_type;
	}

	/**
	 * Enqueue popup assets on the list screen.
	 *
	 * @hook action 'admin_enqueue_scripts'
	 *
	 * @param string $hook_suffix Current admin page hook.
	 *
	 * @since 1.0
	 * @access public
	 */
	public function enqueue_assets( $hook_suffix ) {
		if ( ! $this->is_list_screen( $hook_suffix ) ) {
			return;
		}

		// Category multi-selects need selectWoo + WC select styles.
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
			'trx-wcext-woocommerce-woo-template-add-new',
			Plugin::instance()->files->get_file_url( TRX_WCEXT_API_WOOCOMMERCE . 'modules/woo-template/assets/js/woo-template-add-new.js' ),
			array( 'jquery' ),
			null,
			true
		);
		wp_localize_script(
			'trx-wcext-woocommerce-woo-template-add-new',
			'TRX_WCEXT_WOO_TEMPLATE_ADD_NEW',
			array(
				'ajax_url'    => admin_url( 'admin-ajax.php' ),
				'action'      => self::AJAX_ACTION,
				'nonce'       => wp_create_nonce( self::NONCE_ACTION ),
				'active_type' => $this->get_active_type(),
				'atomic_v4'   => $this->is_atomic_v4_active(),
				'types'       => $this->get_types_data(),
				'i18n'        => array(
					'title_required' => esc_html__( 'Please enter a title.', 'trx-wcext' ),
					'type_required'  => esc_html__( 'Please choose a type.', 'trx-wcext' ),
					'creating'       => esc_html__( 'Creating…', 'trx-wcext' ),
					'error'          => esc_html__( 'Could not create the template. Please try again.', 'trx-wcext' ),
				),
			)
		);
	}

	/**
	 * Active Type slug from the list tab (used to preselect the popup's Type).
	 *
	 * @return string
	 *
	 * @since 1.0
	 * @access private
	 */
	private function get_active_type() {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$raw = isset( $_GET[ AdminList::QUERY_VAR ] ) ? sanitize_key( wp_unslash( $_GET[ AdminList::QUERY_VAR ] ) ) : '';
		return Types::exists( $raw ) ? $raw : '';
	}

	/**
	 * Whether Elementor's V4 (Atomic) Global Classes / Variables import is available.
	 *
	 * Detected by the presence of a listener on the same import pipeline filter our importer
	 * uses; it is only registered when the relevant V4 modules/experiments are active. Drives
	 * whether the popup offers the "how to apply styles" choice.
	 *
	 * @return bool
	 *
	 * @since 1.0
	 * @access private
	 */
	private function is_atomic_v4_active() {
		return did_action( 'elementor/loaded' ) && has_filter( 'elementor/template_library/import/process_content' );
	}

	/**
	 * Build the per-type data passed to the popup JS.
	 *
	 * @return array<string, array>
	 *
	 * @since 1.0
	 * @access private
	 */
	private function get_types_data() {
		$data = array();
		foreach ( Types::all() as $slug => $descriptor ) {
			$data[ $slug ] = array(
				'label'               => $descriptor['label'],
				'use_include_exclude' => (bool) $descriptor['use_include_exclude'],
				// Whether this type exposes a frontend "Label" override field in the popup.
				'use_label'           => '' !== $descriptor['label_meta_key'],
				'templates'           => TemplateLibrary::get_for_type( $slug ),
			);
		}
		return $data;
	}

	/**
	 * Render the popup markup in the admin footer of the list screen.
	 *
	 * @hook action 'admin_footer'
	 *
	 * @since 1.0
	 * @access public
	 */
	public function render_popup() {
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( ! $screen || 'edit-' . PostType::POST_TYPE !== $screen->id ) {
			return;
		}

		$type_labels = Types::labels();
		?>
		<div class="trx-wcext-wt-modal" id="trx-wcext-wt-add-new-modal" hidden>
			<div class="trx-wcext-wt-modal-overlay" data-trx-wcext-wt-close></div>
			<div class="trx-wcext-wt-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="trx-wcext-wt-modal-title">
				<div class="trx-wcext-wt-modal-header">
					<h2 id="trx-wcext-wt-modal-title"><?php esc_html_e( 'Add New Template', 'trx-wcext' ); ?></h2>
					<button type="button" class="trx-wcext-wt-modal-close" data-trx-wcext-wt-close aria-label="<?php esc_attr_e( 'Close', 'trx-wcext' ); ?>">&times;</button>
				</div>
				<div class="trx-wcext-wt-modal-body">

					<div class="trx-wcext-wt-modal-row trx-wcext-wt-modal-row-title-type">
						<p class="trx-wcext-wt-modal-field trx-wcext-wt-modal-field-type">
							<label for="trx-wcext-wt-popup-type"><strong><?php esc_html_e( 'Type', 'trx-wcext' ); ?></strong></label>
							<select id="trx-wcext-wt-popup-type" style="width:100%;">
								<?php foreach ( $type_labels as $slug => $label ) : ?>
									<option value="<?php echo esc_attr( $slug ); ?>"><?php echo esc_html( $label ); ?></option>
								<?php endforeach; ?>
							</select>
						</p>

						<p class="trx-wcext-wt-modal-field trx-wcext-wt-modal-field-title">
							<label for="trx-wcext-wt-popup-title"><strong><?php esc_html_e( 'Title', 'trx-wcext' ); ?></strong></label>
							<input type="text" id="trx-wcext-wt-popup-title" class="widefat" value="">
						</p>

						<p class="trx-wcext-wt-modal-field trx-wcext-wt-modal-field-label" hidden>
							<label for="trx-wcext-wt-popup-label"><strong><?php esc_html_e( 'Label', 'trx-wcext' ); ?></strong></label>
							<input type="text" id="trx-wcext-wt-popup-label" class="widefat" value="">
						</p>
					</div>

					<div class="trx-wcext-wt-modal-row trx-wcext-wt-modal-field-categories">
						<p class="trx-wcext-wt-modal-field">
							<label for="trx-wcext-wt-popup-include"><strong><?php esc_html_e( 'Include', 'trx-wcext' ); ?></strong></label>
							<select id="trx-wcext-wt-popup-include" multiple="multiple" style="width:100%;" data-placeholder="<?php esc_attr_e( 'Choose categories…', 'trx-wcext' ); ?>">
								<option value="<?php echo esc_attr( MetaBox::ALL_PRODUCTS ); ?>"><?php esc_html_e( 'All products', 'trx-wcext' ); ?></option>
								<?php echo wp_kses( $this->category_options_html(), 'trx-wcext-kses-content' ); ?>
							</select>
						</p>

						<p class="trx-wcext-wt-modal-field">
							<label for="trx-wcext-wt-popup-exclude"><strong><?php esc_html_e( 'Exclude', 'trx-wcext' ); ?></strong></label>
							<select id="trx-wcext-wt-popup-exclude" multiple="multiple" style="width:100%;" data-placeholder="<?php esc_attr_e( 'Choose categories…', 'trx-wcext' ); ?>">
								<?php echo wp_kses( $this->category_options_html(), 'trx-wcext-kses-content' ); ?>
							</select>
						</p>
					</div>

					<div class="trx-wcext-wt-modal-field trx-wcext-wt-modal-field-template" hidden>
						<label><strong><?php esc_html_e( 'Template', 'trx-wcext' ); ?></strong></label>
						<div class="trx-wcext-wt-template-slider">
							<button type="button" class="trx-wcext-wt-slider-arrow trx-wcext-wt-slider-prev" data-trx-wcext-wt-slide="prev" aria-label="<?php esc_attr_e( 'Previous', 'trx-wcext' ); ?>" disabled>
								<span aria-hidden="true">&lsaquo;</span>
							</button>
							<div class="trx-wcext-wt-template-track" id="trx-wcext-wt-popup-template-grid"></div>
							<button type="button" class="trx-wcext-wt-slider-arrow trx-wcext-wt-slider-next" data-trx-wcext-wt-slide="next" aria-label="<?php esc_attr_e( 'Next', 'trx-wcext' ); ?>">
								<span aria-hidden="true">&rsaquo;</span>
							</button>
						</div>
						<input type="hidden" id="trx-wcext-wt-popup-template" value="">
					</div>

					<div class="trx-wcext-wt-modal-field trx-wcext-wt-modal-field-page-settings" hidden>
						<label class="trx-wcext-wt-page-settings-option">
							<input type="checkbox" id="trx-wcext-wt-popup-page-settings" checked>
							<span><?php esc_html_e( "Add the template's page settings to my site.", 'trx-wcext' ); ?></span>
						</label>
					</div>

					<?php if ( $this->is_atomic_v4_active() ) : ?>
					<div class="trx-wcext-wt-modal-field trx-wcext-wt-modal-field-global-styles" hidden>
						<label><strong><?php esc_html_e( 'Choose how to apply styles', 'trx-wcext' ); ?></strong></label>
						<p class="description"><?php esc_html_e( 'This affects classes and variables.', 'trx-wcext' ); ?></p>

						<label class="trx-wcext-wt-gs-option">
							<input type="radio" name="trx-wcext-wt-gs-mode" id="trx-wcext-wt-popup-gs-match" value="match_site" checked>
							<span class="trx-wcext-wt-gs-text">
								<span class="trx-wcext-wt-gs-label"><?php esc_html_e( "Use this site's style", 'trx-wcext' ); ?></span>
								<span class="trx-wcext-wt-gs-desc"><?php esc_html_e( 'Apply your site styles to the imported template.', 'trx-wcext' ); ?></span>
							</span>
						</label>

						<label class="trx-wcext-wt-gs-option">
							<input type="radio" name="trx-wcext-wt-gs-mode" id="trx-wcext-wt-popup-gs-keep" value="keep">
							<span class="trx-wcext-wt-gs-text">
								<span class="trx-wcext-wt-gs-label"><?php esc_html_e( 'Keep the template styles', 'trx-wcext' ); ?></span>
								<span class="trx-wcext-wt-gs-desc"><?php esc_html_e( 'The template will keep its original design.', 'trx-wcext' ); ?></span>
							</span>
						</label>

						<label class="trx-wcext-wt-gs-create" hidden>
							<input type="checkbox" id="trx-wcext-wt-popup-gs-create" checked>
							<span><?php esc_html_e( "Add the template's classes and variables to my site.", 'trx-wcext' ); ?></span>
						</label>
					</div>
					<?php endif; ?>

					<p class="trx-wcext-wt-modal-error" role="alert" hidden></p>
				</div>
				<div class="trx-wcext-wt-modal-footer">
					<button type="button" class="button" data-trx-wcext-wt-close><?php esc_html_e( 'Cancel', 'trx-wcext' ); ?></button>
					<button type="button" class="button" data-trx-wcext-wt-submit="create"><?php esc_html_e( 'Create Template', 'trx-wcext' ); ?></button>
					<button type="button" class="button button-primary" data-trx-wcext-wt-submit="elementor"><?php esc_html_e( 'Edit with Elementor', 'trx-wcext' ); ?></button>
				</div>
			</div>
		</div>
		<?php
	}

	/**
	 * Build the <option> markup for the product-category tree (no "All products").
	 *
	 * @return string
	 *
	 * @since 1.0
	 * @access private
	 */
	private function category_options_html() {
		$terms = get_terms( array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => false,
		) );
		if ( is_wp_error( $terms ) || empty( $terms ) ) {
			return '';
		}
		$tree = $this->flatten_terms( $terms, 0, 0 );
		$html = '';
		foreach ( $tree as $item ) {
			$prefix = str_repeat( '— ', $item['depth'] );
			$html  .= sprintf(
				'<option value="%1$d">%2$s</option>',
				(int) $item['id'],
				esc_html( $prefix . $item['name'] )
			);
		}
		return $html;
	}

	/**
	 * Recursively flatten product-category terms with depth markers.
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
	 * AJAX: create a woo-template post from the popup input.
	 *
	 * @hook action 'wp_ajax_trx_wcext_woo_template_create'
	 *
	 * @since 1.0
	 * @access public
	 */
	public function ajax_create() {

		check_ajax_referer( self::NONCE_ACTION, 'nonce' );

		$pto = get_post_type_object( PostType::POST_TYPE );
		$cap = $pto && isset( $pto->cap->create_posts ) ? $pto->cap->create_posts : 'edit_posts';
		if ( ! current_user_can( $cap ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'You are not allowed to create templates.', 'trx-wcext' ) ), 403 );
		}

		$type = isset( $_POST['type'] ) ? sanitize_key( wp_unslash( $_POST['type'] ) ) : '';
		if ( ! Types::exists( $type ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Unknown template type.', 'trx-wcext' ) ), 400 );
		}

		$title = isset( $_POST['title'] ) ? sanitize_text_field( wp_unslash( $_POST['title'] ) ) : '';
		if ( '' === $title ) {
			$title = esc_html__( '(no title)', 'trx-wcext' );
		}

		$post_id = wp_insert_post( array(
			'post_type'   => PostType::POST_TYPE,
			'post_title'  => $title,
			'post_status' => 'publish',
		), true );

		if ( is_wp_error( $post_id ) || ! $post_id ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Could not create the template post.', 'trx-wcext' ) ), 500 );
		}

		update_post_meta( $post_id, MetaBox::META_TYPE, $type );

		// Optional "Label" override — only types that declare a label meta key
		// (e.g. Size Guide, Custom Tab) expose the field and store it.
		$descriptor     = Types::get( $type );
		$label_meta_key = ( $descriptor && '' !== $descriptor['label_meta_key'] ) ? $descriptor['label_meta_key'] : '';
		if ( '' !== $label_meta_key ) {
			$label = isset( $_POST['label'] ) ? sanitize_text_field( wp_unslash( $_POST['label'] ) ) : '';
			update_post_meta( $post_id, $label_meta_key, $label );
		}

		// Include / Exclude only apply to category-resolved types.
		if ( Types::uses_include_exclude( $type ) ) {
			$raw_include = isset( $_POST['include'] ) ? (array) wp_unslash( $_POST['include'] ) : array();
			if ( in_array( MetaBox::ALL_PRODUCTS, $raw_include, true ) ) {
				$include = array( MetaBox::ALL_PRODUCTS );
			} else {
				$include = array_values( array_filter( array_map( 'absint', $raw_include ) ) );
			}
			update_post_meta( $post_id, MetaBox::META_INCLUDE, $include );

			$raw_exclude = isset( $_POST['exclude'] ) ? (array) wp_unslash( $_POST['exclude'] ) : array();
			$exclude     = array_values( array_filter( array_map( 'absint', $raw_exclude ) ) );
			update_post_meta( $post_id, MetaBox::META_EXCLUDE, $exclude );
		} else {
			update_post_meta( $post_id, MetaBox::META_INCLUDE, array() );
			update_post_meta( $post_id, MetaBox::META_EXCLUDE, array() );
		}

		// Optional prebuilt template import. For V4 (Atomic) templates the popup also lets the
		// user choose how to apply the template's Global Classes / Variables; the chosen mode
		// is validated inside the importer. Importing the template's page settings is a separate
		// opt-in checkbox ('1' = import, '' = skip).
		$template_id = isset( $_POST['template'] ) ? sanitize_file_name( wp_unslash( $_POST['template'] ) ) : '';
		if ( '' !== $template_id ) {
			$import_mode          = isset( $_POST['import_mode'] ) ? sanitize_key( wp_unslash( $_POST['import_mode'] ) ) : '';
			$import_page_settings = isset( $_POST['import_page_settings'] )
				? ( '1' === sanitize_key( wp_unslash( $_POST['import_page_settings'] ) ) )
				: null;
			TemplateLibrary::import_into_post( $post_id, $type, $template_id, $import_mode, $import_page_settings );
		}

		wp_send_json_success( array(
			'post_id'        => (int) $post_id,
			'edit_link'      => admin_url( 'post.php?post=' . (int) $post_id . '&action=edit' ),
			'elementor_link' => $this->get_elementor_edit_link( (int) $post_id ),
			// List screen filtered to the new template's Type tab, so "Create Template"
			// lands on the tab where the post was just added.
			'list_link'      => admin_url( 'edit.php?post_type=' . PostType::POST_TYPE . '&' . AdminList::QUERY_VAR . '=' . rawurlencode( $type ) ),
		) );
	}

	/**
	 * Build the Elementor editor URL for a post.
	 *
	 * @param int $post_id Post ID.
	 * @return string
	 *
	 * @since 1.0
	 * @access private
	 */
	private function get_elementor_edit_link( $post_id ) {
		if ( did_action( 'elementor/loaded' ) && class_exists( '\\Elementor\\Plugin' ) ) {
			$documents = \Elementor\Plugin::$instance->documents;
			if ( $documents ) {
				$doc = $documents->get( $post_id );
				if ( $doc && method_exists( $doc, 'get_edit_url' ) ) {
					return $doc->get_edit_url();
				}
			}
		}
		return admin_url( 'post.php?post=' . (int) $post_id . '&action=elementor' );
	}

}
