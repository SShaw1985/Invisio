<?php
/**
 * Template Name: Clients
 * Template Post Type: page
 *
 * Empty content → hero + logos + quotes + CTA.
 * Or build from Patterns → Invisio Clients.
 *
 * @package Invisio
 */

get_header();

while ( have_posts() ) :
	the_post();
	invisio_the_configurable_page( 'clients' );
endwhile;

get_footer();
