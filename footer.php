<?php
/**
 * The footer for our theme.
 *
 * @package Playground
 */
?>

	<footer id="colophon" class="site-footer">
		<div class="site-info">
			<?php esc_html_e( 'Powered by WordPress', 'playground-theme' ); ?>
		</div>

		<?php
		wp_nav_menu(
			array(
				'theme_location' => 'footer',
				'menu_id'        => 'footer-menu',
				'container'      => false,
				'fallback_cb'    => false,
			)
		);
		?>
	</footer>
</div><!-- #page -->

<?php wp_footer(); ?>
</body>
</html>
