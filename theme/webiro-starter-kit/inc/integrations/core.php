<?php
/**
 * Integration with the Webiro Core plugin (optional companion).
 *
 * The theme must work identically when Webiro Core is not installed, so every
 * call into the plugin is guarded with function_exists()/defined() checks.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether Webiro Core is active.
 *
 * @return bool
 */
function webiro_theme_has_core() {
	return defined( 'WEBIRO_CORE_VERSION' ) && function_exists( 'webiro_core_get_branding' );
}

/**
 * Expose the effective theme configuration to frontend JavaScript.
 *
 * The plugin owns branding values; the theme only forwards them as a small
 * read-only configuration object (`window.webiroTheme`).
 *
 * @param array<string, mixed> $data Localized data.
 * @return array<string, mixed>
 */
function webiro_theme_localize_branding( $data ) {
	if ( ! is_array( $data ) ) {
		$data = array();
	}

	$branding = webiro_theme_get_branding();

	$data['brand'] = array(
		'name'       => (string) $branding['brand_name'],
		'primary'    => (string) $branding['primary_color'],
		'secondary'  => (string) $branding['secondary_color'],
		'accent'     => (string) $branding['accent_color'],
		'fontBody'   => (string) $branding['font_body'],
		'fontHeading' => (string) $branding['font_heading'],
	);
	$data['hasCore'] = webiro_theme_has_core();

	return $data;
}
add_filter( 'webiro_theme_localized_data', 'webiro_theme_localize_branding' );
