<?php
namespace TrxWcext\Core\Modules\Widgets\WoocommerceCoupon;

use TrxWcext\Core\Api\Elementor\BaseWidget;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Typography;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

class WoocommerceCouponElementorWidget extends BaseWidget {

	public function get_name() {
		return 'trx-wcext-woocommerce-coupon';
	}

	public function get_title() {
		return __( 'WooCommerce Coupon', 'trx-wcext' );
	}

	public function get_icon() {
		return 'eicon-price-list trx-wcext-elementor-widget-icon';
	}

	public function get_categories() {
		return array( 'trx-wcext-widgets' );
	}

	public function get_keywords() {
		return array( 'coupon', 'discount', 'promo', 'code', 'voucher', 'woocommerce' );
	}


	/*-----------------------------------------------------------------------------------*/
	/*	HELPERS
	/*-----------------------------------------------------------------------------------*/

	/**
	 * Return the list of published WooCommerce coupons as id => title (coupon code).
	 *
	 * @return array
	 */
	private function get_coupons_list() {
		$list = array();

		// Bail early if WooCommerce coupons are disabled or post type is not registered.
		if ( ! function_exists( 'wc_coupons_enabled' ) || ! wc_coupons_enabled() ) {
			return $list;
		}

		$coupons = get_posts( array(
			'post_type'      => 'shop_coupon',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'orderby'        => 'title',
			'order'          => 'ASC',
			'no_found_rows'  => true,
		) );

		if ( ! empty( $coupons ) ) {
			foreach ( $coupons as $coupon ) {
				$list[ $coupon->ID ] = $coupon->post_title;
			}
		}

		return $list;
	}


	/*-----------------------------------------------------------------------------------*/
	/*	CONTROLS
	/*-----------------------------------------------------------------------------------*/

	protected function register_controls() {

		// Content Tab
		$this->register_content_general_controls();

		// Style Tab
		$this->register_style_button_controls();
		$this->register_style_tooltip_controls();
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

		$coupons = $this->get_coupons_list();

		if ( empty( $coupons ) ) {
			$this->add_control(
				'coupons_empty_notice',
				array(
					'type'            => Controls_Manager::RAW_HTML,
					'raw'             => __( 'No published WooCommerce coupons found. Create a coupon in WooCommerce → Coupons before configuring this widget.', 'trx-wcext' ),
					'content_classes' => 'elementor-panel-alert elementor-panel-alert-warning',
				)
			);
		}

		$options = array( '' => __( '— Select a coupon —', 'trx-wcext' ) ) + $coupons;

		$this->add_control(
			'coupon_id',
			array(
				'label'       => __( 'Coupon', 'trx-wcext' ),
				'description' => __( 'Choose a previously created WooCommerce coupon.', 'trx-wcext' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => '',
				'options'     => $options,
			)
		);

		$this->add_control(
			'button_text',
			array(
				'label'       => __( 'Button Text', 'trx-wcext' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'Get Coupon', 'trx-wcext' ),
				'label_block' => true,
			)
		);

		$this->add_control(
			'tooltip_message',
			array(
				'label'       => __( 'Tooltip Message', 'trx-wcext' ),
				/* translators: %s placeholder is replaced with the coupon code */
				/* translators: %s: the coupon code. */
				'description' => __( 'Use %s as a placeholder for the coupon code.', 'trx-wcext' ),
				'type'        => Controls_Manager::TEXT,
				/* translators: %s: the coupon code. */
				'default'     => __( 'Coupon code "%s" copied to clipboard!', 'trx-wcext' ),
				'label_block' => true,
			)
		);

		$this->add_control(
			'tooltip_timeout',
			array(
				'label'       => __( 'Tooltip Timeout (ms)', 'trx-wcext' ),
				'description' => __( 'How long the tooltip stays visible after the click, in milliseconds.', 'trx-wcext' ),
				'type'        => Controls_Manager::NUMBER,
				'min'         => 500,
				'max'         => 30000,
				'step'        => 100,
				'default'     => 2500,
			)
		);

		$this->add_responsive_control(
			'wrapper_alignment',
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
				'default'   => 'left',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-woocommerce-coupon' => 'text-align: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();
	}


	/*-----------------------------------------------------------------------------------*/
	/*	TAB STYLE — BUTTON
	/*-----------------------------------------------------------------------------------*/

	protected function register_style_button_controls() {

		$this->start_controls_section(
			'button_style_section',
			array(
				'label' => __( 'Button', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'button_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-woocommerce-coupon-button',
			)
		);

		$this->add_responsive_control(
			'button_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-woocommerce-coupon-button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'button_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-woocommerce-coupon-button' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'button_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-woocommerce-coupon-button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->start_controls_tabs( 'button_state_tabs' );

		// Normal state
		$this->start_controls_tab(
			'button_state_normal',
			array(
				'label' => __( 'Normal', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'button_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-woocommerce-coupon-button' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'button_bg',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-woocommerce-coupon-button',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'button_border',
				'label'    => __( 'Border', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-woocommerce-coupon-button',
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'button_box_shadow',
				'label'    => __( 'Box Shadow', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-woocommerce-coupon-button',
			)
		);

		$this->end_controls_tab();

		// Hover state
		$this->start_controls_tab(
			'button_state_hover',
			array(
				'label' => __( 'Hover', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'button_color_hover',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-woocommerce-coupon-button:hover,
					 {{WRAPPER}} .trx-wcext-woocommerce-coupon-button:focus' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'button_bg_hover',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-woocommerce-coupon-button:hover,
				              {{WRAPPER}} .trx-wcext-woocommerce-coupon-button:focus',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'button_border_hover',
				'label'    => __( 'Border', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-woocommerce-coupon-button:hover,
				              {{WRAPPER}} .trx-wcext-woocommerce-coupon-button:focus',
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'button_box_shadow_hover',
				'label'    => __( 'Box Shadow', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-woocommerce-coupon-button:hover,
				              {{WRAPPER}} .trx-wcext-woocommerce-coupon-button:focus',
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_control(
			'button_transition',
			array(
				'label'      => __( 'Transition Duration (ms)', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'ms' ),
				'range'      => array(
					'ms' => array( 'min' => 0, 'max' => 1500, 'step' => 50 ),
				),
				'default'    => array(
					'unit' => 'ms',
					'size' => 300,
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-woocommerce-coupon-button' => 'transition: color {{SIZE}}{{UNIT}} ease, background-color {{SIZE}}{{UNIT}} ease, border-color {{SIZE}}{{UNIT}} ease, box-shadow {{SIZE}}{{UNIT}} ease;',
				),
				'separator'  => 'before',
			)
		);

		$this->end_controls_section();
	}


	/*-----------------------------------------------------------------------------------*/
	/*	TAB STYLE — TOOLTIP
	/*-----------------------------------------------------------------------------------*/

	protected function register_style_tooltip_controls() {

		$this->start_controls_section(
			'tooltip_style_section',
			array(
				'label' => __( 'Tooltip', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'tooltip_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-woocommerce-coupon-tooltip',
			)
		);

		$this->add_control(
			'tooltip_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-woocommerce-coupon-tooltip' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'tooltip_bg',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'classic', 'gradient' ),
				'fields_options' => array(
					'background' => array( 'default' => 'classic' ),
					'color'      => array( 'default' => '#222222' ),
				),
				'selector' => '{{WRAPPER}} .trx-wcext-woocommerce-coupon-tooltip',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'tooltip_border',
				'label'    => __( 'Border', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-woocommerce-coupon-tooltip',
			)
		);

		$this->add_responsive_control(
			'tooltip_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'default'    => array(
					'top'      => 4,
					'right'    => 4,
					'bottom'   => 4,
					'left'     => 4,
					'unit'     => 'px',
					'isLinked' => true,
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-woocommerce-coupon-tooltip' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'tooltip_box_shadow',
				'label'    => __( 'Box Shadow', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-woocommerce-coupon-tooltip',
			)
		);

		$this->add_responsive_control(
			'tooltip_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'default'    => array(
					'top'      => 8,
					'right'    => 12,
					'bottom'   => 8,
					'left'     => 12,
					'unit'     => 'px',
					'isLinked' => false,
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-woocommerce-coupon-tooltip' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'tooltip_offset',
			array(
				'label'      => __( 'Offset From Button', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px'  => array( 'min' => 0, 'max' => 60 ),
					'em'  => array( 'min' => 0, 'max' => 5, 'step' => 0.1 ),
					'rem' => array( 'min' => 0, 'max' => 5, 'step' => 0.1 ),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 8,
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-woocommerce-coupon-tooltip' => 'margin-top: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}


	/*-----------------------------------------------------------------------------------*/
	/*	RENDER
	/*-----------------------------------------------------------------------------------*/

	protected function render() {
		// Load assets
		do_action( 'trx_wcext_action/load_scripts', 'woocommerce-coupon' );

		$settings = $this->get_settings_for_display();

		$coupon_id    = ! empty( $settings['coupon_id'] ) ? absint( $settings['coupon_id'] ) : 0;
		$button_text  = isset( $settings['button_text'] ) && $settings['button_text'] !== '' ? $settings['button_text'] : __( 'Get Coupon', 'trx-wcext' );
		/* translators: %s: the coupon code. */
		$message_tpl  = isset( $settings['tooltip_message'] ) && $settings['tooltip_message'] !== '' ? $settings['tooltip_message'] : __( 'Coupon code "%s" copied to clipboard!', 'trx-wcext' );
		$timeout      = isset( $settings['tooltip_timeout'] ) ? max( 500, absint( $settings['tooltip_timeout'] ) ) : 2500;

		// Resolve the coupon code from the selected post.
		$coupon_code = '';
		if ( $coupon_id > 0 ) {
			$post = get_post( $coupon_id );
			if ( $post && 'shop_coupon' === $post->post_type ) {
				$coupon_code = $post->post_title;
			}
		}

		// In the editor: render a placeholder notice when nothing is selected.
		if ( '' === $coupon_code ) {
			if ( $this->is_edit_mode() ) {
				echo '<div class="trx-wcext-woocommerce-coupon__notice">'
					. esc_html__( 'Select a coupon in the widget settings.', 'trx-wcext' )
					. '</div>';
			}
			return;
		}

		// Pre-build the rendered tooltip message with the coupon name substituted in.
		$tooltip_text = str_replace( '%s', $coupon_code, $message_tpl );

		$this->add_render_attribute( 'wrapper', 'class', 'trx-wcext-woocommerce-coupon' );

		$this->add_render_attribute( 'button', array(
			'type'             => 'button',
			'class'            => 'trx-wcext-woocommerce-coupon-button',
			'data-coupon-code' => $coupon_code,
			'data-message'     => $tooltip_text,
			'data-timeout'     => (string) $timeout,
			'aria-describedby' => 'trx-wcext-woocommerce-coupon-tooltip-' . $this->get_id(),
		) );
		?>
		<div <?php $this->print_render_attribute_string( 'wrapper' ); ?>>
			<div class="trx-wcext-woocommerce-coupon-inner">
				<button <?php $this->print_render_attribute_string( 'button' ); ?>><?php echo esc_html( $button_text ); ?></button>
				<span id="trx-wcext-woocommerce-coupon-tooltip-<?php echo esc_attr( $this->get_id() ); ?>" class="trx-wcext-woocommerce-coupon-tooltip" role="status" aria-live="polite"></span>
			</div>
		</div>
		<?php
	}
}
