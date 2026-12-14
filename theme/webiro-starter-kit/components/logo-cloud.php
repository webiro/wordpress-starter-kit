<?php
/**
 * Component: logo cloud.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'webiro_component_logo_cloud' ) ) {
	/**
	 * Render a row of client or partner logos.
	 *
	 * @param array<string, mixed> $args Component arguments.
	 * @return void
	 */
	function webiro_component_logo_cloud( $args = array() ) {
		$args = wp_parse_args(
			$args,
			array(
				'label' => '',
				'logos' => array(),
				'class' => '',
			)
		);

		if ( empty( $args['logos'] ) || ! is_array( $args['logos'] ) ) {
			return;
		}
		?>
		<div class="rounded-2xl border border-slate-200 bg-white px-6 py-8 shadow-sm <?php echo esc_attr( $args['class'] ); ?>">
			<?php if ( '' !== $args['label'] ) : ?>
				<p class="mb-6 text-center text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">
					<?php echo esc_html( $args['label'] ); ?>
				</p>
			<?php endif; ?>
			<ul class="flex flex-wrap items-center justify-center gap-x-10 gap-y-6">
				<?php foreach ( $args['logos'] as $logo ) : ?>
					<?php
					$logo = wp_parse_args(
						is_array( $logo ) ? $logo : array(),
						array(
							'url'    => '',
							'alt'    => '',
							'image'  => '',
							'name'   => '',
						)
					);
					?>
					<li class="flex items-center justify-center">
						<?php if ( $logo['url'] ) : ?>
							<a href="<?php echo esc_url( $logo['url'] ); ?>" class="opacity-80 transition hover:opacity-100">
						<?php endif; ?>
						<?php if ( $logo['image'] ) : ?>
							<img class="h-8 w-auto max-w-[9rem] object-contain" src="<?php echo esc_url( $logo['image'] ); ?>" alt="<?php echo esc_attr( $logo['alt'] ? $logo['alt'] : $logo['name'] ); ?>" loading="lazy" decoding="async">
						<?php else : ?>
							<span class="text-base font-semibold tracking-tight text-slate-500"><?php echo esc_html( $logo['name'] ); ?></span>
						<?php endif; ?>
						<?php if ( $logo['url'] ) : ?>
							</a>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
		<?php
	}
}
