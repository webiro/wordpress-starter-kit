<?php
/**
 * Site footer.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

$webiro_footer_widgets = is_active_sidebar( 'footer-1' ) || is_active_sidebar( 'footer-2' ) || is_active_sidebar( 'footer-3' );
$webiro_branding       = webiro_theme_get_branding();
?>
<footer class="mt-16 border-t border-slate-800 bg-slate-950 text-slate-300">
	<?php if ( $webiro_footer_widgets ) : ?>
		<div class="<?php echo esc_attr( webiro_theme_container_class() ); ?> grid gap-8 py-12 sm:grid-cols-2 lg:grid-cols-3">
			<?php for ( $webiro_column = 1; $webiro_column <= 3; $webiro_column++ ) : ?>
				<?php if ( is_active_sidebar( 'footer-' . $webiro_column ) ) : ?>
					<div class="text-sm [&_a]:text-slate-200 [&_a:hover]:text-white [&_li]:mb-2 [&_ul]:list-none [&_ul]:p-0">
						<?php dynamic_sidebar( 'footer-' . $webiro_column ); ?>
					</div>
				<?php endif; ?>
			<?php endfor; ?>
			<?php unset( $webiro_column ); ?>
		</div>
	<?php endif; ?>

	<div class="<?php echo esc_attr( webiro_theme_container_class() ); ?>">
		<div class="flex flex-col gap-6 border-t border-slate-800 py-8 md:flex-row md:items-center md:justify-between">
			<div class="space-y-2">
				<p class="text-sm font-semibold text-white"><?php echo esc_html( $webiro_branding['brand_name'] ); ?></p>
				<p class="text-xs text-slate-400">
					<?php
					printf(
						/* translators: %s: current year. */
						esc_html__( '© %s. All rights reserved.', 'webiro-starter-kit' ),
						esc_html( wp_date( 'Y' ) )
					);
					?>
				</p>
			</div>

			<?php if ( has_nav_menu( 'footer' ) || has_nav_menu( 'legal' ) ) : ?>
				<nav class="flex flex-wrap gap-x-5 gap-y-2 text-sm" aria-label="<?php esc_attr_e( 'Footer', 'webiro-starter-kit' ); ?>">
					<?php
					if ( has_nav_menu( 'footer' ) ) {
						wp_nav_menu(
							array(
								'theme_location' => 'footer',
								'container'      => false,
								'menu_class'     => 'flex flex-wrap gap-x-5 gap-y-2',
								'depth'          => 1,
								'fallback_cb'    => false,
							)
						);
					}
					if ( has_nav_menu( 'legal' ) ) {
						wp_nav_menu(
							array(
								'theme_location' => 'legal',
								'container'      => false,
								'menu_class'     => 'flex flex-wrap gap-x-5 gap-y-2',
								'depth'          => 1,
								'fallback_cb'    => false,
							)
						);
					}
					?>
				</nav>
			<?php endif; ?>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
