<?php
/**
 * UI Kit header variant: E-commerce with search, account and cart.
 *
 * Args (all optional): announcement (string), cta_label, cta_url, nav_id.
 * Uses the `primary` menu location; mobile toggle uses the theme's
 * data-webiro-nav-toggle behaviour (assets/src/js/app.js).
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

$args = wp_parse_args(
	isset( $args ) && is_array( $args ) ? $args : array(),
	array(
		'announcement' => '',
		'cta_label'    => '',
		'cta_url'      => '',
		'nav_id'       => 'wb-nav-shop',
	)
);
?>
<?php if ( '' !== $args['announcement'] ) : ?>
	<div class="bg-[var(--wb-color-primary)] px-4 py-2 text-center text-sm text-white"><p><?php echo wp_kses_post( $args['announcement'] ); ?></p></div>
<?php endif; ?>
<header class="sticky top-0 z-[var(--wb-z-header)] border-b border-[var(--wb-color-border)] bg-white">
	<div class="<?php echo esc_attr( webiro_theme_container_class() ); ?>">
		<div class="flex flex-wrap items-center gap-3 py-3">
			<?php webiro_component_site_brand(); ?>
			<form class="order-3 flex w-full items-center lg:order-none lg:ms-4 lg:w-auto lg:flex-1 lg:max-w-md" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<label class="sr-only" for="wb-shop-search"><?php esc_html_e( 'Search', 'webiro-starter-kit' ); ?></label>
				<input id="wb-shop-search" class="w-full rounded-[var(--wb-radius-sm)] border border-[var(--wb-color-border)] bg-[var(--wb-color-surface)] px-3 py-2 text-sm" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search products…', 'webiro-starter-kit' ); ?>">
				<button class="ms-2 inline-flex items-center justify-center rounded-[var(--wb-radius-sm)] bg-[var(--wb-color-primary)] px-3 py-2 text-sm font-semibold text-white" type="submit"><?php esc_html_e( 'Search', 'webiro-starter-kit' ); ?></button>
			</form>
			<div class="ms-auto flex items-center gap-1">
				<a class="inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-medium text-[var(--wb-color-text)] hover:bg-slate-100" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : home_url( '/my-account/' ) ); ?>">
				<svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="8" r="3.6"/><path stroke-linecap="round" d="M5 20c1.2-3.2 3.8-4.8 7-4.8s5.8 1.6 7 4.8"/></svg>
				<span class="hidden sm:inline"><?php esc_html_e( 'My Account', 'webiro-starter-kit' ); ?></span>
			</a>
				<a class="relative inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-medium text-[var(--wb-color-text)] hover:bg-slate-100" href="<?php echo esc_url( function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/cart/' ) ); ?>">
				<svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="9" cy="20" r="1.4"/><circle cx="17" cy="20" r="1.4"/><path stroke-linecap="round" stroke-linejoin="round" d="M3 4h2l2.4 12.2a1 1 0 0 0 1 .8h7.9a1 1 0 0 0 1-.8L19 8H6"/></svg>
				<span class="hidden sm:inline"><?php esc_html_e( 'Cart', 'webiro-starter-kit' ); ?></span>
			</a>
				<button type="button" class="inline-flex items-center justify-center rounded-lg border border-slate-300 p-2 text-slate-700 hover:bg-slate-100 lg:hidden" aria-controls="<?php echo esc_attr( $args['nav_id'] ); ?>" aria-expanded="false" data-webiro-nav-toggle>
				<span class="sr-only"><?php esc_html_e( 'Open menu', 'webiro-starter-kit' ); ?></span>
				<svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
			</button>
			</div>
		</div>
		<nav id="<?php echo esc_attr( $args['nav_id'] ); ?>" class="hidden border-t border-[var(--wb-color-border)] py-2 lg:block" data-webiro-nav aria-label="<?php esc_attr_e( 'Primary', 'webiro-starter-kit' ); ?>"><?php wp_nav_menu( array( 'theme_location' => 'primary', 'menu_id' => 'wb-menu-shop', 'menu_class' => 'wb-menu flex flex-col gap-1 lg:flex-row lg:items-center lg:gap-2', 'container' => false, 'depth' => 3, 'fallback_cb' => 'webiro_theme_menu_fallback' ) ); ?></nav>
	</div>
</header>
