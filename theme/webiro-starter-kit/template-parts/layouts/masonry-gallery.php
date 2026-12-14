<?php
/**
 * UI Kit layout: Image gallery masonry (CSS columns, no JS).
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
<div class="columns-2 gap-3 sm:columns-3 lg:columns-4 [&>*]:mb-3 [&>*]:break-inside-avoid <?php echo esc_attr( $args['class'] ); ?>">
	<?php foreach ( $args['items'] as $webiro_item_html ) { echo $webiro_item_html; } // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- produced by card template parts with escaped args. ?>
</div>
