<?php
/**
 * UI Kit hero variant: Editorial hero.
 *
 * Args: eyebrow, title, description, primary_label, primary_url,
 * secondary_label, secondary_url, image_id, image_url, image_alt, badge.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

$args = wp_parse_args(
	isset( $args ) && is_array( $args ) ? $args : array(),
	array(
		'eyebrow' => '', 'title' => '', 'description' => '',
		'primary_label' => '', 'primary_url' => '',
		'secondary_label' => '', 'secondary_url' => '',
		'image_id' => 0, 'image_url' => '', 'image_alt' => '', 'badge' => '',
	)
);
$webiro_img = '';
if ( $args['image_id'] ) {
	$webiro_img = wp_get_attachment_image( (int) $args['image_id'], 'webiro-hero', false, array( 'class' => 'h-full w-full object-cover', 'alt' => $args['image_alt'] ) );
} elseif ( '' !== $args['image_url'] ) {
	$webiro_img = '<img class="h-full w-full object-cover" src="' . esc_url( $args['image_url'] ) . '" alt="' . esc_attr( $args['image_alt'] ) . '" loading="lazy" decoding="async">';
}
?>
<section class="border-b border-[var(--wb-color-border)] bg-white">
	<div class="<?php echo esc_attr( webiro_theme_container_class() ); ?> py-14 sm:py-20">
		<div class="grid gap-10 lg:grid-cols-12">
			<div class="lg:col-span-7">
				<?php if ( '' !== $args['eyebrow'] ) : ?><p class="text-sm font-semibold tracking-wide text-[var(--wb-color-accent)]"><?php echo esc_html( $args['eyebrow'] ); ?></p><?php endif; ?>
				<?php if ( '' !== $args['title'] ) : ?><h1 class="mt-3 text-4xl font-bold leading-[var(--wb-line-height-heading)] text-[var(--wb-color-text)] sm:text-6xl"><?php echo esc_html( $args['title'] ); ?></h1><?php endif; ?>
				<?php if ( '' !== $args['description'] ) : ?><p class="mt-5 max-w-xl text-lg leading-[var(--wb-line-height-body)] text-[var(--wb-color-muted)]"><?php echo wp_kses_post( $args['description'] ); ?></p><?php endif; ?>
			</div>
			<div class="lg:col-span-5">
				<?php if ( $webiro_img ) : ?><figure class="overflow-hidden rounded-[var(--wb-radius-sm)]"><?php echo $webiro_img; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- attachment image escaped by core. ?></figure><?php endif; ?>
				<?php if ( ( $args['primary_label'] && $args['primary_url'] ) || ( $args['secondary_label'] && $args['secondary_url'] ) ) : ?>
		<div class="mt-8 flex flex-wrap gap-3">
			<?php if ( $args['primary_label'] && $args['primary_url'] ) { webiro_component_button( array( 'label' => $args['primary_label'], 'url' => $args['primary_url'], 'size' => 'lg' ) ); } ?>
			<?php if ( $args['secondary_label'] && $args['secondary_url'] ) { webiro_component_button( array( 'label' => $args['secondary_label'], 'url' => $args['secondary_url'], 'variant' => 'ghost', 'size' => 'lg' ) ); } ?>
		</div>
	<?php endif; ?>
			</div>
		</div>
	</div>
</section>
