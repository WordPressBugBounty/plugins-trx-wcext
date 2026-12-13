<?php
namespace TrxWcext\Core\Modules\Widgets\ProductShowing;

use TrxWcext\Core\Api\Elementor\BaseFilterWidget;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ProductShowingElementorWidget extends BaseFilterWidget {

	/**
	 * Get filter type identifier.
	 *
	 * @return string
	 */
	protected function get_filter_type() {
		return 'showing';
	}


	/**
	 * Get widget name.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'trx-wcext-product-showing';
	}


	/**
	 * Get widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return __( 'Product Grid Showing', 'trx-wcext' );
	}


	/**
	 * Get widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-info-circle-o trx-wcext-elementor-widget-icon';
	}


	/**
	 * Get widget keywords.
	 *
	 * @return array
	 */
	public function get_keywords() {
		return array( 'product', 'showing', 'results', 'count', 'info', 'filter' );
	}


	/**
	 * Register widget controls.
	 */
	protected function register_controls() {

		// Content > General
		$this->register_content_general_controls();

		// Style > Title
		$this->register_style_title_controls();

		// Style > Text
		$this->register_style_text_controls();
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

		$this->register_product_grid_id_control(
			array(
				'description' => __( 'Enter the CSS ID of the Product Grid whose results are described here (set it on the grid in Advanced &gt; CSS ID; Elementor’s own element ID works too). Leave empty to use the first grid on the page.', 'trx-wcext' ),
			)
		);

		$this->register_title_controls( false );

		$this->add_control(
			'showing_text',
			array(
				'label'       => __( 'Showing Text', 'trx-wcext' ),
				/* translators: %start, %end and %total are literal tokens replaced with numbers on the front end. */
				'description' => __( 'Use %start, %end, %total as placeholders. E.g.: Showing %start-%end of %total results', 'trx-wcext' ), // phpcs:ignore WordPress.WP.I18n.UnorderedPlaceholdersText -- literal tokens, not printf placeholders
				'type'        => Controls_Manager::TEXT,
				'default'     => 'Showing %start-%end of %total results',
				'label_block' => true,
			)
		);

		$this->end_controls_section();
	}


	/**
	 * Register style controls for the showing text.
	 */
	protected function register_style_text_controls() {

		// Style > Text
		$this->start_controls_section(
			'style_text',
			array(
				'label' => __( 'Text', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'text_typography',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-showing-text',
			)
		);

		$this->add_control(
			'text_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-showing-text' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'text_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-showing-text' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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

		do_action( 'trx_wcext_action/load_scripts', 'product-showing' );

		$showing_text = ! empty( $settings['showing_text'] ) ? $settings['showing_text'] : 'Showing %start-%end of %total results';

		$this->render_filter_wrapper_start( $settings, array_merge(
			array(
				'trx-wcext-showing-text' => $showing_text,
			),
			$this->get_product_grid_id_data( $settings )
		) );

		$this->render_widget_title( $settings );

		echo '<span class="trx-wcext-pf-showing-text"></span>';

		$this->render_filter_wrapper_end();
	}
}
