<?php
namespace TrxWcext\Core\Modules\Widgets\ProductBreadcrumbs;

use TrxWcext\Core\Api\Elementor\BaseWidget;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Typography;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

class ProductBreadcrumbsElementorWidget extends BaseWidget {

	public function get_name() {
		return 'trx-wcext-product-breadcrumbs';
	}

	public function get_title() {
		return __( 'Product Grid Breadcrumbs', 'trx-wcext' );
	}

	public function get_icon() {
		return 'eicon-product-breadcrumbs trx-wcext-elementor-widget-icon';
	}

	public function get_categories() {
		return array( 'trx-wcext-widgets' );
	}

	public function get_keywords() {
		return array( 'product', 'breadcrumbs', 'navigation', 'path', 'woocommerce', 'shop', 'category', 'tag' );
	}

	protected function register_controls() {

		// Content Tab
		$this->register_content_general_controls();

		// Style Tab
		$this->register_style_links_controls();
		$this->register_style_current_controls();
		$this->register_style_separator_controls();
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

		$this->add_responsive_control(
			'breadcrumbs_alignment',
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
					'{{WRAPPER}} .trx-wcext-product-breadcrumbs' => 'text-align: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'separator',
			array(
				'label'   => __( 'Separator', 'trx-wcext' ),
				'type'    => Controls_Manager::TEXT,
				'default' => '/',
			)
		);

		$this->end_controls_section();
	}


	/*-----------------------------------------------------------------------------------*/
	/*	TAB STYLE
	/*-----------------------------------------------------------------------------------*/

	protected function register_style_links_controls() {

		$this->start_controls_section(
			'links_style_section',
			array(
				'label' => __( 'Links', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'links_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-product-breadcrumbs .woocommerce-breadcrumb a',
			)
		);

		$this->start_controls_tabs( 'links_color_tabs' );

		// Normal state
		$this->start_controls_tab(
			'links_color_tab_normal',
			array(
				'label' => __( 'Normal', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'links_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-product-breadcrumbs .woocommerce-breadcrumb a' => 'color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_tab();

		// Hover state
		$this->start_controls_tab(
			'links_color_tab_hover',
			array(
				'label' => __( 'Hover', 'trx-wcext' ),
			)
		);

		$this->add_control(
			'links_color_hover',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-product-breadcrumbs .woocommerce-breadcrumb a:hover' => 'color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	protected function register_style_current_controls() {

		$this->start_controls_section(
			'current_style_section',
			array(
				'label' => __( 'Current Item', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'current_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-product-breadcrumbs .woocommerce-breadcrumb .trx-wcext-breadcrumb-current',
			)
		);

		$this->add_control(
			'current_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-product-breadcrumbs .woocommerce-breadcrumb .trx-wcext-breadcrumb-current' => 'color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function register_style_separator_controls() {

		$this->start_controls_section(
			'separator_style_section',
			array(
				'label' => __( 'Separator', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'separator_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-product-breadcrumbs .woocommerce-breadcrumb .trx-wcext-breadcrumb-sep',
			)
		);

		$this->add_control(
			'separator_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-product-breadcrumbs .woocommerce-breadcrumb .trx-wcext-breadcrumb-sep' => 'color: {{VALUE}};',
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
				'selector' => '{{WRAPPER}} .trx-wcext-product-breadcrumbs',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'        => 'container_border',
				'label'       => __( 'Border', 'trx-wcext' ),
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => '{{WRAPPER}} .trx-wcext-product-breadcrumbs',
			)
		);

		$this->add_responsive_control(
			'container_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-breadcrumbs' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}; overflow: hidden;',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'container_box_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-product-breadcrumbs',
			)
		);

		$this->add_responsive_control(
			'container_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-product-breadcrumbs' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .trx-wcext-product-breadcrumbs' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
		do_action( 'trx_wcext_action/load_scripts', 'product-breadcrumbs' );

		$settings  = $this->get_settings_for_display();
		$separator = ! empty( $settings['separator'] ) ? $settings['separator'] : '/';
		$sep_html  = ' <span class="trx-wcext-breadcrumb-sep">' . esc_html( $separator ) . '</span> ';

		// On a single product page, ensure the product context is set up
		if ( is_product() ) {
			global $product;
			if ( ! $product instanceof \WC_Product ) {
				$queried_id = get_queried_object_id();
				if ( $queried_id ) {
					$GLOBALS['product'] = wc_get_product( $queried_id );
				}
			}
		}

		// In the Elementor editor, set up a product context for preview
		if ( ( $this->is_edit_mode() || $this->is_preview_mode() ) && ! is_woocommerce() ) {
			$this->render_editor_breadcrumbs( $sep_html );
			return;
		}

		// WooCommerce breadcrumb works on all WooCommerce pages:
		// single product, shop, product_category, product_tag, etc.
		if ( function_exists( 'woocommerce_breadcrumb' ) ) {
			$this->add_render_attribute( 'wrapper', 'class', 'trx-wcext-product-breadcrumbs' );

			// Build the base breadcrumb HTML (Home + Shop) for JS filter integration.
			// On category/subcategory pages the rendered breadcrumb includes category
			// ancestors as links, but JS needs only the static base to rebuild correctly.
			$base_crumbs_html = '';
			$home_url  = home_url( '/' );
			$home_text = apply_filters( 'woocommerce_breadcrumb_home_url', $home_url ) ? __( 'Home', 'trx-wcext' ) : '';
			$shop_url  = get_permalink( wc_get_page_id( 'shop' ) );
			$shop_text = get_the_title( wc_get_page_id( 'shop' ) );
			if ( $home_text ) {
				$base_crumbs_html .= '<a href="' . esc_url( $home_url ) . '">' . esc_html( $home_text ) . '</a>' . $sep_html;
			}
			if ( $shop_url && $shop_text ) {
				$base_crumbs_html .= '<a href="' . esc_url( $shop_url ) . '">' . esc_html( $shop_text ) . '</a>' . $sep_html;
			}

			$this->add_render_attribute( 'wrapper', 'data-base-breadcrumb', $base_crumbs_html );
			?>
			<div <?php $this->print_render_attribute_string( 'wrapper' ); ?>>
				<?php
				woocommerce_breadcrumb( array(
					'wrap_before' => '<nav class="woocommerce-breadcrumb">',
					'wrap_after'  => '</nav>',
					'before'      => '<span class="trx-wcext-breadcrumb-current">',
					'after'       => '</span>',
					'delimiter'   => $sep_html,
				) );
				?>
			</div>
			<?php
		}
	}

	/**
	 * Render breadcrumbs in the Elementor editor when not on a WooCommerce page.
	 *
	 * @param string $sep_html  Separator HTML.
	 */
	protected function render_editor_breadcrumbs( $sep_html ) {
		$this->add_render_attribute( 'wrapper', 'class', 'trx-wcext-product-breadcrumbs' );
		?>
		<div <?php $this->print_render_attribute_string( 'wrapper' ); ?>>
			<?php
			woocommerce_breadcrumb( array(
				'wrap_before' => '<nav class="woocommerce-breadcrumb">',
				'wrap_after'  => '</nav>',
				'before'      => '<span class="trx-wcext-breadcrumb-current">',
				'after'       => '</span>',
				'delimiter'   => $sep_html,
			) );
			?>
		</div>
		<?php
	}
}
