<?php
/**
 * Single post content template part.
 *
 * @package Playground
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

	<header class="entry-header">
		<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>

		<div class="entry-meta">
			<?php
			pg_posted_on();
			pg_posted_by();
			?>
		</div>
	</header>

	<?php if ( has_post_thumbnail() ) : ?>
		<div class="post-thumbnail">
			<?php the_post_thumbnail(); ?>
		</div>
	<?php endif; ?>

	<div class="entry-content">
		<?php
		the_content();

		wp_link_pages(
			array(
				'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'playground-theme' ),
				'after'  => '</div>',
			)
		);
		?>
	</div>

	<footer class="entry-footer">
		<?php
		$pg_categories_list = get_the_category_list( ', ' );
		if ( $pg_categories_list ) {
			printf(
				/* translators: 1: list of categories. */
				'<span class="cat-links">' . esc_html__( 'Posted in %1$s', 'playground-theme' ) . '</span>',
				$pg_categories_list
			);
		}

		$pg_tags_list = get_the_tag_list( '', ', ' );
		if ( $pg_tags_list ) {
			printf(
				/* translators: 1: list of tags. */
				'<span class="tags-links">' . esc_html__( 'Tagged %1$s', 'playground-theme' ) . '</span>',
				$pg_tags_list
			);
		}
		?>
	</footer>

</article>
