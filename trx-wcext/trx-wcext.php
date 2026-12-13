<?php
/**
 * Plugin Name: ThemeREX eCommerce Extensions for Elementor
 * Description: Adds custom page templates and many Elementor widgets for WooCommerce
 * Plugin URI: https://wooextension.themerex.net/
 * Author: ThemeREX
 * Version: 1.0.3
 * Author URI: https://themerex.net/?utm_source=trx-wcext&utm_campaign=author-uri&utm_medium=wp-dash
 *
 * Text Domain: trx-wcext
 * Domain Path: /languages/
 * Requires at least: 6.5
 * Requires PHP: 7.4
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Requires Plugins: woocommerce, elementor
 *
 * @package ThemeREX eCommerce Extensions
 * @category Core
 *
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( ! defined( 'TRX_WCEXT_FILE' ) )      define( 'TRX_WCEXT_FILE', __FILE__ );
if ( ! defined( 'TRX_WCEXT_BASE' ) )      define( 'TRX_WCEXT_BASE', dirname( plugin_basename( TRX_WCEXT_FILE ) ) );
if ( ! defined( 'TRX_WCEXT_DIR' ) )       define( 'TRX_WCEXT_DIR',  plugin_dir_path( TRX_WCEXT_FILE ) );
if ( ! defined( 'TRX_WCEXT_URL' ) )       define( 'TRX_WCEXT_URL',  plugins_url( '/', TRX_WCEXT_FILE ) );

if ( ! defined( 'TRX_WCEXT_CORE' ) )            define( 'TRX_WCEXT_CORE',            'core/' );
if ( ! defined( 'TRX_WCEXT_API' ) )             define( 'TRX_WCEXT_API',             TRX_WCEXT_CORE . 'api/' );
if ( ! defined( 'TRX_WCEXT_API_ELEMENTOR' ) )   define( 'TRX_WCEXT_API_ELEMENTOR',   TRX_WCEXT_API . 'elementor/' );
if ( ! defined( 'TRX_WCEXT_API_WOOCOMMERCE' ) ) define( 'TRX_WCEXT_API_WOOCOMMERCE', TRX_WCEXT_API . 'woocommerce/' );
if ( ! defined( 'TRX_WCEXT_MODULES' ) )         define( 'TRX_WCEXT_MODULES',         TRX_WCEXT_CORE . 'modules/' );

require_once TRX_WCEXT_DIR . 'core/plugin.php';

/**
 * Return a name of the plugin's admin menu
 *
 * @since 1.0
 *
 * @return string  A title of the admin menu item.
 */
if ( ! function_exists( 'trx_wcext_get_plugin_name' ) ) {
	function trx_wcext_get_plugin_name() {
		return esc_html__( 'TRX Woo Extensions', 'trx-wcext' );
	}
}

/**
 * Add a "Docs" link to the plugin's row on the Plugins page.
 *
 * @since 2.1.1
 *
 * @param array  $links  An array of the plugin's metadata links.
 * @param string $file   Path to the plugin file relative to the plugins directory.
 *
 * @return array  Modified array of the plugin's metadata links.
 */
if ( ! function_exists( 'trx_wcext_plugin_row_meta' ) ) {
	add_filter( 'plugin_row_meta', 'trx_wcext_plugin_row_meta', 10, 2 );
	function trx_wcext_plugin_row_meta( $links, $file ) {
		if ( plugin_basename( TRX_WCEXT_FILE ) === $file ) {
			$links[] = sprintf(
				'<a href="%1$s" target="_blank">%2$s</a>',
				esc_url( 'https://doc.themerex.net/trx-wcext/' ),
				esc_html__( 'Docs', 'trx-wcext' )
			);
		}
		return $links;
	}
}

// Translations are loaded automatically by WordPress.org for the 'trx-wcext' text domain (WP 4.6+).
