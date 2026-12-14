<?php
/**
 * Default page template.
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
			get_template_part( 'template-parts/content', 'page' );

			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
		endwhile;
		?>
	</div>
</main>
<?php
get_footer();
