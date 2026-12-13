<?php
namespace TrxWcext\Core\Modules\Widgets\ProductGrid;

use TrxWcext\Plugin;
use TrxWcext\Core\Modules\BaseElementor;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

class ProductGridElementor extends BaseElementor {

	/**
	 * Add hooks
	 *
	 * @hook action 'trx_wcext_action/hooks'
	 *
	 * @since 1.0
	 * @access public
	 */
	public function hooks() {

		parent::hooks();

		// Add AJAX Hooks for pagination
		add_action( 'wp_ajax_trx_wcext_action_get_product', array( $this, 'get_product_grid' ) );
		add_action( 'wp_ajax_nopriv_trx_wcext_action_get_product', array( $this, 'get_product_grid' ) );

		// Add AJAX Hooks for product quick view
		add_action( 'wp_ajax_trx_wcext_product_grid_get_product_qv', array( $this, 'get_product_quick_view' ) );
		add_action( 'wp_ajax_nopriv_trx_wcext_product_grid_get_product_qv', array( $this, 'get_product_quick_view' ) );

		// Add AJAX Hooks for add to cart
		add_action( 'wp_ajax_trx_wcext_product_grid_add_product_to_cart', array( $this, 'add_product_to_cart' ) );
		add_action( 'wp_ajax_nopriv_trx_wcext_product_grid_add_product_to_cart', array( $this, 'add_product_to_cart' ) );

		// Add AJAX Hooks for product grid filtering
		add_action( 'wp_ajax_trx_wcext_product_grid_filter', array( $this, 'filter_product_grid' ) );
		add_action( 'wp_ajax_nopriv_trx_wcext_product_grid_filter', array( $this, 'filter_product_grid' ) );

		// Register filter count cache invalidation hooks
		ProductFilterHelper::register_cache_hooks();
	}

	/**
	 * Do init actions of the module
	 *
	 * @hook action 'trx_wcext_action/init'
	 *
	 * @since 1.0
	 * @access public
	 */
	public function init() {

		parent::init();

		// The Archive Product Template module can be disabled in the plugin settings,
		// in which case get_module() returns false. Guard the call to avoid a fatal error.
		$archive_template_module = Plugin::instance()->woocommerce->get_module( 'archive-product-template' );
		$shop_template_id        = $archive_template_module ? $archive_template_module->get_archive_template_page_id() : 0;

		$this->assets = array(
			'css' => true,
			'js'  => true,
            'localize' => array(
				'products_nonce'             => wp_create_nonce( 'trx-wcext-product-grid-pagination-nonce' ),
				'products_qv_nonce'          => wp_create_nonce( 'trx-wcext-product-grid-qv-nonce' ),
				'products_add_to_cart_nonce' => wp_create_nonce( 'trx-wcext-product-grid-add-to-cart-nonce' ),
				'products_filter_nonce'      => wp_create_nonce( 'trx-wcext-product-grid-filter-nonce' ),
				'shop_url'                   => esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ),
				'shop_template_id'           => $shop_template_id,
				'woo_cart_url'               => esc_url( get_permalink( wc_get_page_id( 'cart' ) ) ),
				'woo_cart_text'              => esc_html__( 'View Cart', 'trx-wcext' ),
				// Plugin setting "General > Product Grid": scroll to the grid after the filters update it
				'grid_scroll_on_filter'      => Plugin::instance()->woocommerce->is_scroll_to_grid_on_filter_enabled() ? 1 : 0
			),
			'lib' => array(
				'css' => array(
					'swiper' => true,
					'trx-wcext-product-filters' => true,
				),
				'js'  => array_merge( array(
						'imagesloaded'               => true,
						'swiper'                     => true,
						'wc-flexslider'              => true,
						'trx-wcext-product-filters'  => true,
					),
					$this->is_preview_mode() ? array( 'wc-add-to-cart-variation' => true ) : array()
				)
			)
		);
	}

	/**
	 * Get the name of the module
	 *
	 * @return string  The name of the module.
	 *
	 * @access public
	 */
	public function get_name() {
		return 'trx-wcext-product-grid';
	}

	/**
	 * Get Woo Products.
	 *
	 * @access public
	 */
	public function get_product_grid() {

		check_ajax_referer( 'trx-wcext-product-grid-pagination-nonce', 'nonce' );

		if ( ! isset( $_POST['pageID'] ) || ! isset( $_POST['elemID'] ) ) {
			return;
		}

		$post_id   = sanitize_text_field( wp_unslash( $_POST['pageID'] ) );
		$widget_id = sanitize_text_field( wp_unslash( $_POST['elemID'] ) );

		$meta = \Elementor\Plugin::instance()->documents->get( $post_id )->get_elements_data();

		$widget_data = $this->find_element_recursive( $meta, $widget_id );

		$data = array(
			'message'    => __( 'Saved', 'trx-wcext' ),
			'ID'         => '',
			'html'       => '',
			'pagination' => '',
		);

		if ( null !== $widget_data ) {

			// Restore default values.
			$widget     = \Elementor\Plugin::instance()->elements_manager->create_element_instance( $widget_data );
			$skin_body  = $widget->render_ajax_post_body();
			$pagination = $widget->render_ajax_pagination();

			$data['ID']         = $widget->get_id();
			$data['html']       = $skin_body;
			$data['pagination'] = $pagination;
		}

		wp_send_json_success( $data );
	}

	/**
	 * Get Woo Products View.
	 *
	 * @access public
	 */
	public function get_product_quick_view() {

		check_ajax_referer( 'trx-wcext-product-grid-qv-nonce', 'security' );

		if ( ! isset( $_REQUEST['product_id'] ) ) {
			die();
		}

		$post_id   = isset( $_POST['pageID'] ) ? sanitize_text_field( wp_unslash( $_POST['pageID'] ) ) : 0;
		$widget_id = isset( $_POST['elemID'] ) ? sanitize_text_field( wp_unslash( $_POST['elemID'] ) ) : 0;

		$meta      = \Elementor\Plugin::instance()->documents->get( $post_id )->get_elements_data();

		$widget_data = $this->find_element_recursive( $meta, $widget_id );

		if ( null === $widget_data ) {

			wp_send_json_error( 'Widget settings not found.' );

		}

		// Restore default values.
		$widget = \Elementor\Plugin::instance()->elements_manager->create_element_instance( $widget_data );

		$settings = $widget->get_settings();

		$this->quick_view_content_actions();

		$product_id = intval( $_REQUEST['product_id'] );

		// set the main wp query for the product.
		wp( 'p=' . $product_id . '&post_type=product' );

		$classes = array();

		ob_start();

		while ( have_posts() ) :
			the_post();
		
			$post_id = get_the_ID();
		
			if ( ! $post_id || ! in_array( get_post_type( $post_id ), array( 'product', 'product_variation' ), true ) ) {
				// Not a product: stop the loop. Execution falls through to the ob_get_clean()
				// below, so the buffer opened above is always closed (no leak).
				break;
			}
		
			$product = wc_get_product( $post_id );
		
			if ( $product ) {
				$classes[] = 'product';
				$classes[] = wc_get_loop_class();
				$classes[] = $product->get_stock_status();
		
				if ( $product->is_on_sale() ) {
					$classes[] = 'sale';
				}
				if ( $product->is_featured() ) {
					$classes[] = 'featured';
				}
				if ( $product->is_downloadable() ) {
					$classes[] = 'downloadable';
				}
				if ( $product->is_virtual() ) {
					$classes[] = 'virtual';
				}
				if ( $product->is_sold_individually() ) {
					$classes[] = 'sold-individually';
				}
				if ( $product->is_taxable() ) {
					$classes[] = 'taxable';
				}
				if ( $product->is_shipping_taxable() ) {
					$classes[] = 'shipping-taxable';
				}
				if ( $product->is_purchasable() ) {
					$classes[] = 'purchasable';
				}
				if ( $product->get_type() ) {
					$classes[] = 'product-type-' . $product->get_type();
				}
				if ( $product->is_type( 'variable' ) ) {
					if ( ! $product->get_default_attributes() ) {
						$classes[] = 'has-default-attributes';
					}
					if ( $product->has_child() ) {
						$classes[] = 'has-children';
					}
				}
			}
		
			$classes[] = $settings['qv_display'];

			$key = array_search( 'hentry', $classes, true );
			if ( false !== $key ) {
				unset( $classes[ $key ] );
			}

			// "Get Image Attribute from Variations" for the swatches rendered inside the popup's
			// add-to-cart form.
			$swatches_module    = Plugin::instance()->woocommerce->get_module( 'swatches' );
			$swatches_qv_filter = null;
			if ( $product && $swatches_module && ! empty( $settings['qv_swatches_image_from_variations'] ) && 'yes' === $settings['qv_swatches_image_from_variations'] ) {
				$swatches_qv_filter = $swatches_module->register_variation_image_filter( $product );
			}
			?>
			<div class="trx-wcext-product-grid-product">
				<div id="product-<?php echo esc_attr( $post_id ); ?>" class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>">
					<?php do_action( 'trx_wcext_action/product_grid_qv_image', $settings ); ?>
					<div class="trx-wcext-product-grid-product-summary entry-summary">
						<?php do_action( 'trx_wcext_action/product_grid_quick_view_product', $settings ); ?>
					</div>
				</div>
			</div>
			<?php
			// Drop the per-product filter so it cannot leak onto the next loop iteration.
			if ( $swatches_qv_filter ) {
				$swatches_module->unregister_variation_image_filter( $swatches_qv_filter );
			}
		endwhile;

		$qv_output = ob_get_clean();

		echo wp_kses( $qv_output, 'trx-wcext-kses-content' );

		die();
	}

	/**
	 * Quick View Content Actions.
	 *
	 * @access public
	 */
	public function quick_view_content_actions() {
		// Image.
		add_action( 'trx_wcext_action/product_grid_qv_image', array( $this, 'product_quick_view_image_content' ), 20 );
		// Summary.
		add_action( 'trx_wcext_action/product_grid_quick_view_product', array( $this, 'product_quick_view_content' ), 10 );
	}

	/**
	 * Product Quick View Image Content.
	 * Include qv image.
	 *
	 * @access public
	 */
	public function product_quick_view_image_content( $settings ) {

		global $post, $product, $woocommerce;

		?>
		<div class="trx-wcext-product-grid-qv-image-slider images flexslider">

			<div class="trx-wcext-product-grid-qv-slides slides">
				<?php
				if ( has_post_thumbnail() ) {
					$attachment_ids = $product->get_gallery_image_ids();
					$props          = wc_get_product_attachment_props( get_post_thumbnail_id(), $post );
					$image          = get_the_post_thumbnail(
						$post->ID,
						'shop_single',
						array(
							'title' => $props['title'],
							'alt'   => $props['alt'],
						)
					);
					printf(
						'<li class="woocommerce-product-gallery__image">%s</li>',
						wp_kses_post( $image )
					);

					if ( $attachment_ids ) {
						$loop = 0;

						foreach ( $attachment_ids as $attachment_id ) {

							$props = wc_get_product_attachment_props( $attachment_id, $post );

							if ( ! $props['url'] ) {
								continue;
							}

							echo wp_kses_post(
								sprintf(
									'<li>%s</li>',
									wp_get_attachment_image( $attachment_id, 'shop_single', 0, $props )
								)
							);

							++$loop;
						}
					}
				} else {

					printf( '<li><img src="%s" alt="%s" /></li>', wp_kses_post( wc_placeholder_img_src() ), esc_html( __( 'Placeholder', 'trx-wcext' ) ) );
				}
				?>
			</div>

			<div class="trx-wcext-product-grid-qv-slides-direction"><?php
				if ( ! empty( $settings['qv_arrow_prev'] ) ) {
					$prev = $settings['qv_arrow_prev'];
					$next = $settings['qv_arrow_next'];
				} else {
					$next = $prev = ! empty( $settings['qv_arrow'] ) ? $settings['qv_arrow'] : array( 'value' => 'fas fa-angle-right', 'library' => 'fa-solid' );
					if ( is_array( $prev ) ) {
						$prev['value'] = str_replace( 'right', 'left', $prev['value'] );
					} else {
						$prev = str_replace( 'right', 'left', $prev );
					}
				}
				?>
				<div class="trx-wcext-slider-arrow trx-wcext-arrow-prev elementor-swiper-button-prev swiper-button-prev-modal flex-prev"><?php
					echo wp_kses( $this->render_icon( $prev ), 'trx-wcext-kses-content' );
				?></div>
				<div class="trx-wcext-slider-arrow trx-wcext-arrow-next elementor-swiper-button-next swiper-button-next-modal flex-next"><?php
					echo wp_kses( $this->render_icon( $next ), 'trx-wcext-kses-content' );
				?></div>
			</div>
		</div><?php
	}

	/**
	 * Product Quick View Content.
	 * Gets product quick view content.
	 *
	 * @param array $settings
	 */
	public function product_quick_view_content( $settings ) {

		global $product;

		// $post_id = $product->get_id();

		$single_structure = apply_filters(
			'trx_wcext_filter/product_grid_qv_structure',
			array(
				'title',
				'ratings',
				'price',
				'short_desc',
				'add_cart',
				'meta',
			)
		);

		if ( is_array( $single_structure ) && ! empty( $single_structure ) ) {

			foreach ( $single_structure as $value ) {

				switch ( true ) {
					case 'title' === $value:
						echo '<a href="' . esc_url( apply_filters( 'trx_wcext_filter/product_grid_product_title_link', get_the_permalink() ) ) . '" class="trx-wcext-product-grid-product__link">';
							woocommerce_template_loop_product_title();
						echo '</a>';
						break;
					case 'price' === $value:
						woocommerce_template_single_price();
						break;
					case 'ratings' === $value:
						woocommerce_template_loop_rating();
						break;
					case 'short_desc' === $value:
						echo '<div class="trx-wcext-product-grid-qv-desc">';
							woocommerce_template_single_excerpt();
						echo '</div>';
						break;
					case 'add_cart' === $value:
							$attributes = count( $product->get_attributes() ) > 0 ? 'data-variations="true"' : '';
							echo '<div class="trx-wcext-product-grid-atc-button" ' . esc_attr( $attributes ) . '>';
								woocommerce_template_single_add_to_cart();
							echo '</div>';
						break;
					case 'meta' === $value:
						$attributes = count( $product->get_attributes() ) > 0 ? 'data-variations="true"' : '';
						echo '<div class="trx-wcext-product-grid-qv-meta">';
							woocommerce_template_single_meta();
						echo '</div>';
						break;

					default:
						break;
				}
			}
		}
	}

	/**
	 * Add Product To Cart.
	 * Adds product to cart.
	 *
	 * @access public
	 */
	public function add_product_to_cart() {

		check_ajax_referer( 'trx-wcext-product-grid-add-to-cart-nonce', 'nonce' );

		$product_id   = isset( $_POST['product_id'] ) ? sanitize_text_field( wp_unslash( $_POST['product_id'] ) ) : 0;
		$variation_id = isset( $_POST['variation_id'] ) ? sanitize_text_field( wp_unslash( $_POST['variation_id'] ) ) : 0;
		$quantity     = isset( $_POST['quantity'] ) ? sanitize_text_field( wp_unslash( $_POST['quantity'] ) ) : 0;

		// Collect the chosen variation attributes (attribute_pa_size, attribute_color, ...) so
		// WooCommerce can validate the variation. Without them add_to_cart() fails for variations
		// that have "Any" attributes or required-attribute validation ("Size is required field").
		$variation = array();
		foreach ( $_POST as $key => $value ) {
			if ( 0 === strpos( $key, 'attribute_' ) ) {
				$variation[ sanitize_text_field( wp_unslash( $key ) ) ] = sanitize_text_field( wp_unslash( $value ) );
			}
		}

		if ( $variation_id ) {
			$added = WC()->cart->add_to_cart( $product_id, $quantity, $variation_id, $variation );
		} else {
			$added = WC()->cart->add_to_cart( $product_id, $quantity );
		}

		if ( $added ) {
			wp_send_json_success( array(
				'product_id'   => $product_id,
				'variation_id' => $variation_id,
			) );
		}

		// add_to_cart() failed (e.g. "Size is required field", out of stock). Return the queued
		// WooCommerce error notices and clear them so they don't surface on the next page load.
		$error_messages = array();
		foreach ( wc_get_notices( 'error' ) as $notice ) {
			$error_messages[] = is_array( $notice ) && isset( $notice['notice'] ) ? $notice['notice'] : (string) $notice;
		}
		wc_clear_notices();

		wp_send_json_error( array(
			'message' => wp_strip_all_tags( implode( ' ', $error_messages ) ),
		) );
	}


	/**
	 * Filter Product Grid via AJAX.
	 *
	 * Accepts filter parameters from filter widgets, returns filtered products HTML,
	 * pagination HTML, total count, and optionally filter counts for all filter widgets.
	 *
	 * @access public
	 */
	public function filter_product_grid() {

		check_ajax_referer( 'trx-wcext-product-grid-filter-nonce', 'nonce' );

		if ( ! isset( $_POST['pageID'] ) || ! isset( $_POST['elemID'] ) ) {
			wp_send_json_error( 'Missing required parameters.' );
		}

		$post_id     = sanitize_text_field( wp_unslash( $_POST['pageID'] ) );
		$widget_id   = sanitize_text_field( wp_unslash( $_POST['elemID'] ) );
		$filters     = isset( $_POST['filters'] ) && is_array( $_POST['filters'] )
						? wp_unslash( $_POST['filters'] )
						: array();
		$paged       = isset( $_POST['paged'] ) ? max( 1, intval( $_POST['paged'] ) ) : 1;
		$show_counts = isset( $_POST['show_counts'] ) ? (bool) $_POST['show_counts'] : true;

		$meta = \Elementor\Plugin::instance()->documents->get( $post_id )->get_elements_data();

		$widget_data = $this->find_element_recursive( $meta, $widget_id );

		$data = array(
			'message'      => __( 'Filtered', 'trx-wcext' ),
			'ID'           => '',
			'html'         => '',
			'pagination'   => '',
			'total'        => 0,
			'counts'       => array(),
			'display_mode' => 'products',
		);

		if ( null !== $widget_data ) {

			// Store filter data in POST so render_query and set_query_args can access it
			$_POST['trx_wcext_filters']  = $filters;
			$_POST['trx_wcext_per_page'] = isset( $_POST['per_page'] ) ? intval( $_POST['per_page'] ) : 0;
			$_POST['page_number']        = $paged;

			// Override nonce for pagination to pass verification in render_query
			$_POST['nonce'] = wp_create_nonce( 'trx-wcext-product-grid-widget-nonce' );

			// Restore widget instance
			$widget = \Elementor\Plugin::instance()->elements_manager->create_element_instance( $widget_data );

			// Render filtered products
			$skin_body  = $widget->render_ajax_post_body();
			$pagination = $widget->render_ajax_pagination();

			// Whether this response lists products, category tiles, or both — the client needs it
			// to tell an empty result apart from a deliberate categories-only listing.
			$display_mode = ProductGridElementorWidget::get_display_mode();

			$data['ID']           = $widget->get_id();
			$data['html']         = $skin_body;
			$data['pagination']   = $pagination;
			$data['display_mode'] = $display_mode;
			$data['total']        = ProductGridElementorWidget::$query && 'subcategories' !== $display_mode ? ProductGridElementorWidget::$query->found_posts : 0;
			$data['per_page']     = ProductGridElementorWidget::$query ? (int) ProductGridElementorWidget::$query->query_vars['posts_per_page'] : 0;
			$data['paged']        = ProductGridElementorWidget::$query ? max( 1, (int) ProductGridElementorWidget::$query->get( 'paged', 1 ) ) : 1;

			// Calculate filter counts if requested
			if ( $show_counts ) {
				$base_query_args = array(
					'post_type'   => 'product',
					'post_status' => 'publish',
					'tax_query'   => array(
						array(
							'taxonomy' => 'product_visibility',
							'field'    => 'name',
							'terms'    => 'exclude-from-catalog',
							'operator' => 'NOT IN',
						),
					),
				);
				$data['counts'] = ProductFilterHelper::get_filter_counts( $this->with_brand_context( $filters ), $base_query_args );
			}

			// Generate breadcrumb data for the selected category
			if ( ! empty( $filters['category'] ) ) {
				$cat_term = get_term_by( 'slug', sanitize_text_field( $filters['category'] ), 'product_cat' );
				if ( $cat_term && ! is_wp_error( $cat_term ) ) {
					$data['breadcrumb'] = array(
						'name' => $cat_term->name,
						'url'  => get_term_link( $cat_term ),
					);
					// Build ancestor chain for hierarchical breadcrumbs
					$ancestors = get_ancestors( $cat_term->term_id, 'product_cat', 'taxonomy' );
					if ( ! empty( $ancestors ) ) {
						$chain = array();
						foreach ( array_reverse( $ancestors ) as $ancestor_id ) {
							$ancestor = get_term( $ancestor_id, 'product_cat' );
							if ( $ancestor && ! is_wp_error( $ancestor ) ) {
								$chain[] = array(
									'name' => $ancestor->name,
									'url'  => get_term_link( $ancestor ),
								);
							}
						}
						$data['breadcrumb']['ancestors'] = $chain;
					}
				}
			}

			// Render updated category filter widgets for dynamic category navigation
			$category_widgets_html = $this->render_category_filter_widgets( $meta, $filters, ! empty( $data['counts'] ) ? $data['counts'] : null );
			if ( ! empty( $category_widgets_html ) ) {
				$data['category_widgets'] = $category_widgets_html;
			}
		}

		wp_send_json_success( $data );
	}


	/**
	 * Find all category filter widgets on the page and render their updated content.
	 *
	 * The re-rendered HTML is applied on the client *after* the counts broadcast, so the counts
	 * computed for the grid are handed over here as well — otherwise the fresh markup would carry
	 * the cached global counts and silently overwrite the contextual ones.
	 *
	 * @param array      $elements  Elementor page elements data.
	 * @param array      $filters   Current filter values.
	 * @param array|null $counts    Counts already computed for the grid, or null when they were
	 *                              not requested (the widget then falls back to global counts).
	 * @return array  Associative array of widget_id => HTML content.
	 */
	private function render_category_filter_widgets( $elements, $filters, $counts = null ) {
		$results = array();
		$category_slug = ! empty( $filters['category'] ) ? sanitize_text_field( $filters['category'] ) : '';

		$widget_data_list = $this->find_elements_by_widget_type( $elements, 'trx-wcext-product-filter-category' );

		foreach ( $widget_data_list as $widget_data ) {
			$widget = \Elementor\Plugin::instance()->elements_manager->create_element_instance( $widget_data );
			if ( $widget && method_exists( $widget, 'render_ajax_content' ) ) {
				$html = $widget->render_ajax_content( $category_slug, $counts );
				if ( '' !== $html ) {
					$results[ $widget_data['id'] ] = $html;
				}
			}
		}

		return $results;
	}


	/**
	 * Add the brand archive context to a filter set, for counting purposes only.
	 *
	 * An AJAX request is served outside the archive query, so the grid echoes the brand of the
	 * page it lives on back to the server (see the wrapper's data-brand and
	 * {@see ProductGridElementorWidget::get_ajax_brand_context()}). The counting pipeline has to
	 * see that brand as an ordinary filter — exactly as the initial render gets it from
	 * {@see ProductFilterHelper::get_request_filters()} — otherwise the counts would cover the
	 * whole catalog while the grid shows one brand.
	 *
	 * A brand picked explicitly in a filter widget still wins: get_ajax_brand_context() returns
	 * an empty string as soon as the request carries a `brands` filter of its own.
	 *
	 * The returned copy is never fed back into the widget state ($_POST['trx_wcext_filters']):
	 * the archive context is a locked context, not a removable filter chip.
	 *
	 * @param array $filters  Filters as they arrived with the request.
	 * @return array  Filters with the brand context applied.
	 */
	private function with_brand_context( $filters ) {
		$brand = ProductGridElementorWidget::get_ajax_brand_context();
		if ( '' !== $brand ) {
			$filters['brands'] = array( $brand );
		}
		return $filters;
	}




	/**
	 * Recursively find all Elementor elements of a specific widget type.
	 *
	 * @param array  $elements    Elementor elements data.
	 * @param string $widget_type Widget type name.
	 * @return array  Array of matching element data arrays.
	 */
	private function find_elements_by_widget_type( $elements, $widget_type ) {
		$found = array();
		foreach ( $elements as $element ) {
			if ( ! empty( $element['widgetType'] ) && $element['widgetType'] === $widget_type ) {
				$found[] = $element;
			}
			if ( ! empty( $element['elements'] ) ) {
				$found = array_merge( $found, $this->find_elements_by_widget_type( $element['elements'], $widget_type ) );
			}
		}
		return $found;
	}
}
