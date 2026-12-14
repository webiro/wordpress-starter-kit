<?php
/**
 * LiteSpeed Cache compatibility for the frontend.
 *
 * The theme does not implement its own page cache. It only marks pages that
 * must never be cached (WooCommerce transactional screens) using LiteSpeed's
 * public API, and relies on LiteSpeed's own WooCommerce/cart exclusions for
 * the rest. User-specific output is never embedded in cached views.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether LiteSpeed Cache appears to be active.
 *
 * @return bool
 */
function webiro_theme_litespeed_active() {
	return defined( 'LSCWP_V' ) || defined( 'LITESPEED_ON' ) || class_exists( '\LiteSpeed\Core' );
}

/**
 * Mark transactional and authentication views as non-cacheable.
 *
 * @return void
 */
function webiro_theme_litespeed_nocache() {
	if ( ! webiro_theme_litespeed_active() ) {
		return;
	}

	$is_transactional = false;

	if ( function_exists( 'is_cart' ) && function_exists( 'is_checkout' ) ) {
		$is_transactional = is_cart() || is_checkout() || ( function_exists( 'is_account_page' ) && is_account_page() );
	}

	if ( $is_transactional ) {
		do_action( 'litespeed_control_set_nocache', 'WooCommerce transactional page' );
	}
}
add_action( 'template_redirect', 'webiro_theme_litespeed_nocache', 1 );

/**
 * Exclude theme custom scripts/styles from LiteSpeed CSS/JS combination.
 *
 * The custom files are loaded separately by design so project overrides stay
 * independent from generated assets and are never bundled into a combined file
 * that survives across deploys.
 *
 * @param string[] $excludes List of excluded handles/URLs.
 * @return string[]
 */
function webiro_theme_litespeed_excludes( $excludes ) {
	$excludes[] = 'webiro-custom';
	$excludes[] = 'webiro-custom-js';
	return $excludes;
}
add_filter( 'litespeed_optimize_css_excludes', 'webiro_theme_litespeed_excludes' );
add_filter( 'litespeed_optimize_js_excludes', 'webiro_theme_litespeed_excludes' );
