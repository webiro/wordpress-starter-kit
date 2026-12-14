<?php
/**
 * Template Name: Landing Page
 * Template Post Type: page
 *
 * A focused marketing page: hero from the page title/excerpt, editable content,
 * and an action hook for project-specific sections after the content.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="content">
	<?php
	while ( have_posts() ) :
		the_post();

		$webiro_hero = apply_filters(
			'webiro_landing_hero',
			array(
				'eyebrow'         => '',
				'title'           => get_the_title(),
				'description'     => get_the_excerpt(),
				'primary_label'   => '',
				'primary_url'     => '',
				'secondary_label' => '',
				'secondary_url'   => '',
				'image_id'        => get_post_thumbnail_id(),
				'image_alt'       => get_the_title(),
			),
			get_the_ID()
		);

		webiro_component_hero( is_array( $webiro_hero ) ? $webiro_hero : array() );
		?>
		<div class="<?php echo esc_attr( webiro_theme_container_class() ); ?> py-12 lg:py-16">
			<div class="prose prose-slate mx-auto max-w-3xl prose-headings:font-semibold prose-a:text-[var(--wb-color-primary)]">
				<?php the_content(); ?>
			</div>
		</div>
		<?php
		/**
		 * Fires after the landing page content.
		 *
		 * @param int $post_id Current page ID.
		 */
		do_action( 'webiro_landing_after_content', get_the_ID() );
	endwhile;
	?>
</main>
<?php
get_footer();
