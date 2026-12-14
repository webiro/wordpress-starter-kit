<?php
/**
 * Default front page.
 *
 * Shows the assigned static front page content when one exists, then the latest
 * posts and an optional contact call to action. Without a static page it falls
 * back to a neutral site hero, so every archetype has a usable homepage before
 * project content is added.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

$webiro_shop_url    = webiro_theme_shop_url();
$webiro_blog_url    = webiro_theme_blog_url();
$webiro_about_url   = webiro_theme_find_page_url( array( 'about-us', 'about' ) );
$webiro_contact_url = webiro_theme_find_page_url( array( 'contact-us', 'contact' ) );
$webiro_front_id    = (int) get_option( 'page_on_front' );
$webiro_has_front   = 'page' === get_option( 'show_on_front' ) && $webiro_front_id > 0;

$webiro_primary_label = $webiro_shop_url ? __( 'Shop now', 'webiro-starter-kit' ) : __( 'Read the blog', 'webiro-starter-kit' );
$webiro_primary_url   = $webiro_shop_url ? $webiro_shop_url : $webiro_blog_url;
$webiro_secondary_label = $webiro_contact_url ? __( 'Contact us', 'webiro-starter-kit' ) : __( 'About us', 'webiro-starter-kit' );
$webiro_secondary_url   = $webiro_contact_url ? $webiro_contact_url : $webiro_about_url;

get_header();
?>
<main id="content">
	<?php
	if ( $webiro_has_front && have_posts() ) :
		while ( have_posts() ) :
			the_post();

			$webiro_description = has_excerpt() ? get_the_excerpt() : get_bloginfo( 'description', 'display' );

			webiro_component_hero(
				array(
					'eyebrow'         => get_bloginfo( 'name' ),
					'title'           => get_the_title(),
					'description'     => $webiro_description,
					'primary_label'   => $webiro_primary_label,
					'primary_url'     => $webiro_primary_url,
					'secondary_label' => $webiro_secondary_url ? $webiro_secondary_label : '',
					'secondary_url'   => $webiro_secondary_url,
					'image_id'        => get_post_thumbnail_id(),
					'image_alt'       => get_the_title(),
				)
			);
			?>
			<div class="<?php echo esc_attr( webiro_theme_container_class() ); ?> py-12 lg:py-16">
				<div class="prose prose-slate mx-auto max-w-3xl prose-headings:font-semibold prose-a:text-[var(--wb-color-primary)]">
					<?php the_content(); ?>
				</div>
			</div>
			<?php
			/**
			 * Fires after the static front page content.
			 *
			 * @param int $post_id Current page ID.
			 */
			do_action( 'webiro_front_page_after_content', get_the_ID() );
		endwhile;
	else :
		webiro_component_hero(
			array(
				'eyebrow'         => __( 'Welcome', 'webiro-starter-kit' ),
				'title'           => get_bloginfo( 'name' ),
				'description'     => get_bloginfo( 'description', 'display' ) ? get_bloginfo( 'description', 'display' ) : __( 'A flexible WordPress foundation for your next project.', 'webiro-starter-kit' ),
				'primary_label'   => $webiro_primary_label,
				'primary_url'     => $webiro_primary_url,
				'secondary_label' => $webiro_secondary_url ? $webiro_secondary_label : '',
				'secondary_url'   => $webiro_secondary_url,
				'align'           => 'center',
			)
		);
	endif;
	?>

	<?php
	$webiro_latest = new WP_Query(
		array(
			'post_type'           => 'post',
			'posts_per_page'      => 3,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);

	if ( $webiro_latest->have_posts() ) :
		?>
		<section class="py-16 sm:py-20">
			<div class="<?php echo esc_attr( webiro_theme_container_class() ); ?>">
				<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
					<?php
					webiro_component_section_heading(
						array(
							'eyebrow'     => __( 'Latest', 'webiro-starter-kit' ),
							'title'       => __( 'From the blog', 'webiro-starter-kit' ),
							'description' => __( 'Guides, updates and notes from the team.', 'webiro-starter-kit' ),
						)
					);
					?>
					<a class="inline-flex shrink-0 items-center gap-1 text-sm font-semibold text-[var(--wb-color-primary)] hover:underline" href="<?php echo esc_url( $webiro_blog_url ); ?>">
						<?php esc_html_e( 'View all posts', 'webiro-starter-kit' ); ?>
						<span aria-hidden="true">→</span>
					</a>
				</div>

				<div class="mt-10 <?php echo esc_attr( webiro_theme_grid_classes() ); ?>">
					<?php
					while ( $webiro_latest->have_posts() ) :
						$webiro_latest->the_post();
						get_template_part( 'template-parts/content', get_post_type() );
					endwhile;
					?>
				</div>
			</div>
		</section>
		<?php
	endif;
	wp_reset_postdata();
	unset( $webiro_latest );
	?>

	<?php if ( $webiro_contact_url ) : ?>
		<div class="pb-16 sm:pb-20">
			<?php
			webiro_component_cta(
				array(
					'eyebrow'         => __( 'Next step', 'webiro-starter-kit' ),
					'title'           => __( 'Have a project in mind?', 'webiro-starter-kit' ),
					'description'     => __( 'Tell us what you need and we will get back to you with the next steps.', 'webiro-starter-kit' ),
					'primary_label'   => __( 'Contact us', 'webiro-starter-kit' ),
					'primary_url'     => $webiro_contact_url,
					'secondary_label' => $webiro_shop_url ? __( 'Browse the shop', 'webiro-starter-kit' ) : '',
					'secondary_url'   => $webiro_shop_url,
				)
			);
			?>
		</div>
	<?php endif; ?>
</main>
<?php
get_footer();
