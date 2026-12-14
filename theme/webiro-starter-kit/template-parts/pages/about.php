<?php
/**
 * Shared About page layout.
 *
 * Used by the slug templates (page-about.php, page-about-us.php) and the
 * selectable "About Page" template.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

$webiro_contact_url = webiro_theme_find_page_url( array( 'contact-us', 'contact' ) );

get_header();
?>
<main id="content">
	<?php
	while ( have_posts() ) :
		the_post();

		webiro_component_hero(
			array(
				'eyebrow'         => __( 'About us', 'webiro-starter-kit' ),
				'title'           => get_the_title(),
				'description'     => has_excerpt() ? get_the_excerpt() : get_bloginfo( 'description', 'display' ),
				'primary_label'   => $webiro_contact_url ? __( 'Contact us', 'webiro-starter-kit' ) : '',
				'primary_url'     => $webiro_contact_url,
				'image_id'        => get_post_thumbnail_id(),
				'image_alt'       => get_the_title(),
			)
		);
		?>
		<div class="<?php echo esc_attr( webiro_theme_container_class() ); ?> py-12 lg:py-16">
			<div class="prose prose-slate mx-auto max-w-3xl prose-headings:font-semibold prose-a:text-[var(--wb-color-primary)]">
				<?php the_content(); ?>
			</div>
			<?php
			/**
			 * Fires after the About page content.
			 *
			 * @param int $post_id Current page ID.
			 */
			do_action( 'webiro_about_after_content', get_the_ID() );
			?>
		</div>
	<?php endwhile; ?>
</main>
<?php
get_footer();
