<?php
/**
 * Szablon strony „dziekujemy” wygenerowany z podglądu HTML (dziekujemy.html) przez narzedzia/html-na-szablon.py.
 * Teksty i zdjęcia: tresci/dziekujemy.php (domyślne) albo panel, ramka „Treści strony” przy edycji strony.
 */
defined( 'ABSPATH' ) || exit;
?>
<!-- HERO PODSTRONY -->
<section class="bp" style="color: #FFFFFF; position: relative; overflow: hidden; padding-top: 69px">
<div style="max-width: 1100px; margin: 0 auto; padding: 72px 32px 80px">
<span style="width: 72px; height: 72px; background: #FFDA00; display: flex; align-items: center; justify-content: center"><svg aria-hidden="true" fill="none" height="34" stroke="#1A1C1E" stroke-width="3" viewBox="0 0 24 24" width="34"><path d="m5 12 5 5 9-10"></path></svg></span>
<h1 style="font: 800 clamp(44px, 5vw, 76px)/0.95 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 28px 0 0"><?php sh_e( 'hero_podstrony_01' ); ?></h1>
<p style="font-size: 18px; line-height: 1.6; color: #C9CCD0; margin: 22px 0 0; max-width: 600px"><?php sh_e( 'hero_podstrony_02' ); ?> <a href="<?php echo esc_attr( sh_tel_href() ); ?>" style="color: #FFDA00; text-decoration: none; font-weight: 700; white-space: nowrap"><?php echo esc_html( antispambot( sh_dane( 'telefon' ) ) ); ?></a><?php sh_e( 'hero_podstrony_03' ); ?></p>
</div>
</section>
<section style="background: #F3F3F1; padding: 72px 0 90px">
<div style="max-width: 1100px; margin: 0 auto; padding: 0 32px">
<div style="font: 600 13px 'Barlow', sans-serif; letter-spacing: .14em; text-transform: uppercase; color: #55595E"><?php sh_e( 'hero_podstrony_04' ); ?></div>
<h2 style="font: 800 clamp(34px, 3.4vw, 48px)/0.98 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 12px 0 0"><?php sh_e( 'hero_podstrony_05' ); ?></h2>
<ol style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(260px, 100%), 1fr)); gap: 12px; padding: 0; margin: 28px 0 0"><li style="background: #FFFFFF; padding: 26px 24px; list-style: none"><div style="font: 600 13px 'JetBrains Mono', monospace; color: #8A7400">01</div><h3 style="font: 800 24px 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 10px 0 0"><?php sh_e( 'hero_podstrony_06' ); ?></h3><p style="margin: 8px 0 0; font-size: 15px; line-height: 1.6; color: #55595E"><?php sh_e( 'hero_podstrony_07' ); ?></p></li><li style="background: #FFFFFF; padding: 26px 24px; list-style: none"><div style="font: 600 13px 'JetBrains Mono', monospace; color: #8A7400">02</div><h3 style="font: 800 24px 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 10px 0 0"><?php sh_e( 'hero_podstrony_08' ); ?></h3><p style="margin: 8px 0 0; font-size: 15px; line-height: 1.6; color: #55595E"><?php sh_e( 'hero_podstrony_09' ); ?></p></li><li style="background: #FFFFFF; padding: 26px 24px; list-style: none"><div style="font: 600 13px 'JetBrains Mono', monospace; color: #8A7400">03</div><h3 style="font: 800 24px 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 10px 0 0"><?php sh_e( 'hero_podstrony_10' ); ?></h3><p style="margin: 8px 0 0; font-size: 15px; line-height: 1.6; color: #55595E"><?php sh_e( 'hero_podstrony_11' ); ?></p></li></ol>
<div style="display: flex; flex-wrap: wrap; gap: 14px 28px; align-items: center; margin-top: 40px">
<a class="btn-d" href="<?php echo esc_url( sh_url( '/realizacje/' ) ); ?>" style="padding: 17px 26px; font: 700 15px 'Barlow', sans-serif; display: inline-flex; gap: 10px; align-items: center"><?php sh_e( 'hero_podstrony_12' ); ?> <svg aria-hidden="true" fill="none" height="16" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" width="16"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></a>
<a class="lnk" href="<?php echo esc_url( sh_url( '/' ) ); ?>"><?php sh_e( 'hero_podstrony_13' ); ?></a>
</div>
</div>
</section>
