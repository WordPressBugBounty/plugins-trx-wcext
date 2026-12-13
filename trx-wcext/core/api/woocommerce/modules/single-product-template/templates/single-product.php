<?php
/**
 * Custom single product template.
 *
 * Renders the Elementor content of the selected template page
 * in the context of the current WooCommerce product.
 *
 * @since 1.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
use TrxWcext\Plugin;
use TrxWcext\Core\Api\Woocommerce\TemplateLoader;

$template_page_id = absint( Plugin::instance()->woocommerce->get_module( 'single-product-template' )->get_template_page_id( get_queried_object() ) );

TemplateLoader::header( 'shop' );

if ( $template_page_id > 0 && class_exists( '\Elementor\Plugin' ) ) {
	// Save current product context
	global $product, $post;
	$backup_product = isset( $product ) ? $product : null;
	$backup_post    = $post;

	// Render Elementor template page content
	$content = \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $template_page_id );

	// Restore product context
	$post = $backup_post;
	if ( $backup_post ) {
		setup_postdata( $backup_post );
	}
	$GLOBALS['product'] = $backup_product;

	if ( ! empty( $content ) ) {
		// Full Elementor document (the admin-built single-product layout). This is the template
		// page's post content rendered by Elementor's own frontend renderer — the direct
		// equivalent of the_content(), which core also outputs unescaped.
		echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}

TemplateLoader::footer( 'shop' );
