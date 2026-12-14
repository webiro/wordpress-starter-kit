<?php
/**
 * Multilingual compatibility.
 *
 * Supports WPML, Polylang and core WordPress multilingual features without
 * requiring any specific plugin. The theme uses core translation functions and
 * the `webiro-starter-kit` text domain everywhere.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

/**
 * Detect the active multilingual plugin, if any.
 *
 * @return string wpml, polylang or an empty string.
 */
function webiro_theme_multilingual_plugin() {
	if ( defined( 'ICL_SITEPRESS_VERSION' ) || function_exists( 'icl_object_id' ) ) {
		return 'wpml';
	}
	if ( function_exists( 'pll_current_language' ) ) {
		return 'polylang';
	}

	return '';
}

/**
 * Tell WPML that theme strings are ready for translation via .mo/.po files.
 *
 * WPML and Polylang automatically pick up gettext calls with the theme text
 * domain, so no additional registration is required.
 *
 * @return void
 */
function webiro_theme_register_multilingual_strings() {
	do_action( 'webiro_theme_multilingual_ready', webiro_theme_multilingual_plugin() );
}
add_action( 'after_setup_theme', 'webiro_theme_register_multilingual_strings', 20 );
