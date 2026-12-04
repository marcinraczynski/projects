<?php
/**
 * Szablon strony „kariera” wygenerowany z podglądu HTML (kariera.html) przez narzedzia/html-na-szablon.py.
 * Teksty i zdjęcia: tresci/kariera.php (domyślne) albo panel, ramka „Treści strony” przy edycji strony.
 */
defined( 'ABSPATH' ) || exit;
?>
<!-- HERO PODSTRONY -->
<section class="bp" style="color: #FFFFFF; position: relative; overflow: hidden; padding-top: 69px">
<div style="max-width: 1320px; margin: 0 auto; padding: 48px 32px 64px; display: flex; flex-wrap: wrap; gap: 40px 56px; align-items: flex-end; justify-content: space-between">
<div style="flex: 1 1 480px; min-width: 0; max-width: 680px">
<nav aria-label="Ścieżka" style="display: flex; flex-wrap: wrap; gap: 10px; align-items: center; font-size: 14px; color: #A9ACB1"><a href="<?php echo esc_url( sh_url( '/' ) ); ?>" style="color: #D9DBDE; text-decoration: none"><?php sh_e( 'hero_podstrony_01' ); ?></a><span aria-hidden="true"><?php sh_e( 'hero_podstrony_02' ); ?></span><a href="<?php echo esc_url( sh_url( '/o-nas/' ) ); ?>" style="color: #D9DBDE; text-decoration: none"><?php sh_e( 'hero_podstrony_03' ); ?></a><span aria-hidden="true"><?php sh_e( 'hero_podstrony_04' ); ?></span><span style="color: #FFDA00"><?php sh_e( 'hero_podstrony_05' ); ?></span></nav>
<h1 style="font: 800 clamp(44px, 4.6vw, 68px)/0.96 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 22px 0 0"><?php sh_e( 'hero_podstrony_06' ); ?></h1>
<p style="font-size: 17px; line-height: 1.6; color: #C9CCD0; margin: 22px 0 0; max-width: 560px"><?php sh_e( 'hero_podstrony_07' ); ?></p>
</div>
</div>
</section>
<!-- OFERTY -->
<section style="background: #F3F3F1; padding: 80px 0 96px">
<div style="max-width: 1100px; margin: 0 auto; padding: 0 32px">
<div style="font: 600 13px 'Barlow', sans-serif; letter-spacing: .14em; text-transform: uppercase; color: #55595E"><?php sh_e( 'oferty_01' ); ?></div>
<h2 style="font: 800 clamp(34px, 3.4vw, 48px)/0.98 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 12px 0 0"><?php sh_e( 'oferty_02' ); ?></h2>
<article class="cut" id="monter-konstrukcji-stalowych" style="margin-top: 32px; background: #1F2124; color: #FFFFFF; padding: 36px 36px 32px; scroll-margin-top: 90px">
<div style="display: flex; flex-wrap: wrap; gap: 16px 32px; align-items: flex-end; justify-content: space-between">
<div>
<h3 style="font: 800 clamp(30px, 3vw, 42px)/1 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 0"><?php sh_e( 'oferty_03' ); ?></h3>
<p style="margin: 10px 0 0; color: #C9CCD0"><?php sh_e( 'oferty_04' ); ?></p>
</div>
<a class="btn-y cut-s" href="mailto:<?php echo esc_attr( antispambot( sh_dane( 'email' ) ) ); ?>" style="padding: 16px 24px; font: 700 15px 'Barlow', sans-serif; display: inline-flex; gap: 10px; align-items: center"><?php sh_e( 'oferty_05' ); ?> <svg aria-hidden="true" fill="none" height="16" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" width="16"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></a>
</div>
</article>
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(280px, 100%), 1fr)); gap: 12px; margin-top: 12px">
<div style="background: #FFFFFF; padding: 28px 26px"><h3 style="font: 800 24px 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 0"><?php sh_e( 'oferty_06' ); ?></h3><div style="margin-top: 12px"><span class="tbd tbd-box"><?php sh_e( 'oferty_07' ); ?></span></div></div><div style="background: #FFFFFF; padding: 28px 26px"><h3 style="font: 800 24px 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 0"><?php sh_e( 'oferty_08' ); ?></h3><div style="margin-top: 12px"><span class="tbd tbd-box"><?php sh_e( 'oferty_09' ); ?></span></div></div><div style="background: #FFFFFF; padding: 28px 26px"><h3 style="font: 800 24px 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 0"><?php sh_e( 'oferty_10' ); ?></h3><div style="margin-top: 12px"><span class="tbd tbd-box"><?php sh_e( 'oferty_11' ); ?></span></div></div>
</div>
<div style="margin-top: 40px; padding: 28px 26px; background: #FFFFFF; border-left: 6px solid #FFDA00">
<h3 style="font: 800 24px 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 0"><?php sh_e( 'oferty_12' ); ?></h3>
<p style="margin: 10px 0 0; font-size: 16px; line-height: 1.6; color: #3A3D41"><?php sh_e( 'oferty_13' ); ?> <a class="lnk" href="mailto:<?php echo esc_attr( antispambot( sh_dane( 'email' ) ) ); ?>"><?php echo esc_html( antispambot( sh_dane( 'email' ) ) ); ?></a> <?php sh_e( 'oferty_14' ); ?> <a class="lnk" href="<?php echo esc_attr( sh_tel_href() ); ?>"><?php echo esc_html( antispambot( sh_dane( 'telefon' ) ) ); ?></a><?php sh_e( 'oferty_15' ); ?></p>
<p style="margin: 14px 0 0"><span class="tbd"><?php sh_e( 'oferty_16' ); ?></span></p>
</div>
</div>
</section>
