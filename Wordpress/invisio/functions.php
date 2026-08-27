<?php
/**
 * Invisio theme functions.
 *
 * @package Invisio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'INVISIO_VERSION', '1.5.14' );
define( 'INVISIO_DIR', get_template_directory() );
define( 'INVISIO_URI', get_template_directory_uri() );

/**
 * Theme setup.
 */
function invisio_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 320,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary'         => __( 'Primary Menu', 'invisio' ),
			'footer_company'  => __( 'Footer — Company', 'invisio' ),
			'footer_services' => __( 'Footer — Services', 'invisio' ),
		)
	);
}
add_action( 'after_setup_theme', 'invisio_setup' );

/**
 * Enqueue styles and scripts.
 */
function invisio_assets() {
	wp_enqueue_style(
		'invisio-fonts',
		'https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,400;0,700;0,900;1,400;1,700&family=Source+Serif+4:opsz,wght@8..60,400;8..60,600;8..60,700&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'invisio-material-symbols',
		'https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0',
		array(),
		null
	);

	wp_enqueue_style(
		'invisio-main',
		INVISIO_URI . '/assets/css/invisio.css',
		array( 'invisio-fonts', 'invisio-material-symbols' ),
		INVISIO_VERSION
	);

	wp_enqueue_style(
		'invisio-theme',
		get_stylesheet_uri(),
		array( 'invisio-main' ),
		INVISIO_VERSION
	);

	wp_enqueue_script(
		'invisio-js',
		INVISIO_URI . '/assets/js/invisio.js',
		array(),
		INVISIO_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'invisio_assets' );

/**
 * Theme image URL helper.
 *
 * @param string $path Relative path under assets/images/.
 * @return string
 */
function invisio_img( $path ) {
	return trailingslashit( INVISIO_URI . '/assets/images' ) . ltrim( $path, '/' );
}

/**
 * Resolve a page URL by slug, with a sensible fallback.
 *
 * @param string $slug Page slug.
 * @param string $fallback Fallback path if page does not exist.
 * @return string
 */
function invisio_page_url( $slug, $fallback = '' ) {
	$page = get_page_by_path( $slug );
	if ( $page ) {
		return get_permalink( $page );
	}
	$path = $fallback ? $fallback : $slug;
	return home_url( '/' . trim( $path, '/' ) . '/' );
}

/**
 * Contact form mailto / page URL.
 *
 * @return string
 */
function invisio_contact_url() {
	return invisio_page_url( 'contact' ) . '#contact-form';
}

/**
 * Site contact email.
 *
 * @return string
 */
function invisio_email() {
	return apply_filters( 'invisio_email', invisio_mod( 'contact_email', 'info@invisio.ie' ) );
}

/**
 * Site contact phone (display string).
 *
 * @return string
 */
function invisio_phone() {
	return apply_filters( 'invisio_phone', invisio_mod( 'contact_phone', '+353 (0)1 234 5678' ) );
}

/**
 * Site contact location / address line.
 *
 * @return string
 */
function invisio_location() {
	return apply_filters( 'invisio_location', invisio_mod( 'contact_location', 'Dublin, Ireland' ) );
}

/**
 * Whether the current request matches a page slug (or is home for 'home').
 *
 * @param string|array $slugs Slug or list of slugs.
 * @return bool
 */
function invisio_is_page( $slugs ) {
	$slugs = (array) $slugs;
	foreach ( $slugs as $slug ) {
		if ( 'home' === $slug && is_front_page() ) {
			return true;
		}
		if ( is_page( $slug ) ) {
			return true;
		}
	}
	return false;
}

/**
 * Active class helper for nav links.
 *
 * @param string|array $slugs Page slug(s).
 * @param string       $class Extra classes when active.
 * @return string
 */
function invisio_active_class( $slugs, $class = 'is-active' ) {
	return invisio_is_page( $slugs ) ? ' ' . $class : '';
}

/**
 * Aria-current attribute when on matching page.
 *
 * @param string|array $slugs Page slug(s).
 * @return string
 */
function invisio_aria_current( $slugs ) {
	return invisio_is_page( $slugs ) ? ' aria-current="page"' : '';
}

/**
 * Recommended page map for setup docs / tooling.
 *
 * @return array
 */
function invisio_recommended_pages() {
	return array(
		'programmes'           => array( 'title' => 'Programmes', 'template' => 'page-templates/template-service.php' ),
		'online-programmes'    => array( 'title' => 'Online and Hybrid Programmes', 'template' => 'page-templates/template-service.php' ),
		'bootcamps'            => array( 'title' => 'Bootcamps', 'template' => 'page-templates/template-service.php' ),
		'learning-philosophy'  => array( 'title' => 'Learning Philosophy and Methodology', 'template' => 'page-templates/template-service.php' ),
		'facilitation'         => array( 'title' => 'Facilitation', 'template' => 'page-templates/template-service.php' ),
		'coaching'             => array( 'title' => 'Coaching', 'template' => 'page-templates/template-service.php' ),
		'insights'             => array( 'title' => 'What is Insights?', 'template' => 'page-templates/template-service.php' ),
		'our-history'          => array( 'title' => 'Our History', 'template' => 'page-templates/template-about.php' ),
		'our-approach'         => array( 'title' => 'Our Approach', 'template' => 'page-templates/template-about.php' ),
		'team'                 => array( 'title' => 'Our Team', 'template' => 'page-templates/template-team.php' ),
		'our-clients'          => array( 'title' => 'Our Clients', 'template' => 'page-templates/template-clients.php' ),
		'resources'            => array( 'title' => 'Resources', 'template' => 'page-templates/template-resources.php' ),
		'contact'              => array( 'title' => 'Contact', 'template' => 'page-templates/template-contact.php' ),
	);
}

require_once INVISIO_DIR . '/inc/class-primary-walker.php';
require_once INVISIO_DIR . '/inc/class-drawer-walker.php';
require_once INVISIO_DIR . '/inc/class-footer-walker.php';
require_once INVISIO_DIR . '/inc/customizer-home.php';
require_once INVISIO_DIR . '/inc/sections.php';
require_once INVISIO_DIR . '/inc/components.php';
require_once INVISIO_DIR . '/inc/seed-pages.php';
