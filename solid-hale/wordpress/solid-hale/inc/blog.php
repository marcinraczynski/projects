<?php
/**
 * Blog: wpisy pod SEO i wyszukiwarki AI.
 * Ramka „Wpis: krótka odpowiedź, FAQ, CTA, SEO” przy edycji wpisu. Zajawka = lead pod tytułem.
 * Motyw dodaje: id nagłówków H2 (spis treści), czas czytania, meta title i description,
 * dane strukturalne Article, FAQPage i BreadcrumbList. Gdy będzie wtyczka SEO, meta i dane może przejąć ona.
 */

defined( 'ABSPATH' ) || exit;

const SH_FAQ_MAX = 8;

function sh_wpis_meta( $klucz, $post = null ) {
	$post = get_post( $post );
	return $post ? get_post_meta( $post->ID, '_sh_' . $klucz, true ) : '';
}

/** FAQ wpisu: lista [pytanie, odpowiedź]. */
function sh_wpis_faq( $post = null ) {
	$f = sh_wpis_meta( 'faq', $post );
	return is_array( $f ) ? array_values( array_filter( $f, fn( $x ) => ! empty( $x[0] ) && ! empty( $x[1] ) ) ) : array();
}

function sh_wpis_cta_domyslne() {
	return array( 'Ile może kosztować Twoja hala?', 'Ustaw wymiary i obudowę w konfiguratorze. Szacunek zobaczysz od razu.', '/konfigurator/', 'Skonfiguruj halę' );
}

/** CTA na końcu wpisu: [nagłówek, tekst, adres, przycisk] z wartościami domyślnymi. */
function sh_wpis_cta( $post = null ) {
	$c = sh_wpis_meta( 'cta', $post );
	$c = is_array( $c ) ? $c : array();
	$d = sh_wpis_cta_domyslne();
	foreach ( $d as $i => $v ) {
		$c[ $i ] = ! empty( $c[ $i ] ) ? $c[ $i ] : $v;
	}
	return $c;
}

function sh_slug_naglowka( $t ) {
	$t = remove_accents( wp_strip_all_tags( html_entity_decode( $t ) ) );
	return trim( preg_replace( '/[^a-z0-9]+/', '-', strtolower( preg_replace( '/^\d+\.\s*/', '', $t ) ) ), '-' );
}

/** Nagłówki H2 treści: [id, tekst]. */
function sh_wpis_naglowki( $html ) {
	preg_match_all( '#<h2[^>]*\bid="([^"]+)"[^>]*>(.*?)</h2>#s', $html, $m, PREG_SET_ORDER );
	return array_map( fn( $x ) => array( $x[1], preg_replace( '/^\d+\.\s*/', '', wp_strip_all_tags( $x[2] ) ) ), $m );
}

// Id dla nagłówków H2 bez id (spis treści i kotwice).
add_filter( 'the_content', function ( $html ) {
	if ( ! is_singular( 'post' ) ) {
		return $html;
	}
	return preg_replace_callback( '#<h2(?![^>]*\bid=)([^>]*)>(.*?)</h2>#s', fn( $m ) => '<h2 id="' . esc_attr( sh_slug_naglowka( $m[2] ) ) . '"' . $m[1] . '>' . $m[2] . '</h2>', $html );
}, 9 );

/** Czas czytania w minutach (200 słów na minutę). */
function sh_czas_czytania( $post = null ) {
	$post = get_post( $post );
	$txt  = $post->post_excerpt . ' ' . sh_wpis_meta( 'odp', $post ) . ' ' . $post->post_content;
	foreach ( sh_wpis_faq( $post ) as $f ) {
		$txt .= ' ' . $f[0] . ' ' . $f[1];
	}
	return max( 1, (int) round( count( preg_split( '/\s+/u', trim( wp_strip_all_tags( $txt ) ) ) ) / 200 ) );
}

/** Kategoria wpisu (pierwsza). */
function sh_wpis_kategoria( $post = null ) {
	$k = get_the_category( get_post( $post )->ID );
	return $k ? $k[0]->name : '';
}

/* ---------- SEO: tytuł, opis, dane strukturalne (gdy nie ma wtyczki SEO) ---------- */

function sh_jest_wtyczka_seo() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || class_exists( 'All_in_One_SEO_Pack' ) || defined( 'AIOSEO_VERSION' );
}

add_filter( 'pre_get_document_title', function ( $t ) {
	if ( ! sh_jest_wtyczka_seo() && is_singular( 'post' ) && sh_wpis_meta( 'seo_title' ) ) {
		return sh_wpis_meta( 'seo_title' ) . ' | ' . get_bloginfo( 'name' );
	}
	return $t;
} );

add_action( 'wp_head', function () {
	if ( sh_jest_wtyczka_seo() || ! is_singular( 'post' ) ) {
		return;
	}
	$post = get_post();
	$opis = sh_wpis_meta( 'seo_desc' ) ? sh_wpis_meta( 'seo_desc' ) : wp_strip_all_tags( get_the_excerpt( $post ) );
	if ( $opis ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $opis ) );
	}
	$url    = get_permalink( $post );
	$blog   = get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : home_url( '/blog/' );
	$graf   = array(
		array(
			'@type'            => 'Article',
			'headline'         => wp_strip_all_tags( get_the_title( $post ) ),
			'description'      => $opis,
			'inLanguage'       => 'pl-PL',
			'mainEntityOfPage' => $url,
			'datePublished'    => get_the_date( 'c', $post ),
			'dateModified'     => get_the_modified_date( 'c', $post ),
			'articleSection'   => sh_wpis_kategoria( $post ),
			'author'           => array( '@type' => 'Organization', 'name' => get_bloginfo( 'name' ) ),
			'publisher'        => array( '@type' => 'Organization', 'name' => sh_dane( 'firma' ), 'url' => home_url( '/' ), 'logo' => array( '@type' => 'ImageObject', 'url' => sh_logo_url() ) ),
		),
		array(
			'@type'           => 'BreadcrumbList',
			'itemListElement' => array(
				array( '@type' => 'ListItem', 'position' => 1, 'name' => 'Strona główna', 'item' => home_url( '/' ) ),
				array( '@type' => 'ListItem', 'position' => 2, 'name' => 'Blog', 'item' => $blog ),
				array( '@type' => 'ListItem', 'position' => 3, 'name' => wp_strip_all_tags( get_the_title( $post ) ), 'item' => $url ),
			),
		),
	);
	if ( has_post_thumbnail( $post ) ) {
		$graf[0]['image'] = get_the_post_thumbnail_url( $post, 'large' );
	}
	$faq = sh_wpis_faq( $post );
	if ( $faq ) {
		$graf[] = array(
			'@type'      => 'FAQPage',
			'mainEntity' => array_map( fn( $f ) => array( '@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => wp_strip_all_tags( $f[1] ) ) ), $faq ),
		);
	}
	echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $graf ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . "</script>\n";
}, 5 );

/* ---------- Ramka przy edycji wpisu ---------- */

add_action( 'add_meta_boxes_post', function () {
	add_meta_box( 'sh-wpis', 'Wpis: krótka odpowiedź, FAQ, wezwanie do działania, SEO', 'sh_wpis_ramka', 'post', 'normal', 'high' );
} );

function sh_wpis_ramka( $post ) {
	wp_nonce_field( 'sh_wpis', 'sh_wpis_nonce' );
	$v   = fn( $k ) => (string) sh_wpis_meta( $k, $post );
	$faq = sh_wpis_meta( 'faq', $post );
	$faq = is_array( $faq ) ? $faq : array();
	$cta = sh_wpis_meta( 'cta', $post );
	$cta = is_array( $cta ) ? $cta : array();
	echo '<div class="sh-pola">';
	echo '<p>Lead pod tytułem = pole „Zajawka”. Nagłówki H2 w treści najlepiej jako pytania klientów: z nich powstaje spis treści.</p>';
	printf( '<div class="sh-pole"><label for="sh_w_odp">Krótka odpowiedź (2 do 4 zdań, na początku wpisu)</label><textarea id="sh_w_odp" name="sh_w[odp]" rows="4">%s</textarea></div>', esc_textarea( $v( 'odp' ) ) );
	printf( '<div class="sh-pole sh-faq"><div><label for="sh_w_odp_przycisk">Przycisk pod odpowiedzią: tekst</label><input type="text" id="sh_w_odp_przycisk" name="sh_w[odp_przycisk]" value="%s" placeholder="Sprawdź szacunek"></div><div><label for="sh_w_odp_link">Przycisk pod odpowiedzią: adres</label><input type="text" id="sh_w_odp_link" name="sh_w[odp_link]" value="%s" placeholder="/konfigurator/"></div></div>', esc_attr( $v( 'odp_przycisk' ) ), esc_attr( $v( 'odp_link' ) ) );
	echo '<div class="sh-pole"><label>FAQ na końcu wpisu (puste wiersze są pomijane)</label><div class="sh-faq">';
	for ( $i = 0; $i < SH_FAQ_MAX; $i++ ) {
		printf( '<input type="text" name="sh_faq[%1$d][0]" value="%2$s" placeholder="Pytanie %3$d"><textarea name="sh_faq[%1$d][1]" rows="2" placeholder="Odpowiedź">%4$s</textarea>', $i, esc_attr( $faq[ $i ][0] ?? '' ), $i + 1, esc_textarea( $faq[ $i ][1] ?? '' ) );
	}
	echo '</div></div>';
	$etyk = array( 'Wezwanie na końcu: nagłówek', 'Wezwanie na końcu: tekst', 'Wezwanie na końcu: adres', 'Wezwanie na końcu: przycisk' );
	foreach ( sh_wpis_cta_domyslne() as $i => $dom ) {
		printf( '<div class="sh-pole"><label for="sh_cta_%1$d">%2$s</label><input type="text" id="sh_cta_%1$d" name="sh_cta[%1$d]" value="%3$s" placeholder="%4$s"></div>', $i, esc_html( $etyk[ $i ] ), esc_attr( $cta[ $i ] ?? '' ), esc_attr( $dom ) );
	}
	printf( '<div class="sh-pole"><label for="sh_w_seo_title">SEO: tytuł w Google (puste = tytuł wpisu)</label><input type="text" id="sh_w_seo_title" name="sh_w[seo_title]" value="%s"></div>', esc_attr( $v( 'seo_title' ) ) );
	printf( '<div class="sh-pole"><label for="sh_w_seo_desc">SEO: opis w Google (do 160 znaków, puste = zajawka)</label><textarea id="sh_w_seo_desc" name="sh_w[seo_desc]" rows="2">%s</textarea></div>', esc_textarea( $v( 'seo_desc' ) ) );
	echo '</div>';
}

add_action( 'save_post_post', function ( $post_id ) {
	if ( ! isset( $_POST['sh_wpis_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['sh_wpis_nonce'] ), 'sh_wpis' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$w = isset( $_POST['sh_w'] ) && is_array( $_POST['sh_w'] ) ? wp_unslash( $_POST['sh_w'] ) : array();
	update_post_meta( $post_id, '_sh_odp', wp_kses( $w['odp'] ?? '', sh_dozwolone_html() ) );
	foreach ( array( 'odp_przycisk', 'odp_link', 'seo_title' ) as $k ) {
		update_post_meta( $post_id, '_sh_' . $k, sanitize_text_field( $w[ $k ] ?? '' ) );
	}
	update_post_meta( $post_id, '_sh_seo_desc', sanitize_textarea_field( $w['seo_desc'] ?? '' ) );
	$faq = array();
	foreach ( (array) ( $_POST['sh_faq'] ?? array() ) as $f ) {
		$q = sanitize_text_field( wp_unslash( $f[0] ?? '' ) );
		$a = wp_kses( wp_unslash( $f[1] ?? '' ), sh_dozwolone_html() );
		if ( $q && $a ) {
			$faq[] = array( $q, $a );
		}
	}
	update_post_meta( $post_id, '_sh_faq', $faq );
	$cta = array_map( fn( $x ) => sanitize_text_field( wp_unslash( $x ) ), array_slice( (array) ( $_POST['sh_cta'] ?? array() ), 0, 4 ) );
	update_post_meta( $post_id, '_sh_cta', $cta );
} );

add_action( 'admin_enqueue_scripts', function ( $hook ) {
	if ( in_array( $hook, array( 'post.php', 'post-new.php' ), true ) && 'post' === get_current_screen()->post_type ) {
		wp_enqueue_style( 'sh-admin', SH_URI . '/assets/css/admin.css', array(), SH_WERSJA );
	}
} );

/** Linia nad tytułem: kategoria, czas czytania, data. */
function sh_wpis_linia( $post = null, $ciemne = false ) {
	$post = get_post( $post );
	return sprintf(
		'<div class="bmeta" style="color: %s"><span style="color: %s">%s</span><span>%d&nbsp;min czytania</span><time datetime="%s">%s</time></div>',
		$ciemne ? '#B9BCC1' : '#6B6F75',
		$ciemne ? '#FFDA00' : '#8A7400',
		esc_html( sh_wpis_kategoria( $post ) ),
		sh_czas_czytania( $post ),
		esc_attr( get_the_date( 'c', $post ) ),
		esc_html( get_the_date( 'j.m.Y', $post ) )
	);
}
