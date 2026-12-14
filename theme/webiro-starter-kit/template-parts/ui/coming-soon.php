<?php
/**
 * Coming Soon landing page (full-page template part).
 *
 * Rendered by Webiro Core when Coming Soon mode is enabled and the visitor
 * is logged out. Minimal, typography-led composition from UI Kit tokens and
 * classes; no gradients, blobs or decorative effects. Fonts/styles come
 * from the normal theme enqueue via wp_head().
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

$webiro_cs_title   = function_exists( 'webiro_core_get_option' ) ? (string) webiro_core_get_option( 'coming_soon_title', __( 'Something new is on its way', 'webiro-starter-kit' ) ) : __( 'Something new is on its way', 'webiro-starter-kit' );
$webiro_cs_message = function_exists( 'webiro_core_get_option' ) ? (string) webiro_core_get_option( 'coming_soon_message', '' ) : '';
$webiro_cs_date    = function_exists( 'webiro_core_get_option' ) ? (string) webiro_core_get_option( 'coming_soon_date', '' ) : '';
$webiro_cs_stamp   = '' !== $webiro_cs_date ? strtotime( $webiro_cs_date ) : false;
$webiro_cs_iso     = $webiro_cs_stamp ? wp_date( 'c', $webiro_cs_stamp ) : '';
$webiro_cs_credit  = function_exists( 'webiro_core_get_credit_html' ) ? webiro_core_get_credit_html() : '';
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="robots" content="noindex, nofollow">
	<title><?php echo esc_html( $webiro_cs_title ); ?> · <?php echo esc_html( get_bloginfo( 'name' ) ); ?></title>
	<?php wp_head(); ?>
</head>
<body class="bg-white text-[var(--wb-color-text)] antialiased">
<?php wp_body_open(); ?>

<main class="flex min-h-svh flex-col">
	<header class="mx-auto flex w-full max-w-[var(--wb-container)] items-center justify-between px-4 py-6">
		<?php webiro_component_site_brand(); ?>
		<p class="hidden text-sm text-[var(--wb-color-muted)] sm:block"><bdi><?php echo esc_html( home_url( '/' ) ); ?></bdi></p>
	</header>

	<div class="mx-auto flex w-full max-w-[var(--wb-container)] flex-1 flex-col items-center justify-center px-4 pb-16 pt-8 text-center">
		<span class="h-px w-16 bg-[var(--wb-color-accent)]" aria-hidden="true"></span>

		<p class="mt-8 text-sm font-semibold text-[var(--wb-color-accent)]">
			<?php
			$webiro_cs_eyebrow = get_bloginfo( 'description', 'display' );
			echo esc_html( $webiro_cs_eyebrow ? $webiro_cs_eyebrow : get_bloginfo( 'name' ) );
			?>
		</p>

		<h1 class="mt-4 max-w-3xl text-4xl font-bold leading-[var(--wb-line-height-heading)] text-[var(--wb-color-primary)] sm:text-6xl">
			<?php echo esc_html( $webiro_cs_title ); ?>
		</h1>

		<?php if ( '' !== $webiro_cs_message ) : ?>
			<p class="mt-6 max-w-xl text-base leading-[var(--wb-line-height-body)] text-[var(--wb-color-muted)] sm:text-lg">
				<?php echo esc_html( $webiro_cs_message ); ?>
			</p>
		<?php endif; ?>

		<?php if ( '' !== $webiro_cs_iso ) : ?>
			<div class="mt-10" data-wb-countdown data-target="<?php echo esc_attr( $webiro_cs_iso ); ?>" role="timer" aria-label="<?php esc_attr_e( 'Countdown to launch', 'webiro-starter-kit' ); ?>">
				<div class="flex items-start justify-center gap-3 sm:gap-4" dir="ltr">
					<div class="min-w-16 rounded-[var(--wb-radius-sm)] border border-[var(--wb-color-border)] bg-[var(--wb-color-surface)] px-3 py-3">
						<p class="text-2xl font-bold tabular-nums text-[var(--wb-color-primary)]" data-cd-days>–</p>
						<p class="mt-1 text-xs text-[var(--wb-color-muted)]"><?php esc_html_e( 'Days', 'webiro-starter-kit' ); ?></p>
					</div>
					<span class="pt-3 text-xl text-[var(--wb-color-border)]" aria-hidden="true">:</span>
					<div class="min-w-16 rounded-[var(--wb-radius-sm)] border border-[var(--wb-color-border)] bg-[var(--wb-color-surface)] px-3 py-3">
						<p class="text-2xl font-bold tabular-nums text-[var(--wb-color-primary)]" data-cd-hours>–</p>
						<p class="mt-1 text-xs text-[var(--wb-color-muted)]"><?php esc_html_e( 'Hours', 'webiro-starter-kit' ); ?></p>
					</div>
					<span class="pt-3 text-xl text-[var(--wb-color-border)]" aria-hidden="true">:</span>
					<div class="min-w-16 rounded-[var(--wb-radius-sm)] border border-[var(--wb-color-border)] bg-[var(--wb-color-surface)] px-3 py-3">
						<p class="text-2xl font-bold tabular-nums text-[var(--wb-color-primary)]" data-cd-minutes>–</p>
						<p class="mt-1 text-xs text-[var(--wb-color-muted)]"><?php esc_html_e( 'Minutes', 'webiro-starter-kit' ); ?></p>
					</div>
					<span class="pt-3 text-xl text-[var(--wb-color-border)]" aria-hidden="true">:</span>
					<div class="min-w-16 rounded-[var(--wb-radius-sm)] border border-[var(--wb-color-border)] bg-[var(--wb-color-surface)] px-3 py-3">
						<p class="text-2xl font-bold tabular-nums text-[var(--wb-color-primary)]" data-cd-seconds>–</p>
						<p class="mt-1 text-xs text-[var(--wb-color-muted)]"><?php esc_html_e( 'Seconds', 'webiro-starter-kit' ); ?></p>
					</div>
				</div>
			</div>
		<?php endif; ?>
	</div>

	<footer class="border-t border-[var(--wb-color-border)]">
		<div class="mx-auto flex w-full max-w-[var(--wb-container)] flex-col items-center gap-2 px-4 py-5 text-center sm:flex-row sm:justify-between sm:text-start">
			<p class="text-xs text-[var(--wb-color-muted)]">
				<?php
				printf(
					/* translators: %s: current year. */
					esc_html__( '© %s. All rights reserved.', 'webiro-starter-kit' ),
					esc_html( wp_date( 'Y' ) )
				);
				?>
			</p>
			<?php if ( '' !== $webiro_cs_credit ) : ?>
				<p class="text-xs text-[var(--wb-color-muted)]"><?php echo wp_kses_post( $webiro_cs_credit ); ?></p>
			<?php endif; ?>
		</div>
	</footer>
</main>

<?php wp_footer(); ?>
</body>
</html>
