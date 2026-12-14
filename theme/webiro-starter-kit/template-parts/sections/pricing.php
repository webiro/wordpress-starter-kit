<?php
/**
 * Section: pricing plans.
 *
 * Expected args:
 * - title, description, eyebrow
 * - plans[]: name, price, period, description, features[], cta_label, cta_url, featured, badge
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
		'plans'       => array(),
		'class'       => '',
	)
);

if ( empty( $webiro_args['plans'] ) || ! is_array( $webiro_args['plans'] ) ) {
	return;
}

$webiro_count = count( $webiro_args['plans'] );
$webiro_grid  = 2 === $webiro_count ? 'sm:grid-cols-2' : ( 4 === $webiro_count ? 'sm:grid-cols-2 lg:grid-cols-4' : 'sm:grid-cols-2 lg:grid-cols-3' );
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
			<?php foreach ( $webiro_args['plans'] as $webiro_plan ) : ?>
				<?php webiro_component_pricing_card( is_array( $webiro_plan ) ? $webiro_plan : array() ); ?>
			<?php endforeach; ?>
			<?php unset( $webiro_plan ); ?>
		</div>
	</div>
</section>
