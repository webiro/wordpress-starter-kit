<?php
/**
 * Webiro settings page.
 *
 * @package Webiro_Core
 */

defined( 'ABSPATH' ) || exit;

if ( ! current_user_can( WEBIRO_CORE_CAPABILITY ) ) {
	wp_die( esc_html__( 'You do not have permission to access this page.', 'webiro-core' ) );
}

$webiro_settings = Webiro_Core_Settings::instance();
$webiro_tabs     = $webiro_settings->get_tabs();
$webiro_current  = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'general'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- tab navigation.

if ( ! isset( $webiro_tabs[ $webiro_current ] ) ) {
	$webiro_current = array_key_first( $webiro_tabs );
}

$webiro_tab = $webiro_tabs[ $webiro_current ];
$webiro_page = 'webiro-settings-' . $webiro_current;
?>
<div class="wrap webiro-admin webiro-settings">
	<header class="webiro-admin__hero webiro-admin__hero--compact">
		<div class="webiro-admin__brand">
			<img src="<?php echo esc_url( Webiro_Core_Branding::instance()->get_admin_logo() ); ?>" alt="" class="webiro-admin__logo" width="160" height="42">
			<div>
				<p class="webiro-admin__eyebrow"><?php esc_html_e( 'Webiro Settings', 'webiro-core' ); ?></p>
				<h1><?php echo esc_html( $webiro_tab['label'] ); ?></h1>
			</div>
		</div>
		<a class="button button-secondary" href="<?php echo esc_url( admin_url( 'admin.php?page=' . Webiro_Core_Admin_Menu::MENU_SLUG ) ); ?>"><?php esc_html_e( 'Back to dashboard', 'webiro-core' ); ?></a>
	</header>

	<?php if ( ! empty( $webiro_tab['description'] ) ) : ?>
		<p class="webiro-settings__intro"><?php echo esc_html( $webiro_tab['description'] ); ?></p>
	<?php endif; ?>

	<nav class="nav-tab-wrapper webiro-settings__tabs" aria-label="<?php esc_attr_e( 'Webiro settings sections', 'webiro-core' ); ?>">
		<?php foreach ( $webiro_tabs as $webiro_tab_id => $webiro_tab_data ) : ?>
			<a
				class="nav-tab <?php echo $webiro_tab_id === $webiro_current ? 'nav-tab-active' : ''; ?>"
				href="<?php echo esc_url( add_query_arg( array( 'page' => Webiro_Core_Admin_Menu::SETTINGS_SLUG, 'tab' => $webiro_tab_id ), admin_url( 'admin.php' ) ) ); ?>"
				<?php echo $webiro_tab_id === $webiro_current ? ' aria-current="page"' : ''; ?>
			><?php echo esc_html( $webiro_tab_data['label'] ); ?></a>
		<?php endforeach; ?>
	</nav>

	<?php settings_errors(); ?>

	<?php if ( ! empty( $webiro_tab['render_callback'] ) && is_callable( $webiro_tab['render_callback'] ) ) : ?>
		<div class="webiro-settings__panel">
			<?php call_user_func( $webiro_tab['render_callback'] ); ?>
		</div>
	<?php else : ?>
		<form method="post" action="<?php echo esc_url( admin_url( 'options.php' ) ); ?>" class="webiro-settings__form">
			<?php
			settings_fields( WEBIRO_CORE_SETTINGS_GROUP );
			do_settings_sections( $webiro_page );
			submit_button( __( 'Save changes', 'webiro-core' ), 'primary', 'submit', true );
			?>
		</form>
	<?php endif; ?>

	<footer class="webiro-admin__footer">
		<span><?php esc_html_e( 'Webiro Core', 'webiro-core' ); ?> <?php echo esc_html( WEBIRO_CORE_VERSION ); ?></span>
		<span><?php echo wp_kses_post( webiro_core_get_credit_html() ); ?></span>
	</footer>
</div>
