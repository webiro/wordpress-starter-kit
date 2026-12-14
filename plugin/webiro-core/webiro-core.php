<?php
/**
 * Plugin Name:       Webiro Core
 * Plugin URI:        https://webiro.ir
 * Description:       Shared Webiro functionality: admin dashboard, extensible settings, branding, custom login, roles and system diagnostics. Theme-independent.
 * Version:           1.2.0
 * Requires at least: 6.5
 * Requires PHP:      8.1
 * Author:            Webiro
 * Author URI:        https://webiro.ir
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       webiro-core
 * Domain Path:       /languages
 *
 * @package Webiro_Core
 */

defined( 'ABSPATH' ) || exit;

define( 'WEBIRO_CORE_VERSION', '1.2.0' );
define( 'WEBIRO_CORE_FILE', __FILE__ );
define( 'WEBIRO_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'WEBIRO_CORE_URL', plugin_dir_url( __FILE__ ) );
define( 'WEBIRO_CORE_BASENAME', plugin_basename( __FILE__ ) );
define( 'WEBIRO_CORE_OPTION', 'webiro_core_settings' );
define( 'WEBIRO_CORE_SETTINGS_GROUP', 'webiro_core_settings_group' );
define( 'WEBIRO_CORE_ROLE', 'webiro_site_manager' );
define( 'WEBIRO_CORE_CAPABILITY', 'manage_webiro' );

/*
 * Explicit file list (no dynamic includes). Keep the load order in mind:
 * functions are loaded first because every module relies on the public API.
 */
$webiro_core_includes = array(
	'includes/functions.php',
	'includes/settings/class-settings.php',
	'includes/branding/class-branding.php',
	'includes/roles/class-roles.php',
	'includes/users/class-permanent-admin.php',
	'includes/login/class-login.php',
	'includes/system/class-system-status.php',
	'includes/admin/class-admin-menu.php',
	'includes/admin/class-admin-assets.php',
	'includes/admin/class-admin-branding.php',
	'includes/compatibility/class-litespeed.php',
	'includes/integrations/class-woocommerce.php',
	'includes/comingsoon/class-coming-soon.php',
);

foreach ( $webiro_core_includes as $webiro_core_include ) {
	require_once WEBIRO_CORE_DIR . $webiro_core_include;
}
unset( $webiro_core_includes, $webiro_core_include );

/**
 * Boot the plugin after all plugins are loaded so integrations can be detected.
 *
 * @return void
 */
function webiro_core_bootstrap() {
	load_plugin_textdomain( 'webiro-core', false, dirname( WEBIRO_CORE_BASENAME ) . '/languages' );

	Webiro_Core_Settings::instance()->init();
	Webiro_Core_Branding::instance()->init();
	Webiro_Core_Roles::instance()->init();
	Webiro_Core_Permanent_Admin::instance()->init();
	Webiro_Core_Login::instance()->init();
	Webiro_Core_Admin_Menu::instance()->init();
	Webiro_Core_Admin_Assets::instance()->init();
	Webiro_Core_Admin_Branding::instance()->init();
	Webiro_Core_LiteSpeed::instance()->init();
	Webiro_Core_WooCommerce::instance()->init();
	Webiro_Core_Coming_Soon::instance()->init();

	/**
	 * Fires once Webiro Core and all its modules are ready.
	 *
	 * Companion plugins can register settings on `webiro_core_register_settings`
	 * and use this action for late integrations.
	 *
	 * @param Webiro_Core_Settings $settings Settings registry instance.
	 */
	do_action( 'webiro_core_loaded', Webiro_Core_Settings::instance() );
}
add_action( 'plugins_loaded', 'webiro_core_bootstrap', 10 );

/**
 * Activation: install capabilities, guarantee the permanent agency
 * administrator, and flush the login rewrite rule.
 *
 * @return void
 */
function webiro_core_activate() {
	Webiro_Core_Roles::activate();
	Webiro_Core_Permanent_Admin::instance()->ensure();
	Webiro_Core_Login::activate();
	do_action( 'webiro_core_activated' );
}
register_activation_hook( __FILE__, 'webiro_core_activate' );

/**
 * Deactivation: flush rewrite rules so /wb-admin stops resolving.
 *
 * Settings and roles are intentionally preserved; see uninstall.php.
 *
 * @return void
 */
function webiro_core_deactivate() {
	flush_rewrite_rules();
	do_action( 'webiro_core_deactivated' );
}
register_deactivation_hook( __FILE__, 'webiro_core_deactivate' );

/**
 * Add a settings shortcut to the Plugins screen.
 *
 * @param string[] $links Existing action links.
 * @return string[]
 */
function webiro_core_plugin_action_links( $links ) {
	if ( current_user_can( WEBIRO_CORE_CAPABILITY ) ) {
		$settings = sprintf(
			'<a href="%s">%s</a>',
			esc_url( admin_url( 'admin.php?page=webiro-settings' ) ),
			esc_html__( 'Settings', 'webiro-core' )
		);
		array_unshift( $links, $settings );
	}

	return $links;
}
add_filter( 'plugin_action_links_' . WEBIRO_CORE_BASENAME, 'webiro_core_plugin_action_links' );
