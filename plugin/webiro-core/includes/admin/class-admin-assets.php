<?php
/**
 * Scoped admin and login asset loading.
 *
 * Assets are enqueued only on Webiro screens (or the login page) so third-party
 * admin interfaces are never restyled.
 *
 * @package Webiro_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Admin/login assets module.
 */
final class Webiro_Core_Admin_Assets {

	/**
	 * Singleton instance.
	 *
	 * @var Webiro_Core_Admin_Assets|null
	 */
	private static $instance = null;

	/**
	 * Get singleton.
	 *
	 * @return Webiro_Core_Admin_Assets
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
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );
		add_action( 'login_enqueue_scripts', array( $this, 'enqueue_login_assets' ) );
	}

	/**
	 * Cache-busting version for a plugin asset.
	 *
	 * @param string $relative Relative path under the plugin directory.
	 * @return string
	 */
	private function asset_version( $relative ) {
		$file = WEBIRO_CORE_DIR . ltrim( $relative, '/' );
		return is_readable( $file ) ? (string) filemtime( $file ) : WEBIRO_CORE_VERSION;
	}

	/**
	 * Enqueue assets on Webiro admin screens.
	 *
	 * @param string $hook_suffix Current admin page hook.
	 * @return void
	 */
	public function enqueue_admin_assets( $hook_suffix ) {
		$is_dashboard = ( 'toplevel_page_' . Webiro_Core_Admin_Menu::MENU_SLUG === $hook_suffix );
		$is_settings  = Webiro_Core_Admin_Menu::is_settings_screen( $hook_suffix );

		if ( ! $is_dashboard && ! $is_settings ) {
			return;
		}

		wp_enqueue_style(
			'webiro-dashboard',
			WEBIRO_CORE_URL . 'admin/assets/css/dashboard.css',
			array(),
			$this->asset_version( 'admin/assets/css/dashboard.css' )
		);

		wp_enqueue_script(
			'webiro-dashboard',
			WEBIRO_CORE_URL . 'admin/assets/js/dashboard.js',
			array(),
			$this->asset_version( 'admin/assets/js/dashboard.js' ),
			true
		);

		$custom_css = (string) webiro_core_get_option( 'custom_admin_css', '' );
		if ( '' !== trim( $custom_css ) ) {
			wp_add_inline_style( 'webiro-dashboard', $custom_css );
		}

		if ( $is_settings ) {
			wp_enqueue_media();
		}

		$code_editor_settings = false;
		if ( $is_settings ) {
			$code_editor_settings = wp_enqueue_code_editor( array( 'type' => 'text/css' ) );
		}

		$branding = webiro_core_get_branding();

		wp_localize_script(
			'webiro-dashboard',
			'webiroCore',
			array(
				'version' => WEBIRO_CORE_VERSION,
				'brand'   => array(
					'name'  => $branding['brand_name'],
					'color' => $branding['primary_color'],
				),
				'i18n'    => array(
					'chooseImage' => __( 'Choose image', 'webiro-core' ),
					'useImage'    => __( 'Use this image', 'webiro-core' ),
					'chooseFont'  => __( 'Select font file', 'webiro-core' ),
					'useFont'     => __( 'Use this font', 'webiro-core' ),
					'copied'      => __( 'Copied to clipboard.', 'webiro-core' ),
					'copyFailed'  => __( 'Copy failed. Select the text manually.', 'webiro-core' ),
				),
				'codeEditor' => $code_editor_settings,
			)
		);
	}

	/**
	 * Enqueue login assets on wp-login.php and the branded login template.
	 *
	 * @return void
	 */
	public function enqueue_login_assets() {
		wp_enqueue_style(
			'webiro-login',
			WEBIRO_CORE_URL . 'admin/assets/css/login.css',
			array(),
			$this->asset_version( 'admin/assets/css/login.css' )
		);

		wp_enqueue_script(
			'webiro-login',
			WEBIRO_CORE_URL . 'admin/assets/js/login.js',
			array(),
			$this->asset_version( 'admin/assets/js/login.js' ),
			true
		);

		wp_add_inline_style( 'webiro-login', Webiro_Core_Branding::instance()->get_css_vars( false ) );

		$custom_css = (string) webiro_core_get_option( 'custom_login_css', '' );
		if ( '' !== trim( $custom_css ) ) {
			wp_add_inline_style( 'webiro-login', $custom_css );
		}

		wp_localize_script(
			'webiro-login',
			'webiroLogin',
			array(
				'showPassword' => __( 'Show password', 'webiro-core' ),
				'hidePassword' => __( 'Hide password', 'webiro-core' ),
			)
		);
	}
}
