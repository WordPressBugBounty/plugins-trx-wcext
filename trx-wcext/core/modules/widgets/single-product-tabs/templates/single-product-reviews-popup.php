<?php
/**
 * Custom single product reviews template — Popup layout.
 *
 * Layout:
 * - Top row: brief average-rating summary on the left (number, stars, count)
 *   and a "Write a review" button on the right that opens the review form
 *   in a modal popup.
 * - Below: comments list.
 *
 * Based on WooCommerce single-product-reviews.php v9.7.0
 *
 * @package TrxWcext
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( ! comments_open() ) {
	return;
}

$rating_count = $product->get_rating_count();
$review_count = $product->get_review_count();
$average      = $product->get_average_rating();

$widget_settings = \TrxWcext\Core\Modules\Widgets\SingleProductTabs\SingleProductTabsElementorWidget::$reviews_template_settings;
$button_text     = ! empty( $widget_settings['popup_button_text'] ) ? $widget_settings['popup_button_text'] : __( 'Write a review', 'trx-wcext' );

?>
<div id="reviews" class="woocommerce-Reviews trx-wcext-reviews trx-wcext-reviews-popup">

	<?php // ---- Brief summary row + popup trigger ---- ?>
	<div class="trx-wcext-reviews-summary<?php if ( $rating_count === 0 ) echo " trx-wcext-reviews-summary-empty"; ?>">

		<div class="trx-wcext-average-rating trx-wcext-average-rating-brief">
			<div class="trx-wcext-average-rating-value"><?php echo esc_html( number_format( (float) $average, 1 ) ); ?></div>

			<div class="trx-wcext-average-rating-stars">
				<?php
				if ( (float) $average > 0 ) {
					// WooCommerce-generated rating markup.
					\TrxWcext\Plugin::instance()->html->show_layout( wc_get_rating_html( $average, $rating_count ) );
				} else {
					// Empty star rating: wc_get_rating_html() returns '' when rating is 0,
					// so we render the same .star-rating wrapper manually so the empty
					// outlines stay visible.
					$label = sprintf(
						/* translators: %s: rating */
						__( 'Rated %s out of 5', 'trx-wcext' ),
						'0'
					);
					echo '<div class="star-rating" role="img" aria-label="' . esc_attr( $label ) . '"><span style="width:0%">' . esc_html( $label ) . '</span></div>';
				}
				?>
			</div>

			<div class="trx-wcext-average-rating-count">
				<?php
				printf(
					/* translators: %s: number of reviews */
					esc_html( _n( 'Based on %s review', 'Based on %s reviews', $review_count, 'trx-wcext' ) ),
					esc_html( $review_count )
				);
				?>
			</div>
		</div>

		<button type="button" class="trx-wcext-reviews-popup-trigger button" aria-haspopup="dialog" aria-controls="trx-wcext-reviews-popup-modal">
			<?php echo esc_html( $button_text ); ?>
		</button>

	</div>

	<?php // ---- Reviews List (hidden when the product has no reviews) ---- ?>
	<?php if ( $review_count > 0 ) : ?>
		<?php require __DIR__ . '/partials/reviews-list.php'; ?>
	<?php endif; ?>

	<?php // ---- Popup modal with the review form ---- ?>
	<div id="trx-wcext-reviews-popup-modal" class="trx-wcext-reviews-popup-modal" role="dialog" aria-modal="true" aria-hidden="true" tabindex="-1">
		<div class="trx-wcext-reviews-popup-overlay" data-popup-close="1"></div>
		<div class="trx-wcext-reviews-popup-content">
			<button type="button" class="trx-wcext-reviews-popup-close" data-popup-close="1" aria-label="<?php esc_attr_e( 'Close', 'trx-wcext' ); ?>">&times;</button>
			<?php require __DIR__ . '/partials/review-form.php'; ?>
		</div>
	</div>

	<div class="clear"></div>
</div>
