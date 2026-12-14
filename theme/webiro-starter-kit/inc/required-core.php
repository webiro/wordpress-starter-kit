<?php
/**
 * Required-plugin gate.
 *
 * Webiro Starter Kit sites are operated with Webiro Core active. When the
 * plugin is missing or deactivated the site halts with a clear error instead
 * of rendering a half-configured frontend. Recovery paths stay reachable:
 * the Plugins screen (to activate Webiro Core), wp-login.php, WP-CLI, cron
 * and REST requests — so the site can always be repaired from wp-admin.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether the current request is a recovery path that must never be blocked.
 *
 * @return bool
 */
function webiro_theme_is_recovery_request() {
	if ( defined( 'WP_CLI' ) && WP_CLI ) {
		return true;
	}
	if ( defined( 'DOING_CRON' ) && DOING_CRON ) {
		return true;
	}
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		return true;
	}

	$pagenow = isset( $GLOBALS['pagenow'] ) ? (string) $GLOBALS['pagenow'] : '';
	if ( 'plugins.php' === $pagenow || 'wp-login.php' === $pagenow ) {
		return true;
	}

	$script = isset( $_SERVER['SCRIPT_NAME'] ) ? sanitize_text_field( wp_unslash( $_SERVER['SCRIPT_NAME'] ) ) : '';
	return 'plugins.php' === basename( $script ) || 'wp-login.php' === basename( $script );
}

/**
 * Halt the site when Webiro Core is not active.
 *
 * @return void
 */
function webiro_theme_require_core() {
	if ( webiro_theme_is_recovery_request() ) {
		return;
	}
	if ( defined( 'WEBIRO_CORE_VERSION' ) && function_exists( 'webiro_core_get_branding' ) ) {
		return;
	}

	$message = sprintf(
		'<p style="margin:0 0 1rem;font-size:1.125rem;line-height:1.8">%s</p><p style="margin:0;line-height:1.8">%s <a href="%s">%s</a></p>',
		esc_html__( 'This website requires the Webiro Core plugin to be active.', 'webiro-starter-kit' ),
		esc_html__( 'Please activate “Webiro Core” from the Plugins screen and reload.', 'webiro-starter-kit' ),
		esc_url( admin_url( 'plugins.php' ) ),
		esc_html__( 'Go to Plugins', 'webiro-starter-kit' )
	);

	wp_die(
		$message, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts above.
		esc_html__( 'Webiro Core required', 'webiro-starter-kit' ),
		array(
			'response'  => 503,
			'back_link' => false,
		)
	);
}
add_action( 'init', 'webiro_theme_require_core', 0 );
