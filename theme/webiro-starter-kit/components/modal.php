<?php
/**
 * Component: modal (native <dialog>).
 *
 * Trigger with a button carrying data-webiro-modal-open="ID"; close buttons
 * carry data-webiro-modal-close. Wired in assets/src/js/app.js with a
 * no-JS-friendly fallback (dialog stays hidden without JS by `closedby`
 * semantics — content must also be reachable otherwise).
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'webiro_component_modal' ) ) {
	/**
	 * Render a modal dialog.
	 *
	 * @param array<string, mixed> $args id, title, content (html), class, trigger_label.
	 * @return void
	 */
	function webiro_component_modal( $args = array() ) {
		$args = wp_parse_args(
			$args,
			array(
				'id'           => 'wb-modal',
				'title'        => '',
				'content'      => '',
				'class'        => '',
				'trigger_label' => '',
			)
		);
		$id = sanitize_html_class( $args['id'] );
		if ( '' !== $args['trigger_label'] ) {
			echo '<button type="button" class="inline-flex items-center justify-center rounded-[var(--wb-radius-sm)] bg-[var(--wb-color-accent)] px-5 py-2.5 text-sm font-semibold text-white hover:opacity-90" data-webiro-modal-open="' . esc_attr( $id ) . '" aria-haspopup="dialog">' . esc_html( $args['trigger_label'] ) . '</button>';
		}
		?>
		<dialog id="<?php echo esc_attr( $id ); ?>" class="wb-modal w-[min(92vw,34rem)] rounded-[var(--wb-radius)] border border-[var(--wb-color-border)] bg-white p-0 text-[var(--wb-color-text)] shadow-[var(--wb-shadow-raised)] backdrop:bg-slate-950/60 <?php echo esc_attr( $args['class'] ); ?>" aria-labelledby="<?php echo esc_attr( $id ); ?>-title">
			<div class="flex items-center justify-between gap-4 border-b border-[var(--wb-color-border)] px-6 py-4">
				<h2 id="<?php echo esc_attr( $id ); ?>-title" class="text-lg font-bold text-[var(--wb-color-primary)]"><?php echo esc_html( $args['title'] ); ?></h2>
				<button type="button" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-[var(--wb-color-border)] text-lg leading-none hover:bg-[var(--wb-color-surface)]" data-webiro-modal-close aria-label="<?php esc_attr_e( 'Close', 'webiro-starter-kit' ); ?>">×</button>
			</div>
			<div class="px-6 py-5 text-sm leading-8">
				<?php echo wp_kses_post( $args['content'] ); ?>
			</div>
		</dialog>
		<?php
	}
}
