<?php
/**
 * Branded login experience.
 *
 * Design decisions:
 * - The branded route is a front door, not a replacement for WordPress
 *   authentication. The form posts to wp-login.php, so core cookies, nonces,
 *   password reset, rate limiting and 2FA plugins keep working.
 * - wp-login.php remains publicly reachable for emergency access, password
 *   reset and security plugins. It is never removed or renamed.
 * - `login_url` is filtered so unauthenticated wp-admin requests land on the
 *   branded page without touching auth_redirect() internals.
 * - Define WEBIRO_DISABLE_CUSTOM_LOGIN in wp-config.php to bypass the route.
 *
 * @package Webiro_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Login module.
 */
final class Webiro_Core_Login {

	/**
	 * Singleton instance.
	 *
	 * @var Webiro_Core_Login|null
	 */
	private static $instance = null;

	/**
	 * Get singleton.
	 *
	 * @return Webiro_Core_Login
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Register hooks.
	 *
	 * @return void
	 */
	public function init() {
		add_action( 'init', array( $this, 'add_rewrite_rule' ) );
		add_filter( 'query_vars', array( $this, 'query_vars' ) );
		add_action( 'template_redirect', array( $this, 'maybe_render_login' ), 1 );
		add_filter( 'login_url', array( $this, 'filter_login_url' ), 10, 3 );
		add_action( 'login_form', array( $this, 'render_hidden_marker' ) );
		add_action( 'wp_login_failed', array( $this, 'redirect_failed_login' ), 10, 2 );
		add_action( 'update_option_' . WEBIRO_CORE_OPTION, array( $this, 'on_settings_update' ), 10, 2 );
	}

	/**
	 * Whether the branded route is enabled.
	 *
	 * @return bool
	 */
	public function is_enabled() {
		if ( defined( 'WEBIRO_DISABLE_CUSTOM_LOGIN' ) && WEBIRO_DISABLE_CUSTOM_LOGIN ) {
			return false;
		}

		return (bool) apply_filters( 'webiro_core_custom_login_enabled', (bool) webiro_core_get_option( 'enable_custom_login', true ) );
	}

	/**
	 * Sanitized login slug.
	 *
	 * @return string
	 */
	public function get_slug() {
		$slug = sanitize_title( (string) webiro_core_get_option( 'login_slug', 'wb-admin' ) );

		if ( '' === $slug ) {
			$slug = 'wb-admin';
		}

		return (string) apply_filters( 'webiro_core_login_slug', $slug );
	}

	/**
	 * Build the custom login URL.
	 *
	 * @param string $redirect Optional post-login destination.
	 * @return string
	 */
	public function get_login_url( $redirect = '' ) {
		if ( ! $this->is_enabled() ) {
			return wp_login_url( $redirect );
		}

		if ( get_option( 'permalink_structure' ) ) {
			$url = home_url( '/' . $this->get_slug() . '/' );
		} else {
			$url = add_query_arg( 'webiro_login', '1', home_url( '/' ) );
		}

		if ( '' !== $redirect ) {
			$url = add_query_arg( 'redirect_to', $redirect, $url );
		}

		return apply_filters( 'webiro_core_login_url', $url, $redirect );
	}

	/**
	 * Register the rewrite rule for the branded route.
	 *
	 * @return void
	 */
	public function add_rewrite_rule() {
		if ( ! $this->is_enabled() ) {
			return;
		}

		add_rewrite_rule(
			'^' . preg_quote( $this->get_slug(), '/' ) . '/?$',
			'index.php?webiro_login=1',
			'top'
		);
	}

	/**
	 * Register the query var.
	 *
	 * @param string[] $vars Query vars.
	 * @return string[]
	 */
	public function query_vars( $vars ) {
		$vars[] = 'webiro_login';
		return $vars;
	}

	/**
	 * Activation: make the route resolve immediately.
	 *
	 * @return void
	 */
	public static function activate() {
		$login = self::instance();
		$login->add_rewrite_rule();
		flush_rewrite_rules();
	}

	/**
	 * Flush rules when the slug or enabled state changes.
	 *
	 * @param mixed $old Old option value.
	 * @param mixed $new New option value.
	 * @return void
	 */
	public function on_settings_update( $old, $new ) {
		$old = is_array( $old ) ? $old : array();
		$new = is_array( $new ) ? $new : array();

		$old_slug    = $old['login_slug'] ?? 'wb-admin';
		$new_slug    = $new['login_slug'] ?? 'wb-admin';
		$old_enabled = (bool) ( $old['enable_custom_login'] ?? true );
		$new_enabled = (bool) ( $new['enable_custom_login'] ?? true );

		if ( $old_slug !== $new_slug || $old_enabled !== $new_enabled ) {
			flush_rewrite_rules();
		}
	}

	/**
	 * Render the branded login template for the custom route.
	 *
	 * @return void
	 */
	public function maybe_render_login() {
		if ( '1' !== (string) get_query_var( 'webiro_login' ) ) {
			return;
		}

		if ( ! $this->is_enabled() ) {
			return;
		}

		nocache_headers();
		do_action( 'litespeed_control_set_nocache', 'Webiro branded login page' );

		if ( is_user_logged_in() ) {
			$target = $this->get_redirect_target();
			if ( $target === $this->get_login_url() ) {
				$target = admin_url();
			}
			wp_safe_redirect( $target );
			exit;
		}

		status_header( 200 );

		$GLOBALS['webiro_core_login_redirect'] = $this->get_redirect_target();

		include WEBIRO_CORE_DIR . 'admin/pages/login.php';
		exit;
	}

	/**
	 * Resolve a safe post-login redirect target.
	 *
	 * @return string
	 */
	public function get_redirect_target() {
		$requested = isset( $_GET['redirect_to'] ) ? wp_unslash( $_GET['redirect_to'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only redirect.
		$requested = is_string( $requested ) ? $requested : '';

		if ( '' === $requested ) {
			return admin_url();
		}

		return wp_validate_redirect( $requested, admin_url() );
	}

	/**
	 * Point WordPress login URLs at the branded route.
	 *
	 * @param string $login_url    Default login URL.
	 * @param string $redirect     Redirect destination.
	 * @param bool   $force_reauth Whether reauthentication is forced.
	 * @return string
	 */
	public function filter_login_url( $login_url, $redirect, $force_reauth ) {
		if ( ! $this->is_enabled() ) {
			return $login_url;
		}

		$url = $this->get_login_url( is_string( $redirect ) ? $redirect : '' );

		if ( $force_reauth ) {
			$url = add_query_arg( 'reauth', '1', $url );
		}

		return $url;
	}

	/**
	 * Mark our login form so failed submissions can return to the branded page.
	 *
	 * wp_login_form() fires the `login_form` action inside its <form>, which is
	 * why the marker only appears for forms rendered by the custom template.
	 *
	 * @return void
	 */
	public function render_hidden_marker() {
		if ( empty( $GLOBALS['webiro_core_rendering_login_form'] ) ) {
			return;
		}

		echo '<input type="hidden" name="webiro_login" value="1">';
	}

	/**
	 * Return failed logins to the branded page with an error message.
	 *
	 * XML-RPC and REST authentication never receive this redirect.
	 *
	 * @param string  $username Submitted username.
	 * @param WP_Error $error    Authentication error.
	 * @return void
	 */
	public function redirect_failed_login( $username, $error ) {
		if ( empty( $_POST['webiro_login'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing -- login form marker.
			return;
		}

		if ( defined( 'XMLRPC_REQUEST' ) && XMLRPC_REQUEST ) {
			return;
		}
		if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
			return;
		}

		/*
		 * Only redirect for core credential errors. Two-factor and security
		 * plugins may fire wp_login_failed with their own codes; those flows
		 * must continue on their own screens.
		 */
		$code = $error instanceof WP_Error ? (string) $error->get_error_code() : '';
		$core_errors = array( 'invalid_username', 'invalid_email', 'incorrect_password', 'empty_username', 'empty_password', 'invalidcombo' );

		if ( ! in_array( $code, $core_errors, true ) ) {
			return;
		}

		$url = add_query_arg( 'login', 'failed', $this->get_login_url() );
		wp_safe_redirect( $url );
		exit;
	}

	/**
	 * Human-readable message for the current login error.
	 *
	 * @return string
	 */
	public function get_error_message() {
		$state = isset( $_GET['login'] ) ? sanitize_key( wp_unslash( $_GET['login'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display only.

		if ( 'failed' === $state ) {
			return __( 'The username or password is incorrect. Please try again.', 'webiro-core' );
		}

		if ( 'empty' === $state ) {
			return __( 'Enter your username or email and password.', 'webiro-core' );
		}

		return '';
	}
}
