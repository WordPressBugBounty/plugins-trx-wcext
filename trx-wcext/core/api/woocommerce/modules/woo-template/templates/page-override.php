<?php
/**
 * Generic page-override template for singleton WooCommerce pages.
 *
 * Renders the configured woo-template post's Elementor content (Cart / Checkout /
 * My Account) inside the theme header/footer, replacing the default WooCommerce page
 * output. The chosen post is resolved in {@see PageOverride::override_template()}.
 *
 * @since 1.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use TrxWcext\Core\Api\Woocommerce\TemplateLoader;
use TrxWcext\Core\Api\Woocommerce\Modules\WooTemplate\PageOverride;

$template_post_id = PageOverride::get_resolved_post_id();

TemplateLoader::header();

if ( $template_post_id > 0 && class_exists( '\Elementor\Plugin' ) ) {
	$content = \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $template_post_id );
	if ( ! empty( $content ) ) {
		// Full Elementor document (the admin-built Cart/Checkout/My Account layout). This is the
		// page's post content rendered by Elementor's own frontend renderer — the direct equivalent
		// of the_content(), which core also outputs unescaped. Escaping here would strip the
		// merchant's own embeds/markup from their page layout.
		echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}

TemplateLoader::footer();
