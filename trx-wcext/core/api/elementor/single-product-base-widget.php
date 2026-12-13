<?php
namespace TrxWcext\Core\Api\Elementor;

use TrxWcext\Plugin;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

if ( class_exists( '\Elementor\Widget_Base' ) && ! class_exists( 'SingleProductBaseWidget' ) ) {

	/**
	 * Base widget class for all Single Product widgets.
	 * Provides shared product context logic, preview product control, and render template method.
	 */
	abstract class SingleProductBaseWidget extends BaseWidget {

		/**
		 * Get the widget categories.
		 *
		 * @return array Widget categories.
		 */
		public function get_categories() {
			return array( 'trx-wcext-widgets' );
		}

		/**
		 * Get the current product for rendering.
		 * In editor mode, retrieves the product selected via the "Preview Product" control.
		 * On the frontend (single product page), uses the global $product.
		 * Falls back to the most recently published product.
		 *
		 * @return \WC_Product|false
		 */
		protected function get_current_product() {
			global $product;

			// On a real single product page, use the global
			if ( is_product() && $product instanceof \WC_Product ) {
				return $product;
			}

			// On a single product page but global $product is not set yet
			// (e.g. widget is in the header before the main loop)
			if ( is_product() ) {
				$queried_object_id = get_queried_object_id();
				if ( $queried_object_id ) {
					$queried_product = wc_get_product( $queried_object_id );
					if ( $queried_product ) {
						return $queried_product;
					}
				}
			}

			// In editor: use the selected preview product
			$preview_id = $this->get_settings_for_display( 'preview_product_id' );
			if ( ! empty( $preview_id ) ) {
				$preview_product = wc_get_product( intval( $preview_id ) );
				if ( $preview_product ) {
					return $preview_product;
				}
			}

			// Fallback: latest published product
			$latest = wc_get_products( array(
				'status'  => 'publish',
				'limit'   => 1,
				'orderby' => 'date',
				'order'   => 'DESC',
			) );

			return ! empty( $latest ) ? $latest[0] : false;
		}

		/**
		 * Set up the global product context for WooCommerce template functions.
		 * Must be called before rendering and paired with restore_product_context().
		 *
		 * @param \WC_Product $product  The product to set as global context.
		 *
		 * @return array Backup of previous global state.
		 */
		protected function setup_product_context( $product ) {
			global $post;

			$backup = array(
				'post'    => $post,
				'product' => isset( $GLOBALS['product'] ) ? $GLOBALS['product'] : null,
			);

			$post = get_post( $product->get_id() );
			setup_postdata( $post );
			$GLOBALS['product'] = $product;

			return $backup;
		}

		/**
		 * Restore the global product context after rendering.
		 *
		 * @param array $backup  The backup returned by setup_product_context().
		 */
		protected function restore_product_context( $backup ) {
			global $post;

			$GLOBALS['product'] = $backup['product'];
			$post = $backup['post'];

			if ( $post ) {
				setup_postdata( $post );
			} else {
				wp_reset_postdata();
			}
		}

		/**
		 * Register the shared "Preview Product" control in the Content Tab.
		 * Should be called from register_controls() in each widget.
		 */
		protected function register_preview_product_control() {
			$this->add_control(
				'preview_product_id',
				array(
					'label'       => esc_html__( 'Preview Product', 'trx-wcext' ),
					'description' => esc_html__( 'Enter a product ID to preview in the editor. On the frontend, the actual product will be used.', 'trx-wcext' ),
					'type'        => Controls_Manager::NUMBER,
					'default'     => '',
					'separator'   => 'after',
				)
			);
		}

		/**
		 * Render the "no product found" fallback message for the editor.
		 */
		protected function render_no_product_notice() {
			if ( $this->is_edit_mode() || $this->is_preview_mode() ) {
				echo '<div class="trx-wcext-sp-no-product">'
					. esc_html__( 'No product found. Please select a preview product or use this widget on a single product page.', 'trx-wcext' )
					. '</div>';
			}
		}

		/**
		 * Standard render flow used by all single product widgets.
		 * Subclasses override render_widget_content() to provide widget-specific output.
		 */
		public function render() {
			$product = $this->get_current_product();

			if ( ! $product ) {
				$this->render_no_product_notice();
				return;
			}

			$backup = $this->setup_product_context( $product );

			$this->render_widget_content( $product );

			$this->restore_product_context( $backup );
		}

		/**
		 * Render the widget-specific content.
		 * Each widget subclass must implement this method.
		 *
		 * @param \WC_Product $product  The current product.
		 */
		abstract protected function render_widget_content( $product );
	}
}
