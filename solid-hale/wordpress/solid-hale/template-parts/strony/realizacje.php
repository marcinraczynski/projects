<?php
/**
 * Szablon strony „realizacje” wygenerowany z podglądu HTML (realizacje.html) przez narzedzia/html-na-szablon.py.
 * Teksty i zdjęcia: tresci/realizacje.php (domyślne) albo panel, ramka „Treści strony” przy edycji strony.
 */
defined( 'ABSPATH' ) || exit;
?>
<!-- HERO PODSTRONY -->
<section class="bp" style="color: #FFFFFF; position: relative; overflow: hidden; padding-top: 69px">
<div style="max-width: 1320px; margin: 0 auto; padding: 48px 32px 64px; display: flex; flex-wrap: wrap; gap: 40px 56px; align-items: flex-end; justify-content: space-between">
<div style="flex: 1 1 480px; min-width: 0; max-width: 620px">
<nav aria-label="Ścieżka" style="display: flex; gap: 10px; align-items: center; font-size: 14px; color: #A9ACB1"><a href="<?php echo esc_url( sh_url( '/' ) ); ?>" style="color: #D9DBDE; text-decoration: none"><?php sh_e( 'hero_podstrony_01' ); ?></a><span aria-hidden="true"><?php sh_e( 'hero_podstrony_02' ); ?></span><span style="color: #FFDA00"><?php sh_e( 'hero_podstrony_03' ); ?></span></nav>
<h1 style="font: 800 clamp(44px, 4.6vw, 68px)/0.96 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 22px 0 0"><?php sh_e( 'hero_podstrony_04' ); ?></h1>
<p style="font-size: 17px; line-height: 1.6; color: #C9CCD0; margin: 22px 0 0; max-width: 520px"><?php sh_e( 'hero_podstrony_05' ); ?></p>
</div>
<div class="rstats" style="flex: 0 1 560px; min-width: 0; display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 1px; background: rgba(255,255,255,.12); border: 1px solid rgba(255,255,255,.12)">
<div style="background: #1A1C1E; padding: 22px 20px"><div style="font: 800 44px/1 'Barlow Condensed', sans-serif"><?php sh_e( 'hero_podstrony_06' ); ?></div><div style="font-size: 14px; color: #B9BCC1; margin-top: 6px"><?php sh_e( 'hero_podstrony_07' ); ?></div></div>
<div style="background: #1A1C1E; padding: 22px 20px"><div style="font: 800 44px/1 'Barlow Condensed', sans-serif"><?php sh_e( 'hero_podstrony_08' ); ?></div><div style="font-size: 14px; color: #B9BCC1; margin-top: 6px"><?php sh_e( 'hero_podstrony_09' ); ?></div></div>
<div style="background: #1A1C1E; padding: 22px 20px"><div style="font: 800 44px/1 'Barlow Condensed', sans-serif"><?php sh_e( 'hero_podstrony_10' ); ?></div><div style="font-size: 14px; color: #B9BCC1; margin-top: 6px"><?php sh_e( 'hero_podstrony_11' ); ?></div></div>
</div>
</div>
</section>
<?php
$sh_lista = sh_realizacje_lista();
$sh_wyr   = null;
foreach ( $sh_lista as $sh_p ) {
	if ( get_post_meta( $sh_p->ID, '_sh_wyrozniona', true ) ) {
		$sh_wyr = $sh_p;
		break;
	}
}
if ( ! $sh_wyr && $sh_lista ) {
	$sh_wyr = $sh_lista[0];
}
if ( $sh_wyr ) :
	$sh_r = sh_realizacja( $sh_wyr );
	$sh_z = $sh_r['zdjecia'][0] ?? null;
	$sh_opis = get_post_field( 'post_content', $sh_wyr );
	$sh_opis = $sh_opis ? wp_strip_all_tags( $sh_opis ) : $sh_r['krotko'];
	?>
<!-- WYRÓŻNIONA -->
<section style="background: #FFFFFF; padding: 90px 0 0">
<div style="max-width: 1320px; margin: 0 auto; padding: 0 32px">
<a class="proj feat" href="<?php echo esc_url( get_permalink( $sh_wyr ) ); ?>" style="display: flex; flex-wrap: wrap; text-decoration: none; color: #FFFFFF; background: #1F2124">
<div style="flex: 1.6 1 560px; min-height: 440px; position: relative; overflow: hidden"><?php if ( $sh_z ) : ?><img alt="<?php echo esc_attr( $sh_z[1] ); ?>" src="<?php echo esc_url( $sh_z[0] ); ?>" style="position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover"/><?php endif; ?><span style="position: absolute; left: 0; top: 0; background: #FFDA00; color: #1A1C1E; font: 700 12px 'Barlow', sans-serif; letter-spacing: .1em; text-transform: uppercase; padding: 8px 12px"><?php sh_e( 'wyrozniona_03' ); ?></span></div>
<div style="flex: 1 1 360px; padding: 44px 40px; display: flex; flex-direction: column; justify-content: space-between; gap: 28px">
<div>
<div style="font: 600 13px 'Barlow', sans-serif; letter-spacing: .14em; text-transform: uppercase; color: #FFDA00"><?php echo esc_html( $sh_r['kat_nazwa'] ); ?></div>
<h2 style="font: 800 clamp(36px, 3.6vw, 52px)/0.98 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 12px 0 0"><?php echo wp_kses_post( get_the_title( $sh_wyr ) ); ?></h2>
<p style="font-size: 16px; line-height: 1.65; color: #C9CCD0; margin: 16px 0 0"><?php echo sh_sieroty( esc_html( $sh_opis ) ); ?></p>
<ul class="spec dk"><?php
	foreach ( array( 'wyrozniona_07' => 'rodzaj', 'wyrozniona_09' => 'obudowa', 'wyrozniona_11' => 'wyposazenie' ) as $sh_k => $sh_pole ) {
		if ( '' !== $sh_r[ $sh_pole ] ) {
			echo '<li><span>' . esc_html( sh_pole( $sh_k ) ) . '</span><b>' . sh_sieroty( esc_html( $sh_r[ $sh_pole ] ) ) . '</b></li>';
		}
	}
	?></ul>
</div>
<span class="lnk-w" style="align-self: flex-start; font-size: 15px"><?php sh_e( 'wyrozniona_13' ); ?></span>
</div>
</a>
</div>
</section>
<?php endif; ?>
<!-- LISTA -->
<section style="background: #FFFFFF; padding: 80px 0 110px">
<div style="max-width: 1320px; margin: 0 auto; padding: 0 32px">
<div style="display: flex; flex-wrap: wrap; gap: 20px 40px; align-items: flex-end; justify-content: space-between">
<h2 style="font: 800 clamp(36px, 3.8vw, 54px)/0.98 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 0"><?php sh_e( 'lista_01' ); ?></h2>
<div aria-label="Filtruj realizacje" role="group" style="display: flex; flex-wrap: wrap; gap: 8px">
<?php
$sh_ile = array();
foreach ( $sh_lista as $sh_p ) {
	$sh_k = sh_realizacja( $sh_p )['kat'];
	$sh_ile[ $sh_k ] = ( $sh_ile[ $sh_k ] ?? 0 ) + 1;
}
?>
<button aria-pressed="true" class="chip on" type="button"><?php echo esc_html( sh_pole( 'lista_02' ) ); ?> <span><?php echo count( $sh_lista ); ?></span></button>
<?php foreach ( sh_rodzaje_hal() as $sh_rh ) : if ( empty( $sh_ile[ $sh_rh[1] ] ) ) { continue; } ?>
<button aria-pressed="false" class="chip" type="button"><?php echo esc_html( $sh_rh[1] ); ?> <span><?php echo (int) $sh_ile[ $sh_rh[1] ]; ?></span></button>
<?php endforeach; ?>
</div>
</div>
<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(min(340px, 100%), 1fr)); gap: 28px 20px; margin-top: 40px">
<?php foreach ( $sh_lista as $sh_p ) { get_template_part( 'template-parts/karta-realizacji', null, array( 'post' => $sh_p ) ); } ?>
</div>
</div>
</section>
<!-- OPINIA -->
<section class="bp" style="color: #FFFFFF; padding: 90px 0">
<div style="max-width: 1320px; margin: 0 auto; padding: 0 32px; display: flex; flex-wrap: wrap; gap: 32px 64px; align-items: center">
<svg aria-hidden="true" fill="#FFDA00" height="52" style="flex: none" viewBox="0 0 30 24" width="64"><path d="M0 24V13C0 5.5 4 1.2 11 0l1.5 3.4C8.2 4.6 6.3 7 6 10.5h6V24zm17 0V13c0-7.5 4-11.8 11-13l1.5 3.4c-4.3 1.2-6.2 3.6-6.5 7.1h6V24z"></path></svg>
<figure style="flex: 1 1 600px; min-width: 0; margin: 0">
<blockquote style="margin: 0; font: 700 clamp(26px, 2.6vw, 36px)/1.2 'Barlow Condensed', sans-serif; text-transform: uppercase"><?php sh_e( 'opinia_01' ); ?></blockquote>
<figcaption style="margin-top: 18px; font-size: 15px; color: #B9BCC1"><?php sh_e( 'opinia_02' ); ?></figcaption>
</figure>
<a class="btn-o" href="https://www.google.com/maps/search/?api=1&amp;query=Solid+Hale+M%C5%82ochowska+88+Rozalin" rel="noopener" style="padding: 16px 24px; font: 600 15px 'Barlow', sans-serif" target="_blank"><?php sh_e( 'opinia_03' ); ?></a>
</div>
</section>
<!-- CTA KONFIGURATOR -->
<section style="background: #FFDA00; position: relative; overflow: hidden">
<img alt="" aria-hidden="true" src="<?php echo esc_url( SH_URI . '/assets/img/sygnet-black.png' ); ?>" style="position: absolute; right: -80px; top: -120px; width: 420px; height: auto; opacity: .025"/>
<div style="max-width: 1320px; margin: 0 auto; padding: 64px 32px; display: flex; flex-wrap: wrap; gap: 24px 48px; align-items: center; justify-content: space-between; position: relative">
<div style="flex: 1 1 520px; min-width: 0">
<h2 style="font: 800 clamp(34px, 3.6vw, 50px)/0.98 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 0; color: #1A1C1E"><?php sh_e( 'cta_konfigurator_01' ); ?></h2>
<p style="font-size: 17px; line-height: 1.6; color: #2E2A12; margin: 12px 0 0; max-width: 520px"><?php sh_e( 'cta_konfigurator_02' ); ?></p>
</div>
<a class="btn-d" href="<?php echo esc_url( sh_url( '/konfigurator/' ) ); ?>" style="padding: 19px 30px; font: 700 16px 'Barlow', sans-serif; display: inline-flex; gap: 10px; align-items: center"><?php sh_e( 'cta_konfigurator_03' ); ?> <svg aria-hidden="true" fill="none" height="16" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" width="16"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></a>
</div>
</section>
<?php get_template_part( 'template-parts/sekcja-kontakt' ); ?>
