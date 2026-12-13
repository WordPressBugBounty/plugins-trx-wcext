<?php
/**
 * Custom product archive template.
 *
 * Renders the Elementor content of the configured template page instead of
 * the default WooCommerce output for the shop, product category, and product
 * tag pages.
 *
 * @since 1.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use TrxWcext\Plugin;
use TrxWcext\Core\Api\Woocommerce\TemplateLoader;
use TrxWcext\Core\Api\Woocommerce\Modules\ArchiveProductTemplate\ArchiveProductTemplate;

$module = Plugin::instance()->woocommerce->get_module( 'archive-product-template' );

if ( is_product_category() ) {
	$template_page_id = absint( $module->get_template_page_id( get_queried_object() ) );
} else {
	$template_page_id = absint( $module->get_archive_template_page_id() );
}

TemplateLoader::header( 'shop' );

if ( $template_page_id > 0 && class_exists( '\Elementor\Plugin' ) ) {
	// Save the original WooCommerce archive query before Elementor overrides it.
	// Product Grid widgets with "Main Query" source will use this stored query.
	global $wp_query, $post;
	$backup_query = clone $wp_query;
	$backup_post  = $post;

	ArchiveProductTemplate::store_original_query( $backup_query );

	// Render Elementor template page content
	$content = \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $template_page_id );

	// Restore the original WooCommerce archive query
	$wp_query = $backup_query; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
	$post     = $backup_post;  // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
	if ( $backup_post ) {
		setup_postdata( $backup_post );
	}

	if ( ! empty( $content ) ) {
		// Full Elementor document (the admin-built shop-archive layout). This is the template
		// page's post content rendered by Elementor's own frontend renderer — the direct
		// equivalent of the_content(), which core also outputs unescaped.
		echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}

TemplateLoader::footer( 'shop' );
