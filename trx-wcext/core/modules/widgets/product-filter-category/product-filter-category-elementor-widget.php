<?php
namespace TrxWcext\Core\Modules\Widgets\ProductFilterCategory;

use TrxWcext\Plugin;
use TrxWcext\Core\Api\Elementor\BaseFilterWidget;
use TrxWcext\Core\Modules\Widgets\ProductGrid\ProductFilterHelper;

use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Icons_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ProductFilterCategoryElementorWidget extends BaseFilterWidget {

	/**
	 * Keep track of rendered category IDs to avoid skipped categories (without parents) in hierarchical display.
	 */
	var $rendered_categories = array();

	/**
	 * Cache of category template page IDs to avoid repeated lookups.
	 */
	var $templates = null;

	/**
	 * Keep track of categories that have a template assigned (for adding data attributes in the output).
	 */
	var $categories_with_template = array();

	/**
	 * Cache the shop page ID for categories without a specific template, to use as a fallback in data attributes.
	 */
	var $shop_id = null;

	/**
	 * Get filter type identifier.
	 *
	 * @return string
	 */
	protected function get_filter_type() {
		return 'category';
	}


	/**
	 * Get widget name.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'trx-wcext-product-filter-category';
	}


	/**
	 * Get widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return __( 'Product Grid Categories', 'trx-wcext' );
	}


	/**
	 * Get widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-product-categories trx-wcext-elementor-widget-icon';
	}


	/**
	 * Get widget keywords.
	 *
	 * @return array
	 */
	public function get_keywords() {
		return array( 'product', 'category', 'filter', 'taxonomy', 'woocommerce' );
	}


	/**
	 * Register widget controls.
	 */
	protected function register_controls() {

		// Content > General
		$this->register_content_general_controls();

		// Content > Display Options
		$this->register_content_display_options_controls();

		// Content > Carousel Options
		$this->register_content_carousel_options_controls();

		// Style > Title
		$this->register_style_title_controls();

		// Style > Toggle
		$this->register_style_toggle_controls();

		// Style > Items
		$this->register_style_items_controls();

		// Style > Child Items
		$this->register_style_child_items_controls();

		// Style > Items Filter
		$this->register_style_items_filter_controls();

		// Style > Collapse Icon
		$this->register_style_collapse_icon_controls();

		// Style > Indicator (radio)
		$this->register_style_indicator_controls();

		// Style > Image (for Simple + Grid)
		$this->register_style_image_controls();

		// Style > Caption (for Simple + Grid)
		$this->register_style_caption_controls();

		// Style > Delimiter (for Simple)
		$this->register_style_delimiter_controls();

		// Style > Counter
		$this->register_style_counter_controls();

		// Style > Dropdown
		$this->register_style_dropdown_controls( '{{WRAPPER}} .trx-wcext-pf-category-select' );

		// Style > Carousel (arrows + dots)
		$this->register_style_carousel_controls();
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
			'behaviour',
			array(
				'label'   => __( 'Behaviour', 'trx-wcext' ),
				'description' => __( '<b>Shop Navigator</b>: On click, the linked Product Grid is filtered via AJAX (no page reload). The selected category is applied as a filter.', 'trx-wcext' )
								. '<br>'
								. __( '<b>Product Grid Filter</b>: On click, the linked Product Grid is always filtered via AJAX in place — the template of the selected category is ignored and the page URL stays unchanged.', 'trx-wcext' )
								. '<br>'
								. __( '<b>Category Links</b>: On click, the visitor is redirected to the selected category page. No AJAX filtering is performed.', 'trx-wcext' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'filter',
				'options' => array(
					'filter'      => __( 'Shop Navigator', 'trx-wcext' ),
					'filter-only' => __( 'Product Grid Filter', 'trx-wcext' ),
					'links'       => __( 'Category Links', 'trx-wcext' ),
				),
			)
		);

		// Which Product Grid this widget filters — lets several grids on the same
		// page be filtered independently
		$this->register_product_grid_id_control(
			array(
				'description' => __( 'Enter the CSS ID of the Product Grid this widget should filter (set it on the grid in Advanced &gt; CSS ID; Elementor’s own element ID works too). Leave empty to filter the first grid on the page.', 'trx-wcext' ),
				'condition'   => array(
					'behaviour' => 'filter-only',
				),
			)
		);

		$this->add_control(
			'display_type',
			array(
				'label'   => __( 'Display Type', 'trx-wcext' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'list',
				'options' => array(
					'list'     => __( 'List', 'trx-wcext' ),
					'dropdown' => __( 'Dropdown', 'trx-wcext' ),
					'simple'   => __( 'Simple', 'trx-wcext' ),
					'grid'     => __( 'Grid', 'trx-wcext' ),
				),
			)
		);

		$this->register_limit_items_in_editor_control();

		$this->register_items_filter_controls();

		$this->add_control(
			'source',
			array(
				'label'   => __( 'Categories Source', 'trx-wcext' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'all',
				'options' => array(
					'all'          => __( 'All categories', 'trx-wcext' ),
					'parent'       => __( 'Only parent categories', 'trx-wcext' ),
					'child'        => __( 'Only child categories', 'trx-wcext' ),
					'custom'       => __( 'Custom selection', 'trx-wcext' ),
					'custom_links' => __( 'Custom Links', 'trx-wcext' ),
				),
			)
		);

		$this->add_control(
			'parent_category',
			array(
				'label'     => __( 'Parent Category', 'trx-wcext' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'current',
				'options'   => $this->get_parent_category_options(),
				'condition' => array(
					'source' => 'child',
				),
			)
		);

		$this->add_control(
			'custom_categories',
			array(
				'label'       => __( 'Select Categories', 'trx-wcext' ),
				'type'        => Controls_Manager::SELECT2,
				'multiple'    => true,
				'options'     => $this->get_product_categories_options(),
				'default'     => array(),
				'condition'   => array(
					'source' => 'custom',
				),
			)
		);

		$this->add_control(
			'orderby',
			array(
				'label'   => __( 'Order By', 'trx-wcext' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'name',
				'options' => array(
					'name'  => __( 'Name', 'trx-wcext' ),
					'count' => __( 'Count', 'trx-wcext' ),
					'id'    => __( 'ID', 'trx-wcext' ),
				),
				'condition'   => array(
					'source!' => array( 'custom', 'custom_links' ),
				),
			)
		);

		$this->add_control(
			'order',
			array(
				'label'   => __( 'Order', 'trx-wcext' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'ASC',
				'options' => array(
					'ASC'  => __( 'ASC', 'trx-wcext' ),
					'DESC' => __( 'DESC', 'trx-wcext' ),
				),
				'condition'   => array(
					'source!' => array( 'custom', 'custom_links' ),
				),
			)
		);

		$this->add_control(
			'hide_empty',
			array(
				'label'        => __( 'Hide Empty Categories', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Yes', 'trx-wcext' ),
				'label_off'    => __( 'No', 'trx-wcext' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array(
					'source!' => 'custom_links',
				),
			)
		);

		$this->add_control(
			'hide_if_no_children',
			array(
				'label'        => __( 'Hide If No Children', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Yes', 'trx-wcext' ),
				'label_off'    => __( 'No', 'trx-wcext' ),
				'return_value' => 'yes',
				'default'      => '',
				'condition'    => array(
					'source' => 'child',
				),
			)
		);

		$this->add_control(
			'hide_on_shop_page',
			array(
				'label'        => __( 'Hide On Shop Page', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Yes', 'trx-wcext' ),
				'label_off'    => __( 'No', 'trx-wcext' ),
				'return_value' => 'yes',
				'default'      => '',
				'condition'    => array(
					'source' => 'child',
					'parent_category' => 'current',
				),
			)
		);

		// --- Custom Links Repeater ---
		$repeater = new Repeater();

		$repeater->add_control(
			'link_image',
			array(
				'label'   => __( 'Image', 'trx-wcext' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => array(
					'url' => '',
				),
			)
		);

		$repeater->add_control(
			'link_title',
			array(
				'label'       => __( 'Title', 'trx-wcext' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'Link', 'trx-wcext' ),
				'label_block' => true,
			)
		);

		$repeater->add_control(
			'link_url',
			array(
				'label'       => __( 'URL', 'trx-wcext' ),
				'type'        => Controls_Manager::URL,
				'default'     => array(
					'url' => '',
				),
				'label_block' => true,
				'options'     => false,
			)
		);

		$this->add_control(
			'custom_links_list',
			array(
				'label'       => __( 'Links', 'trx-wcext' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => array(),
				'title_field' => '{{{ link_title }}}',
				'condition'   => array(
					'source' => 'custom_links',
				),
			)
		);

		$this->end_controls_section();
	}


	/**
	 * Register widget-specific Display Options controls.
	 */
	protected function register_content_display_options_controls() {

		// Content > General
		$this->start_controls_section(
			'section_display_options',
			array(
				'label' => __( 'Display Options', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'show_all_option',
			array(
				'label'        => __( 'Show "All Products"', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Yes', 'trx-wcext' ),
				'label_off'    => __( 'No', 'trx-wcext' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array(
					'source!' => 'custom_links',
				),
			)
		);

		$this->add_control(
			'all_option_label',
			array(
				'label'       => __( '"All Products" Label', 'trx-wcext' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'All Products', 'trx-wcext' ),
				'placeholder' => __( 'All Products', 'trx-wcext' ),
				'condition'   => array(
					'show_all_option' => 'yes',
					'source!'         => 'custom_links',
				),
			)
		);

		$this->add_control(
			'all_option_delimiter',
			array(
				'label'       => __( '"All Products" Delimiter', 'trx-wcext' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'placeholder' => __( 'e.g. / or |', 'trx-wcext' ),
				'condition'   => array(
					'show_all_option' => 'yes',
					'source!'         => 'custom_links',
					'display_type'    => 'simple',
				),
			)
		);

		$this->add_control(
			'all_option_image',
			array(
				'label'     => __( '"All Products" Image', 'trx-wcext' ),
				'type'      => Controls_Manager::MEDIA,
				'default'   => array(
					'url' => '',
				),
				'condition' => array(
					'show_all_option' => 'yes',
					'source!'         => 'custom_links',
					'display_type'    => array( 'simple', 'grid' ),
				),
			)
		);

		$this->add_control(
			'show_parent_option',
			array(
				'label'        => __( 'Show Parent Category', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Yes', 'trx-wcext' ),
				'label_off'    => __( 'No', 'trx-wcext' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array(
					'source' => 'child',
				),
			)
		);

		$this->add_control(
			'parent_category_title',
			array(
				'label'       => __( 'Parent Category Label', 'trx-wcext' ),
				/* translators: %s: the original category name. */
				'description' => __( 'Custom label for the parent category. Use %s to insert the original category name. Leave empty to use the category name.', 'trx-wcext' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'condition'   => array(
					'source'             => 'child',
					'show_parent_option' => 'yes',
				),
			)
		);

		$this->add_control(
			'parent_option_delimiter',
			array(
				'label'       => __( 'Parent Category Delimiter', 'trx-wcext' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'placeholder' => __( 'e.g. / or |', 'trx-wcext' ),
				'condition'   => array(
					'source'             => 'child',
					'show_parent_option' => 'yes',
					'display_type'       => 'simple',
				),
			)
		);

		$this->add_control(
			'show_hierarchy',
			array(
				'label'        => __( 'Show Hierarchy', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Yes', 'trx-wcext' ),
				'label_off'    => __( 'No', 'trx-wcext' ),
				'return_value' => 'yes',
				'default'      => '',
				'condition'    => array(
					'source!'       => array( 'custom', 'custom_links' ),
					'display_type' => array( 'list', 'dropdown' ),
				),
			)
		);

		$this->add_control(
			'collapse_children',
			array(
				'label'        => __( 'Allow Collapse Children', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Yes', 'trx-wcext' ),
				'label_off'    => __( 'No', 'trx-wcext' ),
				'return_value' => 'yes',
				'default'      => '',
				'condition'    => array(
					'show_hierarchy' => 'yes',
					'display_type'   => 'list',
					'source!'        => array( 'custom', 'custom_links' ),
				),
			)
		);

		$this->add_control(
			'collapse_children_initial',
			array(
				'label'        => __( 'Initial State', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Show', 'trx-wcext' ),
				'label_off'    => __( 'Hide', 'trx-wcext' ),
				'return_value' => 'show',
				'default'      => 'show',
				'condition'    => array(
					'show_hierarchy'    => 'yes',
					'display_type'      => 'list',
					'source!'           => array( 'custom', 'custom_links' ),
					'collapse_children' => 'yes',
				),
			)
		);

		$this->add_control(
			'simple_show_image',
			array(
				'label'        => __( 'Show Image', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Yes', 'trx-wcext' ),
				'label_off'    => __( 'No', 'trx-wcext' ),
				'return_value' => 'yes',
				'default'      => '',
				'separator'    => 'before',
				'condition'    => array(
					'display_type' => 'simple',
				),
			)
		);

		$this->add_control(
			'show_title',
			array(
				'label'        => __( 'Show Title', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Yes', 'trx-wcext' ),
				'label_off'    => __( 'No', 'trx-wcext' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array(
					'display_type' => array( 'simple', 'grid' ),
				),
			)
		);

		$this->add_control(
			'title_html_tag',
			array(
				'label'     => __( 'Title HTML Tag', 'trx-wcext' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'div',
				'options'   => Plugin::instance()->utils->get_list_title_tags( '', true ),
				'condition' => array(
					'display_type' => array( 'simple', 'grid' ),
					'show_title'   => 'yes',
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

		// --- Grid display type controls ---

		$this->add_responsive_control(
			'grid_columns',
			array(
				'label'     => __( 'Columns', 'trx-wcext' ),
				'type'      => Controls_Manager::NUMBER,
				'min'       => 1,
				'max'       => 10,
				'default'   => 4,
				'separator' => 'before',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-items-grid' => '--trx-wcext-pf-grid-columns: {{VALUE}};',
				),
				'condition' => array(
					'display_type' => 'grid',
				),
			)
		);

		$this->add_control(
			'grid_caption_position',
			array(
				'label'   => __( 'Caption Position', 'trx-wcext' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'below',
				'options' => array(
					'below' => __( 'Below Image', 'trx-wcext' ),
					'over'  => __( 'Over Image', 'trx-wcext' ),
					'left'  => __( 'Left of Image', 'trx-wcext' ),
					'right' => __( 'Right of Image', 'trx-wcext' ),
				),
				'condition' => array(
					'display_type' => 'grid',
				),
				'separator' => 'before',
			)
		);

		$this->add_control(
			'grid_caption_valign',
			array(
				'label'   => __( 'Caption Vertical Align', 'trx-wcext' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'bottom',
				'options' => array(
					'top'    => __( 'Top', 'trx-wcext' ),
					'center' => __( 'Center', 'trx-wcext' ),
					'bottom' => __( 'Bottom', 'trx-wcext' ),
				),
				'condition' => array(
					'display_type'          => 'grid',
					'grid_caption_position' => array( 'over', 'left', 'right' ),
				),
			)
		);

		$this->add_control(
			'grid_caption_halign',
			array(
				'label'   => __( 'Caption Horizontal Align', 'trx-wcext' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'left',
				'options' => array(
					'left'   => __( 'Left', 'trx-wcext' ),
					'center' => __( 'Center', 'trx-wcext' ),
					'right'  => __( 'Right', 'trx-wcext' ),
				),
				'condition' => array(
					'display_type' => 'grid',
				),
			)
		);

		// --- Shared controls for Simple + Grid ---

		$this->add_control(
			'image_size',
			array(
				'label'   => __( 'Image Size', 'trx-wcext' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'medium',
				'options' => ! $this->is_edit_mode() ? array() : Plugin::instance()->utils->get_list_thumbnail_sizes(),
				'separator' => 'before',
				'conditions' => array(
					'relation' => 'or',
					'terms' => array(
						array(
							'name'     => 'display_type',
							'operator' => '===',
							'value'    => 'grid',
						),
						array(
							'relation' => 'and',
							'terms' => array(
								array(
									'name'     => 'display_type',
									'operator' => '===',
									'value'    => 'simple',
								),
								array(
									'name'     => 'simple_show_image',
									'operator' => '===',
									'value'    => 'yes',
								),
							),
						),
					),
				),
			)
		);

		$this->add_control(
			'image_ratio',
			array(
				'label'   => __( 'Image Aspect Ratio', 'trx-wcext' ),
				'type'    => Controls_Manager::SELECT,
				'default' => '1_1',
				'options' => array(
					'unset' => __( 'Use image original', 'trx-wcext' ),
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
				'prefix_class' => 'trx-wcext-pf-image-aspect-',
				'conditions' => array(
					'relation' => 'or',
					'terms' => array(
						array(
							'name'     => 'display_type',
							'operator' => '===',
							'value'    => 'grid',
						),
						array(
							'relation' => 'and',
							'terms' => array(
								array(
									'name'     => 'display_type',
									'operator' => '===',
									'value'    => 'simple',
								),
								array(
									'name'     => 'simple_show_image',
									'operator' => '===',
									'value'    => 'yes',
								),
							),
						),
					),
				),
			)
		);

		// --- Carousel switcher for Simple + Grid ---

		$this->add_control(
			'carousel',
			array(
				'label'        => __( 'Carousel', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Yes', 'trx-wcext' ),
				'label_off'    => __( 'No', 'trx-wcext' ),
				'return_value' => 'yes',
				'default'      => '',
				'separator'    => 'before',
				'condition'    => array(
					'display_type' => array( 'simple', 'grid' ),
				),
			)
		);

		$this->end_controls_section();
	}


	/**
	 * Register Carousel Options controls.
	 */
	protected function register_content_carousel_options_controls() {

		$this->start_controls_section(
			'section_carousel_options',
			array(
				'label'     => __( 'Carousel Options', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_CONTENT,
				'condition' => array(
					'display_type' => array( 'simple', 'grid' ),
					'carousel'     => 'yes',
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
					'arrows' => 'yes',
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
					'arrows' => 'yes',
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
			array(
				'label'     => __( 'Position', 'trx-wcext' ),
				'type'      => Controls_Manager::SELECT,
				'options'   => array(
					'inside'  => __( 'Inside', 'trx-wcext' ),
					'outside' => __( 'Outside', 'trx-wcext' ),
				),
				'default'   => 'outside',
				'condition' => array(
					'dots' => 'yes',
				),
			)
		);

		$this->add_responsive_control(
			'items_show',
			array(
				'label'              => __( 'Items to Show', 'trx-wcext' ),
				'type'               => Controls_Manager::NUMBER,
				'default'            => 4,
				'tablet_default'     => 3,
				'mobile_default'     => 2,
				'min'                => 1,
				'frontend_available' => true,
				'separator'          => 'before',
			)
		);

		$this->add_responsive_control(
			'items_on_scroll',
			array(
				'label'              => __( 'Items to Scroll', 'trx-wcext' ),
				'type'               => Controls_Manager::NUMBER,
				'default'            => 1,
				'min'                => 1,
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
			'autoplay_slides',
			array(
				'label'     => __( 'Autoplay', 'trx-wcext' ),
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
			'infinite_loop',
			array(
				'label'     => __( 'Infinite Loop', 'trx-wcext' ),
				'type'      => Controls_Manager::SWITCHER,
				'default'   => 'yes',
				'separator' => 'before',
			)
		);

		$this->add_control(
			'speed',
			array(
				'label'   => __( 'Animation Speed', 'trx-wcext' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 500,
			)
		);

		$this->end_controls_section();
	}


	/**
	 * Register shared style controls for filter child items.
	 *
	 * @param string $section_id  Section ID prefix.
	 * @param array $condition    Additional conditions for displaying the section.
	 * @param array $exclude_controls  List of control names to exclude from this section (e.g., 'items_max_height').
	 */
	protected function register_style_child_items_controls() {

		$this->start_controls_section(
			'style_child_items',
			array(
				'label' => __( 'Child Items', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'show_hierarchy' => 'yes',
					'display_type'   => 'list',
					'source!'        => array( 'custom', 'custom_links' ),
				)
			)
		);

		$this->add_responsive_control(
			'child_items_gap',
			array(
				'label'      => __( 'Gap', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 50, 'step' => 1 ),
					'em' => array( 'min' => 0, 'max' => 5, 'step' => 0.1 ),
					'rem' => array( 'min' => 0, 'max' => 5, 'step' => 0.1 ),
				),
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-children' => 'gap: {{SIZE}}{{UNIT}};'
				)
			)
		);

		$this->add_responsive_control(
			'child_items_max_height',
			array(
				'label'      => __( 'Max. Height', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array( 'min' => 50, 'max' => 1000, 'step' => 10 ),
					'vh' => array( 'min' => 5, 'max' => 100, 'step' => 1 )
				),
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-children' => 'max-height: {{SIZE}}{{UNIT}}; overflow-y: auto;'
				),
			)
		);

		$this->add_responsive_control(
			'child_items_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-children' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
				)
			)
		);

		$this->start_controls_tabs( 'child_items_color_tabs' );

		$this->start_controls_tab(
			'child_items_color_normal',
			array( 'label' => __( 'Normal', 'trx-wcext' ) )
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'child_items_typography',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-children .trx-wcext-pf-item-label'
			)
		);

		$this->add_control(
			'child_items_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-children .trx-wcext-pf-item' => 'color: {{VALUE}};'
				)
			)
		);

		$this->add_control(
			'child_items_bg_color',
			array(
				'label'     => __( 'Background', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-children .trx-wcext-pf-item' => 'background-color: {{VALUE}};'
				)
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'      => 'child_items_border',
				'selector'  => '{{WRAPPER}} .trx-wcext-pf-children .trx-wcext-pf-item',
			)
		);

		$this->add_responsive_control(
			'child_items_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'separator' => 'before',
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-children .trx-wcext-pf-item, {{WRAPPER}} .trx-wcext-pf-item-image, {{WRAPPER}} .trx-wcext-pf-item-image-inner' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
				)
			)
		);

		$this->add_responsive_control(
			'child_items_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-children .trx-wcext-pf-item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
				)
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'child_items_color_hover',
			array( 'label' => __( 'Hover', 'trx-wcext' ) )
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'child_items_hover_typography',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-children .trx-wcext-pf-item:hover .trx-wcext-pf-item-label'
			)
		);

		$this->add_control(
			'child_items_hover_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-children .trx-wcext-pf-item:hover' => 'color: {{VALUE}};'
				)
			)
		);

		$this->add_control(
			'child_items_hover_bg_color',
			array(
				'label'     => __( 'Background', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-children .trx-wcext-pf-item:hover' => 'background-color: {{VALUE}};'
				)
			)
		);

		$this->add_control(
			'child_items_hover_border_color',
			array(
				'label'     => __( 'Border', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-children .trx-wcext-pf-item:hover' => 'border-color: {{VALUE}};'
				)
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'child_items_color_active',
			array( 'label' => __( 'Active', 'trx-wcext' ) )
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'child_items_active_typography',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-children .trx-wcext-pf-item.trx-wcext-pf-active .trx-wcext-pf-item-label'
			)
		);

		$this->add_control(
			'child_items_active_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-children .trx-wcext-pf-item.trx-wcext-pf-active' => 'color: {{VALUE}};'
				)
			)
		);

		$this->add_control(
			'child_items_active_bg_color',
			array(
				'label'     => __( 'Background', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-children .trx-wcext-pf-item.trx-wcext-pf-active' => 'background-color: {{VALUE}};'
				)
			)
		);

		$this->add_control(
			'child_items_active_border_color',
			array(
				'label'     => __( 'Border', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-children .trx-wcext-pf-item.trx-wcext-pf-active' => 'border-color: {{VALUE}};'
				)
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}


	/**
	 * Register style controls for the carousel (arrows + dots).
	 */
	protected function register_style_carousel_controls() {

		$this->start_controls_section(
			'section_carousel_style',
			array(
				'label'     => __( 'Carousel', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'display_type' => array( 'simple', 'grid' ),
					'carousel'     => 'yes',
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

		// --- Arrows ---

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
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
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
				'label'       => __( 'Arrows Offset', 'trx-wcext' ),
				'description' => __( 'Distance between the arrows and the dots (applies to the "Around Dots" arrows position).', 'trx-wcext' ),
				'type'        => Controls_Manager::SLIDER,
				'default'     => array( 'unit' => 'px', 'size' => 15 ),
				'size_units'  => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'       => array(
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
				'selectors'   => array(
					'{{WRAPPER}} .trx-wcext-pfc-arrow-prev' => 'margin-right: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .trx-wcext-pfc-arrow-next' => 'margin-left: {{SIZE}}{{UNIT}};',
				),
				'condition'   => array(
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
					'{{WRAPPER}} .trx-wcext-pfc-arrow-next' => 'right: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .trx-wcext-pfc-arrow-prev' => 'left: {{SIZE}}{{UNIT}};',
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
					'{{WRAPPER}}:not(.trx-wcext-slider-arrows-alignment-bottom) .trx-wcext-pfc-arrow-next' => 'top: {{SIZE}}{{UNIT}}; transform: none;',
					'{{WRAPPER}}:not(.trx-wcext-slider-arrows-alignment-bottom) .trx-wcext-pfc-arrow-prev' => 'top: {{SIZE}}{{UNIT}}; transform: none;',
					'{{WRAPPER}}.trx-wcext-slider-arrows-alignment-bottom .trx-wcext-pfc-arrow-next' => 'bottom: {{SIZE}}{{UNIT}}; transform: none;',
					'{{WRAPPER}}.trx-wcext-slider-arrows-alignment-bottom .trx-wcext-pfc-arrow-prev' => 'bottom: {{SIZE}}{{UNIT}}; transform: none;',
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
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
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
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-slider-arrow' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
				'separator'  => 'before',
				'condition'  => array(
					'arrows' => 'yes',
				),
			)
		);

		// --- Dots ---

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
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-swiper-container-wrap .swiper-pagination-bullet' => 'margin-left: {{SIZE}}{{UNIT}}; margin-right: {{SIZE}}{{UNIT}};',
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
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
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
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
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
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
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
				'size_units'         => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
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
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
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
				'description' => __( 'Set a custom width for the dots. If left empty, the width will be equal to the height.', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'range'      => array(
					'px' => array(
						'min'  => 2,
						'max'  => 40,
						'step' => 1,
					),
				),
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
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
	 * Register style controls for the collapse children toggle icon.
	 */
	protected function register_style_collapse_icon_controls() {

		$condition = array(
			'show_hierarchy'    => 'yes',
			'display_type'      => 'list',
			'source!'           => 'custom',
			'collapse_children' => 'yes',
		);

		$selector       = '{{WRAPPER}} .trx-wcext-pf-children-toggle';
		$expanded_base  = '{{WRAPPER}} .trx-wcext-pf-parent:not(.trx-wcext-pf-children-collapsed) > .trx-wcext-pf-item .trx-wcext-pf-children-toggle';
		$collapsed_base = '{{WRAPPER}} .trx-wcext-pf-parent.trx-wcext-pf-children-collapsed > .trx-wcext-pf-item .trx-wcext-pf-children-toggle';
		$hover_base     = '{{WRAPPER}} .trx-wcext-pf-parent.trx-wcext-pf-parent > .trx-wcext-pf-item .trx-wcext-pf-children-toggle';

		$this->start_controls_section(
			'style_collapse_icon',
			array(
				'label'     => __( 'Collapse Icon', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => $condition,
			)
		);

		// Icon pickers
		$this->add_control(
			'collapse_icon_expanded',
			array(
				'label'   => __( 'Expanded Icon', 'trx-wcext' ),
				'type'    => Controls_Manager::ICONS,
				'default' => array(
					'value'   => '',
					'library' => '',
				),
				'description' => __( 'Leave empty to use the default +/− icon.', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'collapse_icon_collapsed',
			array(
				'label'   => __( 'Collapsed Icon', 'trx-wcext' ),
				'type'    => Controls_Manager::ICONS,
				'default' => array(
					'value'   => '',
					'library' => '',
				),
				'description' => __( 'Leave empty to use the default +/− icon.', 'trx-wcext' ),
			)
		);

		// Icon size
		$this->add_responsive_control(
			'collapse_icon_size',
			array(
				'label'      => __( 'Icon Size', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array( 'min' => 4, 'max' => 40 ),
					'em' => array( 'min' => 0.3, 'max' => 3, 'step' => 0.1 ),
					'rem' => array( 'min' => 0.3, 'max' => 3, 'step' => 0.1 ),
				),
				'selectors' => array(
					$selector         => 'font-size: {{SIZE}}{{UNIT}};',
					// $selector . ' i'  => 'font-size: {{SIZE}}{{UNIT}};',
					// $selector . ' svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				),
				'separator' => 'before',
			)
		);

			$this->add_control(
				'collapse_icon_position',
				array(
					'label'        => __( 'Position', 'trx-wcext' ),
					'type'         => Controls_Manager::SELECT,
					'options'      => array(
						'before' => __( 'Before Counter', 'trx-wcext' ),
						'after'  => __( 'After Counter', 'trx-wcext' ),
					),
					'default'      => 'after',
					'condition' => array(
						'show_count' => 'yes',
					),
					'prefix_class' => 'trx-wcext-pf-collapse-icon-'
				)
			);

		// --- Tabs: Expanded / Collapsed / Hover ---
		$this->start_controls_tabs( 'collapse_icon_tabs' );

		// Expanded tab
		$this->start_controls_tab(
			'collapse_icon_tab_expanded',
			array( 'label' => __( 'Expanded', 'trx-wcext' ) )
		);

		$this->add_control(
			'collapse_icon_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					$expanded_base => 'color: {{VALUE}};',
					$expanded_base . ' svg' => 'fill: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'collapse_icon_bg',
			array(
				'label'     => __( 'Background', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					$expanded_base => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'collapse_icon_border',
				'selector' => $expanded_base,
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'collapse_icon_shadow',
				'selector' => $expanded_base,
			)
		);

		$this->end_controls_tab();

		// Collapsed tab
		$this->start_controls_tab(
			'collapse_icon_tab_collapsed',
			array( 'label' => __( 'Collapsed', 'trx-wcext' ) )
		);

		$this->add_control(
			'collapse_icon_color_collapsed',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					$collapsed_base => 'color: {{VALUE}};',
					$collapsed_base . ' svg' => 'fill: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'collapse_icon_bg_collapsed',
			array(
				'label'     => __( 'Background', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					$collapsed_base => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'collapse_icon_border_collapsed',
				'selector' => $collapsed_base,
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'collapse_icon_shadow_collapsed',
				'selector' => $collapsed_base,
			)
		);

		$this->end_controls_tab();

		// Hover tab
		$this->start_controls_tab(
			'collapse_icon_tab_hover',
			array( 'label' => __( 'Hover', 'trx-wcext' ) )
		);

		$this->add_control(
			'collapse_icon_color_hover',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					$hover_base . ':hover' => 'color: {{VALUE}};',
					$hover_base . ':hover svg' => 'fill: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'collapse_icon_bg_hover',
			array(
				'label'     => __( 'Background', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					$hover_base . ':hover' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'collapse_icon_border_hover',
				'selector' => $hover_base . ':hover',
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'collapse_icon_shadow_hover',
				'selector' => $hover_base . ':hover',
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		// Border radius (shared across all states)
		$this->add_responsive_control(
			'collapse_icon_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					$selector => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
				'separator' => 'before',
			)
		);

		// Padding
		$this->add_responsive_control(
			'collapse_icon_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					$selector => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		// Margin
		$this->add_responsive_control(
			'collapse_icon_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					$selector => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}


	/**
	 * Register style controls for the category image block (Simple + Grid display types).
	 */
	protected function register_style_image_controls() {

		$this->start_controls_section(
			'style_image',
			array(
				'label'      => __( 'Image', 'trx-wcext' ),
				'tab'        => Controls_Manager::TAB_STYLE,
				'conditions' => array(
					'relation' => 'or',
					'terms' => array(
						array(
							'name'     => 'display_type',
							'operator' => '===',
							'value'    => 'grid',
						),
						array(
							'relation' => 'and',
							'terms' => array(
								array(
									'name'     => 'display_type',
									'operator' => '===',
									'value'    => 'simple',
								),
								array(
									'name'     => 'simple_show_image',
									'operator' => '===',
									'value'    => 'yes',
								),
							),
						),
					),
				),
			)
		);

		$this->add_responsive_control(
			'simple_image_size',
			array(
				'label'      => __( 'Image Size', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array( 'min' => 10, 'max' => 200, 'step' => 1 ),
					'em' => array( 'min' => 1, 'max' => 15, 'step' => 0.1 ),
					'rem' => array( 'min' => 1, 'max' => 15, 'step' => 0.1 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-items-simple .trx-wcext-pf-item-image' => 'width: {{SIZE}}{{UNIT}};',
				),
				'condition'  => array(
					'display_type'      => 'simple',
					'simple_show_image' => 'yes',
				),
			)
		);

		$this->add_responsive_control(
			'simple_image_gap',
			array(
				'label'      => __( 'Image Gap', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 100, 'step' => 1 ),
					'em' => array( 'min' => 0, 'max' => 5, 'step' => 0.1 ),
					'rem' => array( 'min' => 0, 'max' => 5, 'step' => 0.1 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-items-simple .trx-wcext-pf-item' => 'gap: {{SIZE}}{{UNIT}};',
				),
				'condition'  => array(
					'display_type'      => 'simple',
					'simple_show_image' => 'yes',
				),
			)
		);

		$this->add_responsive_control(
			'grid_image_size',
			array(
				'label'      => __( 'Image Size', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array( 'min' => 10, 'max' => 200, 'step' => 1 ),
					'em' => array( 'min' => 1, 'max' => 15, 'step' => 0.1 ),
					'rem' => array( 'min' => 1, 'max' => 15, 'step' => 0.1 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-items-grid .trx-wcext-pf-item-image' => 'flex-basis: {{SIZE}}{{UNIT}};',
				),
				'condition'  => array(
					'display_type'      => 'grid',
					'grid_caption_position' => array( 'left', 'right' )
				),
			)
		);

		$this->add_responsive_control(
			'grid_image_gap',
			array(
				'label'      => __( 'Image Gap', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 100, 'step' => 1 ),
					'em' => array( 'min' => 0, 'max' => 5, 'step' => 0.1 ),
					'rem' => array( 'min' => 0, 'max' => 5, 'step' => 0.1 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-items-grid .trx-wcext-pf-item' => 'gap: {{SIZE}}{{UNIT}};',
				),
				'condition'  => array(
					'display_type'      => 'grid',
					'grid_caption_position' => array( 'left', 'right', 'below' )
				),
			)
		);

		$this->start_controls_tabs( 'items_image_tabs' );

		$this->start_controls_tab(
			'items_image_normal',
			array( 'label' => __( 'Normal', 'trx-wcext' ) )
		);

		$this->add_control(
			'image_bg_color',
			array(
				'label'     => __( 'Background', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-item-image' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'image_border',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-item-image',
			)
		);

		$this->add_responsive_control(
			'image_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-item-image, {{WRAPPER}} .trx-wcext-pf-item-image-inner' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'image_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-item-image',
			)
		);

		$this->add_responsive_control(
			'image_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-item-image' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'image_opacity',
			array(
				'label'      => __( 'Opacity', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 1, 'step' => 0.01 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-item-image' => 'opacity: {{SIZE}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'items_image_hover',
			array( 'label' => __( 'Hover', 'trx-wcext' ) )
		);

		$this->add_control(
			'image_bg_color_hover',
			array(
				'label'     => __( 'Background', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-item:hover .trx-wcext-pf-item-image' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'image_border_hover',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-item:hover .trx-wcext-pf-item-image',
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'image_shadow_hover',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-item:hover .trx-wcext-pf-item-image',
			)
		);

		$this->add_responsive_control(
			'image_opacity_hover',
			array(
				'label'      => __( 'Opacity', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 1, 'step' => 0.01 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-item:hover .trx-wcext-pf-item-image' => 'opacity: {{SIZE}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'items_image_active',
			array( 'label' => __( 'Active', 'trx-wcext' ) )
		);

		$this->add_control(
			'image_bg_color_active',
			array(
				'label'     => __( 'Background', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-item.trx-wcext-pf-active .trx-wcext-pf-item-image' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'image_border_active',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-item.trx-wcext-pf-active .trx-wcext-pf-item-image',
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'image_shadow_active',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-item.trx-wcext-pf-active .trx-wcext-pf-item-image',
			)
		);

		$this->add_responsive_control(
			'image_opacity_active',
			array(
				'label'      => __( 'Opacity', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 1, 'step' => 0.01 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-pf-item.trx-wcext-pf-active .trx-wcext-pf-item-image' => 'opacity: {{SIZE}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}


	/**
	 * Register style controls for the caption block (Simple + Grid display types).
	 */
	protected function register_style_caption_controls() {

		$selector       = '{{WRAPPER}} .trx-wcext-pf-items .trx-wcext-pf-item-caption';
		$label_selector = '{{WRAPPER}} .trx-wcext-pf-items .trx-wcext-pf-item-caption .trx-wcext-pf-item-label';
		$count_selector = '{{WRAPPER}} .trx-wcext-pf-items .trx-wcext-pf-item-caption .trx-wcext-pf-count';

		$this->start_controls_section(
			'style_caption',
			array(
				'label'     => __( 'Caption', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'display_type' => array( 'simple', 'grid' ),
				),
			)
		);

		$this->add_responsive_control(
			'caption_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					$selector => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'caption_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					$selector => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'caption_valign',
			array(
				'label'   => __( 'Inner Alignment', 'trx-wcext' ),
				'type'    => Controls_Manager::SELECT,
				'default' => '',
				'options' => array(
					''         => __( 'Default', 'trx-wcext' ),
					'flex-start' => __( 'Top', 'trx-wcext' ),
					'center'     => __( 'Center', 'trx-wcext' ),
					'flex-end'   => __( 'Bottom', 'trx-wcext' ),
					'baseline'   => __( 'Baseline', 'trx-wcext' ),
				),
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-items .trx-wcext-pf-item-caption' => 'align-items: {{VALUE}};',
				),
				'conditions' => array(
					'relation' => 'or',
					'terms' => array(
						array(
							'name'     => 'display_type',
							'operator' => '===',
							'value'    => 'list',
						),
						array(
							'relation' => 'and',
							'terms' => array(
								array(
									'name'     => 'display_type',
									'operator' => 'in',
									'value'    => array( 'simple', 'grid' ),
								),
								array(
									'name'     => 'counter_position',
									'operator' => '===',
									'value'    => 'inline',
								),
							),
						),
					),
				)
			)
		);

		$this->add_control(
			'caption_halign',
			array(
				'label'   => __( 'Inner Alignment', 'trx-wcext' ),
				'type'    => Controls_Manager::SELECT,
				'default' => '',
				'options' => array(
					''         => __( 'Default', 'trx-wcext' ),
					'flex-start' => __( 'Left', 'trx-wcext' ),
					'center'     => __( 'Center', 'trx-wcext' ),
					'flex-end'   => __( 'Right', 'trx-wcext' ),
				),
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-items .trx-wcext-pf-item-caption' => 'align-items: {{VALUE}};',
				),
				'condition' => array(
					'display_type' => array( 'simple', 'grid' ),
					'counter_position' => 'block',
				)
			)
		);

		$this->add_responsive_control(
			'caption_gap',
			array(
				'label'      => __( 'Gap', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 40, 'step' => 1 ),
					'em' => array( 'min' => 0, 'max' => 3, 'step' => 0.1 ),
					'rem' => array( 'min' => 0, 'max' => 3, 'step' => 0.1 ),
				),
				'selectors'  => array(
					$selector => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->start_controls_tabs( 'caption_tabs' );

		$this->start_controls_tab(
			'caption_tab_normal',
			array( 'label' => __( 'Normal', 'trx-wcext' ) )
		);

		// --- Caption block styling ---

		$this->add_control(
			'caption_heading_block',
			array(
				'label' => __( 'Caption Block', 'trx-wcext' ),
				'type'  => Controls_Manager::HEADING,
			)
		);

		$this->add_control(
			'caption_bg_color',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					$selector => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'caption_border',
				'selector' => $selector,
			)
		);

		$this->add_responsive_control(
			'caption_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					$selector => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'caption_shadow',
				'selector' => $selector,
			)
		);

		// --- Title styling ---

		$this->add_control(
			'caption_heading_title',
			array(
				'label'     => __( 'Title', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'caption_title_typography',
				'selector' => $label_selector,
			)
		);

		$this->add_control(
			'caption_title_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					$selector => 'color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'caption_tab_hover',
			array( 'label' => __( 'Hover', 'trx-wcext' ) )
		);

		$this->add_control(
			'caption_bg_color_hover',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-item:hover .trx-wcext-pf-item-caption' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'caption_border_color_hover',
			array(
				'label'     => __( 'Border Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-item:hover .trx-wcext-pf-item-caption' => 'border-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'caption_shadow_hover',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-item:hover .trx-wcext-pf-item-caption',
			)
		);

		$this->add_control(
			'caption_title_hover_color',
			array(
				'label'     => __( 'Title Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-item:hover .trx-wcext-pf-item-caption' => 'color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'caption_tab_active',
			array( 'label' => __( 'Active', 'trx-wcext' ) )
		);

		$this->add_control(
			'caption_bg_color_active',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-item.trx-wcext-pf-active .trx-wcext-pf-item-caption' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'caption_border_color_active',
			array(
				'label'     => __( 'Border Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-item.trx-wcext-pf-active .trx-wcext-pf-item-caption' => 'border-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'caption_shadow_active',
				'selector' => '{{WRAPPER}} .trx-wcext-pf-item.trx-wcext-pf-active .trx-wcext-pf-item-caption',
			)
		);

		$this->add_control(
			'caption_title_active_color',
			array(
				'label'     => __( 'Title Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-pf-item.trx-wcext-pf-active .trx-wcext-pf-item-caption' => 'color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}


	/**
	 * Register style controls for the delimiter blocks (Simple display type).
	 */
	protected function register_style_delimiter_controls() {

		$selector = '{{WRAPPER}} .trx-wcext-pf-delimiter';

		$this->start_controls_section(
			'style_delimiter',
			array(
				'label'     => __( 'Delimiter', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'display_type' => 'simple',
				),
			)
		);

		$this->add_responsive_control(
			'delimiter_size',
			array(
				'label'      => __( 'Size', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 100, 'step' => 1 ),
					'em' => array( 'min' => 0, 'max' => 10, 'step' => 0.1 ),
					'rem' => array( 'min' => 0, 'max' => 10, 'step' => 0.1 ),
				),
				'selectors'  => array(
					$selector => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}}; line-height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'delimiter_typography',
				'selector' => $selector,
			)
		);

		$this->add_control(
			'delimiter_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					$selector => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'delimiter_bg_color',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					$selector => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'delimiter_border',
				'selector' => $selector,
			)
		);

		$this->add_responsive_control(
			'delimiter_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					$selector => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'delimiter_shadow',
				'selector' => $selector,
			)
		);

		$this->add_responsive_control(
			'delimiter_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					$selector => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'delimiter_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					$selector => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}


	/**
	 * Get product categories for the Select2 control.
	 *
	 * @return array  Slug => Name.
	 */
	private function get_product_categories_options() {
		$options = array();

		$terms = get_terms( array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => false,
			'orderby'    => 'name',
			'order'      => 'ASC',
		) );

		if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
			foreach ( $terms as $term ) {
				$options[ $term->slug ] = $term->name;
			}
		}

		return $options;
	}


	/**
	 * Get parent category options for the "Parent Category" control.
	 * Includes "All Categories", "Current Category", and a hierarchical list of categories.
	 *
	 * @return array  Options for the select control.
	 */
	private function get_parent_category_options() {
		return Plugin::instance()->utils->array_merge(
					array(
						'all'     => __( '— All Categories —', 'trx-wcext' ),
						'current' => __( '— Current Category —', 'trx-wcext' ),
					),
					Plugin::instance()->utils->get_list_terms( array( 'taxonomy' => 'product_cat', 'hierarchical' => true ) )
				);
	}


	/**
	 * Create a fake WP_Term-like object representing the Shop page.
	 *
	 * @return object  Object with term_id=0, slug='', name='Shop'.
	 */
	private function get_shop_term() {
		$shop_term = new \stdClass();
		$shop_term->term_id  = 0;
		$shop_term->slug     = '';
		$shop_term->name     = __( 'Shop', 'trx-wcext' );
		$shop_term->parent   = 0;
		$shop_term->count    = $this->get_total_product_count();
		$shop_term->taxonomy = 'product_cat';
		return $shop_term;
	}


	/**
	 * Get categories to display based on widget settings.
	 *
	 * @param array  $settings             Widget settings.
	 * @param string $ajax_category_slug   Selected category slug from AJAX request (optional).
	 * @return array  Array of WP_Term objects.
	 */
	public function get_product_categories( $settings, $ajax_category_slug = '' ) {

		$source = ! empty( $settings['source'] ) ? $settings['source'] : 'all';

		// Custom Links — build fake term-like objects from repeater data
		if ( 'custom_links' === $source ) {
			return $this->build_custom_link_terms( $settings );
		}

		$args = array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => ! empty( $settings['hide_empty'] ) && 'yes' === $settings['hide_empty'],
			'orderby'    => ! empty( $settings['orderby'] ) ? $settings['orderby'] : 'name',
			'order'      => ! empty( $settings['order'] ) ? $settings['order'] : 'ASC',
		);

		$add_term = null;

		if ( 'parent' === $source ) {
			$args['parent'] = 0;
		} elseif ( 'child' === $source ) {
			$parent_cat = ! empty( $settings['parent_category'] ) ? $settings['parent_category'] : 'current';

			// Determine the "current" category term — from AJAX parameter or from the page context
			$current_term = null;
			if ( 'current' === $parent_cat ) {
				if ( $ajax_category_slug ) {
					$current_term = get_term_by( 'slug', $ajax_category_slug, 'product_cat' );
				} elseif ( is_product_category() ) {
					$current_term = get_queried_object();
				}
				if ( ! $current_term || empty( $current_term->term_id ) ) {
					$parent_cat = 'all';
				}
			}

			if ( 'current' === $parent_cat && $current_term ) {
				// Check if the current category has child categories
				$children = get_terms( array(
					'taxonomy'   => 'product_cat',
					'child_of'   => $current_term->term_id,
					'hide_empty' => $args['hide_empty'],
					'number'     => 1,
				) );
				if ( ! empty( $children ) && ! is_wp_error( $children ) ) {
					// Current category has children — show them
					$args['child_of'] = $current_term->term_id;
					if ( ! empty( $settings['show_parent_option'] ) ) {
						$add_term = $current_term;
					}
				} elseif ( $current_term->parent > 0 ) {
					// No children — fall back to sibling categories (children of the parent)
					$args['child_of'] = $current_term->parent;
					if ( ! empty( $settings['show_parent_option'] ) ) {
						$add_term = get_term( $current_term->parent, 'product_cat' );
					}
				} else {
					// No children and parent is 0 — show top-level categories with Shop as parent
					if ( empty( $settings['hide_if_no_children'] ) ) {
						if ( ! empty( $settings['show_parent_option'] ) ) {
							$add_term = $this->get_shop_term();
						}
					} else {
						$args['child_of'] = $current_term->term_id;
					}
				}
			} elseif ( 'all' !== $parent_cat ) {
				// A specific category is selected as parent — show its children
				$parent_term_id = intval( $parent_cat );
				if ( $parent_term_id > 0 ) {
					$args['child_of'] = $parent_term_id;
					if ( ! empty( $settings['show_parent_option'] ) ) {
						$add_term = get_term( $parent_term_id, 'product_cat' );
					}
				}
			}
			// 'all' — show only top-level categories (first level)
			if ( ! isset( $args['child_of'] ) ) {
				$args['parent'] = 0;
				// Show Shop page as parent for top-level categories
				if ( is_null( $add_term ) && ! empty( $settings['show_parent_option'] ) ) {
					$add_term = $this->get_shop_term();
				}
			}
		} elseif ( 'custom' === $source && ! empty( $settings['custom_categories'] ) ) {
			$args['slug']       = $settings['custom_categories'];
			$args['hide_empty'] = false;
		}

		if ( 'child' === $source && ! empty( $settings['hide_on_shop_page'] ) && $settings['parent_category'] == 'current' && ( isset( $args['parent'] ) && $args['parent'] == 0 || is_shop() ) ) {
			return array();
		}

		$terms = get_terms( $args );

		if ( is_wp_error( $terms ) ) {
			return array();
		}

		if ( ! is_null( $add_term ) && ! is_wp_error( $add_term ) ) {
			if ( 'child' === $source && ! empty( $settings['parent_category_title'] ) ) {
				$custom_title = $settings['parent_category_title'];
				$add_term->name = false !== strpos( $custom_title, '%s' )
					? sprintf( $custom_title, $add_term->name )
					: $custom_title;
			}
			$add_term->is_parent_option = true;
			$terms = array_merge( array( $add_term ), $terms );
		}

		return $terms;
	}


	/**
	 * Render the category items for AJAX response.
	 *
	 * Returns HTML of the category items (list/dropdown/simple/grid) for the given selected category.
	 * Used when the category filter widget needs to update its items via AJAX.
	 *
	 * @param string     $selected_category  The currently selected category slug.
	 * @param array|null $filter_counts      Counts from the shared counting pipeline, as computed
	 *                                       for the grid this response belongs to. They already
	 *                                       carry the request's whole filter context (active
	 *                                       filters + the archive the grid lives on), so a slug
	 *                                       missing from them has zero products — exactly like on
	 *                                       the initial render. Null falls back to the cached
	 *                                       global counts.
	 * @return string  HTML of the category items, or empty string if not applicable.
	 */
	public function render_ajax_content( $selected_category, $filter_counts = null ) {
		$settings = $this->get_settings_for_display();

		$source = ! empty( $settings['source'] ) ? $settings['source'] : 'all';
		$parent_cat_setting = ! empty( $settings['parent_category'] ) ? $settings['parent_category'] : 'current';

		// Only applicable for "child" source with "current" parent
		if ( 'child' !== $source || 'current' !== $parent_cat_setting ) {
			return '';
		}

		$this->rendered_categories = array();

		$categories = $this->get_product_categories( $settings, $selected_category );

		$display_type = ! empty( $settings['display_type'] ) ? $settings['display_type'] : 'list';
		$show_count   = ! empty( $settings['show_count'] ) && 'yes' === $settings['show_count'];
		$show_all     = ! empty( $settings['show_all_option'] ) && 'yes' === $settings['show_all_option'];
		$all_label    = ! empty( $settings['all_option_label'] ) ? $settings['all_option_label'] : __( 'All Products', 'trx-wcext' );

		$current_category = $selected_category;

		$total_count = 0;
		if ( $show_count ) {
			if ( is_array( $filter_counts ) ) {
				$counts      = ! empty( $filter_counts['categories'] ) ? $filter_counts['categories'] : array();
				$total_count = isset( $filter_counts['total_count'] ) ? (int) $filter_counts['total_count'] : 0;
			} else {
				$counts      = $this->calculate_category_counts( $categories );
				$total_count = $this->get_total_product_count();
			}
			foreach ( $categories as $term ) {
				if ( ! empty( $term->term_id ) ) {
					$term->count = isset( $counts[ $term->slug ] ) ? $counts[ $term->slug ] : 0;
				}
			}
			// "Hide Empty Categories": mark zero-count items so they are re-rendered hidden,
			// matching what the initial render does.
			$this->mark_terms_hide_if_empty( $categories, $settings );
		}

		if ( $show_all ) {
			array_unshift( $categories, (object) array( 'term_id' => 0, 'parent' => 0, 'taxonomy' => 'product_cat', 'slug' => '', 'name' => $all_label, 'count' => $total_count, 'is_all_option' => true, 'custom_image_id' => $this->get_all_option_image_id( $settings ) ) );
		}

		$show_hierarchy    = ! empty( $settings['show_hierarchy'] ) && 'yes' === $settings['show_hierarchy'];
		$collapse_children = $show_hierarchy && ! empty( $settings['collapse_children'] ) && 'yes' === $settings['collapse_children'];
		$collapse_initial  = $collapse_children && ! empty( $settings['collapse_children_initial'] ) && 'show' === $settings['collapse_children_initial'] ? 'show' : 'hide';

		ob_start();

		if ( 'list' === $display_type ) {
			$this->render_list( $categories, $show_count, $show_hierarchy, $current_category, $collapse_children, $collapse_initial );
		} elseif ( 'dropdown' === $display_type ) {
			$this->render_dropdown( $categories, $show_count, $show_hierarchy, $current_category );
		} elseif ( 'simple' === $display_type ) {
			$this->render_simple( $categories, $show_count, $current_category, $settings );
		} elseif ( 'grid' === $display_type ) {
			$this->render_grid( $categories, $show_count, $current_category, $settings );
		}

		return ob_get_clean();
	}


	/**
	 * Render the widget output.
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();

		do_action( 'trx_wcext_action/load_scripts', 'product-filter-category' );

		// Enqueue Swiper when carousel is enabled
		if ( $this->is_carousel( $settings ) ) {
			wp_enqueue_style( 'swiper' );
			wp_enqueue_script( 'swiper' );
		}

		$source       = ! empty( $settings['source'] ) ? $settings['source'] : 'all';
		$categories   = $this->get_product_categories( $settings );
		$categories   = $this->apply_editor_items_limit( $categories, $settings );
		if ( empty( $categories ) ) {
			$this->add_render_attribute( '_wrapper', 'class', 'trx-wcext-hidden' );
		}

		$display_type = ! empty( $settings['display_type'] ) ? $settings['display_type'] : 'list';
		$show_count   = ! empty( $settings['show_count'] ) && 'yes' === $settings['show_count'];
		$is_custom_links = 'custom_links' === $source;

		// Calculate accurate product counts per category (excluding hidden products)
		// Skip for custom_links — counts are already calculated in build_custom_link_terms()
		$total_count = 0;
		if ( $show_count && ! $is_custom_links ) {
			// When the request carries a filter context (category archive and/or
			// pf_* params), use the shared AJAX counting pipeline so the initial
			// render matches the AJAX updates; otherwise use cached global counts.
			$filter_counts = $this->get_request_filter_counts();
			if ( null !== $filter_counts ) {
				$counts      = ! empty( $filter_counts['categories'] ) ? $filter_counts['categories'] : array();
				$total_count = isset( $filter_counts['total_count'] ) ? $filter_counts['total_count'] : 0;
			} else {
				$counts      = $this->calculate_category_counts( $categories );
				$total_count = $this->get_total_product_count();
			}
			foreach ( $categories as $term ) {
				if ( ! empty( $term->term_id ) ) {
					$term->count = isset( $counts[ $term->slug ] ) ? $counts[ $term->slug ] : 0;
				}
			}
			// "Hide Empty Categories": render zero-count items hidden (they stay in
			// the DOM so a later AJAX counts update can reveal them again).
			$this->mark_terms_hide_if_empty( $categories, $settings );
		}

		// Detect the current category from the page context
		$current_category = '';
		if ( $is_custom_links ) {
			// For custom links, match by comparing the current page URL with each link URL
			$current_url = $this->get_current_page_url();
			foreach ( $categories as $term ) {
				if ( ! empty( $term->custom_link_url ) && $this->urls_match( $current_url, $term->custom_link_url ) ) {
					$current_category = $term->slug;
					break;
				}
			}
		} elseif ( is_product_category() ) {
			$queried = get_queried_object();
			if ( $queried && ! empty( $queried->slug ) ) {
				$current_category = $queried->slug;
			}
		}

		// When showing only parent categories and the current category is a descendant,
		// highlight the top-level ancestor instead
		$active_category = $current_category;
		if ( $active_category && 'parent' === $source ) {
			$category_slugs = wp_list_pluck( $categories, 'slug' );
			if ( ! in_array( $active_category, $category_slugs, true ) ) {
				$current_term = get_term_by( 'slug', $active_category, 'product_cat' );
				if ( $current_term && ! is_wp_error( $current_term ) ) {
					$ancestors = get_ancestors( $current_term->term_id, 'product_cat', 'taxonomy' );
					// Ancestors are ordered from immediate parent to root — the last one is the top-level
					if ( ! empty( $ancestors ) ) {
						$root_id   = end( $ancestors );
						$root_term = get_term( $root_id, 'product_cat' );
						if ( $root_term && ! is_wp_error( $root_term ) ) {
							$active_category = $root_term->slug;
						}
					}
				}
			}
		}

		$extra_data = array();

		// Expose the click behaviour so JS can decide between AJAX filtering and direct navigation
		// ('filter' is the JS default and needs no attribute)
		$behaviour = ! empty( $settings['behaviour'] ) ? $settings['behaviour'] : 'filter';
		if ( in_array( $behaviour, array( 'links', 'filter-only' ), true ) ) {
			$extra_data['trx-wcext-behaviour'] = $behaviour;
		}

		// The grid binding is offered for in-place filtering only
		if ( 'filter-only' === $behaviour ) {
			$extra_data = array_merge( $extra_data, $this->get_product_grid_id_data( $settings ) );
		}

		// Only set data attribute for real categories — custom link slugs must not
		// leak into the JS filter controller (it would break other category widgets)
		if ( $current_category && ! $is_custom_links ) {
			$extra_data['trx-wcext-current-category'] = $current_category;
		}

		// Build a descendant-to-parent map so JS can resolve any child slug
		// to the displayed parent category for highlighting
		if ( 'parent' === $source && ! $is_custom_links ) {
			$descendant_map = array();
			$displayed_slugs = array();
			foreach ( $categories as $term ) {
				if ( ! empty( $term->term_id ) ) {
					$displayed_slugs[ (int) $term->term_id ] = $term->slug;
				}
			}
			if ( ! empty( $displayed_slugs ) ) {
				// One query for all categories instead of get_term() per descendant:
				// walk each term's parent chain up to the nearest displayed category.
				$all_terms = get_terms( array(
					'taxonomy'   => 'product_cat',
					'hide_empty' => false,
				) );
				if ( ! is_wp_error( $all_terms ) && ! empty( $all_terms ) ) {
					$parent_ids = array();
					$term_slugs = array();
					foreach ( $all_terms as $t ) {
						$parent_ids[ (int) $t->term_id ] = (int) $t->parent;
						$term_slugs[ (int) $t->term_id ] = $t->slug;
					}
					foreach ( $term_slugs as $tid => $slug ) {
						if ( isset( $displayed_slugs[ $tid ] ) ) {
							continue;
						}
						$p = isset( $parent_ids[ $tid ] ) ? $parent_ids[ $tid ] : 0;
						while ( $p > 0 ) {
							if ( isset( $displayed_slugs[ $p ] ) ) {
								$descendant_map[ $slug ] = $displayed_slugs[ $p ];
								break;
							}
							$p = isset( $parent_ids[ $p ] ) ? $parent_ids[ $p ] : 0;
						}
					}
				}
			}
			if ( ! empty( $descendant_map ) ) {
				$extra_data['trx-wcext-descendant-map'] = wp_json_encode( $descendant_map );
			}
		}

		$show_all  = ! $is_custom_links && ! empty( $settings['show_all_option'] ) && 'yes' === $settings['show_all_option'];
		$all_label = ! empty( $settings['all_option_label'] ) ? $settings['all_option_label'] : __( 'All Products', 'trx-wcext' );

		if ( $show_all ) {
			array_unshift( $categories, (object) array( 'term_id' => 0, 'parent' => 0, 'taxonomy' => 'product_cat', 'slug' => '', 'name' => $all_label, 'count' => $total_count, 'is_all_option' => true, 'custom_image_id' => $this->get_all_option_image_id( $settings ) ) );
		}

		$this->render_filter_wrapper_start( $settings, $extra_data );

		$this->render_widget_title( $settings );

		$this->render_widget_items_filter( $settings, count( $categories ) );

		$show_hierarchy = ! empty( $settings['show_hierarchy'] ) && 'yes' === $settings['show_hierarchy'] && 'custom' !== $settings['source'];
		$collapse_children = $show_hierarchy && ! empty( $settings['collapse_children'] ) && 'yes' === $settings['collapse_children'];
		$collapse_initial  = $collapse_children && ! empty( $settings['collapse_children_initial'] ) && 'show' === $settings['collapse_children_initial'] ? 'show' : 'hide';
		if ( 'list' === $display_type ) {
			$this->render_list( $categories, $show_count, $show_hierarchy, $active_category, $collapse_children, $collapse_initial );
		} elseif ( 'dropdown' === $display_type ) {
			$this->render_dropdown( $categories, $show_count, $show_hierarchy, $active_category );
		} elseif ( 'simple' === $display_type ) {
			$this->render_simple( $categories, $show_count, $active_category, $settings );
		} elseif ( 'grid' === $display_type ) {
			$this->render_grid( $categories, $show_count, $active_category, $settings );
		}

		$this->render_filter_wrapper_end();
	}


	/**
	 * Render category list.
	 *
	 * @param array $categories     Array of WP_Term objects.
	 * @param bool  $show_count     Whether to show product count.
	 * @param bool  $show_all       Whether to show "All" option.
	 * @param bool  $show_hierarchy Whether to show child categories nested.
	 */
	private function render_list( $categories, $show_count, $show_hierarchy, $current_category = '', $collapse_children = false, $collapse_initial = 'show' ) {
		echo '<div class="trx-wcext-pf-items">';

		if ( $show_hierarchy ) {
			// Pre-compute ancestor IDs of the active category so parents containing it stay expanded on initial load
			$active_ancestors = ( $collapse_children && 'hide' === $collapse_initial )
				? $this->get_active_ancestor_ids( $categories, $current_category )
				: array();
			$this->render_hierarchical_list( $categories, $show_count, 0, $current_category, $collapse_children, $collapse_initial, $active_ancestors );
			// Check for any categories that were not rendered (e.g. due to missing parents) and render them as top-level items
			foreach ( $categories as $term ) {
				if ( ! in_array( $term->term_id, $this->rendered_categories ) ) {
					$this->render_hierarchical_list( $categories, $show_count, $term->parent, $current_category, $collapse_children, $collapse_initial, $active_ancestors );
				}
			}
		} else {
			foreach ( $categories as $term ) {
				$this->render_list_item( $term, $show_count, $current_category );
			}
		}

		echo '</div>';
	}


	/**
	 * Build a lookup of term IDs that are ancestors of the active category within $categories.
	 *
	 * @param array  $categories       Array of WP_Term-like objects with term_id and parent.
	 * @param string $current_category Active category slug.
	 * @return array  Associative array term_id => true.
	 */
	private function get_active_ancestor_ids( $categories, $current_category ) {
		if ( empty( $current_category ) || empty( $categories ) ) {
			return array();
		}

		$by_id       = array();
		$active_term = null;
		foreach ( $categories as $term ) {
			if ( empty( $term->term_id ) ) {
				continue;
			}
			$by_id[ (int) $term->term_id ] = $term;
			if ( $term->slug === $current_category ) {
				$active_term = $term;
			}
		}

		if ( null === $active_term ) {
			return array();
		}

		$ancestors = array();
		$parent_id = (int) $active_term->parent;
		while ( $parent_id > 0 && isset( $by_id[ $parent_id ] ) && ! isset( $ancestors[ $parent_id ] ) ) {
			$ancestors[ $parent_id ] = true;
			$parent_id = (int) $by_id[ $parent_id ]->parent;
		}

		return $ancestors;
	}


	/**
	 * Render hierarchical category list with nesting.
	 *
	 * @param array $categories  Array of WP_Term objects.
	 * @param bool  $show_count  Whether to show product count.
	 * @param int   $parent_id   Parent term ID.
	 */
	private function render_hierarchical_list( $categories, $show_count, $parent_id, $current_category = '', $collapse_children = false, $collapse_initial = 'show', $active_ancestors = array() ) {
		$children = array_filter( $categories, function( $term ) use ( $parent_id ) {
			return (int) $term->parent === $parent_id;
		} );

		if ( empty( $children ) ) {
			return;
		}

		foreach ( $children as $term ) {
			// Render children
			$sub_children = $term->term_id === 0 ? array() : array_filter( $categories, function( $t ) use ( $term ) {
				return (int) $t->parent === $term->term_id;
			} );

			$has_children = ! empty( $sub_children );

			if ( $has_children && $collapse_children ) {
				// Keep parent expanded if its subtree contains the active category
				$is_active_ancestor = isset( $active_ancestors[ (int) $term->term_id ] );
				$collapsed_class    = ( 'hide' === $collapse_initial && ! $is_active_ancestor ) ? ' trx-wcext-pf-children-collapsed' : '';
				// A zero-count parent implies a zero-count subtree — hide the whole block
				echo '<div class="trx-wcext-pf-parent' . esc_attr( $collapsed_class ) . esc_attr( $this->get_item_hidden_class( $term ) ) . '">';
			}

			$this->render_list_item( $term, $show_count, $current_category, $has_children && $collapse_children );

			if ( $has_children ) {
				echo '<div class="trx-wcext-pf-children' . esc_attr( $this->get_item_hidden_class( $term ) ) . '">';
				$this->render_hierarchical_list( $categories, $show_count, $term->term_id, $current_category, $collapse_children, $collapse_initial, $active_ancestors );
				echo '</div>';
			}

			if ( $has_children && $collapse_children ) {
				echo '</div>';
			}
		}
	}


	/**
	 * Render a single category list item.
	 *
	 * @param \WP_Term $term        Term object.
	 * @param bool     $show_count  Whether to show product count.
	 */
	private function render_list_item( $term, $show_count, $current_category = '', $has_collapse_toggle = false ) {
		$is_custom_link = ! empty( $term->custom_link_url );
		$active_class   = ( $current_category === $term->slug ) ? ' trx-wcext-pf-active' : '';
		$item_class     = 'trx-wcext-pf-item' . $active_class . ( $is_custom_link ? ' trx-wcext-pf-item-custom-link' : '' ) . $this->get_item_hidden_class( $term );

		if ( $is_custom_link ) {
			$term_link = $term->custom_link_url;
			echo '<div class="' . esc_attr( $item_class ) . '"'
					. ' data-value="' . esc_attr( $term->slug ) . '"'
					. ' data-custom-link="' . esc_url( $term_link ) . '"'
					. '  tabindex="0"' . ( $has_collapse_toggle ? '' : ' role="button"' )
					. '>';
		} else {
			$template_id  = $this->get_template_page_id( $term );
			$term_link    = $term->term_id > 0 ? get_term_link( $term ) : get_permalink( wc_get_page_id( 'shop' ) );
			echo '<div class="' . esc_attr( $item_class ) . '"'
					. ' data-value="' . esc_attr( $term->slug ) . '"'
					. ( $template_id > 0 ? ' data-template-id="' . esc_attr( $template_id ) . '"' : '' )
					. ( ! empty( $term_link ) ? ' data-term-link="' . esc_url( $term_link ) . '"' : '' )
					. '  tabindex="0"' . ( $has_collapse_toggle ? '' : ' role="button"' )
					. '>';
		}
		echo '<span class="trx-wcext-pf-check trx-wcext-pf-check-radio"></span>';
		echo '<span class="trx-wcext-pf-item-label">' . esc_html( $term->name ) . '</span>';
		if ( $has_collapse_toggle ) {
			$settings         = $this->get_settings_for_display();
			$icon_expanded    = isset( $settings['collapse_icon_expanded'] ) ? $settings['collapse_icon_expanded'] : array();
			$icon_collapsed   = isset( $settings['collapse_icon_collapsed'] ) ? $settings['collapse_icon_collapsed'] : array();
			$has_expanded     = ! empty( $icon_expanded['value'] );
			$has_collapsed    = ! empty( $icon_collapsed['value'] );
			$has_custom_icons = $has_expanded || $has_collapsed;
			echo '<span class="trx-wcext-pf-children-toggle' . ( $has_custom_icons ? ' trx-wcext-pf-children-toggle-custom' : '' ) . '" role="button" tabindex="0">';
			if ( $has_custom_icons ) {
				echo '<span class="trx-wcext-pf-children-toggle-expanded trx-wcext-icon">';
				if ( $has_expanded ) {
					Icons_Manager::render_icon( $icon_expanded, array( 'aria-hidden' => 'true', 'fill' => 'currentColor' ) );
				}
				echo '</span>';
				echo '<span class="trx-wcext-pf-children-toggle-collapsed trx-wcext-icon">';
				if ( $has_collapsed ) {
					Icons_Manager::render_icon( $icon_collapsed, array( 'aria-hidden' => 'true', 'fill' => 'currentColor' ) );
				}
				echo '</span>';
			} else {
				echo '<span class="trx-wcext-icon"></span>';
			}
			echo '</span>';
		}
		$this->render_count( $term->count, $show_count );
		echo '</div>';
		$this->rendered_categories[] = $term->term_id;
	}


	/**
	 * Render category dropdown.
	 *
	 * @param array $categories  Array of WP_Term objects.
	 * @param bool  $show_count  Whether to show product count.
	 * @param bool  $show_all    Whether to show "All" option.
	 * @param bool  $show_hierarchy Whether to show child categories nested.
	 */
	private function render_dropdown( $categories, $show_count, $show_hierarchy, $current_category = '' ) {
		echo '<select class="trx-wcext-pf-category-select">';

		if ( $show_hierarchy ) {
			$this->render_hierarchical_dropdown( $categories, $show_count, 0, $current_category );
		} else {
			foreach ( $categories as $term ) {
				$this->render_dropdown_item( $term, $show_count, $current_category );
			}
		}

		echo '</select>';
	}


	/**
	 * Render hierarchical category dropdown with nesting.
	 *
	 * @param array $categories  Array of WP_Term objects.
	 * @param bool  $show_count  Whether to show product count.
	 * @param int   $parent_id   Parent term ID.
	 */
	private function render_hierarchical_dropdown( $categories, $show_count, $parent_id, $current_category = '' ) {
		$children = array_filter( $categories, function( $term ) use ( $parent_id ) {
			return (int) $term->parent === $parent_id;
		} );

		if ( empty( $children ) ) {
			return;
		}

		foreach ( $children as $term ) {
			$this->render_dropdown_item( $term, $show_count, $current_category, true );

			// Render children
			$sub_children = array_filter( $categories, function( $t ) use ( $term ) {
				return (int) $t->parent === $term->term_id;
			} );

			if ( ! empty( $sub_children ) ) {
				$this->render_hierarchical_dropdown( $categories, $show_count, $term->term_id, $current_category );
			}
		}
	}


	/**
	 * Render a single category dropdown item.
	 *
	 * @param \WP_Term $term        Term object.
	 * @param bool     $show_count  Whether to show product count.
	 * @param bool     $hierarchical Whether to apply hierarchy indentation.
	 * @param string   $current_category Current category slug for selection.
	 */
	private function render_dropdown_item( $term, $show_count, $current_category = '', $hierarchical = false ) {
		$is_custom_link = ! empty( $term->custom_link_url );
		$count_label = '';
		if ( $show_count ) {
			$count_mask  = $this->get_settings_for_display( 'count_mask' );
			$count_mask  = ! empty( $count_mask ) ? $count_mask : '%d';
			$count_label = ' ' . str_replace( '%d', $term->count, $count_mask );
		}
		$prefix      = $term->parent > 0 && $hierarchical ? str_repeat( "\xc2\xa0", 3 * $this->get_term_depth( $term ) ) : '';
		$selected    = ( $current_category === $term->slug ) ? ' selected' : '';

		if ( $is_custom_link ) {
			$term_link = $term->custom_link_url;
			printf(
				'<option value="%s"%s%s data-label="%s" data-custom-link="%s">%s%s%s</option>',
				esc_attr( $term->slug ),
				! empty( $term_link ) ? ' data-term-link="' . esc_url( $term_link ) . '"' : '',
				esc_attr( $selected ),
				esc_attr( $prefix . $term->name ),
				esc_url( $term_link ),
				esc_html( $prefix ),
				esc_html( $term->name ),
				esc_html( $count_label )
			);
		} else {
			$template_id = $this->get_template_page_id( $term );
			$term_link   = $term->term_id > 0 ? get_term_link( $term ) : get_permalink( wc_get_page_id( 'shop' ) );
			$hidden_class = $this->get_item_hidden_class( $term );
			printf(
				'<option value="%s"%s%s%s%s data-label="%s">%s%s%s</option>',
				esc_attr( $term->slug ),
				$hidden_class ? ' class="' . esc_attr( trim( $hidden_class ) ) . '"' : '',
				$template_id > 0 ? ' data-template-id="' . esc_attr( $template_id ) . '"' : '',
				! empty( $term_link ) ? ' data-term-link="' . esc_url( $term_link ) . '"' : '',
				esc_attr( $selected ),
				esc_attr( $prefix . $term->name ),
				esc_html( $prefix ),
				esc_html( $term->name ),
				esc_html( $count_label )
			);
		}
		$this->rendered_categories[] = $term->term_id;
	}


	/**
	 * Get the attachment ID of the image assigned to the "All Products" option.
	 *
	 * @param array $settings  Widget settings.
	 * @return int  Attachment ID or 0 if no image is set.
	 */
	private function get_all_option_image_id( $settings ) {
		return ! empty( $settings['all_option_image']['id'] ) ? (int) $settings['all_option_image']['id'] : 0;
	}


	/**
	 * Get category thumbnail URL.
	 *
	 * @param \WP_Term $term      Term object.
	 * @param string   $size      Image size.
	 * @param bool     $fallback  Whether to return the Elementor placeholder if no image is set.
	 * @return string  Image URL or empty string.
	 */
	private function get_category_image_url( $term, $size = 'medium', $fallback = false ) {
		// Custom link items store image ID in custom_image_id property
		if ( ! empty( $term->custom_image_id ) ) {
			$url = wp_get_attachment_image_url( $term->custom_image_id, $size );
			if ( $url ) {
				return $url;
			}
		}
		if ( $term->term_id > 0 ) {
			$thumbnail_id = get_term_meta( $term->term_id, 'thumbnail_id', true );
			if ( $thumbnail_id ) {
				$url = wp_get_attachment_image_url( $thumbnail_id, $size );
				if ( $url ) {
					return $url;
				}
			}
		}
		if ( $fallback && class_exists( '\Elementor\Utils' ) ) {
			return \Elementor\Utils::get_placeholder_image_src();
		}
		return '';
	}


	/**
	 * Render the image block for a category item.
	 *
	 * The aspect-ratio is driven by the widget-level prefix class added by the
	 * "image_ratio" control (e.g. .trx-wcext-pf-image-aspect-1_1); the "unset"
	 * value leaves the image at its original proportions.
	 *
	 * @param \WP_Term $term      Term object.
	 * @param string   $size      Image size.
	 * @param bool     $show_empty Whether to render the image block even if no image is set (will be empty or show placeholder if fallback is true).
	 * @param bool     $fallback  Whether to use the Elementor placeholder if no image is set.
	 */
	private function render_item_image( $term, $size, $show_empty = false, $fallback = false ) {
		$image_url = $this->get_category_image_url( $term, $size, $fallback );
		if ( ! $image_url && ! $show_empty ) {
			return;
		}
		echo '<div class="trx-wcext-pf-item-image">'
				. '<div class="trx-wcext-pf-item-image-inner">';
		if ( $image_url ) {
			echo '<img src="' . esc_url( $image_url ) . '" alt="' . esc_attr( $term->name ) . '" loading="lazy">';
		}
		echo '</div></div>';
	}


	/**
	 * Render the caption block (title + optional count) for a category item.
	 *
	 * @param \WP_Term $term        Term object.
	 * @param bool     $show_count  Whether to show product count.
	 * @param string   $count_pos   Count position: 'inline' or 'block'.
	 * @param bool     $show_title  Whether to show title.
	 * @param string   $tag         HTML tag for the caption wrapper.
	 */
	private function render_item_caption( $term, $show_count, $count_pos = 'inline', $show_title = true, $tag = 'div' ) {
		if ( ! $show_count && ! $show_title || empty( $term->name ) ) {
			return;
		}
		$allowed_tags = array_keys( Plugin::instance()->utils->get_list_title_tags( '', true ) );
		if ( ! in_array( $tag, $allowed_tags, true ) ) {
			$tag = 'div';
		}
		$caption_class = 'trx-wcext-pf-item-caption';
		if ( 'block' === $count_pos && $show_count ) {
			$caption_class .= ' trx-wcext-pf-caption-block';
		}
		echo '<' . esc_attr( $tag ) . ' class="' . esc_attr( $caption_class ) . '">';
		if ( $show_title ) {
			echo '<span class="trx-wcext-pf-item-label">' . esc_html( $term->name ) . '</span>';
		}
		if ( $show_count ) {
			$this->render_count( $term->count, $show_count );
		}
		echo '</' . esc_attr( $tag ) . '>';
	}


	/**
	 * Check if carousel mode is enabled for the current display type.
	 *
	 * @param array $settings Widget settings.
	 * @return bool
	 */
	private function is_carousel( $settings ) {
		$display_type = ! empty( $settings['display_type'] ) ? $settings['display_type'] : 'list';
		return in_array( $display_type, array( 'simple', 'grid' ), true )
			&& ! empty( $settings['carousel'] )
			&& 'yes' === $settings['carousel'];
	}


	/**
	 * Build Swiper slider options JSON from widget settings.
	 *
	 * @param array $settings Widget settings.
	 * @return string JSON-encoded slider options.
	 */
	private function get_slider_options( $settings ) {
		$slider_options = array(
			'direction'             => 'horizontal',
			'speed'                 => ! empty( $settings['speed'] ) ? absint( $settings['speed'] ) : 500,
			'slidesPerView'         => ! empty( $settings['items_show'] ) ? absint( $settings['items_show'] ) : 4,
			'slidesPerGroup'        => ! empty( $settings['items_on_scroll'] ) ? absint( $settings['items_on_scroll'] ) : 1,
			'spaceBetween'          => isset( $settings['slides_space'] ) && '' !== $settings['slides_space'] ? absint( $settings['slides_space'] ) : 10,
			// 'watchSlidesVisibility' => true,	// Deprecated
			'watchSlidesProgress'   => true,
			'loop'                  => ( 'yes' === ( $settings['infinite_loop'] ?? '' ) ),
		);

		if ( 'yes' === ( $settings['autoplay_slides'] ?? '' ) ) {
			$autoplay_speed = ! empty( $settings['autoplay_speed'] ) ? absint( $settings['autoplay_speed'] ) : 3000;
		} else {
			$autoplay_speed = 999999;
		}

		$slider_options['autoplay'] = array(
			'delay'                => $autoplay_speed,
			'pauseOnHover'         => ( 'yes' === ( $settings['hover_pause'] ?? '' ) ),
			'disableOnInteraction' => ( 'yes' === ( $settings['hover_pause'] ?? '' ) ),
		);

		if ( 'yes' === ( $settings['dots'] ?? '' ) ) {
			$slider_options['pagination'] = array(
				'el'        => '.swiper-pagination-' . esc_attr( $this->get_id() ),
				'clickable' => true,
			);
		}

		if ( 'yes' === ( $settings['arrows'] ?? '' ) ) {
			$slider_options['navigation'] = array(
				'nextEl' => '.swiper-button-next-' . esc_attr( $this->get_id() ),
				'prevEl' => '.swiper-button-prev-' . esc_attr( $this->get_id() ),
			);
		}

		$slider_options['breakpoints'] = Plugin::instance()->elementor->get_slider_breakpoints( $settings, 'items_show', 'items_on_scroll', 'slides_space' );

		return wp_json_encode( $slider_options );
	}


	/**
	 * Render carousel navigation dots.
	 *
	 * @param array $settings Widget settings.
	 */
	private function render_carousel_dots( $settings ) {
		if ( 'yes' === ( $settings['dots'] ?? '' ) ) {
			echo '<div class="swiper-pagination swiper-pagination-' . esc_attr( $this->get_id() ) . '"></div>';
		}
	}


	/**
	 * Render carousel navigation arrows.
	 *
	 * @param array $settings Widget settings.
	 */
	private function render_carousel_arrows( $settings ) {
		if ( 'yes' !== ( $settings['arrows'] ?? '' ) ) {
			return;
		}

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
		<div class="trx-wcext-slider-arrow trx-wcext-arrow-prev trx-wcext-pfc-arrow-prev swiper-button-prev-<?php echo esc_attr( $this->get_id() ); ?>">
			<?php Icons_Manager::render_icon( $prev_arrow_icon, array( 'aria-hidden' => 'true' ) ); ?>
		</div>
		<div class="trx-wcext-slider-arrow trx-wcext-arrow-next trx-wcext-pfc-arrow-next swiper-button-next-<?php echo esc_attr( $this->get_id() ); ?>">
			<?php Icons_Manager::render_icon( $next_arrow_icon, array( 'aria-hidden' => 'true' ) ); ?>
		</div>
		<?php
	}


	/**
	 * Render the carousel navigation controls (dots + arrows).
	 *
	 * In the "Around Dots" placement the arrows and the bullets share a single flex
	 * row. Rendering them as siblings inside a dedicated .trx-wcext-swiper-controls-wrap
	 * (instead of moving the arrows into the Swiper-managed .swiper-pagination via JS)
	 * keeps the arrows in place across Swiper re-inits/resizes, which wipe the
	 * pagination's innerHTML.
	 *
	 * @param array $settings Widget settings.
	 */
	private function render_carousel_controls( $settings ) {
		$around_dots = 'yes' === ( $settings['arrows'] ?? '' )
			&& 'yes' === ( $settings['dots'] ?? '' )
			&& 'around_dots' === ( $settings['arrows_placement'] ?? '' );

		if ( $around_dots ) {
			echo '<div class="trx-wcext-swiper-controls-wrap">';
		}

		$this->render_carousel_dots( $settings );
		$this->render_carousel_arrows( $settings );

		if ( $around_dots ) {
			echo '</div>';
		}
	}


	/**
	 * Render the "Simple" display type — horizontal list of category names with optional images.
	 *
	 * @param array  $categories       Array of WP_Term objects.
	 * @param bool   $show_count       Whether to show product count.
	 * @param string $current_category Current category slug.
	 * @param array  $settings         Widget settings.
	 */
	private function render_simple( $categories, $show_count, $current_category, $settings ) {
		$show_title  = ! empty( $settings['show_title'] ) && 'yes' === $settings['show_title'];
		$show_image  = ! empty( $settings['simple_show_image'] ) && 'yes' === $settings['simple_show_image'];
		$image_size  = ! empty( $settings['image_size'] ) ? $settings['image_size'] : 'medium';
		$count_pos   = ! empty( $settings['counter_position'] ) ? $settings['counter_position'] : 'inline';
		$title_tag   = ! empty( $settings['title_html_tag'] ) ? $settings['title_html_tag'] : 'div';
		$is_carousel = $this->is_carousel( $settings );

		$wrap_classes = 'trx-wcext-pf-items trx-wcext-pf-items-simple';
		if ( $is_carousel ) {
			$dots_position = ! empty( $settings['dots_position'] ) ? $settings['dots_position'] : 'outside';
			$wrap_classes .= ' swiper trx-wcext-swiper-container-wrap trx-wcext-swiper-container-wrap-dots-' . $dots_position;
		}

		echo '<div class="' . esc_attr( $wrap_classes ) . '"'
			. ( $is_carousel ? ' data-slider-settings="' . esc_attr( $this->get_slider_options( $settings ) ) . '"' : '' )
			. '>';

		if ( $is_carousel ) {
			echo '<div class="swiper-container trx-wcext-pfc-carousel trx-wcext-swiper-slider">';
			echo '<div class="swiper-wrapper">';
		}

		foreach ( $categories as $term ) {
			$is_custom_link = ! empty( $term->custom_link_url );
			$active_class   = ( $current_category === $term->slug ) ? ' trx-wcext-pf-active' : '';
			$item_class     = 'trx-wcext-pf-item' . $active_class . ( $is_custom_link ? ' trx-wcext-pf-item-custom-link' : '' ) . $this->get_item_hidden_class( $term );

			if ( $is_carousel ) {
				echo '<div class="swiper-slide">';
			}

			if ( $is_custom_link ) {
				echo '<div class="' . esc_attr( $item_class ) . '"'
						. ' data-value="' . esc_attr( $term->slug ) . '"'
						. ' data-custom-link="' . esc_url( $term->custom_link_url ) . '"'
						. ' role="button" tabindex="0"'
						. '>';
			} else {
				$template_id  = $this->get_template_page_id( $term );
				$term_link    = $term->term_id > 0 ? get_term_link( $term ) : get_permalink( wc_get_page_id( 'shop' ) );
				echo '<div class="' . esc_attr( $item_class ) . '"'
						. ' data-value="' . esc_attr( $term->slug ) . '"'
						. ( $template_id > 0 ? ' data-template-id="' . esc_attr( $template_id ) . '"' : '' )
						. ( ! empty( $term_link ) && ! is_wp_error( $term_link ) ? ' data-term-link="' . esc_url( $term_link ) . '"' : '' )
						. ' role="button" tabindex="0"'
						. '>';
			}
			if ( $show_image ) {
				$this->render_item_image( $term, $image_size );
			}
			$this->render_item_caption( $term, $show_count, $count_pos, $show_title, $title_tag );
			echo '</div>';

			if ( $is_carousel ) {
				echo '</div>'; // .swiper-slide
			}

			if ( ! $is_carousel ) {
				// Output delimiter after "All Products" item
				if ( ! empty( $term->is_all_option ) && ! empty( $settings['all_option_delimiter'] ) ) {
					echo '<div class="trx-wcext-pf-delimiter trx-wcext-pf-delimiter-all">' . esc_html( $settings['all_option_delimiter'] ) . '</div>';
				}

				// Output delimiter after Parent Category item
				if ( ! empty( $term->is_parent_option ) && ! empty( $settings['parent_option_delimiter'] ) ) {
					echo '<div class="trx-wcext-pf-delimiter trx-wcext-pf-delimiter-parent">' . esc_html( $settings['parent_option_delimiter'] ) . '</div>';
				}
			}
		}

		if ( $is_carousel ) {
			echo '</div>'; // .swiper-wrapper
			echo '</div>'; // .swiper-container
			$this->render_carousel_controls( $settings );
		}

		echo '</div>';
	}


	/**
	 * Render the "Grid" display type — grid of category cards with images.
	 *
	 * @param array  $categories       Array of WP_Term objects.
	 * @param bool   $show_count       Whether to show product count.
	 * @param bool   $show_all         Whether to show "All" option.
	 * @param int    $total_count      Total product count for "All" option.
	 * @param string $current_category Current category slug.
	 * @param string $all_label        Label for "All" option.
	 * @param array  $settings         Widget settings.
	 */
	private function render_grid( $categories, $show_count, $current_category, $settings ) {
		$show_title       = ! empty( $settings['show_title'] ) && 'yes' === $settings['show_title'];
		$image_size       = ! empty( $settings['image_size'] ) ? $settings['image_size'] : 'medium';
		$count_pos        = ! empty( $settings['counter_position'] ) ? $settings['counter_position'] : 'inline';
		$title_tag        = ! empty( $settings['title_html_tag'] ) ? $settings['title_html_tag'] : 'div';
		$caption_position = ! empty( $settings['grid_caption_position'] ) ? $settings['grid_caption_position'] : 'below';
		$caption_valign   = ! empty( $settings['grid_caption_valign'] ) ? $settings['grid_caption_valign'] : 'bottom';
		$caption_halign   = ! empty( $settings['grid_caption_halign'] ) ? $settings['grid_caption_halign'] : 'left';
		$is_carousel      = $this->is_carousel( $settings );

		$grid_classes = 'trx-wcext-pf-items trx-wcext-pf-items-grid';
		$grid_classes .= ' trx-wcext-pf-grid-' . $caption_position;
		if ( in_array( $caption_position, array( 'over', 'left', 'right' ), true ) ) {
			$grid_classes .= ' trx-wcext-pf-grid-valign-' . $caption_valign;
		}
		$grid_classes .= ' trx-wcext-pf-grid-halign-' . $caption_halign;
		if ( $is_carousel ) {
			$dots_position = ! empty( $settings['dots_position'] ) ? $settings['dots_position'] : 'outside';
			$grid_classes .= ' swiper trx-wcext-swiper-container-wrap trx-wcext-swiper-container-wrap-dots-' . $dots_position;
		}

		echo '<div class="' . esc_attr( $grid_classes ) . '"'
			. ( $is_carousel ? ' data-slider-settings="' . esc_attr( $this->get_slider_options( $settings ) ) . '"' : '' )
			. '>';

		if ( $is_carousel ) {
			echo '<div class="swiper-container trx-wcext-pfc-carousel trx-wcext-swiper-slider">';
			echo '<div class="swiper-wrapper">';
		}

		foreach ( $categories as $term ) {
			$is_custom_link = ! empty( $term->custom_link_url );
			$active_class   = ( $current_category === $term->slug ) ? ' trx-wcext-pf-active' : '';
			$item_class     = 'trx-wcext-pf-item' . $active_class . ( $is_custom_link ? ' trx-wcext-pf-item-custom-link' : '' ) . $this->get_item_hidden_class( $term );

			if ( $is_carousel ) {
				echo '<div class="swiper-slide">';
			}

			if ( $is_custom_link ) {
				echo '<div class="' . esc_attr( $item_class ) . '"'
						. ' data-value="' . esc_attr( $term->slug ) . '"'
						. ' data-custom-link="' . esc_url( $term->custom_link_url ) . '"'
						. ' role="button" tabindex="0"'
						. '>';
			} else {
				$template_id  = $this->get_template_page_id( $term );
				$term_link    = $term->term_id > 0 ? get_term_link( $term ) : get_permalink( wc_get_page_id( 'shop' ) );
				echo '<div class="' . esc_attr( $item_class ) . '"'
						. ' data-value="' . esc_attr( $term->slug ) . '"'
						. ( $template_id > 0 ? ' data-template-id="' . esc_attr( $template_id ) . '"' : '' )
						. ( ! empty( $term_link ) && ! is_wp_error( $term_link ) ? ' data-term-link="' . esc_url( $term_link ) . '"' : '' )
						. ' role="button" tabindex="0"'
						. '>';
			}
			$this->render_item_image( $term, $image_size, true, true );
			$this->render_item_caption( $term, $show_count, $count_pos, $show_title, $title_tag );
			echo '</div>';

			if ( $is_carousel ) {
				echo '</div>'; // .swiper-slide
			}
		}

		if ( $is_carousel ) {
			echo '</div>'; // .swiper-wrapper
			echo '</div>'; // .swiper-container
			$this->render_carousel_controls( $settings );
		}

		echo '</div>';
	}


	/**
	 * Build fake WP_Term-like objects from the Custom Links repeater data.
	 *
	 * Each object mimics a WP_Term so existing render methods (list, dropdown, simple, grid)
	 * can display them without changes. The custom link URL is stored in the `custom_link_url` property.
	 *
	 * @param array $settings  Widget settings.
	 * @return array  Array of stdClass term-like objects.
	 */
	private function build_custom_link_terms( $settings ) {
		$links = ! empty( $settings['custom_links_list'] ) ? $settings['custom_links_list'] : array();
		$show_count = ! empty( $settings['show_count'] ) && 'yes' === $settings['show_count'];
		$image_size = ! empty( $settings['image_size'] ) ? $settings['image_size'] : 'medium';

		$terms = array();
		$index = 0;

		foreach ( $links as $link ) {
			$index--;
			$title    = ! empty( $link['link_title'] ) ? $link['link_title'] : '';
			$url      = ! empty( $link['link_url']['url'] ) ? $link['link_url']['url'] : '';
			$image_id = ! empty( $link['link_image']['id'] ) ? (int) $link['link_image']['id'] : 0;

			$term = new \stdClass();
			$term->term_id         = $index;
			$term->slug            = 'custom-link-' . abs( $index );
			$term->name            = $title;
			$term->parent          = 0;
			$term->taxonomy        = 'product_cat';
			$term->count           = $show_count && $url ? $this->get_product_count_for_url( $url ) : 0;
			$term->custom_link_url = $url;
			$term->custom_image_id = $image_id;

			$terms[] = $term;
		}

		return $terms;
	}


	/**
	 * Calculate the product count for a given URL.
	 *
	 * Parses the URL into the same filter format used by ProductFilterHelper::parse_url_filters(),
	 * then uses ProductFilterHelper::apply_filters_to_query() to build the WP_Query — ensuring
	 * that pf_* parameters (category, tags, attributes, price, rating, stock status, search)
	 * are handled identically to a normal page load with those filters.
	 *
	 * Also detects category/tag from the URL path (permalink structure).
	 *
	 * @param string $url  The URL to calculate the product count for.
	 * @return int  Product count.
	 */
	private function get_product_count_for_url( $url ) {
		$parsed = wp_parse_url( $url );
		$path   = isset( $parsed['path'] ) ? rtrim( $parsed['path'], '/' ) : '';
		$query  = isset( $parsed['query'] ) ? $parsed['query'] : '';

		$params = array();
		if ( $query ) {
			parse_str( $query, $params );
		}

		// Build filters array in the same format as ProductFilterHelper::parse_url_filters()
		$filters = $this->parse_url_to_filters( $path, $params );

		// Base query args
		$query_args = array(
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'no_found_rows'  => false,
			'fields'         => 'ids',
			'tax_query'      => array(),
		);

		// Exclude hidden products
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

		// Apply filters using the same mechanism as the Product Grid
		$query_args = ProductFilterHelper::apply_filters_to_query( $filters, $query_args );

		$count_query = new \WP_Query( $query_args );

		return (int) $count_query->found_posts;
	}


	/**
	 * Parse a URL (path + query params) into a filters array compatible with
	 * ProductFilterHelper::apply_filters_to_query().
	 *
	 * Handles both:
	 * - pf_* query parameters (same format as ProductFilterHelper::parse_url_filters())
	 * - Category/tag detection from permalink structure
	 *
	 * @param string $path    URL path component.
	 * @param array  $params  Parsed query string parameters.
	 * @return array  Filters array.
	 */
	private function parse_url_to_filters( $path, $params ) {
		$filters = array();

		// --- Detect category from URL path (permalink structure) ---
		$wc_permalinks = get_option( 'woocommerce_permalinks', array() );
		$category_base = ! empty( $wc_permalinks['category_base'] ) ? trim( $wc_permalinks['category_base'], '/' ) : 'product-category';

		if ( preg_match( '#/' . preg_quote( $category_base, '#' ) . '/(.+)$#', $path, $matches ) ) {
			$filters['category'] = sanitize_title( basename( $matches[1] ) );
		}

		// --- Detect product tag from URL path ---
		$tag_base_slug = ! empty( $wc_permalinks['tag_base'] ) ? trim( $wc_permalinks['tag_base'], '/' ) : 'product-tag';
		if ( preg_match( '#/' . preg_quote( $tag_base_slug, '#' ) . '/(.+)$#', $path, $matches ) ) {
			$filters['tags'] = array( sanitize_title( basename( $matches[1] ) ) );
		}

		// --- Parse pf_* query parameters (same logic as ProductFilterHelper::parse_url_filters()) ---

		// Category (pf_category overrides path-based category)
		if ( ! empty( $params['pf_category'] ) ) {
			$filters['category'] = sanitize_text_field( $params['pf_category'] );
		}

		// Tags
		if ( ! empty( $params['pf_tags'] ) ) {
			$filters['tags'] = array_map( 'sanitize_text_field', explode( ',', $params['pf_tags'] ) );
		}

		// Attributes (pf_attr_pa_color=red,blue)
		foreach ( $params as $key => $value ) {
			if ( strpos( $key, 'pf_attr_' ) === 0 && '' !== $value ) {
				$attr = sanitize_text_field( substr( $key, 8 ) );
				if ( ! isset( $filters['attributes'] ) ) {
					$filters['attributes'] = array();
				}
				$filters['attributes'][ $attr ] = array_map( 'sanitize_text_field', explode( ',', $value ) );
			}
		}

		// Price range
		if ( isset( $params['pf_price_min'] ) && '' !== $params['pf_price_min'] ) {
			$filters['price_min'] = sanitize_text_field( $params['pf_price_min'] );
		}
		if ( isset( $params['pf_price_max'] ) && '' !== $params['pf_price_max'] ) {
			$filters['price_max'] = sanitize_text_field( $params['pf_price_max'] );
		}

		// Rating
		if ( ! empty( $params['pf_rating'] ) ) {
			$filters['rating'] = array_map( 'intval', explode( ',', $params['pf_rating'] ) );
		}

		// Stock status
		if ( ! empty( $params['pf_stock_status'] ) ) {
			$filters['stock_status'] = array_map( 'sanitize_text_field', explode( ',', $params['pf_stock_status'] ) );
		}

		// Search
		if ( ! empty( $params['pf_search'] ) ) {
			$filters['search'] = sanitize_text_field( $params['pf_search'] );
		}

		return $filters;
	}


	/**
	 * Get the full URL of the current page including query string.
	 *
	 * @return string
	 */
	private function get_current_page_url() {
		global $wp;
		$url = home_url( $wp->request );
		if ( ! empty( $_SERVER['QUERY_STRING'] ) ) {
			$url .= '?' . sanitize_text_field( wp_unslash( $_SERVER['QUERY_STRING'] ) );
		}
		return $url;
	}


	/**
	 * Compare two URLs for equality, normalizing path and sorting query parameters.
	 *
	 * @param string $url1  First URL.
	 * @param string $url2  Second URL.
	 * @return bool  True if URLs point to the same resource.
	 */
	private function urls_match( $url1, $url2 ) {
		$n1 = $this->normalize_url( $url1 );
		$n2 = $this->normalize_url( $url2 );
		return $n1 === $n2;
	}


	/**
	 * Normalize a URL for comparison: lowercase host, strip trailing slash, sort query params.
	 *
	 * @param string $url
	 * @return string
	 */
	private function normalize_url( $url ) {
		$parsed = wp_parse_url( $url );
		$scheme = isset( $parsed['scheme'] ) ? $parsed['scheme'] : 'https';
		$host   = isset( $parsed['host'] ) ? strtolower( $parsed['host'] ) : '';
		$path   = isset( $parsed['path'] ) ? rtrim( $parsed['path'], '/' ) : '';
		$query  = isset( $parsed['query'] ) ? $parsed['query'] : '';

		$params = array();
		if ( $query ) {
			parse_str( $query, $params );
			ksort( $params );
		}

		$normalized = $scheme . '://' . $host . $path;
		if ( ! empty( $params ) ) {
			$normalized .= '?' . http_build_query( $params );
		}

		return $normalized;
	}


	/**
	 * Get the depth level of a term in the hierarchy.
	 *
	 * @param \WP_Term $term  Term object.
	 * @return int  Depth level.
	 */
	private function get_term_depth( $term ) {
		$depth  = 0;
		$parent = $term->parent;
		while ( $parent > 0 ) {
			$depth++;
			$parent_term = get_term( $parent, 'product_cat' );
			$parent      = ( $parent_term && ! is_wp_error( $parent_term ) ) ? $parent_term->parent : 0;
		}
		return $depth;
	}


	/**
	 * Calculate accurate product counts per category
	 * by querying published products and intersecting with category terms.
	 *
	 * @param array $categories  Array of WP_Term objects.
	 * @return array  Slug => count.
	 */
	private function calculate_category_counts( $categories ) {
		$data = $this->get_global_category_data();
		return $data['counts'];
	}


	/**
	 * Get per-category product counts (with descendants) and the total visible
	 * product count, calculated once and cached in a transient.
	 *
	 * The counts cover every category with at least one visible product plus
	 * their ancestors, so they can be shared by any widget instance regardless
	 * of which categories it displays. Replaces the previous per-render loop of
	 * get_objects_in_term() + array_intersect() per category (a query per term
	 * and a scan of all product IDs each — seconds of CPU on large catalogs).
	 *
	 * @return array  { 'counts' => array( slug => count ), 'total' => int }.
	 */
	private function get_global_category_data() {
		$cache_key = 'trx_wcext_fc_category_counts_global' /* = ProductFilterHelper::CACHE_GROUP . suffix */;
		$cached    = get_transient( $cache_key );
		if ( is_array( $cached ) && isset( $cached['counts'], $cached['total'] ) ) {
			return $cached;
		}

		$query_args = array(
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'tax_query'      => array(),
		);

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

		$product_ids = get_posts( $query_args );

		$data = array(
			// Same aggregation the AJAX pipeline uses — one relationships query,
			// descendants merged in PHP, distinct products per category.
			'counts' => ProductFilterHelper::count_category_terms_with_children( $product_ids ),
			// The visible-products query above uses the same clauses the previous
			// WP_Query-based total used, so the count of IDs equals found_posts.
			'total'  => count( $product_ids ),
		);

		set_transient( $cache_key, $data, ProductFilterHelper::CACHE_EXPIRATION );

		return $data;
	}


	/**
	 * Get product counts per category and return as an associative array of slug => count.
	 *
	 * @param array $categories  Array of WP_Term objects.
	 * 
	 * @return array  Slug => count.
	 */
	private function get_category_counts( $categories ) {
		$counts = array();
		foreach ( $categories as $term ) {
			$counts[ $term->slug ] = $term->count;
		}

		return $counts;
	}


	/**
	 * Get total count of published products (unique, not per-category sum).
	 *
	 * @return int
	 */
	private function get_total_product_count() {
		$data = $this->get_global_category_data();
		return (int) $data['total'];
	}

	/**
	 * Get the template page ID from WC settings.
	 * 
	 * @param \WP_Term|int $cat  Category term object or term ID.
	 *
	 * @return int  Page ID or 0 if not set.
	 *
	 * @since 1.0
	 * @access private
	 */
	private function get_template_page_id( $cat ) {
		// $cat may be a WP_Term, a plain stdClass term object, or a term ID.
		$term_id = ( is_object( $cat ) && isset( $cat->term_id ) ) ? (int) $cat->term_id : (int) $cat;
		if ( $term_id <= 0 ) {
			return 0;
		}

		// Cache the result per category ID to avoid repeated lookups.
		if ( isset( $this->categories_with_template[ $term_id ] ) ) {
			return $this->categories_with_template[ $term_id ];
		}

		// Delegate to the Shop Page renderer: it resolves the matching woo-template post
		// for the category (self → parent chain) with the global ("All Products") fallback
		// via the shared resolver. Pass the term ID so it works regardless of object type.
		$module  = Plugin::instance()->woocommerce->get_module( 'archive-product-template' );
		$page_id = $module ? (int) $module->get_template_page_id( $term_id ) : 0;

		$this->categories_with_template[ $term_id ] = $page_id;
		return $page_id;
	}
}
