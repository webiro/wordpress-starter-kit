<?php
/**
 * Section: post grid.
 *
 * Expected args:
 * - title, description, eyebrow
 * - post_type (default post), count (default 3), category (slug)
 * - columns (default 3)
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

$webiro_args = wp_parse_args(
	isset( $args ) && is_array( $args ) ? $args : array(),
	array(
		'eyebrow'     => '',
		'title'       => '',
		'description' => '',
		'post_type'   => 'post',
		'count'       => 3,
		'category'    => '',
		'columns'     => 3,
		'class'       => '',
	)
);

$webiro_query_args = array(
	'post_type'           => sanitize_key( $webiro_args['post_type'] ),
	'posts_per_page'      => max( 1, (int) $webiro_args['count'] ),
	'ignore_sticky_posts' => true,
	'no_found_rows'       => true,
);

if ( '' !== $webiro_args['category'] && 'post' === $webiro_query_args['post_type'] ) {
	$webiro_query_args['category_name'] = sanitize_title( $webiro_args['category'] );
}

$webiro_query = new WP_Query( $webiro_query_args );

if ( ! $webiro_query->have_posts() ) {
	unset( $webiro_query );
	return;
}

$webiro_grid = 2 === (int) $webiro_args['columns']
	? 'sm:grid-cols-2'
	: ( 4 === (int) $webiro_args['columns'] ? 'sm:grid-cols-2 lg:grid-cols-4' : 'sm:grid-cols-2 lg:grid-cols-3' );
?>
<section class="py-16 sm:py-20 <?php echo esc_attr( $webiro_args['class'] ); ?>">
	<div class="<?php echo esc_attr( webiro_theme_container_class() ); ?>">
		<?php
		webiro_component_section_heading(
			array(
				'eyebrow'     => $webiro_args['eyebrow'],
				'title'       => $webiro_args['title'],
				'description' => $webiro_args['description'],
			)
		);
		?>
		<div class="mt-10 grid gap-6 <?php echo esc_attr( $webiro_grid ); ?>">
			<?php
			while ( $webiro_query->have_posts() ) :
				$webiro_query->the_post();
				get_template_part( 'template-parts/content', get_post_type() );
			endwhile;
			?>
		</div>
	</div>
</section>
<?php
wp_reset_postdata();
unset( $webiro_query, $webiro_query_args, $webiro_grid, $webiro_args );
