<?php
/**
 * Title: CTA — Brand band
 * Slug: webiro-starter-kit/cta-band
 * Categories: webiro-cta
 * Keywords: cta, call to action, contact, conversion
 * Description: High-contrast closing call to action with two buttons.
 * Viewport Width: 1280
 *
 * @package Webiro_Starter_Kit
 */
?>
<!-- wp:group {"align":"full","className":"bg-gradient-to-br from-[var(--wb-color-primary)] to-[var(--wb-color-secondary)] text-white","style":{"spacing":{"padding":{"top":"4rem","bottom":"4rem"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull bg-gradient-to-br from-[var(--wb-color-primary)] to-[var(--wb-color-secondary)] text-white" style="padding-top:4rem;padding-bottom:4rem">
	<!-- wp:group {"className":"flex flex-col gap-8 lg:flex-row lg:items-center lg:justify-between","layout":{"type":"constrained"}} -->
	<div class="wp-block-group flex flex-col gap-8 lg:flex-row lg:items-center lg:justify-between">
		<!-- wp:group {"className":"max-w-2xl","layout":{"type":"constrained"}} -->
		<div class="wp-block-group max-w-2xl">
			<!-- wp:heading {"level":2,"className":"text-3xl font-bold tracking-tight sm:text-4xl"} -->
			<h2 class="wp-block-heading text-3xl font-bold tracking-tight sm:text-4xl"><?php esc_html_e( 'Ready for the next step?', 'webiro-starter-kit' ); ?></h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"className":"mt-4 text-base leading-7 text-slate-200"} -->
			<p class="mt-4 text-base leading-7 text-slate-200"><?php esc_html_e( 'Replace this with the action you want a visitor to take. One primary action is usually enough.', 'webiro-starter-kit' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:buttons {"className":"shrink-0"} -->
		<div class="wp-block-buttons shrink-0">
			<!-- wp:button {"className":"rounded-xl bg-[var(--wb-color-accent)] px-6 py-3 font-semibold text-white"} -->
			<div class="wp-block-button rounded-xl bg-[var(--wb-color-accent)] px-6 py-3 font-semibold text-white"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Get started', 'webiro-starter-kit' ); ?></a></div>
			<!-- /wp:button -->
			<!-- wp:button {"className":"rounded-xl border border-white/30 bg-white/5 px-6 py-3 font-semibold text-white"} -->
			<div class="wp-block-button rounded-xl border border-white/30 bg-white/5 px-6 py-3 font-semibold text-white"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Contact us', 'webiro-starter-kit' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
