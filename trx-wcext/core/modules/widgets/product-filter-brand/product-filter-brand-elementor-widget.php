<?php
namespace TrxWcext\Core\Modules\Widgets\ProductFilterBrand;

use TrxWcext\Core\Api\Elementor\BaseFilterWidget;
use TrxWcext\Core\Modules\Widgets\ProductGrid\ProductFilterHelper;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ProductFilterBrandElementorWidget extends BaseFilterWidget {

	/**
	 * Taxonomy used for product brands.
	 */
	const BRAND_TAXONOMY = 'product_brand';


	/**
	 * Get filter type identifier.
	 *
	 * @return string
	 */
	protected function get_filter_type() {
		return 'brand';
	}


	/**
	 * Get widget name.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'trx-wcext-product-filter-brand';
	}


	/**
	 * Get widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return __( 'Product Grid Filter: Brand', 'trx-wcext' );
	}


	/**
	 * Get widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-product-info trx-wcext-elementor-widget-icon';
	}


	/**
	 * Get widget keywords.
	 *
	 * @return array
	 */
	public function get_keywords() {
		return array( 'product', 'brand', 'manufacturer', 'filter', 'taxonomy', 'woocommerce' );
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

		// Style > Thumbnails
		$this->register_style_thumbnails_controls();

		// Style > Brand Name
		$this->register_style_name_controls();

		// Style > Counter
		$this->register_style_counter_controls();
	}


	/**
	 * Register widget-specific general controls.
	 */
	protected function register_content_general_controls() {

		$this->start_controls_section(
			'section_general',
			array(
				'label' => __( 'General', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->register_title_controls();

		// The Brand module renames the taxonomy to the store's own entity (Author, Designer,
		// Manufacturer…). Only the placeholder follows it — a title typed by the user stays
		// exactly as it was typed. Without the module the literal default is used.
		$this->update_control(
			'widget_title',
			array(
				'placeholder' => (string) apply_filters( 'trx_wcext_filter/brand_label_plural', __( 'Brands', 'trx-wcext' ) ),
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
			'show_thumbnail',
			array(
				'label'        => __( 'Show Thumbnail', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Yes', 'trx-wcext' ),
				'label_off'    => __( 'No', 'trx-wcext' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'description'  => __( 'Display the brand thumbnail image, when available.', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'show_name',
			array(
				'label'        => __( 'Show Name', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Yes', 'trx-wcext' ),
				'label_off'    => __( 'No', 'trx-wcext' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'source',
			array(
				'label'   => __( 'Brands Source', 'trx-wcext' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'all',
				'options' => array(
					'all'    => __( 'All brands', 'trx-wcext' ),
					'custom' => __( 'Custom selection', 'trx-wcext' ),
				),
			)
		);

		$this->add_control(
			'custom_brands',
			array(
				'label'     => __( 'Select Brands', 'trx-wcext' ),
				'type'      => Controls_Manager::SELECT2,
				'multiple'  => true,
				'options'   => $this->get_brand_options(),
				'default'   => array(),
				'condition' => array(
					'source' => 'custom',
				),
			)
		);

		$this->add_control(
			'hide_empty',
			array(
				'label'        => __( 'Hide Empty Brands', 'trx-wcext' ),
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
	 * Register style controls for the inline items.
	 */
	protected function register_style_inline_items_controls() {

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

		$this->end_controls_section();
	}


	/**
	 * Register style controls for the brand thumbnails.
	 */
	protected function register_style_thumbnails_controls() {

		$this->start_controls_section(
			'style_thumbnails',
			array(
				'label'     => __( 'Thumbnails', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'show_thumbnail' => 'yes',
				),
			)
		);

		$this->add_responsive_control(
			'thumb_size',
			array(
				'label'      => __( 'Thumbnail Size', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array( 'min' => 16, 'max' => 200 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-brand-thumb' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'thumb_gaps',
			array(
				'label'      => __( 'Gaps', 'trx-wcext' ),
				'type'       => Controls_Manager::GAPS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'default'    => array(
					'unit' => 'px',
				),
				'range'      => array(
					'px'  => array( 'min' => 0, 'max' => 100 ),
					'em'  => array( 'min' => 0, 'max' => 10, 'step' => 0.1 ),
					'rem' => array( 'min' => 0, 'max' => 10, 'step' => 0.1 ),
				),
				'validators' => array(
					'Number' => array(
						'min' => 0,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-inline-items' => 'gap: {{ROW}}{{UNIT}} {{COLUMN}}{{UNIT}};',
				),
				'condition'  => array(
					'display_type' => 'inline',
				),
			)
		);

		$this->start_controls_tabs( 'thumb_state_tabs' );

		// Normal
		$this->start_controls_tab(
			'thumb_tab_normal',
			array( 'label' => __( 'Normal', 'trx-wcext' ) )
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'thumb_bg',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-pf-brand-thumb',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'thumb_border',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-brand-thumb',
			)
		);

		$this->add_responsive_control(
			'thumb_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-brand-thumb' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'thumb_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-brand-thumb',
			)
		);

		$this->add_responsive_control(
			'thumb_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-brand-thumb' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_tab();

		// Hover
		$this->start_controls_tab(
			'thumb_tab_hover',
			array( 'label' => __( 'Hover', 'trx-wcext' ) )
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'thumb_bg_hover',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-pf-item:hover .trx-wcext-pf-brand-thumb, {{WRAPPER}} .trx-wcext-pf-inline-item:hover .trx-wcext-pf-brand-thumb',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'thumb_border_hover',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-item:hover .trx-wcext-pf-brand-thumb, {{WRAPPER}} .trx-wcext-pf-inline-item:hover .trx-wcext-pf-brand-thumb',
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'thumb_shadow_hover',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-item:hover .trx-wcext-pf-brand-thumb, {{WRAPPER}} .trx-wcext-pf-inline-item:hover .trx-wcext-pf-brand-thumb',
			)
		);

		$this->end_controls_tab();

		// Active
		$this->start_controls_tab(
			'thumb_tab_active',
			array( 'label' => __( 'Active', 'trx-wcext' ) )
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'thumb_bg_active',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-pf-item.trx-wcext-pf-active .trx-wcext-pf-brand-thumb, {{WRAPPER}} .trx-wcext-pf-inline-item.trx-wcext-pf-active .trx-wcext-pf-brand-thumb',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'thumb_border_active',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-item.trx-wcext-pf-active .trx-wcext-pf-brand-thumb, {{WRAPPER}} .trx-wcext-pf-inline-item.trx-wcext-pf-active .trx-wcext-pf-brand-thumb',
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'thumb_shadow_active',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-item.trx-wcext-pf-active .trx-wcext-pf-brand-thumb, {{WRAPPER}} .trx-wcext-pf-inline-item.trx-wcext-pf-active .trx-wcext-pf-brand-thumb',
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}


	/**
	 * Register style controls for the brand name label.
	 */
	protected function register_style_name_controls() {

		$this->start_controls_section(
			'style_name',
			array(
				'label'     => __( 'Brand Name', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'show_name' => 'yes',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'name_typography',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-brand-name',
			)
		);

		$this->start_controls_tabs( 'name_state_tabs' );

		$this->start_controls_tab(
			'name_tab_normal',
			array( 'label' => __( 'Normal', 'trx-wcext' ) )
		);

		$this->add_control(
			'name_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-brand-name' => 'color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'name_tab_hover',
			array( 'label' => __( 'Hover', 'trx-wcext' ) )
		);

		$this->add_control(
			'name_color_hover',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-item:hover .trx-wcext-pf-brand-name, {{WRAPPER}} .trx-wcext-pf-inline-item:hover .trx-wcext-pf-brand-name' => 'color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'name_tab_active',
			array( 'label' => __( 'Active', 'trx-wcext' ) )
		);

		$this->add_control(
			'name_color_active',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-item.trx-wcext-pf-active .trx-wcext-pf-brand-name, {{WRAPPER}} .trx-wcext-pf-inline-item.trx-wcext-pf-active .trx-wcext-pf-brand-name' => 'color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}


	/**
	 * Get all brand terms for the Select2 control.
	 *
	 * @return array  slug => name.
	 */
	private function get_brand_options() {
		$options = array();

		if ( ! taxonomy_exists( self::BRAND_TAXONOMY ) ) {
			return $options;
		}

		$terms = get_terms( array(
			'taxonomy'   => self::BRAND_TAXONOMY,
			'hide_empty' => false,
			'orderby'    => 'name',
			'order'      => 'ASC',
		) );

		if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
			foreach ( $terms as $term ) {
				$options[ $term->slug ] = $term->name;
			}
		}

		return $options;
	}


	/**
	 * Get brand terms to display based on widget settings.
	 *
	 * @param array $settings  Widget settings.
	 * @return array  Array of WP_Term objects.
	 */
	private function get_brand_terms( $settings ) {
		if ( ! taxonomy_exists( self::BRAND_TAXONOMY ) ) {
			return array();
		}

		$args = array(
			'taxonomy'   => self::BRAND_TAXONOMY,
			'hide_empty' => ! empty( $settings['hide_empty'] ) && 'yes' === $settings['hide_empty'],
			'orderby'    => ! empty( $settings['orderby'] ) ? $settings['orderby'] : 'name',
			'order'      => ! empty( $settings['order'] ) ? $settings['order'] : 'ASC',
		);

		$source = ! empty( $settings['source'] ) ? $settings['source'] : 'all';

		if ( 'custom' === $source && ! empty( $settings['custom_brands'] ) ) {
			$args['slug']       = $settings['custom_brands'];
			$args['hide_empty'] = false;
		}

		$terms = get_terms( $args );

		if ( is_wp_error( $terms ) ) {
			return array();
		}

		return $terms;
	}


	/**
	 * Calculate accurate product counts per brand term.
	 *
	 * @param array $brands  Array of WP_Term objects.
	 * @return array  Slug => count.
	 */
	private function calculate_brand_counts( $brands ) {
		global $wpdb;

		// Counts depend only on the catalog state (published products per brand),
		// not on the current request, so a single global cache slot is enough.
		$cache_key = 'trx_wcext_fc_brand_counts_global' /* = ProductFilterHelper::CACHE_GROUP . suffix */;
		$cached    = get_transient( $cache_key );
		if ( is_array( $cached ) ) {
			return $cached;
		}

		// One grouped query instead of get_objects_in_term() per brand term
		// (a query per term + array_intersect against all product IDs in PHP).
		// The joins replicate the old semantics exactly: only published products
		// are counted, regardless of catalog visibility or current filters.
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
			self::BRAND_TAXONOMY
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


	/**
	 * Get the thumbnail URL for a brand term, when available.
	 *
	 * @param \WP_Term $term  Brand term.
	 * @return string  Thumbnail URL or empty string.
	 */
	private function get_brand_thumb_url( $term ) {
		if ( function_exists( 'wc_get_brand_thumbnail_url' ) ) {
			return wc_get_brand_thumbnail_url( $term->term_id );
		}
		return '';
	}


	/**
	 * Render the widget output.
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();

		if ( ! taxonomy_exists( self::BRAND_TAXONOMY ) ) {
			if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
				echo '<div class="trx-wcext-pf-widget trx-wcext-pf-brand">';
				echo '<p style="padding:20px;text-align:center;color:#999;">' . esc_html__( 'Brands taxonomy is not available. Please ensure WooCommerce Brands is enabled.', 'trx-wcext' ) . '</p>';
				echo '</div>';
			}
			return;
		}

		do_action( 'trx_wcext_action/load_scripts', 'product-filter-brand' );

		$brands         = $this->get_brand_terms( $settings );
		$brands         = $this->apply_editor_items_limit( $brands, $settings );
		$display_type   = ! empty( $settings['display_type'] ) ? $settings['display_type'] : 'list';
		$show_count     = ! empty( $settings['show_count'] ) && 'yes' === $settings['show_count'];
		$show_thumbnail = ! empty( $settings['show_thumbnail'] ) && 'yes' === $settings['show_thumbnail'];
		$show_name      = ! empty( $settings['show_name'] ) && 'yes' === $settings['show_name'];

		// Calculate accurate product counts per term. When the request carries a
		// filter context (category archive and/or pf_* params), use the shared
		// AJAX counting pipeline so the initial render matches the AJAX updates;
		// otherwise fall back to the cached global counts.
		if ( $show_count && ! empty( $brands ) ) {
			$filter_counts = $this->get_request_filter_counts();
			if ( null !== $filter_counts ) {
				$counts = ! empty( $filter_counts['brands'] ) ? $filter_counts['brands'] : array();
			} else {
			$counts = $this->calculate_brand_counts( $brands );
			}
			foreach ( $brands as $term ) {
				$term->count = isset( $counts[ $term->slug ] ) ? $counts[ $term->slug ] : 0;
			}
			// "Hide Empty Brands": render zero-count items hidden (they stay in the
			// DOM so a later AJAX counts update can reveal them again).
			$this->mark_terms_hide_if_empty( $brands, $settings );
		}

		$this->render_filter_wrapper_start( $settings );

		$this->render_widget_title( $settings );

		$this->render_widget_items_filter( $settings, count( $brands ) );

		if ( 'inline' === $display_type ) {
			$this->render_inline( $brands, $show_count, $show_thumbnail, $show_name );
		} else {
			$this->render_list( $brands, $show_count, $show_thumbnail, $show_name );
		}

		$this->render_filter_wrapper_end();
	}


	/**
	 * Render brand list (multi-select with checkboxes).
	 *
	 * @param array  $brands           Array of WP_Term objects.
	 * @param bool   $show_count       Whether to show product count.
	 * @param bool   $show_thumbnail   Whether to render the thumbnail image.
	 * @param bool   $show_name        Whether to render the brand name.
	 */
	private function render_list( $brands, $show_count, $show_thumbnail, $show_name ) {
		echo '<div class="trx-wcext-pf-items">';

		foreach ( $brands as $term ) {
			echo '<div class="trx-wcext-pf-item' . esc_attr( $this->get_item_hidden_class( $term ) ) . '" role="button" tabindex="0" data-value="' . esc_attr( $term->slug ) . '" data-name="' . esc_attr( $term->name ) . '">';
			echo '<span class="trx-wcext-pf-check"></span>';
			$this->render_brand_thumb( $term, $show_thumbnail );
			if ( $show_name ) {
				echo '<span class="trx-wcext-pf-item-label trx-wcext-pf-brand-name">' . esc_html( $term->name ) . '</span>';
			}
			$this->render_count( $term->count, $show_count );
			echo '</div>';
		}

		echo '</div>';
	}


	/**
	 * Render brand list (horizontal inline cards).
	 *
	 * @param array  $brands           Array of WP_Term objects.
	 * @param bool   $show_count       Whether to show product count.
	 * @param bool   $show_thumbnail   Whether to render the thumbnail image.
	 * @param bool   $show_name        Whether to render the brand name.
	 */
	private function render_inline( $brands, $show_count, $show_thumbnail, $show_name ) {
		echo '<div class="trx-wcext-pf-inline-items">';

		foreach ( $brands as $term ) {
			$title_attr = $term->name;
			if ( $show_count ) {
				$title_attr .= ' (' . $term->count . ')';
			}

			echo '<span class="trx-wcext-pf-inline-item' . esc_attr( $this->get_item_hidden_class( $term ) ) . '" role="button" tabindex="0" data-value="' . esc_attr( $term->slug ) . '" data-name="' . esc_attr( $term->name ) . '" title="' . esc_attr( $title_attr ) . '">';

			$this->render_brand_thumb( $term, $show_thumbnail );

			if ( $show_name ) {
				echo '<span class="trx-wcext-pf-inline-label trx-wcext-pf-brand-name">' . esc_html( $term->name ) . '</span>';
			}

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
	 * Render the thumbnail wrapper for a brand term.
	 * If the brand has no image set, nothing is rendered (per design).
	 *
	 * @param \WP_Term $term            Brand term.
	 * @param bool     $show_thumbnail  Whether the widget setting is enabled.
	 */
	private function render_brand_thumb( $term, $show_thumbnail ) {
		if ( ! $show_thumbnail ) {
			return;
		}

		$url = $this->get_brand_thumb_url( $term );
		if ( empty( $url ) ) {
			return;
		}

		printf(
			'<span class="trx-wcext-pf-brand-thumb" title="%s"><img src="%s" alt="%s" /></span>',
			esc_attr( $term->name ),
			esc_url( $url ),
			esc_attr( $term->name )
		);
	}
}
