/**
 * ThemeREX WooCommerce Extensions - Attribute Swatches (Frontend)
 *
 * Handles swatch interaction on single product pages and product grids/loops.
 */
(function( $ ) {
	'use strict';

	var TrxWcextSwatches = {

		initialized: false,

		/**
		 * Initialize swatches.
		 *
		 * Elementor fires `frontend/element_ready/global` once per widget, so
		 * init() may run dozens of times on a single page. Per-element setup is
		 * idempotent (safe to repeat), while the delegated event handlers are
		 * bound to `document` only once by bindEvents().
		 */
		init: function() {
			// Hide the native selects and mark the initial selected state.
			// Safe to re-run when new widgets are rendered (e.g. in the editor).
			this.setupAllFormSwatches();

			// Flag overflowing "List" style hover blocks so the toggle shows up.
			this.setupAllListSwatches();

			// Bind delegated click/change handlers exactly once.
			this.bindEvents();
		},

		/**
		 * Bind all delegated event handlers. Guarded so the handlers are attached
		 * only once, no matter how many times init() is called.
		 */
		bindEvents: function() {
			var self = this;

			if ( self.initialized ) {
				return;
			}
			self.initialized = true;

			// --- Single product: variation form swatches ---

			// Swatch click handler (delegated)
			$( document ).on( 'click', '.trx-wcext-swatch-item', function( e ) {
				// Skip loop swatches — handled separately
				if ( $( this ).closest( '.trx-wcext-loop-swatches' ).length ) {
					return;
				}
				e.preventDefault();
				e.stopPropagation();
				self.onVariationSwatchClick( $( this ) );
			});

			// WooCommerce updates the available options when user changes attributes
			$( document ).on( 'woocommerce_update_variation_values', function( e ) {
				self.updateSwatchAvailability( $( e.target ) );
			});

			// Reset swatches when the "Clear" link is clicked
			$( document ).on( 'click', '.reset_variations', function() {
				var $form = $( this ).closest( '.variations_form' );
				$form.find( '.trx-wcext-swatch-item' ).removeClass( 'selected' );
			});

			// --- Product loop: grid / shop swatches ---

			// Loop swatch click handler (delegated)
			$( document ).on( 'click', '.trx-wcext-loop-swatches .trx-wcext-swatch-item', function( e ) {
				e.preventDefault();
				e.stopPropagation();
				self.onLoopSwatchClick( $( this ) );
			});

			// --- Product loop: "List" style hover block ---

			// "..." toggle: expand the hover block to its full height.
			$( document ).on( 'click keydown', '.trx-wcext-loop-swatches-list-toggle', function( e ) {
				if ( e.type === 'keydown' && e.which !== 13 && e.which !== 32 ) {
					return;
				}
				e.preventDefault();
				e.stopPropagation();
				self.expandListBlock( $( this ).closest( '.trx-wcext-loop-swatches-list-hidden' ) );
			});

			// Collapse the expanded hover block again once the pointer leaves the card.
			// (commented to leave the hidden block expanded after the first click on the '...')
			// $( document ).on( 'mouseleave', 'li.product, .trx-wcext-product-grid-item', function() {
			//	$( this ).find( '.trx-wcext-loop-swatches-list-hidden.trx-wcext-expanded' )
			//		.removeClass( 'trx-wcext-expanded' )
			//		.css( 'max-height', '' );
			// });
		},


		// -----------------------------------------------------------------
		// Single Product: Variation Form Swatches
		// -----------------------------------------------------------------

		/**
		 * Find and setup all swatch containers on the page
		 */
		setupAllFormSwatches: function() {
			var self = this;
			$( '.trx-wcext-swatches' ).not( '.trx-wcext-swatches-loop' ).each( function() {
				var $swatches = $( this );

				// Skip if already initialized
				if ( $swatches.data( 'trx-wcext-inited' ) ) {
					return;
				}
				$swatches.data( 'trx-wcext-inited', true );

				var $select = self.findSelect( $swatches );
				if ( ! $select || ! $select.length ) {
					return;
				}

				// Hide the native select (fallback for browsers without :has() support)
				$select.addClass( 'trx-wcext-select-hidden' );

				// Mark the currently selected swatch
				var selected = $select.val();
				if ( selected ) {
					$swatches.find( '[data-value="' + selected + '"]' ).addClass( 'selected' );
				}
			});
		},

		/**
		 * Detect whether each "List" style hover block overflows its capped height and, if so,
		 * flag it so the fading gradient and the "…" toggle become available on hover. Safe to
		 * re-run; idempotent per block.
		 */
		setupAllListSwatches: function() {
			var self = this;
			$( '.trx-wcext-loop-swatches-list-hidden' ).each( function() {
				self.measureListBlock( $( this ) );
			});
		},

		/**
		 * Measure one hover block: compare its natural content height against the capped
		 * (max. hover height) value and toggle the "trx-wcext-has-overflow" flag accordingly.
		 */
		measureListBlock: function( $hidden ) {
			var inner = $hidden.find( '.trx-wcext-loop-swatches-list-inner' )[0];
			if ( ! inner ) {
				return;
			}

			// Temporarily force the block open (no transition) to resolve the cap to pixels.
			var prevStyle = $hidden.attr( 'style' ) || '';
			$hidden.css({
				'transition': 'none',
				'opacity':    '0',
				'overflow':   'hidden',
				'max-height': 'var(--trx-wcext-swatch-list-hover-max-height, 50vh)'
			});

			var cappedHeight  = $hidden[0].clientHeight;
			var contentHeight = inner.scrollHeight;

			// Restore the original inline style (keeps the --...-max-height custom property).
			$hidden.attr( 'style', prevStyle );
			// Force reflow so the restored styles apply cleanly before any hover transition.
			void $hidden[0].offsetHeight;

			$hidden.toggleClass( 'trx-wcext-has-overflow', contentHeight > cappedHeight + 6 );
		},

		/**
		 * Expand a hover block to its full content height.
		 */
		expandListBlock: function( $hidden ) {
			var inner = $hidden.find( '.trx-wcext-loop-swatches-list-inner' )[0];
			$hidden.addClass( 'trx-wcext-expanded' );
			if ( inner ) {
				// $hidden.css( 'max-height', inner.scrollHeight + 'px' );
				$hidden.css( 'max-height', 'none' );
			}
		},

		/**
		 * Find the associated <select> for a swatches container.
		 * Tries multiple strategies to handle different DOM structures.
		 */
		findSelect: function( $swatches ) {
			var $select;

			// Strategy 1: Previous sibling is the select
			$select = $swatches.prev( 'select' );
			if ( $select.length ) {
				return $select;
			}

			// Strategy 2: Sibling select in the same parent
			$select = $swatches.siblings( 'select' );
			if ( $select.length ) {
				return $select;
			}

			// Strategy 3: Select in the closest table cell
			$select = $swatches.closest( 'td' ).find( 'select' );
			if ( $select.length ) {
				return $select;
			}

			// Strategy 4: Select in the closest common container
			$select = $swatches.parent().find( 'select' );
			if ( $select.length ) {
				return $select;
			}

			// Strategy 5: Use data-attribute to find the matching select by name
			var attribute = $swatches.data( 'attribute' );
			if ( attribute ) {
				$select = $swatches.closest( 'form, .variations_form, .variations' )
							.find( 'select[data-attribute_name="attribute_' + attribute + '"], select[name="attribute_' + attribute + '"], select#' + attribute );
				if ( $select.length ) {
					return $select;
				}
			}

			return $();
		},

		/**
		 * Handle click on a variation swatch item
		 */
		onVariationSwatchClick: function( $swatch ) {
			if ( $swatch.hasClass( 'disabled' ) ) {
				return;
			}

			var $swatches = $swatch.closest( '.trx-wcext-swatches' );
			var $select   = this.findSelect( $swatches );

			// Toggle selection
			if ( $swatch.hasClass( 'selected' ) ) {
				$swatch.removeClass( 'selected' );
				if ( $select.length ) {
					$select.val( '' ).trigger( 'change' );
				}
			} else {
				$swatches.find( '.selected' ).removeClass( 'selected' );
				$swatch.addClass( 'selected' );
				if ( $select.length ) {
					$select.val( $swatch.data( 'value' ) ).trigger( 'change' );
				}
			}

			// Update gallery image based on selected variation
			this.updateGalleryImage( $swatch );
		},

		/**
		 * Find the matching variation and update the product gallery image
		 */
		updateGalleryImage: function( $swatch ) {
			var $form = $swatch.closest( '.variations_form, form' );
			if ( ! $form.length ) {
				// If swatch is not inside a form, look for the nearest variations_form on the page
				$form = $( '.variations_form' ).first();
			}
			if ( ! $form.length ) {
				return;
			}

			// Get all variations data from the form
			var variations = $form.data( 'product_variations' );
			if ( ! variations || ! variations.length ) {
				return;
			}

			// Collect all currently selected attribute values
			var selected = {};
			var allSelected = true;
			$form.find( 'select' ).each( function() {
				var name = $( this ).data( 'attribute_name' ) || $( this ).attr( 'name' );
				var val  = $( this ).val();
				if ( name ) {
					selected[ name ] = val || '';
					if ( ! val ) {
						allSelected = false;
					}
				}
			});

			// Find matching variation
			var matchedVariation = null;
			if ( allSelected ) {
				for ( var i = 0; i < variations.length; i++ ) {
					var variation = variations[ i ];
					var isMatch  = true;
					for ( var attr in selected ) {
						if ( selected.hasOwnProperty( attr ) ) {
							var variationVal = variation.attributes[ attr ] || '';
							// Empty string in variation means "any value" for that attribute
							if ( variationVal !== '' && variationVal !== selected[ attr ] ) {
								isMatch = false;
								break;
							}
						}
					}
					if ( isMatch ) {
						matchedVariation = variation;
						break;
					}
				}
			}

			// Update the gallery
			if ( matchedVariation && matchedVariation.image && matchedVariation.image.src ) {
				this.setGalleryImage( matchedVariation.image );
			} else {
				this.resetGalleryImage();
			}
		},

		/**
		 * Set the product gallery main image to the variation image
		 */
		setGalleryImage: function( image ) {
			var $gallery = $( '.woocommerce-product-gallery, .trx-wcext-single-product-gallery' ).first();
			if ( ! $gallery.length ) {
				return;
			}

			var $mainImage = $gallery.find( '.woocommerce-product-gallery__image' ).first();
			if ( ! $mainImage.length ) {
				return;
			}

			var $img = $mainImage.find( 'img' ).first();
			var $a   = $mainImage.find( 'a' ).first();

			if ( $img.length ) {
				// Store original image for reset
				if ( ! $img.data( 'trx-wcext-original-gallery-src' ) ) {
					$img.data( 'trx-wcext-original-gallery-src', $img.attr( 'src' ) || '' );
					$img.data( 'trx-wcext-original-gallery-srcset', $img.attr( 'srcset' ) || '' );
					$img.data( 'trx-wcext-original-gallery-sizes', $img.attr( 'sizes' ) || '' );
				}
				if ( $a.length && ! $a.data( 'trx-wcext-original-gallery-href' ) ) {
					$a.data( 'trx-wcext-original-gallery-href', $a.attr( 'href' ) || '' );
				}

				$img.attr( 'src', image.src );
				if ( image.srcset ) {
					$img.attr( 'srcset', image.srcset );
				} else {
					$img.removeAttr( 'srcset' );
				}
				if ( image.sizes ) {
					$img.attr( 'sizes', image.sizes );
				}
				if ( $a.length && image.full_src ) {
					$a.attr( 'href', image.full_src );
				}
			}
		},

		/**
		 * Reset the gallery to the original product image
		 */
		resetGalleryImage: function() {
			var $gallery = $( '.woocommerce-product-gallery, .trx-wcext-single-product-gallery' ).first();
			if ( ! $gallery.length ) {
				return;
			}

			var $mainImage = $gallery.find( '.woocommerce-product-gallery__image' ).first();
			if ( ! $mainImage.length ) {
				return;
			}

			var $img = $mainImage.find( 'img' ).first();
			var $a   = $mainImage.find( 'a' ).first();

			if ( $img.length && $img.data( 'trx-wcext-original-gallery-src' ) ) {
				$img.attr( 'src', $img.data( 'trx-wcext-original-gallery-src' ) );
				var srcset = $img.data( 'trx-wcext-original-gallery-srcset' );
				if ( srcset ) {
					$img.attr( 'srcset', srcset );
				}
				var sizes = $img.data( 'trx-wcext-original-gallery-sizes' );
				if ( sizes ) {
					$img.attr( 'sizes', sizes );
				}
			}
			if ( $a.length && $a.data( 'trx-wcext-original-gallery-href' ) ) {
				$a.attr( 'href', $a.data( 'trx-wcext-original-gallery-href' ) );
			}
		},

		/**
		 * Update swatch item availability based on the current select options
		 */
		updateSwatchAvailability: function( $form ) {
			var self = this;
			$form.find( '.trx-wcext-swatches' ).not( '.trx-wcext-swatches-loop' ).each( function() {
				var $swatches = $( this );
				var $select   = self.findSelect( $swatches );

				if ( ! $select.length ) {
					return;
				}

				$swatches.find( '.trx-wcext-swatch-item' ).each( function() {
					var $item  = $( this );
					var value  = $item.data( 'value' );
					var $option = $select.find( 'option[value="' + value + '"]' );

					// An option is available if it exists and is not disabled
					if ( $option.length && ! $option.is( ':disabled' ) ) {
						$item.removeClass( 'disabled' );
					} else {
						$item.addClass( 'disabled' ).removeClass( 'selected' );
					}
				});
			});
		},


		// -----------------------------------------------------------------
		// Product Loop: Grid / Shop Swatches
		// -----------------------------------------------------------------

		/**
		 * Handle click on a loop swatch — swap product card image
		 */
		onLoopSwatchClick: function( $swatch ) {
			var $container = $swatch.closest( '.trx-wcext-loop-swatches' );
			var $swatches  = $swatch.closest( '.trx-wcext-swatches' );
			var imageMap   = $container.data( 'image-map' );
			var attribute  = $swatches.data( 'attribute' );
			var value      = $swatch.data( 'value' );

			// Toggle selection
			if ( $swatch.hasClass( 'selected' ) ) {
				$swatch.removeClass( 'selected' );
				this.restoreOriginalImage( $container );
				return;
			}

			$swatches.find( '.selected' ).removeClass( 'selected' );
			$swatch.addClass( 'selected' );

			// Find the image URL for this attribute value
			if ( imageMap ) {
				var mapKey  = attribute + '|' + value;
				var imgUrl  = imageMap[ mapKey ];

				if ( imgUrl ) {
					this.swapLoopImage( $container, imgUrl );
				}
			}
		},

		/**
		 * Swap the product image in the product card
		 */
		swapLoopImage: function( $container, imgUrl ) {
			var $productCard = $container.closest( 'li.product, .product-card, .trx-wcext-product-grid-item' );
			if ( ! $productCard.length ) {
				return;
			}

			// Find the main product image
			var $img = $productCard.find( '.woocommerce-LoopProduct-link img, .attachment-woocommerce_thumbnail, .wp-post-image' ).first();
			if ( ! $img.length ) {
				// Try broader search for product grid widgets
				$img = $productCard.find( 'img' ).first();
			}

			if ( $img.length ) {
				// Store original image if not already stored
				if ( ! $img.data( 'trx-wcext-original-src' ) ) {
					$img.data( 'trx-wcext-original-src', $img.attr( 'src' ) );
					$img.data( 'trx-wcext-original-srcset', $img.attr( 'srcset' ) || '' );
				}
				$img.attr( 'src', imgUrl ).removeAttr( 'srcset' );
			}

			// Add class to prevent the swap image showed over the variation image.
			// And remove this class on mouse leave the product to enable the swap image showing.
			if ( ! $productCard.hasClass( 'trx-wcext-product-grid-item-swap-loop-image' ) ) {
				$productCard.addClass( 'trx-wcext-product-grid-item-swap-loop-image' );
				$productCard.one( 'mouseleave', function() {
					$productCard.removeClass( 'trx-wcext-product-grid-item-swap-loop-image' );
				} );
			}
		},

		/**
		 * Restore the original product card image
		 */
		restoreOriginalImage: function( $container ) {
			var $productCard = $container.closest( 'li.product, .product-card, .trx-wcext-product-grid-item' );
			if ( ! $productCard.length ) {
				return;
			}

			var $img = $productCard.find( 'img[data-trx-wcext-original-src]' ).first();
			if ( $img.length ) {
				$img.attr( 'src', $img.data( 'trx-wcext-original-src' ) );
				var originalSrcset = $img.data( 'trx-wcext-original-srcset' );
				if ( originalSrcset ) {
					$img.attr( 'srcset', originalSrcset );
				}
			}
		}

	};


	// --- Initialization ---

	$( function() {
		TrxWcextSwatches.init();
	});

	// Re-init when AJAX content is loaded (e.g. AJAX pagination in product grid)
	$( document ).on( 'trx_wcext_ajax_loaded ajaxComplete', function() {
		TrxWcextSwatches.setupAllFormSwatches();
		TrxWcextSwatches.setupAllListSwatches();
	});

	// Re-init when Quick View popup content is loaded
	$( document ).on( 'trx_qv_loaded', function() {
		TrxWcextSwatches.setupAllFormSwatches();
		TrxWcextSwatches.setupAllListSwatches();
	});

	// Elementor editor: re-init after widget is rendered
	$( window ).on( 'elementor/frontend/init', function() {
		if ( typeof elementorFrontend !== 'undefined' && elementorFrontend.isEditMode() ) {
			elementorFrontend.hooks.addAction( 'frontend/element_ready/global', function() {
				TrxWcextSwatches.init();
			});
		}
	});

})( jQuery );
