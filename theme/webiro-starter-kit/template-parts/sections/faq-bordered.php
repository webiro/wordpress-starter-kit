<?php
/**
 * UI Kit FAQ variant: Bordered FAQ.
 *
 * Args: items (array of question/answer/open), heading, description, class.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

$args = wp_parse_args(
	isset( $args ) && is_array( $args ) ? $args : array(),
	array( 'items' => array(), 'heading' => '', 'description' => '', 'class' => '' )
);
if ( empty( $args['items'] ) ) {
	return;
}
?>
<section class="py-12 <?php echo esc_attr( $args['class'] ); ?>">
	<div class="<?php echo esc_attr( webiro_theme_container_class() ); ?>">
		<?php if ( '' !== $args['heading'] ) { webiro_component_section_heading( array( 'title' => $args['heading'], 'description' => $args['description'] ) ); } ?>
		<div class="wb-faq-bordered mx-auto mt-8 max-w-3xl divide-y divide-[var(--wb-color-border)] border border-[var(--wb-color-border)]"><?php foreach ( $args['items'] as $webiro_faq_item ) { webiro_component_faq_item( array( 'question' => $webiro_faq_item['question'] ?? '', 'answer' => $webiro_faq_item['answer'] ?? '', 'open' => ! empty( $webiro_faq_item['open'] ), 'class' => '!rounded-none !border-0 !shadow-none mb-3' ) ); } ?></div>
	</div>
</section>
