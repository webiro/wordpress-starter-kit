<?php
/**
 * Template Name: Canvas
 * Template Post Type: page
 *
 * A bare layout for landing pages built with blocks. Header and footer are
 * intentionally omitted while wp_head()/wp_footer() are preserved so plugins
 * (forms, analytics, page builders) keep working.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'bg-white text-slate-800 antialiased' ); ?>>
<?php wp_body_open(); ?>
<main id="content">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry-content' ); ?>>
			<?php the_content(); ?>
		</article>
	<?php endwhile; ?>
</main>
<?php wp_footer(); ?>
</body>
</html>
