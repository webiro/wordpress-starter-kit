<?php
/**
 * Component: button.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'webiro_component_button' ) ) {
	/**
	 * Render a button-styled link or button.
	 *
	 * @param array<string, mixed> $args label, url, variant (primary|secondary|ghost|danger), size (sm|md|lg), class, external (bool).
	 * @return void
	 */
	function webiro_component_button( $args = array() ) {
		$args = wp_parse_args(
			$args,
			array(
				'label'    => '',
				'url'      => '',
				'variant'  => 'primary',
				'size'     => 'md',
				'class'    => '',
				'external' => false,
			)
		);
		if ( '' === $args['label'] ) {
			return;
		}
		$variants = array(
			'primary'   => 'bg-[var(--wb-color-accent)] text-white hover:opacity-90',
			'secondary' => 'bg-[var(--wb-color-primary)] text-white hover:opacity-90',
			'ghost'     => 'border border-[var(--wb-color-border)] bg-white text-[var(--wb-color-text)] hover:bg-[var(--wb-color-surface)]',
			'danger'    => 'bg-red-600 text-white hover:bg-red-700',
		);
		$sizes = array(
			'sm' => 'px-3 py-1.5 text-sm',
			'md' => 'px-5 py-2.5 text-sm',
			'lg' => 'px-7 py-3 text-base',
		);
		$class = 'inline-flex items-center justify-center gap-2 rounded-[var(--wb-radius-sm)] font-semibold transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[var(--wb-color-accent)] '
			. ( $variants[ $args['variant'] ] ?? $variants['primary'] ) . ' '
			. ( $sizes[ $args['size'] ] ?? $sizes['md'] ) . ' ' . $args['class'];

		if ( '' !== $args['url'] ) {
			$rel = $args['external'] ? ' rel="noopener"' : '';
			$target = $args['external'] ? ' target="_blank"' : '';
			echo '<a class="' . esc_attr( $class ) . '" href="' . esc_url( $args['url'] ) . '"' . $target . $rel . '>' . esc_html( $args['label'] ) . '</a>';
		} else {
			echo '<button type="button" class="' . esc_attr( $class ) . '">' . esc_html( $args['label'] ) . '</button>';
		}
	}
}
