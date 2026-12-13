<?php
namespace TrxWcext\Core\Api\Woocommerce\Modules\WooTemplate;

use TrxWcext\Plugin;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

/**
 * WooExt Templates plugin options.
 *
 * Owns the "Templates" options tab (its section header) and the singleton template
 * selects this module is responsible for: Cart, Checkout, My Account. Each is a dropdown
 * of published woo-template posts of that type (with a "- Not Selected -" sentinel) that,
 * when set, overrides the corresponding native WooCommerce page (see {@see PageOverride}).
 *
 * Wishlist and Compare register their own selects into the same Templates section from
 * their respective modules.
 *
 * @since 1.0
 */
class Options {

	/**
	 * Types whose option selects this module renders.
	 */
	const OWNED_TYPES = array( 'cart', 'checkout', 'my-account' );

	/**
	 * Constructor — register hooks.
	 *
	 * @since 1.0
	 * @access public
	 */
	public function __construct() {
		// Priority 9 so the Templates section is created as the first section after General,
		// matching where the archive module used to create it.
		add_filter( 'trx_wcext_filter/options_list', array( $this, 'register_options' ), 9 );
	}

	/**
	 * Create the Templates section and append the Cart/Checkout/My-Account selects.
	 *
	 * @hook filter 'trx_wcext_filter/options_list', 9
	 *
	 * @param array $options Current options definitions.
	 * @return array
	 *
	 * @since 1.0
	 * @access public
	 */
	public function register_options( $options ) {

		$is_options_page = Plugin::instance()->html->get_value_gp( 'page' ) === 'trx_wcext_options_page';

		// Ensure the Templates section exists (idempotent — another module may already
		// have created it under the same key).
		if ( ! isset( $options['templates_section'] ) ) {
			Plugin::instance()->utils->array_insert_before( $options, 'general_section', array(
				'templates_section' => array(
					'title' => esc_html__( 'Templates', 'trx-wcext' ),
					'desc'  => esc_html__( 'Templates to substitute the default WooCommerce pages', 'trx-wcext' ),
					'type'  => 'section',
				),
			) );
		}

		$fields = array();
		foreach ( Types::option_types() as $slug => $descriptor ) {
			if ( ! in_array( $slug, self::OWNED_TYPES, true ) ) {
				continue;
			}
			$fields[ $descriptor['option_key'] ] = array(
				'title'   => sprintf(
					/* translators: %s: template type label (e.g. "Cart"). */
					esc_html__( '%s Template', 'trx-wcext' ),
					$descriptor['label']
				),
				'desc'    => sprintf(
					/* translators: %s: template type label (e.g. "Cart"). */
					esc_html__( 'Select a WooExt Template to render instead of the default WooCommerce %s page. Choose "- Not Selected -" to keep the WooCommerce page.', 'trx-wcext' ),
					$descriptor['label']
				),
				'options' => ! $is_options_page ? array() : $this->get_template_options( $slug ),
				'std'     => 0,
				'type'    => 'select',
			);
		}

		if ( ! empty( $fields ) ) {
			Plugin::instance()->utils->array_insert_after( $options, 'templates_section', $fields );
		}

		return $options;
	}

	/**
	 * Build the dropdown for a singleton type: "- Not Selected -" then published
	 * woo-template posts of that type.
	 *
	 * @param string $slug Type slug.
	 * @return array<int, string>
	 *
	 * @since 1.0
	 * @access private
	 */
	private function get_template_options( $slug ) {
		$options = array(
			0 => esc_html__( '- Not Selected -', 'trx-wcext' ),
		);
		foreach ( Resolver::posts_of_type( $slug ) as $post_id ) {
			$title = get_the_title( $post_id );
			$options[ (int) $post_id ] = '' !== $title ? $title : sprintf( '#%d', (int) $post_id );
		}
		return $options;
	}

}
