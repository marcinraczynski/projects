<?php
defined( 'ABSPATH' ) || exit;

add_action( 'wp_enqueue_scripts', function () {
	$v = SH_WERSJA;
	wp_enqueue_style( 'sh-fonty', SH_URI . '/assets/css/fonty.css', array(), $v );
	wp_enqueue_style( 'sh-main', SH_URI . '/assets/css/main.css', array( 'sh-fonty' ), $v );
	wp_enqueue_style( 'sh-sekcje', SH_URI . '/assets/css/sekcje.css', array( 'sh-main' ), $v );
	wp_enqueue_script( 'sh-animacje', SH_URI . '/assets/js/animacje.js', array(), $v, array( 'strategy' => 'defer', 'in_footer' => true ) );

	// Style i skrypt konkretnej strony (assets/css/strony/<slug>.css, assets/js/strony/<slug>.js).
	// Realizacja: realizacja.js (galeria). Lista wpisów i wpis: blog.css.
	if ( is_front_page() ) {
		$slug = 'strona-glowna';
	} elseif ( is_singular( 'realizacja' ) ) {
		$slug = 'realizacja';
	} elseif ( is_home() || is_singular( 'post' ) || is_category() || is_tag() ) {
		$slug = 'blog';
	} else {
		$slug = is_page() ? sh_szablon_strony( get_queried_object_id() ) : '';
	}
	$css = 'realizacja' === $slug ? 'realizacje' : $slug;
	if ( $css && is_file( SH_DIR . '/assets/css/strony/' . $css . '.css' ) ) {
		wp_enqueue_style( 'sh-strona', SH_URI . '/assets/css/strony/' . $css . '.css', array( 'sh-sekcje' ), $v );
	}
	// Formularze zapytań: walidacja i wysyłka do REST (inc/formularze.php), potem „Dziękujemy”.
	wp_enqueue_script( 'sh-formularz', SH_URI . '/assets/js/formularz.js', array(), $v, array( 'strategy' => 'defer', 'in_footer' => true ) );
	wp_add_inline_script( 'sh-formularz', 'window.shFormularz=' . wp_json_encode( array(
		'dziekujemy' => home_url( '/dziekujemy/' ),
		'rest'       => rest_url( 'solid-hale/v1/zapytanie' ),
	) ) . ';', 'before' );
	$zal = array( 'sh-formularz' );
	if ( 'konfigurator' === $slug ) {
		// Silnik szablonu i logika konfiguratora 1:1 z podglądu (kolejność ma znaczenie).
		wp_enqueue_script( 'sh-dc-lite', SH_URI . '/assets/js/dc-lite.js', array(), $v, array( 'strategy' => 'defer', 'in_footer' => true ) );
		wp_enqueue_script( 'sh-konfigurator-logika', SH_URI . '/assets/js/konfigurator-logika.js', array( 'sh-dc-lite' ), $v, array( 'strategy' => 'defer', 'in_footer' => true ) );
		$zal[] = 'sh-konfigurator-logika';
	}
	if ( $slug && is_file( SH_DIR . '/assets/js/strony/' . $slug . '.js' ) ) {
		wp_enqueue_script( 'sh-strona', SH_URI . '/assets/js/strony/' . $slug . '.js', $zal, $v, array( 'strategy' => 'defer', 'in_footer' => true ) );
	}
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
