<?php
/**
 * Template Name: Resources
 * Template Post Type: page
 *
 * Empty content → hero + brochures/articles + CTA.
 * Or build from Patterns → Invisio Resources.
 *
 * @package Invisio
 */

get_header();

while ( have_posts() ) :
	the_post();
	invisio_the_configurable_page( 'resources' );
endwhile;

get_footer();
