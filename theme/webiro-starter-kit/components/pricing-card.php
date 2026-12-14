<?php
/**
 * Component: pricing card.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'webiro_component_pricing_card' ) ) {
	/**
	 * Render a pricing plan card.
	 *
	 * @param array<string, mixed> $args Component arguments.
	 * @return void
	 */
	function webiro_component_pricing_card( $args = array() ) {
		$args = wp_parse_args(
			$args,
			array(
				'name'        => '',
				'price'       => '',
				'period'      => '',
				'description' => '',
				'features'    => array(),
				'cta_label'   => '',
				'cta_url'     => '',
				'featured'    => false,
				'badge'       => '',
				'class'       => '',
			)
		);

		if ( '' === $args['name'] ) {
			return;
		}

		$featured = (bool) $args['featured'];
		$surface  = $featured
			? 'border-[var(--wb-color-primary)] ring-2 ring-[var(--wb-color-primary)]/15'
			: 'border-slate-200';
		$button   = $featured
			? 'bg-[var(--wb-color-primary)] text-white hover:opacity-90'
			: 'border border-slate-300 text-slate-800 hover:bg-slate-50';
		?>
		<article class="relative flex h-full flex-col rounded-3xl border bg-white p-7 shadow-sm <?php echo esc_attr( $surface . ' ' . $args['class'] ); ?>">
			<?php if ( $featured && '' !== $args['badge'] ) : ?>
				<span class="absolute -top-3 end-6 rounded-full bg-[var(--wb-color-accent)] px-3 py-1 text-xs font-semibold text-white">
					<?php echo esc_html( $args['badge'] ); ?>
				</span>
			<?php endif; ?>
			<h3 class="text-lg font-semibold text-slate-900"><?php echo esc_html( $args['name'] ); ?></h3>
			<?php if ( '' !== $args['description'] ) : ?>
				<p class="mt-2 text-sm leading-6 text-slate-600"><?php echo wp_kses_post( $args['description'] ); ?></p>
			<?php endif; ?>
			<?php if ( '' !== $args['price'] ) : ?>
				<p class="mt-5 flex items-baseline gap-1">
					<span class="text-4xl font-bold tracking-tight text-slate-900"><?php echo esc_html( $args['price'] ); ?></span>
					<?php if ( '' !== $args['period'] ) : ?>
						<span class="text-sm text-slate-500"><?php echo esc_html( $args['period'] ); ?></span>
					<?php endif; ?>
				</p>
			<?php endif; ?>
			<?php if ( ! empty( $args['features'] ) && is_array( $args['features'] ) ) : ?>
				<ul class="mt-6 flex-1 space-y-3 text-sm text-slate-700">
					<?php foreach ( $args['features'] as $feature ) : ?>
						<li class="flex gap-2">
							<span class="mt-0.5 text-[var(--wb-color-accent)]" aria-hidden="true">✓</span>
							<span><?php echo esc_html( $feature ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
			<?php if ( $args['cta_label'] && $args['cta_url'] ) : ?>
				<a class="mt-7 inline-flex items-center justify-center rounded-xl px-5 py-3 font-semibold transition <?php echo esc_attr( $button ); ?>" href="<?php echo esc_url( $args['cta_url'] ); ?>">
					<?php echo esc_html( $args['cta_label'] ); ?>
				</a>
			<?php endif; ?>
		</article>
		<?php
	}
}
