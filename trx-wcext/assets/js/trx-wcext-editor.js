/**
 * ThemeREX WooCommerce Extensions - Elementor editor helpers.
 *
 * Loaded only inside the Elementor editor preview. It replaces the inline
 * <script> blocks the widgets used to print from PHP: wordpress.org rejects
 * every <script> tag echoed from PHP, and the editor renders widgets over AJAX,
 * where wp_footer (and therefore the plugin's inline-HTML holder) never runs.
 */
( function( $ ) {
	'use strict';

	/**
	 * WooCommerce builds its product tabs and the review form on an "init" event
	 * that only fires on a full page load. A widget re-rendered in the editor has
	 * to be told to run it again.
	 */
	function initWcTabs( $scope ) {
		$scope.find( '.wc-tabs-wrapper, .woocommerce-tabs, #rating' ).trigger( 'init' );
	}

	$( window ).on( 'elementor/frontend/init', function() {
		if ( 'undefined' === typeof elementorFrontend || ! elementorFrontend.hooks ) {
			return;
		}
		elementorFrontend.hooks.addAction(
			'frontend/element_ready/trx-wcext-single-product-tabs.default',
			initWcTabs
		);
	} );

}( jQuery ) );
