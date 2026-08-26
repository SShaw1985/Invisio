<?php
/**
 * Resources page CTA (custom copy).
 *
 * @package Invisio
 */
get_template_part(
	'template-parts/content',
	'cta',
	array(
		'title'  => __( "What's the next step?", 'invisio' ),
		'body'   => __( 'Reach out to a member of our team to schedule your discovery call.', 'invisio' ),
		'button' => __( 'Get in touch today', 'invisio' ),
	)
);
