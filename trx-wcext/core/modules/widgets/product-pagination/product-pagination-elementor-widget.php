<?php
namespace TrxWcext\Core\Modules\Widgets\ProductPagination;

use TrxWcext\Core\Api\Elementor\BaseFilterWidget;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ProductPaginationElementorWidget extends BaseFilterWidget {

	/**
	 * Get filter type identifier.
	 *
	 * @return string
	 */
	protected function get_filter_type() {
		return 'pagination';
	}


	/**
	 * Get widget name.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'trx-wcext-product-pagination';
	}


	/**
	 * Get widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return __( 'Product Grid Pagination', 'trx-wcext' );
	}


	/**
	 * Get widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-post-navigation trx-wcext-elementor-widget-icon';
	}


	/**
	 * Get widget keywords.
	 *
	 * @return array
	 */
	public function get_keywords() {
		return array( 'product', 'pagination', 'pages', 'navigation', 'paging', 'filter' );
	}


	/**
	 * Register widget controls.
	 */
	protected function register_controls() {

		// Content > General
		$this->register_content_general_controls();

		// Style > Title
		$this->register_style_title_controls();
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
				'description' => __( 'Enter the CSS ID of the Product Grid whose pagination should be displayed here (set it on the grid in Advanced &gt; CSS ID; Elementor’s own element ID works too). Leave empty to auto-detect the first grid on the page.', 'trx-wcext' ),
			)
		);

		$this->register_title_controls( false );

		$this->end_controls_section();
	}


	/**
	 * Render the widget output.
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();

		do_action( 'trx_wcext_action/load_scripts', 'product-pagination' );

		$this->render_filter_wrapper_start( $settings, $this->get_product_grid_id_data( $settings ) );

		$this->render_widget_title( $settings );

		// Empty container — content will be moved here from the Product Grid by JS
		echo '<nav class="trx-wcext-pf-pagination-nav"></nav>';

		$this->render_filter_wrapper_end();
	}
}
