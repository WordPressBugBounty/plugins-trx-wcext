<?php
namespace TrxWcext\Core\Modules\Widgets\ProductFilterAttribute;

use TrxWcext\Core\Api\Elementor\BaseFilterWidget;
use TrxWcext\Core\Api\Woocommerce\Modules\Swatches\Swatches;
use TrxWcext\Core\Api\Woocommerce\Modules\UseAsFilter\UseAsFilter;
use TrxWcext\Core\Modules\Widgets\ProductGrid\ProductFilterHelper;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ProductFilterAttributeElementorWidget extends BaseFilterWidget {

	/**
	 * Get filter type identifier.
	 *
	 * @return string
	 */
	protected function get_filter_type() {
		return 'attribute';
	}


	/**
	 * Get widget name.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'trx-wcext-product-filter-attribute';
	}


	/**
	 * Get widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return __( 'Product Grid Filter: Attribute', 'trx-wcext' );
	}


	/**
	 * Get widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-checkbox trx-wcext-elementor-widget-icon';
	}


	/**
	 * Get widget keywords.
	 *
	 * @return array
	 */
	public function get_keywords() {
		return array( 'product', 'attribute', 'filter', 'swatch', 'color', 'size', 'woocommerce' );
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

		// Style > Items
		$this->register_style_items_controls( 'style_items', array( 'condition' => array( 'display_type' => 'list' ) ) );

		// Style > Inline Items
		$this->register_style_inline_items_controls();

		// Style > Items Filter
		$this->register_style_items_filter_controls();

		// Style > Indicator (checkbox)
		$this->register_style_indicator_controls();

		// Style > Counter
		$this->register_style_counter_controls();

		// Style > Swatches
		$this->register_style_swatches_controls();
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

		$this->add_control(
			'attribute',
			array(
				'label'   => __( 'Attribute', 'trx-wcext' ),
				'type'    => Controls_Manager::SELECT,
				'default' => '',
				'options' => $this->get_attribute_options(),
			)
		);

		$this->add_control(
			'display_type',
			array(
				'label'   => __( 'Display Type', 'trx-wcext' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'list',
				'options' => array(
					'list'   => __( 'List', 'trx-wcext' ),
					'inline' => __( 'Inline', 'trx-wcext' ),
				),
			)
		);

		$this->register_limit_items_in_editor_control();

		$this->register_items_filter_controls();

		$this->add_control(
			'swatch_display',
			array(
				'label'        => __( 'Show Swatches', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Yes', 'trx-wcext' ),
				'label_off'    => __( 'No', 'trx-wcext' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'description'  => __( 'Display color/image swatches for supported attribute types.', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'source',
			array(
				'label'   => __( 'Terms Source', 'trx-wcext' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'all',
				'options' => array(
					'all'    => __( 'All terms', 'trx-wcext' ),
					'custom' => __( 'Custom selection', 'trx-wcext' ),
				),
			)
		);

		$this->add_control(
			'custom_terms',
			array(
				'label'       => __( 'Select Terms', 'trx-wcext' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'description' => __( 'Comma-separated term slugs. Leave empty to load dynamically based on the selected attribute.', 'trx-wcext' ),
				'condition'   => array(
					'source' => 'custom',
				),
			)
		);

		$this->add_control(
			'hide_empty',
			array(
				'label'        => __( 'Hide Empty Terms', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Yes', 'trx-wcext' ),
				'label_off'    => __( 'No', 'trx-wcext' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'show_count',
			array(
				'label'        => __( 'Show Product Count', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Yes', 'trx-wcext' ),
				'label_off'    => __( 'No', 'trx-wcext' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'orderby',
			array(
				'label'   => __( 'Order By', 'trx-wcext' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'name',
				'options' => array(
					'name'  => __( 'Name', 'trx-wcext' ),
					'count' => __( 'Count', 'trx-wcext' ),
					'id'    => __( 'ID', 'trx-wcext' ),
				),
			)
		);

		$this->add_control(
			'order',
			array(
				'label'   => __( 'Order', 'trx-wcext' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'ASC',
				'options' => array(
					'ASC'  => __( 'ASC', 'trx-wcext' ),
					'DESC' => __( 'DESC', 'trx-wcext' ),
				),
			)
		);

		$this->end_controls_section();
	}


	/**
	 * Register style controls for the swatches.
	 */
	protected function register_style_swatches_controls() {

		// Style > Swatches
		$this->start_controls_section(
			'style_swatches',
			array(
				'label'     => __( 'Swatches', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'swatch_display' => 'yes',
				),
			)
		);

		$this->add_responsive_control(
			'swatch_size',
			array(
				'label'      => __( 'Swatch Size', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array( 'min' => 16, 'max' => 80 ),
				),
				'default'    => array( 'size' => 30, 'unit' => 'px' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-swatch' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'swatch_gaps',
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
					'{{WRAPPER}} .trx-wcext-pf-inline-items' => 'gap: {{ROW}}{{UNIT}} {{COLUMN}}{{UNIT}};',
				),
				'condition'  => array(
					'display_type' => 'inline',
				),
			)
		);

		$this->add_control(
			'swatch_shape',
			array(
				'label'   => __( 'Shape', 'trx-wcext' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'circle',
				'options' => array(
					'circle'  => __( 'Circle', 'trx-wcext' ),
					'square'  => __( 'Square', 'trx-wcext' ),
					'rounded' => __( 'Rounded', 'trx-wcext' ),
				),
			)
		);

		$this->start_controls_tabs( 'swatch_state_tabs' );

		// Normal
		$this->start_controls_tab(
			'swatch_tab_normal',
			array( 'label' => __( 'Normal', 'trx-wcext' ) )
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'swatch_bg',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-pf-swatch',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'swatch_border',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-swatch',
			)
		);

		$this->add_responsive_control(
			'swatch_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-swatch' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'swatch_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-swatch',
			)
		);

		$this->add_responsive_control(
			'swatch_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-swatch' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_tab();

		// Hover
		$this->start_controls_tab(
			'swatch_tab_hover',
			array( 'label' => __( 'Hover', 'trx-wcext' ) )
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'swatch_bg_hover',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-pf-item:hover .trx-wcext-pf-swatch, {{WRAPPER}} .trx-wcext-pf-inline-item:hover .trx-wcext-pf-swatch',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'swatch_border_hover',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-item:hover .trx-wcext-pf-swatch, {{WRAPPER}} .trx-wcext-pf-inline-item:hover .trx-wcext-pf-swatch',
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'swatch_shadow_hover',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-item:hover .trx-wcext-pf-swatch, {{WRAPPER}} .trx-wcext-pf-inline-item:hover .trx-wcext-pf-swatch',
			)
		);

		$this->end_controls_tab();

		// Active
		$this->start_controls_tab(
			'swatch_tab_active',
			array( 'label' => __( 'Active', 'trx-wcext' ) )
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'swatch_bg_active',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-pf-item.trx-wcext-pf-active .trx-wcext-pf-swatch, {{WRAPPER}} .trx-wcext-pf-inline-item.trx-wcext-pf-active .trx-wcext-pf-swatch',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'swatch_border_active',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-item.trx-wcext-pf-active .trx-wcext-pf-swatch, {{WRAPPER}} .trx-wcext-pf-inline-item.trx-wcext-pf-active .trx-wcext-pf-swatch',
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'swatch_shadow_active',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-item.trx-wcext-pf-active .trx-wcext-pf-swatch, {{WRAPPER}} .trx-wcext-pf-inline-item.trx-wcext-pf-active .trx-wcext-pf-swatch',
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}


	/**
	 * Register style controls for the inlineitems.
	 */
	protected function register_style_inline_items_controls() {

		// Style > Inline Items
		$this->start_controls_section(
			'style_inline',
			array(
				'label'     => __( 'Inline Items', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'display_type' => 'inline',
				),
			)
		);

		$this->add_responsive_control(
			'inline_items_gap',
			array(
				'label'      => __( 'Gaps', 'trx-wcext' ),
				'type'       => Controls_Manager::GAPS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 50, 'step' => 1 ),
					'em' => array( 'min' => 0, 'max' => 5, 'step' => 0.1 ),
					'rem' => array( 'min' => 0, 'max' => 5, 'step' => 0.1 ),
				),
				'validators' => [
					'Number' => [
						'min' => 0,
					],
				],
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-inline-items' => 'gap: {{ROW}}{{UNIT}} {{COLUMN}}{{UNIT}};',
				)
			)
		);

		$this->start_controls_tabs( 'inline_state_tabs' );

		// Normal
		$this->start_controls_tab(
			'inline_tab_normal',
			array( 'label' => __( 'Normal', 'trx-wcext' ) )
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'inline_typography',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-inline-item',
			)
		);

		$this->add_control(
			'inline_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-inline-item' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'inline_bg_color',
			array(
				'label'     => __( 'Background', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-inline-item' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'inline_border',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-inline-item',
			)
		);

		$this->end_controls_tab();

		// Hover
		$this->start_controls_tab(
			'inline_tab_hover',
			array( 'label' => __( 'Hover', 'trx-wcext' ) )
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'inline_typography_hover',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-inline-item:hover',
			)
		);

		$this->add_control(
			'inline_color_hover',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-inline-item:hover' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'inline_bg_color_hover',
			array(
				'label'     => __( 'Background', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-inline-item:hover' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'inline_border_hover',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-inline-item:hover',
			)
		);

		$this->end_controls_tab();

		// Active
		$this->start_controls_tab(
			'inline_tab_active',
			array( 'label' => __( 'Active', 'trx-wcext' ) )
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'inline_typography_active',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-inline-item.trx-wcext-pf-active',
			)
		);

		$this->add_control(
			'inline_color_active',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-inline-item.trx-wcext-pf-active' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'inline_bg_active',
			array(
				'label'     => __( 'Background', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-inline-item.trx-wcext-pf-active' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'inline_border_active',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-inline-item.trx-wcext-pf-active',
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_responsive_control(
			'inline_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-inline-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
				'separator'  => 'before',
			)
		);

		$this->add_responsive_control(
			'inline_padding',
			array(
				'label'      => __( 'Item Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-inline-item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'inline_width',
			array(
				'label'     => __( 'Width', 'trx-wcext' ),
				'type'      => Controls_Manager::SLIDER,
				'default'   => array( 'size' => '', 'unit' => '%' ),
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-inline-item' => 'flex-basis: {{SIZE}}%;',
				),
			)
		);

		$this->end_controls_section();
	}


	/**
	 * Get WooCommerce attribute options for the select control.
	 *
	 * @return array  taxonomy_name => label.
	 */
	private function get_attribute_options() {
		$options = array(
			'' => __( '— Select Attribute —', 'trx-wcext' ),
		);

		$attribute_taxonomies = wc_get_attribute_taxonomies();
		if ( ! empty( $attribute_taxonomies ) ) {
			foreach ( $attribute_taxonomies as $tax ) {
				// Skip attributes for which the "Use as a filter" flag is turned off.
				if ( ! UseAsFilter::is_attribute_used_as_filter( $tax->attribute_name ) ) {
					continue;
				}
				$taxonomy = wc_attribute_taxonomy_name( $tax->attribute_name );
				$options[ $taxonomy ] = $tax->attribute_label ? $tax->attribute_label : $tax->attribute_name;
			}
		}

		return $options;
	}


	/**
	 * Get attribute terms to display based on widget settings.
	 *
	 * @param array  $settings  Widget settings.
	 * @param string $taxonomy  Attribute taxonomy name.
	 * @return array  Array of WP_Term objects.
	 */
	private function get_attribute_terms( $settings, $taxonomy ) {
		if ( empty( $taxonomy ) || ! taxonomy_exists( $taxonomy ) ) {
			return array();
		}

		$args = array(
			'taxonomy'   => $taxonomy,
			'hide_empty' => ! empty( $settings['hide_empty'] ) && 'yes' === $settings['hide_empty'],
			'orderby'    => ! empty( $settings['orderby'] ) ? $settings['orderby'] : 'name',
			'order'      => ! empty( $settings['order'] ) ? $settings['order'] : 'ASC',
		);

		$source = ! empty( $settings['source'] ) ? $settings['source'] : 'all';

		if ( 'custom' === $source && ! empty( $settings['custom_terms'] ) ) {
			$slugs = array_map( 'trim', explode( ',', $settings['custom_terms'] ) );
			$args['slug']       = $slugs;
			$args['hide_empty'] = false;
		}

		$terms = get_terms( $args );

		if ( is_wp_error( $terms ) ) {
			return array();
		}

		return $terms;
	}


	/**
	 * Get the attribute type for a taxonomy (color, image, button, select).
	 *
	 * @param string $taxonomy  Taxonomy slug (e.g. 'pa_color').
	 * @return string  Attribute type.
	 */
	private function get_attribute_type( $taxonomy ) {
		$attribute_name = wc_attribute_taxonomy_slug( $taxonomy );
		$taxonomies     = wc_get_attribute_taxonomies();
		foreach ( $taxonomies as $tax ) {
			if ( $tax->attribute_name === $attribute_name ) {
				return $tax->attribute_type;
			}
		}
		return 'select';
	}


	/**
	 * Get the attribute label for a taxonomy.
	 *
	 * @param string $taxonomy  Taxonomy slug (e.g. 'pa_color').
	 * @return string  Attribute label.
	 */
	private function get_attribute_label( $taxonomy ) {
		$attribute_name = wc_attribute_taxonomy_slug( $taxonomy );
		$taxonomies     = wc_get_attribute_taxonomies();
		foreach ( $taxonomies as $tax ) {
			if ( $tax->attribute_name === $attribute_name ) {
				return $tax->attribute_label ? $tax->attribute_label : $tax->attribute_name;
			}
		}
		return '';
	}


	/**
	 * Render the widget output.
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();

		$taxonomy = ! empty( $settings['attribute'] ) ? $settings['attribute'] : '';
		if ( empty( $taxonomy ) ) {
			if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
				echo '<div class="trx-wcext-pf-widget trx-wcext-pf-attribute">';
				echo '<p style="padding:20px;text-align:center;color:#999;">' . esc_html__( 'Please select an attribute in the widget settings.', 'trx-wcext' ) . '</p>';
				echo '</div>';
			}
			return;
		}

		do_action( 'trx_wcext_action/load_scripts', 'product-filter-attribute' );

		$terms        = $this->get_attribute_terms( $settings, $taxonomy );
		$terms        = $this->apply_editor_items_limit( $terms, $settings );
		$display_type = ! empty( $settings['display_type'] ) ? $settings['display_type'] : 'list';
		$show_count   = ! empty( $settings['show_count'] ) && 'yes' === $settings['show_count'];
		$show_swatch  = ! empty( $settings['swatch_display'] ) && 'yes' === $settings['swatch_display'];
		$swatch_shape = ! empty( $settings['swatch_shape'] ) ? $settings['swatch_shape'] : 'circle';
		$attr_type    = $this->get_attribute_type( $taxonomy );

		// Calculate accurate product counts per term. When the request carries a
		// filter context (category archive and/or pf_* params), use the shared
		// AJAX counting pipeline so the initial render matches the AJAX updates;
		// otherwise fall back to the cached global counts.
		if ( $show_count ) {
			$filter_counts = $this->get_request_filter_counts();
			if ( null !== $filter_counts ) {
				$counts = ! empty( $filter_counts['attributes'][ $taxonomy ] ) ? $filter_counts['attributes'][ $taxonomy ] : array();
			} else {
			$counts = $this->calculate_attribute_counts( $terms, $taxonomy );
			}
			foreach ( $terms as $term ) {
				$term->count = isset( $counts[ $term->slug ] ) ? $counts[ $term->slug ] : 0;
			}
			// "Hide Empty": render zero-count items hidden (they stay in the DOM
			// so a later AJAX counts update can reveal them again).
			$this->mark_terms_hide_if_empty( $terms, $settings );
		}

		// Use attribute label as title if widget title is empty
		$widget_title = ! empty( $settings['widget_title'] ) ? $settings['widget_title'] : '';	// $this->get_attribute_label( $taxonomy );
		$title_settings = $settings;
		$title_settings['widget_title'] = $widget_title;

		$extra_data = array(
			'trx-wcext-attribute' => $taxonomy,
		);

		$this->render_filter_wrapper_start( $settings, $extra_data );

		$this->render_widget_title( $title_settings );

		$this->render_widget_items_filter( $settings, count( $terms ) );

		if ( 'inline' === $display_type ) {
			$this->render_inline( $terms, $show_count, $show_swatch, $attr_type, $swatch_shape, $taxonomy );
		} else {
			$this->render_list( $terms, $show_count, $show_swatch, $attr_type, $swatch_shape, $taxonomy );
		}

		$this->render_filter_wrapper_end();
	}


	/**
	 * Render attribute list (multi-select with checkboxes).
	 *
	 * @param array  $terms         Array of WP_Term objects.
	 * @param bool   $show_count    Whether to show product count.
	 * @param bool   $show_swatch   Whether to show swatch preview.
	 * @param string $attr_type     Attribute type (color, image, button, select).
	 * @param string $swatch_shape  Swatch shape (circle, square, rounded).
	 * @param string $taxonomy      Taxonomy name.
	 */
	private function render_list( $terms, $show_count, $show_swatch, $attr_type, $swatch_shape, $taxonomy ) {
		echo '<div class="trx-wcext-pf-items">';

		foreach ( $terms as $term ) {
			echo '<div class="trx-wcext-pf-item' . esc_attr( $this->get_item_hidden_class( $term ) ) . '" role="button" tabindex="0" data-value="' . esc_attr( $term->slug ) . '" data-attribute="' . esc_attr( $taxonomy ) . '">';

			echo '<span class="trx-wcext-pf-check"></span>';

			if ( $show_swatch && $this->is_swatch_type( $attr_type ) ) {
				$this->render_swatch( $term, $attr_type, $swatch_shape );
				// Button swatch already displays the name, no need for a name inside label (but label should be showed to align counter)
//				if ( $show_count || Swatches::TYPE_BUTTON !== $attr_type ) {
					echo '<span class="trx-wcext-pf-item-label">' . esc_html( $term->name ) . '</span>';
//				}
			} else {
				echo '<span class="trx-wcext-pf-item-label">' . esc_html( $term->name ) . '</span>';
			}
			$this->render_count( $term->count, $show_count );
			echo '</div>';
		}

		echo '</div>';
	}


	/**
	 * Render attribute inline (horizontal swatches).
	 *
	 * @param array  $terms         Array of WP_Term objects.
	 * @param bool   $show_count    Whether to show product count.
	 * @param bool   $show_swatch   Whether to show swatch preview.
	 * @param string $attr_type     Attribute type (color, image, button, select).
	 * @param string $swatch_shape  Swatch shape (circle, square, rounded).
	 * @param string $taxonomy      Taxonomy name.
	 */
	private function render_inline( $terms, $show_count, $show_swatch, $attr_type, $swatch_shape, $taxonomy ) {
		echo '<div class="trx-wcext-pf-inline-items">';

		foreach ( $terms as $term ) {
			$title_attr = $term->name;
			if ( $show_count ) {
				$title_attr .= ' (' . $term->count . ')';
			}

			echo '<span class="trx-wcext-pf-inline-item' . esc_attr( $this->get_item_hidden_class( $term ) ) . '" role="button" tabindex="0" data-value="' . esc_attr( $term->slug ) . '" data-attribute="' . esc_attr( $taxonomy ) . '" title="' . esc_attr( $title_attr ) . '">';

			if ( $show_swatch && $this->is_swatch_type( $attr_type ) ) {
				$this->render_swatch( $term, $attr_type, $swatch_shape );
			}

			echo '<span class="trx-wcext-pf-inline-label">' . esc_html( $term->name ) . '</span>';

			if ( $show_count ) {
				$count_mask    = $this->get_settings_for_display( 'count_mask' );
				$count_mask    = ! empty( $count_mask ) ? $count_mask : '%d';
				$count_display = ( '%d' === $count_mask ) ? $term->count : str_replace( '%d', $term->count, $count_mask );
				echo '<span class="trx-wcext-pf-count" data-count="' . esc_attr( $term->count ) . '">' . esc_html( $count_display ) . '</span>';
			}

			echo '</span>';
		}

		echo '</div>';
	}


	/**
	 * Render a swatch element for a term.
	 *
	 * @param \WP_Term $term         Term object.
	 * @param string   $attr_type    Attribute type.
	 * @param string   $swatch_shape Swatch shape.
	 */
	private function render_swatch( $term, $attr_type, $swatch_shape ) {
		$shape_class = 'trx-wcext-pf-swatch-' . esc_attr( $swatch_shape );

		switch ( $attr_type ) {
			case Swatches::TYPE_COLOR:
				$color = get_term_meta( $term->term_id, 'value', true );
				echo '<span class="trx-wcext-pf-swatch trx-wcext-pf-swatch-color ' . esc_attr( $shape_class ) . '"'
					. ' title="' . esc_attr( $term->name ) . '">'
					. '<span class="trx-wcext-pf-swatch-inner"'
					. ' style="background-color:' . esc_attr( $color ? $color : $term->slug ) . ';"'
					. '></span>'
					. '</span>';
				break;

			case Swatches::TYPE_IMAGE:
				$image_id  = get_term_meta( $term->term_id, 'value', true );
				$image_url = (int)$image_id > 0 ? wp_get_attachment_image_url( $image_id, 'thumbnail' ) : $image_id;
				if ( $image_url ) {
					echo '<span class="trx-wcext-pf-swatch trx-wcext-pf-swatch-image ' . esc_attr( $shape_class ) . '"'
						. ' title="' . esc_attr( $term->name ) . '">'
						. '<span class="trx-wcext-pf-swatch-inner">'
						. '<img src="' . esc_url( $image_url ) . '" alt="' . esc_attr( $term->name ) . '" />'
						. '</span>'
						. '</span>';
				} else {
					echo '<span class="trx-wcext-pf-swatch trx-wcext-pf-swatch-image ' . esc_attr( $shape_class ) . '"'
						. ' title="' . esc_attr( $term->name ) . '">'
						. '<span class="trx-wcext-pf-swatch-inner">'
						. esc_html( $term->name )
						. '</span>'
						. '</span>';
				}
				break;

			case Swatches::TYPE_BUTTON:
				echo '<span class="trx-wcext-pf-swatch trx-wcext-pf-swatch-button ' . esc_attr( $shape_class ) . '"'
					. ' title="' . esc_attr( $term->name ) . '">'
					. '<span class="trx-wcext-pf-swatch-inner">'
					. esc_html( $term->name )
					. '</span>'
					. '</span>';
				break;
		}
	}


	/**
	 * Check if attribute type is a swatch type.
	 *
	 * @param string $attr_type  Attribute type.
	 * @return bool
	 */
	private function is_swatch_type( $attr_type ) {
		return in_array( $attr_type, array( Swatches::TYPE_COLOR, Swatches::TYPE_IMAGE, Swatches::TYPE_BUTTON ), true );
	}


	/**
	 * Calculate accurate product counts per attribute term.
	 *
	 * @param array  $terms     Array of WP_Term objects.
	 * @param string $taxonomy  Taxonomy name.
	 * @return array  Slug => count.
	 */
	private function calculate_attribute_counts( $terms, $taxonomy ) {
		global $wpdb;

		// Counts depend only on the catalog state (published products per term),
		// not on the current request, so one cache slot per taxonomy is enough.
		$cache_key = 'trx_wcext_fc_attr_counts_' . $taxonomy /* = ProductFilterHelper::CACHE_GROUP . suffix */;
		$cached    = get_transient( $cache_key );
		if ( is_array( $cached ) ) {
			return $cached;
		}

		// One grouped query instead of get_objects_in_term() per term (a query
		// per term + array_intersect against all product IDs in PHP — attribute
		// taxonomies can hold tens of thousands of terms). The joins replicate
		// the old semantics exactly: only published products are counted,
		// regardless of catalog visibility or current filters.
		$results = $wpdb->get_results( $wpdb->prepare(
			"SELECT t.slug, COUNT( DISTINCT tr.object_id ) AS cnt
			 FROM {$wpdb->term_relationships} tr
			 INNER JOIN {$wpdb->term_taxonomy} tt ON tt.term_taxonomy_id = tr.term_taxonomy_id
			 INNER JOIN {$wpdb->terms} t ON t.term_id = tt.term_id
			 INNER JOIN {$wpdb->posts} p ON p.ID = tr.object_id
			 WHERE tt.taxonomy = %s
			   AND p.post_type = 'product'
			   AND p.post_status = 'publish'
			 GROUP BY t.slug",
			$taxonomy
		) );

		$counts = array();
		if ( $results ) {
			foreach ( $results as $row ) {
				$counts[ $row->slug ] = (int) $row->cnt;
			}
		}

		set_transient( $cache_key, $counts, ProductFilterHelper::CACHE_EXPIRATION );

		return $counts;
	}
}
