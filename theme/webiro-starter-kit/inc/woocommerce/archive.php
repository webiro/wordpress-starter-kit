<?php
/**
 * WooCommerce catalog presentation: shop, product category and product tag
 * archives.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether the current request is a WooCommerce catalog archive.
 *
 * @return bool
 */
function webiro_theme_wc_is_catalog() {
	return ( function_exists( 'is_shop' ) && is_shop() )
		|| ( function_exists( 'is_product_taxonomy' ) && is_product_taxonomy() );
}

/**
 * Open the catalog hero before WooCommerce prints its title and description.
 *
 * @return void
 */
function webiro_theme_wc_catalog_hero_start() {
	if ( ! webiro_theme_wc_is_catalog() ) {
		return;
	}
	?>
	<section class="wb-shop-hero">
		<div class="wb-shop-hero__glow" aria-hidden="true"></div>
		<div class="wb-shop-hero__inner">
	<?php
}
add_action( 'woocommerce_before_main_content', 'webiro_theme_wc_catalog_hero_start', 10 );

/**
 * Close the catalog hero after WooCommerce prints its title and description.
 *
 * The header is rendered before the shop loop, so the hero closes at the start
 * of the loop (or in the no-products state) to keep valid HTML structure.
 *
 * @return void
 */
function webiro_theme_wc_catalog_hero_end() {
	static $closed = false;

	if ( $closed || ! webiro_theme_wc_is_catalog() ) {
		return;
	}
	$closed = true;
	?>
		</div>
	</section>
	<?php
}
add_action( 'woocommerce_before_shop_loop', 'webiro_theme_wc_catalog_hero_end', 1 );
add_action( 'woocommerce_no_products_found', 'webiro_theme_wc_catalog_hero_end', 1 );

/**
 * Add product category shortcuts on the main shop archive.
 *
 * @return void
 */
function webiro_theme_wc_shop_categories() {
	if ( ! is_shop() || ! taxonomy_exists( 'product_cat' ) ) {
		return;
	}

	$terms = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => true,
			'parent'     => 0,
			'number'     => 8,
			'orderby'    => 'name',
			'order'      => 'ASC',
		)
	);

	if ( is_wp_error( $terms ) || empty( $terms ) ) {
		return;
	}
	?>
	<nav class="wb-shop-categories" aria-label="<?php esc_attr_e( 'Product categories', 'webiro-starter-kit' ); ?>">
		<a class="wb-shop-categories__link is-active" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">
			<?php esc_html_e( 'All products', 'webiro-starter-kit' ); ?>
		</a>
		<?php foreach ( $terms as $term ) : ?>
			<a class="wb-shop-categories__link" href="<?php echo esc_url( get_term_link( $term ) ); ?>">
				<?php echo esc_html( $term->name ); ?>
			</a>
		<?php endforeach; ?>
	</nav>
	<?php
}
add_action( 'woocommerce_before_shop_loop', 'webiro_theme_wc_shop_categories', 5 );

/**
 * Add a short help panel after catalog loops.
 *
 * @return void
 */
function webiro_theme_wc_catalog_support() {
	if ( ! webiro_theme_wc_is_catalog() ) {
		return;
	}

	$account_url = webiro_theme_account_url();
	$contact_url = webiro_theme_find_page_url( array( 'contact-us', 'contact' ) );

	if ( ! $account_url && ! $contact_url ) {
		return;
	}
	?>
	<aside class="wb-shop-support">
		<div>
			<p class="wb-shop-support__eyebrow"><?php esc_html_e( 'Need a hand?', 'webiro-starter-kit' ); ?></p>
			<h2 class="wb-shop-support__title"><?php esc_html_e( 'Order help and product questions', 'webiro-starter-kit' ); ?></h2>
			<p class="wb-shop-support__text"><?php esc_html_e( 'Track an existing order from your account or contact us if you need help choosing a product.', 'webiro-starter-kit' ); ?></p>
		</div>
		<div class="wb-shop-support__actions">
			<?php if ( $account_url ) : ?>
				<a class="wb-button wb-button--primary" href="<?php echo esc_url( $account_url ); ?>"><?php esc_html_e( 'Go to your account', 'webiro-starter-kit' ); ?></a>
			<?php endif; ?>
			<?php if ( $contact_url ) : ?>
				<a class="wb-button wb-button--secondary" href="<?php echo esc_url( $contact_url ); ?>"><?php esc_html_e( 'Contact us', 'webiro-starter-kit' ); ?></a>
			<?php endif; ?>
		</div>
	</aside>
	<?php
}
add_action( 'woocommerce_after_shop_loop', 'webiro_theme_wc_catalog_support', 20 );

/**
 * Add a result count label above the catalog toolbar for clarity.
 *
 * @return void
 */
function webiro_theme_wc_catalog_result_context() {
	if ( ! webiro_theme_wc_is_catalog() ) {
		return;
	}
	?>
	<p class="wb-shop-context">
		<?php
		if ( is_product_taxonomy() ) {
			$term = get_queried_object();
			if ( $term instanceof WP_Term ) {
				printf(
					/* translators: %s: product category or tag name. */
					esc_html__( 'Browsing %s', 'webiro-starter-kit' ),
					'<strong>' . esc_html( $term->name ) . '</strong>'
				);
			}
		} else {
			esc_html_e( 'Browse the full catalog', 'webiro-starter-kit' );
		}
		?>
	</p>
	<?php
}
add_action( 'woocommerce_before_shop_loop', 'webiro_theme_wc_catalog_result_context', 6 );
