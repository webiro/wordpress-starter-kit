<?php
/**
 * 404 template.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="content" class="py-16 lg:py-24">
	<div class="<?php echo esc_attr( webiro_theme_container_class() ); ?>">
		<div class="mx-auto max-w-xl text-center">
			<p class="text-sm font-semibold uppercase tracking-widest text-[var(--wb-color-accent)]"><?php esc_html_e( 'Error 404', 'webiro-starter-kit' ); ?></p>
			<h1 class="mt-3 text-4xl font-bold tracking-tight text-slate-900 sm:text-5xl"><?php esc_html_e( 'Page not found', 'webiro-starter-kit' ); ?></h1>
			<p class="mt-4 text-slate-600"><?php esc_html_e( 'The page you are looking for may have moved or no longer exists. Try searching below.', 'webiro-starter-kit' ); ?></p>
			<div class="mt-8 text-start"><?php get_search_form(); ?></div>
			<p class="mt-8">
				<a class="inline-flex items-center rounded-lg bg-[var(--wb-color-primary)] px-5 py-2.5 font-medium text-white transition hover:opacity-90" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php esc_html_e( 'Back to home', 'webiro-starter-kit' ); ?>
				</a>
			</p>
		</div>
	</div>
</main>
<?php
get_footer();
