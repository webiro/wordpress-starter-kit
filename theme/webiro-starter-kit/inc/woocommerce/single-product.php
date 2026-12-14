<?php
/**
 * WooCommerce single product presentation.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

/**
 * Add practical order information below the add-to-cart form.
 *
 * @return void
 */
function webiro_theme_wc_product_assurances() {
	if ( ! is_product() ) {
		return;
	}

	$account_url = webiro_theme_account_url();
	$contact_url = webiro_theme_find_page_url( array( 'contact-us', 'contact' ) );
	$terms_id    = function_exists( 'wc_get_page_id' ) ? (int) wc_get_page_id( 'terms' ) : 0;
	$terms_url   = $terms_id > 0 ? get_permalink( $terms_id ) : '';
	?>
	<ul class="wb-product-assurances">
		<li>
			<span class="wb-product-assurances__icon" aria-hidden="true">✓</span>
			<span><?php esc_html_e( 'Order confirmation sent by email', 'webiro-starter-kit' ); ?></span>
		</li>
		<?php if ( $account_url ) : ?>
			<li>
				<span class="wb-product-assurances__icon" aria-hidden="true">✓</span>
				<span>
					<?php
					printf(
						/* translators: %s: account page link. */
						esc_html__( 'Track your order from %s', 'webiro-starter-kit' ),
						'<a href="' . esc_url( $account_url ) . '">' . esc_html__( 'your account', 'webiro-starter-kit' ) . '</a>'
					);
					?>
				</span>
			</li>
		<?php endif; ?>
		<?php if ( $contact_url ) : ?>
			<li>
				<span class="wb-product-assurances__icon" aria-hidden="true">✓</span>
				<span>
					<?php
					printf(
						/* translators: %s: contact page link. */
						esc_html__( 'Questions? %s', 'webiro-starter-kit' ),
						'<a href="' . esc_url( $contact_url ) . '">' . esc_html__( 'Contact us', 'webiro-starter-kit' ) . '</a>'
					);
					?>
				</span>
			</li>
		<?php endif; ?>
		<?php if ( $terms_url ) : ?>
			<li>
				<span class="wb-product-assurances__icon" aria-hidden="true">✓</span>
				<span>
					<a href="<?php echo esc_url( $terms_url ); ?>"><?php esc_html_e( 'Read the store terms and policies', 'webiro-starter-kit' ); ?></a>
				</span>
			</li>
		<?php endif; ?>
	</ul>
	<?php
}
add_action( 'woocommerce_single_product_summary', 'webiro_theme_wc_product_assurances', 35 );
