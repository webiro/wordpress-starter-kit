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

$home_id = webiro_seed_page(
	'home',
	'Home'
);

$about_id = webiro_seed_page(
	'about-us',
	'About Us',
	'<!-- wp:heading --><h2 class="wp-block-heading">Who we are</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Use this section to introduce the team, the reason the business exists and the experience behind it. Replace this placeholder with verified project content before launch.</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class="wp-block-heading">How we work</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Describe the process in a few short steps. Keep the focus on what the visitor gets, not on internal jargon.</p><!-- /wp:paragraph -->'
);

$contact_id = webiro_seed_page(
	'contact-us',
	'Contact Us',
	'<!-- wp:paragraph --><p>Use the details below or add your preferred contact form to this page. Replace the placeholder email in Webiro Core or with the contact details filter before launch.</p><!-- /wp:paragraph -->'
);

$blog_id = webiro_seed_page(
	'blog',
	'Blog'
);

if ( $home_id > 0 && $blog_id > 0 ) {
	if ( ! get_option( 'page_on_front' ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $home_id );
	}
	if ( ! get_option( 'page_for_posts' ) ) {
		update_option( 'page_for_posts', $blog_id );
	}
}

$primary_pages = array( $home_id );

if ( class_exists( 'WooCommerce' ) ) {
	$shop_id = webiro_seed_find_page( 'shop' );
	$shop_id = $shop_id ? (int) $shop_id->ID : webiro_seed_wc_page( 'shop', 'Shop', '', 'woocommerce_shop_page_id', 'shop' );
	if ( $shop_id ) {
		update_option( 'woocommerce_shop_page_id', $shop_id );
		$primary_pages[] = $shop_id;
	}

	$cart_id = webiro_seed_find_page( 'cart' );
	$cart_id = $cart_id ? (int) $cart_id->ID : webiro_seed_wc_page( 'cart', 'Cart', '[woocommerce_cart]', 'woocommerce_cart_page_id', 'cart' );
	if ( $cart_id ) {
		update_option( 'woocommerce_cart_page_id', $cart_id );
	}

	$checkout_id = webiro_seed_find_page( 'checkout' );
	$checkout_id = $checkout_id ? (int) $checkout_id->ID : webiro_seed_wc_page( 'checkout', 'Checkout', '[woocommerce_checkout]', 'woocommerce_checkout_page_id', 'checkout' );
	if ( $checkout_id ) {
		update_option( 'woocommerce_checkout_page_id', $checkout_id );
	}

	$account_id = webiro_seed_find_page( 'my-account' );
	$account_id = $account_id ? (int) $account_id->ID : webiro_seed_wc_page( 'my-account', 'My Account', '[woocommerce_my_account]', 'woocommerce_myaccount_page_id', 'myaccount' );
	if ( $account_id ) {
		update_option( 'woocommerce_myaccount_page_id', $account_id );
	}

	$terms_id = webiro_seed_find_page( 'terms-and-conditions' );
	$terms_id = $terms_id ? (int) $terms_id->ID : webiro_seed_page(
		'terms-and-conditions',
		'Terms and conditions',
		'<!-- wp:paragraph --><p>Add the store terms, returns policy and privacy details here before launch. This placeholder is not legal advice.</p><!-- /wp:paragraph -->'
	);
	if ( $terms_id ) {
		update_option( 'woocommerce_terms_page_id', $terms_id );
	}
}

$primary_pages[] = $blog_id;
$primary_pages[] = $about_id;
$primary_pages[] = $contact_id;

webiro_seed_menu( 'Primary Menu', 'primary', $primary_pages );

$footer_id = webiro_seed_page( 'privacy-policy', 'Privacy Policy' );
webiro_seed_menu( 'Footer Menu', 'footer', array( $about_id, $blog_id, $contact_id ) );
webiro_seed_menu( 'Legal Menu', 'legal', array( $footer_id ) );

flush_rewrite_rules( false );

WP_CLI::success( 'Default pages and menus are ready.' );
WP_CLI::log( 'Front page: Home · Posts page: Blog · Menus: Primary, Footer, Legal' );
if ( ! class_exists( 'WooCommerce' ) ) {
	WP_CLI::log( 'WooCommerce is not active; install and activate it, then run this command again to seed the store pages.' );
}
