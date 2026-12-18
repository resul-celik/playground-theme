<?php
/**
 * The template for displaying comments.
 *
 * @package Playground
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( post_password_required() ) {
	return;
}
?>

<div id="comments" class="comments-area">

	<?php if ( have_comments() ) : ?>
		<h2 class="comments-title">
			<?php
			$pg_comment_count = get_comments_number();
			if ( '1' === $pg_comment_count ) {
				esc_html_e( 'One Comment', 'playground-theme' );
			} else {
				printf(
					/* translators: %s: comment count number. */
					esc_html( _n( '%s Comment', '%s Comments', $pg_comment_count, 'playground-theme' ) ),
					esc_html( number_format_i18n( $pg_comment_count ) )
				);
			}
			?>
		</h2>

		<?php the_comments_navigation(); ?>

		<ol class="comment-list">
			<?php
			wp_list_comments(
				array(
					'style'      => 'ol',
					'short_ping' => true,
				)
			);
			?>
		</ol>

		<?php the_comments_navigation(); ?>

		<?php if ( ! comments_open() ) : ?>
			<p class="no-comments"><?php esc_html_e( 'Comments are closed.', 'playground-theme' ); ?></p>
		<?php endif; ?>

	<?php endif; ?>

	<?php comment_form(); ?>

</div>
