<?php
/**
 * Webiro dashboard view.
 *
 * @package Webiro_Core
 */

defined( 'ABSPATH' ) || exit;

$webiro_branding = webiro_core_get_branding();
$webiro_user     = wp_get_current_user();
$webiro_intro    = (string) webiro_core_get_option( 'dashboard_intro', '' );
$webiro_login    = webiro_core_login_url();
$webiro_login_on = webiro_core_is_custom_login_enabled();
$webiro_status   = Webiro_Core_System_Status::collect();
$webiro_flat     = array();
foreach ( $webiro_status as $webiro_status_rows ) {
	foreach ( $webiro_status_rows as $webiro_status_row ) {
		$webiro_flat[ $webiro_status_row[0] ] = $webiro_status_row[1];
	}
}
$webiro_settings = admin_url( 'admin.php?page=' . Webiro_Core_Admin_Menu::SETTINGS_SLUG );
$webiro_theme    = wp_get_theme();

$webiro_quick_links = array(
	array(
		'label' => __( 'Branding', 'webiro-core' ),
		'desc'  => __( 'Colors, logos and attribution', 'webiro-core' ),
		'url'   => add_query_arg( 'tab', 'branding', $webiro_settings ),
	),
	array(
		'label' => __( 'Typography', 'webiro-core' ),
		'desc'  => __( 'Local fonts and scale', 'webiro-core' ),
		'url'   => add_query_arg( 'tab', 'typography', $webiro_settings ),
	),
	array(
		'label' => __( 'Login', 'webiro-core' ),
		'desc'  => __( 'Branded route and recovery', 'webiro-core' ),
		'url'   => add_query_arg( 'tab', 'general', $webiro_settings ),
	),
	array(
		'label' => __( 'System status', 'webiro-core' ),
		'desc'  => __( 'Environment diagnostics', 'webiro-core' ),
		'url'   => add_query_arg( 'tab', 'system', $webiro_settings ),
	),
);
?>
<div class="wrap webiro-admin">
	<header class="webiro-admin__hero">
		<div class="webiro-admin__brand">
			<img src="<?php echo esc_url( Webiro_Core_Branding::instance()->get_admin_logo() ); ?>" alt="" class="webiro-admin__logo" width="180" height="48">
			<div>
				<p class="webiro-admin__eyebrow"><?php esc_html_e( 'Webiro Core', 'webiro-core' ); ?> <?php echo esc_html( WEBIRO_CORE_VERSION ); ?></p>
				<h1><?php echo esc_html( $webiro_branding['brand_name'] ); ?></h1>
			</div>
		</div>
		<p class="webiro-admin__welcome">
			<?php
			printf(
				/* translators: %s: user display name. */
				esc_html__( 'Signed in as %s', 'webiro-core' ),
				esc_html( $webiro_user->display_name )
			);
			?>
		</p>
	</header>

	<?php if ( '' !== trim( $webiro_intro ) ) : ?>
		<div class="webiro-admin__intro"><?php echo wp_kses_post( wpautop( $webiro_intro ) ); ?></div>
	<?php endif; ?>

	<div class="webiro-admin__grid">
		<section class="webiro-card webiro-card--wide">
			<h2><?php esc_html_e( 'Quick actions', 'webiro-core' ); ?></h2>
			<div class="webiro-quick-links">
				<?php foreach ( $webiro_quick_links as $webiro_link ) : ?>
					<a class="webiro-quick-link" href="<?php echo esc_url( $webiro_link['url'] ); ?>">
						<span class="webiro-quick-link__label"><?php echo esc_html( $webiro_link['label'] ); ?></span>
						<span class="webiro-quick-link__desc"><?php echo esc_html( $webiro_link['desc'] ); ?></span>
					</a>
				<?php endforeach; ?>
			</div>
		</section>

		<section class="webiro-card">
			<h2><?php esc_html_e( 'Site at a glance', 'webiro-core' ); ?></h2>
			<ul class="webiro-kv">
				<li><span><?php esc_html_e( 'WordPress', 'webiro-core' ); ?></span><strong><?php echo esc_html( get_bloginfo( 'version' ) ); ?></strong></li>
				<li><span><?php esc_html_e( 'Theme', 'webiro-core' ); ?></span><strong><?php echo esc_html( $webiro_theme->get( 'Name' ) . ' ' . $webiro_theme->get( 'Version' ) ); ?></strong></li>
				<li><span><?php esc_html_e( 'PHP', 'webiro-core' ); ?></span><strong><?php echo esc_html( PHP_VERSION ); ?></strong></li>
				<li><span><?php esc_html_e( 'Branded login', 'webiro-core' ); ?></span><strong><?php echo $webiro_login_on ? esc_html__( 'Enabled', 'webiro-core' ) : esc_html__( 'Disabled', 'webiro-core' ); ?></strong></li>
			</ul>
			<?php if ( $webiro_login_on ) : ?>
				<p class="webiro-muted"><?php esc_html_e( 'Login URL', 'webiro-core' ); ?>: <code><?php echo esc_html( $webiro_login ); ?></code></p>
			<?php endif; ?>
		</section>

		<section class="webiro-card">
			<h2><?php esc_html_e( 'Integrations', 'webiro-core' ); ?></h2>
			<?php
			$webiro_integrations = array(
				array(
					'label'   => __( 'WooCommerce', 'webiro-core' ),
					'value'   => defined( 'WC_VERSION' ) ? WC_VERSION : __( 'Not active', 'webiro-core' ),
					'slug'    => 'woocommerce',
					'file'    => 'woocommerce/woocommerce.php',
					'active'  => defined( 'WC_VERSION' ),
				),
				array(
					'label'   => __( 'SEO plugin', 'webiro-core' ),
					'value'   => esc_html( $webiro_flat[ __( 'SEO plugin', 'webiro-core' ) ] ?? __( 'None detected', 'webiro-core' ) ),
					'slug'    => 'wordpress-seo',
					'file'    => 'wordpress-seo/wp-seo.php',
					'active'  => ! empty( $webiro_flat[ __( 'SEO plugin', 'webiro-core' ) ] ) && __( 'None detected', 'webiro-core' ) !== $webiro_flat[ __( 'SEO plugin', 'webiro-core' ) ],
				),
				array(
					'label'   => __( 'Multilingual', 'webiro-core' ),
					'value'   => esc_html( $webiro_flat[ __( 'Multilingual', 'webiro-core' ) ] ?? __( 'None detected', 'webiro-core' ) ),
					'slug'    => 'polylang',
					'file'    => 'polylang/polylang.php',
					'active'  => ! empty( $webiro_flat[ __( 'Multilingual', 'webiro-core' ) ] ) && __( 'None detected', 'webiro-core' ) !== $webiro_flat[ __( 'Multilingual', 'webiro-core' ) ],
				),
				array(
					'label'   => __( 'LiteSpeed Cache', 'webiro-core' ),
					'value'   => defined( 'LSCWP_V' ) ? 'Active (' . LSCWP_V . ')' : __( 'Not active', 'webiro-core' ),
					'slug'    => 'litespeed-cache',
					'file'    => 'litespeed-cache/litespeed-cache.php',
					'active'  => defined( 'LSCWP_V' ),
				),
			);
			$webiro_can_install = current_user_can( 'install_plugins' );
			?>
			<ul class="webiro-kv">
				<?php foreach ( $webiro_integrations as $webiro_integration ) : ?>
					<li>
						<span><?php echo esc_html( $webiro_integration['label'] ); ?></span>
						<strong><?php echo esc_html( $webiro_integration['value'] ); ?></strong>
						<?php if ( ! $webiro_integration['active'] ) : ?>
							<?php
							$webiro_plugin_installed = defined( 'WP_PLUGIN_DIR' ) && file_exists( WP_PLUGIN_DIR . '/' . $webiro_integration['file'] );
							?>
							<span class="webiro-integration-actions">
								<?php if ( $webiro_plugin_installed && current_user_can( 'activate_plugin', $webiro_integration['file'] ) ) : ?>
									<a href="<?php echo esc_url( wp_nonce_url( admin_url( 'plugins.php?action=activate&plugin=' . $webiro_integration['file'] ), 'activate-plugin_' . $webiro_integration['file'] ) ); ?>"><?php esc_html_e( 'Activate', 'webiro-core' ); ?></a>
								<?php elseif ( $webiro_can_install ) : ?>
									<a class="thickbox open-plugin-details-modal" href="<?php echo esc_url( add_query_arg( array( 'tab' => 'plugin-information', 'plugin' => $webiro_integration['slug'], 'TB_iframe' => 'true', 'width' => 600, 'height' => 550 ), admin_url( 'plugin-install.php' ) ) ); ?>"><?php esc_html_e( 'Install', 'webiro-core' ); ?></a>
								<?php endif; ?>
								<a href="<?php echo esc_url( 'https://wordpress.org/plugins/' . $webiro_integration['slug'] . '/' ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'WordPress.org', 'webiro-core' ); ?></a>
							</span>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		</section>

		<section class="webiro-card">
			<h2><?php esc_html_e( 'Webiro Site Manager', 'webiro-core' ); ?></h2>
			<p><?php esc_html_e( 'A client-friendly role with content, WooCommerce and Webiro settings access — but no plugin/theme installation, core updates or file editing.', 'webiro-core' ); ?></p>
			<p class="webiro-muted"><?php esc_html_e( 'No account is created automatically. An administrator assigns the role to a user.', 'webiro-core' ); ?></p>
			<?php if ( current_user_can( 'create_users' ) ) : ?>
				<p><a class="button button-secondary" href="<?php echo esc_url( admin_url( 'user-new.php' ) ); ?>"><?php esc_html_e( 'Create a user', 'webiro-core' ); ?></a></p>
			<?php endif; ?>
		</section>

		<section class="webiro-card">
			<h2><?php esc_html_e( 'Environment', 'webiro-core' ); ?></h2>
			<ul class="webiro-kv">
				<li><span><?php esc_html_e( 'PHP memory limit', 'webiro-core' ); ?></span><strong><?php echo esc_html( defined( 'WP_MEMORY_LIMIT' ) ? WP_MEMORY_LIMIT : (string) ini_get( 'memory_limit' ) ); ?></strong></li>
				<li><span><?php esc_html_e( 'Object cache', 'webiro-core' ); ?></span><strong><?php echo wp_using_ext_object_cache() ? esc_html__( 'Persistent', 'webiro-core' ) : esc_html__( 'None', 'webiro-core' ); ?></strong></li>
				<li><span><?php esc_html_e( 'HTTPS', 'webiro-core' ); ?></span><strong><?php echo is_ssl() ? esc_html__( 'Enabled', 'webiro-core' ) : esc_html__( 'Disabled', 'webiro-core' ); ?></strong></li>
				<li><span><?php esc_html_e( 'Environment', 'webiro-core' ); ?></span><strong><?php echo esc_html( function_exists( 'wp_get_environment_type' ) ? wp_get_environment_type() : 'production' ); ?></strong></li>
			</ul>
		</section>
	</div>

	<footer class="webiro-admin__footer">
		<span><?php esc_html_e( 'Webiro Core', 'webiro-core' ); ?> <?php echo esc_html( WEBIRO_CORE_VERSION ); ?></span>
		<span><?php echo wp_kses_post( webiro_core_get_credit_html() ); ?></span>
	</footer>
</div>
