<?php
namespace TrxWcext\Core\Api\Elementor;

use TrxWcext\Plugin;

use Elementor\Controls_Manager;
use Elementor\Icons_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Background;
use Elementor\Core\Kits\Documents\Tabs\Global_Colors;
use Elementor\Core\Kits\Documents\Tabs\Global_Typography;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( class_exists( '\Elementor\Widget_Base' ) && ! class_exists( 'BaseFilterWidget' ) ) {

	/**
	 * Base Filter Widget
	 *
	 * Provides shared functionality for all product filter widgets:
	 * - Common data-attribute markup for JS controller discovery
	 * - Shared style controls for widget title, items, counters
	 * - Helper methods for rendering filter items with counts
	 *
	 * @since 1.0
	 */
	abstract class BaseFilterWidget extends BaseWidget {

		/**
		 * Get the filter type identifier.
		 * Must be overridden by each filter widget.
		 *
		 * @return string  Filter type (e.g., 'category', 'tag', 'attribute', 'price', 'rating', 'search', 'columns', 'sorting')
		 */
		abstract protected function get_filter_type();


		/**
		 * Get widget categories.
		 *
		 * @return array
		 */
		public function get_categories() {
			return array( 'trx-wcext-widgets' );
		}


		/**
		 * Register shared style controls for the widget title.
		 *
		 * @param string $section_id  Section ID prefix.
		 */
		protected function register_style_title_controls( $section_id = 'style_title' ) {

			$this->start_controls_section(
				$section_id,
				array(
					'label' => __( 'Title', 'trx-wcext' ),
					'tab'   => Controls_Manager::TAB_STYLE
				)
			);

			$this->add_group_control(
				Group_Control_Typography::get_type(),
				array(
					'name'     => 'title_typography',
					'selector' => '{{WRAPPER}} .trx-wcext-pf-title'
				)
			);

			$this->add_control(
				'title_color',
				array(
					'label'     => __( 'Color', 'trx-wcext' ),
					'type'      => Controls_Manager::COLOR,
					'selectors' => array(
						'{{WRAPPER}} .trx-wcext-pf-title' => 'color: {{VALUE}};'
					)
				)
			);

			$this->add_responsive_control(
				'title_margin',
				array(
					'label'      => __( 'Margin', 'trx-wcext' ),
					'type'       => Controls_Manager::DIMENSIONS,
					'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
					'selectors'  => array(
						'{{WRAPPER}} .trx-wcext-pf-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
					)
				)
			);

			$this->end_controls_section();
		}


		/**
		 * Register style controls for the toggle (collapse/expand) button.
		 *
		 * @param string $section_id  Section ID prefix.
		 */
		protected function register_style_toggle_controls( $section_id = 'style_toggle' ) {

			$expanded_base = '{{WRAPPER}} .trx-wcext-pf-widget .trx-wcext-pf-toggle-icon';
			$collapsed_base = '{{WRAPPER}} .trx-wcext-pf-widget.trx-wcext-pf-collapsed .trx-wcext-pf-toggle-icon';
			$hover_base = '{{WRAPPER}} .trx-wcext-pf-widget .trx-wcext-pf-title:hover .trx-wcext-pf-toggle-icon:hover';

			$this->start_controls_section(
				$section_id,
				array(
					'label'     => __( 'Toggle', 'trx-wcext' ),
					'tab'       => Controls_Manager::TAB_STYLE,
					'condition' => array(
						'toggle_enabled' => 'yes'
					)
				)
			);

			$this->add_control(
				'toggle_icon_expanded',
				array(
					'label'   => __( 'Expanded Icon', 'trx-wcext' ),
					'type'    => Controls_Manager::ICONS,
					'default' => array(
						'value'   => 'fas fa-chevron-up',
						'library' => 'fa-solid'
					)
				)
			);

			$this->add_control(
				'toggle_icon_collapsed',
				array(
					'label'   => __( 'Collapsed Icon', 'trx-wcext' ),
					'type'    => Controls_Manager::ICONS,
					'default' => array(
						'value'   => 'fas fa-chevron-down',
						'library' => 'fa-solid'
					)
				)
			);

			$this->add_responsive_control(
				'toggle_icon_size',
				array(
					'label'      => __( 'Icon Size', 'trx-wcext' ),
					'type'       => Controls_Manager::SLIDER,
					'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
					'range'      => array(
						'px' => array( 'min' => 6, 'max' => 40 ),
						'em' => array( 'min' => 0.5, 'max' => 3, 'step' => 0.1 ),
						'rem' => array( 'min' => 0.5, 'max' => 3, 'step' => 0.1 ),
					),
					'selectors'  => array(
						$expanded_base => 'font-size: {{SIZE}}{{UNIT}};',
						$expanded_base . ' svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};'
					)
				)
			);

			// --- Tabs: Expanded / Collapsed / Hover ---
			$this->start_controls_tabs( 'toggle_icon_tabs' );

			// Expanded tab
			$this->start_controls_tab(
				'toggle_icon_tab_expanded',
				array( 'label' => __( 'Expanded', 'trx-wcext' ) )
			);

			$this->add_control(
				'toggle_icon_color',
				array(
					'label'     => __( 'Color', 'trx-wcext' ),
					'type'      => Controls_Manager::COLOR,
					'selectors' => array(
						$expanded_base => 'color: {{VALUE}};',
						$expanded_base . ' svg' => 'fill: {{VALUE}};',
					),
				)
			);

			$this->add_control(
				'toggle_icon_bg',
				array(
					'label'     => __( 'Background', 'trx-wcext' ),
					'type'      => Controls_Manager::COLOR,
					'selectors' => array(
						$expanded_base => 'background-color: {{VALUE}};',
					),
				)
			);

			$this->add_group_control(
				Group_Control_Border::get_type(),
				array(
					'name'     => 'toggle_icon_border',
					'selector' => $expanded_base,
				)
			);

			$this->add_group_control(
				Group_Control_Box_Shadow::get_type(),
				array(
					'name'     => 'toggle_icon_shadow',
					'selector' => $expanded_base,
				)
			);

			$this->end_controls_tab();

			// Collapsed tab
			$this->start_controls_tab(
				'toggle_icon_tab_collapsed',
				array( 'label' => __( 'Collapsed', 'trx-wcext' ) )
			);

			$this->add_control(
				'toggle_icon_color_collapsed',
				array(
					'label'     => __( 'Color', 'trx-wcext' ),
					'type'      => Controls_Manager::COLOR,
					'selectors' => array(
						$collapsed_base => 'color: {{VALUE}};',
						$collapsed_base . ' svg' => 'fill: {{VALUE}};',
					),
				)
			);

			$this->add_control(
				'toggle_icon_bg_collapsed',
				array(
					'label'     => __( 'Background', 'trx-wcext' ),
					'type'      => Controls_Manager::COLOR,
					'selectors' => array(
						$collapsed_base => 'background-color: {{VALUE}};',
					),
				)
			);

			$this->add_group_control(
				Group_Control_Border::get_type(),
				array(
					'name'     => 'toggle_icon_border_collapsed',
					'selector' => $collapsed_base,
				)
			);

			$this->add_group_control(
				Group_Control_Box_Shadow::get_type(),
				array(
					'name'     => 'toggle_icon_shadow_collapsed',
					'selector' => $collapsed_base,
				)
			);

			$this->end_controls_tab();

			// Hover tab
			$this->start_controls_tab(
				'toggle_icon_tab_hover',
				array( 'label' => __( 'Hover', 'trx-wcext' ) )
			);

			$this->add_control(
				'toggle_icon_color_hover',
				array(
					'label'     => __( 'Color', 'trx-wcext' ),
					'type'      => Controls_Manager::COLOR,
					'selectors' => array(
						$hover_base => 'color: {{VALUE}};',
						$hover_base . ' svg' => 'fill: {{VALUE}};',
					),
				)
			);

			$this->add_control(
				'toggle_icon_bg_hover',
				array(
					'label'     => __( 'Background', 'trx-wcext' ),
					'type'      => Controls_Manager::COLOR,
					'selectors' => array(
						$hover_base => 'background-color: {{VALUE}};',
					),
				)
			);

			$this->add_group_control(
				Group_Control_Border::get_type(),
				array(
					'name'     => 'toggle_icon_border_hover',
					'selector' => $hover_base,
				)
			);

			$this->add_group_control(
				Group_Control_Box_Shadow::get_type(),
				array(
					'name'     => 'toggle_icon_shadow_hover',
					'selector' => $hover_base,
				)
			);

			$this->end_controls_tab();

			$this->end_controls_tabs();

			// Border radius (shared across all states)
			$this->add_responsive_control(
				'toggle_icon_border_radius',
				array(
					'label'      => __( 'Border Radius', 'trx-wcext' ),
					'type'       => Controls_Manager::DIMENSIONS,
					'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
					'selectors'  => array(
						$expanded_base => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					),
					'separator' => 'before',
				)
			);

			// Padding
			$this->add_responsive_control(
				'toggle_icon_padding',
				array(
					'label'      => __( 'Padding', 'trx-wcext' ),
					'type'       => Controls_Manager::DIMENSIONS,
					'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
					'selectors'  => array(
						$expanded_base => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					),
				)
			);

			// Margin
			$this->add_responsive_control(
				'toggle_icon_margin',
				array(
					'label'      => __( 'Margin', 'trx-wcext' ),
					'type'       => Controls_Manager::DIMENSIONS,
					'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
					'selectors'  => array(
						$expanded_base => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					),
				)
			);

			$this->end_controls_section();
		}


		/**
		 * Register style controls for the items filter
		 *
		 * @param string $section_id  Section ID prefix.
		 */
		protected function register_style_items_filter_controls( $section_id = 'style_items_filter' ) {

			$base = '{{WRAPPER}} .trx-wcext-pf-widget .trx-wcext-pf-items-filter-text';
			$hover_base = '{{WRAPPER}} .trx-wcext-pf-widget .trx-wcext-pf-items-filter-text:hover';
			$focus_base = '{{WRAPPER}} .trx-wcext-pf-widget .trx-wcext-pf-items-filter-text:focus';

			$this->start_controls_section(
				$section_id,
				array(
					'label'     => __( 'Items Filter', 'trx-wcext' ),
					'tab'       => Controls_Manager::TAB_STYLE,
					'condition' => array(
						'show_filter_items_limit!' => array( '', 0)
					)
				)
			);

			$this->add_group_control(
				Group_Control_Typography::get_type(),
				array(
					'name'     => 'items_filter_typography',
					'selector' => $base
				)
			);

			$this->start_controls_tabs( 'items_filter_tabs' );

			// Normal tab
			$this->start_controls_tab(
				'items_filter_tab_normal',
				array( 'label' => __( 'Normal', 'trx-wcext' ) )
			);

			$this->add_control(
				'items_filter_color',
				array(
					'label'     => __( 'Color', 'trx-wcext' ),
					'type'      => Controls_Manager::COLOR,
					'selectors' => array(
						$base => 'color: {{VALUE}};',
					),
				)
			);

			$this->add_control(
				'items_filter_placeholder_color',
				array(
					'label'     => __( 'Placeholder Color', 'trx-wcext' ),
					'type'      => Controls_Manager::COLOR,
					'default'   => '',
					'selectors' => array(
						$base . '::placeholder' => 'color: {{VALUE}}'
					)
				)
			);

			$this->add_control(
				'items_filter_bg',
				array(
					'label'     => __( 'Background', 'trx-wcext' ),
					'type'      => Controls_Manager::COLOR,
					'selectors' => array(
						$base => 'background-color: {{VALUE}};',
					),
				)
			);

			$this->add_group_control(
				Group_Control_Border::get_type(),
				array(
					'name'     => 'items_filter_border',
					'selector' => $base,
				)
			);

			// Border radius (shared across all states)
			$this->add_responsive_control(
				'items_filter_border_radius',
				array(
					'label'      => __( 'Border Radius', 'trx-wcext' ),
					'type'       => Controls_Manager::DIMENSIONS,
					'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
					'selectors'  => array(
						$base => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					),
				)
			);

			$this->add_group_control(
				Group_Control_Box_Shadow::get_type(),
				array(
					'name'     => 'items_filter_shadow',
					'selector' => $base,
				)
			);

			// Padding
			$this->add_responsive_control(
				'items_filter_padding',
				array(
					'label'      => __( 'Padding', 'trx-wcext' ),
					'type'       => Controls_Manager::DIMENSIONS,
					'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
					'selectors'  => array(
						$base => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					),
				)
			);

			// Margin
			$this->add_responsive_control(
				'items_filter_margin',
				array(
					'label'      => __( 'Margin', 'trx-wcext' ),
					'type'       => Controls_Manager::DIMENSIONS,
					'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
					'selectors'  => array(
						$base => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					),
				)
			);

			$this->end_controls_tab();

			// Hover tab
			$this->start_controls_tab(
				'items_filter_tab_hover',
				array( 'label' => __( 'Hover', 'trx-wcext' ) )
			);

			$this->add_control(
				'items_filter_color_hover',
				array(
					'label'     => __( 'Color', 'trx-wcext' ),
					'type'      => Controls_Manager::COLOR,
					'selectors' => array(
						$hover_base => 'color: {{VALUE}};',
					),
				)
			);

			$this->add_control(
				'items_filter_placeholder_color_hover',
				array(
					'label'     => __( 'Placeholder Color', 'trx-wcext' ),
					'type'      => Controls_Manager::COLOR,
					'default'   => '',
					'selectors' => array(
						$hover_base . '::placeholder' => 'color: {{VALUE}}'
					)
				)
			);

			$this->add_control(
				'items_filter_bg_hover',
				array(
					'label'     => __( 'Background', 'trx-wcext' ),
					'type'      => Controls_Manager::COLOR,
					'selectors' => array(
						$hover_base => 'background-color: {{VALUE}};',
					),
				)
			);

			$this->add_group_control(
				Group_Control_Border::get_type(),
				array(
					'name'     => 'items_filter_border_hover',
					'selector' => $hover_base,
				)
			);

			$this->add_group_control(
				Group_Control_Box_Shadow::get_type(),
				array(
					'name'     => 'items_filter_shadow_hover',
					'selector' => $hover_base,
				)
			);

			$this->end_controls_tab();

			// Focus tab
			$this->start_controls_tab(
				'items_filter_tab_focus',
				array( 'label' => __( 'Focus', 'trx-wcext' ) )
			);

			$this->add_control(
				'items_filter_color_focus',
				array(
					'label'     => __( 'Color', 'trx-wcext' ),
					'type'      => Controls_Manager::COLOR,
					'selectors' => array(
						$focus_base => 'color: {{VALUE}};',
					),
				)
			);

			$this->add_control(
				'items_filter_placeholder_color_focus',
				array(
					'label'     => __( 'Placeholder Color', 'trx-wcext' ),
					'type'      => Controls_Manager::COLOR,
					'default'   => '',
					'selectors' => array(
						$focus_base . '::placeholder' => 'color: {{VALUE}}'
					)
				)
			);

			$this->add_control(
				'items_filter_bg_focus',
				array(
					'label'     => __( 'Background', 'trx-wcext' ),
					'type'      => Controls_Manager::COLOR,
					'selectors' => array(
						$focus_base => 'background-color: {{VALUE}};',
					),
				)
			);

			$this->add_group_control(
				Group_Control_Border::get_type(),
				array(
					'name'     => 'items_filter_border_focus',
					'selector' => $focus_base,
				)
			);

			$this->add_group_control(
				Group_Control_Box_Shadow::get_type(),
				array(
					'name'     => 'items_filter_shadow_focus',
					'selector' => $focus_base,
				)
			);

			$this->end_controls_tab();

			$this->end_controls_tabs();

			$this->end_controls_section();
		}


		/**
		 * Register shared style controls for filter items.
		 *
		 * @param string $section_id  Section ID prefix.
		 * @param array $condition    Additional conditions for displaying the section.
		 * @param array $exclude_controls  List of control names to exclude from this section (e.g., 'items_max_height').
		 */
		protected function register_style_items_controls( $section_id = 'style_items', $condition = array(), $exclude_controls = array() ) {

			$this->start_controls_section(
				$section_id,
				array_merge(
					array(
						'label' => __( 'Items', 'trx-wcext' ),
						'tab'   => Controls_Manager::TAB_STYLE
					),
					$condition
				)
			);

			if ( ! in_array( 'items_gap', $exclude_controls ) ) {
				$this->add_responsive_control(
					'items_gap',
					array(
						'label'      => __( 'Gaps', 'trx-wcext' ),
						'type'       => Controls_Manager::GAPS,
						'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
						'range'      => array(
							'px' => array( 'min' => 0, 'max' => 50, 'step' => 1 ),
							'em' => array( 'min' => 0, 'max' => 5, 'step' => 0.1 ),
							'rem' => array( 'min' => 0, 'max' => 5, 'step' => 0.1 ),
						),
						'default'    => array(
							'isLinked' => true
						),
						'validators' => [
							'Number' => [
								'min' => 0,
							],
						],
						'selectors' => array(
							'{{WRAPPER}} .trx-wcext-pf-items'
							. ', {{WRAPPER}} .trx-wcext-pf-parent'
							. ', {{WRAPPER}} .trx-wcext-pf-cloud' => 'gap: {{ROW}}{{UNIT}} {{COLUMN}}{{UNIT}};',
							'{{WRAPPER}} .trx-wcext-pf-parent.trx-wcext-pf-children-collapsed > .trx-wcext-pf-children' => 'margin-top: -{{ROW}}{{UNIT}};'
						)
					)
				);
			}

			if ( ! in_array( 'items_max_height', $exclude_controls ) ) {
				$this->add_responsive_control(
					'items_max_height',
					array(
						'label'      => __( 'Max. Height', 'trx-wcext' ),
						'type'       => Controls_Manager::SLIDER,
						'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
						'range'      => array(
							'px' => array( 'min' => 50, 'max' => 1000, 'step' => 10 ),
							'vh' => array( 'min' => 5, 'max' => 100, 'step' => 1 )
						),
						'selectors' => array(
							'{{WRAPPER}} .trx-wcext-pf-items' => 'max-height: {{SIZE}}{{UNIT}}; overflow-y: auto;'
						),
						'separator' => 'before',
						'condition' => array(
							'display_type' => 'list',
						),
					)
				);
			}

			$this->start_controls_tabs( 'items_color_tabs' );

			$this->start_controls_tab(
				'items_color_normal',
				array( 'label' => __( 'Normal', 'trx-wcext' ) )
			);

			$this->add_group_control(
				Group_Control_Typography::get_type(),
				array(
					'name'     => 'items_typography',
					'selector' => '{{WRAPPER}} .trx-wcext-pf-item-label'
								. ', {{WRAPPER}} .trx-wcext-pf-swatch-button'
				)
			);

			$this->add_control(
				'items_color',
				array(
					'label'     => __( 'Color', 'trx-wcext' ),
					'type'      => Controls_Manager::COLOR,
					'selectors' => array(
						'{{WRAPPER}} .trx-wcext-pf-item' => 'color: {{VALUE}};'
					)
				)
			);

			$this->add_control(
				'items_bg_color',
				array(
					'label'     => __( 'Background', 'trx-wcext' ),
					'type'      => Controls_Manager::COLOR,
					'selectors' => array(
						'{{WRAPPER}} .trx-wcext-pf-item' => 'background-color: {{VALUE}};'
					)
				)
			);

			$this->add_group_control(
				Group_Control_Border::get_type(),
				array(
					'name'      => 'items_border',
					'selector'  => '{{WRAPPER}} .trx-wcext-pf-item',
				)
			);

			$this->add_responsive_control(
				'items_border_radius',
				array(
					'label'      => __( 'Border Radius', 'trx-wcext' ),
					'type'       => Controls_Manager::DIMENSIONS,
					'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
					'separator' => 'before',
					'selectors'  => array(
						'{{WRAPPER}} .trx-wcext-pf-item, {{WRAPPER}} .trx-wcext-pf-item-image, {{WRAPPER}} .trx-wcext-pf-item-image-inner' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
					)
				)
			);

			$this->add_responsive_control(
				'items_padding',
				array(
					'label'      => __( 'Padding', 'trx-wcext' ),
					'type'       => Controls_Manager::DIMENSIONS,
					'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
					'selectors'  => array(
						'{{WRAPPER}} .trx-wcext-pf-item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
					)
				)
			);

			$this->end_controls_tab();

			$this->start_controls_tab(
				'items_color_hover',
				array( 'label' => __( 'Hover', 'trx-wcext' ) )
			);

			$this->add_group_control(
				Group_Control_Typography::get_type(),
				array(
					'name'     => 'items_hover_typography',
					'selector' => '{{WRAPPER}} .trx-wcext-pf-item:hover .trx-wcext-pf-item-label'
								. ', {{WRAPPER}} .trx-wcext-pf-item:hover .trx-wcext-pf-swatch-button'
				)
			);

			$this->add_control(
				'items_hover_color',
				array(
					'label'     => __( 'Color', 'trx-wcext' ),
					'type'      => Controls_Manager::COLOR,
					'selectors' => array(
						'{{WRAPPER}} .trx-wcext-pf-item:hover' => 'color: {{VALUE}};'
					)
				)
			);

			$this->add_control(
				'items_hover_bg_color',
				array(
					'label'     => __( 'Background', 'trx-wcext' ),
					'type'      => Controls_Manager::COLOR,
					'selectors' => array(
						'{{WRAPPER}} .trx-wcext-pf-item:hover' => 'background-color: {{VALUE}};'
					)
				)
			);

			$this->add_control(
				'items_hover_border_color',
				array(
					'label'     => __( 'Border', 'trx-wcext' ),
					'type'      => Controls_Manager::COLOR,
					'selectors' => array(
						'{{WRAPPER}} .trx-wcext-pf-item:hover' => 'border-color: {{VALUE}};'
					)
				)
			);

			$this->end_controls_tab();

			$this->start_controls_tab(
				'items_color_active',
				array( 'label' => __( 'Active', 'trx-wcext' ) )
			);

			$this->add_group_control(
				Group_Control_Typography::get_type(),
				array(
					'name'     => 'items_active_typography',
					'selector' => '{{WRAPPER}} .trx-wcext-pf-item.trx-wcext-pf-active .trx-wcext-pf-item-label'
								. ', {{WRAPPER}} .trx-wcext-pf-item.trx-wcext-pf-active .trx-wcext-pf-swatch-button'
				)
			);

			$this->add_control(
				'items_active_color',
				array(
					'label'     => __( 'Color', 'trx-wcext' ),
					'type'      => Controls_Manager::COLOR,
					'selectors' => array(
						'{{WRAPPER}} .trx-wcext-pf-item.trx-wcext-pf-active' => 'color: {{VALUE}};'
					)
				)
			);

			$this->add_control(
				'items_active_bg_color',
				array(
					'label'     => __( 'Background', 'trx-wcext' ),
					'type'      => Controls_Manager::COLOR,
					'selectors' => array(
						'{{WRAPPER}} .trx-wcext-pf-item.trx-wcext-pf-active' => 'background-color: {{VALUE}};'
					)
				)
			);

			$this->add_control(
				'items_active_border_color',
				array(
					'label'     => __( 'Border', 'trx-wcext' ),
					'type'      => Controls_Manager::COLOR,
					'selectors' => array(
						'{{WRAPPER}} .trx-wcext-pf-item.trx-wcext-pf-active' => 'border-color: {{VALUE}};'
					)
				)
			);

			$this->end_controls_tab();

			$this->end_controls_tabs();

			$this->end_controls_section();
		}


		/**
		 * Register shared style controls for checkbox/radio indicators.
		 *
		 * @param string $section_id  Section ID prefix.
		 */
		protected function register_style_indicator_controls( $section_id = 'style_indicator' ) {

			$this->start_controls_section(
				$section_id,
				array(
					'label'     => __( 'Indicator', 'trx-wcext' ),
					'tab'       => Controls_Manager::TAB_STYLE,
					'condition' => array(
						'display_type' => 'list',
					),
				)
			);

			$this->add_control(
				'indicator_show',
				array(
					'label'        => __( 'Show Indicator', 'trx-wcext' ),
					'type'         => Controls_Manager::SWITCHER,
					'label_on'     => __( 'Yes', 'trx-wcext' ),
					'label_off'    => __( 'No', 'trx-wcext' ),
					'return_value' => 'yes',
					'default'      => 'yes',
				)
			);

			$this->add_responsive_control(
				'indicator_size',
				array(
					'label'      => __( 'Size', 'trx-wcext' ),
					'type'       => Controls_Manager::SLIDER,
					'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
					'range'      => array(
						'px' => array( 'min' => 8, 'max' => 30 ),
					),
					'selectors'  => array(
						'{{WRAPPER}} .trx-wcext-pf-check' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
					),
					'condition'  => array(
						'indicator_show' => 'yes',
					),
				)
			);

			$this->add_responsive_control(
				'indicator_mark_size',
				array(
					'label'      => __( 'Mark Size', 'trx-wcext' ),
					'type'       => Controls_Manager::SLIDER,
					'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
					'range'      => array(
						'px' => array( 'min' => 2, 'max' => 20 ),
					),
					'selectors'  => array(
						'{{WRAPPER}} .trx-wcext-pf-item.trx-wcext-pf-active .trx-wcext-pf-check::after' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
					),
					'condition'  => array(
						'indicator_show' => 'yes',
					),
				)
			);

			$this->add_responsive_control(
				'indicator_border_width',
				array(
					'label'      => __( 'Border Width', 'trx-wcext' ),
					'type'       => Controls_Manager::SLIDER,
					'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
					'range'      => array(
						'px' => array( 'min' => 1, 'max' => 5 ),
					),
					'selectors'  => array(
						'{{WRAPPER}} .trx-wcext-pf-check' => 'border-width: {{SIZE}}{{UNIT}};',
					),
					'condition'  => array(
						'indicator_show' => 'yes',
					),
				)
			);

			$this->add_responsive_control(
				'indicator_border_radius',
				array(
					'label'      => __( 'Border Radius', 'trx-wcext' ),
					'type'       => Controls_Manager::DIMENSIONS,
					'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
					'selectors'  => array(
						'{{WRAPPER}} .trx-wcext-pf-check' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
						'{{WRAPPER}} .trx-wcext-pf-item.trx-wcext-pf-active .trx-wcext-pf-check::after' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					),
					'condition'  => array(
						'indicator_show' => 'yes',
					),
				)
			);

			$this->start_controls_tabs(
				'indicator_color_tabs',
				array(
					'condition' => array(
						'indicator_show' => 'yes',
					),
				)
			);

			$this->start_controls_tab(
				'indicator_color_normal',
				array( 'label' => __( 'Normal', 'trx-wcext' ) )
			);

			$this->add_control(
				'indicator_border_color',
				array(
					'label'     => __( 'Border Color', 'trx-wcext' ),
					'type'      => Controls_Manager::COLOR,
					'selectors' => array(
						'{{WRAPPER}} .trx-wcext-pf-check' => 'border-color: {{VALUE}};',
					),
				)
			);

			$this->add_control(
				'indicator_bg_color',
				array(
					'label'     => __( 'Background', 'trx-wcext' ),
					'type'      => Controls_Manager::COLOR,
					'selectors' => array(
						'{{WRAPPER}} .trx-wcext-pf-check' => 'background-color: {{VALUE}};',
					),
				)
			);

			$this->end_controls_tab();

			$this->start_controls_tab(
				'indicator_color_active',
				array( 'label' => __( 'Active', 'trx-wcext' ) )
			);

			$this->add_control(
				'indicator_active_border_color',
				array(
					'label'     => __( 'Border Color', 'trx-wcext' ),
					'type'      => Controls_Manager::COLOR,
					'selectors' => array(
						'{{WRAPPER}} .trx-wcext-pf-item.trx-wcext-pf-active .trx-wcext-pf-check' => 'border-color: {{VALUE}};',
					),
				)
			);

			$this->add_control(
				'indicator_active_bg_color',
				array(
					'label'     => __( 'Background', 'trx-wcext' ),
					'type'      => Controls_Manager::COLOR,
					'selectors' => array(
						'{{WRAPPER}} .trx-wcext-pf-item.trx-wcext-pf-active .trx-wcext-pf-check' => 'background-color: {{VALUE}};',
					),
				)
			);

			$this->add_control(
				'indicator_mark_color',
				array(
					'label'     => __( 'Mark Color', 'trx-wcext' ),
					'type'      => Controls_Manager::COLOR,
					'selectors' => array(
						'{{WRAPPER}} .trx-wcext-pf-item.trx-wcext-pf-active .trx-wcext-pf-check::after' => 'background: {{VALUE}};',
					),
				)
			);

			$this->end_controls_tab();

			$this->end_controls_tabs();

			$this->add_responsive_control(
				'indicator_gap',
				array(
					'label'      => __( 'Gap', 'trx-wcext' ),
					'type'       => Controls_Manager::SLIDER,
					'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
					'range'      => array(
						'px' => array( 'min' => 0, 'max' => 20 ),
					),
					'selectors'  => array(
						'{{WRAPPER}} .trx-wcext-pf-item' => 'gap: {{SIZE}}{{UNIT}};',
					),
					'separator'  => 'before',
					'condition'  => array(
						'indicator_show' => 'yes',
					),
				)
			);

			$this->end_controls_section();
		}


		/**
		 * Register shared style controls for count badges.
		 *
		 * @param string $section_id  Section ID prefix.
		 */
		protected function register_style_counter_controls( $section_id = 'style_counter' ) {

			$this->start_controls_section(
				$section_id,
				array(
					'label'     => __( 'Counter', 'trx-wcext' ),
					'tab'       => Controls_Manager::TAB_STYLE,
					'condition' => array(
						'show_count' => 'yes'
					)
				)
			);

			$this->add_control(
				'count_mask',
				array(
					'label'       => __( 'Mask', 'trx-wcext' ),
					'type'        => Controls_Manager::TEXT,
					'default'     => '%d',
					/* translators: %d: the product count. */
					'placeholder' => __( 'e.g. (%d)', 'trx-wcext' ),
					/* translators: %d: the product count. */
					'description' => __( 'Use %d as a placeholder for the count number.', 'trx-wcext' ),
				)
			);

			$this->add_responsive_control(
				'counter_size',
				array(
					'label'      => __( 'Size', 'trx-wcext' ),
					'type'       => Controls_Manager::SLIDER,
					'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
					'range'      => array(
						'px' => array( 'min' => 0, 'max' => 60 ),
						'em' => array( 'min' => 0, 'max' => 5, 'step' => 0.1 ),
						'rem' => array( 'min' => 0, 'max' => 5, 'step' => 0.1 ),
					),
					'selectors'  => array(
						'{{WRAPPER}} .trx-wcext-pf-count' => 'height: {{SIZE}}{{UNIT}}; min-width: {{SIZE}}{{UNIT}}; line-height: {{SIZE}}{{UNIT}}; text-align: center; box-sizing: border-box;',
					),
				)
			);

			$this->add_control(
				'counter_inline',
				array(
					'label'        => __( 'Position', 'trx-wcext' ),
					'type'         => Controls_Manager::SWITCHER,
					'label_on'     => __( 'Inline', 'trx-wcext' ),
					'label_off'    => __( 'Align', 'trx-wcext' ),
					'default'      => '',
					'condition' => array(
						'display_type' => 'list',
					),
					'prefix_class' => 'trx-wcext-pf-counter-inline-'
				)
			);

			$this->add_control(
				'counter_position',
				array(
					'label'   => __( 'Position', 'trx-wcext' ),
					'type'    => Controls_Manager::SELECT,
					'default' => 'inline',
					'options' => array(
						'inline' => __( 'Inline', 'trx-wcext' ),
						'block'  => __( 'Block', 'trx-wcext' ),
					),
					'condition' => array(
						'display_type' => array( 'simple', 'grid' ),
						'show_count'   => 'yes',
					),
				)
			);

			$this->add_group_control(
				Group_Control_Typography::get_type(),
				array(
					'name'     => 'counter_typography',
					'selector' => '{{WRAPPER}} .trx-wcext-pf-count'
				)
			);

			$this->start_controls_tabs( 'counter_tabs' );

			$this->start_controls_tab(
				'counter_tab_normal',
				array( 'label' => __( 'Normal', 'trx-wcext' ) )
			);

			$this->add_control(
				'counter_color',
				array(
					'label'     => __( 'Color', 'trx-wcext' ),
					'type'      => Controls_Manager::COLOR,
					'selectors' => array(
						'{{WRAPPER}} .trx-wcext-pf-count' => 'color: {{VALUE}};'
					)
				)
			);

			$this->add_control(
				'counter_bg_color',
				array(
					'label'     => __( 'Background', 'trx-wcext' ),
					'type'      => Controls_Manager::COLOR,
					'selectors' => array(
						'{{WRAPPER}} .trx-wcext-pf-count' => 'background-color: {{VALUE}};'
					)
				)
			);

			$this->add_responsive_control(
				'counter_border_radius',
				array(
					'label'      => __( 'Border Radius', 'trx-wcext' ),
					'type'       => Controls_Manager::DIMENSIONS,
					'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
					'selectors'  => array(
						'{{WRAPPER}} .trx-wcext-pf-count' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
					)
				)
			);

			$this->add_responsive_control(
				'counter_padding',
				array(
					'label'      => __( 'Padding', 'trx-wcext' ),
					'type'       => Controls_Manager::DIMENSIONS,
					'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
					'selectors'  => array(
						'{{WRAPPER}} .trx-wcext-pf-count' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
					)
				)
			);

			$this->add_responsive_control(
				'counter_margin',
				array(
					'label'      => __( 'Margin', 'trx-wcext' ),
					'type'       => Controls_Manager::DIMENSIONS,
					'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
					'selectors'  => array(
						'{{WRAPPER}} .trx-wcext-pf-count' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
					)
				)
			);

			$this->end_controls_tab();

			$this->start_controls_tab(
				'counter_tab_hover',
				array( 'label' => __( 'Hover', 'trx-wcext' ) )
			);

			$this->add_control(
				'counter_color_hover',
				array(
					'label'     => __( 'Color', 'trx-wcext' ),
					'type'      => Controls_Manager::COLOR,
					'selectors' => array(
						'{{WRAPPER}} .trx-wcext-pf-item:hover .trx-wcext-pf-count, {{WRAPPER}} .trx-wcext-pf-inline-item:hover .trx-wcext-pf-count' => 'color: {{VALUE}};'
					)
				)
			);

			$this->add_control(
				'counter_bg_color_hover',
				array(
					'label'     => __( 'Background', 'trx-wcext' ),
					'type'      => Controls_Manager::COLOR,
					'selectors' => array(
						'{{WRAPPER}} .trx-wcext-pf-item:hover .trx-wcext-pf-count, {{WRAPPER}} .trx-wcext-pf-inline-item:hover .trx-wcext-pf-count' => 'background-color: {{VALUE}};'
					)
				)
			);

			$this->end_controls_tab();

			$this->start_controls_tab(
				'counter_tab_active',
				array( 'label' => __( 'Active', 'trx-wcext' ) )
			);

			$this->add_control(
				'counter_color_active',
				array(
					'label'     => __( 'Color', 'trx-wcext' ),
					'type'      => Controls_Manager::COLOR,
					'selectors' => array(
						'{{WRAPPER}} .trx-wcext-pf-item.trx-wcext-pf-active .trx-wcext-pf-count, {{WRAPPER}} .trx-wcext-pf-inline-item.trx-wcext-pf-active .trx-wcext-pf-count' => 'color: {{VALUE}};'
					)
				)
			);

			$this->add_control(
				'counter_bg_color_active',
				array(
					'label'     => __( 'Background', 'trx-wcext' ),
					'type'      => Controls_Manager::COLOR,
					'selectors' => array(
						'{{WRAPPER}} .trx-wcext-pf-item.trx-wcext-pf-active .trx-wcext-pf-count, {{WRAPPER}} .trx-wcext-pf-inline-item.trx-wcext-pf-active .trx-wcext-pf-count' => 'background-color: {{VALUE}};'
					)
				)
			);

			$this->end_controls_tab();

			$this->end_controls_tabs();

			$this->end_controls_section();
		}


		/**
		 * Register shared style controls for dropdown display type.
		 *
		 * @param string $selector         CSS selector for the dropdown element.
		 * @param string $section_id       Section ID prefix.
		 * @param bool   $add_select_icon  Whether to add an SVG icon control that replaces the native <select> arrow.
		 */
		protected function register_style_dropdown_controls( $selector, $section_id = 'style_dropdown', $add_select_icon = false ) {

			$this->start_controls_section(
				$section_id,
				array(
					'label'     => __( 'Dropdown', 'trx-wcext' ),
					'tab'       => Controls_Manager::TAB_STYLE,
					'condition' => array(
						'display_type' => 'dropdown',
					),
				)
			);

			$this->add_group_control(
				Group_Control_Typography::get_type(),
				array(
					'name'     => 'dropdown_typography',
					'selector' => $selector,
				)
			);

			$this->add_control(
				'dropdown_color',
				array(
					'label'     => __( 'Color', 'trx-wcext' ),
					'type'      => Controls_Manager::COLOR,
					'selectors' => array(
						$selector => 'color: {{VALUE}};',
					),
				)
			);

			$this->add_control(
				'dropdown_bg_color',
				array(
					'label'     => __( 'Background', 'trx-wcext' ),
					'type'      => Controls_Manager::COLOR,
					'selectors' => array(
						$selector => 'background-color: {{VALUE}};',
					),
				)
			);

			$this->add_group_control(
				Group_Control_Border::get_type(),
				array(
					'name'     => 'dropdown_border',
					'selector' => $selector,
				)
			);

			$this->add_responsive_control(
				'dropdown_border_radius',
				array(
					'label'      => __( 'Border Radius', 'trx-wcext' ),
					'type'       => Controls_Manager::DIMENSIONS,
					'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
					'selectors'  => array(
						$selector => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					),
				)
			);

			$this->add_responsive_control(
				'dropdown_padding',
				array(
					'label'      => __( 'Padding', 'trx-wcext' ),
					'type'       => Controls_Manager::DIMENSIONS,
					'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
					'selectors'  => array(
						$selector => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					),
				)
			);

			if ( $add_select_icon ) {

				// SVG icon that visually replaces the native <select> arrow.
				// Setting a value also strips the browser default arrow (appearance: none),
				// so the native arrow stays when no icon is selected.
				$this->add_control(
					'select_icon',
					array(
						'label'       => __( 'Arrow Icon (SVG)', 'trx-wcext' ),
						'type'        => Controls_Manager::MEDIA,
						'media_types' => array( 'svg' ),
						'description' => __( 'Choose an SVG icon to use as the select arrow.', 'trx-wcext' ),
						'separator'   => 'before',
						'default'     => array(
							'url' => '',
						),
						'selectors'   => array(
							$selector => '-webkit-appearance: none; -moz-appearance: none; appearance: none; background-image: url("{{URL}}"); background-repeat: no-repeat;',
						),
					)
				);

				$this->add_responsive_control(
					'select_icon_size',
					array(
						'label'      => __( 'Arrow Icon Size', 'trx-wcext' ),
						'type'       => Controls_Manager::SLIDER,
						'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
						'range'      => array(
							'px' => array( 'min' => 4, 'max' => 60 ),
							'em' => array( 'min' => 0.2, 'max' => 4, 'step' => 0.1 ),
							'rem' => array( 'min' => 0.2, 'max' => 4, 'step' => 0.1 ),
						),
						'default'    => array(
							'unit' => 'px',
							'size' => 16,
						),
						'selectors'  => array(
							$selector => 'background-size: {{SIZE}}{{UNIT}} auto;',
						),
						'condition'  => array(
							'select_icon[url]!' => '',
						),
					)
				);

				$this->add_responsive_control(
					'select_icon_offset',
					array(
						'label'      => __( 'Arrow Icon Offset', 'trx-wcext' ),
						'type'       => Controls_Manager::SLIDER,
						'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
						'range'      => array(
							'px' => array( 'min' => 0, 'max' => 60 ),
							'em' => array( 'min' => 0, 'max' => 4, 'step' => 0.1 ),
							'rem' => array( 'min' => 0, 'max' => 4, 'step' => 0.1 ),
						),
						'default'    => array(
							'unit' => 'px',
							'size' => 12,
						),
						'selectors'  => array(
							$selector => 'background-position: right {{SIZE}}{{UNIT}} center;',
						),
						'condition'  => array(
							'select_icon[url]!' => '',
						),
					)
				);
			}

			$this->end_controls_section();
		}


		/**
		 * Register shared content controls for widget title and count display toggle.
		 * 
		 * @param bool $add_collapse_controls  Whether to include collapsible toggle controls.
		 */
		protected function register_title_controls( $add_collapse_controls = true ) {

			$this->add_control(
				'widget_title',
				array(
					'label'   => __( 'Title', 'trx-wcext' ),
					'type'    => Controls_Manager::TEXT,
					'default' => ''	//$this->get_title()
				)
			);

			$this->add_control(
				'title_tag',
				array(
					'label'   => __( 'Title HTML Tag', 'trx-wcext' ),
					'type'    => Controls_Manager::SELECT,
					'default' => 'h6',
					'options' => array(
						'h1'   => 'H1',
						'h2'   => 'H2',
						'h3'   => 'H3',
						'h4'   => 'H4',
						'h5'   => 'H5',
						'h6'   => 'H6',
						'div'  => 'DIV',
						'span' => 'SPAN'
					),
					'condition' => array(
						'widget_title!' => ''
					)
				)
			);

			if ( $add_collapse_controls ) {

				$this->add_control(
					'toggle_enabled',
					array(
						'label'        => __( 'Collapsible', 'trx-wcext' ),
						'type'         => Controls_Manager::SWITCHER,
						'label_on'     => __( 'Yes', 'trx-wcext' ),
						'label_off'    => __( 'No', 'trx-wcext' ),
						'return_value' => 'yes',
						'default'      => '',
						'condition' => array(
							'widget_title!' => ''
						)
					)
				);

				$this->add_control(
					'toggle_initial_state',
					array(
						'label'     => __( 'Initial State', 'trx-wcext' ),
						'type'      => Controls_Manager::SELECT,
						'default'   => 'expanded',
						'options'   => array(
							'expanded'  => __( 'Expanded', 'trx-wcext' ),
							'collapsed' => __( 'Collapsed', 'trx-wcext' )
						),
						'separator' => 'after',
						'condition' => array(
							'toggle_enabled' => 'yes'
						)
					)
				);
			}
		}


		/**
		 * Register the shared "Product Grid ID" control.
		 *
		 * Binds the widget to a specific Product Grid on the page, so several grids
		 * can be filtered independently. When the field is empty the widget keeps
		 * working with the first Product Grid found on the page.
		 *
		 * @param array $args  Control args merged over the defaults (e.g. 'condition'
		 *                     to show the field only for a certain behaviour, or a
		 *                     widget-specific 'description').
		 */
		protected function register_product_grid_id_control( $args = array() ) {
			$this->add_control(
				'product_grid_id',
				array_merge(
					array(
						'label'       => __( 'Product Grid ID', 'trx-wcext' ),
						'label_block' => false,
						'description' => __( 'Enter the CSS ID of the Product Grid this widget should work with (set it on the grid in Advanced &gt; CSS ID; Elementor’s own element ID works too). When set, the widget filters that grid in place, leaving the page URL untouched. Leave empty to work with the first grid on the page as a shop page filter — the state is then kept in the URL.', 'trx-wcext' ),
						'type'        => Controls_Manager::TEXT,
						'default'     => '',
					),
					$args
				)
			);
		}


		/**
		 * Build the "Product Grid ID" data attribute for render_filter_wrapper_start().
		 *
		 * @param array $settings  Widget settings.
		 * @return array  array( 'trx-wcext-grid-id' => '<elem id>' ), or an empty array
		 *                when no grid is specified (JS then falls back to the first grid).
		 */
		protected function get_product_grid_id_data( $settings ) {
			$grid_id = ! empty( $settings['product_grid_id'] ) ? trim( $settings['product_grid_id'] ) : '';
			return '' !== $grid_id ? array( 'trx-wcext-grid-id' => $grid_id ) : array();
		}


		/**
		 * Render the widget title.
		 *
		 * @param array $settings  Widget settings.
		 */
		protected function render_widget_title( $settings ) {
			if ( empty( $settings['widget_title'] ) ) {
				return;
			}

			$tag = ! empty( $settings['title_tag'] ) ? $settings['title_tag'] : 'h3';
			$allowed_tags = array( 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'div', 'span' );
			if ( ! in_array( $tag, $allowed_tags, true ) ) {
				$tag = 'h3';
			}

			$toggle_enabled = ! empty( $settings['toggle_enabled'] ) && 'yes' === $settings['toggle_enabled'];

			if ( $toggle_enabled ) {
				$default_expanded  = array( 'value' => 'fas fa-chevron-up',   'library' => 'fa-solid' );
				$default_collapsed = array( 'value' => 'fas fa-chevron-down', 'library' => 'fa-solid' );

				$icon_expanded  = ! empty( $settings['toggle_icon_expanded']['value'] )  ? $settings['toggle_icon_expanded']  : $default_expanded;
				$icon_collapsed = ! empty( $settings['toggle_icon_collapsed']['value'] ) ? $settings['toggle_icon_collapsed'] : $default_collapsed;

				printf(
					'<%1$s class="trx-wcext-pf-title trx-wcext-pf-title-toggle" tabindex="0">'
						. '<span class="trx-wcext-pf-title-text">%2$s</span>'
						. '<span class="trx-wcext-pf-toggle-icon">'
							. '<span class="trx-wcext-pf-toggle-icon-expanded trx-wcext-icon">%3$s</span>'
							. '<span class="trx-wcext-pf-toggle-icon-collapsed trx-wcext-icon">%4$s</span>'
						. '</span>'
					. '</%1$s>',
					tag_escape( $tag ),
					esc_html( $settings['widget_title'] ),
					wp_kses( $this->get_icon_html( $icon_expanded ), 'trx-wcext-kses-content' ),
					wp_kses( $this->get_icon_html( $icon_collapsed ), 'trx-wcext-kses-content' )
				);
			} else {
				printf(
					'<%1$s class="trx-wcext-pf-title">%2$s</%1$s>',
					tag_escape( $tag ),
					esc_html( $settings['widget_title'] )
				);
			}
		}


		/**
		 * Register shared content controls for widget items filter
		 */
		protected function register_items_filter_controls() {
			$this->add_control(
				'show_filter_items_limit',
				array(
					'label'       => __( 'Show Items Filter', 'trx-wcext' ),
					'description' => __( 'Show the value filter if the number of values exceeds the number specified in this field. Leave empty if you don\'t need to filter by items', 'trx-wcext' ),
					'type'        => Controls_Manager::NUMBER,
					'default'     => 20,
					'min'         => 0,
					'max'         => 100,
					'condition'   => array(
						'display_type' => array( 'list', 'inline', 'cloud' )
					)
				)
			);
		}


		/**
		 * Register the shared "Limit Items in Editor" control.
		 *
		 * Intended for filter widgets that output potentially large value lists
		 * (categories, tags, brands, attribute terms). Place it right after the
		 * "Display Type" control.
		 */
		protected function register_limit_items_in_editor_control() {
			$this->add_control(
				'limit_items_in_editor',
				array(
					'label'       => __( 'Limit Items in Editor', 'trx-wcext' ),
					'description' => __( 'Render at most this many items while editing the page, to keep the editor responsive on large lists. Does not affect the frontend. Empty or a value below 1 means no limit.', 'trx-wcext' ),
					'type'        => Controls_Manager::NUMBER,
					'default'     => 20,
				)
			);
		}


		/**
		 * Truncate an items list according to the "Limit Items in Editor" setting.
		 *
		 * Applies only while the page is edited in Elementor (the editor itself,
		 * the preview iframe and the editor AJAX render) — frontend requests get
		 * the list back unchanged. An empty value or a value below 1 disables
		 * the limit.
		 *
		 * @param array $items     Items to limit (e.g. WP_Term objects).
		 * @param array $settings  Widget settings.
		 * @return array  Possibly truncated items list.
		 */
		protected function apply_editor_items_limit( $items, $settings ) {
			if ( empty( $items ) || ! is_array( $items ) ) {
				return $items;
			}
			// The editor canvas is rendered by the preview iframe and by editor
			// AJAX calls; is_edit_mode() covers the latter, the preview check the former.
			$is_editing = $this->is_edit_mode()
				|| ( class_exists( '\Elementor\Plugin' ) && \Elementor\Plugin::instance()->preview->is_preview_mode() );
			if ( ! $is_editing ) {
				return $items;
			}
			$limit = isset( $settings['limit_items_in_editor'] ) ? intval( $settings['limit_items_in_editor'] ) : 0;
			if ( $limit < 1 ) {
				return $items;
			}
			return array_slice( $items, 0, $limit );
		}


		/**
		 * Whether the "Hide Empty ..." setting is effectively enabled.
		 *
		 * Custom selections render hand-picked items even when empty (PHP forces
		 * hide_empty=false for them), so they never hide items dynamically either.
		 *
		 * @param array $settings  Widget settings.
		 * @return bool
		 */
		protected function is_hide_empty_enabled( $settings ) {
			return ! empty( $settings['hide_empty'] ) && 'yes' === $settings['hide_empty']
				&& ( empty( $settings['source'] ) || ! in_array( $settings['source'], array( 'custom', 'custom_links' ), true ) );
		}


		/**
		 * Get the shared filter counts for the current request context, or null
		 * when the request carries no filter context (bare shop page).
		 *
		 * Uses the same ProductFilterHelper::get_filter_counts() call (and hence the
		 * same transient cache slot) as the AJAX pipeline, so counts rendered on the
		 * initial page load match the counts arriving after an AJAX filter change.
		 *
		 * @return array|null  Counts structure from get_filter_counts() or null.
		 */
		protected function get_request_filter_counts() {
			$filters = \TrxWcext\Core\Modules\Widgets\ProductGrid\ProductFilterHelper::get_request_filters();
			if ( empty( $filters ) ) {
				return null;
			}
			return \TrxWcext\Core\Modules\Widgets\ProductGrid\ProductFilterHelper::get_filter_counts( $filters, $this->get_counts_base_query_args() );
		}


		/**
		 * The shared filter counts for the archive context alone, ignoring the pf_* parameters.
		 *
		 * For a widget that publishes its own bounds rather than a per-item count: counting
		 * against the full request context would let the widget's own filter shrink those bounds
		 * on every reload, with no way back. The archive context is stable across a filtering
		 * session, so the bounds stay usable while still matching the products of the page.
		 *
		 * @return array|null  Counts structure from get_filter_counts(), or null off an archive.
		 */
		protected function get_archive_context_filter_counts() {
			$filters = \TrxWcext\Core\Modules\Widgets\ProductGrid\ProductFilterHelper::get_archive_context_filters();
			if ( empty( $filters ) ) {
				return null;
			}
			return \TrxWcext\Core\Modules\Widgets\ProductGrid\ProductFilterHelper::get_filter_counts( $filters, $this->get_counts_base_query_args() );
		}


		/**
		 * Base query args every counting call shares: published, catalog-visible products.
		 *
		 * Kept identical to the AJAX pipeline's own base args on purpose — they are part of the
		 * transient cache key, so the initial render and the AJAX updates share a cache slot.
		 *
		 * @return array
		 */
		protected function get_counts_base_query_args() {
			return array(
				'post_type'   => 'product',
				'post_status' => 'publish',
				'tax_query'   => array(
					array(
						'taxonomy' => 'product_visibility',
						'field'    => 'name',
						'terms'    => 'exclude-from-catalog',
						'operator' => 'NOT IN',
					),
				),
			);
		}


		/**
		 * CSS class for an item hidden by "Hide Empty ..." on the initial render.
		 *
		 * Zero-count items are rendered hidden instead of being dropped: the AJAX
		 * counts update only toggles this class, so the item must stay in the DOM
		 * to reappear when a later filter change gives it a positive count.
		 *
		 * @param object $term  Term-like object carrying `count` and the
		 *                      `hide_if_empty` marker set by the widget's render().
		 * @return string  ' trx-wcext-hidden-important' or ''.
		 */
		protected function get_item_hidden_class( $term ) {
			return ! empty( $term->hide_if_empty ) && empty( $term->count ) ? ' trx-wcext-hidden-important' : '';
		}


		/**
		 * Mark terms so the render methods hide the zero-count ones.
		 *
		 * @param array $terms     Term-like objects (modified in place).
		 * @param array $settings  Widget settings.
		 */
		protected function mark_terms_hide_if_empty( $terms, $settings ) {
			if ( ! $this->is_hide_empty_enabled( $settings ) ) {
				return;
			}
			foreach ( $terms as $term ) {
				// Pseudo-items ("All Products", parent option) always stay visible.
				if ( empty( $term->term_id ) || ! empty( $term->is_parent_option ) || ! empty( $term->is_all_option ) ) {
					continue;
				}
				$term->hide_if_empty = true;
			}
		}


		/**
		 * Render the widget items filter
		 *
		 * @param array $settings  Widget settings.
		 */
		protected function render_widget_items_filter( $settings, $total ) {
			if ( ! empty( $settings['show_filter_items_limit'] ) && $total >= $settings['show_filter_items_limit'] ) {
				?>
				<div class="trx-wcext-pf-items-filter">
					<input type="text" class="trx-wcext-pf-items-filter-text" placeholder="<?php esc_attr_e( 'Type to filter items...', 'trx-wcext' ); ?>" />
				</div>
				<?php
			}
		}


		/**
		 * Capture the markup produced by Icons_Manager::render_icon() and return it.
		 * Handles both font icons and SVG values selected via Controls_Manager::ICONS.
		 *
		 * @param array $icon  Icon control value (array with 'value' and 'library').
		 * @param array $attrs Optional attributes passed to the rendered tag.
		 *
		 * @return string
		 */
		protected function get_icon_html( $icon, $attrs = array() ) {
			if ( empty( $icon['value'] ) ) {
				return '';
			}
			$attrs = array_merge( array( 'aria-hidden' => 'true', 'fill' => 'currentColor' ), $attrs );
			ob_start();
			Icons_Manager::render_icon( $icon, $attrs );
			return trim( ob_get_clean() );
		}


		/**
		 * Render the opening wrapper for the filter widget.
		 * Adds data attributes for JS controller discovery.
		 *
		 * @param array $settings  Widget settings.
		 * @param array $extra_data  Optional extra data attributes.
		 */
		protected function render_filter_wrapper_start( $settings, $extra_data = array() ) {
			$filter_type = $this->get_filter_type();
			$show_count  = ! empty( $settings['show_count'] ) && 'yes' === $settings['show_count'];
			$count_mask  = ! empty( $settings['count_mask'] ) ? $settings['count_mask'] : '%d';

			$data_attrs = array(
				'data-trx-wcext-filter'      => esc_attr( $filter_type ),
				'data-trx-wcext-show-count'  => $show_count ? '1' : '0',
				'data-trx-wcext-count-mask'  => esc_attr( $count_mask ),
			);

			// Let the JS hide items whose AJAX-updated count reaches zero (and reveal
			// them again when it grows back).
			if ( $this->is_hide_empty_enabled( $settings ) ) {
				$data_attrs['data-trx-wcext-hide-empty'] = '1';
			}

			foreach ( $extra_data as $key => $value ) {
				$data_attrs[ 'data-' . esc_attr( $key ) ] = esc_attr( $value );
			}

			$attrs_string = '';
			foreach ( $data_attrs as $key => $value ) {
				$attrs_string .= ' ' . $key . '="' . $value . '"';
			}

			$hide_indicator = isset( $settings['indicator_show'] ) && 'yes' !== $settings['indicator_show'];
			$extra_class    = $hide_indicator ? ' trx-wcext-pf-no-indicator' : '';

			// Toggle (collapse/expand) support
			$toggle_enabled = ! empty( $settings['toggle_enabled'] ) && 'yes' === $settings['toggle_enabled'];
			if ( $toggle_enabled ) {
				$toggle_state  = ! empty( $settings['toggle_initial_state'] ) && ! doing_action( 'wp_ajax_elementor_ajax' ) ? $settings['toggle_initial_state'] : 'expanded';
				$attrs_string .= ' data-trx-wcext-toggle-state="' . esc_attr( $toggle_state ) . '"';
				if ( 'collapsed' === $toggle_state ) {
					$extra_class .= ' trx-wcext-pf-collapsed';
				}
			}

			echo wp_kses( '<div class="trx-wcext-pf-widget trx-wcext-pf-' . esc_attr( $filter_type ) . esc_attr( $extra_class ) . '"' . $attrs_string . '>', 'trx-wcext-kses-content' );
		}


		/**
		 * Render the closing wrapper for the filter widget.
		 */
		protected function render_filter_wrapper_end() {
			echo '</div>';
		}


		/**
		 * Render a count badge.
		 *
		 * @param int  $count       Product count.
		 * @param bool $show_count  Whether to display the count.
		 */
		protected function render_count( $count, $show_count = true ) {
			if ( ! $show_count ) {
				return;
			}
			$settings = $this->get_settings_for_display();
			$mask     = ! empty( $settings['count_mask'] ) ? $settings['count_mask'] : '%d';
			if ( '%d' === $mask ) {
				$display = $count;
			} else {
				$display = str_replace( '%d', $count, $mask );
			}
			printf(
				'<span class="trx-wcext-pf-count" data-count="%s">%s</span>',
				esc_attr( $count ),
				esc_html( $display )
			);
		}
	}
}
