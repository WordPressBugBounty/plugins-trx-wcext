<?php
namespace TrxWcext\Core\Modules\Widgets\SingleProductBrand;

use TrxWcext\Core\Api\Elementor\SingleProductBaseWidget;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Typography;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

class SingleProductBrandElementorWidget extends SingleProductBaseWidget {

	/**
	 * Taxonomy used for product brands.
	 */
	const BRAND_TAXONOMY = 'product_brand';

	public function get_name() {
		return 'trx-wcext-single-product-brand';
	}

	public function get_title() {
		return __( 'Single Product Brand', 'trx-wcext' );
	}

	public function get_icon() {
		return 'eicon-product-info trx-wcext-elementor-widget-icon';
	}

	public function get_keywords() {
		return [ 'product', 'brand', 'manufacturer', 'taxonomy', 'woocommerce', 'single' ];
	}

	protected function register_controls() {
		// Content Tab
		$this->register_content_general_controls();

		// Style Tab
		$this->register_style_brand_controls();
		$this->register_style_brand_name_controls();
		$this->register_style_thumbnail_controls();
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

		$this->add_control(
			'show_thumbnail',
			array(
				'label'        => __( 'Show Thumbnail', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Yes', 'trx-wcext' ),
				'label_off'    => __( 'No', 'trx-wcext' ),
				'return_value' => 'yes',
				'default'      => '',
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
			'thumbnail_position',
			array(
				'label'                => __( 'Thumbnail Position', 'trx-wcext' ),
				'type'                 => Controls_Manager::CHOOSE,
				'options'              => array(
					'left'  => array(
						'title' => __( 'Left', 'trx-wcext' ),
						'icon'  => 'eicon-h-align-left',
					),
					'right' => array(
						'title' => __( 'Right', 'trx-wcext' ),
						'icon'  => 'eicon-h-align-right',
					),
				),
				'default'              => 'left',
				'toggle'               => false,
				'selectors_dictionary' => array(
					'left'  => 'row',
					'right' => 'row-reverse',
				),
				'selectors'            => array(
					'{{WRAPPER}} .trx-wcext-single-product-brand .trx-wcext-single-product-brand-item' => 'flex-direction: {{VALUE}};',
				),
				'condition'            => array(
					'show_thumbnail' => 'yes',
					'show_name'      => 'yes',
				),
			)
		);

		$this->add_responsive_control(
			'brand_alignment',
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
					'{{WRAPPER}} .trx-wcext-single-product-brand' => 'text-align: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'brand_items_gap',
			array(
				'label'      => __( 'Items Gap', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'range'      => array(
					'px'  => array( 'min' => 0, 'max' => 50 ),
					'em'  => array( 'min' => 0, 'max' => 5, 'step' => 0.1 ),
					'rem' => array( 'min' => 0, 'max' => 5, 'step' => 0.1 ),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 5,
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-brand' => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}


	/*-----------------------------------------------------------------------------------*/
	/*	TAB STYLE
	/*-----------------------------------------------------------------------------------*/

	protected function register_style_brand_controls() {

		$this->start_controls_section(
			'brand_style_section',
			array(
				'label' => __( 'Brand Item', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'brand_gap',
			array(
				'label'      => __( 'Gap', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-brand .trx-wcext-single-product-brand-item' => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'brand_bg_color',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-brand .trx-wcext-single-product-brand-item',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'brand_border',
				'label'    => __( 'Border', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-brand .trx-wcext-single-product-brand-item',
			)
		);

		$this->add_responsive_control(
			'brand_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-brand .trx-wcext-single-product-brand-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'brand_box_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-brand .trx-wcext-single-product-brand-item',
			)
		);

		$this->add_responsive_control(
			'brand_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-brand .trx-wcext-single-product-brand-item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function register_style_brand_name_controls() {

		$this->start_controls_section(
			'brand_name_style_section',
			array(
				'label' => __( 'Brand Name', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'show_name' => 'yes',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'      => 'brand_name_typography',
				'label'     => __( 'Typography', 'trx-wcext' ),
				'selector'  => '{{WRAPPER}} .trx-wcext-single-product-brand .trx-wcext-single-product-brand-name',
			)
		);

		$this->add_control(
			'brand_name_text_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-brand .trx-wcext-single-product-brand-name' => 'color: {{VALUE}};',
				),
				'condition' => array(
					'show_name' => 'yes',
				),
			)
		);

		$this->add_responsive_control(
			'brand_name_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-brand .trx-wcext-single-product-brand-item' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function register_style_thumbnail_controls() {

		$this->start_controls_section(
			'thumbnail_style_section',
			array(
				'label'     => __( 'Thumbnail', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'show_thumbnail' => 'yes',
				),
			)
		);

		$this->add_responsive_control(
			'thumbnail_width',
			array(
				'label'      => __( 'Width', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'range'      => array(
					'px'  => array( 'min' => 0, 'max' => 500 ),
					'%'   => array( 'min' => 0, 'max' => 100 ),
					'em'  => array( 'min' => 0, 'max' => 30, 'step' => 0.1 ),
					'rem' => array( 'min' => 0, 'max' => 30, 'step' => 0.1 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-brand .trx-wcext-single-product-brand-thumbnail' => 'width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'thumbnail_bg',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-brand .trx-wcext-single-product-brand-thumbnail',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'thumbnail_border',
				'label'    => __( 'Border', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-brand .trx-wcext-single-product-brand-thumbnail',
			)
		);

		$this->add_responsive_control(
			'thumbnail_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-brand .trx-wcext-single-product-brand-thumbnail' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'thumbnail_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-brand .trx-wcext-single-product-brand-thumbnail' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'thumbnail_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-brand .trx-wcext-single-product-brand-thumbnail' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-brand',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'        => 'container_border',
				'label'       => __( 'Border', 'trx-wcext' ),
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => '{{WRAPPER}} .trx-wcext-single-product-brand',
			)
		);

		$this->add_responsive_control(
			'container_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-brand' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}; overflow: hidden;',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'container_box_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-brand',
			)
		);

		$this->add_responsive_control(
			'container_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-brand' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .trx-wcext-single-product-brand' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
		do_action( 'trx_wcext_action/load_scripts', 'single-product-brand' );

		if ( ! taxonomy_exists( self::BRAND_TAXONOMY ) ) {
			return;
		}

		// Order by name so the widget, the product card and the per-brand tabs of the Brand
		// module list a product's brands in the same, deterministic order.
		$brands = wp_get_post_terms( $product->get_id(), self::BRAND_TAXONOMY, array(
			'orderby' => 'name',
			'order'   => 'ASC',
		) );
		if ( is_wp_error( $brands ) || empty( $brands ) ) {
			return;
		}

		$settings       = $this->get_settings_for_display();
		$show_thumbnail = ! empty( $settings['show_thumbnail'] ) && 'yes' === $settings['show_thumbnail'] && function_exists( 'wc_get_brand_thumbnail_url' );
		$show_name      = ! isset( $settings['show_name'] ) || 'yes' === $settings['show_name'];

		// Nothing to render if both parts are hidden.
		if ( ! $show_thumbnail && ! $show_name ) {
			return;
		}

		$this->add_render_attribute( 'wrapper', 'class', 'trx-wcext-single-product-brand' );
		?>
		<div <?php $this->print_render_attribute_string( 'wrapper' ); ?>>
			<?php
			foreach ( $brands as $brand ) :
				$thumb_url = $show_thumbnail ? wc_get_brand_thumbnail_url( $brand->term_id ) : '';
				?>
				<span class="trx-wcext-single-product-brand-item">
					<?php if ( $show_thumbnail && ! empty( $thumb_url ) ) : ?>
						<img class="trx-wcext-single-product-brand-thumbnail" src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php echo esc_attr( $brand->name ); ?>" />
					<?php endif; ?>
					<?php if ( $show_name ) : ?>
						<span class="trx-wcext-single-product-brand-name"><?php echo esc_html( $brand->name ); ?></span>
					<?php endif; ?>
				</span>
			<?php endforeach; ?>
		</div>
		<?php
	}
}
