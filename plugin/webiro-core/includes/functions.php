<?php
/**
 * Public API for Webiro Core.
 *
 * These functions are the stable integration surface for themes and companion
 * plugins. Keep them backward compatible; document deprecations.
 *
 * @package Webiro_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Read a single Webiro setting.
 *
 * @param string $key     Setting key.
 * @param mixed  $default Fallback when the key is missing.
 * @return mixed
 */
function webiro_core_get_option( $key, $default = null ) {
	return Webiro_Core_Settings::instance()->get_option( $key, $default );
}

/**
 * Read all Webiro settings (defaults merged with saved values).
 *
 * @return array<string, mixed>
 */
function webiro_core_get_settings() {
	return Webiro_Core_Settings::instance()->get_options();
}

/**
 * Resolved branding values (colors, fonts, logos, credit).
 *
 * @param string|null $key Optional single key.
 * @return mixed
 */
function webiro_core_get_branding( $key = null ) {
	return Webiro_Core_Branding::instance()->get( $key );
}

/**
 * Brand name used across admin, login and frontend configuration.
 *
 * @return string
 */
function webiro_core_get_brand_name() {
	return (string) webiro_core_get_branding( 'brand_name' );
}

/**
 * Custom login URL (falls back to wp-login.php when disabled).
 *
 * @param string $redirect Optional redirect destination after login.
 * @return string
 */
function webiro_core_login_url( $redirect = '' ) {
	return Webiro_Core_Login::instance()->get_login_url( $redirect );
}

/**
 * Whether the branded login route is enabled.
 *
 * @return bool
 */
function webiro_core_is_custom_login_enabled() {
	return Webiro_Core_Login::instance()->is_enabled();
}

/**
 * Copyright/attribution HTML used in the admin footer and login page.
 *
 * @return string
 */
function webiro_core_get_credit_html() {
	return Webiro_Core_Branding::instance()->get_credit_html();
}

/**
 * Update a single setting through the validated storage layer.
 *
 * Prefer the Settings screen for user input. This helper exists for
 * provisioning scripts and companion plugins. The value is sanitized using the
 * field's registered callback when one exists.
 *
 * @param string $key   Setting key.
 * @param mixed  $value New value.
 * @return bool
 */
function webiro_core_update_option( $key, $value ) {
	return Webiro_Core_Settings::instance()->update_option( $key, $value );
}
