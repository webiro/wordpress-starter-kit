<?php
/**
 * Component: dropdown.
 *
 * Button + menu using native <details> for no-JS robustness, styled in
 * ui-kit.css. Keyboard: the summary button is focusable; Escape handling is
 * progressive enhancement in app.js.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'webiro_component_dropdown' ) ) {
	/**
	 * Render a dropdown.
	 *
	 * @param array<string, mixed> $args label, items (array of label=>url or label=>array(url,description)), align (start|end), class.
	 * @return void
	 */
	function webiro_component_dropdown( $args = array() ) {
		$args = wp_parse_args(
			$args,
			array(
				'label' => '',
				'items' => array(),
				'align' => 'start',
				'class' => '',
			)
		);
		if ( '' === $args['label'] || empty( $args['items'] ) ) {
			return;
		}
		$align_class = 'end' === $args['align'] ? 'inset-inline-end-0' : 'inset-inline-start-0';
		?>
		<details class="wb-dropdown group relative inline-block <?php echo esc_attr( $args['class'] ); ?>">
			<summary class="inline-flex cursor-pointer list-none items-center gap-2 rounded-[var(--wb-radius-sm)] border border-[var(--wb-color-border)] bg-white px-4 py-2 text-sm font-semibold text-[var(--wb-color-text)] hover:bg-[var(--wb-color-surface)] focus-visible:outline focus-visible:outline-2 focus-visible:outline-[var(--wb-color-accent)]">
				<span><?php echo esc_html( $args['label'] ); ?></span>
				<span aria-hidden="true" class="transition group-open:rotate-180">▾</span>
			</summary>
			<div class="wb-dropdown__menu absolute top-full <?php echo esc_attr( $align_class ); ?> z-[var(--wb-z-dropdown)] mt-2 min-w-52 rounded-[var(--wb-radius-sm)] border border-[var(--wb-color-border)] bg-white p-1.5 shadow-[var(--wb-shadow-raised)]">
				<ul class="space-y-0.5">
					<?php foreach ( $args['items'] as $item_label => $item ) : ?>
						<?php
						$item_url  = is_array( $item ) ? ( $item['url'] ?? '' ) : (string) $item;
						$item_desc = is_array( $item ) ? ( $item['description'] ?? '' ) : '';
						?>
						<li>
							<a class="block rounded px-3 py-2 text-sm text-[var(--wb-color-text)] hover:bg-[var(--wb-color-surface)]" href="<?php echo esc_url( $item_url ); ?>">
								<?php echo esc_html( $item_label ); ?>
								<?php if ( '' !== $item_desc ) : ?>
									<span class="block text-xs text-[var(--wb-color-muted)]"><?php echo esc_html( $item_desc ); ?></span>
								<?php endif; ?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</details>
		<?php
	}
}
