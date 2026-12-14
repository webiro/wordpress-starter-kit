<?php
/**
 * Blog index (the page assigned as "Posts page").
 *
 * WordPress uses this template instead of index.php for the posts index. It
 * adds an editorial header, topic links and the shared post card grid.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

$webiro_posts_page = (int) get_option( 'page_for_posts' );
$webiro_blog_title = $webiro_posts_page > 0 ? get_the_title( $webiro_posts_page ) : __( 'Blog', 'webiro-starter-kit' );
$webiro_blog_intro = $webiro_posts_page > 0 ? get_post_field( 'post_excerpt', $webiro_posts_page ) : '';
$webiro_categories = get_categories(
	array(
		'hide_empty' => true,
		'number'     => 8,
	)
);

get_header();
?>
<main id="content">
	<section class="border-b border-slate-200 bg-white">
		<div class="<?php echo esc_attr( webiro_theme_container_class() ); ?> py-12 lg:py-16">
			<div class="max-w-3xl">
				<p class="mb-3 text-xs font-semibold uppercase tracking-[0.2em] text-[var(--wb-color-accent)]"><?php esc_html_e( 'Journal', 'webiro-starter-kit' ); ?></p>
				<h1 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl"><?php echo esc_html( $webiro_blog_title ); ?></h1>
				<p class="mt-4 text-base leading-7 text-slate-600">
					<?php
					echo $webiro_blog_intro
						? esc_html( $webiro_blog_intro )
						: esc_html__( 'Guides, updates and notes from the team.', 'webiro-starter-kit' );
					?>
				</p>
			</div>

			<?php if ( ! empty( $webiro_categories ) && ! is_wp_error( $webiro_categories ) ) : ?>
				<nav class="mt-8 flex flex-wrap gap-2" aria-label="<?php esc_attr_e( 'Blog topics', 'webiro-starter-kit' ); ?>">
					<?php foreach ( $webiro_categories as $webiro_category ) : ?>
						<a class="inline-flex items-center rounded-full border border-slate-200 bg-slate-50 px-4 py-1.5 text-sm font-medium text-slate-700 transition hover:border-[var(--wb-color-primary)] hover:text-[var(--wb-color-primary)]" href="<?php echo esc_url( get_category_link( $webiro_category ) ); ?>">
							<?php echo esc_html( $webiro_category->name ); ?>
						</a>
					<?php endforeach; ?>
				</nav>
			<?php endif; ?>
		</div>
	</section>

	<div class="<?php echo esc_attr( webiro_theme_container_class() ); ?> py-12 lg:py-16">
		<div class="flex flex-col gap-10 lg:flex-row">
			<div class="<?php echo esc_attr( webiro_theme_content_classes() ); ?>">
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
