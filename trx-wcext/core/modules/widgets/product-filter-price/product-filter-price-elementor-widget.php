<?php
namespace TrxWcext\Core\Modules\Widgets\ProductFilterPrice;

use TrxWcext\Plugin;
use TrxWcext\Core\Api\Elementor\BaseFilterWidget;
use TrxWcext\Core\Modules\Widgets\ProductGrid\ProductFilterHelper;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ProductFilterPriceElementorWidget extends BaseFilterWidget {

	/**
	 * Get filter type identifier.
	 *
	 * @return string
	 */
	protected function get_filter_type() {
		return 'price';
	}


	/**
	 * Get widget name.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'trx-wcext-product-filter-price';
	}


	/**
	 * Get widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return __( 'Product Grid Filter: Price', 'trx-wcext' );
	}


	/**
	 * Get widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-price-list trx-wcext-elementor-widget-icon';
	}


	/**
	 * Get widget keywords.
	 *
	 * @return array
	 */
	public function get_keywords() {
		return array( 'product', 'price', 'filter', 'range', 'slider', 'woocommerce' );
	}


	/**
	 * Register widget controls.
	 */
	protected function register_controls() {

		// Content > General
		$this->register_content_general_controls();

		// Style > Title
		$this->register_style_title_controls();

		// Style > Toggle
		$this->register_style_toggle_controls();

		// Style > Slider
		$this->register_style_slider_controls();

		// Style > Inputs
		$this->register_style_inputs_controls();

		// Style > Labels
		$this->register_style_labels_controls();

	}


	/**
	 * Register widget-specific general controls.
	 */
	protected function register_content_general_controls() {

		// Content > General
		$this->start_controls_section(
			'section_general',
			array(
				'label' => __( 'General', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->register_title_controls();

		$this->update_control(
			'widget_title',
			array(
				/* translators: %s: the currency symbol. */
				'description' => __( 'Use %s to insert the currency symbol into the title.', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'show_inputs',
			array(
				'label'        => __( 'Show Input Fields', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Yes', 'trx-wcext' ),
				'label_off'    => __( 'No', 'trx-wcext' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'description'  => __( 'Show numeric input fields for min/max price. When disabled, price labels are shown on the slider.', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'currency_position',
			array(
				'label'   => __( 'Currency Position', 'trx-wcext' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'before',
				'options' => array(
					'before'   => __( 'Before', 'trx-wcext' ),
					'after'    => __( 'After', 'trx-wcext' ),
					'in_title' => __( 'In Title', 'trx-wcext' ),
					'hide'     => __( 'Hide', 'trx-wcext' ),
				),
			)
		);

		$this->add_control(
			'currency_symbol',
			array(
				'label'       => __( 'Currency Symbol', 'trx-wcext' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'description' => __( 'Leave empty to use the WooCommerce currency symbol. Supports HTML entities, e.g. &amp;euro;', 'trx-wcext' ),
				'condition'   => array(
					'currency_position!' => 'hide',
				),
			)
		);

		$this->add_control(
			'slider_position',
			array(
				'label'   => __( 'Slider Position', 'trx-wcext' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'top',
				'options' => array(
					'top'    => __( 'Top', 'trx-wcext' ),
					'bottom' => __( 'Bottom', 'trx-wcext' ),
				),
				'separate' => 'bottom',
				'condition' => array(
					'show_inputs' => 'yes',
				),
			)
		);

		$this->add_control(
			'labels_position',
			array(
				'label'   => __( 'Labels Position', 'trx-wcext' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'below',
				'options' => array(
					'above' => __( 'Above Slider', 'trx-wcext' ),
					'below' => __( 'Below Slider', 'trx-wcext' ),
				),
				'condition' => array(
					'show_inputs!' => 'yes',
				),
			)
		);

		$this->add_control(
			'price_step',
			array(
				'label'   => __( 'Step', 'trx-wcext' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 1,
				'min'     => 1,
				'max'     => 100,
				'step'    => 1,
				'description' => __( 'Step value for the range slider.', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'apply_timeout',
			array(
				'label'       => __( 'Apply Timeout (ms)', 'trx-wcext' ),
				'type'        => Controls_Manager::NUMBER,
				'default'     => 300,
				'min'         => 0,
				'max'         => 3000,
				'step'        => 50,
				'description' => __( 'Delay in milliseconds after the slider stops moving before the filter is applied.', 'trx-wcext' ),
			)
		);

		$this->end_controls_section();
	}


	/**
	 * Register style controls for the slider.
	 */
	protected function register_style_slider_controls() {

		$this->start_controls_section(
			'style_slider',
			array(
				'label' => __( 'Slider', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'slider_height',
			array(
				'label'      => __( 'Track Height', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array( 'min' => 2, 'max' => 20 ),
				),
				'default'    => array( 'size' => 4, 'unit' => 'px' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-price-track' => 'height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'track_color',
			array(
				'label'     => __( 'Track Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-price-track' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'range_color',
			array(
				'label'     => __( 'Active Range Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-price-range' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'track_border_radius',
			array(
				'label'      => __( 'Track Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-price-track' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .trx-wcext-pf-price-range' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'handle_size',
			array(
				'label'      => __( 'Handle Size', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array( 'min' => 10, 'max' => 40 ),
				),
				'default'    => array( 'size' => 18, 'unit' => 'px' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-price-handle' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->start_controls_tabs( 'handle_tabs' );

		$this->start_controls_tab(
			'handle_tab_normal',
			array( 'label' => __( 'Normal', 'trx-wcext' ) )
		);

		$this->add_control(
			'handle_color',
			array(
				'label'     => __( 'Handle Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-price-handle' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'handle_border',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-price-handle',
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'handle_tab_hover',
			array( 'label' => __( 'Hover', 'trx-wcext' ) )
		);

		$this->add_control(
			'handle_color_hover',
			array(
				'label'     => __( 'Handle Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-price-handle:hover' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'handle_border_hover',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-price-handle:hover',
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_responsive_control(
			'handle_border_radius',
			array(
				'label'      => __( 'Handle Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'default'    => array(
					'top'    => '50',
					'right'  => '50',
					'bottom' => '50',
					'left'   => '50',
					'unit'   => '%',
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-price-handle' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
				'separator'  => 'before',
			)
		);

		$this->add_responsive_control(
			'slider_margin',
			array(
				'label'      => __( 'Slider Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-price-slider' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}


	/**
	 * Register style controls for the input fields.
	 */
	protected function register_style_inputs_controls() {

		// Style > Inputs
		$this->start_controls_section(
			'style_inputs',
			array(
				'label'     => __( 'Inputs', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'show_inputs' => 'yes',
				),
			)
		);

		$this->add_responsive_control(
			'inputs_position',
			array(
				'label'   => __( 'Position', 'trx-wcext' ),
				'type'    => Controls_Manager::CHOOSE,
				'options' => array(
					'flex-start' => array(
						'title' => __( 'Start', 'trx-wcext' ),
						'icon'  => 'eicon-align-start-h',
					),
					'center' => array(
						'title' => __( 'Center', 'trx-wcext' ),
						'icon'  => 'eicon-align-center-h',
					),
					'flex-end' => array(
						'title' => __( 'End', 'trx-wcext' ),
						'icon'  => 'eicon-align-end-h',
					),
					'space-between' => array(
						'title' => __( 'Space Between', 'trx-wcext' ),
						'icon'  => 'eicon-align-stretch-h',
					),
				),
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-price-inputs' => 'justify-content: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'inputs_alignment',
			array(
				'label'   => __( 'Alignment', 'trx-wcext' ),
				'type'    => Controls_Manager::CHOOSE,
				'options' => array(
					'left' => array(
						'title' => __( 'Left', 'trx-wcext' ),
						'icon'  => 'eicon-text-align-left',
					),
					'center' => array(
						'title' => __( 'Center', 'trx-wcext' ),
						'icon'  => 'eicon-text-align-center',
					),
					'right' => array(
						'title' => __( 'Right', 'trx-wcext' ),
						'icon'  => 'eicon-text-align-right',
					),
				),
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-price-input' => 'text-align: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'inputs_typography',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-price-input',
			)
		);

		$this->start_controls_tabs( 'inputs_tabs' );

		$this->start_controls_tab(
			'inputs_tab_normal',
			array( 'label' => __( 'Normal', 'trx-wcext' ) )
		);

		$this->add_control(
			'inputs_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-price-input' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'inputs_bg_color',
			array(
				'label'     => __( 'Background', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-price-input' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'inputs_border',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-price-input',
			)
		);

		$this->add_responsive_control(
			'inputs_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-price-input' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'inputs_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-price-input' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'inputs_width',
			array(
				'label'      => __( 'Input Width, %', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'%'  => array( 'min' => 10, 'max' => 50 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-price-field' => 'flex-basis: {{SIZE}}%;',
				),
			)
		);

		$this->add_responsive_control(
			'inputs_gap',
			array(
				'label'      => __( 'Gap', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 30 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-price-inputs' => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'inputs_tab_focused',
			array( 'label' => __( 'Focused', 'trx-wcext' ) )
		);

		$this->add_control(
			'inputs_color_focused',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-price-input:focus' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'inputs_bg_color_focused',
			array(
				'label'     => __( 'Background', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-price-input:focus' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'inputs_border_focused',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-price-input:focus',
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_control(
			'currency_heading',
			array(
				'label'     => __( 'Currency Symbol', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'condition' => array(
					'currency_position' => array( 'before', 'after' ),
				),
			)
		);

		$this->add_control(
			'currency_inside_field',
			array(
				'label'        => __( 'Inside Field', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Yes', 'trx-wcext' ),
				'label_off'    => __( 'No', 'trx-wcext' ),
				'return_value' => 'yes',
				'default'      => '',
				'description'  => __( 'Position the currency symbol inside the input field.', 'trx-wcext' ),
				'condition'    => array(
					'currency_position' => array( 'before', 'after' ),
				),
				'prefix_class' => 'trx-wcext-pf-price-currency-inside-',
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'      => 'currency_typography',
				'selector'  => '{{WRAPPER}} .trx-wcext-pf-price-currency',
				'condition' => array(
					'currency_position' => array( 'before', 'after' ),
				),
			)
		);

		$this->add_control(
			'currency_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-price-currency' => 'color: {{VALUE}};',
				),
				'condition' => array(
					'currency_position' => array( 'before', 'after' ),
				),
			)
		);

		$this->add_responsive_control(
			'currency_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-price-currency' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
				'condition' => array(
					'currency_position' => array( 'before', 'after' ),
				),
			)
		);

		$this->add_control(
			'separator_heading',
			array(
				'label'     => __( 'Separator', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'separator_typography',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-price-separator',
			)
		);

		$this->add_control(
			'separator_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-price-separator' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'separator_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-price-separator' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}


	/**
	 * Render min/max price labels for the slider.
	 *
	 * @param array $price_range  Array with 'min' and 'max' keys.
	 */
	protected function render_price_labels( $price_range ) {
		echo '<div class="trx-wcext-pf-price-labels">';
		printf(
			'<span class="trx-wcext-pf-price-label trx-wcext-pf-price-label-min">%s</span>',
			esc_html( $price_range['min'] )
		);
		printf(
			'<span class="trx-wcext-pf-price-label trx-wcext-pf-price-label-max">%s</span>',
			esc_html( $price_range['max'] )
		);
		echo '</div>';
	}


	/**
	 * Register style controls for the slider labels.
	 */
	protected function register_style_labels_controls() {

		$this->start_controls_section(
			'style_labels',
			array(
				'label'     => __( 'Labels', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'show_inputs!' => 'yes',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'labels_typography',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-price-label',
			)
		);

		$this->add_control(
			'labels_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-price-label' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'labels_bg_color',
			array(
				'label'     => __( 'Background', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-price-label' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'labels_border',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-price-label',
			)
		);

		$this->add_responsive_control(
			'labels_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-price-label' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'labels_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-price-label' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'labels_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-price-label' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}


	/**
	 * The price range the slider spans on this page.
	 *
	 * On a product archive (category, tag or brand) the bounds cover that archive's products, so
	 * the slider matches what the grid and the neighbouring filter widgets show. Everywhere else
	 * it is the whole catalog.
	 *
	 * Only the *archive* context is counted, never the active pf_* filters — a price filter is
	 * itself a pf_* parameter, so counting those would shrink the bounds around the visitor's own
	 * selection on every reload and leave no way to widen them again. This is also why the JS
	 * leaves the bounds alone on AJAX updates (see the counts handler in
	 * product-filter-price-elementor.js): they are fixed for the whole filtering session.
	 *
	 * @return array  Array with 'min' and 'max' keys.
	 */
	private function get_context_price_range() {
		$counts = $this->get_archive_context_filter_counts();
		if ( null === $counts || empty( $counts['price_range'] ) ) {
			return $this->get_global_price_range();
		}

		$range = array(
			'min' => floor( floatval( $counts['price_range']['min'] ) ),
			'max' => ceil( floatval( $counts['price_range']['max'] ) ),
		);

		// An archive with no priced products at all would render a dead slider — the catalog-wide
		// range at least stays operable.
		if ( $range['max'] <= $range['min'] ) {
			return $this->get_global_price_range();
		}

		return $range;
	}


	/**
	 * Get the global price range for all published products.
	 *
	 * @return array  Array with 'min' and 'max' keys.
	 */
	private function get_global_price_range() {
		global $wpdb;

		// The range spans the whole catalog, so it is the same for every visitor —
		// cache it under the shared filter-counts prefix, invalidated by the
		// ProductFilterHelper hooks on product changes.
		$cache_key = 'trx_wcext_fc_price_global' /* = ProductFilterHelper::CACHE_GROUP . suffix */;
		$cached    = get_transient( $cache_key );
		if ( is_array( $cached ) ) {
			return $cached;
		}

		if ( ! empty( $wpdb->wc_product_meta_lookup ) ) {
			// WC's lookup table stores numeric, indexed min_price/max_price per product —
			// avoids the unindexed CAST() scan over every _price row in postmeta.
			// Products without a price are stored as a 0/0 row — skip them, mirroring the
			// meta_value != '' filter of the postmeta fallback below.
			$result = $wpdb->get_row(
				"SELECT MIN( lookup.min_price ) as min_price,
				        MAX( lookup.max_price ) as max_price
				 FROM {$wpdb->wc_product_meta_lookup} lookup
				 INNER JOIN {$wpdb->posts} p ON p.ID = lookup.product_id
				 WHERE p.post_type = 'product'
				   AND p.post_status = 'publish'
				   AND NOT ( lookup.min_price = 0 AND lookup.max_price = 0 )"
			);
		} else {
			$result = $wpdb->get_row(
				"SELECT MIN( CAST( meta_value AS DECIMAL(10,2) ) ) as min_price,
				        MAX( CAST( meta_value AS DECIMAL(10,2) ) ) as max_price
				 FROM {$wpdb->postmeta} pm
				 INNER JOIN {$wpdb->posts} p ON p.ID = pm.post_id
				 WHERE pm.meta_key = '_price'
				   AND p.post_type = 'product'
				   AND p.post_status = 'publish'
				   AND pm.meta_value != ''
				   AND pm.meta_value IS NOT NULL"
			);
		}

		$range = array(
			'min' => $result ? floor( floatval( $result->min_price ) ) : 0,
			'max' => $result ? ceil( floatval( $result->max_price ) ) : 0,
		);

		set_transient( $cache_key, $range, ProductFilterHelper::CACHE_EXPIRATION );

		return $range;
	}


	/**
	 * Render the widget output.
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();

		do_action( 'trx_wcext_action/load_scripts', 'product-filter-price' );

		$price_range    = $this->get_context_price_range();
		$show_inputs    = ! empty( $settings['show_inputs'] ) && 'yes' === $settings['show_inputs'];
		$step           = ! empty( $settings['price_step'] ) ? max( 1, intval( $settings['price_step'] ) ) : 1;
		$apply_timeout  = isset( $settings['apply_timeout'] ) ? max( 0, intval( $settings['apply_timeout'] ) ) : 300;

		$currency_symbol   = ! empty( $settings['currency_symbol'] ) ? $settings['currency_symbol'] : get_woocommerce_currency_symbol();
		$currency_position = ! empty( $settings['currency_position'] ) ? $settings['currency_position'] : 'before';

		// Show currency in inputs only for 'before' and 'after' positions
		$show_currency_in_inputs = in_array( $currency_position, array( 'before', 'after' ), true );

		$show_labels      = ! $show_inputs;
		$labels_position  = ! empty( $settings['labels_position'] ) ? $settings['labels_position'] : 'below';
		$slider_position  = ! empty( $settings['slider_position'] ) ? $settings['slider_position'] : 'bottom';

		$this->render_filter_wrapper_start( $settings, array(
			'trx-wcext-price-min'      => $price_range['min'],
			'trx-wcext-price-max'      => $price_range['max'],
			'trx-wcext-price-step'     => $step,
			'trx-wcext-currency'       => $currency_symbol,
			'trx-wcext-currency-pos'   => $currency_position,
			'trx-wcext-apply-timeout'  => $apply_timeout,
		) );

		// Render title with currency insertion for 'in_title' position
		if ( 'in_title' === $currency_position && ! empty( $settings['widget_title'] ) ) {
			if ( strpos( $settings['widget_title'], '%s' ) === false ) {
				$settings['widget_title'] .= ', %s';
			}
			$settings['widget_title'] = str_replace( '%s', $currency_symbol, $settings['widget_title'] );
		}
		$this->render_widget_title( $settings );

		// Build inputs HTML
		$inputs_html = '';
		if ( $show_inputs ) {
			$input_min = sprintf(
				'<input type="number" class="trx-wcext-pf-price-input trx-wcext-pf-price-input-min" min="%s" max="%s" step="%s" value="%s" aria-label="%s">',
				esc_attr( $price_range['min'] ),
				esc_attr( $price_range['max'] ),
				esc_attr( $step ),
				esc_attr( $price_range['min'] ),
				esc_attr__( 'Min price', 'trx-wcext' )
			);
			$input_max = sprintf(
				'<input type="number" class="trx-wcext-pf-price-input trx-wcext-pf-price-input-max" min="%s" max="%s" step="%s" value="%s" aria-label="%s">',
				esc_attr( $price_range['min'] ),
				esc_attr( $price_range['max'] ),
				esc_attr( $step ),
				esc_attr( $price_range['max'] ),
				esc_attr__( 'Max price', 'trx-wcext' )
			);

			ob_start();
			echo '<div class="trx-wcext-pf-price-controls">'
					. '<div class="trx-wcext-pf-price-inputs">';

			if ( $show_currency_in_inputs ) {
				$currency_html = sprintf(
					'<span class="trx-wcext-pf-price-currency">%s</span>',
					wp_kses( $currency_symbol, array() )
				);
				$field_class = 'trx-wcext-pf-price-field trx-wcext-pf-price-field-currency-' . $currency_position;

				echo '<span class="' . esc_attr( $field_class ) . '">';
				if ( 'before' === $currency_position ) {
					Plugin::instance()->html->show_layout( $currency_html . $input_min );
				} else {
					Plugin::instance()->html->show_layout( $input_min . $currency_html );
				}
				echo '</span>';

				echo '<span class="trx-wcext-pf-price-separator">&ndash;</span>';

				echo '<span class="' . esc_attr( $field_class ) . '">';
				if ( 'before' === $currency_position ) {
					Plugin::instance()->html->show_layout( $currency_html . $input_max );
				} else {
					Plugin::instance()->html->show_layout( $input_max . $currency_html );
				}
				echo '</span>';
			} else {
				Plugin::instance()->html->show_layout( $input_min, '<span class="trx-wcext-pf-price-field">', '</span>' );
				echo '<span class="trx-wcext-pf-price-separator">&ndash;</span>';
				Plugin::instance()->html->show_layout( $input_max, '<span class="trx-wcext-pf-price-field">', '</span>' );
			}

			echo '</div>'
				. '</div>';
			$inputs_html = ob_get_clean();
		}

		// Inputs above slider (when slider is at bottom)
		if ( $show_inputs && 'bottom' === $slider_position ) {
			Plugin::instance()->html->show_layout( $inputs_html );
		}

		// Slider with optional labels
		$slider_class = 'trx-wcext-pf-price-slider';
		if ( $show_labels ) {
			$slider_class .= ' trx-wcext-pf-price-slider-labels-' . $labels_position;
		}
		echo '<div class="' . esc_attr( $slider_class ) . '">';

		// Labels above slider
		if ( $show_labels && 'above' === $labels_position ) {
			$this->render_price_labels( $price_range );
		}

		echo '<div class="trx-wcext-pf-price-track">';
		echo '<div class="trx-wcext-pf-price-range"></div>';
		echo '<div class="trx-wcext-pf-price-handle trx-wcext-pf-price-handle-min" data-handle="min"></div>';
		echo '<div class="trx-wcext-pf-price-handle trx-wcext-pf-price-handle-max" data-handle="max"></div>';
		echo '</div>';

		// Labels below slider
		if ( $show_labels && 'below' === $labels_position ) {
			$this->render_price_labels( $price_range );
		}

		echo '</div>';

		// Inputs below slider (when slider is at top)
		if ( $show_inputs && 'top' === $slider_position ) {
			Plugin::instance()->html->show_layout( $inputs_html );
		}

		$this->render_filter_wrapper_end();
	}
}
