<?php
/**
 * Component: contact panel.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'webiro_component_contact_panel' ) ) {
	/**
	 * Render contact details and an optional shortcode area.
	 *
	 * @param array<string, mixed> $args Component arguments.
	 * @return void
	 */
	function webiro_component_contact_panel( $args = array() ) {
		$args = wp_parse_args(
			$args,
			array(
				'eyebrow'     => '',
				'title'       => '',
				'description' => '',
				'items'       => array(),
				'shortcode'   => '',
				'class'       => '',
			)
		);

		if ( '' === $args['title'] && '' === $args['description'] && empty( $args['items'] ) && '' === $args['shortcode'] ) {
			return;
		}
		?>
		<div class="grid gap-8 lg:grid-cols-2 lg:items-start <?php echo esc_attr( $args['class'] ); ?>">
			<div>
				<?php
				webiro_component_section_heading(
					array(
						'eyebrow'     => $args['eyebrow'],
						'title'       => $args['title'],
						'description' => $args['description'],
					)
				);
				?>
				<?php if ( ! empty( $args['items'] ) && is_array( $args['items'] ) ) : ?>
					<ul class="mt-8 space-y-4">
						<?php foreach ( $args['items'] as $item ) : ?>
							<?php
							$item = wp_parse_args(
								is_array( $item ) ? $item : array(),
								array(
									'label' => '',
									'value' => '',
									'url'   => '',
								)
							);
							?>
							<li class="flex gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
								<span class="mt-0.5 text-[var(--wb-color-accent)]" aria-hidden="true">●</span>
								<div>
									<?php if ( '' !== $item['label'] ) : ?>
										<div class="text-xs font-semibold uppercase tracking-wide text-slate-500"><?php echo esc_html( $item['label'] ); ?></div>
									<?php endif; ?>
									<?php if ( $item['url'] ) : ?>
										<a class="font-medium text-slate-900 hover:text-[var(--wb-color-primary)]" href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['value'] ); ?></a>
									<?php else : ?>
										<div class="font-medium text-slate-900"><?php echo esc_html( $item['value'] ); ?></div>
									<?php endif; ?>
								</div>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
			<?php if ( '' !== $args['shortcode'] ) : ?>
				<div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
					<?php echo do_shortcode( wp_kses_post( $args['shortcode'] ) ); ?>
				</div>
			<?php endif; ?>
		</div>
		<?php
	}
}
