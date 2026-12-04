<?php
/**
 * Zespół: osoby, zdjęcie grupowe i blok handlowców przy formularzach kontaktu.
 * Edycja w panelu: Wygląd > Dostosuj > Zespół i handlowcy. Puste pole = wartość domyślna (zdjęcia z assets/img/zespol).
 */
defined( 'ABSPATH' ) || exit;

const SH_ZESPOL_MIEJSC = 10;

/** Domyślny skład: slug pliku, imię i nazwisko, funkcja, czy handlowiec. */
function sh_zespol_domyslny() {
	return array(
		array( 'rafal-labuda', 'Rafał Łabuda', 'Prezes zarządu', false ),
		array( 'rafal-prasula', 'Rafał Prasuła', 'Handlowiec', true ),
		array( 'sebastian-jaskula', 'Sebastian Jaskuła', 'Handlowiec', true ),
		array( 'marcin-zborowski', 'Marcin Zborowski', 'Koordynator montażu', false ),
		array( 'mariusz-wierzbicki', 'Mariusz Wierzbicki', 'Koordynator montażu', false ),
		array( 'aneta-pruszynska', 'Aneta Pruszyńska', 'Młodszy konstruktor', false ),
		array( 'aneta-krawczak', 'Aneta Krawczak', 'Specjalista ds. administracji', false ),
	);
}

function sh_zespol_teksty_domyslne() {
	return array(
		'hdl_lbl'    => array( 'Blok handlowców: nagłówek', 'Zapytanie trafi do handlowca' ),
		'hdl_txt'    => array( 'Blok handlowców: tekst', 'Po wysłaniu formularza handlowiec oddzwoni, doprecyzuje założenia i przygotuje wycenę.' ),
		'zsp_lbl'    => array( 'O nas, zespół: etykieta', 'Zespół' ),
		'zsp_h2'     => array( 'O nas, zespół: nagłówek', 'Ludzie, którzy prowadzą Twoją inwestycję' ),
		'zsp_txt'    => array( 'O nas, zespół: tekst', 'Od pierwszej rozmowy z handlowcem, przez projekt, po montaż na budowie. Każdy etap ma swoją osobę.' ),
		'zsp_alt'    => array( 'Zdjęcie grupowe: opis (alt)', 'Zespół Solid Hale przed siedzibą firmy w Rozalinie' ),
	);
}

function sh_zespol_tekst( $k ) {
	$d = sh_zespol_teksty_domyslne();
	$v = trim( (string) get_theme_mod( 'sh_' . $k, '' ) );
	return '' !== $v ? $v : $d[ $k ][1];
}

/**
 * Lista osób. Gdy w panelu wpisano choć jedną osobę, liczy się tylko lista z panelu.
 * Każda pozycja: imie, funkcja, foto (3:4), avatar (kwadrat), webp i avatar_webp (tylko dla plików motywu), handlowiec.
 */
function sh_zespol() {
	$z = array();
	for ( $i = 1; $i <= SH_ZESPOL_MIEJSC; $i++ ) {
		$imie = trim( (string) get_theme_mod( "sh_zsp_{$i}_imie", '' ) );
		if ( '' === $imie ) {
			continue;
		}
		$id = (int) get_theme_mod( "sh_zsp_{$i}_foto", 0 );
		$z[] = array(
			'imie'        => $imie,
			'funkcja'     => trim( (string) get_theme_mod( "sh_zsp_{$i}_funkcja", '' ) ),
			'foto'        => $id ? wp_get_attachment_image_url( $id, 'medium_large' ) : '',
			'avatar'      => $id ? wp_get_attachment_image_url( $id, 'thumbnail' ) : '',
			'webp'        => '',
			'avatar_webp' => '',
			'handlowiec'  => (bool) get_theme_mod( "sh_zsp_{$i}_handlowiec", false ),
			'tel'         => trim( (string) get_theme_mod( "sh_zsp_{$i}_tel", '' ) ),
			'email'       => sanitize_email( (string) get_theme_mod( "sh_zsp_{$i}_email", '' ) ),
		);
	}
	if ( $z ) {
		return $z;
	}
	$u = SH_URI . '/assets/img/zespol/';
	foreach ( sh_zespol_domyslny() as $o ) {
		$z[] = array(
			'imie'        => $o[1],
			'funkcja'     => $o[2],
			'foto'        => $u . $o[0] . '.jpg',
			'avatar'      => $u . $o[0] . '-avatar.jpg',
			'webp'        => $u . $o[0] . '.webp',
			'avatar_webp' => $u . $o[0] . '-avatar.webp',
			'handlowiec'  => $o[3],
			'tel'         => '',
			'email'       => '',
		);
	}
	return $z;
}

/** Obraz z opcjonalnym źródłem WebP. */
function sh_zespol_img( $jpg, $webp, $alt, $w, $h ) {
	$img = sprintf( '<img src="%s" alt="%s" width="%d" height="%d" loading="lazy" decoding="async">', esc_url( $jpg ), esc_attr( $alt ), $w, $h );
	return $webp ? '<picture><source srcset="' . esc_url( $webp ) . '" type="image/webp">' . $img . '</picture>' : $img;
}

/** Bezpośredni telefon i e-mail osoby (tylko gdy wpisane w panelu). */
function sh_zespol_kontakt( $o ) {
	$k = '';
	if ( $o['tel'] ) {
		$k .= '<a href="tel:' . esc_attr( preg_replace( '/[^\d+]/', '', $o['tel'] ) ) . '">' . esc_html( $o['tel'] ) . '</a>';
	}
	if ( $o['email'] ) {
		$k .= '<a href="mailto:' . esc_attr( antispambot( $o['email'] ) ) . '">' . esc_html( antispambot( $o['email'] ) ) . '</a>';
	}
	return $k ? '<span class="zsp-kontakt">' . $k . '</span>' : '';
}

/** Blok „Zapytanie trafi do handlowca” (sekcje kontaktu). $jasny = wersja na jasnym tle. */
function sh_handlowcy_blok( $jasny = false, $styl = '' ) {
	$h = array_filter( sh_zespol(), fn( $o ) => $o['handlowiec'] && $o['avatar'] );
	if ( ! $h ) {
		return;
	}
	echo '<div class="hdl' . ( $jasny ? ' jasny' : '' ) . '"' . ( $styl ? ' style="' . esc_attr( $styl ) . '"' : '' ) . '>';
	echo '<div class="hdl-lbl">' . esc_html( sh_zespol_tekst( 'hdl_lbl' ) ) . '</div><div class="hdl-lst">';
	foreach ( $h as $o ) {
		$alt = $o['imie'] . ', ' . mb_strtolower( $o['funkcja'] ) . ' Solid Hale';
		echo '<div class="hdl-os"><span class="hdl-av">' . sh_zespol_img( $o['avatar'], $o['avatar_webp'], $alt, 68, 68 ) . '</span><div><strong>' . esc_html( $o['imie'] ) . '</strong><span>' . esc_html( $o['funkcja'] ) . '</span>' . sh_zespol_kontakt( $o ) . '</div></div>'; // phpcs:ignore
	}
	echo '</div><p>' . esc_html( sh_zespol_tekst( 'hdl_txt' ) ) . '</p></div>';
}

/** Adres zdjęcia grupowego: biblioteka mediów albo plik motywu (gdy istnieje). */
function sh_zespol_grupowe() {
	$id = (int) get_theme_mod( 'sh_zsp_grupowe', 0 );
	if ( $id ) {
		return array( wp_get_attachment_image_url( $id, 'full' ), '' );
	}
	if ( is_file( SH_DIR . '/assets/img/zespol/zespol-grupowe.jpg' ) ) {
		$u = SH_URI . '/assets/img/zespol/zespol-grupowe';
		return array( $u . '.jpg', is_file( SH_DIR . '/assets/img/zespol/zespol-grupowe.webp' ) ? $u . '.webp' : '' );
	}
	return array( '', '' );
}

/** Sekcja „Zespół” na stronie O nas. */
function sh_zespol_sekcja() {
	$zsp = sh_zespol();
	if ( ! $zsp ) {
		return;
	}
	list( $gj, $gw ) = sh_zespol_grupowe();
	?>
<!-- ZESPÓŁ -->
<section id="zespol" style="background: #F3F3F1; padding: 110px 0">
<div style="max-width: 1320px; margin: 0 auto; padding: 0 32px">
<div style="display: flex; flex-wrap: wrap; gap: 20px 60px; align-items: flex-end; justify-content: space-between">
<div style="flex: 1 1 520px; min-width: 0">
<div style="font: 600 13px 'Barlow', sans-serif; letter-spacing: .16em; text-transform: uppercase; color: #6B5B00"><?php echo esc_html( sh_zespol_tekst( 'zsp_lbl' ) ); ?></div>
<h2 style="font: 800 clamp(36px, 3.8vw, 54px)/0.98 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 14px 0 0"><?php echo esc_html( sh_zespol_tekst( 'zsp_h2' ) ); ?></h2>
</div>
<p style="flex: 1 1 340px; max-width: 430px; font-size: 17px; line-height: 1.6; color: #4A4D52; margin: 0"><?php echo esc_html( sh_zespol_tekst( 'zsp_txt' ) ); ?></p>
</div>
<?php if ( $gj ) : ?>
<figure class="zsp-foto cut" style="margin-top: 48px"><?php echo sh_zespol_img( $gj, $gw, sh_zespol_tekst( 'zsp_alt' ), 1972, 1473 ); // phpcs:ignore ?></figure>
<?php endif; ?>
<div class="zsp-grid">
<?php foreach ( $zsp as $o ) : ?>
<figure class="zsp-os"><?php echo sh_zespol_img( $o['foto'], $o['webp'], $o['imie'] . ', ' . mb_strtolower( $o['funkcja'] ) . ', Solid Hale', 600, 800 ); // phpcs:ignore ?><figcaption><strong><?php echo esc_html( $o['imie'] ); ?></strong><span><?php echo esc_html( $o['funkcja'] ); ?></span><?php echo sh_zespol_kontakt( $o ); // phpcs:ignore ?></figcaption></figure>
<?php endforeach; ?>
</div>
</div>
</section>
	<?php
}

add_action( 'customize_register', function ( WP_Customize_Manager $wpc ) {
	$wpc->add_section( 'sh_zespol', array(
		'title'       => 'Zespół i handlowcy',
		'description' => 'Osoby na stronie O nas i handlowcy przy formularzach kontaktu. Gdy wszystkie pola „Imię i nazwisko” są puste, motyw pokazuje skład domyślny ze zdjęciami od klienta. Po wpisaniu choć jednej osoby liczy się tylko lista z panelu. Zdjęcie: pionowe 3:4, twarz w górnej części.',
		'priority'    => 31,
	) );
	$wpc->add_setting( 'sh_zsp_grupowe', array( 'sanitize_callback' => 'absint' ) );
	$wpc->add_control( new WP_Customize_Media_Control( $wpc, 'sh_zsp_grupowe', array(
		'label'     => 'Zdjęcie grupowe (O nas)',
		'section'   => 'sh_zespol',
		'mime_type' => 'image',
	) ) );
	foreach ( sh_zespol_teksty_domyslne() as $k => $d ) {
		$wpc->add_setting( 'sh_' . $k, array( 'sanitize_callback' => 'sanitize_text_field' ) );
		$wpc->add_control( 'sh_' . $k, array(
			'label'       => $d[0],
			'section'     => 'sh_zespol',
			'type'        => 'text',
			'input_attrs' => array( 'placeholder' => $d[1] ),
		) );
	}
	for ( $i = 1; $i <= SH_ZESPOL_MIEJSC; $i++ ) {
		$wpc->add_setting( "sh_zsp_{$i}_imie", array( 'sanitize_callback' => 'sanitize_text_field' ) );
		$wpc->add_control( "sh_zsp_{$i}_imie", array( 'label' => "Osoba {$i}: imię i nazwisko", 'section' => 'sh_zespol', 'type' => 'text' ) );
		$wpc->add_setting( "sh_zsp_{$i}_funkcja", array( 'sanitize_callback' => 'sanitize_text_field' ) );
		$wpc->add_control( "sh_zsp_{$i}_funkcja", array( 'label' => "Osoba {$i}: funkcja", 'section' => 'sh_zespol', 'type' => 'text' ) );
		$wpc->add_setting( "sh_zsp_{$i}_foto", array( 'sanitize_callback' => 'absint' ) );
		$wpc->add_control( new WP_Customize_Media_Control( $wpc, "sh_zsp_{$i}_foto", array( 'label' => "Osoba {$i}: zdjęcie", 'section' => 'sh_zespol', 'mime_type' => 'image' ) ) );
		$wpc->add_setting( "sh_zsp_{$i}_tel", array( 'sanitize_callback' => 'sanitize_text_field' ) );
		$wpc->add_control( "sh_zsp_{$i}_tel", array( 'label' => "Osoba {$i}: telefon bezpośredni (opcjonalnie)", 'section' => 'sh_zespol', 'type' => 'text' ) );
		$wpc->add_setting( "sh_zsp_{$i}_email", array( 'sanitize_callback' => 'sanitize_email' ) );
		$wpc->add_control( "sh_zsp_{$i}_email", array( 'label' => "Osoba {$i}: e-mail (opcjonalnie)", 'section' => 'sh_zespol', 'type' => 'email' ) );
		$wpc->add_setting( "sh_zsp_{$i}_handlowiec", array( 'sanitize_callback' => 'rest_sanitize_boolean' ) );
		$wpc->add_control( "sh_zsp_{$i}_handlowiec", array( 'label' => "Osoba {$i}: handlowiec (pokazuj przy formularzach)", 'section' => 'sh_zespol', 'type' => 'checkbox' ) );
	}
} );
