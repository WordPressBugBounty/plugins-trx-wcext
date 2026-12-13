<?php
namespace TrxWcext\Core\Api\Woocommerce;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

/**
 * Block-theme aware header/footer loader for the plugin's PHP page templates.
 *
 * The plugin overrides several WooCommerce templates (Shop, Single Product, Cart,
 * Checkout, My Account, Wishlist/Compare) with its own PHP files returned via
 * `template_include`. Those files traditionally wrap their content in the theme's
 * `get_header()` / `get_footer()`.
 *
 * In a block (FSE) theme — e.g. the bundled "Twenty Twenty-Five" — there is no
 * `header.php` / `footer.php`. Calling `get_header()` there triggers the
 * "Theme without header.php is deprecated since version 3.0.0" notice and outputs
 * nothing, so the theme header and footer disappear.
 *
 * This loader bridges both worlds: for classic themes it delegates to the usual
 * `get_header()` / `get_footer()`; for block themes it renders the equivalent
 * document scaffold (DOCTYPE, <head> with wp_head(), body, .wp-site-blocks wrapper)
 * and pulls in the theme's `header` / `footer` template parts via the core
 * `wp:template-part` block, exactly as the theme's own block templates do.
 *
 * @since 1.0
 */
class TemplateLoader {

	/**
	 * Rendered HTML of the `footer` block template part (block themes only).
	 *
	 * Pre-rendered in {@see TemplateLoader::header()} and printed in
	 * {@see TemplateLoader::footer()}.
	 *
	 * @since 1.0
	 * @access private
	 *
	 * @var string
	 */
	private static $footer_html = '';

	/**
	 * Whether the active theme is a block (FSE) theme.
	 *
	 * @return bool
	 *
	 * @since 1.0
	 * @access private
	 */
	private static function is_block_theme() {
		return function_exists( 'wp_is_block_theme' ) && wp_is_block_theme();
	}

	/**
	 * Open the page: render the theme header.
	 *
	 * Must be balanced with a later {@see TemplateLoader::footer()} call.
	 *
	 * For block themes BOTH template parts (header and footer) are rendered up front,
	 * before `wp_head()`. This is required because the block-support / layout styles
	 * the Style Engine produces while rendering those parts (e.g.
	 * `.wp-container-core-group-is-layout-*`) are flushed into `<head>` on
	 * `wp_enqueue_scripts`; anything rendered after `wp_head()` is too late and its
	 * inline styles are dropped (core's template-canvas.php builds its block markup
	 * before `<head>` for the same reason).
	 *
	 * The page content itself is NOT buffered: it is Elementor output (not blocks),
	 * so it produces no block-support styles, and rendering it in place — after
	 * `wp_head()`, exactly as a classic theme would — keeps Elementor's own
	 * style/script timing intact. The header is printed here; the pre-rendered footer
	 * is held and printed by footer().
	 *
	 * @param string $name  Optional. The name of the specialised header
	 *                      (e.g. 'shop'). Used only for classic themes.
	 *
	 * @since 1.0
	 * @access public
	 */
	public static function header( $name = '' ) {
		if ( ! self::is_block_theme() ) {
			get_header( $name );
			return;
		}
		// Render both template parts now (before wp_head) so their layout/block-support
		// styles reach the Style Engine in time to be printed in <head>. The core
		// `wp:template-part` block keeps the same `<header|footer class="wp-block-template-part">`
		// wrapper the theme's own templates produce, so theme styles bound to that
		// wrapper/tag are applied. The footer markup is held for footer().
		$header_html       = do_blocks( '<!-- wp:template-part {"slug":"header","area":"header","tagName":"header"} /-->' );
		self::$footer_html = do_blocks( '<!-- wp:template-part {"slug":"footer","area":"footer","tagName":"footer"} /-->' );
		?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="wp-site-blocks">
<?php
		// Theme-owned markup: the active block theme's own header template part, rendered by
		// core's do_blocks() — the same unescaped output core's block-template canvas prints.
		// Escaping it would strip the theme's own document chrome.
		echo $header_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	/**
	 * Close the page: render the theme footer.
	 *
	 * Must be balanced with an earlier {@see TemplateLoader::header()} call.
	 *
	 * @param string $name  Optional. The name of the specialised footer
	 *                      (e.g. 'shop'). Used only for classic themes.
	 *
	 * @since 1.0
	 * @access public
	 */
	public static function footer( $name = '' ) {
		if ( ! self::is_block_theme() ) {
			get_footer( $name );
			return;
		}
		// Theme-owned markup: the active block theme's own footer template part, rendered by
		// core's do_blocks() — the same unescaped output core's block-template canvas prints.
		echo self::$footer_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		self::$footer_html = '';
		?>
</div><!-- .wp-site-blocks -->
<?php wp_footer(); ?>
</body>
</html>
		<?php
	}
}
