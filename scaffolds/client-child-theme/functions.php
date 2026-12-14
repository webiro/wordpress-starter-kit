<?php
/**
 * Webiro Client child theme bootstrap.
 *
 * Copy this folder into wp-content/themes/<client-slug>, rename the theme and
 * text domain, and keep project-specific behaviour here.
 *
 * @package Webiro_Client
 */

defined( 'ABSPATH' ) || exit;

/**
 * Enqueue the child stylesheet after the parent theme styles.
 *
 * @return void
 */
function webiro_client_enqueue_styles() {
	$version = wp_get_theme()->get( 'Version' );

	wp_enqueue_style(
		'webiro-client',
		get_stylesheet_uri(),
		array( 'webiro-app' ),
		$version ? $version : null
	);
}
add_action( 'wp_enqueue_scripts', 'webiro_client_enqueue_styles', 20 );

/**
 * Example: add reusable layout sections to the "Sectioned Page" template.
 *
 * Uncomment and adapt in the project, or build pages with block patterns.
 *
 * add_filter(
 * 	'webiro_page_sections',
 * 	function ( $sections, $post_id ) {
 * 		if ( 'services' !== get_post_field( 'post_name', $post_id ) ) {
 * 			return $sections;
 * 		}
 *
 * 		$sections[] = array(
 * 			'part' => 'features',
 * 			'args' => array(
 * 				'eyebrow' => __( 'What we do', 'webiro-client' ),
 * 				'title'   => __( 'Services built around outcomes', 'webiro-client' ),
 * 				'items'   => array(
 * 					array(
 * 						'icon'        => '01',
 * 						'title'       => __( 'Discovery', 'webiro-client' ),
 * 						'description' => __( 'Short description.', 'webiro-client' ),
 * 					),
 * 				),
 * 			),
 * 		);
 *
 * 		return $sections;
 * 	},
 * 	10,
 * 	2
 * );
 */
