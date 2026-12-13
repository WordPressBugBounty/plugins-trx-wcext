<?php
/**
 * Shared singular template for the 'woo-template' post type.
 *
 * Renders the post inside the theme's header/footer and outputs its content via
 * `the_content()` (which Elementor filters into the built page for Elementor posts).
 *
 * Two purposes:
 * - It is the surface Elementor's editor uses to detect the content area on the
 *   preview iframe for ANY woo-template post.
 * - It renders the public view of singleton templates (Wishlist / Compare) that
 *   the front-end buttons and the My Account tab link to.
 *
 * Embedded uses (Size Guide popup / custom tabs, Shop / Single / Cart / Checkout /
 * My Account page overrides) never render this template — they pull the post
 * content directly via the resolver / renderer.
 *
 * @since 1.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use TrxWcext\Core\Api\Woocommerce\TemplateLoader;

TemplateLoader::header();
?>
<div id="primary" class="trx-wcext-woo-template-singular">
	<main id="main" class="site-main">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
				<div class="entry-content">
					<?php the_content(); ?>
				</div>
			</article>
			<?php
		endwhile;
		?>
	</main>
</div>
<?php
TemplateLoader::footer();
