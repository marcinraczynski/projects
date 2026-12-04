<?php
/**
 * Formularze zapytań (formularze na stronach i konfigurator).
 *
 * Przeglądarka wysyła JSON na /wp-json/solid-hale/v1/zapytanie. Serwer sprawdza dane, pułapkę na boty
 * (ukryte pole i minimalny czas wypełniania) i limit zapytań z jednego adresu, zapisuje zapytanie
 * w panelu (Zapytania) i wysyła e-mail do odbiorcy z Wygląd > Dostosuj > Formularze.
 * Przy konfiguratorze klient dostaje zestawienie na swój e-mail.
 */

defined( 'ABSPATH' ) || exit;

/** Odbiorca zapytań (Dostosuj > Formularze). Domyślnie e-mail firmy. */
function sh_form_odbiorca() {
	$e = trim( (string) get_theme_mod( 'sh_form_odbiorca', '' ) );
	return is_email( $e ) ? $e : sh_dane( 'email' );
}

add_action( 'customize_register', function ( WP_Customize_Manager $wpc ) {
	$wpc->add_section( 'sh_formularze', array(
		'title'       => 'Formularze',
		'description' => 'Gdzie trafiają zapytania z formularzy i konfiguratora. Każde zapytanie jest też zapisane w panelu (menu Zapytania).',
		'priority'    => 31,
	) );
	$pola = array(
		'sh_form_odbiorca' => array( 'E-mail odbiorcy zapytań', 'Puste = e-mail firmy z „Dane firmy”. Kilka adresów: oddziel przecinkiem.', 'text' ),
		'sh_form_kopia'    => array( 'Ukryta kopia (opcjonalnie)', 'Np. adres do archiwum zapytań.', 'text' ),
		'sh_form_klient'   => array( 'Wysyłaj klientowi zestawienie z konfiguratora', 'Klient dostaje na swój e-mail podsumowanie konfiguracji i szacunek.', 'checkbox' ),
	);
	foreach ( $pola as $k => $p ) {
		$wpc->add_setting( $k, array(
			'default'           => 'sh_form_klient' === $k ? 1 : '',
			'sanitize_callback' => 'checkbox' === $p[2] ? 'absint' : 'sanitize_text_field',
		) );
		$wpc->add_control( $k, array( 'label' => $p[0], 'description' => $p[1], 'section' => 'sh_formularze', 'type' => $p[2] ) );
	}
} );

/* ---------- Zapytania w panelu ---------- */

add_action( 'init', function () {
	register_post_type( 'sh_zapytanie', array(
		'labels'          => array(
			'name'          => 'Zapytania',
			'singular_name' => 'Zapytanie',
			'all_items'     => 'Wszystkie zapytania',
			'edit_item'     => 'Zapytanie',
			'menu_name'     => 'Zapytania',
			'not_found'     => 'Brak zapytań.',
		),
		'public'          => false,
		'show_ui'         => true,
		'show_in_menu'    => true,
		'menu_icon'       => 'dashicons-email-alt',
		'menu_position'   => 25,
		'supports'        => array( 'title' ),
		'capability_type' => 'post',
		'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
		'map_meta_cap'    => true,
	) );
} );

add_filter( 'manage_sh_zapytanie_posts_columns', function ( $k ) {
	return array(
		'cb'        => $k['cb'],
		'title'     => 'Zapytanie',
		'sh_kontakt' => 'Kontakt',
		'sh_mail'   => 'E-mail do firmy',
		'date'      => 'Data',
	);
} );

add_action( 'manage_sh_zapytanie_posts_custom_column', function ( $kol, $id ) {
	if ( 'sh_kontakt' === $kol ) {
		echo esc_html( trim( get_post_meta( $id, '_sh_telefon', true ) . '  ' . get_post_meta( $id, '_sh_email', true ) ) );
	} elseif ( 'sh_mail' === $kol ) {
		echo get_post_meta( $id, '_sh_wyslano', true ) ? 'wysłany' : '<strong style="color:#b32d2e">nie wysłany</strong>';
	}
}, 10, 2 );

add_action( 'add_meta_boxes_sh_zapytanie', function () {
	add_meta_box( 'sh-zapytanie', 'Treść zapytania', function ( $post ) {
		echo '<pre style="white-space:pre-wrap;font:14px/1.6 -apple-system,sans-serif;margin:0">' . esc_html( $post->post_content ) . '</pre>';
	}, 'sh_zapytanie', 'normal', 'high' );
} );

/* ---------- Odbiór zapytań ---------- */

add_action( 'rest_api_init', function () {
	register_rest_route( 'solid-hale/v1', '/zapytanie', array(
		'methods'             => 'POST',
		'callback'            => 'sh_form_odbierz',
		'permission_callback' => '__return_true',
	) );
} );

/** Czyści tekst z formularza: bez znaczników, z ograniczoną długością. */
function sh_form_txt( $v, $max = 300 ) {
	return mb_substr( trim( sanitize_textarea_field( is_scalar( $v ) ? (string) $v : '' ) ), 0, $max );
}

/** Pary [etykieta, wartość] z formularza (maks. 30). */
function sh_form_pary( $v ) {
	$out = array();
	foreach ( array_slice( is_array( $v ) ? $v : array(), 0, 30 ) as $p ) {
		if ( is_array( $p ) && 2 === count( $p ) ) {
			$k = sh_form_txt( $p[0], 80 );
			$w = sh_form_txt( $p[1], 2000 );
			if ( '' !== $k && '' !== $w ) {
				$out[] = array( $k, $w );
			}
		}
	}
	return $out;
}

function sh_form_odbierz( WP_REST_Request $req ) {
	$d    = (array) $req->get_json_params();
	$blad = function ( $msg, $kod = 400 ) {
		return new WP_REST_Response( array( 'ok' => false, 'blad' => $msg ), $kod );
	};

	// Pułapka na boty: ukryte pole wypełnione albo formularz wysłany szybciej niż w 3 sekundy. Odpowiedź „ok”, nic nie idzie dalej.
	if ( ! empty( $d['www'] ) || ( isset( $d['t'] ) && (int) $d['t'] < 3000 ) ) {
		return new WP_REST_Response( array( 'ok' => true ), 200 );
	}

	// Limit: 5 zapytań z jednego adresu w 10 minut.
	$ip    = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$klucz = 'sh_form_' . md5( $ip . wp_salt( 'nonce' ) );
	$ile   = (int) get_transient( $klucz );
	if ( $ile >= 5 ) {
		return $blad( 'Wysłano już kilka zapytań. Spróbuj za kilka minut albo zadzwoń.', 429 );
	}

	$typ     = in_array( $d['typ'] ?? '', array( 'kontakt', 'konfigurator' ), true ) ? $d['typ'] : 'kontakt';
	$imie    = sh_form_txt( $d['imie'] ?? '', 120 );
	$telefon = sh_form_txt( $d['telefon'] ?? '', 40 );
	$email   = sanitize_email( (string) ( $d['email'] ?? '' ) );
	$pola    = sh_form_pary( $d['pola'] ?? array() );
	$konf    = sh_form_pary( $d['konfiguracja'] ?? array() );
	$strona  = esc_url_raw( (string) ( $d['strona'] ?? '' ) );
	$tytul   = sh_form_txt( $d['tytul'] ?? '', 200 );

	if ( '' === $imie ) {
		return $blad( 'Wpisz imię i nazwisko.' );
	}
	if ( '' === $telefon && '' === $email ) {
		return $blad( 'Podaj telefon albo e-mail, żebyśmy mogli odpowiedzieć.' );
	}
	if ( ! empty( $d['email'] ) && ! is_email( $email ) ) {
		return $blad( 'Sprawdź adres e-mail.' );
	}
	if ( empty( $d['zgoda'] ) ) {
		return $blad( 'Zaznacz zgodę na przetwarzanie danych.' );
	}
	set_transient( $klucz, $ile + 1, 10 * MINUTE_IN_SECONDS );

	// Treść wiadomości do firmy (zwykły tekst).
	$nazwa  = 'konfigurator' === $typ ? 'Konfigurator' : 'Formularz kontaktowy';
	$linie  = array( $nazwa . ( $tytul ? ', strona: ' . $tytul : '' ), '' );
	$linie[] = 'Imię i nazwisko: ' . $imie;
	if ( $telefon ) {
		$linie[] = 'Telefon: ' . $telefon;
	}
	if ( $email ) {
		$linie[] = 'E-mail: ' . $email;
	}
	foreach ( $pola as $p ) {
		$linie[] = $p[0] . ': ' . $p[1];
	}
	if ( $konf ) {
		$linie[] = '';
		$linie[] = 'Konfiguracja:';
		foreach ( $konf as $p ) {
			$linie[] = '- ' . $p[0] . ': ' . $p[1];
		}
	}
	$linie[] = '';
	$linie[] = 'Zgoda na przetwarzanie danych: tak';
	if ( $strona ) {
		$linie[] = 'Wysłano ze strony: ' . $strona;
	}
	$linie[] = 'Data: ' . wp_date( 'j.m.Y H:i' );
	$tresc   = implode( "\n", $linie );

	$id = wp_insert_post( array(
		'post_type'    => 'sh_zapytanie',
		'post_status'  => 'private',
		'post_title'   => $nazwa . ': ' . $imie,
		'post_content' => $tresc,
	) );
	if ( $id && ! is_wp_error( $id ) ) {
		update_post_meta( $id, '_sh_telefon', $telefon );
		update_post_meta( $id, '_sh_email', $email );
		update_post_meta( $id, '_sh_typ', $typ );
	}

	$naglowki = array( 'Content-Type: text/plain; charset=UTF-8' );
	if ( $email ) {
		$naglowki[] = 'Reply-To: ' . str_replace( array( "\r", "\n", ',' ), '', $imie ) . ' <' . $email . '>';
	}
	$kopia = trim( (string) get_theme_mod( 'sh_form_kopia', '' ) );
	if ( is_email( $kopia ) ) {
		$naglowki[] = 'Bcc: ' . $kopia;
	}
	$odbiorcy = array_filter( array_map( 'trim', explode( ',', sh_form_odbiorca() ) ), 'is_email' );
	$wyslano  = $odbiorcy && wp_mail( $odbiorcy, sprintf( 'Zapytanie ze strony: %s, %s', mb_strtolower( $nazwa ), $imie ), $tresc, $naglowki );
	if ( $id && ! is_wp_error( $id ) ) {
		update_post_meta( $id, '_sh_wyslano', $wyslano ? 1 : 0 );
	}

	// Zestawienie dla klienta (konfigurator).
	if ( 'konfigurator' === $typ && $email && $konf && get_theme_mod( 'sh_form_klient', 1 ) ) {
		$k   = array( 'Dzień dobry,', '', 'dziękujemy za skorzystanie z konfiguratora Solid Hale. Poniżej zestawienie Twojej hali:', '' );
		foreach ( $konf as $p ) {
			$k[] = '- ' . $p[0] . ': ' . $p[1];
		}
		$k[] = '';
		$k[] = 'To szacunek netto na podstawie podanych parametrów, nie oferta. Doradca skontaktuje się, żeby potwierdzić szczegóły.';
		$k[] = '';
		$k[] = 'Pytania: ' . sh_dane( 'telefon' ) . ', ' . sh_dane( 'email' );
		$k[] = '';
		$k[] = 'Solid Hale';
		$k[] = home_url( '/' );
		wp_mail( $email, 'Zestawienie hali z konfiguratora Solid Hale', implode( "\n", $k ), array( 'Content-Type: text/plain; charset=UTF-8', 'Reply-To: ' . sh_dane( 'email' ) ) );
	}

	// Zapytanie jest zapisane w panelu, więc nawet przy błędzie poczty klient widzi sukces; brak wysyłki widać w kolumnie listy zapytań.
	return new WP_REST_Response( array( 'ok' => true, 'dziekujemy' => home_url( '/dziekujemy/' ) ), 200 );
}
