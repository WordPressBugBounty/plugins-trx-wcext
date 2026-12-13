<?php
namespace TrxWcext\Core\Options;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * An option field of the type 'checklist'
 *
 * Add a checklist (sortable group of checkboxes) to the options page
 *
 * @since 1.0
 */
class CustomizerFieldChecklist extends CustomizerField {

	/**
	 * Display an inner layout of the field.
	 *
	 * Display tags inside field's wrapper.
	 *
	 * @param (string) name - a name of the field
	 * @param (array) field - an array with field description
	 *
	 * @return (string) output - a string with a html layout of the field
	 *
	 * @since 1.0
	 * @access protected
	 */
	protected function show_field_layout( $id, $name, $field ) {
		$field['options'] = apply_filters( 'trx_wcext_filter/options_get_list_choises', $field['options'], $name );
		$output = '<div class="trx_wcext_options_item_choises' . ( ! empty( $field['sortable'] ) ? ' trx_wcext_options_sortable' : '' ) . '">';
		// Convert string value to the array
		if ( ! empty( $field['val'] ) && ! is_array( $field['val'] ) ) {
			parse_str( str_replace( '|', '&', $field['val'] ), $field['val'] );
		}
		// Sort options by values order
		if ( ! empty( $field['sortable'] ) && is_array( $field['val'] ) ) {
			$field['options'] = trx_wcext_array_merge( $field['val'], $field['options'] );
		}
		// List of locked items: always enabled and not available for switching off
		$locked = ! empty( $field['locked'] ) && is_array( $field['locked'] ) ? $field['locked'] : array();
		// Tooltip explaining why a locked item cannot be disabled
		$locked_title = ! empty( $field['locked_title'] )
							? $field['locked_title']
							: esc_html__( 'This module is required for the plugin to work properly and cannot be disabled.', 'trx-wcext' );
		foreach ( $field['options'] as $k => $v ) {
			$is_locked = in_array( $k, $locked, true );
			$output .= '<label class="trx_wcext_options_item_label'
							. ( ! empty( $field['sortable'] ) ? ' trx_wcext_options_item_sortable' : '' )
							. ( $is_locked ? ' trx_wcext_options_item_locked' : '' )
						. '"'
							. ( $is_locked ? ' title="' . esc_attr( $locked_title ) . '"' : '' )
						. '>'
							. '<input type="checkbox"'
								. ( ! empty( $field['class_field'] ) ? ' class="' . esc_attr( $field['class_field'] ) . '"' : '' )
								. ' name="trx_wcext_options_field_' . esc_attr( $name ) . '[' . $k . ']"'
								. ' value="1"'
								. ' data-name="' . $k . '"'
								// Locked items are always checked; the saved value is enforced on the server side
								. ( $is_locked || ( isset( $field['val'][ $k ] ) && (int)$field['val'][ $k ] == 1 ) ? ' checked="checked"' : '' )
								. ( $is_locked ? ' disabled="disabled"' : '' )
							. ' />'
							. ( substr( $v, 0, 4 ) == 'http' ? '<img src="' . esc_url( $v ) . '">' : esc_html( $v ) )
					. '</label>';
		}
		$output .= '<input type="hidden" name="trx_wcext_options_field_' . esc_attr( $name ) . '"' . ' value="' . $this->prepare_field_value( $field ) . '" />'
				. '</div>';
		return $output;
	}

}
