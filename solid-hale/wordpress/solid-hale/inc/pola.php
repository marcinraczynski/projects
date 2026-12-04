<?php
/**
 * Pola treści stron: teksty i zdjęcia sekcji.
 *
 * Domyślne treści są w tresci/<slug>.php (slug strony, np. strona-glowna, oferta).
 * W panelu, przy edycji strony, ramka „Treści strony” pozwala każde pole nadpisać.
 * Puste pole w panelu = treść domyślna z pliku. Zdjęcie: plik z assets/img albo wybór z biblioteki mediów.
 */

defined( 'ABSPATH' ) || exit;

/** Ustawia stronę, z której szablon czyta pola. */
function sh_strona( $slug = null, $post_id = null ) {
	static $biezaca = array( '', 0 );
	if ( null !== $slug ) {
		$biezaca = array( $slug, (int) $post_id );
	}
	return $biezaca;
}

/** Domyślne treści strony (tablica klucz => [typ, wartość]). */
function sh_tresci( $slug ) {
	static $cache = array();
	if ( ! isset( $cache[ $slug ] ) ) {
		$plik            = SH_DIR . '/tresci/' . sanitize_file_name( $slug ) . '.php';
		$cache[ $slug ] = is_file( $plik ) ? (array) include $plik : array();
	}
	return $cache[ $slug ];
}

/** Wartości nadpisane w panelu. */
function sh_pola_zapisane( $post_id ) {
	$v = $post_id ? get_post_meta( $post_id, '_sh_pola', true ) : array();
	return is_array( $v ) ? $v : array();
}

/** Wartość pola: z panelu, a gdy pusta, domyślna z pliku. */
function sh_pole( $klucz ) {
	list( $slug, $post_id ) = sh_strona();
	$zap = sh_pola_zapisane( $post_id );
	if ( isset( $zap[ $klucz ] ) && '' !== $zap[ $klucz ] ) {
		return $zap[ $klucz ];
	}
	$d = sh_tresci( $slug );
	return $d[ $klucz ][1] ?? '';
}

/** Wypisuje pole tekstowe (dozwolone proste znaczniki, twarde spacje automatycznie). */
function sh_e( $klucz ) {
	echo sh_sieroty( wp_kses( sh_pole( $klucz ), sh_dozwolone_html() ) );
}

function sh_dozwolone_html() {
	return array(
		'span'   => array( 'style' => true, 'class' => true ),
		'strong' => array( 'style' => true, 'class' => true ),
		'em'     => array( 'style' => true ),
		'b'      => array( 'style' => true ),
		'br'     => array(),
		'small'  => array( 'style' => true ),
		'a'      => array( 'href' => true, 'class' => true ),
	);
}

/** Adres zdjęcia: ID z biblioteki mediów albo nazwa pliku z assets/img. */
function sh_obraz( $klucz, $rozmiar = 'full' ) {
	$v = sh_pole( $klucz );
	if ( is_numeric( $v ) ) {
		$u = wp_get_attachment_image_url( (int) $v, $rozmiar );
		if ( $u ) {
			return $u;
		}
		list( $slug ) = sh_strona();
		$v            = sh_tresci( $slug )[ $klucz ][1] ?? '';
	}
	if ( str_starts_with( $v, 'http' ) ) {
		return $v;
	}
	return SH_URI . '/assets/img/' . ltrim( $v, '/' );
}

/** Slug strony, dla której istnieje szablon sekcji (template-parts/strony/<slug>.php). */
function sh_szablon_strony( $post ) {
	$post = get_post( $post );
	if ( ! $post || 'page' !== $post->post_type ) {
		return '';
	}
	$slug = (int) get_option( 'page_on_front' ) === $post->ID ? 'strona-glowna' : $post->post_name;
	return is_file( SH_DIR . '/template-parts/strony/' . $slug . '.php' ) ? $slug : '';
}

/* ---------- Ramka „Treści strony” w panelu ---------- */

add_action( 'add_meta_boxes_page', function ( $post ) {
	$slug = sh_szablon_strony( $post );
	if ( ! $slug || ! sh_tresci( $slug ) ) {
		return; // np. konfigurator: układ z motywu bez pól do edycji
	}
	add_meta_box( 'sh-pola', 'Treści strony', 'sh_pola_ramka', 'page', 'normal', 'high', array( 'slug' => $slug ) );
} );

function sh_pola_ramka( $post, $box ) {
	$slug = $box['args']['slug'];
	$zap  = sh_pola_zapisane( $post->ID );
	wp_nonce_field( 'sh_pola', 'sh_pola_nonce' );
	echo '<p>Puste pole = tekst domyślny (widoczny szarym). Twarde spacje dodają się same. W polach HTML można użyć &lt;span&gt;, &lt;strong&gt;, &lt;br&gt;.</p>';
	$sekcja   = null;
	$zmienione = array_map( fn( $k ) => preg_replace( '/_\d+$/', '', $k ), array_keys( $zap ) );
	foreach ( sh_tresci( $slug ) as $k => $d ) {
		list( $typ, $dom ) = $d;
		$s = preg_replace( '/_\d+$/', '', $k );
		if ( $s !== $sekcja ) {
			if ( null !== $sekcja ) {
				echo '</div></details>';
			}
			printf( '<details class="sh-sekcja"%s><summary>%s%s</summary><div class="sh-pola">', in_array( $s, $zmienione, true ) ? ' open' : '', esc_html( ucfirst( str_replace( '_', ' ', $s ) ) ), in_array( $s, $zmienione, true ) ? ' (zmienione)' : '' );
			$sekcja = $s;
		}
		$w = $zap[ $k ] ?? '';
		printf( '<div class="sh-pole sh-%s"><label for="sh_%s">%s <code>%s</code></label>', esc_attr( $typ ), esc_attr( $k ), esc_html( array( 'tekst' => 'Tekst', 'html' => 'Tekst (HTML)', 'alt' => 'Opis zdjęcia', 'obraz' => 'Zdjęcie' )[ $typ ] ?? $typ ), esc_html( $k ) );
		if ( 'obraz' === $typ ) {
			$podglad = is_numeric( $w ) ? wp_get_attachment_image_url( (int) $w, 'thumbnail' ) : '';
			$podglad = $podglad ? $podglad : SH_URI . '/assets/img/' . $dom;
			printf(
				'<div class="sh-obraz" data-domyslne="%s"><img src="%s" alt=""><input type="hidden" id="sh_%s" name="sh_pola[%s]" value="%s"><button type="button" class="button sh-wybierz">Wybierz zdjęcie</button> <button type="button" class="button-link sh-domyslne">Przywróć domyślne</button><span class="description">Domyślnie: %s</span></div>',
				esc_url( SH_URI . '/assets/img/' . $dom ), esc_url( $podglad ), esc_attr( $k ), esc_attr( $k ), esc_attr( $w ), esc_html( $dom )
			);
		} elseif ( mb_strlen( $dom ) > 70 || 'html' === $typ ) {
			printf( '<textarea id="sh_%s" name="sh_pola[%s]" rows="3" placeholder="%s">%s</textarea>', esc_attr( $k ), esc_attr( $k ), esc_attr( $dom ), esc_textarea( $w ) );
		} else {
			printf( '<input type="text" id="sh_%s" name="sh_pola[%s]" placeholder="%s" value="%s">', esc_attr( $k ), esc_attr( $k ), esc_attr( $dom ), esc_attr( $w ) );
		}
		echo '</div>';
	}
	if ( null !== $sekcja ) {
		echo '</div></details>';
	}
}

add_action( 'save_post_page', function ( $post_id ) {
	if ( ! isset( $_POST['sh_pola_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['sh_pola_nonce'] ), 'sh_pola' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_page', $post_id ) ) {
		return;
	}
	$slug = sh_szablon_strony( $post_id );
	$def  = sh_tresci( $slug );
	$we   = isset( $_POST['sh_pola'] ) && is_array( $_POST['sh_pola'] ) ? wp_unslash( $_POST['sh_pola'] ) : array();
	$out  = array();
	foreach ( $def as $k => $d ) {
		$v = trim( (string) ( $we[ $k ] ?? '' ) );
		if ( '' === $v ) {
			continue;
		}
		switch ( $d[0] ) {
			case 'obraz':
				$v = absint( $v ) ? (string) absint( $v ) : '';
				break;
			case 'html':
				$v = wp_kses( $v, sh_dozwolone_html() );
				break;
			default:
				$v = sanitize_text_field( $v );
		}
		if ( '' !== $v && $v !== $d[1] ) {
			$out[ $k ] = $v;
		}
	}
	update_post_meta( $post_id, '_sh_pola', $out );
} );

add_action( 'admin_enqueue_scripts', function ( $hook ) {
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) || 'page' !== get_current_screen()->post_type ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_style( 'sh-admin', SH_URI . '/assets/css/admin.css', array(), SH_WERSJA );
	wp_enqueue_script( 'sh-admin', SH_URI . '/assets/js/admin.js', array( 'jquery' ), SH_WERSJA, true );
} );

// Strony z szablonem sekcji edytuje się w ramce „Treści strony”, więc bez edytora bloków (prostszy ekran).
add_filter( 'use_block_editor_for_post', function ( $uzyj, $post ) {
	return sh_szablon_strony( $post ) ? false : $uzyj;
}, 10, 2 );

add_action( 'edit_form_after_title', function ( $post ) {
	$slug = sh_szablon_strony( $post );
	if ( 'konfigurator' === $slug ) {
		echo '<div class="notice notice-info inline"><p>Konfigurator ma układ i logikę z motywu (stawki w <code>assets/js/konfigurator-logika.js</code>, jak w arkuszu klienta). Zapytania: Narzędzia &gt; Zapytania, adres odbiorcy: Wygląd &gt; Dostosuj &gt; Formularze.</p></div><style>#postdivrich{display:none}</style>';
	} elseif ( $slug ) {
		echo '<div class="notice notice-info inline"><p>Ta strona ma układ z motywu. Teksty i zdjęcia zmienia się w ramce „Treści strony” poniżej.</p></div><style>#postdivrich{display:none}</style>';
	}
} );
