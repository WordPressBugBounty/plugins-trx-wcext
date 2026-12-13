<?php
namespace TrxWcext\Core\Modules\Widgets\ProductSearch;

use TrxWcext\Core\Api\Elementor\BaseFilterWidget;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ProductSearchElementorWidget extends BaseFilterWidget {

	/**
	 * Get filter type identifier.
	 *
	 * @return string
	 */
	protected function get_filter_type() {
		return 'search';
	}


	/**
	 * Get widget name.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'trx-wcext-product-search';
	}


	/**
	 * Get widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return __( 'Product Grid Filter: Search', 'trx-wcext' );
	}


	/**
	 * Get widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-search trx-wcext-elementor-widget-icon';
	}


	/**
	 * Get widget keywords.
	 *
	 * @return array
	 */
	public function get_keywords() {
		return array( 'product', 'search', 'filter', 'find', 'woocommerce' );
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

		// Style > Input
		$this->register_style_input_controls();

		// Style > Icon
		$this->register_style_icon_controls();

		// Style > Button "Clear"
		$this->register_style_button_clear_controls();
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

		$this->register_product_grid_id_control();

		$this->register_title_controls();

		$this->add_control(
			'placeholder',
			array(
				'label'   => __( 'Placeholder', 'trx-wcext' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'Search products...', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'min_chars',
			array(
				'label'   => __( 'Min. Characters', 'trx-wcext' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 3,
				'min'     => 1,
				'max'     => 10,
				'step'    => 1,
				'description' => __( 'Minimum characters to trigger search.', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'debounce_delay',
			array(
				'label'   => __( 'Debounce Delay (ms)', 'trx-wcext' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 500,
				'min'     => 100,
				'max'     => 2000,
				'step'    => 100,
				'description' => __( 'Delay before search triggers after typing stops.', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'show_clear_button',
			array(
				'label'        => __( 'Show Clear Button', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Yes', 'trx-wcext' ),
				'label_off'    => __( 'No', 'trx-wcext' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'search_icon',
			array(
				'label'   => __( 'Icon', 'trx-wcext' ),
				'type'    => Controls_Manager::ICONS,
				'default' => array(
					'value'   => '',
					'library' => '',
				),
				'description' => __( 'Leave empty to use the default search icon.', 'trx-wcext' ),
				'separator'   => 'before',
			)
		);

		$this->end_controls_section();
	}


	/**
	 * Register style controls for the input.
	 */
	protected function register_style_input_controls() {

		// Style > Input
		$this->start_controls_section(
			'style_input',
			array(
				'label' => __( 'Input', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'input_typography',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-search-input',
			)
		);

		$this->start_controls_tabs( 'input_state_tabs' );

		// Normal
		$this->start_controls_tab(
			'input_tab_normal',
			array( 'label' => __( 'Normal', 'trx-wcext' ) )
		);

		$this->add_control(
			'input_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-search-input' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'input_placeholder_color',
			array(
				'label'     => __( 'Placeholder Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-search-input::placeholder' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'input_bg_color',
			array(
				'label'     => __( 'Background', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-search-input' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'input_border',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-search-input',
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'input_box_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-search-input',
			)
		);

		$this->end_controls_tab();

		// Focus
		$this->start_controls_tab(
			'input_tab_focus',
			array( 'label' => __( 'Focus', 'trx-wcext' ) )
		);

		$this->add_control(
			'input_focus_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-search-input:focus' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'input_focus_bg_color',
			array(
				'label'     => __( 'Background', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-search-input:focus' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'input_focus_border',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-search-input:focus',
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'input_focus_box_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-search-input:focus',
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_responsive_control(
			'input_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-search-input' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
				'separator'  => 'before',
			)
		);

		$this->add_responsive_control(
			'input_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-search-input' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'input_height',
			array(
				'label'      => __( 'Height', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array( 'min' => 20, 'max' => 80 ),
					'em' => array( 'min' => 1, 'max' => 5, 'step' => 0.1 ),
					'rem' => array( 'min' => 1, 'max' => 5, 'step' => 0.1 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-search-input' => 'height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}


	/**
	 * Register style controls for the icon.
	 */
	protected function register_style_icon_controls() {

		// Style > Icon
		$this->start_controls_section(
			'style_icon',
			array(
				'label'     => __( 'Icon', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'search_icon[value]!' => '',
				),
			)
		);

		$this->add_responsive_control(
			'icon_size',
			array(
				'label'      => __( 'Size', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array( 'min' => 10, 'max' => 40 ),
					'em' => array( 'min' => 0.5, 'max' => 3, 'step' => 0.1 ),
					'rem' => array( 'min' => 0.5, 'max' => 3, 'step' => 0.1 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-search-icon' => 'font-size: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'icon_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-search-icon' => 'color: {{VALUE}};',
					'{{WRAPPER}} .trx-wcext-pf-search-icon svg' => 'fill: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();
	}


	/**
	 * Register style controls for the button "Clear".
	 */
	protected function register_style_button_clear_controls() {

		// Style > Clear Button
		$this->start_controls_section(
			'style_clear',
			array(
				'label'     => __( 'Button "Clear"', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'show_clear_button' => 'yes',
				),
			)
		);

		$this->add_responsive_control(
			'clear_size',
			array(
				'label'      => __( 'Size', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array( 'min' => 10, 'max' => 40 ),
					'em' => array( 'min' => 0.5, 'max' => 3, 'step' => 0.1 ),
					'rem' => array( 'min' => 0.5, 'max' => 3, 'step' => 0.1 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-search-clear' => 'font-size: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'clear_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-search-clear' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'clear_hover_color',
			array(
				'label'     => __( 'Hover Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-search-clear:hover' => 'color: {{VALUE}};',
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

		do_action( 'trx_wcext_action/load_scripts', 'product-search' );

		$placeholder  = ! empty( $settings['placeholder'] ) ? $settings['placeholder'] : '';
		$min_chars    = ! empty( $settings['min_chars'] ) ? (int) $settings['min_chars'] : 3;
		$debounce     = ! empty( $settings['debounce_delay'] ) ? (int) $settings['debounce_delay'] : 500;
		$show_clear   = ! empty( $settings['show_clear_button'] ) && 'yes' === $settings['show_clear_button'];

		$extra_data = array_merge(
			array(
				'trx-wcext-min-chars' => $min_chars,
				'trx-wcext-debounce'  => $debounce,
			),
			$this->get_product_grid_id_data( $settings )
		);

		$this->render_filter_wrapper_start( $settings, $extra_data );

		$this->render_widget_title( $settings );

		$has_icon = ! empty( $settings['search_icon']['value'] );

		echo '<div class="trx-wcext-pf-search-field">';
		if ( $has_icon ) {
			echo '<span class="trx-wcext-pf-search-icon trx-wcext-pf-search-icon-custom">';
			\Elementor\Icons_Manager::render_icon( $settings['search_icon'], array( 'aria-hidden' => 'true' ) );
			echo '</span>';
		} else {
			echo '<span class="trx-wcext-pf-search-icon"></span>';
		}
		printf(
			'<input type="text" class="trx-wcext-pf-search-input" placeholder="%s" autocomplete="off" />',
			esc_attr( $placeholder )
		);
		if ( $show_clear ) {
			echo '<span class="trx-wcext-pf-search-clear" style="display:none;">&times;</span>';
		}
		echo '</div>';

		$this->render_filter_wrapper_end();
	}
}
