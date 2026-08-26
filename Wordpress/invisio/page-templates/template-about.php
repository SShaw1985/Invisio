<?php
/**
 * Template Name: About page
 * Template Post Type: page
 *
 * Use for Our History, Our Approach.
 * Empty content → hero + slug-matched body + CTA.
 * Or build from Patterns → Invisio About.
 *
 * @package Invisio
 */

get_header();

while ( have_posts() ) :
	the_post();
	invisio_the_configurable_page( 'about' );
endwhile;

get_footer();
