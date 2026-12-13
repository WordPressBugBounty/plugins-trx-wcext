<?php
namespace TrxWcext\Core\Modules\Widgets\ProductFilterStock;

use TrxWcext\Core\Api\Elementor\BaseFilterWidget;
use TrxWcext\Core\Modules\Widgets\ProductGrid\ProductFilterHelper;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ProductFilterStockElementorWidget extends BaseFilterWidget {

	/**
	 * Get filter type identifier.
	 *
	 * @return string
	 */
	protected function get_filter_type() {
		return 'stock';
	}


	/**
	 * Get widget name.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'trx-wcext-product-filter-stock';
	}


	/**
	 * Get widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return __( 'Product Grid Filter: Stock Status', 'trx-wcext' );
	}


	/**
	 * Get widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-check-circle trx-wcext-elementor-widget-icon';
	}


	/**
	 * Get widget keywords.
	 *
	 * @return array
	 */
	public function get_keywords() {
		return array( 'product', 'stock', 'filter', 'sale', 'backorder', 'in stock', 'woocommerce' );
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
		$this->register_style_items_controls(
			'style_items',
			array(
				'condition' => array(
					'display_type' => 'list',
				),
			),
			array( 'items_max_height' ) // Exclude items_max_height control for stock filter
		);

		// Style > Indicator (checkbox)
		$this->register_style_stock_indicator_controls();

		// Style > Indicator (switcher)
		$this->register_style_stock_switcher_controls();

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
					'list'   => __( 'List', 'trx-wcext' ),
					'inline' => __( 'Inline', 'trx-wcext' ),
				),
			)
		);

		$this->add_control(
			'indicator_type',
			array(
				'label'   => __( 'Indicator Type', 'trx-wcext' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'checkbox',
				'options' => array(
					'checkbox' => __( 'Checkbox', 'trx-wcext' ),
					'switcher' => __( 'Switcher', 'trx-wcext' ),
				),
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
			'heading_filter_options',
			array(
				'label'     => __( 'Filter Options', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'show_on_sale',
			array(
				'label'        => __( 'Show "On Sale"', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Yes', 'trx-wcext' ),
				'label_off'    => __( 'No', 'trx-wcext' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'on_sale_label',
			array(
				'label'     => __( '"On Sale" Label', 'trx-wcext' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => __( 'On Sale', 'trx-wcext' ),
				'condition' => array(
					'show_on_sale' => 'yes',
				),
			)
		);

		$this->add_control(
			'show_in_stock',
			array(
				'label'        => __( 'Show "In Stock"', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Yes', 'trx-wcext' ),
				'label_off'    => __( 'No', 'trx-wcext' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'in_stock_label',
			array(
				'label'     => __( '"In Stock" Label', 'trx-wcext' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => __( 'In Stock', 'trx-wcext' ),
				'condition' => array(
					'show_in_stock' => 'yes',
				),
			)
		);

		$this->add_control(
			'show_on_backorder',
			array(
				'label'        => __( 'Show "On Backorder"', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Yes', 'trx-wcext' ),
				'label_off'    => __( 'No', 'trx-wcext' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'on_backorder_label',
			array(
				'label'     => __( '"On Backorder" Label', 'trx-wcext' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => __( 'On Backorder', 'trx-wcext' ),
				'condition' => array(
					'show_on_backorder' => 'yes',
				),
			)
		);

		$this->end_controls_section();
	}


	/**
	 * Register style controls for indicator (checkbox).
	 */
	protected function register_style_stock_indicator_controls() {

		// Style > Checkbox
		$this->start_controls_section(
			'style_checkbox',
			array(
				'label'     => __( 'Checkbox', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'indicator_type' => 'checkbox',
				),
			)
		);

		$this->add_responsive_control(
			'checkbox_size',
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
			)
		);

		$this->add_responsive_control(
			'checkbox_mark_size',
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
			)
		);

		$this->add_responsive_control(
			'checkbox_gap',
			array(
				'label'      => __( 'Gap', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 20 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-stock-indicator-checkbox .trx-wcext-pf-item' => 'gap: {{SIZE}}{{UNIT}};',
				),
				'separator'  => 'before',
			)
		);

		$this->start_controls_tabs( 'checkbox_color_tabs' );

		$this->start_controls_tab(
			'checkbox_color_normal',
			array( 'label' => __( 'Normal', 'trx-wcext' ) )
		);

		$this->add_control(
			'checkbox_bg_color',
			array(
				'label'     => __( 'Background', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-check' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'checkbox_border_width',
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
			)
		);

		$this->add_control(
			'checkbox_border_color',
			array(
				'label'     => __( 'Border Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-check' => 'border-color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'checkbox_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-check' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .trx-wcext-pf-item.trx-wcext-pf-active .trx-wcext-pf-check::after' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'checkbox_color_active',
			array( 'label' => __( 'Active', 'trx-wcext' ) )
		);

		$this->add_control(
			'checkbox_active_border_color',
			array(
				'label'     => __( 'Border Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-item.trx-wcext-pf-active .trx-wcext-pf-check' => 'border-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'checkbox_active_bg_color',
			array(
				'label'     => __( 'Background', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-item.trx-wcext-pf-active .trx-wcext-pf-check' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'checkbox_mark_color',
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

		$this->end_controls_section();
	}


	/**
	 * Register style controls for indicator (switcher).
	 */
	protected function register_style_stock_switcher_controls() {

		// Style > Switcher
		$this->start_controls_section(
			'style_switcher',
			array(
				'label'     => __( 'Switcher', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'indicator_type' => 'switcher',
				),
			)
		);

		$this->add_responsive_control(
			'switcher_width',
			array(
				'label'      => __( 'Width', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array( 'min' => 24, 'max' => 80 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-switcher' => '--trx-wcext-pr-switcher-width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'switcher_height',
			array(
				'label'      => __( 'Height', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array( 'min' => 12, 'max' => 40 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-switcher' => '--trx-wcext-pr-switcher-height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'switcher_gap',
			array(
				'label'      => __( 'Gap', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 20 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-stock-indicator-switcher .trx-wcext-pf-item' => 'gap: {{SIZE}}{{UNIT}};',
				),
				'separator'  => 'before',
			)
		);

		$this->start_controls_tabs( 'switcher_color_tabs' );

		$this->start_controls_tab(
			'switcher_color_normal',
			array( 'label' => __( 'Normal', 'trx-wcext' ) )
		);

		$this->add_control(
			'switcher_bg_color',
			array(
				'label'     => __( 'Background', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-switcher' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'switcher_knob_color',
			array(
				'label'     => __( 'Knob Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-switcher:after' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'switcher_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 40 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-switcher' => 'border-radius: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .trx-wcext-pf-switcher:after' => 'border-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'switcher_color_active',
			array( 'label' => __( 'Active', 'trx-wcext' ) )
		);

		$this->add_control(
			'switcher_active_bg_color',
			array(
				'label'     => __( 'Background', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-item.trx-wcext-pf-active .trx-wcext-pf-switcher' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'switcher_active_knob_color',
			array(
				'label'     => __( 'Knob Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-item.trx-wcext-pf-active .trx-wcext-pf-switcher:after' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}


	/**
	 * Get stock status options configured by widget settings.
	 *
	 * @param array $settings  Widget settings.
	 * @return array  Array of stock status items.
	 */
	private function get_stock_options( $settings ) {
		$options = array();

		if ( ! empty( $settings['show_on_sale'] ) && 'yes' === $settings['show_on_sale'] ) {
			$options[] = array(
				'value' => 'onsale',
				'label' => ! empty( $settings['on_sale_label'] ) ? $settings['on_sale_label'] : __( 'On Sale', 'trx-wcext' ),
			);
		}

		if ( ! empty( $settings['show_in_stock'] ) && 'yes' === $settings['show_in_stock'] ) {
			$options[] = array(
				'value' => 'instock',
				'label' => ! empty( $settings['in_stock_label'] ) ? $settings['in_stock_label'] : __( 'In Stock', 'trx-wcext' ),
			);
		}

		if ( ! empty( $settings['show_on_backorder'] ) && 'yes' === $settings['show_on_backorder'] ) {
			$options[] = array(
				'value' => 'onbackorder',
				'label' => ! empty( $settings['on_backorder_label'] ) ? $settings['on_backorder_label'] : __( 'On Backorder', 'trx-wcext' ),
			);
		}

		return $options;
	}


	/**
	 * Calculate product counts for each stock status option.
	 *
	 * @return array  Value => count.
	 */
	private function calculate_stock_counts() {
		global $wpdb;

		// The counts span the whole catalog, so they are the same for every visitor —
		// cache them under the shared filter-counts prefix, invalidated by the
		// ProductFilterHelper hooks on product/term changes.
		$cache_key = 'trx_wcext_fc_stock_global' /* = ProductFilterHelper::CACHE_GROUP . suffix */;
		$cached    = get_transient( $cache_key );
		if ( is_array( $cached ) ) {
			return $cached;
		}

		$counts = array(
			'onsale'      => 0,
			'instock'     => 0,
			'onbackorder' => 0,
		);

		// One grouped query over the stock-status meta instead of hydrating a WC_Product
		// object per catalog item (which cost several queries per product).
		$results = $wpdb->get_results(
			"SELECT pm.meta_value AS stock_status, COUNT(*) AS cnt
			 FROM {$wpdb->postmeta} pm
			 INNER JOIN {$wpdb->posts} p ON p.ID = pm.post_id
			 WHERE pm.meta_key = '_stock_status'
			   AND p.post_type = 'product'
			   AND p.post_status = 'publish'
			 GROUP BY pm.meta_value"
		);

		if ( $results ) {
			foreach ( $results as $row ) {
				if ( isset( $counts[ $row->stock_status ] ) ) {
					$counts[ $row->stock_status ] = (int) $row->cnt;
				}
			}
		}

		// "On Sale": WC's own cached on-sale list (includes parents of on-sale variations,
		// matching the per-product is_on_sale() semantics), narrowed to published products.
		$sale_ids = wc_get_product_ids_on_sale();
		if ( ! empty( $sale_ids ) ) {
			$product_ids = get_posts( array(
				'post_type'      => 'product',
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'fields'         => 'ids',
				'no_found_rows'  => true,
			) );
			$counts['onsale'] = count( array_intersect( $product_ids, $sale_ids ) );
		}

		set_transient( $cache_key, $counts, ProductFilterHelper::CACHE_EXPIRATION );

		return $counts;
	}


	/**
	 * Render the widget output.
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();

		do_action( 'trx_wcext_action/load_scripts', 'product-filter-stock' );

		$options        = $this->get_stock_options( $settings );
		$display_type   = ! empty( $settings['display_type'] ) ? $settings['display_type'] : 'list';
		$indicator_type = ! empty( $settings['indicator_type'] ) ? $settings['indicator_type'] : 'checkbox';
		$show_count     = ! empty( $settings['show_count'] ) && 'yes' === $settings['show_count'];

		if ( empty( $options ) ) {
			return;
		}

		$counts = array();
		if ( $show_count ) {
			$counts = $this->calculate_stock_counts();
		}

		$this->render_filter_wrapper_start( $settings );

		$this->render_widget_title( $settings );

		$list_class = 'trx-wcext-pf-items';
		if ( 'inline' === $display_type ) {
			$list_class .= ' trx-wcext-pf-inline-items';
		}
		$list_class .= ' trx-wcext-pf-stock-indicator-' . esc_attr( $indicator_type );

		echo '<div class="' . esc_attr( $list_class ) . '">';

		foreach ( $options as $option ) {
			echo '<div class="trx-wcext-pf-item" role="button" tabindex="0" data-value="' . esc_attr( $option['value'] ) . '">';

			if ( 'switcher' === $indicator_type ) {
				echo '<span class="trx-wcext-pf-switcher"></span>';
			} else {
				echo '<span class="trx-wcext-pf-check"></span>';
			}

			echo '<span class="trx-wcext-pf-item-label">' . esc_html( $option['label'] ) . '</span>';

			if ( $show_count && isset( $counts[ $option['value'] ] ) ) {
				$this->render_count( $counts[ $option['value'] ], $show_count );
			}

			echo '</div>';
		}

		echo '</div>';

		$this->render_filter_wrapper_end();
	}
}
