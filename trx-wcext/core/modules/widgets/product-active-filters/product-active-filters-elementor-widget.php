<?php
namespace TrxWcext\Core\Modules\Widgets\ProductActiveFilters;

use TrxWcext\Core\Api\Elementor\BaseFilterWidget;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ProductActiveFiltersElementorWidget extends BaseFilterWidget {

	/**
	 * Get filter type identifier.
	 *
	 * @return string
	 */
	protected function get_filter_type() {
		return 'active-filters';
	}


	/**
	 * Get widget name.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'trx-wcext-product-active-filters';
	}


	/**
	 * Get widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return __( 'Product Grid Active Filters', 'trx-wcext' );
	}


	/**
	 * Get widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-filter trx-wcext-elementor-widget-icon';
	}


	/**
	 * Get widget keywords.
	 *
	 * @return array
	 */
	public function get_keywords() {
		return array( 'product', 'active', 'filter', 'selected', 'clear', 'woocommerce' );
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

		// Style > Chips
		$this->register_style_chips_controls();

		// Style > Remove Icon
		$this->register_style_remove_controls();

		// Style > Clear All
		$this->register_style_clear_all_controls();
	}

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

		$this->add_control(
			'widget_title',
			array(
				'label'   => __( 'Title', 'trx-wcext' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'Active Filters', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'title_tag',
			array(
				'label'     => __( 'Title HTML Tag', 'trx-wcext' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'h3',
				'options'   => array(
					'h1'   => 'H1',
					'h2'   => 'H2',
					'h3'   => 'H3',
					'h4'   => 'H4',
					'h5'   => 'H5',
					'h6'   => 'H6',
					'div'  => 'DIV',
					'span' => 'SPAN',
				),
				'condition' => array(
					'widget_title!' => '',
				),
			)
		);

		$this->add_control(
			'show_clear_all',
			array(
				'label'        => __( 'Show "Clear All" Button', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Yes', 'trx-wcext' ),
				'label_off'    => __( 'No', 'trx-wcext' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'clear_all_label',
			array(
				'label'     => __( '"Clear All" Label', 'trx-wcext' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => __( 'Clear All', 'trx-wcext' ),
				'condition' => array(
					'show_clear_all' => 'yes',
				),
			)
		);

		$this->add_control(
			'layout',
			array(
				'label'   => __( 'Layout', 'trx-wcext' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'horizontal',
				'options' => array(
					'horizontal' => __( 'Horizontal', 'trx-wcext' ),
					'vertical'   => __( 'Vertical', 'trx-wcext' ),
				),
			)
		);

		$this->add_control(
			'hide_when_empty',
			array(
				'label'        => __( 'Hide When No Filters', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Yes', 'trx-wcext' ),
				'label_off'    => __( 'No', 'trx-wcext' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->end_controls_section();
	}

	protected function register_style_chips_controls() {

		// Style > Chips
		$this->start_controls_section(
			'style_chips',
			array(
				'label' => __( 'Filter Chips', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'chip_typography',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-af-chip',
			)
		);

		$this->add_responsive_control(
			'chip_gap',
			array(
				'label'      => __( 'Gaps', 'trx-wcext' ),
				'type'       => Controls_Manager::GAPS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'default' => [
					'unit' => 'px',
				],
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 100 ),
					'em' => array( 'min' => 0, 'max' => 10, 'step' => 0.1 ),
					'rem' => array( 'min' => 0, 'max' => 10, 'step' => 0.1 ),
				),
				'validators' => [
					'Number' => [
						'min' => 0,
					],
				],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-af-chips' => 'gap: {{ROW}}{{UNIT}} {{COLUMN}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'chips_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-active-filters' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->start_controls_tabs( 'chip_state_tabs' );

		// Normal
		$this->start_controls_tab(
			'chip_tab_normal',
			array( 'label' => __( 'Normal', 'trx-wcext' ) )
		);

		$this->add_control(
			'chip_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-af-chip' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'chip_bg_color',
			array(
				'label'     => __( 'Background', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-af-chip' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'chip_border',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-af-chip',
			)
		);

		$this->add_responsive_control(
			'chip_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-af-chip' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
				'separator'  => 'before',
			)
		);

		$this->add_responsive_control(
			'chip_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-af-chip' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'chip_box_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-af-chip',
			)
		);

		$this->end_controls_tab();

		// Hover
		$this->start_controls_tab(
			'chip_tab_hover',
			array( 'label' => __( 'Hover', 'trx-wcext' ) )
		);

		$this->add_control(
			'chip_hover_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-af-chip:hover' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'chip_hover_bg_color',
			array(
				'label'     => __( 'Background', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-af-chip:hover' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'chip_hover_border',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-af-chip:hover',
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'chip_hover_box_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-af-chip:hover',
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	protected function register_style_remove_controls() {

		// Style > Remove Icon
		$this->start_controls_section(
			'style_remove',
			array(
				'label' => __( 'Remove Icon', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'remove_icon',
			array(
				'label'   => __( 'Icon', 'trx-wcext' ),
				'type'    => Controls_Manager::ICONS,
				'default' => array(
					'value'   => '',
					'library' => '',
				),
			)
		);

		$this->add_responsive_control(
			'remove_size',
			array(
				'label'      => __( 'Size', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array( 'min' => 8, 'max' => 30 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-af-remove' => 'font-size: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'remove_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-af-remove' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'remove_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-af-remove' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'remove_hover_color',
			array(
				'label'     => __( 'Hover Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-af-chip:hover .trx-wcext-pf-af-remove' => 'color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function register_style_clear_all_controls() {

		// Style > Clear All
		$this->start_controls_section(
			'style_clear_all',
			array(
				'label'     => __( 'Clear All', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'show_clear_all' => 'yes',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'clear_all_typography',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-af-clear-all',
			)
		);

		$this->start_controls_tabs( 'clear_all_state_tabs' );

		$this->start_controls_tab(
			'clear_all_tab_normal',
			array( 'label' => __( 'Normal', 'trx-wcext' ) )
		);

		$this->add_control(
			'clear_all_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-af-clear-all' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'clear_all_bg_color',
			array(
				'label'     => __( 'Background', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-af-clear-all' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'      => 'clear_all_border',
				'selector'  => '{{WRAPPER}} .trx-wcext-pf-af-clear-all',
				'separator' => 'before',
			)
		);

		$this->add_responsive_control(
			'clear_all_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-af-clear-all' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'clear_all_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-af-clear-all' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'clear_all_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-af-clear-all' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'clear_all_tab_hover',
			array( 'label' => __( 'Hover', 'trx-wcext' ) )
		);

		$this->add_control(
			'clear_all_hover_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-af-clear-all:hover' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'clear_all_hover_bg_color',
			array(
				'label'     => __( 'Background', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-af-clear-all:hover' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'clear_all_hover_bd_color',
			array(
				'label'     => __( 'Border', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-af-clear-all:hover' => 'border-color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}


	/**
	 * Render the widget output.
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();

		do_action( 'trx_wcext_action/load_scripts', 'product-active-filters' );

		$show_clear_all  = ! empty( $settings['show_clear_all'] ) && 'yes' === $settings['show_clear_all'];
		$clear_all_label = ! empty( $settings['clear_all_label'] ) ? $settings['clear_all_label'] : __( 'Clear All', 'trx-wcext' );
		$hide_empty      = ! empty( $settings['hide_when_empty'] ) && 'yes' === $settings['hide_when_empty'];
		$layout          = ! empty( $settings['layout'] ) ? $settings['layout'] : 'horizontal';

		$extra_data = array_merge(
			array(
				'trx-wcext-hide-empty'    => $hide_empty ? '1' : '0',
				'trx-wcext-clear-label'   => $clear_all_label,
				'trx-wcext-show-clear'    => $show_clear_all ? '1' : '0',
				'trx-wcext-layout'        => $layout,
			),
			$this->get_product_grid_id_data( $settings )
		);

		$this->render_filter_wrapper_start( $settings, $extra_data );

		$this->render_widget_title( $settings );

		// Remove icon template — cloned by JS into each chip. Falls back to "×" when no icon is selected.
		if ( ! empty( $settings['remove_icon']['value'] ) ) {
			echo '<span class="trx-wcext-pf-af-remove-icon-tpl" style="display:none;">';
			\Elementor\Icons_Manager::render_icon( $settings['remove_icon'], array( 'aria-hidden' => 'true' ) );
			echo '</span>';
		}

		// Chips container — populated dynamically by JS
		echo '<div class="trx-wcext-pf-af-chips"></div>';

		if ( $show_clear_all ) {
			printf(
				'<button type="button" class="trx-wcext-pf-af-clear-all" style="display:none;">%s</button>',
				esc_html( $clear_all_label )
			);
		}

		$this->render_filter_wrapper_end();
	}
}
