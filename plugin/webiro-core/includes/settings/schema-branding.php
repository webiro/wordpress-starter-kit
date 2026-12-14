<?php
/**
 * Branding settings schema.
 *
 * @package Webiro_Core
 */

defined( 'ABSPATH' ) || exit;

return array(
	'tab'      => array(
		'id'          => 'branding',
		'label'       => __( 'Branding', 'webiro-core' ),
		'description' => __( 'Brand identity is centralized here and exposed as CSS variables, PHP values and JavaScript configuration. The defaults identify Webiro; replace them for each client project.', 'webiro-core' ),
		'order'       => 20,
	),
	'sections' => array(
		array(
			'id'          => 'identity',
			'title'       => __( 'Identity', 'webiro-core' ),
			'description' => __( 'Brand names and logos. All images are stored locally in the Media Library.', 'webiro-core' ),
			'fields'      => array(
				'brand_name'  => array(
					'label'       => __( 'Brand name', 'webiro-core' ),
					'type'        => 'text',
					'default'     => 'Webiro',
					'description' => __( 'Used in the admin footer, login page, dashboard and frontend configuration. Does not rename the WordPress site title.', 'webiro-core' ),
				),
				'brand_logo'  => array(
					'label'       => __( 'Brand logo', 'webiro-core' ),
					'type'        => 'image',
					'default'     => '',
					'description' => __( 'Optional horizontal logo (SVG or PNG) used in Webiro admin screens. The theme uses the WordPress custom logo on the frontend.', 'webiro-core' ),
				),
				'favicon'     => array(
					'label'       => __( 'Favicon (PNG)', 'webiro-core' ),
					'type'        => 'favicon',
					'default'     => '',
					'description' => __( 'Small PNG icon shown in the browser tab. Overrides the WordPress site icon when set.', 'webiro-core' ),
				),
				'login_logo'  => array(
					'label'       => __( 'Login logo', 'webiro-core' ),
					'type'        => 'image',
					'default'     => '',
					'description' => __( 'Logo displayed on the branded login page. Falls back to the brand logo, then to the bundled Webiro wordmark.', 'webiro-core' ),
				),
			),
		),
		array(
			'id'          => 'colors',
			'title'       => __( 'Colors', 'webiro-core' ),
			'description' => __( 'These values become CSS custom properties (--wb-color-*) and are never hardcoded in templates.', 'webiro-core' ),
			'fields'      => array(
				'primary_color'           => array(
					'label'   => __( 'Primary color', 'webiro-core' ),
					'type'    => 'color',
					'default' => '#0b1f3a',
				),
				'secondary_color'         => array(
					'label'   => __( 'Secondary color', 'webiro-core' ),
					'type'    => 'color',
					'default' => '#12365f',
				),
				'accent_color'            => array(
					'label'   => __( 'Accent color', 'webiro-core' ),
					'type'    => 'color',
					'default' => '#16a3a3',
				),
				'login_background_color'  => array(
					'label'       => __( 'Login background', 'webiro-core' ),
					'type'        => 'color',
					'default'     => '#0b1f3a',
					'description' => __( 'Base color behind the glass login panel. A subtle local geometric pattern is layered on top.', 'webiro-core' ),
				),
			),
		),
		array(
			'id'          => 'credit',
			'title'       => __( 'Attribution', 'webiro-core' ),
			'description' => __( 'Shown in the WordPress admin footer and on the custom login page. Replace it with client-specific wording when appropriate.', 'webiro-core' ),
			'fields'      => array(
				'show_credit' => array(
					'label'   => __( 'Show attribution', 'webiro-core' ),
					'type'    => 'checkbox',
					'default' => 1,
				),
				'credit_text' => array(
					'label'       => __( 'Credit text', 'webiro-core' ),
					'type'        => 'text',
					'default'     => __( 'Built with ❤️ by Webiro', 'webiro-core' ),
					'description' => __( 'Use plain text only. The URL below is appended automatically.', 'webiro-core' ),
				),
				'credit_url'  => array(
					'label'   => __( 'Credit URL', 'webiro-core' ),
					'type'    => 'url',
					'default' => 'https://webiro.ir',
				),
			),
		),
	),
);
