<?php
/**
 * Seeds the local Docker site with the default page set and menus.
 *
 * Run with:
 *   npm run docker:seed
 *
 * This file is development tooling only. It is not included in the theme or
 * plugin ZIPs, and it never overwrites content that already exists.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	return;
}

/**
 * Find a page by slug.
 *
 * @param string $slug Page slug.
 * @return WP_Post|null
 */
function webiro_seed_find_page( $slug ) {
	$page = get_page_by_path( $slug );
	return $page instanceof WP_Post ? $page : null;
}

/**
 * Create a page when it does not exist.
 *
 * @param string $slug    Page slug.
 * @param string $title   Page title.
 * @param string $content Optional block content.
 * @return int Page ID.
 */
function webiro_seed_page( $slug, $title, $content = '' ) {
	$existing = webiro_seed_find_page( $slug );
	if ( $existing ) {
		return (int) $existing->ID;
	}

	$page_id = wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => $title,
			'post_name'    => $slug,
			'post_content' => $content,
		),
		true
	);

	if ( is_wp_error( $page_id ) ) {
		WP_CLI::warning( sprintf( 'Could not create page "%s": %s', $slug, $page_id->get_error_message() ) );
		return 0;
	}

	WP_CLI::log( sprintf( 'Created page: %s', $title ) );
	return (int) $page_id;
}

/**
 * Ensure a WooCommerce page exists and is connected to its option.
 *
 * @param string $slug    Page slug.
 * @param string $title   Page title.
 * @param string $content Page shortcode/content.
 * @param string $option  WooCommerce option name.
 * @param string $key     Option key suffix used by WC_Install list.
 * @return int Page ID.
 */
function webiro_seed_wc_page( $slug, $title, $content, $option, $key ) {
	$page_id = webiro_seed_page( $slug, $title, $content );

	if ( $page_id > 0 ) {
		update_option( $option, $page_id );
		update_option( 'woocommerce_' . $key . '_page_id', $page_id );
	}

	return $page_id;
}

/**
 * Create a menu and assign it to a theme location when missing.
 *
 * @param string   $name     Menu name.
 * @param string   $location Theme location.
 * @param int[]    $page_ids Page IDs to add.
 * @param int|null $parent   Optional parent menu item ID.
 * @return void
 */
function webiro_seed_menu( $name, $location, $page_ids, $parent = null ) {
	$menu = wp_get_nav_menu_object( $name );

	if ( ! $menu ) {
		$menu_id = wp_create_nav_menu( $name );
		if ( is_wp_error( $menu_id ) ) {
			WP_CLI::warning( sprintf( 'Could not create menu "%s": %s', $name, $menu_id->get_error_message() ) );
			return;
		}
		$menu = wp_get_nav_menu_object( $menu_id );
		WP_CLI::log( sprintf( 'Created menu: %s', $name ) );
	}

	if ( ! $menu ) {
		return;
	}

	$existing_items = wp_get_nav_menu_items( $menu->term_id );
	$existing_pages = array();
	if ( is_array( $existing_items ) ) {
		foreach ( $existing_items as $item ) {
			$existing_pages[] = (int) $item->object_id;
		}
	}

	$order = 1;
	foreach ( $page_ids as $page_id ) {
		$page_id = (int) $page_id;
		if ( $page_id <= 0 || in_array( $page_id, $existing_pages, true ) ) {
			$order++;
			continue;
		}

		$page = get_post( $page_id );
		if ( ! $page instanceof WP_Post ) {
			$order++;
			continue;
		}

		wp_update_nav_menu_item(
			$menu->term_id,
			0,
			array(
				'menu-item-title'     => $page->post_title,
				'menu-item-object'    => 'page',
				'menu-item-object-id' => $page_id,
				'menu-item-type'      => 'post_type',
				'menu-item-status'    => 'publish',
				'menu-item-parent-id' => $parent ? (int) $parent : 0,
				'menu-item-position'  => $order,
			)
		);
		$order++;
	}

	$locations            = (array) get_theme_mod( 'nav_menu_locations', array() );
	$locations[ $location ] = (int) $menu->term_id;
	set_theme_mod( 'nav_menu_locations', $locations );
}

// Page creation itself is owned by the theme (inc/default-pages.php) so a
// manual theme install and the Docker seeder produce identical content.
// The seeder only adds the menus here.
if ( function_exists( 'webiro_theme_seed_default_pages' ) ) {
	webiro_theme_seed_default_pages();
}

$seed_fa = function_exists( 'webiro_theme_default_pages_are_persian' )
	? webiro_theme_default_pages_are_persian()
	: true; // Theme default is Persian outside WPML/Polylang.

$find_id = static function ( $slug ) {
	$page = webiro_seed_find_page( $slug );
	return $page ? (int) $page->ID : 0;
};

$home_id    = $find_id( 'home' );
$blog_id    = $find_id( 'blog' );
$about_id   = $find_id( 'about-us' );
$contact_id = $find_id( 'contact-us' );
$footer_id  = $find_id( 'privacy-policy' );
$shop_id    = $find_id( 'shop' );

$primary_pages = array( $home_id );
if ( $shop_id ) {
	$primary_pages[] = $shop_id;
}
$primary_pages[] = $blog_id;
$primary_pages[] = $about_id;
$primary_pages[] = $contact_id;

webiro_seed_menu( $seed_fa ? 'منوی اصلی' : 'Primary Menu', 'primary', $primary_pages );
webiro_seed_menu( $seed_fa ? 'منوی فوتر' : 'Footer Menu', 'footer', array( $about_id, $blog_id, $contact_id ) );
webiro_seed_menu( $seed_fa ? 'منوی حقوقی' : 'Legal Menu', 'legal', array( $footer_id ) );

flush_rewrite_rules( false );

WP_CLI::success( 'Default pages and menus are ready.' );
WP_CLI::log( 'Front page: Home · Posts page: Blog · Menus: Primary, Footer, Legal' );
if ( ! class_exists( 'WooCommerce' ) ) {
	WP_CLI::log( 'WooCommerce is not active; install and activate it, then run this command again to seed the store pages.' );
}
