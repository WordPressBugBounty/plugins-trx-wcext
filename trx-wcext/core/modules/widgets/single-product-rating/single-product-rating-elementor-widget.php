<?php
namespace TrxWcext\Core\Modules\Widgets\SingleProductRating;

use TrxWcext\Core\Api\Elementor\SingleProductBaseWidget;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Typography;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

class SingleProductRatingElementorWidget extends SingleProductBaseWidget {

	public function get_name() {
		return 'trx-wcext-single-product-rating';
	}

	public function get_title() {
		return __( 'Single Product Rating', 'trx-wcext' );
	}

	public function get_icon() {
		return 'eicon-product-rating trx-wcext-elementor-widget-icon';
	}

	public function get_keywords() {
		return [ 'product', 'rating', 'stars', 'reviews', 'woocommerce', 'single' ];
	}

	protected function register_controls() {
		// Content Tab
		$this->register_content_general_controls();

		// Style Tab
		$this->register_style_stars_controls();
		$this->register_style_review_count_controls();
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
			'rating_alignment',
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
					'{{WRAPPER}} .trx-wcext-single-product-rating' => 'text-align: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'show_review_count',
			array(
				'label'        => __( 'Review Count', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Show', 'trx-wcext' ),
				'label_off'    => __( 'Hide', 'trx-wcext' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'show_empty_rating',
			array(
				'label'        => __( 'Show Empty Rating', 'trx-wcext' ),
				'description'  => __( 'Display stars even when the product has no reviews yet.', 'trx-wcext' ),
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

	protected function register_style_stars_controls() {

		$this->start_controls_section(
			'stars_style_section',
			array(
				'label' => __( 'Stars', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'stars_size',
			array(
				'label'      => __( 'Size', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'range'      => array(
					'px' => array(
						'min' => 8,
						'max' => 60,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-rating .star-rating' => 'font-size: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'stars_color_filled',
			array(
				'label'     => __( 'Filled Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-rating .star-rating span::before' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'stars_color_empty',
			array(
				'label'     => __( 'Empty Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-rating .star-rating::before' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'stars_gap',
			array(
				'label'      => __( 'Gap After Stars', 'trx-wcext' ),
				'description' => __( 'Space between stars and review count.', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 50,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-rating .woocommerce-product-rating' => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function register_style_review_count_controls() {

		$this->start_controls_section(
			'review_count_style_section',
			array(
				'label'     => __( 'Review Count', 'trx-wcext' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'show_review_count' => 'yes',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'review_count_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-rating .woocommerce-review-link',
			)
		);

		$this->start_controls_tabs( 'review_count_color_tabs' );

		// Normal state
		$this->start_controls_tab(
			'review_count_color_tab_normal',
			array(
				'label' => __( 'Normal', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'review_count_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-rating .woocommerce-review-link' => 'color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_tab();

		// Hover state
		$this->start_controls_tab(
			'review_count_color_tab_hover',
			array(
				'label' => __( 'Hover', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'review_count_color_hover',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-rating .woocommerce-review-link:hover' => 'color: {{VALUE}};',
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
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-rating',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'        => 'container_border',
				'label'       => __( 'Border', 'trx-wcext' ),
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => '{{WRAPPER}} .trx-wcext-single-product-rating',
			)
		);

		$this->add_responsive_control(
			'container_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-rating' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}; overflow: hidden;',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'container_box_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-rating',
			)
		);

		$this->add_responsive_control(
			'container_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-rating' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .trx-wcext-single-product-rating' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
		do_action( 'trx_wcext_action/load_scripts', 'single-product-rating' );

		$settings          = $this->get_settings_for_display();
		$show_review_count = ! empty( $settings['show_review_count'] ) && $settings['show_review_count'] === 'yes';
		$show_empty_rating = ! empty( $settings['show_empty_rating'] ) && $settings['show_empty_rating'] === 'yes';

		$rating_count = $product->get_rating_count();
		$review_count = $product->get_review_count();
		$average      = $product->get_average_rating();

		// If no reviews and we don't show empty ratings, bail out
		if ( ! $rating_count && ! $show_empty_rating ) {
			return;
		}

		$this->add_render_attribute( 'wrapper', 'class', 'trx-wcext-single-product-rating' );
		?>
		<div <?php $this->print_render_attribute_string( 'wrapper' ); ?>>
			<div class="woocommerce-product-rating">
				<?php
				// WooCommerce-generated rating markup.
				\TrxWcext\Plugin::instance()->html->show_layout( wc_get_rating_html( $average, $rating_count ) );
				?>
				<?php if ( $show_review_count && comments_open( $product->get_id() ) ) : ?>
					<a href="#reviews" class="woocommerce-review-link" rel="nofollow">
						<?php
						printf(
							esc_html(
								/* translators: %s: number of reviews */
								_n( '(%s customer review)', '(%s customer reviews)', $review_count, 'trx-wcext' )
							),
							'<span class="count">' . esc_html( $review_count ) . '</span>'
						);
						?>
					</a>
				<?php endif; ?>
			</div>
		</div>
		<?php
	}
}
