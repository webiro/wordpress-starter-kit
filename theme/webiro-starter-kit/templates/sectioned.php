<?php
/**
 * Template Name: Sectioned Page
 * Template Post Type: page
 *
 * Renders page content followed by reusable section parts. Add sections from a
 * child theme or companion plugin:
 *
 * add_filter( 'webiro_page_sections', function ( $sections, $post_id ) {
 *     $sections[] = array(
 *         'part' => 'features',
 *         'args' => array( 'title' => 'What we do', 'items' => array( ... ) ),
 *     );
 *     return $sections;
 * }, 10, 2 );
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
		?>
		<div class="<?php echo esc_attr( webiro_theme_container_class() ); ?> pt-10 lg:pt-14">
			<div class="prose prose-slate mx-auto max-w-3xl prose-headings:font-semibold prose-a:text-[var(--wb-color-primary)]">
				<h1><?php the_title(); ?></h1>
				<?php the_content(); ?>
			</div>
		</div>
		<?php
		/**
		 * Filter the section parts rendered by the Sectioned Page template.
		 *
		 * Each item can be a section slug or an array with `part` and `args`.
		 *
		 * @param array<int, string|array<string, mixed>> $sections Section definitions.
		 * @param int                                      $post_id  Current page ID.
		 */
		$webiro_sections = apply_filters( 'webiro_page_sections', array(), get_the_ID() );

		if ( is_array( $webiro_sections ) ) {
			foreach ( $webiro_sections as $webiro_section ) {
				$webiro_part = is_array( $webiro_section ) && isset( $webiro_section['part'] ) ? $webiro_section['part'] : $webiro_section;
				$webiro_args = is_array( $webiro_section ) && isset( $webiro_section['args'] ) && is_array( $webiro_section['args'] ) ? $webiro_section['args'] : array();

				if ( ! is_string( $webiro_part ) || '' === $webiro_part ) {
					continue;
				}

				get_template_part( 'template-parts/sections/' . sanitize_file_name( $webiro_part ), null, $webiro_args );
			}
		}
		unset( $webiro_sections, $webiro_section, $webiro_part, $webiro_args );
	endwhile;
	?>
</main>
<?php
get_footer();
