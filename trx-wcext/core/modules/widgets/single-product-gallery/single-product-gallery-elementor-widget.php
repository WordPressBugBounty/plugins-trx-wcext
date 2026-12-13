<?php
namespace TrxWcext\Core\Modules\Widgets\SingleProductGallery;

use TrxWcext\Plugin;
use TrxWcext\Core\Api\Elementor\SingleProductBaseWidget;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

class SingleProductGalleryElementorWidget extends SingleProductBaseWidget {

	public function get_name() {
		return 'trx-wcext-single-product-gallery';
	}

	public function get_title() {
		return __( 'Single Product Gallery', 'trx-wcext' );
	}

	public function get_icon() {
		return 'eicon-product-images trx-wcext-elementor-widget-icon';
	}

	public function get_keywords() {
		return [ 'product', 'gallery', 'images', 'photos', 'woocommerce', 'single' ];
	}

	public function get_script_depends() {
		return [ 'flexslider', 'zoom', 'photoswipe-ui-default', 'wc-single-product' ];
	}

	public function get_style_depends() {
		return [ 'photoswipe-default-skin' ];
	}

	protected function register_controls() {
		// Content Tab
		$this->register_content_general_controls();

		// Style Tab
		$this->register_style_main_image_controls();
		$this->register_style_thumbnails_controls();
		$this->register_style_carousel_arrows_controls();
		$this->register_style_lightbox_controls();
		$this->register_style_grid_images_controls();
		$this->register_style_grid_carousel_controls();
		$this->register_style_grid_pagination_controls();
		$this->register_style_grid_arrows_controls();
		$this->register_style_sale_badge_controls();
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
			'display_type',
			array(
				'label'   => __( 'Display Type', 'trx-wcext' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'thumbs-below',
				'options' => array(
					'thumbs-below' => __( 'Thumbs Below', 'trx-wcext' ),
					'thumbs-left'  => __( 'Thumbs Left', 'trx-wcext' ),
					'grid'         => __( 'Grid', 'trx-wcext' ),
				),
			)
		);

		$this->add_responsive_control(
			'thumbnails_columns',
			array(
				'label'      => __( 'Columns', 'trx-wcext' ),
				'description' => __( 'For "Thumbs Below" layout: number of thumbnail columns. For carousels: number of visible thumbnails.', 'trx-wcext' ),
				'type'      => Controls_Manager::NUMBER,
				'default'   => '',
				'min'       => 1,
				'max'       => 6,
				'step'      => 1,
				'render_type' => 'template',
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-gallery:not(.trx-wcext-single-product-gallery--layout-thumbs-left) .flex-control-thumbs' => 'grid-template-columns: repeat({{VALUE}}, minmax(0, 1fr));',
				),
				'condition'  => array(
					'display_type' => array( 'thumbs-below', 'thumbs-left' )
				),
			)
		);

		$this->add_responsive_control(
			'grid_columns',
			array(
				'label'     => __( 'Grid Columns', 'trx-wcext' ),
				'type'      => Controls_Manager::NUMBER,
				'default'   => 2,
				'min'       => 1,
				'max'       => 6,
				'step'      => 1,
				'condition' => array(
					'display_type' => 'grid',
				),
				// The value is also read by PHP (the item classes of the static grid and the
				// "slidesPerView" of the carousel), so it must not be treated as a pure style
				// control: Elementor keeps style controls out of the widget settings in the
				// frontend requests and the value would silently fall back to the default
				'render_type' => 'template',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-gallery--layout-grid .trx-wcext-single-product-gallery-grid' => 'grid-template-columns: repeat(min({{VALUE}}, var(--trx-wcext-gallery-grid-max-columns)), minmax(0, 1fr));',
				),
			)
		);

		$this->add_control(
			'thumb_size',
			array(
				'label'     => __( 'Thumb Size', 'trx-wcext' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'woocommerce_thumbnail',
				'options'   => ! $this->is_edit_mode() ? array() : Plugin::instance()->utils->get_list_thumbnail_sizes(),
				'condition' => array(
					'display_type' => 'grid',
				),
			)
		);

		$this->add_control(
			'grid_carousel',
			array(
				'label'        => __( 'Use Carousel', 'trx-wcext' ),
				'description'  => __( 'Render the grid as a Swiper carousel instead of a static grid.', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Yes', 'trx-wcext' ),
				'label_off'    => __( 'No', 'trx-wcext' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array(
					'display_type' => 'grid',
				),
			)
		);

		$this->add_control(
			'grid_show_arrows',
			array(
				'label'        => __( 'Show Arrows', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Yes', 'trx-wcext' ),
				'label_off'    => __( 'No', 'trx-wcext' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array(
					'display_type'  => 'grid',
					'grid_carousel' => 'yes',
				),
			)
		);

		$this->add_control(
			'grid_show_numbers',
			array(
				'label'        => __( 'Show Slide Numbers', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Yes', 'trx-wcext' ),
				'label_off'    => __( 'No', 'trx-wcext' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array(
					'display_type'  => 'grid',
					'grid_carousel' => 'yes',
				),
			)
		);

		$this->add_control(
			'grid_arrow_icon',
			array(
				'label'       => __( 'Arrow Icon', 'trx-wcext' ),
				'type'        => Controls_Manager::ICONS,
				'default'     => array(
					'value'   => 'fas fa-angle-right',
					'library' => 'fa-solid',
				),
				'recommended' => array(
					'fa-solid' => array(
						'angle-right',
						'angle-double-right',
						'chevron-right',
						'arrow-right',
						'long-arrow-alt-right',
						'caret-right',
					),
				),
				'condition'   => array(
					'display_type'     => 'grid',
					'grid_carousel'    => 'yes',
					'grid_show_arrows' => 'yes',
				),
			)
		);

		$this->add_control(
			'grid_arrow_icon_prev',
			array(
				'label'       => __( 'Arrow Icon (Prev)', 'trx-wcext' ),
				'description' => __( 'Leave empty to derive the previous arrow from the next one automatically.', 'trx-wcext' ),
				'type'        => Controls_Manager::ICONS,
				'default'     => array(
					'value'   => '',
					'library' => '',
				),
				'recommended' => array(
					'fa-solid' => array(
						'angle-left',
						'angle-double-left',
						'chevron-left',
						'arrow-left',
						'long-arrow-alt-left',
						'caret-left',
					),
				),
				'condition'   => array(
					'display_type'     => 'grid',
					'grid_carousel'    => 'yes',
					'grid_show_arrows' => 'yes',
				),
			)
		);

		$this->add_control(
			'over_image',
			array(
				'label'        => __( 'Over Image', 'trx-wcext' ),
				'description'  => __( 'Place the thumbnails block over the main image.', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Yes', 'trx-wcext' ),
				'label_off'    => __( 'No', 'trx-wcext' ),
				'return_value' => 'yes',
				'default'      => '',
				'condition'    => array(
					'display_type' => array( 'thumbs-below', 'thumbs-left' ),
				),
			)
		);

		$this->add_control(
			'thumbnails_carousel',
			array(
				'label'        => __( 'Use Carousel for Thumbnails', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Yes', 'trx-wcext' ),
				'label_off'    => __( 'No', 'trx-wcext' ),
				'return_value' => 'yes',
				'default'      => '',
				'condition'    => array(
					'display_type' => array( 'thumbs-below', 'thumbs-left' ),
				),
			)
		);

		$this->add_control(
			'sale_flash',
			array(
				'label'        => __( 'Sale Badge', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Show', 'trx-wcext' ),
				'label_off'    => __( 'Hide', 'trx-wcext' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'separator'    => 'before',
			)
		);

		$this->add_control(
			'lightbox_on',
			array(
				'label'        => __( 'Lightbox on Click', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Image', 'trx-wcext' ),
				'label_off'    => __( 'Icon', 'trx-wcext' ),
				'return_value' => 'image',
				'default'      => 'image',
				'prefix_class' => 'trx-wcext-gallery-lightbox-click-',
				'condition'    => array(
					'display_type' => array( 'thumbs-below', 'thumbs-left' ),
				),
			)
		);

		$this->add_control(
			'lightbox_icon',
			array(
				'label'     => __( 'Lightbox Icon', 'trx-wcext' ),
				'type'      => Controls_Manager::ICONS,
				'default'   => array(
					'value'   => 'fas fa-search-plus',
					'library' => 'fa-solid',
				),
				'condition' => array(
					'display_type' => array( 'thumbs-below', 'thumbs-left' ),
					'lightbox_on!' => 'image',
				),
			)
		);

		$this->end_controls_section();
	}


	/*-----------------------------------------------------------------------------------*/
	/*	TAB STYLE
	/*-----------------------------------------------------------------------------------*/

	protected function register_style_main_image_controls() {

		$this->start_controls_section(
			'main_image_style_section',
			array(
				'label'     => __( 'Main Image', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'display_type' => array( 'thumbs-below', 'thumbs-left' ),
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'main_image_border',
				'label'    => __( 'Border', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-gallery > .woocommerce-product-gallery > .flex-viewport',
			)
		);

		$this->add_responsive_control(
			'main_image_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-gallery > .woocommerce-product-gallery > .flex-viewport' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'main_image_spacing',
			array(
				'label'      => __( 'Spacing', 'trx-wcext' ),
				'description' => __( 'Space between the main image and thumbnails.', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 80,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-gallery' => '--trx-wcext-thumbs-spacing: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function register_style_thumbnails_controls() {

		$this->start_controls_section(
			'thumbnails_style_section',
			array(
				'label'     => __( 'Thumbnails', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'display_type' => array( 'thumbs-below', 'thumbs-left' ),
				),
			)
		);

		// Image Container decoration
		$this->add_control(
			'thumbnails_container_heading',
			array(
				'label'      => __( 'Thumbnails Container', 'trx-wcext' ),
				'type'       => Controls_Manager::HEADING,
				'separator'  => 'before',
			)
		);

		$this->add_responsive_control(
			'thumbnails_width',
			array(
				'label'       => __( 'Thumbnails Width', 'trx-wcext' ),
				'description' => __( 'Width of the thumbnails column for "Thumbs Left" layout, or thumbnail size in "Over Image" mode.', 'trx-wcext' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'range'       => array(
					'px' => array(
						'min' => 40,
						'max' => 300,
					),
				),
				'default'     => array(
					'size' => 110,
					'unit' => 'px',
				),
				'conditions'  => array(
					'relation' => 'or',
					'terms'    => array(
						array(
							'name'  => 'display_type',
							'value' => 'thumbs-left',
						),
						array(
							'name'  => 'over_image',
							'value' => 'yes',
						),
					),
				),
				'selectors'   => array(
					'{{WRAPPER}} .trx-wcext-single-product-gallery' => '--trx-wcext-thumbs-width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'thumbnails_gap',
			array(
				'label'      => __( 'Gap', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 40,
					),
				),
				'render_type' => 'template',
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-gallery .flex-control-thumbs' => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'over_image_edge_margin',
			array(
				'label'      => __( 'Edge Margin', 'trx-wcext' ),
				'description' => __( 'Space between thumbnails block and main image edges.', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 200,
					),
				),
				'default'    => array(
					'size' => 10,
					'unit' => 'px',
				),
				'condition'  => array(
					'over_image'   => 'yes',
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-gallery--over-image' => '--trx-wcext-over-edge-margin: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'thumbnails_container_bg',
				'label'    => __( 'Background', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-gallery .flex-control-thumbs'
							. ', {{WRAPPER}} .trx-wcext-single-product-gallery .trx-wcext-thumbs-carousel-wrap',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'thumbnails_container_border',
				'label'    => __( 'Border', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-gallery .flex-control-thumbs'
							. ', {{WRAPPER}} .trx-wcext-single-product-gallery .trx-wcext-thumbs-carousel-wrap',
			)
		);

		$this->add_responsive_control(
			'thumbnails_container_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-gallery .flex-control-thumbs'
					. ', {{WRAPPER}} .trx-wcext-single-product-gallery .trx-wcext-thumbs-carousel-wrap' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'thumbnails_container_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-gallery .flex-control-thumbs'
					. ', {{WRAPPER}} .trx-wcext-single-product-gallery .trx-wcext-thumbs-carousel-wrap' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'thumbnails_container_box_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-gallery .flex-control-thumbs'
							. ', {{WRAPPER}} .trx-wcext-single-product-gallery .trx-wcext-thumbs-carousel-wrap',
			)
		);

		// Image decoration
		$this->add_control(
			'thumbnails_image_heading',
			array(
				'label'      => __( 'Thumbnails', 'trx-wcext' ),
				'type'       => Controls_Manager::HEADING,
				'separator'  => 'before',
			)
		);

		$this->start_controls_tabs( 'thumbnails_style_tabs' );

		// Normal state
		$this->start_controls_tab(
			'thumbnails_style_tab_normal',
			array(
				'label' => __( 'Normal', 'trx-wcext' ),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'thumbnails_bg',
				'label'    => __( 'Background', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-gallery .flex-control-thumbs li img'
							. ', {{WRAPPER}} .trx-wcext-single-product-gallery .trx-wcext-thumbs-carousel-wrap img',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'thumbnails_border',
				'label'    => __( 'Border', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-gallery .flex-control-thumbs li img'
							. ', {{WRAPPER}} .trx-wcext-single-product-gallery .trx-wcext-thumbs-carousel-wrap img',
			)
		);

		$this->add_responsive_control(
			'thumbnails_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-gallery .flex-control-thumbs li img'
					. ', {{WRAPPER}} .trx-wcext-single-product-gallery .trx-wcext-thumbs-carousel-wrap img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'thumbnails_opacity',
			array(
				'label'   => __( 'Opacity', 'trx-wcext' ),
				'type'    => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'   => array(
					'px' => array(
						'min'  => 0,
						'max'  => 1,
						'step' => 0.01,
					),
				),
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-gallery .flex-control-thumbs li img'
					. ', {{WRAPPER}} .trx-wcext-single-product-gallery .trx-wcext-thumbs-carousel-wrap img' => 'opacity: {{SIZE}};',
				),
			)
		);

		$this->add_responsive_control(
			'thumbnails_image_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-gallery .flex-control-thumbs li img'
					. ', {{WRAPPER}} .trx-wcext-single-product-gallery .trx-wcext-thumbs-carousel-wrap img' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'thumbnails_box_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-gallery .flex-control-thumbs li img'
							. ', {{WRAPPER}} .trx-wcext-single-product-gallery .trx-wcext-thumbs-carousel-wrap img',
			)
		);

		$this->end_controls_tab();

		// Hover state
		$this->start_controls_tab(
			'thumbnails_style_tab_hover',
			array(
				'label' => __( 'Hover', 'trx-wcext' ),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'thumbnails_bg_hover',
				'label'    => __( 'Background', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-gallery .flex-control-thumbs li img:hover'
							. ', {{WRAPPER}} .trx-wcext-single-product-gallery .flex-control-thumbs li img.flex-active'
							. ', {{WRAPPER}} .trx-wcext-single-product-gallery .trx-wcext-thumbs-carousel-wrap img:hover'
							. ', {{WRAPPER}} .trx-wcext-single-product-gallery .trx-wcext-thumbs-carousel-wrap img.trx-wcext-thumb-active',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'thumbnails_border_hover',
				'label'    => __( 'Border', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-gallery .flex-control-thumbs li img:hover'
							. ', {{WRAPPER}} .trx-wcext-single-product-gallery .flex-control-thumbs li img.flex-active'
							. ', {{WRAPPER}} .trx-wcext-single-product-gallery .trx-wcext-thumbs-carousel-wrap img:hover'
							. ', {{WRAPPER}} .trx-wcext-single-product-gallery .trx-wcext-thumbs-carousel-wrap img.trx-wcext-thumb-active',
			)
		);

		$this->add_responsive_control(
			'thumbnails_opacity_hover',
			array(
				'label'   => __( 'Opacity', 'trx-wcext' ),
				'type'    => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'   => array(
					'px' => array(
						'min'  => 0,
						'max'  => 1,
						'step' => 0.01,
					),
				),
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-gallery .flex-control-thumbs li img:hover'
					. ', {{WRAPPER}} .trx-wcext-single-product-gallery .flex-control-thumbs li img.flex-active'
					. ', {{WRAPPER}} .trx-wcext-single-product-gallery .trx-wcext-thumbs-carousel-wrap img:hover'
					. ', {{WRAPPER}} .trx-wcext-single-product-gallery .trx-wcext-thumbs-carousel-wrap img.trx-wcext-thumb-active' => 'opacity: {{SIZE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'thumbnails_box_shadow_hover',
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-gallery .flex-control-thumbs li img:hover'
							. ', {{WRAPPER}} .trx-wcext-single-product-gallery .flex-control-thumbs li img.flex-active'
							. ', {{WRAPPER}} .trx-wcext-single-product-gallery .trx-wcext-thumbs-carousel-wrap img:hover'
							. ', {{WRAPPER}} .trx-wcext-single-product-gallery .trx-wcext-thumbs-carousel-wrap img.trx-wcext-thumb-active',
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	protected function register_style_carousel_arrows_controls() {

		$this->start_controls_section(
			'carousel_arrows_style_section',
			array(
				'label'     => __( 'Carousel Arrows', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'thumbnails_carousel' => 'yes',
					'display_type'        => array( 'thumbs-below', 'thumbs-left' ),
				),
			)
		);

		$this->add_control(
			'carousel_arrow_icon',
			array(
				'label'   => __( 'Arrow Icon', 'trx-wcext' ),
				'type'    => Controls_Manager::ICONS,
				'default' => array(
					'value'   => 'fas fa-angle-right',
					'library' => 'fa-solid',
				),
				'recommended' => array(
					'fa-solid' => array(
						'angle-right',
						'angle-double-right',
						'chevron-right',
						'arrow-right',
						'long-arrow-alt-right',
						'caret-right',
					),
				),
			)
		);

		$this->add_control(
			'carousel_arrow_icon_prev',
			array(
				'label'       => __( 'Arrow Icon (Prev)', 'trx-wcext' ),
				'description' => __( 'Leave empty to derive the previous arrow from the next one automatically.', 'trx-wcext' ),
				'type'        => Controls_Manager::ICONS,
				'default'     => array(
					'value'   => '',
					'library' => '',
				),
				'recommended' => array(
					'fa-solid' => array(
						'angle-left',
						'angle-double-left',
						'chevron-left',
						'arrow-left',
						'long-arrow-alt-left',
						'caret-left',
					),
				),
			)
		);

		$this->add_responsive_control(
			'carousel_arrows_position',
			array(
				'label'      => __( 'Position', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array(
						'min' => -100,
						'max' => 100,
					),
					'em' => array(
						'min' => -10,
						'max' => 10,
						'step' => 0.1,
					),
					'rem' => array(
						'min' => -10,
						'max' => 10,
						'step' => 0.1,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-gallery.trx-wcext-single-product-gallery--layout-thumbs-below .trx-wcext-thumbs-carousel-wrap .trx-wcext-arrow-prev' => 'left: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .trx-wcext-single-product-gallery.trx-wcext-single-product-gallery--layout-thumbs-below .trx-wcext-thumbs-carousel-wrap .trx-wcext-arrow-next' => 'right: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .trx-wcext-single-product-gallery.trx-wcext-single-product-gallery--layout-thumbs-left .trx-wcext-thumbs-carousel-wrap .trx-wcext-arrow-prev' => 'top: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .trx-wcext-single-product-gallery.trx-wcext-single-product-gallery--layout-thumbs-left .trx-wcext-thumbs-carousel-wrap .trx-wcext-arrow-next' => 'bottom: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'carousel_arrows_size',
			array(
				'label'      => __( 'Size', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-thumbs-carousel-wrap .trx-wcext-slider-arrow' => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .trx-wcext-thumbs-carousel-wrap .trx-wcext-slider-arrow svg' => 'height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->start_controls_tabs( 'carousel_arrows_tabs' );

		// Normal state
		$this->start_controls_tab(
			'carousel_arrows_tab_normal',
			array(
				'label' => __( 'Normal', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'carousel_arrows_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-thumbs-carousel-wrap .trx-wcext-slider-arrow' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'carousel_arrows_bg_color',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-thumbs-carousel-wrap .trx-wcext-slider-arrow' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'carousel_arrows_border',
				'selector' => '{{WRAPPER}} .trx-wcext-thumbs-carousel-wrap .trx-wcext-slider-arrow',
			)
		);

		$this->add_responsive_control(
			'carousel_arrows_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-thumbs-carousel-wrap .trx-wcext-slider-arrow' => 'border-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'carousel_arrows_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-thumbs-carousel-wrap .trx-wcext-slider-arrow' => 'padding: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_tab();

		// Hover state
		$this->start_controls_tab(
			'carousel_arrows_tab_hover',
			array(
				'label' => __( 'Hover', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'carousel_arrows_color_hover',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-thumbs-carousel-wrap .trx-wcext-slider-arrow:hover' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'carousel_arrows_bg_color_hover',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-thumbs-carousel-wrap .trx-wcext-slider-arrow:hover' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'carousel_arrows_border_hover',
				'selector' => '{{WRAPPER}} .trx-wcext-thumbs-carousel-wrap .trx-wcext-slider-arrow:hover',
			)
		);

		$this->add_responsive_control(
			'carousel_arrows_border_radius_hover',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-thumbs-carousel-wrap .trx-wcext-slider-arrow:hover' => 'border-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	protected function register_style_lightbox_controls() {

		$this->start_controls_section(
			'lightbox_style_section',
			array(
				'label'     => __( 'Lightbox Trigger', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'display_type' => array( 'thumbs-below', 'thumbs-left' ),
				),
			)
		);

		$this->add_responsive_control(
			'lightbox_icon_size',
			array(
				'label'      => __( 'Icon Size', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'range'      => array(
					'px' => array(
						'min' => 10,
						'max' => 80,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-gallery .woocommerce-product-gallery__trigger' => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .trx-wcext-single-product-gallery .woocommerce-product-gallery__trigger svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'lightbox_icon_offset',
			array(
				'label'      => __( 'Icon Offset', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'range'      => array(
					'px' => array(
						'min' => 10,
						'max' => 80,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-gallery .woocommerce-product-gallery__trigger' => 'top: {{SIZE}}{{UNIT}}; right: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->start_controls_tabs( 'lightbox_style_tabs' );

		// Normal state
		$this->start_controls_tab(
			'lightbox_style_tab_normal',
			array(
				'label' => __( 'Normal', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'lightbox_icon_color',
			array(
				'label'     => __( 'Icon Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-gallery .woocommerce-product-gallery__trigger' => 'color: {{VALUE}};',
					'{{WRAPPER}} .trx-wcext-single-product-gallery .woocommerce-product-gallery__trigger svg' => 'fill: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'lightbox_icon_bg_color',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-gallery .woocommerce-product-gallery__trigger' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_tab();

		// Hover state
		$this->start_controls_tab(
			'lightbox_style_tab_hover',
			array(
				'label' => __( 'Hover', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'lightbox_icon_color_hover',
			array(
				'label'     => __( 'Icon Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-gallery .woocommerce-product-gallery__trigger:hover' => 'color: {{VALUE}};',
					'{{WRAPPER}} .trx-wcext-single-product-gallery .woocommerce-product-gallery__trigger:hover svg' => 'fill: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'lightbox_icon_bg_color_hover',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-gallery .woocommerce-product-gallery__trigger:hover' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_responsive_control(
			'lightbox_icon_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'separator'  => 'before',
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-gallery .woocommerce-product-gallery__trigger' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'lightbox_icon_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-gallery .woocommerce-product-gallery__trigger' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function register_style_grid_images_controls() {

		$grid_image_selector = '{{WRAPPER}} .trx-wcext-single-product-gallery--layout-grid .trx-wcext-single-product-gallery-grid__item > a, {{WRAPPER}} .trx-wcext-single-product-gallery--layout-grid .trx-wcext-single-product-gallery-grid__item > img';

		$this->start_controls_section(
			'grid_images_style_section',
			array(
				'label'     => __( 'Grid Images', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'display_type' => 'grid',
				),
			)
		);

		$this->add_responsive_control(
			'grid_gap',
			array(
				'label'      => __( 'Gap', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 80,
					),
				),
				'condition'  => array(
					'display_type' => 'grid',
				),
				// The value is also read by PHP (the "spaceBetween" of the carousel), so it must
				// not be treated as a pure style control - see the note at "grid_columns" above
				'render_type' => 'template',
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-gallery--layout-grid .trx-wcext-single-product-gallery-grid' => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'grid_images_bg',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'classic', 'gradient' ),
				'selector' => $grid_image_selector,
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'grid_images_border',
				'label'    => __( 'Border', 'trx-wcext' ),
				'selector' => $grid_image_selector,
			)
		);

		$this->add_responsive_control(
			'grid_images_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					$grid_image_selector => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .trx-wcext-single-product-gallery--layout-grid .trx-wcext-single-product-gallery-grid__item > a > img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'grid_images_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					$grid_image_selector => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'grid_images_box_shadow',
				'selector' => $grid_image_selector,
			)
		);

		$this->end_controls_section();
	}

	protected function register_style_grid_carousel_controls() {

		$controls_selector = '{{WRAPPER}} .trx-wcext-grid-controls';

		$this->start_controls_section(
			'grid_carousel_style_section',
			array(
				'label'     => __( 'Carousel Controls', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'display_type'  => 'grid',
					'grid_carousel' => 'yes',
				),
			)
		);

		$this->add_responsive_control(
			'grid_controls_alignment',
			array(
				'label'     => __( 'Controls Alignment', 'trx-wcext' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => array(
					'flex-start'    => array(
						'title' => __( 'Left', 'trx-wcext' ),
						'icon'  => 'eicon-h-align-left',
					),
					'center'        => array(
						'title' => __( 'Center', 'trx-wcext' ),
						'icon'  => 'eicon-h-align-center',
					),
					'flex-end'      => array(
						'title' => __( 'Right', 'trx-wcext' ),
						'icon'  => 'eicon-h-align-right',
					),
					'space-between' => array(
						'title' => __( 'Justify', 'trx-wcext' ),
						'icon'  => 'eicon-h-align-stretch',
					),
				),
				'default'   => 'center',
				'selectors' => array(
					$controls_selector => 'justify-content: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'grid_controls_gap',
			array(
				'label'      => __( 'Gap', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 80,
					),
				),
				'selectors'  => array(
					$controls_selector => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'grid_controls_bg',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'classic', 'gradient' ),
				'selector' => $controls_selector,
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'grid_controls_border',
				'label'    => __( 'Border', 'trx-wcext' ),
				'selector' => $controls_selector,
			)
		);

		$this->add_responsive_control(
			'grid_controls_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					$controls_selector => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'grid_controls_box_shadow',
				'selector' => $controls_selector,
			)
		);

		$this->add_responsive_control(
			'grid_controls_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					$controls_selector => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'grid_controls_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					$controls_selector => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function register_style_grid_pagination_controls() {

		$bullet_selector = '{{WRAPPER}} .trx-wcext-grid-pagination .swiper-pagination-bullet';
		// Hover styling applies only to non-active bullets so the Active tab
		// keeps its appearance even when the active bullet is hovered.
		$hover_selector  = '{{WRAPPER}} .trx-wcext-grid-pagination .swiper-pagination-bullet:hover:not(.swiper-pagination-bullet-active)';
		$active_selector = '{{WRAPPER}} .trx-wcext-grid-pagination .swiper-pagination-bullet-active';

		$this->start_controls_section(
			'grid_pagination_style_section',
			array(
				'label'     => __( 'Carousel Slide Numbers', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'display_type'      => 'grid',
					'grid_carousel'     => 'yes',
					'grid_show_numbers' => 'yes',
				),
			)
		);

		$this->add_responsive_control(
			'grid_pagination_gap',
			array(
				'label'      => __( 'Gap', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 40,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-grid-pagination' => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'grid_pagination_typography',
				'selector' => $bullet_selector,
			)
		);

		$this->start_controls_tabs( 'grid_pagination_tabs' );

		// Normal state
		$this->start_controls_tab(
			'grid_pagination_tab_normal',
			array(
				'label' => __( 'Normal', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'grid_pagination_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					$bullet_selector => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'grid_pagination_bg',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'classic', 'gradient' ),
				'selector' => $bullet_selector,
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'grid_pagination_border',
				'label'    => __( 'Border', 'trx-wcext' ),
				'selector' => $bullet_selector,
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'grid_pagination_box_shadow',
				'selector' => $bullet_selector,
			)
		);

		$this->end_controls_tab();

		// Hover state
		$this->start_controls_tab(
			'grid_pagination_tab_hover',
			array(
				'label' => __( 'Hover', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'grid_pagination_color_hover',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					$hover_selector => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'grid_pagination_bg_hover',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'classic', 'gradient' ),
				'selector' => $hover_selector,
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'grid_pagination_border_hover',
				'label'    => __( 'Border', 'trx-wcext' ),
				'selector' => $hover_selector,
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'grid_pagination_box_shadow_hover',
				'selector' => $hover_selector,
			)
		);

		$this->end_controls_tab();

		// Active state
		$this->start_controls_tab(
			'grid_pagination_tab_active',
			array(
				'label' => __( 'Active', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'grid_pagination_color_active',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					$active_selector => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'grid_pagination_bg_active',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'classic', 'gradient' ),
				'selector' => $active_selector,
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'grid_pagination_border_active',
				'label'    => __( 'Border', 'trx-wcext' ),
				'selector' => $active_selector,
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'grid_pagination_box_shadow_active',
				'selector' => $active_selector,
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_responsive_control(
			'grid_pagination_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'separator'  => 'before',
				'selectors'  => array(
					$bullet_selector => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'grid_pagination_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					$bullet_selector => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function register_style_grid_arrows_controls() {

		$arrow_selector       = '{{WRAPPER}} .trx-wcext-single-product-gallery .trx-wcext-grid-arrow';
		$arrow_hover_selector = '{{WRAPPER}} .trx-wcext-single-product-gallery .trx-wcext-grid-arrow:hover';

		$this->start_controls_section(
			'grid_arrows_style_section',
			array(
				'label'     => __( 'Carousel Arrows', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'display_type'     => 'grid',
					'grid_carousel'    => 'yes',
					'grid_show_arrows' => 'yes',
				),
			)
		);

		$this->add_responsive_control(
			'grid_arrows_size',
			array(
				'label'      => __( 'Size', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					$arrow_selector => 'font-size: {{SIZE}}{{UNIT}};',
					$arrow_selector . ' svg' => 'height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->start_controls_tabs( 'grid_arrows_tabs' );

		// Normal state
		$this->start_controls_tab(
			'grid_arrows_tab_normal',
			array(
				'label' => __( 'Normal', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'grid_arrows_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					$arrow_selector       => 'color: {{VALUE}};',
					$arrow_selector . ' svg' => 'fill: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'grid_arrows_bg',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'classic', 'gradient' ),
				'selector' => $arrow_selector,
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'grid_arrows_border',
				'label'    => __( 'Border', 'trx-wcext' ),
				'selector' => $arrow_selector,
			)
		);

		$this->add_responsive_control(
			'grid_arrows_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					$arrow_selector => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'grid_arrows_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					$arrow_selector => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'grid_arrows_box_shadow',
				'selector' => $arrow_selector,
			)
		);

		$this->end_controls_tab();

		// Hover state
		$this->start_controls_tab(
			'grid_arrows_tab_hover',
			array(
				'label' => __( 'Hover', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'grid_arrows_color_hover',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					$arrow_hover_selector       => 'color: {{VALUE}};',
					$arrow_hover_selector . ' svg' => 'fill: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'grid_arrows_bg_hover',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'classic', 'gradient' ),
				'selector' => $arrow_hover_selector,
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'grid_arrows_border_hover',
				'label'    => __( 'Border', 'trx-wcext' ),
				'selector' => $arrow_hover_selector,
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'grid_arrows_box_shadow_hover',
				'selector' => $arrow_hover_selector,
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	protected function register_style_sale_badge_controls() {

		$this->start_controls_section(
			'sale_badge_style_section',
			array(
				'label'     => __( 'Sale Badge', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'sale_flash' => 'yes',
				),
			)
		);

		$this->add_responsive_control(
			'sale_badge_offset_x',
			array(
				'label'      => __( 'Offset X', 'trx-wcext' ),
				'description' => __( 'Offset from the left edge of the main image to the onsale badge', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'range'      => array(
					'px' => array(
						'min' => -100,
						'max' => 100,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-gallery' => '--trx-wcext-sale-badge-offset-x: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'sale_badge_offset_y',
			array(
				'label'      => __( 'Offset Y', 'trx-wcext' ),
				'description' => __( 'Offset from the top edge of the main image to the onsale badge', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'range'      => array(
					'px' => array(
						'min' => -100,
						'max' => 100,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-gallery' => '--trx-wcext-sale-badge-offset-y: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'sale_badge_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-gallery .onsale' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'sale_badge_bg_color',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-gallery .onsale' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'sale_badge_border',
				'label'    => __( 'Border', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-gallery .onsale',
			)
		);

		$this->add_responsive_control(
			'sale_badge_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-gallery .onsale' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'sale_badge_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-gallery .onsale' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'sale_badge_box_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-gallery .onsale',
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
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-gallery',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'container_border',
				'label'    => __( 'Border', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-gallery',
			)
		);

		$this->add_responsive_control(
			'container_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-gallery' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}; overflow: hidden;',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'container_box_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-gallery',
			)
		);

		$this->add_responsive_control(
			'container_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-gallery' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .trx-wcext-single-product-gallery' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
		do_action( 'trx_wcext_action/load_scripts', 'single-product-gallery' );

		$settings        = $this->get_settings_for_display();
		$show_sale_flash = ! empty( $settings['sale_flash'] ) && $settings['sale_flash'] === 'yes';
		$display_type    = ! empty( $settings['display_type'] ) ? $settings['display_type'] : 'thumbs-below';

		// Collect image IDs
		$main_image_id    = $product->get_image_id();
		$gallery_image_ids = $product->get_gallery_image_ids();

		// Grouped products: if no featured image, collect from child products
		if ( ! $main_image_id && $product->is_type( 'grouped' ) ) {
			$children = $product->get_children();
			foreach ( $children as $child_id ) {
				$child = wc_get_product( $child_id );
				if ( ! $child ) {
					continue;
				}
				$child_image = $child->get_image_id();
				if ( $child_image ) {
					if ( ! $main_image_id ) {
						$main_image_id = $child_image;
					} elseif ( ! in_array( $child_image, $gallery_image_ids, true ) ) {
						$gallery_image_ids[] = $child_image;
					}
				}
			}
		}

		// Variable products: if no gallery on parent, collect unique images from variations
		if ( empty( $gallery_image_ids ) && $product->is_type( 'variable' ) ) {
			$variations = $product->get_children();
			$seen       = $main_image_id ? array( $main_image_id ) : array();
			foreach ( $variations as $variation_id ) {
				$variation = wc_get_product( $variation_id );
				if ( ! $variation ) {
					continue;
				}
				$var_image = $variation->get_image_id();
				if ( $var_image && ! in_array( $var_image, $seen, true ) ) {
					if ( ! $main_image_id ) {
						$main_image_id = $var_image;
					} else {
						$gallery_image_ids[] = $var_image;
					}
					$seen[] = $var_image;
				}
			}
		}

		// Grid display type uses a custom layout without WC slider/zoom
		if ( 'grid' === $display_type ) {
			$this->render_grid( $product, $main_image_id, $gallery_image_ids, $settings, $show_sale_flash );
			return;
		}

		$use_carousel = ! empty( $settings['thumbnails_carousel'] ) && $settings['thumbnails_carousel'] === 'yes';
		$over_image   = ! empty( $settings['over_image'] ) && $settings['over_image'] === 'yes' && in_array( $display_type, array( 'thumbs-below', 'thumbs-left' ), true );

		// Total images count (main + gallery)
		$total_images = ( $main_image_id ? 1 : 0 ) + count( $gallery_image_ids );

		// Build gallery classes
		$columns         = apply_filters( 'woocommerce_product_thumbnails_columns', 4 );
		$wrapper_classes = apply_filters(
			'woocommerce_single_product_image_gallery_classes',
			array(
				'woocommerce-product-gallery',
				'woocommerce-product-gallery--' . ( $main_image_id ? 'with-images' : 'without-images' ),
				'woocommerce-product-gallery--columns-' . absint( $columns ),
				'images',
			)
		);

		// Lightbox icon
		$lightbox_icon = '';
		if ( ! empty( $settings['lightbox_icon']['value'] ) ) {
			ob_start();
			Icons_Manager::render_icon( $settings['lightbox_icon'], array( 'aria-hidden' => 'true' ) );
			$lightbox_icon = ob_get_clean();
			$wrapper_classes[] = 'woocommerce-product-gallery--hide-default-lightbox-icon';
		}

		$this->add_render_attribute( 'wrapper', 'class', 'trx-wcext-single-product-gallery' );
		$this->add_render_attribute( 'wrapper', 'class', 'trx-wcext-single-product-gallery--layout-' . sanitize_html_class( $display_type ) );

		if ( $use_carousel && $total_images > 1 ) {
			$this->add_render_attribute( 'wrapper', 'class', 'trx-wcext-single-product-gallery--carousel' );
		}

		// Single image also means there are no thumbnails to display. Both
		// modifiers are emitted: --single-image for image-count-specific styling
		// and --no-thumbs as a layout-agnostic flag for thumbnail-dependent
		// offsets (e.g. the sale badge must not shift when there are no thumbs).
		if ( $total_images <= 1 ) {
			$this->add_render_attribute( 'wrapper', 'class', 'trx-wcext-single-product-gallery--single-image' );
			$this->add_render_attribute( 'wrapper', 'class', 'trx-wcext-single-product-gallery--no-thumbs' );
		}

		if ( $over_image ) {
			$this->add_render_attribute( 'wrapper', 'class', 'trx-wcext-single-product-gallery--over-image' );
		}
		?>
		<div <?php $this->print_render_attribute_string( 'wrapper' ); ?>>
			<?php if ( $show_sale_flash && $product->is_on_sale() ) : ?>
				<?php woocommerce_show_product_sale_flash(); ?>
			<?php endif; ?>
			<div class="<?php echo esc_attr( implode( ' ', array_map( 'sanitize_html_class', $wrapper_classes ) ) ); ?>" data-columns="<?php echo esc_attr( $columns ); ?>">
				<?php if ( $lightbox_icon ) : ?>
					<a href="#" class="woocommerce-product-gallery__trigger trx-wcext-lightbox-trigger"><?php echo wp_kses( $lightbox_icon, 'trx-wcext-kses-content' ); ?></a>
				<?php endif; ?>
				<div class="woocommerce-product-gallery__wrapper">
					<?php
					if ( $main_image_id ) {
						// WooCommerce-generated gallery markup, passed through WooCommerce's own filter.
						\TrxWcext\Plugin::instance()->html->show_layout( apply_filters( 'woocommerce_single_product_image_thumbnail_html', wc_get_gallery_image_html( $main_image_id, true ), $main_image_id ) );
					} else {
						$placeholder_class = 'woocommerce-product-gallery__image--placeholder';
						echo '<div class="' . esc_attr( $placeholder_class ) . '">';
						echo '<img src="' . esc_url( wc_placeholder_img_src( 'woocommerce_single' ) ) . '" alt="' . esc_attr__( 'Awaiting product image', 'trx-wcext' ) . '" class="wp-post-image" />';
						echo '</div>';
					}

					// Gallery thumbnails
					if ( ! empty( $gallery_image_ids ) && $main_image_id ) {
						foreach ( $gallery_image_ids as $index => $gallery_image_id ) {
							// WooCommerce-generated gallery markup, passed through WooCommerce's own filter.
							\TrxWcext\Plugin::instance()->html->show_layout( apply_filters( 'woocommerce_single_product_image_thumbnail_html', wc_get_gallery_image_html( $gallery_image_id, false, $index ), $gallery_image_id ) );
						}
					}
					?>
				</div>
			</div>
			<?php
			// Thumbnails carousel
			if ( $use_carousel && $total_images > 1 ) {
				$this->render_thumbnails_carousel( $product, $main_image_id, $gallery_image_ids, $settings, $display_type );
			}
			?>
		</div>
		<?php
	}

	/**
	 * Render the Swiper-based thumbnails carousel.
	 */
	protected function render_thumbnails_carousel( $product, $main_image_id, $gallery_image_ids, $settings, $display_type = 'thumbs-below' ) {
		$widget_id = $this->get_id();

		// Collect all image IDs (main + gallery)
		$all_image_ids = array();
		if ( $main_image_id ) {
			$all_image_ids[] = $main_image_id;
		}
		$all_image_ids = array_merge( $all_image_ids, $gallery_image_ids );

		// Resolve columns from the responsive setting
		$columns = ! empty( $settings['thumbnails_columns'] ) ? absint( $settings['thumbnails_columns'] ) : 4;

		// Resolve gap from the responsive setting
		$gap = isset( $settings['thumbnails_gap']['size'] ) && '' !== $settings['thumbnails_gap']['size'] ? absint( $settings['thumbnails_gap']['size'] ) : 10;

		$direction = 'thumbs-left' === $display_type ? 'vertical' : 'horizontal';

		// Build Swiper options
		$slider_options = array(
			'direction'     => $direction,
			'slidesPerView' => $columns,
			'spaceBetween'  => $gap,
			'speed'         => 300,
			'allowTouchMove' => false,
			'navigation'    => array(
				'nextEl' => '.swiper-button-next-' . esc_attr( $widget_id ),
				'prevEl' => '.swiper-button-prev-' . esc_attr( $widget_id ),
			),
		);

		// Vertical carousel depends on main image height; observers re-measure when it changes.
		if ( 'vertical' === $direction ) {
			$slider_options['observer']        = true;
			$slider_options['observeParents']  = true;
			$slider_options['resizeObserver']  = true;
		}

		$slider_options['breakpoints'] = Plugin::instance()->elementor->get_slider_breakpoints( $settings, 'thumbnails_columns', '', 'thumbnails_gap' );

		// Arrow icons
		$next_arrow_icon = ! empty( $settings['carousel_arrow_icon']['value'] )
			? $settings['carousel_arrow_icon']
			: array( 'value' => 'fas fa-angle-right', 'library' => 'fa-solid' );

		if ( ! empty( $settings['carousel_arrow_icon_prev']['value'] ) ) {
			// An explicit "Prev" icon was chosen (font or SVG) - use it as is.
			$prev_arrow_icon = $settings['carousel_arrow_icon_prev'];
		} elseif ( ! empty( $settings['carousel_arrow_icon']['value'] ) ) {
			// Only the "Next" icon is set: derive "Prev" from it.
			$prev_arrow_icon = $settings['carousel_arrow_icon'];
			// Suffix substitution works for font icons only; SVG values are arrays.
			if ( is_string( $prev_arrow_icon['value'] ) ) {
				$prev_arrow_icon['value'] = str_replace( 'right', 'left', $prev_arrow_icon['value'] );
			}
		} else {
			$prev_arrow_icon = array( 'value' => 'fas fa-angle-left', 'library' => 'fa-solid' );
		}
		?>
		<div class="trx-wcext-thumbs-carousel-wrap" data-thumbs-slider-settings="<?php echo esc_attr( wp_json_encode( $slider_options ) ); ?>">
			<div class="swiper trx-wcext-thumbs-carousel">
				<div class="swiper-wrapper">
					<?php foreach ( $all_image_ids as $index => $image_id ) :
						$thumbnail_src = wp_get_attachment_image_src( $image_id, 'woocommerce_gallery_thumbnail' );
						if ( ! $thumbnail_src ) {
							continue;
						}
						$thumbnail_alt = get_post_meta( $image_id, '_wp_attachment_image_alt', true );
						?>
						<div class="swiper-slide">
							<img src="<?php echo esc_url( $thumbnail_src[0] ); ?>"
								 alt="<?php echo esc_attr( $thumbnail_alt ); ?>"
								 data-slide-index="<?php echo esc_attr( $index ); ?>"
								 class="trx-wcext-thumb-img<?php echo 0 === $index ? ' trx-wcext-thumb-active' : ''; ?>"
							/>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
			<div class="trx-wcext-slider-arrow trx-wcext-arrow-prev swiper-button-prev-<?php echo esc_attr( $widget_id ); ?>">
				<?php Icons_Manager::render_icon( $prev_arrow_icon, array( 'aria-hidden' => 'true' ) ); ?>
			</div>
			<div class="trx-wcext-slider-arrow trx-wcext-arrow-next swiper-button-next-<?php echo esc_attr( $widget_id ); ?>">
				<?php Icons_Manager::render_icon( $next_arrow_icon, array( 'aria-hidden' => 'true' ) ); ?>
			</div>
		</div>
		<?php
	}

	/**
	 * Render the Grid display: a static N-column grid of product images.
	 * Each image opens in the standard Elementor Lightbox; WooCommerce
	 * slider/zoom are not initialized for this layout.
	 */
	protected function render_grid( $product, $main_image_id, $gallery_image_ids, $settings, $show_sale_flash ) {
		// Collect all image IDs (main + gallery), dropping duplicates so the
		// same attachment is not rendered twice (can happen when variation
		// images reuse the parent's gallery shots).
		$all_image_ids = array();
		if ( $main_image_id ) {
			$all_image_ids[] = $main_image_id;
		}
		$all_image_ids = array_values( array_unique( array_merge( $all_image_ids, $gallery_image_ids ) ) );

		$thumb_size   = ! empty( $settings['thumb_size'] ) ? $settings['thumb_size'] : 'woocommerce_thumbnail';
		$slideshow_id = 'trx-wcext-spg-' . $this->get_id();
		$use_carousel = ! empty( $settings['grid_carousel'] ) && 'yes' === $settings['grid_carousel'];

		$this->add_render_attribute( 'wrapper', 'class', 'trx-wcext-single-product-gallery' );
		$this->add_render_attribute( 'wrapper', 'class', 'trx-wcext-single-product-gallery--layout-grid' );
		if ( $use_carousel ) {
			$this->add_render_attribute( 'wrapper', 'class', 'trx-wcext-single-product-gallery--grid-carousel' );
		}
		?>
		<div <?php $this->print_render_attribute_string( 'wrapper' ); ?>>
			<?php if ( $show_sale_flash && $product->is_on_sale() ) : ?>
				<?php woocommerce_show_product_sale_flash(); ?>
			<?php endif; ?>
			<?php
			if ( $use_carousel && ! empty( $all_image_ids ) ) {
				$this->render_grid_carousel( $all_image_ids, $thumb_size, $slideshow_id, $settings );
			} else {
				$this->render_grid_static( $all_image_ids, $thumb_size, $slideshow_id, $settings );
			}
			?>
		</div>
		<?php
	}

	/**
	 * Render the static N-column grid of product images.
	 */
	protected function render_grid_static( $all_image_ids, $thumb_size, $slideshow_id, $settings ) {
		$total_images = is_array( $all_image_ids ) ? count( $all_image_ids ) : 0;
		$columns      = ! empty( $settings['grid_columns'] ) ? absint( $settings['grid_columns'] ) : 2;
		?>
		<div class="trx-wcext-single-product-gallery-grid<?php
			if ( $total_images > 0 && $total_images < $columns ) {
				echo ' trx-wcext-single-product-gallery-grid-columns-' . esc_attr( $total_images );
			}
		?>">
			<?php if ( empty( $all_image_ids ) ) : ?>
				<div class="trx-wcext-single-product-gallery-grid__item">
					<img src="<?php echo esc_url( wc_placeholder_img_src( $thumb_size ) ); ?>"
						 alt="<?php echo esc_attr__( 'Awaiting product image', 'trx-wcext' ); ?>" />
				</div>
			<?php else :
				foreach ( $all_image_ids as $image_id ) :
					$thumb = wp_get_attachment_image_src( $image_id, $thumb_size );
					if ( ! $thumb ) {
						continue;
					}
					$full = wp_get_attachment_image_src( $image_id, 'full' );
					if ( is_array( $all_image_ids ) && count( $all_image_ids ) == 1 ) {
						$thumb = $full;
					}
					$href = $full ? $full[0] : $thumb[0];
					$alt  = get_post_meta( $image_id, '_wp_attachment_image_alt', true );
					?>
					<div class="trx-wcext-single-product-gallery-grid__item">
						<a href="<?php echo esc_url( $href ); ?>"
						   class="trx-wcext-single-product-gallery-grid__link"
						   data-elementor-open-lightbox="yes"
						   data-elementor-lightbox-slideshow="<?php echo esc_attr( $slideshow_id ); ?>">
							<img src="<?php echo esc_url( $thumb[0] ); ?>"
								 width="<?php echo esc_attr( $thumb[1] ); ?>"
								 height="<?php echo esc_attr( $thumb[2] ); ?>"
								 alt="<?php echo esc_attr( $alt ); ?>" />
						</a>
					</div>
				<?php endforeach;
			endif; ?>
		</div>
		<?php
	}

	/**
	 * Render the Grid as a Swiper-based carousel with optional arrows
	 * and numeric pagination below the slider.
	 */
	protected function render_grid_carousel( $all_image_ids, $thumb_size, $slideshow_id, $settings ) {
		$widget_id   = $this->get_id();
		$show_arrows = ! empty( $settings['grid_show_arrows'] ) && 'yes' === $settings['grid_show_arrows'];
		$show_nums   = ! empty( $settings['grid_show_numbers'] ) && 'yes' === $settings['grid_show_numbers'];

		// Resolve columns/gap from the responsive settings (used as Swiper params)
		$columns = ! empty( $settings['grid_columns'] ) ? absint( $settings['grid_columns'] ) : 2;
		$gap     = isset( $settings['grid_gap']['size'] ) && '' !== $settings['grid_gap']['size'] ? absint( $settings['grid_gap']['size'] ) : 10;

		$slider_options = array(
			'slidesPerView' => $columns,
			'spaceBetween'  => $gap,
			'speed'         => 300,
			'watchOverflow' => true,
		);

		if ( $show_arrows ) {
			$slider_options['navigation'] = array(
				'nextEl' => '.trx-wcext-grid-arrow-next-' . esc_attr( $widget_id ),
				'prevEl' => '.trx-wcext-grid-arrow-prev-' . esc_attr( $widget_id ),
			);
		}

		if ( $show_nums ) {
			$slider_options['pagination'] = array(
				'el'        => '.trx-wcext-grid-pagination-' . esc_attr( $widget_id ),
				'type'      => 'bullets',
				'clickable' => true,
			);
		}

		$slider_options['breakpoints'] = Plugin::instance()->elementor->get_slider_breakpoints( $settings, 'grid_columns', '', 'grid_gap' );

		// Arrow icons
		$next_arrow_icon = ! empty( $settings['grid_arrow_icon']['value'] )
			? $settings['grid_arrow_icon']
			: array( 'value' => 'fas fa-angle-right', 'library' => 'fa-solid' );

		if ( ! empty( $settings['grid_arrow_icon_prev']['value'] ) ) {
			// An explicit "Prev" icon was chosen (font or SVG) - use it as is.
			$prev_arrow_icon = $settings['grid_arrow_icon_prev'];
		} elseif ( ! empty( $settings['grid_arrow_icon']['value'] ) ) {
			// Only the "Next" icon is set: derive "Prev" from it.
			$prev_arrow_icon = $settings['grid_arrow_icon'];
			// Suffix substitution works for font icons only; SVG values are arrays.
			if ( is_string( $prev_arrow_icon['value'] ) ) {
				$prev_arrow_icon['value'] = str_replace( 'right', 'left', $prev_arrow_icon['value'] );
			}
		} else {
			$prev_arrow_icon = array( 'value' => 'fas fa-angle-left', 'library' => 'fa-solid' );
		}
		?>
		<div class="trx-wcext-single-product-gallery-grid trx-wcext-grid-swiper swiper" data-grid-slider-settings="<?php echo esc_attr( wp_json_encode( $slider_options ) ); ?>">
			<div class="swiper-wrapper">
				<?php foreach ( $all_image_ids as $image_id ) :
					$thumb = wp_get_attachment_image_src( $image_id, $thumb_size );
					if ( ! $thumb ) {
						continue;
					}
					$full = wp_get_attachment_image_src( $image_id, 'full' );
					$href = $full ? $full[0] : $thumb[0];
					$alt  = get_post_meta( $image_id, '_wp_attachment_image_alt', true );
					?>
					<div class="swiper-slide trx-wcext-single-product-gallery-grid__item">
						<a href="<?php echo esc_url( $href ); ?>"
						   class="trx-wcext-single-product-gallery-grid__link"
						   data-elementor-open-lightbox="yes"
						   data-elementor-lightbox-slideshow="<?php echo esc_attr( $slideshow_id ); ?>">
							<img src="<?php echo esc_url( $thumb[0] ); ?>"
								 width="<?php echo esc_attr( $thumb[1] ); ?>"
								 height="<?php echo esc_attr( $thumb[2] ); ?>"
								 alt="<?php echo esc_attr( $alt ); ?>" />
						</a>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
		<?php if ( $show_arrows || $show_nums ) : ?>
			<div class="trx-wcext-grid-controls">
				<?php if ( $show_arrows ) : ?>
					<div class="trx-wcext-grid-arrow trx-wcext-grid-arrow-prev trx-wcext-grid-arrow-prev-<?php echo esc_attr( $widget_id ); ?>" role="button" tabindex="0" aria-label="<?php echo esc_attr__( 'Previous', 'trx-wcext' ); ?>">
						<?php Icons_Manager::render_icon( $prev_arrow_icon, array( 'aria-hidden' => 'true' ) ); ?>
					</div>
				<?php endif; ?>
				<?php if ( $show_nums ) : ?>
					<div class="trx-wcext-grid-pagination trx-wcext-grid-pagination-<?php echo esc_attr( $widget_id ); ?>"></div>
				<?php endif; ?>
				<?php if ( $show_arrows ) : ?>
					<div class="trx-wcext-grid-arrow trx-wcext-grid-arrow-next trx-wcext-grid-arrow-next-<?php echo esc_attr( $widget_id ); ?>" role="button" tabindex="0" aria-label="<?php echo esc_attr__( 'Next', 'trx-wcext' ); ?>">
						<?php Icons_Manager::render_icon( $next_arrow_icon, array( 'aria-hidden' => 'true' ) ); ?>
					</div>
				<?php endif; ?>
			</div>
		<?php endif;
	}
}
