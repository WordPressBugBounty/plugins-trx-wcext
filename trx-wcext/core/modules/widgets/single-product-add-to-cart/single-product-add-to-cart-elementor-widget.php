<?php
namespace TrxWcext\Core\Modules\Widgets\SingleProductAddToCart;

use TrxWcext\Plugin;
use TrxWcext\Core\Api\Elementor\SingleProductBaseWidget;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Typography;
use Elementor\Core\Kits\Documents\Tabs\Global_Typography;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

class SingleProductAddToCartElementorWidget extends SingleProductBaseWidget {

	public function get_name() {
		return 'trx-wcext-single-product-add-to-cart';
	}

	public function get_title() {
		return __( 'Single Product Add to Cart', 'trx-wcext' );
	}

	public function get_icon() {
		return 'eicon-product-add-to-cart trx-wcext-elementor-widget-icon';
	}

	public function get_keywords() {
		return [ 'product', 'add to cart', 'cart', 'buy', 'woocommerce', 'single' ];
	}

	public function get_script_depends() {
		return [ 'wc-add-to-cart', 'wc-add-to-cart-variation', 'trx-wcext-woocommerce-size-guide' ];
	}

	public function get_style_depends() {
		return [ 'trx-wcext-woocommerce-size-guide' ];
	}

	protected function register_controls() {
		// Content Tab
		$this->register_content_general_controls();
		$this->register_content_display_options_controls();

		// Style Tab
		$this->register_style_quantity_controls();
		$this->register_style_button_controls();
		$this->register_style_buy_now_button_controls();
		$this->register_style_stock_availability_controls();
		$this->register_style_variations_controls();
		$this->register_style_variation_description_controls();
		$this->register_style_variation_price_controls();
		$this->register_style_variation_dropdown_controls();
		$this->register_style_swatches_color_controls();
		$this->register_style_swatches_image_controls();
		$this->register_style_swatches_button_controls();
		$this->register_style_swatches_disabled_controls();
		$this->register_style_container_controls();
	}


	/*-----------------------------------------------------------------------------------*/
	/*	TAB CONTENT
	/*-----------------------------------------------------------------------------------*/

	protected function register_content_general_controls() {

		$this->start_controls_section(
			'content_section',
			array(
				'label' => __( 'General', 'trx-wcext' ),
			)
		);

		$this->register_preview_product_control();

		$this->add_control(
			'button_text',
			array(
				'label'       => __( 'Button Text', 'trx-wcext' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'Add to Cart', 'trx-wcext' ),
				'placeholder' => __( 'Add to Cart', 'trx-wcext' ),
				'label_block' => true,
			)
		);

		$this->add_responsive_control(
			'alignment',
			array(
				'label'     => __( 'Alignment', 'trx-wcext' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => array(
					'left'   => array(
						'title' => __( 'Left', 'trx-wcext' ),
						'icon'  => 'eicon-text-align-left',
					),
					'center' => array(
						'title' => __( 'Center', 'trx-wcext' ),
						'icon'  => 'eicon-text-align-center',
					),
					'right'  => array(
						'title' => __( 'Right', 'trx-wcext' ),
						'icon'  => 'eicon-text-align-right',
					),
				),
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .cart' => 'justify-content: {{VALUE}};',
				),
				'selectors_dictionary' => array(
					'left'   => 'flex-start',
					'center' => 'center',
					'right'  => 'flex-end',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function register_content_display_options_controls() {

		$this->start_controls_section(
			'display_options_section',
			array(
				'label' => __( 'Display Options', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'price_on_button_heading',
			array(
				'label'        => __( 'Price on Button', 'trx-wcext' ),
				'type'         => Controls_Manager::HEADING,
			)
		);

		$this->add_control(
			'show_price_on_button',
			array(
				'label'        => __( 'Show Price on Button', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'On', 'trx-wcext' ),
				'label_off'    => __( 'Off', 'trx-wcext' ),
				'return_value' => 'yes',
				'default'      => '',
			)
		);

		$this->add_control(
			'price_mask',
			array(
				'label'       => __( 'Price Mask', 'trx-wcext' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => ' - %s',
				'placeholder' => ' - %s',
				/* translators: %s: the product price. */
				'description' => __( 'Use %s as a placeholder for the price.', 'trx-wcext' ),
				'label_block' => true,
				'condition'   => array(
					'show_price_on_button' => 'yes',
				),
			)
		);

		$this->add_control(
			'variation_price_heading',
			array(
				'label'     => __( 'Variation Price', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'variation_price_html_tag',
			array(
				'label'       => __( 'HTML Tag', 'trx-wcext' ),
				'description' => __( 'Tag for the variable product price block (span.price).', 'trx-wcext' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'span',
				'options'     => Plugin::instance()->utils->get_list_title_tags( '', true ),
			)
		);

		$this->add_control(
			'buy_now_button_heading',
			array(
				'label'        => __( 'Button "Buy Now"', 'trx-wcext' ),
				'type'         => Controls_Manager::HEADING,
				'separator'     => 'before',
			)
		);

		$this->add_control(
			'enable_buy_now',
			array(
				'label'        => __( 'Add button "Buy Now"', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'On', 'trx-wcext' ),
				'label_off'    => __( 'Off', 'trx-wcext' ),
				'return_value' => 'yes',
				'default'      => '',
			)
		);

		$this->add_control(
			'buy_now_text',
			array(
				'label'       => __( 'Buy Now Button Text', 'trx-wcext' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'Buy Now', 'trx-wcext' ),
				'placeholder' => __( 'Buy Now', 'trx-wcext' ),
				'label_block' => true,
				'condition'   => array(
					'enable_buy_now' => 'yes',
				),
			)
		);

		$this->add_control(
			'image_attribute_heading',
			array(
				'label'     => __( 'Image Attribute', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'get_image_attribute_from_variations',
			array(
				'label'        => __( 'Get Image Attribute from Variations', 'trx-wcext' ),
				'description'  => __( 'For variable products: when an attribute of type "Image" is shown, replace term images with the matching variation image (when a variation uses that attribute value).', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'On', 'trx-wcext' ),
				'label_off'    => __( 'Off', 'trx-wcext' ),
				'return_value' => 'yes',
				'default'      => '',
			)
		);

		$this->add_control(
			'stock_availability_heading',
			array(
				'label'     => __( 'Stock Availability', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'hide_stock_availability',
			array(
				'label'        => __( 'Hide Stock Availability', 'trx-wcext' ),
				'description'  => __( 'Hide a product availability block (you can show it with widget "Single Product Stock")', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'On', 'trx-wcext' ),
				'label_off'    => __( 'Off', 'trx-wcext' ),
				'return_value' => 'yes',
				'default'      => '',
				'prefix_class' => 'trx-wcext-hide-stock-availability-',
			)
		);

		$this->end_controls_section();
	}


	/*-----------------------------------------------------------------------------------*/
	/*	TAB STYLE
	/*-----------------------------------------------------------------------------------*/

	protected function register_style_quantity_controls() {

		$this->start_controls_section(
			'quantity_style_section',
			array(
				'label' => __( 'Quantity', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'quantity_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart .quantity .qty',
			)
		);

		$this->start_controls_tabs( 'quantity_style_tabs' );

		// Normal
		$this->start_controls_tab(
			'quantity_style_tab_normal',
			array(
				'label' => __( 'Normal', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'quantity_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .quantity .qty' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'quantity_bg_color',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .quantity .qty' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'quantity_border',
				'label'    => __( 'Border', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart .quantity .qty',
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'quantity_box_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart .quantity .qty',
			)
		);

		$this->end_controls_tab();

		// Focus
		$this->start_controls_tab(
			'quantity_style_tab_focus',
			array(
				'label' => __( 'Focus', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'quantity_color_focus',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .quantity .qty:focus' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'quantity_bg_color_focus',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .quantity .qty:focus' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'quantity_border_focus',
				'label'    => __( 'Border', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart .quantity .qty:focus',
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'quantity_box_shadow_focus',
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart .quantity .qty:focus',
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_responsive_control(
			'quantity_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'separator'  => 'before',
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .quantity .qty' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'quantity_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .quantity .qty' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'quantity_width',
			array(
				'label'      => __( 'Width', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'range'      => array(
					'px' => array(
						'min' => 30,
						'max' => 200,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .quantity .qty' => 'width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'quantity_gap',
			array(
				'label'      => __( 'Gap to Button', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 60,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .cart:not(.variations_form)'
					. ', {{WRAPPER}} .trx-wcext-single-product-add-to-cart .woocommerce-variation-add-to-cart' => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		// Inc/Dec Buttons (only if theme supports them)
		if ( $this->is_theme_feature_active( 'quantity_with_inc_dec_buttons' ) ) {

			// Inc/Dec Wrapper
			$this->add_control(
				'qty_inc_dec_wrapper_heading',
				array(
					'label'     => __( 'Inc/Dec Wrapper', 'trx-wcext' ),
					'type'      => Controls_Manager::HEADING,
					'separator' => 'before',
				)
			);

			$this->add_responsive_control(
				'qty_inc_dec_wrapper_gap',
				array(
					'label'      => __( 'Gap', 'trx-wcext' ),
					'type'       => Controls_Manager::SLIDER,
					'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
					'selectors'  => array( 																// min-width is need to override a theme style
						'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .quantity' => 'gap: {{SIZE}}{{UNIT}};',
					),
				)
			);

			$this->add_group_control(
				Group_Control_Background::get_type(),
				array(
					'name'     => 'qty_inc_dec_wrapper_bg',
					'label'    => __( 'Background', 'trx-wcext' ),
					'types'    => array( 'none', 'classic', 'gradient' ),
					'selector' => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart .quantity',
				)
			);

			$this->add_group_control(
				Group_Control_Border::get_type(),
				array(
					'name'        => 'qty_inc_dec_wrapper_border',
					'label'       => __( 'Border', 'trx-wcext' ),
					'placeholder' => '1px',
					'default'     => '1px',
					'selector'    => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart .quantity',
				)
			);

			$this->add_responsive_control(
				'qty_inc_dec_wrapper_border_radius',
				array(
					'label'      => __( 'Border Radius', 'trx-wcext' ),
					'type'       => Controls_Manager::DIMENSIONS,
					'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
					'selectors'  => array(
						'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .quantity' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					),
				)
			);

			$this->add_responsive_control(
				'qty_inc_dec_wrapper_padding',
				array(
					'label'      => __( 'Padding', 'trx-wcext' ),
					'type'       => Controls_Manager::DIMENSIONS,
					'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
					'selectors'  => array(
						'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .quantity' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					),
				)
			);

			$this->add_group_control(
				Group_Control_Box_Shadow::get_type(),
				array(
					'name'     => 'qty_inc_dec_wrapper_box_shadow',
					'selector' => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart .quantity',
				)
			);

			// Inc/Dec Buttons — Normal / Hover tabs
			$this->add_control(
				'qty_inc_dec_heading',
				array(
					'label'     => __( 'Inc/Dec Buttons', 'trx-wcext' ),
					'type'      => Controls_Manager::HEADING,
					'separator' => 'before',
				)
			);

			$this->start_controls_tabs( 'qty_inc_dec_tabs' );

			// Normal
			$this->start_controls_tab(
				'qty_inc_dec_tab_normal',
				array(
					'label' => __( 'Normal', 'trx-wcext' ),
				)
			);

			$this->add_responsive_control(
				'qty_inc_dec_size',
				array(
					'label'      => __( 'Size', 'trx-wcext' ),
					'type'       => Controls_Manager::SLIDER,
					'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
					'range'      => array(
						'px' => array(
							'min' => 20,
							'max' => 100,
						),
					),
					'selectors'  => array( 																// min-width is need to override a theme style
						'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .quantity span' => 'align-self: center; min-width: {{SIZE}}{{UNIT}}; line-height: {{SIZE}}{{UNIT}}; width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
					),
				)
			);

			$this->add_control(
				'qty_inc_dec_color',
				array(
					'label'     => __( 'Color', 'trx-wcext' ),
					'type'      => Controls_Manager::COLOR,
					'default'   => '',
					'selectors' => array(
						'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .quantity span' => 'color: {{VALUE}};',
					),
				)
			);

			$this->add_group_control(
				Group_Control_Background::get_type(),
				array(
					'name'     => 'qty_inc_dec_bg',
					'label'    => __( 'Background', 'trx-wcext' ),
					'types'    => array( 'none', 'classic', 'gradient' ),
					'selector' => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart .quantity span',
				)
			);

			$this->add_group_control(
				Group_Control_Border::get_type(),
				array(
					'name'        => 'qty_inc_dec_border',
					'label'       => __( 'Border', 'trx-wcext' ),
					'placeholder' => '1px',
					'default'     => '1px',
					'selector'    => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart .quantity span',
				)
			);

			$this->add_responsive_control(
				'qty_inc_dec_border_radius',
				array(
					'label'      => __( 'Border Radius', 'trx-wcext' ),
					'type'       => Controls_Manager::DIMENSIONS,
					'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
					'selectors'  => array(
						'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .quantity span' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					),
				)
			);

			$this->add_responsive_control(
				'qty_inc_dec_padding',
				array(
					'label'      => __( 'Padding', 'trx-wcext' ),
					'type'       => Controls_Manager::DIMENSIONS,
					'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
					'selectors'  => array(
						'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .quantity span' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					),
				)
			);

			$this->add_group_control(
				Group_Control_Box_Shadow::get_type(),
				array(
					'name'     => 'qty_inc_dec_box_shadow',
					'selector' => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart .quantity span',
				)
			);

			$this->end_controls_tab();

			// Hover
			$this->start_controls_tab(
				'qty_inc_dec_tab_hover',
				array(
					'label' => __( 'Hover', 'trx-wcext' ),
				)
			);

			$this->add_control(
				'qty_inc_dec_color_hover',
				array(
					'label'     => __( 'Color', 'trx-wcext' ),
					'type'      => Controls_Manager::COLOR,
					'default'   => '',
					'selectors' => array(
						'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .quantity span:hover, {{WRAPPER}} .trx-wcext-single-product-add-to-cart .quantity span:focus' => 'color: {{VALUE}};',
					),
				)
			);

			$this->add_group_control(
				Group_Control_Background::get_type(),
				array(
					'name'     => 'qty_inc_dec_bg_hover',
					'label'    => __( 'Background', 'trx-wcext' ),
					'types'    => array( 'none', 'classic', 'gradient' ),
					'selector' => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart .quantity span:hover, {{WRAPPER}} .trx-wcext-single-product-add-to-cart .quantity span:focus',
				)
			);

			$this->add_group_control(
				Group_Control_Border::get_type(),
				array(
					'name'        => 'qty_inc_dec_border_hover',
					'label'       => __( 'Border', 'trx-wcext' ),
					'placeholder' => '1px',
					'default'     => '1px',
					'selector'    => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart .quantity span:hover, {{WRAPPER}} .trx-wcext-single-product-add-to-cart .quantity span:focus',
				)
			);

			$this->add_group_control(
				Group_Control_Box_Shadow::get_type(),
				array(
					'name'     => 'qty_inc_dec_box_shadow_hover',
					'selector' => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart .quantity span:hover, {{WRAPPER}} .trx-wcext-single-product-add-to-cart .quantity span:focus',
				)
			);

			$this->end_controls_tab();

			$this->end_controls_tabs();

		} // end Inc/Dec

		$this->end_controls_section();
	}

	protected function register_style_button_controls() {

		$this->start_controls_section(
			'button_style_section',
			array(
				'label' => __( 'Button', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'button_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart .single_add_to_cart_button',
			)
		);

		$this->start_controls_tabs( 'button_style_tabs' );

		// Normal state
		$this->start_controls_tab(
			'button_style_tab_normal',
			array(
				'label' => __( 'Normal', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'button_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .single_add_to_cart_button' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'button_bg',
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart .single_add_to_cart_button',
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'button_box_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart .single_add_to_cart_button',
			)
		);

		$this->end_controls_tab();

		// Hover state
		$this->start_controls_tab(
			'button_style_tab_hover',
			array(
				'label' => __( 'Hover', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'button_color_hover',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .single_add_to_cart_button:hover' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'button_bg_hover',
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart .single_add_to_cart_button:hover',
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'button_box_shadow_hover',
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart .single_add_to_cart_button:hover',
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'      => 'button_border',
				'label'     => __( 'Border', 'trx-wcext' ),
				'selector'  => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart .single_add_to_cart_button',
				'separator' => 'before',
			)
		);

		$this->add_responsive_control(
			'button_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .single_add_to_cart_button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'button_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .single_add_to_cart_button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function register_style_buy_now_button_controls() {

		$this->start_controls_section(
			'buy_now_button_style_section',
			array(
				'label'     => __( 'Buy Now Button', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'enable_buy_now' => 'yes',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'buy_now_button_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart .trx-wcext-buy-now-button',
			)
		);

		$this->start_controls_tabs( 'buy_now_button_style_tabs' );

		// Normal state
		$this->start_controls_tab(
			'buy_now_button_style_tab_normal',
			array(
				'label' => __( 'Normal', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'buy_now_button_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .trx-wcext-buy-now-button' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'buy_now_button_bg',
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart .trx-wcext-buy-now-button',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'      => 'buy_now_button_border',
				'label'     => __( 'Border', 'trx-wcext' ),
				'selector'  => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart .trx-wcext-buy-now-button',
			)
		);

		$this->add_responsive_control(
			'buy_now_button_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .trx-wcext-buy-now-button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'buy_now_button_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .trx-wcext-buy-now-button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'buy_now_button_box_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart .trx-wcext-buy-now-button',
			)
		);

		$this->end_controls_tab();

		// Hover state
		$this->start_controls_tab(
			'buy_now_button_style_tab_hover',
			array(
				'label' => __( 'Hover', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'buy_now_button_color_hover',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .trx-wcext-buy-now-button:hover' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'buy_now_button_bg_hover',
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart .trx-wcext-buy-now-button:hover',
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'buy_now_button_box_shadow_hover',
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart .trx-wcext-buy-now-button:hover',
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	protected function register_style_stock_availability_controls() {

		$this->start_controls_section(
			'stock_availability_style_section',
			array(
				'label'     => __( 'Stock Availability', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'hide_stock_availability!' => 'yes',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'stock_availability_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart p.stock',
			)
		);

		$this->start_controls_tabs( 'stock_availability_style_tabs' );

		// In Stock
		$this->start_controls_tab(
			'stock_availability_style_tab_in_stock',
			array(
				'label' => __( 'In Stock', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'stock_availability_color_in_stock',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart p.stock.in-stock' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'stock_availability_bg_in_stock',
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart p.stock.in-stock',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'      => 'stock_availability_border_in_stock',
				'label'     => __( 'Border', 'trx-wcext' ),
				'selector'  => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart p.stock.in-stock',
			)
		);

		$this->add_responsive_control(
			'stock_availability_border_radius_in_stock',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart p.stock.in-stock' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'stock_availability_box_shadow_in_stock',
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart p.stock.in-stock',
			)
		);

		$this->end_controls_tab();

		// Out of Stock
		$this->start_controls_tab(
			'stock_availability_style_tab_out_of_stock',
			array(
				'label' => __( 'Out of Stock', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'stock_availability_color_out_of_stock',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart p.stock.out-of-stock' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'stock_availability_bg_out_of_stock',
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart p.stock.out-of-stock',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'      => 'stock_availability_border_out_of_stock',
				'label'     => __( 'Border', 'trx-wcext' ),
				'selector'  => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart p.stock.out-of-stock',
			)
		);

		$this->add_responsive_control(
			'stock_availability_border_radius_out_of_stock',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart p.stock.out-of-stock' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'stock_availability_box_shadow_out_of_stock',
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart p.stock.out-of-stock',
			)
		);

		$this->end_controls_tab();

		// Available on Backorder (if enabled in WooCommerce settings)
		$this->start_controls_tab(
			'stock_availability_style_tab_available_on_backorder',
			array(
				'label' => __( 'Backorder', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'stock_availability_color_available_on_backorder',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart p.stock.available-on-backorder' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'stock_availability_bg_available_on_backorder',
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart p.stock.available-on-backorder',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'      => 'stock_availability_border_available_on_backorder',
				'label'     => __( 'Border', 'trx-wcext' ),
				'selector'  => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart p.stock.available-on-backorder',
			)
		);

		$this->add_responsive_control(
			'stock_availability_border_radius_available_on_backorder',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart p.stock.available-on-backorder' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'stock_availability_box_shadow_available_on_backorder',
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart p.stock.available-on-backorder',
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_responsive_control(
			'stock_availability_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart p.stock' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
				'separator'  => 'before',
			)
		);

		$this->add_responsive_control(
			'stock_availability_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart p.stock' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function register_style_variations_controls() {

		$this->start_controls_section(
			'variations_style_section',
			array(
				'label' => __( 'Variations', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'variations_description',
			array(
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => __( 'Controls below apply to variable product attribute selectors.', 'trx-wcext' ),
				'content_classes' => 'elementor-descriptor',
			)
		);

		$this->add_control(
			'variations_labels_as',
			array(
				'label'        => __( 'Show Labels as', 'trx-wcext' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'table',
				'options'      => array(
					'table' => __( 'Table', 'trx-wcext' ),
					'block' => __( 'Block', 'trx-wcext' ),
				),
				'prefix_class' => 'trx-wcext-variations-labels-as-',
			)
		);

		$this->add_responsive_control(
			'variations_rows_gap',
			array(
				'label'      => __( 'Rows Gap', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 40,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}}:not(.trx-wcext-variations-labels-as-block) .trx-wcext-single-product-add-to-cart .variations' => 'border-spacing: 0 {{SIZE}}{{UNIT}};',
					'{{WRAPPER}}.trx-wcext-variations-labels-as-block .trx-wcext-single-product-add-to-cart .variations tbody' => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'variations_inner_gap',
			array(
				'label'      => __( 'Inner Gap', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 100,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}}.trx-wcext-variations-labels-as-block .trx-wcext-single-product-add-to-cart .variations tr' => 'gap: {{SIZE}}{{UNIT}};',
				),
				'condition' => array(
					'variations_labels_as' => 'block',
				),
			)
		);

		$this->add_responsive_control(
			'variations_space',
			array(
				'label'      => __( 'Spacer', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 100,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .cart' => 'gap: {{SIZE}}{{UNIT}};',
				)
			)
		);

		// Labels
		$this->add_control(
			'variations_label_heading',
			array(
				'label'     => __( 'Labels', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'variations_label_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart .variations label',
			)
		);

		$this->add_control(
			'variations_label_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .variations label' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'variations_label_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}}:not(.trx-wcext-variations-labels-as-block) .trx-wcext-single-product-add-to-cart .variations th' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
				'condition' => array(
					'variations_labels_as' => 'table',
				),
			)
		);

		// Values
		$this->add_control(
			'variations_values_heading',
			array(
				'label'     => __( 'Values', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'condition' => array(
					'variations_labels_as' => 'table',
				),
			)
		);

		$this->add_responsive_control(
			'variations_values_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}}:not(.trx-wcext-variations-labels-as-block) .trx-wcext-single-product-add-to-cart .variations td' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
				'condition' => array(
					'variations_labels_as' => 'table',
				),
			)
		);

		// Clear link
		$this->add_control(
			'variations_clear_heading',
			array(
				'label'     => __( 'Clear Link', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'variations_clear_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart .variations td.value a.reset_variations',
			)
		);

		$this->start_controls_tabs( 'variations_clear_tabs' );

		// Normal
		$this->start_controls_tab(
			'variations_clear_tab_normal',
			array(
				'label' => __( 'Normal', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'variations_clear_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .variations td.value a.reset_variations' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'variations_clear_bg',
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart .variations td.value a.reset_variations',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'variations_clear_border',
				'label'    => __( 'Border', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart .variations td.value a.reset_variations',
			)
		);

		$this->add_responsive_control(
			'variations_clear_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .variations td.value a.reset_variations' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'variations_clear_box_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart .variations td.value a.reset_variations',
			)
		);

		$this->add_responsive_control(
			'variations_clear_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .variations td.value a.reset_variations' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'variations_clear_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .variations td.value a.reset_variations' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_tab();

		// Hover
		$this->start_controls_tab(
			'variations_clear_tab_hover',
			array(
				'label' => __( 'Hover', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'variations_clear_color_hover',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .variations td.value a.reset_variations:hover' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'variations_clear_bg_hover',
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart .variations td.value a.reset_variations:hover',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'variations_clear_border_hover',
				'label'    => __( 'Border', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart .variations td.value a.reset_variations:hover',
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'variations_clear_box_shadow_hover',
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart .variations td.value a.reset_variations:hover',
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	protected function register_style_variation_description_controls() {

		$this->start_controls_section(
			'variation_description_style_section',
			array(
				'label' => __( 'Variation Description', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'variation_description_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart .woocommerce-variation-description, {{WRAPPER}} .trx-wcext-single-product-add-to-cart .woocommerce-variation-description p',
			)
		);

		$this->add_control(
			'variation_description_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .woocommerce-variation-description, {{WRAPPER}} .trx-wcext-single-product-add-to-cart .woocommerce-variation-description p' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'variation_description_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .woocommerce-variation-description' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function register_style_variation_price_controls() {

		$this->start_controls_section(
			'variation_price_style_section',
			array(
				'label' => __( 'Variation Price', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'variation_price_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart .woocommerce-variation-price .price, {{WRAPPER}} .trx-wcext-single-product-add-to-cart .woocommerce-variation-price .price .amount',
			)
		);

		$this->add_control(
			'variation_price_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .woocommerce-variation-price .price' => 'color: {{VALUE}};',
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .woocommerce-variation-price .price .amount' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'variation_price_sale_color',
			array(
				'label'     => __( 'Sale Price Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .woocommerce-variation-price .price ins .amount' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'variation_price_old_color',
			array(
				'label'     => __( 'Regular (Old) Price Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .woocommerce-variation-price .price del, {{WRAPPER}} .trx-wcext-single-product-add-to-cart .woocommerce-variation-price .price del .amount' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'variation_price_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .woocommerce-variation-price' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'variation_price_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .woocommerce-variation-price' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function register_style_variation_dropdown_controls() {

		$this->start_controls_section(
			'variation_select_style_section',
			array(
				'label' => __( 'Attribute: Dropdown', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'variations_select_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart .variations select',
			)
		);

		$this->add_control(
			'variations_select_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .variations select' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'variations_select_bg_color',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .variations select' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'variations_select_border',
				'label'    => __( 'Border', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart .variations select',
			)
		);

		$this->add_responsive_control(
			'variations_select_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .variations select' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'variations_select_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .variations select' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function register_style_swatches_color_controls() {

		$this->start_controls_section(
			'swatches_color_style_section',
			array(
				'label' => __( 'Attribute: Color', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'swatches_color_size',
			array(
				'label'      => __( 'Size', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'range'      => array(
					'px' => array(
						'min' => 16,
						'max' => 80,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .trx-wcext-swatches-type-color' => '--trx-wcext-swatch-color-size: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'swatches_color_gap',
			array(
				'label'      => __( 'Gap', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 30,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .trx-wcext-swatches-type-color' => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->start_controls_tabs( 'swatches_color_tabs' );

		// Normal
		$this->start_controls_tab(
			'swatches_color_tab_normal',
			array(
				'label' => __( 'Normal', 'trx-wcext' ),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'swatches_color_border',
				'label'    => __( 'Border', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart .trx-wcext-swatch-item-color',
			)
		);

		$this->add_responsive_control(
			'swatches_color_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .trx-wcext-swatch-item-color' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .trx-wcext-swatch-item-color .trx-wcext-swatch-inner' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'swatches_color_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .trx-wcext-swatch-item-color' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'swatches_color_box_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart .trx-wcext-swatch-item-color',
			)
		);

		$this->end_controls_tab();

		// Hover
		$this->start_controls_tab(
			'swatches_color_tab_hover',
			array(
				'label' => __( 'Hover', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'swatches_color_border_color_hover',
			array(
				'label'     => __( 'Border Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .trx-wcext-swatch-item-color:hover' => 'border-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'swatches_color_box_shadow_hover',
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart .trx-wcext-swatch-item-color:hover',
			)
		);

		$this->end_controls_tab();

		// Selected
		$this->start_controls_tab(
			'swatches_color_tab_selected',
			array(
				'label' => __( 'Selected', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'swatches_color_border_color_selected',
			array(
				'label'     => __( 'Border Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .trx-wcext-swatch-item-color.selected' => 'border-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'swatches_color_box_shadow_selected',
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart .trx-wcext-swatch-item-color.selected',
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	protected function register_style_swatches_image_controls() {

		$this->start_controls_section(
			'swatches_image_style_section',
			array(
				'label' => __( 'Attribute: Image', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'swatches_image_size',
			array(
				'label'      => __( 'Size', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'range'      => array(
					'px' => array(
						'min' => 20,
						'max' => 120,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .trx-wcext-swatches-type-image' => '--trx-wcext-swatch-image-size: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'swatches_image_gap',
			array(
				'label'      => __( 'Gap', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 30,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .trx-wcext-swatches-type-image' => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->start_controls_tabs( 'swatches_image_tabs' );

		// Normal
		$this->start_controls_tab(
			'swatches_image_tab_normal',
			array(
				'label' => __( 'Normal', 'trx-wcext' ),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'swatches_image_border',
				'label'    => __( 'Border', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart .trx-wcext-swatch-item-image',
			)
		);

		$this->add_responsive_control(
			'swatches_image_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .trx-wcext-swatch-item-image' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .trx-wcext-swatch-item-image img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'swatches_image_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .trx-wcext-swatch-item-image' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'swatches_image_box_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart .trx-wcext-swatch-item-image',
			)
		);

		$this->end_controls_tab();

		// Hover
		$this->start_controls_tab(
			'swatches_image_tab_hover',
			array(
				'label' => __( 'Hover', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'swatches_image_border_color_hover',
			array(
				'label'     => __( 'Border Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .trx-wcext-swatch-item-image:hover' => 'border-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'swatches_image_box_shadow_hover',
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart .trx-wcext-swatch-item-image:hover',
			)
		);

		$this->end_controls_tab();

		// Selected
		$this->start_controls_tab(
			'swatches_image_tab_selected',
			array(
				'label' => __( 'Selected', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'swatches_image_border_color_selected',
			array(
				'label'     => __( 'Border Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .trx-wcext-swatch-item-image.selected' => 'border-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'swatches_image_box_shadow_selected',
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart .trx-wcext-swatch-item-image.selected',
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	protected function register_style_swatches_button_controls() {

		$this->start_controls_section(
			'swatches_button_style_section',
			array(
				'label' => __( 'Attribute: Button', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'swatches_button_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart .trx-wcext-swatch-item-button',
			)
		);

		$this->add_responsive_control(
			'swatches_button_gap',
			array(
				'label'      => __( 'Gap', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 30,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .trx-wcext-swatches-type-button' => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->start_controls_tabs( 'swatches_button_tabs' );

		// Normal
		$this->start_controls_tab(
			'swatches_button_tab_normal',
			array(
				'label' => __( 'Normal', 'trx-wcext' ),
			)
		);

		$this->add_responsive_control(
			'swatches_button_min_width',
			array(
				'label'      => __( 'Min Width', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 120,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .trx-wcext-swatch-item-button' => 'min-width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'swatches_button_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .trx-wcext-swatch-item-button' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'swatches_button_bg_color',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .trx-wcext-swatch-item-button' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'swatches_button_border',
				'label'    => __( 'Border', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart .trx-wcext-swatch-item-button',
			)
		);

		$this->add_responsive_control(
			'swatches_button_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .trx-wcext-swatch-item-button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'swatches_button_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .trx-wcext-swatch-item-button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'swatches_button_box_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart .trx-wcext-swatch-item-button',
			)
		);

		$this->end_controls_tab();

		// Hover
		$this->start_controls_tab(
			'swatches_button_tab_hover',
			array(
				'label' => __( 'Hover', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'swatches_button_color_hover',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .trx-wcext-swatch-item-button:hover' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'swatches_button_bg_color_hover',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .trx-wcext-swatch-item-button:hover' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'swatches_button_border_color_hover',
			array(
				'label'     => __( 'Border Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .trx-wcext-swatch-item-button:hover' => 'border-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'swatches_button_box_shadow_hover',
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart .trx-wcext-swatch-item-button:hover',
			)
		);

		$this->end_controls_tab();

		// Selected
		$this->start_controls_tab(
			'swatches_button_tab_selected',
			array(
				'label' => __( 'Selected', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'swatches_button_color_selected',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .trx-wcext-swatch-item-button.selected' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'swatches_button_bg_color_selected',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .trx-wcext-swatch-item-button.selected' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'swatches_button_border_color_selected',
			array(
				'label'     => __( 'Border Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .trx-wcext-swatch-item-button.selected' => 'border-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'swatches_button_box_shadow_selected',
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart .trx-wcext-swatch-item-button.selected',
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	protected function register_style_swatches_disabled_controls() {

		$this->start_controls_section(
			'swatches_disabled_style_section',
			array(
				'label' => __( 'Attribute: Disabled', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'swatches_disabled_opacity',
			array(
				'label'      => __( 'Opacity', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 1,
						'step' => 0.1,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .trx-wcext-swatch-item.disabled' => '--trx-wcext-swatch-disabled-opacity: {{SIZE}};',
				),
			)
		);

		$this->add_responsive_control(
			'swatches_disabled_thickness',
			array(
				'label'      => __( 'Line Thickness', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'range'      => array(
					'px' => array(
						'min' => 1,
						'max' => 10,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .trx-wcext-swatch-item.disabled' => '--trx-wcext-swatch-disabled-width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'swatches_disabled_color',
			array(
				'label'     => __( 'Line Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart .trx-wcext-swatch-item.disabled' => '--trx-wcext-swatch-disabled-color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function register_style_container_controls() {

		$this->start_controls_section(
			'container_style_section',
			array(
				'label' => __( 'Container', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'container_bg',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'container_border',
				'label'    => __( 'Border', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart',
			)
		);

		$this->add_responsive_control(
			'container_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}; overflow: hidden;',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'container_box_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-add-to-cart',
			)
		);

		$this->add_responsive_control(
			'container_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'container_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-add-to-cart' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}


	/*-----------------------------------------------------------------------------------*/
	/*	RENDER
	/*-----------------------------------------------------------------------------------*/

	protected function render_widget_content( $product ) {
		// Load scripts
		do_action( 'trx_wcext_action/load_scripts', 'single-product-add-to-cart' );

		$settings       = $this->get_settings_for_display();
		$button_text    = ! empty( $settings['button_text'] ) ? $settings['button_text'] : '';
		$enable_buy_now = ! empty( $settings['enable_buy_now'] ) && 'yes' === $settings['enable_buy_now'];
		$buy_now_text   = ! empty( $settings['buy_now_text'] ) ? $settings['buy_now_text'] : __( 'Buy Now', 'trx-wcext' );
		$show_price     = ! empty( $settings['show_price_on_button'] ) && 'yes' === $settings['show_price_on_button'];
		$price_mask     = isset( $settings['price_mask'] ) && '' !== $settings['price_mask'] ? $settings['price_mask'] : ' - %s';
		$img_attr_from_variations = ! empty( $settings['get_image_attribute_from_variations'] ) && 'yes' === $settings['get_image_attribute_from_variations'];
		$variation_price_tag      = ! empty( $settings['variation_price_html_tag'] ) ? $settings['variation_price_html_tag'] : 'span';

		$is_variable = $product instanceof \WC_Product && $product->is_type( 'variable' );

		if ( '' !== $button_text || $show_price ) {
			$button_text_callback = function ( $text ) use ( $button_text, $show_price, $price_mask, $product, $is_variable ) {
				$result = '' !== $button_text ? $button_text : $text;
				// Append price only for non-variable products at render time;
				// for variable products the price is added in JS once a variation is selected.
				if ( $show_price && $product instanceof \WC_Product && ! $is_variable ) {
					// get_price() always returns the active price (sale price if on sale,
					// regular otherwise) so we avoid parsing the rich price_html markup.
					$price = $product->get_price();
					if ( '' !== $price && function_exists( 'wc_price' ) ) {
						$price_text = trim( wp_strip_all_tags( wc_price( $price ) ) );
						if ( '' !== $price_text ) {
							$result .= sprintf( $price_mask, $price_text );
						}
					}
				}
				return $result;
			};
			add_filter( 'woocommerce_product_single_add_to_cart_text', $button_text_callback, 10, 1 );
		}

		if ( $enable_buy_now ) {
			$checkout_url     = function_exists( 'wc_get_checkout_url' ) ? wc_get_checkout_url() : '';
			$buy_now_callback = function () use ( $buy_now_text, $checkout_url ) {
				?>
				<button type="submit" class="trx-wcext-buy-now-button button alt" name="trx_wcext_buy_now" value="1" data-trx-wcext-checkout-url="<?php echo esc_url( $checkout_url ); ?>">
					<?php echo esc_html( $buy_now_text ); ?>
				</button>
				<?php
			};
			add_action( 'woocommerce_after_add_to_cart_button', $buy_now_callback );
		}

		// Image attribute swatches: source images from product variations instead of term meta.
		// Active only when the option is enabled and the product is variable. Builds a
		// map of [attribute_taxonomy][term_slug] => image URL by scanning variations.
		$img_var_filter_callback = null;
		if ( $img_attr_from_variations && $is_variable ) {
			$image_map = array();
			$variations = $product->get_available_variations();
			foreach ( $variations as $variation ) {
				$image = isset( $variation['image'] ) && is_array( $variation['image'] ) ? $variation['image'] : array();
				$image_url = '';
				if ( ! empty( $image['thumb_src'] ) ) {
					$image_url = $image['thumb_src'];
				} elseif ( ! empty( $image['src'] ) ) {
					$image_url = $image['src'];
				} elseif ( ! empty( $image['url'] ) ) {
					$image_url = $image['url'];
				}
				if ( '' === $image_url || empty( $variation['attributes'] ) ) {
					continue;
				}
				foreach ( $variation['attributes'] as $attr_key => $value ) {
					if ( '' === (string) $value ) {
						continue;
					}
					// $attr_key is "attribute_pa_color" — normalize to taxonomy slug "pa_color".
					$attr_name = str_replace( 'attribute_', '', $attr_key );
					if ( ! isset( $image_map[ $attr_name ] ) ) {
						$image_map[ $attr_name ] = array();
					}
					if ( ! isset( $image_map[ $attr_name ][ $value ] ) ) {
						$image_map[ $attr_name ][ $value ] = $image_url;
					}
				}
			}

			if ( ! empty( $image_map ) ) {
				$img_var_filter_callback = function ( $url, $attribute, $term ) use ( $image_map ) {
					if ( '' !== $attribute && isset( $image_map[ $attribute ] ) && $term instanceof \WP_Term && ! empty( $image_map[ $attribute ][ $term->slug ] ) ) {
						return $image_map[ $attribute ][ $term->slug ];
					}
					return $url;
				};
				add_filter( 'trx_wcext_filter/swatch_image_url', $img_var_filter_callback, 10, 3 );
			}
		}

		// Variation price tag: WooCommerce wraps the variable product price in
		// <span class="price">...</span> (output via the variation form). Rewrite the
		// outer tag when a non-default tag is selected, keeping the .price class intact.
		$variation_price_callback = null;
		if ( $is_variable && 'span' !== $variation_price_tag ) {
			$variation_price_callback = function ( $data ) use ( $variation_price_tag ) {
				if ( ! empty( $data['price_html'] ) && is_string( $data['price_html'] )
					&& '<span' === substr( $data['price_html'], 0, 5 )
					&& '</span>' === substr( $data['price_html'], -7 )
				) {
					$data['price_html'] = '<' . $variation_price_tag . substr( $data['price_html'], 5, -7 ) . '</' . $variation_price_tag . '>';
				}
				return $data;
			};
			add_filter( 'woocommerce_available_variation', $variation_price_callback, 10, 1 );
		}

		$this->add_render_attribute( 'wrapper', 'class', 'trx-wcext-single-product-add-to-cart' );

		if ( $show_price && $is_variable ) {
			$base_button_text = '' !== $button_text ? $button_text : __( 'Add to cart', 'trx-wcext' );
			$this->add_render_attribute(
				'wrapper',
				array(
					'data-trx-wcext-show-price' => '1',
					'data-trx-wcext-price-mask' => $price_mask,
					'data-trx-wcext-base-text'  => $base_button_text,
				)
			);
		}
		?>
		<div <?php $this->print_render_attribute_string( 'wrapper' ); ?>>
			<?php woocommerce_template_single_add_to_cart(); ?>
		</div>
		<?php

		if ( '' !== $button_text || $show_price ) {
			remove_filter( 'woocommerce_product_single_add_to_cart_text', $button_text_callback, 10 );
		}

		if ( $enable_buy_now ) {
			remove_action( 'woocommerce_after_add_to_cart_button', $buy_now_callback );
		}

		if ( $img_var_filter_callback ) {
			remove_filter( 'trx_wcext_filter/swatch_image_url', $img_var_filter_callback, 10 );
		}

		if ( $variation_price_callback ) {
			remove_filter( 'woocommerce_available_variation', $variation_price_callback, 10 );
		}
	}
}
