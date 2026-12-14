<?php
/**
 * WooCommerce cart, checkout and order confirmation presentation.
 *
 * Supports both classic shortcode pages and the Cart/Checkout blocks.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

/**
 * Render the cart → checkout → confirmation progress bar.
 *
 * @param string $active Active step: cart, checkout or done.
 * @return void
 */
function webiro_theme_wc_steps( $active = 'cart' ) {
	$steps = array(
		'cart'     => __( 'Cart', 'webiro-starter-kit' ),
		'checkout' => __( 'Checkout', 'webiro-starter-kit' ),
		'done'     => __( 'Confirmation', 'webiro-starter-kit' ),
	);

	$order    = array_keys( $steps );
	$position = array_search( $active, $order, true );
	$position = false === $position ? 0 : (int) $position;
	?>
	<nav class="wb-checkout-steps" aria-label="<?php esc_attr_e( 'Checkout progress', 'webiro-starter-kit' ); ?>">
		<ol>
			<?php $index = 0; ?>
			<?php foreach ( $steps as $key => $label ) : ?>
				<?php
				$state = 'is-upcoming';
				if ( $index < $position ) {
					$state = 'is-complete';
				} elseif ( $index === $position ) {
					$state = 'is-current';
				}
				?>
				<li class="<?php echo esc_attr( $state ); ?>"<?php echo $index === $position ? ' aria-current="step"' : ''; ?>>
					<span class="wb-checkout-steps__number" aria-hidden="true"><?php echo esc_html( (string) ( $index + 1 ) ); ?></span>
					<span class="wb-checkout-steps__label"><?php echo esc_html( $label ); ?></span>
				</li>
				<?php $index++; ?>
			<?php endforeach; ?>
		</ol>
	</nav>
	<?php
}

/**
 * Print the steps above the classic cart shortcode.
 *
 * @return void
 */
function webiro_theme_wc_cart_steps() {
	webiro_theme_wc_steps( 'cart' );
}
add_action( 'woocommerce_before_cart', 'webiro_theme_wc_cart_steps', 5 );

/**
 * Print the steps above the classic checkout form.
 *
 * @return void
 */
function webiro_theme_wc_checkout_steps() {
	if ( function_exists( 'is_order_received_page' ) && is_order_received_page() ) {
		return;
	}
	webiro_theme_wc_steps( 'checkout' );
}
add_action( 'woocommerce_before_checkout_form', 'webiro_theme_wc_checkout_steps', 5 );

/**
 * Print the steps and next actions on the order confirmation page.
 *
 * @param int $order_id Order ID.
 * @return void
 */
function webiro_theme_wc_order_received( $order_id ) {
	if ( ! function_exists( 'is_order_received_page' ) || ! is_order_received_page() ) {
		return;
	}

	webiro_theme_wc_steps( 'done' );

	$account_url = webiro_theme_account_url();
	$contact_url = webiro_theme_find_page_url( array( 'contact-us', 'contact' ) );
	$order       = function_exists( 'wc_get_order' ) ? wc_get_order( $order_id ) : false;
	?>
	<section class="wb-order-next">
		<div>
			<h2 class="wb-order-next__title"><?php esc_html_e( 'What happens next', 'webiro-starter-kit' ); ?></h2>
			<ol class="wb-order-next__list">
				<li><?php esc_html_e( 'You will receive an order confirmation by email.', 'webiro-starter-kit' ); ?></li>
				<li><?php esc_html_e( 'We will let you know when the order is being prepared.', 'webiro-starter-kit' ); ?></li>
				<?php if ( $account_url ) : ?>
					<li>
						<?php
						printf(
							/* translators: %s: account page link. */
							esc_html__( 'You can follow progress from %s.', 'webiro-starter-kit' ),
							'<a href="' . esc_url( $account_url ) . '">' . esc_html__( 'your account', 'webiro-starter-kit' ) . '</a>'
						);
						?>
					</li>
				<?php endif; ?>
			</ol>
		</div>
		<div class="wb-order-next__actions">
			<?php if ( $order instanceof WC_Order ) : ?>
				<span class="wb-order-next__number">
					<?php
					printf(
						/* translators: %s: order number. */
						esc_html__( 'Order %s', 'webiro-starter-kit' ),
						esc_html( $order->get_order_number() )
					);
					?>
				</span>
			<?php endif; ?>
			<?php if ( $account_url ) : ?>
				<a class="wb-button wb-button--primary" href="<?php echo esc_url( $account_url ); ?>"><?php esc_html_e( 'View your orders', 'webiro-starter-kit' ); ?></a>
			<?php endif; ?>
			<?php if ( $contact_url ) : ?>
				<a class="wb-button wb-button--secondary" href="<?php echo esc_url( $contact_url ); ?>"><?php esc_html_e( 'Contact support', 'webiro-starter-kit' ); ?></a>
			<?php endif; ?>
		</div>
	</section>
	<?php
}
add_action( 'woocommerce_thankyou', 'webiro_theme_wc_order_received', 5 );

/**
 * Add a support link below the cart totals.
 *
 * @return void
 */
function webiro_theme_wc_cart_help() {
	$contact_url = webiro_theme_find_page_url( array( 'contact-us', 'contact' ) );
	if ( ! $contact_url ) {
		return;
	}
	?>
	<p class="wb-cart-help">
		<?php
		printf(
			/* translators: %s: contact page link. */
			esc_html__( 'Need help with your order? %s', 'webiro-starter-kit' ),
			'<a href="' . esc_url( $contact_url ) . '">' . esc_html__( 'Contact us', 'webiro-starter-kit' ) . '</a>'
		);
		?>
	</p>
	<?php
}
add_action( 'woocommerce_after_cart_totals', 'webiro_theme_wc_cart_help', 15 );

/**
 * Add a short confirmation note below the classic checkout submit button.
 *
 * @return void
 */
function webiro_theme_wc_checkout_note() {
	?>
	<p class="wb-checkout-note">
		<?php esc_html_e( 'You will receive an order confirmation by email after placing the order.', 'webiro-starter-kit' ); ?>
	</p>
	<?php
}
add_action( 'woocommerce_review_order_after_submit', 'webiro_theme_wc_checkout_note', 10 );

/**
 * Prepend the progress bar to Cart and Checkout blocks.
 *
 * @param string $content Block content.
 * @param array  $block   Parsed block.
 * @return string
 */
function webiro_theme_wc_block_steps( $content, $block ) {
	if ( is_admin() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		return $content;
	}
	if ( empty( $block['blockName'] ) ) {
		return $content;
	}

	ob_start();
	if ( 'woocommerce/cart' === $block['blockName'] && function_exists( 'is_cart' ) && is_cart() ) {
		webiro_theme_wc_steps( 'cart' );
	} elseif ( 'woocommerce/checkout' === $block['blockName'] && function_exists( 'is_checkout' ) && is_checkout() && ! ( function_exists( 'is_order_received_page' ) && is_order_received_page() ) ) {
		webiro_theme_wc_steps( 'checkout' );
	}
	$steps = ob_get_clean();

	if ( '' === $steps ) {
		return $content;
	}

	return $steps . $content;
}
add_filter( 'render_block', 'webiro_theme_wc_block_steps', 10, 2 );
