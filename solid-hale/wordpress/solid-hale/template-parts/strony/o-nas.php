<?php
/**
 * Szablon strony „o-nas” wygenerowany z podglądu HTML (o-nas.html) przez narzedzia/html-na-szablon.py.
 * Teksty i zdjęcia: tresci/o-nas.php (domyślne) albo panel, ramka „Treści strony” przy edycji strony.
 */
defined( 'ABSPATH' ) || exit;
?>
<!-- HERO PODSTRONY -->
<section class="bp" style="color: #FFFFFF; position: relative; overflow: hidden; padding-top: 69px">
<div style="max-width: 1320px; margin: 0 auto; padding: 48px 32px 72px; display: flex; flex-wrap: wrap; gap: 40px 56px; align-items: center">
<div style="flex: 1 1 440px; min-width: 0; max-width: 540px">
<nav aria-label="Ścieżka" style="display: flex; gap: 10px; align-items: center; font-size: 14px; color: #A9ACB1"><a href="<?php echo esc_url( sh_url( '/' ) ); ?>" style="color: #D9DBDE; text-decoration: none"><?php sh_e( 'hero_podstrony_01' ); ?></a><span aria-hidden="true"><?php sh_e( 'hero_podstrony_02' ); ?></span><span style="color: #FFDA00"><?php sh_e( 'hero_podstrony_03' ); ?></span></nav>
<h1 style="font: 800 clamp(44px, 4.6vw, 68px)/0.96 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 22px 0 0"><?php sh_e( 'hero_podstrony_04' ); ?></h1>
<p style="font-size: 17px; line-height: 1.6; color: #C9CCD0; margin: 22px 0 0; max-width: 470px"><?php sh_e( 'hero_podstrony_05' ); ?></p>
</div>
<div style="flex: 1 1 520px; min-width: 0; max-width: 708px; position: relative">
<img alt="<?php echo esc_attr( sh_pole( 'hero_podstrony_07' ) ); ?>" class="cut" src="<?php echo esc_url( sh_obraz( 'hero_podstrony_06' ) ); ?>" style="width: 100%; aspect-ratio: 1.5; object-fit: cover; display: block"/>
</div>
</div>
<div style="border-top: 1px solid rgba(255,255,255,.08); background: #1A1C1E">
<div class="stats stats-pas" style="max-width: 1320px; margin: 0 auto; padding: 0 32px; display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr))">
<div style="padding: 26px 24px 26px 0"><div style="font: 800 48px/1 'Barlow Condensed', sans-serif"><?php sh_e( 'hero_podstrony_08' ); ?></div><div style="font-size: 14px; color: #B9BCC1; margin-top: 6px"><?php sh_e( 'hero_podstrony_09' ); ?></div></div>
<div style="padding: 26px 24px; border-left: 1px solid rgba(255,255,255,.08)"><div style="font: 800 48px/1 'Barlow Condensed', sans-serif"><?php sh_e( 'hero_podstrony_10' ); ?></div><div style="font-size: 14px; color: #B9BCC1; margin-top: 6px"><?php sh_e( 'hero_podstrony_11' ); ?></div></div>
<div style="padding: 26px 24px; border-left: 1px solid rgba(255,255,255,.08)"><div style="font: 800 48px/1 'Barlow Condensed', sans-serif"><?php sh_e( 'hero_podstrony_12' ); ?></div><div style="font-size: 14px; color: #B9BCC1; margin-top: 6px"><?php sh_e( 'hero_podstrony_13' ); ?></div></div>
<div style="padding: 26px 0 26px 24px; border-left: 1px solid rgba(255,255,255,.08)"><div style="font: 800 48px/1 'Barlow Condensed', sans-serif; color: #FFDA00">1</div><div style="font-size: 14px; color: #B9BCC1; margin-top: 6px"><?php sh_e( 'hero_podstrony_14' ); ?></div></div>
</div>
</div>
</section>
<!-- KIM JESTEŚMY -->
<section style="background: #FFFFFF; padding: 110px 0">
<div style="max-width: 1320px; margin: 0 auto; padding: 0 32px; display: flex; flex-wrap: wrap; gap: 48px 72px; align-items: center">
<div style="flex: 1 1 480px; min-width: 0; position: relative">
<img alt="<?php echo esc_attr( sh_pole( 'kim_jestesmy_02' ) ); ?>" class="cut" src="<?php echo esc_url( sh_obraz( 'kim_jestesmy_01' ) ); ?>" style="width: 100%; height: auto; aspect-ratio: 1600 / 1216; object-fit: cover; display: block" loading="lazy" decoding="async"/>
<div class="foto-tagi"><?php foreach ( array_filter( array_map( 'trim', explode( ',', sh_pole( 'kim_jestesmy_03' ) ) ) ) as $sh_tag ) : ?><span><?php echo esc_html( $sh_tag ); ?></span><?php endforeach; ?></div>
</div>
<div style="flex: 1 1 440px; min-width: 0">
<div style="font: 600 13px 'Barlow', sans-serif; letter-spacing: .16em; text-transform: uppercase; color: #6B5B00"><?php sh_e( 'kim_jestesmy_04' ); ?></div>
<h2 style="font: 800 clamp(36px, 3.8vw, 54px)/0.98 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 14px 0 0"><?php sh_e( 'kim_jestesmy_05' ); ?></h2>
<p style="font-size: 17px; line-height: 1.65; color: #4A4D52; margin: 20px 0 0"><?php sh_e( 'kim_jestesmy_06' ); ?></p>
<p style="font-size: 17px; line-height: 1.65; color: #4A4D52; margin: 16px 0 0"><?php sh_e( 'kim_jestesmy_07' ); ?></p>
<div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; margin-top: 28px">
<div style="border-left: 3px solid #FFDA00; padding: 4px 0 4px 14px"><b style="display: block; font: 800 20px 'Barlow Condensed', sans-serif; text-transform: uppercase"><?php sh_e( 'kim_jestesmy_08' ); ?></b><span style="font-size: 14px; color: #55595E"><?php sh_e( 'kim_jestesmy_09' ); ?></span></div>
<div style="border-left: 3px solid #FFDA00; padding: 4px 0 4px 14px"><b style="display: block; font: 800 20px 'Barlow Condensed', sans-serif; text-transform: uppercase"><?php sh_e( 'kim_jestesmy_10' ); ?></b><span style="font-size: 14px; color: #55595E"><?php sh_e( 'kim_jestesmy_11' ); ?></span></div>
<div style="border-left: 3px solid #FFDA00; padding: 4px 0 4px 14px"><b style="display: block; font: 800 20px 'Barlow Condensed', sans-serif; text-transform: uppercase"><?php sh_e( 'kim_jestesmy_12' ); ?></b><span style="font-size: 14px; color: #55595E"><?php sh_e( 'kim_jestesmy_13' ); ?></span></div>
<div style="border-left: 3px solid #FFDA00; padding: 4px 0 4px 14px"><b style="display: block; font: 800 20px 'Barlow Condensed', sans-serif; text-transform: uppercase"><?php sh_e( 'kim_jestesmy_14' ); ?></b><span style="font-size: 14px; color: #55595E"><?php sh_e( 'kim_jestesmy_15' ); ?></span></div>
</div>
</div>
</div>
</section>
<?php sh_zespol_sekcja(); ?>
<!-- ZASADY -->
<section style="background: #FFFFFF; padding: 110px 0">
<div style="max-width: 1320px; margin: 0 auto; padding: 0 32px">
<div style="display: flex; flex-wrap: wrap; gap: 20px 60px; align-items: flex-end; justify-content: space-between">
<div style="flex: 1 1 520px; min-width: 0">
<div style="font: 600 13px 'Barlow', sans-serif; letter-spacing: .16em; text-transform: uppercase; color: #6B5B00"><?php sh_e( 'zasady_01' ); ?></div>
<h2 style="font: 800 clamp(36px, 3.8vw, 54px)/0.98 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 14px 0 0"><?php sh_e( 'zasady_02' ); ?></h2>
</div>
<p style="flex: 1 1 340px; max-width: 430px; font-size: 17px; line-height: 1.6; color: #4A4D52; margin: 0"><?php sh_e( 'zasady_03' ); ?></p>
</div>
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(280px, 100%), 1fr)); gap: 20px; margin-top: 48px">
<div class="dcard" style="background: #F3F3F1"><span class="ic"><svg aria-hidden="true" fill="none" height="26" stroke="#1F2124" stroke-width="1.7" viewBox="0 0 24 24" width="26"><rect height="16" rx="1" width="18" x="3" y="5"></rect><path d="M3 10h18M8 3v4M16 3v4"></path><path d="m9 15 2 2 4-4"></path></svg></span><h3><?php sh_e( 'zasady_04' ); ?></h3><p><?php sh_e( 'zasady_05' ); ?></p></div>
<div class="dcard" style="background: #F3F3F1"><span class="ic"><svg aria-hidden="true" fill="none" height="26" stroke="#1F2124" stroke-width="1.7" viewBox="0 0 24 24" width="26"><path d="M4 20h16M6 20V10l6-6 6 6v10"></path><path d="M10 20v-5h4v5"></path></svg></span><h3><?php sh_e( 'zasady_06' ); ?></h3><p><?php sh_e( 'zasady_07' ); ?></p></div>
<div class="dcard" style="background: #F3F3F1"><span class="ic"><svg aria-hidden="true" fill="none" height="26" stroke="#1F2124" stroke-width="1.7" viewBox="0 0 24 24" width="26"><path d="M6 3h9l4 4v14H6z"></path><path d="M9 12h7M9 16h7M9 8h3"></path></svg></span><h3><?php sh_e( 'zasady_08' ); ?></h3><p><?php sh_e( 'zasady_09' ); ?></p></div>
<div class="dcard" style="background: #F3F3F1"><span class="ic"><svg aria-hidden="true" fill="none" height="26" stroke="#1F2124" stroke-width="1.7" viewBox="0 0 24 24" width="26"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"></path></svg></span><h3><?php sh_e( 'zasady_10' ); ?></h3><p><?php sh_e( 'zasady_11' ); ?></p></div>
</div>
</div>
</section>
<!-- OPINIE -->
<section class="bp" style="color: #FFFFFF; padding: 100px 0">
<div style="max-width: 1320px; margin: 0 auto; padding: 0 32px">
<div style="display: flex; flex-wrap: wrap; gap: 20px; align-items: flex-end; justify-content: space-between">
<h2 style="font: 800 clamp(36px, 3.8vw, 54px)/0.98 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 0"><?php sh_e( 'opinie_01' ); ?></h2>
<a class="btn-o" href="https://www.google.com/maps/search/?api=1&amp;query=Solid+Hale+M%C5%82ochowska+88+Rozalin" rel="noopener" style="padding: 15px 22px; font: 600 15px 'Barlow', sans-serif" target="_blank"><?php sh_e( 'opinie_02' ); ?></a>
</div>
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(360px, 100%), 1fr)); gap: 20px; margin-top: 44px">
<figure class="cut-s" style="margin: 0; background: rgba(255,255,255,.04); border: 1px solid rgba(255,255,255,.12); padding: 32px 36px 28px 30px; display: flex; flex-direction: column; justify-content: space-between; gap: 24px">
<blockquote style="margin: 0; font: 700 26px/1.25 'Barlow Condensed', sans-serif; text-transform: uppercase"><?php sh_e( 'opinie_03' ); ?></blockquote>
<figcaption style="font-size: 14px; color: #B9BCC1"><?php sh_e( 'opinie_04' ); ?></figcaption>
</figure>
<figure class="cut-s" style="margin: 0; background: rgba(255,255,255,.04); border: 1px solid rgba(255,255,255,.12); padding: 32px 36px 28px 30px; display: flex; flex-direction: column; justify-content: space-between; gap: 24px">
<blockquote style="margin: 0; font: 700 26px/1.25 'Barlow Condensed', sans-serif; text-transform: uppercase"><?php sh_e( 'opinie_05' ); ?></blockquote>
<figcaption style="font-size: 14px; color: #B9BCC1"><?php sh_e( 'opinie_06' ); ?></figcaption>
</figure>
</div>
</div>
</section>
<!-- SIEDZIBA I KARIERA -->
<section id="kariera" style="background: #FFFFFF; padding: 110px 0">
<div style="max-width: 1320px; margin: 0 auto; padding: 0 32px; display: grid; grid-template-columns: repeat(auto-fit, minmax(min(420px, 100%), 1fr)); gap: 20px">
<div class="bp cut" style="color: #FFFFFF; padding: 40px 36px 0; position: relative; overflow: hidden; min-height: 460px; display: flex; flex-direction: column">
<div style="font: 600 13px 'Barlow', sans-serif; letter-spacing: .16em; text-transform: uppercase; color: #FFDA00"><?php sh_e( 'siedziba_i_kariera_01' ); ?></div>
<h2 style="font: 800 clamp(32px, 3.2vw, 44px)/1 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 12px 0 0"><?php sh_e( 'siedziba_i_kariera_02' ); ?></h2>
<p style="font-size: 16px; line-height: 1.6; color: #C9CCD0; margin: 16px 0 0; max-width: 420px"><?php sh_e( 'siedziba_i_kariera_03' ); ?></p>
<div style="margin: auto -36px -30px 20%"><svg aria-hidden="true" style="display:block" viewBox="0 0 440 230" width="100%"><line stroke="rgba(255,255,255,.07)" x1="150.0" x2="-57.8" y1="30.0" y2="150.0"></line><line stroke="rgba(255,255,255,.07)" x1="176.0" x2="-31.9" y1="45.0" y2="165.0"></line><line stroke="rgba(255,255,255,.07)" x1="202.0" x2="-5.9" y1="60.0" y2="180.0"></line><line stroke="rgba(255,255,255,.07)" x1="227.9" x2="20.1" y1="75.0" y2="195.0"></line><line stroke="rgba(255,255,255,.07)" x1="253.9" x2="46.1" y1="90.0" y2="210.0"></line><line stroke="rgba(255,255,255,.07)" x1="279.9" x2="72.1" y1="105.0" y2="225.0"></line><line stroke="rgba(255,255,255,.07)" x1="305.9" x2="98.0" y1="120.0" y2="240.0"></line><line stroke="rgba(255,255,255,.07)" x1="331.9" x2="124.0" y1="135.0" y2="255.0"></line><line stroke="rgba(255,255,255,.07)" x1="357.8" x2="150.0" y1="150.0" y2="270.0"></line><line stroke="rgba(255,255,255,.07)" x1="383.8" x2="176.0" y1="165.0" y2="285.0"></line><line stroke="rgba(255,255,255,.07)" x1="409.8" x2="202.0" y1="180.0" y2="300.0"></line><line stroke="rgba(255,255,255,.07)" x1="435.8" x2="227.9" y1="195.0" y2="315.0"></line><line stroke="rgba(255,255,255,.07)" x1="150.0" x2="435.8" y1="30.0" y2="195.0"></line><line stroke="rgba(255,255,255,.07)" x1="124.0" x2="409.8" y1="45.0" y2="210.0"></line><line stroke="rgba(255,255,255,.07)" x1="98.0" x2="383.8" y1="60.0" y2="225.0"></line><line stroke="rgba(255,255,255,.07)" x1="72.1" x2="357.8" y1="75.0" y2="240.0"></line><line stroke="rgba(255,255,255,.07)" x1="46.1" x2="331.9" y1="90.0" y2="255.0"></line><line stroke="rgba(255,255,255,.07)" x1="20.1" x2="305.9" y1="105.0" y2="270.0"></line><line stroke="rgba(255,255,255,.07)" x1="-5.9" x2="279.9" y1="120.0" y2="285.0"></line><line stroke="rgba(255,255,255,.07)" x1="-31.9" x2="253.9" y1="135.0" y2="300.0"></line><line stroke="rgba(255,255,255,.07)" x1="-57.8" x2="227.9" y1="150.0" y2="315.0"></line><polygon fill="#17191B" points="262.0,10.0 326.9,47.5 307.5,49.8 242.5,12.2" stroke="rgba(255,255,255,.55)" stroke-linejoin="round" stroke-width="1.2"></polygon><polygon fill="#17191B" points="242.5,12.2 307.5,49.8 288.0,70.0 223.0,32.5" stroke="rgba(255,255,255,.55)" stroke-linejoin="round" stroke-width="1.2"></polygon><polygon fill="#17191B" points="223.0,56.5 288.0,94.0 288.0,70.0 223.0,32.5" stroke="rgba(255,255,255,.55)" stroke-linejoin="round" stroke-width="1.2"></polygon><polygon fill="#17191B" points="326.9,71.5 288.0,94.0 288.0,70.0 307.5,49.8 326.9,47.5" stroke="rgba(255,255,255,.55)" stroke-linejoin="round" stroke-width="1.2"></polygon><line stroke="rgba(255,255,255,.55)" stroke-opacity=".35" stroke-width="1" x1="255.5" x2="236.0" y1="19.8" y2="40.0"></line><line stroke="rgba(255,255,255,.55)" stroke-opacity=".35" stroke-width="1" x1="268.5" x2="249.0" y1="27.2" y2="47.5"></line><line stroke="rgba(255,255,255,.55)" stroke-opacity=".35" stroke-width="1" x1="281.5" x2="262.0" y1="34.8" y2="55.0"></line><line stroke="rgba(255,255,255,.55)" stroke-opacity=".35" stroke-width="1" x1="294.5" x2="275.0" y1="42.2" y2="62.5"></line><polygon fill="#17191B" points="321.1,74.9 309.4,81.6 309.4,68.4 321.1,61.7" stroke="rgba(255,255,255,.55)" stroke-linejoin="round" stroke-width="1.2"></polygon><polygon fill="#17191B" points="96.0,69.0 173.9,114.0 151.9,116.2 73.9,71.2" stroke="rgba(255,255,255,.55)" stroke-linejoin="round" stroke-width="1.2"></polygon><polygon fill="#17191B" points="73.9,71.2 151.9,116.2 129.8,139.5 51.8,94.5" stroke="rgba(255,255,255,.55)" stroke-linejoin="round" stroke-width="1.2"></polygon><polygon fill="#17191B" points="51.8,121.5 129.8,166.5 129.8,139.5 51.8,94.5" stroke="rgba(255,255,255,.55)" stroke-linejoin="round" stroke-width="1.2"></polygon><polygon fill="#17191B" points="173.9,141.0 129.8,166.5 129.8,139.5 151.9,116.2 173.9,114.0" stroke="rgba(255,255,255,.55)" stroke-linejoin="round" stroke-width="1.2"></polygon><line stroke="rgba(255,255,255,.55)" stroke-opacity=".35" stroke-width="1" x1="86.9" x2="64.8" y1="78.8" y2="102.0"></line><line stroke="rgba(255,255,255,.55)" stroke-opacity=".35" stroke-width="1" x1="99.9" x2="77.8" y1="86.2" y2="109.5"></line><line stroke="rgba(255,255,255,.55)" stroke-opacity=".35" stroke-width="1" x1="112.9" x2="90.8" y1="93.8" y2="117.0"></line><line stroke="rgba(255,255,255,.55)" stroke-opacity=".35" stroke-width="1" x1="125.9" x2="103.8" y1="101.2" y2="124.5"></line><line stroke="rgba(255,255,255,.55)" stroke-opacity=".35" stroke-width="1" x1="138.9" x2="116.8" y1="108.8" y2="132.0"></line><polygon fill="#17191B" points="167.3,144.8 154.1,152.5 154.1,137.6 167.3,130.0" stroke="rgba(255,255,255,.55)" stroke-linejoin="round" stroke-width="1.2"></polygon><polygon fill="#17191B" points="262.0,65.0 378.9,132.5 346.4,136.2 229.5,68.8" stroke="#FFDA00" stroke-linejoin="round" stroke-width="1.6"></polygon><polygon fill="#17191B" points="229.5,68.8 346.4,136.2 314.0,170.0 197.1,102.5" stroke="#FFDA00" stroke-linejoin="round" stroke-width="1.6"></polygon><polygon fill="#17191B" points="197.1,141.5 314.0,209.0 314.0,170.0 197.1,102.5" stroke="#FFDA00" stroke-linejoin="round" stroke-width="1.6"></polygon><polygon fill="#17191B" points="378.9,171.5 314.0,209.0 314.0,170.0 346.4,136.2 378.9,132.5" stroke="#FFDA00" stroke-linejoin="round" stroke-width="1.6"></polygon><polygon fill="#FFDA00" points="197.1,117.3 314.0,184.8 314.0,177.0 197.1,109.5"></polygon><polygon fill="#E0C000" points="378.9,147.3 314.0,184.8 314.0,177.0 378.9,139.5"></polygon><line stroke="#FFDA00" stroke-opacity=".35" stroke-width="1" x1="242.5" x2="210.0" y1="76.2" y2="110.0"></line><line stroke="#FFDA00" stroke-opacity=".35" stroke-width="1" x1="255.5" x2="223.0" y1="83.8" y2="117.5"></line><line stroke="#FFDA00" stroke-opacity=".35" stroke-width="1" x1="268.5" x2="236.0" y1="91.2" y2="125.0"></line><line stroke="#FFDA00" stroke-opacity=".35" stroke-width="1" x1="281.5" x2="249.0" y1="98.8" y2="132.5"></line><line stroke="#FFDA00" stroke-opacity=".35" stroke-width="1" x1="294.5" x2="262.0" y1="106.2" y2="140.0"></line><line stroke="#FFDA00" stroke-opacity=".35" stroke-width="1" x1="307.5" x2="275.0" y1="113.8" y2="147.5"></line><line stroke="#FFDA00" stroke-opacity=".35" stroke-width="1" x1="320.5" x2="288.0" y1="121.2" y2="155.0"></line><line stroke="#FFDA00" stroke-opacity=".35" stroke-width="1" x1="333.4" x2="301.0" y1="128.8" y2="162.5"></line><polygon fill="#17191B" points="369.2,177.1 349.7,188.4 349.7,166.9 369.2,155.7" stroke="#FFDA00" stroke-linejoin="round" stroke-width="1.6"></polygon><polygon fill="#17191B" points="343.2,192.1 323.7,203.4 323.7,181.9 343.2,170.7" stroke="#FFDA00" stroke-linejoin="round" stroke-width="1.6"></polygon></svg></div>
</div>
<div class="cut" style="background: #FFDA00; padding: 40px 36px 36px; display: flex; flex-direction: column; justify-content: space-between; gap: 28px; position: relative; overflow: hidden; min-height: 460px">
<img alt="" aria-hidden="true" src="<?php echo esc_url( SH_URI . '/assets/img/sygnet-black.png' ); ?>" style="position: absolute; right: -60px; bottom: -70px; width: 280px; height: auto; opacity: .03"/>
<div style="position: relative">
<div style="font: 600 13px 'Barlow', sans-serif; letter-spacing: .16em; text-transform: uppercase; color: #1A1C1E"><?php sh_e( 'siedziba_i_kariera_04' ); ?></div>
<h2 style="font: 800 clamp(32px, 3.2vw, 44px)/1 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 12px 0 0; color: #1A1C1E"><?php sh_e( 'siedziba_i_kariera_05' ); ?></h2>
<p style="font-size: 16px; line-height: 1.6; color: #2E2A12; margin: 16px 0 0; max-width: 420px"><?php sh_e( 'siedziba_i_kariera_06' ); ?></p>
</div>
<a class="jrow" href="<?php echo esc_url( sh_url( '/kariera/#monter-konstrukcji-stalowych' ) ); ?>" style="position: relative">
<span><strong><?php sh_e( 'siedziba_i_kariera_07' ); ?></strong><span><?php sh_e( 'siedziba_i_kariera_08' ); ?></span></span>
<svg aria-hidden="true" fill="none" height="18" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" width="18"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>
</a>
<a class="btn-d" href="<?php echo esc_url( sh_url( '/kariera/' ) ); ?>" style="position: relative; align-self: flex-start; padding: 16px 24px; font: 700 15px 'Barlow', sans-serif"><?php sh_e( 'siedziba_i_kariera_09' ); ?></a>
</div>
</div>
</section>
<!-- KONTAKT -->
<section id="kontakt" style="background: #1A1C1E; color: #FFFFFF; position: relative; overflow: hidden">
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
