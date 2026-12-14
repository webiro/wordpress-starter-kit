<?php
/**
 * WooCommerce My Account presentation.
 *
 * Adds a dashboard shortcut grid above the default account content. Orders,
 * payment methods, downloads, addresses and account details remain owned by
 * WooCommerce endpoints.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

/**
 * Render account shortcut cards on the dashboard endpoint.
 *
 * @return void
 */
function webiro_theme_wc_account_dashboard_cards() {
	if ( ! function_exists( 'wc_get_page_permalink' ) ) {
		return;
	}

	$account_url = wc_get_page_permalink( 'myaccount' );
	$customer_id = get_current_user_id();
	$order_count = $customer_id ? (int) wc_get_customer_order_count( $customer_id ) : 0;
	$downloads   = $customer_id ? wc_get_customer_available_downloads( $customer_id ) : array();
	$downloads   = is_array( $downloads ) ? count( $downloads ) : 0;

	$cards = array(
		array(
			'label' => __( 'Orders', 'webiro-starter-kit' ),
			'value' => sprintf(
				/* translators: %d: number of orders. */
				_n( '%d order', '%d orders', $order_count, 'webiro-starter-kit' ),
				$order_count
			),
			'url'   => wc_get_endpoint_url( 'orders', '', $account_url ),
		),
		array(
			'label' => __( 'Downloads', 'webiro-starter-kit' ),
			'value' => sprintf(
				/* translators: %d: number of available downloads. */
				_n( '%d file', '%d files', $downloads, 'webiro-starter-kit' ),
				$downloads
			),
			'url'   => wc_get_endpoint_url( 'downloads', '', $account_url ),
		),
		array(
			'label' => __( 'Addresses', 'webiro-starter-kit' ),
			'value' => __( 'Billing and shipping', 'webiro-starter-kit' ),
			'url'   => wc_get_endpoint_url( 'edit-address', '', $account_url ),
		),
		array(
			'label' => __( 'Payment methods', 'webiro-starter-kit' ),
			'value' => __( 'Saved payment options', 'webiro-starter-kit' ),
			'url'   => wc_get_endpoint_url( 'payment-methods', '', $account_url ),
		),
		array(
			'label' => __( 'Account details', 'webiro-starter-kit' ),
			'value' => __( 'Name, email and password', 'webiro-starter-kit' ),
			'url'   => wc_get_endpoint_url( 'edit-account', '', $account_url ),
		),
	);

	$contact_url = webiro_theme_find_page_url( array( 'contact-us', 'contact' ) );
	if ( $contact_url ) {
		$cards[] = array(
			'label' => __( 'Support', 'webiro-starter-kit' ),
			'value' => __( 'Ask about an order', 'webiro-starter-kit' ),
			'url'   => $contact_url,
		);
	}
	?>
	<section class="wb-account-cards" aria-label="<?php esc_attr_e( 'Account shortcuts', 'webiro-starter-kit' ); ?>">
		<?php foreach ( $cards as $card ) : ?>
			<a class="wb-account-card" href="<?php echo esc_url( $card['url'] ); ?>">
				<span class="wb-account-card__label"><?php echo esc_html( $card['label'] ); ?></span>
				<span class="wb-account-card__value"><?php echo esc_html( $card['value'] ); ?></span>
				<span class="wb-account-card__arrow" aria-hidden="true">→</span>
			</a>
		<?php endforeach; ?>
	</section>
	<?php
}
add_action( 'woocommerce_account_dashboard', 'webiro_theme_wc_account_dashboard_cards', 5 );

/**
 * Add an order-support note above the orders table.
 *
 * @return void
 */
function webiro_theme_wc_account_orders_note() {
	$contact_url = webiro_theme_find_page_url( array( 'contact-us', 'contact' ) );
	if ( ! $contact_url ) {
		return;
	}
	?>
	<p class="wb-account-note">
		<?php
		printf(
			/* translators: %s: contact page link. */
			esc_html__( 'Need to change or return an order? %s', 'webiro-starter-kit' ),
			'<a href="' . esc_url( $contact_url ) . '">' . esc_html__( 'Contact us', 'webiro-starter-kit' ) . '</a>'
		);
		?>
	</p>
	<?php
}
add_action( 'woocommerce_before_account_orders', 'webiro_theme_wc_account_orders_note', 10 );
