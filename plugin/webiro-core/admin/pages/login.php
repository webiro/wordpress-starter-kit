<?php
/**
 * Branded login template.
 *
 * Rendered by Webiro_Core_Login::maybe_render_login(). The form posts to
 * wp-login.php through wp_login_form(), keeping core authentication intact.
 *
 * @package Webiro_Core
 */

defined( 'ABSPATH' ) || exit;

$GLOBALS['webiro_core_custom_login_template'] = true;

$webiro_redirect  = isset( $GLOBALS['webiro_core_login_redirect'] ) ? (string) $GLOBALS['webiro_core_login_redirect'] : admin_url();
$webiro_error     = Webiro_Core_Login::instance()->get_error_message();
$webiro_credit    = webiro_core_get_credit_html();
$webiro_site_name = get_bloginfo( 'name', 'display' );
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="robots" content="noindex, nofollow">
	<title>
		<?php
		printf(
			/* translators: %s: site name. */
			esc_html__( 'Sign in · %s', 'webiro-core' ),
			esc_html( $webiro_site_name )
		);
		?>
	</title>
	<?php
	do_action( 'login_enqueue_scripts' ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- core hook.
	wp_print_styles();
	wp_print_head_scripts();
	do_action( 'login_head' ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- core hook.
	?>
</head>
<body class="login wb-login">
	<div class="wb-login__backdrop" aria-hidden="true"></div>

	<main class="wb-login__main">
		<div class="wb-login__panel">
			<?php if ( '' !== $webiro_error ) : ?>
				<div class="wb-login__error" role="alert">
					<?php echo esc_html( $webiro_error ); ?>
				</div>
			<?php endif; ?>

			<?php
			$GLOBALS['webiro_core_rendering_login_form'] = true;

			wp_login_form(
				array(
					'echo'           => true,
					'redirect'       => $webiro_redirect,
					'form_id'        => 'webiro-login-form',
					'label_username' => __( 'Username or email', 'webiro-core' ),
					'label_password' => __( 'Password', 'webiro-core' ),
					'label_remember' => __( 'Remember me', 'webiro-core' ),
					'label_log_in'   => __( 'Sign in', 'webiro-core' ),
					'remember'       => true,
					'value_remember' => false,
				)
			);

			$GLOBALS['webiro_core_rendering_login_form'] = false;
			?>

			<div class="wb-login__links">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to site', 'webiro-core' ); ?></a>
			</div>
		</div>

		<?php if ( '' !== $webiro_credit ) : ?>
			<footer class="wb-login__credit"><?php echo wp_kses_post( $webiro_credit ); ?></footer>
		<?php endif; ?>
	</main>

	<?php
	do_action( 'login_footer' ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- core hook.
	wp_print_footer_scripts();
	?>
</body>
</html>
