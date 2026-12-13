<?php
namespace TrxWcext\Core\Modules\Widgets\ProductFilterRating;

use TrxWcext\Core\Api\Elementor\BaseFilterWidget;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ProductFilterRatingElementorWidget extends BaseFilterWidget {

	/**
	 * Get filter type identifier.
	 *
	 * @return string
	 */
	protected function get_filter_type() {
		return 'rating';
	}


	/**
	 * Get widget name.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'trx-wcext-product-filter-rating';
	}


	/**
	 * Get widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return __( 'Product Grid Filter: Rating', 'trx-wcext' );
	}


	/**
	 * Get widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-rating trx-wcext-elementor-widget-icon';
	}


	/**
	 * Get widget keywords.
	 *
	 * @return array
	 */
	public function get_keywords() {
		return array( 'product', 'rating', 'filter', 'stars', 'review', 'woocommerce' );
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

		// Style > Stars
		$this->register_style_stars_controls();

		// Style > Label
		$this->register_style_label_controls();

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

		$this->add_control(
			'display_type',
			array(
				'label'        => __( 'Display Type', 'trx-wcext' ),
				'type'         => Controls_Manager::HIDDEN,
				'default'      => 'list', // Only 'list' is supported for rating filter
			)
		);

		$this->register_title_controls();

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
			'show_label',
			array(
				'label'        => __( 'Show Label', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Yes', 'trx-wcext' ),
				'label_off'    => __( 'No', 'trx-wcext' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'description'  => __( 'Show label next to stars when a rating is selected.', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'label_text',
			array(
				'label'     => __( 'Label Text', 'trx-wcext' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => __( '& up', 'trx-wcext' ),
				'condition' => array(
					'show_label' => 'yes',
				),
			)
		);

		$this->end_controls_section();
	}


	/**
	 * Register style controls for the stars.
	 */
	protected function register_style_stars_controls() {

		// Style > Stars
		$this->start_controls_section(
			'style_stars',
			array(
				'label' => __( 'Stars', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'stars_size',
			array(
				'label'      => __( 'Size', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array( 'min' => 8, 'max' => 60 ),
					'em' => array( 'min' => 0.5, 'max' => 5, 'step' => 0.1 ),
					'rem' => array( 'min' => 0.5, 'max' => 5, 'step' => 0.1 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-rating-stars' => 'font-size: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'stars_empty_color',
			array(
				'label'     => __( 'Empty Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-star' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'stars_hover_color',
			array(
				'label'     => __( 'Hover Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-rating-stars:hover .trx-wcext-pf-star' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'stars_filled_color',
			array(
				'label'     => __( 'Filled Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-star.trx-wcext-pf-star-active' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'stars_gap',
			array(
				'label'      => __( 'Gap Between Stars', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 15 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-rating-stars' => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'stars_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-rating-stars' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}


	/**
	 * Register style controls for the label.
	 */
	protected function register_style_label_controls() {

		// Style > Label
		$this->start_controls_section(
			'style_label',
			array(
				'label'     => __( 'Label', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'show_label' => 'yes',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'label_typography',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-rating-label',
			)
		);

		$this->add_control(
			'label_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-rating-label' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'label_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-rating-label' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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

		do_action( 'trx_wcext_action/load_scripts', 'product-filter-rating' );

		$show_label = ! empty( $settings['show_label'] ) && 'yes' === $settings['show_label'];
		$label_text = ! empty( $settings['label_text'] ) ? $settings['label_text'] : __( '& up', 'trx-wcext' );

		$this->render_filter_wrapper_start( $settings );

		$this->render_widget_title( $settings );

		// Single row of 5 clickable stars
		echo '<div class="trx-wcext-pf-rating-row">';
		echo '<span class="trx-wcext-pf-rating-stars">';
		for ( $i = 1; $i <= 5; $i++ ) {
			echo '<span class="trx-wcext-pf-star" role="button" tabindex="0" data-value="' . esc_attr( $i ) . '">&#9733;</span>';
		}
		echo '</span>';

		if ( $show_label ) {
			echo '<span class="trx-wcext-pf-rating-label" data-label-template="' . esc_attr( $label_text ) . '" style="display:none;"></span>';
		}

		echo '<span class="trx-wcext-pf-count" style="display:none;"></span>';

		echo '</div>';

		$this->render_filter_wrapper_end();
	}
}
