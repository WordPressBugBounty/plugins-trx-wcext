<?php
namespace TrxWcext\Core\Modules\Widgets\SingleProductMeta;

use TrxWcext\Core\Api\Elementor\SingleProductBaseWidget;

use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Typography;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

class SingleProductMetaElementorWidget extends SingleProductBaseWidget {

	public function get_name() {
		return 'trx-wcext-single-product-meta';
	}

	public function get_title() {
		return __( 'Single Product Meta', 'trx-wcext' );
	}

	public function get_icon() {
		return 'eicon-product-meta trx-wcext-elementor-widget-icon';
	}

	public function get_keywords() {
		return [ 'product', 'meta', 'id', 'sku', 'categories', 'tags', 'woocommerce', 'single' ];
	}

	protected function register_controls() {
		// Content Tab
		$this->register_content_general_controls();

		// Style Tab
		$this->register_style_labels_controls();
		$this->register_style_values_controls();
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
			'meta_alignment',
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
				'selectors_dictionary' => array(
					'left' => 'flex-start',
					'right' => 'flex-end',
				),
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-meta .product_meta' => 'align-items: {{VALUE}};',
				),
			)
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'field_type',
			array(
				'label'   => __( 'Field', 'trx-wcext' ),
				'type'    => Controls_Manager::HIDDEN,
				'default' => '',
			)
		);

		$repeater->add_control(
			'field_visible',
			array(
				'label'        => __( 'Visible', 'trx-wcext' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Show', 'trx-wcext' ),
				'label_off'    => __( 'Hide', 'trx-wcext' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'meta_fields',
			array(
				'label'       => __( 'Meta Fields', 'trx-wcext' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => array(
					array(
						'field_type'    => 'sku',
						'field_visible' => 'yes',
					),
					array(
						'field_type'    => 'categories',
						'field_visible' => 'yes',
					),
					array(
						'field_type'    => 'tags',
						'field_visible' => 'yes',
					),
					array(
						'field_type'    => 'product_id',
						'field_visible' => 'yes',
					),
				),
				'title_field' => '{{{ {"product_id":"Product ID","sku":"SKU","categories":"Categories","tags":"Tags"}[field_type] || field_type }}}',
				'item_actions' => array(
					'add'       => false,
					'duplicate' => false,
					'remove'    => false,
					'sort'      => true,
				),
				'separator'   => 'before',
			)
		);

		$this->end_controls_section();
	}


	/*-----------------------------------------------------------------------------------*/
	/*	TAB STYLE
	/*-----------------------------------------------------------------------------------*/

	protected function register_style_labels_controls() {

		$this->start_controls_section(
			'labels_style_section',
			array(
				'label' => __( 'Labels', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'labels_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-meta .product_meta > span > span:first-child',
			)
		);

		$this->add_control(
			'labels_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-meta .product_meta > span > span:first-child' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'labels_spacer',
			[
				'label'                 => __( 'Spacer', 'trx-wcext' ),
				'type'                  => Controls_Manager::SLIDER,
				'size_units'            => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'             => [
					'{{WRAPPER}} .trx-wcext-single-product-meta .product_meta > span > span:first-child' => 'margin-right: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function register_style_values_controls() {

		$this->start_controls_section(
			'values_style_section',
			array(
				'label' => __( 'Values & Links', 'trx-wcext' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'values_typography',
				'label'    => __( 'Typography', 'trx-wcext' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-meta .product_meta .product-id, {{WRAPPER}} .trx-wcext-single-product-meta .product_meta .sku, {{WRAPPER}} .trx-wcext-single-product-meta .product_meta a',
			)
		);

		$this->add_control(
			'values_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-meta .product_meta .product-id' => 'color: {{VALUE}};',
					'{{WRAPPER}} .trx-wcext-single-product-meta .product_meta .sku' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'values_heading_links',
			array(
				'label'     => __( 'Links', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->start_controls_tabs( 'values_links_tabs' );

		// Normal state
		$this->start_controls_tab(
			'values_links_tab_normal',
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
					'{{WRAPPER}} .trx-wcext-single-product-meta .product_meta a' => 'color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_tab();

		// Hover state
		$this->start_controls_tab(
			'values_links_tab_hover',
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
					'{{WRAPPER}} .trx-wcext-single-product-meta .product_meta a:hover' => 'color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_control(
			'separator_heading',
			array(
				'label'     => __( 'Separator', 'trx-wcext' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'separator_color',
			array(
				'label'     => __( 'Color', 'trx-wcext' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .trx-wcext-single-product-meta .product_meta > span .sep' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'separator_spacer',
			[
				'label'                 => __( 'Spacer', 'trx-wcext' ),
				'type'                  => Controls_Manager::SLIDER,
				'size_units'            => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'             => [
					'{{WRAPPER}} .trx-wcext-single-product-meta .product_meta > span .sep' => 'margin-right: {{SIZE}}{{UNIT}};',
				],
			]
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

		$this->add_responsive_control(
			'items_gap',
			array(
				'label'      => __( 'Items Gap', 'trx-wcext' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 40,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-meta .product_meta' => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'container_bg',
				'label'    => __( 'Background', 'trx-wcext' ),
				'types'    => array( 'none', 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-meta',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'        => 'container_border',
				'label'       => __( 'Border', 'trx-wcext' ),
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => '{{WRAPPER}} .trx-wcext-single-product-meta',
			)
		);

		$this->add_responsive_control(
			'container_border_radius',
			array(
				'label'      => __( 'Border Radius', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-meta' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}; overflow: hidden;',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'container_box_shadow',
				'selector' => '{{WRAPPER}} .trx-wcext-single-product-meta',
			)
		);

		$this->add_responsive_control(
			'container_padding',
			array(
				'label'      => __( 'Padding', 'trx-wcext' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'custom' ],
				'selectors'  => array(
					'{{WRAPPER}} .trx-wcext-single-product-meta' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .trx-wcext-single-product-meta' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
		do_action( 'trx_wcext_action/load_scripts', 'single-product-meta' );

		$settings    = $this->get_settings_for_display();
		$meta_fields = ! empty( $settings['meta_fields'] ) ? $settings['meta_fields'] : array();

		$product_id = $product->get_id();
		$sku        = $product->get_sku();
		$cat_ids    = $product->get_category_ids();
		$tag_ids    = $product->get_tag_ids();

		// Build a list of visible fields in repeater order
		$visible_fields = array();
		foreach ( $meta_fields as $field ) {
			if ( empty( $field['field_visible'] ) || $field['field_visible'] !== 'yes' ) {
				continue;
			}
			$type = $field['field_type'];
			switch ( $type ) {
				case 'product_id':
					if ( $product_id ) {
						$visible_fields[] = $type;
					}
					break;
				case 'sku':
					if ( wc_product_sku_enabled() && ( $sku || $product->is_type( 'variable' ) ) ) {
						$visible_fields[] = $type;
					}
					break;
				case 'categories':
					if ( ! empty( $cat_ids ) ) {
						$visible_fields[] = $type;
					}
					break;
				case 'tags':
					if ( ! empty( $tag_ids ) ) {
						$visible_fields[] = $type;
					}
					break;
			}
		}

		if ( empty( $visible_fields ) ) {
			return;
		}

		$this->add_render_attribute( 'wrapper', 'class', 'trx-wcext-single-product-meta' );
		?>
		<div <?php $this->print_render_attribute_string( 'wrapper' ); ?>>
			<div class="product_meta">
				<?php foreach ( $visible_fields as $field_type ) : ?>
					<?php if ( $field_type === 'product_id' ) : ?>
						<span class="product_id_wrapper detail-container">
							<span class="detail-label"><?php esc_html_e( 'Product ID:', 'trx-wcext' ); ?></span>
							<span class="product-id"><?php echo esc_html( $product_id ); ?></span>
						</span>
					<?php elseif ( $field_type === 'sku' ) : ?>
						<span class="sku_wrapper detail-container">
							<span class="detail-label"><?php esc_html_e( 'SKU:', 'trx-wcext' ); ?></span>
							<span class="sku"><?php echo esc_html( $sku ? $sku : esc_html__( 'N/A', 'trx-wcext' ) ); ?></span>
						</span>
					<?php elseif ( $field_type === 'categories' ) : ?>
						<span class="posted_in detail-container">
							<span class="detail-label">
								<?php echo esc_html( _n( 'Category:', 'Categories:', count( $cat_ids ), 'trx-wcext' ) ); ?>
							</span>
							<?php echo wp_kses( get_the_term_list( $product->get_id(), 'product_cat', '', '<span class="sep">, </span>' ), 'trx-wcext-kses-content' ); ?>
						</span>
					<?php elseif ( $field_type === 'tags' ) : ?>
						<span class="tagged_as detail-container">
							<span class="detail-label">
								<?php echo esc_html( _n( 'Tag:', 'Tags:', count( $tag_ids ), 'trx-wcext' ) ); ?>
							</span>
							<?php echo wp_kses( get_the_term_list( $product->get_id(), 'product_tag', '', '<span class="sep">, </span>' ), 'trx-wcext-kses-content' ); ?>
						</span>
					<?php endif; ?>
				<?php endforeach; ?>
			</div>
		</div>
		<?php
	}
}
