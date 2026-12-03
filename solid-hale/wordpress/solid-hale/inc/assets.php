<?php
defined( 'ABSPATH' ) || exit;

add_action( 'wp_enqueue_scripts', function () {
	$v = SH_WERSJA;
	wp_enqueue_style( 'sh-fonty', SH_URI . '/assets/css/fonty.css', array(), $v );
	wp_enqueue_style( 'sh-main', SH_URI . '/assets/css/main.css', array( 'sh-fonty' ), $v );
	wp_enqueue_script( 'sh-main', SH_URI . '/assets/js/main.js', array(), $v, array( 'strategy' => 'defer', 'in_footer' => true ) );

} );

// Preload dwóch najważniejszych fontów (nagłówki i tekst), żeby ograniczyć przeskok przy ładowaniu.
add_action( 'wp_head', function () {
	foreach ( array( 'barlow-condensed-latin-800-normal', 'barlow-latin-400-normal' ) as $f ) {
		printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( SH_URI . '/assets/fonts/' . $f . '.woff2' ) );
	}
}, 2 );

// Ikona strony, gdy nie ustawiono jej w panelu.
add_action( 'wp_head', function () {
	if ( ! has_site_icon() ) {
		printf( '<link rel="icon" href="%s" type="image/png">' . "\n", esc_url( SH_URI . '/assets/img/sygnet.png' ) );
	}
}, 3 );
