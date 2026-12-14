<?php
/**
 * Section: contact panel.
 *
 * Expected args:
 * - eyebrow, title, description
 * - items[]: label, value, url
 * - shortcode (optional form shortcode)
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
		'shortcode'   => '',
		'class'       => '',
	)
);
?>
<section class="py-16 sm:py-20 <?php echo esc_attr( $webiro_args['class'] ); ?>">
	<div class="<?php echo esc_attr( webiro_theme_container_class() ); ?>">
		<?php webiro_component_contact_panel( $webiro_args ); ?>
	</div>
</section>
