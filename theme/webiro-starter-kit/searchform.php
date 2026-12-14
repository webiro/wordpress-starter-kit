<?php
/**
 * Search form.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

$webiro_search_id = wp_unique_id( 'webiro-search-' );
?>
<form role="search" method="get" class="flex w-full gap-2" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="sr-only" for="<?php echo esc_attr( $webiro_search_id ); ?>"><?php esc_html_e( 'Search for:', 'webiro-starter-kit' ); ?></label>
	<input
		type="search"
		id="<?php echo esc_attr( $webiro_search_id ); ?>"
		class="min-w-0 flex-1 rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-slate-900 placeholder:text-slate-400 focus:border-[var(--wb-color-primary)] focus:outline-none focus:ring-2 focus:ring-[var(--wb-color-primary)]/20"
		value="<?php echo esc_attr( get_search_query() ); ?>"
		name="s"
		placeholder="<?php esc_attr_e( 'Search…', 'webiro-starter-kit' ); ?>"
	/>
	<button type="submit" class="rounded-lg bg-[var(--wb-color-primary)] px-4 py-2.5 font-medium text-white transition hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-[var(--wb-color-primary)] focus:ring-offset-2">
		<?php esc_html_e( 'Search', 'webiro-starter-kit' ); ?>
	</button>
</form>
