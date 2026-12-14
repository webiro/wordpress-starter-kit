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
