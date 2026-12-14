<?php
/**
 * Default card for posts, custom post types and archives.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( webiro_theme_card_classes() ); ?>>
	<?php webiro_post_thumbnail(); ?>

	<div class="flex flex-1 flex-col p-5 sm:p-6">
		<?php
		$webiro_categories = get_the_category_list( ', ' );
		if ( $webiro_categories && 'post' === get_post_type() ) :
			?>
			<div class="mb-2 text-xs font-medium uppercase tracking-wide text-[var(--wb-color-accent)]">
				<?php echo $webiro_categories; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by core. ?>
			</div>
		<?php endif; ?>

		<h2 class="text-xl font-semibold tracking-tight text-slate-900">
			<a class="hover:text-[var(--wb-color-primary)]" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h2>

		<div class="mt-2 line-clamp-3 text-sm leading-6 text-slate-600">
			<?php the_excerpt(); ?>
		</div>

		<div class="mt-auto pt-5">
			<?php webiro_posted_on(); ?>
			<a class="mt-3 inline-flex items-center gap-1 text-sm font-medium text-[var(--wb-color-primary)] hover:underline" href="<?php the_permalink(); ?>">
				<?php esc_html_e( 'Read more', 'webiro-starter-kit' ); ?>
				<span aria-hidden="true">→</span>
			</a>
		</div>
	</div>
</article>
