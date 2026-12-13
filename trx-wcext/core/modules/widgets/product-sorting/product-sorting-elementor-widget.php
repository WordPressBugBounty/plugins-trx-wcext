<?php
namespace TrxWcext\Core\Modules\Widgets\ProductSorting;

use TrxWcext\Core\Api\Elementor\BaseFilterWidget;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ProductSortingElementorWidget extends BaseFilterWidget {

	/**
	 * Available sort options.
	 *
	 * @return array
	 */
	private function get_sort_options() {
		return array(
			'menu_order' => __( 'Default sorting', 'trx-wcext' ),
			'popularity' => __( 'Sort by popularity', 'trx-wcext' ),
			'rating'     => __( 'Sort by average rating', 'trx-wcext' ),
			'date'       => __( 'Sort by latest', 'trx-wcext' ),
			'price'      => __( 'Sort by price: low to high', 'trx-wcext' ),
			'price-desc' => __( 'Sort by price: high to low', 'trx-wcext' ),
		);
	}

	/**
	 * Get filter type identifier.
	 *
	 * @return string
	 */
	protected function get_filter_type() {
		return 'sorting';
	}


	/**
	 * Get widget name.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'trx-wcext-product-sorting';
	}


	/**
	 * Get widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return __( 'Product Grid Sorting', 'trx-wcext' );
	}


	/**
	 * Get widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-sort-amount-desc trx-wcext-elementor-widget-icon';
	}


	/**
	 * Get widget keywords.
	 *
	 * @return array
	 */
	public function get_keywords() {
		return array( 'product', 'sorting', 'order', 'filter', 'sort' );
	}


	/**
	 * Register widget controls.
	 */
	protected function register_controls() {

		// Content > General
		$this->register_content_general_controls();

		// Style > Title
		$this->register_style_title_controls();

		// Style > List Items
		$this->register_style_list_items_controls();

		 // Style > Dropdown
		 $this->register_style_dropdown_controls( '{{WRAPPER}} .trx-wcext-pf-sorting-select', 'style_dropdown', true );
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

		$this->register_title_controls( false );

		$this->add_control(
			'display_type',
			array(
				'label'   => __( 'Display Type', 'trx-wcext' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'dropdown',
				'options' => array(
					'dropdown' => __( 'Dropdown', 'trx-wcext' ),
					'list'     => __( 'List', 'trx-wcext' ),
				),
			)
		);

		$this->add_control(
			'heading_sort_options',
			array(
				'label'     => __( 'Sort Options', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		// Individual toggles for each sort option
		foreach ( $this->get_sort_options() as $key => $label ) {
			$this->add_control(
				'show_' . str_replace( '-', '_', $key ),
				array(
					'label'        => $label, // Already translated in get_sort_options().
					'type'         => Controls_Manager::SWITCHER,
					'label_on'     => __( 'Yes', 'trx-wcext' ),
					'label_off'    => __( 'No', 'trx-wcext' ),
					'return_value' => 'yes',
					'default'      => 'yes',
				)
			);
		}

		$this->add_control(
			'default_sorting',
			array(
				'label'     => __( 'Default Sorting', 'trx-wcext' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'menu_order',
				'options'   => $this->get_sort_options(),
				'separator' => 'before',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Register style controls for the list items.
	 */
	protected function register_style_list_items_controls() {

		// Style > Items (for list mode)
		$this->start_controls_section(
			'style_list',
			array(
				'label'     => __( 'List Items', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'display_type' => 'list',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'list_typography',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-item-label',
			)
		);

		$this->start_controls_tabs( 'list_color_tabs' );

		$this->start_controls_tab(
			'list_color_normal',
			array( 'label' => __( 'Normal', 'trx-wcext' ) )
		);

		$this->add_control(
			'list_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-item' => 'color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'list_color_hover',
			array( 'label' => __( 'Hover', 'trx-wcext' ) )
		);

		$this->add_control(
			'list_hover_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-item:hover' => 'color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'list_color_active',
			array( 'label' => __( 'Active', 'trx-wcext' ) )
		);

		$this->add_control(
			'list_active_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-item.trx-wcext-pf-active' => 'color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_responsive_control(
			'list_gap',
			array(
				'label'      => __( 'Gap', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 30, 'step' => 1 ),
					'em' => array( 'min' => 0, 'max' => 3, 'step' => 0.1 ),
					'rem' => array( 'min' => 0, 'max' => 3, 'step' => 0.1 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-items' => 'gap: {{SIZE}}{{UNIT}};',
				),
				'separator'  => 'before',
			)
		);

		$this->add_responsive_control(
			'list_padding',
			array(
				'label'      => __( 'Item Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}


	/**
	 * Get enabled sort options based on widget settings.
	 *
	 * @param array $settings  Widget settings.
	 * @return array  Key-value pairs of enabled options.
	 */
	private function get_enabled_options( $settings ) {
		$enabled = array();

		foreach ( $this->get_sort_options() as $key => $label ) {
			$setting_key = 'show_' . str_replace( '-', '_', $key );
			if ( ! empty( $settings[ $setting_key ] ) && 'yes' === $settings[ $setting_key ] ) {
				$enabled[ $key ] = $label;
			}
		}

		return $enabled;
	}


	/**
	 * Render the widget output.
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();

		do_action( 'trx_wcext_action/load_scripts', 'product-sorting' );

		$enabled_options = $this->get_enabled_options( $settings );

		if ( empty( $enabled_options ) ) {
			return;
		}

		$display_type    = $settings['display_type'];
		$default_sorting = $settings['default_sorting'];

		// Ensure default is among enabled options
		if ( ! isset( $enabled_options[ $default_sorting ] ) ) {
			$default_sorting = array_key_first( $enabled_options );
		}

		$this->render_filter_wrapper_start( $settings, $this->get_product_grid_id_data( $settings ) );

		$this->render_widget_title( $settings );

		if ( 'list' === $display_type ) {
			$this->render_list( $enabled_options, $default_sorting );
		} else {
			$this->render_dropdown( $enabled_options, $default_sorting );
		}

		$this->render_filter_wrapper_end();
	}


	/**
	 * Render sort dropdown.
	 *
	 * @param array  $options  Enabled sort options.
	 * @param string $default  Default selected key.
	 */
	private function render_dropdown( $options, $default ) {
		echo '<select class="trx-wcext-pf-sorting-select">';

		foreach ( $options as $key => $label ) {
			$selected = ( $key === $default ) ? ' selected' : '';
			printf(
				'<option value="%1$s"%2$s>%3$s</option>',
				esc_attr( $key ),
				esc_attr( $selected ),
				esc_html( $label )
			);
		}

		echo '</select>';
	}


	/**
	 * Render sort list.
	 *
	 * @param array  $options  Enabled sort options.
	 * @param string $default  Default selected key.
	 */
	private function render_list( $options, $default ) {
		echo '<div class="trx-wcext-pf-items">';

		foreach ( $options as $key => $label ) {
			$active_class = ( $key === $default ) ? ' trx-wcext-pf-active' : '';
			echo '<div class="trx-wcext-pf-item' . esc_attr( $active_class ) . '" data-value="' . esc_attr( $key ) . '">';
			echo '<span class="trx-wcext-pf-check trx-wcext-pf-check-radio"></span>';
			echo '<span class="trx-wcext-pf-item-label">' . esc_html( $label ) . '</span>';
			echo '</div>';
		}

		echo '</div>';
	}
}
