<?php
/**
 * UI Kit hero variant: Image-based hero.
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
<section class="relative isolate overflow-hidden bg-[var(--wb-color-primary)] text-white">
	<?php if ( $webiro_img ) : ?>
		<div class="absolute inset-0 -z-10" aria-hidden="true"><?php echo $webiro_img; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- attachment image escaped by core. ?><div class="absolute inset-0 bg-[var(--wb-color-primary)] opacity-70"></div></div>
	<?php endif; ?>
	<div class="<?php echo esc_attr( webiro_theme_container_class() ); ?> py-20 sm:py-28">
		<div class="max-w-2xl">
			<?php if ( '' !== $args['badge'] ) { webiro_component_badge( array( 'label' => $args['badge'], 'variant' => 'accent' ) ); } ?>
			<?php if ( '' !== $args['title'] ) : ?><h1 class="mt-4 text-4xl font-bold leading-[var(--wb-line-height-heading)] sm:text-5xl"><?php echo esc_html( $args['title'] ); ?></h1><?php endif; ?>
			<?php if ( '' !== $args['description'] ) : ?><p class="mt-5 text-lg leading-[var(--wb-line-height-body)] text-white/85"><?php echo wp_kses_post( $args['description'] ); ?></p><?php endif; ?>
			<?php if ( ( $args['primary_label'] && $args['primary_url'] ) || ( $args['secondary_label'] && $args['secondary_url'] ) ) : ?>
		<div class="mt-8 flex flex-wrap gap-3">
			<?php if ( $args['primary_label'] && $args['primary_url'] ) { webiro_component_button( array( 'label' => $args['primary_label'], 'url' => $args['primary_url'], 'size' => 'lg' ) ); } ?>
			<?php if ( $args['secondary_label'] && $args['secondary_url'] ) { webiro_component_button( array( 'label' => $args['secondary_label'], 'url' => $args['secondary_url'], 'variant' => 'ghost', 'size' => 'lg' ) ); } ?>
		</div>
	<?php endif; ?>
		</div>
	</div>
</section>
