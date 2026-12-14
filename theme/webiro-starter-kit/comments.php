<?php
/**
 * Comments template.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="mt-12 border-t border-slate-200 pt-8">
	<?php if ( have_comments() ) : ?>
		<h2 class="text-2xl font-semibold text-slate-900">
			<?php
			$webiro_comment_count = get_comments_number();
			printf(
				/* translators: %s: comment count. */
				esc_html( _n( '%s comment', '%s comments', $webiro_comment_count, 'webiro-starter-kit' ) ),
				esc_html( number_format_i18n( $webiro_comment_count ) )
			);
			?>
		</h2>

		<ol class="mt-6 list-none space-y-6 p-0">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 48,
				)
			);
			?>
		</ol>

		<?php
		the_comments_navigation(
			array(
				'prev_text' => esc_html__( 'Older comments', 'webiro-starter-kit' ),
				'next_text' => esc_html__( 'Newer comments', 'webiro-starter-kit' ),
			)
		);
		?>
	<?php endif; ?>

	<?php if ( ! comments_open() && have_comments() ) : ?>
		<p class="mt-6 rounded-lg bg-slate-100 p-4 text-sm text-slate-600"><?php esc_html_e( 'Comments are closed.', 'webiro-starter-kit' ); ?></p>
	<?php endif; ?>

	<?php
	comment_form(
		array(
			'class_form'         => 'mt-6 space-y-4',
			'title_reply_before' => '<h3 class="text-xl font-semibold text-slate-900">',
			'title_reply_after'  => '</h3>',
			'class_submit'       => 'rounded-lg bg-[var(--wb-color-primary)] px-5 py-2.5 font-medium text-white transition hover:opacity-90',
		)
	);
	?>
</section>
