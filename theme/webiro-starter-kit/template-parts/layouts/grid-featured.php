<?php
/**
 * UI Kit layout: Featured content grid (lead item wide).
 *
 * Args: items (string[] trusted HTML from card template parts), class.
 * Render cards into items with get_template_part() + output buffering.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

$args = wp_parse_args(
	isset( $args ) && is_array( $args ) ? $args : array(),
	array( 'items' => array(), 'class' => '' )
);
if ( empty( $args['items'] ) ) {
	return;
}
?>
<div class="grid gap-6 lg:grid-cols-3 [&>*:first-child]:lg:col-span-2 <?php echo esc_attr( $args['class'] ); ?>">
	<?php foreach ( $args['items'] as $webiro_item_html ) { echo $webiro_item_html; } // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- produced by card template parts with escaped args. ?>
</div>
