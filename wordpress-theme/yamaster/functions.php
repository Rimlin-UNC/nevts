<?php
/**
 * Theme bootstrap for the Yamaster SIP construction landing page.
 *
 * @package Yamaster
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function yamaster_setup() {
	load_theme_textdomain( 'yamaster', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 240,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support( 'automatic-feed-links' );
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

	register_nav_menus(
		array(
			'primary' => __( 'Основное меню', 'yamaster' ),
			'footer'  => __( 'Меню в подвале', 'yamaster' ),
		)
	);
}
add_action( 'after_setup_theme', 'yamaster_setup' );

function yamaster_enqueue_assets() {
	$theme_version = wp_get_theme()->get( 'Version' );
	$style_path    = get_theme_file_path( '/style.css' );
	$script_path   = get_theme_file_path( '/assets/js/site.js' );
	$style_version = file_exists( $style_path ) ? (string) filemtime( $style_path ) : $theme_version;
	$script_version = file_exists( $script_path ) ? (string) filemtime( $script_path ) : $theme_version;

	wp_enqueue_style( 'yamaster-style', get_stylesheet_uri(), array(), $style_version );
	wp_enqueue_script(
		'yamaster-interactions',
		get_theme_file_uri( '/assets/js/site.js' ),
		array(),
		$script_version,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'yamaster_enqueue_assets' );

function yamaster_primary_menu_fallback() {
	$items = array(
		'Технология'    => 'technology',
		'Комплектации'  => 'services',
		'Этапы'         => 'process',
		'Вопросы'       => 'faq',
	);

	echo '<ul class="primary-menu">';
	foreach ( $items as $label => $section ) {
		printf(
			'<li><a href="%1$s">%2$s</a></li>',
			esc_url( home_url( '/#' . $section ) ),
			esc_html( $label )
		);
	}
	echo '</ul>';
}

function yamaster_footer_menu_fallback() {
	$items = array(
		'Технология'   => 'technology',
		'Комплектации' => 'services',
		'Этапы'        => 'process',
		'Вопросы'      => 'faq',
	);

	echo '<ul class="footer-menu">';
	foreach ( $items as $label => $section ) {
		printf(
			'<li><a href="%1$s">%2$s</a></li>',
			esc_url( home_url( '/#' . $section ) ),
			esc_html( $label )
		);
	}
	echo '</ul>';
}

function yamaster_body_class( $classes ) {
	if ( is_front_page() ) {
		$classes[] = 'yamaster-home';
	}

	return $classes;
}
add_filter( 'body_class', 'yamaster_body_class' );
