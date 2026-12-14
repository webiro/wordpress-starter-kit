<?php
/**
 * Section: call to action.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

$webiro_args = wp_parse_args(
	isset( $args ) && is_array( $args ) ? $args : array(),
	array(
		'eyebrow'         => '',
		'title'           => '',
		'description'     => '',
		'primary_label'   => '',
		'primary_url'     => '',
		'secondary_label' => '',
		'secondary_url'   => '',
		'tone'            => 'brand',
		'class'           => 'py-16 sm:py-20',
	)
);

webiro_component_cta( $webiro_args );
