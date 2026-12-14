<?php
/**
 * Primary menu fallback: a simple page list until an administrator assigns a menu.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

/**
 * Render a minimal page menu fallback.
 *
 * @param array<string, mixed> $args wp_nav_menu arguments.
 * @return void
 */
function webiro_theme_menu_fallback( $args = array() ) {
	$menu_class = is_array( $args ) && ! empty( $args['menu_class'] ) ? $args['menu_class'] : 'wb-menu flex flex-col gap-1 lg:flex-row lg:items-center lg:gap-2';

	wp_page_menu(
		array(
			'menu_class' => $menu_class,
			'container'  => false,
			'before'     => '',
			'after'      => '',
			'depth'      => 1,
		)
	);
}
