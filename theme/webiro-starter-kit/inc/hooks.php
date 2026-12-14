<?php
/**
 * Small, focused filters that shape WordPress output for the theme.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

/**
 * Body classes.
 *
 * @param string[] $classes Existing classes.
 * @return string[]
 */
function webiro_theme_body_classes( $classes ) {
	if ( is_rtl() ) {
		$classes[] = 'webiro-rtl';
	} else {
		$classes[] = 'webiro-ltr';
	}

	if ( webiro_theme_has_sidebar() ) {
		$classes[] = 'has-sidebar';
	}

	if ( ! is_singular() ) {
		$classes[] = 'hfeed';
	}

	if ( ! is_active_sidebar( 'sidebar-1' ) ) {
		$classes[] = 'no-sidebar';
	}

	return $classes;
}
add_filter( 'body_class', 'webiro_theme_body_classes' );

/**
 * Excerpt length in words.
 *
 * @return int
 */
function webiro_theme_excerpt_length() {
	return (int) apply_filters( 'webiro_theme_excerpt_length', 28 );
}
add_filter( 'excerpt_length', 'webiro_theme_excerpt_length' );

/**
 * Excerpt "read more" marker.
 *
 * @return string
 */
function webiro_theme_excerpt_more() {
	return '&hellip;';
}
add_filter( 'excerpt_more', 'webiro_theme_excerpt_more' );

/**
 * Remove the archive title prefix ("Category:", "Tag:"…).
 *
 * @return string
 */
function webiro_theme_archive_title_prefix() {
	return '';
}
add_filter( 'get_the_archive_title_prefix', 'webiro_theme_archive_title_prefix' );

/**
 * Clean up the document title separator.
 *
 * @return string
 */
function webiro_theme_document_title_separator() {
	return '|';
}
add_filter( 'document_title_separator', 'webiro_theme_document_title_separator' );

/**
 * Drop the WordPress emoji detection script and its remote asset request.
 *
 * @return void
 */
function webiro_theme_disable_emoji() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
	add_filter( 'emoji_svg_url', '__return_false' );
}
add_action( 'init', 'webiro_theme_disable_emoji' );

/**
 * Remove remote resource hints added by WordPress core (s.w.org).
 *
 * @param array<int, mixed> $urls          URLs or hint arrays.
 * @param string            $relation_type Hint type.
 * @return array<int, mixed>
 */
function webiro_theme_resource_hints( $urls, $relation_type ) {
	if ( 'dns-prefetch' !== $relation_type ) {
		return $urls;
	}

	return array_values(
		array_filter(
			$urls,
			static function ( $url ) {
				$href = is_array( $url ) ? ( $url['href'] ?? '' ) : $url;
				return ! is_string( $href ) || false === strpos( $href, 's.w.org' );
			}
		)
	);
}
add_filter( 'wp_resource_hints', 'webiro_theme_resource_hints', 10, 2 );

/**
 * Remove legacy head links not needed by modern sites.
 *
 * @return void
 */
function webiro_theme_clean_head() {
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
}
add_action( 'init', 'webiro_theme_clean_head' );
