<?php
/**
 * Typography settings schema.
 *
 * @package Webiro_Core
 */

defined( 'ABSPATH' ) || exit;

$webiro_font_choices = array(
	'vazirmatn' => __( 'Vazirmatn (Persian, Arabic and Latin)', 'webiro-core' ),
	'inter'     => __( 'Inter (Latin)', 'webiro-core' ),
	'system'    => __( 'System UI (no bundled font)', 'webiro-core' ),
	'custom'    => __( 'Custom stack (use the field below)', 'webiro-core' ),
);

return array(
	'tab'      => array(
		'id'          => 'typography',
		'label'       => __( 'Typography', 'webiro-core' ),
		'description' => __( 'Fonts are bundled locally; no external font service is contacted. The theme loads its font files, while the plugin exposes the chosen stacks to admin and login screens.', 'webiro-core' ),
		'order'       => 30,
	),
	'sections' => array(
		array(
			'id'          => 'families',
			'title'       => __( 'Font families', 'webiro-core' ),
			'description' => __( 'Vazirmatn and Inter are included in the theme (SIL OFL). Choosing "Custom stack" keeps full control for projects with a different typeface.', 'webiro-core' ),
			'fields'      => array(
				'body_font'         => array(
					'label'   => __( 'Body font', 'webiro-core' ),
					'type'    => 'select',
					'default' => 'vazirmatn',
					'options' => $webiro_font_choices,
				),
				'heading_font'      => array(
					'label'   => __( 'Heading font', 'webiro-core' ),
					'type'    => 'select',
					'default' => 'vazirmatn',
					'options' => $webiro_font_choices,
				),
				'admin_font'        => array(
					'label'       => __( 'Admin & login font', 'webiro-core' ),
					'type'        => 'select',
					'default'     => 'vazirmatn',
					'options'     => $webiro_font_choices,
					'description' => __( 'Applied to the WordPress admin (can be disabled with the webiro_core_apply_admin_typography filter) and the branded login page.', 'webiro-core' ),
				),
				'custom_font_stack' => array(
					'label'       => __( 'Custom font stack', 'webiro-core' ),
					'type'        => 'font_stack',
					'default'     => '"Vazirmatn", "Inter", system-ui, -apple-system, "Segoe UI", sans-serif',
					'description' => __( 'Used when any family above is set to "Custom stack". Provide a full CSS font-family stack. Only letters, numbers, quotes, commas, dots, underscores and hyphens are allowed.', 'webiro-core' ),
				),
			),
		),
		array(
			'id'          => 'custom-upload',
			'title'       => __( 'Uploaded custom font', 'webiro-core' ),
			'description' => __( 'Upload your own font files (WOFF2 preferred) from the Media Library. Three weights are used for light, regular and bold text. Uploaded files stay local — no external font service is contacted.', 'webiro-core' ),
			'fields'      => array(
				'custom_font_light' => array(
					'label'       => __( 'Light weight (300)', 'webiro-core' ),
					'type'        => 'font',
					'default'     => '',
					'description' => __( 'Font file for weight 300.', 'webiro-core' ),
				),
				'custom_font_regular' => array(
					'label'       => __( 'Regular weight (400)', 'webiro-core' ),
					'type'        => 'font',
					'default'     => '',
					'description' => __( 'Font file for weight 400.', 'webiro-core' ),
				),
				'custom_font_bold' => array(
					'label'       => __( 'Bold weight (700)', 'webiro-core' ),
					'type'        => 'font',
					'default'     => '',
					'description' => __( 'Font file for weight 700.', 'webiro-core' ),
				),
				'custom_font_apply' => array(
					'label'       => __( 'Apply uploaded font to', 'webiro-core' ),
					'type'        => 'select',
					'default'     => 'both',
					'options'     => array(
						'site'  => __( 'Site frontend only', 'webiro-core' ),
						'admin' => __( 'WordPress admin & login only', 'webiro-core' ),
						'both'  => __( 'Site and admin (both)', 'webiro-core' ),
					),
					'description' => __( 'Where the uploaded font replaces the font choices above. Needs at least the regular weight.', 'webiro-core' ),
				),
			),
		),
		array(
			'id'          => 'scale',
			'title'       => __( 'Scale', 'webiro-core' ),
			'description' => '',
			'fields'      => array(
				'base_font_size' => array(
					'label'       => __( 'Base font size (px)', 'webiro-core' ),
					'type'        => 'number',
					'default'     => 16,
					'min'         => 12,
					'max'         => 24,
					'description' => __( 'Applied to the frontend root font size. Keep 16px for accessible defaults.', 'webiro-core' ),
				),
			),
		),
	),
);
