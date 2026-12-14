<?php
/**
 * UI Kit hero variant: Full-width promotional hero.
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
<section class="bg-[var(--wb-color-accent)] text-white">
	<div class="<?php echo esc_attr( webiro_theme_container_class() ); ?> flex flex-col items-start gap-6 py-10 sm:flex-row sm:items-center sm:justify-between sm:py-14">
		<div class="max-w-2xl">
			<?php if ( '' !== $args['title'] ) : ?><h2 class="text-3xl font-bold leading-[var(--wb-line-height-heading)]"><?php echo esc_html( $args['title'] ); ?></h2><?php endif; ?>
			<?php if ( '' !== $args['description'] ) : ?><p class="mt-3 leading-[var(--wb-line-height-body)] text-white/90"><?php echo wp_kses_post( $args['description'] ); ?></p><?php endif; ?>
		</div>
		<div class="flex flex-wrap gap-3">
			<?php if ( $args['primary_label'] && $args['primary_url'] ) { webiro_component_button( array( 'label' => $args['primary_label'], 'url' => $args['primary_url'], 'variant' => 'secondary', 'size' => 'lg' ) ); } ?>
			<?php if ( $args['secondary_label'] && $args['secondary_url'] ) { webiro_component_button( array( 'label' => $args['secondary_label'], 'url' => $args['secondary_url'], 'variant' => 'ghost', 'size' => 'lg' ) ); } ?>
		</div>
	</div>
</section>
