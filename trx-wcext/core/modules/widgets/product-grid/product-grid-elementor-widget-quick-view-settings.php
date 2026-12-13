<?php
namespace TrxWcext\Core\Modules\Widgets\ProductGrid;

use TrxWcext\Plugin;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Text_Shadow;
use Elementor\Core\Kits\Documents\Tabs\Global_Colors;
use Elementor\Core\Kits\Documents\Tabs\Global_Typography;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

trait ProductGridElementorWidgetQuickViewSettings {

	/**
	 * Content Tab: Quick View
	 */
	public function register_content_quick_view_section() {

		$this->start_controls_section(
			'section_content_quick_view',
			array(
				'label'     => __( 'Quick View', 'trx-wcext' ),
				'condition' => array(
					'style' => 'default',
				),
			)
		);

		$this->add_control(
			'quick_view',
			array(
				'label'   => __( 'Enable Quick View', 'trx-wcext' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => 'yes',
			)
		);

		$this->add_control(
			'qv_layout',
			// The built-in layout is the only one here; the control stays as a pinned
			// hidden value because the Quick View controls below are conditioned on it.
			array(
				'type'    => Controls_Manager::HIDDEN,
				'default' => 'default',
			)
		);

		$this->start_controls_tabs( 'qv_tabs' );

		$this->start_controls_tab(
			'qv_tab_trigger',
			array(
				'label' => __( 'Trigger', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'qv_button_position',
			array(
				'label'       => __( 'Button Position', 'trx-wcext' ),
				'type'        => Controls_Manager::SELECT,
				'options'     => array(
					'in_buttons' => __( 'In Buttons', 'trx-wcext' ),
					'in_actions' => __( 'In Actions', 'trx-wcext' ),
				),
				'default'     => 'in_buttons',
				'label_block' => true,
			)
		);

        $this->add_control(
			'qv_hide_responsive',
			array(
				'label'   => __( 'Hide On Mobile Devices', 'trx-wcext' ),
				'type'    => Controls_Manager::SWITCHER,
                'default'=> 'yes',
                'prefix_class'=> 'trx-wcext-product-grid-qv-hidden-'
			)
		);

		$this->add_control(
			'qv_text',
			array(
				'label'     => __( 'Label', 'trx-wcext' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => __( 'Quick View', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'qv_icon',
			array(
				'label'                  => __( 'Choose Icon', 'trx-wcext' ),
				'type'                   => Controls_Manager::ICONS,
				'default'                => array(
					'value'   => 'far fa-eye',
					'library' => 'fa-regular',
				),
				'recommended'            => array(
					'fa-regular' => array(
						'eye',
					),
					'fa-solid'   => array(
						'eye',
					),
				),
			)
		);

		$this->add_responsive_control(
			'qv_icon_position',
			[
				'label'                 => __( 'Icon Position', 'trx-wcext' ),
				'type'                  => Controls_Manager::CHOOSE,
				'label_block'           => false,
				'options'               => [
					'left' => [
						'title' => __( 'Left', 'trx-wcext' ),
						'icon' => 'eicon-h-align-left',
					],
					'right' => [
						'title' => __( 'Right', 'trx-wcext' ),
						'icon' => 'eicon-h-align-right',
					],
				],
				'default'               => 'left',
				'selectors_dictionary' => [
					'left'  => 'row-reverse',
					'right' => 'row',
				],
				'selectors'             => [
					'{{WRAPPER}} .trx-wcext-product-grid-qv-btn' => 'flex-direction: {{VALUE}}',
				],
				'condition' => [
					'qv_button_position' => 'in_buttons',
				],
			]
		);

		$this->add_responsive_control(
			'qv_icon_size',
			array(
				'label'      => __( 'Size', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'em' => array(
						'min' => 0,
						'max' => 10,
						'step' => 0.1
					),
					'rem' => array(
						'min' => 0,
						'max' => 10,
						'step' => 0.1
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid-qv-icon' => 'font-size: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'qv_icon_vertical_offset',
			array(
				'label'      => __( 'Vertical Offset', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array(
						'min' => -100,
						'max' => 100,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid-qv-icon' => 'top: {{SIZE}}{{UNIT}};',
				),
				'condition'  => array(
					'qv_button_position' => 'in_buttons',
				),
			)
		);

		$this->add_responsive_control(
			'qv_icon_horizontal_offset',
			array(
				'label'      => __( 'Horizontal Offset', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array(
						'min' => -100,
						'max' => 100,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid-qv-icon' => 'left: {{SIZE}}{{UNIT}};',
				),
				'condition'  => array(
					'qv_button_position' => 'in_buttons',
				),
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'qv_tab_modal',
			array(
				'label' => __( 'Modal', 'trx-wcext' ),
				'condition'   => array(
					'qv_layout' => 'default',
				),
			)
		);

        $this->add_responsive_control(
			'qv_display',
			array(
				'label'       => __( 'Content Layout', 'trx-wcext' ),
				'label_block' => false,
				'type'        => Controls_Manager::SELECT,
				'options'     => array(
					'inline' => __( 'Inline', 'trx-wcext' ),
					'block'  => __( 'Block', 'trx-wcext' ),
				),
				'default'     => 'inline',
				'condition'   => array(
					'qv_layout' => 'default',
				),
			)
		);

        $this->add_control(
			'qv_sale',
			array(
				'label'   => __( 'Hide Sale Ribbon', 'trx-wcext' ),
				'type'    => Controls_Manager::SWITCHER,
				'condition' => array( 'qv_layout' => 'default' ),
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-qv-badge' => 'display: none !important',
				),
			)
		);

        $this->add_control(
			'qv_rating',
			array(
				'label'   => __( 'Hide Product Rating', 'trx-wcext' ),
				'type'    => Controls_Manager::SWITCHER,
				'condition' => array( 'qv_layout' => 'default' ),
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .star-rating' => 'display: none !important',
				),
			)
		);

        $this->add_control(
			'qv_price',
			array(
				'label'   => __( 'Hide Product Price', 'trx-wcext' ),
				'type'    => Controls_Manager::SWITCHER,
				'condition' => array( 'qv_layout' => 'default' ),
                'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .price' => 'display: none',
				),
			)
		);

        $this->add_control(
			'qv_desc',
			array(
				'label'   => __( 'Hide Product Description', 'trx-wcext' ),
				'type'    => Controls_Manager::SWITCHER,
				'condition' => array( 'qv_layout' => 'default' ),
                'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-qv-desc' => 'display: none',
				),
			)
		);

        $this->add_control(
			'qv_atc',
			array(
				'label'   => __( 'Hide "Add to Cart"', 'trx-wcext' ),
				'type'    => Controls_Manager::SWITCHER,
				'condition' => array( 'qv_layout' => 'default' ),
                'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-atc-button' => 'display: none',
				),
			)
		);

        $this->add_control(
			'qv_meta',
			array(
				'label'   => __( 'Hide Product Meta', 'trx-wcext' ),
				'type'    => Controls_Manager::SWITCHER,
				'condition' => array( 'qv_layout' => 'default' ),
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-qv-meta' => 'display: none !important',
				),
			)
		);

		$this->add_control(
			'qv_image_attribute_heading',
			array(
				'label'     => __( 'Image Attribute', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'condition' => array( 'qv_layout' => 'default' ),
			)
		);

		// Default layout only: the Template layout hosts the Single Product Add to Cart widget,
		// which carries its own "Get Image Attribute from Variations" option.
		$this->add_control(
			'qv_swatches_image_from_variations',
			array(
				'label'        => __( 'Get Image Attribute from Variations', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => '',
				'label_on'     => __( 'Yes', 'trx-wcext' ),
				'label_off'    => __( 'No', 'trx-wcext' ),
				'return_value' => 'yes',
				'description'  => __( 'For variable products: when an attribute of type "Image" is shown, replace term images with the matching variation image (when a variation uses that attribute value).', 'trx-wcext' ),
				'condition'    => array( 'qv_layout' => 'default' ),
			)
		);

        $this->add_control(
			'qv_carousel_arrows_heading',
			array(
				'label'   => __( 'Carousel Arrows', 'trx-wcext' ),
				'type'    => Controls_Manager::HEADING,
				'separator' => 'before',
				'condition' => array( 'qv_layout' => 'default' ),
			)
		);

		$this->add_control(
			'qv_arrow_prev',
			array(
				'label'                  => __( 'Arrow "Prev"', 'trx-wcext' ),
				'type'                   => Controls_Manager::ICONS,
				'condition'              => array( 'qv_layout' => 'default' ),
				'default'                => array(
					'value'   => 'fas fa-angle-left',
					'library' => 'fa-solid',
				),
				'recommended'            => array(
					'fa-regular' => array(
						'arrow-alt-circle-left',
						'caret-square-left',
						'hand-point-left',
					),
					'fa-solid'   => array(
						'angle-left',
						'angle-double-left',
						'chevron-left',
						'chevron-circle-left',
						'arrow-left',
						'long-arrow-alt-left',
						'caret-left',
						'caret-square-left',
						'arrow-circle-left',
						'arrow-alt-circle-left',
						'toggle-left',
						'hand-point-left',
					),
				),
			)
		);

		$this->add_control(
			'qv_arrow_next',
			array(
				'label'                  => __( 'Arrow "Next"', 'trx-wcext' ),
				'type'                   => Controls_Manager::ICONS,
				'condition'              => array( 'qv_layout' => 'default' ),
				'default'                => array(
					'value'   => 'fas fa-angle-right',
					'library' => 'fa-solid',
				),
				'recommended'            => array(
					'fa-regular' => array(
						'arrow-alt-circle-right',
						'caret-square-right',
						'hand-point-right',
					),
					'fa-solid'   => array(
						'angle-right',
						'angle-double-right',
						'chevron-right',
						'chevron-circle-right',
						'arrow-right',
						'long-arrow-alt-right',
						'caret-right',
						'caret-square-right',
						'arrow-circle-right',
						'arrow-alt-circle-right',
						'toggle-right',
						'hand-point-right',
					),
				),
			)
		);

		// $this->add_control(
		// 	'qv_arrow',
		// 	array(
		// 		'label'                  => __( 'Choose Arrow', 'trx-wcext' ),
		// 		'type'                   => Controls_Manager::ICONS,
		// 		'label_block'            => false,
		// 		'default'                => array(
		// 			'value'   => 'fas fa-angle-right',
		// 			'library' => 'fa-solid',
		// 		),
		// 		'skin'                   => 'inline',
		// 		'exclude_inline_options' => 'svg',
		// 		'recommended'            => array(
		// 			'fa-regular' => array(
		// 				'arrow-alt-circle-right',
		// 				'caret-square-right',
		// 				'hand-point-right',
		// 			),
		// 			'fa-solid'   => array(
		// 				'angle-right',
		// 				'angle-double-right',
		// 				'chevron-right',
		// 				'chevron-circle-right',
		// 				'arrow-right',
		// 				'long-arrow-alt-right',
		// 				'caret-right',
		// 				'caret-square-right',
		// 				'arrow-circle-right',
		// 				'arrow-alt-circle-right',
		// 				'toggle-right',
		// 				'hand-point-right',
		// 			),
		// 		),
		// 	)
		// );

		$this->end_controls_tab();

		$this->start_controls_tab(
			'qv_tab_close',
			array(
				'label' => __( 'Close Button', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'qv_close_icon',
			array(
				'label'                  => __( 'Close Icon', 'trx-wcext' ),
				'type'                   => Controls_Manager::ICONS,
				'default'                => array(
					'value'   => 'fas fa-times',
					'library' => 'fa-solid',
				),
				'recommended'            => array(
					'fa-solid'   => array(
						'times',
					),
				),
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

        $this->end_controls_section();

    }

	/**
	 * Style Tab: Quick View Trigger Button
	 */
	public function register_style_quick_view_section() {

		$this->start_controls_section(
			'section_quick_view_style',
			array(
				'label'      => __( 'Quick View Trigger Button', 'trx-wcext' ),
				'tab'        => Controls_Manager::TAB_STYLE,
				'conditions' => array(
					'relation' => 'and',
					'terms'    => array(
						array(
							'name'     => 'quick_view',
							'operator' => '==',
							'value'    => 'yes',
						),
						array(
							'name'     => 'style',
							'operator' => '==',
							'value'    => 'default',
						),
					),
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'qv_typography',
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid .trx-wcext-product-grid-qv-btn',
				'global'   => array(
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				),
			)
		);

		$this->add_responsive_control(
			'qv_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid .trx-wcext-product-grid-qv-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->start_controls_tabs( 'qv_style_tabs' );

		$this->start_controls_tab( 'qv_style_tab_normal', array( 'label' => __( 'Normal', 'trx-wcext' ) ) );

		$this->add_control(
			'qv_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-product-grid .trx-wcext-product-grid-qv-btn' => 'color: {{VALUE}};',
					'{{WRAPPER}} .trx-wcext-product-grid .trx-wcext-product-grid-qv-btn svg' => 'fill: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'qv_background',
				'types'    => array( 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid .trx-wcext-product-grid-qv-btn',
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'qv_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid .trx-wcext-product-grid-qv-btn',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'qv_border',
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid .trx-wcext-product-grid-qv-btn',
			)
		);

		$this->add_control(
			'qv_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid .trx-wcext-product-grid-qv-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				),
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab( 'qv_style_tab_hover', array( 'label' => __( 'Hover', 'trx-wcext' ) ) );

		$this->add_control(
			'qv_color_hover',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-product-grid .trx-wcext-product-grid-qv-btn:hover' => 'color: {{VALUE}}',
					'{{WRAPPER}} .trx-wcext-product-grid .trx-wcext-product-grid-qv-btn:hover svg' => 'fill: {{VALUE}}',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'qv_background_hover',
				'types'    => array( 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid .trx-wcext-product-grid-qv-btn:hover',
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'qv_shadow_hover',
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid .trx-wcext-product-grid-qv-btn:hover',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'qv_border_hover',
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid .trx-wcext-product-grid-qv-btn:hover',
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	/**
	 * Style Tab: Quick View Modal
	 */
	public function register_style_quick_view_modal_section() {

		$this->start_controls_section(
			'quick_view_modal_style',
			array(
				'label'     => __( 'Quick View Modal', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'style' => 'default',
				),
			)
		);

		$this->add_responsive_control(
			'qv_width',
			array(
				'label'      => __( 'Width', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array( 'min' => 50, 'max' => 1500 ),
					'em' => array( 'min' => 1, 'max' => 50, 'step' => 0.1 ),
					'rem' => array( 'min' => 1, 'max' => 50, 'step' => 0.1 ),
				),
				'selectors'  => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-lightbox-content' => 'width: {{SIZE}}{{UNIT}} !important',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'qv_container_background',
				'types'    => array( 'classic', 'gradient' ),
				'selector' => '#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-quick-view-modal .trx-wcext-product-grid-lightbox-content',
			)
		);

		$this->add_responsive_control(
			'lightbox_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-lightbox-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'lightbox_border',
				'selector' => '#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-lightbox-content',
			)
		);

		$this->add_responsive_control(
			'lightbox_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-lightbox-content' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				),
			)
		);

		$this->add_control(
			'qv_modal_close_heading',
			array(
				'label' => __( 'Close Icon', 'trx-wcext' ),
				'type'  => Controls_Manager::HEADING,
			)
		);

		$this->add_responsive_control(
			'close_icon_vertical_offset',
			array(
				'label'      => __( 'Vertical Offset', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-quick-view-close' => 'top: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'close_icon_horizontal_offset',
			array(
				'label'      => __( 'Horizontal Offset', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-quick-view-close' => 'right: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'close_icon_size',
			array(
				'label'     => __( 'Icon Size', 'trx-wcext' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => array(
					'px' => array( 'min' => 10, 'max' => 50 ),
				),
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-quick-view-close' => 'font-size: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'close_icon_color',
			array(
				'label'     => __( 'Icon Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-quick-view-close' => 'color: {{VALUE}}',
					'#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-quick-view-close svg' => 'fill: {{VALUE}}',
				),
			)
		);

		$this->add_control(
			'close_icon_color_hover',
			array(
				'label'     => __( 'Icon Hover Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-quick-view-close:hover' => 'color: {{VALUE}}',
					'#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-quick-view-close:hover svg' => 'fill: {{VALUE}}',
				),
			)
		);

		$this->add_control(
			'close_icon_backcolor',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-quick-view-close' => 'background-color: {{VALUE}}',
				),
			)
		);

		$this->add_control(
			'close_icon_backcolor_hover',
			array(
				'label'     => __( 'Background Hover Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-quick-view-close:hover' => 'background-color: {{VALUE}}',
				),
			)
		);

		$this->add_responsive_control(
			'close_icon_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-quick-view-close' => 'border-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'close_icon_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-quick-view-close' => 'padding: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'lightbox_overlay_heading',
			array(
				'label' => __( 'Overlay & Loader', 'trx-wcext' ),
				'type'  => Controls_Manager::HEADING,
			)
		);

		$this->add_control(
			'lightbox_overlay_color',
			array(
				'label'     => __( 'Overlay Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-quick-view-back' => 'background-color: {{VALUE}}',
				),
			)
		);

		$this->add_control(
			'lightbox_loader_color',
			array(
				'label'     => __( 'Loader Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-loading' => '--trx-wcext-loading-color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Style Tab: Quick View Content
	 */
	public function register_style_quick_view_content_section() {

		$this->start_controls_section(
			'quick_view_content_style',
			array(
				'label'     => __( 'Quick View Content', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				// The built-in content markup (and these styles) only exist for the Default
				// layout; a Template layout brings its own Elementor styling.
				'condition' => array(
					'style'     => 'default',
					'qv_layout' => 'default',
				),
			)
		);

		$this->add_responsive_control(
			'qv_content_padding',
			array(
				'label'      => __( 'Content Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-product-summary' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		// Sale Ribbon styles
		$this->add_control(
			'qv_ribbon_heading',
			array(
				'label'     => __( 'Sale Ribbon', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'condition' => array( 'qv_sale!' => 'yes' ),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'      => 'qv_ribbon_typography',
				'global'    => array(
					'default' => Global_Typography::TYPOGRAPHY_PRIMARY,
				),
				'selector'  => '#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-qv-badge .corner',
				'condition' => array( 'qv_sale!' => 'yes' ),
			)
		);

		$this->add_control(
			'qv_ribbon_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-qv-badge .corner' => 'color: {{VALUE}};',
				),
				'condition' => array( 'qv_sale!' => 'yes' ),
			)
		);

		$this->add_control(
			'qv_ribbon_backcolor',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-qv-badge .corner' => 'background-color: {{VALUE}};',
				),
				'condition' => array( 'qv_sale!' => 'yes' ),
			)
		);

		// Product Name styles
		$this->add_control(
			'qv_name_heading',
			array(
				'label'     => __( 'Product Name', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'qv_name_typography',
				'global'   => array(
					'default' => Global_Typography::TYPOGRAPHY_PRIMARY,
				),
				'selector' => '#trx-wcext-product-grid-quick-view-{{ID}} .woocommerce-loop-product__title',
			)
		);

		$this->add_control(
			'qv_name_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => array(
					'default' => Global_Colors::COLOR_PRIMARY,
				),
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .woocommerce-loop-product__title' => 'color: {{VALUE}};',
					'#trx-wcext-product-grid-quick-view-{{ID}} .woocommerce-grouped-product-list-item__label a' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'qv_name_hover_color',
			array(
				'label'     => __( 'Hover Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .woocommerce-loop-product__title:hover' => 'color: {{VALUE}};',
					'#trx-wcext-product-grid-quick-view-{{ID}} .woocommerce-grouped-product-list-item__label a:hover' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			array(
				'name'     => 'qv_name_text_shadow',
				'selector' => '#trx-wcext-product-grid-quick-view-{{ID}} .woocommerce-loop-product__title',
			)
		);

		$this->add_responsive_control(
			'qv_name_spacing',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .woocommerce-loop-product__title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		// Product Rating styles
		$this->add_control(
			'qv_rating_heading',
			array(
				'label'     => __( 'Product Rating', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'condition' => array( 'qv_rating!' => 'yes' ),
			)
		);

		$this->add_control(
			'qv_star_color',
			array(
				'label'     => __( 'Star Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} div.star-rating' => 'color: {{VALUE}}',
				),
				'condition' => array( 'qv_rating!' => 'yes' ),
			)
		);

		$this->add_control(
			'qv_empty_star_color',
			array(
				'label'     => __( 'Empty Star Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} div.star-rating::before' => 'color: {{VALUE}}',
				),
				'condition' => array( 'qv_rating!' => 'yes' ),
			)
		);

		$this->add_control(
			'qv_star_size',
			array(
				'label'     => __( 'Star Size', 'trx-wcext' ),
				'type'      => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'default'   => array( 'unit' => 'em' ),
				'range'     => array(
					'em' => array( 'min' => 0, 'max' => 4, 'step' => 0.1 ),
					'rem' => array( 'min' => 0, 'max' => 4, 'step' => 0.1 ),
				),
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} div.star-rating' => 'font-size: {{SIZE}}{{UNIT}}',
				),
				'condition' => array( 'qv_rating!' => 'yes' ),
			)
		);

		$this->add_responsive_control(
			'qv_rating_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'allowed_dimensions' => array( 'top', 'bottom' ),
				'default' => array(
					'unit' => 'px',
					'top' => '',
					'bottom' => '',
					'left' => 'auto',
					'right' => 'auto',
				),
				'selectors'  => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} div.star-rating' => 'margin-top: {{TOP}}{{UNIT}}; margin-bottom: {{BOTTOM}}{{UNIT}};',
				),
				'condition'  => array('qv_rating!' => 'yes' ),
			)
		);

		// Product Price styles
		$this->add_control(
			'qv_price_heading',
			array(
				'label'     => __( 'Product Price', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'condition' => array( 'qv_price!' => 'yes' ),
			)
		);

		$this->add_responsive_control(
			'qv_price_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-product-summary > .price' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
				'condition'  => array( 'qv_price!' => 'yes' ),
			)
		);

		$this->start_controls_tabs( 'qv_price_style_tabs' );

		$this->start_controls_tab(
			'qv_price_tab',
			array(
				'label'     => __( 'Price', 'trx-wcext' ),
				'condition' => array( 'qv_price!' => 'yes' ),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'      => 'qv_price_typography',
				'global'    => array(
					'default' => Global_Typography::TYPOGRAPHY_TEXT,
				),
				'selector'  => '#trx-wcext-product-grid-quick-view-{{ID}} div.product .trx-wcext-product-grid-product-summary > .price',
				'condition' => array( 'qv_price!' => 'yes' ),
			)
		);

		$this->add_control(
			'qv_price_color',
			array(
				'label'     => __( 'Price Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => array(
					'default' => Global_Colors::COLOR_TEXT,
				),
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} div.product .trx-wcext-product-grid-product-summary > .price,
					 #trx-wcext-product-grid-quick-view-{{ID}} div.product .trx-wcext-product-grid-product-summary > .price span.amount' => 'color: {{VALUE}}',
				),
				'condition' => array( 'qv_price!' => 'yes' ),
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'qv_slashed_price_tab',
			array(
				'label'     => __( 'Slashed', 'trx-wcext' ),
				'condition' => array( 'qv_price!' => 'yes' ),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'      => 'qv_slashed_price_typography',
				'selector'  => '#trx-wcext-product-grid-quick-view-{{ID}} div.product .trx-wcext-product-grid-product-summary > .price del',
				'exclude'   => array( 'word_spacing' ),
				'condition' => array( 'qv_price!' => 'yes' ),
			)
		);

		$this->add_control(
			'qv_slashed_price_color',
			array(
				'label'     => __( 'Slashed Price Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => array(
					'default' => Global_Colors::COLOR_TEXT,
				),
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} div.product .trx-wcext-product-grid-product-summary > .price del' => 'color: {{VALUE}}',
					'#trx-wcext-product-grid-quick-view-{{ID}} div.product .trx-wcext-product-grid-product-summary > .price del > span.amount' => 'color: {{VALUE}}',
				),
				'condition' => array( 'qv_price!' => 'yes' ),
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		// Product Description styles
		$this->add_control(
			'qv_desc_heading',
			array(
				'label'     => __( 'Product Description', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'condition' => array( 'qv_desc!' => 'yes' ),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'      => 'qv_desc_typography',
				'selector'  => '#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-qv-desc,
								#trx-wcext-product-grid-quick-view-{{ID}} .woocommerce-variation-description,
								#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-atc-button .out-of-stock',
				'global'    => array(
					'default' => Global_Typography::TYPOGRAPHY_TEXT,
				),
				'condition' => array( 'qv_desc!' => 'yes' ),
			)
		);

		$this->add_control(
			'qv_desc_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-qv-desc,
					 #trx-wcext-product-grid-quick-view-{{ID}} .woocommerce-variation-description,
					 #trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-atc-button .out-of-stock' => 'color: {{VALUE}}',
				),
				'condition' => array( 'qv_desc!' => 'yes' ),
			)
		);

		$this->add_responsive_control(
			'qv_desc_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-qv-desc' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
				'condition'  => array( 'qv_desc!' => 'yes' ),
			)
		);

		// Variations / Grouped Data styles
		$this->add_control(
			'qv_variations_heading',
			array(
				'label'     => __( 'Variations / Grouped Data', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'qv_variations_label_color',
			array(
				'label'     => __( 'Label Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} form.cart table th.label' => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_control(
			'qv_variations_label_background',
			array(
				'label'     => __( 'Label Background', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} form.cart table th.label' => 'background: {{VALUE}}',
				),
			)
		);

		$this->add_responsive_control(
			'qv_variations_label_padding',
			array(
				'label'      => __( 'Label Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} form.cart table th.label' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
				'condition'  => array( 'qv_desc!' => 'yes' ),
			)
		);

		$this->add_responsive_control(
			'qv_variations_swatches_gap',
			array(
				'label'      => __( 'Swatches Gap', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em', 'rem', 'vw', 'custom' ),
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} form.cart table .trx-wcext-swatches' => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'qv_variations_text_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} form.cart table select,
					 #trx-wcext-product-grid-quick-view-{{ID}} form.cart table .select_container:after,
					 #trx-wcext-product-grid-quick-view-{{ID}} form.cart table .trx-wcext-swatch-item-button' => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_control(
			'qv_variations_background_color',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} form.cart table select,
					 #trx-wcext-product-grid-quick-view-{{ID}} form.cart table .select_container:before,
					 #trx-wcext-product-grid-quick-view-{{ID}} form.cart table .trx-wcext-swatch-item' => 'background-color: {{VALUE}}',
				),
			)
		);

		$this->add_control(
			'qv_variations_border_color',
			array(
				'label'     => __( 'Border Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} form.cart table select,
					 #trx-wcext-product-grid-quick-view-{{ID}} form.cart table .trx-wcext-swatch-item' => 'border-color: {{VALUE}}',
				),
			)
		);

		$this->add_control(
			'qv_variations_selected_text_color',
			array(
				'label'     => __( 'Selected Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} form.cart table .trx-wcext-swatch-item-button.selected' => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_control(
			'qv_variations_selected_background_color',
			array(
				'label'     => __( 'Selected Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} form.cart table .trx-wcext-swatch-item.selected' => 'background-color: {{VALUE}}',
				),
			)
		);

		$this->add_control(
			'qv_variations_selected_border_color',
			array(
				'label'     => __( 'Selected Border Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} form.cart table .trx-wcext-swatch-item.selected' => 'border-color: {{VALUE}}',
				),
			)
		);

		$this->add_responsive_control(
			'qv_variations_swatches_dropdown_border_radius',
			array(
				'label'      => __( 'Dropdown Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em', 'rem', 'vw', 'custom' ),
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} form.cart table select:not(.trx-wcext-select-hidden)' => 'border-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'qv_variations_swatches_button_border_radius',
			array(
				'label'      => __( 'Button Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em', 'rem', 'vw', 'custom' ),
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} form.cart table .trx-wcext-swatch-item.trx-wcext-swatch-item-button' => 'border-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'qv_variations_swatches_image_border_radius',
			array(
				'label'      => __( 'Image Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em', 'rem', 'vw', 'custom' ),
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} form.cart table .trx-wcext-swatch-item.trx-wcext-swatch-item-image'
					. ', #trx-wcext-product-grid-quick-view-{{ID}} form.cart table .trx-wcext-swatch-item.trx-wcext-swatch-item-image img' => 'border-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'qv_variations_swatches_color_border_radius',
			array(
				'label'      => __( 'Color Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em', 'rem', 'vw', 'custom' ),
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} form.cart table .trx-wcext-swatch-item.trx-wcext-swatch-item-color'
					. ', #trx-wcext-product-grid-quick-view-{{ID}} form.cart table .trx-wcext-swatch-item.trx-wcext-swatch-item-color .trx-wcext-swatch-inner' => 'border-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'qv_variations_description_margin',
			array(
				'label'      => __( 'Description Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} form.cart .woocommerce-variation .woocommerce-variation-description' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'qv_variations_margin',
			array(
				'label'      => __( 'Variation Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} form.cart .woocommerce-variation' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		// Clear Options link styles
		$this->add_control(
			'qv_variations_clear_heading',
			array(
				'label'     => __( 'Link "Clear Options"', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'qv_variations_clear_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .reset_variations' => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_control(
			'qv_variations_clear_color_hover',
			array(
				'label'     => __( 'Hover Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .reset_variations:hover'
					. ', #trx-wcext-product-grid-quick-view-{{ID}} .reset_variations:focus' => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_responsive_control(
			'qv_variations_clear_spacing',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .reset_variations' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		// Variation Price styles
		$this->add_control(
			'qv_variations_price_heading',
			array(
				'label'     => __( 'Variation Price', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'condition' => array( 'qv_price!' => 'yes' ),
			)
		);

		$this->add_responsive_control(
			'qv_variations_price_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .woocommerce-variation-price .price' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
				'condition'  => array( 'qv_price!' => 'yes' ),
			)
		);

		$this->start_controls_tabs( 'qv_variations_price_style_tabs' );

		$this->start_controls_tab(
			'qv_variations_price_tab',
			array(
				'label'     => __( 'Price', 'trx-wcext' ),
				'condition' => array( 'qv_price!' => 'yes' ),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'      => 'qv_variations_price_typography',
				'global'    => array(
					'default' => Global_Typography::TYPOGRAPHY_TEXT,
				),
				'selector'  => '#trx-wcext-product-grid-quick-view-{{ID}} div.product .woocommerce-variation-price .price',
				'condition' => array( 'qv_price!' => 'yes' ),
			)
		);

		$this->add_control(
			'qv_variations_price_color',
			array(
				'label'     => __( 'Price Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => array(
					'default' => Global_Colors::COLOR_TEXT,
				),
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} div.product .woocommerce-variation-price span.amount' => 'color: {{VALUE}}',
					'#trx-wcext-product-grid-quick-view-{{ID}} .woocommerce-grouped-product-list-item__price,
					 #trx-wcext-product-grid-quick-view-{{ID}} .woocommerce-grouped-product-list-item__price span.amount' => 'color: {{VALUE}}',
				),
				'condition' => array( 'qv_price!' => 'yes' ),
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'qv_variations_slashed_price_tab',
			array(
				'label'     => __( 'Slashed', 'trx-wcext' ),
				'condition' => array( 'qv_price!' => 'yes' ),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'      => 'qv_variations_slashed_price_typography',
				'selector'  => '#trx-wcext-product-grid-quick-view-{{ID}} div.product .woocommerce-variation-price del > span.amount',
				'exclude'   => array( 'word_spacing' ),
				'condition' => array( 'qv_price!' => 'yes' ),
			)
		);

		$this->add_control(
			'qv_variations_slashed_price_color',
			array(
				'label'     => __( 'Slashed Price Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => array(
					'default' => Global_Colors::COLOR_TEXT,
				),
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} div.product .woocommerce-variation-price del' => 'color: {{VALUE}}',
					'#trx-wcext-product-grid-quick-view-{{ID}} div.product .woocommerce-variation-price del > span.amount' => 'color: {{VALUE}}',
					'#trx-wcext-product-grid-quick-view-{{ID}} .woocommerce-grouped-product-list-item__price del' => 'color: {{VALUE}}',
					'#trx-wcext-product-grid-quick-view-{{ID}} .woocommerce-grouped-product-list-item__price del > span.amount' => 'color: {{VALUE}}',
				),
				'condition' => array( 'qv_price!' => 'yes' ),
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		// Add to Cart button styles
		$this->add_control(
			'qv_atc_heading',
			array(
				'label'     => __( 'Product Button', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'condition' => array( 'qv_atc!' => 'yes' ),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'      => 'qv_cta_typography',
				'selector'  => '#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-atc-button button.button.alt,
								#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-atc-button a.button',
				'global'    => array(
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				),
				'condition' => array( 'qv_atc!' => 'yes' ),
			)
		);

		$this->add_responsive_control(
			'qv_cta_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-atc-button button.button.alt,
					 #trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-atc-button a.button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
				'condition'  => array( 'qv_atc!' => 'yes' ),
			)
		);

		$this->start_controls_tabs( 'qv_cta_style_tabs' );

		$this->start_controls_tab(
			'qv_cta_style_tab_normal',
			array(
				'label'     => __( 'Normal', 'trx-wcext' ),
				'condition' => array( 'qv_atc!' => 'yes' ),
			)
		);

		$this->add_control(
			'qv_cta_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-atc-button button.button.alt,
					 #trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-atc-button a.button' => 'color: {{VALUE}};',
				),
				'condition' => array( 'qv_atc!' => 'yes' ),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'      => 'qv_cta_background',
				'types'     => array( 'classic', 'gradient' ),
				'selector'  => '#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-atc-button button.button.alt,
								#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-atc-button a.button',
				'condition' => array( 'qv_atc!' => 'yes' ),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'      => 'qv_cta_border',
				'selector'  => '#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-atc-button button.button.alt,
								#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-atc-button a.button',
				'condition' => array( 'qv_atc!' => 'yes' ),
			)
		);

		$this->add_control(
			'qv_cta_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-atc-button button.button.alt,
					 #trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-atc-button a.button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				),
				'condition'  => array( 'qv_atc!' => 'yes' ),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'      => 'qv_cta_shadow',
				'selector'  => '#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-atc-button button.button.alt,
								#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-atc-button a.button',
				'condition' => array( 'qv_atc!' => 'yes' ),
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'qv_cta_style_tab_hover',
			array(
				'label'     => __( 'Hover', 'trx-wcext' ),
				'condition' => array( 'qv_atc!' => 'yes' ),
			)
		);

		$this->add_control(
			'qv_cta_color_hover',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-atc-button button.button.alt:hover,
					 #trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-atc-button a.button:hover' => 'color: {{VALUE}}',
				),
				'condition' => array( 'qv_atc!' => 'yes' ),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'      => 'qv_cta_background_hover',
				'types'     => array( 'classic', 'gradient' ),
				'selector'  => '#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-atc-button button.button.alt:hover,
								#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-atc-button a.button:hover',
				'condition' => array( 'qv_atc!' => 'yes' ),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'      => 'qv_cta_border_hover',
				'selector'  => '#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-atc-button button.button.alt:hover,
								#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-atc-button a.button:hover',
				'condition' => array( 'qv_atc!' => 'yes' ),
			)
		);

		$this->add_control(
			'qv_cta_radius_hover',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-atc-button button.button.alt:hover,
					 #trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-atc-button a.button:hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				),
				'condition'  => array( 'qv_atc!' => 'yes' ),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'      => 'qv_cta_shadow_hover',
				'selector'  => '#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-atc-button button.button.alt:hover,
								#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-atc-button a.button:hover',
				'condition' => array( 'qv_atc!' => 'yes' ),
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		// 
		$this->add_control(
			'qv_cart_heading',
			array(
				'label'     => __( 'Link "View Cart"', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'condition' => array( 'qv_atc!' => 'yes' ),
			)
		);

		$this->add_control(
			'qv_cart_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .added_to_cart' => 'color: {{VALUE}}',
				),
				'condition' => array( 'qv_atc!' => 'yes' ),
			)
		);

		$this->add_control(
			'qv_cart_color_hover',
			array(
				'label'     => __( 'Hover Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .added_to_cart:hover' => 'color: {{VALUE}}',
				),
				'condition' => array( 'qv_atc!' => 'yes' ),
			)
		);

		$this->add_responsive_control(
			'qv_cart_spacing',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .added_to_cart' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
				'condition'  => array( 'qv_atc!' => 'yes' ),
			)
		);

		// Product Meta styles
		$this->add_control(
			'qv_meta_heading',
			array(
				'label'     => __( 'Product Meta', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'condition' => array( 'qv_meta!' => 'yes' ),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'      => 'qv_meta_typography',
				'selector'  => '#trx-wcext-product-grid-quick-view-{{ID}} .product_meta > span',
				'condition' => array( 'qv_meta!' => 'yes' ),
			)
		);

		$this->add_responsive_control(
			'qv_meta_gap',
			array(
				'label'      => __( 'Gap', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em', 'rem', 'vw', 'custom' ),
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-qv-meta .product_meta' => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'qv_meta_name_color',
			array(
				'label'     => __( 'Meta Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .product_meta > span' => 'color: {{VALUE}};',
				),
				'condition' => array( 'qv_meta!' => 'yes' ),
			)
		);

		$this->add_control(
			'qv_meta_value_color',
			array(
				'label'     => __( 'Meta Value Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .product_meta > span span' => 'color: {{VALUE}};',
				),
				'condition' => array( 'qv_meta!' => 'yes' ),
			)
		);

		$this->add_control(
			'qv_meta_link_color',
			array(
				'label'     => __( 'Meta Link Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .product_meta > span a' => 'color: {{VALUE}};',
				),
				'condition' => array( 'qv_meta!' => 'yes' ),
			)
		);

		$this->add_control(
			'qv_meta_link_hover',
			array(
				'label'     => __( 'Meta Link Hover', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .product_meta > span a:hover' => 'color: {{VALUE}};',
				),
				'condition' => array( 'qv_meta!' => 'yes' ),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'qv_meta_border',
				'selector' => '#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-qv-meta',
			)
		);

		$this->add_responsive_control(
			'qv_meta_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em', 'rem', 'vw', 'custom' ),
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-qv-meta' => 'border-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'qv_meta_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'allowed_dimensions' => array( 'top', 'bottom' ),
				'default' => array(
					'unit' => 'px',
					'top' => '',
					'bottom' => '',
					'left' => 'auto',
					'right' => 'auto',
				),
				'selectors'  => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-qv-meta' => 'padding-top: {{TOP}}{{UNIT}}; padding-bottom: {{BOTTOM}}{{UNIT}};',
				),
				'condition'  => array( 'qv_meta!' => 'yes' ),
			)
		);

		$this->add_responsive_control(
			'qv_meta_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'allowed_dimensions' => array( 'top', 'bottom' ),
				'default' => array(
					'unit' => 'px',
					'top' => '',
					'bottom' => '',
					'left' => 'auto',
					'right' => 'auto',
				),
				'selectors'  => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-product-grid-qv-meta' => 'margin-top: {{TOP}}{{UNIT}}; margin-bottom: {{BOTTOM}}{{UNIT}};',
				),
				'condition'  => array( 'qv_meta!' => 'yes' ),
			)
		);

		// Quantity field styles
		$this->add_control(
			'qv_quantity_wrapper_heading',
			array(
				'label'     => __( 'Quantity Field Wrapper', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'qv_quantitiy_wrapper_background',
				'types'    => array( 'classic', 'gradient' ),
				'selector' => '#trx-wcext-product-grid-quick-view-{{ID}} div.quantity',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'qv_quantitiy_wrapper_border',
				'selector' => '#trx-wcext-product-grid-quick-view-{{ID}} div.quantity',
			)
		);

		$this->add_responsive_control(
			'qv_quantitiy_wrapper_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} div.quantity' => 'border-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		// Quantity field styles
		$this->add_control(
			'qv_quantity_heading',
			array(
				'label'     => __( 'Quantity Field', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_responsive_control(
			'qv_quantitiy_width',
			array(
				'label'      => __( 'Width', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px'  => array( 'min' => 30, 'max' => 200, 'step' => 1 ),
					'em'  => array( 'min' => 2, 'max' => 10, 'step' => 0.1 ),
					'rem' => array( 'min' => 2, 'max' => 10, 'step' => 0.1 ),
				),
				'selectors'  => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} div.quantity input[type="number"]' => 'width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'qv_quantitiy_typography',
				'global'   => array(
					'default' => Global_Typography::TYPOGRAPHY_TEXT,
				),
				'selector' => '#trx-wcext-product-grid-quick-view-{{ID}} div.quantity .qty',
			)
		);

		$this->add_control(
			'qv_quantitiy_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} div.quantity .qty' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'qv_quantitiy_placeholder_color',
			array(
				'label'     => __( 'Placeholder Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} div.quantity .qty[placeholder]::placeholder' => 'color: {{VALUE}};',
					'#trx-wcext-product-grid-quick-view-{{ID}} div.quantity .qty[placeholder]::-moz-placeholder' => 'color: {{VALUE}};',
					'#trx-wcext-product-grid-quick-view-{{ID}} div.quantity .qty[placeholder]::-webkit-input-placeholder' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'qv_quantitiy_background',
				'types'    => array( 'classic', 'gradient' ),
				'selector' => '#trx-wcext-product-grid-quick-view-{{ID}} div.quantity .qty',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'qv_quantitiy_border',
				'selector' => '#trx-wcext-product-grid-quick-view-{{ID}} div.quantity .qty',
			)
		);

		$this->add_responsive_control(
			'qv_quantitiy_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} div.quantity .qty' => 'border-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		// Quantity inc/dec button styles
		$this->add_control(
			'qv_quantity_incdec_heading',
			array(
				'label'     => __( 'Quantity Inc/Dec', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'qv_quantitiy_incdec_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} div.quantity .q_inc' => 'color: {{VALUE}};',
					'#trx-wcext-product-grid-quick-view-{{ID}} div.quantity .q_dec' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'qv_quantitiy_incdec_background',
				'types'    => array( 'classic', 'gradient' ),
				'selector' => '#trx-wcext-product-grid-quick-view-{{ID}} div.quantity .q_inc,
								#trx-wcext-product-grid-quick-view-{{ID}} div.quantity .q_dec',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'qv_quantitiy_incdec_border',
				'selector' => '#trx-wcext-product-grid-quick-view-{{ID}} div.quantity .q_inc,
								#trx-wcext-product-grid-quick-view-{{ID}} div.quantity .q_dec',
			)
		);

		$this->add_responsive_control(
			'qv_quantitiy_incdec_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} div.quantity .q_inc,
					 #trx-wcext-product-grid-quick-view-{{ID}} div.quantity .q_dec' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Style Tab: Quick View Slider
	 */
	public function register_style_quick_view_slider_section() {

		$this->start_controls_section(
			'quick_view_slider_style',
			array(
				'label'     => __( 'Quick View Carousel', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'style' => 'default',
				),
			)
		);

		$this->add_control(
			'qv_dots_heading',
			array(
				'label' => __( 'Dots', 'trx-wcext' ),
				'type'  => Controls_Manager::HEADING,
			)
		);

		$this->add_responsive_control(
			'carousel_dot_size',
			array(
				'label'      => __( 'Size', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .flex-control-nav a' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->start_controls_tabs( 'qv_dots_tabs' );

		$this->start_controls_tab( 'qv_dots_tab_normal', array( 'label' => __( 'Normal', 'trx-wcext' ) ) );

		$this->add_control(
			'carousel_dot_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => array(
					'default' => Global_Colors::COLOR_SECONDARY,
				),
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .flex-control-nav a' => 'background-color: {{VALUE}}',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'carousel_dot_border',
				'selector' => '#trx-wcext-product-grid-quick-view-{{ID}} .flex-control-nav a',
			)
		);

		$this->add_responsive_control(
			'carousel_dot_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .flex-control-nav a' => 'border-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab( 'qv_dots_tab_hover', array( 'label' => __( 'Hover', 'trx-wcext' ) ) );

		$this->add_control(
			'carousel_dot_color_hover',
			array(
				'label'     => __( 'Hover Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => array(
					'default' => Global_Colors::COLOR_PRIMARY,
				),
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .flex-control-nav a:hover' => 'background-color: {{VALUE}}',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'carousel_dot_border_hover',
				'selector' => '#trx-wcext-product-grid-quick-view-{{ID}} .flex-control-nav a:hover',
			)
		);

		$this->add_responsive_control(
			'carousel_dot_border_radius_hover',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .flex-control-nav a:hover' => 'border-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab( 'qv_dots_tab_active', array( 'label' => __( 'Active', 'trx-wcext' ) ) );

		$this->add_control(
			'carousel_dot_active_color',
			array(
				'label'     => __( 'Active Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => array(
					'default' => Global_Colors::COLOR_PRIMARY,
				),
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .flex-control-nav a.flex-active' => 'background-color: {{VALUE}}',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'carousel_dot_border_active',
				'selector' => '#trx-wcext-product-grid-quick-view-{{ID}} .flex-control-nav a.flex-active',
			)
		);

		$this->add_responsive_control(
			'carousel_dot_border_radius_active',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .flex-control-nav a.flex-active' => 'border-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_control(
			'qv_arrow_heading',
			array(
				'label'     => __( 'Arrow', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_responsive_control(
			'arrows_pos',
			array(
				'label'      => __( 'Position', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array( 'min' => -100, 'max' => 100 ),
					'em' => array( 'min' => -10, 'max' => 10, 'step' => 0.1 ),
					'rem' => array( 'min' => -10, 'max' => 10, 'step' => 0.1 ),
				),
				'selectors'  => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-arrow-prev' => 'left: {{SIZE}}{{UNIT}};',
					'#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-arrow-next' => 'right: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'carousel_arrow_size',
			array(
				'label'      => __( 'Size', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-slider-arrow svg' => 'height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->start_controls_tabs( 'qv_arrow_tabs' );

		$this->start_controls_tab( 'qv_arrow_tab_normal', array( 'label' => __( 'Normal', 'trx-wcext' ) ) );

		$this->add_control(
			'arrow_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => array(
					'default' => Global_Colors::COLOR_PRIMARY,
				),
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-slider-arrow' => 'color: {{VALUE}} !important',
				),
			)
		);

		$this->add_control(
			'carousel_arrow_background',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-slider-arrow' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'carousel_arrow_border',
				'selector' => '#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-slider-arrow',
			)
		);

		$this->add_responsive_control(
			'carousel_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-slider-arrow' => 'border-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'carousel_arrow_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-slider-arrow' => 'padding: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab( 'qv_arrow_tab_hover', array( 'label' => __( 'Hover', 'trx-wcext' ) ) );

		$this->add_control(
			'arrow_color_hover',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => array(
					'default' => Global_Colors::COLOR_PRIMARY,
				),
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-slider-arrow:hover' => 'color: {{VALUE}} !important',
				),
			)
		);

		$this->add_control(
			'carousel_arrow_background_hover',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-slider-arrow:hover' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'carousel_arrow_border_hover',
				'selector' => '#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-slider-arrow:hover',
			)
		);

		$this->add_responsive_control(
			'carousel_border_radius_hover',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .trx-wcext-slider-arrow:hover' => 'border-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	/**
	 * Render Quick View modal markup.
	 */
	public function quick_view_modal() {

		$settings   = $this->get_settings_for_display();
		$quick_view = $settings['quick_view'];

		if ( 'yes' === $quick_view ) {
			wp_enqueue_script( 'wc-add-to-cart-variation' );
			do_action( 'trx_wcext_action/load_scripts', 'swatches' );

			$widget_id = $this->get_id();

			?>
			<div id="trx-wcext-product-grid-quick-view-<?php echo esc_attr( $widget_id ); ?>" class="trx-wcext-product-grid-quick-view">
				<div class="trx-wcext-product-grid-quick-view-back">
					<div class="trx-wcext-product-grid-quick-view-loader"></div>
				</div>
				<div class="trx-wcext-product-grid-quick-view-modal">
					<div class="trx-wcext-product-grid-content-main-wrapper"><?php /*Don't remove this html comment*/ ?><!--
					--><div class="trx-wcext-product-grid-content-main">
							<div class="trx-wcext-product-grid-lightbox-content">
								<span tabindex="0" class="trx-wcext-product-grid-quick-view-close"><?php
									$this->render_common_icon( 'qv_close_icon', array(
										// 'default_icon' => 'fas fa-times',
										'default_icon_html' => Plugin::instance()->utils->get_default_close_icon_html(),
										'tag_name' => 'span'
									) );
								?></span>

								<div class="trx-wcext-product-grid-qv-badge">
									<div class="corner">
										<span><?php echo esc_html__( 'Sale!', 'trx-wcext' ); ?></span>
									</div>
								</div>

								<div class="trx-wcext-product-grid-quick-view-content woocommerce single-product"></div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<?php
		}
	}

}
