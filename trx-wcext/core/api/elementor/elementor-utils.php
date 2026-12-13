<?php
namespace TrxWcext\Core\Api\Elementor;

use TrxWcext\Plugin;

use Elementor\Icons_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

// Define class for our shortcodes and widgets
if ( ! trait_exists( 'ElementorUtils' ) ) {

	trait ElementorUtils {

		/**
		 * Checks whether a specific Elementor experiment is active.
		 * 
		 * @param string $experiment  The Elementor experiment to check. Possible values: 'e_optimized_markup', 'e_woocommerce_cart_and_checkout_widgets', etc.
		 * 
		 * @return bool  true if the experiment is active, false otherwise.
		 */
		protected function is_elementor_experiment_active( $experiment ) {
			return Plugin::instance()->elementor->is_experiment_active( $experiment );
		}

		/**
		 * Checks if Elementor is currently in edit mode (i.e. the user is editing the page with Elementor). 
		 * 
		 * @return bool  true if Elementor is in edit mode, false otherwise.
		 */
		protected function is_edit_mode() {
			return Plugin::instance()->elementor->is_edit_mode();
		}

		/**
		 * Checks if Elementor is currently in preview mode (i.e. the user is editing the page with Elementor). 
		 * 
		 * @return bool  true if Elementor is in preview mode, false otherwise.
		 */
		protected function is_preview_mode() {
			return Plugin::instance()->elementor->is_preview_mode();
		}

		/**
		 * Checks whether the widget should render an inner wrapper around the widget content.
		 * This is needed to determine whether to apply the widget styles to the inner wrapper or the main widget wrapper.
		 * The inner wrapper is needed when the "Optimized Markup" experiment is active, to avoid conflicts with the new markup structure used in this experiment.
		 * 
		 * @return bool  True if the widget should render an inner wrapper, false otherwise.
		 */
		public function has_widget_inner_wrapper():bool {
			return ! $this->is_elementor_experiment_active( 'e_optimized_markup' );
		}

		/**
		 * Find Element Recursive.
		 *
		 * @access public
		 *
		 * @param array $elements  elements.
		 * @param int   $elem_id     element id.
		 *
		 * @return object|boolean
		 */
		public function find_element_recursive( $elements, $elem_id ) {

			foreach ( $elements as $element ) {
				if ( $elem_id === $element['id'] ) {
					return $element;
				}

				if ( ! empty( $element['elements'] ) ) {
					$element = $this->find_element_recursive( $element['elements'], $elem_id );

					if ( $element ) {
						return $element;
					}
				}
			}

			return false;
		}

		/**
		 * Rehydrate a widget instance that fired an AJAX request.
		 *
		 * Looks the element up in the given document; falls back to scanning Elementor library
		 * documents (header/footer/section templates) so a widget placed in a global header still
		 * resolves. The returned instance answers get_settings_for_display(), so REPEATER controls
		 * come with their defaults.
		 *
		 * @param int|string $post_id    Container document ID (page or template).
		 * @param string     $widget_id  Elementor element ID.
		 *
		 * @return \Elementor\Element_Base|null
		 *
		 * @since 1.0
		 * @access public
		 */
		public function get_widget_instance( $post_id, $widget_id ) {

			if ( empty( $widget_id ) || ! class_exists( '\\Elementor\\Plugin' ) ) {
				return null;
			}

			$widget_data = false;

			$document = $post_id ? \Elementor\Plugin::instance()->documents->get( $post_id ) : null;
			if ( $document ) {
				$widget_data = $this->find_element_recursive( $document->get_elements_data(), $widget_id );
			}

			// Fallback: search Elementor library templates (header/footer/section) for the element.
			if ( empty( $widget_data ) ) {
				$template_ids = get_posts( array(
					'post_type'      => 'elementor_library',
					'post_status'    => 'publish',
					'posts_per_page' => 50,
					'fields'         => 'ids',
					'no_found_rows'  => true,
				) );
				foreach ( $template_ids as $tid ) {
					$doc = \Elementor\Plugin::instance()->documents->get( $tid );
					if ( ! $doc ) {
						continue;
					}
					$widget_data = $this->find_element_recursive( $doc->get_elements_data(), $widget_id );
					if ( ! empty( $widget_data ) ) {
						break;
					}
				}
			}

			if ( empty( $widget_data ) ) {
				return null;
			}

			return \Elementor\Plugin::instance()->elements_manager->create_element_instance( $widget_data );
		}

		/**
		 * Render icon
		 *
		 * @param string|array $icon  Icon class or array with 'value' and 'library' keys.
		 * @param string $wrapper_class  Optional. Additional class for the wrapper element.
		 * @param string $default  Optional. Default icon class to use if $icon is empty.
		 * 
		 * @return string  HTML markup for the icon.
		 */
		public function render_icon( $icon, $wrapper_class = '', $default = '' ) {
			if ( empty( $icon ) || ( is_array( $icon ) && empty( $icon['value'] ) ) ) {
				if ( ! empty( $default ) ) {
					$icon = $default;
				} else {
					return '';
				}
			}
			if ( ! is_array( $icon ) ) {
				$icon = array(
					'value' => $icon,
					'library' => strpos( $icon, 'trx_wcext_icon-' ) === 0 || strpos( $icon, 'icon-' ) === 0
									? 'theme'
									: ( strpos( $icon, 'far fa-' ) === 0
										? 'fa-regular'
										: ( strpos( $icon, 'fab fa-' ) === 0
											? 'fa-brands'
											: 'fa-solid'
											)
									)
				);
			}
			return ( ! empty( $wrapper_class ) ? '<span class="' . esc_attr( $wrapper_class ) . '">' : '' )
						. ( $icon['library'] == 'theme'
							? sprintf( '<i class="%1$s"></i>', $icon['value'] )
							: Icons_Manager::try_get_icon_html( $icon, array( 'aria-hidden' => 'true' ) )
							)
					. ( ! empty( $wrapper_class ) ? '</span>' : '' );
		}
	}
}
