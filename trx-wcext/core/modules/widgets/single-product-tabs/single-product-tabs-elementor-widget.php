<?php
namespace TrxWcext\Core\Modules\Widgets\SingleProductTabs;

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

class SingleProductTabsElementorWidget extends SingleProductBaseWidget {

	public function get_name() {
		return 'trx-wcext-single-product-tabs';
	}

	public function get_title() {
		return __( 'Single Product Tabs', 'trx-wcext' );
	}

	public function get_icon() {
		return 'eicon-product-tabs trx-wcext-elementor-widget-icon';
	}

	public function get_keywords() {
		return [ 'product', 'tabs', 'description', 'information', 'reviews', 'woocommerce', 'single' ];
	}

	public function get_script_depends() {
		return [ 'wc-single-product' ];
	}

	protected function register_controls() {
		// Content Tab
		$this->register_content_general_controls();
		$this->register_content_display_options_controls();
		$this->register_content_reviews_controls();

		// Style Tab
		$this->register_style_tab_headers_controls();
		$this->register_style_accordion_icons_controls();
		$this->register_style_tab_content_controls();
		$this->register_style_content_headings_controls();
		$this->register_style_content_text_controls();
		$this->register_style_attributes_table_controls();
		$this->register_style_average_rating_controls();
		$this->register_style_review_popup_controls();
		$this->register_style_review_form_controls();
		$this->register_style_reviews_list_controls();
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
			'show_as_accordion',
			array(
				'label'        => __( 'Show as Accordion', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Yes', 'trx-wcext' ),
				'label_off'    => __( 'No', 'trx-wcext' ),
				'return_value' => 'yes',
				'default'      => '',
			)
		);

		$this->add_control(
			'accordion_toggle_mode',
			array(
				'label'        => __( 'Toggle Mode', 'trx-wcext' ),
				'description'  => __( 'When enabled, multiple sections can be open at the same time.', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'On', 'trx-wcext' ),
				'label_off'    => __( 'Off', 'trx-wcext' ),
				'return_value' => 'yes',
				'default'      => '',
				'condition'    => array(
					'show_as_accordion' => 'yes',
				),
			)
		);

		$this->add_control(
			'accordion_icon_closed',
			array(
				'label'     => __( 'Closed State Icon', 'trx-wcext' ),
				'type'      => Controls_Manager::ICONS,
				'default'   => array(
					'value'   => 'fas fa-plus',
					'library' => 'fa-solid',
				),
				'recommended' => array(
					'fa-solid' => array(
						'plus',
						'chevron-down',
						'angle-down',
						'caret-down',
					),
				),
				'condition' => array(
					'show_as_accordion' => 'yes',
				),
			)
		);

		$this->add_control(
			'accordion_icon_opened',
			array(
				'label'     => __( 'Opened State Icon', 'trx-wcext' ),
				'type'      => Controls_Manager::ICONS,
				'default'   => array(
					'value'   => 'fas fa-minus',
					'library' => 'fa-solid',
				),
				'recommended' => array(
					'fa-solid' => array(
						'minus',
						'chevron-up',
						'angle-up',
						'caret-up',
					),
				),
				'condition' => array(
					'show_as_accordion' => 'yes',
				),
			)
		);

		$this->add_control(
			'accordion_animation_duration',
			array(
				'label'      => __( 'Animation Duration', 'trx-wcext' ),
				'description' => __( 'Open/close animation duration for accordion panels. Set to 0 to disable animation.', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'ms' ),
				'range'      => array(
					'ms' => array(
						'min'  => 0,
						'max'  => 2000,
						'step' => 50,
					),
				),
				'default'    => array(
					'unit' => 'ms',
					'size' => 300,
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-accordion' => '--trx-wcext-accordion-duration: {{SIZE}}ms;',
				),
				'condition'  => array(
					'show_as_accordion' => 'yes',
				),
			)
		);

		$this->add_control(
			'headings_in_content',
			array(
				'label'      => __( 'Headings in content', 'trx-wcext' ),
				'type'       => Controls_Manager::SWITCHER,
				'label_on'   => __( 'Show', 'trx-wcext' ),
				'label_off'  => __( 'Hide', 'trx-wcext' ),
				'default'   => 'yes',
				'selectors_dictionary' => array(
					'yes' => 'block',
					''  => 'none',
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs .woocommerce-Tabs-panel > h2' => 'display: {{VALUE}};',
				),
				'separator'  => 'before',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Build the option list for the "Show Tabs" multi-select control.
	 *
	 * The list is product-agnostic: the widget authors one shared template for all products,
	 * so nothing is resolved against the Preview Product. Composition order:
	 *   1. the "All tabs" sentinel + the native WooCommerce tabs (always present),
	 *   2. every registered custom tab (Custom Tabs module),
	 *   3. every size guide that displays as a tab (Size Guide module, when its global
	 *      display type is "custom_tab"),
	 *   4. the aggregate brand entry (Brand module, when its description tab is enabled).
	 * Modules that are disabled simply contribute nothing.
	 *
	 * @return array<string, string>
	 */
	protected function get_show_tabs_options() {
		$options = array(
			'all'                    => __( 'All tabs', 'trx-wcext' ),
			'description'            => __( 'Description', 'trx-wcext' ),
			'additional_information' => __( 'Additional information', 'trx-wcext' ),
			'reviews'                => __( 'Reviews', 'trx-wcext' ),
		);

		return $options;
	}

	/**
	 * Build the option list for the "Exclude Tabs" multi-select control.
	 *
	 * Same as {@see self::get_show_tabs_options()} minus the "All tabs" sentinel. Deriving it
	 * from the Show Tabs list keeps both controls in sync.
	 *
	 * @return array<string, string>
	 */
	protected function get_exclude_tabs_options() {
		$options = $this->get_show_tabs_options();
		unset( $options['all'] );
		return $options;
	}

	protected function register_content_display_options_controls() {

		$this->start_controls_section(
			'display_options_section',
			array(
				'label' => __( 'Display Options', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'show_tabs',
			array(
				'label'       => __( 'Show Tabs', 'trx-wcext' ),
				'type'        => Controls_Manager::SELECT2,
				'multiple'    => true,
				'options'     => $this->get_show_tabs_options(),
				'default'     => array( 'all' ),
				'label_block' => true,
				'description' => __( 'Limit which tabs are rendered. Choose "All tabs" to keep the default WooCommerce + custom tabs behavior.', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'exclude_tabs',
			array(
				'label'       => __( 'Exclude Tabs', 'trx-wcext' ),
				'type'        => Controls_Manager::SELECT2,
				'multiple'    => true,
				'options'     => $this->get_exclude_tabs_options(),
				'default'     => array(),
				'label_block' => true,
				'description' => __( 'Tabs listed here are removed from the rendered list. Applied after "Show Tabs", so it can also strip entries from a non-default Show Tabs selection.', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'show_single_tab_title',
			array(
				'label'        => __( 'Show Single Tab Title', 'trx-wcext' ),
				'description'  => __( 'When only one tab is rendered, the tab title strip is hidden by default (nothing to switch). Enable this to keep the title visible even with a single tab.', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Show', 'trx-wcext' ),
				'label_off'    => __( 'Hide', 'trx-wcext' ),
				'return_value' => 'yes',
				'default'      => '',
			)
		);

		$this->end_controls_section();
	}


	protected function register_content_reviews_controls() {

		$this->start_controls_section(
			'reviews_section',
			array(
				'label' => __( 'Reviews', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'review_style',
			array(
				'label'       => __( 'Review Style', 'trx-wcext' ),
				'description' => __( 'Layout used to render the Reviews tab.', 'trx-wcext' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'classic',
				'options'     => array(
					'classic' => __( 'Classic', 'trx-wcext' ),
					'sticky'  => __( 'Sticky', 'trx-wcext' ),
					'popup'   => __( 'Popup', 'trx-wcext' ),
				),
				'separator'   => 'before',
			)
		);

		$this->add_control(
			'review_popup_button_text',
			array(
				'label'       => __( 'Popup Button Text', 'trx-wcext' ),
				'description' => __( 'Label for the button that opens the review form popup.', 'trx-wcext' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'Write a review', 'trx-wcext' ),
				'placeholder' => __( 'Write a review', 'trx-wcext' ),
				'label_block' => true,
				'condition'   => array(
					'review_style' => 'popup',
				),
			)
		);

		$this->add_control(
			'review_show_average_rating',
			array(
				'label'        => __( 'Average Rating', 'trx-wcext' ),
				'description'  => __( 'Toggle visibility of the Average Rating block in the Sticky layout.', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Show', 'trx-wcext' ),
				'label_off'    => __( 'Hide', 'trx-wcext' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array(
					'review_style' => 'sticky',
				),
			)
		);

		$this->add_control(
			'review_show_stars_details',
			array(
				'label'        => __( 'Stars Details', 'trx-wcext' ),
				'description'  => __( 'Toggle visibility of the rating breakdown (per-star progress bars) in the Sticky layout.', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Show', 'trx-wcext' ),
				'label_off'    => __( 'Hide', 'trx-wcext' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array(
					'review_style'               => 'sticky',
					'review_show_average_rating' => 'yes',
				),
			)
		);

		$this->add_control(
			'review_show_list_title',
			array(
				'label'        => __( 'Reviews List Title', 'trx-wcext' ),
				'description'  => __( 'Toggle visibility of the reviews list title (e.g. "N reviews for ...").', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Show', 'trx-wcext' ),
				'label_off'    => __( 'Hide', 'trx-wcext' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->end_controls_section();
	}


	/*-----------------------------------------------------------------------------------*/
	/*	TAB STYLE
	/*-----------------------------------------------------------------------------------*/

	protected function register_style_tab_headers_controls() {

		$this->start_controls_section(
			'tab_headers_style_section',
			array(
				'label' => __( 'Tab Headers', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'tab_headers_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-tabs .woocommerce-tabs ul.tabs li a, {{WRAPPER}} .trx-wcext-single-product-tabs .trx-wcext-accordion-header a.trx-wcext-accordion-toggle',
			)
		);

		$this->add_responsive_control(
			'tabs_gap',
			array(
				'label'      => __( 'Tabs Gap', 'trx-wcext' ),
				'type'       => Controls_Manager::GAPS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'default' => [
					'unit' => 'px',
				],
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 100 ),
					'em' => array( 'min' => 0, 'max' => 10, 'step' => 0.1 ),
					'rem' => array( 'min' => 0, 'max' => 10, 'step' => 0.1 ),
				),
				'validators' => [
					'Number' => [
						'min' => 0,
					],
				],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs .woocommerce-tabs ul.tabs, {{WRAPPER}} .trx-wcext-single-product-tabs .trx-wcext-accordion' => 'gap: {{ROW}}{{UNIT}} {{COLUMN}}{{UNIT}};',
				),
			)
		);

		$this->start_controls_tabs( 'tab_headers_style_tabs' );

		// Normal state
		$this->start_controls_tab(
			'tab_headers_style_tab_normal',
			array(
				'label' => __( 'Normal', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'tab_header_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs .woocommerce-tabs ul.tabs li a, {{WRAPPER}} .trx-wcext-single-product-tabs .trx-wcext-accordion-header a.trx-wcext-accordion-toggle' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'tab_header_bg_color',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs .woocommerce-tabs ul.tabs li a, {{WRAPPER}} .trx-wcext-single-product-tabs .trx-wcext-accordion-header a.trx-wcext-accordion-toggle' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'tab_header_border',
				'label'    => __( 'Border', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-tabs .woocommerce-tabs ul.tabs li a, {{WRAPPER}} .trx-wcext-single-product-tabs .trx-wcext-accordion-header a.trx-wcext-accordion-toggle',
			)
		);

		$this->end_controls_tab();

		// Hover state
		$this->start_controls_tab(
			'tab_headers_style_tab_hover',
			array(
				'label' => __( 'Hover', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'tab_header_color_hover',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs .woocommerce-tabs ul.tabs li a:hover, {{WRAPPER}} .trx-wcext-single-product-tabs .trx-wcext-accordion-header a.trx-wcext-accordion-toggle:hover' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'tab_header_bg_color_hover',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs .woocommerce-tabs ul.tabs li a:hover, {{WRAPPER}} .trx-wcext-single-product-tabs .trx-wcext-accordion-header a.trx-wcext-accordion-toggle:hover' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'tab_header_border_hover',
				'label'    => __( 'Border', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-tabs .woocommerce-tabs ul.tabs li a:hover, {{WRAPPER}} .trx-wcext-single-product-tabs .trx-wcext-accordion-header a.trx-wcext-accordion-toggle:hover',
			)
		);

		$this->end_controls_tab();

		// Active state
		$this->start_controls_tab(
			'tab_headers_style_tab_active',
			array(
				'label' => __( 'Active', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'tab_header_color_active',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs .woocommerce-tabs ul.tabs li.active a, {{WRAPPER}} .trx-wcext-single-product-tabs .trx-wcext-accordion-item.active .trx-wcext-accordion-header a.trx-wcext-accordion-toggle' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'tab_header_bg_color_active',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs .woocommerce-tabs ul.tabs li.active a, {{WRAPPER}} .trx-wcext-single-product-tabs .trx-wcext-accordion-item.active .trx-wcext-accordion-header a.trx-wcext-accordion-toggle' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'tab_header_border_active',
				'label'    => __( 'Border', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-tabs .woocommerce-tabs ul.tabs li.active a, {{WRAPPER}} .trx-wcext-single-product-tabs .trx-wcext-accordion-item.active .trx-wcext-accordion-header a.trx-wcext-accordion-toggle',
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_responsive_control(
			'tab_header_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'separator'  => 'before',
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs .woocommerce-tabs ul.tabs li, {{WRAPPER}} .trx-wcext-single-product-tabs .trx-wcext-accordion-header a.trx-wcext-accordion-toggle' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'tab_header_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs .woocommerce-tabs ul.tabs li a, {{WRAPPER}} .trx-wcext-single-product-tabs .trx-wcext-accordion-header a.trx-wcext-accordion-toggle' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function register_style_accordion_icons_controls() {

		$this->start_controls_section(
			'accordion_icons_style_section',
			array(
				'label'     => __( 'Accordion Icons', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'show_as_accordion' => 'yes',
				),
			)
		);

		$this->add_responsive_control(
			'accordion_icon_size',
			array(
				'label'      => __( 'Size', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'range'      => array(
					'px' => array(
						'min' => 8,
						'max' => 64,
					),
					'em' => array(
						'min'  => 0.5,
						'max'  => 4,
						'step' => 0.1,
					),
					'rem' => array(
						'min'  => 0.5,
						'max'  => 4,
						'step' => 0.1,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs .trx-wcext-accordion-icons' => 'font-size: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'accordion_icon_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs .trx-wcext-accordion-icons' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'accordion_icon_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs .trx-wcext-accordion-icons' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->start_controls_tabs( 'accordion_icon_style_tabs' );

		// Normal state
		$this->start_controls_tab(
			'accordion_icon_style_tab_normal',
			array(
				'label' => __( 'Normal', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'accordion_icon_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs .trx-wcext-accordion-icons' => 'color: {{VALUE}};',
					'{{WRAPPER}} .trx-wcext-single-product-tabs .trx-wcext-accordion-icons svg' => 'fill: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'accordion_icon_bg_color',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs .trx-wcext-accordion-icons' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'accordion_icon_border',
				'label'    => __( 'Border', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-tabs .trx-wcext-accordion-icons',
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'accordion_icon_box_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-tabs .trx-wcext-accordion-icons',
			)
		);

		$this->end_controls_tab();

		// Hover state
		$this->start_controls_tab(
			'accordion_icon_style_tab_hover',
			array(
				'label' => __( 'Hover', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'accordion_icon_color_hover',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs .trx-wcext-accordion-header a.trx-wcext-accordion-toggle:hover .trx-wcext-accordion-icons' => 'color: {{VALUE}};',
					'{{WRAPPER}} .trx-wcext-single-product-tabs .trx-wcext-accordion-header a.trx-wcext-accordion-toggle:hover .trx-wcext-accordion-icons svg' => 'fill: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'accordion_icon_bg_color_hover',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs .trx-wcext-accordion-header a.trx-wcext-accordion-toggle:hover .trx-wcext-accordion-icons' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'accordion_icon_border_color_hover',
			array(
				'label'     => __( 'Border Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs .trx-wcext-accordion-header a.trx-wcext-accordion-toggle:hover .trx-wcext-accordion-icons' => 'border-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'accordion_icon_box_shadow_hover',
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-tabs .trx-wcext-accordion-header a.trx-wcext-accordion-toggle:hover .trx-wcext-accordion-icons',
			)
		);

		$this->end_controls_tab();

		// Active state
		$this->start_controls_tab(
			'accordion_icon_style_tab_active',
			array(
				'label' => __( 'Active', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'accordion_icon_color_active',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs .trx-wcext-accordion-item.active .trx-wcext-accordion-icons' => 'color: {{VALUE}};',
					'{{WRAPPER}} .trx-wcext-single-product-tabs .trx-wcext-accordion-item.active .trx-wcext-accordion-icons svg' => 'fill: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'accordion_icon_bg_color_active',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs .trx-wcext-accordion-item.active .trx-wcext-accordion-icons' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'accordion_icon_border_color_active',
			array(
				'label'     => __( 'Border Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs .trx-wcext-accordion-item.active .trx-wcext-accordion-icons' => 'border-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'accordion_icon_box_shadow_active',
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-tabs .trx-wcext-accordion-item.active .trx-wcext-accordion-icons',
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	protected function register_style_tab_content_controls() {

		$this->start_controls_section(
			'tab_content_style_section',
			array(
				'label' => __( 'Tab Content', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'tab_content_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-tabs.trx-wcext-single-product-tabs .woocommerce-Tabs-panel',	// double class is intentional to increase specificity and override accordion styles
			)
		);

		$this->add_control(
			'tab_content_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs.trx-wcext-single-product-tabs .woocommerce-Tabs-panel' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'tab_content_bg_color',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs.trx-wcext-single-product-tabs .woocommerce-Tabs-panel' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'tab_content_border',
				'label'    => __( 'Border', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-tabs.trx-wcext-single-product-tabs .woocommerce-Tabs-panel',
			)
		);

		$this->add_responsive_control(
			'tab_content_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs.trx-wcext-single-product-tabs .woocommerce-Tabs-panel' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'tab_content_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs.trx-wcext-single-product-tabs .woocommerce-Tabs-panel' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'tab_content_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs.trx-wcext-single-product-tabs .woocommerce-Tabs-panel' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function register_style_content_headings_controls() {

		$this->start_controls_section(
			'content_headings_style_section',
			array(
				'label' => __( 'Content Headings', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'content_heading_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-tabs .woocommerce-Tabs-panel h2',
			)
		);

		$this->add_control(
			'content_heading_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs .woocommerce-Tabs-panel h2' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'content_heading_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs .woocommerce-Tabs-panel h2' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function register_style_content_text_controls() {

		$this->start_controls_section(
			'content_text_style_section',
			array(
				'label' => __( 'Content Text', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'content_text_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-tabs .woocommerce-Tabs-panel p',
			)
		);

		$this->add_control(
			'content_text_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs .woocommerce-Tabs-panel p' => 'color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function register_style_attributes_table_controls() {

		$this->start_controls_section(
			'attributes_table_style_section',
			array(
				'label' => __( 'Attributes Table', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		// Table
		$this->add_control(
			'attr_table_heading',
			array(
				'label'     => __( 'Table', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'attr_table_border',
				'label'    => __( 'Border', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-tabs .shop_attributes',
			)
		);

		$this->add_responsive_control(
			'attr_table_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs .shop_attributes' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}; overflow: hidden;',
				),
			)
		);

		// Header Cells (th)
		$this->add_control(
			'attr_th_heading',
			array(
				'label'     => __( 'Header Cells', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'attr_th_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-tabs .shop_attributes th',
			)
		);

		$this->add_control(
			'attr_th_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs .shop_attributes th' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'attr_th_bg_color',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs .shop_attributes th' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'attr_th_border',
				'label'    => __( 'Border', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-tabs .shop_attributes th',
			)
		);

		$this->add_responsive_control(
			'attr_th_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs .shop_attributes th' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		// Value Cells (td)
		$this->add_control(
			'attr_td_heading',
			array(
				'label'     => __( 'Value Cells', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'attr_td_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-tabs .shop_attributes td',
			)
		);

		$this->add_control(
			'attr_td_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs .shop_attributes td' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'attr_td_bg_color',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs .shop_attributes td' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'attr_td_border',
				'label'    => __( 'Border', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-tabs .shop_attributes td',
			)
		);

		$this->add_responsive_control(
			'attr_td_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs .shop_attributes td' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function register_style_average_rating_controls() {

		$this->start_controls_section(
			'average_rating_style_section',
			array(
				'label' => __( 'Average Rating', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		// Title
		$this->add_control(
			'avg_rating_title_heading',
			array(
				'label' => __( 'Title', 'trx-wcext' ),
				'type'  => Controls_Manager::HEADING,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'avg_rating_title_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-tabs #reviews .trx-wcext-average-rating-title',
			)
		);

		$this->add_control(
			'avg_rating_title_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews .trx-wcext-average-rating-title' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'avg_rating_title_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs .trx-wcext-average-rating-title'
					. ', {{WRAPPER}} .trx-wcext-single-product-tabs #reviews h3' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		// Rating Value
		$this->add_control(
			'avg_rating_value_heading',
			array(
				'label'     => __( 'Rating Value', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'avg_rating_value_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-tabs #reviews .trx-wcext-average-rating-value',
			)
		);

		$this->add_control(
			'avg_rating_value_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews .trx-wcext-average-rating-value' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'avg_rating_value_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews .trx-wcext-average-rating-value' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		// Stars
		$this->add_control(
			'avg_rating_stars_heading',
			array(
				'label'     => __( 'Stars', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_responsive_control(
			'avg_rating_stars_size',
			array(
				'label'      => __( 'Size', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'range'      => array(
					'px' => array(
						'min' => 8,
						'max' => 40,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews .trx-wcext-average-rating-stars .star-rating' => 'font-size: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'avg_rating_stars_color_filled',
			array(
				'label'     => __( 'Filled Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews .trx-wcext-average-rating-stars .star-rating span::before' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'avg_rating_stars_color_empty',
			array(
				'label'     => __( 'Empty Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews .trx-wcext-average-rating-stars .star-rating::before' => 'color: {{VALUE}};',
				),
			)
		);

		// Review Count
		$this->add_control(
			'avg_rating_count_heading',
			array(
				'label'     => __( 'Review Count', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'avg_rating_count_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-tabs #reviews .trx-wcext-average-rating-count',
			)
		);

		$this->add_control(
			'avg_rating_count_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews .trx-wcext-average-rating-count' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'avg_rating_count_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews .trx-wcext-average-rating-count' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		// Rating Bars
		$this->add_control(
			'rating_bars_heading',
			array(
				'label'     => __( 'Rating Bars', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_responsive_control(
			'rating_bar_height',
			array(
				'label'      => __( 'Bar Height', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'range'      => array(
					'px' => array(
						'min' => 2,
						'max' => 30,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews .trx-wcext-rating-bar' => 'height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'rating_bar_bg_color',
			array(
				'label'     => __( 'Bar Background', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews .trx-wcext-rating-bar' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'rating_bar_fill_color',
			array(
				'label'     => __( 'Bar Fill Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews .trx-wcext-rating-bar-fill' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'rating_bar_border_radius',
			array(
				'label'      => __( 'Bar Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 20,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews .trx-wcext-rating-bar'
					. ', {{WRAPPER}} .trx-wcext-single-product-tabs #reviews .trx-wcext-rating-bar-fill' => 'border-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'rating_label_typography',
				'label'    => __( 'Label Typography', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-tabs #reviews .trx-wcext-rating-label',
			)
		);

		$this->add_control(
			'rating_label_color',
			array(
				'label'     => __( 'Label Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews .trx-wcext-rating-label' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'rating_percent_typography',
				'label'    => __( 'Percent Typography', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-tabs #reviews .trx-wcext-rating-percent',
			)
		);

		$this->add_control(
			'rating_percent_color',
			array(
				'label'     => __( 'Percent Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews .trx-wcext-rating-percent' => 'color: {{VALUE}};',
				),
			)
		);

		// Container
		$this->add_control(
			'avg_rating_container_heading',
			array(
				'label'     => __( 'Container', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'avg_rating_bg_color',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews .trx-wcext-average-rating:not(.trx-wcext-average-rating-brief)'
					. ', {{WRAPPER}} .trx-wcext-single-product-tabs #reviews .trx-wcext-reviews-popup > .trx-wcext-reviews-summary' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'avg_rating_border',
				'label'    => __( 'Border', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-tabs #reviews .trx-wcext-average-rating:not(.trx-wcext-average-rating-brief)'
					. ', {{WRAPPER}} .trx-wcext-single-product-tabs #reviews .trx-wcext-reviews-popup > .trx-wcext-reviews-summary',
			)
		);

		$this->add_responsive_control(
			'avg_rating_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews .trx-wcext-average-rating:not(.trx-wcext-average-rating-brief)'
					. ', {{WRAPPER}} .trx-wcext-single-product-tabs #reviews .trx-wcext-reviews-popup > .trx-wcext-reviews-summary' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'avg_rating_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews .trx-wcext-average-rating:not(.trx-wcext-average-rating-brief)'
					. ', {{WRAPPER}} .trx-wcext-single-product-tabs #reviews .trx-wcext-reviews-popup > .trx-wcext-reviews-summary' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'avg_rating_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews .trx-wcext-average-rating:not(.trx-wcext-average-rating-brief)'
					. ', {{WRAPPER}} .trx-wcext-single-product-tabs #reviews .trx-wcext-reviews-popup > .trx-wcext-reviews-summary' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Return a checkboxes selector in the review form
	 *
	 * @param string $state  The state of the field: normal (or empty) | :focus
	 *
	 * @return string  Selector for all checkboxes in the review form
	 */
	private function review_form_checkboxes_selectors( $state = '' ) {
		if ( $state == 'normal' ) {
			$state = '';
		}
		$selectors = '';
		if ( $this->is_theme_feature_active( 'checkbox_input_with_before_element' ) ) {
			$selectors .= ( ! empty( $selectors ) ? ', ' : '' ) .  '{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #review_form_wrapper #respond input[type="checkbox"]' . $state . ':before';
		}
		if ( $this->is_theme_feature_active( 'checkbox_label_with_before_element' ) ) {
			$selectors .= ( ! empty( $selectors ) ? ', ' : '' ) .  '{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #review_form_wrapper #respond input[type="checkbox"]' . $state . ' + label:before';
		}
		if ( ! $this->is_theme_feature_active( 'checkbox_input_with_before_element' ) && ! $this->is_theme_feature_active( 'checkbox_label_with_before_element' ) ) {
			$selectors .= ( ! empty( $selectors ) ? ', ' : '' ) .  '{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #review_form_wrapper #respond input[type="checkbox"]' . $state;
		}
		return $selectors;
	}

	protected function register_style_review_popup_controls() {

		$this->start_controls_section(
			'review_popup_modal_style_section',
			array(
				'label' => __( 'Review Popup', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'review_style' => 'popup',
				),
			)
		);

		// Trigger Button
		$this->add_control(
			'review_popup_button_heading',
			array(
				'label'     => __( 'Trigger Button', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'review_popup_button_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-tabs #reviews.trx-wcext-reviews-popup .trx-wcext-reviews-popup-trigger',
			)
		);

		$this->start_controls_tabs( 'review_popup_button_tabs' );

		// Normal
		$this->start_controls_tab(
			'review_popup_button_tab_normal',
			array(
				'label' => __( 'Normal', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'review_popup_button_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews.trx-wcext-reviews-popup .trx-wcext-reviews-popup-trigger' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'review_popup_button_bg_color',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews.trx-wcext-reviews-popup .trx-wcext-reviews-popup-trigger' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'      => 'review_popup_button_border',
				'label'     => __( 'Border', 'trx-wcext' ),
				'selector'  => '{{WRAPPER}} .trx-wcext-single-product-tabs #reviews.trx-wcext-reviews-popup .trx-wcext-reviews-popup-trigger',
			)
		);

		$this->add_responsive_control(
			'review_popup_button_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews.trx-wcext-reviews-popup .trx-wcext-reviews-popup-trigger' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'review_popup_button_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-tabs #reviews.trx-wcext-reviews-popup .trx-wcext-reviews-popup-trigger',
			)
		);

		$this->add_responsive_control(
			'review_popup_button_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews.trx-wcext-reviews-popup .trx-wcext-reviews-popup-trigger' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'review_popup_button_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews.trx-wcext-reviews-popup .trx-wcext-reviews-popup-trigger' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_tab();

		// Hover
		$this->start_controls_tab(
			'review_popup_button_tab_hover',
			array(
				'label' => __( 'Hover', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'review_popup_button_color_hover',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews.trx-wcext-reviews-popup .trx-wcext-reviews-popup-trigger:hover' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'review_popup_button_bg_color_hover',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews.trx-wcext-reviews-popup .trx-wcext-reviews-popup-trigger:hover' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'      => 'review_popup_button_border_hover',
				'label'     => __( 'Border', 'trx-wcext' ),
				'selector'  => '{{WRAPPER}} .trx-wcext-single-product-tabs #reviews.trx-wcext-reviews-popup .trx-wcext-reviews-popup-trigger:hover',
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'review_popup_button_shadow_hover',
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-tabs #reviews.trx-wcext-reviews-popup .trx-wcext-reviews-popup-trigger:hover',
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		// Popup Content
		$this->add_control(
			'review_popup_modal_heading',
			array(
				'label'     => __( 'Modal', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'review_popup_modal_bg_color',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews.trx-wcext-reviews-popup .trx-wcext-reviews-popup-content' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'      => 'review_popup_modal_border',
				'label'     => __( 'Border', 'trx-wcext' ),
				'separator' => 'before',
				'selector'  => '{{WRAPPER}} .trx-wcext-single-product-tabs #reviews.trx-wcext-reviews-popup .trx-wcext-reviews-popup-content',
			)
		);

		$this->add_responsive_control(
			'review_popup_modal_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews.trx-wcext-reviews-popup .trx-wcext-reviews-popup-content' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'review_popup_modal_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews.trx-wcext-reviews-popup .trx-wcext-reviews-popup-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'review_popup_modal_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-tabs #reviews.trx-wcext-reviews-popup .trx-wcext-reviews-popup-content',
			)
		);

		// Close Button
		$this->add_control(
			'review_popup_close_heading',
			array(
				'label'     => __( 'Close', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->start_controls_tabs( 'review_popup_close_tabs' );

		// Normal
		$this->start_controls_tab(
			'review_popup_close_tab_normal',
			array(
				'label' => __( 'Normal', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'review_popup_close_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews.trx-wcext-reviews-popup .trx-wcext-reviews-popup-close' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'review_popup_close_bg_color',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews.trx-wcext-reviews-popup .trx-wcext-reviews-popup-close' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'      => 'review_popup_close_border',
				'label'     => __( 'Border', 'trx-wcext' ),
				'selector'  => '{{WRAPPER}} .trx-wcext-single-product-tabs #reviews.trx-wcext-reviews-popup .trx-wcext-reviews-popup-close',
			)
		);

		$this->add_responsive_control(
			'review_popup_close_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews.trx-wcext-reviews-popup .trx-wcext-reviews-popup-close' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'review_popup_close_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-tabs #reviews.trx-wcext-reviews-popup .trx-wcext-reviews-popup-close',
			)
		);

		$this->add_responsive_control(
			'review_popup_close_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews.trx-wcext-reviews-popup .trx-wcext-reviews-popup-close' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'review_popup_close_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews.trx-wcext-reviews-popup .trx-wcext-reviews-popup-close' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_tab();

		// Hover
		$this->start_controls_tab(
			'review_popup_close_tab_hover',
			array(
				'label' => __( 'Hover', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'review_popup_close_color_hover',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews.trx-wcext-reviews-popup .trx-wcext-reviews-popup-close:hover' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'review_popup_close_bg_color_hover',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews.trx-wcext-reviews-popup .trx-wcext-reviews-popup-close:hover' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'      => 'review_popup_close_border_hover',
				'label'     => __( 'Border', 'trx-wcext' ),
				'selector'  => '{{WRAPPER}} .trx-wcext-single-product-tabs #reviews.trx-wcext-reviews-popup .trx-wcext-reviews-popup-close:hover',
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'review_popup_close_shadow_hover',
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-tabs #reviews.trx-wcext-reviews-popup .trx-wcext-reviews-popup-close:hover',
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		// Overlay
		$this->add_control(
			'review_popup_overlay_heading',
			array(
				'label'     => __( 'Overlay', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'review_popup_overlay_bg_color',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews.trx-wcext-reviews-popup .trx-wcext-reviews-popup-overlay' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function register_style_review_form_controls() {

		$this->start_controls_section(
			'review_form_style_section',
			array(
				'label' => __( 'Review Form', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		// Form Title
		$this->add_control(
			'review_form_title_heading',
			array(
				'label' => __( 'Form Title', 'trx-wcext' ),
				'type'  => Controls_Manager::HEADING,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'review_form_title_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #review_form_wrapper #respond .comment-reply-title',
			)
		);

		$this->add_control(
			'review_form_title_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #review_form_wrapper #respond .comment-reply-title' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'review_form_title_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #review_form_wrapper #respond .comment-reply-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		// Labels
		$this->add_control(
			'review_form_labels_heading',
			array(
				'label'     => __( 'Labels', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'review_form_label_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #review_form_wrapper #respond label',
			)
		);

		$this->add_control(
			'review_form_label_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #review_form_wrapper #respond label' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'review_form_label_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #review_form_wrapper #respond label' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		// Input Fields
		$this->add_control(
			'review_form_inputs_heading',
			array(
				'label'     => __( 'Input Fields', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'review_form_input_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-tabs #reviews # #respond input:not([type="submit"]), {{WRAPPER}} .trx-wcext-single-product-tabs #reviews #review_form_wrapper #respond textarea',
			)
		);

		$this->add_control(
			'review_form_input_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #review_form_wrapper #respond input:not([type="submit"]), {{WRAPPER}} .trx-wcext-single-product-tabs #reviews #review_form_wrapper #respond textarea' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'review_form_input_bg_color',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #review_form_wrapper #respond input:not([type="submit"]), {{WRAPPER}} .trx-wcext-single-product-tabs #reviews #review_form_wrapper #respond textarea' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'review_form_input_border',
				'label'    => __( 'Border', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #review_form_wrapper #respond input:not([type="submit"]), {{WRAPPER}} .trx-wcext-single-product-tabs #reviews #review_form_wrapper #respond textarea',
			)
		);

		$this->add_responsive_control(
			'review_form_input_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #review_form_wrapper #respond input:not([type="submit"]), {{WRAPPER}} .trx-wcext-single-product-tabs #reviews #review_form_wrapper #respond textarea' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'review_form_input_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #review_form_wrapper #respond input:not([type="submit"]), {{WRAPPER}} .trx-wcext-single-product-tabs #reviews #review_form_wrapper #respond textarea' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		// Checkboxes
		$this->add_control(
			'review_form_checkboxes_heading',
			array(
				'label'     => __( 'Checkboxes', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->start_controls_tabs( 'review_form_checkboxes_style_tabs' );

		$this->start_controls_tab(
			'review_form_checkboxes_style_tab_normal',
			array(
				'label'     => __( 'Normal', 'trx-wcext' )
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'review_form_checkboxes_bg',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => $this->review_form_checkboxes_selectors()
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'        => 'review_form_checkboxes_border',
				'label'       => __( 'Border', 'trx-wcext' ),
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => $this->review_form_checkboxes_selectors()
			)
		);

		$this->add_responsive_control(
			'review_form_checkboxes_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					$this->review_form_checkboxes_selectors() => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				)
			)
		);

		$this->add_responsive_control(
			'review_form_checkboxes_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					$this->review_form_checkboxes_selectors() => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				)
			)
		);

		$this->add_responsive_control(
			'review_form_checkboxes_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					$this->review_form_checkboxes_selectors() => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				)
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'      => 'review_form_checkboxes_box_shadow',
				'selector'  => $this->review_form_checkboxes_selectors()
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'review_form_checkboxes_style_tab_focus',
			array(
				'label'     => __( 'Focus', 'trx-wcext' )
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'review_form_checkboxes_bg_focus',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => $this->review_form_checkboxes_selectors( ':focus' )
			)
		);

		$this->add_control(
			'review_form_checkboxes_border_color_focus',
			array(
				'label'     => __( 'Border Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					$this->review_form_checkboxes_selectors( ':focus' ) => 'border-color: {{VALUE}}',
				)
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'      => 'review_form_checkboxes_box_shadow_focus',
				'selector'  => $this->review_form_checkboxes_selectors( ':focus' )
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'review_form_checkboxes_style_tab_checked',
			array(
				'label'     => __( 'Checked', 'trx-wcext' )
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'review_form_checkboxes_bg_checked',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => $this->review_form_checkboxes_selectors( ':checked' )
			)
		);

		$this->add_control(
			'review_form_checkboxes_border_color_checked',
			array(
				'label'     => __( 'Border Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					$this->review_form_checkboxes_selectors( ':checked' ) => 'border-color: {{VALUE}}',
				)
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'      => 'review_form_checkboxes_box_shadow_checked',
				'selector'  => $this->review_form_checkboxes_selectors( ':checked' )
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		// Stars
		$this->add_control(
			'review_form_stars_heading',
			array(
				'label'     => __( 'Stars', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_responsive_control(
			'review_form_stars_size',
			array(
				'label'      => __( 'Size', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'range'      => array(
					'px' => array(
						'min' => 8,
						'max' => 40,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #review_form_wrapper #respond .comment-form-rating .stars a' => 'font-size: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'review_form_stars_color_filled',
			array(
				'label'     => __( 'Filled Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #review_form_wrapper #respond .comment-form-rating .stars.selected a:before' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'review_form_stars_color_empty',
			array(
				'label'     => __( 'Empty Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #review_form_wrapper #respond .comment-form-rating .stars:not(.selected) a:before'
					. ', {{WRAPPER}} .trx-wcext-single-product-tabs #reviews #review_form_wrapper #respond .comment-form-rating .stars.selected a.active ~ a:before' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'review_form_stars_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #review_form_wrapper #respond .comment-form-rating .stars' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		// Submit Button
		$this->add_control(
			'review_form_btn_heading',
			array(
				'label'     => __( 'Submit Button', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'review_form_btn_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #review_form_wrapper #respond .form-submit .submit',
			)
		);

		$this->start_controls_tabs( 'review_form_btn_tabs' );

		// Normal
		$this->start_controls_tab(
			'review_form_btn_tab_normal',
			array(
				'label' => __( 'Normal', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'review_form_btn_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #review_form_wrapper #respond .form-submit .submit' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'review_form_btn_bg_color',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #review_form_wrapper #respond .form-submit .submit' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_tab();

		// Hover
		$this->start_controls_tab(
			'review_form_btn_tab_hover',
			array(
				'label' => __( 'Hover', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'review_form_btn_color_hover',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #review_form_wrapper #respond .form-submit .submit:hover' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'review_form_btn_bg_color_hover',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #review_form_wrapper #respond .form-submit .submit:hover' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'      => 'review_form_btn_border',
				'label'     => __( 'Border', 'trx-wcext' ),
				'separator' => 'before',
				'selector'  => '{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #review_form_wrapper #respond .form-submit .submit',
			)
		);

		$this->add_responsive_control(
			'review_form_btn_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #review_form_wrapper #respond .form-submit .submit' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'review_form_btn_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #review_form_wrapper #respond .form-submit .submit' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		// Form Container
		$this->add_control(
			'review_form_container_heading',
			array(
				'label'     => __( 'Container', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'review_form_bg_color',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #review_form_wrapper' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'review_form_border',
				'label'    => __( 'Border', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #review_form_wrapper',
			)
		);

		$this->add_responsive_control(
			'review_form_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #review_form_wrapper' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'review_form_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #review_form_wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function register_style_reviews_list_controls() {

		$this->start_controls_section(
			'reviews_list_style_section',
			array(
				'label' => __( 'Reviews List', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'reviews_list_gaps',
			[
				'label' => esc_html__( 'Gaps', 'trx-wcext' ),
				'type' => Controls_Manager::GAPS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'placeholder' => [
					'row' => '4',
					'column' => '20',
				],
				'default' => [
					'unit' => 'px',
				],
				'validators' => [
					'Number' => [
						'min' => 0,
					],
				],
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #comments .commentlist li .comment_container' => 'gap: {{ROW}}{{UNIT}} {{COLUMN}}{{UNIT}};',
				),
			]
		);

		// List Title
		$this->add_control(
			'reviews_list_title_heading',
			array(
				'label' => __( 'List Title', 'trx-wcext' ),
				'type'  => Controls_Manager::HEADING,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'reviews_list_title_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #comments .woocommerce-Reviews-title',
			)
		);

		$this->add_control(
			'reviews_list_title_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #comments .woocommerce-Reviews-title' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'reviews_list_title_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #comments .woocommerce-Reviews-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		// Review Item
		$this->add_control(
			'review_item_heading',
			array(
				'label'     => __( 'Review Item', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'review_item_bg_color',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #comments .commentlist li' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'review_item_bd_color',
			array(
				'label'     => __( 'Border Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #comments .commentlist li' => 'border-color: {{VALUE}};',
				),
			)
		);

		// $this->add_group_control(
		// 	Group_Control_Border::get_type(),
		// 	array(
		// 		'name'     => 'review_item_border',
		// 		'label'    => __( 'Border', 'trx-wcext' ),
		// 		'selector' => '{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #comments .commentlist li',
		// 	)
		// );

		// $this->add_responsive_control(
		// 	'review_item_border_radius',
		// 	array(
		// 		'label'      => __( 'Border Radius', 'trx-wcext' ),
		// 		'type'       => Controls_Manager::DIMENSIONS,
		// 		'size_units' => [ 'px', '%', 'em', 'rem' ],
		// 		'selectors'  => array(
		// 			'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #comments .commentlist li' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
		// 		),
		// 	)
		// );

		$this->add_responsive_control(
			'review_item_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #comments .commentlist li' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'review_item_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #comments .commentlist li' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		// Author
		$this->add_control(
			'review_author_heading',
			array(
				'label'     => __( 'Author', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_responsive_control(
			'review_author_width',
			array(
				'label'      => __( 'Column Width', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #comments .commentlist li .comment_container .meta' => 'width: {{SIZE}}{{UNIT}};',
				),
				'condition'  => array(
					'review_style!' => 'sticky'
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'review_author_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #comments .commentlist li .comment_container .woocommerce-review__author',
			)
		);

		$this->add_control(
			'review_author_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #comments .commentlist li .comment_container .woocommerce-review__author' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'review_author_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #comments .commentlist li .comment_container .woocommerce-review__author' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		// Date
		$this->add_control(
			'review_date_heading',
			array(
				'label'     => __( 'Date', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'review_date_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #comments .commentlist li .comment_container .woocommerce-review__published-date',
			)
		);

		$this->add_control(
			'review_date_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #comments .commentlist li .comment_container .woocommerce-review__published-date' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'review_date_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #comments .commentlist li .comment_container .woocommerce-review__published-date' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		// Stars
		$this->add_control(
			'review_stars_heading',
			array(
				'label'     => __( 'Stars', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_responsive_control(
			'review_stars_size',
			array(
				'label'      => __( 'Size', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'range'      => array(
					'px' => array(
						'min' => 8,
						'max' => 40,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #comments .commentlist li .comment_container .star-rating' => 'font-size: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'review_stars_color_filled',
			array(
				'label'     => __( 'Filled Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #comments .commentlist li .comment_container .star-rating span::before' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'review_stars_color_empty',
			array(
				'label'     => __( 'Empty Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #comments .commentlist li .comment_container .star-rating::before' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'review_stars_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #comments .commentlist li .comment_container .star-rating' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		// Comment Text
		$this->add_control(
			'review_text_heading',
			array(
				'label'     => __( 'Comment Text', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'review_text_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #comments .commentlist li .comment_container .description p',
			)
		);

		$this->add_control(
			'review_text_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #comments .commentlist li .comment_container .description p' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'review_text_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #comments .commentlist li .comment_container .description' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		// Comment Block
		$this->add_control(
			'review_text_block_heading',
			array(
				'label'     => __( 'Comment Block', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'condition' => array(
					'review_style!' => 'sticky',
				),
			)
		);

		$this->add_control(
			'review_text_block_bg_color',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #comments .commentlist li .comment-text' => 'background-color: {{VALUE}};',
				),
				'condition' => array(
					'review_style!' => 'sticky',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'review_text_block_border',
				'label'    => __( 'Border', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #comments .commentlist li .comment-text',
				'condition' => array(
					'review_style!' => 'sticky',
				),
			)
		);

		$this->add_responsive_control(
			'review_text_block_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #comments .commentlist li .comment-text' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
				'condition' => array(
					'review_style!' => 'sticky',
				),
			)
		);

		$this->add_responsive_control(
			'review_text_block_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #comments .commentlist li .comment-text' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
				'condition' => array(
					'review_style!' => 'sticky',
				),
			)
		);

		// Avatar
		$this->add_control(
			'review_avatar_heading',
			array(
				'label'     => __( 'Avatar', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_responsive_control(
			'review_avatar_size',
			array(
				'label'      => __( 'Size', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'range'      => array(
					'px' => array(
						'min' => 20,
						'max' => 120,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #comments .commentlist li  .comment_container img.avatar' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'review_avatar_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #comments .commentlist li .comment_container img.avatar' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'review_avatar_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs #reviews #comments .commentlist li .comment_container img.avatar' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-tabs',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'        => 'container_border',
				'label'       => __( 'Border', 'trx-wcext' ),
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => '{{WRAPPER}} .trx-wcext-single-product-tabs',
			)
		);

		$this->add_responsive_control(
			'container_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}; overflow: hidden;',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'container_box_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-tabs',
			)
		);

		$this->add_responsive_control(
			'container_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-tabs' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .trx-wcext-single-product-tabs' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}


	/*-----------------------------------------------------------------------------------*/
	/*	RENDER
	/*-----------------------------------------------------------------------------------*/

	/**
	 * Override comments template to use our custom reviews layout.
	 *
	 * The selected layout (classic|sticky|popup) is set on the instance
	 * by render_widget_content() before the filter is registered, so the
	 * matching template file is loaded for the Reviews tab.
	 *
	 * @param string $template Default template path.
	 * @return string
	 */
	public function override_comments_template( $template ) {
		$style = in_array( $this->review_style, array( 'classic', 'sticky', 'popup' ), true ) ? $this->review_style : 'classic';
		$custom = __DIR__ . '/templates/single-product-reviews-' . $style . '.php';
		if ( file_exists( $custom ) ) {
			return $custom;
		}
		return $template;
	}

	/**
	 * Active review-tab layout for the current render() call.
	 *
	 * @var string  One of: classic, sticky, popup.
	 */
	protected $review_style = 'classic';

	/**
	 * Settings made available to the reviews template (loaded via the
	 * `comments_template` filter, outside the widget's render scope).
	 * Static so the template can pull values without holding the instance.
	 *
	 * @var array
	 */
	public static $reviews_template_settings = array();

	protected function render_widget_content( $product ) {
		// Load scripts
		do_action( 'trx_wcext_action/load_scripts', 'single-product-tabs' );

		// Ensure comments template is available for the Reviews tab
		if ( ! function_exists( 'comments_template' ) ) {
			require_once ABSPATH . WPINC . '/comment-template.php';
		}

		$settings          = $this->get_settings_for_display();
		$show_as_accordion = ! empty( $settings['show_as_accordion'] ) && 'yes' === $settings['show_as_accordion'];

		// "Size Guide in Attributes" — the Size Guide module only registers its
		// attribute-button injection on real product pages (is_product()), so it is
		// absent in the Elementor editor/preview and the button never shows there.
		// Manage the injection ourselves for the duration of this widget's render:
		// add it when missing (editor parity with the frontend) or remove it when the
		// switcher is off (suppress the button for this widget on a real product page).
		// Pick the reviews template variant before the filter fires.
		$this->review_style = ! empty( $settings['review_style'] ) ? $settings['review_style'] : 'classic';

		// Hand a few widget settings to the reviews template (it is loaded
		// outside the render scope by the comments_template filter).
		self::$reviews_template_settings = array(
			'popup_button_text'   => isset( $settings['review_popup_button_text'] ) ? $settings['review_popup_button_text'] : '',
			'review_style'        => $this->review_style,
			'show_average_rating' => ! isset( $settings['review_show_average_rating'] ) || 'yes' === $settings['review_show_average_rating'],
			'show_stars_details'  => ! isset( $settings['review_show_stars_details'] ) || 'yes' === $settings['review_show_stars_details'],
			'show_list_title'     => ! isset( $settings['review_show_list_title'] ) || 'yes' === $settings['review_show_list_title'],
		);

		// Override the reviews template with our custom layout
		add_filter( 'comments_template', array( $this, 'override_comments_template' ), 999 );

		// "Show Tabs" + "Exclude Tabs" — prune the woocommerce_product_tabs list.
		// Show Tabs intersects (skipped when "All tabs" is selected); Exclude Tabs
		// then removes the listed keys. Either control alone, or both together,
		// register a single filter at priority 99 (after the WooCommerce core tabs at 10).
		$selected_tabs = isset( $settings['show_tabs'] ) ? (array) $settings['show_tabs'] : array( 'all' );
		$exclude_tabs  = isset( $settings['exclude_tabs'] ) ? (array) $settings['exclude_tabs'] : array();
		$has_show      = ! empty( $selected_tabs ) && ! in_array( 'all', $selected_tabs, true );
		$has_exclude   = ! empty( $exclude_tabs );
		$prune_filter  = null;
		if ( $has_show || $has_exclude ) {
			$allow_list   = $has_show ? $selected_tabs : null;
			$exclude_list = $has_exclude ? $exclude_tabs : array();
			$prune_filter = function( $tabs ) use ( $allow_list, $exclude_list ) {
				if ( ! is_array( $tabs ) ) {
					return $tabs;
				}
				if ( null !== $allow_list ) {
					$tabs = array_intersect_key( $tabs, array_flip( $allow_list ) );
				}
				if ( ! empty( $exclude_list ) ) {
					$tabs = array_diff_key( $tabs, array_flip( $exclude_list ) );
				}
				return $tabs;
			};
			add_filter( 'woocommerce_product_tabs', $prune_filter, 99 );
		}

		// Single-tab title strip: when the post-filter list has 0 or 1 entries
		// and the "Show Single Tab Title" toggle is off, hide the title strip
		// (ul.tabs in standard mode, accordion headers in accordion mode).
		// The filter is run once here to count the final list; tab callbacks
		// are not invoked at this stage. Resolver results are cached per request
		// so the second call inside the template is essentially free.
		$final_tabs        = apply_filters( 'woocommerce_product_tabs', array() );
		$show_single_title = ! empty( $settings['show_single_tab_title'] ) && 'yes' === $settings['show_single_tab_title'];
		$hide_title_strip  = count( $final_tabs ) <= 1 && ! $show_single_title;

		$this->add_render_attribute( 'wrapper', 'class', 'trx-wcext-single-product-tabs' );
		$this->add_render_attribute( 'wrapper', 'class', 'trx-wcext-single-product-tabs-review-' . esc_attr( $this->review_style ) );
		if ( $show_as_accordion ) {
			$this->add_render_attribute( 'wrapper', 'class', 'trx-wcext-single-product-tabs-accordion' );
		}
		if ( $hide_title_strip ) {
			$this->add_render_attribute( 'wrapper', 'class', 'trx-wcext-single-product-tabs-hide-titles' );
		}
		?>
		<div <?php $this->print_render_attribute_string( 'wrapper' ); ?>>
			<?php
			if ( $show_as_accordion ) {
				$this->render_accordion( $settings );
			} else {
				wc_get_template( 'single-product/tabs/tabs.php' );
			}
			?>
		</div>
		<?php

		if ( $prune_filter ) {
			remove_filter( 'woocommerce_product_tabs', $prune_filter, 99 );
		}

		// Remove the override so it doesn't affect other templates
		remove_filter( 'comments_template', array( $this, 'override_comments_template' ), 999 );
	}

	/**
	 * Render product tabs as an accordion.
	 *
	 * Builds the same set of tabs returned by the woocommerce_product_tabs
	 * filter, but emits each one as an accordion item (header + panel) so the
	 * native WooCommerce panel callbacks still run unchanged.
	 *
	 * @param array $settings  Widget settings (icons, toggle mode).
	 */
	protected function render_accordion( $settings ) {
		$product_tabs = apply_filters( 'woocommerce_product_tabs', array() );

		if ( empty( $product_tabs ) ) {
			return;
		}

		$toggle_mode = ! empty( $settings['accordion_toggle_mode'] ) && 'yes' === $settings['accordion_toggle_mode'] ? 'yes' : 'no';

		$icon_closed = '';
		if ( ! empty( $settings['accordion_icon_closed']['value'] ) ) {
			ob_start();
			Icons_Manager::render_icon( $settings['accordion_icon_closed'], array( 'aria-hidden' => 'true' ) );
			$icon_closed = ob_get_clean();
		}

		$icon_opened = '';
		if ( ! empty( $settings['accordion_icon_opened']['value'] ) ) {
			ob_start();
			Icons_Manager::render_icon( $settings['accordion_icon_opened'], array( 'aria-hidden' => 'true' ) );
			$icon_opened = ob_get_clean();
		}
		?>
		<div class="trx-wcext-accordion" data-toggle-mode="<?php echo esc_attr( $toggle_mode ); ?>">
			<?php $first = true; foreach ( $product_tabs as $key => $product_tab ) : ?>
				<div class="trx-wcext-accordion-item <?php echo esc_attr( $key ); ?>_tab<?php echo $first ? ' active' : ''; ?>">
					<h3 class="trx-wcext-accordion-header">
						<a href="#tab-<?php echo esc_attr( $key ); ?>" class="trx-wcext-accordion-toggle">
							<span class="trx-wcext-accordion-title">
								<?php echo wp_kses_post( apply_filters( 'woocommerce_product_' . $key . '_tab_title', $product_tab['title'], $key ) ); ?>
							</span>
							<?php if ( $icon_closed || $icon_opened ) : ?>
								<span class="trx-wcext-accordion-icons" aria-hidden="true">
									<?php if ( $icon_closed ) : ?>
										<span class="trx-wcext-accordion-icon trx-wcext-accordion-icon-closed"><?php echo wp_kses( $icon_closed, 'trx-wcext-kses-content' ); ?></span>
									<?php endif; ?>
									<?php if ( $icon_opened ) : ?>
										<span class="trx-wcext-accordion-icon trx-wcext-accordion-icon-opened"><?php echo wp_kses( $icon_opened, 'trx-wcext-kses-content' ); ?></span>
									<?php endif; ?>
								</span>
							<?php endif; ?>
						</a>
					</h3>
					<div class="woocommerce-Tabs-panel woocommerce-Tabs-panel--<?php echo esc_attr( $key ); ?> panel entry-content wc-tab" id="tab-<?php echo esc_attr( $key ); ?>">
						<?php
						if ( isset( $product_tab['callback'] ) ) {
							call_user_func( $product_tab['callback'], $key, $product_tab );
						}
						?>
					</div>
				</div>
			<?php $first = false; endforeach; ?>
		</div>
		<?php
	}
}
