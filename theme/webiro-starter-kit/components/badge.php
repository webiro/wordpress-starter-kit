<?php
/**
 * Component: badge.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'webiro_component_badge' ) ) {
	/**
	 * Render a small status/category badge. Never colour-only: the text carries the meaning.
	 *
	 * @param array<string, mixed> $args label, variant (accent|primary|muted|success|warning|danger), class.
	 * @return void
	 */
	function webiro_component_badge( $args = array() ) {
		$args = wp_parse_args(
			$args,
			array(
				'label'   => '',
				'variant' => 'muted',
				'class'   => '',
			)
		);
		if ( '' === $args['label'] ) {
			return;
		}
		$variants = array(
			'accent'  => 'bg-[var(--wb-color-accent)] text-white',
			'primary' => 'bg-[var(--wb-color-primary)] text-white',
			'muted'   => 'bg-[var(--wb-color-surface)] text-[var(--wb-color-text)] border border-[var(--wb-color-border)]',
			'success' => 'bg-emerald-100 text-emerald-900',
			'warning' => 'bg-amber-100 text-amber-900',
			'danger'  => 'bg-red-600 text-white',
		);
		$class = 'inline-flex items-center gap-1 rounded-[var(--wb-radius-sm)] px-2 py-0.5 text-xs font-semibold '
			. ( $variants[ $args['variant'] ] ?? $variants['muted'] ) . ' ' . $args['class'];
		echo '<span class="' . esc_attr( $class ) . '">' . esc_html( $args['label'] ) . '</span>';
	}
}
