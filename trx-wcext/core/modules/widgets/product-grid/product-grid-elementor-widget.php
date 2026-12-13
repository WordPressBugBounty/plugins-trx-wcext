<?php
namespace TrxWcext\Core\Modules\Widgets\ProductGrid;

use TrxWcext\Plugin;
use TrxWcext\Core\Api\Elementor\BaseWidget as BaseElementorWidget;
use TrxWcext\Core\Api\Elementor\Controls\Transition\TransitionControl;

use Elementor\Controls_Manager;
use Elementor\Icons_Manager;
use Elementor\Repeater;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Css_Filter;
use Elementor\Group_Control_Text_Shadow;
use Elementor\Core\Kits\Documents\Tabs\Global_Colors;
use Elementor\Core\Kits\Documents\Tabs\Global_Typography;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

class ProductGridElementorWidget extends BaseElementorWidget {

	use ProductGridElementorWidgetQuickViewSettings;
	use ProductGridElementorWidgetSwatchesSettings;

	protected $_has_template_content = false;

	/**
	 * Query object
	 *
	 * @var \WP_Query|null
	 */
	public static $query;

	/**
	 * Query args
	 *
	 * @var array
	 */
	public static $query_args;

	/**
	 * Catalog display mode resolved for the current render.
	 *
	 * One of 'products', 'subcategories' or 'both' — see resolve_display_mode().
	 *
	 * @var string
	 */
	protected static $display_mode = 'products';

	/**
	 * Category term ID whose children are listed when the mode shows category tiles.
	 *
	 * @var int
	 */
	protected static $display_parent_id = 0;

	/**
	 * Retrieve widget name.
	 *
	 * @since 1.0
	 * @access public
	 *
	 * @return string Widget name.
	 */
	public function get_name() {
		return 'trx-wcext-product-grid';
	}

	/**
	 * Retrieve widget title.
	 *
	 * @since 1.0
	 * @access public
	 *
	 * @return string Widget title.
	 */
	public function get_title() {
		return __( 'Product Grid', 'trx-wcext' );
	}

	/**
	 * Get widget keywords.
	 *
	 * @since 1.0
	 * @access public
	 *
	 * @return array Widget keywords.
	 */
	public function get_keywords() {
		return [ 'product grid', 'product', 'grid', 'woocommerce', 'account', 'e-commerce', 'shop' ];
	}

	/**
	 * Retrieve widget icon.
	 *
	 * @since 1.0
	 * @access public
	 *
	 * @return string Widget icon.
	 */
	public function get_icon() {
		return 'eicon-products-archive trx-wcext-elementor-widget-icon';
	}

	/**
	 * Retrieve the list of categories the widget belongs to.
	 *
	 * @since 1.0
	 * @access public
	 *
	 * @return array Widget categories.
	 */
	public function get_categories() {
		return array( 'trx-wcext-widgets' );
	}

	/**
	 * Register widget controls.
	 *
	 * Adds different input fields to allow the user to change and customize the widget settings.
	 */
	protected function register_controls() {
        // content tab.
		$this->register_content_general_section();
		$this->register_content_display_options_section();
		$this->register_content_carousel_section();
		$this->register_content_query_section();
		$this->register_content_pagination_section();
		$this->register_content_add_to_cart_section();
		$this->register_content_quick_view_section();
		$this->register_content_ribbon_section();

		// Style tab.
		$this->register_style_general_section();
		$this->register_style_carousel_section();
		$this->register_style_heading_section();
		$this->register_style_image_section();
		$this->register_style_product_actions_section();
		$this->register_style_product_buttons_section();
		$this->register_style_box_section();
		if ( $this->is_woo_brand_supported() ) {
			$this->register_style_brand_section();
		}
		$this->register_style_title_section();
		$this->register_style_cat_section();
		$this->register_style_product_excerpt_section();
		$this->register_style_product_price_section();
		$this->register_style_product_rating_section();
		$this->register_style_product_swatches_general_section();
		$this->register_style_product_swatches_list_section();
		$this->register_style_product_swatches_color_section();
		$this->register_style_product_swatches_image_section();
		$this->register_style_product_swatches_button_section();
		$this->register_style_product_cta_section();
		$this->register_style_sale_section();
		$this->register_style_featured_section();
		$this->register_style_sold_out_section();
		$this->register_style_pagination_section();
		$this->register_style_pf_load_more_section();
		$this->register_style_loader_section();
		$this->register_style_quick_view_section();
		$this->register_style_quick_view_modal_section();
		$this->register_style_quick_view_content_section();
		$this->register_style_quick_view_slider_section();
		$this->register_style_empty_section();
	}

    /*-----------------------------------------------------------------------------------*/
	/*	CONTENT TAB
	/*-----------------------------------------------------------------------------------*/

	/**
	 * Content Tab: General
	 *
	 * @return void
	 */
	public function register_content_general_section() {

		$this->start_controls_section(
			'general_section',
			array(
				'label' => __( 'General', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'layout_type',
			array(
				'label'   => __( 'Layout', 'trx-wcext' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'grid',
				'options' => array(
					'grid'     => __( 'Grid', 'trx-wcext' ),
					'carousel' => __( 'Carousel', 'trx-wcext' ),
				),
			)
		);

		// Visual preset. "Default" keeps the existing customizable structure;
		// "Brief 1" / "Brief 2" lock layout/elements into a horizontal card with a fixed set of segments.
		$this->add_control(
			'style',
			array(
				'label'        => __( 'Style', 'trx-wcext' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => 'default',
				'options'      => array(
					'default' => __( 'Default', 'trx-wcext' ),
					'brief_1' => __( 'Brief 1', 'trx-wcext' ),
					'brief_2' => __( 'Brief 2', 'trx-wcext' ),
				),
				'prefix_class' => 'trx-wcext-product-grid-style-',
				'render_type'  => 'template',
			)
		);

		$this->add_responsive_control(
			'columns',
			array(
				'label'          => __( 'Products Per Row', 'trx-wcext' ),
				'type'           => Controls_Manager::SELECT,
				'options'        => array(
					'1' => __( '1 Column', 'trx-wcext' ),
					'2' => __( '2 Columns', 'trx-wcext' ),
					'3' => __( '3 Columns', 'trx-wcext' ),
					'4' => __( '4 Columns', 'trx-wcext' ),
					'5' => __( '5 Columns', 'trx-wcext' ),
					'6' => __( '6 Columns', 'trx-wcext' ),
				),
				'default'        => '3',
				'tablet_default' => '2',
				'mobile_default' => '1',
				'render_type'    => 'template',
				'prefix_class'   => 'trx-wcext-product-grid-columns%s-',
				'condition'      => array(
					'layout_type' => array( 'grid' ),
				),
			)
		);

		$this->add_control(
			'products_numbers',
			array(
				'label'       => __( 'Products Per Page', 'trx-wcext' ),
				'description' => __( 'Choose how many products do you want to be displayed per page', 'trx-wcext' ),
				'type'        => Controls_Manager::NUMBER,
				'min'         => 1,
				'default'     => 6,
				'condition'   => array(
					'layout_type' => array( 'grid' ),
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Content Tab: Display Options
	 */
	public function register_content_display_options_section() {

		$this->start_controls_section(
			'section_content_field',
			array(
				'label' => __( 'Display Options', 'trx-wcext' ),
			)
		);

		// Optional widget heading rendered before the products grid. Empty by default.
		$this->add_control(
			'heading_text',
			array(
				'label'       => __( 'Heading', 'trx-wcext' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'label_block' => true,
				'dynamic'     => array( 'active' => true ),
			)
		);

		$this->add_control(
			'heading_html_tag',
			array(
				'label'     => __( 'Heading HTML Tag', 'trx-wcext' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'h2',
				'options'   => Plugin::instance()->utils->get_list_title_tags( '', true ),
				'condition' => array(
					'heading_text!' => '',
				),
			)
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'product_segment',
			array(
				'label'    => __( 'Select Product Segment', 'trx-wcext' ),
				'type'     => Controls_Manager::SELECT,
				'options'  => $this->get_product_blocks(),
				'multiple' => true,
			)
		);

		$repeater->add_control(
			'excerpt_length',
			array(
				'label'     => __( 'Excerpt Length', 'trx-wcext' ),
				'type'      => Controls_Manager::NUMBER,
				'condition' => array(
					'product_segment' => 'desc',
				),
			)
		);

		$repeater->add_control(
			'title_html_tag',
			array(
				'label'     => __( 'HTML Tag', 'trx-wcext' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'h5',
				'options'   => Plugin::instance()->utils->get_list_title_tags( '', true ),
				'condition' => array(
					'product_segment' => 'title',
				),
			)
		);

		$repeater->add_control(
			'price_html_tag',
			array(
				'label'     => __( 'HTML Tag', 'trx-wcext' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'span',
				'options'   => Plugin::instance()->utils->get_list_title_tags( '', true ),
				'condition' => array(
					'product_segment' => 'price',
				),
			)
		);

		// Swatches: where to render — in-place inside the product structure, or moved into
		// the buttons-wrapper block under the image (alongside the "in_buttons" CTA).
		$repeater->add_control(
			'swatches_position',
			array(
				'label'     => __( 'Position', 'trx-wcext' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'default',
				'options'   => array(
					'default'    => __( 'Default', 'trx-wcext' ),
					'in_buttons' => __( 'In Buttons', 'trx-wcext' ),
				),
				'condition' => array(
					'product_segment' => 'swatches',
				),
			)
		);

		// Swatches: which attributes to display ("all" + every registered taxonomy).
		$repeater->add_control(
			'swatches_attributes',
			array(
				'label'       => __( 'Select Attribute', 'trx-wcext' ),
				'type'        => Controls_Manager::SELECT2,
				'multiple'    => true,
				'label_block' => true,
				'default'     => array( 'all' ),
				'options'     => array_merge(
					array( 'all' => __( 'All', 'trx-wcext' ) ),
					$this->get_woo_attribute_taxonomies()
				),
				'condition'   => array(
					'product_segment' => 'swatches',
				),
			)
		);

		// Swatches: maximum number of values shown per attribute; the rest collapse into "+N".
		$repeater->add_control(
			'swatches_max',
			array(
				'label'       => __( 'Max. number', 'trx-wcext' ),
				'type'        => Controls_Manager::NUMBER,
				'min'         => 0,
				'default'     => 0,
				'description' => __( '0 — show all values.', 'trx-wcext' ),
				'condition'   => array(
					'product_segment' => 'swatches',
				),
			)
		);

		// Swatches: presentation style — stacked swatches (block), comma-separated text (inline),
		// or a "Name: value, value" text list (list) with an optional always-visible/hover split.
		$repeater->add_control(
			'swatches_style',
			array(
				'label'     => __( 'Style', 'trx-wcext' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'block',
				'options'   => array(
					'block'  => __( 'Block', 'trx-wcext' ),
					'inline' => __( 'Inline', 'trx-wcext' ),
					'list'   => __( 'List', 'trx-wcext' ),
				),
				'condition' => array(
					'product_segment' => 'swatches',
				),
			)
		);

		// Hide the whole swatches block when it would render a single value (one attribute
		// with a single term/value). Off by default — a lone swatch is still shown.
		$repeater->add_control(
			'swatches_hide_single',
			array(
				'label'        => __( 'Hide Single Swatch', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => '',
				'label_on'     => __( 'Yes', 'trx-wcext' ),
				'label_off'    => __( 'No', 'trx-wcext' ),
				'return_value' => 'yes',
				'description'  => __( 'Hide the swatches block when it contains only one value.', 'trx-wcext' ),
				'condition'    => array(
					'product_segment' => 'swatches',
				),
			)
		);

		// Inline & list styles: separator between values of the same attribute.
		$repeater->add_control(
			'swatches_value_separator',
			array(
				'label'     => __( 'Values Separator', 'trx-wcext' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => ', ',
				'condition' => array(
					'product_segment' => 'swatches',
					'swatches_style'  => array( 'inline', 'list' ),
				),
			)
		);

		// Inline style: separator between different attributes.
		$repeater->add_control(
			'swatches_attribute_separator',
			array(
				'label'     => __( 'Attributes Separator', 'trx-wcext' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => ' / ',
				'condition' => array(
					'product_segment' => 'swatches',
					'swatches_style'  => 'inline',
				),
			)
		);

		// List style: split the attributes into an always-visible block and a block revealed on
		// hover. When off, every attribute is shown at once with no hover behavior.
		$repeater->add_control(
			'swatches_show_on_hover',
			array(
				'label'        => __( 'Show on hover', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'label_on'     => __( 'Yes', 'trx-wcext' ),
				'label_off'    => __( 'No', 'trx-wcext' ),
				'return_value' => 'yes',
				'condition'    => array(
					'product_segment' => 'swatches',
					'swatches_style'  => 'list',
				),
			)
		);

		// List style: attributes selected here are always visible (rendered first, in their own
		// block). Every other attribute goes into a second block that stays hidden until the
		// product card is hovered.
		$repeater->add_control(
			'swatches_always_visible',
			array(
				'label'       => __( 'Always Visible', 'trx-wcext' ),
				'type'        => Controls_Manager::SELECT2,
				'multiple'    => true,
				'label_block' => true,
				'default'     => array(),
				'description' => __( 'Attributes shown by default. The rest appear on hover.', 'trx-wcext' ),
				'options'     => $this->get_woo_attribute_taxonomies(),
				'condition'   => array(
					'product_segment'        => 'swatches',
					'swatches_style'         => 'list',
					'swatches_show_on_hover' => 'yes',
				),
			)
		);

		// List style: maximum height of the hover block before it is clipped behind a fading
		// gradient with a "…" toggle that expands it to its full height.
		$repeater->add_control(
			'swatches_hover_max_height',
			array(
				'label'      => __( 'Max. hover height', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em', 'rem', 'vh' ),
				'default'    => array(
					'unit' => 'px',
					'size' => 120,
				),
				'range'      => array(
					'px'  => array(
						'min' => 20,
						'max' => 500,
					),
					'em'  => array(
						'min'  => 1,
						'max'  => 30,
						'step' => 0.1,
					),
					'rem' => array(
						'min'  => 1,
						'max'  => 30,
						'step' => 0.1,
					),
					'vh'  => array(
						'min' => 5,
						'max' => 80,
					),
				),
				'condition'  => array(
					'product_segment'        => 'swatches',
					'swatches_style'         => 'list',
					'swatches_show_on_hover' => 'yes',
				),
			)
		);

		// Block style: whether to prefix each row with the attribute label. Hidden when
		// the segment is moved into the buttons-wrapper — there is no room for a label there.
		$repeater->add_control(
			'swatches_show_attr_name',
			array(
				'label'        => __( 'Show attribute name', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => '',
				'label_on'     => __( 'Yes', 'trx-wcext' ),
				'label_off'    => __( 'No', 'trx-wcext' ),
				'return_value' => 'yes',
				'condition'    => array(
					'product_segment'   => 'swatches',
					'swatches_style'    => 'block',
					'swatches_position' => 'default',
				),
			)
		);

		// Block style: for variable products, swatches of type "Image" take their picture from
		// the variation that uses this attribute value instead of the image set on the term.
		$repeater->add_control(
			'swatches_image_from_variations',
			array(
				'label'        => __( 'Get Image Attribute from Variations', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => '',
				'label_on'     => __( 'Yes', 'trx-wcext' ),
				'label_off'    => __( 'No', 'trx-wcext' ),
				'return_value' => 'yes',
				'description'  => __( 'For variable products: when an attribute of type "Image" is shown, replace term images with the matching variation image (when a variation uses that attribute value).', 'trx-wcext' ),
				'condition'    => array(
					'product_segment' => 'swatches',
					'swatches_style'  => 'block',
				),
			)
		);

		$this->add_control(
			'product_structure',
			array(
				'label'       => __( 'Product Structure', 'trx-wcext' ),
				'type'        => Controls_Manager::REPEATER,
				'default'     => array_merge(
					$this->is_woo_brand_supported() ? array( array( 'product_segment' => 'brand' ) ) : array(),
					array(
						array( 'product_segment' => 'title' ),
						array( 'product_segment' => 'category' ),
						array( 'product_segment' => 'ratings' ),
						array( 'product_segment' => 'swatches' ),
						array( 'product_segment' => 'price' ),
						array( 'product_segment' => 'cta' ),
					)
				),
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ product_segment }}}',
				'condition'   => array(
					'style' => 'default',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Image_Size::get_type(),
			array(
				'name'      => 'featured_image',
				'default'   => 'full',
			)
		);

		$this->add_control(
			'image_aspect_ratio',
			array(
				'label'   => __( 'Image Aspect Ratio', 'trx-wcext' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'unset',
				'options' => array(
					'unset'    => __( 'Use image original', 'trx-wcext' ),
					'3_4'   => '3:4',
					'5_6'   => '5:6',
					'6_7'   => '6:7',
					'9_16'  => '9:16',
					'1_1'   => '1:1',
					'4_3'   => '4:3',
					'6_5'   => '6:5',
					'7_6'   => '7:6',
					'16_9'  => '16:9',
				),
				'prefix_class' => 'trx-wcext-product-grid-image-aspect-',
				'condition' => array(
					'layout_type' => array( 'grid', 'carousel' ),
				),
			)
		);

		// Brief 2 only: hide the excerpt (short description) block.
		$this->add_control(
			'brief_hide_excerpt',
			array(
				'label'        => __( 'Hide Excerpt', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => '',
				'label_on'     => __( 'Yes', 'trx-wcext' ),
				'label_off'    => __( 'No', 'trx-wcext' ),
				'return_value' => 'yes',
				'condition'    => array(
					'style' => 'brief_2',
				),
			)
		);

		// Brief-only: per-item excerpt length (words). Only applies to "Brief 2".
		$this->add_control(
			'brief_excerpt_length',
			array(
				'label'       => __( 'Excerpt Length', 'trx-wcext' ),
				'description' => __( 'Number of words. 0 — show full short description.', 'trx-wcext' ),
				'type'        => Controls_Manager::NUMBER,
				'min'         => 0,
				'default'     => 15,
				'condition'   => array(
					'style'              => 'brief_2',
					'brief_hide_excerpt' => '',
				),
			)
		);

		// Brief 2 only: hide the "Buy Now" (add-to-cart) button block.
		$this->add_control(
			'brief_hide_buy_now',
			array(
				'label'        => __( 'Hide Buy Now', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => '',
				'label_on'     => __( 'Yes', 'trx-wcext' ),
				'label_off'    => __( 'No', 'trx-wcext' ),
				'return_value' => 'yes',
				'condition'    => array(
					'style' => array( 'brief_1', 'brief_2' ),
				),
			)
		);

		// Brief 1 / Brief 2 only: hide the rating (stars) block.
		$this->add_control(
			'brief_hide_rating',
			array(
				'label'        => __( 'Hide Rating', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => '',
				'label_on'     => __( 'Yes', 'trx-wcext' ),
				'label_off'    => __( 'No', 'trx-wcext' ),
				'return_value' => 'yes',
				'condition'    => array(
					'style' => array( 'brief_1', 'brief_2' ),
				),
			)
		);

		// Brief 1 / Brief 2 only: HTML tag for the title element.
		$this->add_control(
			'brief_title_html_tag',
			array(
				'label'     => __( 'Title HTML Tag', 'trx-wcext' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'h5',
				'options'   => Plugin::instance()->utils->get_list_title_tags( '', true ),
				'condition' => array(
					'style' => array( 'brief_1', 'brief_2' ),
				),
			)
		);

		// Brief 1 / Brief 2 only: HTML tag for the price element.
		$this->add_control(
			'brief_price_html_tag',
			array(
				'label'     => __( 'Price HTML Tag', 'trx-wcext' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'span',
				'options'   => Plugin::instance()->utils->get_list_title_tags( '', true ),
				'condition' => array(
					'style' => array( 'brief_1', 'brief_2' ),
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Content Tab: Add To Cart
	 */
	public function register_content_add_to_cart_section() {

		$this->start_controls_section(
			'section_add_to_cart',
			array(
				'label'     => __( 'Add To Cart', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'cta_position',
			array(
				'label'     => __( 'Add to Cart Position', 'trx-wcext' ),
				'type'      => Controls_Manager::SELECT,
				'options'   => array(
					'default' => __( 'Default', 'trx-wcext' ),
					'in_actions' => __( 'In Actions', 'trx-wcext' ),
					'in_buttons' => __( 'In Buttons', 'trx-wcext' ),
				),
				'default'   => 'default',
				'condition' => array(
					'style' => 'default',
				),
			)
		);

		$this->add_control(
			'cta_buy_now_label',
			array(
				'label'   => __( 'Buy Now Text', 'trx-wcext' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'Buy Now', 'trx-wcext' ),
				'condition' => array(
					'cta_position' => array( 'default', 'in_buttons' )
				),
			)
		);

		$this->add_control(
			'cta_read_more_label',
			array(
				'label'   => __( 'Read More Text', 'trx-wcext' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'Read More', 'trx-wcext' ),
				'condition' => array(
					'cta_position' => array( 'default', 'in_buttons' )
				),
			)
		);

		$this->add_control(
			'cta_icon',
			array(
				'label'                  => __( 'Choose Icon', 'trx-wcext' ),
				'type'                   => Controls_Manager::ICONS,
				'default'                => array(
					'value'   => 'fas fa-shopping-bag',
					'library' => 'fa-solid',
				),
				'recommended'            => array(
					'fa-solid'   => array(
						'shopping-bag',
						'shopping-cart',
						'shopping-basket',
					),
				),
				'conditions' => array(
					'relation' => 'and',
					'terms'    => array(
						array(
							'name'     => 'style',
							'operator' => '==',
							'value'    => 'default',
						),
						array(
							'name'     => 'cta_position',
							'operator' => 'in',
							'value'    => array( 'default', 'in_buttons', 'in_actions' ),
						),
					),
				),
			)
		);

		$this->add_responsive_control(
			'cta_icon_position',
			array(
				'label'                => __( 'Icon Position', 'trx-wcext' ),
				'type'                 => Controls_Manager::CHOOSE,
				'label_block'          => false,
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
				'selectors_dictionary' => array(
					'left'  => '1',
					'right' => '3',
				),
				'selectors'            => array(
					'{{WRAPPER}} ul.products li.product .trx-wcext-product-grid-product-buttons-wrapper .trx-wcext-product-grid-atc-button .trx-wcext-product-grid-cta-icon'
					. ', {{WRAPPER}} ul.products li.product .trx-wcext-product-grid-details-wrap .trx-wcext-product-grid-atc-button .trx-wcext-product-grid-cta-icon' => 'order: {{VALUE}}',
				),
				'conditions'           => array(
					'relation' => 'and',
					'terms'    => array(
						array(
							'name'     => 'style',
							'operator' => '==',
							'value'    => 'default',
						),
						array(
							'name'     => 'cta_position',
							'operator' => 'in',
							'value'    => array( 'default', 'in_buttons' ),
						),
					),
				),
			)
		);

		$this->add_responsive_control(
			'cta_icon_size',
			array(
				'label'      => __( 'Size', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'em'  => array( 'min' => 0, 'max' => 10, 'step' => 0.1 ),
					'rem' => array( 'min' => 0, 'max' => 10, 'step' => 0.1 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} ul.products li.product .trx-wcext-product-grid-product-buttons-wrapper .trx-wcext-product-grid-cta-icon'
					. ', {{WRAPPER}} ul.products li.product .trx-wcext-product-grid-details-wrap .trx-wcext-product-grid-cta-icon' => 'font-size: {{SIZE}}{{UNIT}};',
				),
				'conditions' => array(
					'relation' => 'and',
					'terms'    => array(
						array(
							'name'     => 'style',
							'operator' => '==',
							'value'    => 'default',
						),
						array(
							'name'     => 'cta_position',
							'operator' => 'in',
							'value'    => array( 'default', 'in_buttons' ),
						),
					),
				),
			)
		);

		$this->add_responsive_control(
			'cta_icon_vertical_offset',
			array(
				'label'      => __( 'Vertical Offset', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array( 'min' => -100, 'max' => 100 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} ul.products li.product .trx-wcext-product-grid-product-buttons-wrapper .trx-wcext-product-grid-cta-icon'
					. ', {{WRAPPER}} ul.products li.product .trx-wcext-product-grid-details-wrap .trx-wcext-product-grid-cta-icon' => 'top: {{SIZE}}{{UNIT}};',
				),
				'conditions' => array(
					'relation' => 'and',
					'terms'    => array(
						array(
							'name'     => 'style',
							'operator' => '==',
							'value'    => 'default',
						),
						array(
							'name'     => 'cta_position',
							'operator' => 'in',
							'value'    => array( 'default', 'in_buttons' ),
						),
					),
				),
			)
		);

		$this->add_responsive_control(
			'cta_icon_horizontal_offset',
			array(
				'label'      => __( 'Horizontal Offset', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array( 'min' => -100, 'max' => 100 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} ul.products li.product .trx-wcext-product-grid-product-buttons-wrapper .trx-wcext-product-grid-cta-icon'
					. ', {{WRAPPER}} ul.products li.product .trx-wcext-product-grid-details-wrap .trx-wcext-product-grid-cta-icon' => 'left: {{SIZE}}{{UNIT}};',
				),
				'conditions' => array(
					'relation' => 'and',
					'terms'    => array(
						array(
							'name'     => 'style',
							'operator' => '==',
							'value'    => 'default',
						),
						array(
							'name'     => 'cta_position',
							'operator' => 'in',
							'value'    => array( 'default', 'in_buttons' ),
						),
					),
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Content Tab: Carousel Options
	 *
	 * @return void
	 */
	public function register_content_carousel_section() {

		$this->start_controls_section(
			'section_carousel_options',
			array(
				'label'     => __( 'Carousel Options', 'trx-wcext' ),
				'type'      => Controls_Manager::SECTION,
				'condition' => array(
					'layout_type' => 'carousel',
				),
			)
		);

		$this->add_control(
			'arrows',
			array(
				'label'   => __( 'Show Arrows', 'trx-wcext' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => 'yes',
			)
		);

		$this->add_control(
			'arrows_placement',
			array(
				'label'       => __( 'Arrows Position', 'trx-wcext' ),
				'description' => __( 'Choose where the arrows are placed when both arrows and dots are enabled.', 'trx-wcext' ),
				'type'        => Controls_Manager::SELECT,
				'options'     => array(
					'side'        => __( 'At Side', 'trx-wcext' ),
					'around_dots' => __( 'Around Dots', 'trx-wcext' ),
				),
				'default'     => 'side',
				'condition'   => array(
					'arrows' => 'yes',
					'dots'   => 'yes',
				),
			)
		);

		$this->add_control(
			'arrow_icon',
			array(
				'label'       => __( 'Choose Arrow (Next)', 'trx-wcext' ),
				'type'        => Controls_Manager::ICONS,
				'default'     => array(
					'value'   => 'fas fa-angle-right',
					'library' => 'fa-solid',
				),
				'recommended' => array(
					'fa-regular' => array(
						'arrow-alt-circle-right',
						'caret-square-right',
						'hand-point-right',
					),
					'fa-solid'   => array(
						'angle-right',
						'angle-double-right',
						'chevron-right',
						'chevron-circle-right',
						'arrow-right',
						'long-arrow-alt-right',
						'caret-right',
						'caret-square-right',
						'arrow-circle-right',
						'arrow-alt-circle-right',
						'toggle-right',
						'hand-point-right',
					),
				),
				'condition'   => array(
					'layout_type' => 'carousel',
					'arrows'      => 'yes',
				),
			)
		);

		$this->add_control(
			'arrow_icon_prev',
			array(
				'label'       => __( 'Choose Arrow (Prev)', 'trx-wcext' ),
				'description' => __( 'Leave empty to derive the previous arrow from the next one automatically.', 'trx-wcext' ),
				'type'        => Controls_Manager::ICONS,
				'default'     => array(
					'value'   => '',
					'library' => '',
				),
				'recommended' => array(
					'fa-regular' => array(
						'arrow-alt-circle-left',
						'caret-square-left',
						'hand-point-left',
					),
					'fa-solid'   => array(
						'angle-left',
						'angle-double-left',
						'chevron-left',
						'chevron-circle-left',
						'arrow-left',
						'long-arrow-alt-left',
						'caret-left',
						'caret-square-left',
						'arrow-circle-left',
						'arrow-alt-circle-left',
						'toggle-left',
						'hand-point-left',
					),
				),
				'condition'   => array(
					'layout_type' => 'carousel',
					'arrows'      => 'yes',
				),
			)
		);

		$this->add_control(
			'dots',
			array(
				'label'   => __( 'Show Dots', 'trx-wcext' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => 'yes',
			)
		);

		$this->add_control(
			'dots_position',
			[
				'label'                 => __( 'Position', 'trx-wcext' ),
				'type'                  => Controls_Manager::SELECT,
				'options'               => [
					'inside'     => __( 'Inside', 'trx-wcext' ),
					'outside'    => __( 'Outside', 'trx-wcext' ),
				],
				'default'               => 'outside',
				'condition' => array(
					'dots' => 'yes',
				),
			]
		);

		$this->add_control(
			'total_carousel_products',
			array(
				'label'     => __( 'Number of Products', 'trx-wcext' ),
				'type'      => Controls_Manager::NUMBER,
				'default'   => '8',
				'condition' => array(
					'query_type!' => 'main',
				),
			)
		);

		$this->add_responsive_control(
			'products_show',
			array(
				'label'              => __( 'Products to Show', 'trx-wcext' ),
				'type'               => Controls_Manager::NUMBER,
				'description'        => __( 'Make sure to have the number of products larger than the number of products to show', 'trx-wcext' ),
				'default'            => 3,
				'tablet_default'     => 2,
				'mobile_default'     => 1,
				'frontend_available' => true,
			)
		);

		$this->add_responsive_control(
			'products_on_scroll',
			array(
				'label'              => __( 'Products to Scroll', 'trx-wcext' ),
				'type'               => Controls_Manager::NUMBER,
				'default'            => 1,
				'frontend_available' => true,
			)
		);

		$this->add_responsive_control(
			'slides_space',
			array(
				'label'              => __( 'Slides Space', 'trx-wcext' ),
				'type'               => Controls_Manager::NUMBER,
				'default'            => 10,
				'min'                => 0,
				'frontend_available' => true,
			)
		);

		$this->add_control(
			'slides_centered',
			array(
				'label'     => __( 'Slides Centered', 'trx-wcext' ),
				'type'      => Controls_Manager::SWITCHER,
				'default'   => '',
			)
		);

		$this->add_control(
			'infinite_loop',
			array(
				'label'     => __( 'Infinite Loop', 'trx-wcext' ),
				'type'      => Controls_Manager::SWITCHER,
				'default'   => 'yes',
			)
		);

		$this->add_control(
			'autoplay_slides',
			array(
				'label'     => __( 'Autoplay Slides', 'trx-wcext' ),
				'type'      => Controls_Manager::SWITCHER,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'autoplay_speed',
			array(
				'label'     => __( 'Autoplay Interval', 'trx-wcext' ),
				'type'      => Controls_Manager::NUMBER,
				'default'   => 3000,
				'condition' => array(
					'autoplay_slides' => 'yes',
				),
			)
		);

		$this->add_control(
			'hover_pause',
			array(
				'label'     => __( 'Pause on Hover', 'trx-wcext' ),
				'type'      => Controls_Manager::SWITCHER,
				'condition' => array(
					'autoplay_slides' => 'yes',
				),
			)
		);

		$this->add_control(
			'speed',
			array(
				'label'     => __( 'Autoplay Speed', 'trx-wcext' ),
				'type'      => Controls_Manager::NUMBER,
				'default'   => 500,
				'condition' => array(
					'autoplay_slides' => 'yes',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Content Tab: Query
	 *
	 * @return void
	 */
	public function register_content_query_section() {
		// Detect edit mode
		$is_edit_mode = $this->is_edit_mode();

		$this->start_controls_section(
			'section_query_settings',
			array(
				'label'     => __( 'Query', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'query_type',
			array(
				'label'   => __( 'Source', 'trx-wcext' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'all',
				'options' => $this->get_queries(),
			)
		);

		$this->add_control(
			'query_type_info_all',
			array(
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => '<div class="trx-wcext-product-grid-source-info">'
					. '<strong>' . __( 'All Products', 'trx-wcext' ) . '</strong> — ' . __( 'always show the whole shop catalog. Use it on any page or template when you want a freestanding selection of products that does not depend on the current page context (control it via the Categories, Order By and other widget settings).', 'trx-wcext' )
					. '</div>',
				'content_classes' => 'elementor-panel-alert elementor-panel-alert-info trx-wcext-product-grid-notice',
				'condition'       => array(
					'query_type' => 'all',
				),
			)
		);

		$this->add_control(
			'query_type_info_main',
			array(
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => '<div class="trx-wcext-product-grid-source-info">'
					. '<strong>' . __( 'Main Query', 'trx-wcext' ) . '</strong> — ' . __( 'reuses the page\'s main query. Use it on the Shop / product archive pages and in the Archive (Shop) template so the widget shows the same products as the current catalog page, respecting WooCommerce filters, search string, sorting and pagination.', 'trx-wcext' )
					. '</div>',
				'content_classes' => 'elementor-panel-alert elementor-panel-alert-info trx-wcext-product-grid-notice',
				'condition'       => array(
					'query_type' => 'main',
				),
			)
		);

		$this->add_control(
			'query_type_info_custom',
			array(
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => '<div class="trx-wcext-product-grid-source-info">'
					. '<strong>' . __( 'Custom Query', 'trx-wcext' ) . '</strong> — ' . __( 'a fully customizable query with advanced filters (categories, tags, attributes, stock status, etc.). Use it when you need a precisely tailored selection by specific conditions.', 'trx-wcext' )
					. '</div>',
				'content_classes' => 'elementor-panel-alert elementor-panel-alert-info trx-wcext-product-grid-notice',
				'condition'       => array(
					'query_type' => 'custom',
				),
			)
		);

		$this->add_control(
			'query_type_info_related',
			array(
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => '<div class="trx-wcext-product-grid-source-info">'
					. '<strong>' . __( 'Related Products', 'trx-wcext' ) . '</strong> — ' . __( 'products related to the current one (from the same categories/tags). Use it in the Single Product template on the product page.', 'trx-wcext' )
					. '</div>',
				'content_classes' => 'elementor-panel-alert elementor-panel-alert-info trx-wcext-product-grid-notice',
				'condition'       => array(
					'query_type' => 'related',
				),
			)
		);

		$this->add_control(
			'query_type_info_cross_sells',
			array(
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => '<div class="trx-wcext-product-grid-source-info">'
					. '<strong>' . __( 'Cross-Sells', 'trx-wcext' ) . '</strong> — ' . __( 'the cross-sell products assigned to the current product. Typically used in the Cart template or on the product page.', 'trx-wcext' )
					. '</div>',
				'content_classes' => 'elementor-panel-alert elementor-panel-alert-info trx-wcext-product-grid-notice',
				'condition'       => array(
					'query_type' => 'cross-sells',
				),
			)
		);

		$this->add_control(
			'query_type_info_up_sells',
			array(
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => '<div class="trx-wcext-product-grid-source-info">'
					. '<strong>' . __( 'Upsells', 'trx-wcext' ) . '</strong> — ' . __( 'the upsell products assigned to the current product. Can be used only in the Single Product template.', 'trx-wcext' )
					. '</div>',
				'content_classes' => 'elementor-panel-alert elementor-panel-alert-info trx-wcext-product-grid-notice',
				'condition'       => array(
					'query_type' => 'up-sells',
				),
			)
		);

		$this->add_control(
			'preview_product_id',
			array(
				'label'       => __( 'Preview Product', 'trx-wcext' ),
				'description' => __( 'Enter a product ID to preview related/cross-sells/upsells in the editor. This setting affects the Elementor editor only and has no effect on the frontend.', 'trx-wcext' ),
				'type'        => Controls_Manager::NUMBER,
				'default'     => '',
				'condition'   => array(
					'query_type' => array( 'related', 'cross-sells', 'up-sells' ),
				),
			)
		);

		$this->add_control(
			'categories_filter_rule',
			array(
				'label'     => __( 'Category Filter Rule', 'trx-wcext' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'IN',
				'options'   => array(
					'IN'     => __( 'Match Categories', 'trx-wcext' ),
					'NOT IN' => __( 'Exclude Categories', 'trx-wcext' ),
				),
				'condition' => array(
					'query_type' => 'custom',
				),
			)
		);

		$this->add_control(
			'categories',
			array(
				'label'     => __( 'Select Categories', 'trx-wcext' ),
				'type'      => Controls_Manager::SELECT2,
				'multiple'  => true,
				'options'   => ! $is_edit_mode ? array() : $this->get_woo_categories(),
				'condition' => array(
					'query_type' => 'custom',
				),
			)
		);

		$this->add_control(
			'tags_filter_rule',
			array(
				'label'     => __( 'Tag Filter Rule', 'trx-wcext' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'IN',
				'options'   => array(
					'IN'     => __( 'Match Tags', 'trx-wcext' ),
					'NOT IN' => __( 'Exclude Tags', 'trx-wcext' ),
				),
				'condition' => array(
					'query_type' => 'custom',
				),
			)
		);

		$this->add_control(
			'tags',
			array(
				'label'     => __( 'Select Tags', 'trx-wcext' ),
				'type'      => Controls_Manager::SELECT2,
				'multiple'  => true,
				'options'   => ! $is_edit_mode ? array() : $this->get_woo_tags(),
				'condition' => array(
					'query_type' => 'custom',
				),
			)
		);

		$this->add_control(
			'product_filter_rule',
			array(
				'label'     => __( 'Product Filter Rule', 'trx-wcext' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'post__in',
				'options'   => array(
					'post__in'     => __( 'Match Product', 'trx-wcext' ),
					'post__not_in' => __( 'Exclude Product', 'trx-wcext' ),
				),
				'condition' => array(
					'query_type' => 'custom',
				),
			)
		);

		$this->add_control(
			'ids',
			array(
				'label'       => __( 'Product IDs', 'trx-wcext' ),
				'placeholder' => __( 'Comma-separated IDs', 'trx-wcext' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'condition'   => array(
					'query_type' => 'custom',
				),
			)
		);

		$this->add_control(
			'products',
			array(
				'label'     => __( 'or Select Products', 'trx-wcext' ),
				'type'      => Controls_Manager::SELECT2,
				'multiple'  => true,
				'options'   => ! $is_edit_mode ? array() : $this->get_default_posts_list( 'product' ),
				'condition' => array(
					'query_type' => 'custom',
					'ids'      => '',
				),
			)
		);

		$this->add_control(
			'offset',
			array(
				'label'       => __( 'Offset', 'trx-wcext' ),
				'type'        => Controls_Manager::NUMBER,
				'default'     => 0,
				'description' => __( 'Set the starting index.', 'trx-wcext' ),
				'condition'   => array(
					'query_type' => 'custom',
				),
			)
		);

		$this->add_control(
			'exclude_current_product',
			array(
				'label'       => __( 'Exclude Current Product', 'trx-wcext' ),
				'type'        => Controls_Manager::SWITCHER,
				'label_on'    => __( 'Yes', 'trx-wcext' ),
				'label_off'   => __( 'No', 'trx-wcext' ),
				'description' => __( 'This option will remove the current from the query.', 'trx-wcext' ),
				'condition'   => array(
					'query_type' => array( 'all', 'custom' ),
				),
			)
		);

		$this->add_control(
			'advanced_query_heading',
			array(
				'label'     => __( 'Advanced', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'condition' => array(
					'query_type!' => array( 'main', 'related' ),
				),
			)
		);

		$this->add_control(
			'filter_by',
			array(
				'label'     => __( 'Filter By', 'trx-wcext' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '',
				'options'   => array(
					''         => __( 'None', 'trx-wcext' ),
					'featured' => __( 'Featured', 'trx-wcext' ),
					'sale'     => __( 'Sale', 'trx-wcext' ),
				),
				'condition' => array(
					'query_type!' => array( 'main', 'related', 'cross-sells', 'up-sells' ),
				),
			)
		);

		$this->add_control(
			'orderby',
			array(
				'label'     => __( 'Order by', 'trx-wcext' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'date',
				'options'   => array(
					'title'      => __( 'Title', 'trx-wcext' ),
					'date'       => __( 'Date', 'trx-wcext' ),
					'popularity' => __( 'Popularity', 'trx-wcext' ),
					'price'      => __( 'Price', 'trx-wcext' ),
					'rating'     => __( 'Rating', 'trx-wcext' ),
					'rand'       => __( 'Random', 'trx-wcext' ),
					'menu_order' => __( 'Menu Order', 'trx-wcext' ),
					'post__in'   => __( 'List Order', 'trx-wcext' ),
					'id'         => __( 'ID', 'trx-wcext' ),
				),
				'condition' => array(
					'query_type!' => array( 'main', 'related' ),
				),
			)
		);

		$this->add_control(
			'order',
			array(
				'label'     => __( 'Order', 'trx-wcext' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'desc',
				'options'   => array(
					'desc' => __( 'Descending', 'trx-wcext' ),
					'asc'  => __( 'Ascending', 'trx-wcext' ),
				),
				'condition' => array(
					'query_type!' => array( 'main', 'related' ),
				),
			)
		);

		$this->add_control(
			'empty_products_msg',
			array(
				'label'       => __( 'Empty Query Message', 'trx-wcext' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'No products were found for this query.', 'trx-wcext' ),
				'label_block' => true,
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Content Tab: Pagination
	 *
	 * @return void
	 */
	public function register_content_pagination_section() {

		$this->start_controls_section(
			'section_pagination_options',
			array(
				'label'     => __( 'Pagination', 'trx-wcext' ),
				'condition' => array(
					'layout_type' => array( 'grid' ),
					'query_type!' => array( 'cross-sells', 'up-sells' ),
				),
			)
		);

		$this->add_control(
			'pagination',
			array(
				'label' => __( 'Enable Pagination', 'trx-wcext' ),
				'type'  => Controls_Manager::SWITCHER,
			)
		);

		$this->add_control(
			'pagination_external',
			array(
				'label'       => __( 'External Pagination', 'trx-wcext' ),
				'description' => __( 'Enable to allow an external Product Pagination widget to display the pagination in other place.', 'trx-wcext' ),
				'type'        => Controls_Manager::SWITCHER,
				'condition'   => array(
					'pagination' => 'yes',
				),
			)
		);

		$this->add_control(
			'pagination_type',
			array(
				'label'     => __( 'Type', 'trx-wcext' ),
				'type'      => Controls_Manager::SELECT,
				'options'   => array(
					'numbers'         => __( 'Numbers', 'trx-wcext' ),
					'numbers_arrow'   => __( 'Numbers + Pre/Next Arrow', 'trx-wcext' ),
					'load_more'       => __( 'Load More', 'trx-wcext' ),
					'infinite_scroll' => __( 'Infinite Scroll', 'trx-wcext' ),
				),
				'default'   => 'numbers',
				'condition' => array(
					'pagination' => 'yes',
				),
			)
		);

		$this->add_control(
			'pagination_load_more_text',
			array(
				'label'     => __( 'Button Text', 'trx-wcext' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => __( 'Load More', 'trx-wcext' ),
				'condition' => array(
					'pagination'      => 'yes',
					'pagination_type' => 'load_more',
				),
			)
		);

		$this->add_control(
			'pagination_loading_text',
			array(
				'label'     => __( 'Loading Text', 'trx-wcext' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => __( 'Loading...', 'trx-wcext' ),
				'condition' => array(
					'pagination'      => 'yes',
					'pagination_type' => array( 'load_more', 'infinite_scroll' ),
				),
			)
		);

		$this->add_control(
			'pagination_loading_indicator',
			array(
				'label'     => __( 'Show Loading Indicator', 'trx-wcext' ),
				'type'      => Controls_Manager::SWITCHER,
				'default'   => 'yes',
				'condition' => array(
					'pagination'      => 'yes',
					'pagination_type' => array( 'load_more', 'infinite_scroll' ),
				),
			)
		);

		$this->add_control(
			'pagination_loading_icon',
			array(
				'label'                  => __( 'Loading Icon', 'trx-wcext' ),
				'type'                   => Controls_Manager::ICONS,
				'label_block'            => false,
				'default'                => array(
					'value'   => 'fas fa-spinner',
					'library' => 'fa-solid',
				),
				'skin'                   => 'inline',
				'exclude_inline_options' => 'svg',
				'recommended'            => array(
					'fa-solid' => array(
						'spinner',
						'circle-notch',
						'sync',
						'sync-alt',
						'redo',
						'redo-alt',
						'cog',
					),
				),
				'condition' => array(
					'pagination'                => 'yes',
					'pagination_type'           => array( 'load_more', 'infinite_scroll' ),
					'pagination_loading_indicator' => 'yes',
				),
			)
		);

		$this->add_control(
			'prev_string',
			array(
				'label'     => __( 'Previous Page String', 'trx-wcext' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => __( '« Previous', 'trx-wcext' ),
				'condition' => array(
					'pagination'      => 'yes',
					'pagination_type' => 'numbers_arrow',
				),
			)
		);

			$this->add_control(
				'next_string',
				array(
					'label'     => __( 'Next Page String', 'trx-wcext' ),
					'type'      => Controls_Manager::TEXT,
					'default'   => __( 'Next »', 'trx-wcext' ),
					'condition' => array(
						'pagination'      => 'yes',
						'pagination_type' => 'numbers_arrow',
					),
				)
			);

		$this->add_control(
			'end_size',
			array(
				'label'       => __( 'End Size', 'trx-wcext' ),
				'description' => __( 'Number of page numbers on either end.', 'trx-wcext' ),
				'type'        => Controls_Manager::NUMBER,
				'default'     => 1,
				'min'         => 1,
				'max'         => 5,
				'condition'   => array(
					'pagination'      => 'yes',
					'pagination_type' => array( 'numbers', 'numbers_arrow' ),
				),
			)
		);

		$this->add_control(
			'mid_size',
			array(
				'label'       => __( 'Mid Size', 'trx-wcext' ),
				'description' => __( 'Number of page numbers on either side of current.', 'trx-wcext' ),
				'type'        => Controls_Manager::NUMBER,
				'default'     => 2,
				'min'         => 1,
				'max'         => 5,
				'condition'   => array(
					'pagination'      => 'yes',
					'pagination_type' => array( 'numbers', 'numbers_arrow' ),
				),
			)
		);

		$this->add_responsive_control(
			'pagination_align',
			array(
				'label'     => __( 'Alignment', 'trx-wcext' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => array(
					'flex-start' => array(
						'title' => __( 'Left', 'trx-wcext' ),
						'icon'  => 'eicon-text-align-left',
					),
					'center'     => array(
						'title' => __( 'Center', 'trx-wcext' ),
						'icon'  => 'eicon-text-align-center',
					),
					'flex-end'   => array(
						'title' => __( 'Right', 'trx-wcext' ),
						'icon'  => 'eicon-text-align-right',
					),
				),
				'default'   => 'center',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-product-grid-pagination ul.page-numbers' => 'justify-content: {{VALUE}}',
					'{{WRAPPER}} .trx-wcext-product-grid-pagination .trx-wcext-pf-load-more-wrap' => 'justify-content: {{VALUE}}',
					'.trx-wcext-pf-grid-{{ID}} .trx-wcext-pf-pagination-nav ul.page-numbers' => 'justify-content: {{VALUE}}',
					'.trx-wcext-pf-grid-{{ID}} .trx-wcext-pf-pagination-nav .trx-wcext-pf-load-more-wrap' => 'justify-content: {{VALUE}}',
				),
				'toggle'    => false,
				'condition' => array(
					'pagination' => 'yes',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Content Tab: Sale/Featured Ribbons
	 *
	 * @return void
	 */
	public function register_content_ribbon_section() {

		$this->start_controls_section(
			'section_ribbons_settings',
			array(
				'label'     => __( 'Sale/Featured Ribbons', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'sale',
			array(
				'label'   => __( 'Show Sale Ribbon', 'trx-wcext' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => 'yes',
			)
		);

		$this->add_control(
			'sale_type',
			array(
				'label'     => __( 'Type', 'trx-wcext' ),
				'type'      => Controls_Manager::SELECT,
				'options'   => array(
					''       => __( 'Default', 'trx-wcext' ),
					'custom' => __( 'Custom', 'trx-wcext' ),
				),
				'default'   => '',
				'condition' => array(
					'sale' => 'yes',
				),
			)
		);

		$this->add_control(
			'sale_string',
			array(
				'label'       => __( 'String', 'trx-wcext' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '[value]%',
				'description' => __( 'Use [value] to get the discount in perecentage, or [sale] to get the absolute value of the discount.', 'trx-wcext' ),
				'condition'   => array(
					'sale'      => 'yes',
					'sale_type' => 'custom',
				),
			)
		);

		$this->add_control(
			'sale_prefix',
			array(
				'label'       => __( 'Prefix for variable', 'trx-wcext' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'description' => __( 'Prefix before the sale value in variable products', 'trx-wcext' ),
				'condition'   => array(
					'sale'      => 'yes',
					'sale_type' => 'custom',
				),
			)
		);

		$this->add_control(
			'featured',
			array(
				'label' => __( 'Show Featured Ribbon', 'trx-wcext' ),
				'type'  => Controls_Manager::SWITCHER,
			)
		);

		$this->add_control(
			'featured_string',
			array(
				'label'     => __( 'String', 'trx-wcext' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => __( 'Hot', 'trx-wcext' ),
				'condition' => array(
					'featured' => 'yes',
				),
			)
		);

		$dir = is_rtl() ? 'right' : 'left';

		$this->add_responsive_control(
			'ribbons_hor',
			array(
				'label'      => __( 'Horizontal Offset', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'separator'  => 'before',
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 500,
					),
				),
				'conditions' => array(
					'relation' => 'or',
					'terms'    => array(
						array(
							'name'  => 'sale',
							'value' => 'yes',
						),
						array(
							'name'  => 'featured',
							'value' => 'yes',
						),
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid-ribbon-container' => $dir . ': {{SIZE}}{{UNIT}}; transform: translateX(0)',
				),
			)
		);

		$this->add_responsive_control(
			'ribbons_ver',
			array(
				'label'      => __( 'Vertical Offset', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 500,
					),
				),
				'conditions' => array(
					'relation' => 'or',
					'terms'    => array(
						array(
							'name'  => 'sale',
							'value' => 'yes',
						),
						array(
							'name'  => 'featured',
							'value' => 'yes',
						),
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid-ribbon-container' => 'top: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'ribbons_spacing',
			array(
				'label'      => __( 'Spacing', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array(
						'min' => -10,
						'max' => 200,
					),
				),
				'conditions' => array(
					'relation' => 'and',
					'terms'    => array(
						array(
							'name'  => 'sale',
							'value' => 'yes',
						),
						array(
							'name'  => 'featured',
							'value' => 'yes',
						),
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid-product-sale-wrap + .trx-wcext-product-grid-product-featured-wrap' => 'margin-top: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_sold_out_trx_settings',
			array(
				'label'     => __( 'Out of Stock Ribbon', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'sold_out',
			array(
				'label' => __( 'Show Ribbon', 'trx-wcext' ),
				'type'  => Controls_Manager::SWITCHER,
				'default' => 'yes',
			)
		);

		$this->add_control(
			'sold_out_string',
			array(
				'label'     => __( 'String', 'trx-wcext' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => __( 'Out of Stock', 'trx-wcext' ),
				'condition' => array(
					'sold_out' => 'yes',
				),
			)
		);

		$this->add_responsive_control(
			'sold_out_hor',
			array(
				'label'      => __( 'Horizontal Offset', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 200,
					),
				),
				'condition' => array(
					'sold_out' => 'yes',
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid-out-of-stock' => 'left: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'sold_out_ver',
			array(
				'label'      => __( 'Vertical Offset', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 200,
					),
				),
				'condition' => array(
					'sold_out' => 'yes',
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid-out-of-stock' => 'top: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

    /*-----------------------------------------------------------------------------------*/
	/*	STYLE TAB
	/*-----------------------------------------------------------------------------------*/

	/**
	 * Style tab: Products
	 *
	 * @return void
	 */
	public function register_style_general_section() {

		$this->start_controls_section(
			'section_design_layout',
			array(
				'label'     => __( 'Products', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'product_list_style_heading',
			array(
				'label'     => __( 'Product List', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
			)
		);

		$this->add_responsive_control(
			'rows_spacing',
			array(
				'label'       => __( 'Rows Spacing', 'trx-wcext' ),
				'type'        => Controls_Manager::SLIDER,
				'range'       => array(
					'px' => array(
						'min' => 0,
						'max' => 100,
					),
				),
				'render_type' => 'template',
				'selectors'   => array(
					'{{WRAPPER}} .trx-wcext-product-grid li.product' => 'margin-bottom: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .trx-wcext-product-grid ul.products' => 'margin-bottom: -{{SIZE}}{{UNIT}};',
				),
				'condition'   => array(
					'layout_type' => array( 'grid' ),
				),
			)
		);

		$this->add_responsive_control(
			'columns_spacing',
			array(
				'label'     => __( 'Columns Spacing', 'trx-wcext' ),
				'type'      => Controls_Manager::SLIDER,
				'default'   => array(
					'size' => 10,
				),
				'range'     => array(
					'px' => array(
						'min' => 0,
						'max' => 100,
					),
				),
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-product-grid li.product' => 'padding-right: calc( {{SIZE}}{{UNIT}}/2 ); padding-left: calc( {{SIZE}}{{UNIT}}/2 );',
					'{{WRAPPER}} .trx-wcext-product-grid ul.products' => 'margin-left: calc( -{{SIZE}}{{UNIT}}/2 ); margin-right: calc( -{{SIZE}}{{UNIT}}/2 );',
				),
			)
		);

		// Product Grid wrapper styles.
		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'products_wrap_background',
				'types'    => array( 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'products_wrap_border',
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid',
			)
		);

		$this->add_control(
			'products_wrap_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				),
			)
		);

		$this->add_responsive_control(
			'products_wrap_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'products_wrap_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid',
			)
		);

		// Product item styles.
		$this->add_control(
			'product_item_style_heading',
			array(
				'label'     => __( 'Product Item', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		// Brief-only: horizontal gap between image / info / cart-button blocks.
		$this->add_responsive_control(
			'brief_gap',
			array(
				'label'      => __( 'Items Gap', 'trx-wcext' ),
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
					'{{WRAPPER}} .trx-wcext-product-grid .trx-wcext-product-grid-inner ul.products li.product .trx-wcext-product-grid-product-wrapper-brief' => '--trx-wcext-product-grid-brief-gap-row: {{ROW}}{{UNIT}}; --trx-wcext-product-grid-brief-gap-column: {{COLUMN}}{{UNIT}};',
				),
				'condition'  => array(
					'style' => array( 'brief_1', 'brief_2' ),
				),
			)
		);

		$this->add_responsive_control(
			'alignment',
			array(
				'label'        => __( 'Alignment', 'trx-wcext' ),
				'type'         => Controls_Manager::CHOOSE,
				'options'      => array(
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
				'default'      => 'center',
				'toggle'       => false,
				'prefix_class' => 'trx-wcext-product-grid-product-align-',
				'selectors'    => array(
					'{{WRAPPER}} .trx-wcext-product-grid-details-wrap'
					. ', {{WRAPPER}} .trx-wcext-product-grid-product__link'    => 'text-align: {{VALUE}}',
				),
			)
		);

		$this->start_controls_tabs( 'product_style_tabs' );

		$this->start_controls_tab(
			'product_style_normal',
			array(
				'label' => __( 'Normal', 'trx-wcext' ),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'product_background',
				'types'    => array( 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid-product-wrapper',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'product_border',
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid-product-wrapper',
			)
		);

		$this->add_control(
			'product_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid-product-wrapper' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				),
			)
		);

		$this->add_responsive_control(
			'product_card_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid-product-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'product_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid-product-wrapper',
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'product_style_hover',
			array(
				'label' => __( 'Hover', 'trx-wcext' ),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'product_hover_background',
				'types'    => array( 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid-product-wrapper:hover',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'product_hover_border',
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid-product-wrapper:hover',
			)
		);

		$this->add_control(
			'product_hover_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid-product-wrapper:hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'product_hover_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid-product-wrapper:hover',
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	/**
	 * Style Tab: Heading
	 *
	 * Styles the optional widget heading rendered before the products grid.
	 * Only shown when the Heading text is set in Display Options.
	 *
	 * @return void
	 */
	public function register_style_heading_section() {

		$this->start_controls_section(
			'section_heading_style',
			array(
				'label'     => __( 'Heading', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'heading_text!' => '',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'heading_typography',
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid-heading',
			)
		);

		$this->add_control(
			'heading_text_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-product-grid-heading' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			array(
				'name'     => 'heading_text_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid-heading',
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'heading_background',
				'types'    => array( 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid-heading',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'heading_border',
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid-heading',
			)
		);

		$this->add_responsive_control(
			'heading_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid-heading' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'heading_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid-heading' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'heading_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid-heading' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'heading_box_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid-heading',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Style tab: Image
	 *
	 * @return void
	 */
	public function register_style_image_section() {

		$this->start_controls_section(
			'section_image_style',
			array(
				'label'     => __( 'Image', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'hover_style',
			array(
				'label'   => __( 'Image Hover Style', 'trx-wcext' ),
				'type'    => Controls_Manager::SELECT,
				'options' => array(
					''        => __( 'None', 'trx-wcext' ),
					'swap'    => __( 'Swap Images', 'trx-wcext' ),
					'zoomin'  => __( 'Zoom In', 'trx-wcext' ),
					'zoomout' => __( 'Zoom Out', 'trx-wcext' ),
					'scale'   => __( 'Scale', 'trx-wcext' ),
					'gray'    => __( 'Grayscale', 'trx-wcext' ),
					'bright'  => __( 'Bright', 'trx-wcext' ),
					'sepia'   => __( 'Sepia', 'trx-wcext' ),
					'trans'   => __( 'Translate', 'trx-wcext' ),
					'custom'  => __( 'Custom', 'trx-wcext' ),
				),
				'default' => 'swap',
			)
		);

		$this->add_group_control(
			Group_Control_Css_Filter::get_type(),
			array(
				'name'      => 'hover_css_filters',
				'selector'  => '{{WRAPPER}} li:hover .trx-wcext-product-grid-product-thumbnail img',
				'condition' => array(
					'hover_style' => 'custom',
				),
			)
		);

		$this->add_responsive_control(
			'product_img_height',
			array(
				'label'      => __( 'Height', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 1000,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid .woocommerce-loop-product__link img' => 'height: {{SIZE}}{{UNIT}};',
				),
				'condition'  => array(
					'style' => 'default',
				),
			)
		);

		// Brief-only: width of the image column in the horizontal card.
		// Drives the --trx-wcext-product-grid-brief-image-width custom property consumed by SCSS.
		$this->add_responsive_control(
			'product_img_width_brief',
			array(
				'label'      => __( 'Width', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'default'    => array(
					'unit' => '%',
					'size' => 20,
				),
				'range'      => array(
					'%'  => array( 'min' => 5, 'max' => 80 ),
					'px' => array( 'min' => 40, 'max' => 600 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid .trx-wcext-product-grid-inner ul.products li.product .trx-wcext-product-grid-product-wrapper-brief' => '--trx-wcext-product-grid-brief-image-width: {{SIZE}}{{UNIT}};',
				),
				'condition'  => array(
					'style' => array( 'brief_1', 'brief_2' ),
				),
			)
		);

		$this->add_responsive_control(
			'product_img_fit',
			array(
				'label'     => __( 'Image Fit', 'trx-wcext' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'cover',
				'options'   => array(
					'fill'    => __( 'Fill', 'trx-wcext' ),
					'cover'   => __( 'Cover', 'trx-wcext' ),
					'contain' => __( 'Contain', 'trx-wcext' ),
				),
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-product-grid .woocommerce-loop-product__link img' => 'object-fit: {{VALUE}};',
				),
				'condition' => array(
					'product_img_height[size]!' => '',
					'style'                     => 'default',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'product_img_border',
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid-product-thumbnail',
			)
		);

		$this->add_responsive_control(
			'product_img_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid-product-thumbnail' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'product_image_spacing',
			array(
				'label'     => __( 'Spacing', 'trx-wcext' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => array(
					'px' => array(
						'max' => 100,
					),
				),
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-product-grid-product-thumbnail' => 'margin-bottom: {{SIZE}}{{UNIT}}',
				),
				'condition'    => array(
					'style' => 'default',
				),
			)
		);

		$this->start_controls_tabs( 'product_thumbnail_effects_tabs' );

		$this->start_controls_tab(
			'normal',
			array(
				'label'     => __( 'Normal', 'trx-wcext' ),
			)
		);

		$this->add_group_control(
			Group_Control_Css_Filter::get_type(),
			array(
				'name'      => 'thumbnail_filters',
				'selector'  => '{{WRAPPER}} .trx-wcext-product-grid-product-prime-image',
			)
		);

		$this->add_group_control(
			TransitionControl::get_type(),
			array(
				'name'      => 'image_transition',
				'selector'  => '{{WRAPPER}} .trx-wcext-product-grid-product-prime-image',
				'separator' => '',
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'hover',
			array(
				'label'     => __( 'Hover', 'trx-wcext' ),
			)
		);

		$this->add_group_control(
			Group_Control_Css_Filter::get_type(),
			array(
				'name'      => 'thumbnail_hover_filters',
				'selector'  => '{{WRAPPER}} .product:hover .trx-wcext-product-grid-product-prime-image',
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	/**
	 * Style Tab: Product Actions
	 */
	public function register_style_product_actions_section() {

		$this->start_controls_section(
			'section_product_actions_style',
			array(
				'label'     => __( 'Product Actions', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'style' => 'default',
				),
			)
		);

		$this->add_control(
			'actions_visible',
			array(
				'label'        => __( 'Visible', 'trx-wcext' ),
				'type'         => Controls_Manager::SELECT,
				'options'      => array(
					'hover'  => __( 'On hover', 'trx-wcext' ),
					'always' => __( 'Always', 'trx-wcext' ),
				),
				'default'      => 'hover',
				'prefix_class' => 'trx-wcext-product-grid-actions-vis-',
			)
		);

		$this->add_control(
			'actions_position',
			array(
				'label'        => __( 'Position', 'trx-wcext' ),
				'type'         => Controls_Manager::SELECT,
				'options'      => array(
					'side'   => __( 'Side', 'trx-wcext' ),
					'bottom' => __( 'Bottom', 'trx-wcext' ),
				),
				'default'      => 'side',
				'prefix_class' => 'trx-wcext-product-grid-actions-pos-',
			)
		);

		$this->add_responsive_control(
			'actions_offset',
			array(
				'label'      => __( 'Offset', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 100,
					),
					'em' => array(
						'min'  => 0,
						'max'  => 10,
						'step' => 0.1,
					),
					'rem' => array(
						'min'  => 0,
						'max'  => 10,
						'step' => 0.1,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid .trx-wcext-product-grid-product-actions-wrapper' => '--trx-wcext-product-grid-actions-offset: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'actions_gap',
			array(
				'label'      => __( 'Gap', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 50,
					),
					'em' => array(
						'min'  => 0,
						'max'  => 5,
						'step' => 0.1,
					),
					'rem' => array(
						'min'  => 0,
						'max'  => 5,
						'step' => 0.1,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid-product-actions-wrapper' => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'actions_background',
				'types'    => array( 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid-product-actions-wrapper',
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'actions_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid-product-actions-wrapper',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'actions_border',
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid-product-actions-wrapper',
			)
		);

		$this->add_control(
			'actions_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid-product-actions-wrapper' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				),
			)
		);

		$this->add_responsive_control(
			'actions_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid-product-actions-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				),
			)
		);

		// Icon Styles
		$this->add_control(
			'actions_icon_heading',
			array(
				'label'     => __( 'Icons', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_responsive_control(
			'actions_icon_box_size',
			array(
				'label'      => __( 'Icon Box Size', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 50,
					),
					'em' => array(
						'min'  => 0,
						'max'  => 5,
						'step' => 0.1,
					),
					'rem' => array(
						'min'  => 0,
						'max'  => 5,
						'step' => 0.1,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid-product-actions-wrapper .trx-wcext-icon' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}}; line-height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'actions_icon_size',
			array(
				'label'      => __( 'Icon Size', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 50,
					),
					'em' => array(
						'min'  => 0,
						'max'  => 5,
						'step' => 0.1,
					),
					'rem' => array(
						'min'  => 0,
						'max'  => 5,
						'step' => 0.1,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid-product-actions-wrapper .trx-wcext-icon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'actions_icon_padding',
			array(
				'label'      => __( 'Icon Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid-product-actions-wrapper > *' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				),
			)
		);

		$this->start_controls_tabs( 'actions_icon_style_tabs' );

		$this->start_controls_tab( 'actions_icon_style_tab_normal', array( 'label' => __( 'Normal', 'trx-wcext' ) ) );

		$this->add_control(
			'actions_icon_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-product-grid-product-actions-wrapper > *' => 'color: {{VALUE}};',
					'{{WRAPPER}} .trx-wcext-product-grid-product-actions-wrapper > * svg' => 'fill: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'actions_icon_background',
				'types'    => array( 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid-product-actions-wrapper > *',
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'actions_icon_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid-product-actions-wrapper > *',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'actions_icon_border',
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid-product-actions-wrapper > *',
			)
		);

		$this->add_control(
			'actions_icon_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid-product-actions-wrapper > *' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				),
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab( 'actions_icon_style_tab_hover', array( 'label' => __( 'Hover', 'trx-wcext' ) ) );

		$this->add_control(
			'actions_icon_color_hover',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-product-grid-product-actions-wrapper > *:hover' => 'color: {{VALUE}}',
					'{{WRAPPER}} .trx-wcext-product-grid-product-actions-wrapper > *:hover svg' => 'fill: {{VALUE}}',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'actions_icon_background_hover',
				'types'    => array( 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid-product-actions-wrapper > *:hover',
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'actions_icon_shadow_hover',
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid-product-actions-wrapper > *:hover',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'actions_icon_border_hover',
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid-product-actions-wrapper > *:hover',
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		// Tooltip styles
		$this->add_control(
			'actions_tooltip_heading',
			array(
				'label'     => __( 'Tooltip', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'actions_tooltip_typography',
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid-product-actions-wrapper > [aria-label]::before',
			)
		);

		$this->add_control(
			'actions_tooltip_text_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-product-grid-product-actions-wrapper > [aria-label]::before' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'actions_tooltip_bg_color',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-product-grid-product-actions-wrapper' => '--trx-wcext-product-grid-tooltip-bg: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'actions_tooltip_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid-product-actions-wrapper > [aria-label]::before' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'actions_tooltip_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid-product-actions-wrapper > [aria-label]::before' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Style Tab: Product Buttons
	 */
	public function register_style_product_buttons_section() {

		$this->start_controls_section(
			'section_product_buttons_style',
			array(
				'label'     => __( 'Product Buttons', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'style' => 'default',
				),
			)
		);

		$this->add_control(
			'buttons_visible',
			array(
				'label'        => __( 'Visible', 'trx-wcext' ),
				'type'         => Controls_Manager::SELECT,
				'options'      => array(
					'hover'  => __( 'On hover', 'trx-wcext' ),
					'always' => __( 'Always', 'trx-wcext' ),
				),
				'default'      => 'hover',
				'prefix_class' => 'trx-wcext-product-grid-buttons-vis-',
			)
		);

		$this->add_responsive_control(
			'buttons_gap',
			array(
				'label'      => __( 'Gap', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 50,
					),
					'em' => array(
						'min'  => 0,
						'max'  => 5,
						'step' => 0.1,
					),
					'rem' => array(
						'min'  => 0,
						'max'  => 5,
						'step' => 0.1,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid .trx-wcext-product-grid-product-buttons-wrapper' => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'buttons_background',
				'types'    => array( 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid .trx-wcext-product-grid-product-buttons-wrapper',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'        => 'buttons_border',
				'label'       => __( 'Border', 'trx-wcext' ),
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => '{{WRAPPER}} .trx-wcext-product-grid .trx-wcext-product-grid-product-buttons-wrapper',
			)
		);

		$this->add_responsive_control(
			'buttons_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid .trx-wcext-product-grid-product-buttons-wrapper' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'buttons_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'range'          => array(
					'em' => array(
						'min'  => 0,
						'max'  => 5,
						'step' => 0.1,
					),
					'rem' => array(
						'min'  => 0,
						'max'  => 5,
						'step' => 0.1,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid .trx-wcext-product-grid-product-buttons-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Style Tab: Box
	 */
	protected function register_style_box_section() {
		$this->start_controls_section(
			'section_product_box_style',
			array(
				'label' => __( 'Info Box', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->start_controls_tabs( 'tabs_product_box_style' );

		$this->start_controls_tab(
			'tab_product_box_normal',
			array(
				'label' => __( 'Normal', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'product_box_bg',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-products-info-box' => 'background-color: {{VALUE}};',
					'{{WRAPPER}} .trx-wcext-loop-swatches-list' => '--trx-wcext-swatch-list-bg: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'        => 'product_box_border',
				'label'       => __( 'Border', 'trx-wcext' ),
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => '{{WRAPPER}} .trx-wcext-products-info-box',
			)
		);

		$this->add_responsive_control(
			'product_box_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-products-info-box' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'product_box_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'range'          => array(
					'em' => array(
						'min'  => 0,
						'max'  => 5,
						'step' => 0.1,
					),
					'rem' => array(
						'min'  => 0,
						'max'  => 5,
						'step' => 0.1,
					),
				),
				'default'    => array(
					'top'      => '1',
					'right'    => '1.2',
					'bottom'   => '1',
					'left'     => '1.2',
					'unit'     => 'em',
					'isLinked' => false
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-products-info-box' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .trx-wcext-loop-swatches-list' => '--trx-wcext-swatch-list-hidden-padding-left: {{LEFT}}{{UNIT}}; --trx-wcext-swatch-list-hidden-padding-right: {{RIGHT}}{{UNIT}}; --trx-wcext-swatch-list-hidden-padding-top: {{TOP}}{{UNIT}}; --trx-wcext-swatch-list-hidden-padding-bottom: {{BOTTOM}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'product_box_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-products-info-box',
				'fields_options' => [
					'box_shadow_type' => [
						'prefix_class' => 'trx-wcext-products-with-box-shadow-',
					],
					'box_shadow_position' => [
						'prefix_class' => 'trx-wcext-products-box-shadow-position-',
					],
					'box_shadow' => [
						'selectors' => [
							'{{SELECTOR}}' => 'box-shadow: {{HORIZONTAL}}px {{VERTICAL}}px {{BLUR}}px {{SPREAD}}px {{COLOR}} {{box_shadow_position.VALUE}};',
						],
					],
				],
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'tab_product_box_hover',
			array(
				'label' => __( 'Hover', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'product_box_bg_hover',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .product:hover .trx-wcext-products-info-box' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'product_box_border_color_hover',
			array(
				'label'     => __( 'Border Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .product:hover .trx-wcext-products-info-box' => 'border-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'product_box_shadow_hover',
				'selector' => '{{WRAPPER}} .product:hover .trx-wcext-products-info-box',
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_group_control(
			TransitionControl::get_type(),
			array(
				'name'      => 'product_box_transition',
				'selector'  => '{{WRAPPER}} .trx-wcext-products-info-box',
				'separator' => '',
			)
		);

		$this->add_responsive_control(
			'product_box_width',
			array(
				'label'      => __( 'Width', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'range'      => array(
					'%'  => array(
						'min'  => 1,
						'max'  => 100,
						'step' => 1,
					),
					'px' => array(
						'min'  => 10,
						'max'  => 200,
						'step' => 1,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-products-info-box' => 'width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Style tab: Pagination
	 *
	 * @return void
	 */
	public function register_style_pagination_section() {
		$this->start_controls_section(
			'section_pagination_style',
			array(
				'label'     => __( 'Pagination', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'layout_type'     => array( 'grid' ),
					'pagination'      => 'yes',
					'pagination_type' => array( 'numbers', 'numbers_arrow' ),
					'query_type!'     => array( 'cross-sells', 'up-sells' ),
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'pagination_typography',
				'global'   => array(
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				),
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid-pagination ul li > .page-numbers, .trx-wcext-pf-grid-{{ID}} .trx-wcext-pf-pagination-nav ul li .page-numbers',
			)
		);

		$this->add_responsive_control(
			'pagination_min_width',
			array(
				'label'      => __( 'Min Width', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array( 'min' => 24, 'max' => 80, 'step' => 1 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid-pagination ul li .page-numbers' => 'min-width: {{SIZE}}{{UNIT}};',
					'.trx-wcext-pf-grid-{{ID}} .trx-wcext-pf-pagination-nav ul li .page-numbers' => 'min-width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'pagination_height',
			array(
				'label'      => __( 'Height', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array( 'min' => 24, 'max' => 64, 'step' => 1 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid-pagination ul li .page-numbers' => 'height: {{SIZE}}{{UNIT}};',
					'.trx-wcext-pf-grid-{{ID}} .trx-wcext-pf-pagination-nav ul li .page-numbers' => 'height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'pagination_gap',
			array(
				'label'      => __( 'Gap', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 20, 'step' => 1 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid-pagination ul.page-numbers' => 'gap: {{SIZE}}{{UNIT}};',
					'.trx-wcext-pf-grid-{{ID}} .trx-wcext-pf-pagination-nav ul.page-numbers' => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'pagination_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid-pagination ul.page-numbers' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
					'.trx-wcext-pf-grid-{{ID}} .trx-wcext-pf-pagination-nav ul.page-numbers' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				),
			)
		);

		$this->start_controls_tabs( 'pagination_style_tabs' );

		$this->start_controls_tab(
			'pagination_style_normal',
			array(
				'label' => __( 'Normal', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'pagination_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-product-grid-pagination ul li .page-numbers' => 'color: {{VALUE}}',
					'.trx-wcext-pf-grid-{{ID}} .trx-wcext-pf-pagination-nav ul li .page-numbers' => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_control(
			'pagination_background',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-product-grid-pagination ul li .page-numbers' => 'background-color: {{VALUE}}',
					'.trx-wcext-pf-grid-{{ID}} .trx-wcext-pf-pagination-nav ul li .page-numbers' => 'background-color: {{VALUE}}',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'pagination_border',
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid-pagination ul li .page-numbers, .trx-wcext-pf-grid-{{ID}} .trx-wcext-pf-pagination-nav ul li .page-numbers',
			)
		);

		$this->add_control(
			'pagination_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid-pagination ul li .page-numbers' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
					'.trx-wcext-pf-grid-{{ID}} .trx-wcext-pf-pagination-nav ul li .page-numbers' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				),
			)
		);

		$this->add_responsive_control(
			'pagination_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid-pagination ul li .page-numbers' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
					'.trx-wcext-pf-grid-{{ID}} .trx-wcext-pf-pagination-nav ul li .page-numbers' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				),
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'pagination_style_hover',
			array(
				'label' => __( 'Hover', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'pagination_hover_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-product-grid-pagination ul li .page-numbers:not(.dots):not(.current):hover' => 'color: {{VALUE}};',
					'.trx-wcext-pf-grid-{{ID}} .trx-wcext-pf-pagination-nav ul li .page-numbers:not(.dots):not(.current):hover' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'pagination_hover_background',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-product-grid-pagination ul li .page-numbers:not(.dots):not(.current):hover' => 'background-color: {{VALUE}};',
					'.trx-wcext-pf-grid-{{ID}} .trx-wcext-pf-pagination-nav ul li .page-numbers:not(.dots):not(.current):hover' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'pagination_hover_border',
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid-pagination ul li .page-numbers:not(.dots):not(.current):hover'
							. ', .trx-wcext-pf-grid-{{ID}} .trx-wcext-pf-pagination-nav ul li .page-numbers:not(.dots):not(.current):hover',
			)
		);

		$this->add_control(
			'pagination_hover_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid-pagination ul li .page-numbers:not(.dots):not(.current):hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
					'.trx-wcext-pf-grid-{{ID}} .trx-wcext-pf-pagination-nav ul li .page-numbers:not(.dots):not(.current):hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				),
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'pagination_style_active',
			array(
				'label' => __( 'Active', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'pagination_active_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-product-grid-pagination ul li span.current' => 'color: {{VALUE}};',
					'.trx-wcext-pf-grid-{{ID}} .trx-wcext-pf-pagination-nav ul li span.current' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'pagination_active_background',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-product-grid-pagination ul li span.current' => 'background-color: {{VALUE}};',
					'.trx-wcext-pf-grid-{{ID}} .trx-wcext-pf-pagination-nav ul li span.current' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'pagination_active_border',
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid-pagination ul li span.current, .trx-wcext-pf-grid-{{ID}} .trx-wcext-pf-pagination-nav ul li span.current',
			)
		);

		$this->add_control(
			'pagination_active_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid-pagination ul li span.current' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
					'.trx-wcext-pf-grid-{{ID}} .trx-wcext-pf-pagination-nav ul li span.current' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				),
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	/**
	 * Style tab: Load More Button (for load_more / infinite_scroll pagination types)
	 *
	 * @return void
	 */
	public function register_style_pf_load_more_section() {

		$this->start_controls_section(
			'section_pf_load_more_style',
			array(
				'label'     => __( 'Load More Button', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'layout_type'     => array( 'grid' ),
					'pagination'      => 'yes',
					'pagination_type' => array( 'load_more', 'infinite_scroll' ),
					'query_type!'     => array( 'cross-sells', 'up-sells' ),
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'pf_load_more_typography',
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid-pagination .trx-wcext-pf-load-more-btn, .trx-wcext-pf-grid-{{ID}} .trx-wcext-pf-pagination-nav .trx-wcext-pf-load-more-btn',
			)
		);

		$this->add_responsive_control(
			'pf_load_more_width',
			array(
				'label'      => __( 'Width', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array( 'min' => 100, 'max' => 800, 'step' => 1 ),
					'%'  => array( 'min' => 10, 'max' => 100, 'step' => 1 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid-pagination .trx-wcext-pf-load-more-btn' => 'width: {{SIZE}}{{UNIT}};',
					'.trx-wcext-pf-grid-{{ID}} .trx-wcext-pf-pagination-nav .trx-wcext-pf-load-more-btn' => 'width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'pf_load_more_height',
			array(
				'label'      => __( 'Height', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array( 'min' => 30, 'max' => 80, 'step' => 1 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid-pagination .trx-wcext-pf-load-more-btn' => 'height: {{SIZE}}{{UNIT}};',
					'.trx-wcext-pf-grid-{{ID}} .trx-wcext-pf-pagination-nav .trx-wcext-pf-load-more-btn' => 'height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->start_controls_tabs( 'pf_load_more_color_tabs' );

		// Normal state
		$this->start_controls_tab(
			'pf_load_more_color_normal',
			array( 'label' => __( 'Normal', 'trx-wcext' ) )
		);

		$this->add_control(
			'pf_load_more_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-product-grid-pagination .trx-wcext-pf-load-more-btn' => 'color: {{VALUE}};',
					'.trx-wcext-pf-grid-{{ID}} .trx-wcext-pf-pagination-nav .trx-wcext-pf-load-more-btn' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'pf_load_more_bg_color',
			array(
				'label'     => __( 'Background', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-product-grid-pagination .trx-wcext-pf-load-more-btn' => 'background-color: {{VALUE}};',
					'.trx-wcext-pf-grid-{{ID}} .trx-wcext-pf-pagination-nav .trx-wcext-pf-load-more-btn' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'      => 'pf_load_more_border',
				'selector'  => '{{WRAPPER}} .trx-wcext-product-grid-pagination .trx-wcext-pf-load-more-btn'
							. ', .trx-wcext-pf-grid-{{ID}} .trx-wcext-pf-pagination-nav .trx-wcext-pf-load-more-btn',
			)
		);

		$this->add_responsive_control(
			'pf_load_more_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid-pagination .trx-wcext-pf-load-more-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'.trx-wcext-pf-grid-{{ID}} .trx-wcext-pf-pagination-nav .trx-wcext-pf-load-more-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'pf_load_more_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid-pagination .trx-wcext-pf-load-more-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'.trx-wcext-pf-grid-{{ID}} .trx-wcext-pf-pagination-nav .trx-wcext-pf-load-more-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_tab();

		// Hover state
		$this->start_controls_tab(
			'pf_load_more_color_hover',
			array( 'label' => __( 'Hover', 'trx-wcext' ) )
		);

		$this->add_control(
			'pf_load_more_hover_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-product-grid-pagination .trx-wcext-pf-load-more-btn:hover'
					. ', {{WRAPPER}} .trx-wcext-product-grid-pagination .trx-wcext-pf-load-more-btn:focus' => 'color: {{VALUE}};',
					'.trx-wcext-pf-grid-{{ID}} .trx-wcext-pf-pagination-nav .trx-wcext-pf-load-more-btn:hover'
					. ', .trx-wcext-pf-grid-{{ID}} .trx-wcext-pf-pagination-nav .trx-wcext-pf-load-more-btn:focus' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'pf_load_more_hover_bg_color',
			array(
				'label'     => __( 'Background', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-product-grid-pagination .trx-wcext-pf-load-more-btn:hover'
					. ', {{WRAPPER}} .trx-wcext-product-grid-pagination .trx-wcext-pf-load-more-btn:focus' => 'background-color: {{VALUE}};',
					'.trx-wcext-pf-grid-{{ID}} .trx-wcext-pf-pagination-nav .trx-wcext-pf-load-more-btn:hover'
					. ', .trx-wcext-pf-grid-{{ID}} .trx-wcext-pf-pagination-nav .trx-wcext-pf-load-more-btn:focus' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'pf_load_more_hover_bd_color',
			array(
				'label'     => __( 'Border Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-product-grid-pagination .trx-wcext-pf-load-more-btn:hover'
					. ', {{WRAPPER}} .trx-wcext-product-grid-pagination .trx-wcext-pf-load-more-btn:focus' => 'border-color: {{VALUE}};',
					'.trx-wcext-pf-grid-{{ID}} .trx-wcext-pf-pagination-nav .trx-wcext-pf-load-more-btn:hover'
					. ', .trx-wcext-pf-grid-{{ID}} .trx-wcext-pf-pagination-nav .trx-wcext-pf-load-more-btn:focus' => 'border-color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}


	/**
	 * Style tab: AJAX Loader
	 *
	 * @return void
	 */
	public function register_style_loader_section() {
		$this->start_controls_section(
			'section_loader_style',
			array(
				'label'     => __( 'AJAX Loader', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'layout_type' => array( 'grid' ),
				),
			)
		);

		$this->add_control(
			'loader_overlay_color',
			array(
				'label'     => __( 'Overlay Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .trx_wcext_loading,
					 {{WRAPPER}} .trx_wcext_loading' => '--trx-wcext-loading-overlay: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'loader_color',
			array(
				'label'     => __( 'Loader Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .trx_wcext_loading,
					 {{WRAPPER}} .trx_wcext_loading' => '--trx-wcext-loading-color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'loader_size',
			array(
				'label'      => __( 'Loader Size', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'#trx-wcext-product-grid-quick-view-{{ID}} .trx_wcext_loading,
					 {{WRAPPER}} .trx_wcext_loading' => '--trx-wcext-loading-size: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Style tab: Sale Ribbon
	 *
	 * @return void
	 */
	public function register_style_sale_section() {

		$this->start_controls_section(
			'section_sale_style',
			array(
				'label'     => __( 'Sale Ribbon', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'sale' => 'yes',
				),
			)
		);

		$this->add_responsive_control(
			'sale_size',
			array(
				'label'      => __( 'Size', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array(
						'min' => 20,
						'max' => 200,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid .trx-wcext-product-grid-product-sale-wrap .trx-wcext-product-grid-product-onsale' => 'min-height: {{SIZE}}{{UNIT}}; min-width: {{SIZE}}{{UNIT}}; line-height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'           => 'sale_typography',
				'global'         => array(
					'default' => Global_Typography::TYPOGRAPHY_TEXT,
				),
				'selector'       => '{{WRAPPER}} .trx-wcext-product-grid-product-sale-wrap .trx-wcext-product-grid-product-onsale',
			)
		);

		$this->add_control(
			'sale_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => 'white',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-product-grid-product-sale-wrap .trx-wcext-product-grid-product-onsale' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'sale_background',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => array(
					'default' => Global_Colors::COLOR_SECONDARY,
				),
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-product-grid .trx-wcext-product-grid-product-sale-wrap .trx-wcext-product-grid-product-onsale' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			array(
				'name'     => 'sale_text_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid-product-sale-wrap .trx-wcext-product-grid-product-onsale',
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'sale_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid .trx-wcext-product-grid-product-sale-wrap .trx-wcext-product-grid-product-onsale',
			)
		);

		$this->add_responsive_control(
			'sale_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid .trx-wcext-product-grid-product-sale-wrap .trx-wcext-product-grid-product-onsale' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				),
			)
		);

		$this->add_responsive_control(
			'sale_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid .trx-wcext-product-grid-product-sale-wrap .trx-wcext-product-grid-product-onsale' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'sale_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid .trx-wcext-product-grid-product-sale-wrap .trx-wcext-product-grid-product-onsale' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Style tab: Featured Ribbon
	 *
	 * @return void
	 */
	public function register_style_featured_section() {

		$this->start_controls_section(
			'section_featured_style',
			array(
				'label'     => __( 'Featured Ribbon', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'featured' => 'yes',
				),
			)
		);

		$this->add_responsive_control(
			'featured_size',
			array(
				'label'      => __( 'Size', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array(
						'min' => 20,
						'max' => 200,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid .trx-wcext-product-grid-product-featured-wrap .trx-wcext-product-grid-product-featured' => 'min-height: {{SIZE}}{{UNIT}}; min-width: {{SIZE}}{{UNIT}}; line-height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'           => 'featured_typography',
				'global'         => array(
					'default' => Global_Typography::TYPOGRAPHY_TEXT,
				),
				'selector'       => '{{WRAPPER}} .trx-wcext-product-grid-product-featured-wrap .trx-wcext-product-grid-product-featured',
			)
		);

		$this->add_control(
			'featured_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-product-grid-product-featured-wrap .trx-wcext-product-grid-product-featured' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'featured_background',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => array(
					'default' => Global_Colors::COLOR_PRIMARY,
				),
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-product-grid .trx-wcext-product-grid-product-featured-wrap .trx-wcext-product-grid-product-featured' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			array(
				'name'     => 'featured_text_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid-product-featured-wrap .trx-wcext-product-grid-product-featured',
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'featured_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid-product-featured-wrap .trx-wcext-product-grid-product-featured',
			)
		);

		$this->add_responsive_control(
			'featured_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid-product-featured-wrap .trx-wcext-product-grid-product-featured' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'featured_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid-product-featured-wrap .trx-wcext-product-grid-product-featured' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'featured_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid-product-featured-wrap .trx-wcext-product-grid-product-featured' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Style tab: Carousel
	 *
	 * @return void
	 */
	public function register_style_carousel_section() {

		$this->start_controls_section(
			'section_carousel_style',
			array(
				'label'     => __( 'Carousel', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'layout_type' => 'carousel',
				),
			)
		);

		$this->add_control(
			'content_carousel_overflow',
			array(
				'label'        => __( 'Carousel Overflow', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => '',
				'label_on'     => __( 'Visible', 'trx-wcext' ),
				'label_off'    => __( 'Hidden', 'trx-wcext' ),
				'return_value' => 'visible',
				'prefix_class' => 'trx-wcext-slider-overflow-',
				'render_type'  => 'template',
			)
		);

		$this->add_responsive_control(
			'controls_align',
			array(
				'label'     => __( 'Controls Position', 'trx-wcext' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => array(
					'flex-start' => array(
						'title' => __( 'Start', 'trx-wcext' ),
						'icon'  => 'eicon-h-align-left',
					),
					'center'     => array(
						'title' => __( 'Center', 'trx-wcext' ),
						'icon'  => 'eicon-h-align-center',
					),
					'flex-end'   => array(
						'title' => __( 'End', 'trx-wcext' ),
						'icon'  => 'eicon-h-align-right',
					),
					'space-between'   => array(
						'title' => __( 'Space Between', 'trx-wcext' ),
						'icon'  => 'eicon-h-align-stretch',
					),
				),
				'default'   => 'center',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-swiper-controls-wrap' => 'justify-content: {{VALUE}}',
				),
				'toggle'    => false,
				'condition' => array(
					'arrows'           => 'yes',
					'dots'             => 'yes',
					'arrows_placement' => 'around_dots',
				),
			)
		);

		// Arrows styles ------------------------------------------

		$this->add_control(
			'content_carousel_arrows',
			array(
				'label'     => esc_html__( 'Arrows', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'condition' => array(
					'arrows' => 'yes',
				),
			)
		);

		$this->add_control(
			'arrows_show_on_hover',
			array(
				'label'        => __( 'Show on hover', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => '',
				'label_on'     => __( 'Yes', 'trx-wcext' ),
				'label_off'    => __( 'No', 'trx-wcext' ),
				'return_value' => 'yes',
				'prefix_class' => 'trx-wcext-slider-arrows-show-on-hover-',
				'render_type'  => 'template',
				'condition'    => array(
					'arrows' => 'yes',
				),
			)
		);

		$this->add_control(
			'arrows_hide_on',
			array(
				'label'        => __( 'Hide on', 'trx-wcext' ),
				'label_block'  => false,
				'type'         => Controls_Manager::SELECT,
				'options'      => array(
					''       => __( 'No hide', 'trx-wcext' ),
					'tablet' => __( 'Tablet', 'trx-wcext' ),
					'mobile' => __( 'Mobile', 'trx-wcext' ),
				),
				'default'      => '',
				'prefix_class' => 'trx-wcext-slider-arrows-hide-on-',
				'render_type'  => 'template',
				'condition'    => array(
					'arrows' => 'yes',
				),
			)
		);

		$this->add_responsive_control(
			'arrows_vertical_align',
			array(
				'label'     => __( 'Vertical Alignment', 'trx-wcext' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => array(
					'top' => array(
						'title' => __( 'Top', 'trx-wcext' ),
						'icon'  => 'eicon-v-align-top',
					),
					'center'     => array(
						'title' => __( 'Middle', 'trx-wcext' ),
						'icon'  => 'eicon-v-align-middle',
					),
					'bottom'   => array(
						'title' => __( 'Bottom', 'trx-wcext' ),
						'icon'  => 'eicon-v-align-bottom',
					),
				),
				'toggle'  => false,
				'default'   => 'center',
				'prefix_class' => 'trx-wcext-slider-arrows-alignment-',
				'condition' => array(
					'arrows'           => 'yes',
					'arrows_placement' => 'side',
				),
			)
		);

		$this->add_responsive_control(
			'arrows_box_size',
			array(
				'label'      => __( 'Arrows Box Size', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'default'    => array( 'size' => '22' ),
				'range'      => array(
					'px' => array(
						'min'  => 15,
						'max'  => 100,
						'step' => 1,
					),
				),
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-slider-arrow' => 'font-size: {{SIZE}}{{UNIT}}; line-height: {{SIZE}}{{UNIT}};',
				),
				'condition'  => array(
					'arrows' => 'yes',
				),
			)
		);

		$this->add_responsive_control(
			'arrows_size',
			array(
				'label'      => __( 'Arrows Size', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'default'    => array( 'size' => '22' ),
				'range'      => array(
					'px' => array(
						'min'  => 15,
						'max'  => 100,
						'step' => 1,
					),
				),
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-slider-arrow svg' => 'font-size: {{SIZE}}{{UNIT}}; line-height: {{SIZE}}{{UNIT}};',
				),
				'condition'  => array(
					'arrows' => 'yes',
				),
			)
		);

		$this->add_responsive_control(
			'arrows_dots_offset',
			array(
				'label'      => __( 'Arrows Offset', 'trx-wcext' ),
				'description' => __( 'Distance between the arrows and the dots (applies to the "Around Dots" arrows position).', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'default'    => array( 'unit' => 'px', 'size' => 15 ),
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 100,
					),
					'em' => array(
						'min'  => 0,
						'max'  => 10,
						'step' => 0.1,
					),
					'rem' => array(
						'min'  => 0,
						'max'  => 10,
						'step' => 0.1,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid-prime-arrow-prev' => 'margin-right: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .trx-wcext-product-grid-prime-arrow-next' => 'margin-left: {{SIZE}}{{UNIT}};',
				),
				'condition'  => array(
					'arrows'           => 'yes',
					'dots'             => 'yes',
					'arrows_placement' => 'around_dots',
					'controls_align!'  => 'space-between'
				),
			)
		);

		$this->add_responsive_control(
			'arrows_position',
			array(
				'label'      => __( 'Arrows Horizontal Position', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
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
					'{{WRAPPER}} .trx-wcext-product-grid-prime-arrow-next' => 'right: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .trx-wcext-product-grid-prime-arrow-prev' => 'left: {{SIZE}}{{UNIT}};',
				),
				'condition'  => array(
					'arrows'           => 'yes',
					'arrows_placement' => 'side',
				),
			)
		);

		$this->add_responsive_control(
			'arrows_v_position',
			array(
				'label'      => __( 'Arrows Vertical Position', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'range'      => array(
					'px' => array(
						'min' => -500,
						'max' => 500,
					),
					'%' => array(
						'min' => -20,
						'max' => 120,
					),
					'em' => array(
						'min' => -50,
						'max' => 50,
						'step' => 0.1,
					),
					'rem' => array(
						'min' => -50,
						'max' => 50,
						'step' => 0.1,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}}:not(.trx-wcext-slider-arrows-alignment-bottom) .trx-wcext-product-grid-prime-arrow-next' => 'top: {{SIZE}}{{UNIT}}; transform: none;',
					'{{WRAPPER}}:not(.trx-wcext-slider-arrows-alignment-bottom) .trx-wcext-product-grid-prime-arrow-prev' => 'top: {{SIZE}}{{UNIT}}; transform: none;',
					'{{WRAPPER}}.trx-wcext-slider-arrows-alignment-bottom .trx-wcext-product-grid-prime-arrow-next' => 'bottom: {{SIZE}}{{UNIT}}; transform: none;',
					'{{WRAPPER}}.trx-wcext-slider-arrows-alignment-bottom .trx-wcext-product-grid-prime-arrow-prev' => 'bottom: {{SIZE}}{{UNIT}}; transform: none;',
				),
				'condition'  => array(
					'arrows'           => 'yes',
					'arrows_placement' => 'side',
				),
			)
		);

		$this->start_controls_tabs( 'tabs_arrows_style' );

		$this->start_controls_tab(
			'tab_arrows_normal',
			array(
				'label'     => __( 'Normal', 'trx-wcext' ),
				'condition' => array(
					'arrows' => 'yes',
				),
			)
		);

		$this->add_control(
			'arrows_bg_color_normal',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-slider-arrow' => 'background-color: {{VALUE}};',
				),
				'condition' => array(
					'arrows' => 'yes',
				),
			)
		);

		$this->add_control(
			'arrows_color_normal',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-slider-arrow' => 'color: {{VALUE}};',
				),
				'condition' => array(
					'arrows' => 'yes',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'        => 'arrows_border_normal',
				'label'       => __( 'Border', 'trx-wcext' ),
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => '{{WRAPPER}} .trx-wcext-slider-arrow',
				'condition'   => array(
					'arrows' => 'yes',
				),
			)
		);

		$this->add_responsive_control(
			'arrows_border_radius_normal',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-slider-arrow' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
				'condition'  => array(
					'arrows' => 'yes',
				),
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'tab_arrows_hover',
			array(
				'label'     => __( 'Hover', 'trx-wcext' ),
				'condition' => array(
					'arrows' => 'yes',
				),
			)
		);

		$this->add_control(
			'arrows_bg_color_hover',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-slider-arrow:hover' => 'background-color: {{VALUE}};',
				),
				'condition' => array(
					'arrows' => 'yes',
				),
			)
		);

		$this->add_control(
			'arrows_color_hover',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-slider-arrow:hover' => 'color: {{VALUE}};',
				),
				'condition' => array(
					'arrows' => 'yes',
				),
			)
		);

		$this->add_control(
			'arrows_border_color_hover',
			array(
				'label'     => __( 'Border Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-slider-arrow:hover' => 'border-color: {{VALUE}};',
				),
				'condition' => array(
					'arrows' => 'yes',
				),
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_responsive_control(
			'arrows_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-slider-arrow' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
				'separator'  => 'before',
				'condition'  => array(
					'arrows' => 'yes',
				),
			)
		);

		// Dots styles -----------------------------------
		$this->add_control(
			'content_carousel_dots',
			array(
				'label'     => esc_html__( 'Dots', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'condition' => array(
					'dots' => 'yes',
				),
			)
		);

		$this->add_responsive_control(
			'dots_spacing',
			array(
				'label'      => __( 'Spacing', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'range'      => array(
					'px' => array(
						'min'  => 1,
						'max'  => 30,
						'step' => 1,
					),
				),
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-swiper-container-wrap .swiper-pagination-bullet' => 'margin-left: {{SIZE}}{{UNIT}}; margin-right: {{SIZE}}{{UNIT}}',
				),
				'condition'  => array(
					'dots' => 'yes',
				),
			)
		);

		$this->start_controls_tabs( 'tabs_dots_style' );

		$this->start_controls_tab(
			'tab_dots_normal',
			array(
				'label'     => __( 'Normal', 'trx-wcext' ),
				'condition' => array(
					'dots' => 'yes',
				),
			)
		);

		$this->add_responsive_control(
			'dots_size',
			array(
				'label'      => __( 'Size', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'range'      => array(
					'px' => array(
						'min'  => 2,
						'max'  => 40,
						'step' => 1,
					),
				),
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-swiper-container-wrap .swiper-pagination-bullet' => 'height: {{SIZE}}{{UNIT}}; width: {{SIZE}}{{UNIT}}',
				),
				'condition'  => array(
					'dots' => 'yes',
				),
			)
		);

		$this->add_responsive_control(
			'dots_width',
			array(
				'label'      => __( 'Width', 'trx-wcext' ),
				'description' => __( 'Set a custom width for the dots. If left empty, the width will be equal to the height.', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'range'      => array(
					'px' => array(
						'min'  => 2,
						'max'  => 40,
						'step' => 1,
					),
				),
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-swiper-container-wrap .swiper-pagination-bullet' => 'width: {{SIZE}}{{UNIT}}',
				),
				'condition'  => array(
					'dots' => 'yes',
				),
			)
		);

		$this->add_control(
			'dots_color_normal',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-swiper-container-wrap .swiper-pagination-bullet' => 'background: {{VALUE}};',
				),
				'condition' => array(
					'dots' => 'yes',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'        => 'dots_border_normal',
				'label'       => __( 'Border', 'trx-wcext' ),
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => '{{WRAPPER}} .trx-wcext-swiper-container-wrap .swiper-pagination-bullet',
				'condition'   => array(
					'dots' => 'yes',
				),
			)
		);

		$this->add_responsive_control(
			'dots_border_radius_normal',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-swiper-container-wrap .swiper-pagination-bullet' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
				'condition'  => array(
					'dots' => 'yes',
				),
			)
		);

		$this->add_responsive_control(
			'dots_margin',
			array(
				'label'              => __( 'Margin', 'trx-wcext' ),
				'type'               => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'allowed_dimensions' => 'vertical',
				'placeholder'        => array(
					'top'    => '',
					'right'  => 'auto',
					'bottom' => '',
					'left'   => 'auto',
				),
				'selectors'          => array(
					'{{WRAPPER}} .trx-wcext-swiper-container-wrap > .swiper-pagination-bullets'
					. ', {{WRAPPER}} .trx-wcext-swiper-container-wrap > .trx-wcext-swiper-controls-wrap' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
				'condition'          => array(
					'dots' => 'yes',
				),
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'tab_dots_active',
			array(
				'label'     => __( 'Active', 'trx-wcext' ),
				'condition' => array(
					'dots' => 'yes',
				),
			)
		);

		$this->add_responsive_control(
			'dots_size_active',
			array(
				'label'      => __( 'Size', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'range'      => array(
					'px' => array(
						'min'  => 2,
						'max'  => 40,
						'step' => 1,
					),
				),
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-swiper-container-wrap .swiper-pagination-bullet.swiper-pagination-bullet-active' => 'height: {{SIZE}}{{UNIT}}; width: {{SIZE}}{{UNIT}}',
				),
				'condition'  => array(
					'dots' => 'yes',
				),
			)
		);

		$this->add_responsive_control(
			'dots_width_active',
			array(
				'label'      => __( 'Width', 'trx-wcext' ),
				'description' => __( 'Set a custom width for the dots to make a long bullets. If left empty, the width will be equal to the size.', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'range'      => array(
					'px' => array(
						'min'  => 2,
						'max'  => 40,
						'step' => 1,
					),
				),
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-swiper-container-wrap .swiper-pagination-bullet.swiper-pagination-bullet-active' => 'width: {{SIZE}}{{UNIT}}',
				),
				'condition'  => array(
					'dots' => 'yes',
				),
			)
		);

		$this->add_control(
			'dots_color_active',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-swiper-container-wrap .swiper-pagination-bullet.swiper-pagination-bullet-active' => 'background: {{VALUE}};',
				),
				'condition' => array(
					'dots' => 'yes',
				),
			)
		);

		$this->add_control(
			'dots_border_color_active',
			array(
				'label'     => __( 'Border Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-swiper-container-wrap .swiper-pagination-bullet.swiper-pagination-bullet-active' => 'border-color: {{VALUE}};',
				),
				'condition' => array(
					'dots' => 'yes',
				),
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'tab_dots_hover',
			array(
				'label'     => __( 'Hover', 'trx-wcext' ),
				'condition' => array(
					'dots' => 'yes',
				),
			)
		);

		$this->add_control(
			'dots_color_hover',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-swiper-container-wrap .swiper-pagination-bullet:hover' => 'background: {{VALUE}};',
				),
				'condition' => array(
					'dots' => 'yes',
				),
			)
		);

		$this->add_control(
			'dots_border_color_hover',
			array(
				'label'     => __( 'Border Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-swiper-container-wrap .swiper-pagination-bullet:hover' => 'border-color: {{VALUE}};',
				),
				'condition' => array(
					'dots' => 'yes',
				),
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	/**
	 * Style tab: Empty Products Message
	 *
	 * @return void
	 */
	public function register_style_empty_section() {

		$this->start_controls_section(
			'section_empty_style',
			array(
				'label' => __( 'Empty Products Message', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'empty_typography',
				'global'   => array(
					'default' => Global_Typography::TYPOGRAPHY_TEXT,
				),
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid-empty',
			)
		);

		$this->add_responsive_control(
			'empty_text_align',
			array(
				'label'     => __( 'Text Alignment', 'trx-wcext' ),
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
					'{{WRAPPER}} .trx-wcext-product-grid-empty' => 'text-align: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'empty_text_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-product-grid-empty' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'empty_background',
				'types'    => array( 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid-empty',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'empty_border',
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid-empty',
			)
		);

		$this->add_responsive_control(
			'empty_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid-empty' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'empty_box_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid-empty',
			)
		);

		$this->add_responsive_control(
			'empty_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid-empty' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'empty_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid-empty' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Style tab: Out of Stock Ribbon
	 *
	 * @return void
	 */
	public function register_style_sold_out_section() {

		$this->start_controls_section(
			'section_sold_out_style',
			array(
				'label'     => __( 'Out of Stock Ribbon', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'sold_out' => 'yes',
				),
			)
		);

		$this->add_responsive_control(
			'sold_out_width',
			array(
				'label'      => __( 'Size', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array(
						'min' => 20,
						'max' => 200,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid-out-of-stock' => 'width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'sold_out_typography',
				'global'   => array(
					'default' => Global_Typography::TYPOGRAPHY_TEXT,
				),
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid-out-of-stock',
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'sold_out_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid-out-of-stock',
			)
		);

		$this->add_control(
			'sold_out_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-product-grid-out-of-stock' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'sold_out_background',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => array(
					'default' => Global_Colors::COLOR_SECONDARY,
				),
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-product-grid-out-of-stock' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'sold_out_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid-out-of-stock' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				),
			)
		);

		$this->add_responsive_control(
			'sold_out_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid-out-of-stock' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'sold_out_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid-out-of-stock' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Style Tab: Brand
	 */
	public function register_style_brand_section() {

		$this->start_controls_section(
			'section_brand_style',
			array(
				'label'     => self::get_brand_label(),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'style' => 'default',
				),
			)
		);

		$this->add_control(
			'brand_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-product-grid .trx-wcext-product-grid-product-brand > a' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'brand_color_hover',
			array(
				'label'     => __( 'Color Hover', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-product-grid .trx-wcext-product-grid-product-brand > a:hover' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'brand_typography',
				'global'   => array(
					'default' => Global_Typography::TYPOGRAPHY_TEXT,
				),
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid .trx-wcext-product-grid-product-brand',
			)
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			array(
				'name'     => 'brand_text_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid .trx-wcext-product-grid-product-brand',
			)
		);

		$this->add_responsive_control(
			'brand_spacing',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid .trx-wcext-product-grid-product-brand' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Style Tab: Title
	 */
	public function register_style_title_section() {

		$this->start_controls_section(
			'section_title_style',
			array(
				'label' => __( 'Title', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'title_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => array(
					'default' => Global_Colors::COLOR_PRIMARY,
				),
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-product-grid .woocommerce-loop-product__title' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'title_hover_color',
			array(
				'label'     => __( 'Hover Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => array(
					'default' => Global_Colors::COLOR_PRIMARY,
				),
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-product-grid .woocommerce-loop-product__title:hover' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'title_typography',
				'global'   => array(
					'default' => Global_Typography::TYPOGRAPHY_PRIMARY,
				),
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid .woocommerce-loop-product__title',
			)
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			array(
				'name'     => 'title_text_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid .woocommerce-loop-product__title',
			)
		);

		$this->add_responsive_control(
			'title_spacing',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid .woocommerce-loop-product__title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Style Tab: Category
	 */
	public function register_style_cat_section() {

		$this->start_controls_section(
			'section_category_style',
			array(
				'label'     => __( 'Category', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'style' => 'default',
				),
			)
		);

		$this->add_control(
			'category_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => array(
					'default' => Global_Colors::COLOR_TEXT,
				),
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-product-grid .trx-wcext-product-grid-product-category' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'category_typography',
				'global'   => array(
					'default' => Global_Typography::TYPOGRAPHY_TEXT,
				),
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid .trx-wcext-product-grid-product-category',
			)
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			array(
				'name'     => 'category_text_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid .trx-wcext-product-grid-product-category',
			)
		);

		$this->add_responsive_control(
			'category_spacing',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid .trx-wcext-product-grid-product-category' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Style Tab: Description
	 */
	public function register_style_product_excerpt_section() {

		$this->start_controls_section(
			'section_desc_style',
			array(
				'label'      => __( 'Description', 'trx-wcext' ),
				'tab'        => Controls_Manager::TAB_STYLE,
				'conditions' => array(
					'relation' => 'or',
					'terms'    => array(
						array(
							'name'     => 'style',
							'operator' => '==',
							'value'    => 'default',
						),
						array(
							'name'     => 'style',
							'operator' => '==',
							'value'    => 'brief_2',
						),
					),
				),
			)
		);

		$this->add_control(
			'desc_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => array(
					'default' => Global_Colors::COLOR_TEXT,
				),
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-product-grid .trx-wcext-product-grid-product-desc' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'desc_typography',
				'global'   => array(
					'default' => Global_Typography::TYPOGRAPHY_TEXT,
				),
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid .trx-wcext-product-grid-product-desc',
			)
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			array(
				'name'     => 'desc_text_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid .trx-wcext-product-grid-product-desc',
			)
		);

		$this->add_responsive_control(
			'desc_spacing',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid .trx-wcext-product-grid-product-desc' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Style Tab: Price
	 */
	public function register_style_product_price_section() {

		$this->start_controls_section(
			'section_price_style',
			array(
				'label' => __( 'Price', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->start_controls_tabs( 'price_style_tabs' );

		$this->start_controls_tab(
			'price_tab',
			array(
				'label' => __( 'Price', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'price_color',
			array(
				'label'     => __( 'Price Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => array(
					'default' => Global_Colors::COLOR_TEXT,
				),
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-product-grid .trx-wcext-product-grid-inner ul.products li.product .trx-wcext-product-grid-product-wrapper .price' => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'price_typography',
				'global'   => array(
					'default' => Global_Typography::TYPOGRAPHY_TEXT,
				),
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid .trx-wcext-product-grid-inner ul.products li.product .trx-wcext-product-grid-product-wrapper .price',
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'slashed_price_tab',
			array(
				'label' => __( 'Slashed', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'slashed_price_color',
			array(
				'label'     => __( 'Slashed Price Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => array(
					'default' => Global_Colors::COLOR_TEXT,
				),
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-product-grid .trx-wcext-product-grid-inner ul.products li.product .trx-wcext-product-grid-product-wrapper .price del' => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'slashed_price_typography',
				'global'   => array(
					'default' => Global_Typography::TYPOGRAPHY_TEXT,
				),
				'exclude'  => array( 'word_spacing' ),
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid .trx-wcext-product-grid-inner ul.products li.product .trx-wcext-product-grid-product-wrapper .price del',
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_responsive_control(
			'price_spacing',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'default'    => array(
					'top'      => '0',
					'bottom'   => '0.5',
					'left'     => '0',
					'right'    => '0',
					'unit'     => 'em',
					'isLinked' => false,
				),
				'range'      => array(
					'em' => array( 'step' => 0.1 ),
					'rem' => array( 'step' => 0.1 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid .trx-wcext-product-grid-inner ul.products li.product .trx-wcext-product-grid-product-wrapper .price' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
				'separator'  => 'before',
			)
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			array(
				'name'     => 'price_text_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-product-grid .trx-wcext-product-grid-inner ul.products li.product .trx-wcext-product-grid-product-wrapper .price',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Style Tab: Rating
	 */
	public function register_style_product_rating_section() {

		$this->start_controls_section(
			'section_rating_style',
			array(
				'label'     => __( 'Rating', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'star_color',
			array(
				'label'     => __( 'Star Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-product-grid li.product div.star-rating span' => 'color: {{VALUE}}',
					'{{WRAPPER}} .trx-wcext-product-grid li.product div.star-rating' => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_control(
			'empty_star_color',
			array(
				'label'     => __( 'Empty Star Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-product-grid li.product div.star-rating::before' => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_control(
			'star_size',
			array(
				'label'      => __( 'Star Size', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'default'    => array( 'unit' => 'em' ),
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'em'  => array( 'min' => 0, 'max' => 4, 'step' => 0.1 ),
					'rem' => array( 'min' => 0, 'max' => 4, 'step' => 0.1 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid li.product .star-rating' => 'font-size: {{SIZE}}{{UNIT}}',
				),
			)
		);

		$this->add_responsive_control(
			'rating_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'allowed_dimensions' => array( 'top', 'bottom' ),
				'default' => array(
					'unit' => 'px',
					'top' => '',
					'bottom' => '',
					'left' => 'auto',
					'right' => 'auto',
				),
				'selectors'  => array(
					'{{WRAPPER}}  .trx-wcext-product-grid li.product .star-rating' => 'margin-top: {{TOP}}{{UNIT}}; margin-bottom: {{BOTTOM}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Style Tab: Add To Cart Button
	 */
	public function register_style_product_cta_section() {

		$this->start_controls_section(
			'section_button_style',
			array(
				'label' => __( 'Add To Cart', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'       => 'cta_typography',
				'selector'   => '{{WRAPPER}} ul.products li.product .trx-wcext-product-grid-details-wrap .trx-wcext-product-grid-atc-button .button,
								{{WRAPPER}} ul.products li.product .trx-wcext-product-grid-product-buttons-wrapper .trx-wcext-product-grid-atc-button .button,
								{{WRAPPER}} ul.products li.product .trx-wcext-product-grid-product-wrapper-brief .trx-wcext-product-grid-atc-button .button',
				'global'     => array(
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				),
				'conditions' => array(
					'relation' => 'or',
					'terms'    => array(
						array(
							'name'     => 'cta_position',
							'operator' => 'in',
							'value'    => array( 'default', 'in_buttons' ),
						),
						array(
							'name'     => 'style',
							'operator' => 'in',
							'value'    => array( 'brief_1', 'brief_2' ),
						),
					),
				),
			)
		);

		$this->add_responsive_control(
			'cta_alignment',
			array(
				'label'                => __( 'Alignment', 'trx-wcext' ),
				'type'                 => Controls_Manager::CHOOSE,
				'label_block'          => false,
				'options'              => array(
					'flex-start'  => array(
						'title' => __( 'Left', 'trx-wcext' ),
						'icon'  => 'eicon-text-align-left',
					),
					'center' => array(
						'title' => __( 'Center', 'trx-wcext' ),
						'icon'  => 'eicon-text-align-center',
					),
					'flex-end' => array(
						'title' => __( 'Right', 'trx-wcext' ),
						'icon'  => 'eicon-text-align-right',
					),
				),
				'selectors'            => array(
					'{{WRAPPER}} .trx-wcext-product-grid ul.products li.product .trx-wcext-product-grid-atc-button .add_to_cart_wrap .button' => 'justify-content: {{VALUE}}',
				),
				'condition'            => array(
					'cta_position' => array( 'default', 'in_buttons' ),
				),
			)
		);

		$this->add_responsive_control(
			'cta_width',
			array(
				'label'      => __( 'Size', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'default'    => array(
					'unit' => '%',
				),
				'range'      => array(
					'em'  => array( 'min' => 0, 'max' => 15, 'step' => 0.1 ),
					'rem' => array( 'min' => 0, 'max' => 15, 'step' => 0.1 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-grid ul.products li.product .trx-wcext-product-grid-atc-button .add_to_cart_wrap .button' => 'min-width: {{SIZE}}{{UNIT}};',
				),
				'condition'  => array(
					'style' => 'default',
					'cta_position' => 'default',
				),
			)
		);

		$this->add_responsive_control(
			'cta_min_width',
			array(
				'label'      => __( 'Size', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'em'  => array( 'min' => 0, 'max' => 15, 'step' => 0.1 ),
					'rem' => array( 'min' => 0, 'max' => 15, 'step' => 0.1 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} ul.products li.product .trx-wcext-product-grid-product-wrapper-brief .trx-wcext-product-grid-atc-button .button' => 'min-width: {{SIZE}}{{UNIT}};',
				),
				'condition'  => array(
					'style' => array( 'brief_1', 'brief_2' ),
				),
			)
		);

		$this->add_responsive_control(
			'cta_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} ul.products li.product .trx-wcext-product-grid-details-wrap .trx-wcext-product-grid-atc-button .button,
					 {{WRAPPER}} ul.products li.product .trx-wcext-product-grid-product-buttons-wrapper .trx-wcext-product-grid-atc-button .button,
					 {{WRAPPER}} ul.products li.product .trx-wcext-product-grid-product-wrapper-brief .trx-wcext-product-grid-atc-button .button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
				'conditions' => array(
					'relation' => 'or',
					'terms'    => array(
						array(
							'name'     => 'cta_position',
							'operator' => 'in',
							'value'    => array( 'default', 'in_buttons' ),
						),
						array(
							'name'     => 'style',
							'operator' => 'in',
							'value'    => array( 'brief_1', 'brief_2' ),
						),
					),
				),
			)
		);

		$this->start_controls_tabs( 'cta_style_tabs' );

		$this->start_controls_tab( 'cta_style_tab_normal', array( 'label' => __( 'Normal', 'trx-wcext' ) ) );

		$this->add_control(
			'cta_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} ul.products li.product .trx-wcext-product-grid-details-wrap .trx-wcext-product-grid-atc-button .button,
					 {{WRAPPER}} ul.products li.product .trx-wcext-product-grid-product-buttons-wrapper .trx-wcext-product-grid-atc-button .button,
					 {{WRAPPER}} ul.products li.product .trx-wcext-product-grid-product-wrapper-brief .trx-wcext-product-grid-atc-button .button,
					 {{WRAPPER}} ul.products li.product .trx-wcext-product-grid-cart-btn .trx-wcext-icon' => 'color: {{VALUE}};',
					'{{WRAPPER}} ul.products li.product .trx-wcext-product-grid-cart-btn .trx-wcext-icon svg' => 'fill: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'cta_background',
				'types'    => array( 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} ul.products li.product .trx-wcext-product-grid-details-wrap .trx-wcext-product-grid-atc-button .button,
								{{WRAPPER}} ul.products li.product .trx-wcext-product-grid-product-buttons-wrapper .trx-wcext-product-grid-atc-button .button,
								{{WRAPPER}} ul.products li.product .trx-wcext-product-grid-product-wrapper-brief .trx-wcext-product-grid-atc-button .button,
								{{WRAPPER}} ul.products li.product .trx-wcext-product-grid-cart-btn',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'cta_border',
				'selector' => '{{WRAPPER}} ul.products li.product .trx-wcext-product-grid-details-wrap .trx-wcext-product-grid-atc-button .button'
							. ', {{WRAPPER}} ul.products li.product .trx-wcext-product-grid-product-buttons-wrapper .trx-wcext-product-grid-atc-button .button'
							. ', {{WRAPPER}} ul.products li.product .trx-wcext-product-grid-product-wrapper-brief .trx-wcext-product-grid-atc-button .button'
							. ', {{WRAPPER}} ul.products li.product .trx-wcext-product-grid-cart-btn',
			)
		);

		$this->add_control(
			'cta_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} ul.products li.product .trx-wcext-product-grid-details-wrap .trx-wcext-product-grid-atc-button .button'
					. ', {{WRAPPER}} ul.products li.product .trx-wcext-product-grid-product-buttons-wrapper .trx-wcext-product-grid-atc-button .button'
					. ', {{WRAPPER}} ul.products li.product .trx-wcext-product-grid-product-wrapper-brief .trx-wcext-product-grid-atc-button .button'
					. ', {{WRAPPER}} ul.products li.product .trx-wcext-product-grid-cart-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'cta_shadow',
				'selector' => '{{WRAPPER}} ul.products li.product .trx-wcext-product-grid-details-wrap .trx-wcext-product-grid-atc-button .button'
							. ', {{WRAPPER}} ul.products li.product .trx-wcext-product-grid-product-buttons-wrapper .trx-wcext-product-grid-atc-button .button'
							. ', {{WRAPPER}} ul.products li.product .trx-wcext-product-grid-product-wrapper-brief .trx-wcext-product-grid-atc-button .button'
							. ', {{WRAPPER}} ul.products li.product .trx-wcext-product-grid-cart-btn',
			)
		);

		$this->add_responsive_control(
			'cta_btn_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'default'    => array(
					'top'      => '7',
					'right'    => '7',
					'bottom'   => '7',
					'left'     => '7',
					'unit'     => 'px',
					'isLinked' => true,
				),
				'selectors'  => array(
					'{{WRAPPER}} ul.products li.product .trx-wcext-product-grid-product-actions-wrapper .trx-wcext-icon' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
				'condition' => array(
					'cta_position' => 'in_actions',
				),
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab( 'cta_style_tab_hover', array( 'label' => __( 'Hover', 'trx-wcext' ) ) );

		$this->add_control(
			'cta_color_hover',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} ul.products li.product .trx-wcext-product-grid-details-wrap .trx-wcext-product-grid-atc-button .button:hover,
					 {{WRAPPER}} ul.products li.product .trx-wcext-product-grid-product-buttons-wrapper .trx-wcext-product-grid-atc-button .button:hover,
					 {{WRAPPER}} ul.products li.product .trx-wcext-product-grid-product-wrapper-brief .trx-wcext-product-grid-atc-button .button:hover,
					 {{WRAPPER}} ul.products li.product .trx-wcext-product-grid-cart-btn:hover .trx-wcext-icon' => 'color: {{VALUE}}',
					'{{WRAPPER}} ul.products li.product .trx-wcext-product-grid-cart-btn:hover .trx-wcext-icon svg' => 'fill: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'cta_background_hover',
				'types'    => array( 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} ul.products li.product .trx-wcext-product-grid-details-wrap .trx-wcext-product-grid-atc-button .button:hover'
							. ', {{WRAPPER}} ul.products li.product .trx-wcext-product-grid-product-buttons-wrapper .trx-wcext-product-grid-atc-button .button:hover'
							. ', {{WRAPPER}} ul.products li.product .trx-wcext-product-grid-product-wrapper-brief .trx-wcext-product-grid-atc-button .button:hover'
							. ', {{WRAPPER}} ul.products li.product .trx-wcext-product-grid-cart-btn:hover',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'cta_border_hover',
				'selector' => '{{WRAPPER}} ul.products li.product .trx-wcext-product-grid-details-wrap .trx-wcext-product-grid-atc-button .button:hover'
							. ', {{WRAPPER}} ul.products li.product .trx-wcext-product-grid-product-buttons-wrapper .trx-wcext-product-grid-atc-button .button:hover'
							. ', {{WRAPPER}} ul.products li.product .trx-wcext-product-grid-product-wrapper-brief .trx-wcext-product-grid-atc-button .button:hover'
							. ', {{WRAPPER}} ul.products li.product .trx-wcext-product-grid-cart-btn:hover',
			)
		);

		$this->add_control(
			'cta_radius_hover',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} ul.products li.product .trx-wcext-product-grid-details-wrap .trx-wcext-product-grid-atc-button .button:hover'
					. ', {{WRAPPER}} ul.products li.product .trx-wcext-product-grid-product-buttons-wrapper .trx-wcext-product-grid-atc-button .button:hover'
					. ', {{WRAPPER}} ul.products li.product .trx-wcext-product-grid-product-wrapper-brief .trx-wcext-product-grid-atc-button .button:hover'
					. ', {{WRAPPER}} ul.products li.product .trx-wcext-product-grid-cart-btn:hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'cta_shadow_hover',
				'selector' => '{{WRAPPER}} ul.products li.product .trx-wcext-product-grid-details-wrap .trx-wcext-product-grid-atc-button .button:hover'
							. ', {{WRAPPER}} ul.products li.product .trx-wcext-product-grid-product-buttons-wrapper .trx-wcext-product-grid-atc-button .button:hover'
							. ', {{WRAPPER}} ul.products li.product .trx-wcext-product-grid-product-wrapper-brief .trx-wcext-product-grid-atc-button .button:hover'
							. ', {{WRAPPER}} ul.products li.product .trx-wcext-product-grid-cart-btn:hover',
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab( 'cta_style_tab_added', array( 'label' => __( 'Added', 'trx-wcext' ) ) );

		$this->add_control(
			'cta_color_added',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} ul.products li.product .trx-wcext-product-grid-details-wrap .trx-wcext-product-grid-atc-button .button.added,
					 {{WRAPPER}} ul.products li.product .trx-wcext-product-grid-product-buttons-wrapper .trx-wcext-product-grid-atc-button .button.added,
					 {{WRAPPER}} ul.products li.product .trx-wcext-product-grid-product-wrapper-brief .trx-wcext-product-grid-atc-button .button.added,
					 {{WRAPPER}} ul.products li.product .trx-wcext-product-grid-cart-btn.added .trx-wcext-icon' => 'color: {{VALUE}};',
					'{{WRAPPER}} ul.products li.product .trx-wcext-product-grid-cart-btn.added .trx-wcext-icon svg' => 'fill: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'cta_background_added',
				'types'    => array( 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} ul.products li.product .trx-wcext-product-grid-details-wrap .trx-wcext-product-grid-atc-button .button.added,
								{{WRAPPER}} ul.products li.product .trx-wcext-product-grid-product-buttons-wrapper .trx-wcext-product-grid-atc-button .button.added,
								{{WRAPPER}} ul.products li.product .trx-wcext-product-grid-product-wrapper-brief .trx-wcext-product-grid-atc-button .button.added,
								{{WRAPPER}} ul.products li.product .trx-wcext-product-grid-cart-btn.added',
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'cta_shadow_added',
				'selector' => '{{WRAPPER}} ul.products li.product .trx-wcext-product-grid-details-wrap .trx-wcext-product-grid-atc-button .button.added,
								{{WRAPPER}} ul.products li.product .trx-wcext-product-grid-product-buttons-wrapper .trx-wcext-product-grid-atc-button .button.added,
								{{WRAPPER}} ul.products li.product .trx-wcext-product-grid-product-wrapper-brief .trx-wcext-product-grid-atc-button .button.added,
								{{WRAPPER}} ul.products li.product .trx-wcext-product-grid-cart-btn.added',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'cta_border_added',
				'selector' => '{{WRAPPER}} ul.products li.product .trx-wcext-product-grid-details-wrap .trx-wcext-product-grid-atc-button .button.added,
								{{WRAPPER}} ul.products li.product .trx-wcext-product-grid-product-buttons-wrapper .trx-wcext-product-grid-atc-button .button.added,
								{{WRAPPER}} ul.products li.product .trx-wcext-product-grid-product-wrapper-brief .trx-wcext-product-grid-atc-button .button.added,
								{{WRAPPER}} ul.products li.product .trx-wcext-product-grid-cart-btn.added',
			)
		);

		$this->add_control(
			'cta_radius_added',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} ul.products li.product .trx-wcext-product-grid-details-wrap .trx-wcext-product-grid-atc-button .button.added,
					 {{WRAPPER}} ul.products li.product .trx-wcext-product-grid-product-buttons-wrapper .trx-wcext-product-grid-atc-button .button.added,
					 {{WRAPPER}} ul.products li.product .trx-wcext-product-grid-product-wrapper-brief .trx-wcext-product-grid-atc-button .button.added,
					 {{WRAPPER}} ul.products li.product .trx-wcext-product-grid-cart-btn.added' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				),
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	/*-----------------------------------------------------------------------------------*/
	/*	HELPERS
	/*-----------------------------------------------------------------------------------*/

	/**
	 * Get queries.
     * 
	 * @return void
	 */
	public function get_queries() {
		return array(
			'all'         => __( 'All Products', 'trx-wcext' ),
			'main'        => __( 'Main Query', 'trx-wcext' ),
			'custom'      => __( 'Custom Query', 'trx-wcext' ),
			'related'     => __( 'Related Products', 'trx-wcext' ),
			'cross-sells' => __( 'Cross-Sells', 'trx-wcext' ),
			'up-sells'    => __( 'Upsells', 'trx-wcext' )
		);
	}

	/**
	 * Get Woocommerce Categories.
	 *
	 * @param  mixed $id
	 * @return void
	 */
	protected function get_woo_categories( $id = 'slug' ) {

		$product_cat = array();

		$cat_args = array(
            'taxonomy'   => 'product_cat',
			'orderby'    => 'name',
			'order'      => 'asc',
			'hide_empty' => false,
		);

		$product_categories = get_terms( $cat_args );

		if ( ! empty( $product_categories ) ) {

			foreach ( $product_categories as $key => $category ) {

				$cat_id                 = 'slug' === $id ? $category->slug : $category->term_id;
				$product_cat[ $cat_id ] = $category->name;

			}
		}

		return $product_cat;
	}

	/**
	 * Get woo tags.
	 *
	 * @access protected
	 *
	 * @return array
	 */
	protected function get_woo_tags() {

		$product_tag = array();

		$tag_args = array(
            'taxonomy'  => 'product_tag',
			'orderby'    => 'name',
			'order'      => 'asc',
			'hide_empty' => false,
		);

		$terms = get_terms( $tag_args );

		if ( ! empty( $terms ) ) {

			foreach ( $terms as $key => $tag ) {

				$product_tag[ $tag->slug ] = $tag->name;
			}
		}

		return $product_tag;
	}

	/**
	 * Get posts list
	 *
	 * Used to set Premium_Post_Filter control default settings.
	 *
	 * @param  mixed $post_type
	 * @return void
	 */
	protected function get_default_posts_list( $post_type ) {

        global $wpdb;

		$list = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT ID, post_title FROM $wpdb->posts WHERE post_type = %s AND post_status = 'publish'",
                $post_type
            )
        );

        $options = array();

        if ( ! empty( $list ) ) {
            foreach ( $list as $post ) {
                $options[ $post->ID ] = $post->post_title;
            }
        }

		return $options;
	}

	/**
	 * Return true if current theme supports WooCommerce Extension 'Brand'.
	 */
	public function is_woo_brand_supported() {
		return function_exists( 'wc_get_brands' );
	}

	/**
	 * The word to use for the brand block of the product card.
	 *
	 * The Brand module renames it to the store's own entity (Author, Designer, Manufacturer…).
	 * Without that module the filter is unregistered and the literal default is returned.
	 *
	 * @return string
	 */
	public static function get_brand_label() {
		return (string) apply_filters( 'trx_wcext_filter/brand_label_singular', __( 'Brand', 'trx-wcext' ) );
	}

	/**
	 * The brand whose archive page the grid is rendered on, if any.
	 *
	 * Kept as a thin alias: the filter widgets need the very same context for their counts, so
	 * the resolution lives next to the counting pipeline in {@see ProductFilterHelper}.
	 *
	 * @return string  Brand term slug, or '' when the page is not a brand archive.
	 */
	public static function get_archive_brand_slug() {
		return ProductFilterHelper::get_archive_brand_slug();
	}

	/**
	 * The brand archive context forwarded with an AJAX request.
	 *
	 * The AJAX endpoints re-render the widget outside the original archive query, so the grid
	 * publishes its page's brand as `data-brand` and the JS echoes it back. An explicit brand
	 * picked in a filter widget always wins: the archive context is then dropped, exactly as
	 * `pf_brands` overrides it on the initial render.
	 *
	 * @return string  Brand term slug, or '' when there is no context to apply.
	 */
	public static function get_ajax_brand_context() {
		// phpcs:disable WordPress.Security.NonceVerification.Missing -- the AJAX handlers verify
		// their own nonce before this method is reached.
		if ( empty( $_POST['brand'] ) ) {
			return '';
		}
		if ( ! empty( $_POST['trx_wcext_filters']['brands'] ) ) {
			return '';
		}
		return sanitize_text_field( wp_unslash( $_POST['brand'] ) );
		// phpcs:enable WordPress.Security.NonceVerification.Missing
	}

	/**
	 * The catalog display mode resolved for the grid rendered last.
	 *
	 * @return string  'products', 'subcategories' or 'both'.
	 */
	public static function get_display_mode() {
		return self::$display_mode;
	}

	/**
	 * The page catalog context forwarded with an AJAX request.
	 *
	 * The same round trip as the brand archive context: the grid publishes its page context as
	 * `data-catalog-context` and the JS echoes it back, because an AJAX re-render happens outside
	 * the shop / category archive query the WooCommerce display settings are read from.
	 *
	 * @return string  '', 'shop' or 'category:<term_id>'.
	 */
	public static function get_ajax_catalog_context() {
		// phpcs:disable WordPress.Security.NonceVerification.Missing -- the AJAX handlers verify
		// their own nonce before this method is reached.
		if ( empty( $_POST['catalog_context'] ) ) {
			return '';
		}
		return sanitize_text_field( wp_unslash( $_POST['catalog_context'] ) );
		// phpcs:enable WordPress.Security.NonceVerification.Missing
	}

	/**
	 * Resolve whether this render shows products, category tiles, or both.
	 *
	 * Keeps the grid in step with the WooCommerce "Shop page display" and "Category display"
	 * settings. Only the catalog-wide sources follow them: a Custom Query or a recommendation
	 * block is a hand-picked selection, not the catalog. A carousel is excluded as well — the
	 * category tiles never become Swiper slides, so they would break the slider.
	 *
	 * @param bool $ajax  Whether the grid is being re-rendered for an AJAX request.
	 */
	public function resolve_display_mode( $ajax = false ) {

		$settings = $this->get_settings_for_display();

		self::$display_mode      = 'products';
		self::$display_parent_id = 0;

		if ( ! in_array( $settings['query_type'], array( 'main', 'all' ), true )
			|| 'carousel' === $settings['layout_type']
		) {
			return;
		}

		if ( $ajax ) {
			// phpcs:ignore WordPress.Security.NonceVerification.Missing -- verified by the handler.
			$filters = ! empty( $_POST['trx_wcext_filters'] ) && is_array( $_POST['trx_wcext_filters'] )
						? $_POST['trx_wcext_filters']
						: array();
			$token   = self::get_ajax_catalog_context();
		} else {
			$filters = ProductFilterHelper::parse_url_filters();
			$token   = null;
		}

		$context = ProductFilterHelper::get_display_context( $filters, $token );

		self::$display_parent_id = $context['parent_id'];
		self::$display_mode      = ProductFilterHelper::get_loop_display_mode(
			$context['context'],
			$context['parent_id'],
			$filters,
			$this->get_paged()
		);
	}

	/**
	 * Print the category tiles of the current display context.
	 *
	 * Mirrors woocommerce_output_product_categories() with one addition: every tile carries its
	 * own slug, so a click filters the grid in place instead of leaving the page (see the
	 * handler in product-filters.js).
	 */
	protected function render_product_categories() {

		if ( 'products' === self::$display_mode ) {
			return;
		}

		$categories = ProductFilterHelper::get_subcategories( self::$display_parent_id );

		if ( empty( $categories ) ) {
			return;
		}

		echo wp_kses( apply_filters( 'woocommerce_before_output_product_categories', '' ), 'trx-wcext-kses-content' );

		foreach ( $categories as $category ) {

			ob_start();
			wc_get_template( 'content-product_cat.php', array( 'category' => $category ) );
			$tile = ob_get_clean();

			$tagged = preg_replace(
				'/<li\b/',
				'<li data-pf-category="' . esc_attr( $category->slug ) . '"',
				$tile,
				1
			);

			echo wp_kses( null === $tagged ? $tile : $tagged, 'trx-wcext-kses-content' );
		}

		echo wp_kses( apply_filters( 'woocommerce_after_output_product_categories', '' ), 'trx-wcext-kses-content' );
	}

	/**
	 * Get product blocks list (used by the product structure repeater).
	 */
	/**
	 * Return a list of attribute taxonomies suitable for an Elementor SELECT2 control.
	 *
	 * Format: array( 'pa_color' => 'Color', 'pa_size' => 'Size', ... ).
	 * The leading "All" pseudo-option is added by the caller.
	 *
	 * @return array
	 */
	protected function get_woo_attribute_taxonomies() {

		$attributes = array();

		if ( ! function_exists( 'wc_get_attribute_taxonomies' ) ) {
			return $attributes;
		}

		$taxonomies = wc_get_attribute_taxonomies();
		if ( empty( $taxonomies ) ) {
			return $attributes;
		}

		foreach ( $taxonomies as $tax ) {
			$slug                = wc_attribute_taxonomy_name( $tax->attribute_name );
			$attributes[ $slug ] = ! empty( $tax->attribute_label ) ? $tax->attribute_label : $tax->attribute_name;
		}

		return $attributes;
	}

	public function get_product_blocks( $list = array() ) {

		if ( empty( $list ) ) {
			$list = array( 'title', 'category', 'ratings', 'swatches', 'price', 'desc', 'cta' );
			if ( $this->is_woo_brand_supported() ) {
				array_unshift( $list, 'brand' );
			}
		}
		$titles = array(
			'title'    => __( 'Title', 'trx-wcext' ),
			'category' => __( 'Category', 'trx-wcext' ),
			'ratings'  => __( 'Rating', 'trx-wcext' ),
			'swatches' => __( 'Swatches', 'trx-wcext' ),
			'price'    => __( 'Price', 'trx-wcext' ),
			'desc'     => __( 'Excerpt', 'trx-wcext' ),
			'cta'      => __( 'Add To Cart', 'trx-wcext' ),
		);
		if ( $this->is_woo_brand_supported() ) {
			$titles = array_merge( array( 'brand' => self::get_brand_label() ), $titles );
		}

		$blocks = array();
		foreach ( $list as $item ) {
			if ( ! isset( $titles[ $item ] ) ) {
				continue;
			}
			$blocks[ $item ] = $titles[ $item ];
		}

		return $blocks;
	}

	/**
	 * Return the preview product set in the widget settings if Elementor is in edit/preview mode.
	 * On the frontend this always returns false, so the preview ID has no effect on real visitors.
	 *
	 * @param  array $settings  Widget settings.
	 * @return \WC_Product|false
	 */
	protected function get_preview_product_in_editor( $settings ) {
		if ( ! $this->is_edit_mode() && ! $this->is_preview_mode() ) {
			return false;
		}
		if ( empty( $settings['preview_product_id'] ) ) {
			return false;
		}
		$preview_product = wc_get_product( intval( $settings['preview_product_id'] ) );
		return $preview_product instanceof \WC_Product ? $preview_product : false;
	}

	/**
	 * Get IDs of cross-sells based on current cart contents.
	 *
	 * @return array
	 */
	protected function get_cross_sells_ids() {
		if ( function_exists( 'WC' ) && WC()->cart ) {
			$ids = WC()->cart->get_cross_sells();
			return is_array( $ids ) ? $ids : array();
		}
		return array();
	}

	public function get_product_wc_classes( $class = array(), $classes = array() ) {
		global $product;

		$product_id = $product->get_id();
		$classes[]  = 'post-' . $product_id;

		// In carousel mode each product item is also a Swiper slide. Swiper targets
		// the `.swiper-slide` class (not the tag), so the native `li.product` keeps
		// its place as a direct child of `ul.products` while acting as the slide.
		$settings = $this->get_settings_for_display();
		if ( 'carousel' === $settings['layout_type'] ) {
			$classes[] = 'swiper-slide';
		}

		return implode( ' ', wc_product_post_class( $classes, $class, $product_id ) );
	}

	/*-----------------------------------------------------------------------------------*/
	/*	RENDERING METHODS
	/*-----------------------------------------------------------------------------------*/

	/**
	 * Build the WP_Query used to fetch the products.
	 *
	 * @param bool $ajax  Whether the call originates from an AJAX request.
	 * @return void
	 */
	public function render_query( $ajax = false ) {

		$settings = $this->get_settings_for_display();

		if ( 'main' === $settings['query_type'] && ! $this->is_preview_mode() ) {

			if ( $ajax ) {

				$query_args = array(
					'post_type'      => 'product',
					'post_status'    => 'publish',
					'posts_per_page' => -1,
					'paged'          => 1,
				);

				if ( $settings['products_numbers'] > 0 ) {
					$query_args['posts_per_page'] = $settings['products_numbers'];
				}

				if ( ! empty( $_POST['trx_wcext_per_page'] ) ) {
					$filter_per_page = intval( $_POST['trx_wcext_per_page'] );
					if ( $filter_per_page > 0 ) {
						$query_args['posts_per_page'] = $filter_per_page;
					}
				}

				$paged = $this->get_paged();
				$nonce = isset( $_POST['nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : false;

				$orderby = 'menu_order title';

				if ( $nonce && wp_verify_nonce( $nonce, 'trx-wcext-product-grid-widget-nonce' ) ) {
					if ( isset( $_POST['orderBy'] ) && '' !== $_POST['orderBy'] ) {
						$orderby = sanitize_text_field( wp_unslash( $_POST['orderBy'] ) );
					}
				}

				$query_args['paged']   = $paged;
				$query_args['orderby'] = $orderby;

				if ( isset( $_POST['category'] ) && '' !== $_POST['category'] ) {
					$query_args['product_cat'] = sanitize_text_field( wp_unslash( $_POST['category'] ) );
				}

				// Brand archive ("author page") context, echoed back by the grid — see
				// {@see self::get_ajax_brand_context()}.
				$ajax_brand = self::get_ajax_brand_context();
				if ( '' !== $ajax_brand ) {
					$query_args['product_brand'] = $ajax_brand;
				}

				$query_args['order'] = 'ASC';

				$product_visibility_term_ids = wc_get_product_visibility_term_ids();
				if ( ! empty( $product_visibility_term_ids['exclude-from-catalog'] ) ) {
					$query_args['tax_query'][] = array(
						'taxonomy' => 'product_visibility',
						'field'    => 'term_taxonomy_id',
						'terms'    => $product_visibility_term_ids['exclude-from-catalog'],
						'operator' => 'NOT IN',
					);
				}
				if ( 'yes' === get_option( 'woocommerce_hide_out_of_stock_items' ) && ! empty( $product_visibility_term_ids['outofstock'] ) ) {
					$query_args['tax_query'][] = array(
						'taxonomy' => 'product_visibility',
						'field'    => 'term_taxonomy_id',
						'terms'    => $product_visibility_term_ids['outofstock'],
						'operator' => 'NOT IN',
					);
				}

				if ( ! empty( $_POST['trx_wcext_filters'] ) && is_array( $_POST['trx_wcext_filters'] ) ) {
					$query_args = ProductFilterHelper::apply_filters_to_query( $_POST['trx_wcext_filters'], $query_args );
				}

				$query_args       = apply_filters( 'trx_wcext_filter/product_grid_query_args', $query_args, $settings );
				self::$query_args = $query_args;
				self::$query      = new \WP_Query( $query_args );

			} else {

				$stored_query = \TrxWcext\Core\Api\Woocommerce\Modules\ArchiveProductTemplate\ArchiveProductTemplate::get_original_query();

				if ( $stored_query ) {
					$main_query = clone $stored_query;
				} else {
					global $wp_query;
					$main_query = clone $wp_query;
				}

				$query_args = apply_filters( 'trx_wcext_filter/product_grid_query_args', array_merge( $main_query->query_vars, array(
					'post_type'   => 'product',
					'post_status' => 'publish',
				) ), $settings );

				if ( ! empty( $settings['products_numbers'] ) && $settings['products_numbers'] > 0 ) {
					$query_args['posts_per_page'] = $settings['products_numbers'];
				} elseif ( empty( $query_args['posts_per_page'] ) || $query_args['posts_per_page'] < 1 ) {
					$query_args['posts_per_page'] = absint( get_option( 'posts_per_page', 12 ) );
				}

				$url_filters = ProductFilterHelper::parse_url_filters();
				if ( ! empty( $url_filters ) ) {
					$query_args = ProductFilterHelper::apply_filters_to_query( $url_filters, $query_args );
				}

				if ( ! empty( $_GET['pf_per_page'] ) ) {
					$filter_per_page = intval( $_GET['pf_per_page'] );
					if ( $filter_per_page > 0 ) {
						$query_args['posts_per_page'] = $filter_per_page;
					}
				}

				if ( ! empty( $_GET['pf_page'] ) ) {
					$query_args['paged'] = max( 1, intval( $_GET['pf_page'] ) );
				}

				self::$query_args = $query_args;
				self::$query      = new \WP_Query( $query_args );

			}
		} elseif ( 'related' === $settings['query_type'] ) {

			$preview_product = $this->get_preview_product_in_editor( $settings );

			if ( $preview_product || is_product() ) {

				if ( $preview_product ) {
					$product_id = $preview_product->get_id();
				} else {
					global $product;
					$product_id = $product->get_id();
				}

				$product_visibility_term_ids = wc_get_product_visibility_term_ids();

				$query_args = array(
					'post_type'      => 'product',
					'post_status'    => 'publish',
					'posts_per_page' => -1,
					'paged'          => 1,
					'post__not_in'   => array(),
				);

				if ( 'grid' === $settings['layout_type'] ) {

					if ( $settings['products_numbers'] > 0 ) {
						$query_args['posts_per_page'] = $settings['products_numbers'];
					}

					if ( 'yes' === $settings['pagination'] ) {
						$paged = $this->get_paged();
						$query_args['paged'] = $paged;
					}
				} elseif ( $settings['total_carousel_products'] > 0 ) {
					$query_args['posts_per_page'] = $settings['total_carousel_products'];
				}

				$product_cat        = array();
				$product_categories = wp_get_post_terms( $product_id, 'product_cat' );

				if ( ! empty( $product_categories ) ) {
					foreach ( $product_categories as $category ) {
						$product_cat[] = $category->slug;
					}
				}

				if ( ! empty( $product_cat ) ) {
					$query_args['tax_query'][] = array(
						'taxonomy' => 'product_cat',
						'field'    => 'slug',
						'terms'    => $product_cat,
						'operator' => 'IN',
					);
				}

				$query_args['post__not_in'][] = $product_id;

				if ( 'yes' === get_option( 'woocommerce_hide_out_of_stock_items' ) ) {
					$query_args['tax_query'][] = array(
						'taxonomy' => 'product_visibility',
						'field'    => 'term_taxonomy_id',
						'terms'    => $product_visibility_term_ids['outofstock'],
						'operator' => 'NOT IN',
					);
				}

				if ( ! empty( $product_visibility_term_ids['exclude-from-catalog'] ) ) {
					$query_args['tax_query'][] = array(
						'taxonomy' => 'product_visibility',
						'field'    => 'term_taxonomy_id',
						'terms'    => $product_visibility_term_ids['exclude-from-catalog'],
						'operator' => 'NOT IN',
					);
				}

				$query_args  = apply_filters( 'trx_wcext_filter/product_grid_query_args', $query_args, $settings );
				self::$query = new \WP_Query( $query_args );

			} else {

				$query_args = array(
					'post_type'      => 'product',
					'post_status'    => 'publish',
					'posts_per_page' => -1,
					'paged'          => 1,
					'post__in'       => array( 0 ),
				);

				$query_args  = apply_filters( 'trx_wcext_filter/product_grid_query_args', $query_args, $settings );
				self::$query = new \WP_Query( $query_args );
			}
		} elseif ( 'cross-sells' === $settings['query_type'] ) {

			$preview_product = $this->get_preview_product_in_editor( $settings );

			if ( $preview_product ) {
				$cross_sells_ids = $preview_product->get_cross_sell_ids();
			} else {
				$cross_sells_ids = $this->get_cross_sells_ids();
			}

			$product_visibility_term_ids = wc_get_product_visibility_term_ids();

			if ( ! $cross_sells_ids ) {
				$cross_sells_ids = array( 0 );
			}

			$query_args = array(
				'post_type'      => 'product',
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'paged'          => 1,
				'post__in'       => $cross_sells_ids,
			);

			if ( 'grid' === $settings['layout_type'] ) {
				if ( $settings['products_numbers'] > 0 ) {
					$query_args['posts_per_page'] = $settings['products_numbers'];
				}
			} elseif ( $settings['total_carousel_products'] > 0 ) {
				$query_args['posts_per_page'] = $settings['total_carousel_products'];
			}

			$ordering_args         = WC()->query->get_catalog_ordering_args( $settings['orderby'], $settings['order'] );
			$query_args['orderby'] = $ordering_args['orderby'];
			$query_args['order']   = $ordering_args['order'];

			if ( 'yes' === get_option( 'woocommerce_hide_out_of_stock_items' ) ) {
				$query_args['tax_query'][] = array(
					'taxonomy' => 'product_visibility',
					'field'    => 'term_taxonomy_id',
					'terms'    => $product_visibility_term_ids['outofstock'],
					'operator' => 'NOT IN',
				);
			}

			if ( ! empty( $product_visibility_term_ids['exclude-from-catalog'] ) ) {
				$query_args['tax_query'][] = array(
					'taxonomy' => 'product_visibility',
					'field'    => 'term_taxonomy_id',
					'terms'    => $product_visibility_term_ids['exclude-from-catalog'],
					'operator' => 'NOT IN',
				);
			}

			$query_args  = apply_filters( 'trx_wcext_filter/product_grid_query_args', $query_args, $settings );
			self::$query = new \WP_Query( $query_args );

		} elseif ( 'up-sells' === $settings['query_type'] ) {

			$preview_product = $this->get_preview_product_in_editor( $settings );

			if ( $preview_product || is_product() ) {

				if ( $preview_product ) {
					$upsell_ids = $preview_product->get_upsell_ids();
				} else {
					global $product;
					$upsell_ids = $product->get_upsell_ids();
				}

				$product_upsell              = 0 === count( $upsell_ids ) ? array( 0 ) : $upsell_ids;
				$product_visibility_term_ids = wc_get_product_visibility_term_ids();

				$query_args = array(
					'post_type'      => 'product',
					'post_status'    => 'publish',
					'posts_per_page' => -1,
					'paged'          => 1,
					'post__in'       => $product_upsell,
				);

				if ( 'grid' === $settings['layout_type'] ) {
					if ( $settings['products_numbers'] > 0 ) {
						$query_args['posts_per_page'] = $settings['products_numbers'];
					}
				} elseif ( $settings['total_carousel_products'] > 0 ) {
					$query_args['posts_per_page'] = $settings['total_carousel_products'];
				}

				$ordering_args         = WC()->query->get_catalog_ordering_args( $settings['orderby'], $settings['order'] );
				$query_args['orderby'] = $ordering_args['orderby'];
				$query_args['order']   = $ordering_args['order'];

				if ( 'yes' === get_option( 'woocommerce_hide_out_of_stock_items' ) ) {
					$query_args['tax_query'][] = array(
						'taxonomy' => 'product_visibility',
						'field'    => 'term_taxonomy_id',
						'terms'    => $product_visibility_term_ids['outofstock'],
						'operator' => 'NOT IN',
					);
				}

				if ( ! empty( $product_visibility_term_ids['exclude-from-catalog'] ) ) {
					$query_args['tax_query'][] = array(
						'taxonomy' => 'product_visibility',
						'field'    => 'term_taxonomy_id',
						'terms'    => $product_visibility_term_ids['exclude-from-catalog'],
						'operator' => 'NOT IN',
					);
				}

				$query_args  = apply_filters( 'trx_wcext_filter/product_grid_query_args', $query_args, $settings );
				self::$query = new \WP_Query( $query_args );

			} else {

				$query_args = array(
					'post_type'      => 'product',
					'post_status'    => 'publish',
					'posts_per_page' => -1,
					'paged'          => 1,
					'post__in'       => array( 0 ),
				);

				$query_args  = apply_filters( 'trx_wcext_filter/product_grid_query_args', $query_args, $settings );
				self::$query = new \WP_Query( $query_args );
			}
		} else {

			global $post;

			$product_visibility_term_ids = wc_get_product_visibility_term_ids();

			$query_args = array(
				'post_type'      => 'product',
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'paged'          => 1,
				'post__not_in'   => array(),
			);

			if ( 'grid' === $settings['layout_type'] ) {

				if ( $settings['products_numbers'] > 0 ) {
					$query_args['posts_per_page'] = $settings['products_numbers'];
				}

				if ( $ajax && ! empty( $_POST['trx_wcext_per_page'] ) ) {
					$filter_per_page = intval( $_POST['trx_wcext_per_page'] );
					if ( $filter_per_page > 0 ) {
						$query_args['posts_per_page'] = $filter_per_page;
					}
				}

				if ( 'yes' === $settings['pagination'] || $ajax ) {
					$paged               = $this->get_paged();
					$query_args['paged'] = $paged;
				}
			} elseif ( $settings['total_carousel_products'] > 0 ) {
				$query_args['posts_per_page'] = $settings['total_carousel_products'];
			}

			$ordering_args         = WC()->query->get_catalog_ordering_args( $settings['orderby'], $settings['order'] );
			$query_args['orderby'] = $ordering_args['orderby'];
			$query_args['order']   = $ordering_args['order'];

			if ( $ordering_args['meta_key'] ) {
				$query_args['meta_key'] = $ordering_args['meta_key'];
			}

			$nonce = $ajax && isset( $_POST['nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : false;
			if ( $nonce && wp_verify_nonce( $nonce, 'trx-wcext-product-grid-widget-nonce' ) ) {
				if ( isset( $_POST['orderBy'] ) && '' !== $_POST['orderBy'] ) {
					$query_args['orderby'] = sanitize_text_field( wp_unslash( $_POST['orderBy'] ) );
				}
			}

			if ( 'sale' === $settings['filter_by'] ) {
				$query_args['post__in'] = array_merge( array( 0 ), wc_get_product_ids_on_sale() );
			} elseif ( 'featured' === $settings['filter_by'] ) {
				$query_args['tax_query'][] = array(
					'taxonomy' => 'product_visibility',
					'field'    => 'term_taxonomy_id',
					'terms'    => $product_visibility_term_ids['featured'],
				);
			}

			if ( 'custom' === $settings['query_type'] ) {

				if ( ! empty( $settings['categories'] ) ) {
					$cat_rule = $settings['categories_filter_rule'];
					$query_args['tax_query'][] = array(
						'taxonomy' => 'product_cat',
						'field'    => 'slug',
						'terms'    => $settings['categories'],
						'operator' => $cat_rule,
					);
				}

				if ( ! empty( $settings['tags'] ) ) {
					$tag_rule = $settings['tags_filter_rule'];
					$query_args['tax_query'][] = array(
						'taxonomy' => 'product_tag',
						'field'    => 'slug',
						'terms'    => $settings['tags'],
						'operator' => $tag_rule,
					);
				}

				if ( ! empty( $settings['ids'] ) ) {
					$query_args[ $settings['product_filter_rule'] ] = array_map( 'trim', explode( ',', $settings['ids'] ) );
					if ( $settings['product_filter_rule'] == 'post__in' && $settings['order'] == 'desc' ) {
						$query_args[ $settings['product_filter_rule'] ] = array_reverse( $query_args[ $settings['product_filter_rule'] ] );
						unset( $query_args['order'] );
					}
				} elseif ( ! empty( $settings['products'] ) ) {
					$query_args[ $settings['product_filter_rule'] ] = $settings['products'];
				}

				if ( 0 < $settings['offset'] ) {
					$query_args['offset_to_fix'] = $settings['offset'];
				}
			}

			if ( 'main' !== $settings['query_type'] ) {
				if ( 'yes' === $settings['exclude_current_product'] ) {
					$query_args['post__not_in'][] = $post->ID;
				}
			}

			if ( 'yes' === get_option( 'woocommerce_hide_out_of_stock_items' ) ) {
				$query_args['tax_query'][] = array(
					'taxonomy' => 'product_visibility',
					'field'    => 'term_taxonomy_id',
					'terms'    => $product_visibility_term_ids['outofstock'],
					'operator' => 'NOT IN',
				);
			}

			if ( ! empty( $product_visibility_term_ids['exclude-from-catalog'] ) ) {
				$query_args['tax_query'][] = array(
					'taxonomy' => 'product_visibility',
					'field'    => 'term_taxonomy_id',
					'terms'    => $product_visibility_term_ids['exclude-from-catalog'],
					'operator' => 'NOT IN',
				);
			}

			if ( ! empty( $_POST['trx_wcext_filters'] ) && is_array( $_POST['trx_wcext_filters'] ) ) {
				$query_args = ProductFilterHelper::apply_filters_to_query( $_POST['trx_wcext_filters'], $query_args );
			}

			// AJAX: the archive context is not part of the request query, so the grid echoes the
			// brand of the page it lives on back to the server (see the wrapper's data-brand).
			if ( $ajax ) {
				$ajax_brand = self::get_ajax_brand_context();
				if ( '' !== $ajax_brand ) {
					if ( ! isset( $query_args['tax_query'] ) ) {
						$query_args['tax_query'] = array();
					}
					$query_args['tax_query'][] = array(
						'taxonomy' => 'product_brand',
						'field'    => 'slug',
						'terms'    => $ajax_brand,
						'operator' => 'IN',
					);
				}
			}

			if ( ! $ajax ) {
				$url_filters = ProductFilterHelper::parse_url_filters();
				if ( ! empty( $url_filters ) ) {
					$query_args = ProductFilterHelper::apply_filters_to_query( $url_filters, $query_args );
				}

				$archive_query = \TrxWcext\Core\Api\Woocommerce\Modules\ArchiveProductTemplate\ArchiveProductTemplate::get_original_query();
				if ( $archive_query ) {
					if ( ! empty( $archive_query->query_vars['product_cat'] ) && empty( $url_filters['category'] ) ) {
						if ( ! isset( $query_args['tax_query'] ) ) {
							$query_args['tax_query'] = array();
						}
						$query_args['tax_query'][] = array(
							'taxonomy' => 'product_cat',
							'field'    => 'slug',
							'terms'    => sanitize_text_field( $archive_query->query_vars['product_cat'] ),
							'operator' => 'IN',
						);
					}
					if ( ! empty( $archive_query->query_vars['product_tag'] ) && empty( $url_filters['tags'] ) ) {
						if ( ! isset( $query_args['tax_query'] ) ) {
							$query_args['tax_query'] = array();
						}
						$query_args['tax_query'][] = array(
							'taxonomy' => 'product_tag',
							'field'    => 'slug',
							'terms'    => sanitize_text_field( $archive_query->query_vars['product_tag'] ),
							'operator' => 'IN',
						);
					}
					// Brand archive ("author page"): narrow the grid to the queried brand,
					// unless the URL already carries an explicit brand choice, which wins.
					$archive_brand = self::get_archive_brand_slug();
					if ( '' !== $archive_brand && empty( $url_filters['brands'] ) ) {
						if ( ! isset( $query_args['tax_query'] ) ) {
							$query_args['tax_query'] = array();
						}
						$query_args['tax_query'][] = array(
							'taxonomy' => 'product_brand',
							'field'    => 'slug',
							'terms'    => $archive_brand,
							'operator' => 'IN',
						);
					}
				}

				if ( ! empty( $_GET['pf_per_page'] ) ) {
					$filter_per_page = intval( $_GET['pf_per_page'] );
					if ( $filter_per_page > 0 ) {
						$query_args['posts_per_page'] = $filter_per_page;
					}
				}

				if ( ! empty( $_GET['pf_page'] ) ) {
					$query_args['paged'] = max( 1, intval( $_GET['pf_page'] ) );
				}
			}

			$query_args       = apply_filters( 'trx_wcext_filter/product_grid_query_args', $query_args, $settings );
			self::$query_args = $query_args;
			self::$query      = new \WP_Query( $query_args );
		}
	}

	/**
	 * Get the current query.
	 *
	 * @return \WP_Query|null
	 */
	public function get_query() {
		return self::$query;
	}

	/**
	 * Get current page number for pagination.
	 *
	 * @return int
	 */
	public function get_paged() {
		$settings = $this->get_settings_for_display();

		global $wp_the_query, $paged;

		if ( isset( $_POST['page_number'] ) && '' !== $_POST['page_number'] && isset( $_POST['nonce'] ) ) {
			$paged_nonce = sanitize_text_field( wp_unslash( $_POST['nonce'] ) );
			if ( wp_verify_nonce( $paged_nonce, 'trx-wcext-product-grid-pagination-nonce' )
				|| wp_verify_nonce( $paged_nonce, 'trx-wcext-product-grid-widget-nonce' )
			) {
				return intval( $_POST['page_number'] );
			}
		}

		if ( ! empty( $_GET['pf_page'] ) ) {
			return max( 1, intval( $_GET['pf_page'] ) );
		}

		if ( 'yes' === $settings['pagination'] ) {
			$paged_qv = $wp_the_query->get( 'paged' );

			if ( is_numeric( $paged_qv ) ) {
				return $paged_qv;
			}

			$page_qv = $wp_the_query->get( 'page' );

			if ( is_numeric( $page_qv ) ) {
				return $page_qv;
			}

			if ( is_numeric( $paged ) ) {
				return $paged;
			}

			return 0;
		}

		return max( 1, get_query_var( 'paged' ), get_query_var( 'page' ) );
	}

	/**
	 * Render the empty products message.
	 */
	public function render_empty( $hidden = false ) {
		$settings = $this->get_settings_for_display();
		?>
		<div class="trx-wcext-product-grid-empty<?php echo $hidden ? ' trx-wcext-hidden' : ''; ?>">
			<p><?php echo esc_html( $settings['empty_products_msg'] ); ?></p>
		</div>
		<?php
	}

	/**
	 * Set up woocommerce_loop globals based on the widget settings.
	 */
	public function set_query_args() {
		$query = $this->get_query();

		global $woocommerce_loop;

		$settings = $this->get_settings_for_display();

		if ( 'grid' === $settings['layout_type'] ) {

			$woocommerce_loop['columns'] = $settings['columns'];

			if ( ! empty( $_POST['columns'] ) && (int) $_POST['columns'] > 0 ) {
				$woocommerce_loop['columns'] = max( 1, min( 6, (int) $_POST['columns'] ) );
			}

			if ( ! empty( $_POST['trx_wcext_per_page'] ) ) {
				$filter_per_page = intval( $_POST['trx_wcext_per_page'] );
				if ( $filter_per_page > 0 ) {
					$settings['products_numbers'] = $filter_per_page;
				}
			} elseif ( ! empty( $_GET['pf_per_page'] ) ) {
				$filter_per_page = intval( $_GET['pf_per_page'] );
				if ( $filter_per_page > 0 ) {
					$settings['products_numbers'] = $filter_per_page;
				}
			}

			$has_ajax_pagination = ! empty( $_POST['page_number'] ) && (int) $_POST['page_number'] > 0;
			if ( 0 < $settings['products_numbers'] && ( '' !== $settings['pagination'] || $has_ajax_pagination ) ) {
				$paged = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;
				if ( $has_ajax_pagination ) {
					$paged = (int) $_POST['page_number'];
				} elseif ( ! empty( $_GET['pf_page'] ) ) {
					$paged = max( 1, intval( $_GET['pf_page'] ) );
				}
				$woocommerce_loop['paged']        = $paged;
				$woocommerce_loop['total']        = $query->found_posts;
				$woocommerce_loop['post_count']   = $query->post_count;
				$woocommerce_loop['per_page']     = $settings['products_numbers'];
				$woocommerce_loop['total_pages']  = ceil( $query->found_posts / $settings['products_numbers'] );
				$woocommerce_loop['current_page'] = $paged;
			}

			// "Show categories" hides the products, so the WooCommerce loop props the pagination
			// and result counters are built from must report an empty listing.
			if ( 'subcategories' === self::$display_mode ) {
				$woocommerce_loop['total']       = 0;
				$woocommerce_loop['post_count']  = 0;
				$woocommerce_loop['total_pages'] = 0;
			}

			$divider = ! empty( $settings['divider'] ) ? $settings['divider'] : '';

			if ( 'yes' === $divider && 'grid' === $settings['layout_type'] ) {
				$this->add_render_attribute( 'wrapper', 'class', 'trx-wcext-product-grid-grid-' . $woocommerce_loop['columns'] );
			}
		}
	}

	/**
	 * Attach swiper settings to the wrapper render attributes.
	 */
	public function set_slider_attr() {
		$settings = $this->get_settings_for_display();

		if ( 'carousel' !== $settings['layout_type'] ) {
			return;
		}

		$slider_options = [
			'direction'             => 'horizontal',
			'speed'                 => ( $settings['speed'] ) ? absint( $settings['speed'] ) : 500,
			'slidesPerView'         => ( $settings['products_show'] ) ? absint( $settings['products_show'] ) : 4,
			'slidesPerGroup'        => ( $settings['products_on_scroll'] ) ? absint( $settings['products_on_scroll'] ) : 1,
			'spaceBetween'          => isset( $settings['slides_space'] ) && '' !== $settings['slides_space'] ? absint( $settings['slides_space'] ) : 10,
			// 'watchSlidesVisibility' => true,	// Deprecated
			'watchSlidesProgress'   => true,
			'loop'                  => ( 'yes' === $settings['infinite_loop'] ),
			'centeredSlides'        => ( 'yes' === $settings['slides_centered'] ),
		];

		if ( 'yes' === $settings['autoplay_slides'] ) {
			$autoplay_speed = ( $settings['autoplay_speed'] ) ? absint( $settings['autoplay_speed'] ) : 999999;
		} else {
			$autoplay_speed = 999999;
		}

		$slider_options['autoplay'] = [
			'delay'                => $autoplay_speed,
			'pauseOnHover'         => ( 'yes' === $settings['hover_pause'] ),
			'disableOnInteraction' => ( 'yes' === $settings['hover_pause'] ),
		];

		if ( 'yes' === $settings['dots'] ) {
			$slider_options['pagination'] = [
				'el'        => '.swiper-pagination-' . esc_attr( $this->get_id() ),
				'clickable' => true,
			];
		}

		if ( 'yes' === $settings['arrows'] ) {
			$slider_options['navigation'] = [
				'nextEl' => '.swiper-button-next-' . esc_attr( $this->get_id() ),
				'prevEl' => '.swiper-button-prev-' . esc_attr( $this->get_id() ),
			];
		}

		$slider_options['breakpoints'] = Plugin::instance()->elementor->get_slider_breakpoints( $settings, 'products_show', 'products_on_scroll', 'slides_space' );

		$this->add_render_attribute(
			'wrapper',
			array(
				'data-slider-settings' => wp_json_encode( $slider_options ),
			)
		);
	}

	/**
	 * Render carousel dots pagination container.
	 */
	protected function render_carousel_dots() {
		$settings = $this->get_settings_for_display();

		if ( 'carousel' !== $settings['layout_type'] ) {
			return;
		}

		if ( 'yes' === $settings['dots'] ) {
			?>
			<div class="swiper-pagination swiper-pagination-<?php echo esc_attr( $this->get_id() ); ?>"></div>
			<?php
		}
	}

	/**
	 * Render carousel arrows.
	 */
	protected function render_carousel_arrows() {
		$settings = $this->get_settings_for_display();

		if ( 'carousel' !== $settings['layout_type'] ) {
			return;
		}

		if ( 'yes' === $settings['arrows'] ) {
			$next_arrow_icon = ! empty( $settings['arrow_icon']['value'] )
				? $settings['arrow_icon']
				: array( 'value' => 'fas fa-angle-right', 'library' => 'fa-solid' );

			if ( ! empty( $settings['arrow_icon_prev']['value'] ) ) {
				// An explicit "Prev" icon was chosen (font or SVG) — use it as is.
				$prev_arrow_icon = $settings['arrow_icon_prev'];
			} elseif ( ! empty( $settings['arrow_icon']['value'] ) ) {
				// Only the "Next" icon is set: derive "Prev" from it.
				$prev_arrow_icon = $settings['arrow_icon'];
				// Suffix substitution works for font icons only; SVG values are arrays.
				if ( is_string( $prev_arrow_icon['value'] ) ) {
					$prev_arrow_icon['value'] = str_replace( 'right', 'left', $prev_arrow_icon['value'] );
				}
			} else {
				$prev_arrow_icon = array( 'value' => 'fas fa-angle-left', 'library' => 'fa-solid' );
			}
			?>
			<div class="trx-wcext-slider-arrow trx-wcext-arrow-prev trx-wcext-product-grid-prime-arrow-prev elementor-swiper-button-prev swiper-button-prev-<?php echo esc_attr( $this->get_id() ); ?>">
				<?php Icons_Manager::render_icon( $prev_arrow_icon, [ 'aria-hidden' => 'true' ] ); ?>
			</div>
			<div class="trx-wcext-slider-arrow trx-wcext-arrow-next trx-wcext-product-grid-prime-arrow-next elementor-swiper-button-next swiper-button-next-<?php echo esc_attr( $this->get_id() ); ?>">
				<?php Icons_Manager::render_icon( $next_arrow_icon, [ 'aria-hidden' => 'true' ] ); ?>
			</div>
			<?php
		}
	}

	/**
	 * Render the carousel navigation controls (dots + arrows).
	 *
	 * In the "Around Dots" placement the arrows and the bullets share a single flex
	 * row. Rendering them as siblings inside a dedicated .trx-wcext-swiper-controls-wrap
	 * (instead of moving the arrows into the Swiper-managed .swiper-pagination via JS)
	 * keeps the arrows in place across Swiper re-inits/resizes, which wipe the
	 * pagination's innerHTML.
	 */
	protected function render_carousel_controls( $settings ) {
		if ( 'carousel' !== $settings['layout_type'] ) {
			return;
		}

		$around_dots = 'yes' === $settings['arrows']
			&& 'yes' === $settings['dots']
			&& 'around_dots' === ( $settings['arrows_placement'] ?? '' );

		if ( $around_dots ) {
			echo '<div class="trx-wcext-swiper-controls-wrap">';
		}

		$this->render_carousel_dots();
		$this->render_carousel_arrows();

		if ( $around_dots ) {
			echo '</div>';
		}
	}

	/**
	 * Current ordering of this grid, expressed with the keys used by the Product Sorting widget.
	 *
	 * Lets a filter widget bound to this grid ("Product Grid ID") show the grid's own
	 * ordering on page load instead of its widget default. Returns an empty string when
	 * the ordering has no equivalent among those keys (e.g. Title, Random or List Order).
	 *
	 * @param array $settings  Widget settings.
	 * @return string  'menu_order' | 'popularity' | 'rating' | 'date' | 'price' | 'price-desc' | ''
	 */
	protected function get_sorting_key( $settings ) {
		$known = array( 'menu_order', 'popularity', 'rating', 'date', 'price', 'price-desc' );

		// pf_* params in the URL are applied to every grid on the page, so they win
		$url_filters = ProductFilterHelper::parse_url_filters();

		if ( ! empty( $url_filters['orderby'] ) ) {
			$orderby = $url_filters['orderby'];
			$order   = ! empty( $url_filters['order'] ) ? strtolower( $url_filters['order'] ) : '';
		} elseif ( in_array( $settings['query_type'], array( 'main', 'related' ), true ) ) {
			// These queries are ordered by WooCommerce: the catalog ordering from the
			// request, falling back to the store default. Both use the keys above.
			$orderby = isset( $_GET['orderby'] )
						? sanitize_text_field( wp_unslash( $_GET['orderby'] ) )
						: (string) get_option( 'woocommerce_default_catalog_orderby', 'menu_order' );
			$order   = '';
		} else {
			$orderby = ! empty( $settings['orderby'] ) ? $settings['orderby'] : '';
			$order   = ! empty( $settings['order'] ) ? strtolower( $settings['order'] ) : '';
		}

		if ( 'price' === $orderby ) {
			return 'desc' === $order ? 'price-desc' : 'price';
		}

		return in_array( $orderby, $known, true ) ? $orderby : '';
	}


	/**
	 * Responsive columns map of this grid: breakpoint name => column count.
	 *
	 * Mirrors the map the Product Columns widget builds for its presets, so a widget
	 * bound to this grid can tell which preset matches the grid's current layout.
	 * Smaller breakpoints inherit from the larger ones, as Elementor does.
	 *
	 * @param array $settings  Widget settings.
	 * @return array
	 */
	protected function get_responsive_columns( $settings ) {
		if ( ! in_array( $settings['layout_type'], array( 'grid' ), true ) ) {
			return array();
		}

		$result  = array();
		$inherit = 0;

		// get_breakpoints() returns an assoc array sorted descending (widescreen → mobile)
		foreach ( array_keys( Plugin::instance()->elementor->get_breakpoints() ) as $bp_name ) {
			$key = ( 'desktop' === $bp_name ) ? 'columns' : 'columns_' . $bp_name;
			$val = isset( $settings[ $key ] ) && '' !== $settings[ $key ] ? intval( $settings[ $key ] ) : 0;

			if ( $val > 0 ) {
				$val     = max( 1, min( 6, $val ) );
				$inherit = $val;
			} else {
				$val = $inherit;
			}

			if ( $val > 0 ) {
				$result[ $bp_name ] = $val;
			}
		}

		return $result;
	}


	/**
	 * Output the opening tag for the widget wrapper.
	 */
	public function start_loop_wrapper() {

		$settings   = $this->get_settings_for_display();
		$quick_view = $settings['quick_view'];

		$page_id = 0;
		if ( null !== \Elementor\Plugin::$instance->documents->get_current() ) {
			$page_id = \Elementor\Plugin::$instance->documents->get_current()->get_main_id();
		}

		$this->set_slider_attr();

		$classes = array(
			'trx-wcext-product-grid',
			'trx-wcext-product-grid-' . $settings['layout_type'],
			'trx-wcext-product-grid-query-' . $settings['query_type'],
			'trx-wcext-product-grid-display-' . self::$display_mode,
		);

		if ( 'carousel' === $settings['layout_type'] ) {
			$classes[] = 'swiper';
			$classes[] = 'trx-wcext-swiper-container-wrap';

			if ( ! empty( $settings['dots_position'] ) ) {
				$classes[] = 'trx-wcext-swiper-container-wrap-dots-' . $settings['dots_position'];
			}
		}

		$query          = self::$query;
		$total_products = $query ? $query->found_posts : 0;
		$per_page       = $query ? $query->query_vars['posts_per_page'] : 0;
		$paged          = $query ? max( 1, $query->get( 'paged', 1 ) ) : 1;

		// "Show categories" replaces the product listing entirely, so the counters the filter
		// widgets read (Showing, Count, pagination) have to see an empty product set.
		if ( 'subcategories' === self::$display_mode ) {
			$total_products = 0;
		}

		$first_product = $total_products > 0 ? ( $paged - 1 ) * $per_page + 1 : 0;

		// Ordering and columns of this grid, for the filter widgets bound to it —
		// they show the grid's own state instead of their widget defaults on page load
		$sorting_key        = $this->get_sorting_key( $settings );
		$responsive_columns = $this->get_responsive_columns( $settings );

		$this->add_render_attribute(
			'wrapper',
			array(
				'class'                => $classes,
				'data-page-id'         => $page_id,
				'data-quick-view'      => $quick_view,
				'data-total-products'  => $total_products,
				'data-per-page'        => $per_page,
				'data-first-product'   => $first_product,
				'data-empty-msg'       => $settings['empty_products_msg'],
				'data-orderby'         => $sorting_key,
				'data-columns'         => ! empty( $responsive_columns ) ? wp_json_encode( $responsive_columns ) : '',
				// Resolved display mode and the catalog context it was resolved from. The context
				// travels back with every AJAX request: admin-ajax is not the shop / category
				// archive, so it cannot be detected there (see get_ajax_catalog_context()).
				'data-display-mode'    => self::$display_mode,
				'data-catalog-context' => ProductFilterHelper::get_page_context_token(),
				// Brand archive ("author page") context: echoed back with every AJAX request so
				// pagination and filtering stay inside the brand.
				'data-brand'           => self::get_archive_brand_slug(),
				// Permalink of that archive: the address bar has to keep pointing at it while
				// filtering, instead of falling back to the shop page (see product-filters.js).
				'data-archive-url'     => ProductFilterHelper::get_brand_archive_url(),
			)
		);

		?>
		<div <?php echo wp_kses_post( $this->get_render_attribute_string( 'wrapper' ) ); ?> >
		<?php
			$this->render_heading();
	}

	public function end_loop_wrapper() {
		?>
		</div>
		<?php
	}

	public function start_loop_inner() {
		$settings = $this->get_settings_for_display();

		$this->add_render_attribute(
			'inner',
			array(
				'class' => array( 'trx-wcext-product-grid-inner' ),
			)
		);

		if ( '' !== $settings['hover_style'] ) {
			$this->add_render_attribute(
				'inner',
				array(
					'class' => array( 'trx-wcext-product-grid-product__hover-' . $settings['hover_style'] ),
				)
			);
		}

		if ( 'carousel' === $settings['layout_type'] ) {
			// The inner element becomes the Swiper container; the products list
			// (ul.products) inside it is the Swiper wrapper. This keeps the markup
			// valid (no <div> directly inside <ul>) while Swiper still finds the
			// .swiper-wrapper / .swiper-slide it needs by class.
			$this->add_render_attribute(
				'inner',
				array(
					'class' => array(
						'trx-wcext-product-grid-swiper-outer',
						'swiper-container',
						'trx-wcext-product-grid-carousel',
						'trx-wcext-swiper-slider',
					),
				)
			);
		}

		?>
		<div <?php echo wp_kses_post( $this->get_render_attribute_string( 'inner' ) ); ?> >
		<?php
	}

	public function end_loop_inner() {
		?>
		</div>
		<?php
	}

	public function render_details_wrap_start() {

		global $product;

		$product_id = $product->get_id();
		$settings   = $this->get_settings_for_display();

		do_action( 'trx_wcext_action/product_grid_product_before_details_wrap_start', $product_id, $settings );
		?>
		<div class="trx-wcext-product-grid-details-wrap trx-wcext-products-info-box">
		<?php
		do_action( 'trx_wcext_action/product_grid_product_after_details_wrap_start', $product_id, $settings );
	}

	public function render_details_wrap_end() {

		global $product;

		$product_id = $product->get_id();
		$settings   = $this->get_settings_for_display();

		do_action( 'trx_wcext_action/product_grid_product_before_details_wrap_end', $product_id, $settings );
		?>
		</div>
		<?php
		do_action( 'trx_wcext_action/product_grid_product_after_details_wrap_end', $product_id, $settings );
	}

	/**
	 * Render the products loop.
	 */
	public function render_woo_products() {

		$settings    = $this->get_settings_for_display();
		$layout_type = $settings['layout_type'];

		$query = $this->get_query();

		if ( 'carousel' === $layout_type ) {
			wp_enqueue_script( 'swiper' );
		}

		// Keep the valid `ul.products > li.product` structure for every layout,
		// carousel included. Swiper works off the `.swiper-wrapper` / `.swiper-slide`
		// classes rather than specific tags, so the products list itself becomes the
		// Swiper wrapper (class added below) and each `li.product` the slide (class
		// added in get_product_wc_classes()). This avoids the invalid markup of a
		// <div> placed directly inside the <ul>. The Swiper container is the inner
		// wrapper element (see start_loop_inner()), and the dots/arrows are rendered
		// outside the <ul> in the main render flow.
		// WooCommerce injects the category tiles into the loop opening tag itself, but only when
		// the request really is the shop / category archive — an AJAX re-render never is, which is
		// why the tiles used to vanish on the first filter click. The grid resolves the display
		// mode on its own (see resolve_display_mode()) and prints the tiles below, so WooCommerce's
		// own injection is taken out of the way for this call.
		$wc_subcategories_priority = has_filter( 'woocommerce_product_loop_start', 'woocommerce_maybe_show_product_subcategories' );

		if ( false !== $wc_subcategories_priority ) {
			remove_filter( 'woocommerce_product_loop_start', 'woocommerce_maybe_show_product_subcategories', $wc_subcategories_priority );
		}

		$loop_start = woocommerce_product_loop_start( false );

		if ( false !== $wc_subcategories_priority ) {
			add_filter( 'woocommerce_product_loop_start', 'woocommerce_maybe_show_product_subcategories', $wc_subcategories_priority );
		}

		if ( 'carousel' === $layout_type ) {
			$loop_start = preg_replace( '/class="(products\b[^"]*)"/', 'class="$1 swiper-wrapper"', $loop_start, 1 );
		}

		echo wp_kses( $loop_start, 'trx-wcext-kses-content' );

		$this->render_product_categories();

		// 'subcategories' means the categories replace the products, not precede them.
		if ( 'subcategories' !== self::$display_mode ) {
			while ( $query->have_posts() ) :
				$query->the_post();

				$this->render_product_template();
			endwhile;
		}

		woocommerce_product_loop_end();
	}

	public function render_reset_loop() {
		woocommerce_reset_loop();
		wp_reset_postdata();
	}

	public function render_pagination_structure() {

		$settings          = $this->get_settings_for_display();
		$is_recommendation = in_array( $settings['query_type'], array( 'cross-sells', 'up-sells' ), true );

		if ( 'yes' === $settings['pagination'] && ! $is_recommendation ) {
			$this->woo_pagination_template();
		}
	}

	public function woo_pagination_template() {

		$settings = $this->get_settings_for_display();

		// Nothing to page through when the categories replace the product listing.
		if ( 'subcategories' === self::$display_mode ) {
			return;
		}

		$total   = wc_get_loop_prop( 'total_pages' );
		$current = $this->get_paged();

		if ( $total <= 1 ) {
			return;
		}

		$pagination_type = ! empty( $settings['pagination_type'] ) ? $settings['pagination_type'] : 'numbers';

		$classes = array( 'trx-wcext-product-grid-pagination' );

		if ( ! empty( $settings['pagination_external'] ) && 'yes' === $settings['pagination_external'] ) {
			$classes[] = 'trx-wcext-product-grid-pagination-external';
		}

		$classes[] = 'trx-wcext-product-grid-pagination-type-' . esc_attr( $pagination_type );

		if ( in_array( $pagination_type, array( 'load_more', 'infinite_scroll' ), true ) ) {
			$button_text    = ! empty( $settings['pagination_load_more_text'] ) ? $settings['pagination_load_more_text'] : __( 'Load More', 'trx-wcext' );
			$loading_text   = ! empty( $settings['pagination_loading_text'] ) ? $settings['pagination_loading_text'] : __( 'Loading...', 'trx-wcext' );
			$has_more       = $current < $total;
			$show_indicator = ! empty( $settings['pagination_loading_indicator'] ) && 'yes' === $settings['pagination_loading_indicator'];
			$loading_icon   = ! empty( $settings['pagination_loading_icon'] ) ? $settings['pagination_loading_icon'] : array();

			$loading_icon_html = '';
			if ( $show_indicator && ! empty( $loading_icon['value'] ) ) {
				ob_start();
				Icons_Manager::render_icon( $loading_icon, array( 'aria-hidden' => 'true' ) );
				$loading_icon_html = ob_get_clean();
			}
			?>
			<nav class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>"
				data-pagination-type="<?php echo esc_attr( $pagination_type ); ?>"
				data-load-more-text="<?php echo esc_attr( $button_text ); ?>"
				data-loading-text="<?php echo esc_attr( $loading_text ); ?>"
				<?php if ( ! $has_more ) { echo ' style="display:none;"'; } ?>
			>
				<div class="trx-wcext-pf-load-more-wrap">
					<?php if ( 'load_more' === $pagination_type ) : ?>
						<button type="button" class="trx-wcext-pf-load-more-btn">
							<?php if ( $loading_icon_html ) : ?>
								<span class="trx-wcext-pf-loading-icon" style="display:none;"><?php echo wp_kses( $loading_icon_html, 'trx-wcext-kses-content' ); ?></span>
							<?php endif; ?>
							<span class="trx-wcext-pf-btn-text"><?php echo esc_html( $button_text ); ?></span>
							<?php if ( $loading_text ) : ?>
								<span class="trx-wcext-pf-loading-text" style="display:none;"><?php echo esc_html( $loading_text ); ?></span>
							<?php endif; ?>
						</button>
					<?php endif; ?>
					<?php if ( 'infinite_scroll' === $pagination_type ) : ?>
					<span class="trx-wcext-pf-loading-indicator" style="display:none;">
						<?php if ( $loading_icon_html ) : ?>
							<span class="trx-wcext-pf-loading-icon"><?php echo wp_kses( $loading_icon_html, 'trx-wcext-kses-content' ); ?></span>
						<?php endif; ?>
						<?php if ( ! empty( $loading_text ) ) : ?>
							<span class="trx-wcext-pf-loading-indicator-text"><?php echo esc_html( $loading_text ); ?></span>
						<?php endif; ?>
					</span>
					<?php endif; ?>
					<div class="trx-wcext-pf-scroll-sentinel"></div>
				</div>
			</nav>
			<?php
		} else {
			$base   = esc_url_raw( str_replace( 999999999, '%#%', remove_query_arg( 'add-to-cart', get_pagenum_link( 999999999, false ) ) ) );
			$format = '';

			$end_size = ! empty( $settings['end_size'] ) ? intval( $settings['end_size'] ) : 1;
			$mid_size = ! empty( $settings['mid_size'] ) ? intval( $settings['mid_size'] ) : 2;

			?>
			<nav class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>">
				<?php
					echo wp_kses_post(
						paginate_links(
							apply_filters(
								'trx_wcext_filter/product_grid_pagination_args',
								array(
									'base'      => $base,
									'format'    => $format,
									'add_args'  => false,
									'current'   => max( 1, $current ),
									'total'     => $total,
									'prev_text' => ( ! empty( $settings['prev_string'] ) ) ? $settings['prev_string'] : '&larr;',
									'next_text' => ( ! empty( $settings['next_string'] ) ) ? $settings['next_string'] : '&rarr;',
									'type'      => 'list',
									'end_size'  => $end_size,
									'mid_size'  => $mid_size,
									'prev_next' => ( 'numbers_arrow' === $pagination_type ),
								)
							)
						)
					);
					?>
			</nav>
			<?php
		}
	}

	/**
	 * Render the optional widget heading before the products grid.
	 *
	 * Outputs nothing when the Heading text is empty. The HTML tag is taken from
	 * the "Heading HTML Tag" control and validated against the allowed tag list.
	 */
	public function render_heading() {

		$settings = $this->get_settings_for_display();

		$heading_text = isset( $settings['heading_text'] ) ? trim( $settings['heading_text'] ) : '';

		if ( '' === $heading_text ) {
			return;
		}

		$allowed_tags = Plugin::instance()->utils->get_list_title_tags( '', true );
		$heading_tag  = ! empty( $settings['heading_html_tag'] ) && isset( $allowed_tags[ $settings['heading_html_tag'] ] )
			? $settings['heading_html_tag']
			: 'h2';

		printf(
			'<%1$s class="trx-wcext-product-grid-heading">%2$s</%1$s>',
			esc_attr( $heading_tag ),
			wp_kses_post( $heading_text )
		);
	}

	/**
	 * Main render entry-point.
	 *
	 * @access protected
	 */
	protected function render() {

		// Load scripts
		do_action( 'trx_wcext_action/load_scripts', 'product-grid' );

		// Ensure WooCommerce frontend styles are present. WC registers them on every
		// front-end page but only enqueues them on its own conditional pages (shop,
		// product, cart, account...). When this widget is dropped on a regular page,
		// WC markup such as star ratings (.star-rating relies on the `star` font and
		// pseudo-elements from `woocommerce-general`) would otherwise fall back to its
		// aria-label text. The `registered` guard lets themes that deregister WC styles
		// opt out automatically.
		foreach ( array( 'woocommerce-general', 'woocommerce-layout', 'woocommerce-smallscreen' ) as $wc_style ) {
			if ( wp_style_is( $wc_style, 'registered' ) && ! wp_style_is( $wc_style, 'enqueued' ) ) {
				wp_enqueue_style( $wc_style );
			}
		}

		// Signal for the plugin 'trx_addons' about the WooCommerce widgets are used
		// (commented because the checking '"widgetType":"trx-wcext-' in the page content is added in the plugin 'trx_addons' and this action is not needed)
		// do_action( 'trx_addons_action_load_scripts_front', true, 'woocommerce' );

		// Normalize settings for Brief styles before anything else queries them.
		// Brief uses the same layout_type values as Default (incl. carousel), so layout_type
		// is left alone — only ATC placement and Quick View are locked.
		// IMPORTANT: read the trigger via get_settings(), not get_settings_for_display() —
		// the latter caches parsed_dynamic_settings on first call, after which set_settings()
		// updates are invisible to downstream get_settings_for_display() consumers.
		$style = $this->get_settings( 'style' );
		if ( in_array( $style, array( 'brief_1', 'brief_2' ), true ) ) {
			$this->set_settings( 'cta_position', 'default' );
			$this->set_settings( 'quick_view', '' );
		}

		$settings = $this->get_settings_for_display();

		$this->render_query();

		$this->resolve_display_mode();

		$query = self::$query;

		// Recommendation queries (Related / Cross-Sells / Up-Sells) are contextual: when
		// there are no matching products, render nothing at all so the empty widget
		// wrapper collapses on the frontend (see the `:empty` rule in the stylesheet).
		// The editor still renders fully so the widget stays visible and configurable.
		$recommendation_types = array( 'related', 'cross-sells', 'up-sells' );
		if (
			in_array( $settings['query_type'], $recommendation_types, true )
			&& ( ! $query instanceof \WP_Query || 0 === (int) $query->found_posts )
			&& ! $this->is_edit_mode()
		) {
			return;
		}

		$this->set_query_args();

		$this->start_loop_wrapper();

		$this->start_loop_inner();

		$this->render_woo_products();

		// The "no products found" message would contradict a grid that deliberately lists
		// categories instead of products.
		$this->render_empty( $query->have_posts() || 'products' !== self::$display_mode );

		$this->render_pagination_structure();

		$this->render_reset_loop();

		$this->end_loop_inner();

		// Carousel dots/arrows live inside the wrapper but outside the Swiper
		// container (the inner element), so they are not clipped by its overflow
		// and stay out of the <ul> (which would be invalid markup). The method
		// self-gates on the carousel layout.
		$this->render_carousel_controls( $settings );

		$this->end_loop_wrapper();

		$this->quick_view_modal();
	}

	/**
	 * Render sale ribbon.
	 */
	public function woo_loop_sale_ribbon() {

		$settings = $this->get_settings_for_display();

		global $product;

		if ( $product->is_on_sale() ) {

			$product_type = $product->get_type();

			$sale_string = __( 'Sale!', 'trx-wcext' );

			if ( 'custom' === $settings['sale_type'] ) {

				if ( ! empty( $settings['sale_string'] ) ) {
					$sale_string = $settings['sale_string'];
				}
				$sale_prefix = ! empty( $settings['sale_prefix'] ) && 'variable' === $product_type ? $settings['sale_prefix'] . ' ' : '';

				$sale_price = 'variable' === $product_type ? $product->get_variation_sale_price() : $product->get_sale_price();
				if ( $sale_price ) {
					$original_price = 'variable' === $product_type ? $product->get_variation_regular_price() : $product->get_regular_price();
					$sale_percent   = $this->woo_loop_sale_percent( $product );
					$sale_amount    = $original_price - $sale_price;
					$sale_string    = $sale_string ? $sale_string : '-[value]%';
					$sale_string    = $sale_prefix . str_replace( array( '[value]', '[sale]' ), array( $sale_percent, $sale_amount ), $sale_string );
				} elseif ( strpos( $sale_string, '[' ) !== false && strpos( $sale_string, ']' ) !== false ) {
					$sale_string = __( 'Sale!', 'trx-wcext' );
				}
			}
			?>
			<div class="trx-wcext-product-grid-product-sale-wrap">
				<span class="trx-wcext-product-grid-product-onsale"><?php echo esc_html( $sale_string ); ?> </span>
			</div>
			<?php
		}
	}

	public function woo_loop_sale_percent( $product ) {
		$percent = '';
		if ( is_object( $product ) ) {
			if ( 'variable' === $product->get_type() ) {
				$prices = $product->get_variation_prices();
				if ( ! is_array( $prices['regular_price'] ) && ! is_array( $prices['sale_price'] ) && $prices['regular_price'] > $prices['sale_price'] ) {
					$percent = round( ( $prices['regular_price'] - $prices['sale_price'] ) / $prices['regular_price'] * 100 );
				} elseif ( is_array( $prices['regular_price'] ) && is_array( $prices['sale_price'] ) ) {
					$max_percent = 0;
					foreach ( $prices['sale_price'] as $id => $sale_price ) {
						if ( ! empty( $prices['regular_price'][ $id ] ) && $prices['regular_price'][ $id ] > $sale_price ) {
							$cur_percent = round( ( $prices['regular_price'][ $id ] - $sale_price ) / $prices['regular_price'][ $id ] * 100 );
							if ( $cur_percent > $max_percent ) {
								$max_percent = $cur_percent;
							}
						}
					}
					if ( $max_percent > 0 ) {
						$percent = $max_percent;
					}
				}
			} else {
				$price_old = $product->get_regular_price();
				$price_new = $product->get_sale_price();
				if ( $price_old > 0 && $price_old > $price_new ) {
					$percent = round( ( $price_old - $price_new ) / $price_old * 100 );
				}
			}
		}
		return $percent;
	}

	public function woo_loop_featured_ribbon() {

		$settings = $this->get_settings_for_display();

		global $product;

		$featured_text = __( 'New', 'trx-wcext' );

		if ( '' !== $settings['featured_string'] ) {
			$featured_text = $settings['featured_string'];
		}

		if ( $product->is_featured() ) :
			?>
			<div class="trx-wcext-product-grid-product-featured-wrap">
				<span class="trx-wcext-product-grid-product-featured"><?php echo esc_html( $featured_text ); ?></span>
			</div>
			<?php
		endif;
	}

	/**
	 * Get Product Short Description.
	 *
	 * @param int $length excerpt length.
	 */
	public static function get_product_excerpt( $length ) {

		if ( has_excerpt() ) {

			$excerpt = trim( get_the_excerpt() );

			if ( ! empty( $length ) ) {

				$words = explode( ' ', $excerpt, $length + 1 );

				if ( count( $words ) > $length ) {
					array_pop( $words );
					array_push( $words, '…' );
				}

				$excerpt = implode( ' ', $words );
			}

			?>
			<div class="trx-wcext-product-grid-product-desc">
				<?php echo wp_kses_post( $excerpt ); ?>
			</div>
			<?php
		}
	}

	public static function get_current_product_category() {
		if ( apply_filters( 'trx_wcext_filter/product_grid_product_parent_category', true ) ) :
			?>
			<span class="trx-wcext-product-grid-product-category">
				<?php
				global $product;
				$product_categories = function_exists( 'wc_get_product_category_list' ) ? wc_get_product_category_list( get_the_ID(), '&', '', '' ) : $product->get_categories( '&', '', '' );
				$product_categories = wp_strip_all_tags( $product_categories );

				if ( $product_categories ) {
					list( $parent_cat ) = explode( '&', $product_categories );
					echo esc_html( $parent_cat );
				}
				?>
			</span>
			<?php
		endif;
	}

	public static function get_current_product_brand() {
		if ( apply_filters( 'trx_wcext_filter/product_grid_product_parent_brand', true ) ) {
			$brands = function_exists( 'wc_get_brands' ) ? wc_get_brands() : '';
			if ( ! empty( $brands ) ) {
				?>
				<div class="trx-wcext-product-grid-product-brand">
					<?php echo wp_kses( $brands, 'trx-wcext-kses-content' ); ?>
				</div>
				<?php
			}
		}
	}

	public function render_ribbon_container() {
		global $product;

		$product_id      = $product->get_id();
		$settings        = $this->get_settings_for_display();
		$sale_ribbon     = $settings['sale'];
		$featured_ribbon = $settings['featured'];
		$out_of_stock    = 'outofstock' === get_post_meta( $product_id, '_stock_status', true ) && 'yes' === $settings['sold_out'];

		do_action( 'trx_wcext_action/woocommerce_before_shop_loop_item_ribbon', $this );

		if ( $out_of_stock ) {
			?>
			<span class="trx-wcext-product-grid-out-of-stock">
				<?php echo esc_html( $settings['sold_out_string'] ); ?>
			</span>
			<?php
		} elseif ( $product->is_on_sale() || $product->is_featured() ) {
			?>
			<div class="trx-wcext-product-grid-ribbon-container">
				<?php
				if ( 'yes' === $sale_ribbon ) {
					$this->woo_loop_sale_ribbon();
				}

				if ( 'yes' === $featured_ribbon ) {
					$this->woo_loop_featured_ribbon();
				}
				?>
			</div>
			<?php
		}

		do_action( 'trx_wcext_action/woocommerce_after_shop_loop_item_ribbon', $this );
	}

	public function render_product_image() {
		global $product;

		$settings = $this->get_settings_for_display();

		do_action( 'trx_wcext_action/woocommerce_before_shop_loop_item_image', $this );

		$product_id = $product->get_id();
		$alt        = '';
		if ( has_post_thumbnail( $product_id ) ) {
			$thumb_id      = get_post_thumbnail_id( $product_id );
			$product_thumb = Group_Control_Image_Size::get_attachment_image_src( $thumb_id, 'featured_image', $settings );
			$alt           = get_post_meta( $thumb_id, '_wp_attachment_image_alt', true );
		} else {
			$image_size = $settings['featured_image_size'];
			if ( $image_size == 'custom' ) {
				if ( isset( $settings['featured_image_custom_dimension']['width'] ) && isset( $settings['featured_image_custom_dimension']['height'] ) ) {
					$image_size = array( (int) $settings['featured_image_custom_dimension']['width'], (int) $settings['featured_image_custom_dimension']['height'] );
				} else {
					$image_size = 'woocommerce_thumbnail';
				}
			}
			$product_thumb = wc_placeholder_img_src( $image_size );
		}
		?>
		<img class="trx-wcext-product-grid-product-prime-image" src="<?php echo esc_url( $product_thumb ); ?>" alt="<?php echo esc_attr( $alt ); ?>">
		<?php
		if ( 'swap' === $settings['hover_style'] ) {
			self::get_current_product_swap_image( $settings );
		}

		do_action( 'trx_wcext_action/woocommerce_after_shop_loop_item_image', $this );
	}

	public static function get_current_product_swap_image( $settings ) {
		global $product;
		$attachment_ids = $product->get_gallery_image_ids();
		if ( $attachment_ids ) {
			$thumb_id   = reset( $attachment_ids );
			$swap_thumb = Group_Control_Image_Size::get_attachment_image_src( $thumb_id, 'featured_image', $settings );
			$alt        = get_post_meta( $thumb_id, '_wp_attachment_image_alt', true );
			?><img class="trx-wcext-product-grid-product__on_hover" src="<?php echo esc_url( $swap_thumb ); ?>" alt="<?php echo esc_attr( $alt ); ?>"><?php
		}
	}

	public function render_product_buttons() {
		global $product;

		$settings   = $this->get_settings_for_display();
		$product_id = $product->get_id();
		?>
		<div class="trx-wcext-product-grid-product-buttons-wrapper">
			<?php
			do_action( 'trx_wcext_action/woocommerce_before_shop_loop_item_buttons', $this );
			$this->render_product_buttons_swatches();
			if ( 'yes' === $settings['quick_view'] && 'in_buttons' === $settings['qv_button_position'] ) {
				$product_quick_view = apply_filters( 'trx_wcext_filter/product_grid_product_quick_view', $settings['qv_text'] );
				?>
				<div class="trx-wcext-product-grid-qv-btn" data-product-id="<?php echo esc_attr( $product_id ); ?>" role="button" tabindex="0" aria-label="<?php esc_attr_e( 'Quick View', 'trx-wcext' ); ?>">
					<span class="trx-wcext-product-grid-qv-btn-text"><?php echo esc_html( $product_quick_view ); ?></span>
					<?php
					$this->render_common_icon( 'qv_icon', array( 'tag_name' => 'span' ) );	// 'default_icon' => 'far fa-eye'
					?>
				</div>
				<?php
			}
			if ( 'in_buttons' === $settings['cta_position'] ) {
				$product_has_variations = count( $product->get_attributes() ) > 0;

				do_action( 'trx_wcext_action/product_grid_product_before_cta', $product_id, $settings );

				add_filter( 'woocommerce_product_add_to_cart_text', array( $this, 'wc_product_add_to_cart_text' ), 10, 2 );
				add_filter( 'woocommerce_loop_add_to_cart_link', array( $this, 'wc_product_add_to_cart_link_with_icon' ), 10, 2 );
				?>
				<div class="trx-wcext-product-grid-atc-button"<?php echo $product_has_variations ? ' data-variations="true"' : ''; ?> >
					<?php woocommerce_template_loop_add_to_cart(); ?>
				</div>
				<?php
				remove_filter( 'woocommerce_loop_add_to_cart_link', array( $this, 'wc_product_add_to_cart_link_with_icon' ), 10, 2 );
				remove_filter( 'woocommerce_product_add_to_cart_text', array( $this, 'wc_product_add_to_cart_text' ), 10, 2 );

				do_action( 'trx_wcext_action/product_grid_product_after_cta', $product_id, $settings );
			}
			do_action( 'trx_wcext_action/woocommerce_after_shop_loop_item_buttons', $this );
			?>
		</div>
		<?php
	}

	public function render_product_actions() {
		global $product;

		$product_id   = $product->get_id();
		$settings     = $this->get_settings_for_display();
		?>
		<div class="trx-wcext-product-grid-product-actions-wrapper">
			<?php
			do_action( 'trx_wcext_action/woocommerce_before_shop_loop_item_actions', $this );
			if ( 'in_actions' == $settings['cta_position'] ) {
				$cart_class  = $product->is_purchasable() && $product->is_in_stock() ? 'trx-wcext-product-grid-product-cta-btn' : '';
				?>
				<a href="<?php echo esc_url( $product->add_to_cart_url() ); ?>" class="trx-wcext-product-grid-cart-btn trx-wcext-product-grid-cart-btn-above <?php echo esc_attr( $cart_class ); ?> product_type_<?php echo esc_attr( $product->get_type() ); ?>" data-product_id="<?php echo esc_attr( $product_id ); ?>" aria-label="<?php echo esc_attr( $product->add_to_cart_text() ); ?>">
					<?php $this->render_common_icon( 'cta_icon', array( 'default_icon' => 'fas fa-shopping-bag' ) ); ?>
				</a>
				<?php
			}
			if ( 'yes' === $settings['quick_view'] && 'in_actions' === $settings['qv_button_position'] ) {
				?>
				<div class="trx-wcext-product-grid-qv-btn trx-wcext-product-grid-qv-btn-action"
					data-product-id="<?php echo esc_attr( $product_id ); ?>"
					role="button"
					tabindex="0"
					aria-label="<?php esc_attr_e( 'Quick View', 'trx-wcext' ); ?>"
				>
					<?php $this->render_common_icon( 'qv_icon', array( 'default_icon' => 'far fa-eye', 'tag_name' => 'span' ) ); ?>
				</div>
				<?php
			}
			do_action( 'trx_wcext_action/woocommerce_after_shop_loop_item_actions', $this );
			?>
		</div>
		<?php
	}

	public function render_product_structure_title( $title_html_tag = '' ) {
		global $product;

		$settings   = $this->get_settings_for_display();
		$product_id = $product->get_id();
		$title_link = apply_filters( 'trx_wcext_filter/product_grid_product_title_link', get_the_permalink() );

		if ( ! $title_html_tag ) {
			$title_html_tag = 'h5';
		}

		do_action( 'trx_wcext_action/product_grid_product_before_title', $product_id, $settings );
		?>
		<a href="<?php echo esc_url( $title_link ); ?>" class="trx-wcext-product-grid-product__link">
			<?php echo '<' . tag_escape( $title_html_tag ) . ' class="' . esc_attr( apply_filters( 'woocommerce_product_loop_title_classes', 'woocommerce-loop-product__title' ) ) . '">' . esc_html( get_the_title() ) . '</' . tag_escape( $title_html_tag ) . '>'; ?>
		</a>
		<?php
		do_action( 'trx_wcext_action/product_grid_product_after_title', $product_id, $settings );
	}

	public function render_product_structure_price( $price_html_tag = '' ) {
		global $product;

		$settings   = $this->get_settings_for_display();
		$product_id = $product->get_id();

		if ( ! $price_html_tag ) {
			$price_html_tag = 'span';
		}

		do_action( 'trx_wcext_action/product_grid_product_before_price', $product_id, $settings );
		if ( $price_html_tag != 'span' ) {
			ob_start();
		}
		woocommerce_template_loop_price();
		if ( $price_html_tag != 'span' ) {
			$html = trim( ob_get_contents() );
			ob_end_clean();
			if ( substr( $html, 0, 5 ) == '<span' && substr( $html, -7 ) == '</span>' ) {
				$html = '<' . $price_html_tag . substr( $html, 5 );
				$html = substr( $html, 0, strlen( $html ) - 7 ) . '</' . $price_html_tag . '>';
			}
			Plugin::instance()->html->show_layout( $html );
		}
		do_action( 'trx_wcext_action/product_grid_product_after_price', $product_id, $settings );
	}

	public function render_product_structure_ratings() {
		global $product;

		$settings   = $this->get_settings_for_display();
		$product_id = $product->get_id();
		do_action( 'trx_wcext_action/product_grid_product_before_rating', $product_id, $settings );
		woocommerce_template_loop_rating();
		do_action( 'trx_wcext_action/product_grid_product_after_rating', $product_id, $settings );
	}

	public function render_product_structure_desc( $excerpt_length = 0 ) {
		global $product;

		$settings   = $this->get_settings_for_display();
		$product_id = $product->get_id();

		do_action( 'trx_wcext_action/product_grid_product_before_desc', $product_id, $settings );
		self::get_product_excerpt( $excerpt_length );
		do_action( 'trx_wcext_action/product_grid_product_after_desc', $product_id, $settings );
	}

	public function render_product_structure_cta() {
		global $product;

		$settings = $this->get_settings_for_display();

		if ( 'default' == $settings['cta_position'] ) {
			$product_id = $product->get_id();
			$product_has_variations = count( $product->get_attributes() ) > 0;

			do_action( 'trx_wcext_action/product_grid_product_before_cta', $product_id, $settings );

			add_filter( 'woocommerce_product_add_to_cart_text', array( $this, 'wc_product_add_to_cart_text' ), 10, 2 );
			add_filter( 'woocommerce_loop_add_to_cart_link', array( $this, 'wc_product_add_to_cart_link_with_icon' ), 10, 2 );
			?>
			<div class="trx-wcext-product-grid-atc-button"<?php echo $product_has_variations ? ' data-variations="true"' : ''; ?> >
				<?php woocommerce_template_loop_add_to_cart(); ?>
			</div>
			<?php
			remove_filter( 'woocommerce_loop_add_to_cart_link', array( $this, 'wc_product_add_to_cart_link_with_icon' ), 10, 2 );
			remove_filter( 'woocommerce_product_add_to_cart_text', array( $this, 'wc_product_add_to_cart_text' ), 10, 2 );

			do_action( 'trx_wcext_action/product_grid_product_after_cta', $product_id, $settings );
		}
	}

	public function wc_product_add_to_cart_text( $text, $product ) {

		$settings        = $this->get_settings_for_display();
		$label_buy_now   = $settings['cta_buy_now_label'];
		$label_read_more = $settings['cta_read_more_label'];

		if ( $product->is_in_stock() && ! empty( $label_buy_now ) ) {
			$text = $label_buy_now;
		} elseif ( ! empty( $label_read_more ) ) {
			$text = $label_read_more;
		}

		return apply_filters(
			'trx_wcext_filter/product_grid_product_add_to_cart_text',
			$text,
			$product
		);
	}

	/**
	 * Inject the CTA icon inside the "Add to Cart" link rendered by WooCommerce.
	 *
	 * @param string      $html    HTML markup for the loop "Add to Cart" link.
	 * @param \WC_Product $product Product instance.
	 * @return string
	 */
	public function wc_product_add_to_cart_link_with_icon( $html, $product ) {
		$icon_html = $this->get_common_icon_html( 'cta_icon', array( 'tag_name' => 'span' ) );	// 'default_icon' => 'fas fa-shopping-bag'
		if ( '' === $icon_html ) {
			return $html;
		}

		return preg_replace_callback(
			'/(<a\b[^>]*>)(.*?)(<\/a>)/is',
			function ( $m ) use ( $icon_html ) {
				return $m[1]
					. '<span class="trx-wcext-product-grid-cta-btn-text">' . $m[2] . '</span>'
					. $icon_html
					. $m[3];
			},
			$html,
			1
		);
	}

	/**
	 * Capture the markup produced by `render_common_icon` and return it as a string.
	 *
	 * @param string $icon_name Name of the icon control.
	 * @param array  $options   Rendering options.
	 * @return string
	 */
	public function get_common_icon_html( $icon_name, $options = array() ) {
		ob_start();
		$this->render_common_icon( $icon_name, $options );
		return trim( ob_get_clean() );
	}

	public function render_product_structure_category() {
		global $product;

		$settings   = $this->get_settings_for_display();
		$product_id = $product->get_id();

		do_action( 'trx_wcext_action/product_grid_product_before_cat', $product_id, $settings );
		self::get_current_product_category();
		do_action( 'trx_wcext_action/product_grid_product_after_cat', $product_id, $settings );
	}

	public function render_product_structure_brand() {
		global $product;

		$settings   = $this->get_settings_for_display();
		$product_id = $product->get_id();

		do_action( 'trx_wcext_action/product_grid_product_before_brand', $product_id, $settings );
		self::get_current_product_brand();
		do_action( 'trx_wcext_action/product_grid_product_after_brand', $product_id, $settings );
	}

	public function render_product_structure( $product_structure ) {
		if ( empty( $product_structure ) || ! is_array( $product_structure ) ) {
			return;
		}

		foreach ( $product_structure as $segment ) {
			$value = $segment['product_segment'];
			switch ( $value ) {
				case 'title':
					$this->render_product_structure_title( $segment['title_html_tag'] );
					break;
				case 'price':
					$this->render_product_structure_price( $segment['price_html_tag'] );
					break;
				case 'ratings':
					$this->render_product_structure_ratings();
					break;
				case 'swatches':
					$this->render_product_structure_swatches( $segment );
					break;
				case 'desc':
					$this->render_product_structure_desc( $segment['excerpt_length'] );
					break;
				case 'cta':
					$this->render_product_structure_cta();
					break;
				case 'category':
					$this->render_product_structure_category();
					break;
				case 'brand':
					$this->render_product_structure_brand();
					break;
				default:
					break;
			}
		}
	}

	public function render_product_structure_wrapper() {
		$settings          = $this->get_settings_for_display();
		$product_structure = $settings['product_structure'];

		if ( is_array( $product_structure ) && count( $product_structure ) ) {

			do_action( 'trx_wcext_action/woocommerce_before_shop_loop_item_details', $this );

			$this->render_details_wrap_start();

			$this->render_product_structure( $product_structure );

			$this->render_details_wrap_end();

			do_action( 'trx_wcext_action/woocommerce_after_shop_loop_item_details', $this );
		}
	}

	/**
	 * Render an Elementor icon control as an inline icon.
	 *
	 * @param string $icon_name Name of the icon control.
	 * @param array  $options   Rendering options.
	 */
	public function render_common_icon( $icon_name, $options = array() ) {
		if ( ! $icon_name ) {
			return;
		}

		$options = array_merge(
			array(
				'default_icon'      => '',
				'default_icon_html' => '',
				'tag_name'          => 'div',
			),
			$options
		);

		$settings  = $this->get_settings_for_display();
		$icon_slug = str_replace( '_', '-', $icon_name );
		$icon      = isset( $settings[ $icon_name ] ) ? $settings[ $icon_name ] : '';

		// Fall back to the default icon when the control has no value. The default is passed
		// as a Font Awesome class string (e.g. 'fas fa-times'); rebuild it into the icon array
		// shape Icons_Manager expects so the matching icon font still gets enqueued.
		if ( empty( $icon['value'] ) && ! empty( $options['default_icon'] ) ) {
			$default_classes = (string) $options['default_icon'];
			$library         = 'fa-solid';
			if ( 0 === strpos( $default_classes, 'far ' ) ) {
				$library = 'fa-regular';
			} elseif ( 0 === strpos( $default_classes, 'fab ' ) ) {
				$library = 'fa-brands';
			}
			$icon = array(
				'value'   => $default_classes,
				'library' => $library,
			);
		}

		if ( ! empty( $icon['value'] ) || ! empty( $options['default_icon_html'] ) ) { ?>
			<<?php echo esc_attr( $options['tag_name'] ); ?> class="trx-wcext-icon trx-wcext-product-grid-<?php echo esc_attr( $icon_slug ); ?>">
				<?php
				if ( ! empty( $icon['value'] ) ) {
					Icons_Manager::render_icon( $icon, [ 'aria-hidden' => 'true', 'fill' => 'currentColor' ] );
				} else if ( ! empty( $options['default_icon_html'] ) ) {
					echo wp_kses( $options['default_icon_html'], 'trx-wcext-kses-content' );
				}
				?>
			</<?php echo esc_attr( $options['tag_name'] ); ?>>
		<?php }
	}

	/**
	 * Render the AJAX pagination markup.
	 */
	public function render_ajax_pagination() {
		ob_start();
		$this->woo_pagination_template();
		return ob_get_clean();
	}

	/**
	 * Render the AJAX-loaded products body.
	 */
	public function render_ajax_post_body() {
		ob_start();

		$this->render_query( true );
		$this->resolve_display_mode( true );
		$this->set_query_args();
		$this->render_woo_products();

		return ob_get_clean();
	}

	/**
	 * Render one product item.
	 */
	public function render_product_template() {

		global $product;

		if ( empty( $product ) || ! $product->is_visible() ) {
			return;
		}

		$settings = $this->get_settings_for_display();
		$style    = isset( $settings['style'] ) ? $settings['style'] : 'default';

		if ( 'brief_1' === $style || 'brief_2' === $style ) {
			$this->render_product_template_brief( $style );
			return;
		}

		// Signal the presence of a "List" style swatches segment so the product wrapper can
		// drop its overflow:hidden on hover and let the expandable attributes block overlay.
		$wrapper_class = 'trx-wcext-product-grid-product-wrapper';
		if ( $this->has_list_swatches() ) {
			$wrapper_class .= ' trx-wcext-has-swatches-list';
		}
		?>
		<li class="<?php echo esc_attr( $this->get_product_wc_classes() ); ?>">
			<div class="<?php echo esc_attr( $wrapper_class ); ?>">
				<?php do_action( 'trx_wcext_action/woocommerce_before_shop_loop_item', $this ); ?>
				<div class="trx-wcext-product-grid-product-thumbnail">
					<?php
					$this->render_ribbon_container();

					woocommerce_template_loop_product_link_open();

					$this->render_product_image();

					woocommerce_template_loop_product_link_close();

					$this->render_product_buttons();

					$this->render_product_actions();
					?>
				</div>
				<?php
				$this->render_product_structure_wrapper();

				do_action( 'trx_wcext_action/woocommerce_after_shop_loop_item', $this );
				?>
			</div>
		</li>
		<?php
	}

	/**
	 * Render one product item for the "Brief 1" / "Brief 2" presets.
	 *
	 * Brief layouts are horizontal cards with a fixed element set; we reuse the
	 * same wrapper class names as the default layout so the Style-tab controls
	 * (title color, price, ATC button, box, etc.) keep working.
	 *
	 * @param string $style 'brief_1' or 'brief_2'.
	 */
	public function render_product_template_brief( $style ) {

		global $product;

		$settings   = $this->get_settings_for_display();
		$product_id = $product->get_id();

		$title_html_tag = ! empty( $settings['brief_title_html_tag'] ) ? $settings['brief_title_html_tag'] : 'h5';
		$price_html_tag = ! empty( $settings['brief_price_html_tag'] ) ? $settings['brief_price_html_tag'] : 'span';

		$wrapper_classes = array(
			'trx-wcext-product-grid-product-wrapper',
			'trx-wcext-product-grid-product-wrapper-brief',
			'trx-wcext-product-grid-product-wrapper-' . str_replace( '_', '-', $style ),
		);
		if ( 'yes' === ( $settings['brief_hide_buy_now'] ?? '' ) ) {
			$wrapper_classes[] = 'trx-wcext-product-grid-product-wrapper-brief-without-atc';
		}
		?>
		<li class="<?php echo esc_attr( $this->get_product_wc_classes() ); ?>">
			<div class="<?php echo esc_attr( implode( ' ', $wrapper_classes ) ); ?>">
				<?php do_action( 'trx_wcext_action/woocommerce_before_shop_loop_item', $this ); ?>
				<div class="trx-wcext-product-grid-product-thumbnail">
					<?php
					$this->render_ribbon_container();

					woocommerce_template_loop_product_link_open();

					$this->render_product_image();

					woocommerce_template_loop_product_link_close();
					?>
				</div>

				<?php
				do_action( 'trx_wcext_action/woocommerce_before_shop_loop_item_details', $this );

				$this->render_details_wrap_start();

				$this->render_product_structure_title( $title_html_tag );

				if ( 'yes' !== ( $settings['brief_hide_rating'] ?? '' ) ) {
					$this->render_product_structure_ratings();
				}

				if ( 'brief_2' === $style ) {
					if ( 'yes' !== ( $settings['brief_hide_excerpt'] ?? '' ) ) {
						$excerpt_length = isset( $settings['brief_excerpt_length'] ) ? (int) $settings['brief_excerpt_length'] : 0;
						$this->render_product_structure_desc( $excerpt_length );
					}
					?>
					<div class="trx-wcext-product-grid-brief-bottom">
						<?php
						$this->render_product_structure_price( $price_html_tag );
						if ( 'yes' !== ( $settings['brief_hide_buy_now'] ?? '' ) ) {
							$this->render_brief_atc_button();
						}
						?>
					</div>
					<?php
				} else {
					$this->render_product_structure_price( $price_html_tag );
				}

				$this->render_details_wrap_end();

				do_action( 'trx_wcext_action/woocommerce_after_shop_loop_item_details', $this );

				if ( 'brief_1' === $style && 'yes' !== ( $settings['brief_hide_buy_now'] ?? '' ) ) {
					$this->render_brief_atc_button();
				}

				do_action( 'trx_wcext_action/woocommerce_after_shop_loop_item', $this );
				?>
			</div>
		</li>
		<?php
	}

	/**
	 * Render the Add-to-Cart button block for the Brief presets.
	 *
	 * Mirrors the cta_position='default' branch of render_product_structure_cta(),
	 * but renders unconditionally — the Brief layout always ships a built-in ATC,
	 * regardless of the (UI-hidden) cta_position value.
	 */
	public function render_brief_atc_button() {
		global $product;

		$settings   = $this->get_settings_for_display();
		$product_id = $product->get_id();
		$product_has_variations = count( $product->get_attributes() ) > 0;

		do_action( 'trx_wcext_action/product_grid_product_before_cta', $product_id, $settings );

		add_filter( 'woocommerce_product_add_to_cart_text', array( $this, 'wc_product_add_to_cart_text' ), 10, 2 );
		?>
		<div class="trx-wcext-product-grid-atc-button"<?php echo $product_has_variations ? ' data-variations="true"' : ''; ?> >
			<?php woocommerce_template_loop_add_to_cart(); ?>
		</div>
		<?php
		remove_filter( 'woocommerce_product_add_to_cart_text', array( $this, 'wc_product_add_to_cart_text' ), 10, 2 );

		do_action( 'trx_wcext_action/product_grid_product_after_cta', $product_id, $settings );
	}

}
