<?php
/**
 * Component: alert message.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'webiro_component_alert' ) ) {
	/**
	 * Render an alert with a text label (never colour-only meaning).
	 *
	 * @param array<string, mixed> $args message, type (info|success|warning|error), title, class.
	 * @return void
	 */
	function webiro_component_alert( $args = array() ) {
		$args = wp_parse_args(
			$args,
			array(
				'message' => '',
				'type'    => 'info',
				'title'   => '',
				'class'   => '',
			)
		);
		if ( '' === $args['message'] && '' === $args['title'] ) {
			return;
		}
		$styles = array(
			'info'    => 'border-[var(--wb-color-border)] bg-[var(--wb-color-surface)] text-[var(--wb-color-text)]',
			'success' => 'border-emerald-300 bg-emerald-50 text-emerald-900',
			'warning' => 'border-amber-300 bg-amber-50 text-amber-900',
			'error'   => 'border-red-300 bg-red-50 text-red-900',
		);
		$role = 'error' === $args['type'] ? 'role="alert"' : 'role="status"';
		$message = '' !== $args['message'] ? wp_kses_post( $args['message'] ) : '';
		echo '<div ' . $role . ' class="rounded-[var(--wb-radius-sm)] border px-4 py-3 text-sm leading-7 '
			. esc_attr( $styles[ $args['type'] ] ?? $styles['info'] ) . ' ' . esc_attr( $args['class'] ) . '">';
		if ( '' !== $args['title'] ) {
			echo '<strong class="block font-semibold">' . esc_html( $args['title'] ) . '</strong>';
		}
		if ( '' !== $message ) {
			echo '<span>' . $message . '</span>';
		}
		echo '</div>';
	}
}
