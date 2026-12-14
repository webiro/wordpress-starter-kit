<?php
/**
 * Reusable template helpers.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default branding values used when Webiro Core is not active.
 *
 * When the plugin is active it owns these values (Settings → Branding) and the
 * theme reads them through `webiro_core_get_branding()`.
 *
 * @return array<string, string>
 */
function webiro_theme_default_branding() {
	$defaults = array(
		'brand_name'      => get_bloginfo( 'name' ),
		'primary_color'   => '#0b1f3a',
		'secondary_color' => '#12365f',
		'accent_color'    => '#16a3a3',
		'font_body'       => '"Vazirmatn", "Inter", system-ui, -apple-system, "Segoe UI", sans-serif',
		'font_heading'    => '"Vazirmatn", "Inter", system-ui, -apple-system, "Segoe UI", sans-serif',
		'font_size_base'  => '16px',
	);

	return apply_filters( 'webiro_theme_default_branding', $defaults );
}

/**
 * Current branding values, with Webiro Core taking precedence when available.
 *
 * @return array<string, string>
 */
function webiro_theme_get_branding() {
	$branding = webiro_theme_default_branding();

	if ( function_exists( 'webiro_core_get_branding' ) ) {
		$core = webiro_core_get_branding();
		if ( is_array( $core ) ) {
			$branding = array_merge( $branding, array_filter( $core, 'is_scalar' ) );
		}
	}

	if ( empty( $branding['brand_name'] ) ) {
		$branding['brand_name'] = get_bloginfo( 'name' );
	}

	return apply_filters( 'webiro_theme_branding', $branding );
}

/**
 * Whether the current view should display the blog sidebar.
 *
 * @return bool
 */
function webiro_theme_has_sidebar() {
	$has_sidebar = is_active_sidebar( 'sidebar-1' );

	if ( is_singular( 'post' ) || is_page() || is_404() ) {
		$has_sidebar = false;
	}

	return (bool) apply_filters( 'webiro_theme_has_sidebar', $has_sidebar );
}

/**
 * Main content column classes.
 *
 * @return string
 */
function webiro_theme_content_classes() {
	return webiro_theme_has_sidebar()
		? 'min-w-0 flex-1'
		: 'min-w-0 w-full';
}

/**
 * Container class shared by header, main and footer.
 *
 * @return string
 */
function webiro_theme_container_class() {
	return 'mx-auto w-full max-w-[var(--wb-container)] px-4 sm:px-6 lg:px-8';
}

/**
 * Card classes for post loops.
 *
 * @return string
 */
function webiro_theme_card_classes() {
	return 'group flex h-full flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md motion-reduce:transform-none motion-reduce:transition-none';
}

/**
 * Product grid classes.
 *
 * @return string
 */
function webiro_theme_grid_classes() {
	return 'grid gap-6 sm:grid-cols-2 lg:grid-cols-3';
}

/**
 * Find the published page matching the first available slug and return its URL.
 *
 * Used by default templates to link to common pages (about, contact, blog)
 * without hardcoding a project-specific URL. Returns an empty string when no
 * matching page exists, so callers can hide optional links.
 *
 * @param string|string[] $slugs    Candidate page slugs, in priority order.
 * @param string          $fallback Optional URL returned when no page exists.
 * @return string
 */
function webiro_theme_find_page_url( $slugs, $fallback = '' ) {
	$candidates = is_array( $slugs ) ? $slugs : array( $slugs );

	foreach ( $candidates as $slug ) {
		$slug = sanitize_title( $slug );
		if ( '' === $slug ) {
			continue;
		}

		$page = get_page_by_path( $slug );
		if ( $page instanceof WP_Post && 'publish' === get_post_status( $page ) ) {
			return (string) get_permalink( $page );
		}
	}

	return $fallback;
}

/**
 * URL of the posts index (the page assigned as "Posts page", or the home URL).
 *
 * @return string
 */
function webiro_theme_blog_url() {
	$page_for_posts = (int) get_option( 'page_for_posts' );
	if ( $page_for_posts > 0 ) {
		$url = get_permalink( $page_for_posts );
		if ( $url ) {
			return $url;
		}
	}

	return home_url( '/' );
}

/**
 * URL of the WooCommerce shop archive when the plugin is active.
 *
 * @return string
 */
function webiro_theme_shop_url() {
	if ( function_exists( 'wc_get_page_permalink' ) ) {
		$url = wc_get_page_permalink( 'shop' );
		if ( $url ) {
			return $url;
		}
	}

	return '';
}

/**
 * URL of the WooCommerce My Account page when the plugin is active.
 *
 * @return string
 */
function webiro_theme_account_url() {
	if ( function_exists( 'wc_get_page_permalink' ) ) {
		$url = wc_get_page_permalink( 'myaccount' );
		if ( $url ) {
			return $url;
		}
	}

	return '';
}
