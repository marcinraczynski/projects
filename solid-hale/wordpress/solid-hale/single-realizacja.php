<?php
/**
 * Pojedyncza realizacja (układ jak realizacja-<slug>.html w podglądzie).
 * Dane: tytuł, wypis (krótki opis), treść (opis inwestycji), zdjęcie wyróżniające + galeria, ramka „Dane realizacji”.
 * Puste dane pokazują żółte pole „do uzupełnienia”, tak jak w podglądzie.
 */
defined( 'ABSPATH' ) || exit;
get_header();
the_post();
$sh_id = get_the_ID();
$sh_r  = sh_realizacja( $sh_id );
$sh_t  = get_the_title();
$sh_strz = '<svg aria-hidden="true" fill="none" height="16" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" width="16"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>';
$sh_h2   = "font: 800 clamp(34px, 3.4vw, 48px)/0.98 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 12px 0 0";
$sh_lab  = function ( $t ) {
	return '<div style="font: 600 13px \'Barlow\', sans-serif; letter-spacing: .14em; text-transform: uppercase; color: #55595E">' . esc_html( $t ) . '</div>';
};
$sh_tbd = function ( $t = 'do uzupełnienia', $box = false ) {
	return '<span class="tbd' . ( $box ? ' tbd-box' : '' ) . '">' . esc_html( $t ) . '</span>';
};
$sh_v = function ( $x ) use ( $sh_tbd ) {
	return '' !== $x ? sh_sieroty( esc_html( $x ) ) : $sh_tbd();
};
$sh_meta = '<a href="' . esc_url( $sh_r['kat_url'] ) . '" style="color: #FFDA00; text-decoration: none">' . esc_html( $sh_r['kat_nazwa'] ) . '</a>';
if ( '' !== $sh_r['lokalizacja'] ) {
	$sh_meta .= ' · ' . esc_html( $sh_r['lokalizacja'] );
}
$sh_zd   = $sh_r['zdjecia'];
$sh_lista_url = sh_url( '/realizacje/' );
?>
<!-- HERO PODSTRONY -->
<section class="bp" style="color: #FFFFFF; position: relative; overflow: hidden; padding-top: 69px">
<div style="max-width: 1320px; margin: 0 auto; padding: 48px 32px 64px; display: flex; flex-wrap: wrap; gap: 40px 56px; align-items: flex-end; justify-content: space-between">
<div style="flex: 1 1 480px; min-width: 0; max-width: 680px">
<nav aria-label="Ścieżka" style="display: flex; flex-wrap: wrap; gap: 10px; align-items: center; font-size: 14px; color: #A9ACB1"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="color: #D9DBDE; text-decoration: none">Strona główna</a><span aria-hidden="true">/</span><a href="<?php echo esc_url( $sh_lista_url ); ?>" style="color: #D9DBDE; text-decoration: none">Realizacje</a><span aria-hidden="true">/</span><span style="color: #FFDA00"><?php echo wp_kses_post( $sh_t ); ?></span></nav>
<h1 style="font: 800 clamp(44px, 4.6vw, 68px)/0.96 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 22px 0 0"><?php echo wp_kses_post( $sh_t ); ?></h1>
<p style="font-size: 17px; line-height: 1.6; color: #C9CCD0; margin: 22px 0 0; max-width: 560px"><?php echo sh_sieroty( esc_html( rtrim( $sh_r['krotko'], '.' ) ) ); ?>.<br><span style="display: inline-block; margin-top: 10px; font: 600 14px 'Barlow', sans-serif; letter-spacing: .08em; text-transform: uppercase; color: #B9BCC1"><?php echo $sh_meta; ?></span></p>
</div>
</div>
</section>

<!-- GALERIA I OPIS -->
<section style="background: #FFFFFF; padding: 72px 0 96px">
<div style="max-width: 1320px; margin: 0 auto; padding: 0 32px; display: flex; flex-wrap: wrap; gap: 48px 56px; align-items: flex-start">
<div style="flex: 1.5 1 560px; min-width: 0">
<?php if ( $sh_zd ) : ?>
<div class="gal-main cut"><img src="<?php echo esc_url( $sh_zd[0][0] ); ?>" alt="<?php echo esc_attr( $sh_zd[0][1] ); ?>"></div>
<?php else : ?>
<div class="gal-main cut ph-tbd">zdjęcie główne<br>do uzupełnienia</div>
<?php endif; ?>
<div class="gal-th"><?php
foreach ( $sh_zd as $j => $z ) {
	printf( '<button type="button" aria-current="%s" aria-label="Zdjęcie %d"><img src="%s" alt="%s" loading="lazy"></button>', 0 === $j ? 'true' : 'false', $j + 1, esc_url( $z[2] ? $z[2] : $z[0] ), esc_attr( $z[1] ) );
}
for ( $j = count( $sh_zd ); $j < 4; $j++ ) {
	printf( '<div class="ph-tbd">zdjęcie %d<br>do uzupełnienia</div>', $j + 1 );
}
?></div>
<?php if ( count( $sh_zd ) < 6 ) : ?>
<p style="margin: 12px 0 0; font-size: 14px; color: #6B6F75"><?php echo $sh_tbd( 'więcej zdjęć z realizacji (najlepiej 6 do 10: z drona, front, wnętrze, detale)' ); ?></p>
<?php endif; ?>
</div>
<div style="flex: 1 1 360px; min-width: 0">
<?php echo $sh_lab( 'O inwestycji' ); ?>
<h2 style="<?php echo esc_attr( $sh_h2 ); ?>">Jak powstała ta hala</h2>
<?php
$sh_opis = trim( wp_strip_all_tags( get_the_content() ) );
if ( $sh_opis ) {
	echo '<div class="real-opis" style="font-size: 17px; line-height: 1.65; color: #3A3D41; margin: 18px 0 0">';
	the_content();
	echo '</div>';
} else {
	echo '<p style="font-size: 17px; line-height: 1.65; color: #3A3D41; margin: 18px 0 0">' . sh_sieroty( esc_html( rtrim( $sh_r['krotko'], '.' ) ) ) . '.</p><p style="margin: 14px 0 0">' . $sh_tbd( 'opis inwestycji: 2 do 4 zdań. Dla kogo, do czego służy hala, co było wyzwaniem, jak je rozwiązaliśmy.', true ) . '</p>';
}
$sh_spec = array(
	'Rodzaj'         => '' !== $sh_r['rodzaj'] ? sh_sieroty( esc_html( $sh_r['rodzaj'] ) ) : esc_html( mb_strtolower( $sh_r['kat_nazwa'] ) ),
	'Lokalizacja'    => $sh_v( $sh_r['lokalizacja'] ),
	'Powierzchnia'   => $sh_v( $sh_r['powierzchnia'] ),
	'Rok realizacji' => $sh_v( $sh_r['rok'] ),
	'Obudowa'        => $sh_v( $sh_r['obudowa'] ),
	'Wyposażenie'    => $sh_v( $sh_r['wyposazenie'] ),
	'Zakres prac'    => $sh_v( $sh_r['zakres'] ),
);
echo '<ul class="spec" style="margin-top: 26px">';
foreach ( $sh_spec as $k => $x ) {
	echo '<li><span>' . esc_html( $k ) . '</span><b>' . $x . '</b></li>';
}
echo '</ul>';
?>
<div style="display: flex; flex-wrap: wrap; gap: 14px 24px; align-items: center; margin-top: 32px">
<a class="btn-y cut-s" href="<?php echo esc_url( sh_url( '/konfigurator/' ) . '#' . $sh_r['uzycie'] ); ?>" style="padding: 17px 24px; font: 700 15px 'Barlow', sans-serif; display: inline-flex; gap: 10px; align-items: center">Skonfiguruj podobną halę <?php echo $sh_strz; ?></a>
<a class="lnk" href="#kontakt">Zapytaj o&nbsp;wycenę</a>
</div>
</div>
</div>
</section>
<?php if ( '' !== trim( $sh_r['opinia'] ) ) : ?>

<!-- OPINIA -->
<section class="bp" style="color: #FFFFFF; padding: 80px 0">
<div style="max-width: 1320px; margin: 0 auto; padding: 0 32px; display: flex; flex-wrap: wrap; gap: 32px 64px; align-items: center">
<svg width="64" height="52" viewBox="0 0 30 24" fill="#FFDA00" aria-hidden="true" style="flex: none"><path d="M0 24V13C0 5.5 4 1.2 11 0l1.5 3.4C8.2 4.6 6.3 7 6 10.5h6V24zm17 0V13c0-7.5 4-11.8 11-13l1.5 3.4c-4.3 1.2-6.2 3.6-6.5 7.1h6V24z"></path></svg>
<figure style="flex: 1 1 600px; min-width: 0; margin: 0">
<blockquote style="margin: 0; font: 700 clamp(26px, 2.6vw, 36px)/1.2 'Barlow Condensed', sans-serif; text-transform: uppercase"><?php echo sh_sieroty( esc_html( $sh_r['opinia'] ) ); ?></blockquote>
<?php if ( '' !== $sh_r['opinia_autor'] ) : ?><figcaption style="margin-top: 18px; font-size: 15px; color: #B9BCC1"><strong style="color: #FFFFFF; font-weight: 600"><?php echo sh_sieroty( esc_html( $sh_r['opinia_autor'] ) ); ?></strong>&nbsp;· opinia z&nbsp;Google</figcaption><?php endif; ?>
</figure>
</div>
</section>
<?php endif; ?>
<?php
// Zobacz też: najpierw ten sam rodzaj hali, potem kolejne z listy. Poprzednia i następna wg kolejności listy.
$sh_all = sh_realizacje_lista();
$sh_ids = wp_list_pluck( $sh_all, 'ID' );
$sh_i   = (int) array_search( $sh_id, $sh_ids, true );
$sh_n   = count( $sh_all );
$sh_same = $sh_other = array();
for ( $d = 1; $d < $sh_n; $d++ ) {
	$x = $sh_all[ ( $sh_i + $d ) % $sh_n ];
	if ( sh_realizacja( $x )['kat_slug'] === $sh_r['kat_slug'] ) {
		$sh_same[] = $x;
	} else {
		$sh_other[] = $x;
	}
}
// Ten sam rodzaj w kolejności listy (jak w podglądzie), nie od bieżącej.
usort( $sh_same, function ( $a, $b ) use ( $sh_ids ) {
	return array_search( $a->ID, $sh_ids, true ) <=> array_search( $b->ID, $sh_ids, true );
} );
$sh_inne = array_slice( array_merge( $sh_same, $sh_other ), 0, 3 );
if ( $sh_n > 1 ) :
	$sh_prv = $sh_all[ ( $sh_i - 1 + $sh_n ) % $sh_n ];
	$sh_nxt = $sh_all[ ( $sh_i + 1 ) % $sh_n ];
	?>

<!-- INNE REALIZACJE -->
<section style="background: #F3F3F1; padding: 80px 0 96px">
<div style="max-width: 1320px; margin: 0 auto; padding: 0 32px">
<div style="display: flex; flex-wrap: wrap; gap: 16px 40px; align-items: flex-end; justify-content: space-between">
<div><?php echo $sh_lab( 'Inne realizacje' ); ?><h2 style="<?php echo esc_attr( $sh_h2 ); ?>">Zobacz też</h2></div>
<a class="lnk" href="<?php echo esc_url( $sh_lista_url . '#' . $sh_r['kat_slug'] ); ?>">Wszystkie: <?php echo esc_html( mb_strtolower( $sh_r['kat_nazwa'] ) ); ?></a>
</div>
<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(min(300px, 100%), 1fr)); gap: 28px 20px; margin-top: 36px">
<?php foreach ( $sh_inne as $x ) { get_template_part( 'template-parts/karta-realizacji', null, array( 'post' => $x ) ); } ?>
</div>
<nav class="rnav" aria-label="Poprzednia i następna realizacja" style="margin-top: 40px">
<a href="<?php echo esc_url( get_permalink( $sh_prv ) ); ?>"><span>← Poprzednia</span><b><?php echo wp_kses_post( get_the_title( $sh_prv ) ); ?></b></a>
<a class="nx" href="<?php echo esc_url( get_permalink( $sh_nxt ) ); ?>"><span>Następna →</span><b><?php echo wp_kses_post( get_the_title( $sh_nxt ) ); ?></b></a>
</nav>
</div>
</section>
<?php endif; ?>
<?php
get_template_part( 'template-parts/sekcja-cta', null, array(
	'naglowek' => 'Chcesz podobną halę?',
	'tekst'    => 'Ustawimy w konfiguratorze typowe parametry dla tego przeznaczenia. Szacunek zobaczysz od razu.',
	'link'     => sh_url( '/konfigurator/' ) . '#' . $sh_r['uzycie'],
	'przycisk' => 'Skonfiguruj halę',
) );
get_template_part( 'template-parts/sekcja-kontakt', null, array( 'id' => 'kontakt' ) );
get_footer();
