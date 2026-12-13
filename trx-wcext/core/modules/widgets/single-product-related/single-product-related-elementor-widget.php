<?php
namespace TrxWcext\Core\Modules\Widgets\SingleProductRelated;

use TrxWcext\Core\Api\Elementor\SingleProductBaseWidget;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Typography;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

class SingleProductRelatedElementorWidget extends SingleProductBaseWidget {

	public function get_name() {
		return 'trx-wcext-single-product-related';
	}

	public function get_title() {
		return __( 'Single Product Related', 'trx-wcext' );
	}

	public function get_icon() {
		return 'eicon-product-related trx-wcext-elementor-widget-icon';
	}

	public function get_keywords() {
		return [ 'product', 'related', 'similar', 'woocommerce', 'single' ];
	}

	protected function register_controls() {
		// Content Tab
		$this->register_content_general_controls();

		// Style Tab
		$this->register_style_heading_controls();
		$this->register_style_grid_controls();
		$this->register_style_product_card_controls();
		$this->register_style_product_image_controls();
		$this->register_style_product_title_controls();
		$this->register_style_product_price_controls();
		$this->register_style_add_to_cart_controls();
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
			'products_count',
			array(
				'label'   => __( 'Products Count', 'trx-wcext' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 4,
				'min'     => 1,
				'max'     => 12,
			)
		);

		$this->add_control(
			'columns',
			array(
				'label'   => __( 'Columns', 'trx-wcext' ),
				'type'    => Controls_Manager::SELECT,
				'default' => '4',
				'options' => array(
					'1' => __( '1 Column', 'trx-wcext' ),
					'2' => __( '2 Columns', 'trx-wcext' ),
					'3' => __( '3 Columns', 'trx-wcext' ),
					'4' => __( '4 Columns', 'trx-wcext' ),
					'5' => __( '5 Columns', 'trx-wcext' ),
					'6' => __( '6 Columns', 'trx-wcext' ),
				),
			)
		);

		$this->add_control(
			'orderby',
			array(
				'label'   => __( 'Order By', 'trx-wcext' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'rand',
				'options' => array(
					'rand'  => __( 'Random', 'trx-wcext' ),
					'date'  => __( 'Date', 'trx-wcext' ),
					'title' => __( 'Title', 'trx-wcext' ),
					'price' => __( 'Price', 'trx-wcext' ),
				),
			)
		);

		$this->add_control(
			'hide_heading',
			array(
				'label'        => __( 'Hide Heading', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Yes', 'trx-wcext' ),
				'label_off'    => __( 'No', 'trx-wcext' ),
				'return_value' => 'yes',
				'default'      => '',
			)
		);

		$this->end_controls_section();
	}


	/*-----------------------------------------------------------------------------------*/
	/*	TAB STYLE
	/*-----------------------------------------------------------------------------------*/

	protected function register_style_heading_controls() {

		$this->start_controls_section(
			'heading_style_section',
			array(
				'label'     => __( 'Heading', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'hide_heading!' => 'yes',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'heading_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-related .related.products > h2',
			)
		);

		$this->add_responsive_control(
			'heading_alignment',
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
					'{{WRAPPER}} .trx-wcext-single-product-related .related.products > h2' => 'text-align: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'heading_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-related .related.products > h2' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'heading_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-related .related.products > h2' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function register_style_grid_controls() {

		$this->start_controls_section(
			'grid_style_section',
			array(
				'label' => __( 'Products Grid', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'products_column_gap',
			array(
				'label'      => __( 'Column Gap', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'range'      => array(
					'px' => array(
						'min'  => 0,
						'max'  => 100,
						'step' => 1,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-related ul.products' => 'column-gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'products_row_gap',
			array(
				'label'      => __( 'Row Gap', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'range'      => array(
					'px' => array(
						'min'  => 0,
						'max'  => 100,
						'step' => 1,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-related ul.products' => 'row-gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function register_style_product_card_controls() {

		$this->start_controls_section(
			'product_card_style_section',
			array(
				'label' => __( 'Product Card', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'product_card_bg',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-related ul.products li.product',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'product_card_border',
				'label'    => __( 'Border', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-related ul.products li.product',
			)
		);

		$this->add_responsive_control(
			'product_card_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-related ul.products li.product' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}; overflow: hidden;',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'product_card_box_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-related ul.products li.product',
			)
		);

		$this->add_responsive_control(
			'product_card_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-related ul.products li.product' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function register_style_product_image_controls() {

		$this->start_controls_section(
			'product_image_style_section',
			array(
				'label' => __( 'Product Image', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'product_image_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-related ul.products li.product img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'product_image_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-related ul.products li.product img' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function register_style_product_title_controls() {

		$this->start_controls_section(
			'product_title_style_section',
			array(
				'label' => __( 'Product Title', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'product_title_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-related ul.products li.product .woocommerce-loop-product__title',
			)
		);

		$this->start_controls_tabs( 'product_title_color_tabs' );

		// Normal state
		$this->start_controls_tab(
			'product_title_color_tab_normal',
			array(
				'label' => __( 'Normal', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'product_title_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-related ul.products li.product .woocommerce-loop-product__title > a' => 'color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_tab();

		// Hover state
		$this->start_controls_tab(
			'product_title_color_tab_hover',
			array(
				'label' => __( 'Hover', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'product_title_color_hover',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-related ul.products li.product .woocommerce-loop-product__title > a:hover' => 'color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_responsive_control(
			'product_title_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'separator'  => 'before',
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-related ul.products li.product .woocommerce-loop-product__title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function register_style_product_price_controls() {

		$this->start_controls_section(
			'product_price_style_section',
			array(
				'label' => __( 'Product Price', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->start_controls_tabs( 'product_price_tabs' );

		$this->start_controls_tab(
			'product_price_tab_normal',
			array(
				'label' => __( 'Normal', 'trx-wcext' ),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'product_price_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-related ul.products li.product .price',
			)
		);

		$this->add_control(
			'product_price_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-related ul.products li.product .price' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'product_price_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-related ul.products li.product .price' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'product_price_tab_sale',
			array(
				'label' => __( 'Sale Old', 'trx-wcext' ),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'product_old_price_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-related ul.products li.product .price del',
			)
		);

		$this->add_control(
			'product_old_price_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-related ul.products li.product .price del' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'product_old_price_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-related ul.products li.product .price del' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	protected function register_style_add_to_cart_controls() {

		$this->start_controls_section(
			'add_to_cart_style_section',
			array(
				'label' => __( 'Add to Cart Button', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'add_to_cart_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-related ul.products li.product .button',
			)
		);

		$this->start_controls_tabs( 'add_to_cart_tabs' );

		// Normal state
		$this->start_controls_tab(
			'add_to_cart_tab_normal',
			array(
				'label' => __( 'Normal', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'add_to_cart_text_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-related ul.products li.product .button' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'add_to_cart_bg_color',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-related ul.products li.product .button' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_tab();

		// Hover state
		$this->start_controls_tab(
			'add_to_cart_tab_hover',
			array(
				'label' => __( 'Hover', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'add_to_cart_text_color_hover',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-related ul.products li.product .button:hover' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'add_to_cart_bg_color_hover',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-related ul.products li.product .button:hover' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'      => 'add_to_cart_border',
				'label'     => __( 'Border', 'trx-wcext' ),
				'selector'  => '{{WRAPPER}} .trx-wcext-single-product-related ul.products li.product .button',
				'separator' => 'before',
			)
		);

		$this->add_responsive_control(
			'add_to_cart_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-related ul.products li.product .button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'add_to_cart_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-related ul.products li.product .button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'add_to_cart_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-related ul.products li.product .button' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-related',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'        => 'container_border',
				'label'       => __( 'Border', 'trx-wcext' ),
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => '{{WRAPPER}} .trx-wcext-single-product-related',
			)
		);

		$this->add_responsive_control(
			'container_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-related' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}; overflow: hidden;',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'container_box_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-related',
			)
		);

		$this->add_responsive_control(
			'container_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-related' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .trx-wcext-single-product-related' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
		do_action( 'trx_wcext_action/load_scripts', 'single-product-related' );

		$settings = $this->get_settings_for_display();

		$args = array(
			'posts_per_page' => max( 1, (int) $settings['products_count'] ),
			'columns'        => max( 1, (int) $settings['columns'] ),
			'orderby'        => ! empty( $settings['orderby'] ) ? $settings['orderby'] : 'rand',
		);

		$hide_heading = ! empty( $settings['hide_heading'] ) && $settings['hide_heading'] === 'yes';
		if ( $hide_heading ) {
			add_filter( 'woocommerce_product_related_products_heading', '__return_empty_string' );
		}

		$this->add_render_attribute( 'wrapper', 'class', 'trx-wcext-single-product-related' );

		?><div <?php $this->print_render_attribute_string( 'wrapper' ); ?>><?php
			woocommerce_related_products( $args );
		?></div><?php

		if ( $hide_heading ) {
			remove_filter( 'woocommerce_product_related_products_heading', '__return_empty_string' );
		}
	}
}
