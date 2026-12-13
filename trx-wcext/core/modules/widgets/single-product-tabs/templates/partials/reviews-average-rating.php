<?php
/**
 * Reviews list partial — shared by classic / sticky / popup review templates.
 *
 * Expects $product to be the current global product. Renders the #comments
 * block (title + commentlist + pagination + empty state) so all layouts emit
 * identical comment markup and share the same Elementor style controls.
 *
 * @package TrxWcext
 */

defined( 'ABSPATH' ) || exit;

global $product;

$rating_count = $product->get_rating_count();
$review_count = $product->get_review_count();
$average      = $product->get_average_rating();
$counts       = $product->get_rating_counts(); // array: [5 => count, 4 => count, ...]

// "Stars Details" toggle only applies to the Sticky layout; classic always shows the breakdown.
$widget_settings    = \TrxWcext\Core\Modules\Widgets\SingleProductTabs\SingleProductTabsElementorWidget::$reviews_template_settings;
$current_style      = isset( $widget_settings['review_style'] ) ? $widget_settings['review_style'] : '';
$show_stars_details = 'sticky' !== $current_style
	|| ! isset( $widget_settings['show_stars_details'] )
	|| ! empty( $widget_settings['show_stars_details'] );

if ( $average ) :
	?>
	<div class="trx-wcext-average-rating">
		<h3 class="trx-wcext-average-rating-title"><?php esc_html_e( 'Average rating', 'trx-wcext' ); ?></h3>

		<div class="trx-wcext-average-rating-summary">
			<div class="trx-wcext-average-rating-value"><?php echo esc_html( $average ? number_format( (float) $average, 2 ) : '0' ); ?></div>

			<div class="trx-wcext-average-rating-stars">
				<?php
				// WooCommerce-generated rating markup.
				\TrxWcext\Plugin::instance()->html->show_layout( wc_get_rating_html( $average, $rating_count ) );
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

		<?php if ( $show_stars_details ) : ?>
			<?php // ---- Rating Breakdown (Progress Bars) ---- ?>
			<div class="trx-wcext-rating-breakdown">
				<?php for ( $i = 5; $i >= 1; $i-- ) :
					$count      = isset( $counts[ $i ] ) ? $counts[ $i ] : 0;
					$percentage = $rating_count > 0 ? round( ( $count / $rating_count ) * 100 ) : 0;
				?>
					<div class="trx-wcext-rating-row">
						<span class="trx-wcext-rating-label">
							<?php
							printf(
								/* translators: %s: star count */
								esc_html( _n( '%s star', '%s stars', $i, 'trx-wcext' ) ),
								esc_html( $i )
							);
							?>
						</span>
						<span class="trx-wcext-rating-bar">
							<span class="trx-wcext-rating-bar-fill" style="width: <?php echo esc_attr( $percentage ); ?>%;"></span>
						</span>
						<span class="trx-wcext-rating-percent"><?php echo esc_html( $percentage ); ?>%</span>
					</div>
				<?php endfor; ?>
			</div>
		<?php endif; ?>
	</div>
<?php endif; ?>