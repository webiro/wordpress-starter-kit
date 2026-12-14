<?php
/**
 * Site header — UI Kit corporate design.
 *
 * Slim top bar (contact + language), sticky main bar with brand, primary
 * navigation, account/search actions and a CTA. The mobile toggle keeps the
 * theme's existing data-webiro-nav behaviour (assets/src/js/app.js).
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

$webiro_header_details = apply_filters(
	'webiro_theme_contact_details',
	array(
		'email' => get_option( 'admin_email' ),
		'phone' => '',
	)
);
$webiro_header_email   = is_array( $webiro_header_details ) && ! empty( $webiro_header_details['email'] ) ? (string) $webiro_header_details['email'] : '';
$webiro_header_phone   = is_array( $webiro_header_details ) && ! empty( $webiro_header_details['phone'] ) ? (string) $webiro_header_details['phone'] : '';
$webiro_header_cta_url = webiro_theme_find_page_url( array( 'contact-us', 'contact' ) );
if ( ! $webiro_header_cta_url ) {
	$webiro_header_cta_url = webiro_theme_shop_url();
}
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'bg-white text-[var(--wb-color-text)] antialiased' ); ?>>
<?php wp_body_open(); ?>
<a class="sr-only focus:not-sr-only focus:fixed focus:start-4 focus:top-4 focus:z-[100] focus:rounded-lg focus:bg-white focus:px-4 focus:py-2 focus:text-slate-900 focus:shadow-lg" href="#content">
	<?php esc_html_e( 'Skip to content', 'webiro-starter-kit' ); ?>
</a>

<div class="bg-[var(--wb-color-primary)] text-white">
		<div class="<?php echo esc_attr( webiro_theme_container_class() ); ?> flex items-center justify-between gap-4 py-1.5 text-xs">
			<p class="flex flex-wrap items-center gap-x-4 gap-y-1">
				<?php if ( $webiro_header_email ) : ?>
					<a class="hover:underline" href="mailto:<?php echo esc_attr( $webiro_header_email ); ?>"><bdi><?php echo esc_html( $webiro_header_email ); ?></bdi></a>
				<?php endif; ?>
				<?php if ( $webiro_header_phone ) : ?>
					<a class="hover:underline" href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $webiro_header_phone ) ); ?>"><bdi><?php echo esc_html( $webiro_header_phone ); ?></bdi></a>
				<?php endif; ?>
			</p>
			<?php webiro_language_switcher(); ?>
		</div>
	</div>

<header class="sticky top-0 z-[var(--wb-z-header)] border-b border-[var(--wb-color-border)] bg-white/95 backdrop-blur supports-[backdrop-filter]:bg-white/85">
	<div class="<?php echo esc_attr( webiro_theme_container_class() ); ?>">
		<div class="flex min-h-16 items-center gap-3 py-3">
			<?php webiro_component_site_brand(); ?>

			<nav id="webiro-primary-nav" class="hidden w-full lg:ms-8 lg:block lg:w-auto" aria-label="<?php esc_attr_e( 'Primary', 'webiro-starter-kit' ); ?>" data-webiro-nav>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'menu_id'        => 'primary-menu',
						'menu_class'     => 'wb-menu flex flex-col gap-1 lg:flex-row lg:items-center lg:gap-1',
						'container'      => false,
						'depth'          => 3,
						'fallback_cb'    => 'webiro_theme_menu_fallback',
					)
				);
				?>
			</nav>

			<div class="ms-auto flex items-center gap-1.5">
				<a class="inline-flex h-10 w-10 items-center justify-center rounded-lg text-[var(--wb-color-text)] hover:bg-[var(--wb-color-surface)]" href="<?php echo esc_url( home_url( '/?s=' ) ); ?>" aria-label="<?php esc_attr_e( 'Search', 'webiro-starter-kit' ); ?>">
					<svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="11" cy="11" r="6.5"/><path stroke-linecap="round" d="m20 20-3.8-3.8"/></svg>
				</a>
				<a class="inline-flex h-10 items-center gap-2 rounded-lg px-3 text-sm font-medium text-[var(--wb-color-text)] hover:bg-[var(--wb-color-surface)]" href="<?php echo esc_url( webiro_theme_account_url() ); ?>">
					<svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="8" r="3.6"/><path stroke-linecap="round" d="M5 20c1.2-3.2 3.8-4.8 7-4.8s5.8 1.6 7 4.8"/></svg>
					<span class="hidden xl:inline"><?php esc_html_e( 'My Account', 'webiro-starter-kit' ); ?></span>
				</a>
				<?php if ( $webiro_header_cta_url ) : ?>
					<?php
					webiro_component_button(
						array(
							'label' => __( 'Get a quote', 'webiro-starter-kit' ),
							'url'   => $webiro_header_cta_url,
							'size'  => 'sm',
							'class' => 'hidden md:inline-flex',
						)
					);
					?>
				<?php endif; ?>
				<button
					type="button"
					class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-[var(--wb-color-border)] text-[var(--wb-color-text)] hover:bg-[var(--wb-color-surface)] lg:hidden"
					aria-controls="webiro-primary-nav"
					aria-expanded="false"
					data-webiro-nav-toggle
				>
					<span class="sr-only"><?php esc_html_e( 'Open menu', 'webiro-starter-kit' ); ?></span>
					<svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
						<path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/>
					</svg>
				</button>
			</div>
		</div>
	</div>
</header>
