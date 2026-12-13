<?php
namespace TrxWcext\Core\Options;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * An option field of the type 'select2'
 *
 * Add a select2 to the options page
 *
 * @since 1.0
 */
class CustomizerFieldSelect2 extends CustomizerFieldSelect {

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
		wp_enqueue_style( 'select2' );
		wp_enqueue_script( 'select2' );
		$field['class_field'] = ( ! empty( $field['class_field'] ) ? $field['class_field'] . ' ' : '' ) . 'select2_field';
		return parent::show_field_layout( $id, $name, $field );
	}

}
