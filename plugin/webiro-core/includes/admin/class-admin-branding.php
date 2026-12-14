<?php
/**
 * Admin and login branding output.
 *
 * @package Webiro_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Admin branding module.
 */
final class Webiro_Core_Admin_Branding {

	/**
	 * Singleton instance.
	 *
	 * @var Webiro_Core_Admin_Branding|null
	 */
	private static $instance = null;

	/**
	 * Get singleton.
	 *
	 * @return Webiro_Core_Admin_Branding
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
		add_filter( 'admin_footer_text', array( $this, 'admin_footer_text' ) );
		add_filter( 'login_headerurl', array( $this, 'login_header_url' ) );
		add_filter( 'login_headertext', array( $this, 'login_header_text' ) );
		add_filter( 'login_body_class', array( $this, 'login_body_class' ) );
		add_action( 'login_head', array( $this, 'print_login_fallback_css' ), 20 );
		add_action( 'login_footer', array( $this, 'print_login_fallback_credit' ) );
	}

	/**
	 * Replace the admin footer credit with the configurable attribution.
	 *
	 * @param string $text Default footer text.
	 * @return string
	 */
	public function admin_footer_text( $text ) {
		$credit = webiro_core_get_credit_html();

		if ( '' === $credit ) {
			return $text;
		}

		return '<span class="webiro-admin-credit">' . $credit . '</span>';
	}

	/**
	 * Login logo link points to the site home.
	 *
	 * @param string $url Default URL.
	 * @return string
	 */
	public function login_header_url( $url ) {
		return home_url( '/' );
	}

	/**
	 * Login logo text uses the brand name.
	 *
	 * @param string $text Default text.
	 * @return string
	 */
	public function login_header_text( $text ) {
		$name = webiro_core_get_brand_name();
		return '' !== $name ? $name : $text;
	}

	/**
	 * Mark the default wp-login.php form for fallback styling.
	 *
	 * @param string[] $classes Body classes.
	 * @return string[]
	 */
	public function login_body_class( $classes ) {
		$classes[] = 'webiro-login-fallback';
		return $classes;
	}

	/**
	 * Optional CSS for the wp-login.php fallback view.
	 *
	 * The branded /wb-admin route has its own self-contained template and does
	 * not need this. Styling the fallback keeps password reset pages consistent.
	 *
	 * @return void
	 */
	public function print_login_fallback_css() {
		if ( ! empty( $GLOBALS['webiro_core_custom_login_template'] ) ) {
			return;
		}

		$branding = Webiro_Core_Branding::instance();
		$logo     = $branding->get_login_logo();
		$css      = $branding->get_css_vars( false );
		$css     .= 'body.login{background-color:var(--wb-color-login-bg);background-image:radial-gradient(circle at 20% 20%, color-mix(in srgb, var(--wb-color-accent) 28%, transparent), transparent 45%),radial-gradient(circle at 80% 80%, color-mix(in srgb, var(--wb-color-secondary) 55%, transparent), transparent 50%);}';
		$css     .= 'body.login #login h1 a{background-image:url("' . esc_url( $logo ) . '");background-size:contain;background-position:center;background-repeat:no-repeat;width:240px;height:72px;}';
		$css     .= 'body.login #loginform,body.login #lostpasswordform,body.login #resetpassform{background:rgba(255,255,255,.9);border-radius:16px;border:1px solid rgba(255,255,255,.35);box-shadow:0 24px 60px rgba(2,8,23,.35);backdrop-filter:blur(18px);}';
		$css     .= 'body.login #backtoblog a,body.login #nav a{color:#e2e8f0;}';

		printf( '<style id="webiro-login-fallback-css">%s</style>' . "\n", $css ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- sanitized CSS.
	}

	/**
	 * Print attribution on the wp-login.php fallback pages only.
	 *
	 * @return void
	 */
	public function print_login_fallback_credit() {
		if ( ! empty( $GLOBALS['webiro_core_custom_login_template'] ) ) {
			return;
		}

		$credit = webiro_core_get_credit_html();
		if ( '' === $credit ) {
			return;
		}

		echo '<p class="webiro-login-credit" style="text-align:center;margin-top:16px;color:#cbd5e1;font-size:12px">' . wp_kses_post( $credit ) . '</p>';
	}
}
