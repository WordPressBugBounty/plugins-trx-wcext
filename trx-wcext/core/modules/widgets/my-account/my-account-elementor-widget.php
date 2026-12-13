<?php
namespace TrxWcext\Core\Modules\Widgets\MyAccount;

use TrxWcext\Plugin;
use TrxWcext\Core\Api\Elementor\BaseWidget as BaseElementorWidget;

use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Text_Stroke;
use Elementor\Group_Control_Text_Shadow;
use Elementor\Core\Kits\Documents\Tabs\Global_Typography;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

class MyAccountElementorWidget extends BaseElementorWidget {

	/**
	 * Endpoint slug of the tab that is displayed by default in the editor preview.
	 *
	 * @access private
	 *
	 * @var string
	 */
	private $preview_active_page = '';

	/**
	 * Retrieve widget name.
	 *
	 * @since 1.0
	 * @access public
	 *
	 * @return string Widget name.
	 */
	public function get_name() {
		return 'trx-wcext-my-account';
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
		return __( 'My Account', 'trx-wcext' );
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
		return [ 'my account', 'woocommerce', 'account', 'e-commerce', 'shop' ];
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
		return 'eicon-my-account trx-wcext-elementor-widget-icon';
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
	 * @since 1.0
	 * @access protected
	 */
	protected function register_controls() {
		// Content Tab
		$this->register_content_general_controls();

		// Style Tab
		$this->register_style_title_controls();
		$this->register_style_logout_button_controls();
		$this->register_style_navigation_controls();
		$this->register_style_common_sections_controls();
		$this->register_style_common_headings_controls();
		$this->register_style_common_buttons_controls();
		$this->register_style_common_fields_controls();
		$this->register_style_notices_controls();
		$this->register_style_tables_controls();
		$this->register_style_addresses_controls();
	}

	/*-----------------------------------------------------------------------------------*/
	/*	TAB CONTENT
	/*-----------------------------------------------------------------------------------*/

	/**
	 * Register general controls in the Content tab.
	 */
	protected function register_content_general_controls() {

		$this->start_controls_section(
			'general_section',
			[
				'label' => __( 'General', 'trx-wcext' ),
			]
		);

		$this->add_control(
			'title_text',
			[
				'label'       => esc_html__( 'Title', 'trx-wcext' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'default'     => '',
				/* translators: %s: the user display name. */
				'placeholder' => esc_html__( 'Hello, %s!', 'trx-wcext' ),
				/* translators: %s: the user display name. */
				'description' => esc_html__( 'Displayed above the account layout. Use %s to insert the user name. Leave empty to hide the title.', 'trx-wcext' ),
				'dynamic'     => [ 'active' => true ],
			]
		);

		$this->add_control(
			'title_name_source',
			[
				'label'       => esc_html__( 'Name Source', 'trx-wcext' ),
				'description' => esc_html__( 'Falls back to the display name and then to the login when the selected field is empty.', 'trx-wcext' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'nickname',
				'options'     => [
					'nickname'   => esc_html__( 'Nickname', 'trx-wcext' ),
					'first_name' => esc_html__( 'First Name', 'trx-wcext' ),
					'last_name'  => esc_html__( 'Last Name', 'trx-wcext' ),
					'first_last' => esc_html__( 'First Name + Last Name', 'trx-wcext' ),
					'last_first' => esc_html__( 'Last Name + First Name', 'trx-wcext' ),
				],
				'condition'   => [
					'title_text!' => '',
				],
			]
		);

		$this->add_control(
			'title_tag',
			[
				'label'     => esc_html__( 'Title HTML Tag', 'trx-wcext' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'h2',
				'options'   => [
					'h1'   => 'H1',
					'h2'   => 'H2',
					'h3'   => 'H3',
					'h4'   => 'H4',
					'h5'   => 'H5',
					'h6'   => 'H6',
					'div'  => 'DIV',
					'span' => 'SPAN',
					'p'    => 'P',
				],
				'condition' => [
					'title_text!' => '',
				],
			]
		);

		$tabs = $this->get_account_tabs();

		$repeater = new Repeater();

		$repeater->add_control(
			'tab_key',
			[
				'label'   => esc_html__( 'Tab', 'trx-wcext' ),
				'type'    => Controls_Manager::SELECT,
				// The first (empty) option is a placeholder for the rows added manually.
				'options' => [ '' => '&mdash; ' . esc_html__( 'Select', 'trx-wcext' ) . ' &mdash;' ] + $tabs,
				'default' => '',
			]
		);

		$repeater->add_control(
			'tab_label',
			[
				'label'       => esc_html__( 'Title', 'trx-wcext' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'default'     => '',
				'placeholder' => esc_html__( 'Leave empty to use the default title', 'trx-wcext' ),
			]
		);

		$repeater->add_control(
			'tab_welcome_message',
			[
				'label'       => esc_html__( 'Welcome Message', 'trx-wcext' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'     => '',
				/* translators: %1$s: the username, %2$s: the logout URL. */
				'placeholder' => esc_html__( 'Hello %1$s (not %1$s? <a href="%2$s">Log out</a>)', 'trx-wcext' ),
				/* translators: %1$s: the username, %2$s: the logout URL. */
				'description' => esc_html__( 'Use %1$s for the username and %2$s for the logout URL. Leave empty to use the default WooCommerce text.', 'trx-wcext' ),
				// The greeting is a part of the Dashboard layout only.
				'condition'   => [
					'tab_key' => 'dashboard',
				],
			]
		);

		$repeater->add_control(
			'tab_logout_position',
			[
				'label'     => esc_html__( 'Position', 'trx-wcext' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'default',
				'options'   => [
					'default'     => esc_html__( 'Default (a tab in the navigation)', 'trx-wcext' ),
					'after_title' => esc_html__( 'After the title', 'trx-wcext' ),
				],
				'condition' => [
					'tab_key' => 'customer-logout',
				],
			]
		);

		$repeater->add_control(
			'tab_logout_icon',
			[
				'label'     => esc_html__( 'Icon', 'trx-wcext' ),
				'type'      => Controls_Manager::ICONS,
				'default'   => [],
				'condition' => [
					'tab_key'             => 'customer-logout',
					'tab_logout_position' => 'after_title',
				],
			]
		);

		$repeater->add_control(
			'tab_hide',
			[
				'label'        => esc_html__( 'Hide Tab', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'trx-wcext' ),
				'label_off'    => esc_html__( 'No', 'trx-wcext' ),
				'return_value' => 'yes',
				'default'      => '',
			]
		);

		$defaults = [];
		foreach ( array_keys( $tabs ) as $tab_key ) {
			$defaults[] = [
				'tab_key'             => $tab_key,
				'tab_label'           => '',
				'tab_welcome_message' => '',
				'tab_logout_position' => 'default',
				'tab_hide'            => '',
			];
		}

		$this->add_control(
			'nav_tabs',
			[
				'label'        => esc_html__( 'Tabs', 'trx-wcext' ),
				'type'         => Controls_Manager::REPEATER,
				'fields'       => $repeater->get_controls(),
				'default'      => $defaults,
				// Show the custom title if it's specified, otherwise - the default title of the tab.
				'title_field'  => '{{{ tab_label || ' . wp_json_encode( $tabs ) . '[ tab_key ] || tab_key }}}',
				'item_actions' => [
					'add'       => true,
					'duplicate' => false,
					'remove'    => true,
					'sort'      => true,
				],
				'description'  => esc_html__( 'Drag the items to reorder the tabs. Tabs that are not listed here (for example, added by third-party plugins) are placed before the "Log out" item.', 'trx-wcext' ),
				'separator'    => 'before',
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Get the list of the account tabs that can be renamed, reordered and hidden.
	 *
	 * The "payment-methods" tab is added by WooCommerce only when at least one payment
	 * gateway supports saved payment methods, so it's always listed here and silently
	 * skipped while rendering if it's absent in the menu.
	 *
	 * @return array  Default tab titles keyed by the endpoint slug (in the default order).
	 */
	protected function get_account_tabs() {
		$tabs = [
			'dashboard'       => esc_html__( 'Dashboard', 'trx-wcext' ),
			'orders'          => esc_html__( 'Orders', 'trx-wcext' ),
			'downloads'       => esc_html__( 'Downloads', 'trx-wcext' ),
			'edit-address'    => esc_html__( 'Addresses', 'trx-wcext' ),
			'payment-methods' => esc_html__( 'Payment methods', 'trx-wcext' ),
			'edit-account'    => esc_html__( 'Account details', 'trx-wcext' ),
		];

		$tabs['customer-logout'] = esc_html__( 'Log out', 'trx-wcext' );

		return $tabs;
	}

	/*-----------------------------------------------------------------------------------*/
	/*	TAB STYLE
	/*-----------------------------------------------------------------------------------*/

	/**
	 * Register title style controls in the Style tab.
	 */
	protected function register_style_title_controls() {

		$this->start_controls_section(
			'title_style_section',
			array(
				'label'     => __( 'Title', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'title_text!' => '',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'title_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'global'   => array(
					'default' => Global_Typography::TYPOGRAPHY_PRIMARY,
				),
				'selector' => '{{WRAPPER}} .trx-wcext-my-account-title',
			)
		);

		$this->add_control(
			'title_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-my-account-title' => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_control(
			'title_name_color',
			array(
				'label'     => __( 'User Name Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-my-account-title .trx-wcext-my-account-title-name' => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			array(
				'name'     => 'title_text_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-my-account-title',
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'title_bg',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-my-account-header',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'        => 'title_border',
				'label'       => __( 'Border', 'trx-wcext' ),
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => '{{WRAPPER}} .trx-wcext-my-account-header',
			)
		);

		$this->add_responsive_control(
			'title_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-my-account-header' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'title_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-my-account-header' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'title_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-my-account-header' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
				'separator'  => 'before',
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'title_box_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-my-account-header',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Register "Log out" button style controls in the Style tab.
	 *
	 * The button is rendered only when the "Log out" item of the Tabs repeater has the
	 * position "After the title" - repeater values cannot be used in a control condition,
	 * so the section is always displayed.
	 */
	protected function register_style_logout_button_controls() {

		$button = '{{WRAPPER}} .trx-wcext-my-account-logout';
		$hover  = $button . ':hover, ' . $button . ':focus';
		$icon   = '.trx-wcext-my-account-logout-icon';

		$this->start_controls_section(
			'logout_button_style_section',
			array(
				'label' => __( 'Log out Button', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'logout_button_description',
			array(
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'Applied when the position of the "Log out" tab is set to "After the title" in the Tabs list.', 'trx-wcext' ),
				'content_classes' => 'elementor-descriptor',
			)
		);

		$this->add_responsive_control(
			'logout_button_position',
			array(
				'label'                => __( 'Position', 'trx-wcext' ),
				'type'                 => Controls_Manager::SELECT,
				'default'              => 'right',
				'options'              => array(
					'right'  => __( 'Right edge', 'trx-wcext' ),
					'inline' => __( 'Right after the title', 'trx-wcext' ),
				),
				'selectors_dictionary' => array(
					'right'  => 'space-between',
					'inline' => 'flex-start',
				),
				'selectors'            => array(
					'{{WRAPPER}}' => '--trx-wcext-my-account-logout-justify: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'logout_button_vertical_alignment',
			array(
				'label'                => __( 'Vertical Alignment', 'trx-wcext' ),
				'description'          => __( 'Alignment of the link relative to the title.', 'trx-wcext' ),
				'type'                 => Controls_Manager::SELECT,
				'default'              => 'center',
				'options'              => array(
					'top'      => __( 'Top', 'trx-wcext' ),
					'center'   => __( 'Center', 'trx-wcext' ),
					'bottom'   => __( 'Bottom', 'trx-wcext' ),
					'baseline' => __( 'Baseline', 'trx-wcext' ),
				),
				'selectors_dictionary' => array(
					'top'      => 'flex-start',
					'center'   => 'center',
					'bottom'   => 'flex-end',
					'baseline' => 'baseline',
				),
				'selectors'            => array(
					'{{WRAPPER}}' => '--trx-wcext-my-account-logout-align: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'logout_button_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'global'   => array(
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				),
				'selector' => $button,
			)
		);

		$this->add_responsive_control(
			'logout_button_icon_size',
			array(
				'label'      => __( 'Icon Size', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'range'      => array(
					'px'  => array( 'min' => 8, 'max' => 60 ),
					'em'  => array( 'min' => 0.5, 'max' => 5, 'step' => 0.1 ),
					'rem' => array( 'min' => 0.5, 'max' => 5, 'step' => 0.1 ),
				),
				'selectors'  => array(
					$button . ' ' . $icon => 'font-size: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'logout_button_icon_gap',
			array(
				'label'      => __( 'Icon Gap', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'range'      => array(
					'px'  => array( 'min' => 0, 'max' => 60 ),
					'em'  => array( 'min' => 0, 'max' => 10, 'step' => 0.1 ),
					'rem' => array( 'min' => 0, 'max' => 10, 'step' => 0.1 ),
				),
				'selectors'  => array(
					$button => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->start_controls_tabs( 'logout_button_style_tabs' );

		$this->start_controls_tab(
			'logout_button_style_tab_normal',
			array(
				'label' => __( 'Normal', 'trx-wcext' ),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'logout_button_bg',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => $button,
			)
		);

		$this->add_control(
			'logout_button_text_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					$button => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_control(
			'logout_button_icon_color',
			array(
				'label'     => __( 'Icon Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					$button . ' ' . $icon         => 'color: {{VALUE}}',
					$button . ' ' . $icon . ' svg' => 'fill: {{VALUE}}',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'        => 'logout_button_border',
				'label'       => __( 'Border', 'trx-wcext' ),
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => $button,
			)
		);

		$this->add_responsive_control(
			'logout_button_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					$button => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'logout_button_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					$button => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'logout_button_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					$button => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'logout_button_box_shadow',
				'selector' => $button,
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'logout_button_style_tab_hover',
			array(
				'label' => __( 'Hover', 'trx-wcext' ),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'logout_button_bg_hover',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => $hover,
			)
		);

		$this->add_control(
			'logout_button_text_color_hover',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					$hover => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_control(
			'logout_button_icon_color_hover',
			array(
				'label'     => __( 'Icon Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					$button . ':hover ' . $icon . ', ' . $button . ':focus ' . $icon             => 'color: {{VALUE}}',
					$button . ':hover ' . $icon . ' svg, ' . $button . ':focus ' . $icon . ' svg' => 'fill: {{VALUE}}',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'        => 'logout_button_border_hover',
				'label'       => __( 'Border', 'trx-wcext' ),
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => $hover,
			)
		);

		$this->add_responsive_control(
			'logout_button_border_radius_hover',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					$hover => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'logout_button_box_shadow_hover',
				'selector' => $hover,
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	/**
	 * Register navigation style controls in the Style tab.
	 */
	protected function register_style_navigation_controls() {

		$this->start_controls_section(
			'navigation_style_section',
			array(
				'label' => __( 'Navigation', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'nav_position',
			[
				'label'        => esc_html__( 'Navigation Position', 'trx-wcext' ),
				'type'         => Controls_Manager::SELECT,
				'options'      => [
					'left'  => esc_html__( 'Left', 'trx-wcext' ),
					'right' => esc_html__( 'Right', 'trx-wcext' ),
					'top'   => esc_html__( 'Top', 'trx-wcext' ),
				],
				'default'      => 'left',
				'prefix_class' => 'trx-wcext-my-account-nav-',
			]
		);

		$this->add_responsive_control(
			'nav_width',
			array(
				'label'      => __( 'Width', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'default'    => array(
					'size' => '',
					'unit' => 'px',
				),
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'range'      => array(
					'px'  => array( 'min' => 0, 'max' => 1000 ),
					'em'  => array( 'min' => 0, 'max' => 100, 'step' => 0.1 ),
					'rem' => array( 'min' => 0, 'max' => 100, 'step' => 0.1 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .woocommerce-MyAccount-navigation' => 'flex-basis: {{SIZE}}{{UNIT}}',
				),
				'condition'  => array(
					'nav_position!' => 'top',
				),
			)
		);

		$this->add_responsive_control(
			'nav_gap',
			array(
				'label'      => __( 'Navigation Gap', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'default'    => array(
					'size' => '',
					'unit' => 'px',
				),
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .woocommerce' => 'gap: {{SIZE}}{{UNIT}}',
				),
			)
		);

		$this->add_responsive_control(
			'nav_items_gap',
			array(
				'label'      => __( 'Tabs Gap', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'default'    => array(
					'size' => '',
					'unit' => 'px',
				),
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .woocommerce-MyAccount-navigation ul' => 'gap: {{SIZE}}{{UNIT}}',
				),
			)
		);

		$this->add_control(
			'nav_tabs_position',
			[
				'label' => esc_html__( 'Tabs Position', 'trx-wcext' ),
				'type' => Controls_Manager::CHOOSE,
				'options' => [
					'start' => [
						'title' => esc_html__( 'Start', 'trx-wcext' ),
						'icon' => "eicon-align-start-h",
					],
					'center' => [
						'title' => esc_html__( 'Center', 'trx-wcext' ),
						'icon' => 'eicon-align-center-h',
					],
					'end' => [
						'title' => esc_html__( 'End', 'trx-wcext' ),
						'icon' => "eicon-align-end-h",
					],
					'stretch' => [
						'title' => esc_html__( 'Stretch', 'trx-wcext' ),
						'icon' => 'eicon-align-stretch-h',
					],
				],
				'condition' => [
					'nav_position' => 'top',
				],
				'selectors' => [
					'{{WRAPPER}}' => '{{VALUE}}',
				],
				'selectors_dictionary' => [
					'start' => '--trx-wcext-my-account-tabs-justify: flex-start; --trx-wcext-my-account-tabs-grow: 0',
					'center' => '--trx-wcext-my-account-tabs-justify: center; --trx-wcext-my-account-tabs-grow: 0',
					'end' => '--trx-wcext-my-account-tabs-justify: flex-end; --trx-wcext-my-account-tabs-grow: 0',
					'stretch' => '--trx-wcext-my-account-tabs-justify: space-between; --trx-wcext-my-account-tabs-grow: 1',
				],
			]
		);

		$this->add_responsive_control(
			'nav_tabs_alignment',
			[
				'label' => esc_html__( 'Tabs Alignment', 'trx-wcext' ),
				'type' => Controls_Manager::CHOOSE,
				'options' => [
					'left' => [
						'title' => esc_html__( 'Left', 'trx-wcext' ),
						'icon' => 'eicon-text-align-left',
					],
					'center' => [
						'title' => esc_html__( 'Center', 'trx-wcext' ),
						'icon' => 'eicon-text-align-center',
					],
					'right' => [
						'title' => esc_html__( 'Right', 'trx-wcext' ),
						'icon' => 'eicon-text-align-right',
					],
				],
				'selectors' => [
					$this->navigation_link_selectors() => 'text-align: {{VALUE}};'
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'nav_items_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'global'   => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
				'selector' => $this->navigation_link_selectors(),
			)
		);

		$this->start_controls_tabs( 'nav_style_tabs' );

		$this->start_controls_tab(
			'nav_style_tab_normal',
			array(
				'label' => __( 'Normal', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'nav_items_text_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					$this->navigation_link_selectors() => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'nav_items_bg',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => $this->navigation_link_selectors(),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'        => 'nav_items_border',
				'label'       => __( 'Border', 'trx-wcext' ),
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => $this->navigation_link_selectors(),
			)
		);

		$this->add_responsive_control(
			'nav_items_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					$this->navigation_link_selectors() => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'nav_items_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					$this->navigation_link_selectors() => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'nav_style_tab_hover',
			array(
				'label' => __( 'Hover', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'nav_items_text_color_hover',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					$this->navigation_link_selectors( ':hover' ) => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'nav_items_bg_hover',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => $this->navigation_link_selectors( ':hover' ),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'        => 'nav_items_border_hover',
				'label'       => __( 'Border', 'trx-wcext' ),
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => $this->navigation_link_selectors( ':hover' ),
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'nav_style_tab_active',
			array(
				'label' => __( 'Active', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'nav_items_text_color_active',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					$this->navigation_link_selectors( '.is-active' ) => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'nav_items_bg_active',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => $this->navigation_link_selectors( '.is-active' ),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'        => 'nav_items_border_active',
				'label'       => __( 'Border', 'trx-wcext' ),
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => $this->navigation_link_selectors( '.is-active' ),
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	/**
	 * Return a common sections selector.
	 *
	 * @return string  Selector for My Account navigation and content sections.
	 */
	private function common_sections_selectors() {
		return '{{WRAPPER}} .woocommerce-MyAccount-content';
	}

	/**
	 * Register common sections controls in the Style tab.
	 */
	protected function register_style_common_sections_controls() {

		$this->start_controls_section(
			'sections_style_section',
			array(
				'label' => __( 'Sections', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'sections_bg',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => $this->common_sections_selectors(),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'        => 'sections_border',
				'label'       => __( 'Border', 'trx-wcext' ),
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => $this->common_sections_selectors(),
			)
		);

		$this->add_responsive_control(
			'sections_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					$this->common_sections_selectors() => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}; overflow: hidden;',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'sections_shadow',
				'selector' => $this->common_sections_selectors(),
			)
		);

		$this->add_responsive_control(
			'sections_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					$this->common_sections_selectors() => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'sections_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					$this->common_sections_selectors() => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'sections_inner_gap',
			array(
				'label'      => __( 'Inner Gap', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'range'      => array(
					'em'  => array( 'min' => 0, 'max' => 10, 'step' => 0.1 ),
					'rem' => array( 'min' => 0, 'max' => 10, 'step' => 0.1 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .woocommerce-MyAccount-content p + section'
					. ', {{WRAPPER}} .woocommerce-MyAccount-content section + section'
					. ', {{WRAPPER}} .woocommerce-MyAccount-content section + button' => 'margin-top: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Register common headings, texts and links controls in the Style tab.
	 */
	protected function register_style_common_headings_controls() {

		$this->start_controls_section(
			'headings_and_text_style_section',
			array(
				'label' => __( 'Headings, Texts, Links', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->start_controls_tabs( 'headings_and_texts_style_tabs' );

		$this->start_controls_tab(
			'headings_and_texts_style_tab_headings',
			array(
				'label' => __( 'Heading', 'trx-wcext' ),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'headings_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'global'   => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
				'selector' => '{{WRAPPER}} .woocommerce-MyAccount-content h2, {{WRAPPER}} .woocommerce-MyAccount-content h3',
			)
		);

		$this->add_control(
			'headings_text_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .woocommerce-MyAccount-content h2, {{WRAPPER}} .woocommerce-MyAccount-content h3' => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Text_Stroke::get_type(),
			[
				'name'     => 'headings_text_stroke',
				'selector' => '{{WRAPPER}} .woocommerce-MyAccount-content h2, {{WRAPPER}} .woocommerce-MyAccount-content h3',
			]
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			array(
				'name'     => 'headings_text_shadow',
				'selector' => '{{WRAPPER}} .woocommerce-MyAccount-content h2, {{WRAPPER}} .woocommerce-MyAccount-content h3',
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'headings_and_texts_style_tab_text',
			array(
				'label' => __( 'Text', 'trx-wcext' ),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'text_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'global'   => [
					'default' => Global_Typography::TYPOGRAPHY_TEXT,
				],
				'selector' => '{{WRAPPER}} .woocommerce-MyAccount-content',
			)
		);

		$this->add_control(
			'text_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .woocommerce-MyAccount-content' => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Text_Stroke::get_type(),
			[
				'name'     => 'text_stroke',
				'selector' => '{{WRAPPER}} .woocommerce-MyAccount-content',
			]
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			array(
				'name'     => 'text_shadow',
				'selector' => '{{WRAPPER}} .woocommerce-MyAccount-content',
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'headings_and_texts_style_tab_links',
			array(
				'label' => __( 'Link', 'trx-wcext' ),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'links_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'global'   => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
				'selector' => '{{WRAPPER}} .woocommerce-MyAccount-content a:not(.button)',
			)
		);

		$this->add_control(
			'links_color',
			array(
				'label'     => __( 'Link Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .woocommerce-MyAccount-content a:not(.button)' => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Text_Stroke::get_type(),
			[
				'name'     => 'links_stroke',
				'selector' => '{{WRAPPER}} .woocommerce-MyAccount-content a:not(.button)',
			]
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			array(
				'name'     => 'links_shadow',
				'selector' => '{{WRAPPER}} .woocommerce-MyAccount-content a:not(.button)',
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'headings_and_texts_style_tab_links_hover',
			array(
				'label' => __( 'Link Hover', 'trx-wcext' ),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'links_hover_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'global'   => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
				'selector' => '{{WRAPPER}} .woocommerce-MyAccount-content a:not(.button):hover, {{WRAPPER}} .woocommerce-MyAccount-content a:not(.button):focus',
			)
		);

		$this->add_control(
			'links_hover_color',
			array(
				'label'     => __( 'Link Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .woocommerce-MyAccount-content a:not(.button):hover, {{WRAPPER}} .woocommerce-MyAccount-content a:not(.button):focus' => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Text_Stroke::get_type(),
			[
				'name'     => 'links_hover_stroke',
				'selector' => '{{WRAPPER}} .woocommerce-MyAccount-content a:not(.button):hover, {{WRAPPER}} .woocommerce-MyAccount-content a:not(.button):focus',
			]
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			array(
				'name'     => 'links_hover_shadow',
				'selector' => '{{WRAPPER}} .woocommerce-MyAccount-content a:not(.button):hover, {{WRAPPER}} .woocommerce-MyAccount-content a:not(.button):focus',
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		// Password strength meter styles
		$this->add_control(
			'password_strength_meter_heading',
			array(
				'label'     => __( 'Password Strength Meter', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'password_strength_meter_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'global'   => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
				'selector' => '{{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-password-strength',
			)
		);

		$this->add_responsive_control(
			'password_strength_meter_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-password-strength' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'password_strength_meter_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-password-strength' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'password_strength_meter_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-password-strength' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->start_controls_tabs( 'password_strength_meter_style_tabs' );

		$this->start_controls_tab(
			'password_strength_meter_tab_short',
			array(
				'label' => __( 'Very Weak', 'trx-wcext' ),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'password_strength_meter_bg_short',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-password-strength.short',
			)
		);

		$this->add_control(
			'password_strength_meter_text_color_short',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-password-strength.short' => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'        => 'password_strength_meter_border_short',
				'label'       => __( 'Border', 'trx-wcext' ),
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => '{{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-password-strength.short',
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'password_strength_meter_box_shadow_short',
				'selector' => '{{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-password-strength.short',
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'password_strength_meter_tab_bad',
			array(
				'label' => __( 'Weak', 'trx-wcext' ),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'password_strength_meter_bg_bad',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-password-strength.bad',
			)
		);

		$this->add_control(
			'password_strength_meter_text_color_bad',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-password-strength.bad' => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'        => 'password_strength_meter_border_bad',
				'label'       => __( 'Border', 'trx-wcext' ),
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => '{{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-password-strength.bad',
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'password_strength_meter_box_shadow_bad',
				'selector' => '{{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-password-strength.bad',
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'password_strength_meter_tab_good',
			array(
				'label' => __( 'Medium', 'trx-wcext' ),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'password_strength_meter_bg_good',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-password-strength.good',
			)
		);

		$this->add_control(
			'password_strength_meter_text_color_good',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-password-strength.good' => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'        => 'password_strength_meter_border_good',
				'label'       => __( 'Border', 'trx-wcext' ),
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => '{{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-password-strength.good',
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'password_strength_meter_box_shadow_good',
				'selector' => '{{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-password-strength.good',
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'password_strength_meter_tab_strong',
			array(
				'label' => __( 'Strong', 'trx-wcext' ),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'password_strength_meter_bg_strong',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-password-strength.strong',
			)
		);

		$this->add_control(
			'password_strength_meter_text_color_strong',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-password-strength.strong' => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'        => 'password_strength_meter_border_strong',
				'label'       => __( 'Border', 'trx-wcext' ),
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => '{{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-password-strength.strong',
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'password_strength_meter_box_shadow_strong',
				'selector' => '{{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-password-strength.strong',
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		// Password hint styles
		$this->add_control(
			'password_hint_heading',
			array(
				'label'     => __( 'Password Hint', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'password_hint_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'global'   => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
				'selector' => '{{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-password-hint',
			)
		);

		$this->add_control(
			'password_hint_text_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-password-hint' => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_responsive_control(
			'password_hint_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-password-hint' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Return a common buttons selector.
	 *
	 * @param string $state  Pseudo-class state: normal (or empty) | :hover
	 *
	 * @return string  Selector for buttons in the My Account content area.
	 */
	private function common_buttons_selectors( $state = '' ) {
		if ( $state === 'normal' ) {
			$state = '';
		}
		return '{{WRAPPER}} .woocommerce-MyAccount-content .button' . $state;
	}

	/**
	 * Register common buttons controls in the Style tab.
	 */
	protected function register_style_common_buttons_controls() {

		$this->start_controls_section(
			'buttons_style_section',
			array(
				'label' => __( 'Buttons', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'buttons_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'global'   => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
				'selector' => $this->common_buttons_selectors(),
			)
		);

		$this->start_controls_tabs( 'buttons_style_tabs' );

		$this->start_controls_tab(
			'buttons_style_tab_normal',
			array(
				'label' => __( 'Normal', 'trx-wcext' ),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'buttons_bg',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => $this->common_buttons_selectors(),
			)
		);

		$this->add_control(
			'buttons_text_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					$this->common_buttons_selectors() => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'        => 'buttons_border',
				'label'       => __( 'Border', 'trx-wcext' ),
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => $this->common_buttons_selectors(),
			)
		);

		$this->add_responsive_control(
			'buttons_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					$this->common_buttons_selectors() => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'buttons_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					$this->common_buttons_selectors() => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'buttons_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					$this->common_buttons_selectors() => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'buttons_box_shadow',
				'selector' => $this->common_buttons_selectors(),
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'buttons_style_tab_hover',
			array(
				'label' => __( 'Hover', 'trx-wcext' ),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'buttons_bg_hover',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => $this->common_buttons_selectors( ':hover' ),
			)
		);

		$this->add_control(
			'buttons_text_color_hover',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					$this->common_buttons_selectors( ':hover' ) => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_control(
			'buttons_border_color_hover',
			array(
				'label'     => __( 'Border Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					$this->common_buttons_selectors( ':hover' ) => 'border-color: {{VALUE}}',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'buttons_box_shadow_hover',
				'selector' => $this->common_buttons_selectors( ':hover' ),
			)
		);

		$this->add_control(
			'buttons_animation_hover',
			array(
				'label'              => __( 'Animation', 'trx-wcext' ),
				'type'               => Controls_Manager::HOVER_ANIMATION,
				'frontend_available' => true,
				'render_type'        => 'template',
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	/**
	 * Return a common fields selector.
	 *
	 * @param string $state  Pseudo-class or pseudo-element state appended to each selector.
	 *
	 * @return string  Selector for input fields in the My Account content area.
	 */
	private function common_fields_selectors( $state = '' ) {
		if ( $state === 'normal' ) {
			$state = '';
		}
		return  '{{WRAPPER}} .woocommerce-MyAccount-content input[type="text"]' . $state
			. ', {{WRAPPER}} .woocommerce-MyAccount-content input[type="email"]' . $state
			. ', {{WRAPPER}} .woocommerce-MyAccount-content input[type="url"]' . $state
			. ', {{WRAPPER}} .woocommerce-MyAccount-content input[type="tel"]' . $state
			. ', {{WRAPPER}} .woocommerce-MyAccount-content input[type="password"]' . $state
			. ', {{WRAPPER}} .woocommerce-MyAccount-content select' . $state
			. ', {{WRAPPER}} .woocommerce-MyAccount-content textarea' . $state
			. ', {{WRAPPER}} .woocommerce-MyAccount-content .select2-container span.select2-selection' . $state
			. ( strpos( $state, ':focus' ) !== false ? ', {{WRAPPER}} .woocommerce-MyAccount-content .select2-container--open span.select2-selection' : '' );
	}

	/**
	 * Return a common labels selector.
	 *
	 * @param string $state  Pseudo-class or inner-element suffix.
	 *
	 * @return string  Selector for labels in the My Account content area.
	 */
	private function common_labels_selectors( $state = '' ) {
		return  '{{WRAPPER}} .woocommerce-MyAccount-content label:first-child' . $state
			. ', {{WRAPPER}} .woocommerce-MyAccount-content :not(input[type="checkbox"]) + label' . $state
			. ', {{WRAPPER}} .woocommerce-MyAccount-content :not(input[type="radio"]) + label' . $state;
	}

	/**
	 * Register common input fields controls in the Style tab.
	 */
	protected function register_style_common_fields_controls() {

		$this->start_controls_section(
			'fields_style_section',
			array(
				'label' => __( 'Input Fields', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'fields_columns_width',
			array(
				'label'      => __( 'Two Columns Width', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'range'      => array(
					'px'  => array( 'min' => 0, 'max' => 1000 ),
					'em'  => array( 'min' => 0, 'max' => 100, 'step' => 0.1 ),
					'rem' => array( 'min' => 0, 'max' => 100, 'step' => 0.1 ),
				),
				'default'    => array(
					'unit' => '%',
				),
				'selectors'  => array(
					'{{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-EditAccountForm' => '--trx-wcext-my-account-form-column-width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'fields_rows_gap',
			array(
				'label'      => __( 'Rows Gap', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'range'      => array(
					'px'  => array( 'min' => 0, 'max' => 100 ),
					'em'  => array( 'min' => 0, 'max' => 10, 'step' => 0.1 ),
					'rem' => array( 'min' => 0, 'max' => 10, 'step' => 0.1 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-EditAccountForm' => '--trx-wcext-my-account-form-row-gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'fields_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'global'   => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
				'selector' => $this->common_fields_selectors(),
			)
		);

		$this->start_controls_tabs( 'fields_style_tabs' );

		$this->start_controls_tab(
			'fields_style_tab_normal',
			array(
				'label' => __( 'Normal', 'trx-wcext' ),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'fields_bg',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => $this->common_fields_selectors(),
			)
		);

		$this->add_control(
			'fields_text_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					$this->common_fields_selectors() => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_control(
			'fields_placeholder_color',
			array(
				'label'     => __( 'Placeholder Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					$this->common_fields_selectors( '::placeholder' ) => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'        => 'fields_border',
				'label'       => __( 'Border', 'trx-wcext' ),
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => $this->common_fields_selectors(),
			)
		);

		$this->add_responsive_control(
			'fields_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					$this->common_fields_selectors() => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'fields_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					$this->common_fields_selectors() => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'fields_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					$this->common_fields_selectors() => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'fields_box_shadow',
				'selector' => $this->common_fields_selectors(),
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'fields_style_tab_focus',
			array(
				'label' => __( 'Focus', 'trx-wcext' ),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'fields_bg_focus',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => $this->common_fields_selectors( ':focus' ),
			)
		);

		$this->add_control(
			'fields_text_color_focus',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					$this->common_fields_selectors( ':focus' ) => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_control(
			'fields_placeholder_color_focus',
			array(
				'label'     => __( 'Placeholder Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					$this->common_fields_selectors( ':focus::placeholder' ) => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_control(
			'fields_border_color_focus',
			array(
				'label'     => __( 'Border Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					$this->common_fields_selectors( ':focus' ) => 'border-color: {{VALUE}}',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'fields_box_shadow_focus',
				'selector' => $this->common_fields_selectors( ':focus' ),
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		// Labels
		$this->add_control(
			'labels_heading',
			array(
				'label'     => __( 'Field Labels', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'labels_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'global'   => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
				'selector' => $this->common_labels_selectors(),
			)
		);

		$this->add_control(
			'labels_text_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					$this->common_labels_selectors() => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			array(
				'name'     => 'labels_text_shadow',
				'selector' => $this->common_labels_selectors(),
			)
		);

		// Description
		$this->add_control(
			'field_description_heading',
			array(
				'label'     => __( 'Field Description', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'field_description_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'global'   => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
				'selector' => '{{WRAPPER}} .woocommerce-MyAccount-content input + span[id$="description"]',
			)
		);

		$this->add_control(
			'field_description_text_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .woocommerce-MyAccount-content input + span[id$="description"]' => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			array(
				'name'     => 'field_description_text_shadow',
				'selector' => '{{WRAPPER}} .woocommerce-MyAccount-content input + span[id$="description"]',
			)
		);

		// Legend
		$this->add_control(
			'legend_heading',
			array(
				'label'     => __( 'Fieldset Legend', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'legend_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'global'   => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
				'selector' => '{{WRAPPER}} .woocommerce-MyAccount-content fieldset legend'
			)
		);

		$this->add_control(
			'legend_text_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .woocommerce-MyAccount-content fieldset legend' => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			array(
				'name'     => 'legend_text_shadow',
				'selector' => '{{WRAPPER}} .woocommerce-MyAccount-content fieldset legend',
			)
		);

		$this->add_responsive_control(
			'legend_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .woocommerce-MyAccount-content fieldset legend' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Return a selector of the built-in WooCommerce info messages.
	 *
	 * @param string $state  Pseudo-class or pseudo-element appended to the selector.
	 *
	 * @return string  Selector for the ".woocommerce-info" blocks inside the widget.
	 */
	private function notice_selectors( $state = '' ) {
		if ( $state === 'normal' ) {
			$state = '';
		}
		return '{{WRAPPER}} .woocommerce-info' . $state;
	}

	/**
	 * Return a selector of the info message icon.
	 *
	 * Both the default icon (a pseudo-element with a glyph of the WooCommerce icon font)
	 * and the custom icon added by the widget are matched: only one of them is displayed
	 * at a time, so the same styles can be applied to both.
	 *
	 * @return string  Selector for the icon of the info messages.
	 */
	private function notice_icon_selectors( $inner = '' ) {
		$inner = '' !== $inner ? ' ' . $inner : '';
		return $this->notice_selectors( ':before' ) . $inner
			. ', ' . $this->notice_selectors( ' .trx-wcext-my-account-notice-icon' ) . $inner;
	}

	/**
	 * Return a selector of the inline button of the info messages.
	 *
	 * @param string $state  Pseudo-class state appended to the selector.
	 *
	 * @return string  Selector for the buttons inside the info messages.
	 */
	private function notice_button_selectors( $state = '' ) {
		if ( $state === 'normal' ) {
			$state = '';
		}
		if ( $state === ':hover' ) {
			return $this->notice_selectors( ' .button:hover' ) . ', ' . $this->notice_selectors( ' .button:focus' );
		}
		return $this->notice_selectors( ' .button' . $state );
	}

	/**
	 * Register info messages controls in the Style tab.
	 */
	protected function register_style_notices_controls() {

		$this->start_controls_section(
			'notices_style_section',
			array(
				'label' => __( 'Info Messages', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'notice_description',
			array(
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'Styles of the built-in WooCommerce messages, for example "No downloads available yet." on the "Downloads" tab.', 'trx-wcext' ),
				'content_classes' => 'elementor-descriptor',
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'notice_bg',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => $this->notice_selectors(),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'        => 'notice_border',
				'label'       => __( 'Border', 'trx-wcext' ),
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => $this->notice_selectors(),
			)
		);

		$this->add_responsive_control(
			'notice_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					$this->notice_selectors() => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'notice_box_shadow',
				'selector' => $this->notice_selectors(),
			)
		);

		$this->add_responsive_control(
			'notice_padding',
			array(
				'label'       => __( 'Padding', 'trx-wcext' ),
				'description' => __( 'The icon is placed inside the left padding: it is inset from the left edge by the same distance as the content from the right edge. That is why the left padding is never smaller than the room the icon needs - increase it to move the text further from the icon.', 'trx-wcext' ),
				'type'        => Controls_Manager::DIMENSIONS,
				'size_units'  => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'   => array(
					// Written as separate custom properties, because the position of the icon
					// is bound to the top and the right paddings of the content
					$this->notice_selectors() => '--trx-wcext-my-account-notice-padding-top: {{TOP}}{{UNIT}};'
						. ' --trx-wcext-my-account-notice-padding-right: {{RIGHT}}{{UNIT}};'
						. ' --trx-wcext-my-account-notice-padding-bottom: {{BOTTOM}}{{UNIT}};'
						. ' --trx-wcext-my-account-notice-padding-left: {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'notice_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					$this->notice_selectors() => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		/* Icon */

		$this->add_control(
			'notice_icon_heading',
			array(
				'label'     => __( 'Icon', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'notice_icon_hide',
			array(
				'label'        => __( 'Hide Icon', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Yes', 'trx-wcext' ),
				'label_off'    => __( 'No', 'trx-wcext' ),
				'return_value' => 'yes',
				'default'      => '',
				// The switcher also changes the markup (the custom icon is not inserted at all
				// when it is on), so it must not be treated as a pure style control: Elementor
				// keeps style controls out of the widget settings in the frontend requests, and
				// then the "notice_icon_hide!" condition of the icon control below can never be
				// met - the chosen icon would be dropped from the settings and never rendered
				'render_type'  => 'template',
				'selectors'    => array(
					$this->notice_icon_selectors() => 'display: none;',
					// Free the room that the left padding of the content reserves for the icon
					$this->notice_selectors()      => '--trx-wcext-my-account-notice-icon-box-size: 0px;'
						. ' --trx-wcext-my-account-notice-icon-indent: 0px;',
				),
			)
		);

		$this->add_control(
			'notice_icon',
			array(
				'label'       => __( 'Icon', 'trx-wcext' ),
				'description' => __( 'Leave empty to use the default WooCommerce icon.', 'trx-wcext' ),
				'type'        => Controls_Manager::ICONS,
				'default'     => [],
				'condition'   => array(
					'notice_icon_hide!' => 'yes',
				),
			)
		);

		$this->add_responsive_control(
			'notice_icon_size',
			array(
				'label'      => __( 'Icon Size', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'range'      => array(
					'px'  => array( 'min' => 8, 'max' => 100 ),
					'em'  => array( 'min' => 0.5, 'max' => 10, 'step' => 0.1 ),
					'rem' => array( 'min' => 0.5, 'max' => 10, 'step' => 0.1 ),
				),
				'selectors'  => array(
					$this->notice_selectors() => '--trx-wcext-my-account-notice-icon-size: {{SIZE}}{{UNIT}};',
				),
				'condition'  => array(
					'notice_icon_hide!' => 'yes',
				),
			)
		);

		$this->add_responsive_control(
			'notice_icon_box_size',
			array(
				'label'       => __( 'Icon Box Size', 'trx-wcext' ),
				'description' => __( 'Width and height of the area around the icon. Equals the icon size when empty. The left padding of the content is calculated from this size, so the text is never overlapped by the icon.', 'trx-wcext' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'range'       => array(
					'px'  => array( 'min' => 8, 'max' => 200 ),
					'em'  => array( 'min' => 0.5, 'max' => 20, 'step' => 0.1 ),
					'rem' => array( 'min' => 0.5, 'max' => 20, 'step' => 0.1 ),
				),
				'selectors'   => array(
					$this->notice_selectors() => '--trx-wcext-my-account-notice-icon-box-size: {{SIZE}}{{UNIT}};',
				),
				'condition'   => array(
					'notice_icon_hide!' => 'yes',
				),
			)
		);

		$this->add_responsive_control(
			'notice_icon_offset_x',
			array(
				'label'       => __( 'Icon Offset X', 'trx-wcext' ),
				'description' => __( 'Horizontal shift of the icon from its default position. Does not affect the left padding of the content.', 'trx-wcext' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'range'       => array(
					'px'  => array( 'min' => -100, 'max' => 100 ),
					'em'  => array( 'min' => -10, 'max' => 10, 'step' => 0.1 ),
					'rem' => array( 'min' => -10, 'max' => 10, 'step' => 0.1 ),
				),
				'selectors'   => array(
					$this->notice_selectors() => '--trx-wcext-my-account-notice-icon-offset-x: {{SIZE}}{{UNIT}};',
				),
				'condition'   => array(
					'notice_icon_hide!' => 'yes',
				),
			)
		);

		$this->add_responsive_control(
			'notice_icon_offset_y',
			array(
				'label'       => __( 'Icon Offset Y', 'trx-wcext' ),
				'description' => __( 'Vertical shift of the icon from its default position - the level of the first line of the text.', 'trx-wcext' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'range'       => array(
					'px'  => array( 'min' => -100, 'max' => 100 ),
					'em'  => array( 'min' => -10, 'max' => 10, 'step' => 0.1 ),
					'rem' => array( 'min' => -10, 'max' => 10, 'step' => 0.1 ),
				),
				'selectors'   => array(
					$this->notice_selectors() => '--trx-wcext-my-account-notice-icon-offset-y: {{SIZE}}{{UNIT}};',
				),
				'condition'   => array(
					'notice_icon_hide!' => 'yes',
				),
			)
		);

		$this->add_control(
			'notice_icon_color',
			array(
				'label'     => __( 'Icon Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					$this->notice_icon_selectors()        => 'color: {{VALUE}};',
					$this->notice_icon_selectors( 'svg' ) => 'fill: {{VALUE}};',
				),
				'condition' => array(
					'notice_icon_hide!' => 'yes',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'      => 'notice_icon_bg',
				'label'     => __( 'Icon Background', 'trx-wcext' ),
				'types'     => array( 'none', 'classic', 'gradient' ),
				'selector'  => $this->notice_icon_selectors(),
				'condition' => array(
					'notice_icon_hide!' => 'yes',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'        => 'notice_icon_border',
				'label'       => __( 'Icon Border', 'trx-wcext' ),
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => $this->notice_icon_selectors(),
				'condition'   => array(
					'notice_icon_hide!' => 'yes',
				),
			)
		);

		$this->add_responsive_control(
			'notice_icon_border_radius',
			array(
				'label'      => __( 'Icon Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					$this->notice_icon_selectors() => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
				'condition'  => array(
					'notice_icon_hide!' => 'yes',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'      => 'notice_icon_box_shadow',
				'selector'  => $this->notice_icon_selectors(),
				'condition' => array(
					'notice_icon_hide!' => 'yes',
				),
			)
		);

		$this->add_responsive_control(
			'notice_icon_padding',
			array(
				'label'      => __( 'Icon Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					$this->notice_icon_selectors() => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
				'condition'  => array(
					'notice_icon_hide!' => 'yes',
				),
			)
		);

		$this->add_responsive_control(
			'notice_icon_margin',
			array(
				'label'      => __( 'Icon Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					$this->notice_icon_selectors() => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
				'condition'  => array(
					'notice_icon_hide!' => 'yes',
				),
			)
		);

		/* Text */

		$this->add_control(
			'notice_text_heading',
			array(
				'label'     => __( 'Text', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'notice_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'selector' => $this->notice_selectors(),
			)
		);

		$this->add_control(
			'notice_text_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					$this->notice_selectors() => 'color: {{VALUE}};',
				),
			)
		);

		/* Button */

		$this->add_control(
			'notice_button_heading',
			array(
				'label'     => __( 'Button', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'notice_button_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'global'   => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
				'selector' => $this->notice_button_selectors(),
			)
		);

		$this->add_responsive_control(
			'notice_button_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					$this->notice_button_selectors() => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'notice_button_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					$this->notice_button_selectors() => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'notice_button_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					$this->notice_button_selectors() => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->start_controls_tabs( 'notice_button_style_tabs' );

		$this->start_controls_tab(
			'notice_button_style_tab_normal',
			array(
				'label' => __( 'Normal', 'trx-wcext' ),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'notice_button_bg',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => $this->notice_button_selectors(),
			)
		);

		$this->add_control(
			'notice_button_text_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					$this->notice_button_selectors() => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'        => 'notice_button_border',
				'label'       => __( 'Border', 'trx-wcext' ),
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => $this->notice_button_selectors(),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'notice_button_box_shadow',
				'selector' => $this->notice_button_selectors(),
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'notice_button_style_tab_hover',
			array(
				'label' => __( 'Hover', 'trx-wcext' ),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'notice_button_bg_hover',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => $this->notice_button_selectors( ':hover' ),
			)
		);

		$this->add_control(
			'notice_button_text_color_hover',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					$this->notice_button_selectors( ':hover' ) => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'notice_button_border_color_hover',
			array(
				'label'     => __( 'Border Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					$this->notice_button_selectors( ':hover' ) => 'border-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'notice_button_box_shadow_hover',
				'selector' => $this->notice_button_selectors( ':hover' ),
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	/**
	 * Return a navigation link selector.
	 *
	 * @param string $state  Pseudo-class state appended to the anchor selector.
	 *
	 * @return string  Selector for navigation links.
	 */
	private function navigation_link_selectors( $state = '' ) {
		return '{{WRAPPER}} .woocommerce-MyAccount-navigation ul li' . ( substr( $state, 0, 1 ) != ':' ? $state : '' ) . ' a' . ( substr( $state, 0, 1 ) == ':' ? $state : '' );
	}

	/**
	 * Register tables style controls in the Style tab.
	 */
	protected function register_style_tables_controls() {

		$this->start_controls_section(
			'tables_style_section',
			array(
				'label' => __( 'Tables', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->start_controls_tabs( 'tables_style_tabs' );

		$this->start_controls_tab(
			'tables_style_tab_general',
			array(
				'label' => __( 'General', 'trx-wcext' ),
			)
		);

		// Table border
		$this->add_control(
			'tables_border_heading',
			array(
				'label'     => __( 'Table', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
			)
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'        => 'tables_border',
				'label'       => __( 'Table Border', 'trx-wcext' ),
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => '{{WRAPPER}} .woocommerce-MyAccount-content table.shop_table',
			)
		);

		// Rows border
		$this->add_control(
			'tables_rows_border_heading',
			array(
				'label'     => __( 'Rows', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'        => 'tables_rows_border',
				'label'       => __( 'Rows Border', 'trx-wcext' ),
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => '{{WRAPPER}} .woocommerce-MyAccount-content table.shop_table td, {{WRAPPER}} .woocommerce-MyAccount-content table.shop_table th',
			)
		);

		// Cell padding
		$this->add_control(
			'tables_cell_padding_heading',
			array(
				'label'     => __( 'Cells', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);
		$this->add_responsive_control(
			'tables_cell_padding',
			array(
				'label'      => __( 'Cell Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'separator'  => 'before',
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .woocommerce-MyAccount-content table.shop_table th, {{WRAPPER}} .woocommerce-MyAccount-content table.shop_table td' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'tables_style_tab_thead',
			array(
				'label' => __( 'THead', 'trx-wcext' ),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'tables_header_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'global'   => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
				'selector' => '{{WRAPPER}} .woocommerce-MyAccount-content table.shop_table thead th',
			)
		);

		$this->add_control(
			'tables_header_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .woocommerce-MyAccount-content table.shop_table thead th' => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'tables_header_bg',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .woocommerce-MyAccount-content table.shop_table thead tr',
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'tables_style_tab_tbody',
			array(
				'label' => __( 'TBody', 'trx-wcext' ),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'tables_body_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'global'   => [
					'default' => Global_Typography::TYPOGRAPHY_TEXT,
				],
				'selector' => '{{WRAPPER}} .woocommerce-MyAccount-content table.shop_table tbody td'
							. ', {{WRAPPER}} .woocommerce-MyAccount-content table.shop_table tbody th',
			)
		);

		$this->add_control(
			'tables_body_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .woocommerce-MyAccount-content table.shop_table tbody td'
					. ', {{WRAPPER}} .woocommerce-MyAccount-content table.shop_table tbody th' => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_control(
			'tables_body_links_color',
			array(
				'label'     => __( 'Links Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .woocommerce-MyAccount-content table.shop_table tbody td a:not(.button)'
					. ', {{WRAPPER}} .woocommerce-MyAccount-content table.shop_table tbody th a:not(.button)' => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_control(
			'tables_body_links_hover',
			array(
				'label'     => __( 'Links Hover', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .woocommerce-MyAccount-content table.shop_table tbody td a:not(.button):hover'
					. ', {{WRAPPER}} .woocommerce-MyAccount-content table.shop_table tbody td a:not(.button):focus'
					. ', {{WRAPPER}} .woocommerce-MyAccount-content table.shop_table tbody th a:not(.button):hover'
					. ', {{WRAPPER}} .woocommerce-MyAccount-content table.shop_table tbody th a:not(.button):focus' => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'tables_body_bg',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .woocommerce-MyAccount-content table.shop_table tbody tr',
			)
		);

		$this->add_control(
			'tables_alt_row_bg',
			array(
				'label'     => __( 'Alternating Row Background', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .woocommerce-MyAccount-content table.shop_table tbody tr:nth-child(even)' => 'background-color: {{VALUE}}',
				),
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'tables_style_tab_tfoot',
			array(
				'label' => __( 'TFoot', 'trx-wcext' ),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'tables_footer_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'global'   => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
				'selector' => '{{WRAPPER}} .woocommerce-MyAccount-content table.shop_table tfoot th'
							. ', {{WRAPPER}} .woocommerce-MyAccount-content table.shop_table tfoot td',
			)
		);

		$this->add_control(
			'tables_footer_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .woocommerce-MyAccount-content table.shop_table tfoot th'
					. ', {{WRAPPER}} .woocommerce-MyAccount-content table.shop_table tfoot td'  => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'tables_footer_bg',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .woocommerce-MyAccount-content table.shop_table tfoot tr',
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	/**
	 * Register addresses style controls in the Style tab.
	 */
	protected function register_style_addresses_controls() {

		$this->start_controls_section(
			'addresses_style_section',
			array(
				'label' => __( 'Addresses', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->start_controls_tabs( 'addresses_style_tabs' );

		$this->start_controls_tab(
			'addresses_style_tab_card',
			array(
				'label' => __( 'Cards', 'trx-wcext' ),
			)
		);

		$this->add_responsive_control(
			'addresses_card_gap',
			array(
				'label'      => __( 'Gap', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'default'    => array(
					'size' => '',
					'unit' => 'px',
				),
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-Addresses'
					. ', {{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-columns--addresses' => '--trx-wcext-my-account-addresses-gap: {{SIZE}}{{UNIT}}',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'addresses_card_bg',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-Address'
							. ', {{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-column--billing-address'
							. ', {{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-column--shipping-address',

			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'        => 'addresses_card_border',
				'label'       => __( 'Border', 'trx-wcext' ),
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => '{{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-Address'
								. ', {{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-column--billing-address'
								. ', {{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-column--shipping-address',
			)
		);

		$this->add_responsive_control(
			'addresses_card_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-Address'
					. ', {{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-column--billing-address'
					. ', {{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-column--shipping-address' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}; overflow: hidden;',
				),
			)
		);

		$this->add_responsive_control(
			'addresses_card_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-Address'
					. ', {{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-column--billing-address'
					. ', {{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-column--shipping-address' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'addresses_card_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-Address'
					. ', {{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-column--billing-address'
					. ', {{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-column--shipping-address' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'addresses_card_header_heading',
			array(
				'label'      => __( 'Cards Header', 'trx-wcext' ),
				'type'       => Controls_Manager::HEADING,
				'separator'  => 'after',
			)
		);

		$this->add_control(
			'addresses_card_header_color',
			array(
				'label'      => __( 'Header Color', 'trx-wcext' ),
				'type'       => Controls_Manager::COLOR,
				'default'    => '',
				'selectors'  => array(
					'{{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-Address-title h2'
					. ', {{WRAPPER}} .woocommerce-columns--addresses .woocommerce-column__title h2' => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_responsive_control(
			'addresses_card_header_margin',
			array(
				'label'      => __( 'Header Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-Address-title'
					. ', {{WRAPPER}} .woocommerce-columns--addresses .woocommerce-column__title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'addresses_card_edit_link_heading',
			array(
				'label'      => __( 'Cards Edit Link', 'trx-wcext' ),
				'type'       => Controls_Manager::HEADING,
				'separator'  => 'after',
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'addresses_card_edit_link_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'global'   => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
				'selector' => '{{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-Address-title > a.edit'
			)
		);

		$this->add_control(
			'addresses_card_edit_link_color',
			array(
				'label'      => __( 'Text Color', 'trx-wcext' ),
				'type'       => Controls_Manager::COLOR,
				'default'    => '',
				'selectors'  => array(
					'{{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-Address-title > a.edit' => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_control(
			'addresses_card_edit_link_hover',
			array(
				'label'      => __( 'Hover Color', 'trx-wcext' ),
				'type'       => Controls_Manager::COLOR,
				'default'    => '',
				'selectors'  => array(
					'{{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-Address-title > a.edit:hover'
					. ', {{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-Address-title > a.edit:focus' => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_responsive_control(
			'addresses_card_edit_link_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-Address-title > a.edit' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'addresses_style_tab_address',
			array(
				'label' => __( 'Address', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'addresses_data_color',
			array(
				'label'      => __( 'Text Color', 'trx-wcext' ),
				'type'       => Controls_Manager::COLOR,
				'default'    => '',
				'selectors'  => array(
						'{{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-Address address'
					. ', {{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-columns--addresses address' => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'addresses_data_bg',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-Address address'
							. ', {{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-columns--addresses address'
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'        => 'addresses_data_border',
				'label'       => __( 'Border', 'trx-wcext' ),
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => '{{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-Address address'
								. ', {{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-columns--addresses address'
			)
		);

		$this->add_responsive_control(
			'addresses_data_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
						'{{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-Address address'
					. ', {{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-columns--addresses address' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}; overflow: hidden;',
				),
			)
		);

		$this->add_responsive_control(
			'addresses_data_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
						'{{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-Address address'
					. ', {{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-columns--addresses address' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'addresses_data_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
						'{{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-Address address'
					. ', {{WRAPPER}} .woocommerce-MyAccount-content .woocommerce-columns--addresses address' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	/*-----------------------------------------------------------------------------------*/
	/*	RENDER
	/*-----------------------------------------------------------------------------------*/

	/**
	 * Filter the WooCommerce account menu items to apply the widget settings:
	 * rename, reorder and hide the tabs according to the 'nav_tabs' repeater.
	 *
	 * The filter is attached just before the account layout is rendered, so the menu items
	 * added by other filters (including the Wishlist / Compare modules of this plugin) are
	 * already present in the list and can be reordered / hidden together with the native
	 * WooCommerce endpoints.
	 *
	 * @param array $items  Current menu items keyed by endpoint slug.
	 *
	 * @return array  Modified menu items.
	 */
	public function filter_account_menu_items( $items ) {
		if ( ! is_array( $items ) || empty( $items ) ) {
			return $items;
		}

		$settings = $this->get_settings_for_display();
		$rows     = ! empty( $settings['nav_tabs'] ) && is_array( $settings['nav_tabs'] ) ? $settings['nav_tabs'] : [];

		if ( empty( $rows ) ) {
			return $items;
		}

		$ordered   = [];
		$processed = [];

		foreach ( $rows as $row ) {
			$key = ! empty( $row['tab_key'] ) ? trim( $row['tab_key'] ) : '';

			// Skip empty rows, duplicates and the tabs that are not present in the menu
			// (a disabled module, a payment gateway without saved payment methods, etc.).
			if ( '' === $key || isset( $processed[ $key ] ) || ! isset( $items[ $key ] ) ) {
				continue;
			}

			$processed[ $key ] = true;

			// A hidden tab is simply not added to the resulting list.
			if ( ! empty( $row['tab_hide'] ) ) {
				continue;
			}

			// The "Log out" tab can be moved out of the navigation - in that case it's
			// rendered as a link after the title (see self::get_logout_html()).
			if ( 'customer-logout' === $key && ! empty( $row['tab_logout_position'] ) && 'after_title' === $row['tab_logout_position'] ) {
				continue;
			}

			$label = ! empty( $row['tab_label'] ) ? trim( $row['tab_label'] ) : '';

			$ordered[ $key ] = '' !== $label ? $label : $items[ $key ];
		}

		// Items that are not listed in the repeater (tabs added by third-party plugins or
		// the module tabs enabled after this widget was configured) keep their relative
		// order and are placed before the "Log out" item, as WooCommerce does by default.
		$rest = array_diff_key( $items, $processed );

		if ( ! empty( $rest ) ) {
			$result   = [];
			$inserted = false;

			foreach ( $ordered as $key => $label ) {
				if ( 'customer-logout' === $key ) {
					$result   = array_merge( $result, $rest );
					$inserted = true;
				}
				$result[ $key ] = $label;
			}

			$ordered = $inserted ? $result : array_merge( $result, $rest );
		}

		return $ordered;
	}

	/**
	 * Sets the `$gettext_modifications` property for section-title overrides.
	 * Only non-empty overrides are registered to avoid replacing text with empty string.
	 */
	protected function init_gettext_modifications() {
		$settings = $this->get_settings_for_display();

		$this->gettext_modifications = [];

		// The greeting is a part of the Dashboard layout, so it's stored in the
		// corresponding row of the 'nav_tabs' repeater.
		$dashboard_row   = $this->get_tab_row( $settings, 'dashboard' );
		$welcome_message = ! empty( $dashboard_row['tab_welcome_message'] ) ? $dashboard_row['tab_welcome_message'] : '';

		// Keys must match the original (untranslated) WooCommerce strings exactly,
		// because `filter_gettext()` compares against them. The dashboard greeting
		// uses positional placeholders (%1$s = user name, %2$s = logout URL), so we
		// also register the legacy non-positional variant for older WC versions.
		$overrides = [
			'Hello %1$s (not %1$s? <a href="%2$s">Log out</a>)' => $welcome_message,
			'Hello %s (not %s? <a href="%s">Log out</a>)'       => $welcome_message,
		];

		foreach ( $overrides as $key => $value ) {
			if ( ! empty( $value ) ) {
				$this->gettext_modifications[ $key ] = $value;
			}
		}
	}

	/**
	 * Used to determine which page Account Page the user is on currently.
	 * This is used so we can add a unique wrapper class around the page's content.
	 *
	 * @return string
	 */
	private function get_current_endpoint() {
		global $wp_query;
		$current = '';

		$pages = $this->get_account_pages();

		foreach ( $pages as $page => $val ) {
			if ( isset( $wp_query->query[ $page ] ) ) {
				$current = $page;
				break;
			}
		}

		// Dashboard is not an endpoint so it needs a custom check.
		if ( '' === $current && isset( $wp_query->query_vars['page'] ) ) {
			$current = 'dashboard';
		}

		return $current;
	}

	/**
	 * Get all the pages that would render on the My Account page.
	 *
	 * @return array  A list of pages with their endpoint as the key and the page value (e.g. order ID for view-order) as the value. 
	 */
	private function get_account_pages() {
		$pages = [
			'dashboard' => '',
			'orders' => '',
			'downloads' => '',
			'edit-address' => '',
		];

		// Check if payment gateways support add new payment methods.
		$support_payment_methods = false;
		foreach ( WC()->payment_gateways->get_available_payment_gateways() as $gateway ) {
			if ( $gateway->supports( 'add_payment_method' ) || $gateway->supports( 'tokenization' ) ) {
				$support_payment_methods = true;
				break;
			}
		}

		if ( $support_payment_methods ) {
			$pages['payment-methods'] = '';
			$pages['add-payment-method'] = '';
		}

		// Edit account.
		$pages['edit-account'] = '';

		// Get the latest order (if there is one) for view-order (order preview) page.
		// An order of the current user is preferred, so the previewed order details match
		// the first row of the orders list; any other order is used as a fallback, because
		// the user who builds the page may have no orders of their own.
		$recent_order = wc_get_orders( [
			'limit'    => 1,
			'orderby'  => 'date',
			'order'    => 'DESC',
			'customer' => get_current_user_id(),
		] );

		if ( empty( $recent_order ) ) {
			$recent_order = wc_get_orders( [
				'limit'    => 1,
				'orderby'  => 'date',
				'order'    => 'DESC',
			] );
		}

		if ( ! empty( $recent_order ) ) {
			$pages['view-order'] = $recent_order[0]->get_id();
		}

		return $pages;
	}

	/**
	 * Get the account pages to render in the editor preview.
	 *
	 * The list is ordered by the navigation (which is already processed by
	 * {@see self::filter_account_menu_items()}, because the render hooks are added before
	 * the preview is rendered), so the first rendered tab - the only one displayed by
	 * default - is the first visible item of the menu. The tabs hidden in the widget
	 * settings are skipped, while the pages that have no menu item of their own
	 * (view-order, add-payment-method) are rendered after the visible tabs.
	 *
	 * @return array  A list of pages with their endpoint as the key (see self::get_account_pages()).
	 */
	private function get_preview_pages() {
		$pages = $this->get_account_pages();

		if ( ! function_exists( 'wc_get_account_menu_items' ) ) {
			return $pages;
		}

		$menu = wc_get_account_menu_items();
		if ( empty( $menu ) ) {
			return $pages;
		}

		$tabs    = $this->get_account_tabs();
		$ordered = [];

		// Visible tabs, in the order they are displayed in the navigation.
		foreach ( array_keys( $menu ) as $key ) {
			if ( isset( $pages[ $key ] ) ) {
				$ordered[ $key ] = $pages[ $key ];
			}
		}

		// Pages without a menu item of their own - they are not affected by the settings.
		foreach ( $pages as $key => $value ) {
			if ( ! isset( $ordered[ $key ] ) && ! isset( $tabs[ $key ] ) ) {
				$ordered[ $key ] = $value;
			}
		}

		// Nothing to show at all (all tabs are hidden) - fall back to the full list.
		return ! empty( $ordered ) ? $ordered : $pages;
	}

	/**
	 * Will determine the wrapper class around the main content.
	 * 
	 * @param array $args  An array of arguments to determine the context and page for which the wrapper is being rendered. 
	 *                     The context can be 'editor' or 'frontend' and the page is the endpoint slug (e.g. orders, downloads, etc.)
	 *                     for which the wrapper is being rendered.
	 *
	 * @return string  A wrapper class name, which may differ based on the content being displayed and the context (editor vs frontend).
	 */
	private function get_account_content_wrapper( $args ) {
		$user_id = get_current_user_id();
		$num_orders = wc_get_customer_order_count( $user_id );
		$num_downloads = count( wc_get_customer_available_downloads( $user_id ) );
		$class = 'woocommerce-MyAccount-content-wrapper';
		// $current_endpoint = $this->get_current_endpoint();

		/* we need to render a different css class if there are no orders/downloads to display
		 * as the no orders/downloads screen should not have the default padding and border
		 * around it but show the 'no orders/downloads' notification only
		 */
		if ( 'frontend' === $args['context'] ) { // Front-end display
			global $wp_query;
			if ( ( 0 === $num_orders && isset( $wp_query->query_vars['orders'] ) ) || ( 0 === $num_downloads && isset( $wp_query->query_vars['downloads'] ) ) ) {
				$class .= '-no-data';
			}
		} else { // Editor display
			if ( ( 0 === $num_orders && 'orders' === $args['page'] ) || ( 0 === $num_downloads && 'downloads' === $args['page'] ) ) {
				$class .= '-no-data';
			}
		}

		return $class;
	}

	/**
	 * Add actions and filters before rendering the widget.
	 */
	public function add_render_hooks() {
		add_filter( 'woocommerce_account_menu_items', [ $this, 'filter_account_menu_items' ] );
		add_filter( 'gettext', [ $this, 'filter_gettext' ], 20, 3 );

		// In the editor there is no current endpoint, so WooCommerce always marks
		// the "Dashboard" item as active - even when that tab is hidden.
		if ( $this->is_edit_mode() ) {
			add_filter( 'woocommerce_account_menu_item_classes', [ $this, 'filter_account_menu_item_classes' ], 10, 2 );
		}
	}

	/**
	 * Remove actions and filters after rendering the widget.
	 */
	public function remove_render_hooks() {
		remove_filter( 'woocommerce_account_menu_items', [ $this, 'filter_account_menu_items' ] );
		remove_filter( 'gettext', [ $this, 'filter_gettext' ], 20 );
		remove_filter( 'woocommerce_account_menu_item_classes', [ $this, 'filter_account_menu_item_classes' ], 10 );
	}

	/**
	 * Editor only: mark the tab that is actually displayed in the preview as the active one.
	 *
	 * @hook filter 'woocommerce_account_menu_item_classes', 10, 2
	 *
	 * @param array  $classes   Menu item classes.
	 * @param string $endpoint  Endpoint slug of the menu item.
	 *
	 * @return array  Modified classes.
	 */
	public function filter_account_menu_item_classes( $classes, $endpoint ) {
		if ( '' === $this->preview_active_page ) {
			return $classes;
		}

		$classes = array_values( array_diff( $classes, [ 'is-active' ] ) );

		if ( $endpoint === $this->preview_active_page ) {
			$classes[] = 'is-active';
		}

		return $classes;
	}

	/**
	 * Render widget output.
	 *
	 * @since 1.0
	 * @access protected
	 */
	public function render() {
		do_action( 'trx_wcext_action/load_scripts', 'my-account' );

		$this->add_render_hooks();

		$this->render_header();

		// The output is buffered to be able to add a custom icon to the WooCommerce messages.
		// The buffer is opened and closed within this method: ob_start() here is always
		// paired with the ob_get_clean() below, in the same scope.
		ob_start();

		if ( $this->is_edit_mode() ) {
			$this->render_preview();
		} else {
			$this->render_frontend();
		}

		$account_html = ob_get_clean();

		Plugin::instance()->html->show_layout( $this->add_notice_icon( $account_html ) );

		$this->remove_render_hooks();
	}

	/**
	 * Insert the custom icon into the built-in WooCommerce ".woocommerce-info" messages.
	 *
	 * By default the icon of such a message is a ":before" pseudo-element with a glyph of
	 * the WooCommerce icon font, so an arbitrary icon can be added only as a real element.
	 * It is inserted right after the opening tag of the message, and the pseudo-element is
	 * hidden by the widget stylesheet when the custom icon is present.
	 *
	 * @param string $html  Rendered account content.
	 *
	 * @return string  Content with the custom icons added.
	 */
	private function add_notice_icon( $html ) {
		$settings = $this->get_settings_for_display();

		if ( ! empty( $settings['notice_icon_hide'] ) ) {
			return $html;
		}

		if ( empty( $settings['notice_icon'] ) || ! is_array( $settings['notice_icon'] ) || empty( $settings['notice_icon']['value'] ) ) {
			return $html;
		}

		$icon = $this->render_icon( $settings['notice_icon'], 'trx-wcext-icon trx-wcext-my-account-notice-icon' );

		if ( '' === $icon ) {
			return $html;
		}

		// A callback is used instead of a replacement string, because the icon markup
		// may contain characters that are treated as backreferences
		return preg_replace_callback(
			'#<div[^>]+class\s*=\s*(["\'])[^"\']*\bwoocommerce-info\b[^"\']*\1[^>]*>#i',
			static function ( $matches ) use ( $icon ) {
				return $matches[0] . $icon;
			},
			$html
		);
	}

	/**
	 * Render the widget header above the account layout: the title and, when the "Log out"
	 * tab is moved out of the navigation, the "Log out" link next to it.
	 */
	private function render_header() {
		$settings = $this->get_settings_for_display();

		$title  = $this->get_title_html( $settings );
		$logout = $this->get_logout_html( $settings );

		if ( '' === $title && '' === $logout ) {
			return;
		}

		// Without the moved "Log out" link the title doesn't need a row wrapper.
		if ( '' === $logout ) {
			Plugin::instance()->html->show_layout( $title );
			return;
		}

		Plugin::instance()->html->show_layout( $title . $logout, '<div class="trx-wcext-my-account-header">', '</div>' );
	}

	/**
	 * The widget title markup.
	 *
	 * The "%s" placeholder is replaced with the user name wrapped in a span, so the name
	 * can be colored separately from the rest of the title.
	 *
	 * @param array $settings  Widget settings.
	 *
	 * @return string
	 */
	private function get_title_html( $settings ) {
		$tpl = isset( $settings['title_text'] ) ? trim( $settings['title_text'] ) : '';
		if ( '' === $tpl ) {
			return '';
		}

		$with_name = false !== strpos( $tpl, '%s' );

		// A guest sees the login form instead of the account layout, so a greeting
		// with the user name is not rendered for them.
		if ( $with_name && ! is_user_logged_in() ) {
			return '';
		}

		$title = esc_html( $tpl );

		if ( $with_name ) {
			$source = ! empty( $settings['title_name_source'] ) ? $settings['title_name_source'] : 'nickname';
			$title  = str_replace(
				'%s',
				'<span class="trx-wcext-my-account-title-name">' . esc_html( $this->get_user_name( $source ) ) . '</span>',
				$title
			);
		}

		$tag = Plugin::instance()->utils->validate_html_tag(
			! empty( $settings['title_tag'] ) ? $settings['title_tag'] : 'h2'
		);

		return '<' . esc_attr( $tag ) . ' class="trx-wcext-my-account-title">' . $title . '</' . esc_attr( $tag ) . '>';
	}

	/**
	 * The "Log out" link markup, rendered after the title instead of the navigation tab.
	 *
	 * @param array $settings  Widget settings.
	 *
	 * @return string  Empty string when the tab keeps its default position or is hidden.
	 */
	private function get_logout_html( $settings ) {
		$row = $this->get_tab_row( $settings, 'customer-logout' );

		if ( empty( $row ) || ! empty( $row['tab_hide'] ) ) {
			return '';
		}

		if ( empty( $row['tab_logout_position'] ) || 'after_title' !== $row['tab_logout_position'] ) {
			return '';
		}

		// Nothing to log out from for a guest - the account page shows the login form.
		if ( ! is_user_logged_in() ) {
			return '';
		}

		$tabs  = $this->get_account_tabs();
		$label = ! empty( $row['tab_label'] ) ? trim( $row['tab_label'] ) : $tabs['customer-logout'];
		$icon  = ! empty( $row['tab_logout_icon'] ) ? $row['tab_logout_icon'] : '';

		return '<a href="' . esc_url( wc_get_account_endpoint_url( 'customer-logout' ) ) . '" class="trx-wcext-my-account-logout">'
				. $this->render_icon( $icon, 'trx-wcext-icon trx-wcext-my-account-logout-icon' )
				. ( '' !== $label ? '<span class="trx-wcext-my-account-logout-text">' . esc_html( $label ) . '</span>' : '' )
			. '</a>';
	}

	/**
	 * Find a row of the 'nav_tabs' repeater by the tab key.
	 *
	 * @param array  $settings  Widget settings.
	 * @param string $key       Endpoint slug.
	 *
	 * @return array  The row, or an empty array when the tab is not listed in the repeater.
	 */
	private function get_tab_row( $settings, $key ) {
		if ( empty( $settings['nav_tabs'] ) || ! is_array( $settings['nav_tabs'] ) ) {
			return [];
		}

		foreach ( $settings['nav_tabs'] as $row ) {
			if ( ! empty( $row['tab_key'] ) && $key === $row['tab_key'] ) {
				return $row;
			}
		}

		return [];
	}

	/**
	 * The user name for the title.
	 *
	 * Resolved by the Login widget helper (the same name sources and the same fallback
	 * chain), with a fallback to the display name when the Login module is not available.
	 *
	 * @param string $source  'nickname' | 'first_name' | 'last_name' | 'first_last' | 'last_first'.
	 *
	 * @return string
	 */
	private function get_user_name( $source ) {
		$login_widget = '\\TrxWcext\\Core\\Modules\\Widgets\\Login\\LoginElementorWidget';

		if ( class_exists( $login_widget ) && method_exists( $login_widget, 'get_user_name' ) ) {
			return $login_widget::get_user_name( $source );
		}

		$user = wp_get_current_user();

		return $user && $user->exists() ? $user->display_name : '';
	}

	/**
	 * Render the widget output in the frontend.
	 */
	private function render_frontend() {
		echo do_shortcode( '[woocommerce_my_account]' );
	}

	/**
	 * Render all content tabs in the editor.
	 */
	private function render_preview() {
		// $settings = $this->get_settings_for_display();
		$use_content_wrapper = false;

		// In the Elementor editor (an admin request) WooCommerce does not
		// bootstrap the customer object, so endpoints such as "downloads"
		// that call WC()->customer would trigger a fatal error. Initialize
		// it from the current user before rendering the account tabs.
		if ( is_null( WC()->customer ) ) {
			WC()->customer = new \WC_Customer( get_current_user_id() );
		}

		// All the tabs that can be previewed, ordered as they are displayed in the navigation.
		$pages = $this->get_preview_pages();

		// Only the first tab is displayed in the editor (the others are hidden by CSS
		// and shown by the script when the corresponding menu item is clicked).
		reset( $pages );
		$this->preview_active_page = (string) key( $pages );

		// Let the "view-order" tab render the order details even for an order that belongs
		// to another customer (see self::grant_preview_order_cap()).
		add_filter( 'user_has_cap', [ $this, 'grant_preview_order_cap' ], 10, 2 );

		?>
		<div class="woocommerce trx-wcext-my-account-preview">
			<?php
			wc_get_template( 'myaccount/navigation.php' );

			global $wp_query;
			foreach ( $pages as $page => $page_value ) {
				// Unset other tabs to prevent conflicts with the global query
				foreach ( $pages as $unset_tab => $unset_tab_value ) {
					unset( $wp_query->query_vars[ $unset_tab ] );
				}
				$wp_query->query_vars[ $page ] = $page_value;

				$wrapper_class = $this->get_account_content_wrapper( [
					'context' => 'editor',
					'page' => $page,
				] );
				?>
				<div class="woocommerce-MyAccount-content"<?php echo ! empty( $page ) ? ' data-my-account-page="' . esc_attr( $page ) . '"' : ''; ?>>
					<?php
					if ( $use_content_wrapper ) {
						?><div class="<?php echo sanitize_html_class( $wrapper_class ); ?>"><?php
					}
						if ( 'dashboard' === $page ) {
							if ( true || ! $this->has_custom_template() ) {
								wc_get_template(
									'myaccount/dashboard.php',
									[
										'current_user' => get_user_by( 'id', get_current_user_id() ),
									]
								);
							} else {
								$this->display_custom_template();
							}
						} else {
							do_action( 'woocommerce_account_' . $page . '_endpoint', $page_value );
						}
					if ( $use_content_wrapper ) {
						?></div><?php
					}
					?>
				</div>
			<?php } ?>
			</div>
		</div>
		<?php

		remove_filter( 'user_has_cap', [ $this, 'grant_preview_order_cap' ], 10 );
	}

	/**
	 * Editor only: allow the "view-order" tab to preview an order of another customer.
	 *
	 * WooCommerce grants the "view_order" capability only for the orders of the current
	 * user, so the preview of an order that belongs to somebody else outputs the
	 * "Invalid order." notice instead of the order details. Inside the editor the
	 * capability is granted to the shop managers - they can open any order in the admin
	 * area anyway - so the tab is styleable even when the current user has no orders.
	 *
	 * The filter is added and removed by {@see self::render_preview()}, i.e. it affects
	 * the editor preview only.
	 *
	 * @hook filter 'user_has_cap', 10, 2
	 *
	 * @param array $allcaps  All the capabilities of the checked user.
	 * @param array $caps     Capabilities being checked.
	 *
	 * @return array  Modified capabilities.
	 */
	public function grant_preview_order_cap( $allcaps, $caps ) {

		// The "manage_woocommerce" capability is taken from the same array to avoid
		// a recursive current_user_can() call inside the 'user_has_cap' filter.
		if ( ! empty( $caps[0] ) && 'view_order' === $caps[0] && ! empty( $allcaps['manage_woocommerce'] ) ) {
			$allcaps['view_order'] = true;
		}

		return $allcaps;
	}

}
