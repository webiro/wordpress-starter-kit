<?php
/**
 * WooCommerce theme support.
 *
 * The theme provides presentation only. Orders, payment gateways, emails and
 * data remain owned by WooCommerce and its extensions. Templates are not
 * copied into the theme; WooCommerce core templates are used.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

/**
 * Declare WooCommerce feature compatibility.
 *
 * @return void
 */
function webiro_theme_woocommerce_setup() {
	add_theme_support(
		'woocommerce',
		array(
			'thumbnail_image_width' => 480,
			'single_image_width'    => 960,
			'product_grid'          => array(
				'default_rows'    => 3,
				'min_rows'        => 1,
				'default_columns' => 3,
				'min_columns'     => 1,
				'max_columns'     => 4,
			),
		)
	);
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
}
add_action( 'after_setup_theme', 'webiro_theme_woocommerce_setup' );

/**
 * Declare compatibility with WooCommerce HPOS (custom order tables).
 *
 * @return void
 */
function webiro_theme_woocommerce_compatibility() {
	if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
	}
}
add_action( 'before_woocommerce_init', 'webiro_theme_woocommerce_compatibility' );

/**
 * Use the theme's card/button radius for WooCommerce.
 *
 * @return array<string, string>
 */
function webiro_theme_woocommerce_body_class( $classes ) {
	if ( is_woocommerce() || is_cart() || is_checkout() || is_account_page() ) {
		$classes[] = 'webiro-woocommerce';
	}
	return $classes;
}
add_filter( 'body_class', 'webiro_theme_woocommerce_body_class' );
