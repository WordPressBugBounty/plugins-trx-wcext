<?php
namespace TrxWcext\Core\Modules\Widgets\SingleProductStock;

use TrxWcext\Core\Api\Elementor\SingleProductBaseWidget;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Typography;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

class SingleProductStockElementorWidget extends SingleProductBaseWidget {

	public function get_name() {
		return 'trx-wcext-single-product-stock';
	}

	public function get_title() {
		return __( 'Single Product Stock', 'trx-wcext' );
	}

	public function get_icon() {
		return 'eicon-product-stock trx-wcext-elementor-widget-icon';
	}

	public function get_keywords() {
		return [ 'product', 'stock', 'availability', 'inventory', 'woocommerce', 'single' ];
	}

	protected function register_controls() {
		// Content Tab
		$this->register_content_general_controls();

		// Style Tab
		$this->register_style_in_stock_controls();
		$this->register_style_out_of_stock_controls();
		$this->register_style_backorder_controls();
		$this->register_style_container_controls();
	}


	/*-----------------------------------------------------------------------------------*/
	/*	TAB CONTENT
	/*-----------------------------------------------------------------------------------*/

	protected function register_content_general_controls() {

		$this->start_controls_section(
			'content_section',
			array(
				'label' => __( 'General', 'trx-wcext' ),
			)
		);

		$this->register_preview_product_control();

		$this->add_responsive_control(
			'stock_alignment',
			array(
				'label'     => __( 'Alignment', 'trx-wcext' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => array(
					'left'   => array(
						'title' => __( 'Left', 'trx-wcext' ),
						'icon'  => 'eicon-text-align-left',
					),
					'center' => array(
						'title' => __( 'Center', 'trx-wcext' ),
						'icon'  => 'eicon-text-align-center',
					),
					'right'  => array(
						'title' => __( 'Right', 'trx-wcext' ),
						'icon'  => 'eicon-text-align-right',
					),
				),
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-stock' => 'text-align: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'show_icon',
			array(
				'label'        => __( 'Show Icon', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Show', 'trx-wcext' ),
				'label_off'    => __( 'Hide', 'trx-wcext' ),
				'return_value' => 'yes',
				'default'      => '',
			)
		);

		$this->end_controls_section();
	}


	/*-----------------------------------------------------------------------------------*/
	/*	TAB STYLE
	/*-----------------------------------------------------------------------------------*/

	protected function register_style_in_stock_controls() {

		$this->start_controls_section(
			'in_stock_style_section',
			array(
				'label' => __( 'In Stock', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'in_stock_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-stock .stock.in-stock',
			)
		);

		$this->add_control(
			'in_stock_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-stock .stock.in-stock' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'in_stock_icon_color',
			array(
				'label'     => __( 'Icon Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-stock .stock.in-stock .trx-wcext-stock-icon' => 'color: {{VALUE}};',
				),
				'condition' => array(
					'show_icon' => 'yes',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function register_style_out_of_stock_controls() {

		$this->start_controls_section(
			'out_of_stock_style_section',
			array(
				'label' => __( 'Out of Stock', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'out_of_stock_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-stock .stock.out-of-stock',
			)
		);

		$this->add_control(
			'out_of_stock_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-stock .stock.out-of-stock' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'out_of_stock_icon_color',
			array(
				'label'     => __( 'Icon Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-stock .stock.out-of-stock .trx-wcext-stock-icon' => 'color: {{VALUE}};',
				),
				'condition' => array(
					'show_icon' => 'yes',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function register_style_backorder_controls() {

		$this->start_controls_section(
			'backorder_style_section',
			array(
				'label' => __( 'On Backorder', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'backorder_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-stock .stock.available-on-backorder',
			)
		);

		$this->add_control(
			'backorder_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-stock .stock.available-on-backorder' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'backorder_icon_color',
			array(
				'label'     => __( 'Icon Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-stock .stock.available-on-backorder .trx-wcext-stock-icon' => 'color: {{VALUE}};',
				),
				'condition' => array(
					'show_icon' => 'yes',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function register_style_container_controls() {

		$this->start_controls_section(
			'container_style_section',
			array(
				'label' => __( 'Container', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'container_bg',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-stock',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'        => 'container_border',
				'label'       => __( 'Border', 'trx-wcext' ),
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => '{{WRAPPER}} .trx-wcext-single-product-stock',
			)
		);

		$this->add_responsive_control(
			'container_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-stock' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}; overflow: hidden;',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'container_box_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-stock',
			)
		);

		$this->add_responsive_control(
			'container_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-stock' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'container_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-stock' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}


	/*-----------------------------------------------------------------------------------*/
	/*	RENDER
	/*-----------------------------------------------------------------------------------*/

	protected function render_widget_content( $product ) {
		// Load scripts
		do_action( 'trx_wcext_action/load_scripts', 'single-product-stock' );

		$settings  = $this->get_settings_for_display();
		$show_icon = ! empty( $settings['show_icon'] ) && $settings['show_icon'] === 'yes';

		$availability = $product->get_availability();
		$stock_class  = ! empty( $availability['class'] ) ? $availability['class'] : 'in-stock';
		$stock_text   = ! empty( $availability['availability'] ) ? $availability['availability'] : '';

		if ( empty( $stock_text ) ) {
			return;
		}

		// Determine icon based on stock status
		$icon_html = '';
		if ( $show_icon ) {
			$icon_map = array(
				'in-stock'                => 'eicon-check-circle',
				'out-of-stock'            => 'eicon-close-circle',
				'available-on-backorder'  => 'eicon-clock',
			);
			$icon_class = isset( $icon_map[ $stock_class ] ) ? $icon_map[ $stock_class ] : 'eicon-info-circle';
			$icon_html  = '<span class="trx-wcext-stock-icon"><i class="' . esc_attr( $icon_class ) . '" aria-hidden="true"></i></span> ';
		}

		$this->add_render_attribute( 'wrapper', 'class', 'trx-wcext-single-product-stock' );
		?>
		<div <?php $this->print_render_attribute_string( 'wrapper' ); ?>>
			<p class="stock <?php echo esc_attr( $stock_class ); ?>">
				<?php echo wp_kses( $icon_html, 'trx-wcext-kses-content' ); ?>
				<?php echo esc_html( $stock_text ); ?>
			</p>
		</div>
		<?php
	}
}
