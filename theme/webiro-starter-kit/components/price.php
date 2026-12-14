<?php
/**
 * Component: localized price.
 *
 * Formats amounts with number_format_i18n() so digits/grouping follow the
 * site locale (Persian digits on fa_IR). Latin currency codes are wrapped in
 * <bdi> so bidi order never breaks.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'webiro_component_price' ) ) {
	/**
	 * Render a localized price.
	 *
	 * @param array<string, mixed> $args amount (float), currency (string code/symbol), show_currency (bool), class, old_amount (float, renders struck-through).
	 * @return void
	 */
	function webiro_component_price( $args = array() ) {
		$args = wp_parse_args(
			$args,
			array(
				'amount'        => 0,
				'old_amount'    => 0,
				'currency'      => '',
				'show_currency' => true,
				'class'         => '',
			)
		);
		$amount = (float) $args['amount'];
		if ( $amount <= 0 ) {
			return;
		}
		$format = static function ( $value ) {
			return number_format_i18n( $value, 0 );
		};
		$currency_html = '';
		if ( $args['show_currency'] && '' !== $args['currency'] ) {
			$currency_html = ' <bdi class="text-sm font-normal">' . esc_html( $args['currency'] ) . '</bdi>';
		}
		echo '<span class="inline-flex items-baseline gap-2 ' . esc_attr( $args['class'] ) . '">';
		if ( (float) $args['old_amount'] > $amount ) {
			echo '<del class="text-sm text-[var(--wb-color-muted)]">' . $format( (float) $args['old_amount'] ) . $currency_html . '</del>';
		}
		echo '<span class="font-bold text-[var(--wb-color-primary)]">' . $format( $amount ) . $currency_html . '</span>';
		echo '</span>';
	}
}
