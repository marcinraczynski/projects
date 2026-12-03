<?php
/**
 * Dane firmy edytowalne w panelu: Wygląd > Dostosuj > Dane firmy.
 * Wartości domyślne są takie jak w podglądzie HTML, więc motyw działa od razu po włączeniu.
 */

defined( 'ABSPATH' ) || exit;

function sh_dane_domyslne() {
	return array(
		'telefon'    => array( 'Telefon', '+48 507 444 570' ),
		'email'      => array( 'E-mail', 'biuro@solidhale.pl' ),
		'godziny'    => array( 'Godziny pracy', 'Pn.-Pt. 8:00-16:00' ),
		'facebook'   => array( 'Facebook (adres)', 'https://www.facebook.com/SolidHaleStalowe/' ),
		'instagram'  => array( 'Instagram (adres)', 'https://www.instagram.com/solid_hale/' ),
		'firma'      => array( 'Nazwa firmy (stopka)', 'Solid Hale Sp. z o.o.' ),
		'opis'       => array( 'Opis w stopce', 'Hale stalowe na zamówienie od producenta. Projekt, prefabrykacja i montaż.' ),
		'cta_tekst'  => array( 'Przycisk w nagłówku: tekst', 'Wyceń halę' ),
		'cta_link'   => array( 'Przycisk w nagłówku: adres', '/konfigurator/' ),
		'cta_mobile' => array( 'Przycisk w menu mobilnym: tekst', 'Skonfiguruj halę i sprawdź koszt' ),
	);
}

/**
 * Zwraca wartość z panelu albo domyślną.
 */
function sh_dane( $klucz ) {
	$d = sh_dane_domyslne();
	$v = get_theme_mod( 'sh_' . $klucz, $d[ $klucz ][1] ?? '' );
	return is_string( $v ) ? trim( $v ) : '';
}

/** Telefon w formacie do linku tel:. */
function sh_tel_href() {
	return 'tel:' . preg_replace( '/[^\d+]/', '', sh_dane( 'telefon' ) );
}

/** Adres przycisku: ścieżka względna (/konfigurator/) zamieniana na pełny adres strony. */
function sh_url( $adres ) {
	return str_starts_with( $adres, '/' ) ? home_url( $adres ) : $adres;
}

add_action( 'customize_register', function ( WP_Customize_Manager $wpc ) {
	$wpc->add_section( 'sh_dane', array(
		'title'       => 'Dane firmy',
		'description' => 'Telefon, e-mail i linki w pasku górnym, menu mobilnym i stopce.',
		'priority'    => 30,
	) );
	foreach ( sh_dane_domyslne() as $k => $d ) {
		$url = in_array( $k, array( 'facebook', 'instagram' ), true );
		$wpc->add_setting( 'sh_' . $k, array(
			'default'           => $d[1],
			'sanitize_callback' => $url ? 'esc_url_raw' : ( 'opis' === $k ? 'sanitize_textarea_field' : 'sanitize_text_field' ),
		) );
		$wpc->add_control( 'sh_' . $k, array(
			'label'   => $d[0],
			'section' => 'sh_dane',
			'type'    => 'opis' === $k ? 'textarea' : ( $url ? 'url' : 'text' ),
		) );
	}
} );
