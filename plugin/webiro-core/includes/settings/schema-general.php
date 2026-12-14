<?php
/**
 * General settings schema.
 *
 * @package Webiro_Core
 */

defined( 'ABSPATH' ) || exit;

return array(
	'tab'      => array(
		'id'          => 'general',
		'label'       => __( 'General', 'webiro-core' ),
		'description' => __( 'Login access and day-to-day administration.', 'webiro-core' ),
		'order'       => 10,
	),
	'sections' => array(
		array(
			'id'          => 'login',
			'title'       => __( 'Login access', 'webiro-core' ),
			'description' => __( 'The branded login route is an alternative front door. wp-login.php always remains functional for recovery, password resets and security plugins.', 'webiro-core' ),
			'fields'      => array(
				'enable_custom_login' => array(
					'label'       => __( 'Enable branded login page', 'webiro-core' ),
					'type'        => 'checkbox',
					'default'     => 1,
					'description' => __( 'Serves the Webiro login experience and points WordPress login URLs to it. Disable to restore the default wp-login.php entry point.', 'webiro-core' ),
				),
				'login_slug'          => array(
					'label'       => __( 'Login slug', 'webiro-core' ),
					'type'        => 'login_slug',
					'default'     => 'wb-admin',
					'description' => __( 'Path used for the branded login (default: /wb-admin). Reserved WordPress paths are rejected. On plain permalinks the URL falls back to /?webiro_login=1.', 'webiro-core' ),
					'placeholder' => 'wb-admin',
				),
			),
		),
		array(
			'id'          => 'coming-soon',
			'title'       => __( 'Coming Soon mode', 'webiro-core' ),
			'description' => __( 'When enabled, logged-out visitors see the Coming Soon landing page (HTTP 503) instead of the site. Logged-in users and administrators always see the real site.', 'webiro-core' ),
			'fields'      => array(
				'coming_soon_enabled' => array(
					'label'   => __( 'Enable Coming Soon mode', 'webiro-core' ),
					'type'    => 'checkbox',
					'default' => 0,
				),
				'coming_soon_title' => array(
					'label'   => __( 'Coming Soon title', 'webiro-core' ),
					'type'    => 'text',
					'default' => __( 'Something new is on its way', 'webiro-core' ),
				),
				'coming_soon_message' => array(
					'label'   => __( 'Coming Soon message', 'webiro-core' ),
					'type'    => 'textarea',
					'default' => __( 'We are putting the final touches on this website. Please check back soon.', 'webiro-core' ),
					'rows'    => 3,
				),
				'coming_soon_date' => array(
					'label'       => __( 'Launch date (optional)', 'webiro-core' ),
					'type'        => 'text',
					'default'     => '',
					'placeholder' => '2026-01-01 09:00:00',
					'description' => __( 'When set, a countdown to this date-time is shown on the Coming Soon page. Leave empty to hide it.', 'webiro-core' ),
				),
			),
		),
		array(
			'id'          => 'admin-experience',
			'title'       => __( 'Admin experience', 'webiro-core' ),
			'description' => __( 'These options affect authenticated administrators only.', 'webiro-core' ),
			'fields'      => array(
				'dashboard_intro' => array(
					'label'       => __( 'Dashboard introduction', 'webiro-core' ),
					'type'        => 'textarea',
					'default'     => __( 'Welcome to your Webiro-managed website. Use the shortcuts below to manage content, branding and system health.', 'webiro-core' ),
					'rows'        => 4,
					'description' => __( 'Shown at the top of the Webiro dashboard. Leave empty to hide it.', 'webiro-core' ),
				),
			),
		),
	),
);
