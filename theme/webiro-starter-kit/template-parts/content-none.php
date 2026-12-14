<?php
/**
 * Empty state for archives and search.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="mx-auto max-w-2xl rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center">
	<h2 class="text-xl font-semibold text-slate-900"><?php esc_html_e( 'Nothing found', 'webiro-starter-kit' ); ?></h2>
	<p class="mt-2 text-slate-600">
		<?php
		if ( is_search() ) {
			esc_html_e( 'No results matched your search. Try a different keyword.', 'webiro-starter-kit' );
		} else {
			esc_html_e( 'No content has been published here yet.', 'webiro-starter-kit' );
		}
		?>
	</p>
	<div class="mx-auto mt-6 max-w-md text-start"><?php get_search_form(); ?></div>
</section>
