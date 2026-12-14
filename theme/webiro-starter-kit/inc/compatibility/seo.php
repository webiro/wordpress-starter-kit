<?php
/**
 * SEO plugin compatibility.
 *
 * The theme never prints its own meta description, canonical URL, Open Graph
 * tags or JSON-LD. Those belong to the active SEO plugin (Rank Math, Yoast SEO,
 * All in One SEO or SEOPress) or to WordPress core (title tag, robots). The
 * theme only contributes semantic HTML, one H1 per view, breadcrumbs delegated
 * to the plugin, and pagination markup that core SEO tools can follow.
 *
 * supported SEO plugins are never loaded, bundled or force-enabled by the theme.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

/**
 * Detect which supported SEO plugin is active.
 *
 * Only one plugin should normally be active; the first match wins.
 *
 * @return string One of rank-math, yoast, aioseo, seopress or an empty string.
 */
function webiro_theme_seo_plugin() {
	if ( defined( 'RANK_MATH_VERSION' ) || class_exists( 'RankMath' ) ) {
		return 'rank-math';
	}
	if ( defined( 'WPSEO_VERSION' ) ) {
		return 'yoast';
	}
	if ( defined( 'AIOSEO_VERSION' ) || function_exists( 'aioseo' ) ) {
		return 'aioseo';
	}
	if ( defined( 'SEOPRESS_VERSION' ) ) {
		return 'seopress';
	}

	return '';
}

/**
 * Whether a supported SEO plugin is handling metadata.
 *
 * @return bool
 */
function webiro_theme_has_seo_plugin() {
	return '' !== webiro_theme_seo_plugin();
}
