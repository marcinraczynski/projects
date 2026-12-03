<?php
defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'custom-logo', array(
		'height'      => 80,
		'width'       => 280,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'editor-styles' );
	add_editor_style( array( 'assets/css/fonty.css', 'assets/css/edytor.css' ) );

	register_nav_menus( array(
		'glowne'        => 'Menu główne',
		'stopka-oferta' => 'Stopka: kolumna 1 (Oferta)',
		'stopka-hale'   => 'Stopka: kolumna 2 (Hale stalowe)',
		'stopka-firma'  => 'Stopka: kolumna 3 (Firma)',
		'stopka-dol'    => 'Stopka: dolny pasek',
	) );
} );

// Porządki: bez emoji, generatora i linków, których strona nie potrzebuje.
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );
add_filter( 'emoji_svg_url', '__return_false' );

// Klasa body, po której style rozpoznają motyw (jak .sh we froncie).
add_filter( 'body_class', function ( $c ) {
	$c[] = 'sh';
	return $c;
} );

/**
 * Logo w nagłówku i stopce: z Wygląd > Dostosuj > Tożsamość witryny, a gdy brak, plik motywu.
 */
function sh_logo_url() {
	$id = get_theme_mod( 'custom_logo' );
	if ( $id ) {
		$src = wp_get_attachment_image_url( $id, 'full' );
		if ( $src ) {
			return $src;
		}
	}
	return SH_URI . '/assets/img/logo.png';
}
