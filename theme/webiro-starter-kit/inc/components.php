<?php
/**
 * Reusable PHP components.
 *
 * Components are small, presentation-only building blocks that echo escaped
 * markup. They are intentionally independent from page templates and block
 * patterns so the same design language works in classic PHP templates, section
 * parts and the block editor.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

/**
 * Load the component library.
 *
 * Add new component files here so they are available to theme templates,
 * child themes, section parts and project snippets.
 *
 * @return void
 */
function webiro_theme_load_components() {
	$components = array(
		'section-heading',
		'hero',
		'feature-card',
		'cta',
		'stats',
		'testimonial',
		'faq-item',
		'pricing-card',
		'logo-cloud',
		'contact-panel',
		'site-brand',
		'button',
		'badge',
		'alert',
		'tabs',
		'search-form',
		'newsletter-form',
		'author-profile',
		'empty-state',
		'modal',
		'dropdown',
		'category-filters',
		'price',
		'carousel',
	);

	foreach ( $components as $component ) {
		$path = WEBIRO_THEME_DIR . '/components/' . $component . '.php';
		if ( is_readable( $path ) ) {
			require_once $path;
		}
	}
}
webiro_theme_load_components();
