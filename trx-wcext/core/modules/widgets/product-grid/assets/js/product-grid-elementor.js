/* global jQuery, TRX_WCEXT_STORAGE */

(function ($) {
	var isEditMode = false;

	var ProductGridHandler = function ($scope, $) {
		var instance = null;

		instance = new TrxWcextProductGrid($scope);
		instance.init();
	};

	window.TrxWcextProductGrid = function ($scope) {
		var self = this,
			$elem = $scope.find(".trx-wcext-product-grid"),
			html = null,
			canLoadMore = true;

		//Check Quick View
		var isQuickView = $elem.data("quick-view");

		if ("yes" === isQuickView) {

			var widgetID = $scope.data("id"),
				$modal = $elem.siblings("#trx-wcext-product-grid-quick-view-" + widgetID),
				$qvModal = $modal.find('.trx-wcext-product-grid-quick-view-modal'),
				$contentWrap = $qvModal.find('.trx-wcext-product-grid-quick-view-content'),
				$wrapper = $qvModal.find('.trx-wcext-product-grid-content-main-wrapper'),
				$backWrap = $modal.find('.trx-wcext-product-grid-quick-view-back'),
				$qvLoader = $modal.find('.trx-wcext-product-grid-quick-view-loader');

		}

		self.init = function () {
			self.handleProductsCarousel();

			if ("yes" === isQuickView) {
				self.handleProductQuickView();
			}

			self.handleProductPagination();

			self.handleLoadMore();

			self.handleAddToCart();

			if ($elem.hasClass("trx-wcext-product-grid-masonry")) {
				self.handleGridMasonry();

				$(window).on("resize", self.handleGridMasonry);
			}

			// place product title above thumbnail.
			if ($scope.hasClass('trx-wcext-product-grid-title-above-yes')) {
				self.handleTitlePos();
			}
		};

		self.getIsoTopeSettings = function () {
			return {
				itemSelector: "li.product",
				percentPosition: true,
				animationOptions: {
					duration: 750,
					easing: "linear",
					queue: false
				},
				layoutMode: "masonry",
			}
		};

		self.handleTitlePos = function () {
			var hasTitle = $elem.find('.woocommerce-loop-product__title').length > 0 ? true : false,
				hasImg = $elem.find('.trx-wcext-product-grid-product-thumbnail .woocommerce-loop-product__link img').length > 0 ? true : false;

			if (!hasTitle || !hasImg) {
				return;
			}

			var $products = $elem.find('li.product');

			$products.each(function (index, product) {

				var $title = $(product).find('.woocommerce-loop-product__title').parent(),
					$thumbnail = $(product).find('.trx-wcext-product-grid-product-thumbnail');

				$title.insertBefore($thumbnail);

			});

			$elem.find(".trx-wcext-product-grid-product__link").css("opacity", 1);
		};

		// Holds the live Swiper instance so it can be destroyed before a re-init.
		self.swiperInstance = null;

		// Create a Swiper instance on the carousel from the wrapper's data-slider-settings.
		self.initProductsCarousel = function () {
			var sliderOptions = $elem.data("slider-settings");

			if ( ! sliderOptions ) {
				return;
			}

			var carouselWrap = $scope.find('.trx-wcext-swiper-container-wrap').eq(0),
				carousel = $elem.find('.trx-wcext-product-grid-carousel').eq(0);

			if ( carousel.length > 0 ) {
				var asyncSwiper = elementorFrontend.utils.swiper;

				new asyncSwiper( carousel, sliderOptions ).then( function( newSwiperInstance ) {
					self.swiperInstance = newSwiperInstance;
					self.swiperSliderAfterInit( $scope, carousel, carouselWrap, sliderOptions, newSwiperInstance );
				} );
			}
		};

		self.handleProductsCarousel = function () {
			if ( ! $elem.data("slider-settings") ) {
				return;
			}

			self.initProductsCarousel();

			// After an AJAX filter (or pagination) update, ProductFiltersController
			// replaces `ul.products` (the Swiper wrapper) via replaceWith(). The live
			// Swiper instance stays bound to the now-detached wrapper, so options that
			// only apply at construction time — notably `centeredSlides` (Slides
			// Centered) — are lost on the freshly rendered slides. Destroy the stale
			// instance and build a new one from the full slider settings so every
			// option is reapplied. Namespace by widget id and off-before-on to avoid
			// stacking duplicate listeners if Elementor re-runs the element handler.
			var reinitNs = 'trx_wcext_action/product_filters_updated.trxWcextPgCarousel-' + $scope.data('id');

			$( document )
				.off( reinitNs )
				.on( reinitNs, function ( e, data, controller ) {
					// Only react to updates that target this grid.
					if ( controller && controller.$grid && controller.$grid[0] !== $elem[0] ) {
						return;
					}

					setTimeout( function () {
						if ( self.swiperInstance && typeof self.swiperInstance.destroy === 'function' ) {
							self.swiperInstance.destroy( true, true );
							self.swiperInstance = null;
						}

						$scope.find('.trx-wcext-swiper-container-wrap')
							.removeClass('trx-wcext-slider-inited swiper-initialized');
						$elem.find('.trx-wcext-product-grid-carousel')
							.removeClass('swiper-container-initialized');

						self.initProductsCarousel();
					}, 0 );
				} );
		};

		// Make the height of the visible posts in the slider equal
		self.equalHeight = function ( $scope, mySwiper ) {
			if ( ! $scope.hasClass( 'trx-wcext-posts-equal-height-yes' ) ) {
				return;
			}
			var activeSlide = $scope.find( '.swiper-slide' ).eq( mySwiper.activeIndex ),
				curSlide = activeSlide,
				perView = Math.max( 1, mySwiper.params.slidesPerView ),
				maxHeight = -1,
				i, post, postHeight;
			// Detect max height of visible posts in the current slider
			for ( i = 0; i < perView; i++ ) {
				post = curSlide.find( '.trx-wcext-posts-item' );
				postHeight = post.outerHeight();
				if ( maxHeight < postHeight ) {
					maxHeight = postHeight;
				}
				curSlide = curSlide.next();
			}
			// Set equal height for visible posts in the current slider
			curSlide = activeSlide;
			for ( i = 0; i < perView; i++ ) {
				post = curSlide.find('.trx-wcext-posts-item');
				if ( Math.abs( post.height() - maxHeight ) > 1 ) {
					post.animate( { height: maxHeight }, { duration: 200, easing: 'linear' } );
				}
				curSlide = curSlide.next();
			}
		};

		self.swiperSliderAfterInit = function( $scope, carousel, carouselWrap, elementSettings, mySwiper ) {

			carouselWrap.addClass( 'trx-wcext-slider-inited' );

			// Fix for compatibility with Elementor Pro Nexted Carousel
			if ( carouselWrap.hasClass( 'swiper' ) && ! carouselWrap.hasClass( 'swiper-initialized' ) ) {
				carouselWrap.addClass( 'swiper-initialized' );
			}
			if ( carousel.hasClass( 'swiper-container' ) && ! carousel.hasClass( 'swiper-container-initialized' ) ) {
				carousel.addClass( 'swiper-container-initialized' );
			}

			self.equalHeight( $scope, mySwiper );

			var busy = false,
				busyTimer = 0;

			$( window ).on ( 'resize', trx_wcext_debounce( function () {
				busy = true;
				busyTimer = setTimeout( function () {
					busy = false;
				}, 100 );

				// Reset height of each slide to recalculate it
				$scope.find( '.trx-wcext-posts-item' ).css( { height: 'auto' } );
				self.equalHeight( $scope, mySwiper );
			}, 100 ) );

			mySwiper.on( 'slideChange', function () {
				if ( ! busy ) {
					self.equalHeight( $scope, mySwiper );
				}
			} );

			if ( true === elementSettings.autoplay.pauseOnHover ) {
				carousel.on( 'mouseover', function () {
					mySwiper.autoplay.stop();
				} );

				carousel.on( 'mouseout', function () {
					mySwiper.autoplay.start();
				} );
			}

			if ( isEditMode ) {
				carouselWrap.resize( function () {
					//mySwiper.update();
				} );
			}

			var $triggers = [
				'trx-wcext-action-tabs-switched',
				'trx-wcext-action-toggle-switched',
				'trx-wcext-action-accordion-switched',
				'trx-wcext-action-popup-opened',
			];

			$triggers.forEach( function( trigger ) {
				if ( 'undefined' !== typeof trigger ) {
					$( document ).on( trigger, function( e, wrap ) {
						if ( wrap.find('.trx-wcext-swiper-slider').length > 0 ) {
							setTimeout( function () {
								mySwiper.update();
							}, 100 );
						}
					} );
				}
			} );
				
			$( document ).trigger( 'action.slider_init', [carousel, carousel.attr('id')] );
		};

		self.handleGridMasonry = function () {
			var $products = $elem.find("ul.products");

			$products
				.imagesLoaded(function () { })
				.done(
					function () {
						$products.isotope({
							itemSelector: "li.product",
							percentPosition: true,
							animationOptions: {
								duration: 750,
								easing: "linear",
								queue: false
							},
							layoutMode: "masonry",
							// masonry: {
							//     columnWidth: cellSize
							// }
						});
					});
		};

		self.handleProductQuickView = function () {

			$modal.appendTo( document.body );

			$elem.on( 'click', '.trx-wcext-product-grid-qv-btn, .trx-wcext-product-grid-qv-data', self.triggerQuickViewModal );

			// AJAX-ify the add-to-cart form inside the popup — both the Default layout (raw
			// WooCommerce add-to-cart markup) and the Template layout (a "Single Product Add to
			// Cart" widget) — so adding a product happens in place (spinner → check → "View Cart")
			// instead of submitting the form and redirecting to the product page. Delegated once
			// on the persistent content wrapper.
			$contentWrap
				.off( 'submit.trxWcextQvAtc' )
				.on( 'submit.trxWcextQvAtc', 'form.cart', self.onQuickViewAddToCart );

			window.addEventListener("resize", function () {
				self.updateQuickViewHeight();
			});
		};

		// Add-to-cart handler for the add-to-cart form inside the Quick View popup (Default and
		// Template layouts). Mirrors the grid button: spinner while adding, then a checkmark and a
		// "View Cart" label that links to the cart. Reuses the grid's add-to-cart AJAX endpoint
		// and nonce.
		self.onQuickViewAddToCart = function ( event ) {
			var $form   = $( this );
			var $button = $form.find( '.single_add_to_cart_button' ).first();

			if ( ! $button.length || typeof TRX_WCEXT_STORAGE === 'undefined' ) {
				return;
			}
			// "Buy Now" submits the same form straight to checkout — never AJAX-add it.
			if ( '1' === String( $form.find( 'input[name="trx_wcext_buy_now"]' ).val() || '' ) ) {
				return;
			}
			// Grouped products submit per-child quantities; let WooCommerce handle them.
			if ( $form.hasClass( 'grouped_form' ) ) {
				return;
			}
			// Already added → go to the cart instead of re-submitting.
			if ( $button.hasClass( 'added' ) ) {
				event.preventDefault();
				if ( TRX_WCEXT_STORAGE.woo_cart_url ) {
					window.location.href = TRX_WCEXT_STORAGE.woo_cart_url;
				}
				return;
			}
			// Variation not chosen yet → let WooCommerce show its own notice.
			if ( $button.hasClass( 'disabled' ) || $button.hasClass( 'wc-variation-selection-needed' ) || $button.prop( 'disabled' ) ) {
				return;
			}

			var productID = $form.find( '[name="add-to-cart"]' ).val() || $form.data( 'product_id' ) || '';
			if ( ! productID ) {
				return; // External / unknown product → fall back to the normal submit.
			}
			var variationID = $form.find( 'input[name="variation_id"]' ).val() || 0;
			var quantity    = $form.find( 'input[name="quantity"]' ).val() || 1;

			event.preventDefault();

			if ( $button.hasClass( 'adding' ) ) {
				return;
			}
			$button.removeClass( 'added' ).addClass( 'adding' );

			var requestData = {
				action: 'trx_wcext_product_grid_add_product_to_cart',
				nonce: TRX_WCEXT_STORAGE.products_add_to_cart_nonce,
				product_id: productID,
				variation_id: variationID,
				quantity: quantity
			};

			// Pass the chosen variation attributes (attribute_pa_size, attribute_color, ...) so
			// WooCommerce can validate the variation server-side. Without them add_to_cart() fails
			// with notices like "Size is required field".
			$form.find( '[name^="attribute_"]' ).each( function () {
				requestData[ this.name ] = $( this ).val();
			} );

			// Show/clear a WooCommerce-style error notice at the top of the Quick View content.
			var showQuickViewNotice = function ( message ) {
				$contentWrap.find( '.trx-wcext-product-grid-qv-notice' ).remove();
				if ( message ) {
					$contentWrap.prepend(
						'<ul class="woocommerce-error trx-wcext-product-grid-qv-notice" role="alert"><li>' + message + '</li></ul>'
					);
				}
			};
			showQuickViewNotice( '' );

			$.ajax( {
				url: TRX_WCEXT_STORAGE.ajax_url,
				type: 'POST',
				data: requestData,
				success: function ( response ) {
					// Server reported a validation/stock error → surface it, keep the button clickable.
					if ( response && response.success === false ) {
						$button.removeClass( 'adding' );
						showQuickViewNotice( ( response.data && response.data.message ) || '' );
						return;
					}

					$( document.body ).trigger( 'wc_fragment_refresh' );
					$button.removeClass( 'adding' ).addClass( 'added' );

					setTimeout( function () {
						var viewCartTxt = TRX_WCEXT_STORAGE.woo_cart_text || 'View Cart';
						$button.attr( 'data-added-to-cart', 'true' ).text( viewCartTxt );
					}, 200 );
				},
				error: function () {
					$button.removeClass( 'adding' );
				}
			} );
		};

		self.triggerQuickViewModal = function (event) {

			event.preventDefault();

			if ( typeof TRX_WCEXT_STORAGE == 'undefined' ) {
				return false;
			}

			var $this = $(this),
				productID = $this.data('product-id');

			if ( ! $qvModal.hasClass('loading') ) {
				$qvModal.addClass('loading');
			}

			if ( ! $backWrap.hasClass('trx-wcext-product-grid-quick-view-active') ) {
				$backWrap.addClass('trx-wcext-product-grid-quick-view-active');
			}

			self.getProductByAjax(productID);

			self.addCloseEvents();
		};

		/**
		 * Drop the <link> tags of an AJAX payload for the stylesheets already present on the page:
		 * reloading such a file moves it to the end of the cascade and breaks the page rules that
		 * override it with selectors of the same specificity. Implemented in trx-wcext-utils.js.
		 */
		self.removeDuplicatedLinks = function ( html ) {
			return typeof window.trx_wcext_remove_duplicated_links == 'function'
					? window.trx_wcext_remove_duplicated_links( html )
					: html;
		};

		self.getProductByAjax = function (itemID) {
			var pageID = $elem.data('page-id');

			$.ajax( {
				url: TRX_WCEXT_STORAGE.ajax_url,
				data: {
					action: 'trx_wcext_product_grid_get_product_qv',
					pageID: pageID,
					elemID: $scope.data('id'),
					product_id: itemID,
					security: TRX_WCEXT_STORAGE.products_qv_nonce
				},
				dataType: 'html',
				type: 'POST',
				beforeSend: function() {
					$qvLoader.append( '<div class="trx-wcext-loading"></div>' );
				},
				success: function(data) {
					$qvLoader.find('.trx-wcext-loading').remove();

					$elem.trigger('qv_loaded');

					//Insert the product content in the quick view modal.
					$contentWrap.html( self.removeDuplicatedLinks( data ) );
					self.handleQuickViewModal();

					// Trigger action after quick view loaded to init scripts on inner content
					jQuery(document).trigger( 'trx_qv_loaded', [$contentWrap]);
				},
				error: function(err) {
					$qvLoader.find('.trx-wcext-loading').remove();

					console.log(err);
				}
			} );
		};

		self.addCloseEvents = function () {
			var $closeBtn = $qvModal.find('.trx-wcext-product-grid-quick-view-close');

			$(document).keyup(function (e) {
				if (e.keyCode === 27)
					self.closeModal();
			});

			$closeBtn.on('click', function (e) {
				e.preventDefault();
				self.closeModal();
			});

			$wrapper.on('click', function (e) {
				if (this === e.target)
					self.closeModal();
			});
		};

		self.handleQuickViewModal = function () {
			// Template layout: the payload is a rendered Elementor document. Elementor only runs
			// its element_ready handlers for content present at page load, so AJAX-injected
			// widgets (gallery, add to cart, tabs, …) would never initialize. Run their ready
			// triggers manually. In the Default layout the payload is plain WooCommerce markup
			// with no [data-widget_type] nodes, so this is a no-op.
			self.initInnerElementorWidgets();

			// Init variations form for the Default layout (raw WooCommerce markup). Forms rendered
			// by an Elementor "Single Product Add to Cart" widget are initialized by that widget's
			// own handler (run above), so skip them here to avoid double-binding wc_variation_form.
			$contentWrap.find( '.variations_form' ).each( function() {
				var $form = jQuery( this );
				if ( $form.closest( '.elementor-widget' ).length ) {
					return;
				}
				if ( 'function' === typeof $form.wc_variation_form ) {
					$form.wc_variation_form();
				}
			} );
			// Display Sale Badge
			if ( $contentWrap.find( '.product.sale' ).length ) {
				$qvModal.find( '.trx-wcext-product-grid-qv-badge' ).show();
			} else {
				$qvModal.find( '.trx-wcext-product-grid-qv-badge' ).hide();
			}
			// Init slider
			$contentWrap.imagesLoaded( function () {
				self.handleQuickViewSlider();
			} );
		};

		// Fire Elementor's per-widget "element_ready" triggers for every widget in the freshly
		// injected Quick View content, so each widget's frontend handler runs inside the popup.
		// Only the widget-type action is fired (not element_ready/global) to avoid re-initializing
		// modules — e.g. swatches — that already re-init themselves via the 'trx_qv_loaded' event.
		self.initInnerElementorWidgets = function () {
			if ( typeof elementorFrontend === 'undefined' || ! elementorFrontend.hooks ) {
				return;
			}
			$contentWrap.find( '[data-widget_type]' ).each( function () {
				var $widget    = jQuery( this );
				var widgetType = $widget.attr( 'data-widget_type' );
				if ( widgetType ) {
					elementorFrontend.hooks.doAction( 'frontend/element_ready/' + widgetType, $widget, jQuery );
				}
			} );
		};

		self.getBarWidth = function () {
			var div = $('<div style="width:50px;height:50px;overflow:hidden;position:absolute;top:-200px;left:-200px;"><div style="height:100px;"></div>');
			// Append our div, do our calculation and then remove it
			$('body').append(div);
			var w1 = $('div', div).innerWidth();
			div.css('overflow-y', 'scroll');
			var w2 = $('div', div).innerWidth();
			$(div).remove();

			return (w1 - w2);
		};

		self.handleQuickViewSlider = function () {
			var $productSlider = $qvModal.find( '.trx-wcext-product-grid-qv-image-slider' ),
				$newArrows      = $qvModal.find( '.trx-wcext-product-grid-qv-slides-direction .trx-wcext-slider-arrow' );

			if ( $productSlider.find('li').length > 1 ) {
				$newArrows.show();

				$productSlider.flexslider( {
					animation: "slide",
					customDirectionNav: ( $newArrows.length > 0 ) ? $newArrows : false,
					start: function( slider ) {
						setTimeout( function () {
							self.updateQuickViewHeight( true, true );
						}, 300 );
					},
				} );

			} else {
				$newArrows.hide();
				setTimeout( function () {
					self.updateQuickViewHeight( true );
				}, 300 );
			}

			if ( ! $qvModal.hasClass('active') ) {
				setTimeout( function () {
					$qvModal.removeClass('loading').addClass('active');
					var barWidth = self.getBarWidth();
					$("html").css('margin-right', barWidth);
					$("html").addClass('trx-wcext-product-grid-qv-opened');
				}, 350 );
			}
			// Trigger the 'resize' event to recalculate the height of the quick view modal.
			setTimeout( function () {
				jQuery(window).trigger('resize');
			}, 380 );

		};

		self.updateQuickViewHeight = function (update_css, isCarousel) {
			var $quickView = $contentWrap,
				imgHeight = $quickView.find('.product .trx-wcext-product-grid-qv-image-slider').first().height(),
				summary = $quickView.find('.trx-wcext-product-grid-product-summary'),
				content = summary.css('content');

			if ( 'undefined' != typeof content && 544 == content.replace(/[^0-9]/g, '') && 0 != imgHeight && null !== imgHeight ) {
				summary.css('height', imgHeight);
			} else {
				summary.css('height', '');
			}

			if ( true === update_css ) {
				$qvModal.css( 'opacity', 1 );
			}

			// Make sure slider images have same height as summary.
			if ( isCarousel ) {
				$quickView.find( '.product .trx-wcext-product-grid-qv-image-slider img' ).height( summary.outerHeight() );
			}
		};

		self.closeModal = function () {
			$backWrap.removeClass('trx-wcext-product-grid-quick-view-active');

			$qvModal.removeClass('active').removeClass('loading');

			$('html').removeClass('trx-wcext-product-grid-qv-opened');

			$('html').css('margin-right', '');

			setTimeout(function () {
				$contentWrap.html('');
			}, 600);
		};

		self.handleAddToCart = function () {
			$elem
				.on('click', '.instock .trx-wcext-product-grid-cart-btn.product_type_simple', self.onAddCartBtnClick)
				.on('click', '.instock .trx-wcext-product-grid-atc-button .button.product_type_simple', self.onAddCartBtnClick)
				.on( 'trx_wcext_action_add_to_cart', self.handleAddCartBtnClick);
		};

		self.onAddCartBtnClick = function (event) {
			var $this = $(this);

			var productID = $this.data('product_id'),
				quantity = 1;

				//If current product has no defined ID.
			if ( ! productID ) {
				return false;
			}

			if ( $this.parent().data("variations") ) {
				return false;
			}

			if ( ! $this.data("added-to-cart") && ! $this.hasClass( 'adding' ) ) { // && ! $this.find('.trx-wcext-product-grid-cart-loader').length ) {
				event.preventDefault();
			} else {
				return true;
			}

			$this.removeClass('added').addClass('adding');

			//if ( ! $this.hasClass('trx-wcext-product-grid-cart-btn') ) {
			//	$this.append('<span class="trx-wcext-product-grid-cart-loader fas fa-circle-notch"></span>');
			//} else {
			//	$this.find('.trx-wcext-icon').append('<span class="trx-wcext-product-grid-cart-loader fas fa-circle-notch"></span>');
			//}

			$.ajax( {
				url: TRX_WCEXT_STORAGE.ajax_url,
				type: 'POST',
				data: {
					action: 'trx_wcext_product_grid_add_product_to_cart',
					nonce: TRX_WCEXT_STORAGE.products_add_to_cart_nonce,
					product_id: productID,
					quantity: quantity,
				},
				success: function ( response ) {
					// Server reported a validation/stock error → revert the button, don't fake "added".
					if ( response && response.success === false ) {
						$this.removeClass( 'adding' );
						return;
					}

					$( document.body ).trigger( 'wc_fragment_refresh' );
					$elem.trigger( 'trx_wcext_action_add_to_cart', [ $this ] );

					if ( ! $this.hasClass('trx-wcext-product-grid-cart-btn') ) {
						setTimeout(function () {

							var viewCartTxt = $this.siblings('.added_to_cart').text();

							if ('' == viewCartTxt)
								viewCartTxt = TRX_WCEXT_STORAGE.woo_cart_text || '';

							if ('' == viewCartTxt)
								viewCartTxt = 'View Cart';

							$this.removeClass('add_to_cart_button').attr('href', TRX_WCEXT_STORAGE.woo_cart_url);

							var $btnText = $this.find( '.trx-wcext-product-grid-cta-btn-text' );
							if ( $btnText.length ) {
								$btnText.text( viewCartTxt );
							} else {
								$this.text( viewCartTxt );
							}

							$this.attr('data-added-to-cart', true);
						}, 200);
					}
					//$this.find('.trx-wcext-product-grid-cart-loader').remove();
				}
			} );
		};

		self.handleAddCartBtnClick = function ( event, $btn ) {
			if ( ! $btn ) {
				return;
			}

			$btn.removeClass('adding').addClass('added');
		};

		self.handleLoadMore = function () {

			var $loadMoreBtn = $elem.find(".trx-wcext-product-grid-load-more-btn"),
				page_number = 2,
				pageID = $elem.data('page-id');

			if ($loadMoreBtn.length < 1)
				return;

			$loadMoreBtn.on('click', function (e) {

				if (!canLoadMore)
					return;

				canLoadMore = false;

				$elem.find('ul.products').after( '<div class="trx-wcext-loading"></div>' );

				$loadMoreBtn.css("opacity", 0.3);

				$.ajax({
					url: TRX_WCEXT_STORAGE.ajax_url,
					data: {
						action: 'trx_wcext_action_get_product',
						pageID: pageID,
						elemID: $scope.data('id'),
						category: $loadMoreBtn.data("tax"),
						brand: $elem.data("brand") || '',
						orderBy: $loadMoreBtn.data("order"),
						page_number: page_number,
						nonce: TRX_WCEXT_STORAGE.products_nonce,
					},
					dataType: 'json',
					type: 'POST',
					success: function (data) {
						html = self.removeDuplicatedLinks( data.data.html );

						//If the number of coming products is 0, then remove the button.
						var newProductsLength = $loadMoreBtn.data("products") - html.match(/<li/g).length;
						if (newProductsLength < 1)
							$loadMoreBtn.remove();

						canLoadMore = true;

						$elem.find('.trx-wcext-loading').remove();
						$loadMoreBtn.css("opacity", 1);

						var $currentProducts = $elem.find('ul.products');

						//Remove the wrapper <ul>
						html = html.replace(html.substring(0, html.indexOf('>') + 1), '');
						html = html.replace("</ul>", "");

						$loadMoreBtn.find(".trx-wcext-product-grid-num").text("(" + newProductsLength + ")");

						$loadMoreBtn.data("products", newProductsLength);

						$currentProducts.append(html);

						if ($elem.hasClass("trx-wcext-product-grid-masonry")) {

							$currentProducts.isotope('reloadItems');

							setTimeout(function () {

								$currentProducts.isotope({
									itemSelector: "li.product",
									percentPosition: true,
									layoutMode: "masonry",
								});

							}, 100);
						}

						page_number++;

					},
					error: function (err) {
						console.log(err);
					}
				});


			});
		};

		self.handleProductPagination = function () {

			// Reinitialize the Product Filters controller so it binds
			// to the freshly rendered grid element and its new pagination markup.
			// A small delay ensures the DOM is fully updated after Elementor re-render.
			setTimeout( function() {
				if ( window.TrxWcextProductFilters ) {
					TrxWcextProductFilters.initialized = false;
					TrxWcextProductFilters.init();
				}
			}, 50 );

		};
	};


	//Elementor JS Hooks.
	$(window).on("elementor/frontend/init", function () {
		if ( elementorFrontend.isEditMode() ) {
			isEditMode = true;
		}
		elementorFrontend.hooks.addAction("frontend/element_ready/trx-wcext-product-grid.default", ProductGridHandler);
	});
})(jQuery);