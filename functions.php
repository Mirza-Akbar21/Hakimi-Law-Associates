<?php
/**
 * Hakimi Law Associates Theme Functions and Definitions.
 *
 * @package HakimiLaw
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'HAKIMI_THEME_VERSION', '1.0.0' );
define( 'HAKIMI_THEME_DIR', get_template_directory() );
define( 'HAKIMI_THEME_URI', get_template_directory_uri() );

/**
 * Theme setup.
 */
function hakimi_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 60,
			'width'       => 240,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary'           => __( 'Primary Navigation', 'hakimi-law' ),
			'footer_services'   => __( 'Footer Services', 'hakimi-law' ),
			'footer_industries' => __( 'Footer Industries', 'hakimi-law' ),
			'footer_legal'      => __( 'Footer Legal & Governance', 'hakimi-law' ),
		)
	);
}
add_action( 'after_setup_theme', 'hakimi_theme_setup' );

/**
 * Enqueue scripts and styles.
 */
function hakimi_enqueue_assets() {
	// Self-hosted fonts.
	wp_enqueue_style(
		'hakimi-fonts',
		HAKIMI_THEME_URI . '/assets/fonts/fonts.css',
		array(),
		HAKIMI_THEME_VERSION
	);

	// Main stylesheet (prefer minified if present).
	$css_file = file_exists( HAKIMI_THEME_DIR . '/assets/css/theme.min.css' )
		? '/assets/css/theme.min.css'
		: '/assets/css/theme.css';

	wp_enqueue_style(
		'hakimi-theme',
		HAKIMI_THEME_URI . $css_file,
		array( 'hakimi-fonts' ),
		HAKIMI_THEME_VERSION
	);

	// GSAP + ScrollTrigger (self-hosted).
	wp_enqueue_script(
		'hakimi-gsap',
		HAKIMI_THEME_URI . '/assets/vendor/gsap/gsap.min.js',
		array(),
		'3.12.5',
		true
	);
	wp_enqueue_script(
		'hakimi-scrolltrigger',
		HAKIMI_THEME_URI . '/assets/vendor/gsap/ScrollTrigger.min.js',
		array( 'hakimi-gsap' ),
		'3.12.5',
		true
	);

	// Theme JS (prefer minified if present).
	$js_file = file_exists( HAKIMI_THEME_DIR . '/assets/js/theme.min.js' )
		? '/assets/js/theme.min.js'
		: '/assets/js/theme.js';

	wp_enqueue_script(
		'hakimi-theme-js',
		HAKIMI_THEME_URI . $js_file,
		array( 'hakimi-gsap', 'hakimi-scrolltrigger' ),
		HAKIMI_THEME_VERSION,
		true
	);

	wp_localize_script(
		'hakimi-theme-js',
		'hakimiData',
		array(
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'hakimi_enquiry_nonce' ),
			'ga4Id'   => hakimi_get_setting( 'ga4_measurement_id', '' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'hakimi_enqueue_assets' );

/**
 * Add defer/async attributes where appropriate.
 */
function hakimi_script_loader_tag( $tag, $handle ) {
	if ( in_array( $handle, array( 'hakimi-gsap', 'hakimi-scrolltrigger', 'hakimi-theme-js' ), true ) ) {
		return str_replace( ' src', ' defer src', $tag );
	}
	return $tag;
}
add_filter( 'script_loader_tag', 'hakimi_script_loader_tag', 10, 2 );

/**
 * Modular theme includes.
 */
require_once HAKIMI_THEME_DIR . '/inc/theme-settings.php';
require_once HAKIMI_THEME_DIR . '/inc/icons.php';
require_once HAKIMI_THEME_DIR . '/inc/cpt-taxonomies.php';
require_once HAKIMI_THEME_DIR . '/inc/meta-boxes.php';
require_once HAKIMI_THEME_DIR . '/inc/seo-schema.php';
require_once HAKIMI_THEME_DIR . '/inc/forms.php';
require_once HAKIMI_THEME_DIR . '/inc/seeder.php';
