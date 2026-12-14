<?php
/**
 * Site header.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'bg-slate-50 text-slate-800 antialiased' ); ?>>
<?php wp_body_open(); ?>
<a class="sr-only focus:not-sr-only focus:fixed focus:start-4 focus:top-4 focus:z-[100] focus:rounded-lg focus:bg-white focus:px-4 focus:py-2 focus:text-slate-900 focus:shadow-lg" href="#content">
	<?php esc_html_e( 'Skip to content', 'webiro-starter-kit' ); ?>
</a>

<header class="sticky top-0 z-40 border-b border-slate-200 bg-white/90 backdrop-blur supports-[backdrop-filter]:bg-white/75">
	<div class="<?php echo esc_attr( webiro_theme_container_class() ); ?>">
		<div class="flex min-h-16 items-center gap-4 py-3">
			<div class="site-branding flex min-w-0 items-center gap-3">
				<?php if ( has_custom_logo() ) : ?>
					<div class="shrink-0 [&_img]:h-10 [&_img]:w-auto"><?php the_custom_logo(); ?></div>
				<?php else : ?>
					<div class="flex min-w-0 flex-col">
						<a class="truncate text-lg font-semibold tracking-tight text-slate-900" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
							<?php echo esc_html( get_bloginfo( 'name' ) ); ?>
						</a>
						<?php
						$webiro_description = get_bloginfo( 'description', 'display' );
						if ( $webiro_description || is_customize_preview() ) :
							?>
							<p class="truncate text-xs text-slate-500"><?php echo esc_html( $webiro_description ); ?></p>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>

			<div class="ms-auto flex items-center gap-2">
				<?php webiro_language_switcher(); ?>
				<button
					type="button"
					class="inline-flex items-center justify-center rounded-lg border border-slate-300 p-2 text-slate-700 hover:bg-slate-100 lg:hidden"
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

			<nav id="webiro-primary-nav" class="hidden w-full lg:ms-auto lg:block lg:w-auto" aria-label="<?php esc_attr_e( 'Primary', 'webiro-starter-kit' ); ?>" data-webiro-nav>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'menu_id'        => 'primary-menu',
						'menu_class'     => 'wb-menu flex flex-col gap-1 lg:flex-row lg:items-center lg:gap-2',
						'container'      => false,
						'depth'          => 3,
						'fallback_cb'    => 'webiro_theme_menu_fallback',
					)
				);
				?>
			</nav>
		</div>
	</div>
</header>
