<?php
namespace TrxWcext\Core\Options;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * An option field of the type 'checkbox'
 *
 * Add a checkbox to the options page
 *
 * @since 1.0
 */
class CustomizerFieldCheckbox extends CustomizerField {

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
		return '<label class="trx_wcext_options_item_label">'
				. '<input type="checkbox"'
						. ( ! empty( $field['class_field'] ) ? ' class="' . esc_attr( $field['class_field'] ) . '"' : '' )
						. ' name="trx_wcext_options_field_' . esc_attr( $name ) . '"'
						. ' value="1"'
						. ( ! empty( $field['val'] ) ? ' checked="checked"' : '' )
						. ( ! empty( $field['readonly'] ) ? ' readonly="readonly"' : '' )
				. ' />'
				. esc_html( ! empty( $field['label'] ) ? $field['label'] : $field['title'] )
			. '</label>';
	}

}
