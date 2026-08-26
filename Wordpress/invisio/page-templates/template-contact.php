<?php
/**
 * Template Name: Contact
 * Template Post Type: page
 *
 * Empty content → hero + channels + map.
 * Or build from Patterns → Invisio Contact.
 *
 * @package Invisio
 */

get_header();

while ( have_posts() ) :
	the_post();
	invisio_the_configurable_page( 'contact' );
endwhile;

get_footer();
