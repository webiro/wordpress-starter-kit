<?php
/**
 * Page content.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'mx-auto max-w-3xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-10' ); ?>>
	<header class="entry-header mb-8">
		<h1 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl"><?php the_title(); ?></h1>
	</header>

	<?php webiro_post_thumbnail( 'webiro-hero' ); ?>

	<div class="entry-content prose prose-slate mt-8 max-w-none prose-headings:font-semibold prose-a:text-[var(--wb-color-primary)]">
		<?php
		the_content();
		wp_link_pages(
			array(
				'before' => '<nav class="page-links mt-6 flex flex-wrap gap-2" aria-label="' . esc_attr__( 'Pages', 'webiro-starter-kit' ) . '">',
				'after'  => '</nav>',
			)
		);
		?>
	</div>

	<?php if ( get_edit_post_link() ) : ?>
		<footer class="mt-8 border-t border-slate-200 pt-4 text-sm">
			<?php edit_post_link( __( 'Edit this page', 'webiro-starter-kit' ), '<span class="text-slate-500">', '</span>' ); ?>
		</footer>
	<?php endif; ?>
</article>

