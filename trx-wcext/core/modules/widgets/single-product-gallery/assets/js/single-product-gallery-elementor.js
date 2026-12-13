( function() {
	"use strict";

	var isEditMode = false;

	var SingleProductGalleryHandler = function( $scope, $ ) {
		// Grid carousel mode: stand-alone Swiper, no WC slider/zoom.
		var $gridSwiper = $scope.find( '.trx-wcext-grid-swiper' );
		if ( $gridSwiper.length ) {
			initGridCarousel( $scope, $gridSwiper, $ );
			return;
		}

		var $gallery = $scope.find( '.woocommerce-product-gallery' );
		if ( ! $gallery.length ) {
			return;
		}

		if ( typeof $.fn.wc_product_gallery === 'function' ) {
			let inited = $gallery.data( 'flexslider' );
			if ( isEditMode ) {
				// Destroy existing gallery instance to allow reinitialization
				if ( inited ) {
					$gallery.removeData( 'flexslider' );
					$gallery.find( '.flex-viewport' ).removeClass( 'flex-viewport' ).removeAttr( 'style' ).addClass( 'trx-wcext-old-flex-viewport' );
					$gallery.find( '.flex-control-nav' ).remove();
					$gallery.find( '.woocommerce-product-gallery__wrapper' ).removeAttr( 'style' );
					$gallery.find( '.woocommerce-product-gallery__image' ).removeAttr( 'style' );
				}

				// Reinitialize WooCommerce product gallery (includes zoom, photoswipe, flexslider)
				$gallery.wc_product_gallery();

				if ( inited ) {
					$gallery.find( '.trx-wcext-old-flex-viewport' ).remove();
				}
			} else if ( ! inited ) {
				$gallery.wc_product_gallery();
			}
		}

		// Initialize thumbnails carousel if enabled
		initThumbsCarousel( $scope, $ );

		if ( ! isEditMode ) {
			// Bridge variation image swap between separate Elementor widgets.
			// WC's built-in handler uses $form.closest('.product').find('.images')
			// which fails when gallery and add-to-cart are in separate widget containers.
			initVariationImageSwap( $gallery, $scope, $ );

			// Re-init zoom after PhotoSwipe closes to prevent the zoom image
			// from getting stuck visible (especially on single-image products).
			initPhotoswipeCloseHandler( $gallery, $ );

			// "Lightbox on Click = Image": open the lightbox when the main image
			// is clicked, while leaving hover-zoom and thumbnail navigation intact.
			initImageClickLightbox( $gallery, $ );
		}

		$gallery.addClass( 'trx-wcext-gallery-initialized' );

		// Re-measure FlexSlider after the thumbs nav is appended — the "Thumbs Left"
		// layout uses flexbox on the gallery, so the viewport width shrinks once the
		// thumbs column appears and FlexSlider must recalc its slide dimensions.
		if ( $scope.find( '.trx-wcext-single-product-gallery--layout-thumbs-left' ).length ) {
			window.setTimeout( function() {
				$( window ).trigger( 'resize' );
			}, 50 );
		}
	};

	/**
	 * Initialize Swiper carousel for the Grid display type.
	 * Pagination bullets are rendered as slide numbers (1, 2, 3, ...).
	 */
	function initGridCarousel( $scope, $gridSwiper, $ ) {
		var settings = $gridSwiper.data( 'grid-slider-settings' );
		if ( ! settings ) {
			return;
		}

		// Functions can't be JSON-serialized — attach the bullet renderer here.
		if ( settings.pagination ) {
			settings.pagination.renderBullet = function( index, className ) {
				return '<span class="' + className + '">' + ( index + 1 ) + '</span>';
			};
		}

		// Destroy existing instance to allow re-init in the editor
		if ( $gridSwiper[0].swiper ) {
			$gridSwiper[0].swiper.destroy( true, true );
		}

		var asyncSwiper = elementorFrontend.utils.swiper;
		new asyncSwiper( $gridSwiper, settings );
	}

	/**
	 * Initialize Swiper carousel for thumbnails.
	 */
	function initThumbsCarousel( $scope, $ ) {
		var $carouselWrap = $scope.find( '.trx-wcext-thumbs-carousel-wrap' );
		if ( ! $carouselWrap.length ) {
			return;
		}

		var $carousel = $carouselWrap.find( '.trx-wcext-thumbs-carousel' );
		if ( ! $carousel.length ) {
			return;
		}

		var sliderSettings = $carouselWrap.data( 'thumbs-slider-settings' );
		if ( ! sliderSettings ) {
			return;
		}

		// Destroy existing Swiper instance on re-init (edit mode)
		if ( $carousel[0].swiper ) {
			$carousel[0].swiper.destroy( true, true );
		}

		var asyncSwiper = elementorFrontend.utils.swiper;

		new asyncSwiper( $carousel, sliderSettings ).then( function( swiperInstance ) {
			// Bind thumbnail click to navigate the main FlexSlider
			$carouselWrap.on( 'click', '.trx-wcext-thumb-img', function( e ) {
				e.preventDefault();
				var slideIndex = parseInt( $( this ).data( 'slide-index' ), 10 );

				// Update active state
				$carouselWrap.find( '.trx-wcext-thumb-active' ).removeClass( 'trx-wcext-thumb-active' );
				$( this ).addClass( 'trx-wcext-thumb-active' );

				// Navigate FlexSlider to the clicked thumbnail
				var $gallery = $scope.find( '.woocommerce-product-gallery' );
				var flexslider = $gallery.data( 'flexslider' );
				if ( flexslider ) {
					flexslider.flexAnimate( slideIndex );
				}
			} );

			// Sync active thumbnail when FlexSlider navigates
			var $gallery = $scope.find( '.woocommerce-product-gallery' );
			var flexslider = $gallery.data( 'flexslider' );
			if ( flexslider ) {
				var origAfter = flexslider.vars.after;
				flexslider.vars.after = function( slider ) {
					var activeIndex = slider.currentSlide;
					$carouselWrap.find( '.trx-wcext-thumb-active' ).removeClass( 'trx-wcext-thumb-active' );
					$carouselWrap.find( '.trx-wcext-thumb-img[data-slide-index="' + activeIndex + '"]' ).addClass( 'trx-wcext-thumb-active' );

					// Ensure active thumbnail is visible in the carousel
					var activeSlideEl = $carouselWrap.find( '.trx-wcext-thumb-img[data-slide-index="' + activeIndex + '"]' ).closest( '.swiper-slide' );
					if ( activeSlideEl.length ) {
						var slideIdx = activeSlideEl.index();
						var slidesPerView = swiperInstance.params.slidesPerView;
						if ( slideIdx < swiperInstance.activeIndex || slideIdx >= swiperInstance.activeIndex + slidesPerView ) {
							swiperInstance.slideTo( Math.max( 0, slideIdx - Math.floor( slidesPerView / 2 ) ) );
						}
					}

					if ( typeof origAfter === 'function' ) {
						origAfter( slider );
					}
				};
			}
		} );
	}

	/**
	 * Watch for PhotoSwipe close and re-init zoom on the gallery.
	 * WC does not re-init zoom after PhotoSwipe closes, so the zoom image
	 * (large overlay img) can get stuck visible on single-image products.
	 */
	function initPhotoswipeCloseHandler( $gallery, $ ) {
		var pswpEl = document.querySelector( '.pswp' );
		if ( ! pswpEl ) {
			return;
		}

		var observer = new MutationObserver( function() {
			if ( pswpEl.getAttribute( 'aria-hidden' ) === 'true' ) {
				pswpEl.setAttribute( 'class', 'pswp' ); // Remove 'pswp--open' class added by PhotoSwipe
			}
		} );

		observer.observe( pswpEl, { attributes: true, attributeFilter: [ 'aria-hidden' ] } );
	}

	/**
	 * "Lightbox on Click = Image" mode.
	 *
	 * Natively (with FlexSlider enabled) WooCommerce opens the lightbox only
	 * from the magnifier trigger; clicking the main image just preventDefaults.
	 * Here we forward a main-image click to that trigger so the whole image
	 * opens the lightbox at the active slide. Because this is handled in JS
	 * (instead of a stretched, click-catching overlay), hover-zoom on the main
	 * image and thumbnail navigation keep working — thumbnails are not main
	 * images, so clicking them still switches the slide rather than opening
	 * the lightbox.
	 */
	function initImageClickLightbox( $gallery, $ ) {
		var $widget = $gallery.closest( '.elementor-widget-trx-wcext-single-product-gallery' );
		if ( ! $widget.hasClass( 'trx-wcext-gallery-lightbox-click-image' ) ) {
			return;
		}

		$gallery.off( 'click.trxWcextImageLightbox' ).on(
			'click.trxWcextImageLightbox',
			'.woocommerce-product-gallery__image a',
			function( e ) {
				e.preventDefault();

				// Prefer our custom trigger; there may also be WC's own hidden
				// one, so target a single element to avoid opening twice.
				var $trigger = $gallery.find( '.trx-wcext-lightbox-trigger' );
				if ( ! $trigger.length ) {
					$trigger = $gallery.find( '.woocommerce-product-gallery__trigger' );
				}
				$trigger.first().trigger( 'click' );
			}
		);
	}

	/**
	 * Listen for variation events on any .variations_form and update
	 * the gallery main image accordingly.
	 */
	function initVariationImageSwap( $gallery, $scope, $ ) {
		var $form = $( '.variations_form' );
		if ( ! $form.length ) {
			return;
		}

		// Check if the form is already inside a common .product ancestor with the gallery.
		// If so, WC's built-in handler works fine — no need to duplicate.
		var $formProduct = $form.closest( '.product' );
		if ( $formProduct.length && $formProduct.find( '.images' ).filter( function() {
			return $( this ).closest( '.woocommerce-product-gallery' ).is( $gallery );
		} ).length ) {
			return;
		}

		var $productGallery = $gallery,
			$galleryNav     = $gallery.closest( '.elementor-widget-trx-wcext-single-product-gallery' ).find( '.flex-control-nav' ),
			$imgWrap        = $productGallery.find(
				'.woocommerce-product-gallery__image, .woocommerce-product-gallery__image--placeholder'
			).eq( 0 ),
			$productImg     = $imgWrap.find( '.wp-post-image' ),
			$productLink    = $imgWrap.find( 'a' ).eq( 0 );

		$form.on( 'found_variation.trx-wcext-gallery', function( event, variation ) {
			if ( ! variation || ! variation.image || ! variation.image.src || variation.image.src.length <= 1 ) {
				resetImage();
				return;
			}

			// Re-query in case flexslider rebuilt the DOM
			var $navImg = $gallery.closest( '.elementor-widget-trx-wcext-single-product-gallery' )
				.find( '.flex-control-nav li:eq(0) img' );

			// Check if gallery nav already has this image — if so, just slide to it
			var slideToImage = $gallery.closest( '.elementor-widget-trx-wcext-single-product-gallery' )
				.find( '.flex-control-nav li img[src="' + variation.image.gallery_thumbnail_src + '"]' );

			if ( slideToImage.length > 0 ) {
				resetImage();
				slideToImage.trigger( 'flexslider-click' );
				$form.attr( 'current-image', variation.image_id );
				window.setTimeout( function() {
					$( window ).trigger( 'resize' );
					$productGallery.trigger( 'woocommerce_gallery_init_zoom' );
				}, 20 );
				return;
			}

			// Swap main image attributes
			$productImg.wc_set_variation_attr( 'src', variation.image.src );
			$productImg.wc_set_variation_attr( 'height', variation.image.src_h );
			$productImg.wc_set_variation_attr( 'width', variation.image.src_w );
			$productImg.wc_set_variation_attr( 'srcset', variation.image.srcset );
			$productImg.wc_set_variation_attr( 'sizes', variation.image.sizes );
			$productImg.wc_set_variation_attr( 'title', variation.image.title );
			$productImg.wc_set_variation_attr( 'data-caption', variation.image.caption );
			$productImg.wc_set_variation_attr( 'alt', variation.image.alt );
			$productImg.wc_set_variation_attr( 'data-src', variation.image.full_src );
			$productImg.wc_set_variation_attr( 'data-large_image', variation.image.full_src );
			$productImg.wc_set_variation_attr( 'data-large_image_width', variation.image.full_src_w );
			$productImg.wc_set_variation_attr( 'data-large_image_height', variation.image.full_src_h );
			$imgWrap.wc_set_variation_attr( 'data-thumb', variation.image.src );
			if ( $navImg.length ) {
				$navImg.wc_set_variation_attr( 'src', variation.image.gallery_thumbnail_src );
			}
			$productLink.wc_set_variation_attr( 'href', variation.image.full_src );

			// Also update the carousel thumbnail if present
			var $carouselThumb = $scope.find( '.trx-wcext-thumb-img[data-slide-index="0"]' );
			if ( $carouselThumb.length ) {
				$carouselThumb.wc_set_variation_attr( 'src', variation.image.gallery_thumbnail_src );
			}

			window.setTimeout( function() {
				$( window ).trigger( 'resize' );
				$productGallery.trigger( 'woocommerce_gallery_init_zoom' );
			}, 20 );
		} );

		$form.on( 'reset_image.trx-wcext-gallery', function() {
			resetImage();
			window.setTimeout( function() {
				$( window ).trigger( 'resize' );
				$productGallery.trigger( 'woocommerce_gallery_init_zoom' );
			}, 20 );
		} );

		function resetImage() {
			var $navImg = $gallery.closest( '.elementor-widget-trx-wcext-single-product-gallery' )
				.find( '.flex-control-nav li:eq(0) img' );

			$productImg.wc_reset_variation_attr( 'src' );
			$productImg.wc_reset_variation_attr( 'width' );
			$productImg.wc_reset_variation_attr( 'height' );
			$productImg.wc_reset_variation_attr( 'srcset' );
			$productImg.wc_reset_variation_attr( 'sizes' );
			$productImg.wc_reset_variation_attr( 'title' );
			$productImg.wc_reset_variation_attr( 'data-caption' );
			$productImg.wc_reset_variation_attr( 'alt' );
			$productImg.wc_reset_variation_attr( 'data-src' );
			$productImg.wc_reset_variation_attr( 'data-large_image' );
			$productImg.wc_reset_variation_attr( 'data-large_image_width' );
			$productImg.wc_reset_variation_attr( 'data-large_image_height' );
			$imgWrap.wc_reset_variation_attr( 'data-thumb' );
			if ( $navImg.length ) {
				$navImg.wc_reset_variation_attr( 'src' );
			}
			$productLink.wc_reset_variation_attr( 'href' );

			// Also reset the carousel thumbnail if present
			var $carouselThumb = $scope.find( '.trx-wcext-thumb-img[data-slide-index="0"]' );
			if ( $carouselThumb.length ) {
				$carouselThumb.wc_reset_variation_attr( 'src' );
			}
		}
	}

	jQuery( window ).on( 'elementor/frontend/init', function() {
		if ( elementorFrontend.isEditMode() ) {
			isEditMode = true;
		}
		elementorFrontend.hooks.addAction(
			'frontend/element_ready/trx-wcext-single-product-gallery.default',
			SingleProductGalleryHandler
		);
	} );
} )();
