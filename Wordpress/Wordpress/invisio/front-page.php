<?php
/**
 * Front page template.
 *
 * Empty content → default home sections.
 * Editor content (patterns/shortcodes) → custom order.
 *
 * @package Invisio
 */

get_header();

if ( have_posts() ) {
	while ( have_posts() ) {
		the_post();
		invisio_the_configurable_page( 'home' );
	}
} else {
	invisio_render_default_sections( 'home' );
}

get_footer();
