<?php
/**
 * Archive template: categories, tags, taxonomies, authors, dates and CPT archives.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="content" class="py-10 lg:py-14">
	<div class="<?php echo esc_attr( webiro_theme_container_class() ); ?>">
		<?php webiro_breadcrumbs(); ?>
		<div class="flex flex-col gap-10 lg:flex-row">
			<div class="<?php echo esc_attr( webiro_theme_content_classes() ); ?>">
				<header class="mb-8 max-w-3xl">
					<h1 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">
						<?php the_archive_title(); ?>
					</h1>
					<?php the_archive_description( '<div class="prose prose-slate mt-3 max-w-none">', '</div>' ); ?>
				</header>

				<?php if ( have_posts() ) : ?>
					<div class="<?php echo esc_attr( webiro_theme_grid_classes() ); ?>">
						<?php
						while ( have_posts() ) :
							the_post();
							get_template_part( 'template-parts/content', get_post_type() );
						endwhile;
						?>
					</div>
					<?php webiro_pagination(); ?>
				<?php else : ?>
					<?php get_template_part( 'template-parts/content', 'none' ); ?>
				<?php endif; ?>
			</div>

			<?php get_sidebar(); ?>
		</div>
	</div>
</main>
<?php
get_footer();
