<?php
/**
 * Playground theme functions and definitions.
 *
 * @package Playground
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// #region Definitions

if ( ! defined( 'PG_VER' ) ) {
	define( 'PG_VER', '1.0.0' );
}

if ( ! defined( 'PG_DIR' ) ) {
	define( 'PG_DIR', get_template_directory() );
}

if ( ! defined( 'PG_URI' ) ) {
	define( 'PG_URI', get_template_directory_uri() );
}

if ( ! defined( 'PG_ASSETS' ) ) {
	define( 'PG_ASSETS', PG_URI . '/assets' );
}

// #endregion Definitions

// #region Theme Setup

if ( ! function_exists( 'pg_theme_setup' ) ) {
	function pg_theme_setup() {
		load_theme_textdomain( 'playground-theme', PG_DIR . '/languages' );

		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support(
			'html5',
			array(
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'style',
				'script',
			)
		);
		add_theme_support( 'custom-logo' );
		add_theme_support( 'align-wide' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'customize-selective-refresh-widgets' );
		add_theme_support( 'elementor' );

		register_nav_menus(
			array(
				'primary' => __( 'Primary Menu', 'playground-theme' ),
				'footer'  => __( 'Footer Menu', 'playground-theme' ),
			)
		);
	}
}
add_action( 'after_setup_theme', 'pg_theme_setup' );

// #endregion Theme Setup

// #region Content Width

function pg_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'pg_content_width', 1200 );
}
add_action( 'after_setup_theme', 'pg_content_width', 0 );

// #endregion Content Width

// #region Widgets

function pg_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Sidebar', 'playground-theme' ),
			'id'            => 'sidebar-1',
			'description'   => __( 'Add widgets here.', 'playground-theme' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'pg_widgets_init' );

// #endregion Widgets

// #region Enqueue Scripts & Styles

function pg_enqueue_scripts() {
	wp_enqueue_style(
		'playground-style',
		get_stylesheet_uri(),
		array(),
		PG_VER
	);

	wp_enqueue_script(
		'playground-script',
		PG_ASSETS . '/js/main.js',
		array(),
		PG_VER,
		true
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'pg_enqueue_scripts' );

// #endregion Enqueue Scripts & Styles

// #region Elementor Support

/**
 * Register core locations for Elementor Pro Theme Builder.
 *
 * Runs only when Elementor Pro is active.
 */
function pg_register_elementor_locations( $elementor_theme_manager ) {
	if ( method_exists( $elementor_theme_manager, 'register_all_core_location' ) ) {
		$elementor_theme_manager->register_all_core_location();
	}
}
add_action( 'elementor/theme/register_locations', 'pg_register_elementor_locations' );

// #endregion Elementor Support

// #region Template Tags

if ( ! function_exists( 'pg_posted_on' ) ) {
	function pg_posted_on() {
		$time_string = '<time class="entry-date published updated" datetime="%1$s">%2$s</time>';

		if ( get_the_time( 'U' ) !== get_the_modified_time( 'U' ) ) {
			$time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time><time class="updated" datetime="%3$s">%4$s</time>';
		}

		$time_string = sprintf(
			$time_string,
			esc_attr( get_the_date( DATE_W3C ) ),
			esc_html( get_the_date() ),
			esc_attr( get_the_modified_date( DATE_W3C ) ),
			esc_html( get_the_modified_date() )
		);

		printf(
			'<span class="posted-on">%1$s<a href="%2$s" rel="bookmark">%3$s</a></span>',
			esc_html__( 'Posted on ', 'playground-theme' ),
			esc_url( get_permalink() ),
			$time_string
		);
	}
}

if ( ! function_exists( 'pg_posted_by' ) ) {
	function pg_posted_by() {
		printf(
			'<span class="byline">%1$s<span class="author vcard"><a class="url fn n" href="%2$s">%3$s</a></span></span>',
			esc_html__( ' by ', 'playground-theme' ),
			esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ),
			esc_html( get_the_author() )
		);
	}
}

// #endregion Template Tags
