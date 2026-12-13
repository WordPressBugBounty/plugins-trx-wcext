/**
 * ThemeREX WooCommerce Extensions - Attribute Swatches (Admin)
 *
 * Handles WordPress color picker and media uploader for swatch term meta fields.
 */
(function( $ ) {
	'use strict';

	var TrxWcextSwatchesAdmin = {

		/**
		 * Initialize admin swatch controls
		 */
		init: function() {
			this.initColorPicker();
			this.initImageUploader();

			// Re-init after new term is added (WordPress resets the form via AJAX)
			$( document ).ajaxComplete( function( e, xhr, settings ) {
				if ( settings.data && typeof settings.data === 'string' && settings.data.indexOf( 'action=add-tag' ) !== -1 ) {
					TrxWcextSwatchesAdmin.resetAndReinit();
				}
			});
		},

		/**
		 * Initialize WordPress color picker on .trx-wcext-color-picker fields
		 */
		initColorPicker: function() {
			$( '.trx-wcext-color-picker' ).each( function() {
				if ( ! $( this ).hasClass( 'wp-color-picker' ) ) {
					$( this ).wpColorPicker();
				}
			});
		},

		/**
		 * Initialize media uploader for image swatch fields
		 */
		initImageUploader: function() {
			var self = this;

			// Upload button
			$( document ).on( 'click', '.trx-wcext-swatch-image-upload', function( e ) {
				e.preventDefault();
				self.openMediaUploader( $( this ) );
			});

			// Remove button
			$( document ).on( 'click', '.trx-wcext-swatch-image-remove', function( e ) {
				e.preventDefault();
				var $wrapper = $( this ).closest( '.trx-wcext-swatch-image-wrapper' );
				$wrapper.find( 'input[type="hidden"]' ).val( '' );
				$wrapper.find( '.trx-wcext-swatch-image-preview' ).html( '' );
				$( this ).hide();
			});
		},

		/**
		 * Open the WordPress media library to select an image
		 */
		openMediaUploader: function( $button ) {
			var $wrapper = $button.closest( '.trx-wcext-swatch-image-wrapper' );
			var strings  = window.TRX_WCEXT_SWATCHES_ADMIN || {};

			var frame = wp.media({
				title:    strings.media_title || 'Select Image',
				button:   { text: strings.media_button || 'Use this image' },
				multiple: false,
				library:  { type: 'image' }
			});

			frame.on( 'select', function() {
				var attachment = frame.state().get( 'selection' ).first().toJSON();
				var thumbUrl   = ( attachment.sizes && attachment.sizes.thumbnail )
								? attachment.sizes.thumbnail.url
								: attachment.url;

				$wrapper.find( 'input[type="hidden"]' ).val( attachment.id );
				$wrapper.find( '.trx-wcext-swatch-image-preview' ).html(
					'<img src="' + thumbUrl + '" alt="" />'
				);
				$wrapper.find( '.trx-wcext-swatch-image-remove' ).show();
			});

			frame.open();
		},

		/**
		 * Reset form fields and reinitialize after adding a new term
		 */
		resetAndReinit: function() {
			// Reset color picker
			$( '.trx-wcext-color-picker' ).each( function() {
				var $picker = $( this );
				// Destroy and recreate the color picker
				var $container = $picker.closest( '.wp-picker-container' );
				if ( $container.length ) {
					$container.replaceWith( $picker );
				}
				$picker.val( '' ).removeClass( 'wp-color-picker' );
			});
			this.initColorPicker();

			// Reset image fields
			$( '.trx-wcext-swatch-image-wrapper' ).each( function() {
				$( this ).find( 'input[type="hidden"]' ).val( '' );
				$( this ).find( '.trx-wcext-swatch-image-preview' ).html( '' );
				$( this ).find( '.trx-wcext-swatch-image-remove' ).hide();
			});
		}

	};


	$( function() {
		TrxWcextSwatchesAdmin.init();
	});

})( jQuery );
