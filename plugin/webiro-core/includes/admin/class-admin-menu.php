<?php
/**
 * Webiro admin menu and page routing.
 *
 * @package Webiro_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Admin menu module.
 */
final class Webiro_Core_Admin_Menu {

	/**
	 * Top-level menu slug.
	 */
	public const MENU_SLUG = 'webiro';

	/**
	 * Settings page slug.
	 */
	public const SETTINGS_SLUG = 'webiro-settings';

	/**
	 * Singleton instance.
	 *
	 * @var Webiro_Core_Admin_Menu|null
	 */
	private static $instance = null;

	/**
	 * Get singleton.
	 *
	 * @return Webiro_Core_Admin_Menu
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
		add_action( 'admin_menu', array( $this, 'register_menu' ) );
		add_action( 'admin_init', array( $this, 'redirect_dashboard' ) );
		add_filter( 'admin_body_class', array( $this, 'admin_body_class' ) );
	}

	/**
	 * Register the top-level Webiro menu and its pages.
	 *
	 * @return void
	 */
	public function register_menu() {
		add_menu_page(
			__( 'Webiro', 'webiro-core' ),
			__( 'Webiro', 'webiro-core' ),
			WEBIRO_CORE_CAPABILITY,
			self::MENU_SLUG,
			array( $this, 'render_dashboard' ),
			WEBIRO_CORE_URL . 'admin/assets/images/webiro-icon.svg',
			3
		);

		add_submenu_page(
			self::MENU_SLUG,
			__( 'Webiro Dashboard', 'webiro-core' ),
			__( 'Dashboard', 'webiro-core' ),
			WEBIRO_CORE_CAPABILITY,
			self::MENU_SLUG,
			array( $this, 'render_dashboard' )
		);

		add_submenu_page(
			self::MENU_SLUG,
			__( 'Webiro Settings', 'webiro-core' ),
			__( 'Settings', 'webiro-core' ),
			WEBIRO_CORE_CAPABILITY,
			self::SETTINGS_SLUG,
			array( $this, 'render_settings' )
		);
	}

	/**
	 * Land Webiro-capable users on the Webiro dashboard instead of the
	 * default WordPress dashboard. Users without the Webiro capability
	 * (contributors, customers, …) keep the stock dashboard untouched.
	 * The Webiro dashboard is the customization surface for a fuller
	 * redesign later.
	 *
	 * @return void
	 */
	public function redirect_dashboard() {
		global $pagenow;

		if ( 'index.php' !== $pagenow || ! current_user_can( WEBIRO_CORE_CAPABILITY ) ) {
			return;
		}
		if ( ( defined( 'WP_DOING_AJAX' ) && WP_DOING_AJAX ) || ( defined( 'DOING_CRON' ) && DOING_CRON ) ) {
			return;
		}

		wp_safe_redirect( admin_url( 'admin.php?page=' . self::MENU_SLUG ) );
		exit;
	}

	/**
	 * Render the dashboard page.
	 *
	 * @return void
	 */
	public function render_dashboard() {
		if ( ! current_user_can( WEBIRO_CORE_CAPABILITY ) ) {
			wp_die( esc_html__( 'You do not have permission to access this page.', 'webiro-core' ) );
		}

		require WEBIRO_CORE_DIR . 'admin/pages/dashboard.php';
	}

	/**
	 * Render the settings page.
	 *
	 * @return void
	 */
	public function render_settings() {
		if ( ! current_user_can( WEBIRO_CORE_CAPABILITY ) ) {
			wp_die( esc_html__( 'You do not have permission to access this page.', 'webiro-core' ) );
		}

		require WEBIRO_CORE_DIR . 'admin/pages/settings.php';
	}

	/**
	 * Whether a hook suffix / screen id belongs to the Webiro settings page.
	 *
	 * WordPress builds submenu hook suffixes from the translated parent menu
	 * title when it differs from the slug (e.g. «وبیرو» on fa_IR sites), so an
	 * exact `webiro_page_webiro-settings` comparison misses localized sites.
	 * Match the suffix tail instead, which is stable across locales.
	 *
	 * @param string $hook_suffix Hook suffix or screen id.
	 * @return bool
	 */
	public static function is_settings_screen( $hook_suffix ) {
		return is_string( $hook_suffix )
			&& '' !== $hook_suffix
			&& str_ends_with( $hook_suffix, '_page_' . self::SETTINGS_SLUG );
	}

	/**
	 * Add a scoping class on Webiro admin screens only.
	 *
	 * @param string $classes Existing body classes.
	 * @return string
	 */
	public function admin_body_class( $classes ) {
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;

		if ( $screen && ( 'toplevel_page_' . self::MENU_SLUG === $screen->id || self::is_settings_screen( $screen->id ) ) ) {
			$classes .= ' webiro-admin-page';
		}

		return $classes;
	}
}
