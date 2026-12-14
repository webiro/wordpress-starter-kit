<?php
/**
 * Single post template.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="content" class="py-10 lg:py-14">
	<div class="<?php echo esc_attr( webiro_theme_container_class() ); ?>">
		<?php webiro_breadcrumbs(); ?>
		<div class="mx-auto max-w-3xl">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-10' ); ?>>
					<header class="entry-header mb-8">
						<h1 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl"><?php the_title(); ?></h1>
						<div class="mt-4"><?php webiro_posted_on(); ?></div>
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

					<?php webiro_entry_footer(); ?>
				</article>

				<nav class="mt-10 flex flex-col gap-4 border-t border-slate-200 pt-6 sm:flex-row sm:justify-between" aria-label="<?php esc_attr_e( 'Post navigation', 'webiro-starter-kit' ); ?>">
					<div class="text-sm">
						<?php previous_post_link( '%link', '<span class="block text-slate-500">' . esc_html__( 'Previous post', 'webiro-starter-kit' ) . '</span><span class="font-medium text-slate-900 hover:text-[var(--wb-color-primary)]">%title</span>' ); ?>
					</div>
					<div class="text-sm sm:text-end">
						<?php next_post_link( '%link', '<span class="block text-slate-500">' . esc_html__( 'Next post', 'webiro-starter-kit' ) . '</span><span class="font-medium text-slate-900 hover:text-[var(--wb-color-primary)]">%title</span>' ); ?>
					</div>
				</nav>

				<?php
				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
			endwhile;
			?>
		</div>
	</div>
</main>
<?php
get_footer();
