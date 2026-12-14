<?php
/**
 * Component: section heading.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'webiro_component_section_heading' ) ) {
	/**
	 * Render an eyebrow, title and description block.
	 *
	 * @param array<string, mixed> $args Component arguments.
	 * @return void
	 */
	function webiro_component_section_heading( $args = array() ) {
		$args = wp_parse_args(
			$args,
			array(
				'eyebrow'     => '',
				'title'       => '',
				'description' => '',
				'align'       => 'start',
				'heading_tag' => 'h2',
				'class'       => '',
			)
		);

		if ( '' === $args['title'] && '' === $args['description'] && '' === $args['eyebrow'] ) {
			return;
		}

		$align       = 'center' === $args['align'] ? 'text-center mx-auto' : 'text-start';
		$heading_tag = in_array( $args['heading_tag'], array( 'h1', 'h2', 'h3', 'h4' ), true ) ? $args['heading_tag'] : 'h2';
		?>
		<header class="max-w-3xl <?php echo esc_attr( $align . ' ' . $args['class'] ); ?>">
			<?php if ( '' !== $args['eyebrow'] ) : ?>
				<p class="mb-3 text-xs font-semibold uppercase tracking-[0.18em] text-[var(--wb-color-accent)]">
					<?php echo esc_html( $args['eyebrow'] ); ?>
				</p>
			<?php endif; ?>
			<?php if ( '' !== $args['title'] ) : ?>
				<<?php echo esc_attr( $heading_tag ); ?> class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">
					<?php echo esc_html( $args['title'] ); ?>
				</<?php echo esc_attr( $heading_tag ); ?>>
			<?php endif; ?>
			<?php if ( '' !== $args['description'] ) : ?>
				<p class="mt-4 text-base leading-7 text-slate-600">
					<?php echo wp_kses_post( $args['description'] ); ?>
				</p>
			<?php endif; ?>
		</header>
		<?php
	}
}
