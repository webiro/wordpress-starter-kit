<?php
/**
 * Section: key figures.
 *
 * Expected args:
 * - title, description, eyebrow
 * - items[]: value, label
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
		'items'       => array(),
		'class'       => '',
	)
);

if ( empty( $webiro_args['items'] ) || ! is_array( $webiro_args['items'] ) ) {
	return;
}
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
		<div class="mt-10">
			<?php webiro_component_stats( array( 'items' => $webiro_args['items'] ) ); ?>
		</div>
	</div>
</section>
