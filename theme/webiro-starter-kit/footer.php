<?php
/**
 * Site footer — UI Kit corporate design.
 *
 * Brand column, footer/legal menu columns, contact column (details via the
 * `webiro_theme_contact_details` filter), optional footer widget areas and a
 * bottom bar with copyright. Widgets keep working when assigned.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

$webiro_footer_widgets = is_active_sidebar( 'footer-1' ) || is_active_sidebar( 'footer-2' ) || is_active_sidebar( 'footer-3' );
$webiro_branding       = webiro_theme_get_branding();
$webiro_fdetails       = apply_filters(
	'webiro_theme_contact_details',
	array(
		'email'   => get_option( 'admin_email' ),
		'phone'   => '',
		'address' => '',
		'hours'   => '',
	)
);
$webiro_fdetails = is_array( $webiro_fdetails ) ? $webiro_fdetails : array();
$webiro_credit   = function_exists( 'webiro_core_get_credit_html' ) ? webiro_core_get_credit_html() : '';
?>
<footer class="mt-20 bg-[var(--wb-color-primary)] text-white">
	<?php if ( $webiro_footer_widgets ) : ?>
		<div class="<?php echo esc_attr( webiro_theme_container_class() ); ?> grid gap-8 border-b border-white/15 py-10 sm:grid-cols-2 lg:grid-cols-3">
			<?php for ( $webiro_column = 1; $webiro_column <= 3; $webiro_column++ ) : ?>
				<?php if ( is_active_sidebar( 'footer-' . $webiro_column ) ) : ?>
					<div class="text-sm [&_a]:text-white/85 [&_a:hover]:text-white [&_li]:mb-2 [&_ul]:list-none [&_ul]:p-0">
						<?php dynamic_sidebar( 'footer-' . $webiro_column ); ?>
					</div>
				<?php endif; ?>
			<?php endfor; ?>
			<?php unset( $webiro_column ); ?>
		</div>
	<?php endif; ?>

	<div class="<?php echo esc_attr( webiro_theme_container_class() ); ?> grid gap-10 py-12 sm:grid-cols-2 lg:grid-cols-4">
		<div>
			<p class="text-lg font-bold"><?php echo esc_html( $webiro_branding['brand_name'] ); ?></p>
			<?php
			$webiro_fdesc = get_bloginfo( 'description', 'display' );
			if ( $webiro_fdesc ) :
				?>
				<p class="mt-3 max-w-xs text-sm leading-7 text-white/70"><?php echo esc_html( $webiro_fdesc ); ?></p>
			<?php endif; ?>
			<?php if ( '' !== $webiro_credit ) : ?>
				<p class="mt-4 text-xs text-white/60"><?php echo wp_kses_post( $webiro_credit ); ?></p>
			<?php endif; ?>
		</div>

		<?php if ( has_nav_menu( 'footer' ) ) : ?>
			<nav aria-label="<?php esc_attr_e( 'Footer', 'webiro-starter-kit' ); ?>">
				<h2 class="mb-3 text-sm font-semibold"><?php esc_html_e( 'Quick links', 'webiro-starter-kit' ); ?></h2>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'menu_class'     => 'space-y-2 text-sm [&_a]:text-white/80 [&_a:hover]:text-white',
						'depth'          => 1,
						'fallback_cb'    => false,
					)
				);
				?>
			</nav>
		<?php endif; ?>

		<?php if ( has_nav_menu( 'legal' ) ) : ?>
			<nav aria-label="<?php esc_attr_e( 'Legal', 'webiro-starter-kit' ); ?>">
				<h2 class="mb-3 text-sm font-semibold"><?php esc_html_e( 'Legal', 'webiro-starter-kit' ); ?></h2>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'legal',
						'container'      => false,
						'menu_class'     => 'space-y-2 text-sm [&_a]:text-white/80 [&_a:hover]:text-white',
						'depth'          => 1,
						'fallback_cb'    => false,
					)
				);
				?>
			</nav>
		<?php endif; ?>

		<div>
			<h2 class="mb-3 text-sm font-semibold"><?php esc_html_e( 'Contact', 'webiro-starter-kit' ); ?></h2>
			<address class="space-y-2 text-sm not-italic leading-7 text-white/80">
				<?php if ( ! empty( $webiro_fdetails['email'] ) ) : ?>
					<p><a href="mailto:<?php echo esc_attr( $webiro_fdetails['email'] ); ?>"><bdi><?php echo esc_html( $webiro_fdetails['email'] ); ?></bdi></a></p>
				<?php endif; ?>
				<?php if ( ! empty( $webiro_fdetails['phone'] ) ) : ?>
					<p><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $webiro_fdetails['phone'] ) ); ?>"><bdi><?php echo esc_html( $webiro_fdetails['phone'] ); ?></bdi></a></p>
				<?php endif; ?>
				<?php if ( ! empty( $webiro_fdetails['address'] ) ) : ?>
					<p><?php echo esc_html( $webiro_fdetails['address'] ); ?></p>
				<?php endif; ?>
				<?php if ( ! empty( $webiro_fdetails['hours'] ) ) : ?>
					<p><?php echo esc_html( $webiro_fdetails['hours'] ); ?></p>
				<?php endif; ?>
			</address>
		</div>
	</div>

	<div class="border-t border-white/15">
		<div class="<?php echo esc_attr( webiro_theme_container_class() ); ?> flex flex-col items-center justify-between gap-2 py-4 text-center text-xs text-white/60 sm:flex-row sm:text-start">
			<p>
				<?php
				printf(
					/* translators: %s: current year. */
					esc_html__( '© %s. All rights reserved.', 'webiro-starter-kit' ),
					esc_html( wp_date( 'Y' ) )
				);
				?>
			</p>
			<p><bdi><?php echo esc_html( home_url( '/' ) ); ?></bdi></p>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
