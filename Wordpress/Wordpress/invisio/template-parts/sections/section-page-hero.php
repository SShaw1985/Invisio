<?php
/**
 * Shared inner-page hero (title + excerpt/lead).
 *
 * @package Invisio
 */

$slug = get_post_field( 'post_name', get_the_ID() );
$defaults = array(
	'team'                => __( 'Boutique by design — the same senior facilitators from discovery through delivery.', 'invisio' ),
	'our-clients'         => __( 'Trusted by organisations across Ireland and beyond.', 'invisio' ),
	'contact'             => __( "Interested in Invisio, but have a few questions? Why not get in touch? We'd love to hear from you.", 'invisio' ),
	'resources'           => __( 'Find exclusive articles, content and news provided by our expert facilitators and trainers.', 'invisio' ),
	'programmes'          => __( 'Bespoke learning and development for leaders and teams.', 'invisio' ),
	'online-programmes'   => __( 'Learning is a journey — not an event. We design for transfer back into the workplace.', 'invisio' ),
	'bootcamps'           => __( 'Intensive, action-oriented development for teams ready to move past the plateau.', 'invisio' ),
	'learning-philosophy' => __( 'How we design learning that sticks — grounded in neuroscience and real workplace transfer.', 'invisio' ),
	'facilitation'        => __( 'We design and manage the process so your group can focus on the conversation and reach clear outcomes.', 'invisio' ),
	'coaching'            => __( 'Executive, team, and line coaching to build capability and navigate complex challenges.', 'invisio' ),
	'insights'            => __( 'Custom surveys and mystery customer programmes for continuous quality improvement.', 'invisio' ),
	'our-history'         => __( 'Over two decades helping Irish and international organisations unleash the potential of their people.', 'invisio' ),
	'our-approach'        => __( 'We engage leaders, teams, and individuals to unleash potential through facilitation, learning, and coaching.', 'invisio' ),
);

$lead = has_excerpt() ? get_the_excerpt() : ( isset( $defaults[ $slug ] ) ? $defaults[ $slug ] : '' );

get_template_part(
	'template-parts/content',
	'page-hero',
	array(
		'lead' => $lead,
	)
);
