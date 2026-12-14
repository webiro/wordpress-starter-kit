<?php
/**
 * Section: feature/service grid.
 *
 * Expected args:
 * - title, description, eyebrow
 * - columns (2, 3 or 4)
 * - items[]: icon, title, description, link_label, link_url
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

$webiro_args = wp_parse_args(
	isset( $args ) && is_array( $args ) ? $args : array(),
	array(
		'eyebrow'     => '',
		'title'       => '',
		'description' => '',
		'columns'     => 3,
		'items'       => array(),
		'class'       => '',
	)
);

if ( empty( $webiro_args['items'] ) || ! is_array( $webiro_args['items'] ) ) {
	return;
}

$webiro_grid = 2 === (int) $webiro_args['columns']
	? 'sm:grid-cols-2'
	: ( 4 === (int) $webiro_args['columns'] ? 'sm:grid-cols-2 lg:grid-cols-4' : 'sm:grid-cols-2 lg:grid-cols-3' );
?>
<section class="py-16 sm:py-20 <?php echo esc_attr( $webiro_args['class'] ); ?>">
	<div class="<?php echo esc_attr( webiro_theme_container_class() ); ?>">
		<?php
		webiro_component_section_heading(
			array(
				'eyebrow'     => $webiro_args['eyebrow'],
				'title'       => $webiro_args['title'],
				'description' => $webiro_args['description'],
				'align'       => 'center',
			)
		);
		?>
		<div class="mt-10 grid gap-6 <?php echo esc_attr( $webiro_grid ); ?>">
			<?php foreach ( $webiro_args['items'] as $webiro_item ) : ?>
				<?php webiro_component_feature_card( is_array( $webiro_item ) ? $webiro_item : array() ); ?>
			<?php endforeach; ?>
			<?php unset( $webiro_item ); ?>
		</div>
	</div>
</section>
