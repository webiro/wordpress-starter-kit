<?php
/**
 * Block pattern categories for the Webiro pattern library.
 *
 * Pattern files live in `/patterns` and are registered automatically by
 * WordPress 6.0+. Categories make them easier to find in the inserter.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register pattern categories used by the bundled patterns.
 *
 * @return void
 */
function webiro_theme_register_pattern_categories() {
	if ( ! function_exists( 'register_block_pattern_category' ) ) {
		return;
	}

	$categories = array(
		'webiro-hero'      => __( 'Webiro: Hero', 'webiro-starter-kit' ),
		'webiro-sections'  => __( 'Webiro: Sections', 'webiro-starter-kit' ),
		'webiro-commerce'  => __( 'Webiro: Commerce', 'webiro-starter-kit' ),
		'webiro-cta'       => __( 'Webiro: Calls to action', 'webiro-starter-kit' ),
	);

	foreach ( $categories as $slug => $label ) {
		register_block_pattern_category(
			$slug,
			array(
				'label'       => $label,
				'description' => __( 'Reusable Webiro starter kit patterns.', 'webiro-starter-kit' ),
			)
		);
	}
}
add_action( 'init', 'webiro_theme_register_pattern_categories' );
