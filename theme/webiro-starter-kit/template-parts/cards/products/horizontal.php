<?php
/**
 * UI Kit product card variant: Horizontal product card.
 *
 * Args: product_id (int, WooCommerce-aware), name, url, image_id, image_url,
 * price, old_price, currency, status_label, rating (0-5), rating_count,
 * show_cart (bool). When product_id is given and WooCommerce is active,
 * values come from the product; explicit args override.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

$args = wp_parse_args(
	isset( $args ) && is_array( $args ) ? $args : array(),
	array(
		'product_id' => 0, 'name' => '', 'url' => '', 'image_id' => 0, 'image_url' => '',
		'price' => 0, 'old_price' => 0, 'currency' => '', 'status_label' => '',
		'rating' => 0, 'rating_count' => 0, 'show_cart' => false,
	)
);

$webiro_product = null;
if ( $args['product_id'] && function_exists( 'wc_get_product' ) ) {
	$webiro_product = wc_get_product( (int) $args['product_id'] );
}
if ( $webiro_product ) {
	$args['name']         = '' !== $args['name'] ? $args['name'] : $webiro_product->get_name();
	$args['url']          = '' !== $args['url'] ? $args['url'] : get_permalink( $webiro_product->get_id() );
	$args['image_id']     = $args['image_id'] ? $args['image_id'] : $webiro_product->get_image_id();
	$args['price']        = $args['price'] ? (float) $args['price'] : (float) $webiro_product->get_price();
	$args['old_price']    = $args['old_price'] ? (float) $args['old_price'] : (float) $webiro_product->get_regular_price();
	$args['currency']     = '' !== $args['currency'] ? $args['currency'] : get_woocommerce_currency_symbol();
	$args['rating']       = $args['rating'] ? (float) $args['rating'] : (float) $webiro_product->get_average_rating();
	$args['rating_count'] = $args['rating_count'] ? (int) $args['rating_count'] : (int) $webiro_product->get_rating_count();
	$args['status_label'] = '' !== $args['status_label'] ? $args['status_label'] : ( $webiro_product->is_in_stock() ? __( 'In stock', 'webiro-starter-kit' ) : __( 'Out of stock', 'webiro-starter-kit' ) );
}
if ( '' === $args['name'] ) {
	return;
}
$webiro_img = '';
if ( $args['image_id'] ) {
	$webiro_img = wp_get_attachment_image( (int) $args['image_id'], 'medium', false, array( 'class' => 'h-full w-full object-cover', 'alt' => $args['name'], 'loading' => 'lazy' ) );
} elseif ( '' !== $args['image_url'] ) {
	$webiro_img = '<img class="h-full w-full object-cover" src="' . esc_url( $args['image_url'] ) . '" alt="' . esc_attr( $args['name'] ) . '" loading="lazy" decoding="async">';
}
$webiro_discount = ( $args['old_price'] > $args['price'] && $args['price'] > 0 )
	? (int) round( ( 1 - ( (float) $args['price'] / (float) $args['old_price'] ) ) * 100 )
	: 0;
$webiro_rating_html = '';
if ( (float) $args['rating'] > 0 ) {
	$webiro_rating_html = '<p class="mt-1 text-xs text-[var(--wb-color-muted)]" aria-label="' . esc_attr( sprintf( __( 'Rated %s out of 5', 'webiro-starter-kit' ), number_format_i18n( (float) $args['rating'], 1 ) ) ) . '"><span aria-hidden="true">' . esc_html( str_repeat( '★', (int) round( (float) $args['rating'] ) ) ) . '</span> ' . esc_html( number_format_i18n( (float) $args['rating'], 1 ) ) . ( $args['rating_count'] ? ' (' . esc_html( number_format_i18n( (int) $args['rating_count'] ) ) . ')' : '' ) . '</p>';
}
$webiro_cart_html = '';
if ( $args['show_cart'] && $webiro_product && function_exists( 'wc_get_cart_url' ) ) {
	$webiro_cart_html = '<a class="mt-3 inline-flex w-full items-center justify-center rounded-[var(--wb-radius-sm)] bg-[var(--wb-color-primary)] px-4 py-2 text-sm font-semibold text-white hover:opacity-90" href="' . esc_url( $webiro_product->add_to_cart_url() ) . '" rel="nofollow">' . esc_html( $webiro_product->add_to_cart_text() ) . '</a>';
}
?>
<article class="wb-product-card flex gap-4 border-b border-[var(--wb-color-border)] py-4">
	<?php if ( $webiro_img ) : ?><a class="block h-24 w-24 shrink-0 overflow-hidden rounded-[var(--wb-radius-sm)] sm:h-28 sm:w-28" href="<?php echo esc_url( $args['url'] ); ?>" tabindex="-1" aria-hidden="true"><?php echo $webiro_img; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- attachment image escaped by core. ?></a><?php endif; ?>
	<div class="min-w-0">
		<h3 class="font-semibold text-[var(--wb-color-text)]"><a class="hover:text-[var(--wb-color-accent)]" href="<?php echo esc_url( $args['url'] ); ?>"><?php echo esc_html( $args['name'] ); ?></a></h3>
		<?php echo $webiro_rating_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts above. ?>
		<div class="mt-1"><?php webiro_component_price( array( 'amount' => $args['price'], 'old_amount' => $args['old_price'], 'currency' => $args['currency'] ) ); ?></div>
		<?php echo $webiro_cart_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WooCommerce add-to-cart URL/text escaped by core. ?>
	</div>
</article>
