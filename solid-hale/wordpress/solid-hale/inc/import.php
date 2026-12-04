<?php
/**
 * Treści startowe: 13 realizacji i 3 wpisy bloga z podglądu HTML (dane-startowe/*.json),
 * ze zdjęciami wgranymi do biblioteki mediów. Narzędzia > Solid Hale: treści startowe.
 * Import pomija to, co już istnieje (po adresie), więc można go uruchomić ponownie.
 */

defined( 'ABSPATH' ) || exit;

/** Wgrywa zdjęcie z assets/img do biblioteki mediów (raz na plik). Zwraca ID załącznika. */
function sh_import_zdjecie( $plik, $alt = '' ) {
	$jest = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'meta_key' => '_sh_plik', 'meta_value' => $plik, 'fields' => 'ids', 'posts_per_page' => 1 ) );
	if ( $jest ) {
		return (int) $jest[0];
	}
	$zrodlo = SH_DIR . '/assets/img/' . $plik;
	if ( ! is_file( $zrodlo ) ) {
		return 0;
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$tmp = wp_tempnam( $plik );
	copy( $zrodlo, $tmp );
	$id = media_handle_sideload( array( 'name' => $plik, 'tmp_name' => $tmp ), 0, $alt );
	if ( is_wp_error( $id ) ) {
		@unlink( $tmp );
		return 0;
	}
	update_post_meta( $id, '_sh_plik', $plik );
	update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	return (int) $id;
}

function sh_import_dane( $nazwa ) {
	$p = SH_DIR . '/dane-startowe/' . $nazwa . '.json';
	return is_file( $p ) ? (array) json_decode( (string) file_get_contents( $p ), true ) : array();
}

/** Treść wpisu z bloków danych startowych. */
function sh_import_bloki( $bloki ) {
	$out = array();
	foreach ( $bloki as $b ) {
		list( $k, $x ) = $b;
		switch ( $k ) {
			case 'h2':
				$out[] = sprintf( '<h2 id="%s">%s</h2>', esc_attr( sh_slug_naglowka( $x ) ), $x );
				break;
			case 'p':
				$out[] = '<p>' . $x . '</p>';
				break;
			case 'ul':
				$out[] = '<ul>' . implode( '', array_map( fn( $i ) => '<li>' . $i . '</li>', $x ) ) . '</ul>';
				break;
			case 'info':
				$out[] = '<p class="art-info">' . $x . '</p>';
				break;
			case 'cta':
				$out[] = sprintf( '<aside class="art-cta cut"><div><strong>%s</strong><p>%s</p></div><a class="btn-y cut-s strz" href="%s">%s</a></aside>', $x[0], $x[1], esc_url( sh_url( $x[2] ) ), $x[3] );
				break;
		}
	}
	return implode( "\n\n", $out );
}

/** Import. Zwraca liczby dodanych elementów. */
function sh_import_startowe() {
	if ( ! get_current_user_id() ) {
		$admin = get_users( array( 'role' => 'administrator', 'number' => 1, 'fields' => 'ids' ) );
		if ( $admin ) {
			wp_set_current_user( $admin[0] );
		}
	}
	$wynik = array( 'realizacje' => 0, 'wpisy' => 0 );

	foreach ( sh_rodzaje_hal() as $slug => $r ) {
		if ( ! term_exists( $slug, 'rodzaj_hali' ) ) {
			wp_insert_term( $r[1], 'rodzaj_hali', array( 'slug' => $slug ) );
		}
	}

	foreach ( sh_import_dane( 'realizacje' ) as $r ) {
		if ( get_page_by_path( $r['slug'], OBJECT, 'realizacja' ) ) {
			continue;
		}
		$id = wp_insert_post( array(
			'post_type'    => 'realizacja',
			'post_status'  => 'publish',
			'post_title'   => $r['nazwa'],
			'post_name'    => $r['slug'],
			'post_excerpt' => $r['krotko'],
			'post_content' => $r['opis'] ? '<p>' . $r['opis'] . '</p>' : '',
			'menu_order'   => (int) $r['kolejnosc'],
		) );
		if ( ! $id || is_wp_error( $id ) ) {
			continue;
		}
		wp_set_object_terms( $id, $r['rodzaj_hali'], 'rodzaj_hali' );
		foreach ( array_keys( sh_realizacja_pola() ) as $k ) {
			if ( isset( $r[ $k ] ) && '' !== $r[ $k ] ) {
				update_post_meta( $id, '_sh_' . $k, $r[ $k ] );
			}
		}
		$ids = array_filter( array_map( fn( $z ) => sh_import_zdjecie( $z['plik'], $z['alt'] ), $r['zdjecia'] ) );
		if ( $ids ) {
			set_post_thumbnail( $id, array_shift( $ids ) );
			update_post_meta( $id, '_sh_galeria', implode( ',', $ids ) );
		}
		if ( 1 === (int) $r['kolejnosc'] ) {
			update_post_meta( $id, '_sh_wyrozniona', '1' );
		}
		++$wynik['realizacje'];
	}

	foreach ( sh_import_dane( 'wpisy' ) as $w ) {
		if ( get_page_by_path( $w['slug'], OBJECT, 'post' ) ) {
			continue;
		}
		$kat = term_exists( $w['kategoria'], 'category' );
		$kat = $kat ? (int) $kat['term_id'] : (int) ( wp_insert_term( $w['kategoria'], 'category' )['term_id'] ?? 0 );
		$id  = wp_insert_post( array(
			'post_type'     => 'post',
			'post_status'   => 'publish',
			'post_title'    => $w['tytul'],
			'post_name'     => $w['slug'],
			'post_excerpt'  => $w['lead'],
			'post_content'  => sh_import_bloki( $w['tresc'] ),
			'post_category' => $kat ? array( $kat ) : array(),
			'post_date'     => gmdate( 'Y-m-d H:i:s', time() - 86400 * (int) $w['kolejnosc'] ),
		) );
		if ( ! $id || is_wp_error( $id ) ) {
			continue;
		}
		update_post_meta( $id, '_sh_odp', $w['odp'] );
		update_post_meta( $id, '_sh_odp_link', $w['odp_link'] );
		update_post_meta( $id, '_sh_odp_przycisk', $w['odp_przycisk'] );
		update_post_meta( $id, '_sh_faq', $w['faq'] );
		update_post_meta( $id, '_sh_cta', $w['cta'] );
		update_post_meta( $id, '_sh_seo_title', $w['seo_title'] );
		update_post_meta( $id, '_sh_seo_desc', $w['seo_desc'] );
		$zd = sh_import_zdjecie( $w['zdjecie'], $w['alt'] );
		if ( $zd ) {
			set_post_thumbnail( $id, $zd );
		}
		++$wynik['wpisy'];
	}
	return $wynik;
}

/* ---------- Narzędzia > Solid Hale: treści startowe ---------- */

add_action( 'admin_menu', function () {
	add_management_page( 'Solid Hale: treści startowe', 'Solid Hale: treści startowe', 'manage_options', 'sh-import', 'sh_import_ekran' );
} );

function sh_import_ekran() {
	$wynik = null;
	if ( isset( $_POST['sh_import'] ) && check_admin_referer( 'sh_import' ) ) {
		$wynik = sh_import_startowe();
	}
	echo '<div class="wrap"><h1>Solid Hale: treści startowe</h1>';
	if ( $wynik ) {
		printf( '<div class="notice notice-success"><p>Dodano realizacji: %d, wpisów: %d.</p></div>', (int) $wynik['realizacje'], (int) $wynik['wpisy'] );
	}
	echo '<p>Importuje 13 realizacji i 3 przykładowe wpisy bloga z podglądu HTML, ze zdjęciami do biblioteki mediów. Istniejące elementy (ten sam adres) są pomijane.</p>';
	echo '<form method="post">';
	wp_nonce_field( 'sh_import' );
	submit_button( 'Importuj treści startowe', 'primary', 'sh_import' );
	echo '</form></div>';
}
