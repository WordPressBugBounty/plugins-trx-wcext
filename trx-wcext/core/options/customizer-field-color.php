<?php
namespace TrxWcext\Core\Options;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * An option field of the type 'color'
 *
 * Add a color to the options page
 *
 * @since 1.0
 */
class CustomizerFieldColor extends CustomizerField {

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
		return '<input type="text"'
					. ' class="trx_wcext_color_selector'
						. ( ! empty( $field['class_field'] ) ? ' ' . esc_attr( $field['class_field'] ) : '' )
						. '"'
					. ' name="trx_wcext_options_field_' . esc_attr( $name ) . '"'
					. ' value="' . esc_attr( $field['val'] ) . '"'
					. ( ! empty( $field['readonly'] ) ? ' readonly="readonly"' : '' )
				. ' />';
	}

}
