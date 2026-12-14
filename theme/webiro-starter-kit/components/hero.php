<?php
/**
 * Component: hero section.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'webiro_component_hero' ) ) {
	/**
	 * Render a marketing hero with optional media and calls to action.
	 *
	 * @param array<string, mixed> $args Component arguments.
	 * @return void
	 */
	function webiro_component_hero( $args = array() ) {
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
				'image_id'        => 0,
				'image_url'       => '',
				'image_alt'       => '',
				'align'           => 'start',
				'heading_tag'     => 'h1',
				'class'           => '',
			)
		);

		$heading_tag = in_array( $args['heading_tag'], array( 'h1', 'h2', 'h3' ), true ) ? $args['heading_tag'] : 'h1';
		$is_centered = 'center' === $args['align'];
		$has_media   = ( $args['image_id'] || '' !== $args['image_url'] );
		$grid_class  = $has_media ? 'lg:grid-cols-2 lg:items-center' : 'max-w-3xl' . ( $is_centered ? ' mx-auto text-center' : '' );
		?>
		<section class="relative overflow-hidden bg-gradient-to-br from-slate-950 via-[var(--wb-color-primary)] to-[var(--wb-color-secondary)] text-white <?php echo esc_attr( $args['class'] ); ?>">
			<div class="pointer-events-none absolute -end-24 -top-24 h-72 w-72 rounded-full bg-[var(--wb-color-accent)] opacity-20 blur-3xl" aria-hidden="true"></div>
			<div class="pointer-events-none absolute -bottom-32 -start-16 h-80 w-80 rounded-full bg-white opacity-5 blur-3xl" aria-hidden="true"></div>
			<div class="<?php echo esc_attr( webiro_theme_container_class() ); ?> relative py-16 sm:py-20 lg:py-24">
				<div class="grid gap-12 <?php echo esc_attr( $grid_class ); ?>">
					<div>
						<?php if ( '' !== $args['eyebrow'] ) : ?>
							<p class="mb-4 text-xs font-semibold uppercase tracking-[0.2em] text-[var(--wb-color-accent)]">
								<?php echo esc_html( $args['eyebrow'] ); ?>
							</p>
						<?php endif; ?>
						<?php if ( '' !== $args['title'] ) : ?>
							<<?php echo esc_attr( $heading_tag ); ?> class="text-4xl font-bold leading-tight tracking-tight sm:text-5xl">
								<?php echo esc_html( $args['title'] ); ?>
							</<?php echo esc_attr( $heading_tag ); ?>>
						<?php endif; ?>
						<?php if ( '' !== $args['description'] ) : ?>
							<div class="mt-5 max-w-2xl text-lg leading-8 text-slate-200 <?php echo $is_centered ? 'mx-auto' : ''; ?>">
								<?php echo wp_kses_post( $args['description'] ); ?>
							</div>
						<?php endif; ?>

						<?php if ( ( $args['primary_label'] && $args['primary_url'] ) || ( $args['secondary_label'] && $args['secondary_url'] ) ) : ?>
							<div class="mt-8 flex flex-wrap gap-3 <?php echo $is_centered ? 'justify-center' : ''; ?>">
								<?php if ( $args['primary_label'] && $args['primary_url'] ) : ?>
									<a class="inline-flex items-center justify-center rounded-xl bg-[var(--wb-color-accent)] px-6 py-3 font-semibold text-white shadow-lg shadow-slate-950/20 transition hover:opacity-90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white" href="<?php echo esc_url( $args['primary_url'] ); ?>">
										<?php echo esc_html( $args['primary_label'] ); ?>
									</a>
								<?php endif; ?>
								<?php if ( $args['secondary_label'] && $args['secondary_url'] ) : ?>
									<a class="inline-flex items-center justify-center rounded-xl border border-white/30 bg-white/5 px-6 py-3 font-semibold text-white transition hover:bg-white/10" href="<?php echo esc_url( $args['secondary_url'] ); ?>">
										<?php echo esc_html( $args['secondary_label'] ); ?>
									</a>
								<?php endif; ?>
							</div>
						<?php endif; ?>
					</div>

					<?php if ( $has_media ) : ?>
						<div class="relative">
							<div class="overflow-hidden rounded-3xl border border-white/15 bg-white/10 shadow-2xl">
								<?php
								if ( $args['image_id'] ) {
									echo wp_get_attachment_image(
										(int) $args['image_id'],
										'webiro-hero',
										false,
										array(
											'class' => 'h-auto w-full object-cover',
											'alt'   => $args['image_alt'] ? $args['image_alt'] : '',
										)
									);
								} else {
									?>
									<img class="h-auto w-full object-cover" src="<?php echo esc_url( $args['image_url'] ); ?>" alt="<?php echo esc_attr( $args['image_alt'] ); ?>" loading="lazy" decoding="async">
									<?php
								}
								?>
							</div>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</section>
		<?php
	}
}
