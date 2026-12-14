<?php
/**
 * Component: empty state.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'webiro_component_empty_state' ) ) {
	/**
	 * Render an empty-state message (no results, empty cart, no posts).
	 *
	 * @param array<string, mixed> $args title, message, action_label, action_url, class.
	 * @return void
	 */
	function webiro_component_empty_state( $args = array() ) {
		$args = wp_parse_args(
			$args,
			array(
				'title'        => '',
				'message'      => '',
				'action_label' => '',
				'action_url'   => '',
				'class'        => '',
			)
		);
		?>
		<div class="border border-dashed border-[var(--wb-color-border)] bg-[var(--wb-color-surface)] px-6 py-10 text-center <?php echo esc_attr( $args['class'] ); ?>">
			<?php if ( '' !== $args['title'] ) : ?>
				<h2 class="text-lg font-bold text-[var(--wb-color-primary)]"><?php echo esc_html( $args['title'] ); ?></h2>
			<?php endif; ?>
			<?php if ( '' !== $args['message'] ) : ?>
				<p class="mx-auto mt-2 max-w-md text-sm leading-7 text-[var(--wb-color-muted)]"><?php echo esc_html( $args['message'] ); ?></p>
			<?php endif; ?>
			<?php if ( '' !== $args['action_label'] && '' !== $args['action_url'] ) : ?>
				<div class="mt-5">
					<?php webiro_component_button( array( 'label' => $args['action_label'], 'url' => $args['action_url'] ) ); ?>
				</div>
			<?php endif; ?>
		</div>
		<?php
	}
}
