<?php
/**
 * Szablon strony „kontakt” wygenerowany z podglądu HTML (kontakt.html) przez narzedzia/html-na-szablon.py.
 * Teksty i zdjęcia: tresci/kontakt.php (domyślne) albo panel, ramka „Treści strony” przy edycji strony.
 */
defined( 'ABSPATH' ) || exit;
?>
<!-- HERO PODSTRONY -->
<section class="bp" style="color: #FFFFFF; position: relative; overflow: hidden; padding-top: 69px">
<div style="max-width: 1320px; margin: 0 auto; padding: 44px 32px 64px">
<nav aria-label="Ścieżka" style="display: flex; gap: 10px; align-items: center; font-size: 14px; color: #A9ACB1"><a href="<?php echo esc_url( sh_url( '/' ) ); ?>" style="color: #D9DBDE; text-decoration: none"><?php sh_e( 'hero_podstrony_01' ); ?></a><span aria-hidden="true"><?php sh_e( 'hero_podstrony_02' ); ?></span><span style="color: #FFDA00"><?php sh_e( 'hero_podstrony_03' ); ?></span></nav>
<div style="display: flex; flex-wrap: wrap; gap: 20px 60px; align-items: flex-end; justify-content: space-between; margin-top: 20px">
<h1 style="flex: 1 1 520px; font: 800 clamp(44px, 4.6vw, 68px)/0.96 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 0"><?php sh_e( 'hero_podstrony_04' ); ?></h1>
<p style="flex: 1 1 340px; max-width: 440px; font-size: 17px; line-height: 1.6; color: #C9CCD0; margin: 0"><?php sh_e( 'hero_podstrony_05' ); ?></p>
</div>
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(250px, 100%), 1fr)); gap: 1px; background: rgba(255,255,255,.12); border: 1px solid rgba(255,255,255,.12); margin-top: 44px">
<a class="ccard" href="<?php echo esc_attr( sh_tel_href() ); ?>"><span class="cic"><svg aria-hidden="true" fill="none" height="22" stroke="#1A1C1E" stroke-width="2" viewBox="0 0 24 24" width="22"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"></path></svg></span><span class="clbl"><?php sh_e( 'hero_podstrony_06' ); ?></span><strong><?php echo esc_html( antispambot( sh_dane( 'telefon' ) ) ); ?></strong></a>
<a class="ccard" href="mailto:<?php echo esc_attr( antispambot( sh_dane( 'email' ) ) ); ?>"><span class="cic"><svg aria-hidden="true" fill="none" height="22" stroke="#1A1C1E" stroke-width="2" viewBox="0 0 24 24" width="22"><rect height="16" rx="1" width="20" x="2" y="4"></rect><path d="m22 6-10 7L2 6"></path></svg></span><span class="clbl"><?php sh_e( 'hero_podstrony_07' ); ?></span><strong style="text-transform: none"><?php echo esc_html( antispambot( sh_dane( 'email' ) ) ); ?></strong></a>
<a class="ccard" href="https://www.google.com/maps/search/?api=1&amp;query=Solid+Hale+M%C5%82ochowska+88+Rozalin" rel="noopener" target="_blank"><span class="cic"><svg aria-hidden="true" fill="none" height="22" stroke="#1A1C1E" stroke-width="2" viewBox="0 0 24 24" width="22"><path d="M12 22s7-6.2 7-12a7 7 0 0 0-14 0c0 5.8 7 12 7 12z"></path><circle cx="12" cy="10" r="2.5"></circle></svg></span><span class="clbl"><?php sh_e( 'hero_podstrony_08' ); ?></span><strong><?php sh_e( 'hero_podstrony_09' ); ?></strong></a>
<div class="ccard"><span class="cic"><svg aria-hidden="true" fill="none" height="22" stroke="#1A1C1E" stroke-width="2" viewBox="0 0 24 24" width="22"><circle cx="12" cy="12" r="9"></circle><path d="M12 7v5l3 2"></path></svg></span><span class="clbl"><?php sh_e( 'hero_podstrony_10' ); ?></span><strong><?php sh_e( 'hero_podstrony_11' ); ?></strong></div>
</div>
</div>
</section>
<!-- FORMULARZ -->
<section style="background: #F3F3F1; padding: 100px 0">
<div style="max-width: 1320px; margin: 0 auto; padding: 0 32px; display: flex; flex-wrap: wrap; gap: 24px; align-items: flex-start">
<form class="cut" style="flex: 1.5 1 560px; min-width: 0; background: #FFFFFF; padding: 40px">
<h2 style="font: 800 clamp(32px, 3.2vw, 44px)/1 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 0"><?php sh_e( 'formularz_01' ); ?></h2>
<p style="font-size: 16px; line-height: 1.55; color: #55595E; margin: 10px 0 0"><?php sh_e( 'formularz_02' ); ?></p>
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-top: 28px">
<div><label class="lbl" for="c-im"><?php sh_e( 'formularz_03' ); ?></label><input autocomplete="name" class="fld" id="c-im" type="text"/></div>
<div><label class="lbl" for="c-fi"><?php sh_e( 'formularz_04' ); ?></label><input autocomplete="organization" class="fld" id="c-fi" type="text"/></div>
<div><label class="lbl" for="c-tel"><?php sh_e( 'formularz_05' ); ?></label><input autocomplete="tel" class="fld" id="c-tel" type="tel"/></div>
<div><label class="lbl" for="c-em"><?php sh_e( 'formularz_06' ); ?></label><input autocomplete="email" class="fld" id="c-em" type="email"/></div>
<div><label class="lbl" for="c-typ"><?php sh_e( 'formularz_07' ); ?></label><select class="fld" id="c-typ"><option>Wybierz</option><option>Magazynowa</option><option>Produkcyjna</option><option>Usługowa</option><option>Komercyjna</option><option>Rolnicza</option><option>Inna</option></select></div>
<div><label class="lbl" for="c-pw"><?php sh_e( 'formularz_08' ); ?></label><input class="fld" id="c-pw" placeholder="np. 600 m²" type="text"/></div>
<div><label class="lbl" for="c-kod"><?php sh_e( 'formularz_09' ); ?></label><input class="fld" id="c-kod" inputmode="numeric" placeholder="np. 05-500" type="text"/></div>
<div><label class="lbl" for="c-term"><?php sh_e( 'formularz_10' ); ?></label><select class="fld" id="c-term"><option>Wybierz</option><option>W ciągu 6 miesięcy</option><option>Za 6-12 miesięcy</option><option>Później</option></select></div>
</div>
<div style="margin-top: 16px"><label class="lbl" for="c-msg"><?php sh_e( 'formularz_11' ); ?></label><textarea class="fld" id="c-msg" placeholder="Opisz, do czego ma służyć hala, ile bram potrzebujesz, czy ma mieć część biurową." rows="5" style="height: 140px; padding: 12px 14px; resize: vertical"></textarea></div>
<label style="display: flex; gap: 10px; align-items: flex-start; margin-top: 16px; font-size: 13px; line-height: 1.5; color: #55595E"><input style="margin-top: 3px; accent-color: #1F2124" type="checkbox"/><span><?php sh_e( 'formularz_12' ); ?> <a href="<?php echo esc_url( sh_url( '/polityka-prywatnosci/' ) ); ?>" rel="noopener" target="_blank"><?php sh_e( 'formularz_13' ); ?></a><?php sh_e( 'formularz_14' ); ?></span></label>
<button class="btn-y" style="margin-top: 24px; border: 0; cursor: pointer; padding: 0 32px; height: 58px; font: 700 16px 'Barlow', sans-serif; display: inline-flex; gap: 10px; align-items: center" type="button"><?php sh_e( 'formularz_15' ); ?> <svg aria-hidden="true" fill="none" height="18" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" width="18"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></button>
</form>
<aside style="flex: 1 1 380px; min-width: 0; display: flex; flex-direction: column; gap: 20px">
<div style="background: #FFFFFF; padding: 32px 30px"><?php sh_handlowcy_blok( true, 'margin: 0; padding: 0; border: 0' ); ?></div>
<div style="background: #1F2124; color: #FFFFFF; padding: 32px 30px">
<div style="font: 600 12px 'Barlow', sans-serif; letter-spacing: .14em; text-transform: uppercase; color: #FFDA00"><?php sh_e( 'formularz_16' ); ?></div>
<h3 style="font: 800 26px/1.05 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 10px 0 0"><?php sh_e( 'formularz_17' ); ?></h3>
<ul class="chk sm dk" style="margin-top: 18px">
<li><?php sh_e( 'formularz_18' ); ?></li>
<li><?php sh_e( 'formularz_19' ); ?></li>
<li><?php sh_e( 'formularz_20' ); ?></li>
<li><?php sh_e( 'formularz_21' ); ?></li>
<li><?php sh_e( 'formularz_22' ); ?></li>
</ul>
</div>
<a class="cut-s cfg" href="<?php echo esc_url( sh_url( '/konfigurator/' ) ); ?>" style="background: #FFDA00; color: #1A1C1E; text-decoration: none; padding: 30px 30px 28px; display: flex; flex-direction: column; gap: 14px">
<div style="font: 800 26px/1.05 'Barlow Condensed', sans-serif; text-transform: uppercase"><?php sh_e( 'formularz_23' ); ?></div>
<p style="margin: 0; font-size: 15px; line-height: 1.55; color: #2E2A12"><?php sh_e( 'formularz_24' ); ?></p>
<span style="align-self: flex-start; display: inline-flex; gap: 10px; align-items: center; font: 700 15px 'Barlow', sans-serif; border-bottom: 2px solid #1A1C1E; padding-bottom: 3px"><?php sh_e( 'formularz_25' ); ?> <svg aria-hidden="true" fill="none" height="16" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" width="16"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></span>
</a>
</aside>
</div>
</section>
<!-- DOJAZD I DANE -->
<section style="background: #FFFFFF; padding: 100px 0 110px">
<div style="max-width: 1320px; margin: 0 auto; padding: 0 32px; display: flex; flex-wrap: wrap; gap: 24px; align-items: stretch">
<a class="bp cut mapc" href="https://www.google.com/maps/search/?api=1&amp;query=Solid+Hale+M%C5%82ochowska+88+Rozalin" rel="noopener" style="flex: 1.5 1 560px; min-width: 0; min-height: 420px; position: relative; overflow: hidden; display: block; color: #FFFFFF; text-decoration: none" target="_blank">
<svg aria-hidden="true" preserveaspectratio="xMidYMid slice" style="position: absolute; inset: 0; width: 100%; height: 100%" viewBox="0 0 800 420">
<path d="M-20 300 C 160 270, 300 240, 420 220 S 700 170, 840 120" fill="none" stroke="rgba(255,255,255,.22)" stroke-width="14"></path>
<path d="M-20 300 C 160 270, 300 240, 420 220 S 700 170, 840 120" fill="none" stroke="#1A1C1E" stroke-width="10"></path>
<path d="M-20 300 C 160 270, 300 240, 420 220 S 700 170, 840 120" fill="none" stroke="rgba(255,255,255,.35)" stroke-dasharray="10 10" stroke-width="1"></path>
<path d="M330 -20 C 360 100, 400 160, 420 220 S 470 360, 500 440" fill="none" stroke="rgba(255,255,255,.16)" stroke-width="8"></path>
<path d="M120 -20 L 230 440 M 620 -20 L 560 440 M -20 120 L 820 40" fill="none" stroke="rgba(255,255,255,.08)" stroke-width="4"></path>
<rect fill="none" height="40" stroke="rgba(255,255,255,.3)" stroke-width="1.5" transform="rotate(-12 415 170)" width="70" x="380" y="150"></rect>
<rect fill="none" height="30" stroke="rgba(255,255,255,.2)" stroke-width="1.5" transform="rotate(-12 486 247)" width="52" x="460" y="232"></rect>
<circle class="pulse" cx="420" cy="200" fill="#FFDA00" fill-opacity=".18" r="34"></circle>
<path d="M420 206 c0 0 -26 -24 -26 -44 a26 26 0 0 1 52 0 c0 20 -26 44 -26 44z" fill="#FFDA00" stroke="#1A1C1E" stroke-width="2"></path>
<circle cx="420" cy="162" fill="#1A1C1E" r="9"></circle>
</svg>
<div style="position: absolute; left: 0; bottom: 0; background: #1A1C1E; padding: 22px 26px; display: flex; flex-wrap: wrap; gap: 14px 28px; align-items: center">
<div><div style="font: 800 22px 'Barlow Condensed', sans-serif; text-transform: uppercase"><?php sh_e( 'dojazd_i_dane_01' ); ?></div><div style="font-size: 14px; color: #B9BCC1; margin-top: 2px"><?php sh_e( 'dojazd_i_dane_02' ); ?></div></div>
<span style="display: inline-flex; gap: 8px; align-items: center; font: 700 14px 'Barlow', sans-serif; color: #FFDA00"><?php sh_e( 'dojazd_i_dane_03' ); ?> <svg aria-hidden="true" fill="none" height="15" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" width="15"><path d="M7 17 17 7M9 7h8v8"></path></svg></span>
</div>
</a>
<div style="flex: 1 1 380px; min-width: 0; display: flex; flex-direction: column; gap: 20px">
<div style="background: #F3F3F1; padding: 30px 30px 26px">
<div class="lbl"><?php sh_e( 'dojazd_i_dane_04' ); ?></div>
<div style="font: 800 24px 'Barlow Condensed', sans-serif; text-transform: uppercase; margin-top: 8px"><?php sh_e( 'dojazd_i_dane_05' ); ?></div>
<ul class="spec" style="margin-top: 12px"><li><span><?php sh_e( 'dojazd_i_dane_06' ); ?></span><b><?php sh_e( 'dojazd_i_dane_07' ); ?></b></li><li><span><?php sh_e( 'dojazd_i_dane_08' ); ?></span><b><?php sh_e( 'dojazd_i_dane_09' ); ?></b></li><li><span><?php sh_e( 'dojazd_i_dane_10' ); ?></span><b><?php sh_e( 'dojazd_i_dane_11' ); ?></b></li><li><span><?php sh_e( 'dojazd_i_dane_12' ); ?></span><b><?php sh_e( 'dojazd_i_dane_13' ); ?></b></li></ul>
</div>
<div style="background: #F3F3F1; padding: 30px 30px 26px">
<div class="lbl"><?php sh_e( 'dojazd_i_dane_14' ); ?></div>
<div style="display: flex; flex-wrap: wrap; gap: 10px; margin-top: 14px">
<a class="kvar" href="https://www.facebook.com/SolidHaleStalowe/" rel="noopener" style="text-decoration: none; border: 1.5px solid #1F2124; padding: 11px 16px; font: 600 14px 'Barlow', sans-serif; display: inline-flex; gap: 8px; align-items: center" target="_blank"><svg aria-hidden="true" fill="currentColor" height="16" viewBox="0 0 24 24" width="16"><path d="M9.101 23.691v-7.98H6.627v-3.667h2.474v-1.58c0-4.085 1.848-5.978 5.858-5.978.401 0 .955.042 1.468.103a8.68 8.68 0 0 1 1.141.195v3.325a8.623 8.623 0 0 0-.653-.036 26.805 26.805 0 0 0-.733-.009c-.707 0-1.259.096-1.675.309a1.686 1.686 0 0 0-.679.622c-.258.42-.374.995-.374 1.752v1.297h3.919l-.386 2.103-.287 1.564h-3.246v8.245C19.396 23.238 24 18.179 24 12.044c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.628 3.874 10.35 9.101 11.647Z"></path></svg><?php sh_e( 'dojazd_i_dane_15' ); ?></a>
<a class="kvar" href="https://www.instagram.com/solid_hale/" rel="noopener" style="text-decoration: none; border: 1.5px solid #1F2124; padding: 11px 16px; font: 600 14px 'Barlow', sans-serif; display: inline-flex; gap: 8px; align-items: center" target="_blank"><svg aria-hidden="true" fill="currentColor" height="16" viewBox="0 0 24 24" width="16"><path d="M7.0301.084c-1.2768.0602-2.1487.264-2.911.5634-.7888.3075-1.4575.72-2.1228 1.3877-.6652.6677-1.075 1.3368-1.3802 2.127-.2954.7638-.4956 1.6365-.552 2.914-.0564 1.2775-.0689 1.6882-.0626 4.947.0062 3.2586.0206 3.6671.0825 4.9473.061 1.2765.264 2.1482.5635 2.9107.308.7889.72 1.4573 1.388 2.1228.6679.6655 1.3365 1.0743 2.1285 1.38.7632.295 1.6361.4961 2.9134.552 1.2773.056 1.6884.069 4.9462.0627 3.2578-.0062 3.668-.0207 4.9478-.0814 1.28-.0607 2.147-.2652 2.9098-.5633.7889-.3086 1.4578-.72 2.1228-1.3881.665-.6682 1.0745-1.3378 1.3795-2.1284.2957-.7632.4966-1.636.552-2.9124.056-1.2809.0692-1.6898.063-4.948-.0063-3.2583-.021-3.6668-.0817-4.9465-.0607-1.2797-.264-2.1487-.5633-2.9117-.3084-.7889-.72-1.4568-1.3876-2.1228C21.2982 1.33 20.628.9208 19.8378.6165 19.074.321 18.2017.1197 16.9244.0645 15.6471.0093 15.236-.005 11.977.0014 8.718.0076 8.31.0215 7.0301.0839m.1402 21.6932c-1.17-.0509-1.8053-.2453-2.2287-.408-.5606-.216-.96-.4771-1.3819-.895-.422-.4178-.6811-.8186-.9-1.378-.1644-.4234-.3624-1.058-.4171-2.228-.0595-1.2645-.072-1.6442-.079-4.848-.007-3.2037.0053-3.583.0607-4.848.05-1.169.2456-1.805.408-2.2282.216-.5613.4762-.96.895-1.3816.4188-.4217.8184-.6814 1.3783-.9003.423-.1651 1.0575-.3614 2.227-.4171 1.2655-.06 1.6447-.072 4.848-.079 3.2033-.007 3.5835.005 4.8495.0608 1.169.0508 1.8053.2445 2.228.408.5608.216.96.4754 1.3816.895.4217.4194.6816.8176.9005 1.3787.1653.4217.3617 1.056.4169 2.2263.0602 1.2655.0739 1.645.0796 4.848.0058 3.203-.0055 3.5834-.061 4.848-.051 1.17-.245 1.8055-.408 2.2294-.216.5604-.4763.96-.8954 1.3814-.419.4215-.8181.6811-1.3783.9-.4224.1649-1.0577.3617-2.2262.4174-1.2656.0595-1.6448.072-4.8493.079-3.2045.007-3.5825-.006-4.848-.0608M16.953 5.5864A1.44 1.44 0 1 0 18.39 4.144a1.44 1.44 0 0 0-1.437 1.4424M5.8385 12.012c.0067 3.4032 2.7706 6.1557 6.173 6.1493 3.4026-.0065 6.157-2.7701 6.1506-6.1733-.0065-3.4032-2.771-6.1565-6.174-6.1498-3.403.0067-6.156 2.771-6.1496 6.1738M8 12.0077a4 4 0 1 1 4.008 3.9921A3.9996 3.9996 0 0 1 8 12.0077"></path></svg><?php sh_e( 'dojazd_i_dane_16' ); ?></a>
<a class="kvar" href="https://www.google.com/maps/search/?api=1&amp;query=Solid+Hale+M%C5%82ochowska+88+Rozalin" rel="noopener" style="text-decoration: none; border: 1.5px solid #1F2124; padding: 11px 16px; font: 600 14px 'Barlow', sans-serif" target="_blank"><?php sh_e( 'dojazd_i_dane_17' ); ?></a>
</div>
</div>
</div>
</div>
</section>
