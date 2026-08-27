<?php
/**
 * Homepage content editable via Appearance → Customize.
 *
 * @package Invisio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Theme mod helper with default.
 *
 * @param string $key     Setting key (without invisio_ prefix).
 * @param string $default Default value.
 * @return string
 */
function invisio_mod( $key, $default = '' ) {
	$value = get_theme_mod( 'invisio_' . $key, $default );
	return ( null === $value || '' === $value ) ? $default : $value;
}

/**
 * Image theme mod: uploaded Media Library attachment, or placeholder URL.
 *
 * @param string $key         Setting key (without invisio_ prefix). Stores attachment ID.
 * @param string $default_url Fallback image URL when nothing is uploaded.
 * @return string
 */
function invisio_mod_image( $key, $default_url = '' ) {
	$id = absint( get_theme_mod( 'invisio_' . $key, 0 ) );
	if ( $id ) {
		$url = wp_get_attachment_image_url( $id, 'full' );
		if ( $url ) {
			return $url;
		}
	}
	return $default_url;
}

/**
 * Link theme mod: full URL, site path, page slug, or #anchor.
 *
 * @param string $key     Setting key (without invisio_ prefix).
 * @param string $default Default slug or URL.
 * @return string
 */
function invisio_mod_link( $key, $default = '' ) {
	$value = trim( (string) invisio_mod( $key, $default ) );
	if ( '' === $value ) {
		$value = $default;
	}
	if ( '' === $value ) {
		return '#';
	}
	if ( '#' === $value[0] ) {
		return $value;
	}
	if ( preg_match( '#^(https?:)?//#i', $value ) || 0 === strpos( $value, '/' ) ) {
		return $value;
	}
	return invisio_page_url( $value );
}

/**
 * Register Customizer panels / sections / settings.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 */
function invisio_customize_register( $wp_customize ) {
	$panels = array(
		'invisio_home' => array(
			'title'       => __( 'Invisio Homepage', 'invisio' ),
			'description' => __( 'Edit homepage text and images. Leave the Home page content empty (or use section shortcodes) so these sections display. Images use placeholders until you upload a replacement.', 'invisio' ),
			'priority'    => 30,
			'sections'    => invisio_home_customizer_fields(),
		),
		'invisio_facilitation' => array(
			'title'       => __( 'Invisio Facilitation page', 'invisio' ),
			'description' => __( 'Edit the Facilitation page body. Keep shortcodes on the page; change wording here. Hero title = page title; hero lead = page excerpt.', 'invisio' ),
			'priority'    => 31,
			'sections'    => invisio_facilitation_customizer_fields(),
		),
		'invisio_page_shared' => array(
			'title'       => __( 'Invisio Shared page CTA', 'invisio' ),
			'description' => __( 'Default bottom CTA used by Service / About / Team pages via [invisio_section name="page-cta"].', 'invisio' ),
			'priority'    => 32,
			'sections'    => invisio_shared_cta_customizer_fields(),
		),
		'invisio_site' => array(
			'title'       => __( 'Invisio Footer & contact', 'invisio' ),
			'description' => __( 'Site-wide contact details shown in the footer and used for email links across the theme.', 'invisio' ),
			'priority'    => 29,
			'sections'    => invisio_site_contact_customizer_fields(),
		),
	);

	foreach ( $panels as $panel_id => $panel ) {
		$wp_customize->add_panel(
			$panel_id,
			array(
				'title'       => $panel['title'],
				'description' => $panel['description'],
				'priority'    => $panel['priority'],
			)
		);

		foreach ( $panel['sections'] as $section_id => $section ) {
			$wp_customize->add_section(
				$panel_id . '_' . $section_id,
				array(
					'title' => $section['title'],
					'panel' => $panel_id,
				)
			);

			foreach ( $section['fields'] as $key => $field ) {
				$setting_id = 'invisio_' . $key;
				$is_image   = ! empty( $field['image'] );

				if ( $is_image ) {
					$sanitize = 'absint';
				} elseif ( ! empty( $field['sanitize'] ) ) {
					$sanitize = $field['sanitize'];
				} elseif ( ! empty( $field['textarea'] ) ) {
					$sanitize = 'sanitize_textarea_field';
				} else {
					$sanitize = 'sanitize_text_field';
				}

				$wp_customize->add_setting(
					$setting_id,
					array(
						'default'           => $is_image ? 0 : $field['default'],
						'sanitize_callback' => $sanitize,
						'transport'         => 'refresh',
					)
				);

				if ( $is_image ) {
					$wp_customize->add_control(
						new WP_Customize_Media_Control(
							$wp_customize,
							$setting_id,
							array(
								'label'       => $field['label'],
								'description' => ! empty( $field['description'] )
									? $field['description']
									: __( 'Leave empty to keep the placeholder image.', 'invisio' ),
								'section'     => $panel_id . '_' . $section_id,
								'mime_type'   => 'image',
							)
						)
					);
				} else {
					$wp_customize->add_control(
						$setting_id,
						array(
							'label'       => $field['label'],
							'description' => ! empty( $field['description'] ) ? $field['description'] : '',
							'section'     => $panel_id . '_' . $section_id,
							'type'        => ! empty( $field['textarea'] ) ? 'textarea' : 'text',
						)
					);
				}
			}
		}
	}
}
add_action( 'customize_register', 'invisio_customize_register' );

/**
 * Homepage Customizer field map.
 *
 * @return array
 */
function invisio_home_customizer_fields() {
	return array(
		'hero'         => array(
			'title'  => __( 'Hero', 'invisio' ),
			'fields' => array(
				'hero_title'    => array( 'label' => __( 'Headline', 'invisio' ), 'default' => 'Unleash the potential of your people' ),
				'hero_lead'     => array( 'label' => __( 'Lead paragraph', 'invisio' ), 'default' => 'We help organisations develop confident leaders, stronger teams, and better ways of working through training, coaching and expert facilitation.', 'textarea' => true ),
				'hero_cta'      => array( 'label' => __( 'Button label', 'invisio' ), 'default' => 'Talk to us' ),
				'hero_cta_url'  => array( 'label' => __( 'Button link (e.g. #contact)', 'invisio' ), 'default' => '#contact' ),
				'hero_meta'     => array( 'label' => __( 'Meta line', 'invisio' ), 'default' => 'Dublin-based · In person, virtual, or hybrid' ),
				'hero_img_1'    => array( 'label' => __( 'Strip image 1', 'invisio' ), 'image' => true, 'default' => 0 ),
				'hero_img_2'    => array( 'label' => __( 'Strip image 2', 'invisio' ), 'image' => true, 'default' => 0 ),
				'hero_img_3'    => array( 'label' => __( 'Strip image 3 (feature)', 'invisio' ), 'image' => true, 'default' => 0 ),
				'hero_img_4'    => array( 'label' => __( 'Strip image 4', 'invisio' ), 'image' => true, 'default' => 0 ),
				'hero_img_5'    => array( 'label' => __( 'Strip image 5', 'invisio' ), 'image' => true, 'default' => 0 ),
			),
		),
		'clients'      => array(
			'title'  => __( 'Clients band', 'invisio' ),
			'fields' => array(
				'clients_title'       => array( 'label' => __( 'Title (first part)', 'invisio' ), 'default' => 'Trusted by leading organisations' ),
				'clients_title_accent'=> array( 'label' => __( 'Title (orange part)', 'invisio' ), 'default' => 'across Ireland and beyond.' ),
			),
		),
		'services'     => array(
			'title'  => __( 'Services', 'invisio' ),
			'fields' => array(
				'services_overline' => array( 'label' => __( 'Overline', 'invisio' ), 'default' => 'What we do' ),
				'services_title'    => array( 'label' => __( 'Headline', 'invisio' ), 'default' => 'What would make the biggest difference right now?' ),
				'services_lead'     => array( 'label' => __( 'Lead', 'invisio' ), 'default' => 'Four ways we help organisations move from conversation to lasting change.', 'textarea' => true ),
				'service_1_title'   => array( 'label' => __( 'Panel 1 title', 'invisio' ), 'default' => 'Training and development' ),
				'service_1_text'    => array( 'label' => __( 'Panel 1 text', 'invisio' ), 'default' => 'Build confident leaders and practical skills your people use every day.', 'textarea' => true ),
				'service_1_cta'     => array( 'label' => __( 'Panel 1 CTA', 'invisio' ), 'default' => 'Explore programmes' ),
				'service_1_url'     => array( 'label' => __( 'Panel 1 link', 'invisio' ), 'default' => 'programmes', 'description' => __( 'Page slug (e.g. programmes), full URL, or path.', 'invisio' ) ),
				'service_2_title'   => array( 'label' => __( 'Panel 2 title', 'invisio' ), 'default' => 'Facilitation' ),
				'service_2_text'    => array( 'label' => __( 'Panel 2 text', 'invisio' ), 'default' => 'Workshops, strategy sessions and away-days that reach clear outcomes.', 'textarea' => true ),
				'service_2_cta'     => array( 'label' => __( 'Panel 2 CTA', 'invisio' ), 'default' => 'Explore facilitation' ),
				'service_2_url'     => array( 'label' => __( 'Panel 2 link', 'invisio' ), 'default' => 'facilitation', 'description' => __( 'Page slug (e.g. facilitation), full URL, or path.', 'invisio' ) ),
				'service_3_title'   => array( 'label' => __( 'Panel 3 title', 'invisio' ), 'default' => 'Coaching' ),
				'service_3_text'    => array( 'label' => __( 'Panel 3 text', 'invisio' ), 'default' => 'Executive and team coaching that builds capability through complex challenges.', 'textarea' => true ),
				'service_3_cta'     => array( 'label' => __( 'Panel 3 CTA', 'invisio' ), 'default' => 'Explore coaching' ),
				'service_3_url'     => array( 'label' => __( 'Panel 3 link', 'invisio' ), 'default' => 'coaching', 'description' => __( 'Page slug (e.g. coaching), full URL, or path.', 'invisio' ) ),
				'service_4_title'   => array( 'label' => __( 'Panel 4 title', 'invisio' ), 'default' => 'Insights' ),
				'service_4_text'    => array( 'label' => __( 'Panel 4 text', 'invisio' ), 'default' => 'Surveys, mystery customer programmes and assessments that turn feedback into action.', 'textarea' => true ),
				'service_4_cta'     => array( 'label' => __( 'Panel 4 CTA', 'invisio' ), 'default' => 'Explore insights' ),
				'service_4_url'     => array( 'label' => __( 'Panel 4 link', 'invisio' ), 'default' => 'insights', 'description' => __( 'Page slug (e.g. insights), full URL, or path.', 'invisio' ) ),
				'service_1_image'   => array( 'label' => __( 'Panel 1 image', 'invisio' ), 'image' => true, 'default' => 0 ),
				'service_2_image'   => array( 'label' => __( 'Panel 2 image', 'invisio' ), 'image' => true, 'default' => 0 ),
				'service_3_image'   => array( 'label' => __( 'Panel 3 image', 'invisio' ), 'image' => true, 'default' => 0 ),
				'service_4_image'   => array( 'label' => __( 'Panel 4 image', 'invisio' ), 'image' => true, 'default' => 0 ),
			),
		),
		'about'        => array(
			'title'  => __( 'About / Why Invisio', 'invisio' ),
			'fields' => array(
				'about_overline' => array( 'label' => __( 'Overline', 'invisio' ), 'default' => 'Why Invisio' ),
				'about_title'    => array( 'label' => __( 'Headline', 'invisio' ), 'default' => 'Empowering your people' ),
				'about_lead'     => array( 'label' => __( 'Lead', 'invisio' ), 'default' => 'At Invisio, we help people and organisations grow, develop and achieve meaningful results. We believe the best solutions often already exist within your teams.', 'textarea' => true ),
				'about_text'     => array( 'label' => __( 'Supporting text', 'invisio' ), 'default' => 'Whether facilitating a workshop, delivering training, or providing coaching — in person, virtually, or hybrid.', 'textarea' => true ),
				'about_chips'    => array( 'label' => __( 'Chips (comma-separated)', 'invisio' ), 'default' => 'Leadership, Coaching, Facilitation, Team development' ),
				'about_image'    => array( 'label' => __( 'Photo', 'invisio' ), 'image' => true, 'default' => 0 ),
			),
		),
		'process'      => array(
			'title'  => __( 'How it works', 'invisio' ),
			'fields' => array(
				'process_overline' => array( 'label' => __( 'Overline', 'invisio' ), 'default' => 'How it works' ),
				'process_title'    => array( 'label' => __( 'Headline', 'invisio' ), 'default' => 'Working with Invisio' ),
				'process_1_title'  => array( 'label' => __( 'Step 1 title', 'invisio' ), 'default' => 'Listen' ),
				'process_1_text'   => array( 'label' => __( 'Step 1 text', 'invisio' ), 'default' => 'Your goals, culture, and constraints.' ),
				'process_2_title'  => array( 'label' => __( 'Step 2 title', 'invisio' ), 'default' => 'Design' ),
				'process_2_text'   => array( 'label' => __( 'Step 2 text', 'invisio' ), 'default' => 'The right blend of training, coaching, or facilitation.' ),
				'process_3_title'  => array( 'label' => __( 'Step 3 title', 'invisio' ), 'default' => 'Deliver' ),
				'process_3_text'   => array( 'label' => __( 'Step 3 text', 'invisio' ), 'default' => 'Engaging sessions — your choice of format.' ),
				'process_4_title'  => array( 'label' => __( 'Step 4 title', 'invisio' ), 'default' => 'Embed' ),
				'process_4_text'   => array( 'label' => __( 'Step 4 text', 'invisio' ), 'default' => 'Follow-through so habits stick.' ),
				'process_image'    => array( 'label' => __( 'Photo', 'invisio' ), 'image' => true, 'default' => 0 ),
			),
		),
		'testimonials' => array(
			'title'  => __( 'Testimonials', 'invisio' ),
			'fields' => array(
				'testimonials_overline' => array( 'label' => __( 'Overline', 'invisio' ), 'default' => 'Testimonials' ),
				'testimonials_title'    => array( 'label' => __( 'Headline', 'invisio' ), 'default' => 'Kind words from clients' ),
				'testimonial_1_quote'   => array( 'label' => __( 'Quote 1', 'invisio' ), 'default' => 'They took time to understand our culture first. Meetings got shorter and decisions clearer.', 'textarea' => true ),
				'testimonial_1_name'    => array( 'label' => __( 'Quote 1 name', 'invisio' ), 'default' => 'Programme lead' ),
				'testimonial_1_meta'    => array( 'label' => __( 'Quote 1 meta', 'invisio' ), 'default' => 'Public sector' ),
				'testimonial_1_avatar'  => array( 'label' => __( 'Quote 1 avatar', 'invisio' ), 'image' => true, 'default' => 0 ),
				'stat_number'           => array( 'label' => __( 'Stat number', 'invisio' ), 'default' => '15+' ),
				'stat_title'            => array( 'label' => __( 'Stat title', 'invisio' ), 'default' => 'Client organisations' ),
				'stat_text'             => array( 'label' => __( 'Stat text', 'invisio' ), 'default' => 'Trusted across Ireland' ),
				'testimonial_2_quote'   => array( 'label' => __( 'Quote 2', 'invisio' ), 'default' => 'Invisio facilitated our leadership programme with clarity and energy. Tools participants still use today.', 'textarea' => true ),
				'testimonial_2_name'    => array( 'label' => __( 'Quote 2 name', 'invisio' ), 'default' => 'L&D lead' ),
				'testimonial_2_meta'    => array( 'label' => __( 'Quote 2 meta', 'invisio' ), 'default' => 'Toyota Ireland' ),
				'testimonial_2_logo'    => array( 'label' => __( 'Quote 2 logo', 'invisio' ), 'image' => true, 'default' => 0 ),
				'testimonial_2_avatar'  => array( 'label' => __( 'Quote 2 avatar', 'invisio' ), 'image' => true, 'default' => 0 ),
			),
		),
		'team'         => array(
			'title'  => __( 'Team teaser', 'invisio' ),
			'fields' => array(
				'team_overline' => array( 'label' => __( 'Overline', 'invisio' ), 'default' => 'Who we are' ),
				'team_title'    => array( 'label' => __( 'Headline', 'invisio' ), 'default' => 'Meet your team' ),
				'team_lead'     => array( 'label' => __( 'Lead', 'invisio' ), 'default' => 'Boutique by design — you work with the same senior facilitators from your first discovery call through to delivery.', 'textarea' => true ),
				'team_text_1'   => array( 'label' => __( 'Paragraph 1', 'invisio' ), 'default' => 'Invisio is deliberately small: no hand-offs to junior associates, no revolving subcontractor bench. The people you meet at the start are the people who design your programme, facilitate your sessions, and follow up afterwards.', 'textarea' => true ),
				'team_text_2'   => array( 'label' => __( 'Paragraph 2', 'invisio' ), 'default' => "That continuity matters when you're building leadership capability, strengthening teams, or navigating conversations that need care, clarity, and practical tools — not a different facilitator every time.", 'textarea' => true ),
				'team_cta'      => array( 'label' => __( 'Button label', 'invisio' ), 'default' => 'View full team' ),
				'bento_1'       => array( 'label' => __( 'Bento label 1', 'invisio' ), 'default' => 'Leadership that sticks' ),
				'bento_2'       => array( 'label' => __( 'Bento label 2', 'invisio' ), 'default' => 'Expert facilitation' ),
				'bento_3'       => array( 'label' => __( 'Bento label 3', 'invisio' ), 'default' => 'Practical coaching' ),
				'bento_4'       => array( 'label' => __( 'Bento label 4', 'invisio' ), 'default' => 'Hands-on sessions people enjoy' ),
				'bento_img_1'   => array( 'label' => __( 'Bento image 1', 'invisio' ), 'image' => true, 'default' => 0 ),
				'bento_img_2'   => array( 'label' => __( 'Bento image 2', 'invisio' ), 'image' => true, 'default' => 0 ),
				'bento_img_3'   => array( 'label' => __( 'Bento image 3', 'invisio' ), 'image' => true, 'default' => 0 ),
				'bento_img_4'   => array( 'label' => __( 'Bento image 4', 'invisio' ), 'image' => true, 'default' => 0 ),
			),
		),
		'faq'          => array(
			'title'  => __( 'FAQ', 'invisio' ),
			'fields' => array(
				'faq_overline' => array( 'label' => __( 'Overline', 'invisio' ), 'default' => 'FAQ' ),
				'faq_title'    => array( 'label' => __( 'Headline', 'invisio' ), 'default' => 'Common questions' ),
				'faq_1_q'      => array( 'label' => __( 'Q1', 'invisio' ), 'default' => 'Do you only work with large organisations?' ),
				'faq_1_a'      => array( 'label' => __( 'A1', 'invisio' ), 'default' => 'No — we work with SMEs, enterprises, and public sector bodies. Programmes are scaled to your team size and goals.', 'textarea' => true ),
				'faq_2_q'      => array( 'label' => __( 'Q2', 'invisio' ), 'default' => 'Can you deliver training virtually?' ),
				'faq_2_a'      => array( 'label' => __( 'A2', 'invisio' ), 'default' => 'Yes. We design engaging experiences for in-person, virtual, and hybrid environments.', 'textarea' => true ),
				'faq_3_q'      => array( 'label' => __( 'Q3', 'invisio' ), 'default' => 'How do we get started?' ),
				'faq_3_a'      => array( 'label' => __( 'A3', 'invisio' ), 'default' => "Book a no-pressure discovery call. We'll listen to your context and suggest a sensible next step.", 'textarea' => true ),
				'faq_4_q'      => array( 'label' => __( 'Q4', 'invisio' ), 'default' => "What's the difference between training and facilitation?" ),
				'faq_4_a'      => array( 'label' => __( 'A4', 'invisio' ), 'default' => 'Training builds skills over time. Facilitation helps a group reach outcomes in a session — we often combine both.', 'textarea' => true ),
			),
		),
		'cta'          => array(
			'title'  => __( 'Bottom CTA', 'invisio' ),
			'fields' => array(
				'cta_overline' => array( 'label' => __( 'Overline', 'invisio' ), 'default' => 'Have a programme in mind?' ),
				'cta_title'    => array( 'label' => __( 'Headline', 'invisio' ), 'default' => "Let's talk" ),
				'cta_text'     => array( 'label' => __( 'Text', 'invisio' ), 'default' => "Book a discovery call. We'll map your goals and recommend a practical path — even if that's not us.", 'textarea' => true ),
				'cta_button'   => array( 'label' => __( 'Button label', 'invisio' ), 'default' => 'Contact us' ),
			),
		),
	);
}

/**
 * Facilitation page Customizer fields.
 *
 * @return array
 */
function invisio_facilitation_customizer_fields() {
	return array(
		'intro'  => array(
			'title'  => __( 'Intro', 'invisio' ),
			'fields' => array(
				'fac_overline' => array( 'label' => __( 'Overline', 'invisio' ), 'default' => 'Facilitation' ),
				'fac_lead'     => array( 'label' => __( 'Lead paragraph', 'invisio' ), 'default' => 'Invisio facilitators help groups have productive conversations, reach agreement, and leave with agreed action plans. We hold the process; you own the content.', 'textarea' => true ),
			),
		),
		'style'  => array(
			'title'  => __( 'Facilitation style card', 'invisio' ),
			'fields' => array(
				'fac_style_title' => array( 'label' => __( 'Card title', 'invisio' ), 'default' => 'Our facilitation style' ),
				'fac_style_p1'    => array( 'label' => __( 'Paragraph 1', 'invisio' ), 'default' => 'We keep a clear line of thought around the questions that matter. All opinions count; we protect ideas that might otherwise be lost and help groups explore them fully.', 'textarea' => true ),
				'fac_style_p2'    => array( 'label' => __( 'Paragraph 2', 'invisio' ), 'default' => 'We bring engagement, relationships, disruption, action, and impact to every event — matching the approach to your objectives.', 'textarea' => true ),
				'fac_chips'       => array( 'label' => __( 'Method chips (comma-separated)', 'invisio' ), 'default' => 'ToP, World Café, Open Space, And more' ),
			),
		),
		'phases' => array(
			'title'  => __( 'Session phases', 'invisio' ),
			'fields' => array(
				'fac_phases_overline' => array( 'label' => __( 'Overline', 'invisio' ), 'default' => 'The framework' ),
				'fac_phases_title'    => array( 'label' => __( 'Headline', 'invisio' ), 'default' => 'Every session includes' ),
				'fac_phases_lead'     => array( 'label' => __( 'Lead', 'invisio' ), 'default' => 'Whether two hours or two days, our facilitated events follow four essential phases.', 'textarea' => true ),
				'fac_phase_1_title'   => array( 'label' => __( 'Phase 1 title', 'invisio' ), 'default' => 'Opening' ),
				'fac_phase_1_text'    => array( 'label' => __( 'Phase 1 text', 'invisio' ), 'default' => 'Set focus, build psychological safety, and align the group on the task at hand.', 'textarea' => true ),
				'fac_phase_2_title'   => array( 'label' => __( 'Phase 2 title', 'invisio' ), 'default' => 'Divergence' ),
				'fac_phase_2_text'    => array( 'label' => __( 'Phase 2 text', 'invisio' ), 'default' => 'Explore options, widen thinking, and surface ideas before decisions are made.', 'textarea' => true ),
				'fac_phase_3_title'   => array( 'label' => __( 'Phase 3 title', 'invisio' ), 'default' => 'Convergence' ),
				'fac_phase_3_text'    => array( 'label' => __( 'Phase 3 text', 'invisio' ), 'default' => 'Facilitate decisions, priorities, and commitments the group can stand behind.', 'textarea' => true ),
				'fac_phase_4_title'   => array( 'label' => __( 'Phase 4 title', 'invisio' ), 'default' => 'Closing' ),
				'fac_phase_4_text'    => array( 'label' => __( 'Phase 4 text', 'invisio' ), 'default' => 'Wrap up loose ends and inspire clear next steps and ownership to act.', 'textarea' => true ),
			),
		),
	);
}

/**
 * Shared page CTA Customizer fields.
 *
 * @return array
 */
function invisio_shared_cta_customizer_fields() {
	return array(
		'cta' => array(
			'title'  => __( 'Page CTA band', 'invisio' ),
			'fields' => array(
				'page_cta_title'  => array( 'label' => __( 'Headline', 'invisio' ), 'default' => "What's the next step?" ),
				'page_cta_text'   => array( 'label' => __( 'Text', 'invisio' ), 'default' => 'Reach out to a member of our team to schedule your discovery call.', 'textarea' => true ),
				'page_cta_button' => array( 'label' => __( 'Button label', 'invisio' ), 'default' => 'Get in touch today' ),
			),
		),
	);
}

/**
 * Site-wide footer / contact Customizer fields.
 *
 * @return array
 */
function invisio_site_contact_customizer_fields() {
	return array(
		'contact' => array(
			'title'  => __( 'Contact details', 'invisio' ),
			'fields' => array(
				'contact_email'    => array(
					'label'       => __( 'Email', 'invisio' ),
					'default'     => 'info@invisio.ie',
					'sanitize'    => 'sanitize_email',
					'description' => __( 'Used in the footer and for email links across the site.', 'invisio' ),
				),
				'contact_phone'    => array(
					'label'   => __( 'Phone', 'invisio' ),
					'default' => '+353 (0)1 234 5678',
				),
				'contact_location' => array(
					'label'   => __( 'Location', 'invisio' ),
					'default' => 'Dublin, Ireland',
				),
				'footer_blurb'     => array(
					'label'   => __( 'Footer blurb', 'invisio' ),
					'default' => 'Training, facilitation and coaching.',
					'textarea' => true,
				),
			),
		),
	);
}
