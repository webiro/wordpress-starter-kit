<?php
/**
 * UI Kit carousel: Image gallery carousel.
 *
 * Args: heading, description, post_ids (int[]), product_ids (int[]),
 * items (string[] trusted HTML, takes precedence), autoplay (bool, default
 * false — never autoplay with reduced-motion), class.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

$args = wp_parse_args(
	isset( $args ) && is_array( $args ) ? $args : array(),
	array(
		'heading' => '', 'description' => '', 'post_ids' => array(),
		'product_ids' => array(), 'items' => array(), 'autoplay' => false, 'class' => '',
	)
);

$webiro_items = (array) $args['items'];
if ( empty( $webiro_items ) ) {
	foreach ( (array) $args['post_ids'] as $webiro_pid ) {
		ob_start();
		get_template_part( 'template-parts/cards/articles/standard', null, array( 'post_id' => (int) $webiro_pid ) );
		$webiro_items[] = ob_get_clean();
	}
	foreach ( (array) $args['product_ids'] as $webiro_prid ) {
		ob_start();
		get_template_part( 'template-parts/cards/products/minimal', null, array( 'product_id' => (int) $webiro_prid, 'show_cart' => true ) );
		$webiro_items[] = ob_get_clean();
	}
}
if ( empty( $webiro_items ) ) {
	return;
}
?>
<section class="py-10 <?php echo esc_attr( $args['class'] ); ?>">
	<div class="<?php echo esc_attr( webiro_theme_container_class() ); ?>">
		<?php if ( '' !== $args['heading'] ) { webiro_component_section_heading( array( 'title' => $args['heading'], 'description' => $args['description'] ) ); } ?>
		<div class="mt-6">
			<?php webiro_component_carousel( array( 'items' => $webiro_items, 'label' => $args['heading'] ? $args['heading'] : __( 'Carousel', 'webiro-starter-kit' ), 'id' => 'wb-carousel-Image gallery carouselSLUG', 'autoplay' => (bool) $args['autoplay'] ) ); ?>
		</div>
	</div>
</section>
