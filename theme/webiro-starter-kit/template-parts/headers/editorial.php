<?php
/**
 * UI Kit header variant: Editorial / magazine.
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
		'nav_id'       => 'wb-nav-editorial',
	)
);
?>
<?php if ( '' !== $args['announcement'] ) : ?>
	<div class="bg-[var(--wb-color-primary)] px-4 py-2 text-center text-sm text-white"><p><?php echo wp_kses_post( $args['announcement'] ); ?></p></div>
<?php endif; ?>
<header class="border-b-2 border-[var(--wb-color-text)] bg-white">
	<div class="<?php echo esc_attr( webiro_theme_container_class() ); ?>">
		<div class="flex flex-col items-center gap-2 py-5 text-center">
			<?php webiro_component_site_brand(); ?>
			<p class="text-xs text-[var(--wb-color-muted)]"><?php echo esc_html( get_bloginfo( 'description' ) ); ?></p>
		</div>
		<div class="flex items-center gap-4 border-t border-[var(--wb-color-border)] py-2">
			<button type="button" class="inline-flex items-center justify-center rounded-lg border border-slate-300 p-2 text-slate-700 hover:bg-slate-100 lg:hidden" aria-controls="<?php echo esc_attr( $args['nav_id'] ); ?>" aria-expanded="false" data-webiro-nav-toggle>
				<span class="sr-only"><?php esc_html_e( 'Open menu', 'webiro-starter-kit' ); ?></span>
				<svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
			</button>
			<nav id="<?php echo esc_attr( $args['nav_id'] ); ?>" class="hidden w-full lg:block" data-webiro-nav aria-label="<?php esc_attr_e( 'Primary', 'webiro-starter-kit' ); ?>"><?php wp_nav_menu( array( 'theme_location' => 'primary', 'menu_id' => 'wb-menu-editorial justify-center', 'menu_class' => 'wb-menu flex flex-col gap-1 lg:flex-row lg:items-center lg:gap-2', 'container' => false, 'depth' => 3, 'fallback_cb' => 'webiro_theme_menu_fallback' ) ); ?></nav>
			<div class="ms-auto"><?php if ( '' !== $args['cta_label'] && '' !== $args['cta_url'] ) : ?>
				<a class="hidden items-center justify-center rounded-[var(--wb-radius-sm)] bg-[var(--wb-color-accent)] px-4 py-2 text-sm font-semibold text-white transition hover:opacity-90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[var(--wb-color-accent)] md:inline-flex" href="<?php echo esc_url( $args['cta_url'] ); ?>"><?php echo esc_html( $args['cta_label'] ); ?></a>
			<?php endif; ?></div>
		</div>
	</div>
</header>
