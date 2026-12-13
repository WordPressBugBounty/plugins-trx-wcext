<?php
namespace TrxWcext\Core\Api\Woocommerce\Modules\UseAsFilter;

use TrxWcext\Plugin;
use TrxWcext\Core\Api\Woocommerce\Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

/**
 * UseAsFilter module.
 *
 * Adds a checkbox to WooCommerce attributes "Use As Filter".
 * When enabled, this attribute can be used for filtering of the product catalog,
 * with widgets "Product Filter: Attribute" and "Product Filter: Attributes (Auto).
 *
 * @since 1.0
 */
class UseAsFilter extends Base {

	/**
	 * WooCommerce option key that stores the checkbox state ('yes' | 'no').
	 *
	 * @since 2.3
	 */
	const OPTION_KEY = 'trx_wcext_use_as_filter';

	/**
	 * Option key that stores the attributes data
	 *
	 * @since 2.3
	 */
	const ATTRIBUTES_KEY = 'trx_wcext_attributes_data';

	/**
	 * Legacy shared option name (written by ThemeREX themes) -- read-only fallback,
	 * this plugin never writes to it.
	 */
	const LEGACY_ATTRIBUTES_KEY = 'woocommerce_attributes_data';

	/**
	 * Register hooks.
	 *
	 * @hook action 'trx_wcext_action/hooks'
	 *
	 * @since 1.0
	 * @access public
	 */
	public function hooks() {
		// Disallow the plugin 'trx_addons' to add same parameter to the attributes
		add_filter( 'trx_addons_filter_woocommerce_add_use_as_filter_to_attribute', '__return_false' );

		// Add the checkbox 'Use as a filter' to the WooCommerce attribute add/edit form
		add_action( 'woocommerce_after_add_attribute_fields',  array( $this, 'add_checkbox_use_as_filter_to_attribute' ) );
		add_action( 'woocommerce_after_edit_attribute_fields', array( $this, 'add_checkbox_use_as_filter_to_attribute' ) );

		// Save the state of the checkbox 'Use as a filter' to the WooCommerce attribute meta
		add_action( 'woocommerce_attribute_added',   array( $this, 'save_checkbox_use_as_filter_to_attribute' ), 10, 2 );
		add_action( 'woocommerce_attribute_updated', array( $this, 'save_checkbox_use_as_filter_to_attribute' ), 10, 3 );
	}

	/**
	 * Return an attribute data by ID
	 *
	 * @param int $id     Attribute ID
	 * @param string $field  Field name to return. If empty - return full attribute object
	 * 
	 * @return string  	 Attribute data
	 */
	private function get_attribute_by_id( $id, $field = '' ) {
		static $attributes = array();
		global $wpdb;
		if ( ! isset( $attributes[ $id ] ) ) {
			$attributes[ $id ] = $wpdb->get_row(
				$wpdb->prepare( "SELECT attribute_type, attribute_label, attribute_name, attribute_orderby, attribute_public
									FROM {$wpdb->prefix}woocommerce_attribute_taxonomies WHERE attribute_id = %d",
								$id
				)
			);
		}
		return ! empty( $field )
					? ( ! empty( $attributes[ $id ]->{$field} ) ? $attributes[ $id ]->{$field} : '' )
					: $attributes[ $id ];
	}

	/**
	 * Return an extended data for WooCommerce attributes
	 *
	 * @param string $name     Attribute name
	 * @param string $field    Field name to return. If empty - return full attribute object
	 * @param string $default  Default value to return
	 *
	 * @return string  	 Attribute data
	 */
	private function get_attribute_data( $name = '', $field = '', $default = '' ) {
		$att_data = get_option( self::ATTRIBUTES_KEY );
		if ( false === $att_data ) {
			$att_data = get_option( self::LEGACY_ATTRIBUTES_KEY );
		}
		if ( empty( $att_data ) || ! is_array( $att_data ) ) {
			$att_data = array();
		}
		if ( empty( $name ) ) {
			return $att_data;
		} else {
			if ( substr( $name, 0, 3 ) == 'pa_' ) {
				$name = substr( $name, 3 );
			}
			if ( empty( $field ) ) {
				return isset( $att_data[ $name ] ) ? $att_data[ $name ] : array();
			} else {
				return isset( $att_data[ $name ][ $field ] ) ? $att_data[ $name ][ $field ] : $default;
			}
		}
	}

	/**
	 * Whether a WooCommerce attribute is allowed to be used as a product filter.
	 *
	 * Reads the "Use as a filter" flag from the 'trx_wcext_attributes_data' option (legacy fallback: 'woocommerce_attributes_data') (also
	 * maintained by the 'trx_addons' plugin), keyed by the bare attribute name under 'attribute_filter'.
	 * A missing entry counts as enabled, for backward compatibility with installations created before
	 * this flag existed. Static so the filter widgets can consult it without instantiating the module.
	 *
	 * @param string $name  Attribute taxonomy ('pa_color') or bare attribute name ('color').
	 *
	 * @return bool  true if the attribute may be used as a filter.
	 *
	 * @since 2.3
	 * @access public
	 * @static
	 */
	public static function is_attribute_used_as_filter( $name ) {
		if ( empty( $name ) ) {
			return true;
		}
		if ( substr( $name, 0, 3 ) == 'pa_' ) {
			$name = substr( $name, 3 );
		}
		$att_data = get_option( self::ATTRIBUTES_KEY );
		if ( false === $att_data ) {
			$att_data = get_option( self::LEGACY_ATTRIBUTES_KEY );
		}
		// No stored value for this attribute → treat as enabled (old installs had no such flag).
		if ( empty( $att_data ) || ! is_array( $att_data ) || ! isset( $att_data[ $name ]['attribute_filter'] ) ) {
			return true;
		}
		return (int) $att_data[ $name ]['attribute_filter'] > 0;
	}

	/**
	 * Set an extended data for WooCommerce attributes
	 *
	 * @param mixed  $data   Attribute data
	 * @param string $name   Attribute name
	 * @param string $field  Field name to update. If empty - update full attribute object
	 */
	private function set_attribute_data( $data, $name = '', $field = '' ) {
		$att_data = get_option( self::ATTRIBUTES_KEY );
		if ( false === $att_data ) {
			$att_data = get_option( self::LEGACY_ATTRIBUTES_KEY );
		}
		if ( empty( $att_data ) || ! is_array( $att_data ) ) {
			$att_data = array();
		}
		if ( empty( $name ) ) {
			$att_data = $data;
		} else {
			if ( substr( $name, 0, 3 ) == 'pa_' ) {
				$name = substr( $name, 3 );
			}
			if ( empty( $field ) ) {
				$att_data[ $name ] = $data;
			} else {
				$att_data[ $name ][ $field ] = $data;
			}
		}
		update_option( self::ATTRIBUTES_KEY, $att_data );
	}

	/**
	 * Add the checkbox 'Use as a filter' to the WooCommerce attribute add/edit form
	 * 
	 * @hooked woocommerce_after_add_attribute_fields, 10
	 * @hooked woocommerce_after_edit_attribute_fields, 10
	 */
	public function add_checkbox_use_as_filter_to_attribute() {
		$att_filter = true;
		$edit = isset( $_GET['edit'] ) ? absint( $_GET['edit'] ) : 0;
		if ( $edit > 0 ) {
			$att_name = $this->get_attribute_by_id( $edit, 'attribute_name' );
			if ( ! empty( $att_name ) ) {
				$att_filter = self::is_attribute_used_as_filter( $att_name );
			}
		}
		?>
		<tr class="form-field form-required">
			<th scope="row" valign="top">
				<label for="attribute_filter"><?php esc_html_e( 'Use as a filter', 'trx-wcext' ); ?></label>
			</th>
			<td>
				<input name="attribute_filter" id="attribute_filter" type="checkbox" value="1" <?php checked( $att_filter, true ); ?> />
				<p class="description"><?php esc_html_e( 'This attribute can be used to filter products in a category.', 'trx-wcext' ); ?></p>
			</td>
		</tr>
		<?php
	}

	/**
	 * Save the state of the checkbox 'Use as a filter' to the WooCommerce attribute meta
	 * 
	 * @hooked woocommerce_attribute_added, 10
	 * @hooked woocommerce_attribute_updated, 10
	 * 
	 * @param int $id  Attribute ID
	 * @param array $data  Attribute data
	 * @param string $old_slug  Old attribute slug
	 */
	function save_checkbox_use_as_filter_to_attribute( $id, $data, $old_slug = '' ) {
		if ( $id > 0
			&& Plugin::instance()->html->check_url( 'edit.php' )
			&& Plugin::instance()->html->get_value_gp( 'post_type' ) == 'product'
			&& Plugin::instance()->html->get_value_gp( 'page' ) == 'product_attributes'
			&& current_user_can( 'manage_product_terms' )
		) {
			if ( current_action() == 'woocommerce_attribute_added' ) {
				check_admin_referer( 'woocommerce-add-new_attribute' );
			} else {
				check_admin_referer( 'woocommerce-save-attribute_' . $id );
			}
			$att_name = $this->get_attribute_by_id( $id, 'attribute_name' );
			if ( ! empty( $att_name ) ) {
				$this->set_attribute_data(
					isset( $_POST['attribute_filter'] ) ? (int)$_POST['attribute_filter'] : 0,
					$att_name,
					'attribute_filter'
				);
			}
		}
	}

}
