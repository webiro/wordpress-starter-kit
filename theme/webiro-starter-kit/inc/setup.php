<?php
/**
 * Theme setup: supports, menus, image sizes, widgets and text domain.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register theme features.
 *
 * @return void
 */
function webiro_theme_setup() {
	load_theme_textdomain( 'webiro-starter-kit', WEBIRO_THEME_DIR . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'custom-spacing' );
	add_theme_support( 'custom-line-height' );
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
			'navigation-widgets',
		)
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 240,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_editor_style( 'assets/css/editor.css' );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'webiro-starter-kit' ),
			'footer'  => __( 'Footer Menu', 'webiro-starter-kit' ),
			'legal'   => __( 'Legal Menu', 'webiro-starter-kit' ),
		)
	);

	add_image_size( 'webiro-card', 768, 432, true );
	add_image_size( 'webiro-hero', 1600, 900, true );
}
add_action( 'after_setup_theme', 'webiro_theme_setup' );

/**
 * Content width used by embeds and wide media.
 *
 * @return void
 */
function webiro_theme_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'webiro_theme_content_width', 1280 );
}
add_action( 'after_setup_theme', 'webiro_theme_content_width', 0 );

/**
 * Register widget areas.
 *
 * @return void
 */
function webiro_theme_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Blog Sidebar', 'webiro-starter-kit' ),
			'id'            => 'sidebar-1',
			'description'   => __( 'Shown on the blog index and archives when widgets are present.', 'webiro-starter-kit' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s mb-8 rounded-2xl border border-slate-200 bg-white p-6">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="mb-4 text-lg font-semibold text-slate-900">',
			'after_title'   => '</h2>',
		)
	);

	for ( $webiro_footer_index = 1; $webiro_footer_index <= 3; $webiro_footer_index++ ) {
		register_sidebar(
			array(
				/* translators: %d: footer widget area number. */
				'name'          => sprintf( __( 'Footer Column %d', 'webiro-starter-kit' ), $webiro_footer_index ),
				'id'            => 'footer-' . $webiro_footer_index,
				'description'   => __( 'Optional footer widget column.', 'webiro-starter-kit' ),
				'before_widget' => '<section id="%1$s" class="widget %2$s">',
				'after_widget'  => '</section>',
				'before_title'  => '<h2 class="mb-3 text-sm font-semibold uppercase tracking-wide text-slate-200">',
				'after_title'   => '</h2>',
			)
		);
	}
	unset( $webiro_footer_index );
}
add_action( 'widgets_init', 'webiro_theme_widgets_init' );

/**
 * Add a pingback URL header for single posts.
 *
 * @return void
 */
function webiro_theme_pingback_header() {
	if ( is_singular() && pings_open() ) {
		printf( '<link rel="pingback" href="%s">' . "\n", esc_url( get_bloginfo( 'pingback_url' ) ) );
	}
}
add_action( 'wp_head', 'webiro_theme_pingback_header' );
