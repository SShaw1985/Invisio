<?php
/**
 * Template Name: Service page
 * Template Post Type: page
 *
 * Use for Programmes, Facilitation, Coaching, Insights, Bootcamps, etc.
 * Empty content → hero + slug-matched body + CTA.
 * Or build from Patterns → Invisio Service.
 *
 * @package Invisio
 */

get_header();

while ( have_posts() ) :
	the_post();
	invisio_the_configurable_page( 'service' );
endwhile;

get_footer();
