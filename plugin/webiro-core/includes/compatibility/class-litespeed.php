<?php
/**
 * LiteSpeed Cache integration.
 *
 * The plugin does not implement its own cache. It only asks LiteSpeed to purge
 * pages after Webiro settings change (so branding/CSS updates appear) and the
 * login module marks the branded login page as non-cacheable.
 *
 * @package Webiro_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * LiteSpeed compatibility module.
 */
final class Webiro_Core_LiteSpeed {

	/**
	 * Singleton instance.
	 *
	 * @var Webiro_Core_LiteSpeed|null
	 */
	private static $instance = null;

	/**
	 * Get singleton.
	 *
	 * @return Webiro_Core_LiteSpeed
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
		add_action( 'update_option_' . WEBIRO_CORE_OPTION, array( $this, 'purge_cache' ), 20 );
		add_action( 'add_option_' . WEBIRO_CORE_OPTION, array( $this, 'purge_cache' ), 20 );
	}

	/**
	 * Ask LiteSpeed Cache to purge all cached pages after settings changes.
	 *
	 * Uses LiteSpeed's documented action; other caching plugins ignore it.
	 *
	 * @return void
	 */
	public function purge_cache() {
		if ( defined( 'LSCWP_V' ) || defined( 'LITESPEED_ON' ) || class_exists( '\LiteSpeed\Core' ) ) {
			do_action( 'litespeed_purge_all' );
		}
	}
}
