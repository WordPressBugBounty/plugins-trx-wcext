<?php
namespace TrxWcext\Core\Modules\Widgets\ProductFilterTag;

use TrxWcext\Core\Api\Elementor\BaseFilterWidget;
use TrxWcext\Core\Modules\Widgets\ProductGrid\ProductFilterHelper;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ProductFilterTagElementorWidget extends BaseFilterWidget {

	/**
	 * Get filter type identifier.
	 *
	 * @return string
	 */
	protected function get_filter_type() {
		return 'tag';
	}


	/**
	 * Get widget name.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'trx-wcext-product-filter-tag';
	}


	/**
	 * Get widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return __( 'Product Grid Filter: Tag', 'trx-wcext' );
	}


	/**
	 * Get widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-tags trx-wcext-elementor-widget-icon';
	}


	/**
	 * Get widget keywords.
	 *
	 * @return array
	 */
	public function get_keywords() {
		return array( 'product', 'tag', 'filter', 'taxonomy', 'woocommerce' );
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

		// Style > Cloud
		$this->register_style_cloud_controls();

		// Style > Items
		// $this->register_style_items_controls( 'style_items', array(), array( 'items_gap' ) );

		// Style > Items Filter
		$this->register_style_items_filter_controls();

		// Style > Indicator (checkbox)
		$this->register_style_indicator_controls();

		// Style > Counter
		$this->register_style_counter_controls();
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
			'display_type',
			array(
				'label'   => __( 'Display Type', 'trx-wcext' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'list',
				'options' => array(
					'list'  => __( 'List', 'trx-wcext' ),
					'cloud' => __( 'Cloud', 'trx-wcext' ),
				),
			)
		);

		$this->register_limit_items_in_editor_control();

		$this->register_items_filter_controls();

		$this->add_control(
			'source',
			array(
				'label'   => __( 'Tags Source', 'trx-wcext' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'all',
				'options' => array(
					'all'    => __( 'All tags', 'trx-wcext' ),
					'custom' => __( 'Custom selection', 'trx-wcext' ),
				),
			)
		);

		$this->add_control(
			'custom_tags',
			array(
				'label'     => __( 'Select Tags', 'trx-wcext' ),
				'type'      => Controls_Manager::SELECT2,
				'multiple'  => true,
				'options'   => $this->get_product_tags_options(),
				'default'   => array(),
				'condition' => array(
					'source' => 'custom',
				),
			)
		);

		$this->add_control(
			'hide_empty',
			array(
				'label'        => __( 'Hide Empty Tags', 'trx-wcext' ),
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
	 * Register style 'Cloud' controls.
	 */
	protected function register_style_cloud_controls() {
		$this->start_controls_section(
			'style_cloud',
			array(
				'label'     => __( 'Cloud', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'display_type' => 'cloud',
				),
			)
		);

		$this->add_responsive_control(
			'cloud_min_font_size',
			array(
				'label'      => __( 'Min Font Size', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array( 'min' => 8, 'max' => 40 ),
					'em' => array( 'min' => 0.5, 'max' => 3, 'step' => 0.1 ),
					'rem' => array( 'min' => 0.5, 'max' => 3, 'step' => 0.1 ),
				),
				'default'    => array( 'size' => 12, 'unit' => 'px' ),
			)
		);

		$this->add_responsive_control(
			'cloud_max_font_size',
			array(
				'label'      => __( 'Max Font Size', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array( 'min' => 10, 'max' => 60 ),
					'em' => array( 'min' => 0.5, 'max' => 5, 'step' => 0.1 ),
					'rem' => array( 'min' => 0.5, 'max' => 5, 'step' => 0.1 ),
				),
				'default'    => array( 'size' => 24, 'unit' => 'px' ),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'cloud_typography',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-cloud-item',
			)
		);

		$this->start_controls_tabs( 'cloud_state_tabs' );

		// Normal
		$this->start_controls_tab(
			'cloud_tab_normal',
			array( 'label' => __( 'Normal', 'trx-wcext' ) )
		);

		$this->add_control(
			'cloud_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-cloud-item' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'cloud_bg_color',
			array(
				'label'     => __( 'Background', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-cloud-item' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'cloud_border',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-cloud-item',
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'cloud_box_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-cloud-item',
			)
		);

		$this->end_controls_tab();

		// Hover
		$this->start_controls_tab(
			'cloud_tab_hover',
			array( 'label' => __( 'Hover', 'trx-wcext' ) )
		);

		$this->add_control(
			'cloud_color_hover',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-cloud-item:hover' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'cloud_bg_color_hover',
			array(
				'label'     => __( 'Background', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-cloud-item:hover' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'cloud_border_hover',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-cloud-item:hover',
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'cloud_box_shadow_hover',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-cloud-item:hover',
			)
		);

		$this->end_controls_tab();

		// Selected
		$this->start_controls_tab(
			'cloud_tab_selected',
			array( 'label' => __( 'Selected', 'trx-wcext' ) )
		);

		$this->add_control(
			'cloud_color_active',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-cloud-item.trx-wcext-pf-active' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'cloud_bg_active',
			array(
				'label'     => __( 'Background', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-cloud-item.trx-wcext-pf-active' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'cloud_border_active',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-cloud-item.trx-wcext-pf-active',
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'cloud_box_shadow_active',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-cloud-item.trx-wcext-pf-active',
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_responsive_control(
			'cloud_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-cloud-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
				'separator'  => 'before',
			)
		);

		$this->add_responsive_control(
			'cloud_padding',
			array(
				'label'      => __( 'Item Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-cloud-item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'cloud_gap',
			array(
				'label'      => __( 'Gap', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 30 ),
				),
				'default'    => array( 'size' => 8, 'unit' => 'px' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-cloud' => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}


	/**
	 * Get product tags for the Select2 control.
	 *
	 * @return array  Slug => Name.
	 */
	private function get_product_tags_options() {
		$options = array();

		$terms = get_terms( array(
			'taxonomy'   => 'product_tag',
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
	 * Get tags to display based on widget settings.
	 *
	 * @param array $settings  Widget settings.
	 * @return array  Array of WP_Term objects.
	 */
	private function get_product_tags( $settings ) {
		$args = array(
			'taxonomy'   => 'product_tag',
			'hide_empty' => ! empty( $settings['hide_empty'] ) && 'yes' === $settings['hide_empty'],
			'orderby'    => ! empty( $settings['orderby'] ) ? $settings['orderby'] : 'name',
			'order'      => ! empty( $settings['order'] ) ? $settings['order'] : 'ASC',
		);

		$source = ! empty( $settings['source'] ) ? $settings['source'] : 'all';

		if ( 'custom' === $source && ! empty( $settings['custom_tags'] ) ) {
			$args['slug']       = $settings['custom_tags'];
			$args['hide_empty'] = false;
		}

		$terms = get_terms( $args );

		if ( is_wp_error( $terms ) ) {
			return array();
		}

		return $terms;
	}


	/**
	 * Render the widget output.
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();

		do_action( 'trx_wcext_action/load_scripts', 'product-filter-tag' );

		$tags         = $this->get_product_tags( $settings );
		$tags         = $this->apply_editor_items_limit( $tags, $settings );
		$display_type = ! empty( $settings['display_type'] ) ? $settings['display_type'] : 'list';
		$show_count   = ! empty( $settings['show_count'] ) && 'yes' === $settings['show_count'];

		// Calculate accurate product counts per tag. When the request carries a
		// filter context (category archive and/or pf_* params), use the shared
		// AJAX counting pipeline so the initial render matches the AJAX updates;
		// otherwise fall back to the cached global counts.
		if ( $show_count ) {
			$filter_counts = $this->get_request_filter_counts();
			if ( null !== $filter_counts ) {
				$counts = ! empty( $filter_counts['tags'] ) ? $filter_counts['tags'] : array();
			} else {
			$counts = $this->calculate_tag_counts( $tags );
			}
			foreach ( $tags as $term ) {
				$term->count = isset( $counts[ $term->slug ] ) ? $counts[ $term->slug ] : 0;
			}
			// "Hide Empty Tags": render zero-count items hidden (they stay in the
			// DOM so a later AJAX counts update can reveal them again).
			$this->mark_terms_hide_if_empty( $tags, $settings );
		}

		$this->render_filter_wrapper_start( $settings );

		$this->render_widget_title( $settings );

		$this->render_widget_items_filter( $settings, count( $tags ) );

		if ( 'cloud' === $display_type ) {
			$this->render_cloud( $tags, $show_count, $settings );
		} else {
			$this->render_list( $tags, $show_count );
		}

		$this->render_filter_wrapper_end();
	}


	/**
	 * Render tag list (multi-select with checkboxes).
	 *
	 * @param array $tags        Array of WP_Term objects.
	 * @param bool  $show_count  Whether to show product count.
	 */
	private function render_list( $tags, $show_count ) {
		echo '<div class="trx-wcext-pf-items">';

		foreach ( $tags as $term ) {
			echo '<div class="trx-wcext-pf-item' . esc_attr( $this->get_item_hidden_class( $term ) ) . '" role="button" tabindex="0" data-value="' . esc_attr( $term->slug ) . '">';
			echo '<span class="trx-wcext-pf-check"></span>';
			echo '<span class="trx-wcext-pf-item-label">' . esc_html( $term->name ) . '</span>';
			$this->render_count( $term->count, $show_count );
			echo '</div>';
		}

		echo '</div>';
	}


	/**
	 * Render tag cloud (sized by product count).
	 *
	 * @param array $tags        Array of WP_Term objects.
	 * @param bool  $show_count  Whether to show product count.
	 * @param array $settings    Widget settings.
	 */
	private function render_cloud( $tags, $show_count, $settings ) {
		if ( empty( $tags ) ) {
			return;
		}

		$min_size = ! empty( $settings['cloud_min_font_size']['size'] ) ? (float) $settings['cloud_min_font_size']['size'] : 12;
		$max_size = ! empty( $settings['cloud_max_font_size']['size'] ) ? (float) $settings['cloud_max_font_size']['size'] : 24;
		$unit     = ! empty( $settings['cloud_min_font_size']['unit'] ) ? $settings['cloud_min_font_size']['unit'] : 'px';

		// Find count range
		$counts   = wp_list_pluck( $tags, 'count' );
		$min_count = min( $counts );
		$max_count = max( $counts );
		$spread    = $max_count - $min_count;

		echo '<div class="trx-wcext-pf-cloud">';

		foreach ( $tags as $term ) {
			$size = $spread > 0
				? $min_size + ( ( $term->count - $min_count ) / $spread ) * ( $max_size - $min_size )
				: ( $min_size + $max_size ) / 2;

			$count_attr = $show_count ? ' title="' . esc_attr( $term->count ) . ' ' . esc_attr__( 'products', 'trx-wcext' ) . '"' : '';

			$count_html = '';
			if ( $show_count ) {
				$count_mask    = ! empty( $settings['count_mask'] ) ? $settings['count_mask'] : '%d';
				$count_display = ( '%d' === $count_mask ) ? $term->count : str_replace( '%d', $term->count, $count_mask );
				$count_html    = '<span class="trx-wcext-pf-count" data-count="' . esc_attr( $term->count ) . '">' . esc_html( $count_display ) . '</span>';
			}

			$item_html = sprintf(
				'<span class="trx-wcext-pf-cloud-item' . esc_attr( $this->get_item_hidden_class( $term ) ) . '" role="button" tabindex="0" data-value="%s" style="font-size: %s%s"%s>%s%s</span>',
				esc_attr( $term->slug ),
				esc_attr( round( $size, 1 ) ),
				esc_attr( $unit ),
				$count_attr,
				esc_html( $term->name ),
				$count_html
			);
			echo wp_kses( $item_html, 'trx-wcext-kses-content' );
		}

		echo '</div>';
	}


	/**
	 * Calculate accurate product counts per tag.
	 *
	 * @param array $tags  Array of WP_Term objects.
	 * @return array  Slug => count.
	 */
	private function calculate_tag_counts( $tags ) {
		global $wpdb;

		// Counts depend only on the catalog state (published products per tag),
		// not on the current request, so a single global cache slot is enough.
		$cache_key = 'trx_wcext_fc_tag_counts_global' /* = ProductFilterHelper::CACHE_GROUP . suffix */;
		$cached    = get_transient( $cache_key );
		if ( is_array( $cached ) ) {
			return $cached;
		}

		// One grouped query instead of get_objects_in_term() per tag term
		// (a query per term + array_intersect against all product IDs in PHP).
		// The joins replicate the old semantics exactly: only published products
		// are counted, regardless of catalog visibility or current filters.
		$results = $wpdb->get_results(
			"SELECT t.slug, COUNT( DISTINCT tr.object_id ) AS cnt
			 FROM {$wpdb->term_relationships} tr
			 INNER JOIN {$wpdb->term_taxonomy} tt ON tt.term_taxonomy_id = tr.term_taxonomy_id
			 INNER JOIN {$wpdb->terms} t ON t.term_id = tt.term_id
			 INNER JOIN {$wpdb->posts} p ON p.ID = tr.object_id
			 WHERE tt.taxonomy = 'product_tag'
			   AND p.post_type = 'product'
			   AND p.post_status = 'publish'
			 GROUP BY t.slug"
		);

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
