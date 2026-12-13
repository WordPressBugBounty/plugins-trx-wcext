<?php
namespace TrxWcext\Core\Modules\Widgets\ProductGrid;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

trait ProductGridElementorWidgetSwatchesSettings {

	/**
	 * Style Tab: Swatches - General
	 *
	 * Whole-block options applied to the swatches container that wraps all attribute rows.
	 */
	public function register_style_product_swatches_general_section() {

		$this->start_controls_section(
			'section_swatches_general_style',
			array(
				'label'     => __( 'Swatches', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'style' => 'default',
				),
			)
		);

		$this->start_controls_tabs( 'swatches_tabs' );

		$this->start_controls_tab( 'swatches_tab_in_buttons', array( 'label' => __( 'In Buttons', 'trx-wcext' ) ) );

		$container = '{{WRAPPER}} .trx-wcext-product-grid ul.products li.product .trx-wcext-product-grid-product-buttons-wrapper .trx-wcext-loop-swatches';

		// Text-bearing nodes inside the block: attribute name, inline values, "+N" indicator.
		$text_nodes = $container . ', '
					. $container . ' .trx-wcext-loop-swatches-attr-name, '
					. $container . ' .trx-wcext-loop-swatches-attr-sep, '
					. $container . ' .trx-wcext-swatch-overflow';

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'swatches_in_buttons_typography',
				'selector' => $text_nodes,
			)
		);

		$this->add_responsive_control(
			'swatches_in_buttons_alignment',
			array(
				'label'                => __( 'Alignment', 'trx-wcext' ),
				'type'                 => Controls_Manager::CHOOSE,
				'label_block'          => false,
				'options'              => array(
					'flex-start'  => array(
						'title' => __( 'Left', 'trx-wcext' ),
						'icon'  => 'eicon-text-align-left',
					),
					'center' => array(
						'title' => __( 'Center', 'trx-wcext' ),
						'icon'  => 'eicon-text-align-center',
					),
					'flex-end' => array(
						'title' => __( 'Right', 'trx-wcext' ),
						'icon'  => 'eicon-text-align-right',
					),
				),
				'selectors'            => array(
					$container => 'justify-content: {{VALUE}}',
				),
				'condition'            => array(
					'cta_position' => array( 'default', 'in_buttons' ),
				),
			)
		);

		$this->add_control(
			'swatches_in_buttons_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					$text_nodes => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'swatches_in_buttons_bg_color',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					$container => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'swatches_in_buttons_border',
				'selector' => $container,
			)
		);

		$this->add_responsive_control(
			'swatches_in_buttons_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					$container => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'swatches_in_buttons_box_shadow',
				'selector' => $container,
			)
		);

		$this->add_responsive_control(
			'swatches_in_buttons_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					$container => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'swatches_in_buttons_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					$container => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab( 'swatches_tab_in_details', array( 'label' => __( 'In Details', 'trx-wcext' ) ) );

		$container = '{{WRAPPER}} .trx-wcext-product-grid ul.products li.product .trx-wcext-product-grid-details-wrap .trx-wcext-loop-swatches';

		// Text-bearing nodes inside the block: attribute name, inline values, "+N" indicator.
		$text_nodes = $container . ', '
					. $container . ' .trx-wcext-loop-swatches-attr-name, '
					. $container . ' .trx-wcext-loop-swatches-attr-sep, '
					. $container . ' .trx-wcext-swatch-overflow';

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'swatches_general_typography',
				'selector' => $text_nodes,
			)
		);

		$this->add_control(
			'swatches_general_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					$text_nodes => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'swatches_general_bg_color',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					$container => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'swatches_general_border',
				'selector' => $container,
			)
		);

		$this->add_responsive_control(
			'swatches_general_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					$container => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'swatches_general_box_shadow',
				'selector' => $container,
			)
		);

		$this->add_responsive_control(
			'swatches_general_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					$container => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'swatches_general_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					$container => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'swatches_general_gap',
			array(
				'label'      => __( 'Gap', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 50,
					),
					'em' => array(
						'min'  => 0,
						'max'  => 5,
						'step' => 0.1,
					),
					'rem' => array(
						'min'  => 0,
						'max'  => 5,
						'step' => 0.1,
					),
				),
				'selectors'  => array(
					$container => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		// Tooltip styles
		$this->add_control(
			'swatches_tooltip_hover',
			array(
				'label'     => __( 'Tooltip Styles', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'swatches_tooltip_color_hover',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-product-grid li.product .trx-wcext-loop-swatches .trx-wcext-swatch-item[title]:hover:before' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'swatches_tooltip_bg_color_hover',
			array(
				'label'     => __( 'Background', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-product-grid li.product .trx-wcext-loop-swatches .trx-wcext-swatch-item[title]' => '--trx-wcext-swatch-tooltip-color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'swatches_tooltip_align',
			array(
				'label'     => __( 'Alignment', 'trx-wcext' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => array(
					'left' => array(
						'title' => __( 'Left', 'trx-wcext' ),
						'icon'  => 'eicon-h-align-left',
					),
					'center'     => array(
						'title' => __( 'Center', 'trx-wcext' ),
						'icon'  => 'eicon-h-align-center',
					),
					'right'   => array(
						'title' => __( 'Right', 'trx-wcext' ),
						'icon'  => 'eicon-h-align-right',
					),
				),
				'default'   => '',
				'selectors_dictionary' => array(
					'left' => 'left: 0; right: auto; transform: none;',
					'center' => 'left: 50%; right: auto; transform: translateX(-50%);',
					'right' => 'left: auto; right: 0; transform: none;',
				),
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-product-grid li.product .trx-wcext-loop-swatches .trx-wcext-swatch-item[title]:hover:before' => '{{VALUE}}',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Style Tab: Swatches List Hover
	 *
	 * Styling for the "List" swatches style — the always-visible block and the
	 * block that expands on hover (background, border, typography, colors).
	 */
	public function register_style_product_swatches_list_section() {

		$this->start_controls_section(
			'section_swatches_list_style',
			array(
				'label'     => __( 'Swatches Hover List', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'style' => 'default',
				),
			)
		);

		$product      = '{{WRAPPER}} .trx-wcext-product-grid ul.products li.product:hover';
		$list         = $product . ' .trx-wcext-loop-swatches-list-show-on-hover';
		$text_nodes  = $list . ', '
						. $list . ' .trx-wcext-loop-swatches-attr-name, '
						. $list . ' .trx-wcext-loop-swatches-attr-sep, '
						. $list . ' .trx-wcext-swatch-overflow';
		$name_nodes   = $list . ' .trx-wcext-loop-swatches-attr-name';
		$value_nodes  = $list . ' .trx-wcext-loop-swatches-attr-values';
		$sep_nodes    = $list . ' .trx-wcext-loop-swatches-val-sep';
		$hidden       = $list . ' .trx-wcext-loop-swatches-list-hidden';

		$this->add_control(
			'swatches_list_hint',
			array(
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => __( 'Swatches Hover List style - always-visible block + hover-expanded block', 'trx-wcext' ),
				'content_classes' => 'elementor-descriptor elementor-descriptor-subtle',
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'swatches_list_typography',
				'selector' => $text_nodes,
			)
		);

		$this->add_control(
			'swatches_list_name_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					$text_nodes => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'swatches_list_value_color',
			array(
				'label'     => __( 'Values Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					$value_nodes => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'swatches_list_sep_color',
			array(
				'label'     => __( 'Separators Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					$sep_nodes => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'swatches_list_bg',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					$list => '--trx-wcext-swatch-list-bg: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'swatches_list_bd_color',
			array(
				'label'     => __( 'Border Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					$hidden => 'border-color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'swatches_list_divider_gap',
			array(
				'label'      => __( 'Hover Block Gap', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					$hidden => '--trx-wcext-swatch-list-hidden-gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'swatches_list_box_shadow',
				'selector' => $list . ', ' . $hidden,
			)
		);

		$this->add_responsive_control(
			'swatches_list_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					$list => '--trx-wcext-swatch-list-hidden-padding-left: {{LEFT}}{{UNIT}}; --trx-wcext-swatch-list-hidden-padding-right: {{RIGHT}}{{UNIT}}; --trx-wcext-swatch-list-hidden-padding-top: {{TOP}}{{UNIT}}; --trx-wcext-swatch-list-hidden-padding-bottom: {{BOTTOM}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Style Tab: Swatches - Color
	 */
	public function register_style_product_swatches_color_section() {

		$this->start_controls_section(
			'section_swatches_color_style',
			array(
				'label'     => __( 'Swatches: Color', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'style' => 'default',
				),
			)
		);

		$this->add_responsive_control(
			'swatches_color_size',
			array(
				'label'      => __( 'Size', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'range'      => array(
					'px' => array( 'min' => 16, 'max' => 80 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid li.product .trx-wcext-loop-swatches .trx-wcext-swatches-type-color' => '--trx-wcext-swatch-color-size: {{SIZE}}{{UNIT}};',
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
					'px' => array( 'min' => 0, 'max' => 30 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid li.product .trx-wcext-loop-swatches .trx-wcext-swatches-type-color' => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->start_controls_tabs( 'swatches_color_tabs' );

		$this->start_controls_tab( 'swatches_color_tab_normal', array( 'label' => __( 'Normal', 'trx-wcext' ) ) );

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'swatches_color_background',
				'types'    => array( 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid li.product .trx-wcext-loop-swatches .trx-wcext-swatch-item-color',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'swatches_color_border',
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid li.product .trx-wcext-loop-swatches .trx-wcext-swatch-item-color',
			)
		);

		$this->add_responsive_control(
			'swatches_color_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid li.product .trx-wcext-loop-swatches .trx-wcext-swatch-item-color' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .trx-wcext-product-grid li.product .trx-wcext-loop-swatches .trx-wcext-swatch-item-color .trx-wcext-swatch-inner' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .trx-wcext-product-grid li.product .trx-wcext-loop-swatches .trx-wcext-swatch-item-color' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'swatches_color_box_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid li.product .trx-wcext-loop-swatches .trx-wcext-swatch-item-color',
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab( 'swatches_color_tab_hover', array( 'label' => __( 'Hover', 'trx-wcext' ) ) );

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'swatches_color_background_hover',
				'types'    => array( 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid li.product .trx-wcext-loop-swatches .trx-wcext-swatch-item-color:hover',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'swatches_color_border_hover',
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid li.product .trx-wcext-loop-swatches .trx-wcext-swatch-item-color:hover',
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'swatches_color_box_shadow_hover',
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid li.product .trx-wcext-loop-swatches .trx-wcext-swatch-item-color:hover',
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab( 'swatches_color_tab_selected', array( 'label' => __( 'Selected', 'trx-wcext' ) ) );

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'swatches_color_background_selected',
				'types'    => array( 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid li.product .trx-wcext-loop-swatches .trx-wcext-swatch-item-color.selected',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'swatches_color_border_selected',
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid li.product .trx-wcext-loop-swatches .trx-wcext-swatch-item-color.selected',
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'swatches_color_box_shadow_selected',
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid li.product .trx-wcext-loop-swatches .trx-wcext-swatch-item-color.selected',
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	/**
	 * Style Tab: Swatches - Image
	 */
	public function register_style_product_swatches_image_section() {

		$this->start_controls_section(
			'section_swatches_image_style',
			array(
				'label'     => __( 'Swatches: Image', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'style' => 'default',
				),
			)
		);

		$this->add_responsive_control(
			'swatches_image_size',
			array(
				'label'      => __( 'Size', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'range'      => array(
					'px' => array( 'min' => 20, 'max' => 120 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid li.product .trx-wcext-loop-swatches .trx-wcext-swatches-type-image' => '--trx-wcext-swatch-image-size: {{SIZE}}{{UNIT}};',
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
					'px' => array( 'min' => 0, 'max' => 30 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid li.product .trx-wcext-loop-swatches .trx-wcext-swatches-type-image' => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->start_controls_tabs( 'swatches_image_tabs' );

		$this->start_controls_tab( 'swatches_image_tab_normal', array( 'label' => __( 'Normal', 'trx-wcext' ) ) );

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'swatches_image_background',
				'types'    => array( 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid li.product .trx-wcext-loop-swatches .trx-wcext-swatch-item-image',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'swatches_image_border',
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid li.product .trx-wcext-loop-swatches .trx-wcext-swatch-item-image',
			)
		);

		$this->add_responsive_control(
			'swatches_image_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid li.product .trx-wcext-loop-swatches .trx-wcext-swatch-item-image' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .trx-wcext-product-grid li.product .trx-wcext-loop-swatches .trx-wcext-swatch-item-image img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .trx-wcext-product-grid li.product .trx-wcext-loop-swatches .trx-wcext-swatch-item-image' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'swatches_image_box_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid li.product .trx-wcext-loop-swatches .trx-wcext-swatch-item-image',
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab( 'swatches_image_tab_hover', array( 'label' => __( 'Hover', 'trx-wcext' ) ) );

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'swatches_image_background_hover',
				'types'    => array( 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid li.product .trx-wcext-loop-swatches .trx-wcext-swatch-item-image:hover',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'swatches_image_border_hover',
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid li.product .trx-wcext-loop-swatches .trx-wcext-swatch-item-image:hover',
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'swatches_image_box_shadow_hover',
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid li.product .trx-wcext-loop-swatches .trx-wcext-swatch-item-image:hover',
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab( 'swatches_image_tab_selected', array( 'label' => __( 'Selected', 'trx-wcext' ) ) );


		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'swatches_image_background_selected',
				'types'    => array( 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid li.product .trx-wcext-loop-swatches .trx-wcext-swatch-item-image.selected',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'swatches_image_border_selected',
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid li.product .trx-wcext-loop-swatches .trx-wcext-swatch-item-image.selected',
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'swatches_image_box_shadow_selected',
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid li.product .trx-wcext-loop-swatches .trx-wcext-swatch-item-image.selected',
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	/**
	 * Style Tab: Swatches - Button
	 */
	public function register_style_product_swatches_button_section() {

		$this->start_controls_section(
			'section_swatches_button_style',
			array(
				'label'     => __( 'Swatches: Button', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'style' => 'default',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'swatches_button_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid li.product .trx-wcext-loop-swatches .trx-wcext-swatch-item-button',
			)
		);

		$this->add_responsive_control(
			'swatches_button_gap',
			array(
				'label'      => __( 'Gap', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 30 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid li.product .trx-wcext-loop-swatches .trx-wcext-swatches-type-button' => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->start_controls_tabs( 'swatches_button_tabs' );

		$this->start_controls_tab( 'swatches_button_tab_normal', array( 'label' => __( 'Normal', 'trx-wcext' ) ) );

		$this->add_responsive_control(
			'swatches_button_min_width',
			array(
				'label'      => __( 'Min Width', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 120 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid li.product .trx-wcext-loop-swatches .trx-wcext-swatch-item-button' => 'min-width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'swatches_button_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-product-grid li.product .trx-wcext-loop-swatches .trx-wcext-swatch-item-button' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'swatches_button_background',
				'types'    => array( 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid li.product .trx-wcext-loop-swatches .trx-wcext-swatch-item-button',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'swatches_button_border',
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid li.product .trx-wcext-loop-swatches .trx-wcext-swatch-item-button',
			)
		);

		$this->add_responsive_control(
			'swatches_button_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid li.product .trx-wcext-loop-swatches .trx-wcext-swatch-item-button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .trx-wcext-product-grid li.product .trx-wcext-loop-swatches .trx-wcext-swatch-item-button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'swatches_button_box_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid li.product .trx-wcext-loop-swatches .trx-wcext-swatch-item-button',
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab( 'swatches_button_tab_hover', array( 'label' => __( 'Hover', 'trx-wcext' ) ) );

		$this->add_control(
			'swatches_button_color_hover',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-product-grid li.product .trx-wcext-loop-swatches .trx-wcext-swatch-item-button:hover' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'swatches_button_background_hover',
				'types'    => array( 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid li.product .trx-wcext-loop-swatches .trx-wcext-swatch-item-button:hover',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'swatches_button_border_hover',
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid li.product .trx-wcext-loop-swatches .trx-wcext-swatch-item-button:hover',
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'swatches_button_box_shadow_hover',
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid li.product .trx-wcext-loop-swatches .trx-wcext-swatch-item-button:hover',
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab( 'swatches_button_tab_selected', array( 'label' => __( 'Selected', 'trx-wcext' ) ) );

		$this->add_control(
			'swatches_button_color_selected',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-product-grid li.product .trx-wcext-loop-swatches .trx-wcext-swatch-item-button.selected' => 'color: {{VALUE}};',
				),
			)
		);


		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'swatches_button_background_selected',
				'types'    => array( 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid li.product .trx-wcext-loop-swatches .trx-wcext-swatch-item-button.selected',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'swatches_button_border_selected',
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid li.product .trx-wcext-loop-swatches .trx-wcext-swatch-item-button.selected',
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'swatches_button_box_shadow_selected',
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid li.product .trx-wcext-loop-swatches .trx-wcext-swatch-item-button.selected',
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	public function render_product_structure_swatches( $segment = array() ) {
		global $product;

		// When the segment has been moved to the buttons-wrapper, skip the in-place
		// output here — it will be rendered from render_product_buttons() instead.
		$position = ! empty( $segment['swatches_position'] ) ? $segment['swatches_position'] : 'default';
		if ( 'in_buttons' === $position ) {
			return;
		}

		$settings   = $this->get_settings_for_display();
		// $product_id = $product->get_id();

		// Merge per-segment swatch controls into the settings array passed to the action,
		// so the handler has a single source for both global widget settings and the
		// "Swatches" segment options.
		$swatch_settings = array(
			'swatches_position'            => $position,
			'swatches_attributes'          => isset( $segment['swatches_attributes'] ) && ! empty( $segment['swatches_attributes'] )
												? (array) $segment['swatches_attributes']
												: array( 'all' ),
			'swatches_max'                 => isset( $segment['swatches_max'] ) ? (int) $segment['swatches_max'] : 0,
			'swatches_style'               => ! empty( $segment['swatches_style'] ) ? $segment['swatches_style'] : 'block',
			'swatches_value_separator'     => isset( $segment['swatches_value_separator'] ) ? $segment['swatches_value_separator'] : ', ',
			'swatches_attribute_separator' => isset( $segment['swatches_attribute_separator'] ) ? $segment['swatches_attribute_separator'] : ' / ',
			'swatches_show_attr_name'      => ! empty( $segment['swatches_show_attr_name'] ) && 'yes' === $segment['swatches_show_attr_name'],
			'swatches_show_on_hover'       => ! empty( $segment['swatches_show_on_hover'] ) && 'yes' === $segment['swatches_show_on_hover'],
			'swatches_always_visible'      => isset( $segment['swatches_always_visible'] ) && ! empty( $segment['swatches_always_visible'] )
												? (array) $segment['swatches_always_visible']
												: array(),
			'swatches_hover_max_height'    => isset( $segment['swatches_hover_max_height'] ) ? $segment['swatches_hover_max_height'] : '',
			'swatches_hide_single'         => ! empty( $segment['swatches_hide_single'] ) && 'yes' === $segment['swatches_hide_single'],
			'swatches_image_from_variations' => ! empty( $segment['swatches_image_from_variations'] ) && 'yes' === $segment['swatches_image_from_variations'],
		);

		$settings = array_merge( $settings, $swatch_settings );

		do_action( 'trx_wcext_action/product_grid_product_swatches', $product, $settings, $segment );
	}

	/**
	 * Render every swatches segment configured with position = "in_buttons".
	 *
	 * Called from render_product_buttons() so the markup ends up inside the
	 * `.trx-wcext-product-grid-product-buttons-wrapper` block, next to the
	 * "Add to Cart" button in the same placement.
	 */
	public function render_product_buttons_swatches() {
		global $product;

		$settings          = $this->get_settings_for_display();
		$product_structure = isset( $settings['product_structure'] ) ? $settings['product_structure'] : array();
		if ( empty( $product_structure ) || ! is_array( $product_structure ) ) {
			return;
		}

		// $product_id = $product->get_id();

		$widget_settings_base = $settings;

		foreach ( $product_structure as $segment ) {
			if ( empty( $segment['product_segment'] ) || 'swatches' !== $segment['product_segment'] ) {
				continue;
			}
			$position = ! empty( $segment['swatches_position'] ) ? $segment['swatches_position'] : 'default';
			if ( 'in_buttons' !== $position ) {
				continue;
			}

			// Force show_attr_name off — there's no room for labels in the buttons-wrapper.
			$swatch_settings = array(
				'swatches_position'            => $position,
				'swatches_attributes'          => isset( $segment['swatches_attributes'] ) && ! empty( $segment['swatches_attributes'] )
													? (array) $segment['swatches_attributes']
													: array( 'all' ),
				'swatches_max'                 => isset( $segment['swatches_max'] ) ? (int) $segment['swatches_max'] : 0,
				'swatches_style'               => ! empty( $segment['swatches_style'] ) ? $segment['swatches_style'] : 'block',
				'swatches_value_separator'     => isset( $segment['swatches_value_separator'] ) ? $segment['swatches_value_separator'] : ', ',
				'swatches_attribute_separator' => isset( $segment['swatches_attribute_separator'] ) ? $segment['swatches_attribute_separator'] : ' / ',
				'swatches_show_attr_name'      => false,
				'swatches_show_on_hover'       => ! empty( $segment['swatches_show_on_hover'] ) && 'yes' === $segment['swatches_show_on_hover'],
				'swatches_always_visible'      => isset( $segment['swatches_always_visible'] ) && ! empty( $segment['swatches_always_visible'] )
													? (array) $segment['swatches_always_visible']
													: array(),
				'swatches_hover_max_height'    => isset( $segment['swatches_hover_max_height'] ) ? $segment['swatches_hover_max_height'] : '',
				'swatches_hide_single'         => ! empty( $segment['swatches_hide_single'] ) && 'yes' === $segment['swatches_hide_single'],
				'swatches_image_from_variations' => ! empty( $segment['swatches_image_from_variations'] ) && 'yes' === $segment['swatches_image_from_variations'],
			);

			$merged_settings = array_merge( $widget_settings_base, $swatch_settings );

			do_action( 'trx_wcext_action/product_grid_product_swatches', $product, $merged_settings, $segment );
		}
	}

	/**
	 * Whether the configured product structure contains a swatches segment rendered with the
	 * "List" style (which produces an expandable, overflowing hover block).
	 *
	 * @return bool
	 */
	protected function has_list_swatches() {
		$settings = $this->get_settings_for_display();

		if ( empty( $settings['product_structure'] ) || ! is_array( $settings['product_structure'] ) ) {
			return false;
		}

		foreach ( $settings['product_structure'] as $segment ) {
			if ( ! empty( $segment['product_segment'] ) && 'swatches' === $segment['product_segment']
				&& ! empty( $segment['swatches_style'] ) && 'list' === $segment['swatches_style'] ) {
				return true;
			}
		}

		return false;
	}

}
