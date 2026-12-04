<?php
/**
 * Konfigurator hal (układ i logika 1:1 z konfigurator.html w podglądzie).
 * #kf-root: wersja statyczna (widoczna, zanim ruszy skrypt, i dla wyszukiwarek), #kf-tpl: szablon silnika dc-lite.
 * Stawki i logika: assets/js/konfigurator-logika.js (jak w arkuszu klienta). Wysyłka: assets/js/konfigurator.js -> REST.
 */
defined( 'ABSPATH' ) || exit;
?>
<div id="kf-root">
<!-- HERO PODSTRONY -->
<section class="bp" style="color: #FFFFFF; position: relative; overflow: hidden; padding-top: 69px">
  <div style="max-width: 1320px; margin: 0 auto; padding: 44px 32px 56px">
    <nav aria-label="Ścieżka" style="display: flex; gap: 10px; align-items: center; font-size: 14px; color: #A9ACB1"><a href="<?php echo esc_url( sh_url( '/' ) ); ?>" style="color: #D9DBDE; text-decoration: none">Strona główna</a><span aria-hidden="true">/</span><span style="color: #FFDA00">Konfigurator</span></nav>
    <div style="display: flex; flex-wrap: wrap; gap: 20px 60px; align-items: flex-end; justify-content: space-between; margin-top: 20px">
      <h1 style="flex: 1 1 520px; font: 800 clamp(44px, 4.6vw, 68px)/0.96 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 0">Skonfiguruj halę i&nbsp;<span style="color: #FFDA00">sprawdź koszt</span></h1>
      <p style="flex: 1 1 340px; max-width: 440px; font-size: 17px; line-height: 1.6; color: #C9CCD0; margin: 0">Kilka kliknięć, bez podawania danych. Szacunek widzisz od&nbsp;razu, a&nbsp;szczegółowe zestawienie wyślemy na&nbsp;e-mail.</p>
    </div>
    <div style="margin-top: 40px">
      <div style="font: 600 12px 'Barlow', sans-serif; letter-spacing: .14em; text-transform: uppercase; color: #FFDA00">Gotowe warianty: kliknij, żeby zacząć od&nbsp;nich</div>
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(280px, 100%), 1fr)); gap: 12px; margin-top: 14px">
        
          <button type="button" class="pre"><strong>Magazyn na nawozy</strong><span>20&nbsp;× 20&nbsp;m&nbsp;· 400&nbsp;m²&nbsp;· hala zimna&nbsp;· 2&nbsp;bramy</span><em>od 300&nbsp;tys.&nbsp;zł netto</em></button>
        
          <button type="button" class="pre"><strong>Warsztat z zapleczem</strong><span>20&nbsp;× 25&nbsp;m&nbsp;· 500&nbsp;m²&nbsp;· hala ciepła&nbsp;· 30&nbsp;m² zaplecza</span><em>od 560&nbsp;tys.&nbsp;zł netto</em></button>
        
          <button type="button" class="pre"><strong>Magazyn pod wynajem</strong><span>30&nbsp;× 40&nbsp;m&nbsp;· 1200&nbsp;m²&nbsp;· 4&nbsp;moduły z&nbsp;bramami</span><em>od 1,1&nbsp;mln&nbsp;zł netto</em></button>
        
      </div>
    </div>
  </div>
</section>

<!-- KONFIGURATOR -->
<section style="background: #F3F3F1; padding: 48px 0 110px">
  <div style="max-width: 1320px; margin: 0 auto; padding: 0 32px">
    <nav aria-label="Kroki konfiguratora" style="display: flex; flex-wrap: wrap; gap: 6px">
      <button type="button" class="sn cur" aria-current="step">1. Zakres</button><button type="button" class="sn" aria-current="false">2. Przeznaczenie</button><button type="button" class="sn" aria-current="false">3. Wymiary</button><button type="button" class="sn" aria-current="false">4. Obudowa</button><button type="button" class="sn" aria-current="false">5. Wyposażenie</button><button type="button" class="sn" aria-current="false">6. Lokalizacja</button><button type="button" class="sn" aria-current="false">7. Wynik</button>
    </nav>
    <div class="kf-lay" style="display: flex; flex-wrap: wrap; gap: 24px; align-items: flex-start; margin-top: 18px">

      <div class="cut kf-main" style="flex: 1.5 1 560px; min-width: 0; background: #FFFFFF; padding: 36px 36px 30px">
        <div style="font: 600 13px 'Barlow', sans-serif; color: #55595E">Krok 1 z 7</div>

        
          <h2 class="kh">Czego potrzebujesz?</h2><p class="kl">Od tego zależy, jak dokładnie policzymy cenę.</p>
          <div class="kts three">
            <button type="button" class="kt on" aria-pressed="true"><b>Hala w standardzie</b><span>Fundamenty, posadzka, konstrukcja, obudowa, bramy i&nbsp;stolarka</span><i><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><path d="M12 11v6M12 7.5v.5"></path></svg>6&nbsp;kroków, ok. 2&nbsp;min&nbsp;· widełki ceny od razu</i></button><button type="button" class="kt" aria-pressed="false"><b>Zaprojektuj i wybuduj</b><span>Stan deweloperski z&nbsp;instalacjami i&nbsp;projektem</span><i><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><path d="M12 11v6M12 7.5v.5"></path></svg>4&nbsp;kroki&nbsp;· kwota orientacyjna i&nbsp;rozmowa</i></button><button type="button" class="kt" aria-pressed="false"><b>Nie wiem</b><span>Policzymy halę w&nbsp;standardzie, a&nbsp;doradca podpowie resztę</span><i><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><path d="M12 11v6M12 7.5v.5"></path></svg>jak hala w&nbsp;standardzie</i></button>
          </div>
        

        

        

        

        

        

        

        
          <div style="display: flex; justify-content: space-between; gap: 12px; margin-top: 30px; padding-top: 24px; border-top: 1px solid #E4E5E7">
            <button type="button" class="kbtn" disabled="">Wstecz</button>
            <button type="button" class="btn-d kbtn" style="border: 0; display: inline-flex; gap: 10px; align-items: center">Dalej <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></button>
          </div>
        
      </div>

      <aside class="kf-side" style="flex: 1 1 420px; min-width: 0; max-width: 520px; position: sticky; top: 90px; display: flex; flex-direction: column; gap: 14px">
        <div class="bp cut" style="padding: 18px 18px 14px; color: #FFFFFF">
          <svg viewBox="0 0 560 310" role="img" aria-label="Podgląd hali: szczyt i ściana boczna" style="width: 100%; height: auto; display: block">
            <polygon points="199.9,105 388.3,105 388.3,39.1 294.1,24 199.9,39.1" fill="#2B2E32" fill-opacity="1" stroke="rgba(255,255,255,.35)" stroke-width="1.2" stroke-linejoin="round"></polygon><polygon points="138.7,194.1 421.3,194.1 421.3,179 138.7,179" fill="#3A3E43" fill-opacity="1" stroke="rgba(255,255,255,.35)" stroke-width="1.2" stroke-linejoin="round"></polygon><polygon points="138.7,260 421.3,260 421.3,194.1 138.7,194.1" fill="#26282C" fill-opacity="1" stroke="rgba(255,255,255,.35)" stroke-width="1.2" stroke-linejoin="round"></polygon><polygon points="228.2,105 265.9,105 265.9,67.3 228.2,67.3" fill="#17181A" fill-opacity="1" stroke="#FFDA00" stroke-width="1.4" stroke-linejoin="round"></polygon><polygon points="322.4,105 360.1,105 360.1,67.3 322.4,67.3" fill="#17181A" fill-opacity="1" stroke="#FFDA00" stroke-width="1.4" stroke-linejoin="round"></polygon><polygon points="146.3,260 155.7,260 155.7,240.2 146.3,240.2" fill="#17181A" fill-opacity="1" stroke="#B9BCC1" stroke-width="0.9" stroke-linejoin="round"></polygon><polygon points="223.5,220.4 242.3,220.4 242.3,209.1 223.5,209.1" fill="#5D7384" fill-opacity="1" stroke="#B9BCC1" stroke-width="0.8" stroke-linejoin="round"></polygon><polygon points="317.7,220.4 336.5,220.4 336.5,209.1 317.7,209.1" fill="#5D7384" fill-opacity="1" stroke="#B9BCC1" stroke-width="0.8" stroke-linejoin="round"></polygon>
            <line x1="171.7" y1="105" x2="397.7" y2="105" stroke="rgba(255,255,255,.25)" stroke-width="1.5" stroke-opacity="1" stroke-linecap="round"></line><line x1="129.3" y1="260" x2="430.7" y2="260" stroke="rgba(255,255,255,.25)" stroke-width="1.5" stroke-opacity="1" stroke-linecap="round"></line><line x1="199.9" y1="95.6" x2="388.3" y2="95.6" stroke="rgba(255,255,255,.35)" stroke-width="0.8" stroke-opacity="0.5" stroke-linecap="round"></line><line x1="199.9" y1="86.2" x2="388.3" y2="86.2" stroke="rgba(255,255,255,.35)" stroke-width="0.8" stroke-opacity="0.5" stroke-linecap="round"></line><line x1="199.9" y1="76.7" x2="388.3" y2="76.7" stroke="rgba(255,255,255,.35)" stroke-width="0.8" stroke-opacity="0.5" stroke-linecap="round"></line><line x1="199.9" y1="67.3" x2="388.3" y2="67.3" stroke="rgba(255,255,255,.35)" stroke-width="0.8" stroke-opacity="0.5" stroke-linecap="round"></line><line x1="199.9" y1="57.9" x2="388.3" y2="57.9" stroke="rgba(255,255,255,.35)" stroke-width="0.8" stroke-opacity="0.5" stroke-linecap="round"></line><line x1="199.9" y1="48.5" x2="388.3" y2="48.5" stroke="rgba(255,255,255,.35)" stroke-width="0.8" stroke-opacity="0.5" stroke-linecap="round"></line><line x1="138.7" y1="250.6" x2="421.3" y2="250.6" stroke="rgba(255,255,255,.35)" stroke-width="0.8" stroke-opacity="0.5" stroke-linecap="round"></line><line x1="138.7" y1="241.2" x2="421.3" y2="241.2" stroke="rgba(255,255,255,.35)" stroke-width="0.8" stroke-opacity="0.5" stroke-linecap="round"></line><line x1="138.7" y1="231.7" x2="421.3" y2="231.7" stroke="rgba(255,255,255,.35)" stroke-width="0.8" stroke-opacity="0.5" stroke-linecap="round"></line><line x1="138.7" y1="222.3" x2="421.3" y2="222.3" stroke="rgba(255,255,255,.35)" stroke-width="0.8" stroke-opacity="0.5" stroke-linecap="round"></line><line x1="138.7" y1="212.9" x2="421.3" y2="212.9" stroke="rgba(255,255,255,.35)" stroke-width="0.8" stroke-opacity="0.5" stroke-linecap="round"></line><line x1="138.7" y1="203.5" x2="421.3" y2="203.5" stroke="rgba(255,255,255,.35)" stroke-width="0.8" stroke-opacity="0.5" stroke-linecap="round"></line><line x1="184.9" y1="91.4" x2="184.9" y2="97.9" stroke="#B9BCC1" stroke-width="1.130232558139535" stroke-opacity="1" stroke-linecap="round"></line><line x1="184.9" y1="97.9" x2="182.9" y2="105" stroke="#B9BCC1" stroke-width="1.130232558139535" stroke-opacity="1" stroke-linecap="round"></line><line x1="184.9" y1="97.9" x2="186.9" y2="105" stroke="#B9BCC1" stroke-width="1.130232558139535" stroke-opacity="1" stroke-linecap="round"></line><line x1="182.2" y1="93.5" x2="187.6" y2="93.5" stroke="#B9BCC1" stroke-width="1.130232558139535" stroke-opacity="1" stroke-linecap="round"></line><line x1="199.9" y1="119" x2="388.3" y2="119" stroke="#FFDA00" stroke-width="1" stroke-opacity="1" stroke-linecap="round"></line><line x1="199.9" y1="115" x2="199.9" y2="123" stroke="#FFDA00" stroke-width="1" stroke-opacity="1" stroke-linecap="round"></line><line x1="388.3" y1="115" x2="388.3" y2="123" stroke="#FFDA00" stroke-width="1" stroke-opacity="1" stroke-linecap="round"></line><line x1="138.7" y1="274" x2="421.3" y2="274" stroke="#FFDA00" stroke-width="1" stroke-opacity="1" stroke-linecap="round"></line><line x1="138.7" y1="270" x2="138.7" y2="278" stroke="#FFDA00" stroke-width="1" stroke-opacity="1" stroke-linecap="round"></line><line x1="421.3" y1="270" x2="421.3" y2="278" stroke="#FFDA00" stroke-width="1" stroke-opacity="1" stroke-linecap="round"></line><line x1="433.3" y1="260" x2="433.3" y2="194.1" stroke="#FFDA00" stroke-width="1" stroke-opacity="1" stroke-linecap="round"></line><line x1="429.3" y1="260" x2="437.3" y2="260" stroke="#FFDA00" stroke-width="1" stroke-opacity="1" stroke-linecap="round"></line><line x1="429.3" y1="194.1" x2="437.3" y2="194.1" stroke="#FFDA00" stroke-width="1" stroke-opacity="1" stroke-linecap="round"></line>
            <circle cx="184.9" cy="89.6" r="1.5" fill="none" stroke="#B9BCC1" stroke-width="1.1"></circle>
            <text x="294.1" y="138" fill="#FFFFFF" font-family="Barlow, sans-serif" font-size="15" font-weight="600" letter-spacing="0" text-anchor="middle">20&nbsp;m</text><text x="280" y="293" fill="#FFFFFF" font-family="Barlow, sans-serif" font-size="15" font-weight="600" letter-spacing="0" text-anchor="middle">30&nbsp;m</text><text x="441.3" y="232.1" fill="#FFFFFF" font-family="Barlow, sans-serif" font-size="15" font-weight="600" letter-spacing="0" text-anchor="start">7&nbsp;m</text><text x="294.1" y="155" fill="rgba(255,255,255,.45)" font-family="Barlow, sans-serif" font-size="11" font-weight="600" letter-spacing="2" text-anchor="middle">SZCZYT</text><text x="280" y="310" fill="rgba(255,255,255,.45)" font-family="Barlow, sans-serif" font-size="11" font-weight="600" letter-spacing="2" text-anchor="middle">ŚCIANA BOCZNA</text>
          </svg>
          <div style="display: flex; flex-wrap: wrap; justify-content: space-between; gap: 10px; margin-top: 6px; font-size: 14px; color: #B9BCC1"><span>Magazyn · hala ciepła</span><b style="color: #FFFFFF; font-weight: 600">600&nbsp;m²</b></div>
        </div>
        <div style="background: #FFFFFF; border-left: 6px solid #FFDA00; padding: 22px 24px">
          
          
            <div class="lbl" style="color: #6B5B00">Szacunek</div>
            <p style="margin: 6px 0 0; color: #55595E">Pojawi się po&nbsp;podaniu wymiarów.</p>
          
        </div>
      </aside>
    </div>
  </div>
</section>

</div>
<template id="kf-tpl">
<!-- HERO PODSTRONY -->
<section class="bp" style="color: #FFFFFF; position: relative; overflow: hidden; padding-top: 69px">
  <div style="max-width: 1320px; margin: 0 auto; padding: 44px 32px 56px">
    <nav aria-label="Ścieżka" style="display: flex; gap: 10px; align-items: center; font-size: 14px; color: #A9ACB1"><a href="<?php echo esc_url( sh_url( '/' ) ); ?>" style="color: #D9DBDE; text-decoration: none">Strona główna</a><span aria-hidden="true">/</span><span style="color: #FFDA00">Konfigurator</span></nav>
    <div style="display: flex; flex-wrap: wrap; gap: 20px 60px; align-items: flex-end; justify-content: space-between; margin-top: 20px">
      <h1 style="flex: 1 1 520px; font: 800 clamp(44px, 4.6vw, 68px)/0.96 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 0">Skonfiguruj halę i&nbsp;<span style="color: #FFDA00">sprawdź koszt</span></h1>
      <p style="flex: 1 1 340px; max-width: 440px; font-size: 17px; line-height: 1.6; color: #C9CCD0; margin: 0">Kilka kliknięć, bez podawania danych. Szacunek widzisz od&nbsp;razu, a&nbsp;szczegółowe zestawienie wyślemy na&nbsp;e-mail.</p>
    </div>
    <div style="margin-top: 40px">
      <div style="font: 600 12px 'Barlow', sans-serif; letter-spacing: .14em; text-transform: uppercase; color: #FFDA00">Gotowe warianty: kliknij, żeby zacząć od&nbsp;nich</div>
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(280px, 100%), 1fr)); gap: 12px; margin-top: 14px">
        <sc-for list="{{presets}}" as="p" hint-placeholder-count="3">
          <button type="button" class="pre" onClick="{{p.pick}}"><strong>{{p.n}}</strong><span>{{p.d}}</span><em>{{p.price}}</em></button>
        </sc-for>
      </div>
    </div>
  </div>
</section>

<!-- KONFIGURATOR -->
<section style="background: #F3F3F1; padding: 48px 0 110px">
  <div style="max-width: 1320px; margin: 0 auto; padding: 0 32px">
    <nav aria-label="Kroki konfiguratora" style="display: flex; flex-wrap: wrap; gap: 6px">
      <sc-for list="{{steps}}" as="st" hint-placeholder-count="7"><button type="button" class="{{st.cls}}" aria-current="{{st.cur}}" onClick="{{st.pick}}">{{st.label}}</button></sc-for>
    </nav>
    <div class="kf-lay" style="display: flex; flex-wrap: wrap; gap: 24px; align-items: flex-start; margin-top: 18px">

      <div class="cut kf-main" style="flex: 1.5 1 560px; min-width: 0; background: #FFFFFF; padding: 36px 36px 30px">
        <div style="font: 600 13px 'Barlow', sans-serif; color: #55595E">{{stepNo}}</div>

        <sc-if value="{{isZakres}}" hint-placeholder-val="{{ true }}">
          <h2 class="kh">Czego potrzebujesz?</h2><p class="kl">Od tego zależy, jak dokładnie policzymy cenę.</p>
          <div class="kts three">
            <sc-for list="{{paths}}" as="t" hint-placeholder-count="3"><button type="button" class="{{t.cls}}" aria-pressed="{{t.on}}" onClick="{{t.pick}}"><b>{{t.b}}</b><span>{{t.d}}</span><i><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><path d="M12 11v6M12 7.5v.5"></path></svg>{{t.i}}</i></button></sc-for>
          </div>
        </sc-if>

        <sc-if value="{{isPrzezn}}" hint-placeholder-val="{{ false }}">
          <h2 class="kh">Do czego będzie hala?</h2><p class="kl">Ustawimy na&nbsp;tej podstawie typowe parametry. Każdy zmienisz w&nbsp;kolejnych krokach.</p>
          <div class="kts three">
            <sc-for list="{{uses}}" as="t" hint-placeholder-count="6"><button type="button" class="{{t.cls}}" aria-pressed="{{t.on}}" onClick="{{t.pick}}"><b>{{t.b}}</b><span>{{t.d}}</span></button></sc-for>
          </div>
        </sc-if>

        <sc-if value="{{isWym}}" hint-placeholder-val="{{ false }}">
          <h2 class="kh">Wymiary hali</h2><p class="kl">Wymiary zewnętrzne. Wysokość liczymy do&nbsp;okapu, czyli do&nbsp;krawędzi dachu na&nbsp;ścianie bocznej.</p>
          <div class="kq"><div class="kqt">Szybki wybór <small>szerokość&nbsp;×&nbsp;długość</small></div>
            <div style="display: flex; flex-wrap: wrap; gap: 8px"><sc-for list="{{sizes}}" as="c" hint-placeholder-count="4"><button type="button" class="{{c.cls}}" aria-pressed="{{c.on}}" onClick="{{c.pick}}">{{c.label}}</button></sc-for></div>
          </div>
          <div class="kq" style="display: flex; flex-direction: column; gap: 14px">
            <div class="kdim"><label for="r-w">Szerokość</label><input type="range" id="r-w" min="8" max="40" step="1" value="{{w}}" onChange="{{onW}}"><div class="knum"><input type="number" min="8" max="40" step="1" value="{{w}}" onChange="{{onW}}" aria-label="Szerokość w metrach"><span>m</span></div></div>
            <div class="kdim"><label for="r-l">Długość</label><input type="range" id="r-l" min="10" max="120" step="1" value="{{l}}" onChange="{{onL}}"><div class="knum"><input type="number" min="10" max="120" step="1" value="{{l}}" onChange="{{onL}}" aria-label="Długość w metrach"><span>m</span></div></div>
            <div class="kdim"><label for="r-h">Wysokość w&nbsp;okapie</label><input type="range" id="r-h" min="4" max="12" step="0.5" value="{{h}}" onChange="{{onH}}"><div class="knum"><input type="number" min="4" max="12" step="0.5" value="{{h}}" onChange="{{onH}}" aria-label="Wysokość w okapie w metrach"><span>m</span></div></div>
            <div style="display: flex; gap: 10px; align-items: baseline; color: #55595E">Powierzchnia <strong style="font: 800 32px 'Barlow Condensed', sans-serif; color: #1F2124">{{area}}</strong></div>
            <sc-if value="{{small}}" hint-placeholder-val="{{ false }}"><p class="knote">Hale poniżej 200&nbsp;m² wyceniamy indywidualnie. Dokończ konfigurację, a&nbsp;doradca przygotuje ofertę.</p></sc-if>
          </div>
          <div class="kq"><div class="kqt">Dach</div>
            <div class="kts two"><sc-for list="{{roofs}}" as="t" hint-placeholder-count="2"><button type="button" class="{{t.cls}}" aria-pressed="{{t.on}}" onClick="{{t.pick}}"><b>{{t.b}}</b><span>{{t.d}}</span></button></sc-for></div>
          </div>
        </sc-if>

        <sc-if value="{{isObud}}" hint-placeholder-val="{{ false }}">
          <h2 class="kh">Hala ciepła czy zimna?</h2><p class="kl">Największy czynnik ceny po&nbsp;metrażu.</p>
          <div class="kts two"><sc-for list="{{covers}}" as="t" hint-placeholder-count="2"><button type="button" class="{{t.cls}}" aria-pressed="{{t.on}}" onClick="{{t.pick}}"><b>{{t.b}}</b><span>{{t.d}}</span><i>{{t.i}}</i></button></sc-for></div>
          <p class="knote grey">Rynny i&nbsp;obróbki blacharskie są w&nbsp;cenie każdej hali.</p>
        </sc-if>

        <sc-if value="{{isWypos}}" hint-placeholder-val="{{ false }}">
          <h2 class="kh">Wyposażenie</h2><p class="kl">Ustawiliśmy typowy zestaw dla tego przeznaczenia. Rozmieszczenie na&nbsp;ścianach ustalimy w&nbsp;projekcie.</p>
          <div class="kq">
            <div class="krow"><div><b>{{cGates.label}}</b><span>{{cGates.sub}}</span></div><div class="kstep"><button type="button" onClick="{{cGates.dec}}" aria-label="{{cGates.decLabel}}">−</button><output>{{cGates.val}}</output><button type="button" onClick="{{cGates.inc}}" aria-label="{{cGates.incLabel}}">+</button></div></div>
            <div class="krow"><div><b>Rozmiar bram</b><span>szerokość&nbsp;×&nbsp;wysokość</span></div><div style="display: flex; flex-wrap: wrap; gap: 6px"><sc-for list="{{gateSizes}}" as="c" hint-placeholder-count="3"><button type="button" class="{{c.cls}}" aria-pressed="{{c.on}}" onClick="{{c.pick}}">{{c.label}}</button></sc-for></div></div>
            <div class="krow"><div><b>{{cDoors.label}}</b><span>{{cDoors.sub}}</span></div><div class="kstep"><button type="button" onClick="{{cDoors.dec}}" aria-label="{{cDoors.decLabel}}">−</button><output>{{cDoors.val}}</output><button type="button" onClick="{{cDoors.inc}}" aria-label="{{cDoors.incLabel}}">+</button></div></div>
            <div class="krow"><div><b>{{cWin.label}}</b><span>{{cWin.sub}}</span></div><div class="kstep"><button type="button" onClick="{{cWin.dec}}" aria-label="{{cWin.decLabel}}">−</button><output>{{cWin.val}}</output><button type="button" onClick="{{cWin.inc}}" aria-label="{{cWin.incLabel}}">+</button></div></div>
            <div class="krow"><div><b>Świetliki dachowe</b><span>naturalne światło w&nbsp;środku hali</span></div><label class="ksw"><input type="checkbox" checked="{{sky}}" onChange="{{onSky}}" aria-label="Świetliki dachowe"><i></i></label></div>
          </div>
          <div class="kq"><div class="kqt">Posadzka</div>
            <div class="kts two"><sc-for list="{{floors}}" as="t" hint-placeholder-count="2"><button type="button" class="{{t.cls}}" aria-pressed="{{t.on}}" onClick="{{t.pick}}"><b>{{t.b}}</b><span>{{t.d}}</span><i>{{t.i}}</i></button></sc-for></div>
          </div>
          <div class="kq"><div class="kqt"><label for="k-off">Zaplecze socjalne lub biuro</label> <small>{{officeVal}}</small></div>
            <input type="range" id="k-off" min="0" max="120" step="5" value="{{office}}" onChange="{{onOffice}}" style="width: 100%">
          </div>
        </sc-if>

        <sc-if value="{{isLok}}" hint-placeholder-val="{{ false }}">
          <h2 class="kh">Gdzie i&nbsp;kiedy?</h2><p class="kl">Kod pocztowy wystarczy, żeby uwzględnić strefę śniegową i&nbsp;dojazd ekipy.</p>
          <div class="kq" style="max-width: 280px"><label class="lbl" for="k-zip">Kod pocztowy działki</label><input class="fld" id="k-zip" inputmode="numeric" placeholder="np. 05-500" autocomplete="postal-code" value="{{zip}}" onChange="{{onZip}}"></div>
          <div class="kq"><div class="kqt">Na jakim etapie jesteś?</div>
            <div role="radiogroup" style="display: flex; flex-direction: column; gap: 8px"><sc-for list="{{stages}}" as="o" hint-placeholder-count="4"><label class="krad"><input type="radio" name="k-stage" checked="{{o.on}}" onChange="{{o.pick}}">{{o.t}}</label></sc-for></div>
          </div>
          <div class="kq"><div class="kqt">Kiedy chcesz zacząć budowę?</div>
            <div style="display: flex; flex-wrap: wrap; gap: 8px"><sc-for list="{{starts}}" as="c" hint-placeholder-count="3"><button type="button" class="{{c.cls}}" aria-pressed="{{c.on}}" onClick="{{c.pick}}">{{c.label}}</button></sc-for></div>
          </div>
        </sc-if>

        <sc-if value="{{isWynik}}" hint-placeholder-val="{{ false }}">
          <h2 class="kh">Twoja hala</h2>
          <div style="font: 800 clamp(34px, 3.6vw, 48px)/1.05 'Barlow Condensed', sans-serif; margin-top: 10px">{{bigAmount}}</div>
          <p class="kl">{{bigLead}}</p>
          <sc-if value="{{noZip}}" hint-placeholder-val="{{ true }}"><p class="knote">Bez kodu pocztowego nie uwzględniamy strefy śniegowej i&nbsp;dojazdu. Kwota może wzrosnąć o&nbsp;kilka procent.</p></sc-if>
          <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(240px, 100%), 1fr)); gap: 14px; margin-top: 22px">
            <div style="background: #F3F3F1; padding: 20px 20px 18px"><div class="lbl">W&nbsp;cenie</div><ul class="chk sm" style="margin-top: 10px"><sc-for list="{{inList}}" as="x" hint-placeholder-count="5"><li>{{x.t}}</li></sc-for></ul></div>
            <div style="border: 1px solid #DADCDF; padding: 20px 20px 18px"><div class="lbl">Poza ceną</div><ul class="out" style="margin-top: 10px"><sc-for list="{{outList}}" as="x" hint-placeholder-count="4"><li>{{x.t}}</li></sc-for></ul></div>
          </div>
          <h3 style="font: 800 26px 'Barlow Condensed', sans-serif; text-transform: uppercase; margin: 32px 0 0">{{sendTitle}}</h3>
          <p class="kl">{{sendLead}}</p>
          <sc-if value="{{sent}}" hint-placeholder-val="{{ false }}">
            <div style="margin-top: 18px; border-left: 4px solid #FFDA00; background: #FFFBE6; padding: 18px 20px"><b style="font: 800 22px 'Barlow Condensed', sans-serif; text-transform: uppercase">Wysłano</b><p style="margin: 6px 0 0; color: #4A4D52">Zestawienie trafi na&nbsp;podany adres. Doradca skontaktuje się, żeby potwierdzić szczegóły.</p></div>
          </sc-if>
          <sc-if value="{{notSent}}" hint-placeholder-val="{{ true }}">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 14px; margin-top: 18px">
              <div><label class="lbl" for="k-name">Imię i&nbsp;nazwisko</label><input class="fld" id="k-name" autocomplete="name" value="{{fname}}" onChange="{{onName}}"></div>
              <div><label class="lbl" for="k-co">Firma (opcjonalnie)</label><input class="fld" id="k-co" autocomplete="organization" value="{{fco}}" onChange="{{onCo}}"></div>
              <div><label class="lbl" for="k-tel">Telefon</label><input class="fld" id="k-tel" type="tel" autocomplete="tel" value="{{fphone}}" onChange="{{onPhone}}"></div>
              <div><label class="lbl" for="k-mail">E-mail</label><input class="fld" id="k-mail" type="email" autocomplete="email" value="{{fmail}}" onChange="{{onMail}}"></div>
            </div>
            <div style="margin-top: 14px"><label class="lbl" for="k-note">Uwagi (opcjonalnie)</label><textarea class="fld" id="k-note" rows="3" placeholder="np. potrzebna suwnica, hala przy granicy działki" style="height: 96px; padding: 12px 14px; resize: vertical" value="{{fnote}}" onChange="{{onNote}}"></textarea></div>
            <label style="display: flex; gap: 10px; align-items: flex-start; margin-top: 14px; font-size: 13px; line-height: 1.5; color: #55595E"><input type="checkbox" style="margin-top: 3px; accent-color: #1F2124" checked="{{rodo}}" onChange="{{onRodo}}"><span>Zgadzam się na&nbsp;przetwarzanie danych w&nbsp;celu przygotowania oferty. Szczegóły w&nbsp;<a href="<?php echo esc_url( sh_url( '/polityka-prywatnosci/' ) ); ?>" target="_blank" rel="noopener">polityce prywatności i&nbsp;cookies</a>.</span></label>
            <sc-if value="{{hasErr}}" hint-placeholder-val="{{ false }}"><p role="alert" style="margin: 12px 0 0; color: #A23B1E; font-weight: 600; font-size: 14px">{{err}}</p></sc-if>
            <div style="display: flex; justify-content: space-between; gap: 12px; margin-top: 24px">
              <button type="button" class="kbtn" onClick="{{back}}">Wstecz</button>
              <button type="button" class="btn-y kbtn" style="border: 0" onClick="{{onSubmit}}">{{sendBtn}}</button>
            </div>
          </sc-if>
        </sc-if>

        <sc-if value="{{notWynik}}" hint-placeholder-val="{{ true }}">
          <div style="display: flex; justify-content: space-between; gap: 12px; margin-top: 30px; padding-top: 24px; border-top: 1px solid #E4E5E7">
            <button type="button" class="kbtn" disabled="{{noBack}}" onClick="{{back}}">Wstecz</button>
            <button type="button" class="btn-d kbtn" style="border: 0; display: inline-flex; gap: 10px; align-items: center" onClick="{{next}}">{{nextLabel}} <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></button>
          </div>
        </sc-if>
      </div>

      <aside class="kf-side" style="flex: 1 1 420px; min-width: 0; max-width: 520px; position: sticky; top: 90px; display: flex; flex-direction: column; gap: 14px">
        <div class="bp cut" style="padding: 18px 18px 14px; color: #FFFFFF">
          <svg viewBox="0 0 560 310" role="img" aria-label="Podgląd hali: szczyt i ściana boczna" style="width: 100%; height: auto; display: block">
            <sc-for list="{{polys}}" as="p" hint-placeholder-count="0"><polygon points="{{p.pts}}" fill="{{p.fill}}" fill-opacity="{{p.fo}}" stroke="{{p.stroke}}" stroke-width="{{p.sw}}" stroke-linejoin="round"></polygon></sc-for>
            <sc-for list="{{lines}}" as="q" hint-placeholder-count="0"><line x1="{{q.x1}}" y1="{{q.y1}}" x2="{{q.x2}}" y2="{{q.y2}}" stroke="{{q.stroke}}" stroke-width="{{q.sw}}" stroke-opacity="{{q.op}}" stroke-linecap="round"></line></sc-for>
            <sc-for list="{{circles}}" as="c" hint-placeholder-count="0"><circle cx="{{c.cx}}" cy="{{c.cy}}" r="{{c.r}}" fill="none" stroke="#B9BCC1" stroke-width="{{c.sw}}"></circle></sc-for>
            <sc-for list="{{texts}}" as="t" hint-placeholder-count="0"><text x="{{t.x}}" y="{{t.y}}" fill="{{t.fill}}" font-family="Barlow, sans-serif" font-size="{{t.size}}" font-weight="{{t.weight}}" letter-spacing="{{t.ls}}" text-anchor="{{t.anchor}}">{{t.t}}</text></sc-for>
          </svg>
          <div style="display: flex; flex-wrap: wrap; justify-content: space-between; gap: 10px; margin-top: 6px; font-size: 14px; color: #B9BCC1"><span>{{capUse}}</span><b style="color: #FFFFFF; font-weight: 600">{{capArea}}</b></div>
        </div>
        <div style="background: #FFFFFF; border-left: 6px solid #FFDA00; padding: 22px 24px">
          <sc-if value="{{showEst}}" hint-placeholder-val="{{ false }}">
            <div class="lbl" style="color: #6B5B00">{{estLabel}}</div>
            <div style="font: 800 34px/1.1 'Barlow Condensed', sans-serif; margin-top: 6px">{{amount}}</div>
            <div style="font-size: 14px; color: #55595E; margin-top: 4px">{{per}}</div>
            <sc-if value="{{small}}" hint-placeholder-val="{{ false }}"><p class="knote" style="margin-top: 12px">Hale poniżej 200&nbsp;m² wyceniamy indywidualnie.</p></sc-if>
            <dl style="display: grid; grid-template-columns: auto 1fr; gap: 6px 16px; margin: 16px 0 0; padding-top: 14px; border-top: 1px solid #E4E5E7; font-size: 14px">
              <sc-for list="{{spec}}" as="r" hint-placeholder-count="5"><dt style="color: #6B6F75">{{r.k}}</dt><dd style="margin: 0; text-align: right; font-weight: 600">{{r.v}}</dd></sc-for>
            </dl>
          </sc-if>
          <sc-if value="{{notShowEst}}" hint-placeholder-val="{{ true }}">
            <div class="lbl" style="color: #6B5B00">Szacunek</div>
            <p style="margin: 6px 0 0; color: #55595E">Pojawi się po&nbsp;podaniu wymiarów.</p>
          </sc-if>
        </div>
      </aside>
    </div>
  </div>
</section>

</template>
