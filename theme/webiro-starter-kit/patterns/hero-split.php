<?php
/**
 * Title: Hero — Split
 * Slug: webiro-starter-kit/hero-split
 * Categories: webiro-hero
 * Keywords: hero, header, split, image
 * Description: Two-column hero with copy on one side and a visual panel on the other.
 * Viewport Width: 1280
 *
 * @package Webiro_Starter_Kit
 */
?>
<!-- wp:group {"align":"full","className":"bg-slate-50","style":{"spacing":{"padding":{"top":"4rem","bottom":"4rem"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull bg-slate-50" style="padding-top:4rem;padding-bottom:4rem">
	<!-- wp:columns {"verticalAlignment":"center","className":"gap-10"} -->
	<div class="wp-block-columns are-vertically-aligned-center gap-10">
		<!-- wp:column {"verticalAlignment":"center","width":"50%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:50%">
			<!-- wp:paragraph {"className":"text-xs font-semibold uppercase tracking-[0.2em] text-[var(--wb-color-accent)]"} -->
			<p class="text-xs font-semibold uppercase tracking-[0.2em] text-[var(--wb-color-accent)]"><?php esc_html_e( 'For growing teams', 'webiro-starter-kit' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":2,"className":"text-4xl font-bold tracking-tight text-slate-900 sm:text-5xl"} -->
			<h2 class="wp-block-heading text-4xl font-bold tracking-tight text-slate-900 sm:text-5xl"><?php esc_html_e( 'Built for the work you repeat', 'webiro-starter-kit' ); ?></h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"className":"mt-5 text-lg leading-8 text-slate-600"} -->
			<p class="mt-5 text-lg leading-8 text-slate-600"><?php esc_html_e( 'Replace this with the outcome the visitor gets. One idea, one promise, one clear next step.', 'webiro-starter-kit' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:buttons {"className":"mt-8"} -->
			<div class="wp-block-buttons mt-8">
				<!-- wp:button {"className":"rounded-xl bg-[var(--wb-color-primary)] px-6 py-3 font-semibold text-white"} -->
				<div class="wp-block-button rounded-xl bg-[var(--wb-color-primary)] px-6 py-3 font-semibold text-white"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Book a call', 'webiro-starter-kit' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"verticalAlignment":"center","width":"50%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:50%">
			<!-- wp:group {"className":"min-h-72 rounded-3xl bg-gradient-to-br from-[var(--wb-color-primary)] to-[var(--wb-color-secondary)] p-10 text-white shadow-xl","layout":{"type":"constrained"}} -->
			<div class="wp-block-group min-h-72 rounded-3xl bg-gradient-to-br from-[var(--wb-color-primary)] to-[var(--wb-color-secondary)] p-10 text-white shadow-xl">
				<!-- wp:paragraph {"className":"text-sm font-semibold uppercase tracking-[0.18em] text-[var(--wb-color-accent)]"} -->
				<p class="text-sm font-semibold uppercase tracking-[0.18em] text-[var(--wb-color-accent)]"><?php esc_html_e( 'Visual panel', 'webiro-starter-kit' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"className":"mt-4 text-2xl font-semibold leading-snug"} -->
				<p class="mt-4 text-2xl font-semibold leading-snug"><?php esc_html_e( 'Drop in a product shot, illustration or a short proof point.', 'webiro-starter-kit' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
