<?php
/**
 * Coming Soon mode.
 *
 * When enabled in settings, logged-out visitors are served the theme's
 * Coming Soon landing page with a 503 status instead of the site.
 * Logged-in users, wp-admin, wp-login.php, the Plugins screen, WP-CLI,
 * cron and REST requests are never intercepted.
 *
 * @package Webiro_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Coming Soon module.
 */
final class Webiro_Core_Coming_Soon {

	/**
	 * Singleton instance.
	 *
	 * @var Webiro_Core_Coming_Soon|null
	 */
	private static $instance = null;

	/**
	 * Get singleton.
	 *
	 * @return Webiro_Core_Coming_Soon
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
		add_action( 'template_redirect', array( $this, 'maybe_render' ), 1 );
	}

	/**
	 * Whether Coming Soon mode is active for the current visitor.
	 *
	 * @return bool
	 */
	public static function is_active_for_visitor() {
		if ( ! (bool) webiro_core_get_option( 'coming_soon_enabled', false ) ) {
			return false;
		}
		if ( is_admin() || ( defined( 'WP_CLI' ) && WP_CLI ) || ( defined( 'DOING_CRON' ) && DOING_CRON ) || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
			return false;
		}
		$pagenow = isset( $GLOBALS['pagenow'] ) ? (string) $GLOBALS['pagenow'] : '';
		if ( 'wp-login.php' === $pagenow || 'plugins.php' === $pagenow ) {
			return false;
		}
		if ( is_user_logged_in() ) {
			return false;
		}
		return true;
	}

	/**
	 * Serve the Coming Soon landing page to guests.
	 *
	 * @return void
	 */
	public function maybe_render() {
		if ( ! self::is_active_for_visitor() ) {
			return;
		}

		status_header( 503 );
		nocache_headers();

		$template = locate_template( 'template-parts/ui/coming-soon.php' );
		if ( $template ) {
			include $template;
		} else {
			// Minimal fallback if the active theme has no landing template.
			$title = (string) webiro_core_get_option( 'coming_soon_title', __( 'Coming Soon', 'webiro-core' ) );
			printf(
				'<!doctype html><html %s><head><meta charset="%s"><meta name="viewport" content="width=device-width, initial-scale=1"><title>%s</title></head><body style="font-family:system-ui;text-align:center;padding:4rem 1rem"><h1>%s</h1><p>%s</p></body></html>',
				get_language_attributes(),
				esc_attr( get_bloginfo( 'charset' ) ),
				esc_html( $title ),
				esc_html( $title ),
				esc_html( (string) webiro_core_get_option( 'coming_soon_message', '' ) )
			);
		}
		exit;
	}
}
