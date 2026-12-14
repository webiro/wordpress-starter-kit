<?php
/**
 * Component: search form.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'webiro_component_search_form' ) ) {
	/**
	 * Render a search form.
	 *
	 * @param array<string, mixed> $args id, placeholder, compact (bool), class, action (url override).
	 * @return void
	 */
	function webiro_component_search_form( $args = array() ) {
		$args = wp_parse_args(
			$args,
			array(
				'id'          => 'wb-search',
				'placeholder' => '',
				'compact'     => false,
				'class'       => '',
				'action'      => '',
			)
		);
		$id          = sanitize_html_class( $args['id'] ) . '-input';
		$placeholder = $args['placeholder'] ? $args['placeholder'] : __( 'Search…', 'webiro-starter-kit' );
		$action      = $args['action'] ? $args['action'] : home_url( '/' );
		?>
		<form role="search" method="get" action="<?php echo esc_url( $action ); ?>" class="flex items-center gap-2 <?php echo esc_attr( $args['class'] ); ?>">
			<label class="sr-only" for="<?php echo esc_attr( $id ); ?>"><?php esc_html_e( 'Search', 'webiro-starter-kit' ); ?></label>
			<input id="<?php echo esc_attr( $id ); ?>" class="w-full rounded-[var(--wb-radius-sm)] border border-[var(--wb-color-border)] bg-white px-3 py-2 text-sm text-[var(--wb-color-text)] focus:border-[var(--wb-color-accent)] focus:outline-none" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php echo esc_attr( $placeholder ); ?>">
			<?php if ( ! $args['compact'] ) : ?>
				<button class="shrink-0 rounded-[var(--wb-radius-sm)] bg-[var(--wb-color-primary)] px-4 py-2 text-sm font-semibold text-white hover:opacity-90" type="submit"><?php esc_html_e( 'Search', 'webiro-starter-kit' ); ?></button>
			<?php endif; ?>
		</form>
		<?php
	}
}
