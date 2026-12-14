<?php
/**
 * System status and diagnostics.
 *
 * Read-only checks used by the System tab and the dashboard snapshot. No
 * expensive queries and no external network requests.
 *
 * @package Webiro_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * System status service.
 */
final class Webiro_Core_System_Status {

	/**
	 * Collect the report as labelled sections.
	 *
	 * Each item is [label, value, status] where status is ok|warn|info.
	 *
	 * @return array<string, array<int, array{0: string, 1: string, 2: string}>>
	 */
	public static function collect() {
		$theme        = wp_get_theme();
		$parent       = $theme->parent();
		$theme_label  = $theme->get( 'Name' ) . ' ' . $theme->get( 'Version' );
		if ( $parent ) {
			$theme_label .= ' (parent: ' . $parent->get( 'Name' ) . ' ' . $parent->get( 'Version' ) . ')';
		}

		$active_plugins = (array) get_option( 'active_plugins', array() );
		$plugin_names   = array_map(
			static function ( $plugin ) {
				return basename( (string) $plugin, '.php' );
			},
			$active_plugins
		);

		$memory_limit = defined( 'WP_MEMORY_LIMIT' ) ? WP_MEMORY_LIMIT : ini_get( 'memory_limit' );

		$login_enabled = webiro_core_is_custom_login_enabled();
		$login_url     = webiro_core_login_url();

		$debug_on    = defined( 'WP_DEBUG' ) && WP_DEBUG;
		$file_edit   = ! defined( 'DISALLOW_FILE_EDIT' ) || ! DISALLOW_FILE_EDIT;
		$file_mods   = ! defined( 'DISALLOW_FILE_MODS' ) || ! DISALLOW_FILE_MODS;
		$is_https    = is_ssl();
		$has_debug_l = defined( 'WP_DEBUG_LOG' ) && WP_DEBUG_LOG;

		$woo_version = defined( 'WC_VERSION' ) ? WC_VERSION : '';
		$seo_plugin  = self::detect_seo_plugin();
		$multilingual = self::detect_multilingual_plugin();
		$litespeed   = defined( 'LSCWP_V' ) ? 'Active (' . LSCWP_V . ')' : '';

		$role_counts = count_users();
		$site_managers = isset( $role_counts['avail_roles'][ WEBIRO_CORE_ROLE ] ) ? (int) $role_counts['avail_roles'][ WEBIRO_CORE_ROLE ] : 0;

		$sections = array(
			__( 'Webiro', 'webiro-core' ) => array(
				array( __( 'Webiro Core', 'webiro-core' ), WEBIRO_CORE_VERSION, 'ok' ),
				array( __( 'Active theme', 'webiro-core' ), $theme_label, 'info' ),
				array( __( 'Branded login', 'webiro-core' ), $login_enabled ? __( 'Enabled', 'webiro-core' ) : __( 'Disabled (using wp-login.php)', 'webiro-core' ), $login_enabled ? 'ok' : 'info' ),
				array( __( 'Login URL', 'webiro-core' ), $login_url, 'info' ),
				array( __( 'Site Manager users', 'webiro-core' ), (string) $site_managers, $site_managers > 0 ? 'info' : 'info' ),
				array( __( 'Permalinks', 'webiro-core' ), get_option( 'permalink_structure' ) ? get_option( 'permalink_structure' ) : __( 'Plain (login uses ?webiro_login=1)', 'webiro-core' ), get_option( 'permalink_structure' ) ? 'ok' : 'warn' ),
			),
			__( 'WordPress & server', 'webiro-core' ) => array(
				array( __( 'WordPress', 'webiro-core' ), get_bloginfo( 'version' ), 'info' ),
				array( __( 'PHP', 'webiro-core' ), PHP_VERSION, version_compare( PHP_VERSION, '8.1', '>=' ) ? 'ok' : 'warn' ),
				array( __( 'Database', 'webiro-core' ), self::database_version(), 'info' ),
				array( __( 'Locale', 'webiro-core' ), get_locale(), 'info' ),
				array( __( 'Timezone', 'webiro-core' ), wp_timezone_string(), 'info' ),
				array( __( 'HTTPS', 'webiro-core' ), $is_https ? __( 'Enabled', 'webiro-core' ) : __( 'Disabled', 'webiro-core' ), $is_https ? 'ok' : 'warn' ),
				array( __( 'Environment', 'webiro-core' ), function_exists( 'wp_get_environment_type' ) ? wp_get_environment_type() : 'production', 'info' ),
				array( __( 'PHP memory limit', 'webiro-core' ), (string) $memory_limit, 'info' ),
				array( __( 'Max upload size', 'webiro-core' ), (string) ini_get( 'upload_max_filesize' ), 'info' ),
				array( __( 'Max post size', 'webiro-core' ), (string) ini_get( 'post_max_size' ), 'info' ),
				array( __( 'Max execution time', 'webiro-core' ), (string) ini_get( 'max_execution_time' ) . 's', 'info' ),
				array( __( 'Object cache', 'webiro-core' ), wp_using_ext_object_cache() ? __( 'Persistent object cache', 'webiro-core' ) : __( 'None (database fallback)', 'webiro-core' ), 'info' ),
				array( __( 'PHP extensions', 'webiro-core' ), self::extensions_summary(), 'info' ),
			),
			__( 'Integrations', 'webiro-core' ) => array(
				array( __( 'WooCommerce', 'webiro-core' ), $woo_version ? $woo_version : __( 'Not active', 'webiro-core' ), 'info' ),
				array( __( 'SEO plugin', 'webiro-core' ), $seo_plugin ? $seo_plugin : __( 'None detected', 'webiro-core' ), 'info' ),
				array( __( 'Multilingual', 'webiro-core' ), $multilingual ? $multilingual : __( 'None detected', 'webiro-core' ), 'info' ),
				array( __( 'LiteSpeed Cache', 'webiro-core' ), $litespeed ? $litespeed : __( 'Not active', 'webiro-core' ), 'info' ),
				array( __( 'Active plugins', 'webiro-core' ), count( $active_plugins ) . ( $plugin_names ? ': ' . implode( ', ', $plugin_names ) : '' ), 'info' ),
			),
			__( 'Hardening', 'webiro-core' ) => array(
				array( __( 'WP_DEBUG', 'webiro-core' ), $debug_on ? __( 'Enabled', 'webiro-core' ) : __( 'Disabled', 'webiro-core' ), $debug_on ? 'warn' : 'ok' ),
				array( __( 'WP_DEBUG_LOG', 'webiro-core' ), $has_debug_l ? __( 'Enabled', 'webiro-core' ) : __( 'Disabled', 'webiro-core' ), 'info' ),
				array( __( 'File editor (DISALLOW_FILE_EDIT)', 'webiro-core' ), $file_edit ? __( 'Allowed — recommend disabling in production', 'webiro-core' ) : __( 'Disabled', 'webiro-core' ), $file_edit ? 'warn' : 'ok' ),
				array( __( 'Plugin/theme installer (DISALLOW_FILE_MODS)', 'webiro-core' ), $file_mods ? __( 'Allowed', 'webiro-core' ) : __( 'Disabled', 'webiro-core' ), 'info' ),
				array( __( 'SSL/HTTPS', 'webiro-core' ), $is_https ? __( 'Yes', 'webiro-core' ) : __( 'No', 'webiro-core' ), $is_https ? 'ok' : 'warn' ),
			),
		);

		/**
		 * Filter the system status report.
		 *
		 * @param array $sections Report sections.
		 */
		return apply_filters( 'webiro_core_system_status', $sections );
	}

	/**
	 * Database server version.
	 *
	 * @return string
	 */
	private static function database_version() {
		global $wpdb;

		if ( ! $wpdb instanceof wpdb ) {
			return __( 'Unknown', 'webiro-core' );
		}

		return (string) $wpdb->db_version();
	}

	/**
	 * Summarize relevant PHP extensions.
	 *
	 * @return string
	 */
	private static function extensions_summary() {
		$checked = array( 'mbstring', 'intl', 'curl', 'openssl', 'gd', 'imagick', 'zip', 'xml', 'json' );
		$found   = array();

		foreach ( $checked as $extension ) {
			if ( extension_loaded( $extension ) ) {
				$found[] = $extension;
			}
		}

		return implode( ', ', $found );
	}

	/**
	 * Detect a supported SEO plugin without loading it.
	 *
	 * @return string
	 */
	private static function detect_seo_plugin() {
		if ( function_exists( 'webiro_theme_seo_plugin' ) ) {
			$slug = webiro_theme_seo_plugin();
			$map  = array(
				'rank-math' => 'Rank Math',
				'yoast'     => 'Yoast SEO',
				'aioseo'    => 'All in One SEO',
				'seopress'  => 'SEOPress',
			);
			return $map[ $slug ] ?? $slug;
		}

		if ( defined( 'RANK_MATH_VERSION' ) ) {
			return 'Rank Math';
		}
		if ( defined( 'WPSEO_VERSION' ) ) {
			return 'Yoast SEO';
		}
		if ( defined( 'AIOSEO_VERSION' ) ) {
			return 'All in One SEO';
		}
		if ( defined( 'SEOPRESS_VERSION' ) ) {
			return 'SEOPress';
		}

		return '';
	}

	/**
	 * Detect WPML or Polylang.
	 *
	 * @return string
	 */
	private static function detect_multilingual_plugin() {
		if ( defined( 'ICL_SITEPRESS_VERSION' ) ) {
			return 'WPML';
		}
		if ( function_exists( 'pll_current_language' ) ) {
			return 'Polylang';
		}

		return '';
	}

	/**
	 * Render the System tab.
	 *
	 * @return void
	 */
	public static function render() {
		if ( ! current_user_can( WEBIRO_CORE_CAPABILITY ) ) {
			wp_die( esc_html__( 'You do not have permission to view this report.', 'webiro-core' ) );
		}

		$sections = self::collect();
		?>
		<div class="webiro-system">
			<div class="webiro-system__toolbar">
				<p class="description"><?php esc_html_e( 'Use this report when requesting hosting or plugin support. It contains no secrets.', 'webiro-core' ); ?></p>
				<button type="button" class="button" data-webiro-copy-target="#webiro-system-report"><?php esc_html_e( 'Copy report', 'webiro-core' ); ?></button>
			</div>

			<div id="webiro-system-report" class="webiro-system__report">
				<?php foreach ( $sections as $title => $rows ) : ?>
					<section class="webiro-system__section">
						<h2><?php echo esc_html( $title ); ?></h2>
						<table class="widefat striped webiro-system__table">
							<tbody>
							<?php foreach ( $rows as $row ) : ?>
								<?php
								$label  = $row[0] ?? '';
								$value  = $row[1] ?? '';
								$status = $row[2] ?? 'info';
								?>
								<tr>
									<th scope="row"><?php echo esc_html( $label ); ?></th>
									<td><span class="webiro-status webiro-status--<?php echo esc_attr( $status ); ?>"><?php echo esc_html( (string) $value ); ?></span></td>
								</tr>
							<?php endforeach; ?>
							</tbody>
						</table>
					</section>
				<?php endforeach; ?>
			</div>
		</div>
		<?php
	}
}
