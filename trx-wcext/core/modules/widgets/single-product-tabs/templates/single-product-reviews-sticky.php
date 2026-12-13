<?php
/**
 * Custom single product reviews template — Sticky layout.
 *
 * Layout:
 * - Two columns. Left: reviews title (review count + product name) and the
 *   comments list. Right: review form, which is sticky on scroll until the
 *   left column ends (CSS position: sticky).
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

$widget_settings     = \TrxWcext\Core\Modules\Widgets\SingleProductTabs\SingleProductTabsElementorWidget::$reviews_template_settings;
$show_average_rating = ! isset( $widget_settings['show_average_rating'] ) || ! empty( $widget_settings['show_average_rating'] );

?>
<div id="reviews" class="woocommerce-Reviews trx-wcext-reviews trx-wcext-reviews-sticky">

	<div class="trx-wcext-reviews-sticky-grid">

		<?php // ---- Left column: title + comments ---- ?>
		<div class="trx-wcext-reviews-sticky-left">
			<?php if ( $show_average_rating ) : ?>
				<?php // ---- Average Rating Block ---- ?>
				<?php require __DIR__ . '/partials/reviews-average-rating.php'; ?>
			<?php endif; ?>
			<?php // ---- Reviews List ---- ?>
			<?php require __DIR__ . '/partials/reviews-list.php'; ?>
		</div>

		<?php // ---- Right column: sticky review form ---- ?>
		<div class="trx-wcext-reviews-sticky-right">
			<div class="trx-wcext-reviews-sticky-form">
				<?php require __DIR__ . '/partials/review-form.php'; ?>
			</div>
		</div>

	</div>

	<div class="clear"></div>
</div>
