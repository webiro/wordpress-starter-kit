<?php
/**
 * WooCommerce template hooks.
 *
 * Only hooks and small presentation adjustments live here. No WooCommerce
 * template is overridden in this starter kit.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

/**
 * Wrap WooCommerce content in the theme container.
 *
 * @return void
 */
function webiro_theme_woocommerce_wrapper_start() {
	echo '<div class="' . esc_attr( webiro_theme_container_class() . ' wb-wc-content py-10' ) . '">';
}
add_action( 'woocommerce_before_main_content', 'webiro_theme_woocommerce_wrapper_start', 5 );

/**
 * Close the WooCommerce content wrapper.
 *
 * @return void
 */
function webiro_theme_woocommerce_wrapper_end() {
	echo '</div>';
}
add_action( 'woocommerce_after_main_content', 'webiro_theme_woocommerce_wrapper_end', 50 );

/**
 * Remove the default sidebar so the store uses the full content width.
 *
 * @return void
 */
function webiro_theme_woocommerce_remove_sidebar() {
	remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
}
add_action( 'init', 'webiro_theme_woocommerce_remove_sidebar' );

/**
 * Product loop columns.
 *
 * @return int
 */
function webiro_theme_woocommerce_loop_columns() {
	return 3;
}
add_filter( 'loop_shop_columns', 'webiro_theme_woocommerce_loop_columns' );

/**
 * Related products count.
 *
 * @param array<string, mixed> $args Related product arguments.
 * @return array<string, mixed>
 */
function webiro_theme_woocommerce_related_products( $args ) {
	$args['posts_per_page'] = 3;
	$args['columns']        = 3;
	return $args;
}
add_filter( 'woocommerce_output_related_products_args', 'webiro_theme_woocommerce_related_products' );

/**
 * Products per page.
 *
 * @return int
 */
function webiro_theme_woocommerce_products_per_page() {
	return 12;
}
add_filter( 'loop_shop_per_page', 'webiro_theme_woocommerce_products_per_page' );

/**
 * Adjust WooCommerce breadcrumb defaults to match the theme's trail.
 *
 * @param array<string, mixed> $defaults Defaults.
 * @return array<string, mixed>
 */
function webiro_theme_woocommerce_breadcrumb_defaults( $defaults ) {
	$defaults['delimiter']   = '<span aria-hidden="true" class="mx-1 text-slate-400">/</span>';
	$defaults['wrap_before'] = '<nav class="woocommerce-breadcrumb mb-6 text-sm text-slate-500" aria-label="' . esc_attr__( 'Breadcrumb', 'webiro-starter-kit' ) . '">';
	$defaults['wrap_after']  = '</nav>';
	return $defaults;
}
add_filter( 'woocommerce_breadcrumb_defaults', 'webiro_theme_woocommerce_breadcrumb_defaults' );

/**
 * Add a "Continue shopping" context to the empty cart.
 *
 * @return void
 */
function webiro_theme_woocommerce_empty_cart_message() {
	if ( function_exists( 'wc_get_page_permalink' ) ) {
		printf(
			'<p class="mt-6"><a class="inline-flex items-center rounded-lg bg-[var(--wb-color-primary)] px-4 py-2 text-white" href="%s">%s</a></p>',
			esc_url( wc_get_page_permalink( 'shop' ) ),
			esc_html__( 'Browse products', 'webiro-starter-kit' )
		);
	}
}
add_action( 'woocommerce_cart_is_empty', 'webiro_theme_woocommerce_empty_cart_message', 20 );
