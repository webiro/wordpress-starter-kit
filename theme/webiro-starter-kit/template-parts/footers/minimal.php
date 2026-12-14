<?php
/**
 * UI Kit footer variant: Minimal.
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
<footer class="border-t border-[var(--wb-color-border)] bg-white">
	<div class="<?php echo esc_attr( webiro_theme_container_class() ); ?>">
		<div class="flex flex-col items-center gap-3 py-6 text-center">
			<?php webiro_component_site_brand(); ?>
			<?php if ( $args['show_social'] && ! empty( $args['social'] ) ) : ?>
		<nav aria-label="<?php esc_attr_e( 'Social links', 'webiro-starter-kit' ); ?>">
			<ul class="flex flex-wrap gap-2">
				<?php foreach ( $args['social'] as $webiro_social_label => $webiro_social_url ) : ?>
					<li><a class="inline-flex items-center rounded-full border border-white/25 px-3 py-1 text-sm text-white/90 hover:bg-white/10" href="<?php echo esc_url( $webiro_social_url ); ?>" rel="noopener"><?php echo esc_html( $webiro_social_label ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</nav>
	<?php endif; ?>
			<?php if ( $args['show_credit'] ) : ?>
		<p class="text-xs text-white/60">
			<?php printf( esc_html__( '© %s. All rights reserved.', 'webiro-starter-kit' ), esc_html( wp_date( 'Y' ) ) ); ?>
		</p>
	<?php endif; ?>
		</div>
	</div>
</footer>
