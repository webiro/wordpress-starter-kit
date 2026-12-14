<?php
/**
 * Webiro Starter Kit bootstrap.
 *
 * functions.php only wires the theme together. Feature code lives in inc/.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

if ( ! defined( 'WEBIRO_THEME_DIR' ) ) {
	define( 'WEBIRO_THEME_DIR', get_template_directory() );
}
if ( ! defined( 'WEBIRO_THEME_URI' ) ) {
	define( 'WEBIRO_THEME_URI', get_template_directory_uri() );
}

// Central version constant (WEBIRO_THEME_VERSION) used by all theme assets.
require_once WEBIRO_THEME_DIR . '/inc/version.php';

$webiro_theme_includes = array(
	'inc/required-core.php',
	'inc/setup.php',
	'inc/enqueue.php',
	'inc/template-functions.php',
	'inc/template-tags.php',
	'inc/nav-fallback.php',
	'inc/hooks.php',
	'inc/components.php',
	'inc/block-patterns.php',
	'inc/compatibility/seo.php',
	'inc/compatibility/litespeed.php',
	'inc/compatibility/multilingual.php',
	'inc/default-pages.php',
	'inc/integrations/core.php',
);

foreach ( $webiro_theme_includes as $webiro_theme_file ) {
	$webiro_theme_path = WEBIRO_THEME_DIR . '/' . $webiro_theme_file;
	if ( is_readable( $webiro_theme_path ) ) {
		require_once $webiro_theme_path;
	}
}
unset( $webiro_theme_includes, $webiro_theme_file, $webiro_theme_path );

/**
 * WooCommerce integration is loaded only when the plugin is active.
 */
if ( class_exists( 'WooCommerce' ) ) {
	require_once WEBIRO_THEME_DIR . '/inc/woocommerce/setup.php';
	require_once WEBIRO_THEME_DIR . '/inc/woocommerce/template-hooks.php';
	require_once WEBIRO_THEME_DIR . '/inc/woocommerce/archive.php';
	require_once WEBIRO_THEME_DIR . '/inc/woocommerce/single-product.php';
	require_once WEBIRO_THEME_DIR . '/inc/woocommerce/cart-checkout.php';
	require_once WEBIRO_THEME_DIR . '/inc/woocommerce/my-account.php';
}
