<?php
/**
 * Szablon strony „hale-magazynowe” wygenerowany z podglądu HTML (hale-magazynowe.html) przez narzedzia/html-na-szablon.py.
 * Teksty i zdjęcia: tresci/hale-magazynowe.php (domyślne) albo panel, ramka „Treści strony” przy edycji strony.
 */
defined( 'ABSPATH' ) || exit;
?>
<!-- HERO PODSTRONY -->
<section class="bp" style="color: #FFFFFF; position: relative; overflow: hidden; padding-top: 69px">
<div style="max-width: 1320px; margin: 0 auto; padding: 48px 32px 72px; display: flex; flex-wrap: wrap; gap: 40px 56px; align-items: center">
<div style="flex: 1 1 440px; min-width: 0; max-width: 540px">
<nav aria-label="Ścieżka" style="display: flex; flex-wrap: wrap; gap: 10px; align-items: center; font-size: 14px; color: #A9ACB1"><a href="<?php echo esc_url( sh_url( '/' ) ); ?>" style="color: #D9DBDE; text-decoration: none"><?php sh_e( 'hero_podstrony_01' ); ?></a><span aria-hidden="true"><?php sh_e( 'hero_podstrony_02' ); ?></span><a href="<?php echo esc_url( sh_url( '/hale-stalowe/' ) ); ?>" style="color: #D9DBDE; text-decoration: none"><?php sh_e( 'hero_podstrony_03' ); ?></a><span aria-hidden="true"><?php sh_e( 'hero_podstrony_04' ); ?></span><span style="color: #FFDA00"><?php sh_e( 'hero_podstrony_05' ); ?></span></nav>
<h1 style="font: 800 clamp(44px, 4.6vw, 68px)/0.96 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 22px 0 0"><?php sh_e( 'hero_podstrony_06' ); ?></h1>
<p style="font-size: 17px; line-height: 1.6; color: #C9CCD0; margin: 22px 0 0; max-width: 460px"><?php sh_e( 'hero_podstrony_07' ); ?></p>
<div style="display: flex; flex-wrap: wrap; gap: 12px; margin-top: 32px">
<a class="btn-y cut-s" href="<?php echo esc_url( sh_url( '/konfigurator/#magazyn' ) ); ?>" style="padding: 17px 26px; font: 700 15px 'Barlow', sans-serif; display: inline-flex; gap: 10px; align-items: center"><?php sh_e( 'hero_podstrony_08' ); ?> <svg aria-hidden="true" fill="none" height="16" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" width="16"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></a>
<a class="btn-o" href="#realizacje" style="padding: 17px 24px; font: 600 15px 'Barlow', sans-serif"><?php sh_e( 'hero_podstrony_09' ); ?></a>
</div>
</div>
<div style="flex: 1 1 520px; min-width: 0; max-width: 708px; position: relative">
<img alt="<?php echo esc_attr( sh_pole( 'hero_podstrony_11' ) ); ?>" class="cut" src="<?php echo esc_url( sh_obraz( 'hero_podstrony_10' ) ); ?>" style="width: 100%; aspect-ratio: 1.5; object-fit: cover; display: block"/>
<div style="position: absolute; left: 0; bottom: 0; background: #1A1C1E; padding: 12px 18px; display: flex; gap: 12px; align-items: center"><span style="width: 10px; height: 10px; background: #FFDA00; display: block"></span><span style="font: 600 14px 'Barlow', sans-serif"><?php sh_e( 'hero_podstrony_12' ); ?></span></div>
</div>
</div>
<div style="border-top: 1px solid rgba(255,255,255,.08); background: #1A1C1E">
<nav aria-label="Rodzaje hal" style="max-width: 1320px; margin: 0 auto; padding: 0 32px; display: flex; flex-wrap: wrap; gap: 0 4px">
<a aria-current="page" class="tabl cur" href="<?php echo esc_url( sh_url( '/hale-magazynowe/' ) ); ?>"><?php sh_e( 'hero_podstrony_13' ); ?></a>
<a class="tabl" href="<?php echo esc_url( sh_url( '/hale-produkcyjne/' ) ); ?>"><?php sh_e( 'hero_podstrony_14' ); ?></a>
<a class="tabl" href="<?php echo esc_url( sh_url( '/hale-uslugowe/' ) ); ?>"><?php sh_e( 'hero_podstrony_15' ); ?></a>
<a class="tabl" href="<?php echo esc_url( sh_url( '/hale-komercyjne/' ) ); ?>"><?php sh_e( 'hero_podstrony_16' ); ?></a>
<a class="tabl" href="<?php echo esc_url( sh_url( '/hale-rolnicze/' ) ); ?>"><?php sh_e( 'hero_podstrony_17' ); ?></a>
<a class="tabl" href="<?php echo esc_url( sh_url( '/chlodnie-i-mroznie/' ) ); ?>"><?php sh_e( 'hero_podstrony_18' ); ?></a>
<a class="tabl" href="<?php echo esc_url( sh_url( '/wiaty-i-zadaszenia/' ) ); ?>"><?php sh_e( 'hero_podstrony_19' ); ?></a>
</nav>
</div>
</section>
<!-- PARAMETRY -->
<section style="background: #FFFFFF; padding: 100px 0 0">
<div style="max-width: 1320px; margin: 0 auto; padding: 0 32px; display: flex; flex-wrap: wrap; gap: 40px 72px; align-items: flex-start">
<div style="flex: 1 1 420px; min-width: 0">
<div style="font: 600 13px 'Barlow', sans-serif; letter-spacing: .16em; text-transform: uppercase; color: #6B5B00"><?php sh_e( 'parametry_01' ); ?></div>
<h2 style="font: 800 clamp(36px, 3.8vw, 54px)/0.98 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 14px 0 0"><?php sh_e( 'parametry_02' ); ?></h2>
<p style="font-size: 17px; line-height: 1.65; color: #4A4D52; margin: 20px 0 0"><?php sh_e( 'parametry_03' ); ?></p>
<ul class="chk">
<li><?php sh_e( 'parametry_04' ); ?></li>
<li><?php sh_e( 'parametry_05' ); ?></li>
<li><?php sh_e( 'parametry_06' ); ?></li>
</ul>
</div>
<div style="flex: 1 1 520px; min-width: 0">
<div class="cut" style="background: #1F2124; color: #FFFFFF; padding: 34px 34px 30px">
<div style="font: 600 12px 'Barlow', sans-serif; letter-spacing: .14em; text-transform: uppercase; color: #FFDA00"><?php sh_e( 'parametry_07' ); ?></div>
<div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1px; background: rgba(255,255,255,.12); margin-top: 20px">
<div style="background: #1F2124; padding: 18px 18px 18px 0"><div style="font: 800 40px/1 'Barlow Condensed', sans-serif"><?php sh_e( 'parametry_08' ); ?></div><div style="font-size: 14px; color: #B9BCC1; margin-top: 6px"><?php sh_e( 'parametry_09' ); ?></div></div>
<div style="background: #1F2124; padding: 18px"><div style="font: 800 40px/1 'Barlow Condensed', sans-serif"><?php sh_e( 'parametry_10' ); ?></div><div style="font-size: 14px; color: #B9BCC1; margin-top: 6px"><?php sh_e( 'parametry_11' ); ?></div></div>
<div style="background: #1F2124; padding: 18px 18px 18px 0"><div style="font: 800 40px/1 'Barlow Condensed', sans-serif"><?php sh_e( 'parametry_12' ); ?></div><div style="font-size: 14px; color: #B9BCC1; margin-top: 6px"><?php sh_e( 'parametry_13' ); ?></div></div>
<div style="background: #1F2124; padding: 18px"><div style="font: 800 40px/1 'Barlow Condensed', sans-serif"><?php sh_e( 'parametry_14' ); ?></div><div style="font-size: 14px; color: #B9BCC1; margin-top: 6px"><?php sh_e( 'parametry_15' ); ?></div></div>
</div>
<p style="font-size: 14px; line-height: 1.55; color: #B9BCC1; margin: 20px 0 0"><?php sh_e( 'parametry_16' ); ?></p>
</div>
</div>
</div>
</section>
<!-- CO ZAPLANOWAĆ -->
<section style="background: #FFFFFF; padding: 100px 0 110px">
<div style="max-width: 1320px; margin: 0 auto; padding: 0 32px">
<div style="display: flex; flex-wrap: wrap; gap: 20px 60px; align-items: flex-end; justify-content: space-between">
<div style="flex: 1 1 520px; min-width: 0">
<div style="font: 600 13px 'Barlow', sans-serif; letter-spacing: .16em; text-transform: uppercase; color: #6B5B00"><?php sh_e( 'co_zaplanowac_01' ); ?></div>
<h2 style="font: 800 clamp(36px, 3.8vw, 54px)/0.98 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 14px 0 0"><?php sh_e( 'co_zaplanowac_02' ); ?></h2>
</div>
<p style="flex: 1 1 340px; max-width: 430px; font-size: 17px; line-height: 1.6; color: #4A4D52; margin: 0"><?php sh_e( 'co_zaplanowac_03' ); ?></p>
</div>
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(340px, 100%), 1fr)); gap: 20px; margin-top: 48px">
<div class="dcard"><span class="ic"><svg aria-hidden="true" fill="none" height="26" stroke="#1F2124" stroke-width="1.7" viewBox="0 0 24 24" width="26"><path d="M3 21V9l9-6 9 6v12"></path><path d="M7 21v-8h10v8"></path><path d="M12 3v6"></path></svg></span><h3><?php sh_e( 'co_zaplanowac_04' ); ?></h3><p><?php sh_e( 'co_zaplanowac_05' ); ?></p></div>
<div class="dcard"><span class="ic"><svg aria-hidden="true" fill="none" height="26" stroke="#1F2124" stroke-width="1.7" viewBox="0 0 24 24" width="26"><path d="M12 3v18M8 7l4-4 4 4M8 17l4 4 4-4"></path></svg></span><h3><?php sh_e( 'co_zaplanowac_06' ); ?></h3><p><?php sh_e( 'co_zaplanowac_07' ); ?></p></div>
<div class="dcard"><span class="ic"><svg aria-hidden="true" fill="none" height="26" stroke="#1F2124" stroke-width="1.7" viewBox="0 0 24 24" width="26"><rect height="16" width="16" x="4" y="5"></rect><path d="M4 10h16M4 15h16"></path></svg></span><h3><?php sh_e( 'co_zaplanowac_08' ); ?></h3><p><?php sh_e( 'co_zaplanowac_09' ); ?></p></div>
<div class="dcard"><span class="ic"><svg aria-hidden="true" fill="none" height="26" stroke="#1F2124" stroke-width="1.7" viewBox="0 0 24 24" width="26"><path d="M2 18l10-5 10 5-10 5z"></path><path d="M2 13l10-5 10 5"></path></svg></span><h3><?php sh_e( 'co_zaplanowac_10' ); ?></h3><p><?php sh_e( 'co_zaplanowac_11' ); ?></p></div>
<div class="dcard"><span class="ic"><svg aria-hidden="true" fill="none" height="26" stroke="#1F2124" stroke-width="1.7" viewBox="0 0 24 24" width="26"><rect height="18" width="18" x="3" y="3"></rect><path d="M3 12h18M12 12v9"></path></svg></span><h3><?php sh_e( 'co_zaplanowac_12' ); ?></h3><p><?php sh_e( 'co_zaplanowac_13' ); ?></p></div>
<div class="dcard"><span class="ic"><svg aria-hidden="true" fill="none" height="26" stroke="#1F2124" stroke-width="1.7" viewBox="0 0 24 24" width="26"><circle cx="12" cy="12" r="4"></circle><path d="M12 2v3M12 19v3M2 12h3M19 12h3M5 5l2 2M17 17l2 2M5 19l2-2M17 7l2-2"></path></svg></span><h3><?php sh_e( 'co_zaplanowac_14' ); ?></h3><p><?php sh_e( 'co_zaplanowac_15' ); ?></p></div>
</div>
</div>
</section>
<!-- GOTOWE WARIANTY -->
<section style="background: #F3F3F1; padding: 100px 0">
<div style="max-width: 1320px; margin: 0 auto; padding: 0 32px">
<div style="font: 600 13px 'Barlow', sans-serif; letter-spacing: .16em; text-transform: uppercase; color: #6B5B00"><?php sh_e( 'gotowe_warianty_01' ); ?></div>
<h2 style="font: 800 clamp(36px, 3.8vw, 54px)/0.98 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 14px 0 0"><?php sh_e( 'gotowe_warianty_02' ); ?></h2>
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(380px, 100%), 1fr)); gap: 20px; margin-top: 44px">
<a class="card cut" href="<?php echo esc_url( sh_url( '/konfigurator/#wariant-3' ) ); ?>" style="background: #FFFFFF; text-decoration: none; color: #1F2124; display: flex; flex-wrap: wrap">
<div style="flex: 1 1 200px; min-height: 240px; overflow: hidden"><img alt="<?php echo esc_attr( sh_pole( 'gotowe_warianty_04' ) ); ?>" src="<?php echo esc_url( sh_obraz( 'gotowe_warianty_03' ) ); ?>" style="width: 100%; height: 100%; object-fit: cover; display: block"/></div>
<div style="flex: 1 1 220px; padding: 28px 26px; display: flex; flex-direction: column; justify-content: space-between; gap: 20px">
<div><h3 style="font: 800 28px/1 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 0"><?php sh_e( 'gotowe_warianty_05' ); ?></h3>
<ul class="spec"><li><span><?php sh_e( 'gotowe_warianty_06' ); ?></span><b><?php sh_e( 'gotowe_warianty_07' ); ?></b></li><li><span><?php sh_e( 'gotowe_warianty_08' ); ?></span><b><?php sh_e( 'gotowe_warianty_09' ); ?></b></li><li><span><?php sh_e( 'gotowe_warianty_10' ); ?></span><b><?php sh_e( 'gotowe_warianty_11' ); ?></b></li><li><span><?php sh_e( 'gotowe_warianty_12' ); ?></span><b><?php sh_e( 'gotowe_warianty_13' ); ?></b></li><li><span><?php sh_e( 'gotowe_warianty_14' ); ?></span><b><?php sh_e( 'gotowe_warianty_15' ); ?></b></li></ul></div>
<span class="lnk" style="align-self: flex-start; font-size: 15px"><?php sh_e( 'gotowe_warianty_16' ); ?></span>
</div>
</a>
<a class="card cut" href="<?php echo esc_url( sh_url( '/konfigurator/#wariant-1' ) ); ?>" style="background: #FFFFFF; text-decoration: none; color: #1F2124; display: flex; flex-wrap: wrap">
<div style="flex: 1 1 200px; min-height: 240px; overflow: hidden"><img alt="<?php echo esc_attr( sh_pole( 'gotowe_warianty_18' ) ); ?>" src="<?php echo esc_url( sh_obraz( 'gotowe_warianty_17' ) ); ?>" style="width: 100%; height: 100%; object-fit: cover; display: block"/></div>
<div style="flex: 1 1 220px; padding: 28px 26px; display: flex; flex-direction: column; justify-content: space-between; gap: 20px">
<div><h3 style="font: 800 28px/1 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 0"><?php sh_e( 'gotowe_warianty_19' ); ?></h3>
<ul class="spec"><li><span><?php sh_e( 'gotowe_warianty_20' ); ?></span><b><?php sh_e( 'gotowe_warianty_21' ); ?></b></li><li><span><?php sh_e( 'gotowe_warianty_22' ); ?></span><b><?php sh_e( 'gotowe_warianty_23' ); ?></b></li><li><span><?php sh_e( 'gotowe_warianty_24' ); ?></span><b><?php sh_e( 'gotowe_warianty_25' ); ?></b></li><li><span><?php sh_e( 'gotowe_warianty_26' ); ?></span><b><?php sh_e( 'gotowe_warianty_27' ); ?></b></li><li><span><?php sh_e( 'gotowe_warianty_28' ); ?></span><b><?php sh_e( 'gotowe_warianty_29' ); ?></b></li></ul></div>
<span class="lnk" style="align-self: flex-start; font-size: 15px"><?php sh_e( 'gotowe_warianty_30' ); ?></span>
</div>
</a>
</div>
</div>
</section>
<!-- REALIZACJE -->
<section id="realizacje" style="background: #FFFFFF; padding: 100px 0">
<div style="max-width: 1320px; margin: 0 auto; padding: 0 32px">
<div style="display: flex; flex-wrap: wrap; gap: 24px; align-items: flex-end; justify-content: space-between">
<div>
<div style="font: 600 13px 'Barlow', sans-serif; letter-spacing: .16em; text-transform: uppercase; color: #6B5B00"><?php sh_e( 'realizacje_01' ); ?></div>
<h2 style="font: 800 clamp(36px, 3.8vw, 54px)/0.98 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 14px 0 0"><?php sh_e( 'realizacje_02' ); ?></h2>
</div>
<a class="lnk" href="<?php echo esc_url( sh_url( '/realizacje/#magazynowe' ) ); ?>" style="font-size: 16px"><?php sh_e( 'realizacje_03' ); ?></a>
</div>
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(340px, 100%), 1fr)); gap: 20px; margin-top: 44px">
<a class="proj" href="<?php echo esc_url( sh_url( '/realizacje/fimm-logistick/' ) ); ?>" style="position: relative; overflow: hidden; min-height: 380px; display: block; color: #FFFFFF; text-decoration: none; background: #1F2124">
<img alt="<?php echo esc_attr( sh_pole( 'realizacje_05' ) ); ?>" src="<?php echo esc_url( sh_obraz( 'realizacje_04' ) ); ?>" style="position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover"/>
<div style="position: absolute; left: 0; right: 0; bottom: 0; padding: 80px 24px 22px; background: linear-gradient(transparent, rgba(16,17,19,.85))"><h3 style="font: 800 28px/1 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 0"><?php sh_e( 'realizacje_06' ); ?></h3><p style="margin: 6px 0 0; font-size: 15px; color: #D9DBDE"><?php sh_e( 'realizacje_07' ); ?></p></div>
</a>
<a class="proj" href="<?php echo esc_url( sh_url( '/realizacje/tiross-sekocin-stary/' ) ); ?>" style="position: relative; overflow: hidden; min-height: 380px; display: block; color: #FFFFFF; text-decoration: none; background: #1F2124">
<img alt="<?php echo esc_attr( sh_pole( 'realizacje_09' ) ); ?>" src="<?php echo esc_url( sh_obraz( 'realizacje_08' ) ); ?>" style="position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover"/>
<div style="position: absolute; left: 0; right: 0; bottom: 0; padding: 80px 24px 22px; background: linear-gradient(transparent, rgba(16,17,19,.85))"><h3 style="font: 800 28px/1 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 0"><?php sh_e( 'realizacje_10' ); ?></h3><p style="margin: 6px 0 0; font-size: 15px; color: #D9DBDE"><?php sh_e( 'realizacje_11' ); ?></p></div>
</a>
<a class="proj" href="<?php echo esc_url( sh_url( '/realizacje/gorscy-transport/' ) ); ?>" style="position: relative; overflow: hidden; min-height: 380px; display: block; color: #FFFFFF; text-decoration: none; background: #1F2124">
<img alt="<?php echo esc_attr( sh_pole( 'realizacje_13' ) ); ?>" src="<?php echo esc_url( sh_obraz( 'realizacje_12' ) ); ?>" style="position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover"/>
<div style="position: absolute; left: 0; right: 0; bottom: 0; padding: 80px 24px 22px; background: linear-gradient(transparent, rgba(16,17,19,.85))"><h3 style="font: 800 28px/1 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 0"><?php sh_e( 'realizacje_14' ); ?></h3><p style="margin: 6px 0 0; font-size: 15px; color: #D9DBDE"><?php sh_e( 'realizacje_15' ); ?></p></div>
</a>
</div>
</div>
</section>
<!-- FAQ -->
<section style="background: #F3F3F1; padding: 100px 0">
<div style="max-width: 1320px; margin: 0 auto; padding: 0 32px; display: flex; flex-wrap: wrap; gap: 40px 72px">
<div style="flex: 1 1 340px; min-width: 0">
<div style="font: 600 13px 'Barlow', sans-serif; letter-spacing: .16em; text-transform: uppercase; color: #6B5B00"><?php sh_e( 'faq_01' ); ?></div>
<h2 style="font: 800 clamp(36px, 3.8vw, 54px)/0.98 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 14px 0 0"><?php sh_e( 'faq_02' ); ?></h2>
<p style="font-size: 17px; line-height: 1.6; color: #4A4D52; margin: 18px 0 0; max-width: 360px"><?php sh_e( 'faq_03' ); ?> <a href="<?php echo esc_attr( sh_tel_href() ); ?>" style="color: #1F2124; font-weight: 600; white-space: nowrap"><?php echo esc_html( antispambot( sh_dane( 'telefon' ) ) ); ?></a></p>
</div>
<div style="flex: 1.6 1 560px; min-width: 0; display: flex; flex-direction: column; gap: 10px">
<details class="faq" open=""><summary><?php sh_e( 'faq_04' ); ?></summary><p><?php sh_e( 'faq_05' ); ?></p></details>
<details class="faq"><summary><?php sh_e( 'faq_06' ); ?></summary><p><?php sh_e( 'faq_07' ); ?></p></details>
<details class="faq"><summary><?php sh_e( 'faq_08' ); ?></summary><p><?php sh_e( 'faq_09' ); ?></p></details>
<details class="faq"><summary><?php sh_e( 'faq_10' ); ?></summary><p><?php sh_e( 'faq_11' ); ?></p></details>
<details class="faq"><summary><?php sh_e( 'faq_12' ); ?></summary><p><?php sh_e( 'faq_13' ); ?></p></details>
</div>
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
<a class="btn-d" href="<?php echo esc_url( sh_url( '/konfigurator/#magazyn' ) ); ?>" style="padding: 19px 30px; font: 700 16px 'Barlow', sans-serif; display: inline-flex; gap: 10px; align-items: center"><?php sh_e( 'cta_konfigurator_03' ); ?> <svg aria-hidden="true" fill="none" height="16" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" width="16"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></a>
</div>
</section>
<!-- KONTAKT -->
<section style="background: #1A1C1E; color: #FFFFFF; position: relative; overflow: hidden">
<img alt="" aria-hidden="true" src="<?php echo esc_url( SH_URI . '/assets/img/budowa-obudowa.jpg' ); ?>" style="position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; opacity: .14"/>
<div style="max-width: 1320px; margin: 0 auto; padding: 110px 32px; display: flex; flex-wrap: wrap; gap: 56px; position: relative">
<div style="flex: 1 1 440px; min-width: 0">
<div style="font: 600 13px 'Barlow', sans-serif; letter-spacing: .16em; text-transform: uppercase; color: #FFDA00; display: flex; gap: 12px; align-items: center"><?php sh_e( 'kontakt_01' ); ?></div>
<h2 style="font: 800 clamp(44px, 5vw, 72px)/0.95 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 16px 0 0"><?php sh_e( 'kontakt_02' ); ?></h2>
<p style="font-size: 17px; line-height: 1.65; color: #C9CCD0; margin: 22px 0 0; max-width: 470px"><?php sh_e( 'kontakt_03' ); ?></p>
<a href="<?php echo esc_attr( sh_tel_href() ); ?>" style="display: block; margin-top: 40px; font: 800 48px/1 'Barlow Condensed', sans-serif; color: #FFDA00; text-decoration: none"><?php echo esc_html( antispambot( sh_dane( 'telefon' ) ) ); ?></a>
<a href="mailto:<?php echo esc_attr( antispambot( sh_dane( 'email' ) ) ); ?>" style="display: block; margin-top: 10px; font: 600 20px 'Barlow', sans-serif; color: #FFFFFF; text-decoration: none"><?php echo esc_html( antispambot( sh_dane( 'email' ) ) ); ?></a>
<div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 24px; margin-top: 40px; padding-top: 32px; border-top: 1px solid rgba(255,255,255,.14); font-size: 15px; line-height: 1.6; color: #B9BCC1">
<div><?php sh_e( 'kontakt_04' ); ?></div>
<div><?php sh_e( 'kontakt_05' ); ?></div>
</div>
<?php sh_handlowcy_blok(); ?>
</div>
<form class="cut" style="flex: 1 1 520px; min-width: 0; background: #FFFFFF; color: #1F2124; padding: 40px">
<h3 style="font: 800 30px 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 0"><?php sh_e( 'kontakt_06' ); ?></h3>
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-top: 24px">
<div><label class="lbl" for="f-im"><?php sh_e( 'kontakt_07' ); ?></label><input class="fld" id="f-im" type="text"/></div>
<div><label class="lbl" for="f-tel"><?php sh_e( 'kontakt_08' ); ?></label><input class="fld" id="f-tel" type="tel"/></div>
<div><label class="lbl" for="f-em"><?php sh_e( 'kontakt_09' ); ?></label><input class="fld" id="f-em" type="email"/></div>
<div><label class="lbl" for="f-typ"><?php sh_e( 'kontakt_10' ); ?></label><select class="fld" id="f-typ"><option>Wybierz</option><option>Magazynowa</option><option>Produkcyjna</option><option>Usługowa</option><option>Komercyjna</option><option>Rolnicza</option><option>Inna</option></select></div>
</div>
<div style="margin-top: 16px"><label class="lbl" for="f-msg"><?php sh_e( 'kontakt_11' ); ?></label><textarea class="fld" id="f-msg" placeholder="Planuję halę o powierzchni ok. ... m², lokalizacja: ..." rows="4" style="height: 120px; padding: 12px 14px; resize: vertical"></textarea></div>
<label style="display: flex; gap: 10px; align-items: flex-start; margin-top: 16px; font-size: 13px; line-height: 1.5; color: #55595E"><input style="margin-top: 3px; accent-color: #1F2124" type="checkbox"/><span><?php sh_e( 'kontakt_12' ); ?> <a href="<?php echo esc_url( sh_url( '/polityka-prywatnosci/' ) ); ?>" rel="noopener" target="_blank"><?php sh_e( 'kontakt_13' ); ?></a><?php sh_e( 'kontakt_14' ); ?></span></label>
<button class="btn-y" style="margin-top: 22px; border: 0; cursor: pointer; width: 100%; height: 58px; font: 700 16px 'Barlow', sans-serif; display: flex; gap: 10px; align-items: center; justify-content: center" type="submit"><?php sh_e( 'kontakt_15' ); ?> <svg aria-hidden="true" fill="none" height="18" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" width="18"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></button>
</form>
</div>
</section>
