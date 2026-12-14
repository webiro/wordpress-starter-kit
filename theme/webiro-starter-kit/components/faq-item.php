<?php
/**
 * Component: FAQ item.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'webiro_component_faq_item' ) ) {
	/**
	 * Render an accessible native details/summary FAQ item.
	 *
	 * @param array<string, mixed> $args Component arguments.
	 * @return void
	 */
	function webiro_component_faq_item( $args = array() ) {
		$args = wp_parse_args(
			$args,
			array(
				'question' => '',
				'answer'   => '',
				'open'     => false,
				'class'    => '',
			)
		);

		if ( '' === $args['question'] ) {
			return;
		}
		?>
		<details class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm open:shadow-md <?php echo esc_attr( $args['class'] ); ?>" <?php echo $args['open'] ? 'open' : ''; ?>>
			<summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-start font-semibold text-slate-900">
				<span><?php echo esc_html( $args['question'] ); ?></span>
				<span class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full border border-slate-200 text-slate-500 transition group-open:rotate-45" aria-hidden="true">+</span>
			</summary>
			<div class="mt-3 text-sm leading-6 text-slate-600">
				<?php echo wp_kses_post( wpautop( $args['answer'] ) ); ?>
			</div>
		</details>
		<?php
	}
}
