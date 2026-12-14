<?php
/**
 * Title: Contact — Split
 * Slug: webiro-starter-kit/contact-split
 * Categories: webiro-sections, webiro-cta
 * Keywords: contact, form, details, location
 * Description: Contact details beside a form area placeholder.
 * Viewport Width: 1280
 *
 * @package Webiro_Starter_Kit
 */
?>
<!-- wp:group {"align":"full","className":"bg-slate-50","style":{"spacing":{"padding":{"top":"4rem","bottom":"4rem"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull bg-slate-50" style="padding-top:4rem;padding-bottom:4rem">
	<!-- wp:columns {"className":"gap-10"} -->
	<div class="wp-block-columns gap-10">
		<!-- wp:column {"width":"45%"} -->
		<div class="wp-block-column" style="flex-basis:45%">
			<!-- wp:heading {"level":2,"className":"text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl"} -->
			<h2 class="wp-block-heading text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl"><?php esc_html_e( 'Let’s talk about your project', 'webiro-starter-kit' ); ?></h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"className":"mt-4 text-base leading-7 text-slate-600"} -->
			<p class="mt-4 text-base leading-7 text-slate-600"><?php esc_html_e( 'Add a short expectation for the reply, office hours and the best way to reach you.', 'webiro-starter-kit' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:list {"className":"mt-6 space-y-3 text-sm text-slate-700"} -->
			<ul class="wp-block-list mt-6 space-y-3 text-sm text-slate-700"><li><strong><?php esc_html_e( 'Email:', 'webiro-starter-kit' ); ?></strong> hello@example.com</li><li><strong><?php esc_html_e( 'Phone:', 'webiro-starter-kit' ); ?></strong> +1 555 000 0000</li><li><strong><?php esc_html_e( 'Hours:', 'webiro-starter-kit' ); ?></strong> <?php esc_html_e( 'Monday–Friday, 9:00–17:00', 'webiro-starter-kit' ); ?></li></ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"width":"55%"} -->
		<div class="wp-block-column" style="flex-basis:55%">
			<!-- wp:group {"className":"rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8","layout":{"type":"constrained"}} -->
			<div class="wp-block-group rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
				<!-- wp:paragraph {"className":"text-sm text-slate-500"} -->
				<p class="text-sm text-slate-500"><?php esc_html_e( 'Insert your form plugin shortcode or form block here. Keep the form short: name, email and message are usually enough.', 'webiro-starter-kit' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
