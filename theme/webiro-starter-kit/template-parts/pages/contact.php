<?php
/**
 * Shared Contact page layout.
 *
 * Contact details come from the `webiro_theme_contact_details` filter so a
 * project or companion plugin can supply a phone number, address and hours
 * without editing the shared theme. The form area accepts a shortcode from
 * `webiro_theme_contact_form`; page content can also contain a form block.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

$webiro_details = apply_filters(
	'webiro_theme_contact_details',
	array(
		'email'   => get_option( 'admin_email' ),
		'phone'   => '',
		'address' => '',
		'hours'   => '',
	)
);
$webiro_details = is_array( $webiro_details ) ? $webiro_details : array();

$webiro_items = array();

if ( ! empty( $webiro_details['email'] ) ) {
	$webiro_items[] = array(
		'label' => __( 'Email', 'webiro-starter-kit' ),
		'value' => $webiro_details['email'],
		'url'   => 'mailto:' . $webiro_details['email'],
	);
}
if ( ! empty( $webiro_details['phone'] ) ) {
	$webiro_items[] = array(
		'label' => __( 'Phone', 'webiro-starter-kit' ),
		'value' => $webiro_details['phone'],
		'url'   => 'tel:' . preg_replace( '/[^0-9+]/', '', $webiro_details['phone'] ),
	);
}
if ( ! empty( $webiro_details['address'] ) ) {
	$webiro_items[] = array(
		'label' => __( 'Address', 'webiro-starter-kit' ),
		'value' => $webiro_details['address'],
		'url'   => '',
	);
}
if ( ! empty( $webiro_details['hours'] ) ) {
	$webiro_items[] = array(
		'label' => __( 'Opening hours', 'webiro-starter-kit' ),
		'value' => $webiro_details['hours'],
		'url'   => '',
	);
}

$webiro_form = (string) apply_filters( 'webiro_theme_contact_form', '' );

get_header();
?>
<main id="content">
	<?php
	while ( have_posts() ) :
		the_post();

		webiro_component_hero(
			array(
				'eyebrow'     => __( 'Contact', 'webiro-starter-kit' ),
				'title'       => get_the_title(),
				'description' => has_excerpt() ? get_the_excerpt() : __( 'Tell us what you need and we will get back to you with the next steps.', 'webiro-starter-kit' ),
				'align'       => 'center',
			)
		);
		?>
		<div class="<?php echo esc_attr( webiro_theme_container_class() ); ?> py-12 lg:py-16">
			<?php if ( '' !== trim( (string) get_post_field( 'post_content', get_the_ID() ) ) ) : ?>
				<div class="prose prose-slate mx-auto mb-12 max-w-3xl prose-headings:font-semibold prose-a:text-[var(--wb-color-primary)]">
					<?php the_content(); ?>
				</div>
			<?php endif; ?>

			<?php
			webiro_component_contact_panel(
				array(
					'eyebrow'     => __( 'Contact details', 'webiro-starter-kit' ),
					'title'       => __( 'How to reach us', 'webiro-starter-kit' ),
					'description' => __( 'Send a message or use the details below.', 'webiro-starter-kit' ),
					'items'       => $webiro_items,
					'shortcode'   => $webiro_form,
				)
			);
			?>
			<?php
			/**
			 * Fires after the Contact page panel.
			 *
			 * @param int $post_id Current page ID.
			 */
			do_action( 'webiro_contact_after_content', get_the_ID() );
			?>
		</div>
	<?php endwhile; ?>
</main>
<?php
get_footer();
