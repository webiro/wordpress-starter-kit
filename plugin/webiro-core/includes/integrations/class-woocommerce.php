<?php
/**
 * WooCommerce integration.
 *
 * Webiro Core never processes payments or stores order data. Its WooCommerce
 * responsibilities are limited to:
 * - declaring compatibility with High-Performance Order Storage (HPOS),
 * - granting WooCommerce capabilities to the Webiro Site Manager role
 *   (handled in Webiro_Core_Roles),
 * - firing a hook companion plugins can use for store-specific features.
 *
 * @package Webiro_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * WooCommerce integration module.
 */
final class Webiro_Core_WooCommerce {

	/**
	 * Singleton instance.
	 *
	 * @var Webiro_Core_WooCommerce|null
	 */
	private static $instance = null;

	/**
	 * Get singleton.
	 *
	 * @return Webiro_Core_WooCommerce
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
		add_action( 'before_woocommerce_init', array( $this, 'declare_compatibility' ) );
		add_action( 'plugins_loaded', array( $this, 'maybe_fire_loaded_action' ), 20 );
	}

	/**
	 * Declare HPOS compatibility for the plugin itself.
	 *
	 * @return void
	 */
	public function declare_compatibility() {
		if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', WEBIRO_CORE_FILE, true );
		}
	}

	/**
	 * Fire an integration hook when WooCommerce is present.
	 *
	 * @return void
	 */
	public function maybe_fire_loaded_action() {
		if ( class_exists( 'WooCommerce' ) ) {
			/**
			 * Fires when both Webiro Core and WooCommerce are loaded.
			 */
			do_action( 'webiro_core_woocommerce_loaded' );
		}
	}
}
