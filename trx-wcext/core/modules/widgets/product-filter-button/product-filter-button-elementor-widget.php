<?php
namespace TrxWcext\Core\Modules\Widgets\ProductFilterButton;

use TrxWcext\Plugin;
use TrxWcext\Core\Api\Elementor\BaseWidget;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ProductFilterButtonElementorWidget extends BaseWidget {

	/**
	 * Get widget name.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'trx-wcext-product-filter-button';
	}

	/**
	 * Get widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return __( 'Product Grid Filter: Button', 'trx-wcext' );
	}

	/**
	 * Get widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-dual-button trx-wcext-elementor-widget-icon';
	}

	/**
	 * Get widget categories.
	 *
	 * @return array
	 */
	public function get_categories() {
		return array( 'trx-wcext-widgets' );
	}

	/**
	 * Get widget keywords.
	 *
	 * @return array
	 */
	public function get_keywords() {
		return array( 'product', 'filter', 'button', 'offcanvas', 'sidebar', 'toggle', 'woocommerce' );
	}

	/**
	 * Register widget controls.
	 */
	protected function register_controls() {

		// Content > General
		$this->register_content_general_controls();

		// Style > Button
		$this->register_style_button_controls();

		// Style > Panel
		$this->register_style_panel_controls();

		// Style > Close Button
		$this->register_style_close_controls();

		// Style > Show Results Button
		$this->register_style_show_results_controls();

		// Style > Overlay
		$this->register_style_overlay_controls();
	}

	/**
	 * Register content general controls.
	 */
	protected function register_content_general_controls() {

		$this->start_controls_section(
			'section_general',
			array(
				'label' => __( 'General', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'button_text',
			array(
				'label'   => __( 'Button Text', 'trx-wcext' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'Filters', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'button_icon',
			array(
				'label'   => __( 'Button Icon', 'trx-wcext' ),
				'type'    => Controls_Manager::ICONS,
				'default' => array(
					'value'   => 'fas fa-sliders-h',
					'library' => 'fa-solid',
				),
			)
		);

		$this->add_control(
			'icon_position',
			array(
				'label'   => __( 'Icon Position', 'trx-wcext' ),
				'type'    => Controls_Manager::CHOOSE,
				'options' => array(
					'left'  => array(
						'title' => __( 'Left', 'trx-wcext' ),
						'icon'  => 'eicon-h-align-left',
					),
					'right' => array(
						'title' => __( 'Right', 'trx-wcext' ),
						'icon'  => 'eicon-h-align-right',
					),
				),
				'default' => 'left',
				'toggle'  => false,
			)
		);

		$this->add_control(
			'container_id',
			array(
				'label'       => __( 'Container Selector', 'trx-wcext' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'placeholder' => '#filters-container',
				'description' => __( 'CSS selector (ID or class) of the container with filter widgets.', 'trx-wcext' ),
				'label_block' => true,
				'separator'   => 'before',
			)
		);

		// Build breakpoint options from Elementor
		$bp_options = array();
		$breakpoints = Plugin::instance()->elementor->get_breakpoints();
		foreach ( $breakpoints as $bp_name => $bp_value ) {
			// if ( in_array( $bp_name, array( 'widescreen' ) ) ) {	// , 'desktop'
			// 	continue;
			// }
			$bp_options[ $bp_name ] = ucfirst( str_replace( '_', ' ', $bp_name ) ) . ( $bp_value <= 50000 ? ' (' . $bp_value . 'px)' : '' );
		}
		if ( empty( $bp_options ) ) {
			$bp_options = array(
				'tablet' => __( 'Tablet (1279px)', 'trx-wcext' ),
				'mobile' => __( 'Mobile (767px)', 'trx-wcext' ),
			);
		}

		$this->add_control(
			'breakpoint',
			array(
				'label'   => __( 'Show Button at Breakpoint', 'trx-wcext' ),
				'type'    => Controls_Manager::SELECT,
				'options' => $bp_options,
				'default' => 'tablet',
				'description' => __( 'The button will appear at this breakpoint and below. Above it, the filter container stays visible in its normal position.', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'show_close_button',
			array(
				'label'        => __( 'Show Close Button', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Yes', 'trx-wcext' ),
				'label_off'    => __( 'No', 'trx-wcext' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'close_icon',
			array(
				'label'   => __( 'Close Icon', 'trx-wcext' ),
				'type'    => Controls_Manager::ICONS,
				'default' => array(
					'value'   => '',
					'library' => '',
				),
				'description' => __( 'Leave empty to use the default close icon (×).', 'trx-wcext' ),
				'condition'   => array(
					'show_close_button' => 'yes',
				),
			)
		);

		$this->add_control(
			'panel_position',
			array(
				'label'   => __( 'Panel Position', 'trx-wcext' ),
				'type'    => Controls_Manager::CHOOSE,
				'options' => array(
					'left'  => array(
						'title' => __( 'Left', 'trx-wcext' ),
						'icon'  => 'eicon-h-align-left',
					),
					'right' => array(
						'title' => __( 'Right', 'trx-wcext' ),
						'icon'  => 'eicon-h-align-right',
					),
				),
				'default' => 'left',
				'toggle'  => false,
				'description' => __( 'The edge of the screen from which the filter panel will slide in.', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'show_results_heading',
			array(
				'label'     => __( 'Button "Show Results"', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'show_results_button',
			array(
				'label'        => __( 'Show "Show Results" Button', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Yes', 'trx-wcext' ),
				'label_off'    => __( 'No', 'trx-wcext' ),
				'return_value' => 'yes',
				'default'      => '',
			)
		);

		$this->add_control(
			'show_results_counter',
			array(
				'label'        => __( 'Show Counter', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Yes', 'trx-wcext' ),
				'label_off'    => __( 'No', 'trx-wcext' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array(
					'show_results_button' => 'yes',
				),
			)
		);

		$this->add_control(
			'show_results_text',
			array(
				'label'       => __( 'Button Text', 'trx-wcext' ),
				'type'        => Controls_Manager::TEXT,
				/* translators: %d: the number of matching products. */
				'default'     => __( 'Show Results (%d)', 'trx-wcext' ),
				/* translators: %d: the number of matching products. */
				'placeholder' => __( 'Show Results (%d)', 'trx-wcext' ),
				/* translators: %d: the number of matching products. */
				'description' => __( 'Use %d as a placeholder for the number of products.', 'trx-wcext' ),
				'label_block' => true,
				'condition'   => array(
					'show_results_button' => 'yes',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Register style controls for the button.
	 */
	protected function register_style_button_controls() {

		$this->start_controls_section(
			'style_button',
			array(
				'label' => __( 'Button', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'button_typography',
				'selector' => '{{WRAPPER}} .trx-wcext-pfb-button',
			)
		);

		$this->start_controls_tabs( 'button_state_tabs' );

		// Normal
		$this->start_controls_tab(
			'button_tab_normal',
			array( 'label' => __( 'Normal', 'trx-wcext' ) )
		);

		$this->add_control(
			'button_text_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pfb-button' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'button_bg_color',
			array(
				'label'     => __( 'Background', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pfb-button' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'button_border',
				'selector' => '{{WRAPPER}} .trx-wcext-pfb-button',
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'button_box_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-pfb-button',
			)
		);

		$this->end_controls_tab();

		// Hover
		$this->start_controls_tab(
			'button_tab_hover',
			array( 'label' => __( 'Hover', 'trx-wcext' ) )
		);

		$this->add_control(
			'button_text_color_hover',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pfb-button:hover' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'button_bg_color_hover',
			array(
				'label'     => __( 'Background', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pfb-button:hover' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'button_border_hover',
				'selector' => '{{WRAPPER}} .trx-wcext-pfb-button:hover',
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'button_box_shadow_hover',
				'selector' => '{{WRAPPER}} .trx-wcext-pfb-button:hover',
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_responsive_control(
			'button_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pfb-button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
				'separator'  => 'before',
			)
		);

		$this->add_responsive_control(
			'button_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pfb-button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'button_icon_size',
			array(
				'label'      => __( 'Icon Size', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array( 'min' => 10, 'max' => 60 ),
					'em' => array( 'min' => 0.5, 'max' => 4, 'step' => 0.1 ),
					'rem' => array( 'min' => 0.5, 'max' => 4, 'step' => 0.1 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pfb-icon' => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .trx-wcext-pfb-icon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'button_icon_spacing',
			array(
				'label'      => __( 'Icon Spacing', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 30 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pfb-button' => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'button_icon_vertical_offset',
			array(
				'label'      => __( 'Icon Vertical Offset', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array( 'min' => -30, 'max' => 30 ),
					'em' => array( 'min' => -3, 'max' => 3, 'step' => 0.1 ),
					'rem' => array( 'min' => -3, 'max' => 3, 'step' => 0.1 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pfb-icon' => 'transform: translateY({{SIZE}}{{UNIT}});',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Register style controls for the panel.
	 */
	protected function register_style_panel_controls() {

		$this->start_controls_section(
			'style_panel',
			array(
				'label' => __( 'Panel', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'panel_width',
			array(
				'label'      => __( 'Width', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array( 'min' => 200, 'max' => 800 ),
					'%'  => array( 'min' => 20, 'max' => 100 ),
					'vw' => array( 'min' => 20, 'max' => 100 ),
				),
				'default'    => array(
					'size' => 300,
					'unit' => 'px',
				),
				'selectors'  => array(
					'.trx-wcext-pfb-offcanvas[data-trx-wcext-pfb-owner="{{ID}}"]' => 'width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'panel_bg_color',
			array(
				'label'   => __( 'Background', 'trx-wcext' ),
				'type'    => Controls_Manager::COLOR,
				'default' => '#ffffff',
				'selectors'  => array(
					'.trx-wcext-pfb-offcanvas[data-trx-wcext-pfb-owner="{{ID}}"]' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'panel_border',
				'selector' => '.trx-wcext-pfb-offcanvas[data-trx-wcext-pfb-owner="{{ID}}"]',
			)
		);

		$this->add_responsive_control(
			'panel_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'default'    => array(
					'top'    => '20',
					'right'  => '20',
					'bottom' => '20',
					'left'   => '20',
					'unit'   => 'px',
				),
				'selectors'  => array(
					'.trx-wcext-pfb-offcanvas[data-trx-wcext-pfb-owner="{{ID}}"]' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'panel_box_shadow',
				'selector' => '.trx-wcext-pfb-offcanvas[data-trx-wcext-pfb-owner="{{ID}}"]',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Register style controls for the close button.
	 */
	protected function register_style_close_controls() {

		$this->start_controls_section(
			'style_close',
			array(
				'label'     => __( 'Close Button', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'show_close_button' => 'yes',
				),
			)
		);

		$this->add_responsive_control(
			'close_icon_size',
			array(
				'label'      => __( 'Size', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array( 'min' => 10, 'max' => 50 ),
				),
				'default'    => array(
					'size' => 24,
					'unit' => 'px',
				),
				'selectors'  => array(
					'.trx-wcext-pfb-offcanvas[data-trx-wcext-pfb-owner="{{ID}}"] > .trx-wcext-pfb-close' => 'font-size: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'close_position_top',
			array(
				'label'      => __( 'Top Offset', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 100 ),
				),
				'default'    => array(
					'size' => '',
					'unit' => 'px',
				),
				'selectors'  => array(
					'.trx-wcext-pfb-offcanvas[data-trx-wcext-pfb-owner="{{ID}}"] > .trx-wcext-pfb-close' => 'top: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'close_position_side',
			array(
				'label'      => __( 'Side Offset', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 100 ),
				),
				'default'    => array(
					'size' => '',
					'unit' => 'px',
				),
				'selectors'  => array(
					'.trx-wcext-pfb-offcanvas[data-trx-wcext-pfb-owner="{{ID}}"] > .trx-wcext-pfb-close' => 'right: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->start_controls_tabs( 'close_state_tabs' );

		// Normal
		$this->start_controls_tab(
			'close_tab_normal',
			array( 'label' => __( 'Normal', 'trx-wcext' ) )
		);

		$this->add_control(
			'close_color',
			array(
				'label'   => __( 'Color', 'trx-wcext' ),
				'type'    => Controls_Manager::COLOR,
				'default' => '#333333',
				'selectors' => array(
					'.trx-wcext-pfb-offcanvas[data-trx-wcext-pfb-owner="{{ID}}"] > .trx-wcext-pfb-close' => 'color: {{VALUE}};',
					'.trx-wcext-pfb-offcanvas[data-trx-wcext-pfb-owner="{{ID}}"] > .trx-wcext-pfb-close svg' => 'fill: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'close_bg_color',
			array(
				'label' => __( 'Background', 'trx-wcext' ),
				'type'  => Controls_Manager::COLOR,
				'selectors' => array(
					'.trx-wcext-pfb-offcanvas[data-trx-wcext-pfb-owner="{{ID}}"] > .trx-wcext-pfb-close' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'close_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'.trx-wcext-pfb-offcanvas[data-trx-wcext-pfb-owner="{{ID}}"] > .trx-wcext-pfb-close' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		// $this->add_responsive_control(
		// 	'close_padding',
		// 	array(
		// 		'label'      => __( 'Padding', 'trx-wcext' ),
		// 		'type'       => Controls_Manager::DIMENSIONS,
		// 		'size_units' => array( 'px' ),
		// 		// 'default'    => array(
		// 		// 	'top'    => '5',
		// 		// 	'right'  => '5',
		// 		// 	'bottom' => '5',
		// 		// 	'left'   => '5',
		// 		// 	'unit'   => 'px',
		// 		// ),
		// 	)
		// );

		$this->end_controls_tab();

		// Hover
		$this->start_controls_tab(
			'close_tab_hover',
			array( 'label' => __( 'Hover', 'trx-wcext' ) )
		);

		$this->add_control(
			'close_color_hover',
			array(
				'label' => __( 'Color', 'trx-wcext' ),
				'type'  => Controls_Manager::COLOR,
				'selectors' => array(
					'.trx-wcext-pfb-offcanvas[data-trx-wcext-pfb-owner="{{ID}}"] > .trx-wcext-pfb-close:hover' => 'color: {{VALUE}};',
					'.trx-wcext-pfb-offcanvas[data-trx-wcext-pfb-owner="{{ID}}"] > .trx-wcext-pfb-close:hover svg' => 'fill: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'close_bg_color_hover',
			array(
				'label' => __( 'Background', 'trx-wcext' ),
				'type'  => Controls_Manager::COLOR,
				'selectors' => array(
					'.trx-wcext-pfb-offcanvas[data-trx-wcext-pfb-owner="{{ID}}"] > .trx-wcext-pfb-close:hover' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	/**
	 * Register style controls for the "Show Results" button.
	 */
	protected function register_style_show_results_controls() {

		$this->start_controls_section(
			'style_show_results',
			array(
				'label'     => __( '"Show Results" Button', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'show_results_button' => 'yes',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'show_results_typography',
				'selector' => '.trx-wcext-pfb-offcanvas[data-trx-wcext-pfb-owner="{{ID}}"] > .trx-wcext-pfb-show-results',
			)
		);

		$this->add_responsive_control(
			'show_results_offset_bottom',
			array(
				'label'      => __( 'Bottom Offset', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 100 ),
				),
				'default'    => array(
					'size' => '',
					'unit' => 'px',
				),
				'separator'  => 'before',
				'selectors'  => array(
					'.trx-wcext-pfb-offcanvas[data-trx-wcext-pfb-owner="{{ID}}"] > .trx-wcext-pfb-show-results' => 'bottom: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'show_results_offset_left',
			array(
				'label'      => __( 'Left Offset', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 100 ),
				),
				'default'    => array(
					'size' => '',
					'unit' => 'px',
				),
				'selectors'  => array(
					'.trx-wcext-pfb-offcanvas[data-trx-wcext-pfb-owner="{{ID}}"] > .trx-wcext-pfb-show-results' => 'left: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'show_results_offset_right',
			array(
				'label'      => __( 'Right Offset', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 100 ),
				),
				'default'    => array(
					'size' => '',
					'unit' => 'px',
				),
				'selectors'  => array(
					'.trx-wcext-pfb-offcanvas[data-trx-wcext-pfb-owner="{{ID}}"] > .trx-wcext-pfb-show-results' => 'right: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->start_controls_tabs( 'show_results_state_tabs' );

		// Normal
		$this->start_controls_tab(
			'show_results_tab_normal',
			array( 'label' => __( 'Normal', 'trx-wcext' ) )
		);

		$this->add_control(
			'show_results_text_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'.trx-wcext-pfb-offcanvas[data-trx-wcext-pfb-owner="{{ID}}"] > .trx-wcext-pfb-show-results' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'show_results_bg_color',
			array(
				'label'     => __( 'Background', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'.trx-wcext-pfb-offcanvas[data-trx-wcext-pfb-owner="{{ID}}"] > .trx-wcext-pfb-show-results' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'show_results_border',
				'selector' => '.trx-wcext-pfb-offcanvas[data-trx-wcext-pfb-owner="{{ID}}"] > .trx-wcext-pfb-show-results',
			)
		);

		$this->add_responsive_control(
			'show_results_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'.trx-wcext-pfb-offcanvas[data-trx-wcext-pfb-owner="{{ID}}"] > .trx-wcext-pfb-show-results' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
				'separator'  => 'before',
			)
		);

		$this->add_responsive_control(
			'show_results_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'.trx-wcext-pfb-offcanvas[data-trx-wcext-pfb-owner="{{ID}}"] > .trx-wcext-pfb-show-results' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'show_results_box_shadow',
				'selector' => '.trx-wcext-pfb-offcanvas[data-trx-wcext-pfb-owner="{{ID}}"] > .trx-wcext-pfb-show-results',
			)
		);

		$this->end_controls_tab();

		// Hover
		$this->start_controls_tab(
			'show_results_tab_hover',
			array( 'label' => __( 'Hover', 'trx-wcext' ) )
		);

		$this->add_control(
			'show_results_text_color_hover',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'.trx-wcext-pfb-offcanvas[data-trx-wcext-pfb-owner="{{ID}}"] > .trx-wcext-pfb-show-results:hover' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'show_results_bg_color_hover',
			array(
				'label'     => __( 'Background', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'.trx-wcext-pfb-offcanvas[data-trx-wcext-pfb-owner="{{ID}}"] > .trx-wcext-pfb-show-results:hover' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'show_results_border_hover',
				'selector' => '.trx-wcext-pfb-offcanvas[data-trx-wcext-pfb-owner="{{ID}}"] > .trx-wcext-pfb-show-results:hover',
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'show_results_box_shadow_hover',
				'selector' => '.trx-wcext-pfb-offcanvas[data-trx-wcext-pfb-owner="{{ID}}"] > .trx-wcext-pfb-show-results:hover',
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	/**
	 * Register style controls for the overlay.
	 */
	protected function register_style_overlay_controls() {

		$this->start_controls_section(
			'style_overlay',
			array(
				'label' => __( 'Overlay', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'overlay_color',
			array(
				'label'   => __( 'Overlay Color', 'trx-wcext' ),
				'type'    => Controls_Manager::COLOR,
				'default' => 'rgba(0,0,0,0.5)',
				'selectors'  => array(
					'.trx-wcext-pfb-overlay[data-trx-wcext-pfb-owner="{{ID}}"]' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Render the widget output.
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();

		do_action( 'trx_wcext_action/load_scripts', 'product-filter-button' );

		$container_id      = ! empty( $settings['container_id'] ) ? $settings['container_id'] : '';
		$button_text       = ! empty( $settings['button_text'] ) ? $settings['button_text'] : '';
		$icon_position     = ! empty( $settings['icon_position'] ) ? $settings['icon_position'] : 'left';
		$panel_position    = ! empty( $settings['panel_position'] ) ? $settings['panel_position'] : 'left';
		$breakpoint_key    = ! empty( $settings['breakpoint'] ) ? $settings['breakpoint'] : 'tablet';
		$show_close        = ! empty( $settings['show_close_button'] ) && 'yes' === $settings['show_close_button'];
		$show_results      = ! empty( $settings['show_results_button'] ) && 'yes' === $settings['show_results_button'];
		$show_results_counter = $show_results && ! empty( $settings['show_results_counter'] ) && 'yes' === $settings['show_results_counter'];
		/* translators: %d: the number of matching products. */
		$show_results_text = $show_results && ! empty( $settings['show_results_text'] ) ? $settings['show_results_text'] : __( 'Show Results (%d)', 'trx-wcext' );

		// Get the breakpoint value in px
		$breakpoints    = Plugin::instance()->elementor->get_breakpoints();
		$breakpoint_val = ! empty( $breakpoints[ $breakpoint_key ] ) ? (int) $breakpoints[ $breakpoint_key ] : 1279;

		$widget_id = $this->get_id();

		// Build close button icon HTML for JS injection
		$close_icon_html = '';
		if ( $show_close ) {
			if ( ! empty( $settings['close_icon']['value'] ) ) {
				ob_start();
				\Elementor\Icons_Manager::render_icon( $settings['close_icon'], array( 'aria-hidden' => 'true' ) );
				$close_icon_html = ob_get_clean();
			} else {
				$close_icon_html = Plugin::instance()->utils->get_default_close_icon_html();
			}
		}
		?>
		<div class="trx-wcext-pfb-wrapper"
			data-trx-wcext-pfb-id="<?php echo esc_attr( $widget_id ); ?>"
			data-trx-wcext-pfb-container="<?php echo esc_attr( $container_id ); ?>"
			data-trx-wcext-pfb-breakpoint="<?php echo esc_attr( $breakpoint_val ); ?>"
			data-trx-wcext-pfb-position="<?php echo esc_attr( $panel_position ); ?>"
			data-trx-wcext-pfb-show-close="<?php echo esc_attr( $show_close ? '1' : '0' ); ?>"
			data-trx-wcext-pfb-show-results="<?php echo esc_attr( $show_results ? '1' : '0' ); ?>"
			data-trx-wcext-pfb-show-results-counter="<?php echo esc_attr( $show_results_counter ? '1' : '0' ); ?>"
			data-trx-wcext-pfb-show-results-text="<?php echo esc_attr( $show_results_text ); ?>">
			<?php if ( $show_close && $close_icon_html ) { ?>
				<template class="trx-wcext-pfb-close-icon-tpl"><?php Plugin::instance()->html->show_layout( $close_icon_html ); ?></template>
			<?php } ?>
			<span class="trx-wcext-pfb-button" tabindex="0" role="button" aria-label="<?php echo esc_attr( $button_text ? $button_text : __( 'Filter Products', 'trx-wcext' ) ); ?>">
				<?php if ( $icon_position === 'left' ) {
					$this->render_button_icon( $settings );
				} ?>
				<?php if ( $button_text ) { ?>
					<span class="trx-wcext-pfb-text"><?php echo esc_html( $button_text ); ?></span>
				<?php } ?>
				<?php if ( $icon_position === 'right' ) {
					$this->render_button_icon( $settings );
				} ?>
			</span>
		</div>
		<?php
	}

	/**
	 * Render button icon.
	 *
	 * @param array $settings Widget settings.
	 */
	protected function render_button_icon( $settings ) {
		if ( ! empty( $settings['button_icon']['value'] ) ) {
			echo '<span class="trx-wcext-pfb-icon">';
			\Elementor\Icons_Manager::render_icon( $settings['button_icon'], array( 'aria-hidden' => 'true' ) );
			echo '</span>';
		}
	}

	/**
	 * Convert dimensions setting to CSS value.
	 *
	 * @param array  $settings     Widget settings.
	 * @param string $control_name Control name.
	 * @return string CSS value or empty string.
	 */
	protected function dimensions_to_css( $settings, $control_name ) {
		if ( empty( $settings[ $control_name ] ) || ! is_array( $settings[ $control_name ] ) ) {
			return '';
		}
		$d    = $settings[ $control_name ];
		$unit = ! empty( $d['unit'] ) ? $d['unit'] : 'px';
		if ( isset( $d['top'] ) && $d['top'] !== '' ) {
			return $d['top'] . $unit . ' ' . $d['right'] . $unit . ' ' . $d['bottom'] . $unit . ' ' . $d['left'] . $unit;
		}
		return '';
	}

	/**
	 * Convert border group control to CSS string.
	 *
	 * @param array  $settings     Widget settings.
	 * @param string $control_name Control name prefix.
	 * @return string CSS declarations or empty string.
	 */
	protected function border_group_to_css( $settings, $control_name ) {
		$css   = '';
		$type  = ! empty( $settings[ $control_name . '_border' ] ) ? $settings[ $control_name . '_border' ] : '';
		$width = ! empty( $settings[ $control_name . '_width' ] ) ? $settings[ $control_name . '_width' ] : array();
		$color = ! empty( $settings[ $control_name . '_color' ] ) ? $settings[ $control_name . '_color' ] : '';

		if ( $type && $type !== 'none' ) {
			$css .= 'border-style: ' . $type . ';';
			if ( ! empty( $width ) && is_array( $width ) ) {
				$unit = ! empty( $width['unit'] ) ? $width['unit'] : 'px';
				$css .= 'border-width: ' . ( isset( $width['top'] ) ? $width['top'] : 0 ) . $unit
						. ' ' . ( isset( $width['right'] ) ? $width['right'] : 0 ) . $unit
						. ' ' . ( isset( $width['bottom'] ) ? $width['bottom'] : 0 ) . $unit
						. ' ' . ( isset( $width['left'] ) ? $width['left'] : 0 ) . $unit . ';';
			}
			if ( $color ) {
				$css .= 'border-color: ' . $color . ';';
			}
		}
		return $css;
	}

	/**
	 * Convert box-shadow group control to CSS string.
	 *
	 * @param array  $settings     Widget settings.
	 * @param string $control_name Control name prefix.
	 * @return string CSS declarations or empty string.
	 */
	protected function box_shadow_group_to_css( $settings, $control_name ) {
		$shadow = ! empty( $settings[ $control_name . '_box_shadow' ] ) ? $settings[ $control_name . '_box_shadow' ] : array();
		if ( empty( $shadow ) || ! is_array( $shadow ) ) {
			return '';
		}
		$h      = isset( $shadow['horizontal'] ) ? $shadow['horizontal'] : 0;
		$v      = isset( $shadow['vertical'] ) ? $shadow['vertical'] : 0;
		$blur   = isset( $shadow['blur'] ) ? $shadow['blur'] : 0;
		$spread = isset( $shadow['spread'] ) ? $shadow['spread'] : 0;
		$color  = ! empty( $shadow['color'] ) ? $shadow['color'] : 'rgba(0,0,0,0.5)';
		$pos    = ! empty( $shadow['position'] ) && $shadow['position'] === 'inset' ? 'inset ' : '';

		if ( $h == 0 && $v == 0 && $blur == 0 && $spread == 0 ) {
			return '';
		}

		return 'box-shadow: ' . $pos . $h . 'px ' . $v . 'px ' . $blur . 'px ' . $spread . 'px ' . $color . ';';
	}
}
