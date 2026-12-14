<?php
/**
 * Component: stats grid.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'webiro_component_stats' ) ) {
	/**
	 * Render a row of key figures.
	 *
	 * @param array<string, mixed> $args Component arguments.
	 * @return void
	 */
	function webiro_component_stats( $args = array() ) {
		$args = wp_parse_args(
			$args,
			array(
				'items' => array(),
				'class' => '',
			)
		);

		if ( empty( $args['items'] ) || ! is_array( $args['items'] ) ) {
			return;
		}
		?>
		<dl class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4 <?php echo esc_attr( $args['class'] ); ?>">
			<?php foreach ( $args['items'] as $item ) : ?>
				<?php
				$item = wp_parse_args(
					is_array( $item ) ? $item : array(),
					array(
						'value' => '',
						'label' => '',
					)
				);
				?>
				<div class="rounded-2xl border border-slate-200 bg-white p-6 text-center shadow-sm">
					<dt class="order-2 mt-2 text-sm text-slate-600"><?php echo esc_html( $item['label'] ); ?></dt>
					<dd class="order-1 text-3xl font-bold tracking-tight text-[var(--wb-color-primary)] sm:text-4xl">
						<?php echo esc_html( $item['value'] ); ?>
					</dd>
				</div>
			<?php endforeach; ?>
		</dl>
		<?php
	}
}
