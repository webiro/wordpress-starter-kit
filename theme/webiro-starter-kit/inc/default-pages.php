<?php
/**
 * Default page seeding on theme activation.
 *
 * Creates the starter page set (Home, Blog, About Us, Contact Us, Privacy
 * Policy and, when WooCommerce is active, the store pages) exactly once per
 * slug. Existing pages are never overwritten, and the front/posts pages are
 * only assigned when they are not already configured.
 *
 * Language rule: the theme default is Persian (fa_IR). When a multilingual
 * plugin (WPML or Polylang) is active the site language wins instead, so one
 * language set is never forced onto a multilingual installation.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether a multilingual plugin (WPML/Polylang) is active.
 *
 * @return bool
 */
function webiro_theme_is_multilingual_active() {
	return defined( 'ICL_SITEPRESS_VERSION' )
		|| class_exists( 'SitePress' )
		|| class_exists( 'Polylang' );
}

/**
 * Locale used for seeded default content: 'fa_IR' by default, the site
 * locale when a multilingual plugin is active.
 *
 * @return string
 */
function webiro_theme_default_pages_locale() {
	if ( webiro_theme_is_multilingual_active() ) {
		$locale = function_exists( 'determine_locale' ) ? determine_locale() : get_locale();
		return $locale ? $locale : 'en_US';
	}

	return 'fa_IR';
}

/**
 * Whether seeded content should be Persian.
 *
 * @return bool
 */
function webiro_theme_default_pages_are_persian() {
	$locale = webiro_theme_default_pages_locale();
	return 0 === strpos( $locale, 'fa' );
}

/**
 * Find a page by its slug path.
 *
 * @param string $slug Page slug.
 * @return WP_Post|null
 */
function webiro_theme_seed_find_page( $slug ) {
	$page = get_page_by_path( $slug );
	return $page instanceof WP_Post ? $page : null;
}

/**
 * Create a page when it does not exist; never overwrite an existing one.
 *
 * @param string $slug    Page slug (kept language-neutral so slug templates match).
 * @param string $title   Page title.
 * @param string $content Optional block content.
 * @return int Page ID, or 0 on failure.
 */
function webiro_theme_seed_page( $slug, $title, $content = '' ) {
	$existing = webiro_theme_seed_find_page( $slug );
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

	return is_wp_error( $page_id ) ? 0 : (int) $page_id;
}

/**
 * Create (or reuse) a WooCommerce page and connect its option when unset.
 *
 * @param string $slug    Page slug.
 * @param string $title   Page title.
 * @param string $content Page shortcode/content.
 * @param string $option  WooCommerce option name.
 * @return int Page ID, or 0.
 */
function webiro_theme_seed_wc_page( $slug, $title, $content, $option ) {
	$page_id = webiro_theme_seed_page( $slug, $title, $content );

	if ( $page_id > 0 && ! get_option( $option ) ) {
		update_option( $option, $page_id );
	}

	return $page_id;
}

/**
 * Seed the default page set for the current site.
 *
 * Runs on theme activation via after_switch_theme; also invoked by the
 * Docker seeder so both paths produce identical content. Idempotent.
 *
 * @return void
 */
function webiro_theme_seed_default_pages() {
	$fa = webiro_theme_default_pages_are_persian();

	$copy = $fa
		? array(
			'home'    => 'خانه',
			'blog'    => 'وبلاگ',
			'about'   => 'درباره ما',
			'contact' => 'تماس با ما',
			'privacy' => 'حریم خصوصی',
			'shop'    => 'فروشگاه',
			'cart'    => 'سبد خرید',
			'checkout' => 'تسویه حساب',
			'account' => 'حساب کاربری من',
			'terms'   => 'شرایط و ضوابط',
			'about_content' => '<!-- wp:heading --><h2 class="wp-block-heading">ما کی هستیم</h2><!-- /wp:heading --><!-- wp:paragraph --><p>از این بخش برای معرفی تیم، دلیل وجود کسب‌وکار و تجربهٔ پشت آن استفاده کنید. این متن نمونه است و پیش از راه‌اندازی باید با محتوای واقعی و تأییدشده جایگزین شود.</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class="wp-block-heading">چگونه کار می‌کنیم</h2><!-- /wp:heading --><!-- wp:paragraph --><p>فرایند کار را در چند گام کوتاه شرح دهید. تمرکز روی نتیجه‌ای باشد که بازدیدکننده دریافت می‌کند، نه اصطلاحات داخلی.</p><!-- /wp:paragraph -->',
			'contact_content' => '<!-- wp:paragraph --><p>از اطلاعات تماس این صفحه استفاده کنید یا فرم ارتباط دلخواه خود را به آن اضافه کنید. ایمیل نمونه در تنظیمات Webiro Core قرار دارد و پیش از راه‌اندازی باید جایگزین شود.</p><!-- /wp:paragraph -->',
			'terms_content' => '<!-- wp:paragraph --><p>شرایط فروشگاه، سیاست بازگشت و جزئیات حریم خصوصی را پیش از راه‌اندازی در اینجا بنویسید. این متن نمونه مشاورهٔ حقوقی نیست.</p><!-- /wp:paragraph -->',
		)
		: array(
			'home'    => 'Home',
			'blog'    => 'Blog',
			'about'   => 'About Us',
			'contact' => 'Contact Us',
			'privacy' => 'Privacy Policy',
			'shop'    => 'Shop',
			'cart'    => 'Cart',
			'checkout' => 'Checkout',
			'account' => 'My Account',
			'terms'   => 'Terms and conditions',
			'about_content' => '<!-- wp:heading --><h2 class="wp-block-heading">Who we are</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Use this section to introduce the team, the reason the business exists and the experience behind it. Replace this placeholder with verified project content before launch.</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class="wp-block-heading">How we work</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Describe the process in a few short steps. Keep the focus on what the visitor gets, not on internal jargon.</p><!-- /wp:paragraph -->',
			'contact_content' => '<!-- wp:paragraph --><p>Use the details below or add your preferred contact form to this page. Replace the placeholder email in Webiro Core or with the contact details filter before launch.</p><!-- /wp:paragraph -->',
			'terms_content' => '<!-- wp:paragraph --><p>Add the store terms, returns policy and privacy details here before launch. This placeholder is not legal advice.</p><!-- /wp:paragraph -->',
		);

	$home_id    = webiro_theme_seed_page( 'home', $copy['home'] );
	$about_id   = webiro_theme_seed_page( 'about-us', $copy['about'], $copy['about_content'] );
	$contact_id = webiro_theme_seed_page( 'contact-us', $copy['contact'], $copy['contact_content'] );
	$blog_id    = webiro_theme_seed_page( 'blog', $copy['blog'] );

	// WordPress core pre-creates a draft "Privacy Policy" page on install.
	// When it is still that untouched default, localise and publish it like
	// the rest of the seeded set instead of leaving the core placeholder.
	$privacy_existing = webiro_theme_seed_find_page( 'privacy-policy' );
	if ( $privacy_existing
		&& 'draft' === $privacy_existing->post_status
		&& in_array( $privacy_existing->post_title, array( 'Privacy Policy', 'حریم خصوصی' ), true )
	) {
		wp_update_post(
			array(
				'ID'          => $privacy_existing->ID,
				'post_title'  => $copy['privacy'],
				'post_status' => 'publish',
			)
		);
	} else {
		webiro_theme_seed_page( 'privacy-policy', $copy['privacy'] );
	}

	if ( $home_id > 0 && ! get_option( 'page_on_front' ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $home_id );
	}
	if ( $blog_id > 0 && ! get_option( 'page_for_posts' ) ) {
		update_option( 'page_for_posts', $blog_id );
	}

	if ( class_exists( 'WooCommerce' ) ) {
		webiro_theme_seed_wc_page( 'shop', $copy['shop'], '', 'woocommerce_shop_page_id' );
		webiro_theme_seed_wc_page( 'cart', $copy['cart'], '[woocommerce_cart]', 'woocommerce_cart_page_id' );
		webiro_theme_seed_wc_page( 'checkout', $copy['checkout'], '[woocommerce_checkout]', 'woocommerce_checkout_page_id' );
		webiro_theme_seed_wc_page( 'my-account', $copy['account'], '[woocommerce_my_account]', 'woocommerce_myaccount_page_id' );
		$terms_id = webiro_theme_seed_page( 'terms-and-conditions', $copy['terms'], $copy['terms_content'] );
		if ( $terms_id > 0 && ! get_option( 'woocommerce_terms_page_id' ) ) {
			update_option( 'woocommerce_terms_page_id', $terms_id );
		}
	}
}

/**
 * Seed default pages when this theme is activated.
 *
 * @param string $old_stylesheet Previous theme slug.
 * @param string $new_stylesheet New theme slug.
 * @return void
 */
function webiro_theme_seed_on_activation( $old_stylesheet, $new_stylesheet ) {
	if ( get_stylesheet() !== $new_stylesheet ) {
		return;
	}

	webiro_theme_seed_default_pages();
}
add_action( 'after_switch_theme', 'webiro_theme_seed_on_activation', 10, 2 );
