<?php
/**
 * Search result card.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( webiro_theme_card_classes() ); ?>>
	<?php webiro_post_thumbnail(); ?>
	<div class="flex flex-1 flex-col p-6">
		<p class="mb-2 text-xs font-medium uppercase tracking-wide text-slate-500">
			<?php echo esc_html( get_post_type_object( get_post_type() )->labels->singular_name ?? get_post_type() ); ?>
		</p>
		<h2 class="text-xl font-semibold tracking-tight text-slate-900">
			<a class="hover:text-[var(--wb-color-primary)]" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h2>
		<div class="mt-2 line-clamp-3 text-sm leading-6 text-slate-600">
			<?php the_excerpt(); ?>
		</div>
		<div class="mt-auto pt-4"><?php webiro_posted_on(); ?></div>
	</div>
</article>
