<?php
/**
 * Default front page — UI Kit composition.
 *
 * Sections, in order: kit split hero, static page content (when assigned),
 * services, process, latest products (WooCommerce when active), latest
 * articles, FAQ and a contact CTA. Every section reuses UI Kit components
 * and template parts; copy is translatable starter copy, replaced per
 * project in the front page content or a child theme.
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

$webiro_primary_label   = $webiro_shop_url ? __( 'Shop now', 'webiro-starter-kit' ) : __( 'Read the blog', 'webiro-starter-kit' );
$webiro_primary_url     = $webiro_shop_url ? $webiro_shop_url : $webiro_blog_url;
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

			get_template_part(
				'template-parts/heroes/split',
				null,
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
		get_template_part(
			'template-parts/heroes/split',
			null,
			array(
				'eyebrow'         => __( 'Welcome', 'webiro-starter-kit' ),
				'title'           => get_bloginfo( 'name' ),
				'description'     => get_bloginfo( 'description', 'display' ) ? get_bloginfo( 'description', 'display' ) : __( 'A flexible WordPress foundation for your next project.', 'webiro-starter-kit' ),
				'primary_label'   => $webiro_primary_label,
				'primary_url'     => $webiro_primary_url,
				'secondary_label' => $webiro_secondary_url ? $webiro_secondary_label : '',
				'secondary_url'   => $webiro_secondary_url,
			)
		);
	endif;
	?>

	<!-- Services -->
	<section class="py-16 sm:py-20">
		<div class="<?php echo esc_attr( webiro_theme_container_class() ); ?>">
			<?php
			webiro_component_section_heading(
				array(
					'eyebrow'     => __( 'What we do', 'webiro-starter-kit' ),
					'title'       => __( 'Services built around your goals', 'webiro-starter-kit' ),
					'description' => __( 'Replace these starter services with your own offering in a child theme or the front page content.', 'webiro-starter-kit' ),
				)
			);
			?>
			<div class="mt-10 grid gap-6 md:grid-cols-3">
				<?php
				webiro_component_feature_card(
					array(
						'icon'        => '01',
						'title'       => __( 'Design & development', 'webiro-starter-kit' ),
						'description' => __( 'Fast, accessible websites designed for your audience — in Persian and English, RTL and LTR.', 'webiro-starter-kit' ),
						'link_label'  => __( 'Contact us', 'webiro-starter-kit' ),
						'link_url'    => $webiro_contact_url ? $webiro_contact_url : '#',
					)
				);
				webiro_component_feature_card(
					array(
						'icon'        => '02',
						'title'       => __( 'Online store', 'webiro-starter-kit' ),
						'description' => __( 'WooCommerce storefronts with clear product pages, simple checkout and honest pricing.', 'webiro-starter-kit' ),
						'link_label'  => $webiro_shop_url ? __( 'Browse the shop', 'webiro-starter-kit' ) : '',
						'link_url'    => $webiro_shop_url ? $webiro_shop_url : '',
					)
				);
				webiro_component_feature_card(
					array(
						'icon'        => '03',
						'title'       => __( 'Content & SEO', 'webiro-starter-kit' ),
						'description' => __( 'Structured content and technical SEO foundations that keep working after launch.', 'webiro-starter-kit' ),
						'link_label'  => $webiro_blog_url ? __( 'Read the blog', 'webiro-starter-kit' ) : '',
						'link_url'    => $webiro_blog_url ? $webiro_blog_url : '',
					)
				);
				?>
			</div>
		</div>
	</section>

	<!-- Process -->
	<section class="border-y border-[var(--wb-color-border)] bg-[var(--wb-color-surface)] py-16 sm:py-20">
		<div class="<?php echo esc_attr( webiro_theme_container_class() ); ?> grid gap-10 lg:grid-cols-12">
			<div class="lg:col-span-4">
				<?php
				webiro_component_section_heading(
					array(
						'eyebrow' => __( 'How we work', 'webiro-starter-kit' ),
						'title'   => __( 'A clear process, from brief to launch', 'webiro-starter-kit' ),
					)
				);
				?>
			</div>
			<ol class="space-y-0 lg:col-span-8">
				<?php
				$webiro_steps = array(
					array(
						'title' => __( 'Discovery', 'webiro-starter-kit' ),
						'text'  => __( 'We agree on goals, audience and scope before anything is designed.', 'webiro-starter-kit' ),
					),
					array(
						'title' => __( 'Design & build', 'webiro-starter-kit' ),
						'text'  => __( 'Design and development go hand in hand, tested on real content in both languages.', 'webiro-starter-kit' ),
					),
					array(
						'title' => __( 'Launch & support', 'webiro-starter-kit' ),
						'text'  => __( 'We ship, then stay available for updates, training and improvements.', 'webiro-starter-kit' ),
					),
				);
				foreach ( $webiro_steps as $webiro_index => $webiro_step ) :
					?>
					<li class="flex gap-5 border-b border-[var(--wb-color-border)] py-6 first:pt-0 last:border-b-0">
						<span class="text-lg font-bold text-[var(--wb-color-accent)]" aria-hidden="true"><?php echo esc_html( number_format_i18n( $webiro_index + 1 ) ); ?></span>
						<div>
							<h3 class="font-bold text-[var(--wb-color-text)]"><?php echo esc_html( $webiro_step['title'] ); ?></h3>
							<p class="mt-1 max-w-xl text-sm leading-7 text-[var(--wb-color-muted)]"><?php echo esc_html( $webiro_step['text'] ); ?></p>
						</div>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
	</section>

	<?php
	if ( class_exists( 'WooCommerce' ) && function_exists( 'wc_get_products' ) ) :
		$webiro_products = wc_get_products(
			array(
				'status'  => 'publish',
				'limit'   => 4,
				'orderby' => 'date',
				'order'   => 'DESC',
			)
		);
		if ( $webiro_products ) :
			$webiro_product_items = array();
			foreach ( $webiro_products as $webiro_product ) {
				ob_start();
				get_template_part(
					'template-parts/cards/products/minimal',
					null,
					array(
						'product_id' => $webiro_product->get_id(),
						'show_cart'  => true,
					)
				);
				$webiro_product_items[] = ob_get_clean();
			}
			?>
			<section class="py-16 sm:py-20">
				<div class="<?php echo esc_attr( webiro_theme_container_class() ); ?>">
					<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
						<?php
						webiro_component_section_heading(
							array(
								'eyebrow' => __( 'Shop', 'webiro-starter-kit' ),
								'title'   => __( 'Latest products', 'webiro-starter-kit' ),
							)
						);
						?>
						<?php if ( $webiro_shop_url ) : ?>
							<a class="inline-flex shrink-0 items-center gap-1 text-sm font-semibold text-[var(--wb-color-primary)] hover:underline" href="<?php echo esc_url( $webiro_shop_url ); ?>">
								<?php esc_html_e( 'View all products', 'webiro-starter-kit' ); ?>
								<span aria-hidden="true">→</span>
							</a>
						<?php endif; ?>
					</div>
					<div class="mt-10">
						<?php get_template_part( 'template-parts/layouts/grid-4', null, array( 'items' => $webiro_product_items ) ); ?>
					</div>
				</div>
			</section>
			<?php
		endif;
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
		$webiro_article_items = array();
		while ( $webiro_latest->have_posts() ) {
			$webiro_latest->the_post();
			ob_start();
			get_template_part( 'template-parts/cards/articles/standard', null, array( 'post_id' => get_the_ID() ) );
			$webiro_article_items[] = ob_get_clean();
		}
		wp_reset_postdata();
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
				<div class="mt-10">
					<?php get_template_part( 'template-parts/layouts/grid-3', null, array( 'items' => $webiro_article_items ) ); ?>
				</div>
			</div>
		</section>
		<?php
	endif;
	unset( $webiro_latest );
	?>

	<?php
	get_template_part(
		'template-parts/sections/faq-two-column',
		null,
		array(
			'heading' => __( 'Frequently asked questions', 'webiro-starter-kit' ),
			'items'   => array(
				array(
					'question' => __( 'How does a project usually start?', 'webiro-starter-kit' ),
					'answer'   => __( 'With a short discovery conversation about your goals, audience and timeline — then a clear scope and estimate.', 'webiro-starter-kit' ),
				),
				array(
					'question' => __( 'Can the site be Persian and English?', 'webiro-starter-kit' ),
					'answer'   => __( 'Yes. The theme is Persian-first with full RTL support and works with WPML or Polylang for multilingual sites.', 'webiro-starter-kit' ),
				),
				array(
					'question' => __( 'Do you provide support after launch?', 'webiro-starter-kit' ),
					'answer'   => __( 'Yes — updates, backups guidance and a handover session so your team can run the site confidently.', 'webiro-starter-kit' ),
				),
				array(
					'question' => __( 'Can we sell online?', 'webiro-starter-kit' ),
					'answer'   => __( 'Yes. WooCommerce shops are supported with product, cart and checkout layouts ready to brand.', 'webiro-starter-kit' ),
				),
			),
		)
	);
	?>

	<?php if ( $webiro_contact_url ) : ?>
		<div class="pb-16 pt-4 sm:pb-20">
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
