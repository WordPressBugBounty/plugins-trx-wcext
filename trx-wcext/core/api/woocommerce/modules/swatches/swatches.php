<?php
namespace TrxWcext\Core\Api\Woocommerce\Modules\Swatches;

use TrxWcext\Core\Api\Woocommerce\Base;
use TrxWcext\Plugin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Swatches extends Base {

	// Custom attribute types
	const TYPE_COLOR  = 'color';	//'trx_wcext_color';
	const TYPE_IMAGE  = 'image';	//'trx_wcext_image';
	const TYPE_BUTTON = 'button';	//'trx_wcext_button';

	// Term meta keys
	const META_COLOR = 'value';	//'trx_wcext_swatch_color';
	const META_IMAGE = 'value';	//'trx_wcext_swatch_image';

	// Map type constants to short names
	private $type_names = array(
		self::TYPE_COLOR  => 'color',
		self::TYPE_IMAGE  => 'image',
		self::TYPE_BUTTON => 'button',
	);


	/**
	 * Module constructor
	 */
	public function __construct() {
		parent::__construct();
		// Disable loading of extended attributes in the plugin 'trx_addons' since we're handling it here
		add_filter( 'trx_addons_filter_woocommerce_load_extended_attributes', '__return_false' );
	}

	/**
	 * Register hooks for admin and frontend
	 *
	 * @hook action 'trx_wcext_action/hooks'
	 */
	public function hooks() {

		// Register custom attribute types in WooCommerce
		add_filter( 'product_attributes_type_selector', array( $this, 'add_attribute_types' ) );

		if ( is_admin() ) {
			// Register term meta fields for each attribute taxonomy
			$this->register_taxonomy_hooks();

			// Render term selector on product edit screen for custom attribute types
			add_action( 'woocommerce_product_option_terms', array( $this, 'render_product_option_terms' ), 10, 3 );

			// Admin scripts
			add_action( 'admin_enqueue_scripts', array( $this, 'admin_scripts' ) );
		}

		// Frontend: replace selects with swatches on single product
		add_filter( 'woocommerce_dropdown_variation_attribute_options_html', array( $this, 'swatches_html' ), 100, 2 );

		// Frontend: add swatches to product cards in shop/grid
		add_action( 'woocommerce_after_shop_loop_item', array( $this, 'render_loop_swatches' ), 9 );
		add_action( 'trx_wcext_action/product_grid_product_swatches', array( $this, 'render_grid_swatches' ), 10, 3 );
		add_action( 'trx_addons_woo_products_product_after_price', array( $this, 'render_woo_products_swatches' ), 10, 2 );
	}


	/**
	 * Initialize frontend assets
	 *
	 * @hook action 'trx_wcext_action/init'
	 */
	public function init() {

		if ( ! is_admin() ) {
			add_action( 'trx_wcext_action/load_scripts', array( $this, 'load_scripts' ), 10, 1 );
			if ( Plugin::instance()->elementor->is_preview_mode() ) {
				add_action( 'wp_enqueue_scripts', array( $this, 'load_scripts' ) );
			}
		}
	}


	/**
	 * Add custom attribute types to the WooCommerce type selector
	 *
	 * @hook filter 'product_attributes_type_selector'
	 */
	public function add_attribute_types( $types ) {
		$types[ self::TYPE_COLOR ]  = __( 'Color', 'trx-wcext' );
		$types[ self::TYPE_IMAGE ]  = __( 'Image', 'trx-wcext' );
		$types[ self::TYPE_BUTTON ] = __( 'Button', 'trx-wcext' );
		return $types;
	}


	/**
	 * Render the term selector (multi-select) on the product edit Attributes tab
	 * for our custom attribute types. Without this, WooCommerce shows an empty Value(s) field.
	 *
	 * @hook action 'woocommerce_product_option_terms'
	 *
	 * @param object $attribute_taxonomy  Attribute taxonomy object
	 * @param int    $i                   Attribute position index
	 * @param object $attribute           Product attribute object
	 */
	public function render_product_option_terms( $attribute_taxonomy, $i, $attribute ) {
		if ( ! in_array( $attribute_taxonomy->attribute_type, array( self::TYPE_COLOR, self::TYPE_IMAGE, self::TYPE_BUTTON ), true ) ) {
			return;
		}

		$taxonomy = wc_attribute_taxonomy_name( $attribute_taxonomy->attribute_name );
		?>
		<select multiple="multiple"
				data-placeholder="<?php esc_attr_e( 'Select terms', 'trx-wcext' ); ?>"
				class="multiselect attribute_values wc-enhanced-select"
				name="attribute_values[<?php echo esc_attr( $i ); ?>][]">
			<?php
			$args = array(
				'taxonomy'   => $taxonomy,
				'orderby'    => 'name',
				'hide_empty' => 0,
			);
			$all_terms = get_terms( $args );
			if ( $all_terms && ! is_wp_error( $all_terms ) ) {
				foreach ( $all_terms as $term ) {
					$options = $attribute->get_options();
					echo '<option value="' . esc_attr( $term->term_id ) . '"'
						. selected( in_array( $term->term_id, $options, false ), true, false )
						. '>' . esc_html( apply_filters( 'woocommerce_product_attribute_term_name', $term->name, $term ) )
						. '</option>';
				}
			}
			?>
		</select>
		<button class="button plus select_all_attributes"><?php esc_html_e( 'Select all', 'trx-wcext' ); ?></button>
		<button class="button minus select_no_attributes"><?php esc_html_e( 'Select none', 'trx-wcext' ); ?></button>
		<?php
	}


	/**
	 * Register add/edit/save/column hooks for each WooCommerce attribute taxonomy
	 */
	private function register_taxonomy_hooks() {
		$attribute_taxonomies = wc_get_attribute_taxonomies();
		if ( empty( $attribute_taxonomies ) ) {
			return;
		}
		foreach ( $attribute_taxonomies as $tax ) {
			if ( ! in_array( $tax->attribute_type, array( self::TYPE_COLOR, self::TYPE_IMAGE, self::TYPE_BUTTON ), true ) ) {
				continue;
			}
			$taxonomy = wc_attribute_taxonomy_name( $tax->attribute_name );

			// Term add/edit form fields
			add_action( "{$taxonomy}_add_form_fields",  array( $this, 'add_term_fields' ) );
			add_action( "{$taxonomy}_edit_form_fields",  array( $this, 'edit_term_fields' ), 10, 2 );

			// Save term meta
			add_action( "created_{$taxonomy}", array( $this, 'save_term_fields' ) );
			add_action( "edited_{$taxonomy}",  array( $this, 'save_term_fields' ) );

			// Term list columns
			add_filter( "manage_edit-{$taxonomy}_columns",       array( $this, 'add_term_columns' ) );
			add_filter( "manage_{$taxonomy}_custom_column",      array( $this, 'render_term_column' ), 10, 3 );
		}
	}


	// -------------------------------------------------------------------------
	// Admin: Term Form Fields
	// -------------------------------------------------------------------------

	/**
	 * Add fields to the "Add new term" form
	 *
	 * @param string $taxonomy  Taxonomy slug
	 */
	public function add_term_fields( $taxonomy ) {
		$type = $this->get_attribute_type( $taxonomy );

		if ( $type === self::TYPE_COLOR ) {
			?>
			<div class="form-field trx-wcext-swatch-field trx-wcext-swatch-field-color">
				<label for="trx_wcext_swatch_color"><?php esc_html_e( 'Color', 'trx-wcext' ); ?></label>
				<input type="text"
					   name="trx_wcext_swatch_color"
					   id="trx_wcext_swatch_color"
					   value=""
					   class="trx-wcext-color-picker" />
				<p class="description"><?php esc_html_e( 'Select a color for this term.', 'trx-wcext' ); ?></p>
			</div>
			<?php

		} elseif ( $type === self::TYPE_IMAGE ) {
			?>
			<div class="form-field trx-wcext-swatch-field trx-wcext-swatch-field-image">
				<label><?php esc_html_e( 'Image', 'trx-wcext' ); ?></label>
				<div class="trx-wcext-swatch-image-wrapper">
					<div class="trx-wcext-swatch-image-preview"></div>
					<input type="hidden" name="trx_wcext_swatch_image" id="trx_wcext_swatch_image" value="" />
					<button type="button" class="button trx-wcext-swatch-image-upload"><?php esc_html_e( 'Upload Image', 'trx-wcext' ); ?></button>
					<button type="button" class="button trx-wcext-swatch-image-remove" style="display:none;"><?php esc_html_e( 'Remove', 'trx-wcext' ); ?></button>
				</div>
				<p class="description"><?php esc_html_e( 'Select an image for this term.', 'trx-wcext' ); ?></p>
			</div>
			<?php
		}
	}


	/**
	 * Add fields to the "Edit term" form
	 *
	 * @param \WP_Term $term      Term object
	 * @param string   $taxonomy  Taxonomy slug
	 */
	public function edit_term_fields( $term, $taxonomy ) {
		$type = $this->get_attribute_type( $taxonomy );

		if ( $type === self::TYPE_COLOR ) {
			$color = get_term_meta( $term->term_id, self::META_COLOR, true );
			?>
			<tr class="form-field trx-wcext-swatch-field trx-wcext-swatch-field-color">
				<th scope="row"><label for="trx_wcext_swatch_color"><?php esc_html_e( 'Color', 'trx-wcext' ); ?></label></th>
				<td>
					<input type="text"
						   name="trx_wcext_swatch_color"
						   id="trx_wcext_swatch_color"
						   value="<?php echo esc_attr( $color ); ?>"
						   class="trx-wcext-color-picker" />
					<p class="description"><?php esc_html_e( 'Select a color for this term.', 'trx-wcext' ); ?></p>
				</td>
			</tr>
			<?php

		} elseif ( $type === self::TYPE_IMAGE ) {
			$image_id  = get_term_meta( $term->term_id, self::META_IMAGE, true );
			$image_url = (int)$image_id > 0 ? wp_get_attachment_image_url( $image_id, 'thumbnail' ) : $image_id;
			?>
			<tr class="form-field trx-wcext-swatch-field trx-wcext-swatch-field-image">
				<th scope="row"><label><?php esc_html_e( 'Image', 'trx-wcext' ); ?></label></th>
				<td>
					<div class="trx-wcext-swatch-image-wrapper">
						<div class="trx-wcext-swatch-image-preview">
							<?php if ( $image_url ) : ?>
								<img src="<?php echo esc_url( $image_url ); ?>" alt="" />
							<?php endif; ?>
						</div>
						<input type="hidden" name="trx_wcext_swatch_image" id="trx_wcext_swatch_image" value="<?php echo esc_attr( $image_id ); ?>" />
						<button type="button" class="button trx-wcext-swatch-image-upload"><?php esc_html_e( 'Upload Image', 'trx-wcext' ); ?></button>
						<button type="button" class="button trx-wcext-swatch-image-remove" <?php if ( ! $image_id ) echo 'style="display:none;"'; ?>><?php esc_html_e( 'Remove', 'trx-wcext' ); ?></button>
					</div>
					<p class="description"><?php esc_html_e( 'Select an image for this term.', 'trx-wcext' ); ?></p>
				</td>
			</tr>
			<?php
		}
	}


	/**
	 * Save term meta fields
	 *
	 * @param int $term_id  Term ID
	 */
	public function save_term_fields( $term_id ) {
		// phpcs:disable WordPress.Security.NonceVerification
		if ( isset( $_POST['trx_wcext_swatch_color'] ) ) {
			update_term_meta( $term_id, self::META_COLOR, sanitize_hex_color( wp_unslash( $_POST['trx_wcext_swatch_color'] ) ) );
		}
		if ( isset( $_POST['trx_wcext_swatch_image'] ) ) {
			update_term_meta( $term_id, self::META_IMAGE, absint( wp_unslash( $_POST['trx_wcext_swatch_image'] ) ) );
		}
		// phpcs:enable
	}


	// -------------------------------------------------------------------------
	// Admin: Term List Columns
	// -------------------------------------------------------------------------

	/**
	 * Add a preview column to the term list table
	 *
	 * @param array $columns  Existing columns
	 * @return array
	 */
	public function add_term_columns( $columns ) {
		$new_columns = array();
		foreach ( $columns as $key => $value ) {
			if ( $key === 'name' ) {
				$new_columns['trx_wcext_swatch_preview'] = __( 'Preview', 'trx-wcext' );
			}
			$new_columns[ $key ] = $value;
		}
		return $new_columns;
	}


	/**
	 * Render the preview column content
	 *
	 * @param string $content     Column content
	 * @param string $column_name Column name
	 * @param int    $term_id     Term ID
	 */
	public function render_term_column( $content, $column_name, $term_id ) {
		if ( $column_name !== 'trx_wcext_swatch_preview' ) {
			return $content;
		}

		// Resolve the taxonomy from the term itself rather than get_current_screen().
		// During the AJAX "add-tag" request the row is rendered server-side, but the
		// current screen is admin-ajax (no taxonomy), so screen-based detection would
		// return an empty preview until the page is reloaded.
		$term = get_term( $term_id );
		if ( ! $term || is_wp_error( $term ) ) {
			return $content;
		}

		$type = $this->get_attribute_type( $term->taxonomy );

		if ( $type === self::TYPE_COLOR ) {
			$color = get_term_meta( $term_id, self::META_COLOR, true );
			if ( $color ) {
				return sprintf(
					'<span class="trx-wcext-swatch-preview-color" style="background-color:%s;"></span>',
					esc_attr( $color )
				);
			}
		} elseif ( $type === self::TYPE_IMAGE ) {
			$image_id = get_term_meta( $term_id, self::META_IMAGE, true );
			if ( $image_id ) {
				$image_url = (int)$image_id > 0 ? wp_get_attachment_image_url( $image_id, 'thumbnail' ) : $image_id;
				if ( $image_url ) {
					return sprintf(
						'<img class="trx-wcext-swatch-preview-image" src="%s" alt="" />',
						esc_url( $image_url )
					);
				}
			}
		} elseif ( $type === self::TYPE_BUTTON ) {
			return sprintf(
				'<span class="trx-wcext-swatch-preview-button">%s</span>',
				esc_html( $term->name )
			);
		}

		return $content;
	}


	// -------------------------------------------------------------------------
	// Admin: Scripts
	// -------------------------------------------------------------------------

	/**
	 * Enqueue admin scripts and styles on attribute taxonomy pages
	 */
	public function admin_scripts() {
		$screen = get_current_screen();
		if ( ! $screen ) {
			return;
		}

		// Only load on WC attribute taxonomy edit pages
		$is_attribute_taxonomy = ( $screen->base === 'edit-tags' || $screen->base === 'term' )
								&& ! empty( $screen->taxonomy )
								&& substr( $screen->taxonomy, 0, 3 ) === 'pa_';

		if ( ! $is_attribute_taxonomy ) {
			return;
		}

		$type = $this->get_attribute_type( $screen->taxonomy );

		// Always load admin CSS for preview columns
		wp_enqueue_style(
			'trx-wcext-swatches-admin',
			Plugin::instance()->files->get_file_url( TRX_WCEXT_API_WOOCOMMERCE . 'modules/swatches/assets/css/swatches-admin.css' ),
			array(),
			null
		);

		if ( $type === self::TYPE_COLOR ) {
			wp_enqueue_style( 'wp-color-picker' );
			wp_enqueue_script(
				'trx-wcext-swatches-admin',
				Plugin::instance()->files->get_file_url( TRX_WCEXT_API_WOOCOMMERCE . 'modules/swatches/assets/js/swatches-admin.js' ),
				array( 'jquery', 'wp-color-picker' ),
				null,
				true
			);
		} elseif ( $type === self::TYPE_IMAGE ) {
			wp_enqueue_media();
			wp_enqueue_script(
				'trx-wcext-swatches-admin',
				Plugin::instance()->files->get_file_url( TRX_WCEXT_API_WOOCOMMERCE . 'modules/swatches/assets/js/swatches-admin.js' ),
				array( 'jquery' ),
				null,
				true
			);
			wp_localize_script( 'trx-wcext-swatches-admin', 'TRX_WCEXT_SWATCHES_ADMIN', array(
				'media_title'  => __( 'Select Image', 'trx-wcext' ),
				'media_button' => __( 'Use this image', 'trx-wcext' ),
			) );
		}
	}


	// -------------------------------------------------------------------------
	// Frontend: Single Product Swatches
	// -------------------------------------------------------------------------

	/**
	 * Replace variation select dropdowns with swatch HTML
	 *
	 * @hook filter 'woocommerce_dropdown_variation_attribute_options_html'
	 *
	 * @param string $html  Original select HTML
	 * @param array  $args  Dropdown arguments
	 * @return string
	 */
	public function swatches_html( $html, $args ) {
		static $scripts_loaded = false;

		$attribute = $args['attribute'];
		$type      = $this->get_attribute_type( $attribute );

		if ( ! isset( $this->type_names[ $type ] ) ) {
			return $html;
		}

		$type_name = $this->type_names[ $type ];
		$options   = $args['options'];
		$product   = $args['product'];
		$selected  = $args['selected'];

		$swatches = '<div class="trx-wcext-swatches trx-wcext-swatches-type-' . esc_attr( $type_name ) . '"'
					. ' data-attribute="' . esc_attr( $attribute ) . '">';

		if ( ! empty( $options ) && $product && taxonomy_exists( $attribute ) ) {
			$terms = wc_get_product_terms( $product->get_id(), $attribute, array( 'fields' => 'all' ) );
			foreach ( $terms as $term ) {
				if ( ! in_array( $term->slug, $options, true ) ) {
					continue;
				}
				$is_selected = ( sanitize_title( $selected ) === $term->slug );
				$swatches   .= $this->render_swatch_item( $type, $term, $is_selected, $attribute );
			}
		} elseif ( ! empty( $options ) ) {
			// Custom (non-taxonomy) attributes — render as buttons
			foreach ( $options as $option ) {
				$is_selected = ( sanitize_title( $selected ) === sanitize_title( $option ) );
				$swatches   .= sprintf(
					'<span class="trx-wcext-swatch-item trx-wcext-swatch-item-button%s" data-value="%s" title="%s">%s</span>',
					$is_selected ? ' selected' : '',
					esc_attr( $option ),
					esc_attr( $option ),
					esc_html( $option )
				);
			}
		}

		$swatches .= '</div>';

		// Load scripts
		if ( ! $scripts_loaded ) {
			do_action( 'trx_wcext_action/load_scripts', 'swatches' );
			$scripts_loaded = true;
		}

		// Add our class to the <select> opening tag. If a class attribute already exists
		// (e.g. added by another plugin), append our class to it instead of creating a duplicate one.
		$html = preg_replace_callback(
			'/<select\b([^>]*)>/i',
			function ( $matches ) {
				$attrs = $matches[1];
				if ( preg_match( '/\sclass\s*=\s*(["\'])(.*?)\1/i', $attrs ) ) {
					// Append to the existing class attribute.
					$attrs = preg_replace(
						'/(\sclass\s*=\s*(["\']))(.*?)(\2)/i',
						'$1$3 trx-wcext-select-hidden$4',
						$attrs,
						1
					);
				} else {
					// No class attribute present - add a new one.
					$attrs = ' class="trx-wcext-select-hidden"' . $attrs;
				}
				return '<select' . $attrs . '>';
			},
			$html,
			1
		);

		return $html . $swatches;
	}


	/**
	 * Render a single swatch item for a taxonomy term
	 *
	 * @param string   $type         Attribute type constant
	 * @param \WP_Term $term         Term object
	 * @param bool     $is_selected  Whether this term is currently selected
	 * @param string   $attribute    Attribute taxonomy slug (e.g. 'pa_color') passed
	 *                               so filters can override per attribute/term context
	 * @return string  HTML
	 *
	 * @trigger filter 'trx_wcext_filter/swatch_image_url'
	 */
	private function render_swatch_item( $type, $term, $is_selected, $attribute = '' ) {
		$selected_class = $is_selected ? ' selected' : '';

		switch ( $type ) {
			case self::TYPE_COLOR:
				$color = get_term_meta( $term->term_id, self::META_COLOR, true );
				return sprintf(
					'<span class="trx-wcext-swatch-item trx-wcext-swatch-item-color%s" data-value="%s" title="%s">'
					. '<span class="trx-wcext-swatch-inner" style="background-color:%s;"></span>'
					. '</span>',
					$selected_class,
					esc_attr( $term->slug ),
					esc_attr( $term->name ),
					esc_attr( $color ? $color : $term->slug )
				);

			case self::TYPE_IMAGE:
				$image_id  = get_term_meta( $term->term_id, self::META_IMAGE, true );
				$image_url = empty( $image_id )
								? wc_placeholder_img_src()
								: ( (int)$image_id > 0 ? wp_get_attachment_image_url( $image_id, 'thumbnail' ) : $image_id );
				// Allow consumers (e.g. the Single Product: Add to Cart widget) to substitute
				// the term image with a per-variation image based on attribute/term context.
				$image_url = apply_filters( 'trx_wcext_filter/swatch_image_url', $image_url, $attribute, $term );
				return sprintf(
					'<span class="trx-wcext-swatch-item trx-wcext-swatch-item-image%s" data-value="%s" title="%s">'
					. '<img src="%s" alt="%s" />'
					. '</span>',
					$selected_class,
					esc_attr( $term->slug ),
					esc_attr( $term->name ),
					esc_url( $image_url ),
					esc_attr( $term->name )
				);

			case self::TYPE_BUTTON:
				return sprintf(
					'<span class="trx-wcext-swatch-item trx-wcext-swatch-item-button%s" data-value="%s" title="%s">%s</span>',
					$selected_class,
					esc_attr( $term->slug ),
					esc_attr( $term->name ),
					esc_html( $term->name )
				);
		}

		return '';
	}


	// -------------------------------------------------------------------------
	// Frontend: Shop / Product Grid Swatches
	// -------------------------------------------------------------------------

	/**
	 * Render swatches in the product loop (shop page / product grid)
	 *
	 * @hook action 'woocommerce_after_shop_loop_item'
	 */
	public function render_loop_swatches() {
		global $product;

		if ( ! $product ) {
			return;
		}

		Plugin::instance()->html->show_layout( $this->build_loop_swatches_html( $product ) );
	}

	/**
	 * Render swatches in the product grid
	 *
	 * @hook action 'trx_wcext_action/product_grid_product_swatches'
	 *
	 * @param int   $product   Product object
	 * @param array $settings  Widget settings (merged with per-segment swatch options)
	 * @param array $segment   Raw repeater segment data
	 */
	public function render_grid_swatches( $product, $settings = array(), $segment = array() ) {
		// $product = wc_get_product( $product_id );
		// if ( ! $product ) {
		//	return;
		// }

		Plugin::instance()->html->show_layout( $this->build_loop_swatches_html( $product, $settings ) );
	}

	/**
	 * Render swatches in the widget 'Woo Products' from trx_addons
	 *
	 * @hook action 'trx_addons_woo_products_product_after_price'
	 *
	 * @param int   $product_id   Product ID
	 * @param array $settings  Widget settings (merged with per-segment swatch options)
	 */
	public function render_woo_products_swatches( $product_id, $settings = array() ) {
		global $product;
		Plugin::instance()->html->show_layout( $this->build_loop_swatches_html( $product, $settings ) );
	}

	/**
	 * Build the swatches HTML for a product card.
	 *
	 * Honors the per-segment options collected by the Product Grid widget:
	 * - swatches_attributes:          array of taxonomy slugs to display, or array('all')
	 * - swatches_max:                 cap on number of values per attribute (0 = unlimited)
	 * - swatches_style:                'block' (swatch markup), 'inline' (one-line text) or 'list' (text rows)
	 * - swatches_value_separator:     inline/list mode: separator between values of one attribute
	 * - swatches_attribute_separator: inline mode: separator between attributes
	 * - swatches_show_attr_name:      block mode: prefix each row with the attribute label
	 * - swatches_always_visible:      list mode: taxonomy slugs rendered in the always-visible block
	 * - swatches_hover_max_height:    list mode: max height (size/unit) of the hover block before it clips
	 *
	 * @param \WC_Product $product
	 * @param array       $settings
	 * @return string
	 */
	protected function build_loop_swatches_html( $product, $settings = array() ) {
		static $scripts_loaded = false;

		$attributes_data = $this->collect_product_attributes( $product, $settings );
		if ( empty( $attributes_data ) ) {
			return '';
		}

		// "Hide Single Swatch": drop the whole block when it would render a single value
		// (one attribute with a single term/value across the card). Overflow counts too, so a
		// capped "1 + N" set is not treated as single.
		if ( ! empty( $settings['swatches_hide_single'] ) && $this->count_swatch_values( $attributes_data ) <= 1 ) {
			return '';
		}

		// Variation image map is only relevant for variable products.
		$image_map = $product->is_type( 'variable' ) ? $this->get_variation_image_map( $product ) : array();
		$style     = ! empty( $settings['swatches_style'] ) ? $settings['swatches_style'] : 'block';

		// Load scripts (only when there's something to render).
		if ( ! $scripts_loaded ) {
			do_action( 'trx_wcext_action/load_scripts', 'swatches' );
			$scripts_loaded = true;
		}

		if ( 'inline' === $style ) {
			return $this->render_inline_swatches( $product, $attributes_data, $settings );
		}

		if ( 'list' === $style ) {
			return $this->render_list_swatches( $product, $attributes_data, $settings );
		}

		// "Get Image Attribute from Variations": for variable products, swatches of type "Image"
		// take their picture from the variation using that attribute value instead of the term
		// image. Relevant for the block style only — inline/list render plain text.
		$var_image_filter = ! empty( $settings['swatches_image_from_variations'] )
								? $this->register_variation_image_filter( $product )
								: null;

		$output = $this->render_block_swatches( $product, $attributes_data, $settings, $image_map );

		$this->unregister_variation_image_filter( $var_image_filter );

		return $output;
	}


	/**
	 * Register a temporary filter that replaces the term image of "Image" swatches with
	 * the image of the variation that uses the same attribute value. Mirrors the option
	 * "Get Image Attribute from Variations" of the Single Product: Add to Cart widget.
	 *
	 * @param \WC_Product $product
	 * @return \Closure|null  Callback to be passed to unregister_variation_image_filter(),
	 *                        or null when nothing has been registered.
	 */
	public function register_variation_image_filter( $product ) {
		if ( ! $product instanceof \WC_Product || ! $product->is_type( 'variable' ) ) {
			return null;
		}

		$image_map = $this->get_variation_image_map( $product, 'thumb' );
		if ( empty( $image_map ) ) {
			return null;
		}

		$callback = function ( $url, $attribute, $term ) use ( $image_map ) {
			if ( '' !== $attribute && $term instanceof \WP_Term && ! empty( $image_map[ $attribute . '|' . $term->slug ] ) ) {
				return $image_map[ $attribute . '|' . $term->slug ];
			}
			return $url;
		};

		add_filter( 'trx_wcext_filter/swatch_image_url', $callback, 10, 3 );

		return $callback;
	}


	/**
	 * Remove the filter registered by register_variation_image_filter().
	 *
	 * @param \Closure|null $callback  Value returned by register_variation_image_filter().
	 */
	public function unregister_variation_image_filter( $callback ) {
		if ( $callback ) {
			remove_filter( 'trx_wcext_filter/swatch_image_url', $callback, 10 );
		}
	}

	/**
	 * Collect the attributes/terms that should be displayed for a product, after
	 * applying the user-selected attribute filter and "Max. number" cap.
	 *
	 * Returns an array of:
	 *   array(
	 *       'taxonomy' => string,           // 'pa_color' or custom attribute name
	 *       'label'    => string,           // human label
	 *       'type'     => string,           // 'color' | 'image' | 'button' | 'select'
	 *       'is_tax'   => bool,             // true for global attribute taxonomies
	 *       'terms'    => array<\WP_Term>,  // capped list when is_tax = true
	 *       'values'   => array<string>,    // capped list when is_tax = false
	 *       'overflow' => int,              // count of items hidden behind "+N"
	 *   )
	 *
	 * @param \WC_Product $product
	 * @param array       $settings
	 * @return array
	 */
	protected function collect_product_attributes( $product, $settings ) {
		$result = array();

		$selected_attrs = ! empty( $settings['swatches_attributes'] ) ? (array) $settings['swatches_attributes'] : array( 'all' );
		$show_all       = in_array( 'all', $selected_attrs, true );
		$max            = isset( $settings['swatches_max'] ) ? max( 0, (int) $settings['swatches_max'] ) : 0;

		// Default attribute values configured on the product (the "Default Form Values"
		// set on the Variations tab). Keyed by sanitized attribute name, value is the
		// term slug (taxonomy attrs) or the option value (custom attrs).
		$default_attributes = $product->get_default_attributes();

		// For variable products, restrict to the variation attributes so swatch click
		// behavior keeps working. For other product types, use all product attributes.
		if ( $product->is_type( 'variable' ) ) {
			$variation_attributes = $product->get_variation_attributes();
			$product_attributes   = $product->get_attributes();

			foreach ( $variation_attributes as $attr_name => $options ) {
				if ( ! $show_all && ! in_array( $attr_name, $selected_attrs, true ) ) {
					continue;
				}

				$default_value = isset( $default_attributes[ sanitize_title( $attr_name ) ] )
					? $default_attributes[ sanitize_title( $attr_name ) ]
					: '';

				$entry = $this->build_attribute_entry( $product, $attr_name, $options, $product_attributes, $max, $default_value );
				if ( $entry ) {
					$result[] = $entry;
				}
			}
		} else {
			$product_attributes = $product->get_attributes();
			if ( empty( $product_attributes ) ) {
				return $result;
			}

			foreach ( $product_attributes as $attribute ) {
				if ( ! $attribute instanceof \WC_Product_Attribute ) {
					continue;
				}
				if ( ! $attribute->get_visible() ) {
					continue;
				}

				$attr_name = $attribute->get_name();
				if ( ! $show_all && ! in_array( $attr_name, $selected_attrs, true ) ) {
					continue;
				}

				$default_value = isset( $default_attributes[ sanitize_title( $attr_name ) ] )
					? $default_attributes[ sanitize_title( $attr_name ) ]
					: '';

				$options = $attribute->is_taxonomy() ? $attribute->get_slugs() : $attribute->get_options();
				$entry   = $this->build_attribute_entry( $product, $attr_name, $options, $product_attributes, $max, $default_value );
				if ( $entry ) {
					$result[] = $entry;
				}
			}
		}

		return $result;
	}

	/**
	 * Count the total number of distinct swatch values across all collected attribute entries,
	 * including values hidden behind the "+N" overflow. Used by the "Hide Single Swatch" option
	 * to decide whether the whole block should be suppressed.
	 *
	 * @param array $attributes_data  Result of collect_product_attributes().
	 * @return int
	 */
	protected function count_swatch_values( $attributes_data ) {
		$total = 0;
		foreach ( $attributes_data as $entry ) {
			$shown  = $entry['is_tax'] ? count( $entry['terms'] ) : count( $entry['values'] );
			$total += $shown + (int) $entry['overflow'];
		}
		return $total;
	}

	/**
	 * Build a single attribute entry (taxonomy terms or plain values), already capped by $max.
	 *
	 * @param \WC_Product $product
	 * @param string      $attr_name
	 * @param array       $options             Allowed slugs/values for this product.
	 * @param array       $product_attributes  Result of $product->get_attributes().
	 * @param int         $max                 0 = unlimited.
	 * @param string      $default_value       Default selected slug/value for this attribute ('' = none).
	 * @return array|null
	 */
	protected function build_attribute_entry( $product, $attr_name, $options, $product_attributes, $max, $default_value = '' ) {
		$type    = $this->get_attribute_type( $attr_name );
		$is_tax  = taxonomy_exists( $attr_name );
		$label   = $is_tax ? wc_attribute_label( $attr_name ) : $attr_name;

		// Try to look up a friendlier label from the product attribute definition for
		// custom (non-taxonomy) attributes that may have a casing/space difference.
		if ( ! $is_tax && isset( $product_attributes[ sanitize_title( $attr_name ) ] ) ) {
			$pa    = $product_attributes[ sanitize_title( $attr_name ) ];
			$label = $pa instanceof \WC_Product_Attribute ? $pa->get_name() : $label;
		}

		if ( $is_tax ) {
			$terms = wc_get_product_terms( $product->get_id(), $attr_name, array( 'fields' => 'all' ) );
			if ( empty( $terms ) || is_wp_error( $terms ) ) {
				return null;
			}
			// Keep only terms present in $options (variation-allowed) — when $options is empty/null, keep all.
			if ( ! empty( $options ) ) {
				$terms = array_values( array_filter( $terms, function ( $t ) use ( $options ) {
					return in_array( $t->slug, $options, true );
				} ) );
			}
			if ( empty( $terms ) ) {
				return null;
			}

			$overflow = 0;
			if ( $max > 0 && count( $terms ) > $max ) {
				$overflow = count( $terms ) - $max;
				$terms    = array_slice( $terms, 0, $max );
			}

			return array(
				'taxonomy' => $attr_name,
				'label'    => $label,
				'type'     => $type,
				'is_tax'   => true,
				'terms'    => $terms,
				'values'   => array(),
				'overflow' => $overflow,
				'default'  => $default_value,
			);
		}

		// Custom (non-taxonomy) attribute.
		$values = array_filter( array_map( 'trim', (array) $options ) );
		if ( empty( $values ) ) {
			return null;
		}

		$overflow = 0;
		if ( $max > 0 && count( $values ) > $max ) {
			$overflow = count( $values ) - $max;
			$values   = array_slice( $values, 0, $max );
		}

		return array(
			'taxonomy' => $attr_name,
			'label'    => $label,
			'type'     => $type,
			'is_tax'   => false,
			'terms'    => array(),
			'values'   => array_values( $values ),
			'overflow' => $overflow,
			'default'  => $default_value,
		);
	}

	/**
	 * Render attributes as plain inline text (no swatch markup).
	 *
	 * @param \WC_Product $product
	 * @param array       $attributes_data
	 * @param array       $settings
	 * @return string
	 */
	protected function render_inline_swatches( $product, $attributes_data, $settings ) {
		$value_sep = isset( $settings['swatches_value_separator'] ) ? $settings['swatches_value_separator'] : ', ';
		$attr_sep  = isset( $settings['swatches_attribute_separator'] ) ? $settings['swatches_attribute_separator'] : ' / ';

		$attribute_chunks = array();

		foreach ( $attributes_data as $entry ) {
			$names = array();

			if ( $entry['is_tax'] ) {
				foreach ( $entry['terms'] as $term ) {
					$names[] = $term->name;
				}
			} else {
				foreach ( $entry['values'] as $value ) {
					$names[] = $value;
				}
			}

			if ( empty( $names ) ) {
				continue;
			}

			$chunk = implode( esc_html( $value_sep ), array_map( 'esc_html', $names ) );
			if ( $entry['overflow'] > 0 ) {
				$chunk .= '<span class="trx-wcext-swatch-overflow">'
					. esc_html( $value_sep )
					. '+' . (int) $entry['overflow']
					. '</span>';
			}
			$attribute_chunks[] = $chunk;
		}

		if ( empty( $attribute_chunks ) ) {
			return '';
		}

		return '<div class="trx-wcext-loop-swatches trx-wcext-loop-swatches-inline"'
			. ' data-product-id="' . esc_attr( $product->get_id() ) . '">'
			. implode( '<span class="trx-wcext-loop-swatches-attr-sep">' . esc_html( $attr_sep ) . '</span>', $attribute_chunks )
			. '</div>';
	}

	/**
	 * Render attributes as text rows ("Attribute: value, value, ...").
	 *
	 * When swatches_show_on_hover is on, the attributes are split into an always-visible block
	 * (those listed in swatches_always_visible) and a block that stays hidden until the product
	 * card is hovered, then expands via a "…" toggle. When off, every attribute is shown at once.
	 *
	 * @param \WC_Product $product
	 * @param array       $attributes_data
	 * @param array       $settings
	 * @return string
	 */
	protected function render_list_swatches( $product, $attributes_data, $settings ) {
		$value_sep      = isset( $settings['swatches_value_separator'] ) ? $settings['swatches_value_separator'] : ', ';
		$show_on_hover  = ! empty( $settings['swatches_show_on_hover'] );
		$always_visible = ! empty( $settings['swatches_always_visible'] ) ? (array) $settings['swatches_always_visible'] : array();

		$visible_rows = array();
		$hover_rows   = array();

		foreach ( $attributes_data as $entry ) {
			$row = $this->build_list_row( $entry, $value_sep );
			if ( '' === $row ) {
				continue;
			}
			// Hover split is opt-in. Without it (or for "always visible" attributes) the row is
			// rendered directly in the visible block.
			if ( $show_on_hover && ! in_array( $entry['taxonomy'], $always_visible, true ) ) {
				$hover_rows[] = $row;
			} else {
				$visible_rows[] = $row;
			}
		}

		if ( empty( $visible_rows ) && empty( $hover_rows ) ) {
			return '';
		}

		$output = '<div class="trx-wcext-loop-swatches trx-wcext-loop-swatches-list' . ( ! empty( $hover_rows ) ? ' trx-wcext-loop-swatches-list-show-on-hover' : '' ) . '"'
			. ' data-product-id="' . esc_attr( $product->get_id() ) . '">';

		if ( ! empty( $visible_rows ) ) {
			$output .= '<div class="trx-wcext-loop-swatches-list-visible">'
				. implode( '', $visible_rows )
				. '</div>';
		}

		if ( ! empty( $hover_rows ) ) {
			$max_height = $this->build_css_length( isset( $settings['swatches_hover_max_height'] ) ? $settings['swatches_hover_max_height'] : '' );
			$style_attr = '' !== $max_height
				? ' style="--trx-wcext-swatch-list-hover-max-height:' . esc_attr( $max_height ) . ';"'
				: '';

			$output .= '<div class="trx-wcext-loop-swatches-list-hidden"' . $style_attr . '>'
				. '<div class="trx-wcext-loop-swatches-list-inner">'
				. implode( '', $hover_rows )
				. '</div>'
				. '<span class="trx-wcext-loop-swatches-list-fade">'
				. '<span class="trx-wcext-loop-swatches-list-toggle" role="button" tabindex="0" title="' . esc_attr__( 'Show all', 'trx-wcext' ) . '">&hellip;</span>'
				. '</span>'
				. '</div>';
		}

		$output .= '</div>';

		return $output;
	}

	/**
	 * Build a single "Attribute: value, value, ..." text row for the list style.
	 *
	 * @param array  $entry      One attribute entry from collect_product_attributes().
	 * @param string $value_sep  Separator placed between values.
	 * @return string  HTML, or '' when the entry has no values.
	 */
	protected function build_list_row( $entry, $value_sep ) {
		$names = array();

		if ( $entry['is_tax'] ) {
			foreach ( $entry['terms'] as $term ) {
				$names[] = $term->name;
			}
		} else {
			foreach ( $entry['values'] as $value ) {
				$names[] = $value;
			}
		}

		if ( empty( $names ) ) {
			return '';
		}

		$sep_html    = '<span class="trx-wcext-loop-swatches-val-sep">' . esc_html( $value_sep ) . '</span>';
		$values_html = implode( $sep_html, array_map( 'esc_html', $names ) );

		if ( $entry['overflow'] > 0 ) {
			$values_html .= $sep_html
				. '<span class="trx-wcext-swatch-overflow">+' . (int) $entry['overflow'] . '</span>';
		}

		return '<div class="trx-wcext-loop-swatches-list-row">'
			. '<span class="trx-wcext-loop-swatches-attr-name">' . esc_html( $entry['label'] ) . ':</span> '
			. '<span class="trx-wcext-loop-swatches-attr-values">' . $values_html . '</span>'
			. '</div>';
	}

	/**
	 * Convert an Elementor SLIDER value (array with 'size'/'unit') or a plain number into a
	 * CSS length string (e.g. "120px"). Returns '' when no usable size is present.
	 *
	 * @param mixed $value
	 * @return string
	 */
	protected function build_css_length( $value ) {
		if ( is_array( $value ) ) {
			if ( ! isset( $value['size'] ) || '' === $value['size'] ) {
				return '';
			}
			$unit = ! empty( $value['unit'] ) ? $value['unit'] : 'px';
			return floatval( $value['size'] ) . $unit;
		}
		if ( is_numeric( $value ) ) {
			return floatval( $value ) . 'px';
		}
		return '';
	}

	/**
	 * Render attributes as stacked rows of swatch tiles.
	 *
	 * @param \WC_Product $product
	 * @param array       $attributes_data
	 * @param array       $settings
	 * @param array       $image_map
	 * @return string
	 */
	protected function render_block_swatches( $product, $attributes_data, $settings, $image_map ) {
		$show_attr_name = ! empty( $settings['swatches_show_attr_name'] ) || ! isset( $settings['swatches_show_attr_name'] );
		$output         = '';
		$has_output     = false;

		foreach ( $attributes_data as $entry ) {
			$type = $entry['type'];

			// Unknown types fall back to plain button-style markup so we still render the
			// product's attributes (e.g. for non-variable products with stock "select"-type
			// attributes that have no swatch metadata).
			$type_name = isset( $this->type_names[ $type ] ) ? $this->type_names[ $type ] : 'button';

			if ( ! $has_output ) {
				$output .= '<div class="trx-wcext-loop-swatches"'
					. ' data-product-id="' . esc_attr( $product->get_id() ) . '"'
					. ' data-image-map="' . esc_attr( wp_json_encode( $image_map ) ) . '">';
				$has_output = true;
			}

			$output .= '<div class="trx-wcext-loop-swatches-row">';

			if ( $show_attr_name ) {
				$output .= '<span class="trx-wcext-loop-swatches-attr-name">'
					. esc_html( $entry['label'] ) . ':'
					. '</span>';
			}

			$output .= '<div class="trx-wcext-swatches trx-wcext-swatches-type-' . esc_attr( $type_name ) . ' trx-wcext-swatches-loop"'
				. ' data-attribute="' . esc_attr( $entry['taxonomy'] ) . '">';

			$default = isset( $entry['default'] ) ? $entry['default'] : '';

			if ( $entry['is_tax'] ) {
				foreach ( $entry['terms'] as $term ) {
					// Mark the term configured as the product's default variation value.
					$is_selected = ( '' !== $default && $default === $term->slug );
					$item        = $this->render_swatch_item( $type, $term, $is_selected, $entry['taxonomy'] );
					// Fallback to a plain button when render_swatch_item can't handle the type.
					if ( '' === $item ) {
						$item = sprintf(
							'<span class="trx-wcext-swatch-item trx-wcext-swatch-item-button%s" data-value="%s" title="%s">%s</span>',
							$is_selected ? ' selected' : '',
							esc_attr( $term->slug ),
							esc_attr( $term->name ),
							esc_html( $term->name )
						);
					}
					$output .= $item;
				}
			} else {
				foreach ( $entry['values'] as $value ) {
					// Custom attribute defaults are stored either raw or slugified, so compare both.
					$is_selected = ( '' !== $default && ( $default === $value || $default === sanitize_title( $value ) ) );
					$output     .= sprintf(
						'<span class="trx-wcext-swatch-item trx-wcext-swatch-item-button%s" data-value="%s" title="%s">%s</span>',
						$is_selected ? ' selected' : '',
						esc_attr( $value ),
						esc_attr( $value ),
						esc_html( $value )
					);
				}
			}

			if ( $entry['overflow'] > 0 ) {
				$output .= '<span class="trx-wcext-swatch-item trx-wcext-swatch-overflow">+' . (int) $entry['overflow'] . '</span>';
			}

			$output .= '</div></div>';
		}

		if ( $has_output ) {
			$output .= '</div>';
		}

		return $output;
	}


	/**
	 * Build a mapping: "attribute_name|term_slug" => image_url for a variable product
	 *
	 * Both sizes are collected in a single pass and cached per product, so a card that
	 * needs the full-size map (image swap on the product thumbnail) and the thumbnail
	 * map (image swatches) does not scan the variations twice.
	 *
	 * @param \WC_Product_Variable $product
	 * @param string               $size     'full' — the variation image itself,
	 *                                       'thumb' — the smallest available preview.
	 * @return array
	 */
	private function get_variation_image_map( $product, $size = 'full' ) {
		static $cache = array();

		$product_id = $product->get_id();

		if ( ! isset( $cache[ $product_id ] ) ) {
			$maps       = array( 'full' => array(), 'thumb' => array() );
			$variations = $product->get_available_variations();

			foreach ( $variations as $variation ) {
				$image = isset( $variation['image'] ) && is_array( $variation['image'] ) ? $variation['image'] : array();
				$full  = ! empty( $image['url'] ) ? $image['url'] : '';
				$thumb = '';
				if ( ! empty( $image['thumb_src'] ) ) {
					$thumb = $image['thumb_src'];
				} elseif ( ! empty( $image['src'] ) ) {
					$thumb = $image['src'];
				} else {
					$thumb = $full;
				}

				if ( ( '' === $full && '' === $thumb ) || empty( $variation['attributes'] ) ) {
					continue;
				}

				foreach ( $variation['attributes'] as $attr_key => $value ) {
					if ( '' === (string) $value ) {
						continue;
					}
					// $attr_key is like "attribute_pa_color" — normalize to "pa_color"
					$attr_name = str_replace( 'attribute_', '', $attr_key );
					$map_key   = $attr_name . '|' . $value;
					if ( '' !== $full && ! isset( $maps['full'][ $map_key ] ) ) {
						$maps['full'][ $map_key ] = $full;
					}
					if ( '' !== $thumb && ! isset( $maps['thumb'][ $map_key ] ) ) {
						$maps['thumb'][ $map_key ] = $thumb;
					}
				}
			}

			$cache[ $product_id ] = $maps;
		}

		return isset( $cache[ $product_id ][ $size ] ) ? $cache[ $product_id ][ $size ] : array();
	}


	// -------------------------------------------------------------------------
	// Frontend: Scripts
	// -------------------------------------------------------------------------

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
		if ( current_action() == 'wp_enqueue_scripts' || $module == $this->module_slug ) {
			wp_enqueue_style(
				'trx-wcext-swatches',
				Plugin::instance()->files->get_file_url( TRX_WCEXT_API_WOOCOMMERCE . 'modules/swatches/assets/css/swatches.css' ),
				array(),
				null
			);
			wp_enqueue_script(
				'trx-wcext-swatches',
				Plugin::instance()->files->get_file_url( TRX_WCEXT_API_WOOCOMMERCE . 'modules/swatches/assets/js/swatches.js' ),
				array( 'jquery' ),
				null,
				true
			);
		}
	}


	// -------------------------------------------------------------------------
	// Helpers
	// -------------------------------------------------------------------------

	/**
	 * Get the custom attribute type for a given taxonomy
	 *
	 * @param string $taxonomy  Taxonomy slug (e.g. 'pa_color')
	 * @return string  Attribute type or 'select'
	 */
	private function get_attribute_type( $taxonomy ) {
		$attribute_name = wc_attribute_taxonomy_slug( $taxonomy );
		$taxonomies     = wc_get_attribute_taxonomies();
		foreach ( $taxonomies as $tax ) {
			if ( $tax->attribute_name === $attribute_name ) {
				return $tax->attribute_type;
			}
		}
		return 'select';
	}

}
