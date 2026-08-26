<?php
/**
 * Template Name: Team
 * Template Post Type: page
 *
 * Meet the team — unique profile layout.
 * Empty content → hero + profiles + CTA.
 * Or build from Patterns → Invisio Team.
 *
 * @package Invisio
 */

get_header();

while ( have_posts() ) :
	the_post();
	invisio_the_configurable_page( 'team' );
endwhile;

get_footer();
