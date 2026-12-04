<?php
/**
 * Realizacje: osobny typ treści z rodzajem hali, danymi inwestycji, galerią i opinią.
 * Adresy: lista /realizacje/ (strona z układem z motywu), realizacja /realizacje/<slug>/.
 * Kolejność na liście: pole „Kolejność” (Atrybuty), od najmniejszej.
 */

defined( 'ABSPATH' ) || exit;

/** Rodzaje hal: slug => [nazwa, etykieta na zdjęciu, podstrona rodzaju, przeznaczenie w konfiguratorze]. */
function sh_rodzaje_hal() {
	return array(
		'magazynowe'  => array( 'Hale magazynowe', 'Magazynowe', '/hale-magazynowe/', 'magazyn' ),
		'produkcyjne' => array( 'Hale produkcyjne', 'Produkcyjne', '/hale-produkcyjne/', 'produkcja' ),
		'uslugowe'    => array( 'Hale usługowe', 'Usługowe', '/hale-uslugowe/', 'warsztat' ),
		'komercyjne'  => array( 'Hale komercyjne', 'Komercyjne', '/hale-komercyjne/', 'inne' ),
		'rolnicze'    => array( 'Hale rolnicze', 'Rolnicze', '/hale-rolnicze/', 'rolnicza' ),
	);
}

/** Pola realizacji: klucz => [etykieta, typ]. */
function sh_realizacja_pola() {
	return array(
		'lokalizacja'  => array( 'Lokalizacja (miejscowość)', 'tekst' ),
		'powierzchnia' => array( 'Powierzchnia (np. 600 m²)', 'tekst' ),
		'rok'          => array( 'Rok realizacji', 'tekst' ),
		'rodzaj'       => array( 'Rodzaj (opis, np. hala magazynowa z biurem)', 'tekst' ),
		'obudowa'      => array( 'Obudowa', 'tekst' ),
		'wyposazenie'  => array( 'Wyposażenie', 'tekst' ),
		'zakres'       => array( 'Zakres prac', 'tekst' ),
		'uzycie'       => array( 'Przeznaczenie w konfiguratorze (magazyn, produkcja, warsztat, rolnicza, wynajem, inne). Puste = wg rodzaju hali', 'tekst' ),
		'opinia'       => array( 'Opinia klienta (treść)', 'textarea' ),
		'opinia_autor' => array( 'Opinia klienta (autor)', 'tekst' ),
		'wyrozniona'   => array( 'Wyróżniona na liście realizacji', 'checkbox' ),
	);
}

add_action( 'init', function () {
	register_post_type( 'realizacja', array(
		'labels'       => array(
			'name'          => 'Realizacje',
			'singular_name' => 'Realizacja',
			'add_new_item'  => 'Dodaj realizację',
			'edit_item'     => 'Edytuj realizację',
			'all_items'     => 'Wszystkie realizacje',
			'menu_name'     => 'Realizacje',
		),
		'public'       => true,
		'has_archive'  => false, // lista to strona /realizacje/ z polami do edycji
		'rewrite'      => array( 'slug' => 'realizacje', 'with_front' => false ),
		'menu_icon'    => 'dashicons-building',
		'menu_position'=> 20,
		'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
		'show_in_rest' => true,
	) );
	register_taxonomy( 'rodzaj_hali', 'realizacja', array(
		'labels'            => array( 'name' => 'Rodzaje hal', 'singular_name' => 'Rodzaj hali', 'menu_name' => 'Rodzaje hal' ),
		'public'            => false,
		'show_ui'           => true,
		'show_admin_column' => true,
		'hierarchical'      => true,
		'show_in_rest'      => true,
	) );
} );

// Realizacje edytuje się w klasycznym edytorze: krótki opis = „Zajawka”, opis = treść.
add_filter( 'use_block_editor_for_post_type', function ( $uzyj, $typ ) {
	return 'realizacja' === $typ ? false : $uzyj;
}, 10, 2 );

/** Dane realizacji jako tablica (z meta i taksonomii). */
function sh_realizacja( $post = null ) {
	$post = get_post( $post );
	$d    = array();
	foreach ( array_keys( sh_realizacja_pola() ) as $k ) {
		$d[ $k ] = (string) get_post_meta( $post->ID, '_sh_' . $k, true );
	}
	$t              = get_the_terms( $post, 'rodzaj_hali' );
	$slug           = ( $t && ! is_wp_error( $t ) ) ? $t[0]->slug : 'magazynowe';
	$r              = sh_rodzaje_hal()[ $slug ] ?? array( $t[0]->name ?? '', $t[0]->name ?? '', '/hale-stalowe/', 'inne' );
	$d['kat_slug']  = $slug;
	$d['kat_nazwa'] = $r[0];
	$d['kat']       = $r[1];
	$d['kat_url']   = sh_url( $r[2] );
	$d['uzycie']    = $d['uzycie'] ? $d['uzycie'] : $r[3];
	$d['krotko']    = $post->post_excerpt;
	$d['zdjecia']   = sh_realizacja_zdjecia( $post );
	return $d;
}

/**
 * Zdjęcia: zdjęcie wyróżniające + galeria (ID z biblioteki mediów).
 * Zwraca listę [url, alt, url_miniatury].
 */
function sh_realizacja_zdjecia( $post ) {
	$ids = array_filter( array_map( 'absint', explode( ',', (string) get_post_meta( $post->ID, '_sh_galeria', true ) ) ) );
	$mid = get_post_thumbnail_id( $post );
	if ( $mid ) {
		$ids = array_values( array_unique( array_merge( array( $mid ), $ids ) ) );
	}
	$out = array();
	foreach ( $ids as $id ) {
		$u = wp_get_attachment_image_url( $id, 'large' );
		if ( $u ) {
			$out[] = array( $u, (string) get_post_meta( $id, '_wp_attachment_image_alt', true ), wp_get_attachment_image_url( $id, 'medium' ) );
		}
	}
	return $out;
}

/** Realizacje w kolejności z listy. */
function sh_realizacje_lista( $args = array() ) {
	return get_posts( array_merge( array(
		'post_type'      => 'realizacja',
		'posts_per_page' => -1,
		'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
	), $args ) );
}

/* ---------- Ramka „Dane realizacji” ---------- */

add_action( 'add_meta_boxes_realizacja', function () {
	add_meta_box( 'sh-realizacja', 'Dane realizacji', 'sh_realizacja_ramka', 'realizacja', 'normal', 'high' );
} );

function sh_realizacja_ramka( $post ) {
	wp_nonce_field( 'sh_realizacja', 'sh_realizacja_nonce' );
	echo '<p>Krótki opis (pod tytułem i na kartach) wpisz w polu „Zajawka”, opis inwestycji w treści. Rodzaj hali wybierz w ramce „Rodzaje hal”. Puste pola na stronie pokazują się jako „do uzupełnienia”.</p><div class="sh-pola">';
	foreach ( sh_realizacja_pola() as $k => $p ) {
		$v = (string) get_post_meta( $post->ID, '_sh_' . $k, true );
		echo '<div class="sh-pole">';
		if ( 'checkbox' === $p[1] ) {
			printf( '<label><input type="checkbox" name="sh_r[%s]" value="1"%s> %s</label>', esc_attr( $k ), checked( $v, '1', false ), esc_html( $p[0] ) );
		} elseif ( 'textarea' === $p[1] ) {
			printf( '<label for="sh_r_%1$s">%2$s</label><textarea id="sh_r_%1$s" name="sh_r[%1$s]" rows="3">%3$s</textarea>', esc_attr( $k ), esc_html( $p[0] ), esc_textarea( $v ) );
		} else {
			printf( '<label for="sh_r_%1$s">%2$s</label><input type="text" id="sh_r_%1$s" name="sh_r[%1$s]" value="%3$s">', esc_attr( $k ), esc_html( $p[0] ), esc_attr( $v ) );
		}
		echo '</div>';
	}
	$gal = (string) get_post_meta( $post->ID, '_sh_galeria', true );
	echo '<div class="sh-pole sh-galeria"><label>Galeria (pierwsze zdjęcie = zdjęcie wyróżniające, potem te)</label><div class="sh-galeria-podglad">';
	foreach ( array_filter( array_map( 'absint', explode( ',', $gal ) ) ) as $id ) {
		$u = wp_get_attachment_image_url( $id, 'thumbnail' );
		if ( $u ) {
			printf( '<img src="%s" alt="">', esc_url( $u ) );
		}
	}
	printf( '</div><input type="hidden" name="sh_galeria" value="%s"><button type="button" class="button sh-galeria-wybierz">Wybierz zdjęcia galerii</button> <button type="button" class="button-link sh-galeria-czysc">Wyczyść galerię</button></div></div>', esc_attr( $gal ) );
}

add_action( 'save_post_realizacja', function ( $post_id ) {
	if ( ! isset( $_POST['sh_realizacja_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['sh_realizacja_nonce'] ), 'sh_realizacja' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$we = isset( $_POST['sh_r'] ) && is_array( $_POST['sh_r'] ) ? wp_unslash( $_POST['sh_r'] ) : array();
	foreach ( sh_realizacja_pola() as $k => $p ) {
		$v = 'textarea' === $p[1] ? sanitize_textarea_field( $we[ $k ] ?? '' ) : sanitize_text_field( $we[ $k ] ?? '' );
		if ( 'checkbox' === $p[1] ) {
			$v = empty( $we[ $k ] ) ? '' : '1';
		}
		update_post_meta( $post_id, '_sh_' . $k, $v );
	}
	$gal = implode( ',', array_filter( array_map( 'absint', explode( ',', sanitize_text_field( wp_unslash( $_POST['sh_galeria'] ?? '' ) ) ) ) ) );
	update_post_meta( $post_id, '_sh_galeria', $gal );
} );

add_action( 'admin_enqueue_scripts', function ( $hook ) {
	if ( in_array( $hook, array( 'post.php', 'post-new.php' ), true ) && 'realizacja' === get_current_screen()->post_type ) {
		wp_enqueue_media();
		wp_enqueue_style( 'sh-admin', SH_URI . '/assets/css/admin.css', array(), SH_WERSJA );
		wp_enqueue_script( 'sh-admin', SH_URI . '/assets/js/admin.js', array( 'jquery' ), SH_WERSJA, true );
	}
} );
