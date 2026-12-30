<?php
/**
 * Twenty Twenty-Four Child theme functions.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_stylesheet_directory() . '/inc/cpt-staff.php';
require_once get_stylesheet_directory() . '/inc/cpt-faq.php';
require_once get_stylesheet_directory() . '/inc/form-handler.php';

/**
 * Enqueue parent and child theme styles.
 */
function twentytwentyfour_child_enqueue_styles() {
	$parent_style = 'twentytwentyfour-style';

	wp_enqueue_style(
		$parent_style,
		get_template_directory_uri() . '/style.css',
		array(),
		wp_get_theme( get_template() )->get( 'Version' )
	);

	wp_enqueue_style(
		'twentytwentyfour-child-style',
		get_stylesheet_directory_uri() . '/style.css',
		array( $parent_style ),
		wp_get_theme()->get( 'Version' )
	);

	wp_enqueue_style(
		'twentytwentyfour-child-custom',
		get_stylesheet_directory_uri() . '/css/custom.css',
		array( 'twentytwentyfour-child-style' ),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'twentytwentyfour_child_enqueue_styles' );

/**
 * Map block template slugs to PHP template files.
 *
 * The HTML files in templates/ exist so the block editor picker shows the
 * template name. This filter swaps them for full PHP templates on the front end.
 */
function twentytwentyfour_child_load_php_template( $template ) {
	if ( ! is_page() ) {
		return $template;
	}

	$php_templates = array(
		'page-staff-directory' => 'page-staff-directory.php',
		'page-resources'       => 'page-resources.php',
		'page-contact'         => 'page-contact.php',
	);

	$page_template = get_page_template_slug();
	if ( isset( $php_templates[ $page_template ] ) ) {
		$php_file = get_stylesheet_directory() . '/' . $php_templates[ $page_template ];
		if ( file_exists( $php_file ) ) {
			return $php_file;
		}
	}

	return $template;
}
add_filter( 'template_include', 'twentytwentyfour_child_load_php_template', 99 );

/**
 * Enqueue page-specific scripts.
 */
function twentytwentyfour_child_enqueue_scripts() {
	if ( ! is_page() ) {
		return;
	}

	$slug = get_page_template_slug();

	if ( 'page-staff-directory' === $slug ) {
		wp_enqueue_script(
			'twentytwentyfour-child-staff-filter',
			get_stylesheet_directory_uri() . '/js/staff-filter.js',
			array(),
			wp_get_theme()->get( 'Version' ),
			true
		);
	}

	if ( 'page-resources' === $slug ) {
		wp_enqueue_script(
			'twentytwentyfour-child-accordion',
			get_stylesheet_directory_uri() . '/js/accordion.js',
			array(),
			wp_get_theme()->get( 'Version' ),
			true
		);
	}

	if ( 'page-contact' === $slug ) {
		wp_enqueue_script(
			'twentytwentyfour-child-form-validation',
			get_stylesheet_directory_uri() . '/js/form-validation.js',
			array(),
			wp_get_theme()->get( 'Version' ),
			true
		);
	}
}
add_action( 'wp_enqueue_scripts', 'twentytwentyfour_child_enqueue_scripts' );
