<?php
/**
 * Custom single product reviews template — Classic layout.
 *
 * Layout:
 * - Top row: Average Rating block (left) + Review Form (right)
 * - Below: Reviews list
 *
 * Based on WooCommerce single-product-reviews.php v9.7.0
 *
 * @package TrxWcext
 */

defined( 'ABSPATH' ) || exit;

if ( ! comments_open() ) {
	return;
}
?>
<div id="reviews" class="woocommerce-Reviews trx-wcext-reviews trx-wcext-reviews-classic">

	<?php // ---- Top section: Average Rating + Review Form ---- ?>
	<div class="trx-wcext-reviews-top">

		<?php // ---- Average Rating Block ---- ?>
		<?php require __DIR__ . '/partials/reviews-average-rating.php'; ?>

		<?php // ---- Review Form ---- ?>
		<?php require __DIR__ . '/partials/review-form.php'; ?>

	</div>

	<?php // ---- Reviews List ---- ?>
	<?php require __DIR__ . '/partials/reviews-list.php'; ?>

	<div class="clear"></div>
</div>
