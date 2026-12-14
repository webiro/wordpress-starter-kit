<?php
/**
 * Customization settings schema.
 *
 * @package Webiro_Core
 */

defined( 'ABSPATH' ) || exit;

return array(
	'tab'      => array(
		'id'          => 'customization',
		'label'       => __( 'Customization', 'webiro-core' ),
		'description' => __( 'Escape hatches for client-specific adjustments. Keep custom CSS small and documented in the project changelog.', 'webiro-core' ),
		'order'       => 40,
	),
	'sections' => array(
		array(
			'id'          => 'css',
			'title'       => __( 'Custom CSS', 'webiro-core' ),
			'description' => __( 'Applied only to Webiro admin screens and the branded login page. Frontend project CSS belongs in the theme file assets/custom/app.css.', 'webiro-core' ),
			'fields'      => array(
				'custom_admin_css' => array(
					'label'       => __( 'Admin CSS', 'webiro-core' ),
					'type'        => 'css',
					'default'     => '',
					'rows'        => 8,
					'description' => __( 'Scoped to .webiro-admin. Do not use it to hide security or update controls.', 'webiro-core' ),
				),
				'custom_login_css' => array(
					'label'       => __( 'Login CSS', 'webiro-core' ),
					'type'        => 'css',
					'default'     => '',
					'rows'        => 8,
					'description' => __( 'Scoped to the branded login page body.', 'webiro-core' ),
				),
			),
		),
	),
);
