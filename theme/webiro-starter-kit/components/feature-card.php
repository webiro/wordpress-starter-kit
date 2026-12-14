<?php
/**
 * Component: feature card.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'webiro_component_feature_card' ) ) {
	/**
	 * Render a feature/service card with an optional index badge and link.
	 *
	 * @param array<string, mixed> $args Component arguments.
	 * @return void
	 */
	function webiro_component_feature_card( $args = array() ) {
		$args = wp_parse_args(
			$args,
			array(
				'icon'       => '',
				'title'      => '',
				'description' => '',
				'link_label' => '',
				'link_url'   => '',
				'class'      => '',
			)
		);

		if ( '' === $args['title'] && '' === $args['description'] ) {
			return;
		}
		?>
		<article class="flex h-full flex-col rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md motion-reduce:transform-none motion-reduce:transition-none <?php echo esc_attr( $args['class'] ); ?>">
			<?php if ( '' !== $args['icon'] ) : ?>
				<span class="mb-4 inline-flex h-11 w-11 items-center justify-center rounded-xl bg-[color-mix(in_srgb,var(--wb-color-accent)_14%,white)] text-sm font-bold text-[var(--wb-color-primary)]" aria-hidden="true">
					<?php echo esc_html( $args['icon'] ); ?>
				</span>
			<?php endif; ?>
			<?php if ( '' !== $args['title'] ) : ?>
				<h3 class="text-lg font-semibold tracking-tight text-slate-900">
					<?php echo esc_html( $args['title'] ); ?>
				</h3>
			<?php endif; ?>
			<?php if ( '' !== $args['description'] ) : ?>
				<p class="mt-2 flex-1 text-sm leading-6 text-slate-600">
					<?php echo wp_kses_post( $args['description'] ); ?>
				</p>
			<?php endif; ?>
			<?php if ( $args['link_label'] && $args['link_url'] ) : ?>
				<a class="mt-5 inline-flex items-center gap-1 text-sm font-semibold text-[var(--wb-color-primary)] hover:underline" href="<?php echo esc_url( $args['link_url'] ); ?>">
					<?php echo esc_html( $args['link_label'] ); ?>
					<span aria-hidden="true">→</span>
				</a>
			<?php endif; ?>
		</article>
		<?php
	}
}
