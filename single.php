<?php
/**
 * The template for displaying all single posts.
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
			get_template_part( 'template-parts/content', 'single' );

			the_post_navigation(
				array(
					'prev_text' => esc_html__( 'Previous post', 'playground-theme' ),
					'next_text' => esc_html__( 'Next post', 'playground-theme' ),
				)
			);

			if ( comments_open() || get_comments_number() ) :
				comments_template();
			endif;
		endwhile;
		?>

	</main><!-- #primary -->

<?php
get_sidebar();
get_footer();
