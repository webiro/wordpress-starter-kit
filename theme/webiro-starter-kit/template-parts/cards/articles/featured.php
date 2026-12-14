<?php
/**
 * UI Kit article card variant: Featured article card.
 *
 * Args: post_id (int), title, excerpt, url, image_id, image_url, author,
 * date, category, read_time (minutes int). Defaults come from the given post
 * or, inside loops, the current post.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

$args = wp_parse_args(
	isset( $args ) && is_array( $args ) ? $args : array(),
	array(
		'post_id' => 0, 'title' => '', 'excerpt' => '', 'url' => '',
		'image_id' => 0, 'image_url' => '', 'author' => '', 'date' => '',
		'category' => '', 'read_time' => 0,
	)
);
$webiro_post_id = $args['post_id'] ? (int) $args['post_id'] : get_the_ID();
if ( '' === $args['title'] && $webiro_post_id ) {
	$args['title']   = get_the_title( $webiro_post_id );
	$args['url']     = '' !== $args['url'] ? $args['url'] : get_permalink( $webiro_post_id );
	$args['excerpt'] = '' !== $args['excerpt'] ? $args['excerpt'] : wp_trim_words( wp_strip_all_tags( get_the_excerpt( $webiro_post_id ) ), 22 );
	$args['image_id'] = $args['image_id'] ? $args['image_id'] : get_post_thumbnail_id( $webiro_post_id );
	$args['author']  = '' !== $args['author'] ? $args['author'] : get_the_author_meta( 'display_name', get_post_field( 'post_author', $webiro_post_id ) );
	$args['date']    = '' !== $args['date'] ? $args['date'] : get_the_date( '', $webiro_post_id );
	$cats            = get_the_category( $webiro_post_id );
	$args['category'] = '' !== $args['category'] ? $args['category'] : ( $cats ? $cats[0]->name : '' );
	if ( ! $args['read_time'] ) {
		$words = str_word_count( wp_strip_all_tags( get_post_field( 'post_content', $webiro_post_id ) ) );
		$args['read_time'] = max( 1, (int) ceil( $words / 200 ) );
	}
}
if ( '' === $args['title'] ) {
	return;
}
$webiro_img = '';
if ( $args['image_id'] ) {
	$webiro_img = wp_get_attachment_image( (int) $args['image_id'], 'large', false, array( 'class' => 'h-full w-full object-cover', 'alt' => $args['title'], 'loading' => 'lazy' ) );
} elseif ( '' !== $args['image_url'] ) {
	$webiro_img = '<img class="h-full w-full object-cover" src="' . esc_url( $args['image_url'] ) . '" alt="' . esc_attr( $args['title'] ) . '" loading="lazy" decoding="async">';
}
$webiro_meta = array_filter( array( $args['category'], $args['author'], $args['date'] ) );
$webiro_meta_html = $webiro_meta ? '<p class="mt-2 text-xs text-[var(--wb-color-muted)]">' . esc_html( implode( ' · ', $webiro_meta ) ) . '</p>' : '';
$webiro_read_html = $args['read_time'] ? '<p class="mt-1 text-xs text-[var(--wb-color-muted)]">' . esc_html( sprintf( __( '%s min read', 'webiro-starter-kit' ), number_format_i18n( (int) $args['read_time'] ) ) ) . '</p>' : '';
?>
<article class="wb-article-card wb-article-card--featured relative overflow-hidden rounded-[var(--wb-radius)] bg-[var(--wb-color-primary)] text-white">
	<?php if ( $webiro_img ) : ?><div class="absolute inset-0" aria-hidden="true"><?php echo $webiro_img; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- attachment image escaped by core. ?><div class="absolute inset-0 bg-[var(--wb-color-primary)] opacity-60"></div></div><?php endif; ?>
	<div class="relative flex min-h-72 flex-col justify-end p-6 sm:p-8">
		<?php if ( '' !== $args['category'] ) { webiro_component_badge( array( 'label' => $args['category'], 'variant' => 'accent' ) ); } ?>
		<h3 class="mt-3 text-2xl font-bold leading-snug"><a class="hover:text-white/85" href="<?php echo esc_url( $args['url'] ); ?>"><?php echo esc_html( $args['title'] ); ?></a></h3>
		<?php if ( '' !== $args['excerpt'] ) : ?><p class="mt-2 max-w-xl text-sm leading-7 text-white/85"><?php echo esc_html( $args['excerpt'] ); ?></p><?php endif; ?>
		<p class="mt-3 text-xs text-white/70"><?php echo esc_html( implode( ' · ', array_filter( array( $args['author'], $args['date'] ) ) ) ); ?></p>
	</div>
</article>
