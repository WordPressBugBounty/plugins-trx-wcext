<?php
namespace TrxWcext\Core\Modules\Widgets\Checkout;

use TrxWcext\Plugin;
use TrxWcext\Core\Api\Elementor\BaseWidget as BaseElementorWidget;

use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Text_Stroke;
use Elementor\Group_Control_Text_Shadow;
use Elementor\Core\Kits\Documents\Tabs\Global_Typography;
// use Elementor\Core\Kits\Documents\Tabs\Global_Colors;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

class CheckoutElementorWidget extends BaseElementorWidget {

	/**
	 * Holds the reformatted form fields for the checkout form, which are used to apply the widget settings to the checkout form fields.
	 */
	private $reformatted_form_fields;


	/**
	 * Retrieve widget name.
	 *
	 * @since 1.0
	 * @access public
	 *
	 * @return string Widget name.
	 */
	public function get_name() {
		return 'trx-wcext-checkout';
	}

	/**
	 * Retrieve widget title.
	 *
	 * @since 1.0
	 * @access public
	 *
	 * @return string Widget title.
	 */
	public function get_title() {
		return __( 'Checkout', 'trx-wcext' );
	}

	/**
	 * Get widget keywords.
	 *
	 * Retrieve the list of keywords the widget belongs to.
	 *
	 * @since 1.0
	 * @access public
	 *
	 * @return array Widget keywords.
	 */
	public function get_keywords() {
		return [ 'cart', 'checkout', 'woocommerce', 'product', 'e-commerce', 'shop' ];
	}

	/**
	 * Retrieve widget icon.
	 *
	 * @since 1.0
	 * @access public
	 *
	 * @return string Widget icon.
	 */
	public function get_icon() {
		return 'eicon-checkout trx-wcext-elementor-widget-icon';
	}

	/**
	 * Retrieve the list of categories the widget belongs to.
	 *
	 * Used to determine where to display the widget in the editor.
	 *
	 * @since 1.0
	 * @access public
	 *
	 * @return array Widget categories.
	 */
	public function get_categories() {
		return array( 'trx-wcext-widgets' );
	}

	/**
	 * Get script dependencies.
	 * 
	 * @return array  List of script dependencies
	 */
	public function get_script_depends() {
		return array( 'wc-checkout', 'wc-password-strength-meter', 'selectWoo' );
	}

	/**
	 * Get style dependencies.
	 * 
	 * @return array  List of style dependencies
	 */
	public function get_style_depends() {
		return array( 'select2' );	//'widget-woocommerce-checkout-page'
	}

	/**
	 * Prepare Field Defaults for the Repeater control.
	 * 
	 * Takes the array and converts it into the format expected by the repeater controls.
	 * 
	 * @param array $fields  The array of fields to be reformatted for the repeater control.
	 * 
	 * @return array  The array of fields reformatted for the repeater control.
	 */
	private function prepare_field_defaults( $fields ) {
		$defaults = [];
		foreach ( $fields as $key => $value ) {
			$defaults[] = [
				'field_key' => $key,
				'field_label' => $value['label'],
				'label' => $value['label'],
				'placeholder' => $value['label'],
				'repeater_state' => isset( $value['repeater_state'] ) ? $value['repeater_state'] : '',
				'allow_hide_field' => isset( $value['allow_hide_field'] ) ? $value['allow_hide_field'] : '',
			];
		}

		return $defaults;
	}

	/**
	 * WooCommerce filter is used to apply widget settings to the Checkout forms address fields
	 * from the Billing and Shipping Details widget sections, e.g. label, placeholder, default.
	 *
	 * @param array $args    Field arguments.
	 * @param string $key    Field name, e.g. billing_first_name, shipping_address_1, etc.
	 * @param string $value  Field value.
	 * 
	 * @return array
	 */
	public function modify_form_field( $args, $key, $value ) {
		$reformatted_form_fields = $this->get_reformatted_form_fields();

		// Check if we need to modify the args of this form field.
		if ( isset( $reformatted_form_fields[ $key ] ) ) {
			$apply_fields = [
				'label',
				'placeholder',
				// 'default',
			];

			foreach ( $apply_fields as $field ) {
				if ( ! empty( $reformatted_form_fields[ $key ][ $field ] ) ) {
					$args[ $field ] = $reformatted_form_fields[ $key ][ $field ];
				}
			}
		}

		return $args;
	}

	/**
	 * Get Reformatted Form Fields.
	 *
	 * Combines the 3 relevant repeater settings arrays into a one level deep associative array
	 * with the keys that match those that WooCommerce uses for its form fields.
	 *
	 * The result is cached so the conversion only ever happens once.
	 *
	 * @return array  Fields reformatted to be used in the `modify_form_field()` method when applying the widget settings to the checkout form fields.
	 */
	private function get_reformatted_form_fields() {
		if ( ! isset( $this->reformatted_form_fields ) ) {
			$settings = $this->get_settings_for_display();

			// Reformat form repeater field into one usable array.
			$repeater_fields = [
				'billing_details_form_fields',
				'shipping_details_form_fields',
				'additional_information_form_fields',
			];

			$this->reformatted_form_fields = [];

			// Apply other modifications to inputs.
			foreach ( $repeater_fields as $repeater_field ) {
				if ( isset( $settings[ $repeater_field ] ) ) {
					foreach ( $settings[ $repeater_field ] as $item ) {
						if ( ! isset( $item['field_key'] ) ) {
							continue;
						}
						$this->reformatted_form_fields[ $item['field_key'] ] = $item;
					}
				}
			}
		}

		return $this->reformatted_form_fields;
	}

	/**
	 * Sets the `$gettext_modifications` property used with the `filter_gettext()` in the extended BaseElementorWidget
	 * to change the default text in the checkout form to the one set in the widget settings.
	 */
	protected function init_gettext_modifications() {
		$settings = $this->get_settings_for_display();

		$this->gettext_modifications = [
			'Returning customer?'           => isset( $settings['returning_customer_section_title'] ) ? $settings['returning_customer_section_title'] : '',
			'Click here to login'           => isset( $settings['returning_customer_link_text'] ) ? $settings['returning_customer_link_text'] : '',
			'Create an account?'            => isset( $settings['create_account_text'] ) ? $settings['create_account_text'] : '',
			'Billing details'				=> isset( $settings['billing_details_section_title'] ) ? $settings['billing_details_section_title'] : '',
			'Billing &amp; Shipping'		=> isset( $settings['billing_details_section_title'] ) ? $settings['billing_details_section_title'] : '',
			'Ship to a different address?'	=> isset( $settings['shipping_details_section_title'] ) ? $settings['shipping_details_section_title'] : '',
			'Additional information'        => isset( $settings['additional_information_section_title'] ) ? $settings['additional_information_section_title'] : '',
			'Your order'                    => isset( $settings['order_summary_section_title'] ) ? $settings['order_summary_section_title'] : '',
			'Have a coupon?'                => isset( $settings['coupon_section_title_text'] ) ? $settings['coupon_section_title_text'] : '',
			'Click here to enter your coupon code' => isset( $settings['coupon_section_title_link_text'] ) ? $settings['coupon_section_title_link_text'] : '',
		];
	}

	/**
	 * WooCommerce Terms and Conditions Checkbox Text.
	 *
	 * WooCommerce filter is used to apply widget settings to Checkout Terms & Conditions text and link text.
	 *
	 * @param string $text
	 * 
	 * @return string
	 */
	public function woocommerce_terms_and_conditions_checkbox_text( $text ) {
		$settings = $this->get_settings_for_display();

		if ( ! isset( $settings['terms_conditions_message_text'] ) || ! isset( $settings['terms_conditions_link_text'] ) ) {
			return $text;
		}

		$message = $settings['terms_conditions_message_text'];
		$link = $settings['terms_conditions_link_text'];

		$terms_page_id = wc_terms_and_conditions_page_id();
		if ( $terms_page_id ) {
			$message .= ' <a href="' . esc_url( get_permalink( $terms_page_id ) ) . '" class="woocommerce-terms-and-conditions-link" target="_blank">' . $link . '</a>';
		}

		return $message;
	}

	/**
	 * Register widget controls
	 *
	 * Adds different input fields to allow the user to change and customize the widget settings.
	 *
	 * @since 1.0
	 * @access protected
	 */
	protected function register_controls() {
		// Content Tab
		$this->register_content_general_controls();
		if ( $this->is_wc_feature_active( 'checkout_login_reminder' ) ) {
			$this->register_content_returning_customer_controls();
		}
		if ( $this->is_wc_feature_active( 'signup_and_login_from_checkout' ) ) {
			$this->register_content_signup_and_login_controls();
		}
		$this->register_content_billing_details_controls();
		if ( $this->is_wc_feature_active( 'shipping' ) && ! $this->is_wc_feature_active( 'ship_to_billing_address_only' ) ) {
			$this->register_content_shipping_details_controls();
		}
		$this->register_content_additional_info_controls();
		$this->register_content_order_summary_controls();
		if ( $this->is_wc_feature_active( 'coupons' ) ) {
			$this->register_content_coupon_form_controls();
		}
		$this->register_content_payment_controls();

		// Style Tab
		$this->register_style_common_texts_controls();
		$this->register_style_common_sections_controls();
		$this->register_style_common_buttons_controls();
		$this->register_style_common_fields_controls();
		$this->register_style_common_check_and_radio_controls();
		$this->register_style_order_summary_controls();
		$this->register_style_payment_method_controls();
	}

	/*-----------------------------------------------------------------------------------*/
	/*	TAB CONTENT
	/*-----------------------------------------------------------------------------------*/

	/**
	 * Register a general controls in the Content tab
	 */
	protected function register_content_general_controls() {

		$this->start_controls_section(
			'general_section',
			[
				'label' => __( 'General', 'trx-wcext' ),
			]
		);

		$this->add_control(
			'checkout_layout',
			[
				'label' => esc_html__( 'Layout', 'trx-wcext' ),
				'type' => Controls_Manager::SELECT,
				'options' => [
					'1' => esc_html__( 'One column', 'trx-wcext' ),
					'2' => esc_html__( 'Two columns', 'trx-wcext' ),
				],
				'default' => '1',
				'prefix_class' => 'trx-wcext-checkout-columns-',
			]
		);

		$this->add_responsive_control(
			'checkout_layout_gap',
			array(
				'label'      => __( 'Gap', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'default'    => array(
					'size' => '',
					'unit' => 'px',
				),
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-checkout-wrapper' => 'gap: {{SIZE}}{{UNIT}}',
				),
				'condition' => [
					'checkout_layout' => '2'
				],
			)
		);

		$this->add_responsive_control(
			'right_col_width',
			array(
				'label'      => __( 'Right Column Width', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'default'    => array(
					'size' => '',
					'unit' => '%',
				),
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'range' => array(
					'%' => array( 'min' => 20, 'max' => 60 )
				),
				'selectors'  => array(
					'{{WRAPPER}}.trx-wcext-checkout-columns-2 .trx-wcext-checkout-column-1' => 'flex-basis: calc( 100% - {{SIZE}}{{UNIT}} );',
					'{{WRAPPER}}.trx-wcext-checkout-columns-2 .trx-wcext-checkout-column-2' => 'flex-basis: {{SIZE}}{{UNIT}};',
				),
				'condition' => array(
					'checkout_layout' => '2'
				),
			)
		);

		$this->add_control(
			'right_col_sticky',
			[
				'label' => esc_html__( 'Right Column Sticky', 'trx-wcext' ),
				'description' => esc_html__( 'Make the right column sticky while scrolling', 'trx-wcext' ),
				'type' => Controls_Manager::SWITCHER,
				'frontend_available' => true,
				// 'render_type' => 'none',
				'prefix_class' => 'trx-wcext-checkout-col2-sticky-',
				'condition' => [
					'checkout_layout' => '2'
				],
			]
		);

		$this->add_control(
			'right_col_sticky_offset',
			[
				'label' => esc_html__( 'Top Offset (px)', 'trx-wcext' ),
				'type' => Controls_Manager::NUMBER,
				// 'frontend_available' => true,
				'condition' => [
					'checkout_layout' => '2',
					'right_col_sticky' => 'yes'
				],
				'selectors' => [
					'{{WRAPPER}}.trx-wcext-checkout-columns-2.trx-wcext-checkout-col2-sticky-yes .trx-wcext-checkout-column-2 .trx-wcext-checkout-column-inner' => 'top: {{VALUE}}px;',
				]
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Register a Returning Customer controls in the Content tab
	 */
	protected function register_content_returning_customer_controls() {

		$this->start_controls_section(
			'returning_customer_heading',
			[
				'label' => esc_html__( 'Returning Customer', 'trx-wcext' ),
			]
		);

		$this->add_control(
			'returning_customer_section_title',
			[
				'label' => esc_html__( 'Section Title', 'trx-wcext' ),
				'type' => Controls_Manager::TEXT,
				'default' => esc_html__( 'Returning customer?', 'trx-wcext' ),
			]
		);

		$this->add_control(
			'returning_customer_link_text',
			[
				'label' => esc_html__( 'Link Text', 'trx-wcext' ),
				'type' => Controls_Manager::TEXT,
				'default' => esc_html__( 'Click here to login', 'trx-wcext' ),
			]
		);

		$this->add_responsive_control(
			'returning_customer_title_alignment',
			[
				'label' => esc_html__( 'Alignment', 'trx-wcext' ),
				'type' => Controls_Manager::CHOOSE,
				'options' => [
					'left' => [
						'title' => esc_html__( 'Left', 'trx-wcext' ),
						'icon' => 'eicon-text-align-left',
					],
					'center' => [
						'title' => esc_html__( 'Center', 'trx-wcext' ),
						'icon' => 'eicon-text-align-center',
					],
					'right' => [
						'title' => esc_html__( 'Right', 'trx-wcext' ),
						'icon' => 'eicon-text-align-right',
					],
				],
				'selectors' => [
					'{{WRAPPER}} .woocommerce-form-login-toggle' => 'text-align: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'returning_customer_button_alignment',
			[
				'label' => esc_html__( 'Button Alignment', 'trx-wcext' ),
				'type' => Controls_Manager::CHOOSE,
				'options' => [
					'start' => [
						'title' => esc_html__( 'Start', 'trx-wcext' ),
						'icon' => 'eicon-text-align-left',
					],
					'center' => [
						'title' => esc_html__( 'Center', 'trx-wcext' ),
						'icon' => 'eicon-text-align-center',
					],
					'end' => [
						'title' => esc_html__( 'End', 'trx-wcext' ),
						'icon' => 'eicon-text-align-right',
					],
					'justify' => [
						'title' => esc_html__( 'Justify', 'trx-wcext' ),
						'icon' => 'eicon-text-align-justify',
					],
				],
				'selectors' => [
					'{{WRAPPER}}' => '{{VALUE}}',
				],
				'selectors_dictionary' => [
					'start' => '--trx-wcext-checkout-login-button-align: flex-start;',
					'center' => '--trx-wcext-checkout-login-button-align: center;',
					'end' => '--trx-wcext-checkout-login-button-align: flex-end;',
					'justify' => '--trx-wcext-checkout-login-button-align: stretch; --trx-wcext-checkout-login-button-width: 100%;',
				],
			]
		);

		$this->add_control(
			'returning_customer_button_alignment_note',
			[
				'raw' => esc_html__( 'Note: This control will only affect screen size Mobile', 'trx-wcext' ),
				'type' => Controls_Manager::RAW_HTML,
				'content_classes' => 'elementor-descriptor',
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Register a Signup and Login controls in the Content tab
	 */
	protected function register_content_signup_and_login_controls() {
		$this->start_controls_section(
			'create_account_section',
			[
				'label' => esc_html__( 'Create an Account', 'trx-wcext' ),
			]
		);

		$this->add_control(
			'create_account_text',
			[
				'label' => esc_html__( 'Section Title', 'trx-wcext' ),
				'type' => Controls_Manager::TEXT,
				'default' => esc_html__( 'Create an account?', 'trx-wcext' ),
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Register a Billing details controls in the Content tab
	 */
	protected function register_content_billing_details_controls() {
		
		$ship_to_billing = $this->is_wc_feature_active( 'ship_to_billing_address_only' );

		$this->start_controls_section(
			'billing_details_section',
			[
				'label' => $ship_to_billing ? esc_html__( 'Billing and Shipping Details', 'trx-wcext' ) : esc_html__( 'Billing Details', 'trx-wcext' ),
			]
		);

		$this->add_control(
			'billing_details_section_title',
			[
				'label' => esc_html__( 'Section Title', 'trx-wcext' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => $ship_to_billing ? esc_html__( 'Billing and Shipping Details', 'trx-wcext' ) : esc_html__( 'Billing Details', 'trx-wcext' ),
				'default' => $ship_to_billing ? esc_html__( 'Billing and Shipping Details', 'trx-wcext' ) : esc_html__( 'Billing Details', 'trx-wcext' )
			]
		);

		$this->add_responsive_control(
			'billing_details_alignment',
			[
				'label' => esc_html__( 'Alignment', 'trx-wcext' ),
				'type' => Controls_Manager::CHOOSE,
				'options' => [
					'start' => [
						'title' => esc_html__( 'Start', 'trx-wcext' ),
						'icon' => 'eicon-text-align-left',
					],
					'center' => [
						'title' => esc_html__( 'Center', 'trx-wcext' ),
						'icon' => 'eicon-text-align-center',
					],
					'end' => [
						'title' => esc_html__( 'End', 'trx-wcext' ),
						'icon' => 'eicon-text-align-right',
					],
				],
				'selectors' => [
					'{{WRAPPER}} .woocommerce-billing-fields h3' => 'text-align: {{VALUE}};',
				],
			]
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'repeater_state',
			[
				'label' => esc_html__( 'Repeater State - hidden', 'trx-wcext' ),
				'type' => Controls_Manager::HIDDEN,
				'default' => '',
			]
		);

		$repeater->add_control(
			'locale_notice',
			[
				'raw' => __( 'Note: This content cannot be changed due to local regulations.', 'trx-wcext' ),
				'type' => Controls_Manager::RAW_HTML,
				'content_classes' => 'elementor-descriptor',
				'condition' => [
					'repeater_state' => 'locale',
				],
			]
		);

		// $repeater->add_control(
		// 	'from_billing_notice',
		// 	[
		// 		'raw' => __( 'Note: This label and placeholder are taken from the Billing section. You can change it there.', 'trx-wcext' ),
		// 		'type' => Controls_Manager::RAW_HTML,
		// 		'content_classes' => 'elementor-descriptor',
		// 		'condition' => [
		// 			'repeater_state' => 'from_billing',
		// 		],
		// 	]
		// );

		$repeater->add_control(
			'label',
			[
				'label' => esc_html__( 'Label', 'trx-wcext' ),
				'type' => Controls_Manager::TEXT,
				'condition' => [
					'repeater_state' => '',
				],
			]
		);

		$repeater->add_control(
			'placeholder',
			[
				'label' => esc_html__( 'Placeholder', 'trx-wcext' ),
				'type' => Controls_Manager::TEXT,
				'condition' => [
					'repeater_state' => '',
				],
			]
		);

		$repeater->add_control(
			'allow_hide_field',
			[
				'label' => esc_html__( 'Hide allowed - hidden', 'trx-wcext' ),
				'type' => Controls_Manager::HIDDEN,
				'default' => '',
			]
		);

		$repeater->add_control(
			'hide_field',
			[
				'label' => esc_html__( 'Hide', 'trx-wcext' ),
				'type' => Controls_Manager::SWITCHER,
				'labels' => [
					'on' => esc_html__( 'Yes', 'trx-wcext' ),
					'off' => esc_html__( 'No', 'trx-wcext' ),
				],
				'condition' => [
					'allow_hide_field' => 'yes',
				],
			]
		);

		$this->add_control(
			'billing_details_form_fields',
			[
				'label' => esc_html__( 'Form Items', 'trx-wcext' ),
				'type' => Controls_Manager::REPEATER,
				'fields' => $repeater->get_controls(),
				'item_actions' => [
					'add' => false,
					'duplicate' => false,
					'remove' => false,
					'sort' => false,
				],
				'frontend_available' => true,
				'default' => $this->get_billing_field_defaults(),
				'title_field' => '{{{ label }}}',
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Get Billing Field Defaults
	 *
	 * @return array  The default fields for the billing details repeater control.
	 */
	private function get_billing_field_defaults() {
		return $this->prepare_field_defaults( array(
			'billing_first_name' => [
				'label' => esc_html__( 'First Name', 'trx-wcext' ),
			],
			'billing_last_name' => [
				'label' => esc_html__( 'Last Name', 'trx-wcext' ),
			],
			'billing_company' => [
				'label' => esc_html__( 'Company Name', 'trx-wcext' ),
				'allow_hide_field' => 'yes',
			],
			'billing_country' => [
				'label' => esc_html__( 'Country / Region', 'trx-wcext' ),
				'repeater_state' => 'locale',
				'allow_hide_field' => 'yes',
			],
			'billing_address_1' => [
				'label' => esc_html__( 'Street Address', 'trx-wcext' ),
				'repeater_state' => 'locale',
				'allow_hide_field' => 'yes',
			],
			'billing_city' => [
				'label' => esc_html__( 'Town / City', 'trx-wcext' ),
				'repeater_state' => 'locale',
				'allow_hide_field' => 'yes',
			],
			'billing_state' => [
				'label' => esc_html__( 'State', 'trx-wcext' ),
				'repeater_state' => 'locale',
				'allow_hide_field' => 'yes',
			],
			'billing_postcode' => [
				'label' => esc_html__( 'ZIP Code', 'trx-wcext' ),
				'repeater_state' => 'locale',
				'allow_hide_field' => 'yes',
			],
			'billing_phone' => [
				'label' => esc_html__( 'Phone', 'trx-wcext' ),
				'allow_hide_field' => 'yes',
			],
			'billing_email' => [
				'label' => esc_html__( 'Email Address', 'trx-wcext' ),
				'allow_hide_field' => 'yes',
			],
		) );
	}

	/**
	 * Register a Shipping controls in the Content tab
	 */
	protected function register_content_shipping_details_controls() {
		$this->start_controls_section(
			'shipping_details_section',
			[
				'label' => esc_html__( 'Shipping Details', 'trx-wcext' ),
			]
		);

		$this->add_control(
			'shipping_details_section_title',
			[
				'label' => esc_html__( 'Section Title', 'trx-wcext' ),
				'type' => Controls_Manager::TEXT,
				'default' => esc_html__( 'Ship to a different address?', 'trx-wcext' ),
			]
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'repeater_state',
			[
				'label' => esc_html__( 'Repeater State - hidden', 'trx-wcext' ),
				'type' => Controls_Manager::HIDDEN,
			]
		);

		// $repeater->add_control(
		// 	'label_placeholder_notification',
		// 	[
		// 		'raw' => __( 'Note: This label and placeholder are taken from the Billing section. You can change it there.', 'trx-wcext' ),
		// 		'type' => Controls_Manager::RAW_HTML,
		// 		'content_classes' => 'elementor-descriptor',
		// 		'condition' => [
		// 			'repeater_state' => 'from_billing',
		// 		],
		// 	]
		// );

		$repeater->add_control(
			'locale_notice',
			[
				'raw' => __( 'Note: This content cannot be changed due to local regulations.', 'trx-wcext' ),
				'type' => Controls_Manager::RAW_HTML,
				'content_classes' => 'elementor-descriptor',
				'condition' => [
					'repeater_state' => 'locale',
				],
			]
		);

		// $repeater->add_control(
		// 	'from_billing_notice',
		// 	[
		// 		'raw' => __( 'Note: This label and placeholder are taken from the Billing section. You can change it there.', 'trx-wcext' ),
		// 		'type' => Controls_Manager::RAW_HTML,
		// 		'content_classes' => 'elementor-descriptor',
		// 		'condition' => [
		// 			'repeater_state' => 'from_billing',
		// 		],
		// 	]
		// );

		$repeater->add_control(
			'label',
			[
				'label' => esc_html__( 'Label', 'trx-wcext' ),
				'type' => Controls_Manager::TEXT,
				'condition' => [
					'repeater_state' => '',
				],
			]
		);

		$repeater->add_control(
			'placeholder',
			[
				'label' => esc_html__( 'Placeholder', 'trx-wcext' ),
				'type' => Controls_Manager::TEXT,
				'condition' => [
					'repeater_state' => '',
				],
			]
		);

		$this->add_control(
			'shipping_details_form_fields',
			[
				'label' => esc_html__( 'Form Items', 'trx-wcext' ),
				'type' => Controls_Manager::REPEATER,
				'fields' => $repeater->get_controls(),
				'item_actions' => [
					'add' => false,
					'duplicate' => false,
					'remove' => false,
					'sort' => false,
				],
				'default' => $this->get_shipping_field_defaults(),
				'title_field' => '{{{ label }}}',
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Get Shipping Field Defaults
	 *
	 * @return array  The default fields for the shipping details repeater control.
	 */
	private function get_shipping_field_defaults() {
		return $this->prepare_field_defaults( array(
			'shipping_first_name' => [
				'label' => esc_html__( 'First Name', 'trx-wcext' ),
			],
			'shipping_last_name' => [
				'label' => esc_html__( 'Last Name', 'trx-wcext' ),
			],
			'shipping_company' => [
				'label' => esc_html__( 'Company Name', 'trx-wcext' ),
			],
			'shipping_country' => [
				'label' => esc_html__( 'Country / Region', 'trx-wcext' ),
				'repeater_state' => 'locale',
			],
			'shipping_address_1' => [
				'label' => esc_html__( 'Street Address', 'trx-wcext' ),
				'repeater_state' => 'locale',
			],
			'shipping_postcode' => [
				'label' => esc_html__( 'Post Code', 'trx-wcext' ),
				'repeater_state' => 'locale',
			],
			'shipping_city' => [
				'label' => esc_html__( 'Town / City', 'trx-wcext' ),
				'repeater_state' => 'locale',
			],
			'shipping_state' => [
				'label' => esc_html__( 'State', 'trx-wcext' ),
				'repeater_state' => 'locale',
			],
		) );
	}

	/**
	 * Register an Additional information controls in the Content tab
	 */
	protected function register_content_additional_info_controls() {

		$this->start_controls_section(
			'additional_information_section',
			[
				'label' => esc_html__( 'Additional Information', 'trx-wcext' ),
			]
		);

		$this->add_control(
			'additional_information_show',
			[
				'label' => esc_html__( 'Additional Information', 'trx-wcext' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'trx-wcext' ),
				'label_off' => esc_html__( 'Hide', 'trx-wcext' ),
				'default' => 'yes',
				'selectors' => [
					'{{WRAPPER}} .woocommerce-additional-fields' => 'display: block;',
				],
			]
		);

		if ( $this->is_wc_feature_active( 'ship_to_billing_address_only' ) ) {
			$this->add_control(
				'additional_information_section_title',
				[
					'label' => esc_html__( 'Section Title', 'trx-wcext' ),
					'type' => Controls_Manager::TEXT,
					'placeholder' => esc_html__( 'Additional Information', 'trx-wcext' ),
					'default' => esc_html__( 'Additional Information', 'trx-wcext' ),
					'condition' => [
						'additional_information_show!' => '',
					],
				]
			);

			$this->add_responsive_control(
				'additional_information_alignment',
				[
					'label' => esc_html__( 'Alignment', 'trx-wcext' ),
					'type' => Controls_Manager::CHOOSE,
					'options' => [
						'left' => [
							'title' => esc_html__( 'Left', 'trx-wcext' ),
							'icon' => 'eicon-text-align-left',
						],
						'center' => [
							'title' => esc_html__( 'Center', 'trx-wcext' ),
							'icon' => 'eicon-text-align-center',
						],
						'right' => [
							'title' => esc_html__( 'Right', 'trx-wcext' ),
							'icon' => 'eicon-text-align-right',
						],
					],
					'selectors' => [
						'{{WRAPPER}} #order_comments_field > label' => 'text-align: {{VALUE}};',
					],
					'condition' => [
						'additional_information_show!' => '',
					],
				]
			);
		}

		$repeater = new Repeater();

		$repeater->add_control(
			'label',
			[
				'label' => esc_html__( 'Label', 'trx-wcext' ),
				'type' => Controls_Manager::TEXT,
			]
		);

		$repeater->add_control(
			'placeholder',
			[
				'label' => esc_html__( 'Placeholder', 'trx-wcext' ),
				'type' => Controls_Manager::TEXT,
			]
		);

		$this->add_control(
			'additional_information_form_fields',
			[
				'label' => esc_html__( 'Items', 'trx-wcext' ),
				'type' => Controls_Manager::REPEATER,
				'fields' => $repeater->get_controls(),
				'item_actions' => [
					'add' => false,
					'duplicate' => false,
					'remove' => false,
					'sort' => false,
				],
				'default' => [
					[
						'field_key' => 'order_comments',
						'field_label' => esc_html__( 'Order Notes', 'trx-wcext' ),
						'label' => esc_html__( 'Order Notes', 'trx-wcext' ),
						'placeholder' => esc_html__( 'Notes about your order, e.g. special notes for delivery.', 'trx-wcext' ),
					],
				],
				'title_field' => '{{{ label }}}',
				'condition' => [
					'additional_information_show!' => '',
				],
			]
		);

		$this->end_controls_section();

	}

	/**
	 * Register an Order Summary controls in the Content tab
	 */
	protected function register_content_order_summary_controls() {

		$this->start_controls_section(
			'order_summary_section',
			[
				'label' => esc_html__( 'Order Summary', 'trx-wcext' ),
			]
		);

		$this->add_control(
			'order_summary_section_title',
			[
				'label' => esc_html__( 'Section Title', 'trx-wcext' ),
				'type' => Controls_Manager::TEXT,
				'default' => esc_html__( 'Your Order', 'trx-wcext' ),
			]
		);

		$this->add_responsive_control(
			'order_summary_alignment',
			[
				'label' => esc_html__( 'Alignment', 'trx-wcext' ),
				'type' => Controls_Manager::CHOOSE,
				'options' => [
					'left' => [
						'title' => esc_html__( 'Left', 'trx-wcext' ),
						'icon' => 'eicon-text-align-left',
					],
					'center' => [
						'title' => esc_html__( 'Center', 'trx-wcext' ),
						'icon' => 'eicon-text-align-center',
					],
					'right' => [
						'title' => esc_html__( 'Right', 'trx-wcext' ),
						'icon' => 'eicon-text-align-right',
					],
				],
				'selectors' => [
					'{{WRAPPER}} #order_review_heading' => 'text-align: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Register a Coupon Form controls in the Content tab
	 */
	protected function register_content_coupon_form_controls() {

		$this->start_controls_section(
			'coupon_section',
			[
				'label' => esc_html__( 'Coupon', 'trx-wcext' ),
			]
		);

		$this->add_control(
			'show_coupon',
			[
				'label' => esc_html__( 'Coupon', 'trx-wcext' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'trx-wcext' ),
				'label_off' => esc_html__( 'Hide', 'trx-wcext' ),
				'default' => 'yes',
			]
		);

		$this->add_control(
			'coupon_section_title_text',
			[
				'label' => esc_html__( 'Section Title', 'trx-wcext' ),
				'type' => Controls_Manager::TEXT,
				'default' => esc_html__( 'Have a coupon?', 'trx-wcext' ),
				'dynamic' => [
					'active' => true,
				],
				'condition' => [
					'show_coupon' => 'yes',
				],
			]
		);

		$this->add_control(
			'coupon_section_title_link_text',
			[
				'label' => esc_html__( 'Link Text', 'trx-wcext' ),
				'type' => Controls_Manager::TEXT,
				'default' => esc_html__( 'Click here to enter your coupon code', 'trx-wcext' ),
				'dynamic' => [
					'active' => true,
				],
				'condition' => [
					'show_coupon' => 'yes',
				],
			]
		);

		$this->add_responsive_control(
			'coupon_alignment',
			[
				'label' => esc_html__( 'Alignment', 'trx-wcext' ),
				'type' => Controls_Manager::CHOOSE,
				'options' => [
					'left' => [
						'title' => esc_html__( 'Left', 'trx-wcext' ),
						'icon' => 'eicon-text-align-left',
					],
					'center' => [
						'title' => esc_html__( 'Center', 'trx-wcext' ),
						'icon' => 'eicon-text-align-center',
					],
					'right' => [
						'title' => esc_html__( 'Right', 'trx-wcext' ),
						'icon' => 'eicon-text-align-right',
					],
				],
				'selectors' => [
					'{{WRAPPER}} .trx-wcext-coupon-nudge' => 'text-align: {{VALUE}};',
				],
				'condition' => [
					'show_coupon' => 'yes',
				],
			]
		);

		$this->add_responsive_control(
			'coupon_button_title',
			[
				'type' => Controls_Manager::HEADING,
				'label' => esc_html__( 'Apply Button', 'trx-wcext' ),
				'separator' => 'before',
				'condition' => [
					'show_coupon' => 'yes',
				],
			]
		);

		$this->add_responsive_control(
			'coupon_button_alignment',
			[
				'label' => esc_html__( 'Alignment', 'trx-wcext' ),
				'type' => Controls_Manager::CHOOSE,
				'options' => [
					'start' => [
						'title' => esc_html__( 'Start', 'trx-wcext' ),
						'icon' => 'eicon-text-align-left',
					],
					'center' => [
						'title' => esc_html__( 'Center', 'trx-wcext' ),
						'icon' => 'eicon-text-align-center',
					],
					'end' => [
						'title' => esc_html__( 'End', 'trx-wcext' ),
						'icon' => 'eicon-text-align-right',
					],
					'justify' => [
						'title' => esc_html__( 'Justify', 'trx-wcext' ),
						'icon' => 'eicon-text-align-justify',
					],
				],
				'selectors' => [
					'{{WRAPPER}}' => '{{VALUE}}',
				],
				'selectors_dictionary' => [
					'start' => '--trx-wcext-checkout-coupon-button-align: flex-start;',
					'center' => '--trx-wcext-checkout-coupon-button-align: center;',
					'end' => '--trx-wcext-checkout-coupon-button-align: flex-end;',
					'justify' => '--trx-wcext-checkout-coupon-button-align: stretch; --trx-wcext-checkout-coupon-button-width: 100%;',
				],
				'condition' => [
					'show_coupon' => 'yes',
				],
			]
		);

		$this->add_control(
			'coupon_button_alignment_note',
			[
				'raw' => esc_html__( 'Note: This control will only affect screen size Mobile', 'trx-wcext' ),
				'type' => Controls_Manager::RAW_HTML,
				'content_classes' => 'elementor-descriptor',
				'condition' => [
					'show_coupon' => 'yes',
				],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Register a Payment controls in the Content tab
	 */
	protected function register_content_payment_controls() {

		$this->start_controls_section(
			'payment_section',
			[
				'label' => esc_html__( 'Payment', 'trx-wcext' ),
			]
		);

		$this->add_control(
			'terms_conditions_heading',
			[
				'type' => Controls_Manager::HEADING,
				'label' => esc_html__( 'Terms & Conditions', 'trx-wcext' ),
			]
		);

		$this->add_control(
			'terms_conditions_message_text',
			[
				'label' => esc_html__( 'Message', 'trx-wcext' ),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => esc_html__( 'I have read and agree to the website', 'trx-wcext' ),
			]
		);

		$this->add_control(
			'terms_conditions_link_text',
			[
				'label' => esc_html__( 'Link Text', 'trx-wcext' ),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => esc_html__( 'terms and conditions', 'trx-wcext' ),
			]
		);

		$this->add_control(
			'purchase_button_heading',
			[
				'type' => Controls_Manager::HEADING,
				'label' => esc_html__( 'Purchase Button', 'trx-wcext' ),
			]
		);

		$this->add_responsive_control(
			'purchase_button_alignment',
			[
				'label' => esc_html__( 'Alignment', 'trx-wcext' ),
				'type' => Controls_Manager::CHOOSE,
				'options' => [
					'start' => [
						'title' => esc_html__( 'Start', 'trx-wcext' ),
						'icon' => 'eicon-text-align-left',
					],
					'center' => [
						'title' => esc_html__( 'Center', 'trx-wcext' ),
						'icon' => 'eicon-text-align-center',
					],
					'end' => [
						'title' => esc_html__( 'End', 'trx-wcext' ),
						'icon' => 'eicon-text-align-right',
					],
					'justify' => [
						'title' => esc_html__( 'Justify', 'trx-wcext' ),
						'icon' => 'eicon-text-align-justify',
					],
				],
				'selectors' => [
					'{{WRAPPER}}' => '{{VALUE}}',
				],
				'selectors_dictionary' => [
					'start' => '--trx-wcext-checkout-purchase-button-align: flex-start;',
					'center' => '--trx-wcext-checkout-purchase-button-align: center;',
					'end' => '--trx-wcext-checkout-purchase-button-align: flex-end;',
					'justify' => '--trx-wcext-checkout-purchase-button-align: stretch; --trx-wcext-checkout-purchase-button-width: 100%;',
				],
			]
		);

		$this->end_controls_section();
	}

	/*-----------------------------------------------------------------------------------*/
	/*	TAB STYLE
	/*-----------------------------------------------------------------------------------*/

	/**
	 * Register common headings, texts and links controls in the Style tab
	 */
	protected function register_style_common_texts_controls() {

		$this->start_controls_section(
			'headings_and_text_style_section',
			array(
				'label'     => __( 'Headings, Texts, Links', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE
			)
		);

		$this->start_controls_tabs( 'headings_and_texts_style_tabs' );

		$this->start_controls_tab(
			'headings_and_texts_style_tab_headings',
			array(
				'label'     => __( 'Heading', 'trx-wcext' )
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'      => 'headings_typography',
				'label'     => __( 'Typography', 'trx-wcext' ),
				'global'    => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
				'selector'  => '{{WRAPPER}} .woocommerce h3'
			)
		);

		$this->add_control(
			'headings_text_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .woocommerce h3' => 'color: {{VALUE}}'
				)
			)
		);

		$this->add_group_control(
			Group_Control_Text_Stroke::get_type(),
			[
				'name'      => 'headings_text_stroke',
				'selector'  => '{{WRAPPER}} .woocommerce h3',
			]
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			array(
				'name'      => 'headings_text_shadow',
				'selector'  => '{{WRAPPER}} .woocommerce h3'
			)
		);

		$this->add_responsive_control(
			'headings_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .woocommerce h3' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				)
			)
		);

		$this->add_responsive_control(
			'headings_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .woocommerce h3' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				)
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'headings_and_texts_style_tab_text',
			array(
				'label'     => __( 'Text', 'trx-wcext' )
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'      => 'text_typography',
				'label'     => __( 'Typography', 'trx-wcext' ),
				'global'    => [
					'default' => Global_Typography::TYPOGRAPHY_TEXT,
				],
				'selector'  => '{{WRAPPER}} .woocommerce'
			)
		);

		$this->add_control(
			'text_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .woocommerce' => 'color: {{VALUE}}'
				)
			)
		);

		$this->add_group_control(
			Group_Control_Text_Stroke::get_type(),
			[
				'name'      => 'text_stroke',
				'selector'  => '{{WRAPPER}} .woocommerce',
			]
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			array(
				'name'      => 'text_shadow',
				'selector'  => '{{WRAPPER}} .woocommerce'
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'headings_and_texts_style_tab_links',
			array(
				'label'     => __( 'Link', 'trx-wcext' )
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'      => 'links_typography',
				'label'     => __( 'Typography', 'trx-wcext' ),
				'global'    => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
				'selector'  => '{{WRAPPER}} a:not(.button)'
			)
		);

		$this->add_control(
			'links_color',
			array(
				'label'     => __( 'Link Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} a:not(.button)' => 'color: {{VALUE}}'
				)
			)
		);

		$this->add_group_control(
			Group_Control_Text_Stroke::get_type(),
			[
				'name'      => 'links_stroke',
				'selector'  => '{{WRAPPER}} a:not(.button)',
			]
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			array(
				'name'      => 'links_shadow',
				'selector'  => '{{WRAPPER}} a:not(.button)'
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'headings_and_texts_style_tab_links_hover',
			array(
				'label'     => __( 'Link Hover', 'trx-wcext' )
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'      => 'links_hover_typography',
				'label'     => __( 'Typography', 'trx-wcext' ),
				'global'    => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
				'selector'  => '{{WRAPPER}} a:not(.button):hover, {{WRAPPER}} a:not(.button):focus'
			)
		);

		$this->add_control(
			'links_hover_color',
			array(
				'label'     => __( 'Link Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} a:not(.button):hover, {{WRAPPER}} a:not(.button):focus' => 'color: {{VALUE}}'
				)
			)
		);

		$this->add_group_control(
			Group_Control_Text_Stroke::get_type(),
			[
				'name'      => 'links_hover_stroke',
				'selector'  => '{{WRAPPER}} a:not(.button):hover, {{WRAPPER}} a:not(.button):focus',
			]
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			array(
				'name'      => 'links_hover_shadow',
				'selector'  => '{{WRAPPER}} a:not(.button):hover, {{WRAPPER}} a:not(.button):focus'
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	/**
	 * Return a common sections selector
	 * 
	 * @return string  Selector for all common sections in the checkout form
	 */
	private function common_sections_selectors() {
		return  '{{WRAPPER}} .woocommerce-checkout .trx-wcext-checkout-section'
			. ', {{WRAPPER}} .woocommerce-checkout #customer_details .col-1'
			. ', {{WRAPPER}} .woocommerce-checkout .woocommerce-additional-fields'
			. ', {{WRAPPER}} .woocommerce-checkout .trx-wcext-checkout-order-review'
			. ', {{WRAPPER}} .woocommerce-checkout .trx-wcext-coupon-wrapper'
			. ', {{WRAPPER}} .woocommerce-checkout .trx-wcext-checkout-order-review-2'
			. ( $this->is_wc_feature_active( 'shipping' )
				? ', {{WRAPPER}} .woocommerce-checkout .woocommerce-shipping-fields .shipping_address'
				: ''
				);
	}

	/**
	 * Register common sections controls in the Style tab
	 */
	protected function register_style_common_sections_controls() {

		$this->start_controls_section(
			'sections_style_section',
			array(
				'label' => __( 'Sections', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'sections_bg',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => $this->common_sections_selectors()
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'        => 'sections_border',
				'label'       => __( 'Border', 'trx-wcext' ),
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => $this->common_sections_selectors()
			)
		);

		$this->add_responsive_control(
			'sections_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					$this->common_sections_selectors() => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}; overflow: hidden;',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'sections_shadow',
				'selector' => $this->common_sections_selectors()
			)
		);

		$this->add_responsive_control(
			'sections_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					$this->common_sections_selectors() => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'sections_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					$this->common_sections_selectors() => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Return a common buttons selector
	 * 
	 * @param string $state  A buttons state: normal (or empty) | :hover
	 * 
	 * @return string  Selector for all common buttons in the checkout form
	 */
	private function common_buttons_selectors( $state = '' ) {
		if ( $state == 'normal' ) {
			$state = '';
		}
		return  '{{WRAPPER}} .trx-wcext-woocommerce-form-login-submit' . $state
			. ', {{WRAPPER}} .trx-wcext-apply-coupon' . $state
			. ', {{WRAPPER}} button#place_order' . $state;
	}

	/**
	 * Register common buttons controls in the Style tab
	 */
	protected function register_style_common_buttons_controls() {

		$this->start_controls_section(
			'buttons_style_section',
			array(
				'label'     => __( 'Buttons', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'      => 'buttons_typography',
				'label'     => __( 'Typography', 'trx-wcext' ),
				'global'    => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
				'selector'  => $this->common_buttons_selectors()
			)
		);

		$this->start_controls_tabs( 'buttons_style_tabs' );

		$this->start_controls_tab(
			'buttons_style_tab_normal',
			array(
				'label'     => __( 'Normal', 'trx-wcext' )
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'buttons_bg',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => $this->common_buttons_selectors()
			)
		);

		$this->add_control(
			'buttons_text_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					$this->common_buttons_selectors() => 'color: {{VALUE}}'
				)
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'        => 'buttons_border',
				'label'       => __( 'Border', 'trx-wcext' ),
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => $this->common_buttons_selectors()
			)
		);

		$this->add_responsive_control(
			'buttons_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					$this->common_buttons_selectors() => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				)
			)
		);

		$this->add_responsive_control(
			'buttons_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					$this->common_buttons_selectors() => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				)
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'      => 'buttons_box_shadow',
				'selector'  => $this->common_buttons_selectors()
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'buttons_style_tab_hover',
			array(
				'label'     => __( 'Hover', 'trx-wcext' )
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'buttons_bg_hover',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => $this->common_buttons_selectors( ':hover' )
			)
		);

		$this->add_control(
			'buttons_text_color_hover',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					$this->common_buttons_selectors( ':hover' ) => 'color: {{VALUE}}',
				)
			)
		);

		$this->add_control(
			'buttons_border_color_hover',
			array(
				'label'     => __( 'Border Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					$this->common_buttons_selectors( ':hover' ) => 'border-color: {{VALUE}}',
				)
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'      => 'buttons_box_shadow_hover',
				'selector'  => $this->common_buttons_selectors( ':hover' )
			)
		);

		$this->add_control(
			'buttons_animation_hover',
			array(
				'label'              => __( 'Animation', 'trx-wcext' ),
				'type'               => Controls_Manager::HOVER_ANIMATION,
				'frontend_available' => true,
				'render_type'        => 'template',
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	/**
	 * Return a common fields selector
	 * 
	 * @param string $state  The state of the field: normal (or empty) | :focus
	 * 
	 * @return string  Selector for all common fields in the checkout form
	 */
	private function common_fields_selectors( $state = '' ) {
		if ( $state == 'normal' ) {
			$state = '';
		}
		return  '{{WRAPPER}} .woocommerce-checkout input[type="text"]' . $state
			. ', {{WRAPPER}} .woocommerce-checkout input[type="email"]' . $state
			. ', {{WRAPPER}} .woocommerce-checkout input[type="url"]' . $state
			. ', {{WRAPPER}} .woocommerce-checkout input[type="tel"]' . $state
			. ', {{WRAPPER}} .woocommerce-checkout input[type="password"]' . $state
			. ', {{WRAPPER}} .woocommerce-checkout select' . $state
			. ', {{WRAPPER}} .woocommerce-checkout textarea' . $state
			. ', {{WRAPPER}} .woocommerce-checkout .select2-container span.select2-selection' . $state
			. ( strpos( $state, ':focus' ) !== false ? ', {{WRAPPER}} .woocommerce-checkout .select2-container--open span.select2-selection' : '' );
	}

	/**
	 * Return a common labels selector
	 * 
	 * @param string $state  The state of labels or a selector of inner elements
	 * 
	 * @return string  Selector for all common labels in the checkout form
	 */
	private function common_labels_selectors( $state = '' ) {
		return  '{{WRAPPER}} label:first-child' . $state
			. ', {{WRAPPER}} :not(input[type="checkbox"]) + label' . $state
			. ', {{WRAPPER}} :not(input[type="radio"]) + label' . $state;
	}

	/**
	 * Register common input fields controls in the Style tab
	 */
	protected function register_style_common_fields_controls() {

		$this->start_controls_section(
			'fields_style_section',
			array(
				'label'     => __( 'Input Fields', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'      => 'fields_typography',
				'label'     => __( 'Typography', 'trx-wcext' ),
				'global'    => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
				'selector'  => $this->common_fields_selectors()
			)
		);

		$this->start_controls_tabs( 'fields_style_tabs' );

		$this->start_controls_tab(
			'fields_style_tab_normal',
			array(
				'label'     => __( 'Normal', 'trx-wcext' )
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'fields_bg',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => $this->common_fields_selectors()
			)
		);

		$this->add_control(
			'fields_text_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					$this->common_fields_selectors() => 'color: {{VALUE}}'
				)
			)
		);

		$this->add_control(
			'fields_placeholder_color',
			array(
				'label'     => __( 'Placeholder Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					$this->common_fields_selectors( '::placeholder' ) => 'color: {{VALUE}}'
				)
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'        => 'fields_border',
				'label'       => __( 'Border', 'trx-wcext' ),
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => $this->common_fields_selectors()
			)
		);

		$this->add_responsive_control(
			'fields_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					$this->common_fields_selectors() => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				)
			)
		);

		$this->add_responsive_control(
			'fields_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					$this->common_fields_selectors() => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				)
			)
		);

		$this->add_responsive_control(
			'fields_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					$this->common_fields_selectors() => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				)
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'      => 'fields_box_shadow',
				'selector'  => $this->common_fields_selectors()
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'fields_style_tab_focus',
			array(
				'label'     => __( 'Focus', 'trx-wcext' )
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'fields_bg_focus',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => $this->common_fields_selectors( ':focus' )
			)
		);

		$this->add_control(
			'fields_text_color_focus',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					$this->common_fields_selectors( ':focus' ) => 'color: {{VALUE}}',
				)
			)
		);

		$this->add_control(
			'fields_placeholder_color_focus',
			array(
				'label'     => __( 'Placeholder Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					$this->common_fields_selectors( ':focus::placeholder' ) => 'color: {{VALUE}}'
				)
			)
		);

		$this->add_control(
			'fields_border_color_focus',
			array(
				'label'     => __( 'Border Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					$this->common_fields_selectors( ':focus' ) => 'border-color: {{VALUE}}',
				)
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'      => 'fields_box_shadow_focus',
				'selector'  => $this->common_fields_selectors( ':focus' )
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_control(
			'labels_heading',
			array(
				'label'     => __( 'Field Labels', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before'
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'      => 'labels_typography',
				'label'     => __( 'Typography', 'trx-wcext' ),
				'global'    => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
				'selector'  => $this->common_labels_selectors()
			)
		);

		$this->add_control(
			'labels_text_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					$this->common_labels_selectors() => 'color: {{VALUE}}'
				)
			)
		);

		$this->add_control(
			'labels_required_color',
			array(
				'label'     => __( 'Required Asterisk Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					$this->common_labels_selectors( '>.required' ) => 'color: {{VALUE}}'
				)
			)
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			array(
				'name'      => 'labels_text_shadow',
				'selector'  => $this->common_labels_selectors()
			)
		);

		$this->add_responsive_control(
			'labels_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					$this->common_labels_selectors() => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				)
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Return a common checkboxes and radio buttons selector
	 * 
	 * @param string $state  The state of the field: normal (or empty) | :focus
	 * 
	 * @return string  Selector for all common checkboxes and radio buttons in the checkout form
	 */
	private function common_check_and_radio_selectors( $state = '' ) {
		if ( $state == 'normal' ) {
			$state = '';
		}
		$selectors = '';

		if ( $this->is_theme_feature_active( 'checkbox_input_with_before_element' ) ) {
			$selectors .= ( ! empty( $selectors ) ? ', ' : '' ) . '{{WRAPPER}} label.woocommerce-form__label-for-checkbox > input[type="checkbox"]' . $state . ':before';
		}
		if ( $this->is_theme_feature_active( 'checkbox_label_with_before_element' ) && empty( $state ) ) {
			$selectors .= ( ! empty( $selectors ) ? ', ' : '' ) . '{{WRAPPER}} label.woocommerce-form__label-for-checkbox:before';
		}
		if ( ! $this->is_theme_feature_active( 'checkbox_input_with_before_element' ) && ! $this->is_theme_feature_active( 'checkbox_label_with_before_element' ) ) {
			$selectors .= ( ! empty( $selectors ) ? ', ' : '' ) . '{{WRAPPER}} label.woocommerce-form__label-for-checkbox > input[type="checkbox"]' . $state;
		}

		if ( $this->is_theme_feature_active( 'radio_input_with_before_element' ) ) {
			$selectors .= ', {{WRAPPER}} .woocommerce-checkout-payment li > input[type="radio"]' . $state . ':before'
						. ', {{WRAPPER}} .woocommerce-shipping-methods li > input[type="radio"]' . $state . ':before';
		}
		if ( $this->is_theme_feature_active( 'radio_label_with_before_element' ) ) {
			$selectors .= ', {{WRAPPER}} .woocommerce-checkout-payment li > input[type="radio"]' . $state . ' + label:before'
						. ', {{WRAPPER}} .woocommerce-shipping-methods li > input[type="radio"]' . $state . ' + label:before';
		}
		if ( ! $this->is_theme_feature_active( 'radio_input_with_before_element' ) && $this->is_theme_feature_active( 'radio_label_with_before_element' ) ) {
			$selectors .= ', {{WRAPPER}} .woocommerce-checkout-payment li > input[type="radio"]' . $state
						. ', {{WRAPPER}} .woocommerce-shipping-methods li > input[type="radio"]' . $state;
		}
		return $selectors;
	}

	/**
	 * Return a common checkboxes and radio labels selector
	 * 
	 * @param string $state  The state of the field: normal (or empty) | :focus
	 * 
	 * @return string  Selector for all common checkboxes and radio labels in the checkout form
	 */
	private function common_check_and_radio_labels_selectors( $state = '' ) {
		if ( $state == 'normal' ) {
			$state = '';
		}
		return  '{{WRAPPER}} label.woocommerce-form__label-for-checkbox' // . $state
			. ', {{WRAPPER}} .woocommerce-checkout-payment li > input[type="radio"]' . $state . ' + label'
			. ', {{WRAPPER}} .woocommerce-shipping-methods li > input[type="radio"]' . $state . ' + label';
	}

	/**
	 * Register common checkboxes and radio buttons controls in the Style tab
	 */
	protected function register_style_common_check_and_radio_controls() {

		$this->start_controls_section(
			'check_and_radio_style_section',
			array(
				'label'     => __( 'Checkboxes & Radio Buttons', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE
			)
		);

		$this->start_controls_tabs( 'check_and_radio_style_tabs' );

		$this->start_controls_tab(
			'check_and_radio_style_tab_normal',
			array(
				'label'     => __( 'Normal', 'trx-wcext' )
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'check_and_radio_bg',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => $this->common_check_and_radio_selectors()
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'        => 'check_and_radio_border',
				'label'       => __( 'Border', 'trx-wcext' ),
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => $this->common_check_and_radio_selectors()
			)
		);

		$this->add_responsive_control(
			'check_and_radio_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					$this->common_check_and_radio_selectors() => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				)
			)
		);

		$this->add_responsive_control(
			'check_and_radio_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					$this->common_check_and_radio_selectors() => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				)
			)
		);

		$this->add_responsive_control(
			'check_and_radio_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					$this->common_check_and_radio_selectors() => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				)
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'      => 'check_and_radio_box_shadow',
				'selector'  => $this->common_check_and_radio_selectors()
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'check_and_radio_style_tab_focus',
			array(
				'label'     => __( 'Focus', 'trx-wcext' )
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'check_and_radio_bg_focus',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => $this->common_check_and_radio_selectors( ':focus' )
			)
		);

		$this->add_control(
			'check_and_radio_border_color_focus',
			array(
				'label'     => __( 'Border Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					$this->common_check_and_radio_selectors( ':focus' ) => 'border-color: {{VALUE}}',
				)
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'      => 'check_and_radio_box_shadow_focus',
				'selector'  => $this->common_check_and_radio_selectors( ':focus' )
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'check_and_radio_style_tab_checked',
			array(
				'label'     => __( 'Checked', 'trx-wcext' )
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'check_and_radio_bg_checked',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => $this->common_check_and_radio_selectors( ':checked' )
			)
		);

		$this->add_control(
			'check_and_radio_border_color_checked',
			array(
				'label'     => __( 'Border Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					$this->common_check_and_radio_selectors( ':checked' ) => 'border-color: {{VALUE}}',
				)
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'      => 'check_and_radio_box_shadow_checked',
				'selector'  => $this->common_check_and_radio_selectors( ':checked' )
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_control(
			'check_and_radio_labels_heading',
			array(
				'label'     => __( 'Field Labels', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before'
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'      => 'check_and_radio_labels_typography',
				'label'     => __( 'Typography', 'trx-wcext' ),
				'global'    => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
				'selector'  => $this->common_check_and_radio_labels_selectors()
			)
		);

		$this->add_control(
			'check_and_radio_labels_text_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					$this->common_check_and_radio_labels_selectors() => 'color: {{VALUE}}'
				)
			)
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			array(
				'name'      => 'check_and_radio_labels_text_shadow',
				'selector'  => $this->common_check_and_radio_labels_selectors()
			)
		);

		$this->add_responsive_control(
			'labels_padding',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					$this->common_check_and_radio_labels_selectors() => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				)
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Register order summary controls in the Style tab
	 */
	protected function register_style_order_summary_controls() {

		$this->start_controls_section(
			'order_summary_style_section',
			array(
				'label'     => __( 'Order Summary', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE
			)
		);

		$this->start_controls_tabs( 'order_summary_style_tabs' );

		$this->start_controls_tab(
			'order_summary_style_tab_headings',
			array(
				'label'     => __( 'Headings', 'trx-wcext' )
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'      => 'order_summary_headings_typography',
				'label'     => __( 'Typography', 'trx-wcext' ),
				'global'    => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
				'selector'  => '{{WRAPPER}} table.shop_table thead th'
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'order_summary_headings_bg',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} table.shop_table thead tr',
			)
		);

		$this->add_control(
			'order_summary_headings_text_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} table.shop_table thead th' => 'color: {{VALUE}}'
				)
			)
		);

		$this->add_group_control(
			Group_Control_Text_Stroke::get_type(),
			[
				'name'      => 'order_summary_headings_text_stroke',
				'selector'  => '{{WRAPPER}} table.shop_table thead th',
			]
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			array(
				'name'      => 'order_summary_headings_text_shadow',
				'selector'  => '{{WRAPPER}} table.shop_table thead th'
			)
		);

		$this->add_responsive_control(
			'order_summary_headings_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} table.shop_table thead th' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				)
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'order_summary_style_tab_items',
			array(
				'label'     => __( 'Items', 'trx-wcext' )
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'      => 'order_summary_items_typography',
				'label'     => __( 'Typography', 'trx-wcext' ),
				'global'    => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
				'selector'  => '{{WRAPPER}} table.shop_table tbody td'
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'order_summary_items_bg',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} table.shop_table tbody tr',
			)
		);

		$this->add_control(
			'order_summary_items_text_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} table.shop_table tbody td' => 'color: {{VALUE}}'
				)
			)
		);

		$this->add_group_control(
			Group_Control_Text_Stroke::get_type(),
			[
				'name'      => 'order_summary_items_text_stroke',
				'selector'  => '{{WRAPPER}} table.shop_table tbody td',
			]
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			array(
				'name'      => 'order_summary_items_text_shadow',
				'selector'  => '{{WRAPPER}} table.shop_table tbody td'
			)
		);

		$this->add_responsive_control(
			'order_summary_items_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} table.shop_table tbody td' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				)
			)
		);

		// Product name
		$this->add_control(
			'order_summary_items_product_name_heading',
			array(
				'label'     => __( 'Product Name', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'      => 'order_summary_items_product_name_typography',
				'label'     => __( 'Typography', 'trx-wcext' ),
				'global'    => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
				'selector'  => '{{WRAPPER}} table.shop_table td.product-name'
			)
		);

		$this->add_control(
			'order_summary_items_product_name_text_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} table.shop_table td.product-name' => 'color: {{VALUE}}'
				)
			)
		);

		// Variations styles
		$this->add_control(
			'order_summary_items_variations_heading',
			array(
				'label'     => __( 'Variations', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'      => 'order_summary_items_variations_typography',
				'label'     => __( 'Typography', 'trx-wcext' ),
				'global'    => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
				'selector'  => '{{WRAPPER}} table.shop_table td.product-name dl.variation'
			)
		);

		$this->add_control(
			'order_summary_items_variations_text_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} table.shop_table td.product-name dl.variation' => 'color: {{VALUE}}'
				)
			)
		);

		// Quantity styles
		$this->add_control(
			'order_summary_items_quantity_heading',
			array(
				'label'     => __( 'Quantity', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'      => 'order_summary_items_qty_typography',
				'label'     => __( 'Typography', 'trx-wcext' ),
				'global'    => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
				'selector'  => '{{WRAPPER}} table.shop_table td.product-name .product-quantity'
			)
		);

		$this->add_control(
			'order_summary_items_qty_text_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} table.shop_table td.product-name .product-quantity' => 'color: {{VALUE}}'
				)
			)
		);

		// Delimiter
		$this->add_control(
			'order_summary_items_delimiter_heading',
			array(
				'label'     => __( 'Delimiter', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_responsive_control(
			'order_summary_items_rows_gap',
			array(
				'label'      => __( 'Rows Gap', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'default'    => array(
					'size' => '',
					'unit' => 'px',
				),
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} table.shop_table' => '--trx-wcext-checkout-order-summary-rows-gap: {{SIZE}}{{UNIT}}',
				),
			)
		);

		$this->add_responsive_control(
			'order_summary_items_delimiter_width',
			array(
				'label'      => __( 'Delimiter Width', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'default'    => array(
					'size' => '',
					'unit' => 'px',
				),
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} table.shop_table td, {{WRAPPER}} table.shop_table tfoot th' => 'border-top-width: {{SIZE}}{{UNIT}}',
				),
			)
		);

		$this->add_control(
			'order_summary_items_delimiter_color',
			array(
				'label'     => __( 'Delimiter Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} table.shop_table td, {{WRAPPER}} table.shop_table tfoot th' => 'border-color: {{VALUE}}'
				)
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'order_summary_style_tab_footer',
			array(
				'label'     => __( 'Footer', 'trx-wcext' )
			)
		);

		// Footer Titles
		$this->add_control(
			'order_summary_items_quantity_footer_titles_heading',
			array(
				'label'     => __( 'Titles', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'      => 'order_summary_footer_titles_typography',
				'label'     => __( 'Typography', 'trx-wcext' ),
				'global'    => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
				'selector'  => '{{WRAPPER}} table.shop_table tfoot th'
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'order_summary_footer_titles_bg',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} table.shop_table tfoot th',
			)
		);

		$this->add_control(
			'order_summary_footer_titles_text_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} table.shop_table tfoot th' => 'color: {{VALUE}}'
				)
			)
		);

		$this->add_group_control(
			Group_Control_Text_Stroke::get_type(),
			[
				'name'      => 'order_summary_footer_titles_text_stroke',
				'selector'  => '{{WRAPPER}} table.shop_table tfoot th',
			]
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			array(
				'name'      => 'order_summary_footer_titles_text_shadow',
				'selector'  => '{{WRAPPER}} table.shop_table tfoot th'
			)
		);

		$this->add_responsive_control(
			'order_summary_footer_titles_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} table.shop_table tfoot th' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				)
			)
		);

		// Footer Totals
		$this->add_control(
			'order_summary_items_quantity_footer_totals_heading',
			array(
				'label'     => __( 'Totals', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'      => 'order_summary_footer_totals_typography',
				'label'     => __( 'Typography', 'trx-wcext' ),
				'global'    => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
				'selector'  => '{{WRAPPER}} table.shop_table tfoot td'
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'order_summary_footer_totals_bg',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} table.shop_table tfoot td',
			)
		);

		$this->add_control(
			'order_summary_footer_totals_text_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} table.shop_table tfoot td' => 'color: {{VALUE}}'
				)
			)
		);

		$this->add_group_control(
			Group_Control_Text_Stroke::get_type(),
			[
				'name'      => 'order_summary_footer_totals_text_stroke',
				'selector'  => '{{WRAPPER}} table.shop_table tfoot td',
			]
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			array(
				'name'      => 'order_summary_footer_totals_text_shadow',
				'selector'  => '{{WRAPPER}} table.shop_table tfoot td'
			)
		);

		$this->add_responsive_control(
			'order_summary_footer_totals_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} table.shop_table tfoot td' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				)
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	/**
	 * Register payment method controls in the Style tab
	 */
	protected function register_style_payment_method_controls() {

		$this->start_controls_section(
			'payment_method_style_section',
			array(
				'label'     => __( 'Payment Method', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE
			)
		);

		$this->add_control(
			'payment_method_message_box_heading',
			array(
				'label'     => __( 'Message Box', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'      => 'payment_method_message_box_typography',
				'label'     => __( 'Typography', 'trx-wcext' ),
				'global'    => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
				'selector'  => '{{WRAPPER}} .woocommerce-checkout #payment .payment_box'
			)
		);

		$this->add_control(
			'payment_method_message_box_bg_color',
			array(
				'label'    => __( 'Background', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .woocommerce-checkout #payment .payment_box' => 'background-color: {{VALUE}}',
					'{{WRAPPER}} .woocommerce-checkout #payment .payment_box:before' => 'border-bottom-color: {{VALUE}}',
				)
			)
		);

		$this->add_control(
			'payment_method_message_box_text_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .woocommerce-checkout #payment .payment_box' => 'color: {{VALUE}}'
				)
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'      => 'payment_method_message_box_box_shadow',
				'selector'  => '{{WRAPPER}} .woocommerce-checkout #payment .payment_box'
			)
		);

		$this->add_responsive_control(
			'payment_method_message_box_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .woocommerce-checkout #payment .payment_box' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				)
			)
		);

		$this->add_responsive_control(
			'payment_method_message_box_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .woocommerce-checkout #payment .payment_box' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				)
			)
		);

		$this->end_controls_section();
	}

	/*-----------------------------------------------------------------------------------*/
	/*	RENDER
	/*-----------------------------------------------------------------------------------*/

	/**
	 * Need to render login form?
	 *
	 * Check if the login form should be rendered: if the WooCommerce setting is enabled and a logged out user is viewing the page (or we are in the Editor now)
	 *
	 * @return boolean
	 */
	private function need_render_login() {
		return get_option( 'woocommerce_enable_checkout_login_reminder' ) !== 'no' && ( ! is_user_logged_in() || Plugin::instance()->elementor->is_edit_mode() );
	}

	/**
	 * Render Woocommerce Checkout Login Form. 
	 * The default Login form was removed in this file's render() method with:
	 * remove_action( 'woocommerce_before_checkout_form', 'woocommerce_checkout_login_form' );
	 * 
	 * @hook woocommerce_checkout_before_customer_details
	 */
	private function render_login_form() {
		$settings = $this->get_settings_for_display();
		$button_classes = [ 'woocommerce-button', 'button', 'woocommerce-form-login__submit', 'trx-wcext-woocommerce-form-login-submit' ];
		if ( $settings['buttons_animation_hover'] ) {
			$button_classes[] = 'elementor-animation-' . $settings['buttons_animation_hover'];
		}
		$this->add_render_attribute(
			'button_login', [
				'class' => $button_classes,
				'name' => 'login',
				'type' => 'submit',
			]
		);
		?>
		<div class="trx-wcext-checkout-section trx-wcext-checkout-section-woocommerce-login">
			<div class="trx-wcext-checkout-woocommerce-login-messages"></div>
			<div class="woocommerce-form-login-toggle trx-wcext-checkout-secondary-title">
				<?php echo esc_html__( 'Returning customer?', 'trx-wcext' ) . ' <a href="#" class="trx-wcext-show-login">' . esc_html__( 'Click here to login', 'trx-wcext' ) . '</a>'; ?>
			</div>
			<div class="trx-wcext-login-form" style="display:none;">
				<p class="trx-wcext-login-description"><?php echo esc_html__( 'If you have shopped with us before, please enter your details below. If you are a new customer, please proceed to the Billing section.', 'trx-wcext' ); ?></p>

				<div class="trx-wcext-login-wrap">
					<div class="trx-wcext-login-wrap-start">
						<p class="form-row form-row-first">
							<label for="username"><?php echo esc_html__( 'Email', 'trx-wcext' ); ?> <span class="required">*</span></label>
							<input type="text" class="input-text" name="username" id="username" autocomplete="username" />
						</p>
						<p class="form-row form-row-last">
							<label for="password"><?php echo esc_html__( 'Password', 'trx-wcext' ); ?> <span class="required">*</span></label>
							<input class="input-text" type="password" name="password" id="password" autocomplete="current-password" />
						</p>
						<div class="clear"></div>
					</div>

					<div class="trx-wcext-login-wrap-end">
						<p class="form-row">
							<label for="login" class="trx-wcext-login-label">&nbsp;</label>
							<?php wp_nonce_field( 'woocommerce-login', 'woocommerce-login-nonce' ); ?>
							<input type="hidden" name="redirect" value="<?php echo esc_url( get_permalink() ); ?>" />
							<button <?php $this->print_render_attribute_string( 'button_login' ); ?> value="<?php echo esc_attr__( 'Login', 'trx-wcext' ); ?>"><?php echo esc_html__( 'Login', 'trx-wcext' ); ?></button>
						</p>
						<div class="clear"></div>
					</div>
				</div>

				<div class="trx-wcext-login-actions-wrap">
					<div class="trx-wcext-login-actions-wrap-start">
						<label class="woocommerce-form__label woocommerce-form__label-for-checkbox woocommerce-form-login__rememberme">
							<input class="woocommerce-form__input woocommerce-form__input-checkbox" name="rememberme" type="checkbox" id="rememberme" value="forever" /> <span class="elementor-woocomemrce-login-rememberme"><?php echo esc_html__( 'Remember me', 'trx-wcext' ); ?></span>
						</label>
					</div>

					<div class="trx-wcext-login-actions-wrap-end">
						<p class="lost_password">
							<a href="<?php echo esc_url( wp_lostpassword_url() ); ?>"><?php echo esc_html__( 'Lost your password?', 'trx-wcext' ); ?></a>
						</p>
					</div>
				</div>

			</div>
		</div>
		<?php
	}

	/**
	 * Check if need to render a coupon section? The coupon section is rendered if the WooCommerce setting is enabled and the setting "Coupon Display" is not set to 'no'
	 *
	 * @return boolean
	 */
	private function need_render_coupon() {
		$settings = $this->get_settings_for_display();
		return $settings['show_coupon'] == 'yes' && wc_coupons_enabled() && ( WC()->cart->needs_payment() || Plugin::instance()->elementor->is_edit_mode() ) ;
	}

	/**
	 * Render Woocommerce Cart Coupon Form.
	 */
	private function render_coupon_form() {
		$settings = $this->get_settings_for_display();
		$button_classes = [ 'woocommerce-button', 'button', 'trx-wcext-apply-coupon' ];
		if ( $settings['buttons_animation_hover'] ) {
			$button_classes[] = 'elementor-animation-' . $settings['buttons_animation_hover'];
		}
		$this->add_render_attribute(
			'button_coupon', [
				'class' => $button_classes,
				'name' => 'apply_coupon',
				'type' => 'submit',
			]
		);
		?>
		<div class="trx-wcext-coupon-wrapper">
			<p class="trx-wcext-coupon-nudge trx-wcext-checkout-secondary-title"><?php echo esc_html__( 'Have a coupon?', 'trx-wcext' ); ?> <a href="#" class="trx-wcext-coupon-show"><?php echo esc_html__( 'Click here to enter your coupon code', 'trx-wcext' ); ?></a></p>
			<div class="trx-wcext-coupon-form" style="display:none;">
				<label class="trx-wcext-coupon-anchor-description"><?php echo esc_html__( 'If you have a coupon code, please apply it below.', 'trx-wcext' ); ?></label>
				<div class="trx-wcext-coupon-form-row">
					<div class="trx-wcext-coupon-columns">
						<div class="trx-wcext-coupon-column trx-wcext-coupon-column-1 ">
							<input type="text" name="coupon_code" class="input-text" placeholder="<?php echo esc_attr__( 'Coupon code', 'trx-wcext' ); ?>" id="coupon_code" value="" />
						</div>
						<div class="trx-wcext-coupon-column trx-wcext-coupon-column-2">
							<button <?php $this->print_render_attribute_string( 'button_coupon' ); ?>><?php echo esc_html__( 'Apply', 'trx-wcext' ); ?></button>
						</div>
					</div>
				</div>
				<div class="clear"></div>
			</div>
		</div>
		<?php
	}

	/**
	 * Output a wrapper before the checkout and open the first column
	 * 
	 * @hook action 'woocommerce_checkout_before_customer_details'
	 */
	public function woocommerce_checkout_before_customer_details() {
		?>
		<div class="trx-wcext-checkout-wrapper">
			<div class="trx-wcext-checkout-column trx-wcext-checkout-column-1">
		<?php
		if ( $this->need_render_login() ) {
			$this->render_login_form();
		}
	}

	/**
	 * Woocommerce Checkout After Customer Details
	 * 
	 * Close the first column of the checkout form
	 *
	 * @hook woocommerce_checkout_after_customer_details
	 */
	public function woocommerce_checkout_after_customer_details() {
		?>
		</div>
		<?php
	}

	/**
	 * Woocommerce Checkout Before Order Review Heading 1
	 *
	 * @hook woocommerce_checkout_before_order_review_heading
	 */
	public function woocommerce_checkout_before_order_review_heading_1() {
		?>
				<div class="trx-wcext-checkout-column trx-wcext-checkout-column-2">
						<div class="trx-wcext-checkout-column-inner">
		<?php
	}

	/**
	 * Woocommerce Checkout Before Order Review Heading 2
	 *
	 * @hook woocommerce_checkout_before_order_review_heading
	 */
	public function woocommerce_checkout_before_order_review_heading_2() {
		?>
							<div class="trx-wcext-checkout-order-review">
		<?php
	}

	/**
	 * Woocommerce Checkout Order Review
	 *
	 * @hook woocommerce_checkout_order_review
	 */
	public function woocommerce_checkout_order_review() {
		?>
								</div>
							</div>
		<?php
		if ( $this->need_render_coupon() ) {
			$this->render_coupon_form();
		}
		?>
							<div class="trx-wcext-checkout-order-review-2">
		<?php
	}

	/**
	 * Woocommerce Checkout After Order Review
	 *
	 * @hook woocommerce_checkout_after_order_review
	 */
	public function woocommerce_checkout_after_order_review() {
		?>
					</div>
				</div>
			</div>
		<?php
	}

	/**
	 * Add actions & filters before displaying our widget.
	 */
	public function add_render_hooks() {
		add_action( 'woocommerce_checkout_before_customer_details', [ $this, 'woocommerce_checkout_before_customer_details' ], 5 );
		add_action( 'woocommerce_checkout_after_customer_details', [ $this, 'woocommerce_checkout_after_customer_details' ], 95 );
		add_action( 'woocommerce_checkout_before_order_review_heading', [ $this, 'woocommerce_checkout_before_order_review_heading_1' ], 5 );
		add_action( 'woocommerce_checkout_before_order_review_heading', [ $this, 'woocommerce_checkout_before_order_review_heading_2' ], 95 );
		add_action( 'woocommerce_checkout_order_review', [ $this, 'woocommerce_checkout_order_review' ], 15 );
		add_action( 'woocommerce_checkout_after_order_review', [ $this, 'woocommerce_checkout_after_order_review' ], 95 );

		// remove the default login & coupon form because we'll be adding our own forms
		remove_action( 'woocommerce_before_checkout_form', 'woocommerce_checkout_coupon_form' );
		remove_action( 'woocommerce_before_checkout_form', 'woocommerce_checkout_login_form' );

		add_filter( 'woocommerce_form_field_args', [ $this, 'modify_form_field' ], 70, 3 );
		add_filter( 'woocommerce_get_terms_and_conditions_checkbox_text', [ $this, 'woocommerce_terms_and_conditions_checkbox_text' ] );

		add_filter( 'gettext', [ $this, 'filter_gettext' ], 20, 3 );

	}

	/**
	 * Remove Render Hooks
	 *
	 * Remove actions & filters after displaying our widget.
	 *
	 * @since 3.7.0
	 */
	public function remove_render_hooks() {
		remove_action( 'woocommerce_checkout_before_customer_details', [ $this, 'woocommerce_checkout_before_customer_details' ], 5 );
		remove_action( 'woocommerce_checkout_after_customer_details', [ $this, 'woocommerce_checkout_after_customer_details' ], 95 );
		remove_action( 'woocommerce_checkout_before_order_review_heading', [ $this, 'woocommerce_checkout_before_order_review_heading_1' ], 5 );
		remove_action( 'woocommerce_checkout_before_order_review_heading', [ $this, 'woocommerce_checkout_before_order_review_heading_2' ], 95 );
		remove_action( 'woocommerce_checkout_order_review', [ $this, 'woocommerce_checkout_order_review' ], 15 );
		remove_action( 'woocommerce_checkout_after_order_review', [ $this, 'woocommerce_checkout_after_order_review' ], 95 );

		remove_filter( 'woocommerce_form_field_args', [ $this, 'modify_form_field' ], 70 );
		remove_filter( 'woocommerce_get_terms_and_conditions_checkbox_text', [ $this, 'woocommerce_terms_and_conditions_checkbox_text' ], 10 );

		remove_filter( 'gettext', [ $this, 'filter_gettext' ], 20 );
	}

	/**
	 * Render widget's layout
	 *
	 * @since 1.0
	 * @access protected
	 */
	public function render() {
		// Load scripts
		do_action( 'trx_wcext_action/load_scripts', 'checkout' );

		$is_editor = Plugin::instance()->elementor->is_edit_mode();

		// In the editor the widget HTML is generated inside the wp-admin request,
		// where WooCommerce does not initialize the frontend cart. Load it manually,
		// otherwise the [woocommerce_checkout] shortcode aborts and outputs nothing.
		// Must run before the user switch below so the session is loaded for the real user.
		if ( $is_editor ) {
			Plugin::instance()->woocommerce->maybe_load_cart();
		}

		// Make a user logged out to render all WooCommerce sections in the Editor
		if ( $is_editor ) {
			$current_user = wp_get_current_user()->ID;
			wp_set_current_user( 0 );
		}

		$this->add_render_hooks();

		// Render the checkout form in the Editor even if the current cart is empty
		if ( $is_editor ) {
			add_filter( 'woocommerce_checkout_redirect_empty_cart', '__return_false' );
		}

		echo do_shortcode( '[woocommerce_checkout]' );

		if ( $is_editor ) {
			remove_filter( 'woocommerce_checkout_redirect_empty_cart', '__return_false' );
		}

		$this->remove_render_hooks();

		// Restore to logged-in user after widget is rendered
		if ( $is_editor ) {
			wp_set_current_user( $current_user );
		}
	}
}
