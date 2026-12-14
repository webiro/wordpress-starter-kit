<?php
/**
 * Title: Proof — Testimonials
 * Slug: webiro-starter-kit/testimonials
 * Categories: webiro-sections
 * Keywords: testimonials, reviews, proof, quotes
 * Description: Three customer quotes with names and roles.
 * Viewport Width: 1280
 *
 * @package Webiro_Starter_Kit
 */
?>
<!-- wp:group {"align":"full","className":"bg-white","style":{"spacing":{"padding":{"top":"4rem","bottom":"4rem"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull bg-white" style="padding-top:4rem;padding-bottom:4rem">
	<!-- wp:heading {"textAlign":"center","level":2,"className":"text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl"} -->
	<h2 class="wp-block-heading has-text-align-center text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl"><?php esc_html_e( 'What clients say', 'webiro-starter-kit' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:columns {"className":"mt-10 gap-6"} -->
	<div class="wp-block-columns mt-10 gap-6">
		<!-- wp:column {"className":"rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"} -->
		<div class="wp-block-column rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
			<!-- wp:quote {"className":"text-base leading-7 text-slate-700"} -->
			<blockquote class="wp-block-quote text-base leading-7 text-slate-700"><p><?php esc_html_e( 'Replace this with a specific result or a sentence the client actually said. Specific quotes are more credible than generic praise.', 'webiro-starter-kit' ); ?></p><cite><?php esc_html_e( 'Client name, Company', 'webiro-starter-kit' ); ?></cite></blockquote>
			<!-- /wp:quote -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"className":"rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"} -->
		<div class="wp-block-column rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
			<!-- wp:quote {"className":"text-base leading-7 text-slate-700"} -->
			<blockquote class="wp-block-quote text-base leading-7 text-slate-700"><p><?php esc_html_e( 'Use two or three short quotes. Pair each one with a name, role and company so visitors can judge relevance.', 'webiro-starter-kit' ); ?></p><cite><?php esc_html_e( 'Client name, Company', 'webiro-starter-kit' ); ?></cite></blockquote>
			<!-- /wp:quote -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"className":"rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"} -->
		<div class="wp-block-column rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
			<!-- wp:quote {"className":"text-base leading-7 text-slate-700"} -->
			<blockquote class="wp-block-quote text-base leading-7 text-slate-700"><p><?php esc_html_e( 'Keep the quote focused on the problem, the change and the outcome. Remove anything that sounds like a brochure.', 'webiro-starter-kit' ); ?></p><cite><?php esc_html_e( 'Client name, Company', 'webiro-starter-kit' ); ?></cite></blockquote>
			<!-- /wp:quote -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
