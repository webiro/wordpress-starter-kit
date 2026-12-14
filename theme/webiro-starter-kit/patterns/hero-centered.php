<?php
/**
 * Title: Hero — Centered
 * Slug: webiro-starter-kit/hero-centered
 * Categories: webiro-hero
 * Keywords: hero, header, intro, landing
 * Description: Centered hero with a short promise, supporting text and two buttons.
 * Viewport Width: 1280
 *
 * @package Webiro_Starter_Kit
 */
?>
<!-- wp:group {"align":"full","className":"bg-gradient-to-br from-slate-950 via-[var(--wb-color-primary)] to-[var(--wb-color-secondary)] text-white","style":{"spacing":{"padding":{"top":"5rem","bottom":"5rem"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull bg-gradient-to-br from-slate-950 via-[var(--wb-color-primary)] to-[var(--wb-color-secondary)] text-white" style="padding-top:5rem;padding-bottom:5rem">
	<!-- wp:group {"className":"mx-auto max-w-3xl text-center","layout":{"type":"constrained"}} -->
	<div class="wp-block-group mx-auto max-w-3xl text-center">
		<!-- wp:paragraph {"className":"text-xs font-semibold uppercase tracking-[0.2em] text-[var(--wb-color-accent)]"} -->
		<p class="text-xs font-semibold uppercase tracking-[0.2em] text-[var(--wb-color-accent)]"><?php esc_html_e( 'Webiro starter kit', 'webiro-starter-kit' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"textAlign":"center","level":2,"className":"text-4xl font-bold tracking-tight sm:text-5xl"} -->
		<h2 class="wp-block-heading has-text-align-center text-4xl font-bold tracking-tight sm:text-5xl"><?php esc_html_e( 'A clear promise goes here', 'webiro-starter-kit' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"align":"center","className":"mt-5 text-lg leading-8 text-slate-200"} -->
		<p class="has-text-align-center mt-5 text-lg leading-8 text-slate-200"><?php esc_html_e( 'Explain who this is for, what changes for them and why it matters. Keep it short enough to scan in a few seconds.', 'webiro-starter-kit' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"className":"mt-8"} -->
		<div class="wp-block-buttons mt-8">
			<!-- wp:button {"className":"rounded-xl bg-[var(--wb-color-accent)] px-6 py-3 font-semibold text-white"} -->
			<div class="wp-block-button rounded-xl bg-[var(--wb-color-accent)] px-6 py-3 font-semibold text-white"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Start here', 'webiro-starter-kit' ); ?></a></div>
			<!-- /wp:button -->

			<!-- wp:button {"className":"rounded-xl border border-white/30 bg-white/5 px-6 py-3 font-semibold text-white"} -->
			<div class="wp-block-button rounded-xl border border-white/30 bg-white/5 px-6 py-3 font-semibold text-white"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'See how it works', 'webiro-starter-kit' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
