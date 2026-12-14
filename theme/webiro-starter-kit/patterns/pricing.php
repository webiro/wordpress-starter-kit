<?php
/**
 * Title: Pricing — Three plans
 * Slug: webiro-starter-kit/pricing
 * Categories: webiro-sections, webiro-commerce
 * Keywords: pricing, plans, packages, commerce
 * Description: Three pricing cards with a highlighted middle plan.
 * Viewport Width: 1280
 *
 * @package Webiro_Starter_Kit
 */
?>
<!-- wp:group {"align":"full","className":"bg-white","style":{"spacing":{"padding":{"top":"4rem","bottom":"4rem"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull bg-white" style="padding-top:4rem;padding-bottom:4rem">
	<!-- wp:heading {"textAlign":"center","level":2,"className":"text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl"} -->
	<h2 class="wp-block-heading has-text-align-center text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl"><?php esc_html_e( 'Simple, transparent pricing', 'webiro-starter-kit' ); ?></h2>
	<!-- /wp:heading -->
	<!-- wp:paragraph {"align":"center","className":"mx-auto mt-4 max-w-2xl text-base leading-7 text-slate-600"} -->
	<p class="has-text-align-center mx-auto mt-4 max-w-2xl text-base leading-7 text-slate-600"><?php esc_html_e( 'Show three plans, the value metric and what happens after someone chooses one.', 'webiro-starter-kit' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:columns {"className":"mt-10 gap-6"} -->
	<div class="wp-block-columns mt-10 gap-6">
		<!-- wp:column {"className":"rounded-3xl border border-slate-200 bg-white p-7 shadow-sm"} -->
		<div class="wp-block-column rounded-3xl border border-slate-200 bg-white p-7 shadow-sm">
			<!-- wp:heading {"level":3,"className":"text-lg font-semibold text-slate-900"} -->
			<h3 class="wp-block-heading text-lg font-semibold text-slate-900"><?php esc_html_e( 'Starter', 'webiro-starter-kit' ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"className":"mt-5 text-4xl font-bold tracking-tight text-slate-900"} -->
			<p class="mt-5 text-4xl font-bold tracking-tight text-slate-900">$490</p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"mt-2 text-sm text-slate-500"} -->
			<p class="mt-2 text-sm text-slate-500"><?php esc_html_e( 'one-time', 'webiro-starter-kit' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:list {"className":"mt-6 space-y-3 text-sm text-slate-700"} -->
			<ul class="wp-block-list mt-6 space-y-3 text-sm text-slate-700"><li><?php esc_html_e( 'Five-page site', 'webiro-starter-kit' ); ?></li><li><?php esc_html_e( 'Responsive layout', 'webiro-starter-kit' ); ?></li><li><?php esc_html_e( 'Basic SEO setup', 'webiro-starter-kit' ); ?></li></ul>
			<!-- /wp:list -->
			<!-- wp:buttons {"className":"mt-7"} -->
			<div class="wp-block-buttons mt-7"><!-- wp:button {"className":"w-full rounded-xl border border-slate-300 px-5 py-3 font-semibold text-slate-800"} --><div class="wp-block-button w-full rounded-xl border border-slate-300 px-5 py-3 font-semibold text-slate-800"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Choose Starter', 'webiro-starter-kit' ); ?></a></div><!-- /wp:button --></div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"className":"rounded-3xl border-2 border-[var(--wb-color-primary)] bg-white p-7 shadow-md"} -->
		<div class="wp-block-column rounded-3xl border-2 border-[var(--wb-color-primary)] bg-white p-7 shadow-md">
			<!-- wp:paragraph {"className":"mb-3 inline-flex rounded-full bg-[var(--wb-color-accent)] px-3 py-1 text-xs font-semibold text-white"} -->
			<p class="mb-3 inline-flex rounded-full bg-[var(--wb-color-accent)] px-3 py-1 text-xs font-semibold text-white"><?php esc_html_e( 'Most popular', 'webiro-starter-kit' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"level":3,"className":"text-lg font-semibold text-slate-900"} -->
			<h3 class="wp-block-heading text-lg font-semibold text-slate-900"><?php esc_html_e( 'Growth', 'webiro-starter-kit' ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"className":"mt-5 text-4xl font-bold tracking-tight text-slate-900"} -->
			<p class="mt-5 text-4xl font-bold tracking-tight text-slate-900">$990</p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"mt-2 text-sm text-slate-500"} -->
			<p class="mt-2 text-sm text-slate-500"><?php esc_html_e( 'one-time', 'webiro-starter-kit' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:list {"className":"mt-6 space-y-3 text-sm text-slate-700"} -->
			<ul class="wp-block-list mt-6 space-y-3 text-sm text-slate-700"><li><?php esc_html_e( 'Up to ten pages', 'webiro-starter-kit' ); ?></li><li><?php esc_html_e( 'Custom components', 'webiro-starter-kit' ); ?></li><li><?php esc_html_e( 'WooCommerce ready', 'webiro-starter-kit' ); ?></li><li><?php esc_html_e( 'Analytics setup', 'webiro-starter-kit' ); ?></li></ul>
			<!-- /wp:list -->
			<!-- wp:buttons {"className":"mt-7"} -->
			<div class="wp-block-buttons mt-7"><!-- wp:button {"className":"w-full rounded-xl bg-[var(--wb-color-primary)] px-5 py-3 font-semibold text-white"} --><div class="wp-block-button w-full rounded-xl bg-[var(--wb-color-primary)] px-5 py-3 font-semibold text-white"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Choose Growth', 'webiro-starter-kit' ); ?></a></div><!-- /wp:button --></div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"className":"rounded-3xl border border-slate-200 bg-white p-7 shadow-sm"} -->
		<div class="wp-block-column rounded-3xl border border-slate-200 bg-white p-7 shadow-sm">
			<!-- wp:heading {"level":3,"className":"text-lg font-semibold text-slate-900"} -->
			<h3 class="wp-block-heading text-lg font-semibold text-slate-900"><?php esc_html_e( 'Partner', 'webiro-starter-kit' ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"className":"mt-5 text-4xl font-bold tracking-tight text-slate-900"} -->
			<p class="mt-5 text-4xl font-bold tracking-tight text-slate-900">$1,990</p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"mt-2 text-sm text-slate-500"} -->
			<p class="mt-2 text-sm text-slate-500"><?php esc_html_e( 'from', 'webiro-starter-kit' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:list {"className":"mt-6 space-y-3 text-sm text-slate-700"} -->
			<ul class="wp-block-list mt-6 space-y-3 text-sm text-slate-700"><li><?php esc_html_e( 'Unlimited pages', 'webiro-starter-kit' ); ?></li><li><?php esc_html_e( 'Priority support', 'webiro-starter-kit' ); ?></li><li><?php esc_html_e( 'Quarterly reviews', 'webiro-starter-kit' ); ?></li></ul>
			<!-- /wp:list -->
			<!-- wp:buttons {"className":"mt-7"} -->
			<div class="wp-block-buttons mt-7"><!-- wp:button {"className":"w-full rounded-xl border border-slate-300 px-5 py-3 font-semibold text-slate-800"} --><div class="wp-block-button w-full rounded-xl border border-slate-300 px-5 py-3 font-semibold text-slate-800"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Talk to us', 'webiro-starter-kit' ); ?></a></div><!-- /wp:button --></div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
