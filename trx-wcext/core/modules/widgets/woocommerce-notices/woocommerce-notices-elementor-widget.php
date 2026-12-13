<?php
namespace TrxWcext\Core\Modules\Widgets\WoocommerceNotices;

use TrxWcext\Core\Api\Elementor\BaseWidget;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Typography;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

class WoocommerceNoticesElementorWidget extends BaseWidget {

	public function get_name() {
		return 'trx-wcext-woocommerce-notices';
	}

	public function get_title() {
		return __( 'WooCommerce Notices', 'trx-wcext' );
	}

	public function get_icon() {
		return 'eicon-info-circle-o trx-wcext-elementor-widget-icon';
	}

	public function get_categories() {
		return array( 'trx-wcext-widgets' );
	}

	public function get_keywords() {
		return array( 'notice', 'notices', 'message', 'alert', 'success', 'error', 'info', 'woocommerce' );
	}

	protected function register_controls() {

		// Content Tab
		$this->register_content_general_controls();

		// Style Tab
		$this->register_style_common_controls();
		$this->register_style_success_controls();
		$this->register_style_error_controls();
		$this->register_style_info_controls();
		$this->register_style_button_controls();
		$this->register_style_container_controls();
	}


	/*-----------------------------------------------------------------------------------*/
	/*	HELPERS
	/*-----------------------------------------------------------------------------------*/

	/**
	 * Return notice types map: control value => WooCommerce internal type.
	 *
	 * @return array
	 */
	private function get_notice_types() {
		return array(
			'success' => 'success',
			'error'   => 'error',
			'notice'  => 'notice',
		);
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

		$this->add_control(
			'notice_types',
			array(
				'label'       => __( 'Notice Types', 'trx-wcext' ),
				'description' => __( 'Select which notice types to display in this widget. Selected notices are removed from the WooCommerce queue and will not appear elsewhere on the page.', 'trx-wcext' ),
				'type'        => Controls_Manager::SELECT2,
				'multiple'    => true,
				'default'     => array( 'success', 'error', 'notice' ),
				'options'     => array(
					'success' => __( 'Success', 'trx-wcext' ),
					'error'   => __( 'Error', 'trx-wcext' ),
					'notice'  => __( 'Info', 'trx-wcext' ),
				),
			)
		);

		$this->add_responsive_control(
			'notices_alignment',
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
					'{{WRAPPER}} .trx-wcext-woocommerce-notices .woocommerce-error,
					 {{WRAPPER}} .trx-wcext-woocommerce-notices .woocommerce-info,
					 {{WRAPPER}} .trx-wcext-woocommerce-notices .woocommerce-message' => 'text-align: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'editor_preview',
			array(
				'label'        => __( 'Editor Preview', 'trx-wcext' ),
				'description'  => __( 'Show sample notices in the Elementor editor only. Has no effect on the frontend.', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Yes', 'trx-wcext' ),
				'label_off'    => __( 'No', 'trx-wcext' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->end_controls_section();
	}


	/*-----------------------------------------------------------------------------------*/
	/*	TAB STYLE
	/*-----------------------------------------------------------------------------------*/

	protected function register_style_common_controls() {

		$this->start_controls_section(
			'common_style_section',
			array(
				'label' => __( 'Notices: Common', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'notice_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-woocommerce-notices .woocommerce-error,
				              {{WRAPPER}} .trx-wcext-woocommerce-notices .woocommerce-info,
				              {{WRAPPER}} .trx-wcext-woocommerce-notices .woocommerce-message',
			)
		);

		$this->add_responsive_control(
			'notice_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-woocommerce-notices .woocommerce-error,
					 {{WRAPPER}} .trx-wcext-woocommerce-notices .woocommerce-info,
					 {{WRAPPER}} .trx-wcext-woocommerce-notices .woocommerce-message' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'notice_spacing',
			array(
				'label'      => __( 'Spacing Between Notices', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 80 ),
					'em' => array( 'min' => 0, 'max' => 5, 'step' => 0.1 ),
					'rem' => array( 'min' => 0, 'max' => 5, 'step' => 0.1 ),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 16,
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-woocommerce-notices .woocommerce-error,
					 {{WRAPPER}} .trx-wcext-woocommerce-notices .woocommerce-info,
					 {{WRAPPER}} .trx-wcext-woocommerce-notices .woocommerce-message' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'        => 'notice_border',
				'label'       => __( 'Border', 'trx-wcext' ),
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => '{{WRAPPER}} .trx-wcext-woocommerce-notices .woocommerce-error,
				                  {{WRAPPER}} .trx-wcext-woocommerce-notices .woocommerce-info,
				                  {{WRAPPER}} .trx-wcext-woocommerce-notices .woocommerce-message',
			)
		);

		$this->add_responsive_control(
			'notice_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-woocommerce-notices .woocommerce-error,
					 {{WRAPPER}} .trx-wcext-woocommerce-notices .woocommerce-info,
					 {{WRAPPER}} .trx-wcext-woocommerce-notices .woocommerce-message' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'notice_box_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-woocommerce-notices .woocommerce-error,
				              {{WRAPPER}} .trx-wcext-woocommerce-notices .woocommerce-info,
				              {{WRAPPER}} .trx-wcext-woocommerce-notices .woocommerce-message',
			)
		);

		$this->end_controls_section();
	}

	protected function register_style_success_controls() {

		$this->start_controls_section(
			'success_style_section',
			array(
				'label' => __( 'Notices: Success', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'success_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-woocommerce-notices .woocommerce-message' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'success_bg_color',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-woocommerce-notices .woocommerce-message' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'success_border_color',
			array(
				'label'     => __( 'Border Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-woocommerce-notices .woocommerce-message' => 'border-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'success_accent_color',
			array(
				'label'       => __( 'Accent / Icon Color', 'trx-wcext' ),
				'description' => __( 'Color used by WooCommerce for the leading icon and accent strip on success notices.', 'trx-wcext' ),
				'type'        => Controls_Manager::COLOR,
				'default'     => '',
				'selectors'   => array(
					'{{WRAPPER}} .trx-wcext-woocommerce-notices .woocommerce-message' => 'border-top-color: {{VALUE}};',
					'{{WRAPPER}} .trx-wcext-woocommerce-notices .woocommerce-message::before' => 'color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function register_style_error_controls() {

		$this->start_controls_section(
			'error_style_section',
			array(
				'label' => __( 'Notices: Error', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'error_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-woocommerce-notices .woocommerce-error' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'error_bg_color',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-woocommerce-notices .woocommerce-error' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'error_border_color',
			array(
				'label'     => __( 'Border Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-woocommerce-notices .woocommerce-error' => 'border-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'error_accent_color',
			array(
				'label'       => __( 'Accent / Icon Color', 'trx-wcext' ),
				'description' => __( 'Color used by WooCommerce for the leading icon and accent strip on error notices.', 'trx-wcext' ),
				'type'        => Controls_Manager::COLOR,
				'default'     => '',
				'selectors'   => array(
					'{{WRAPPER}} .trx-wcext-woocommerce-notices .woocommerce-error' => 'border-top-color: {{VALUE}};',
					'{{WRAPPER}} .trx-wcext-woocommerce-notices .woocommerce-error::before' => 'color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function register_style_info_controls() {

		$this->start_controls_section(
			'info_style_section',
			array(
				'label' => __( 'Notices: Info', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'info_color',
			array(
				'label'     => __( 'Text Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-woocommerce-notices .woocommerce-info' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'info_bg_color',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-woocommerce-notices .woocommerce-info' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'info_border_color',
			array(
				'label'     => __( 'Border Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-woocommerce-notices .woocommerce-info' => 'border-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'info_accent_color',
			array(
				'label'       => __( 'Accent / Icon Color', 'trx-wcext' ),
				'description' => __( 'Color used by WooCommerce for the leading icon and accent strip on info notices.', 'trx-wcext' ),
				'type'        => Controls_Manager::COLOR,
				'default'     => '',
				'selectors'   => array(
					'{{WRAPPER}} .trx-wcext-woocommerce-notices .woocommerce-info' => 'border-top-color: {{VALUE}};',
					'{{WRAPPER}} .trx-wcext-woocommerce-notices .woocommerce-info::before' => 'color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function register_style_button_controls() {

		$this->start_controls_section(
			'button_style_section',
			array(
				'label' => __( 'Inline Button', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'button_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-woocommerce-notices .button',
			)
		);

		$this->add_responsive_control(
			'button_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-woocommerce-notices .button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .trx-wcext-woocommerce-notices .button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->start_controls_tabs( 'button_color_tabs' );

		// Normal state
		$this->start_controls_tab(
			'button_color_tab_normal',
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
					'{{WRAPPER}} .trx-wcext-woocommerce-notices .button' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'button_bg_color',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-woocommerce-notices .button' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_tab();

		// Hover state
		$this->start_controls_tab(
			'button_color_tab_hover',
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
					'{{WRAPPER}} .trx-wcext-woocommerce-notices .button:hover' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'button_bg_color_hover',
			array(
				'label'     => __( 'Background Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-woocommerce-notices .button:hover' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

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
				'selector' => '{{WRAPPER}} .trx-wcext-woocommerce-notices',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'        => 'container_border',
				'label'       => __( 'Border', 'trx-wcext' ),
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => '{{WRAPPER}} .trx-wcext-woocommerce-notices',
			)
		);

		$this->add_responsive_control(
			'container_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-woocommerce-notices' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}; overflow: hidden;',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'container_box_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-woocommerce-notices',
			)
		);

		$this->add_responsive_control(
			'container_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-woocommerce-notices' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'container_margin',
			array(
				'label'      => __( 'Margin', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-woocommerce-notices' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}


	/*-----------------------------------------------------------------------------------*/
	/*	RENDER
	/*-----------------------------------------------------------------------------------*/

	protected function render() {
		// Load scripts
		do_action( 'trx_wcext_action/load_scripts', 'woocommerce-notices' );

		$settings        = $this->get_settings_for_display();
		$selected_types  = ! empty( $settings['notice_types'] ) && is_array( $settings['notice_types'] ) ? $settings['notice_types'] : array( 'success', 'error', 'notice' );
		$available_types = $this->get_notice_types();

		// Filter selected types against the allowed list
		$types = array();
		foreach ( $selected_types as $type ) {
			if ( isset( $available_types[ $type ] ) ) {
				$types[] = $available_types[ $type ];
			}
		}

		$this->add_render_attribute( 'wrapper', 'class', 'trx-wcext-woocommerce-notices' );

		// Editor preview: WooCommerce notices are session-bound, so render samples instead
		if ( $this->is_edit_mode() && 'yes' === ( isset( $settings['editor_preview'] ) ? $settings['editor_preview'] : 'yes' ) ) {
			$this->render_editor_preview( $types );
			return;
		}

		// Frontend: print queued notices for the selected types
		if ( ! function_exists( 'wc_print_notices' ) || empty( $types ) || empty( WC()->session ) ) {
			return;
		}

		$has_any = false;
		foreach ( $types as $type ) {
			if ( wc_notice_count( $type ) > 0 ) {
				$has_any = true;
				break;
			}
		}

		if ( ! $has_any ) {
			return;
		}
		?>
		<div <?php $this->print_render_attribute_string( 'wrapper' ); ?>>
			<?php
			// wc_print_notices() with a type prints and clears notices of that type only
			foreach ( $types as $type ) {
				if ( wc_notice_count( $type ) > 0 ) {
					wc_print_notices( false, array( $type ) );
				}
			}
			?>
		</div>
		<?php
	}

	/**
	 * Render sample notices for the Elementor editor.
	 *
	 * @param array $types  Selected notice types ('success', 'error', 'notice').
	 */
	protected function render_editor_preview( $types ) {
		if ( empty( $types ) ) {
			$types = array( 'success', 'error', 'notice' );
		}

		$samples = array(
			'success' => array(
				'class' => 'woocommerce-message',
				'text'  => __( 'Sample success notice — your message has been added.', 'trx-wcext' ),
			),
			'error'   => array(
				'class' => 'woocommerce-error',
				'text'  => __( 'Sample error notice — something went wrong.', 'trx-wcext' ),
			),
			'notice'  => array(
				'class' => 'woocommerce-info',
				'text'  => __( 'Sample info notice — informational message.', 'trx-wcext' ),
			),
		);
		?>
		<div <?php $this->print_render_attribute_string( 'wrapper' ); ?>>
			<?php foreach ( $types as $type ) :
				if ( ! isset( $samples[ $type ] ) ) {
					continue;
				}
				$sample = $samples[ $type ];
				?>
				<ul class="<?php echo esc_attr( $sample['class'] ); ?>" role="alert">
					<li><?php echo esc_html( $sample['text'] ); ?></li>
				</ul>
			<?php endforeach; ?>
		</div>
		<?php
	}
}
