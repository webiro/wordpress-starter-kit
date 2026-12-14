<?php
/**
 * Section: FAQ.
 *
 * Expected args:
 * - title, description, eyebrow
 * - items[]: question, answer, open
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
		<div class="mx-auto mt-10 max-w-3xl space-y-3">
			<?php foreach ( $webiro_args['items'] as $webiro_index => $webiro_item ) : ?>
				<?php
				$webiro_item = is_array( $webiro_item ) ? $webiro_item : array();
				if ( ! isset( $webiro_item['open'] ) ) {
					$webiro_item['open'] = 0 === $webiro_index;
				}
				webiro_component_faq_item( $webiro_item );
				?>
			<?php endforeach; ?>
			<?php unset( $webiro_item, $webiro_index ); ?>
		</div>
	</div>
</section>
