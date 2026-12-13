/**
 * WooExt Templates — post edit screen admin script.
 *
 * Shows/hides controls in the "Template Settings" meta-box based on the selected Type:
 * - Include / Exclude (category controls) are shown only for types whose descriptor has
 *   `use_include_exclude = true` (hidden for the singleton page types).
 * - Each renderer module's type-specific block is marked with
 *   data-trx-wcext-wt-type="<slug>" (a comma-separated list is allowed) and is shown only
 *   for the matching Type.
 *
 * @since 1.0
 */
( function( $ ) {
	'use strict';

	var data  = window.TRX_WCEXT_WOO_TEMPLATE_ADMIN || {};
	var types = data.types || {};

	/**
	 * Whether a data-trx-wcext-wt-type token list contains the given slug.
	 *
	 * @param {string} attr Attribute value (single slug or comma-separated list).
	 * @param {string} slug Currently selected type slug.
	 * @return {boolean}
	 */
	function typeMatches( attr, slug ) {
		if ( ! attr ) {
			return false;
		}
		var list = attr.split( ',' );
		for ( var i = 0; i < list.length; i++ ) {
			if ( list[ i ].trim() === slug ) {
				return true;
			}
		}
		return false;
	}

	/**
	 * Apply visibility rules for the selected type.
	 *
	 * @param {string} slug Selected type slug.
	 */
	function applyType( slug ) {
		var info      = types[ slug ] || {};
		var useIncEx  = !! info.use_include_exclude;

		// Category controls (Include / Exclude).
		$( '.trx-wcext-wt-field-categories' ).toggleClass( 'trx-wcext-wt-hidden', ! useIncEx );

		// Renderer-module type-specific blocks.
		$( '[data-trx-wcext-wt-type]' ).each( function() {
			var attr = $( this ).attr( 'data-trx-wcext-wt-type' );
			$( this ).toggleClass( 'trx-wcext-wt-hidden', ! typeMatches( attr, slug ) );
		} );
	}

	$( function() {
		var $type = $( '#trx_wcext_wt_type' );
		if ( ! $type.length ) {
			return;
		}
		applyType( $type.val() );
		$type.on( 'change', function() {
			applyType( $( this ).val() );
		} );
	} );

} )( jQuery );
