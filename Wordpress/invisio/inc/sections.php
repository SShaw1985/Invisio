<?php
/**
 * Unified Invisio sections: shortcodes, patterns, default stacks.
 *
 * Shortcode: [invisio_section name="page-hero"]
 * Patterns:  Patterns → Invisio Home / Shared / Service / About / Team / Clients / Contact / Resources
 *
 * @package Invisio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Section registry: key => [ dir relative to template-parts, label, pattern category ].
 *
 * Home sections live in template-parts/home/section-{key}.php
 * Page sections live in template-parts/sections/section-{key}.php
 *
 * @return array
 */
function invisio_section_registry() {
	static $registry = null;
	if ( null !== $registry ) {
		return $registry;
	}

	$home = array(
		'hero'         => array( 'home', __( 'Home: Hero', 'invisio' ), 'invisio-home' ),
		'clients'      => array( 'home', __( 'Home: Client logos', 'invisio' ), 'invisio-home' ),
		'services'     => array( 'home', __( 'Home: Services', 'invisio' ), 'invisio-home' ),
		'about'        => array( 'home', __( 'Home: About / Why Invisio', 'invisio' ), 'invisio-home' ),
		'process'      => array( 'home', __( 'Home: How it works', 'invisio' ), 'invisio-home' ),
		'testimonials' => array( 'home', __( 'Home: Testimonials', 'invisio' ), 'invisio-home' ),
		'team'         => array( 'home', __( 'Home: Team teaser', 'invisio' ), 'invisio-home' ),
		'faq'          => array( 'home', __( 'Home: FAQ', 'invisio' ), 'invisio-home' ),
		'cta'          => array( 'home', __( 'Home: Contact CTA', 'invisio' ), 'invisio-home' ),
	);

	$shared = array(
		'page-hero' => array( 'sections', __( 'Shared: Page hero', 'invisio' ), 'invisio-shared' ),
		'page-cta'  => array( 'sections', __( 'Shared: Page CTA', 'invisio' ), 'invisio-shared' ),
	);

	$team = array(
		'team-profiles' => array( 'sections', __( 'Team: Profiles', 'invisio' ), 'invisio-team' ),
	);

	$clients = array(
		'clients-logos'  => array( 'sections', __( 'Clients: Logo grid', 'invisio' ), 'invisio-clients' ),
		'clients-quotes' => array( 'sections', __( 'Clients: Quote carousel', 'invisio' ), 'invisio-clients' ),
	);

	$contact = array(
		'contact-channels' => array( 'sections', __( 'Contact: Call / chat / form', 'invisio' ), 'invisio-contact' ),
		'contact-map'      => array( 'sections', __( 'Contact: Map / Find us', 'invisio' ), 'invisio-contact' ),
	);

	$resources = array(
		'resources-main' => array( 'sections', __( 'Resources: Brochures & articles', 'invisio' ), 'invisio-resources' ),
		'resources-cta'  => array( 'sections', __( 'Resources: CTA', 'invisio' ), 'invisio-resources' ),
	);

	$bodies = array(
		'body-programmes'          => array( 'sections', __( 'Service: Programmes body', 'invisio' ), 'invisio-service' ),
		'body-online-programmes'   => array( 'sections', __( 'Service: Online programmes body', 'invisio' ), 'invisio-service' ),
		'body-bootcamps'           => array( 'sections', __( 'Service: Bootcamps body', 'invisio' ), 'invisio-service' ),
		'body-learning-philosophy' => array( 'sections', __( 'Service: Learning philosophy body', 'invisio' ), 'invisio-service' ),
		'body-facilitation'        => array( 'sections', __( 'Service: Facilitation body', 'invisio' ), 'invisio-service' ),
		'body-coaching'            => array( 'sections', __( 'Service: Coaching body', 'invisio' ), 'invisio-service' ),
		'body-insights'            => array( 'sections', __( 'Service: Insights body', 'invisio' ), 'invisio-service' ),
		'body-our-history'         => array( 'sections', __( 'About: Our History body', 'invisio' ), 'invisio-about' ),
		'body-our-approach'        => array( 'sections', __( 'About: Our Approach body', 'invisio' ), 'invisio-about' ),
	);

	$registry = array_merge( $home, $shared, $team, $clients, $contact, $resources, $bodies );
	return $registry;
}

/**
 * Homepage section keys (compat).
 *
 * @return string[]
 */
function invisio_home_section_keys() {
	return array( 'hero', 'clients', 'services', 'about', 'process', 'testimonials', 'team', 'faq', 'cta' );
}

/**
 * Default homepage order.
 *
 * @return string[]
 */
function invisio_default_home_sections() {
	return invisio_home_section_keys();
}

/**
 * Default section stack for a page slug / template type.
 *
 * @param string $type Optional override: home|team|clients|contact|resources|service|about.
 * @return string[]
 */
function invisio_default_page_sections( $type = '' ) {
	$slug = get_post_field( 'post_name', get_queried_object_id() );

	if ( ! $type ) {
		if ( is_front_page() ) {
			$type = 'home';
		} elseif ( 'team' === $slug ) {
			$type = 'team';
		} elseif ( 'our-clients' === $slug ) {
			$type = 'clients';
		} elseif ( 'contact' === $slug ) {
			$type = 'contact';
		} elseif ( 'resources' === $slug ) {
			$type = 'resources';
		} elseif ( in_array( $slug, array( 'our-history', 'our-approach' ), true ) ) {
			$type = 'about';
		} else {
			$type = 'service';
		}
	}

	switch ( $type ) {
		case 'home':
			return invisio_default_home_sections();
		case 'team':
			return array( 'page-hero', 'team-profiles', 'page-cta' );
		case 'clients':
			return array( 'page-hero', 'clients-logos', 'clients-quotes', 'page-cta' );
		case 'contact':
			return array( 'page-hero', 'contact-channels', 'contact-map' );
		case 'resources':
			return array( 'page-hero', 'resources-main', 'resources-cta' );
		case 'about':
			$body = ( 'our-approach' === $slug ) ? 'body-our-approach' : 'body-our-history';
			return array( 'page-hero', $body, 'page-cta' );
		case 'service':
		default:
			$body_map = array(
				'programmes'           => 'body-programmes',
				'online-programmes'    => 'body-online-programmes',
				'bootcamps'            => 'body-bootcamps',
				'learning-philosophy'  => 'body-learning-philosophy',
				'facilitation'         => 'body-facilitation',
				'coaching'             => 'body-coaching',
				'insights'             => 'body-insights',
			);
			$body = isset( $body_map[ $slug ] ) ? $body_map[ $slug ] : '';
			$stack = array( 'page-hero' );
			if ( $body ) {
				$stack[] = $body;
			}
			$stack[] = 'page-cta';
			return $stack;
	}
}

/**
 * Render a named section (home or page).
 *
 * @param string $name Section key.
 * @return string
 */
function invisio_render_section( $name ) {
	$name     = sanitize_key( $name );
	$registry = invisio_section_registry();
	if ( ! isset( $registry[ $name ] ) ) {
		return '';
	}

	$dir = $registry[ $name ][0];
	ob_start();
	get_template_part( 'template-parts/' . $dir . '/section', $name );
	return (string) ob_get_clean();
}

/**
 * @param string $name Section key.
 * @return string
 */
function invisio_render_home_section( $name ) {
	return invisio_render_section( $name );
}

/**
 * Shortcode: [invisio_section name="page-hero"]
 * Contact form: [invisio_section name="contact-channels" cf7="c8f1f2f"]
 *
 * @param array $atts Attributes.
 * @return string
 */
function invisio_section_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'name' => '',
			'cf7'  => '',
		),
		$atts,
		'invisio_section'
	);

	if ( $atts['cf7'] ) {
		$GLOBALS['invisio_contact_cf7_id'] = sanitize_text_field( $atts['cf7'] );
	}

	return invisio_render_section( $atts['name'] );
}
add_shortcode( 'invisio_section', 'invisio_section_shortcode' );

/**
 * HTML for the contact page form (CF7 when configured, otherwise a starter form).
 *
 * Set via [invisio_section name="contact-channels" cf7="c8f1f2f"],
 * [invisio_contact_channels cf7="c8f1f2f"], or the invisio_contact_cf7_id filter.
 *
 * @return string
 */
function invisio_get_contact_form_html() {
	if ( ! empty( $GLOBALS['invisio_contact_form_html'] ) ) {
		return (string) $GLOBALS['invisio_contact_form_html'];
	}

	$cf7_id = '';
	if ( ! empty( $GLOBALS['invisio_contact_cf7_id'] ) ) {
		$cf7_id = (string) $GLOBALS['invisio_contact_cf7_id'];
	}
	$cf7_id = apply_filters( 'invisio_contact_cf7_id', $cf7_id );
	$cf7_id = sanitize_text_field( $cf7_id );

	global $shortcode_tags;
	$all_tags = ( ! empty( $GLOBALS['invisio_all_shortcode_tags'] ) && is_array( $GLOBALS['invisio_all_shortcode_tags'] ) )
		? $GLOBALS['invisio_all_shortcode_tags']
		: $shortcode_tags;

	// During early expand shortcode_exists('contact-form-7') is false — check the full tag list.
	if ( $cf7_id && isset( $all_tags['contact-form-7'] ) ) {
		$prev           = $shortcode_tags;
		$shortcode_tags = $all_tags;
		$html           = do_shortcode( '[contact-form-7 id="' . esc_attr( $cf7_id ) . '"]' );
		$shortcode_tags = $prev;
		if ( $html && false === strpos( $html, '[contact-form-7' ) ) {
			return $html;
		}
	}

	// If a CF7 id was requested, do not fall back to the starter form.
	if ( $cf7_id ) {
		return '<p class="body-medium">' . esc_html__( 'Contact form could not be loaded. Check that Contact Form 7 is active and the form id is correct.', 'invisio' ) . '</p>';
	}

	ob_start();
	?>
	<form class="contact-form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
		<input type="hidden" name="action" value="invisio_contact">
		<?php wp_nonce_field( 'invisio_contact', 'invisio_contact_nonce' ); ?>
		<div class="form-row">
			<div class="field">
				<label for="first-name"><?php esc_html_e( 'First name', 'invisio' ); ?></label>
				<input type="text" id="first-name" name="first_name" autocomplete="given-name" required>
			</div>
			<div class="field">
				<label for="last-name"><?php esc_html_e( 'Last name', 'invisio' ); ?></label>
				<input type="text" id="last-name" name="last_name" autocomplete="family-name" required>
			</div>
		</div>
		<div class="field">
			<label for="work-email"><?php esc_html_e( 'Work email', 'invisio' ); ?></label>
			<input type="email" id="work-email" name="work_email" autocomplete="email" required>
		</div>
		<div class="field">
			<label for="company-name"><?php esc_html_e( 'Company name', 'invisio' ); ?></label>
			<input type="text" id="company-name" name="company_name" autocomplete="organization">
		</div>
		<div class="field">
			<label for="help-message"><?php esc_html_e( 'How can we help?', 'invisio' ); ?></label>
			<textarea id="help-message" name="help_message" required></textarea>
		</div>
		<div class="field">
			<label for="hear-about"><?php esc_html_e( 'How did you hear about us?', 'invisio' ); ?></label>
			<textarea id="hear-about" name="hear_about"></textarea>
		</div>
		<button type="submit" class="btn btn-filled">
			<?php esc_html_e( 'Submit', 'invisio' ); ?>
			<span class="material-symbols-rounded" style="font-size: 20px;">arrow_forward</span>
		</button>
	</form>
	<?php
	return trim( ob_get_clean() );
}

/**
 * Alias shortcodes for home keys: [invisio_hero], etc.
 */
function invisio_register_section_alias_shortcodes() {
	foreach ( array_keys( invisio_section_registry() ) as $key ) {
		$tag = 'invisio_' . str_replace( '-', '_', $key );
		add_shortcode(
			$tag,
			static function () use ( $key ) {
				return invisio_render_section( $key );
			}
		);
	}
}
add_action( 'init', 'invisio_register_section_alias_shortcodes' );

/**
 * Register pattern categories + patterns for every section + full page stacks.
 */
function invisio_register_section_patterns() {
	if ( ! function_exists( 'register_block_pattern_category' ) ) {
		return;
	}

	$categories = array(
		'invisio-home'      => __( 'Invisio Home', 'invisio' ),
		'invisio-shared'    => __( 'Invisio Shared', 'invisio' ),
		'invisio-service'   => __( 'Invisio Service', 'invisio' ),
		'invisio-about'     => __( 'Invisio About', 'invisio' ),
		'invisio-team'      => __( 'Invisio Team', 'invisio' ),
		'invisio-clients'   => __( 'Invisio Clients', 'invisio' ),
		'invisio-contact'   => __( 'Invisio Contact', 'invisio' ),
		'invisio-resources' => __( 'Invisio Resources', 'invisio' ),
	);

	foreach ( $categories as $slug => $label ) {
		register_block_pattern_category( $slug, array( 'label' => $label ) );
	}

	foreach ( invisio_section_registry() as $key => $meta ) {
		register_block_pattern(
			'invisio/section-' . $key,
			array(
				'title'       => $meta[1],
				'description' => __( 'Reusable Invisio section. Drag to reorder in the page editor.', 'invisio' ),
				'categories'  => array( $meta[2] ),
				'content'     => '<!-- wp:shortcode -->[invisio_section name="' . esc_attr( $key ) . '"]<!-- /wp:shortcode -->',
			)
		);
	}

	$full_pages = array(
		'home'      => array( __( 'Home: Full page (default order)', 'invisio' ), 'invisio-home', invisio_default_home_sections() ),
		'team'      => array( __( 'Team: Full page', 'invisio' ), 'invisio-team', array( 'page-hero', 'team-profiles', 'page-cta' ) ),
		'clients'   => array( __( 'Clients: Full page', 'invisio' ), 'invisio-clients', array( 'page-hero', 'clients-logos', 'clients-quotes', 'page-cta' ) ),
		'contact'   => array( __( 'Contact: Full page', 'invisio' ), 'invisio-contact', array( 'page-hero', 'contact-channels', 'contact-map' ) ),
		'resources' => array( __( 'Resources: Full page', 'invisio' ), 'invisio-resources', array( 'page-hero', 'resources-main', 'resources-cta' ) ),
	);

	foreach ( $full_pages as $id => $cfg ) {
		$full = '';
		foreach ( $cfg[2] as $key ) {
			$full .= '<!-- wp:shortcode -->[invisio_section name="' . esc_attr( $key ) . '"]<!-- /wp:shortcode -->' . "\n\n";
		}
		register_block_pattern(
			'invisio/full-' . $id,
			array(
				'title'       => $cfg[0],
				'description' => __( 'All sections for this page type in the default order.', 'invisio' ),
				'categories'  => array( $cfg[1] ),
				'content'     => trim( $full ),
			)
		);
	}

	// Full service stacks per slug.
	$service_bodies = array(
		'programmes'           => 'body-programmes',
		'online-programmes'    => 'body-online-programmes',
		'bootcamps'            => 'body-bootcamps',
		'learning-philosophy'  => 'body-learning-philosophy',
		'facilitation'         => 'body-facilitation',
		'coaching'             => 'body-coaching',
		'insights'             => 'body-insights',
		'our-history'          => 'body-our-history',
		'our-approach'         => 'body-our-approach',
	);

	foreach ( $service_bodies as $slug => $body ) {
		$cat   = ( 0 === strpos( $slug, 'our-' ) ) ? 'invisio-about' : 'invisio-service';
		$label = sprintf(
			/* translators: %s: page slug */
			__( 'Full page: %s', 'invisio' ),
			$slug
		);
		$keys = array( 'page-hero', $body, 'page-cta' );
		$full = '';
		foreach ( $keys as $key ) {
			$full .= '<!-- wp:shortcode -->[invisio_section name="' . esc_attr( $key ) . '"]<!-- /wp:shortcode -->' . "\n\n";
		}
		register_block_pattern(
			'invisio/full-' . $slug,
			array(
				'title'       => $label,
				'description' => __( 'Hero + body + CTA for this page.', 'invisio' ),
				'categories'  => array( $cat ),
				'content'     => trim( $full ),
			)
		);
	}
}
add_action( 'init', 'invisio_register_section_patterns' );

/**
 * Output a default section stack.
 *
 * @param string $type Stack type.
 */
function invisio_render_default_sections( $type = '' ) {
	foreach ( invisio_default_page_sections( $type ) as $key ) {
		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- template parts escape their own output.
		echo invisio_render_section( $key );
	}
}

/**
 * Output default homepage.
 */
function invisio_render_default_home() {
	invisio_render_default_sections( 'home' );
}

/**
 * Whether post content has meaningful output (ignores empty Gutenberg paragraphs).
 *
 * @param string $content Raw post content.
 * @return bool
 */
function invisio_content_is_empty( $content ) {
	$content = (string) $content;
	// Strip block comments.
	$content = preg_replace( '/<!--.*?-->/s', '', $content );
	$content = wp_strip_all_tags( $content );
	$content = preg_replace( '/\x{00a0}/u', ' ', $content ); // nbsp
	$content = trim( $content );
	return '' === $content;
}

/**
 * Render page content if present, otherwise the default section stack for $type.
 *
 * @param string $type Stack type for empty content.
 */
function invisio_the_configurable_page( $type ) {
	$post    = get_post();
	$content = $post ? (string) $post->post_content : (string) get_the_content( null, false );
	if ( ! invisio_content_is_empty( $content ) ) {
		$class = ( 'home' === $type ) ? 'invisio-home-content' : 'invisio-page-content';
		echo '<div class="' . esc_attr( $class ) . '">';
		the_content();
		echo '</div>';
		return;
	}
	invisio_render_default_sections( $type );
}
