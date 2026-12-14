<?php
/**
 * Title: Services — Three cards
 * Slug: webiro-starter-kit/features-grid
 * Categories: webiro-sections
 * Keywords: services, features, cards, grid
 * Description: Three service or feature cards with short descriptions.
 * Viewport Width: 1280
 *
 * @package Webiro_Starter_Kit
 */
?>
<!-- wp:group {"align":"full","className":"bg-white","style":{"spacing":{"padding":{"top":"4rem","bottom":"4rem"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull bg-white" style="padding-top:4rem;padding-bottom:4rem">
	<!-- wp:group {"className":"mx-auto max-w-3xl text-center","layout":{"type":"constrained"}} -->
	<div class="wp-block-group mx-auto max-w-3xl text-center">
		<!-- wp:paragraph {"align":"center","className":"text-xs font-semibold uppercase tracking-[0.18em] text-[var(--wb-color-accent)]"} -->
		<p class="has-text-align-center text-xs font-semibold uppercase tracking-[0.18em] text-[var(--wb-color-accent)]"><?php esc_html_e( 'What we do', 'webiro-starter-kit' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:heading {"textAlign":"center","level":2,"className":"text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl"} -->
		<h2 class="wp-block-heading has-text-align-center text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl"><?php esc_html_e( 'Services built around one clear outcome', 'webiro-starter-kit' ); ?></h2>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"align":"center","className":"mt-4 text-base leading-7 text-slate-600"} -->
		<p class="has-text-align-center mt-4 text-base leading-7 text-slate-600"><?php esc_html_e( 'Use three cards for the main services, then link to a dedicated page for detail and pricing.', 'webiro-starter-kit' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:columns {"className":"mt-10 gap-6"} -->
	<div class="wp-block-columns mt-10 gap-6">
		<!-- wp:column {"className":"rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"} -->
		<div class="wp-block-column rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
			<!-- wp:paragraph {"className":"mb-4 inline-flex h-11 w-11 items-center justify-center rounded-xl bg-slate-100 text-sm font-bold text-[var(--wb-color-primary)]"} -->
			<p class="mb-4 inline-flex h-11 w-11 items-center justify-center rounded-xl bg-slate-100 text-sm font-bold text-[var(--wb-color-primary)]">01</p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"level":3,"className":"text-lg font-semibold text-slate-900"} -->
			<h3 class="wp-block-heading text-lg font-semibold text-slate-900"><?php esc_html_e( 'Strategy', 'webiro-starter-kit' ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"className":"mt-2 text-sm leading-6 text-slate-600"} -->
			<p class="mt-2 text-sm leading-6 text-slate-600"><?php esc_html_e( 'Clarify the audience, offer and next step before design starts.', 'webiro-starter-kit' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"className":"rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"} -->
		<div class="wp-block-column rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
			<!-- wp:paragraph {"className":"mb-4 inline-flex h-11 w-11 items-center justify-center rounded-xl bg-slate-100 text-sm font-bold text-[var(--wb-color-primary)]"} -->
			<p class="mb-4 inline-flex h-11 w-11 items-center justify-center rounded-xl bg-slate-100 text-sm font-bold text-[var(--wb-color-primary)]">02</p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"level":3,"className":"text-lg font-semibold text-slate-900"} -->
			<h3 class="wp-block-heading text-lg font-semibold text-slate-900"><?php esc_html_e( 'Design', 'webiro-starter-kit' ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"className":"mt-2 text-sm leading-6 text-slate-600"} -->
			<p class="mt-2 text-sm leading-6 text-slate-600"><?php esc_html_e( 'Compose from the starter components instead of reinventing every page.', 'webiro-starter-kit' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"className":"rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"} -->
		<div class="wp-block-column rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
			<!-- wp:paragraph {"className":"mb-4 inline-flex h-11 w-11 items-center justify-center rounded-xl bg-slate-100 text-sm font-bold text-[var(--wb-color-primary)]"} -->
			<p class="mb-4 inline-flex h-11 w-11 items-center justify-center rounded-xl bg-slate-100 text-sm font-bold text-[var(--wb-color-primary)]">03</p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"level":3,"className":"text-lg font-semibold text-slate-900"} -->
			<h3 class="wp-block-heading text-lg font-semibold text-slate-900"><?php esc_html_e( 'Delivery', 'webiro-starter-kit' ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"className":"mt-2 text-sm leading-6 text-slate-600"} -->
			<p class="mt-2 text-sm leading-6 text-slate-600"><?php esc_html_e( 'Ship a tested package with local assets and a clear handover.', 'webiro-starter-kit' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
