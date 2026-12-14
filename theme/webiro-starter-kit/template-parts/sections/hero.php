<?php
/**
 * Section: hero.
 *
 * Usage:
 * get_template_part( 'template-parts/sections/hero', null, array(
 *     'title'       => 'A clear promise',
 *     'description' => 'Supporting sentence.',
 * ) );
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

$webiro_args = isset( $args ) && is_array( $args ) ? $args : array();

webiro_component_hero( $webiro_args );
