/**
 * WooExt Templates — "Add New" popup.
 *
 * Intercepts the default "Add New" action on the woo-template list screen and opens a
 * popup to pre-configure the new template (Title, Type, Include/Exclude, prebuilt
 * Template), then creates it via AJAX and either opens the Elementor editor or the WP
 * edit screen.
 *
 * @since 1.0
 */
( function( $ ) {
	'use strict';

	var data = window.TRX_WCEXT_WOO_TEMPLATE_ADD_NEW || {};
	var types = data.types || {};
	var i18n = data.i18n || {};

	var $modal, $type, $title, $label, $labelField, $include, $exclude, $templateWrap, $templateGrid, $templateInput, $error;
	var $sliderPrev, $sliderNext;
	var $gsField, $gsMatch, $gsKeep, $gsCreateWrap, $gsCreate;
	var $pageSettingsField, $pageSettings;

	/**
	 * Init selectWoo/select2 on a multi-select, if available.
	 *
	 * @param {jQuery} $el Target select.
	 */
	function enhance( $el ) {
		// Already enhanced — nothing to do.
		if ( $el.data( 'select2' ) ) {
			return;
		}
		// width: '100%' so it sizes correctly; dropdownParent so the dropdown renders
		// inside the high-z-index modal (otherwise it appears behind the overlay).
		var opts = {
			width: '100%',
			dropdownParent: $el.closest( '.trx-wcext-wt-modal-dialog' )
		};
		if ( $.fn.selectWoo ) {
			$el.selectWoo( opts );
		} else if ( $.fn.select2 ) {
			$el.select2( opts );
		}
	}

	/**
	 * Destroy selectWoo/select2 on a multi-select, if active.
	 *
	 * @param {jQuery} $el Target select.
	 */
	function unenhance( $el ) {
		if ( $el.data( 'select2' ) ) {
			$el.selectWoo ? $el.selectWoo( 'destroy' ) : $el.select2( 'destroy' );
		}
	}

	/**
	 * Rebuild the template picker grid for the selected type.
	 *
	 * @param {string} slug Type slug.
	 */
	function renderTemplates( slug ) {
		var info = types[ slug ] || {};
		var list = info.templates || [];

		$templateGrid.empty();
		$templateInput.val( '' );

		if ( ! list.length ) {
			$templateWrap.attr( 'hidden', true );
			updateGlobalStyles();
			updatePageSettings();
			return;
		}

		list.forEach( function( tpl ) {
			var $item = $(
				'<div class="trx-wcext-wt-template-item" tabindex="0" role="button"></div>'
			).attr( 'data-template-id', tpl.id );

			if ( tpl.preview_url ) {
				$item.append( $( '<img alt="" />' ).attr( 'src', tpl.preview_url ) );
			}
			$item.append( $( '<span class="trx-wcext-wt-template-name"></span>' ).text( tpl.name || tpl.id ) );
			$templateGrid.append( $item );
		} );

		$templateWrap.removeAttr( 'hidden' );

		// Reset scroll position and refresh the slider arrows for the new set.
		$templateGrid.scrollLeft( 0 );
		updateArrows();
		updateGlobalStyles();
		updatePageSettings();
	}

	/**
	 * Show the "how to apply styles" choice only on V4 (Atomic) sites once a template is
	 * picked (the choice governs how that template's Global Classes / Variables are imported).
	 */
	function updateGlobalStyles() {
		if ( ! $gsField || ! $gsField.length ) {
			return;
		}
		var show = !! data.atomic_v4 && !! $templateInput.val();
		$gsField.attr( 'hidden', show ? null : true );
	}

	/**
	 * Show the "Add the template's page settings to my site." opt-in once a template is picked.
	 * Independent of the Global Classes / Variables choice and not tied to V4 (Atomic).
	 */
	function updatePageSettings() {
		if ( ! $pageSettingsField || ! $pageSettingsField.length ) {
			return;
		}
		$pageSettingsField.attr( 'hidden', $templateInput.val() ? null : true );
	}

	/**
	 * Resolve the chosen Global Classes / Variables import mode, mirroring Elementor:
	 * "Use this site's style" → match_site; "Keep the template styles" → keep_create when the
	 * "add to my site" box is ticked, otherwise keep_flatten. Empty when not applicable.
	 *
	 * @return {string}
	 */
	function getImportMode() {
		if ( ! data.atomic_v4 || ! $templateInput.val() || ! $gsMatch.length ) {
			return '';
		}
		if ( $gsMatch.is( ':checked' ) ) {
			return 'match_site';
		}
		return ( $gsCreate.length && $gsCreate.is( ':checked' ) ) ? 'keep_create' : 'keep_flatten';
	}

	/**
	 * Resolve whether the template's page settings should be imported. This is a dedicated
	 * opt-in checkbox, independent of the Global Classes / Variables choice.
	 *
	 * @return {string} '1' to import, '' to skip.
	 */
	function getImportPageSettings() {
		if ( ! $templateInput.val() || ! $pageSettings || ! $pageSettings.length ) {
			return '';
		}
		return $pageSettings.is( ':checked' ) ? '1' : '';
	}

	/**
	 * Enable/disable the slider arrows from the track's current scroll position; hide them
	 * entirely when everything already fits (no overflow).
	 */
	function updateArrows() {
		if ( ! $sliderPrev || ! $sliderPrev.length ) {
			return;
		}
		var track = $templateGrid.get( 0 );
		if ( ! track ) {
			return;
		}
		// 1px slack absorbs sub-pixel rounding at the track ends.
		var overflow = track.scrollWidth - track.clientWidth > 1;
		$templateGrid.closest( '.trx-wcext-wt-template-slider' ).toggleClass( 'is-static', ! overflow );

		$sliderPrev.prop( 'disabled', track.scrollLeft <= 0 );
		$sliderNext.prop( 'disabled', track.scrollLeft + track.clientWidth >= track.scrollWidth - 1 );
	}

	/**
	 * Scroll the template track by roughly one viewport in the given direction.
	 *
	 * @param {number} dir -1 for previous, 1 for next.
	 */
	function slide( dir ) {
		var track = $templateGrid.get( 0 );
		if ( ! track ) {
			return;
		}
		var step = Math.max( 1, Math.round( track.clientWidth * 0.9 ) );
		var left = track.scrollLeft + ( dir * step );
		if ( track.scrollTo ) {
			track.scrollTo( { left: left, behavior: 'smooth' } );
		} else {
			track.scrollLeft = left;
		}
	}

	/**
	 * Apply per-type visibility (categories + template picker).
	 *
	 * @param {string} slug Type slug.
	 */
	function applyType( slug ) {
		var info = types[ slug ] || {};
		var useIncEx = !! info.use_include_exclude;

		// "Label" override field — only for types that declare one (Size Guide, Custom Tab).
		$labelField.attr( 'hidden', info.use_label ? null : true );

		$modal.find( '.trx-wcext-wt-modal-field-categories' ).attr( 'hidden', useIncEx ? null : true );

		// Enhance the category selects only once they are visible — select2 needs a
		// visible element to measure its width correctly.
		if ( useIncEx ) {
			enhance( $include );
			enhance( $exclude );
		}

		renderTemplates( slug );
	}

	/**
	 * Open the popup, resetting fields.
	 */
	function openModal() {
		clearError();
		$title.val( '' );
		$label.val( '' );
		$include.val( null );
		$exclude.val( null );

		var preselect = data.active_type && types[ data.active_type ] ? data.active_type : $type.find( 'option:first' ).val();
		$type.val( preselect );

		// Show the modal first, then enhance (applyType does it) so select2 initialises
		// on visible elements.
		// Reset the global-styles choice to Elementor's default.
		if ( $gsMatch && $gsMatch.length ) {
			$gsMatch.prop( 'checked', true );
			$gsCreate.prop( 'checked', true );
			$gsCreateWrap.attr( 'hidden', true );
		}

		// Reset the page-settings opt-in to its default (checked).
		if ( $pageSettings && $pageSettings.length ) {
			$pageSettings.prop( 'checked', true );
		}

		$modal.removeAttr( 'hidden' );
		$( 'body' ).addClass( 'trx-wcext-wt-modal-open' );

		applyType( $type.val() );
		$type.trigger( 'focus' );
	}

	/**
	 * Close the popup.
	 */
	function closeModal() {
		$modal.attr( 'hidden', true );
		$( 'body' ).removeClass( 'trx-wcext-wt-modal-open' );
		unenhance( $include );
		unenhance( $exclude );
	}

	function showError( msg ) {
		$error.text( msg ).removeAttr( 'hidden' );
	}

	function clearError() {
		$error.text( '' ).attr( 'hidden', true );
	}

	/**
	 * Submit the popup → create the post via AJAX.
	 *
	 * @param {string} mode 'create' | 'elementor'.
	 * @param {jQuery} $btn Clicked button.
	 */
	function submit( mode, $btn ) {
		clearError();

		var title = $.trim( $title.val() );
		var type = $type.val();

		if ( ! title ) {
			showError( i18n.title_required || 'Please enter a title.' );
			$title.trigger( 'focus' );
			return;
		}
		if ( ! type ) {
			showError( i18n.type_required || 'Please choose a type.' );
			return;
		}

		var $buttons = $modal.find( '[data-trx-wcext-wt-submit]' );
		$buttons.prop( 'disabled', true );
		$btn.addClass( 'updating-message' );

		$.post( data.ajax_url, {
			action: data.action,
			nonce: data.nonce,
			title: title,
			type: type,
			label: $.trim( $label.val() ),
			include: $include.val() || [],
			exclude: $exclude.val() || [],
			template: $templateInput.val() || '',
			import_mode: getImportMode(),
			import_page_settings: getImportPageSettings()
		} ).done( function( resp ) {
			if ( resp && resp.success && resp.data ) {
				if ( 'elementor' === mode ) {
					// Open the new post in the Elementor editor in the SAME tab.
					window.location.href = resp.data.elementor_link || resp.data.edit_link;
				} else {
					// Reload the list on the new template's Type tab.
					window.location.href = resp.data.list_link || resp.data.edit_link;
				}
				return;
			}
			showError( ( resp && resp.data && resp.data.message ) ? resp.data.message : ( i18n.error || 'Error' ) );
			$buttons.prop( 'disabled', false );
			$btn.removeClass( 'updating-message' );
		} ).fail( function() {
			showError( i18n.error || 'Error' );
			$buttons.prop( 'disabled', false );
			$btn.removeClass( 'updating-message' );
		} );
	}

	$( function() {
		$modal = $( '#trx-wcext-wt-add-new-modal' );
		if ( ! $modal.length ) {
			return;
		}
		$type = $( '#trx-wcext-wt-popup-type' );
		$title = $( '#trx-wcext-wt-popup-title' );
		$label = $( '#trx-wcext-wt-popup-label' );
		$labelField = $modal.find( '.trx-wcext-wt-modal-field-label' );
		$include = $( '#trx-wcext-wt-popup-include' );
		$exclude = $( '#trx-wcext-wt-popup-exclude' );
		$templateWrap = $modal.find( '.trx-wcext-wt-modal-field-template' );
		$templateGrid = $( '#trx-wcext-wt-popup-template-grid' );
		$templateInput = $( '#trx-wcext-wt-popup-template' );
		$sliderPrev = $modal.find( '.trx-wcext-wt-slider-prev' );
		$sliderNext = $modal.find( '.trx-wcext-wt-slider-next' );
		$gsField = $modal.find( '.trx-wcext-wt-modal-field-global-styles' );
		$gsMatch = $( '#trx-wcext-wt-popup-gs-match' );
		$gsKeep = $( '#trx-wcext-wt-popup-gs-keep' );
		$gsCreateWrap = $modal.find( '.trx-wcext-wt-gs-create' );
		$gsCreate = $( '#trx-wcext-wt-popup-gs-create' );
		$pageSettingsField = $modal.find( '.trx-wcext-wt-modal-field-page-settings' );
		$pageSettings = $( '#trx-wcext-wt-popup-page-settings' );
		$error = $modal.find( '.trx-wcext-wt-modal-error' );

		// Intercept the default "Add New" affordances on this screen.
		$( document ).on( 'click', '.page-title-action, a[href*="post-new.php?post_type=' + 'trx_wcext_template' + '"]', function( e ) {
			e.preventDefault();
			openModal();
		} );

		// Close handlers.
		$modal.on( 'click', '[data-trx-wcext-wt-close]', function( e ) {
			e.preventDefault();
			closeModal();
		} );
		$( document ).on( 'keydown', function( e ) {
			if ( 27 === e.keyCode && ! $modal.attr( 'hidden' ) ) {
				closeModal();
			}
		} );

		// Type change → categories visibility + template grid.
		$type.on( 'change', function() {
			applyType( $( this ).val() );
		} );

		// Slider arrows + keep their state in sync with manual scrolling/resize.
		$modal.on( 'click', '[data-trx-wcext-wt-slide]', function( e ) {
			e.preventDefault();
			slide( 'next' === $( this ).attr( 'data-trx-wcext-wt-slide' ) ? 1 : -1 );
		} );
		$templateGrid.on( 'scroll', updateArrows );
		$( window ).on( 'resize', updateArrows );

		// Global-styles choice: reveal the "add to my site" checkboxes (classes/variables and
		// page settings) only under "Keep the template styles" (mirrors Elementor's dialog).
		$modal.on( 'change', 'input[name="trx-wcext-wt-gs-mode"]', function() {
			$gsCreateWrap.attr( 'hidden', $gsKeep.is( ':checked' ) ? null : true );
		} );

		// Template thumbnail selection.
		$templateGrid.on( 'click keydown', '.trx-wcext-wt-template-item', function( e ) {
			if ( 'keydown' === e.type && 13 !== e.keyCode && 32 !== e.keyCode ) {
				return;
			}
			e.preventDefault();
			var $item = $( this );
			var id = $item.attr( 'data-template-id' );
			if ( $item.hasClass( 'is-active' ) ) {
				$item.removeClass( 'is-active' );
				$templateInput.val( '' );
			} else {
				$templateGrid.find( '.trx-wcext-wt-template-item' ).removeClass( 'is-active' );
				$item.addClass( 'is-active' );
				$templateInput.val( id );
			}
			updateGlobalStyles();
			updatePageSettings();
		} );

		// Submit buttons.
		$modal.on( 'click', '[data-trx-wcext-wt-submit]', function( e ) {
			e.preventDefault();
			submit( $( this ).attr( 'data-trx-wcext-wt-submit' ), $( this ) );
		} );
	} );

} )( jQuery );
