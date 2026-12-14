<?php
/**
 * Uninstall routine.
 *
 * Runs only when the plugin is deleted from the Plugins screen. Deactivation
 * never removes settings or roles.
 *
 * The site manager role is removed only when no user is assigned to it, so
 * deleting the plugin cannot silently strip capabilities from client accounts.
 *
 * @package Webiro_Core
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'webiro_core_settings' );
delete_option( 'webiro_core_role_version' );

$webiro_admin_role = get_role( 'administrator' );
if ( $webiro_admin_role ) {
	$webiro_admin_role->remove_cap( 'manage_webiro' );
}

$webiro_site_managers = get_users(
	array(
		'role'   => 'webiro_site_manager',
		'number' => 1,
		'fields' => 'ID',
	)
);

if ( empty( $webiro_site_managers ) ) {
	remove_role( 'webiro_site_manager' );
}

// Multisite: clean the same options on each site.
if ( is_multisite() ) {
	$webiro_sites = get_sites( array( 'fields' => 'ids', 'number' => 0 ) );
	foreach ( $webiro_sites as $webiro_site_id ) {
		switch_to_blog( (int) $webiro_site_id );
		delete_option( 'webiro_core_settings' );
		delete_option( 'webiro_core_role_version' );
		restore_current_blog();
	}
}

unset( $webiro_admin_role, $webiro_site_managers, $webiro_sites, $webiro_site_id );
