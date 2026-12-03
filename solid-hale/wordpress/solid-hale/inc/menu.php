<?php
/**
 * Menu: linki z Wygląd > Menu. Gdy w danym miejscu nie przypisano menu, wyświetlają się linki
 * takie jak w podglądzie HTML (adresy stron WordPressa: /oferta/, /kontakt/ itd.).
 * Menu renderujemy jako płaską listę <a>, bo tak jest zbudowany projekt (bez <ul>).
 */

defined( 'ABSPATH' ) || exit;

function sh_menu_zapasowe() {
	return array(
		'glowne'        => array(
			array( 'Oferta', '/oferta/' ),
			array( 'Hale stalowe', '/hale-stalowe/' ),
			array( 'Realizacje', '/realizacje/' ),
			array( 'Konfigurator', '/konfigurator/' ),
			array( 'O nas', '/o-nas/' ),
			array( 'Kontakt', '/kontakt/' ),
		),
		'stopka-oferta' => array(
			array( 'Budowa hal', '/oferta/#budowa' ),
			array( 'Projektowanie', '/oferta/#projektowanie' ),
			array( 'Gotowe rozwiązania', '/oferta/#gotowe' ),
			array( 'Konstrukcje stalowe', '/oferta/#konstrukcje' ),
			array( 'Wyposażenie obiektów', '/oferta/#wyposazenie' ),
		),
		'stopka-hale'   => array(
			array( 'Magazynowe', '/hale-magazynowe/' ),
			array( 'Produkcyjne', '/hale-produkcyjne/' ),
			array( 'Usługowe', '/hale-uslugowe/' ),
			array( 'Komercyjne', '/hale-komercyjne/' ),
			array( 'Rolnicze', '/hale-rolnicze/' ),
		),
		'stopka-firma'  => array(
			array( 'O nas', '/o-nas/' ),
			array( 'Realizacje', '/realizacje/' ),
			array( 'Konfigurator', '/konfigurator/' ),
			array( 'Oferty pracy', '/kariera/' ),
			array( 'Blog', '/blog/' ),
			array( 'Kontakt', '/kontakt/' ),
		),
		'stopka-dol'    => array(
			array( 'Polityka prywatności i cookies', '/polityka-prywatnosci/' ),
		),
	);
}

/** Domyślne nagłówki kolumn stopki (gdy menu nie ma nazwy). */
function sh_menu_naglowek( $miejsce ) {
	$domyslne = array(
		'stopka-oferta' => 'Oferta',
		'stopka-hale'   => 'Hale stalowe',
		'stopka-firma'  => 'Firma',
	);
	$nazwa = wp_get_nav_menu_name( $miejsce );
	return $nazwa ? $nazwa : ( $domyslne[ $miejsce ] ?? '' );
}

/**
 * Lista linków danego menu: tablica [tekst, adres, czy_biezacy].
 */
function sh_menu_linki( $miejsce ) {
	$teraz = trailingslashit( strtok( home_url( add_query_arg( array() ) ), '#?' ) );
	$out   = array();

	$lok = get_nav_menu_locations();
	if ( ! empty( $lok[ $miejsce ] ) ) {
		$items = wp_get_nav_menu_items( $lok[ $miejsce ] );
		if ( $items ) {
			_wp_menu_item_classes_by_context( $items );
			foreach ( $items as $it ) {
				if ( (int) $it->menu_item_parent ) {
					continue; // projekt nie ma podmenu
				}
				$cur   = (bool) array_intersect( (array) $it->classes, array( 'current-menu-item', 'current-menu-ancestor', 'current-page-ancestor' ) );
				$out[] = array( $it->title, $it->url, $cur );
			}
			return $out;
		}
	}

	foreach ( sh_menu_zapasowe()[ $miejsce ] ?? array() as $l ) {
		$url   = sh_url( $l[1] );
		$out[] = array( $l[0], $url, ! str_contains( $l[1], '#' ) && trailingslashit( $url ) === $teraz );
	}
	return $out;
}

/**
 * Wyświetla linki menu jako <a class="$klasa">.
 */
function sh_menu( $miejsce, $klasa, $styl = '' ) {
	foreach ( sh_menu_linki( $miejsce ) as $l ) {
		list( $tekst, $url, $cur ) = $l;
		printf(
			'<a class="%s%s" href="%s"%s%s>%s</a>',
			esc_attr( $klasa ),
			$cur ? ' cur' : '',
			esc_url( $url ),
			$cur ? ' aria-current="page"' : '',
			$styl ? ' style="' . esc_attr( $styl ) . '"' : '',
			sh_sieroty( esc_html( $tekst ) )
		);
	}
}
