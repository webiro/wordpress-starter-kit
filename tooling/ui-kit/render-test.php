<?php
/**
 * Dev-only render smoke test for the UI Kit (not packaged).
 * Run: npm run docker:wp -- eval-file wp-content/tooling/ui-kit/render-test.php
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	return;
}

$parts = array(
	'template-parts/headers/minimal'          => array(),
	'template-parts/headers/corporate'        => array( 'announcement' => 'اعلان نمونه' ),
	'template-parts/headers/editorial'        => array(),
	'template-parts/headers/shop'             => array(),
	'template-parts/headers/transparent'      => array(),
	'template-parts/footers/minimal'          => array( 'social' => array( 'اینستاگرام' => 'https://example.com' ) ),
	'template-parts/footers/corporate'        => array( 'tagline' => 'شرکت نمونه', 'contact_email' => 'info@example.com' ),
	'template-parts/footers/newsletter'       => array(),
	'template-parts/footers/editorial'        => array(),
	'template-parts/heroes/image'             => array( 'title' => 'عنوان هیرو', 'description' => 'توضیح هیرو' ),
	'template-parts/heroes/split'             => array( 'title' => 'عنوان هیرو', 'description' => 'توضیح هیرو' ),
	'template-parts/heroes/editorial'         => array( 'title' => 'عنوان هیرو' ),
	'template-parts/heroes/typography'        => array( 'title' => 'عنوان هیرو', 'badge' => 'جدید' ),
	'template-parts/heroes/promo'             => array( 'title' => 'پیشنهاد ویژه', 'primary_label' => 'خرید کنید', 'primary_url' => home_url( '/' ) ),
	'template-parts/cards/products/minimal'   => array( 'name' => 'محصول نمونه', 'url' => home_url( '/' ), 'price' => 100000, 'currency' => 'تومان' ),
	'template-parts/cards/products/discount'  => array( 'name' => 'محصول نمونه', 'url' => home_url( '/' ), 'price' => 80000, 'old_price' => 100000, 'currency' => 'تومان', 'status_label' => 'موجود' ),
	'template-parts/cards/products/editorial' => array( 'name' => 'محصول نمونه', 'url' => home_url( '/' ), 'price' => 100000, 'currency' => 'تومان' ),
	'template-parts/cards/products/horizontal' => array( 'name' => 'محصول نمونه', 'url' => home_url( '/' ), 'price' => 100000, 'currency' => 'تومان' ),
	'template-parts/cards/products/compact'   => array( 'name' => 'محصول نمونه', 'url' => home_url( '/' ), 'price' => 100000, 'old_price' => 120000, 'currency' => 'تومان' ),
	'template-parts/cards/articles/standard'  => array( 'title' => 'مقاله نمونه', 'url' => home_url( '/' ), 'excerpt' => 'خلاصه مقاله', 'author' => 'نویسنده', 'date' => '۱۴۰۴/۰۱/۰۱', 'category' => 'آموزش', 'read_time' => 4 ),
	'template-parts/cards/articles/editorial' => array( 'title' => 'مقاله نمونه', 'url' => home_url( '/' ), 'category' => 'آموزش' ),
	'template-parts/cards/articles/horizontal' => array( 'title' => 'مقاله نمونه', 'url' => home_url( '/' ), 'excerpt' => 'خلاصه' ),
	'template-parts/cards/articles/text-only' => array( 'title' => 'مقاله نمونه', 'url' => home_url( '/' ), 'excerpt' => 'خلاصه' ),
	'template-parts/cards/articles/featured'  => array( 'title' => 'مقاله نمونه', 'url' => home_url( '/' ), 'excerpt' => 'خلاصه', 'category' => 'آموزش' ),
	'template-parts/layouts/grid-2'           => array( 'items' => array( '<p>آیتم یک</p>', '<p>آیتم دو</p>' ) ),
	'template-parts/layouts/grid-3'           => array( 'items' => array( '<p>آیتم یک</p>' ) ),
	'template-parts/layouts/grid-4'           => array( 'items' => array( '<p>آیتم یک</p>' ) ),
	'template-parts/layouts/grid-asymmetric'  => array( 'items' => array( '<p>آیتم یک</p>' ) ),
	'template-parts/layouts/grid-featured'    => array( 'items' => array( '<p>آیتم یک</p>' ) ),
	'template-parts/layouts/masonry-editorial' => array( 'items' => array( '<p>آیتم یک</p>' ) ),
	'template-parts/layouts/masonry-gallery'  => array( 'items' => array( '<p>آیتم یک</p>' ) ),
	'template-parts/sections/faq-accordion'   => array( 'heading' => 'سوالات', 'items' => array( array( 'question' => 'سوال یک؟', 'answer' => 'جواب یک.' ) ) ),
	'template-parts/sections/faq-two-column'  => array( 'items' => array( array( 'question' => 'سوال یک؟', 'answer' => 'جواب یک.' ) ) ),
	'template-parts/sections/faq-bordered'    => array( 'items' => array( array( 'question' => 'سوال یک؟', 'answer' => 'جواب یک.' ) ) ),
	'template-parts/sections/faq-editorial'   => array( 'items' => array( array( 'question' => 'سوال یک؟', 'answer' => 'جواب یک.' ) ) ),
	'template-parts/ui/carousels/products'    => array( 'heading' => 'محصولات', 'items' => array( '<p>محصول یک</p>' ) ),
	'template-parts/ui/carousels/articles'    => array( 'heading' => 'مقالات', 'items' => array( '<p>مقاله یک</p>' ) ),
	'template-parts/ui/carousels/testimonials' => array( 'heading' => 'نظرات', 'items' => array( '<p>نظر یک</p>' ) ),
	'template-parts/ui/carousels/gallery'     => array( 'heading' => 'گالری', 'items' => array( '<p>عکس یک</p>' ) ),
);

$failures = 0;
foreach ( $parts as $slug => $part_args ) {
	ob_start();
	get_template_part( $slug, null, $part_args );
	$html = ob_get_clean();
	$bytes = strlen( (string) $html );
	WP_CLI::log( sprintf( '%s: %d bytes %s', $slug, $bytes, $bytes > 20 ? 'OK' : 'EMPTY' ) );
	if ( $bytes <= 20 ) {
		$failures++;
	}
}

// Render-function smoke checks.
ob_start();
webiro_component_button( array( 'label' => 'دکمه نمونه', 'url' => home_url( '/' ) ) );
webiro_component_badge( array( 'label' => 'برچسب' ) );
webiro_component_price( array( 'amount' => 19920000, 'old_amount' => 24900000, 'currency' => 'تومان' ) );
webiro_component_alert( array( 'type' => 'success', 'message' => 'انجام شد' ) );
webiro_component_tabs( array( 'tabs' => array( 'a' => array( 'label' => 'زبانه یک', 'content' => 'محتوا یک' ) ) ) );
webiro_component_search_form();
webiro_component_newsletter_form();
webiro_component_empty_state( array( 'title' => 'خالی است' ) );
webiro_component_modal( array( 'title' => 'عنوان مودال', 'content' => '<p>محتوای مودال</p>', 'trigger_label' => 'باز کردن' ) );
webiro_component_dropdown( array( 'label' => 'منو', 'items' => array( 'خانه' => home_url( '/' ) ) ) );
webiro_component_category_filters( array( 'all_label' => 'همه', 'all_url' => home_url( '/' ) ) );
$funcs_html = ob_get_clean();
WP_CLI::log( sprintf( 'component functions: %d bytes %s', strlen( (string) $funcs_html ), strlen( (string) $funcs_html ) > 100 ? 'OK' : 'EMPTY' ) );
if ( strlen( (string) $funcs_html ) <= 100 ) {
	$failures++;
}

if ( $failures > 0 ) {
	WP_CLI::error( sprintf( '%d UI Kit renders failed.', $failures ) );
}
WP_CLI::success( 'All UI Kit template parts and component functions rendered.' );
