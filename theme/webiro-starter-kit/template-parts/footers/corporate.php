<?php
/**
 * UI Kit footer variant: Corporate multi-column.
 *
 * Args (all optional): tagline, show_social (bool), social (array of label=>url),
 * contact_email, contact_phone, show_credit (bool).
 * Menus: `footer` and `legal` theme locations when assigned.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

$args = wp_parse_args(
	isset( $args ) && is_array( $args ) ? $args : array(),
	array(
		'tagline'       => '',
		'show_social'   => true,
		'social'        => array(),
		'contact_email' => '',
		'contact_phone' => '',
		'show_credit'   => true,
	)
);

$webiro_branding = webiro_theme_get_branding();
?>
<footer class="bg-[var(--wb-color-primary)] text-white">
	<div class="<?php echo esc_attr( webiro_theme_container_class() ); ?> grid gap-10 py-12 sm:grid-cols-2 lg:grid-cols-4">
		<div>
			<p class="text-lg font-bold"><?php echo esc_html( $webiro_branding['brand_name'] ); ?></p>
			<?php if ( '' !== $args['tagline'] ) : ?><p class="mt-3 text-sm leading-7 text-white/75"><?php echo esc_html( $args['tagline'] ); ?></p><?php endif; ?>
			<div class="mt-4"><?php if ( $args['show_social'] && ! empty( $args['social'] ) ) : ?>
		<nav aria-label="<?php esc_attr_e( 'Social links', 'webiro-starter-kit' ); ?>">
			<ul class="flex flex-wrap gap-2">
				<?php foreach ( $args['social'] as $webiro_social_label => $webiro_social_url ) : ?>
					<li><a class="inline-flex items-center rounded-full border border-white/25 px-3 py-1 text-sm text-white/90 hover:bg-white/10" href="<?php echo esc_url( $webiro_social_url ); ?>" rel="noopener"><?php echo esc_html( $webiro_social_label ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</nav>
	<?php endif; ?></div>
		</div>
		<div>
			<h3 class="mb-3 text-sm font-semibold"><?php esc_html_e( 'Quick links', 'webiro-starter-kit' ); ?></h3>
			<?php if ( has_nav_menu( 'footer' ) ) { wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'menu_class' => 'space-y-2 text-sm', 'depth' => 1, 'fallback_cb' => false ) ); } ?>
		</div>
		<div>
			<h3 class="mb-3 text-sm font-semibold"><?php esc_html_e( 'Legal', 'webiro-starter-kit' ); ?></h3>
			<?php if ( has_nav_menu( 'legal' ) ) { wp_nav_menu( array( 'theme_location' => 'legal', 'container' => false, 'menu_class' => 'flex flex-wrap gap-x-4 text-xs', 'depth' => 1, 'fallback_cb' => false ) ); } ?>
		</div>
		<div>
			<h3 class="mb-3 text-sm font-semibold"><?php esc_html_e( 'Contact', 'webiro-starter-kit' ); ?></h3>
			<address class="space-y-2 text-sm not-italic text-white/85">
				<?php if ( $args['contact_email'] ) : ?><p><a href="mailto:<?php echo esc_attr( $args['contact_email'] ); ?>"><bdi><?php echo esc_html( $args['contact_email'] ); ?></bdi></a></p><?php endif; ?>
				<?php if ( $args['contact_phone'] ) : ?><p><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $args['contact_phone'] ) ); ?>"><bdi><?php echo esc_html( $args['contact_phone'] ); ?></bdi></a></p><?php endif; ?>
			</address>
		</div>
	</div>
	<div class="border-t border-white/15">
		<div class="<?php echo esc_attr( webiro_theme_container_class() ); ?> flex flex-col gap-2 py-4 sm:flex-row sm:items-center sm:justify-between"><?php if ( $args['show_credit'] ) : ?>
		<p class="text-xs text-white/60">
			<?php printf( esc_html__( '© %s. All rights reserved.', 'webiro-starter-kit' ), esc_html( wp_date( 'Y' ) ) ); ?>
		</p>
	<?php endif; ?><?php if ( has_nav_menu( 'legal' ) ) { wp_nav_menu( array( 'theme_location' => 'legal', 'container' => false, 'menu_class' => 'flex flex-wrap gap-x-4 text-xs', 'depth' => 1, 'fallback_cb' => false ) ); } ?></div>
	</div>
</footer>
