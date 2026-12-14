<?php
/**
 * Component: newsletter (email capture) form.
 *
 * Presentation only: the form posts to `action` (default: current URL) with a
 * honeypot field. Wire a real handler via the `webiro_newsletter_action`
 * filter or child-theme override; never collect emails without consent text.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'webiro_component_newsletter_form' ) ) {
	/**
	 * Render a newsletter signup form.
	 *
	 * @param array<string, mixed> $args id, title, description, button_label, action, class.
	 * @return void
	 */
	function webiro_component_newsletter_form( $args = array() ) {
		$args = wp_parse_args(
			$args,
			array(
				'id'           => 'wb-newsletter',
				'title'        => '',
				'description'  => '',
				'button_label' => '',
				'action'       => '',
				'class'        => '',
			)
		);
		$id     = sanitize_html_class( $args['id'] );
		$action = $args['action'] ? $args['action'] : '';
		$button = $args['button_label'] ? $args['button_label'] : __( 'Subscribe', 'webiro-starter-kit' );
		?>
		<div class="<?php echo esc_attr( $args['class'] ); ?>">
			<?php if ( '' !== $args['title'] ) : ?>
				<h3 class="text-lg font-bold text-[var(--wb-color-primary)]"><?php echo esc_html( $args['title'] ); ?></h3>
			<?php endif; ?>
			<?php if ( '' !== $args['description'] ) : ?>
				<p class="mt-2 text-sm leading-7 text-[var(--wb-color-muted)]"><?php echo esc_html( $args['description'] ); ?></p>
			<?php endif; ?>
			<form method="post" action="<?php echo esc_url( $action ); ?>" class="mt-4 flex flex-col gap-2 sm:flex-row">
				<label class="sr-only" for="<?php echo esc_attr( $id ); ?>-email"><?php esc_html_e( 'Email address', 'webiro-starter-kit' ); ?></label>
				<input id="<?php echo esc_attr( $id ); ?>-email" class="w-full rounded-[var(--wb-radius-sm)] border border-[var(--wb-color-border)] bg-white px-3 py-2.5 text-sm focus:border-[var(--wb-color-accent)] focus:outline-none" type="email" name="wb_newsletter_email" required autocomplete="email" dir="ltr" placeholder="you@example.com">
				<span class="hidden" aria-hidden="true"><label>Leave this field empty<input type="text" name="wb_newsletter_hp" tabindex="-1" autocomplete="off"></label></span>
				<?php wp_nonce_field( 'webiro_newsletter', 'webiro_newsletter_nonce', false ); ?>
				<button class="shrink-0 rounded-[var(--wb-radius-sm)] bg-[var(--wb-color-accent)] px-5 py-2.5 text-sm font-semibold text-white hover:opacity-90" type="submit"><?php echo esc_html( $button ); ?></button>
			</form>
			<p class="mt-2 text-xs text-[var(--wb-color-muted)]"><?php esc_html_e( 'We only send emails you signed up for. Unsubscribe anytime.', 'webiro-starter-kit' ); ?></p>
		</div>
		<?php
	}
}
