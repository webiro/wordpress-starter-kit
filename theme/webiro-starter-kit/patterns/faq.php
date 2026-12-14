<?php
/**
 * Title: FAQ — Accordion
 * Slug: webiro-starter-kit/faq
 * Categories: webiro-sections
 * Keywords: faq, questions, accordion, details
 * Description: Four accessible details/summary questions for service or pricing pages.
 * Viewport Width: 1280
 *
 * @package Webiro_Starter_Kit
 */
?>
<!-- wp:group {"align":"full","className":"bg-slate-50","style":{"spacing":{"padding":{"top":"4rem","bottom":"4rem"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull bg-slate-50" style="padding-top:4rem;padding-bottom:4rem">
	<!-- wp:heading {"textAlign":"center","level":2,"className":"text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl"} -->
	<h2 class="wp-block-heading has-text-align-center text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl"><?php esc_html_e( 'Frequently asked questions', 'webiro-starter-kit' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:group {"className":"mx-auto mt-10 max-w-3xl space-y-3","layout":{"type":"constrained"}} -->
	<div class="wp-block-group mx-auto mt-10 max-w-3xl space-y-3">
		<!-- wp:details {"className":"rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"} -->
		<details class="wp-block-details rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><summary><?php esc_html_e( 'How long does a project take?', 'webiro-starter-kit' ); ?></summary><!-- wp:paragraph {"className":"mt-3 text-sm leading-6 text-slate-600"} --><p class="mt-3 text-sm leading-6 text-slate-600"><?php esc_html_e( 'Replace with a realistic answer. If timelines depend on scope, say what the common ranges are.', 'webiro-starter-kit' ); ?></p><!-- /wp:paragraph --></details>
		<!-- /wp:details -->

		<!-- wp:details {"className":"rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"} -->
		<details class="wp-block-details rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><summary><?php esc_html_e( 'What is included in the price?', 'webiro-starter-kit' ); ?></summary><!-- wp:paragraph {"className":"mt-3 text-sm leading-6 text-slate-600"} --><p class="mt-3 text-sm leading-6 text-slate-600"><?php esc_html_e( 'List what is included and what is not. Clear boundaries prevent support requests later.', 'webiro-starter-kit' ); ?></p><!-- /wp:paragraph --></details>
		<!-- /wp:details -->

		<!-- wp:details {"className":"rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"} -->
		<details class="wp-block-details rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><summary><?php esc_html_e( 'Can we update the site ourselves?', 'webiro-starter-kit' ); ?></summary><!-- wp:paragraph {"className":"mt-3 text-sm leading-6 text-slate-600"} --><p class="mt-3 text-sm leading-6 text-slate-600"><?php esc_html_e( 'Yes. Content, menus, products and Webiro settings are available to the Site Manager role without installation or core-update access.', 'webiro-starter-kit' ); ?></p><!-- /wp:paragraph --></details>
		<!-- /wp:details -->

		<!-- wp:details {"className":"rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"} -->
		<details class="wp-block-details rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><summary><?php esc_html_e( 'Do you offer support after launch?', 'webiro-starter-kit' ); ?></summary><!-- wp:paragraph {"className":"mt-3 text-sm leading-6 text-slate-600"} --><p class="mt-3 text-sm leading-6 text-slate-600"><?php esc_html_e( 'Describe the support window, response expectations and how to request help.', 'webiro-starter-kit' ); ?></p><!-- /wp:paragraph --></details>
		<!-- /wp:details -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
