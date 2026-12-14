<?php
/**
 * UI Kit FAQ variant: Editorial FAQ.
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
<section class="border-t-2 border-[var(--wb-color-text)] py-12 <?php echo esc_attr( $args['class'] ); ?>">
	<div class="<?php echo esc_attr( webiro_theme_container_class() ); ?>">
		<?php if ( '' !== $args['heading'] ) { webiro_component_section_heading( array( 'title' => $args['heading'], 'description' => $args['description'] ) ); } ?>
		<div class="mt-8 grid gap-x-12 lg:grid-cols-12"><div class="lg:col-span-4"><p class="text-sm leading-7 text-[var(--wb-color-muted)]"><?php esc_html_e( 'Answers, without the sales pitch.', 'webiro-starter-kit' ); ?></p></div><div class="lg:col-span-8"><?php foreach ( $args['items'] as $webiro_faq_item ) { webiro_component_faq_item( array( 'question' => $webiro_faq_item['question'] ?? '', 'answer' => $webiro_faq_item['answer'] ?? '', 'open' => ! empty( $webiro_faq_item['open'] ), 'class' => '!rounded-none !border-0 !shadow-none border-b mb-3' ) ); } ?></div></div>
	</div>
</section>
