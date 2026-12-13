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

$widget_settings = \TrxWcext\Core\Modules\Widgets\SingleProductTabs\SingleProductTabsElementorWidget::$reviews_template_settings;
$show_list_title = ! isset( $widget_settings['show_list_title'] ) || ! empty( $widget_settings['show_list_title'] );
?>
<div id="comments">
	<?php if ( $show_list_title ) : ?>
		<h2 class="woocommerce-Reviews-title">
			<?php
			$count = $product->get_review_count();
			if ( $count && wc_review_ratings_enabled() ) {
				/* translators: 1: reviews count 2: product name */
				$reviews_title = sprintf( esc_html( _n( '%1$s review for %2$s', '%1$s reviews for %2$s', $count, 'trx-wcext' ) ), esc_html( $count ), '<span>' . get_the_title() . '</span>' );
				echo wp_kses_post( apply_filters( 'woocommerce_reviews_title', $reviews_title, $count, $product ) );
			} else {
				esc_html_e( 'Reviews', 'trx-wcext' );
			}
			?>
		</h2>
	<?php endif; ?>

	<?php if ( have_comments() ) : ?>
		<ol class="commentlist">
			<?php wp_list_comments( apply_filters( 'woocommerce_product_review_list_args', array( 'callback' => 'woocommerce_comments' ) ) ); ?>
		</ol>

		<?php
		if ( get_comment_pages_count() > 1 && get_option( 'page_comments' ) ) :
			echo '<nav class="woocommerce-pagination">';
			paginate_comments_links(
				apply_filters(
					'woocommerce_comment_pagination_args',
					array(
						'prev_text' => is_rtl() ? '&rarr;' : '&larr;',
						'next_text' => is_rtl() ? '&larr;' : '&rarr;',
						'type'      => 'list',
					)
				)
			);
			echo '</nav>';
		endif;
		?>
	<?php else : ?>
		<p class="woocommerce-noreviews"><?php esc_html_e( 'There are no reviews yet.', 'trx-wcext' ); ?></p>
	<?php endif; ?>
</div>
