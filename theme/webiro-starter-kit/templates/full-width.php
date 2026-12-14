<?php
/**
 * Template Name: Full Width
 * Template Post Type: page, post
 *
 * A content-first layout without the blog sidebar.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="content" class="py-10 lg:py-14">
	<div class="<?php echo esc_attr( webiro_theme_container_class() ); ?>">
		<?php webiro_breadcrumbs(); ?>
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'mx-auto max-w-5xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-10' ); ?>>
				<header class="entry-header mb-8">
					<h1 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl"><?php the_title(); ?></h1>
				</header>
				<div class="entry-content prose prose-slate max-w-none prose-headings:font-semibold prose-a:text-[var(--wb-color-primary)]">
					<?php
					the_content();
					wp_link_pages();
					?>
				</div>
			</article>
			<?php
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
		endwhile;
		?>
	</div>
</main>
<?php
get_footer();
