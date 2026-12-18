<?php
/**
 * The template for displaying 404 pages (not found).
 *
 * @package Playground
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

	<main id="primary" class="site-main">

		<section class="error-404 not-found">
			<header class="page-header">
				<h1 class="page-title"><?php esc_html_e( "Oops! That page can't be found.", 'playground-theme' ); ?></h1>
			</header>

			<div class="page-content">
				<p><?php esc_html_e( 'It looks like nothing was found at this location. Maybe try a search?', 'playground-theme' ); ?></p>

				<?php get_search_form(); ?>
			</div>
		</section>

	</main><!-- #primary -->

<?php
get_footer();
