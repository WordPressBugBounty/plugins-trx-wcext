<?php
namespace TrxWcext\Core\Api\Elementor;

use TrxWcext\Plugin;

use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

// Define class for our shortcodes and widgets
if ( class_exists('\Elementor\Widget_Base') && ! class_exists('BaseWidget') ) {

	abstract class BaseWidget extends \Elementor\Widget_Base {

		// Use ElementorUtils trait for utility methods related to Elementor.
		use ElementorUtils;

		protected $theme_features = array();

		/**
		 * Array of Gettext modifications to apply to the text output on the "Cart", "Checkout" or "My Account" page, based on the widget settings.
		 */
		protected $gettext_modifications;


		/**
		 * Checks whether a specific theme feature is active.
		 *
		 * @param string $feature  The theme feature to check. Possible values: 'quantity_with_inc_dec_buttons',
		 *                         'checkbox_input_with_before_element', 'checkbox_label_with_before_element',
		 *                         'radio_input_with_before_element', 'radio_label_with_before_element'.
		 * 
		 * @return bool
		 */
		protected function is_theme_feature_active( $feature ) {
			if ( count( $this->theme_features ) == 0 ) {
				$this->theme_features = apply_filters( 'trx_wcext_filter/theme_features', array(
					'quantity_with_inc_dec_buttons'      => false,
					'checkbox_input_with_before_element' => true,
					'checkbox_label_with_before_element' => false,
					'radio_input_with_before_element'    => false,
					'radio_label_with_before_element'    => true,
				) );
			}
			return ! empty( $this->theme_features[ $feature ] );
		}

		/**
		 * Checks whether a specific WooCommerce feature is active.
		 *
		 * @param string $feature  The WooCommerce feature to check. Possible values: 'checkout_login_reminder', 'shipping', 'coupons', 'signup_and_login_from_checkout', 'ship_to_billing_address_only'.
		 * 
		 * @return bool
		 */
		protected function is_wc_feature_active( $feature ) {
			$active = false;
			if ( $feature == 'checkout_login_reminder' ) {
				$active = get_option( 'woocommerce_enable_checkout_login_reminder' ) === 'yes';
			} else if ( $feature == 'shipping' ) {
				if ( class_exists( 'WC_Shipping_Zones' ) ) {
					$all_zones = \WC_Shipping_Zones::get_zones();
					if ( count( $all_zones ) > 0 ) {
						$active = true;
					}
				}
			} else if ( $feature == 'coupons' ) {
				$active = function_exists( 'wc_coupons_enabled' ) && wc_coupons_enabled();
			} else if ( $feature == 'signup_and_login_from_checkout' ) {
				$active = get_option( 'woocommerce_enable_signup_and_login_from_checkout' ) === 'yes';
			} else if ( $feature == 'ship_to_billing_address_only' ) {
				$active = wc_ship_to_billing_address_only();
			}
			return $active;
		}

		/**
		 * Init Gettext Modifications. Should be overridden by a method in the Widget class.
		 */
		protected function init_gettext_modifications() {
			$this->gettext_modifications = [];
		}

		/**
		 * Filter runs when text is output to the page using the translation functions (`_e()`, `__()`, etc.)
		 * used to apply text changes from the widget settings.
		 * This allows us to make text changes without having to overide WooCommerce templates, which would
		 * lead to dev tax to keep all the templates up to date with each future WC release.
		 *
		 * @param string $translation  The translated text to be output on the page, after applying the translation functions.
		 * @param string $text         The original text before translation functions are applied.
		 * @param string $domain       The text domain of the original text. We only want to apply modifications to texts from the "woocommerce" and "trx-wcext" domains, to avoid affecting other unrelated texts on the page.
		 * 
		 * @return string              The overridden translation to be output on the page, if a modification exists for the original text. Otherwise, returns the original translation unmodified.
		 */
		public function filter_gettext( $translation, $text, $domain ) {
			if ( 'woocommerce' !== $domain && 'trx-wcext' !== $domain ) {
				return $translation;
			}

			if ( ! isset( $this->gettext_modifications ) ) {
				$this->init_gettext_modifications();
			}

			return array_key_exists( $text, $this->gettext_modifications ) ? $this->gettext_modifications[ $text ] : $translation;
		}


		/**
		 * Get option.
		 *
		 * Return option value by name ( a shorthand for Plugin->options->get_option() ).
		 *
		 * @since 1.0
		 * @access protected
		 */
		protected function get_option( $name, $defa = '', $strict_mode = true ) {
			return Plugin::instance()->options->get_option( $name, $defa, $strict_mode );
		}


		/**
		 * Check if option name exists
		 *
		 * Return true if an option with specified name exists.
		 * ( a shorthand for Plugin->options->check_option() ).
		 *
		 * @since 1.0
		 * @access protected
		 */
		protected function check_option( $name ) {
			return Plugin::instance()->options->check_option( $name );
		}

		/**
		 * Detect if we are in the edit mode of Elementor.
		 */
		protected function is_edit_mode() {
			return Plugin::instance()->elementor->is_edit_mode();
		}


		/**
		 * Register the shared "Always Opened in Editor" control.
		 *
		 * @param array $args  Control args merged over the defaults (e.g. 'condition'
		 *                     to show the field only for a certain behaviour, or a
		 *                     widget-specific 'description').
		 */
		protected function register_editor_always_open_control( $args = array() ) {
			$this->add_control(
				'editor_always_open',
				array_merge(
					array(
						'label'        => __( 'Preview mode', 'trx-wcext' ),
						'description'  => '',
						'type'         => Controls_Manager::SWITCHER,
						'default'      => '',
						'return_value' => 'yes',
						'render_type'  => 'template',
					),
					$args
				)
			);
			$this->add_control(
				'editor_always_open_info',
				array(
					'type'            => Controls_Manager::RAW_HTML,
					'raw'             => __( 'Keep the panel visible while editing. Does not affect the live page.', 'trx-wcext' ),
					'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
					'separator'    => 'after',
				)
			);
		}
	}
}
