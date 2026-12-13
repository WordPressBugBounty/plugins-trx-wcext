//-------------------------------------------
// Reusable modal dialogs (alert / confirm)
//-------------------------------------------
//
// A small, self-contained dialog helper used to display messages that may
// contain HTML (links, formatting, etc.) instead of the native, text-only
// window.alert() / window.confirm(). It has no dependency besides jQuery, so
// it works both in the WordPress admin and on the frontend (where jQuery UI
// or the Elementor dialogs library are not guaranteed to be loaded).
//
// Public API (all messages support HTML):
//
//   trx_wcext_alert( message, options | onClose )
//       A message with a single button ("OK" / "Close").
//
//   trx_wcext_confirm( message, options | onAccept )
//       A message with two buttons (accept / decline, e.g. Yes/No, OK/Cancel)
//       that waits for the user's choice and calls the matching callback.
//
//   trx_wcext_dialogs.alert()   / .confirm()   - the same, as an object;
//   trx_wcext_dialogs.open()                   - low-level builder (custom buttons);
//   trx_wcext_dialogs.close( value )           - close the topmost dialog.
//
// Common options: { title, type, closable, onClose }.
//   - alert:   { button }
//   - confirm: { accept, decline, onAccept, onDecline }
//   - type:    'info' | 'success' | 'warning' | 'error' | 'confirm' (affects the accent).
//
// The default titles and button captions are taken from the localized
// TRX_WCEXT_DIALOGS object (so they are translatable), with English fallbacks.

/* global jQuery:false */
/* global TRX_WCEXT_DIALOGS:false */

( function() {

	"use strict";

	var $     = jQuery,
		stack = [];		// The currently open dialogs (last one is the topmost).

	// Return a localized label by key, falling back to the passed default.
	function L( key, fallback ) {
		var labels = window.TRX_WCEXT_DIALOGS || {};
		return labels[ key ] != null && labels[ key ] !== '' ? labels[ key ] : fallback;
	}

	// The default title for a dialog of the given type.
	function title_by_type( type ) {
		switch ( type ) {
			case 'error':   return L( 'title_error',   'Error' );
			case 'warning': return L( 'title_warning', 'Warning' );
			case 'success': return L( 'title_success', 'Success' );
			case 'confirm': return L( 'title_confirm', 'Confirmation' );
			default:        return L( 'title_message', 'Message' );
		}
	}

	// Build and open a dialog. Returns an "entry" object with a close() method.
	//
	// params = {
	//   message  : string,   // body content (HTML allowed) - the reason this helper exists
	//   title    : string,   // header text (HTML allowed); '' or null hides the header
	//   type     : string,   // 'info' | 'success' | 'warning' | 'error' | 'confirm'
	//   closable : bool,     // allow the [x] / overlay click / Esc to dismiss (default true)
	//   buttons  : [ { text, value, primary, dismiss } ],
	//   onClose  : function( value )   // called with the pressed button's value
	// }
	function open( params ) {
		params = params || {};

		var type     = params.type || 'info',
			closable = params.closable !== false,
			buttons  = ( params.buttons && params.buttons.length )
						? params.buttons
						: [ { text: L( 'btn_ok', 'OK' ), value: true, primary: true, dismiss: true } ];

		// Resolve the values used for keyboard / overlay actions.
		var dismiss_value = false, has_dismiss = false,
			primary_value = null,  has_primary = false;
		$.each( buttons, function( i, b ) {
			if ( b.dismiss && ! has_dismiss ) { dismiss_value = b.value; has_dismiss = true; }
			if ( b.primary && ! has_primary ) { primary_value = b.value; has_primary = true; }
		} );

		// Markup.
		var $overlay = $( '<div class="trx_wcext_dialog_overlay" role="presentation"></div>' ),
			$dialog  = $( '<div class="trx_wcext_dialog" role="dialog" aria-modal="true" tabindex="-1"></div>' )
						.addClass( 'trx_wcext_dialog_' + type )
						.appendTo( $overlay );

		var title = params.title !== undefined ? params.title : title_by_type( type );
		if ( title ) {
			$( '<div class="trx_wcext_dialog_header"></div>' )
				.append( $( '<h6 class="trx_wcext_dialog_title"></h6>' ).html( title ) )
				.appendTo( $dialog );
		}

		// The message body. HTML is intentionally allowed here.
		$( '<div class="trx_wcext_dialog_content"></div>' )
			.html( params.message || '' )
			.appendTo( $dialog );

		var $footer = $( '<div class="trx_wcext_dialog_footer"></div>' ).appendTo( $dialog );
		$.each( buttons, function( i, b ) {
			$( '<button type="button"></button>' )
				.addClass( 'trx_wcext_dialog_button' + ( b.primary ? ' trx_wcext_dialog_button_primary' : '' ) )
				.html( b.text )
				.data( 'value', b.value )
				.appendTo( $footer );
		} );

		if ( closable ) {
			$( '<button type="button" class="trx_wcext_dialog_close"></button>' )
				.attr( 'aria-label', L( 'btn_close', 'Close' ) )
				.html( '&times;' )
				.appendTo( $dialog );
		}

		// The entry shared with the global keyboard handler and close().
		var entry = {
			$overlay      : $overlay,
			closable      : closable,
			dismiss_value : dismiss_value,
			has_primary   : has_primary,
			primary_value : primary_value,
			closed        : false,
			prev_focus    : document.activeElement
		};

		entry.close = function( value ) {
			if ( entry.closed ) {
				return;
			}
			entry.closed = true;
			var idx = stack.indexOf( entry );
			if ( idx >= 0 ) {
				stack.splice( idx, 1 );
			}
			$overlay.removeClass( 'trx_wcext_dialog_open' );
			// Remove from the DOM after the closing transition.
			setTimeout( function() {
				$overlay.remove();
				if ( ! stack.length ) {
					$( document.body ).removeClass( 'trx_wcext_dialog_active' );
				}
			}, 250 );
			// Restore the focus to the element that was active before the dialog opened.
			if ( entry.prev_focus && typeof entry.prev_focus.focus === 'function' ) {
				try { entry.prev_focus.focus(); } catch ( e ) {}
			}
			if ( typeof params.onClose === 'function' ) {
				params.onClose( value );
			}
		};

		// Button clicks close the dialog with the button's value.
		$footer.on( 'click', '.trx_wcext_dialog_button', function() {
			entry.close( $( this ).data( 'value' ) );
		} );

		// The [x] and a click on the backdrop dismiss the dialog.
		if ( closable ) {
			$dialog.on( 'click', '.trx_wcext_dialog_close', function() {
				entry.close( dismiss_value );
			} );
			$overlay.on( 'click', function( e ) {
				if ( e.target === $overlay[0] ) {
					entry.close( dismiss_value );
				}
			} );
		}

		// Mount and run the opening transition on the next frame.
		$( document.body ).addClass( 'trx_wcext_dialog_active' ).append( $overlay );
		stack.push( entry );
		( window.requestAnimationFrame || function( cb ) { setTimeout( cb, 16 ); } )( function() {
			$overlay.addClass( 'trx_wcext_dialog_open' );
		} );

		// Move the focus into the dialog (the primary button, or the box itself).
		var $primary = $footer.find( '.trx_wcext_dialog_button_primary' ).first();
		( $primary.length ? $primary : $dialog ).trigger( 'focus' );

		return entry;
	}

	// A single keyboard handler routes Esc / Enter to the topmost dialog.
	$( document ).on( 'keydown.trx_wcext_dialogs', function( e ) {
		if ( ! stack.length ) {
			return;
		}
		var entry = stack[ stack.length - 1 ];
		if ( e.which === 27 && entry.closable ) {				// Esc - dismiss.
			e.preventDefault();
			entry.close( entry.dismiss_value );
		} else if ( e.which === 13 && entry.has_primary ) {		// Enter - accept.
			var tag = ( e.target.tagName || '' ).toLowerCase();
			if ( tag === 'textarea' || tag === 'input' || tag === 'select' ) {
				return;		// Let form controls handle Enter themselves.
			}
			e.preventDefault();
			entry.close( entry.primary_value );
		}
	} );

	// Public object.
	var dialogs = {

		open: open,

		// A message with a single button. The second argument may be an options
		// object or a shorthand onClose callback.
		alert: function( message, options ) {
			if ( typeof options === 'function' ) {
				options = { onClose: options };
			}
			options = options || {};
			var type = options.type || 'info';
			return open( {
				type     : type,
				title    : options.title !== undefined ? options.title : title_by_type( type ),
				message  : message,
				closable : options.closable,
				buttons  : [ {
					text    : options.button || L( 'btn_ok', 'OK' ),
					value   : true,
					primary : true,
					dismiss : true
				} ],
				onClose  : function() {
					if ( typeof options.onClose === 'function' ) {
						options.onClose();
					}
				}
			} );
		},

		// A message with two buttons that waits for the user's choice. The second
		// argument may be an options object or a shorthand onAccept callback.
		confirm: function( message, options ) {
			if ( typeof options === 'function' ) {
				options = { onAccept: options };
			}
			options = options || {};
			var type = options.type || 'confirm';
			return open( {
				type     : type,
				title    : options.title !== undefined ? options.title : title_by_type( type ),
				message  : message,
				closable : options.closable,
				buttons  : [
					{ text: options.decline || L( 'btn_cancel', 'Cancel' ), value: false, dismiss: true },
					{ text: options.accept  || L( 'btn_ok',     'OK'     ), value: true,  primary: true }
				],
				onClose  : function( value ) {
					if ( value === true ) {
						if ( typeof options.onAccept === 'function' ) {
							options.onAccept();
						}
					} else if ( typeof options.onDecline === 'function' ) {
						options.onDecline();
					}
				}
			} );
		},

		// Close the topmost dialog (optionally with a value).
		close: function( value ) {
			if ( stack.length ) {
				stack[ stack.length - 1 ].close( value );
			}
		}
	};

	// Expose the object and the convenience globals.
	window.trx_wcext_dialogs = dialogs;
	window.trx_wcext_alert    = function( message, options ) { return dialogs.alert( message, options ); };
	window.trx_wcext_confirm  = function( message, options ) { return dialogs.confirm( message, options ); };

} )();
