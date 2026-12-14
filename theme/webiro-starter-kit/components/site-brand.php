<?php
/**
 * Component: site brand (logo or site name + optional tagline).
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'webiro_component_site_brand' ) ) {
	/**
	 * Render the site brand block used by header/footer UI Kit variants.
	 *
	 * @param array<string, mixed> $args Component arguments: show_tagline (bool), class (string).
	 * @return void
	 */
	function webiro_component_site_brand( $args = array() ) {
		$args = wp_parse_args(
			$args,
			array(
				'show_tagline' => false,
				'class'        => '',
			)
		);
		?>
		<div class="flex min-w-0 items-center gap-3 <?php echo esc_attr( $args['class'] ); ?>">
			<?php if ( has_custom_logo() ) : ?>
				<a class="shrink-0 [&_img]:h-10 [&_img]:w-auto" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
					<?php the_custom_logo(); ?>
				</a>
			<?php else : ?>
				<a class="truncate text-lg font-bold tracking-tight text-[var(--wb-color-primary)]" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<?php echo esc_html( get_bloginfo( 'name' ) ); ?>
				</a>
			<?php endif; ?>
			<?php if ( $args['show_tagline'] ) : ?>
				<?php
				$webiro_tagline = get_bloginfo( 'description', 'display' );
				if ( $webiro_tagline ) :
					?>
					<p class="hidden truncate text-xs text-[var(--wb-color-muted)] md:block"><?php echo esc_html( $webiro_tagline ); ?></p>
				<?php endif; ?>
			<?php endif; ?>
		</div>
		<?php
	}
}
