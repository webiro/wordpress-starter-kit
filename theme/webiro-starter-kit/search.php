<?php
/**
 * Search results template.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="content" class="py-10 lg:py-14">
	<div class="<?php echo esc_attr( webiro_theme_container_class() ); ?>">
		<?php webiro_breadcrumbs(); ?>
		<header class="mb-8 max-w-3xl">
			<h1 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">
				<?php
				printf(
					/* translators: %s: search query. */
					esc_html__( 'Search results for “%s”', 'webiro-starter-kit' ),
					esc_html( get_search_query() )
				);
				?>
			</h1>
			<div class="mt-6 max-w-xl"><?php get_search_form(); ?></div>
		</header>

		<?php if ( have_posts() ) : ?>
			<div class="<?php echo esc_attr( webiro_theme_grid_classes() ); ?>">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/content', 'search' );
				endwhile;
				?>
			</div>
			<?php webiro_pagination(); ?>
		<?php else : ?>
			<?php get_template_part( 'template-parts/content', 'none' ); ?>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
