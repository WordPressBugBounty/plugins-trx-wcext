<?php
namespace TrxWcext\Core\Modules\Widgets\Cart;

use TrxWcext\Plugin;
use TrxWcext\Core\Api\Elementor\BaseWidget as BaseElementorWidget;

use Elementor\Controls_Manager;
use Elementor\Icons_Manager;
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

class CartElementorWidget extends BaseElementorWidget {

	/**
	 * Retrieve widget name.
	 *
	 * @since 1.0
	 * @access public
	 *
	 * @return string Widget name.
	 */
	public function get_name() {
		return 'trx-wcext-cart';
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
		return __( 'Cart', 'trx-wcext' );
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
		return [ 'cart', 'woocommerce', 'product', 'e-commerce', 'shop' ];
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
		return 'eicon-cart-light trx-wcext-elementor-widget-icon';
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
		return array( 'wc-cart', 'selectWoo' );
	}

	/**
	 * Get style dependencies.
	 * 
	 * @return array  List of style dependencies
	 */
	public function get_style_depends() {
		return array( 'select2' );	//'widget-woocommerce-cart'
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
		$this->register_content_display_options_controls();

		// Style Tab
		$this->register_style_common_sections_controls();
		$this->register_style_common_buttons_controls();
		// $this->register_style_common_fields_controls();
		$this->register_style_common_headings_controls();
		$this->register_style_order_summary_wrapper_controls();
		$this->register_style_order_summary_headings_controls();
		$this->register_style_order_summary_items_controls();
		$this->register_style_order_summary_footer_controls();
		$this->register_style_coupon_form_controls();
		$this->register_style_cart_totals_controls();
		$this->register_style_shipment_controls();
		$this->register_style_cross_sells_controls();
	}

	/*-----------------------------------------------------------------------------------*/
	/*	TAB CONTENT
	/*-----------------------------------------------------------------------------------*/

	protected function register_content_general_controls() {

		$this->start_controls_section(
			'cart_section',
			[
				'label' => __( 'General', 'trx-wcext' ),
			]
		);

		$this->add_control(
			'cart_layout',
			[
				'label' => esc_html__( 'Layout', 'trx-wcext' ),
				'type' => Controls_Manager::SELECT,
				'options' => [
					'1' => esc_html__( 'One column', 'trx-wcext' ),
					'2' => esc_html__( 'Two columns', 'trx-wcext' ),
				],
				'default' => '1',
				'prefix_class' => 'trx-wcext-cart-columns-',
			]
		);

		$this->add_responsive_control(
			'cart_layout_gap',
			array(
				'label'      => __( 'Gap', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'default'    => array(
					'size' => '',
					'unit' => 'px',
				),
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-cart-wrapper' => 'gap: {{SIZE}}{{UNIT}}',
				)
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
					'{{WRAPPER}}.trx-wcext-cart-columns-2 .trx-wcext-cart-column-1' => 'flex-basis: calc( 100% - {{SIZE}}{{UNIT}} );',
					'{{WRAPPER}}.trx-wcext-cart-columns-2 .trx-wcext-cart-column-2' => 'flex-basis: {{SIZE}}{{UNIT}};',
				),
				'condition' => array(
					'cart_layout' => '2'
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
				'prefix_class' => 'trx-wcext-cart-col2-sticky-',
				'condition' => [
					'cart_layout' => '2'
				],
			]
		);

		$this->add_control(
			'right_col_sticky_offset',
			[
				'label' => esc_html__( 'Top Offset (px)', 'trx-wcext' ),
				'description' => esc_html__( 'Top offset (in pixels) for the sticky right column', 'trx-wcext' ),
				'type' => Controls_Manager::NUMBER,
				// 'frontend_available' => true,
				'condition' => [
					'cart_layout' => '2',
					'right_col_sticky' => 'yes'
				],
				'selectors' => [
					'{{WRAPPER}}.trx-wcext-cart-columns-2.trx-wcext-cart-col2-sticky-yes .trx-wcext-cart-column-2 .trx-wcext-cart-column-inner' => 'top: {{VALUE}}px;',
				]
			]
		);

		$this->end_controls_section();
	}

	protected function register_content_display_options_controls() {

		$this->start_controls_section(
			'cart_display_options_section',
			[
				'label' => __( 'Display Options', 'trx-wcext' ),
			]
		);

		$this->add_control(
			'show_thumb_on_mobile',
			[
				'label' => esc_html__( 'Show Thumbnails on Small Screen', 'trx-wcext' ),
				'description' => esc_html__( 'WooCommerce hide a product thumbnails on small screen by default', 'trx-wcext' ),
				'type' => Controls_Manager::SWITCHER,
				'labels' => [
					'on' => esc_html__( 'Yes', 'trx-wcext' ),
					'off' => esc_html__( 'No', 'trx-wcext' ),
				],
				'prefix_class' => 'trx-wcext-cart-show-thumbs-on-mobile-'
			]
		);

		$this->add_control(
			'show_coupon',
			[
				'label' => esc_html__( 'Show Coupon', 'trx-wcext' ),
				'description' => esc_html__( 'Allow the customer to apply a coupon', 'trx-wcext' ),
				'type' => Controls_Manager::SWITCHER,
				'labels' => [
					'on' => esc_html__( 'Yes', 'trx-wcext' ),
					'off' => esc_html__( 'No', 'trx-wcext' ),
				],
			]
		);

		$this->add_control(
			'cross_sells_heading',
			[
				'label' => esc_html__( 'Cross-Sells', 'trx-wcext' ),
				'type' => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'cross_sells_hide',
			[
				'label' => esc_html__( 'Hide Cross-Sells', 'trx-wcext' ),
				'description' => esc_html__( 'Hide the cross-sells products block in the cart', 'trx-wcext' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Yes', 'trx-wcext' ),
				'label_off' => esc_html__( 'No', 'trx-wcext' ),
				'default' => '',
			]
		);

		$this->add_control(
			'cross_sells_title',
			[
				'label' => esc_html__( 'Cross-Sells Heading', 'trx-wcext' ),
				'description' => esc_html__( 'Replace the cross-sells block heading. Leave empty to use the default WooCommerce text.', 'trx-wcext' ),
				'type' => Controls_Manager::TEXT,
				'default' => '',
				'placeholder' => esc_html__( 'You may be interested in…', 'trx-wcext' ),
				'label_block' => true,
				'condition' => [
					'cross_sells_hide!' => 'yes',
				],
			]
		);

		$this->add_control(
			'cross_sells_products_number',
			[
				'label' => esc_html__( 'Cross-Sells Products Number', 'trx-wcext' ),
				'description' => esc_html__( 'Maximum number of products displayed in the cross-sells block. Leave empty to use the default.', 'trx-wcext' ),
				'type' => Controls_Manager::NUMBER,
				'min' => 0,
				'default' => '',
				'condition' => [
					'cross_sells_hide!' => 'yes',
				],
			]
		);

		$this->add_responsive_control(
			'cross_sells_columns',
			[
				'label' => esc_html__( 'Cross-Sells Columns', 'trx-wcext' ),
				'description' => esc_html__( 'Number of columns in the cross-sells products grid', 'trx-wcext' ),
				'type' => Controls_Manager::NUMBER,
				'min' => 1,
				'max' => 6,
				'default' => '',
				'condition' => [
					'cross_sells_hide!' => 'yes',
				],
				// The value is also read by PHP (the 'woocommerce_cross_sells_columns' filter),
				// so it must not be treated as a pure style control: Elementor keeps style
				// controls out of the widget settings in the frontend requests and the value
				// would silently fall back to the WooCommerce default
				'render_type' => 'template',
				'selectors' => [
					'{{WRAPPER}} .cross-sells ul.products' => '--trx-wcext-cross-sells-columns: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'empty_cart_settings_heading',
			[
				'label' => esc_html__( 'Empty Cart', 'trx-wcext' ),
				'type' => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'empty_cart_template_enable',
			[
				'label' => esc_html__( 'Own template for empty cart', 'trx-wcext' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Yes', 'trx-wcext' ),
				'label_off' => esc_html__( 'No', 'trx-wcext' ),
				'default' => '',
				'render_type' => 'template',
				'prefix_class' => 'trx-wcext-cart-empty-template-',
			]
		);

		$this->add_control(
			'empty_cart_template_description',
			[
				'raw' => sprintf(
					/* translators: 1: Saved templates link opening tag, 2: Link closing tag. */
					esc_html__( 'Replaces the default WooCommerce Empty Cart screen with a custom template. (Don’t have one? Head over to %1$sSaved Templates%2$s)', 'trx-wcext' ),
					sprintf( '<a href="%s" target="_blank">', admin_url( 'edit.php?post_type=elementor_library&tabs_group=library#add_new' ) ),
					'</a>'
				),
				'type' => Controls_Manager::RAW_HTML,
				'content_classes' => 'elementor-descriptor elementor-descriptor-subtle',
				'condition' => [
					'empty_cart_template_enable' => 'yes',
				],
			]
		);

		$this->add_control(
			'empty_cart_template',
			[
				'label'       => __( 'Choose Template', 'trx-wcext' ),
				'type'        => 'trx-wcext-query',
				'label_block' => false,
				'multiple'    => false,
				'query_type'  => 'templates-section',
				'condition'   => [
					'empty_cart_template_enable' => 'yes',
				],
				'render_type' => 'template',
			]
		);

		$this->add_control(
			'empty_cart_template_edit',
			[
				'raw' => sprintf( '<a href="#" target="_blank" class="elementor-button trx-wcext-edit-template-button" data-template-field-name="empty_cart_template" style="margin-top:0px;"><i class="eicon-pencil"></i> %s</a>', esc_html__( 'Edit Template', 'trx-wcext' ) ),
				'type' => \Elementor\Controls_Manager::RAW_HTML,
				'content_classes' => 'trx-wcext-edit-template-wrapper',
				'condition' => [
					'empty_cart_template_enable' => 'yes',
				],
			]
		);

		$this->end_controls_section();
	}

	/*-----------------------------------------------------------------------------------*/
	/*	TAB STYLE
	/*-----------------------------------------------------------------------------------*/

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
				'selector' => '{{WRAPPER}} .trx-wcext-cart-section',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'        => 'sections_border',
				'label'       => __( 'Border', 'trx-wcext' ),
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => '{{WRAPPER}} .trx-wcext-cart-section',
			)
		);

		$this->add_responsive_control(
			'sections_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-cart-section' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}; overflow: hidden;',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'sections_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-cart-section',
			)
		);

		$this->add_responsive_control(
			'sections_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-cart-section' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'sections_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-cart-section' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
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
				'selector'  => '{{WRAPPER}} .trx-wcext-cart-section .button'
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
				'selector' => '{{WRAPPER}} .trx-wcext-cart-section .button',
			)
		);

		$this->add_control(
			'buttons_text_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-cart-section .button' => 'color: {{VALUE}}'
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
				'selector'    => '{{WRAPPER}} .trx-wcext-cart-section .button'
			)
		);

		$this->add_responsive_control(
			'buttons_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-cart-section .button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				)
			)
		);

		$this->add_responsive_control(
			'buttons_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-cart-section .button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				)
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'      => 'buttons_box_shadow',
				'selector'  => '{{WRAPPER}} .trx-wcext-cart-section .button'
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
				'selector' => '{{WRAPPER}} .trx-wcext-cart-section .button:hover',
			)
		);

		$this->add_control(
			'buttons_text_color_hover',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-cart-section .button:hover' => 'color: {{VALUE}}',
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
					'{{WRAPPER}} .trx-wcext-cart-section .button:hover' => 'border-color: {{VALUE}}',
				)
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'      => 'buttons_box_shadow_hover',
				'selector'  => '{{WRAPPER}} .trx-wcext-cart-section .button:hover'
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
				'selector'  => '{{WRAPPER}} .trx-wcext-cart-section input[type="text"]'
							// . ',{{WRAPPER}} .trx-wcext-cart-section input[type="email"]'
							// . ',{{WRAPPER}} .trx-wcext-cart-section input[type="url"]'
							// . ',{{WRAPPER}} .trx-wcext-cart-section input[type="tel"]'
							// . ',{{WRAPPER}} .trx-wcext-cart-section input[type="password"]'
							// . ',{{WRAPPER}} .trx-wcext-cart-section textarea'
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
				'selector' => '{{WRAPPER}} .trx-wcext-cart-section input[type="text"]',
			)
		);

		$this->add_control(
			'fields_text_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-cart-section input[type="text"]' => 'color: {{VALUE}}'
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
					'{{WRAPPER}} .trx-wcext-cart-section input[type="text"]::placeholder' => 'color: {{VALUE}}'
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
				'selector'    => '{{WRAPPER}} .trx-wcext-cart-section input[type="text"]'
			)
		);

		$this->add_responsive_control(
			'fields_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-cart-section input[type="text"]' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				)
			)
		);

		$this->add_responsive_control(
			'fields_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-cart-section input[type="text"]' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				)
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'      => 'fields_box_shadow',
				'selector'  => '{{WRAPPER}} .trx-wcext-cart-section input[type="text"]'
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
				'selector' => '{{WRAPPER}} .trx-wcext-cart-section input[type="text"]:focus',
			)
		);

		$this->add_control(
			'fields_text_color_focus',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-cart-section input[type="text"]:focus' => 'color: {{VALUE}}',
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
					'{{WRAPPER}} .trx-wcext-cart-section input[type="text"]:focus::placeholder' => 'color: {{VALUE}}'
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
					'{{WRAPPER}} .trx-wcext-cart-section input[type="text"]:focus' => 'border-color: {{VALUE}}',
				)
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'      => 'fields_box_shadow_focus',
				'selector'  => '{{WRAPPER}} .trx-wcext-cart-section input[type="text"]:focus'
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	/**
	 * Register common headings controls in the Style tab
	 */
	protected function register_style_common_headings_controls() {

		$this->start_controls_section(
			'headings_style_section',
			array(
				'label'     => __( 'Headings', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE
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
				'selector'  => '{{WRAPPER}} .shop_table th'
			)
		);

		$this->add_control(
			'headings_text_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .shop_table th' => 'color: {{VALUE}}'
				)
			)
		);

		$this->add_group_control(
			Group_Control_Text_Stroke::get_type(),
			[
				'name'      => 'headings_text_stroke',
				'selector'  => '{{WRAPPER}} .shop_table th',
			]
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			array(
				'name'      => 'headings_text_shadow',
				'selector'  => '{{WRAPPER}} .shop_table th'
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Register order summary wrapper controls in the Style tab
	 */
	protected function register_style_order_summary_wrapper_controls() {

		$this->start_controls_section(
			'order_summary_wrapper_style_section',
			array(
				'label' => __( 'Order Summary Wrapper', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'order_summary_wrapper_bg',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-table',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'        => 'order_summary_wrapper_border',
				'label'       => __( 'Border', 'trx-wcext' ),
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => '{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-table',
			)
		);

		$this->add_responsive_control(
			'order_summary_wrapper_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-table' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}; overflow: hidden;',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'order_summary_wrapper_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-table',
			)
		);

		$this->add_responsive_control(
			'order_summary_wrapper_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-table' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'order_summary_wrapper_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-table' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Register order summary headings controls in the Style tab
	 */
	protected function register_style_order_summary_headings_controls() {

		$this->start_controls_section(
			'order_summary_headings_style_section',
			array(
				'label'     => __( 'Order Summary Headings', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'      => 'order_summary_typography_headings',
				'label'     => __( 'Typography', 'trx-wcext' ),
				'global'    => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
				'selector'  => '{{WRAPPER}} table.cart thead th'
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'order_summary_bg_headings',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} table.cart thead tr',
			)
		);

		$this->add_control(
			'order_summary_text_color_headings',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} table.cart thead th' => 'color: {{VALUE}}'
				)
			)
		);

		$this->add_group_control(
			Group_Control_Text_Stroke::get_type(),
			[
				'name'      => 'order_summary_text_stroke_headings',
				'selector'  => '{{WRAPPER}} table.cart thead th',
			]
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			array(
				'name'      => 'order_summary_text_shadow_headings',
				'selector'  => '{{WRAPPER}} table.cart thead th'
			)
		);

		$this->add_responsive_control(
			'order_summary_padding_headings',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} table.cart thead th' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				)
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Register order summary items controls in the Style tab
	 */
	protected function register_style_order_summary_items_controls() {

		$this->start_controls_section(
			'order_summary_items_style_section',
			array(
				'label'     => __( 'Order Summary Items', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE
			)
		);

		$this->start_controls_tabs( 'order_summary_items_style_tabs' );

		$this->start_controls_tab(
			'order_summary_items_style_tab_common',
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
				'selector'  => '{{WRAPPER}} table.cart th, {{WRAPPER}} table.cart td a, {{WRAPPER}} table.cart td span, {{WRAPPER}} table.cart input.qty'
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'order_summary_items_bg',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} table.cart tr',
			)
		);

		$this->add_control(
			'order_summary_items_text_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} table.cart th, {{WRAPPER}} table.cart td a, {{WRAPPER}} table.cart td span, {{WRAPPER}} table.cart input.qty' => 'color: {{VALUE}}'
				)
			)
		);

		$this->add_group_control(
			Group_Control_Text_Stroke::get_type(),
			[
				'name'      => 'order_summary_text_stroke',
				'selector'  => '{{WRAPPER}} table.cart th, {{WRAPPER}} table.cart td a, {{WRAPPER}} table.cart td span, {{WRAPPER}} table.cart input.qty',
			]
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			array(
				'name'      => 'order_summary_text_shadow',
				'selector'  => '{{WRAPPER}} table.cart th, {{WRAPPER}} table.cart td a, {{WRAPPER}} table.cart td span, {{WRAPPER}} table.cart input.qty'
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
			'order_summary_rows_gap',
			array(
				'label'      => __( 'Rows Gap', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'default'    => array(
					'size' => '',
					'unit' => 'px',
				),
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} table.cart' => '--trx-wcext-cart-order-summary-rows-gap: {{SIZE}}{{UNIT}}',
				),
			)
		);

		$this->add_responsive_control(
			'order_summary_rows_delimiter_width',
			array(
				'label'      => __( 'Delimiter Width', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'default'    => array(
					'size' => '',
					'unit' => 'px',
				),
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'(desktop){{WRAPPER}} table.cart tbody td' => 'border-top-width: {{SIZE}}{{UNIT}};',
					'(tablet){{WRAPPER}} table.cart tbody td' => 'border-top-width: 0;',
					'(tablet){{WRAPPER}} table.cart tbody tr + tr' => 'border-top-width: {{SIZE}}{{UNIT}};',
					'(mobile){{WRAPPER}} table.cart tbody td' => 'border-top-width: 0;',
					'(mobile){{WRAPPER}} table.cart tbody tr + tr' => 'border-top-width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'order_summary_rows_delimiter_color',
			array(
				'label'     => __( 'Delimiter Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} table.cart tbody td' => 'border-color: {{VALUE}};',
					'(tablet){{WRAPPER}} table.cart tbody tr + tr' => 'border-top-color: {{VALUE}};',
					'(mobile){{WRAPPER}} table.cart tbody tr + tr' => 'border-top-color: {{VALUE}};',
				)
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'order_summary_items_style_tab_remove_icon',
			array(
				'label'     => __( 'Icon', 'trx-wcext' )
			)
		);

		$this->add_control(
			'order_summary_remove_icon',
			array(
				'label'       => __( 'Icon', 'trx-wcext' ),
				'description' => __( 'Icon for the "Remove item" button. Leave empty to use the default "&times;" symbol.', 'trx-wcext' ),
				'type'        => Controls_Manager::ICONS,
				'default'     => array(
					'value'   => '',
					'library' => '',
				),
				'recommended' => array(
					'fa-solid'   => array(
						'times',
						'times-circle',
						'trash',
						'trash-alt',
						'minus-circle',
					),
					'fa-regular' => array(
						'times-circle',
						'trash-alt',
					),
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'      => 'order_summary_remove_icon_typography',
				'label'     => __( 'Typography', 'trx-wcext' ),
				'global'    => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
				'selector'  => '{{WRAPPER}} table.cart td.product-remove a.remove'
			)
		);

		$this->add_responsive_control(
			'order_summary_remove_icon_box_size',
			array(
				'label'      => __( 'Box Size', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'default'    => array(
					'size' => '',
					'unit' => 'px',
				),
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} table.cart td.product-remove a.remove' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}}; line-height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'order_summary_remove_icon_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} table.cart td.product-remove a.remove' => 'color: {{VALUE}} !important'
				)
			)
		);

		$this->add_control(
			'order_summary_remove_icon_bg_color',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} table.cart td.product-remove a.remove' => 'background-color: {{VALUE}}'
				)
			)
		);

		$this->add_control(
			'order_summary_remove_icon_hover',
			array(
				'label'     => __( 'Hover Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} table.cart td.product-remove a.remove:hover, {{WRAPPER}} table.cart td.product-remove a.remove:focus' => 'color: {{VALUE}} !important'
				)
			)
		);

		$this->add_control(
			'order_summary_remove_icon_bg_color_hover',
			array(
				'label'     => __( 'Hover Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} table.cart td.product-remove a.remove:hover, {{WRAPPER}} table.cart td.product-remove a.remove:focus' => 'background-color: {{VALUE}}'
				)
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'order_summary_items_style_tab_thumb',
			array(
				'label'     => __( 'Thumb', 'trx-wcext' )
			)
		);

		$this->add_responsive_control(
			'order_summary_thumb_width',
			array(
				'label'      => __( 'Width', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'default'    => array(
					'size' => '',
					'unit' => 'px',
				),
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} table.cart td.product-thumbnail img' => 'width: {{SIZE}}{{UNIT}}',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'order_summary_thumb_bg',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} table.cart td.product-thumbnail img',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'        => 'order_summary_thumb_border',
				'label'       => __( 'Border', 'trx-wcext' ),
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => '{{WRAPPER}} table.cart td.product-thumbnail img'
			)
		);

		$this->add_responsive_control(
			'order_summary_thumb_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} table.cart td.product-thumbnail img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				)
			)
		);

		$this->add_responsive_control(
			'order_summary_thumb_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} table.cart td.product-thumbnail img' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				)
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'      => 'order_summary_thumb_box_shadow',
				'selector'  => '{{WRAPPER}} table.cart td.product-thumbnail img'
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'order_summary_items_style_tab_product_name',
			array(
				'label'     => __( 'Product', 'trx-wcext' )
			)
		);

		// Product name styles
		$this->add_control(
			'order_summary_products_heading',
			array(
				'label'     => __( 'Product Name', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'      => 'order_summary_products_typography',
				'label'     => __( 'Typography', 'trx-wcext' ),
				'global'    => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
				'selector'  => '{{WRAPPER}} table.cart td.product-name > a'
			)
		);

		$this->add_control(
			'order_summary_products_text_color',
			array(
				'label'     => __( 'Link Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} table.cart td.product-name > a' => 'color: {{VALUE}}'
				)
			)
		);

		$this->add_control(
			'order_summary_products_text_color_hover',
			array(
				'label'     => __( 'Hover Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} table.cart td.product-name > a:hover, {{WRAPPER}} table.cart td.product-name > a:focus' => 'color: {{VALUE}}'
				)
			)
		);

		// Variations styles
		$this->add_control(
			'order_summary_variations_heading',
			array(
				'label'     => __( 'Variations', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'      => 'order_summary_variations_typography',
				'label'     => __( 'Typography', 'trx-wcext' ),
				'global'    => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
				'selector'  => '{{WRAPPER}} table.cart td.product-name dl.variation'
			)
		);

		$this->add_control(
			'order_summary_variations_text_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} table.cart td.product-name dl.variation' => 'color: {{VALUE}}'
				)
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'order_summary_items_style_tab_quantity',
			array(
				'label'     => __( 'Qty', 'trx-wcext' )
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'      => 'order_summary_qty_typography',
				'label'     => __( 'Typography', 'trx-wcext' ),
				'global'    => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
				'selector'  => '{{WRAPPER}} table.cart td.product-quantity input.qty'
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'order_summary_qty_bg',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} table.cart td.product-quantity input.qty',
			)
		);

		$this->add_control(
			'order_summary_qty_text_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} table.cart td.product-quantity input.qty' => 'color: {{VALUE}}'
				)
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'        => 'order_summary_qty_border',
				'label'       => __( 'Border', 'trx-wcext' ),
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => '{{WRAPPER}} table.cart td.product-quantity input.qty'
			)
		);

		$this->add_responsive_control(
			'order_summary_qty_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} table.cart td.product-quantity input.qty' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				)
			)
		);

		$this->add_responsive_control(
			'order_summary_qty_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} table.cart td.product-quantity input.qty' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				)
			)
		);

		$this->add_responsive_control(
			'order_summary_qty_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'allowed_dimensions' => 'horizontal',
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} table.cart td.product-quantity input.qty' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				)
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'      => 'order_summary_qty_box_shadow',
				'selector'  => '{{WRAPPER}} table.cart td.product-quantity input.qty'
			)
		);

		// Quantity Inc/Dec styles
		if ( $this->is_theme_feature_active( 'quantity_with_inc_dec_buttons' ) ) {

			// Inc/Del wraper styles
			$this->add_control(
				'order_summary_qty_inc_dec_wrapper_heading',
				array(
					'label'     => __( 'Inc/Dec Wrapper', 'trx-wcext' ),
					'type'      => Controls_Manager::HEADING,
					'separator' => 'before',
				)
			);

			$this->add_responsive_control(
				'order_summary_qty_inc_dec_wrapper_gap',
				array(
					'label'      => __( 'Gap', 'trx-wcext' ),
					'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
					'selectors'  => array( 																// min-width is need to override a theme style
						'{{WRAPPER}} table.cart td.product-quantity .quantity' => 'gap: {{SIZE}}{{UNIT}};',
					),
				)
			);

			$this->add_group_control(
				Group_Control_Background::get_type(),
				array(
					'name'     => 'order_summary_qty_inc_dec_wrapper_bg',
					'label'    => __( 'Background', 'trx-wcext' ),
					'types'    => array( 'none', 'classic', 'gradient' ),
					'selector' => '{{WRAPPER}} table.cart td.product-quantity .quantity',
				)
			);

			$this->add_group_control(
				Group_Control_Border::get_type(),
				array(
					'name'        => 'order_summary_qty_inc_dec_wrapper_border',
					'label'       => __( 'Border', 'trx-wcext' ),
					'placeholder' => '1px',
					'default'     => '1px',
					'selector'    => '{{WRAPPER}} table.cart td.product-quantity .quantity'
				)
			);

			$this->add_responsive_control(
				'order_summary_qty_inc_dec_wrapper_border_radius',
				array(
					'label'      => __( 'Border Radius', 'trx-wcext' ),
					'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
					'selectors'  => array(
						'{{WRAPPER}} table.cart td.product-quantity .quantity' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					)
				)
			);

			$this->add_responsive_control(
				'order_summary_qty_inc_dec_wrapper_padding',
				array(
					'label'      => __( 'Padding', 'trx-wcext' ),
					'type'       => Controls_Manager::DIMENSIONS,
					'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
					'selectors'  => array(
						'{{WRAPPER}} table.cart td.product-quantity .quantity' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					)
				)
			);

			$this->add_group_control(
				Group_Control_Box_Shadow::get_type(),
				array(
					'name'      => 'order_summary_qty_inc_dec_wrapper_box_shadow',
					'selector'  => '{{WRAPPER}} table.cart td.product-quantity .quantity'
				)
			);

			// Inc/Dec button styles
			$this->add_control(
				'order_summary_qty_inc_dec_heading',
				array(
					'label'     => __( 'Inc/Dec Buttons', 'trx-wcext' ),
					'type'      => Controls_Manager::HEADING,
					'separator' => 'before',
				)
			);

			$this->add_responsive_control(
				'order_summary_qty_inc_dec_size',
				array(
					'label'      => __( 'Size', 'trx-wcext' ),
					'type'       => Controls_Manager::SLIDER,
					'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
					'range'      => array(
						'px' => array(
							'min' => 20,
							'max' => 100,
						),
					),
					'selectors'  => array( 														// min-width is need to override a theme style
						'{{WRAPPER}} table.cart td.product-quantity span' => 'align-self: center; min-width: {{SIZE}}{{UNIT}}; line-height: {{SIZE}}{{UNIT}}; width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
					),
				)
			);

			$this->add_group_control(
				Group_Control_Background::get_type(),
				array(
					'name'     => 'order_summary_qty_inc_dec_bg',
					'label'    => __( 'Background', 'trx-wcext' ),
					'types'    => array( 'none', 'classic', 'gradient' ),
					'selector' => '{{WRAPPER}} table.cart td.product-quantity span',
				)
			);

			$this->add_control(
				'order_summary_qty_inc_dec_text_color',
				array(
					'label'     => __( 'Color', 'trx-wcext' ),
					'type'      => Controls_Manager::COLOR,
					'default'   => '',
					'selectors' => array(
						'{{WRAPPER}} table.cart td.product-quantity span' => 'color: {{VALUE}}'
					)
				)
			);

			$this->add_group_control(
				Group_Control_Border::get_type(),
				array(
					'name'        => 'order_summary_qty_inc_dec_border',
					'label'       => __( 'Border', 'trx-wcext' ),
					'placeholder' => '1px',
					'default'     => '1px',
					'selector'    => '{{WRAPPER}} table.cart td.product-quantity span'
				)
			);

			$this->add_responsive_control(
				'order_summary_qty_inc_dec_border_radius',
				array(
					'label'      => __( 'Border Radius', 'trx-wcext' ),
					'type'       => Controls_Manager::DIMENSIONS,
					'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
					'selectors'  => array(
						'{{WRAPPER}} table.cart td.product-quantity span' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					)
				)
			);

			$this->add_responsive_control(
				'order_summary_qty_inc_dec_padding',
				array(
					'label'      => __( 'Padding', 'trx-wcext' ),
					'type'       => Controls_Manager::DIMENSIONS,
					'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
					'selectors'  => array(
						'{{WRAPPER}} table.cart td.product-quantity span' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					)
				)
			);

			$this->add_group_control(
				Group_Control_Box_Shadow::get_type(),
				array(
					'name'      => 'order_summary_qty_inc_dec_box_shadow',
					'selector'  => '{{WRAPPER}} table.cart td.product-quantity span'
				)
			);
		}

		$this->end_controls_tab();

		$this->start_controls_tab(
			'order_summary_items_style_tab_quantity_hover',
			array(
				'label'     => __( 'Qty:Hover', 'trx-wcext' )
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'order_summary_qty_bg_hover',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} table.cart td.product-quantity input.qty:hover, {{WRAPPER}} table.cart td.product-quantity input.qty:focus',
			)
		);

		$this->add_control(
			'order_summary_qty_text_color_hover',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} table.cart td.product-quantity input.qty:hover, {{WRAPPER}} table.cart td.product-quantity input.qty:focus' => 'color: {{VALUE}}'
				)
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'        => 'order_summary_qty_border_hover',
				'label'       => __( 'Border', 'trx-wcext' ),
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => '{{WRAPPER}} table.cart td.product-quantity input.qty:hover, {{WRAPPER}} table.cart td.product-quantity input.qty:focus'
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'      => 'order_summary_qty_box_shadow_hover',
				'selector'  => '{{WRAPPER}} table.cart td.product-quantity input.qty:hover, {{WRAPPER}} table.cart td.product-quantity input.qty:focus'
			)
		);

		// Quantity Inc/Dec styles
		if ( $this->is_theme_feature_active( 'quntity_with_inc_dec_buttons' ) ) {

			// Inc/Del wraper styles
			$this->add_control(
				'order_summary_qty_inc_dec_wrapper_heading_hover',
				array(
					'label'     => __( 'Inc/Dec Wrapper', 'trx-wcext' ),
					'type'      => Controls_Manager::HEADING,
					'separator' => 'before',
				)
			);

			$this->add_group_control(
				Group_Control_Background::get_type(),
				array(
					'name'     => 'order_summary_qty_inc_dec_wrapper_bg_hover',
					'label'    => __( 'Background', 'trx-wcext' ),
					'types'    => array( 'none', 'classic', 'gradient' ),
					'selector' => '{{WRAPPER}} table.cart td.product-quantity .quantity:hover',
				)
			);

			$this->add_group_control(
				Group_Control_Border::get_type(),
				array(
					'name'        => 'order_summary_qty_inc_dec_wrapper_border_hover',
					'label'       => __( 'Border', 'trx-wcext' ),
					'placeholder' => '1px',
					'default'     => '1px',
					'selector'    => '{{WRAPPER}} table.cart td.product-quantity .quantity:hover'
				)
			);

			$this->add_group_control(
				Group_Control_Box_Shadow::get_type(),
				array(
					'name'      => 'order_summary_qty_inc_dec_wrapper_box_shadow_hover',
					'selector'  => '{{WRAPPER}} table.cart td.product-quantity .quantity:hover'
				)
			);

			// Inc/Dec button styles
			$this->add_control(
				'order_summary_qty_inc_dec_heading_hover',
				array(
					'label'     => __( 'Inc/Dec Buttons', 'trx-wcext' ),
					'type'      => Controls_Manager::HEADING,
					'separator' => 'before',
				)
			);

			$this->add_group_control(
				Group_Control_Background::get_type(),
				array(
					'name'     => 'order_summary_qty_inc_dec_bg_hover',
					'label'    => __( 'Background', 'trx-wcext' ),
					'types'    => array( 'none', 'classic', 'gradient' ),
					'selector' => '{{WRAPPER}} table.cart td.product-quantity span:hover, {{WRAPPER}} table.cart td.product-quantity span:focus',
				)
			);

			$this->add_control(
				'order_summary_qty_inc_dec_text_color_hover',
				array(
					'label'     => __( 'Color', 'trx-wcext' ),
					'type'      => Controls_Manager::COLOR,
					'default'   => '',
					'selectors' => array(
						'{{WRAPPER}} table.cart td.product-quantity span:hover, {{WRAPPER}} table.cart td.product-quantity span:focus' => 'color: {{VALUE}}'
					)
				)
			);

			$this->add_group_control(
				Group_Control_Border::get_type(),
				array(
					'name'        => 'order_summary_qty_inc_dec_border_hover',
					'label'       => __( 'Border', 'trx-wcext' ),
					'placeholder' => '1px',
					'default'     => '1px',
					'selector'    => '{{WRAPPER}} table.cart td.product-quantity span:hover, {{WRAPPER}} table.cart td.product-quantity span:focus'
				)
			);

			$this->add_group_control(
				Group_Control_Box_Shadow::get_type(),
				array(
					'name'      => 'order_summary_qty_inc_dec_box_shadow_hover',
					'selector'  => '{{WRAPPER}} table.cart td.product-quantity span:hover, {{WRAPPER}} table.cart td.product-quantity span:focus'
				)
			);
		}

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	/**
	 * Register order summary footer controls in the Style tab
	 */
	protected function register_style_order_summary_footer_controls() {

		$this->start_controls_section(
			'order_summary_footer_style_section',
			array(
				'label'     => __( 'Order Summary Footer', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'order_summary_bg_footer',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} table.cart tbody td.actions',
			)
		);

		$this->add_responsive_control(
			'order_summary_padding_footer',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} table.cart tbody td.actions' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				)
			)
		);

		$this->add_control(
			'order_summary_footer_button_heading',
			array(
				'label'     => __( 'Button', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'      => 'order_summary_footer_button_typography',
				'label'     => __( 'Typography', 'trx-wcext' ),
				'global'    => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
				'selector'  => '{{WRAPPER}} table.cart tbody td.actions .button'
			)
		);

		$this->start_controls_tabs( 'order_summary_footer_button_style_tabs' );

		$this->start_controls_tab(
			'order_summary_footer_button_style_tab_normal',
			array(
				'label'     => __( 'Normal', 'trx-wcext' )
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'order_summary_footer_button_bg',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} table.cart tbody td.actions .button',
			)
		);

		$this->add_control(
			'order_summary_footer_button_text_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} table.cart tbody td.actions .button' => 'color: {{VALUE}}'
				)
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'        => 'order_summary_footer_button_border',
				'label'       => __( 'Border', 'trx-wcext' ),
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => '{{WRAPPER}} table.cart tbody td.actions .button'
			)
		);

		$this->add_responsive_control(
			'order_summary_footer_button_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} table.cart tbody td.actions .button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				)
			)
		);

		$this->add_responsive_control(
			'order_summary_footer_button_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} table.cart tbody td.actions .button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				)
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'      => 'order_summary_footer_button_box_shadow',
				'selector'  => '{{WRAPPER}} table.cart tbody td.actions .button'
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'order_summary_footer_button_style_tab_hover',
			array(
				'label'     => __( 'Hover', 'trx-wcext' )
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'order_summary_footer_button_bg_hover',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} table.cart tbody td.actions .button:hover',
			)
		);

		$this->add_control(
			'order_summary_footer_button_text_color_hover',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} table.cart tbody td.actions .button:hover' => 'color: {{VALUE}}',
				)
			)
		);

		$this->add_control(
			'order_summary_footer_button_border_color_hover',
			array(
				'label'     => __( 'Border Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} table.cart tbody td.actions .button:hover' => 'border-color: {{VALUE}}',
				)
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'      => 'order_summary_footer_button_box_shadow_hover',
				'selector'  => '{{WRAPPER}} table.cart tbody td.actions .button:hover'
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	/**
	 * Register coupon form controls in the Style tab
	 */
	protected function register_style_coupon_form_controls() {

		$this->start_controls_section(
			'coupon_form_style_section',
			array(
				'label' => __( 'Coupon Form', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'coupon_form_bg',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-cart-section.coupon',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'        => 'coupon_form_border',
				'label'       => __( 'Border', 'trx-wcext' ),
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => '{{WRAPPER}} .trx-wcext-cart-section.coupon',
			)
		);

		$this->add_responsive_control(
			'coupon_form_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-cart-section.coupon' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}; overflow: hidden;',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'coupon_form_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-cart-section.coupon',
			)
		);

		$this->add_responsive_control(
			'coupon_form_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-cart-section.coupon' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'coupon_form_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-cart-section.coupon' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		// Field styles
		$this->add_control(
			'coupon_form_field_heading',
			array(
				'label'     => __( 'Field', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'      => 'coupon_form_field_typography',
				'label'     => __( 'Typography', 'trx-wcext' ),
				'global'    => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
				'selector'  => '{{WRAPPER}} .trx-wcext-cart-section.coupon input[type="text"]'
			)
		);

		$this->start_controls_tabs( 'coupon_form_field_style_tabs' );

		$this->start_controls_tab(
			'coupon_form_field_style_tab_normal',
			array(
				'label'     => __( 'Normal', 'trx-wcext' )
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'coupon_form_field_bg',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-cart-section.coupon input[type="text"]',
			)
		);

		$this->add_control(
			'coupon_form_field_text_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-cart-section.coupon input[type="text"]' => 'color: {{VALUE}}'
				)
			)
		);

		$this->add_control(
			'coupon_form_field_placeholder_color',
			array(
				'label'     => __( 'Placeholder Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-cart-section.coupon input[type="text"]::placeholder' => 'color: {{VALUE}}'
				)
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'        => 'coupon_form_field_border',
				'label'       => __( 'Border', 'trx-wcext' ),
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => '{{WRAPPER}} .trx-wcext-cart-section.coupon input[type="text"]'
			)
		);

		$this->add_responsive_control(
			'coupon_form_field_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-cart-section.coupon input[type="text"]' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				)
			)
		);

		$this->add_responsive_control(
			'coupon_form_field_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-cart-section.coupon input[type="text"]' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				)
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'      => 'coupon_form_field_box_shadow',
				'selector'  => '{{WRAPPER}} .trx-wcext-cart-section.coupon input[type="text"]'
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'coupon_form_field_style_tab_focus',
			array(
				'label'     => __( 'Focus', 'trx-wcext' )
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'coupon_form_field_bg_focus',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-cart-section.coupon input[type="text"]:focus',
			)
		);

		$this->add_control(
			'coupon_form_field_text_color_focus',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-cart-section.coupon input[type="text"]:focus' => 'color: {{VALUE}}',
				)
			)
		);

		$this->add_control(
			'coupon_form_field_placeholder_color_focus',
			array(
				'label'     => __( 'Placeholder Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-cart-section.coupon input[type="text"]:focus::placeholder' => 'color: {{VALUE}}'
				)
			)
		);

		$this->add_control(
			'coupon_form_field_border_color_focus',
			array(
				'label'     => __( 'Border Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-cart-section.coupon input[type="text"]:focus' => 'border-color: {{VALUE}}',
				)
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'      => 'coupon_form_field_box_shadow_focus',
				'selector'  => '{{WRAPPER}} .trx-wcext-cart-section.coupon input[type="text"]:focus'
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		// Button styles
		$this->add_control(
			'coupon_form_button_heading',
			array(
				'label'     => __( 'Button', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'      => 'coupon_form_button_typography',
				'label'     => __( 'Typography', 'trx-wcext' ),
				'global'    => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
				'selector'  => '{{WRAPPER}} .trx-wcext-cart-section.coupon .button'
			)
		);

		$this->start_controls_tabs( 'coupon_form_button_style_tabs' );

		$this->start_controls_tab(
			'coupon_form_button_style_tab_normal',
			array(
				'label'     => __( 'Normal', 'trx-wcext' )
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'coupon_form_button_bg',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-cart-section.coupon .button',
			)
		);

		$this->add_control(
			'coupon_form_button_text_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-cart-section.coupon .button' => 'color: {{VALUE}}'
				)
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'        => 'coupon_form_button_border',
				'label'       => __( 'Border', 'trx-wcext' ),
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => '{{WRAPPER}} .trx-wcext-cart-section.coupon .button'
			)
		);

		$this->add_responsive_control(
			'coupon_form_button_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-cart-section.coupon .button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				)
			)
		);

		$this->add_responsive_control(
			'coupon_form_button_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-cart-section.coupon .button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				)
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'      => 'coupon_form_button_box_shadow',
				'selector'  => '{{WRAPPER}} .trx-wcext-cart-section.coupon .button'
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'coupon_form_button_style_tab_hover',
			array(
				'label'     => __( 'Hover', 'trx-wcext' )
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'coupon_form_button_bg_hover',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-cart-section.coupon .button:hover',
			)
		);

		$this->add_control(
			'coupon_form_button_text_color_hover',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-cart-section.coupon .button:hover' => 'color: {{VALUE}}',
				)
			)
		);

		$this->add_control(
			'coupon_form_button_border_color_hover',
			array(
				'label'     => __( 'Border Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-cart-section.coupon .button:hover' => 'border-color: {{VALUE}}',
				)
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'      => 'coupon_form_button_box_shadow_hover',
				'selector'  => '{{WRAPPER}} .trx-wcext-cart-section.coupon .button:hover'
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_control(
			'coupon_form_error_notice_heading',
			array(
				'label'     => __( 'Error Notice', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'      => 'coupon_form_error_notice_typography',
				'label'     => __( 'Typography', 'trx-wcext' ),
				'global'    => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
				'selector'  => '{{WRAPPER}} .trx-wcext-cart-section.coupon .coupon-error-notice'
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'coupon_form_error_notice_bg',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-cart-section.coupon .coupon-error-notice',
			)
		);

		$this->add_control(
			'coupon_form_error_notice_text_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-cart-section.coupon .coupon-error-notice' => 'color: {{VALUE}}'
				)
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'        => 'coupon_form_error_notice_border',
				'label'       => __( 'Border', 'trx-wcext' ),
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => '{{WRAPPER}} .trx-wcext-cart-section.coupon .coupon-error-notice'
			)
		);

		$this->add_responsive_control(
			'coupon_form_error_notice_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-cart-section.coupon .coupon-error-notice' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				)
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'      => 'coupon_form_error_notice_box_shadow',
				'selector'  => '{{WRAPPER}} .trx-wcext-cart-section.coupon .coupon-error-notice'
			)
		);

		$this->add_responsive_control(
			'coupon_form_error_notice_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-cart-section.coupon .coupon-error-notice' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				)
			)
		);

		$this->add_responsive_control(
			'coupon_form_error_notice_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-cart-section.coupon .coupon-error-notice' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				)
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Return a Cart Totals fields selector
	 * 
	 * @param string $state  The state of the field: normal (or empty) | :focus
	 * 
	 * @return string  Selector for all Cart Totals fields in the checkout form
	 */
	private function cart_totals_fields_selectors( $state = '' ) {
		if ( $state == 'normal' ) {
			$state = '';
		}
		return  '{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals input[type="text"]' . $state
			. ', {{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals select' . $state
			. ', {{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals .select2-container span.select2-selection' . $state
			. ( strpos( $state, ':focus' ) !== false ? ', {{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals .select2-container--open span.select2-selection' : '' );
	}

	/**
	 * Return a Cart Totals radio selector
	 * 
	 * @param string $state  The state of the field: normal (or empty) | :focus
	 * 
	 * @return string  Selector for all Cart Totals radio
	 */
	private function cart_totals_radio_selectors( $state = '' ) {
		if ( $state == 'normal' ) {
			$state = '';
		}
		$selectors = '';
		if ( $this->is_theme_feature_active( 'radio_input_with_before_element' ) ) {
			$selectors .= ( ! empty( $selectors ) ? ', ' : '' ) . '{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals input[type="radio"].shipping_method' . $state . ':before';
		}
		if ( $this->is_theme_feature_active( 'radio_label_with_before_element' ) ) {
			$selectors .= ( ! empty( $selectors ) ? ', ' : '' ) . '{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals input[type="radio"].shipping_method' . $state . ' + label:before';
		}
		if ( ! $this->is_theme_feature_active( 'radio_input_with_before_element' ) && ! $this->is_theme_feature_active( 'radio_label_with_before_element' ) ) {
			$selectors .= ( ! empty( $selectors ) ? ', ' : '' ) . '{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals input[type="radio"].shipping_method' . $state;
		}
		return $selectors;
	}

	/**
	 * Register cart totals controls in the Style tab
	 */
	protected function register_style_cart_totals_controls() {

		$this->start_controls_section(
			'cart_totals_style_section',
			array(
				'label' => __( 'Cart Totals', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'cart_totals_align',
			array(
				'label'        => __( 'Alignment', 'trx-wcext' ),
				'type'         => Controls_Manager::CHOOSE,
				'options'      => array(
					'left'   => array( 'title' => __( 'Left',   'trx-wcext' ), 'icon' => 'eicon-text-align-left'   ),
					'right'  => array( 'title' => __( 'Right',  'trx-wcext' ), 'icon' => 'eicon-text-align-right'  ),
				),
				'selectors'    => array(
					'{{WRAPPER}} .woocommerce .cart-collaterals .cart_totals td[data-title]' => 'text-align: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'cart_totals_bg',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'        => 'cart_totals_border',
				'label'       => __( 'Border', 'trx-wcext' ),
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => '{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals',
			)
		);

		$this->add_responsive_control(
			'cart_totals_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}; overflow: hidden;',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'cart_totals_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals',
			)
		);

		$this->add_responsive_control(
			'cart_totals_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'cart_totals_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->start_controls_tabs( 'cart_totals_items_style_tabs' );

		$this->start_controls_tab(
			'cart_totals_items_style_tab_title',
			array(
				'label'     => __( 'Title', 'trx-wcext' )
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'      => 'cart_totals_title_typography',
				'label'     => __( 'Typography', 'trx-wcext' ),
				'global'    => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
				'selector'  => '{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals h2'
			)
		);

		$this->add_control(
			'cart_totals_title_text_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals h2' => 'color: {{VALUE}}'
				)
			)
		);

		$this->add_group_control(
			Group_Control_Text_Stroke::get_type(),
			[
				'name'      => 'cart_totals_title_text_stroke',
				'selector'  => '{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals h2',
			]
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			array(
				'name'      => 'cart_totals_title_text_shadow',
				'selector'  => '{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals h2'
			)
		);

		$this->add_responsive_control(
			'cart_totals_title_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals h2' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				)
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'cart_totals_items_style_tab_common',
			array(
				'label'     => __( 'Items', 'trx-wcext' )
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'      => 'cart_totals_items_typography',
				'label'     => __( 'Typography', 'trx-wcext' ),
				'global'    => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
				'selector'  => '{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals td'
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'cart_totals_items_bg',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals tr',
			)
		);

		$this->add_control(
			'cart_totals_items_text_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals td'
					. ', {{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals td label' => 'color: {{VALUE}}'
				)
			)
		);

		$this->add_group_control(
			Group_Control_Text_Stroke::get_type(),
			[
				'name'      => 'cart_totals_items_text_stroke',
				'selector'  => '{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals td',
			]
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			array(
				'name'      => 'cart_totals_items_text_shadow',
				'selector'  => '{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals td'
			)
		);

		// Delimiter styles
		$this->add_control(
			'cart_totals_items_delimiter_heading',
			array(
				'label'     => __( 'Delimiter', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_responsive_control(
			'cart_totals_rows_gap',
			array(
				'label'      => __( 'Rows Gap', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'default'    => array(
					'size' => '',
					'unit' => 'px',
				),
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals' => '--trx-wcext-cart-totals-rows-gap: {{SIZE}}{{UNIT}}',
				),
			)
		);

		$this->add_responsive_control(
			'cart_totals_rows_delimiter_width',
			array(
				'label'      => __( 'Delimiter Width', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'default'    => array(
					'size' => '',
					'unit' => 'px',
				),
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals table.shop_table tr:not(:first-child) th'
					. ',{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals table.shop_table tr:not(:first-child) td' => 'border-top-width: {{SIZE}}{{UNIT}}',
				),
			)
		);

		$this->add_control(
			'cart_totals_rows_delimiter_color',
			array(
				'label'     => __( 'Delimiter Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals table.shop_table tr:not(:first-child) th'
					. ',{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals table.shop_table tr:not(:first-child) td' => 'border-color: {{VALUE}}'
				)
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'cart_totals_price_style_tab_common',
			array(
				'label'     => __( 'Price', 'trx-wcext' )
			)
		);

		// Subtotal
		$this->add_control(
			'cart_totals_price_subtotal_heading',
			array(
				'label'     => __( 'Subtotal', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'      => 'cart_totals_price_subtotal_typography',
				'label'     => __( 'Typography', 'trx-wcext' ),
				'global'    => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
				'selector'  => '{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals tr.cart-subtotal .amount'
			)
		);

		$this->add_control(
			'cart_totals_price_subtotal_text_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals tr.cart-subtotal .amount' => 'color: {{VALUE}}'
				)
			)
		);

		// Total
		$this->add_control(
			'cart_totals_price_total_heading',
			array(
				'label'     => __( 'Total', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'      => 'cart_totals_price_total_typography',
				'label'     => __( 'Typography', 'trx-wcext' ),
				'global'    => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
				'selector'  => '{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals tr.order-total .amount'
			)
		);

		$this->add_control(
			'cart_totals_price_total_text_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals tr.order-total .amount' => 'color: {{VALUE}}'
				)
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'cart_totals_items_style_tab_headings',
			array(
				'label'     => __( 'Headings', 'trx-wcext' )
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'      => 'cart_totals_headings_typography',
				'label'     => __( 'Typography', 'trx-wcext' ),
				'global'    => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
				'selector'  => '{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals table.shop_table th'
			)
		);

		$this->add_control(
			'cart_totals_headings_text_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals table.shop_table th' => 'color: {{VALUE}}'
				)
			)
		);

		$this->add_group_control(
			Group_Control_Text_Stroke::get_type(),
			[
				'name'      => 'cart_totals_headings_text_stroke',
				'selector'  => '{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals table.shop_table th',
			]
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			array(
				'name'      => 'cart_totals_headings_text_shadow',
				'selector'  => '{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals table.shop_table th'
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		// Button styles -------------------------
		$this->add_control(
			'cart_totals_button_heading',
			array(
				'label'     => __( 'Button', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'      => 'cart_totals_button_typography',
				'label'     => __( 'Typography', 'trx-wcext' ),
				'global'    => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
				'selector'  => '{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals .button'
			)
		);

		$this->start_controls_tabs( 'cart_totals_button_style_tabs' );

		$this->start_controls_tab(
			'cart_totals_button_style_tab_normal',
			array(
				'label'     => __( 'Normal', 'trx-wcext' )
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'cart_totals_button_bg',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals .button',
			)
		);

		$this->add_control(
			'cart_totals_button_text_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals .button' => 'color: {{VALUE}}'
				)
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'        => 'cart_totals_button_border',
				'label'       => __( 'Border', 'trx-wcext' ),
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => '{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals .button'
			)
		);

		$this->add_responsive_control(
			'cart_totals_button_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals .button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				)
			)
		);

		$this->add_responsive_control(
			'cart_totals_button_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals .button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				)
			)
		);

		$this->add_responsive_control(
			'cart_totals_button_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals .button' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				)
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'      => 'cart_totals_button_box_shadow',
				'selector'  => '{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals .button'
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'cart_totals_button_style_tab_hover',
			array(
				'label'     => __( 'Hover', 'trx-wcext' )
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'cart_totals_button_bg_hover',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals .button:hover'
							. ', {{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals .button:focus',
			)
		);

		$this->add_control(
			'cart_totals_button_text_color_hover',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
						'{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals .button:hover'
					. ', {{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals .button:focus' => 'color: {{VALUE}}',
				)
			)
		);

		$this->add_control(
			'cart_totals_button_border_color_hover',
			array(
				'label'     => __( 'Border Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
						'{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals .button:hover'
					. ', {{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals .button:focus' => 'border-color: {{VALUE}}',
				)
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'      => 'cart_totals_button_box_shadow_hover',
				'selector'  => '{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals .button:hover'
							. ', {{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals .button:focus'
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	/**
	 * Register shipment controls in the Style tab
	 */
	protected function register_style_shipment_controls() {

		$this->start_controls_section(
			'shipment_style_section',
			array(
				'label' => __( 'Shipment', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		// Radio buttons styles ------
		$this->add_control(
			'cart_totals_radio_heading',
			array(
				'label'     => __( 'Shipping Method Radio Buttons', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->start_controls_tabs( 'cart_totals_radio_style_tabs' );

		$this->start_controls_tab(
			'cart_totals_radio_style_tab_normal',
			array(
				'label'     => __( 'Normal', 'trx-wcext' )
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'      => 'cart_totals_radio_labels_typography',
				'label'     => __( 'Typography', 'trx-wcext' ),
				'global'    => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
				'selector'  => '{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals input[type="radio"].shipping_method + label'
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'cart_totals_radio_bg',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => $this->cart_totals_radio_selectors()
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'        => 'cart_totals_radio_border',
				'label'       => __( 'Border', 'trx-wcext' ),
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => $this->cart_totals_radio_selectors()
			)
		);

		$this->add_responsive_control(
			'cart_totals_radio_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					$this->cart_totals_radio_selectors() => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				)
			)
		);

		$this->add_responsive_control(
			'cart_totals_radio_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					$this->cart_totals_radio_selectors() => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				)
			)
		);

		$this->add_responsive_control(
			'cart_totals_radio_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					$this->cart_totals_radio_selectors() => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				)
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'      => 'cart_totals_radio_box_shadow',
				'selector'  => $this->cart_totals_radio_selectors()
			)
		);

		$this->add_control(
			'cart_totals_radio_labels_text_color',
			array(
				'label'     => __( 'Label Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals input[type="radio"].shipping_method + label' => 'color: {{VALUE}}'
				)
			)
		);

		$this->add_responsive_control(
			'labels_padding',
			array(
				'label'      => __( 'Label Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals input[type="radio"].shipping_method + label' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				)
			)
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			array(
				'name'      => 'cart_totals_radio_labels_text_shadow',
				'selector'  => '{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals input[type="radio"].shipping_method + label'
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'cart_totals_radio_style_tab_focus',
			array(
				'label'     => __( 'Focus', 'trx-wcext' )
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'cart_totals_radio_bg_focus',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => $this->cart_totals_radio_selectors( ':focus' )
			)
		);

		$this->add_control(
			'cart_totals_radio_border_color_focus',
			array(
				'label'     => __( 'Border Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					$this->cart_totals_radio_selectors( ':focus' ) => 'border-color: {{VALUE}}',
				)
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'      => 'cart_totals_radio_box_shadow_focus',
				'selector'  => $this->cart_totals_radio_selectors( ':focus' )
			)
		);

		$this->add_control(
			'cart_totals_radio_labels_text_color_focus',
			array(
				'label'     => __( 'Label Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals input[type="radio"].shipping_method:focus + label' => 'color: {{VALUE}}'
				)
			)
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			array(
				'name'      => 'cart_totals_radio_labels_text_shadow_focus',
				'selector'  => '{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals input[type="radio"].shipping_method:focus + label'
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'cart_totals_radio_style_tab_checked',
			array(
				'label'     => __( 'Checked', 'trx-wcext' )
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'cart_totals_radio_bg_checked',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => $this->cart_totals_radio_selectors( ':checked' )
			)
		);

		$this->add_control(
			'cart_totals_radio_border_color_checked',
			array(
				'label'     => __( 'Border Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					$this->cart_totals_radio_selectors( ':checked' ) => 'border-color: {{VALUE}}',
				)
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'      => 'cart_totals_radio_box_shadow_checked',
				'selector'  => $this->cart_totals_radio_selectors( ':checked' )
			)
		);

		$this->add_control(
			'cart_totals_radio_labels_text_color_checked',
			array(
				'label'     => __( 'Label Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals input[type="radio"].shipping_method:checked + label' => 'color: {{VALUE}}'
				)
			)
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			array(
				'name'      => 'cart_totals_radio_labels_text_shadow_checked',
				'selector'  => '{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals input[type="radio"].shipping_method:checked + label'
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		// Link "Change Address" styles -----------------
		$this->add_control(
			'cart_totals_chg_address_heading',
			array(
				'label'     => __( 'Link "Change Address"', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->start_controls_tabs( 'cart_totals_chg_address_style_tabs' );

		$this->start_controls_tab(
			'cart_totals_chg_address_style_tab_normal',
			array(
				'label'     => __( 'Normal', 'trx-wcext' )
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'      => 'cart_totals_chg_address_typography',
				'label'     => __( 'Typography', 'trx-wcext' ),
				'global'    => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
				'selector'  => '{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals .shipping-calculator-button'
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'cart_totals_chg_address_bg',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals .shipping-calculator-button',
			)
		);

		$this->add_control(
			'cart_totals_chg_address_text_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals .shipping-calculator-button' => 'color: {{VALUE}}'
				)
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'        => 'cart_totals_chg_address_border',
				'label'       => __( 'Border', 'trx-wcext' ),
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => '{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals .shipping-calculator-button'
			)
		);

		$this->add_responsive_control(
			'cart_totals_chg_address_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals .shipping-calculator-button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				)
			)
		);

		$this->add_responsive_control(
			'cart_totals_chg_address_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals .shipping-calculator-button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				)
			)
		);

		$this->add_responsive_control(
			'cart_totals_chg_address_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals .shipping-calculator-button' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				)
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'      => 'cart_totals_chg_address_box_shadow',
				'selector'  => '{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals .shipping-calculator-button'
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'cart_totals_chg_address_style_tab_hover',
			array(
				'label'     => __( 'Hover', 'trx-wcext' )
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'      => 'cart_totals_chg_address_typography_hover',
				'label'     => __( 'Typography', 'trx-wcext' ),
				'global'    => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
				'selector'  => '{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals .shipping-calculator-button:hover'
							. ', {{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals .shipping-calculator-button:focus',
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'cart_totals_chg_address_bg_hover',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals .shipping-calculator-button:hover'
							. ', {{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals .shipping-calculator-button:focus',
			)
		);

		$this->add_control(
			'cart_totals_chg_address_text_color_hover',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
						'{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals .shipping-calculator-button:hover'
					. ', {{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals .shipping-calculator-button:focus' => 'color: {{VALUE}}',
				)
			)
		);

		$this->add_control(
			'cart_totals_chg_address_border_color_hover',
			array(
				'label'     => __( 'Border Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
						'{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals .shipping-calculator-button:hover'
					. ', {{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals .shipping-calculator-button:focus' => 'border-color: {{VALUE}}',
				)
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'      => 'cart_totals_chg_address_box_shadow_hover',
				'selector'  => '{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals .shipping-calculator-button:hover'
							. ', {{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals .shipping-calculator-button:focus'
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		// Field styles --------------------------------------
		$this->add_control(
			'cart_totals_field_heading',
			array(
				'label'     => __( 'Fields', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_responsive_control(
			'cart_totals_shipment_align',
			array(
				'label'        => __( 'Alignment', 'trx-wcext' ),
				'type'         => Controls_Manager::CHOOSE,
				'options'      => array(
					'left'   => array( 'title' => __( 'Left',   'trx-wcext' ), 'icon' => 'eicon-text-align-left'   ),
					'right'  => array( 'title' => __( 'Right',  'trx-wcext' ), 'icon' => 'eicon-text-align-right'  ),
				),
				'selectors'    => array(
					'{{WRAPPER}} .woocommerce .cart-collaterals .cart_totals td[data-title] .shipping-calculator-form' => 'text-align: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'      => 'cart_totals_field_typography',
				'label'     => __( 'Typography', 'trx-wcext' ),
				'global'    => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
				'selector'  => $this->cart_totals_fields_selectors()
			)
		);

		$this->start_controls_tabs( 'cart_totals_field_style_tabs' );

		$this->start_controls_tab(
			'cart_totals_field_style_tab_normal',
			array(
				'label'     => __( 'Normal', 'trx-wcext' )
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'cart_totals_field_bg',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => $this->cart_totals_fields_selectors()
			)
		);

		$this->add_control(
			'cart_totals_field_text_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					$this->cart_totals_fields_selectors() => 'color: {{VALUE}}'
				)
			)
		);

		$this->add_control(
			'cart_totals_field_placeholder_color',
			array(
				'label'     => __( 'Placeholder Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					$this->cart_totals_fields_selectors( '::placeholder' ) => 'color: {{VALUE}}'
				)
			)
		);

		$this->add_control(
			'cart_totals_field_label_color',
			array(
				'label'     => __( 'Label Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals td .shipping-calculator-form label' => 'color: {{VALUE}}'
				)
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'        => 'cart_totals_field_border',
				'label'       => __( 'Border', 'trx-wcext' ),
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => $this->cart_totals_fields_selectors()
			)
		);

		$this->add_responsive_control(
			'cart_totals_field_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					$this->cart_totals_fields_selectors() => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				)
			)
		);

		$this->add_responsive_control(
			'cart_totals_field_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					$this->cart_totals_fields_selectors() => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				)
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'      => 'cart_totals_field_box_shadow',
				'selector'  => $this->cart_totals_fields_selectors()
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'cart_totals_field_style_tab_focus',
			array(
				'label'     => __( 'Focus', 'trx-wcext' )
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'cart_totals_field_bg_focus',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => $this->cart_totals_fields_selectors( ':focus' ),
			)
		);

		$this->add_control(
			'cart_totals_field_text_color_focus',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					$this->cart_totals_fields_selectors( ':focus' ) => 'color: {{VALUE}}',
				)
			)
		);

		$this->add_control(
			'cart_totals_field_placeholder_color_focus',
			array(
				'label'     => __( 'Placeholder Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					$this->cart_totals_fields_selectors( ':focus::placeholder' ) => 'color: {{VALUE}}'
				)
			)
		);

		$this->add_control(
			'cart_totals_field_border_color_focus',
			array(
				'label'     => __( 'Border Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					$this->cart_totals_fields_selectors( ':focus' ) => 'border-color: {{VALUE}}',
				)
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'      => 'cart_totals_field_box_shadow_focus',
				'selector'  => $this->cart_totals_fields_selectors( ':focus' )
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		// Button "Update" styles --------------
		$this->add_control(
			'cart_totals_button_update_heading',
			array(
				'label'     => __( 'Button "Update"', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'      => 'cart_totals_button_update_typography',
				'label'     => __( 'Typography', 'trx-wcext' ),
				'global'    => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
				'selector'  => '{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals .shipping-calculator-form .button'
			)
		);

		$this->start_controls_tabs( 'cart_totals_button_update_style_tabs' );

		$this->start_controls_tab(
			'cart_totals_button_update_style_tab_normal',
			array(
				'label'     => __( 'Normal', 'trx-wcext' )
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'cart_totals_button_update_bg',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals .shipping-calculator-form .button',
			)
		);

		$this->add_control(
			'cart_totals_button_update_text_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals .shipping-calculator-form .button' => 'color: {{VALUE}}'
				)
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'        => 'cart_totals_button_update_border',
				'label'       => __( 'Border', 'trx-wcext' ),
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => '{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals .shipping-calculator-form .button'
			)
		);

		$this->add_responsive_control(
			'cart_totals_button_update_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals .shipping-calculator-form .button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				)
			)
		);

		$this->add_responsive_control(
			'cart_totals_button_update_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals .shipping-calculator-form .button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				)
			)
		);

		$this->add_responsive_control(
			'cart_totals_button_update_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals .shipping-calculator-form .button' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				)
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'      => 'cart_totals_button_update_box_shadow',
				'selector'  => '{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals .shipping-calculator-form .button'
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'cart_totals_button_update_style_tab_hover',
			array(
				'label'     => __( 'Hover', 'trx-wcext' )
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'cart_totals_button_update_bg_hover',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals .shipping-calculator-form .button:hover'
							. ', {{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals .shipping-calculator-form .button:focus',
			)
		);

		$this->add_control(
			'cart_totals_button_update_text_color_hover',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
						'{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals .shipping-calculator-form .button:hover'
					. ', {{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals .shipping-calculator-form .button:focus' => 'color: {{VALUE}}',
				)
			)
		);

		$this->add_control(
			'cart_totals_button_update_border_color_hover',
			array(
				'label'     => __( 'Border Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
						'{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals .shipping-calculator-form .button:hover'
					. ', {{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals .shipping-calculator-form .button:focus' => 'border-color: {{VALUE}}',
				)
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'      => 'cart_totals_button_update_box_shadow_hover',
				'selector'  => '{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals .shipping-calculator-form .button:hover'
							. ', {{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals .shipping-calculator-form .button:focus'
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	/**
	 * Register cross-sells controls in the Style tab
	 */
	protected function register_style_cross_sells_controls() {

		$heading      = '{{WRAPPER}} .trx-wcext-cart-section.trx-wcext-cart-totals .cross-sells > h2';
		$products_ul  = '{{WRAPPER}} .cross-sells ul.products';
		$product      = '{{WRAPPER}} .cross-sells ul.products li.product';

		$this->start_controls_section(
			'cross_sells_style_section',
			array(
				'label'     => __( 'Cross-Sells', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'cross_sells_hide!' => 'yes',
				),
			)
		);

		/*------------------------------------*\
			Heading
		\*------------------------------------*/
		$this->add_control(
			'cross_sells_heading_heading',
			array(
				'label' => __( 'Heading', 'trx-wcext' ),
				'type'  => Controls_Manager::HEADING,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'cross_sells_heading_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'global'   => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
				'selector' => $heading,
			)
		);

		$this->add_control(
			'cross_sells_heading_text_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					$heading => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'cross_sells_heading_bg',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => $heading,
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'        => 'cross_sells_heading_border',
				'label'       => __( 'Border', 'trx-wcext' ),
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => $heading,
			)
		);

		$this->add_responsive_control(
			'cross_sells_heading_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					$heading => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'cross_sells_heading_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					$heading => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'cross_sells_heading_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					$heading => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		/*------------------------------------*\
			Products (ul.products)
		\*------------------------------------*/
		$this->add_control(
			'cross_sells_products_heading',
			array(
				'label'     => __( 'Products', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_responsive_control(
			'cross_sells_products_column_gap',
			array(
				'label'      => __( 'Columns Gap', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					$products_ul => 'column-gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'cross_sells_products_row_gap',
			array(
				'label'      => __( 'Rows Gap', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					$products_ul => 'row-gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->start_controls_tabs( 'cross_sells_products_style_tabs' );

		/*--- Image ---*/
		$this->start_controls_tab(
			'cross_sells_products_tab_image',
			array(
				'label' => __( 'Image', 'trx-wcext' ),
			)
		);

		$this->add_responsive_control(
			'cross_sells_image_width',
			array(
				'label'      => __( 'Width', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'%'  => array(
						'min' => 0,
						'max' => 100,
					),
					'px' => array(
						'min' => 0,
						'max' => 1000,
					),
				),
				'selectors'  => array(
					$product . ' img' => 'width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'cross_sells_image_bg',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => $product . ' img',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'        => 'cross_sells_image_border',
				'label'       => __( 'Border', 'trx-wcext' ),
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => $product . ' img',
			)
		);

		$this->add_responsive_control(
			'cross_sells_image_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					$product . ' img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'cross_sells_image_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					$product . ' img' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'cross_sells_image_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					$product . ' img' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'cross_sells_image_box_shadow',
				'selector' => $product . ' img',
			)
		);

		$this->end_controls_tab();

		/*--- Title ---*/
		$this->start_controls_tab(
			'cross_sells_products_tab_title',
			array(
				'label' => __( 'Title', 'trx-wcext' ),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'cross_sells_title_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'global'   => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
				'selector' => $product . ' .woocommerce-loop-product__title',
			)
		);

		$this->add_control(
			'cross_sells_title_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					$product . ' .woocommerce-loop-product__title' => 'color: {{VALUE}}',
					$product . ' .woocommerce-loop-product__title > a' => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_control(
			'cross_sells_title_color_hover',
			array(
				'label'     => __( 'Hover Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					$product . ' a:hover .woocommerce-loop-product__title, ' . $product . ' a:focus .woocommerce-loop-product__title' => 'color: {{VALUE}}',
					$product . ' .woocommerce-loop-product__title > a:hover, ' . $product . ' .woocommerce-loop-product__title > a:focus' => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_responsive_control(
			'cross_sells_title_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					$product . ' .woocommerce-loop-product__title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_tab();

		/*--- Rating ---*/
		$this->start_controls_tab(
			'cross_sells_products_tab_rating',
			array(
				'label' => __( 'Rating', 'trx-wcext' ),
			)
		);

		$this->add_responsive_control(
			'cross_sells_rating_size',
			array(
				'label'      => __( 'Size', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em', 'rem', 'custom' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 50,
					),
				),
				'selectors'  => array(
					$product . ' .star-rating' => 'font-size: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'cross_sells_rating_color',
			array(
				'label'     => __( 'Stars Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					$product . ' .star-rating span::before' => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_control(
			'cross_sells_rating_empty_color',
			array(
				'label'     => __( 'Empty Stars Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					$product . ' .star-rating::before' => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_responsive_control(
			'cross_sells_rating_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					$product . ' .star-rating' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_tab();

		/*--- Price ---*/
		$this->start_controls_tab(
			'cross_sells_products_tab_price',
			array(
				'label' => __( 'Price', 'trx-wcext' ),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'cross_sells_price_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'global'   => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
				'selector' => $product . ' .price',
			)
		);

		$this->add_control(
			'cross_sells_price_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					$product . ' .price' => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_control(
			'cross_sells_price_del_color',
			array(
				'label'     => __( 'Original Price Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					$product . ' .price del' => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_responsive_control(
			'cross_sells_price_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					$product . ' .price' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_tab();

		/*--- Add to Cart button ---*/
		$this->start_controls_tab(
			'cross_sells_products_tab_button',
			array(
				'label' => __( 'Button', 'trx-wcext' ),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'cross_sells_button_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'global'   => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
				'selector' => $product . ' a.button',
			)
		);

		// Normal state
		$this->add_control(
			'cross_sells_button_normal_heading',
			array(
				'label'     => __( 'Normal', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'cross_sells_button_bg',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => $product . ' a.button',
			)
		);

		$this->add_control(
			'cross_sells_button_text_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					$product . ' a.button' => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'        => 'cross_sells_button_border',
				'label'       => __( 'Border', 'trx-wcext' ),
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => $product . ' a.button',
			)
		);

		$this->add_responsive_control(
			'cross_sells_button_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					$product . ' a.button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'cross_sells_button_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					$product . ' a.button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'cross_sells_button_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					$product . ' a.button' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'      => 'cross_sells_button_box_shadow',
				'selector'  => $product . ' a.button'
			)
		);

		// Hover state
		$this->add_control(
			'cross_sells_button_hover_heading',
			array(
				'label'     => __( 'Hover', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'cross_sells_button_bg_hover',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => $product . ' a.button:hover, ' . $product . ' a.button:focus',
			)
		);

		$this->add_control(
			'cross_sells_button_text_color_hover',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					$product . ' a.button:hover, ' . $product . ' a.button:focus' => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_control(
			'cross_sells_button_border_color_hover',
			array(
				'label'     => __( 'Border Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					$product . ' a.button:hover, ' . $product . ' a.button:focus' => 'border-color: {{VALUE}}',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'      => 'cross_sells_button_box_shadow_hover',
				'selector'  => $product . ' a.button:hover, ' . $product . ' a.button:focus',
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	/*-----------------------------------------------------------------------------------*/
	/*	RENDER
	/*-----------------------------------------------------------------------------------*/

	/**
	 * Check if an Elementor template has been selected to display the empty cart notification
	 *
	 * @since 3.7.0
	 * @return boolean
	 */
	protected function has_empty_cart_template() {
		$empty_cart_template = $this->get_settings_for_display( 'empty_cart_template_enable' ) == 'yes' ? $this->get_settings_for_display( 'empty_cart_template' ) : 0;
		return (int)$empty_cart_template > 0;
	}

	/**
	 * Disable coupon on cart page
	 * 
	 * @param boolean $enabled Current enabled state
	 * 
	 * @return boolean Modified enabled state
	 */
	public function hide_coupon_on_cart( $enabled ) {
		return is_cart() ? false : $enabled;
	}

	/**
	 * Disable coupon field on cart page while rendering our widget
	 */
	public function disable_cart_coupon() {
		add_filter( 'woocommerce_coupons_enabled', [ $this, 'cart_coupon_return_false' ], 90 );
	}

	/**
	 * Enable coupon field on cart page while rendering our widget
	 */
	public function enable_cart_coupon() {
		remove_filter( 'woocommerce_coupons_enabled', [ $this, 'cart_coupon_return_false' ], 90 );
	}

	/**
	 * Return false for coupons enabled
	 * 
	 * @return boolean Always false
	 */
	public function cart_coupon_return_false() {
		return false;
	}

	/**
	 * Set the number of columns for the cross-sells products grid from the widget setting.
	 *
	 * @hook filter 'woocommerce_cross_sells_columns'
	 *
	 * @param int $columns Default columns count.
	 *
	 * @return int Modified columns count.
	 */
	public function set_cross_sells_columns( $columns ) {
		$selected = (int) $this->get_settings_for_display( 'cross_sells_columns' );
		return $selected > 0 ? $selected : $columns;
	}

	/**
	 * Set the maximum number of cross-sells products to display from the widget setting.
	 *
	 * @hook filter 'woocommerce_cross_sells_total'
	 *
	 * @param int $limit Default products limit.
	 *
	 * @return int Modified products limit.
	 */
	public function set_cross_sells_total( $limit ) {
		$number = (int) $this->get_settings_for_display( 'cross_sells_products_number' );
		return $number > 0 ? $number : $limit;
	}

	/**
	 * Replace the cross-sells block heading with the value from the widget setting.
	 *
	 * @hook filter 'woocommerce_product_cross_sells_products_heading'
	 *
	 * @param string $heading Default heading text.
	 *
	 * @return string Modified heading text.
	 */
	public function set_cross_sells_heading( $heading ) {
		$custom = $this->get_settings_for_display( 'cross_sells_title' );
		return $custom !== '' ? $custom : $heading;
	}

	/**
	 * Replace the default "&times;" symbol inside the cart item "Remove" link
	 * with the icon selected in the widget settings.
	 *
	 * @hook filter 'woocommerce_cart_item_remove_link'
	 *
	 * @param string $link_html Remove link HTML.
	 *
	 * @return string Modified link HTML.
	 */
	public function set_cart_item_remove_icon( $link_html ) {
		$icon = $this->get_settings_for_display( 'order_summary_remove_icon' );
		if ( ! empty( $icon['value'] ) ) {
			ob_start();
			Icons_Manager::render_icon( $icon, array( 'aria-hidden' => 'true', 'fill' => 'currentColor' ) );
			$icon_html = ob_get_clean();
			if ( ! empty( $icon_html ) ) {
				// Swap the link's inner content (the default "&times;") for the icon markup.
				$link_html = preg_replace_callback(
					'/(<a\\b[^>]*>).*?(<\\/a>)/s',
					function ( $matches ) use ( $icon_html ) {
						return $matches[1] . $icon_html . $matches[2];
					},
					$link_html
				);
			}
		}
		return $link_html;
	}

	/**
	 * Check if need to render a coupon section? The coupon section is rendered if the WooCommerce setting is enabled and the setting "Coupon Display" is not set to 'no'
	 *
	 * @return boolean
	 */
	private function need_render_coupon() {
		$settings = $this->get_settings_for_display();
		return $settings['show_coupon'] == 'yes' && wc_coupons_enabled();
	}

	/**
	 * Render Woocommerce Cart Coupon Form.
	 */
	private function render_coupon_form() {
		$settings = $this->get_settings_for_display();
		$button_classes = [ 'button', 'trx-wcext-apply-coupon' ];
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
		<div class="coupon shop_table trx-wcext-cart-section">
			<div class="form-row coupon-wrapper">
				<div class="coupon-field">
					<input type="text" name="coupon_code" class="input-text" id="coupon_code" value="" placeholder="<?php echo esc_attr__( 'Coupon code', 'trx-wcext' ); ?>" />
				</div>
				<div class="coupon-button">
					<button <?php $this->print_render_attribute_string( 'button_coupon' ); ?> value="<?php echo esc_attr__( 'Apply coupon', 'trx-wcext' ); ?>"><?php echo esc_html__( 'Apply coupon', 'trx-wcext' ); ?></button>
				</div>
				<?php do_action( 'woocommerce_cart_coupon' ); ?>
			</div>
		</div>
		<?php
	}

	/**
	 * Output a wrapper before the cart and open the first column
	 * 
	 * @hook action 'woocommerce_before_cart'
	 */
	public function woocommerce_before_cart() {
		?>
		<div class="trx-wcext-cart-wrapper">
			<div class="trx-wcext-cart-column trx-wcext-cart-column-1">
		<?php
	}

	/**
	 * Output a wrapper before the cart table
	 * 
	 * @hook action 'woocommerce_before_cart_table'
	 */
	public function woocommerce_before_cart_table() {
		$section_classes = [ 'trx-wcext-cart-table', 'trx-wcext-cart-section' ];

		if ( ! $this->need_render_coupon() ) {
			$section_classes[] = 'trx-wcext-cart-section-without-coupon';
		}

		$this->add_render_attribute(
			'cart_table_wrapper', [
				'class' => $section_classes,
			]
		);
		?>
		<div <?php $this->print_render_attribute_string( 'cart_table_wrapper' ); ?>>
		<?php
	}

	/**
	 * Close the cart table wrapper and render the coupon form if needed
	 * 
	 * @hook action 'woocommerce_after_cart_table'
	 */
	public function woocommerce_after_cart_table() {
		?>
		</div>
		<div class="trx-wcext-clearfix"></div>
		<?php
		if ( $this->need_render_coupon() ) {
			$this->render_coupon_form();
		}
	}

	/**
	 * Close the first column and open the second column of the cart
	 * 
	 * @hook action 'woocommerce_before_cart_collaterals'
	 */
	public function woocommerce_before_cart_collaterals() {
		?>
		</div>
		<div class="trx-wcext-cart-column trx-wcext-cart-column-2">
			<div class="trx-wcext-cart-column-inner">
				<div class="trx-wcext-cart-totals trx-wcext-cart-section">
		<?php
	}

	/**
	 * Close the cart wrapper
	 * 
	 * @hook action 'woocommerce_after_cart'
	 */
	public function woocommerce_after_cart() {
		?>
					</div>
				</div>
			</div>
		</div>
		<?php
	}

	/**
	 * Add actions & filters before displaying our widget.
	 */
	public function add_render_hooks() {
		add_action( 'woocommerce_before_cart', [ $this, 'woocommerce_before_cart' ] );
		add_action( 'woocommerce_after_cart_table', [ $this, 'woocommerce_after_cart_table' ] );
		add_action( 'woocommerce_before_cart_table', [ $this, 'woocommerce_before_cart_table' ] );
		add_action( 'woocommerce_before_cart_collaterals', [ $this, 'woocommerce_before_cart_collaterals' ] );
		add_action( 'woocommerce_after_cart', [ $this, 'woocommerce_after_cart' ] );

		add_action( 'woocommerce_cart_contents', [ $this, 'disable_cart_coupon' ] );
		add_action( 'woocommerce_after_cart_contents', [ $this, 'enable_cart_coupon' ] );

		add_filter( 'woocommerce_cart_item_remove_link', [ $this, 'set_cart_item_remove_icon' ] );

		if ( $this->get_settings_for_display( 'cross_sells_hide' ) == 'yes' ) {
			// Prevent WooCommerce from rendering the cross-sells block.
			remove_action( 'woocommerce_cart_collaterals', 'woocommerce_cross_sell_display' );
		} else {
			add_filter( 'woocommerce_cross_sells_columns', [ $this, 'set_cross_sells_columns' ] );
			add_filter( 'woocommerce_cross_sells_total', [ $this, 'set_cross_sells_total' ] );
			add_filter( 'woocommerce_product_cross_sells_products_heading', [ $this, 'set_cross_sells_heading' ] );
		}

		// add_filter( 'woocommerce_coupons_enabled', [ $this, 'hide_coupon_on_cart' ] );

		if ( $this->has_empty_cart_template() ) {
			remove_action( 'woocommerce_cart_is_empty', 'wc_empty_cart_message', 10 );
		}

		// add_filter( 'woocommerce_get_cart_url', [ $this, 'woocommerce_get_cart_url' ] );

		// add_filter( 'gettext', [ $this, 'filter_gettext' ], 20, 3 );

		// Remove cross-sells in cart.
		// remove_action( 'woocommerce_cart_collaterals', 'woocommerce_cross_sell_display' );
	}

	/**
	 * Remove Render Hooks
	 *
	 * Remove actions & filters after displaying our widget.
	 *
	 * @since 3.7.0
	 */
	public function remove_render_hooks() {
		remove_action( 'woocommerce_before_cart', [ $this, 'woocommerce_before_cart' ] );
		remove_action( 'woocommerce_after_cart_table', [ $this, 'woocommerce_after_cart_table' ] );
		remove_action( 'woocommerce_before_cart_table', [ $this, 'woocommerce_before_cart_table' ] );
		remove_action( 'woocommerce_before_cart_collaterals', [ $this, 'woocommerce_before_cart_collaterals' ] );
		remove_action( 'woocommerce_after_cart', [ $this, 'woocommerce_after_cart' ] );

		remove_action( 'woocommerce_cart_contents', [ $this, 'disable_cart_coupon' ] );
		remove_action( 'woocommerce_after_cart_contents', [ $this, 'enable_cart_coupon' ] );

		remove_filter( 'woocommerce_cart_item_remove_link', [ $this, 'set_cart_item_remove_icon' ] );

		if ( $this->get_settings_for_display( 'cross_sells_hide' ) == 'yes' ) {
			// Restore the default WooCommerce cross-sells rendering.
			add_action( 'woocommerce_cart_collaterals', 'woocommerce_cross_sell_display' );
		} else {
			remove_filter( 'woocommerce_cross_sells_columns', [ $this, 'set_cross_sells_columns' ] );
			remove_filter( 'woocommerce_cross_sells_total', [ $this, 'set_cross_sells_total' ] );
			remove_filter( 'woocommerce_product_cross_sells_products_heading', [ $this, 'set_cross_sells_heading' ] );
		}

		remove_filter( 'woocommerce_coupons_enabled', [ $this, 'hide_coupon_on_cart' ] );

		if ( $this->has_empty_cart_template() ) {
			add_action( 'woocommerce_cart_is_empty', 'wc_empty_cart_message', 10 );
		}

		// remove_action( 'woocommerce_get_cart_url', [ $this, 'woocommerce_get_cart_url' ] );
		// remove_filter( 'woocommerce_get_remove_url', [ $this, 'woocommerce_get_remove_url' ] );

		// remove_filter( 'gettext', [ $this, 'filter_gettext' ], 20 );

		// add_action( 'woocommerce_cart_collaterals', 'woocommerce_cross_sell_display' );
	}

	/**
	 * Render widget's layout
	 *
	 * @since 1.0
	 * @access protected
	 */
	public function render() {
		// Load scripts
		do_action( 'trx_wcext_action/load_scripts', 'cart' );

		// In the editor the widget HTML is generated inside the wp-admin request,
		// where WooCommerce does not initialize the frontend cart. Load it manually,
		// otherwise the [woocommerce_cart] shortcode aborts and outputs nothing.
		if ( Plugin::instance()->elementor->is_edit_mode() ) {
			Plugin::instance()->woocommerce->maybe_load_cart();
		}

		$this->add_render_hooks();

		if ( $this->has_empty_cart_template() && ( empty( WC()->cart ) || WC()->cart->get_cart_contents_count() === 0 ) ) {
			Plugin::instance()->elementor->show_template( (int)$this->get_settings_for_display( 'empty_cart_template' ) );
		} else {
			echo do_shortcode( '[woocommerce_cart]' );
		}

		$this->remove_render_hooks();
	}
}
