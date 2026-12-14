<?php
/**
 * UI Kit FAQ variant: Two-column FAQ.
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
<section class="py-12 bg-[var(--wb-color-surface)] <?php echo esc_attr( $args['class'] ); ?>">
	<div class="<?php echo esc_attr( webiro_theme_container_class() ); ?>">
		<?php if ( '' !== $args['heading'] ) { webiro_component_section_heading( array( 'title' => $args['heading'], 'description' => $args['description'] ) ); } ?>
		<div class="mt-8 grid gap-3 md:grid-cols-2"><?php foreach ( $args['items'] as $webiro_faq_item ) { webiro_component_faq_item( array( 'question' => $webiro_faq_item['question'] ?? '', 'answer' => $webiro_faq_item['answer'] ?? '', 'open' => ! empty( $webiro_faq_item['open'] ), 'class' => ' mb-3' ) ); } ?></div>
	</div>
</section>
