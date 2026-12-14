<?php
/**
 * Section: logo cloud.
 *
 * Expected args:
 * - label
 * - logos[]: name, image, alt, url
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

$webiro_args = wp_parse_args(
	isset( $args ) && is_array( $args ) ? $args : array(),
	array(
		'label' => '',
		'logos' => array(),
		'class' => 'pb-16 sm:pb-20',
	)
);

if ( empty( $webiro_args['logos'] ) || ! is_array( $webiro_args['logos'] ) ) {
	return;
}
?>
<section class="<?php echo esc_attr( $webiro_args['class'] ); ?>">
	<div class="<?php echo esc_attr( webiro_theme_container_class() ); ?>">
		<?php webiro_component_logo_cloud( $webiro_args ); ?>
	</div>
</section>
