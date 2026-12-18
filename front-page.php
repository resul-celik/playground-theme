<?php
/**
 * Front page template.
 *
 * @package Playground
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

	<main id="primary" class="site-main">

		<?php
		while ( have_posts() ) :
			the_post();
			get_template_part( 'template-parts/content', 'page' );
		endwhile;
		?>

	</main><!-- #primary -->

<?php
get_sidebar();
get_footer();
