<?php
/**
 * Component: call to action band.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'webiro_component_cta' ) ) {
	/**
	 * Render a call-to-action band.
	 *
	 * @param array<string, mixed> $args Component arguments.
	 * @return void
	 */
	function webiro_component_cta( $args = array() ) {
		$args = wp_parse_args(
			$args,
			array(
				'eyebrow'         => '',
				'title'           => '',
				'description'     => '',
				'primary_label'   => '',
				'primary_url'     => '',
				'secondary_label' => '',
				'secondary_url'   => '',
				'tone'            => 'brand',
				'class'           => '',
			)
		);

		if ( '' === $args['title'] ) {
			return;
		}

		$is_light = 'light' === $args['tone'];
		$surface  = $is_light
			? 'border border-slate-200 bg-white text-slate-900'
			: 'bg-gradient-to-br from-[var(--wb-color-primary)] to-[var(--wb-color-secondary)] text-white';
		$muted    = $is_light ? 'text-slate-600' : 'text-slate-200';
		$primary  = $is_light
			? 'bg-[var(--wb-color-primary)] text-white hover:opacity-90'
			: 'bg-[var(--wb-color-accent)] text-white hover:opacity-90';
		$second   = $is_light
			? 'border border-slate-300 text-slate-800 hover:bg-slate-50'
			: 'border border-white/30 bg-white/5 text-white hover:bg-white/10';
		?>
		<section class="<?php echo esc_attr( webiro_theme_container_class() . ' ' . $args['class'] ); ?>">
			<div class="rounded-3xl px-6 py-12 sm:px-10 lg:px-14 lg:py-14 <?php echo esc_attr( $surface ); ?>">
				<div class="flex flex-col gap-8 lg:flex-row lg:items-center lg:justify-between">
					<div class="max-w-2xl">
						<?php if ( '' !== $args['eyebrow'] ) : ?>
							<p class="mb-3 text-xs font-semibold uppercase tracking-[0.18em] <?php echo $is_light ? 'text-[var(--wb-color-accent)]' : 'text-[var(--wb-color-accent)]'; ?>">
								<?php echo esc_html( $args['eyebrow'] ); ?>
							</p>
						<?php endif; ?>
						<h2 class="text-3xl font-bold tracking-tight sm:text-4xl"><?php echo esc_html( $args['title'] ); ?></h2>
						<?php if ( '' !== $args['description'] ) : ?>
							<p class="mt-4 text-base leading-7 <?php echo esc_attr( $muted ); ?>"><?php echo wp_kses_post( $args['description'] ); ?></p>
						<?php endif; ?>
					</div>

					<?php if ( ( $args['primary_label'] && $args['primary_url'] ) || ( $args['secondary_label'] && $args['secondary_url'] ) ) : ?>
						<div class="flex shrink-0 flex-wrap gap-3">
							<?php if ( $args['primary_label'] && $args['primary_url'] ) : ?>
								<a class="inline-flex items-center justify-center rounded-xl px-6 py-3 font-semibold shadow-sm transition <?php echo esc_attr( $primary ); ?>" href="<?php echo esc_url( $args['primary_url'] ); ?>">
									<?php echo esc_html( $args['primary_label'] ); ?>
								</a>
							<?php endif; ?>
							<?php if ( $args['secondary_label'] && $args['secondary_url'] ) : ?>
								<a class="inline-flex items-center justify-center rounded-xl px-6 py-3 font-semibold transition <?php echo esc_attr( $second ); ?>" href="<?php echo esc_url( $args['secondary_url'] ); ?>">
									<?php echo esc_html( $args['secondary_label'] ); ?>
								</a>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</section>
		<?php
	}
}
