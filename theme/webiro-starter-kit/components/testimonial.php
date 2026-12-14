<?php
/**
 * Component: testimonial card.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'webiro_component_testimonial' ) ) {
	/**
	 * Render a testimonial quote card.
	 *
	 * @param array<string, mixed> $args Component arguments.
	 * @return void
	 */
	function webiro_component_testimonial( $args = array() ) {
		$args = wp_parse_args(
			$args,
			array(
				'quote'     => '',
				'name'      => '',
				'role'      => '',
				'avatar_id' => 0,
				'class'     => '',
			)
		);

		if ( '' === $args['quote'] ) {
			return;
		}
		?>
		<figure class="flex h-full flex-col rounded-2xl border border-slate-200 bg-white p-6 shadow-sm <?php echo esc_attr( $args['class'] ); ?>">
			<blockquote class="flex-1 text-base leading-7 text-slate-700">
				<p>“<?php echo esc_html( $args['quote'] ); ?>”</p>
			</blockquote>
			<?php if ( '' !== $args['name'] || $args['avatar_id'] ) : ?>
				<figcaption class="mt-6 flex items-center gap-3 border-t border-slate-100 pt-5">
					<?php if ( $args['avatar_id'] ) : ?>
						<?php echo wp_get_attachment_image( (int) $args['avatar_id'], 'thumbnail', false, array( 'class' => 'h-10 w-10 rounded-full object-cover', 'alt' => '' ) ); ?>
					<?php endif; ?>
					<div>
						<?php if ( '' !== $args['name'] ) : ?>
							<div class="text-sm font-semibold text-slate-900"><?php echo esc_html( $args['name'] ); ?></div>
						<?php endif; ?>
						<?php if ( '' !== $args['role'] ) : ?>
							<div class="text-xs text-slate-500"><?php echo esc_html( $args['role'] ); ?></div>
						<?php endif; ?>
					</div>
				</figcaption>
			<?php endif; ?>
		</figure>
		<?php
	}
}
