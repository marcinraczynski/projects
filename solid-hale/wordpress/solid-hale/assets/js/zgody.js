/* Baner zgód na pliki cookies i ładowanie narzędzi po zgodzie.
   Kategorie: n (niezbędne), f (funkcjonalne: czat), a (analityczne: GA4), m (marketingowe: Google Ads, Meta Pixel).
   Wybór: ciasteczko sh_zgody (JSON) na 180 dni. Google Consent Mode v2: domyślne „denied” ustawia <head> (inc/integracje.php),
   tu aktualizacja po wyborze. GTM dostaje zdarzenie sh_zgody z kategoriami (wyzwalacze tagów zależnych od zgód). */
(function () {
  var cfg = window.shIntegracje || {}, box = document.getElementById('sh-zgody');
  if (!box) return;
  var WERSJA = 1, kat = box.querySelector('.sh-zgody-kat');
  var btn = function (n) { return box.querySelector('[data-zgody="' + n + '"]'); };
  var pola = [].slice.call(box.querySelectorAll('input[data-zgoda]'));
  var g = function (b) { return b ? 'granted' : 'denied'; };

  function zapisz(z) {
    z.v = WERSJA; z.t = Date.now();
    document.cookie = 'sh_zgody=' + encodeURIComponent(JSON.stringify(z)) + '; max-age=' + 180 * 864e2 + '; path=/; SameSite=Lax' + (location.protocol === 'https:' ? '; Secure' : '');
    zastosuj(z, true);
    ukryj();
  }

  function zastosuj(z, zmiana) {
    window.shZgody = z;
    if (zmiana && window.gtag) gtag('consent', 'update', { analytics_storage: g(z.a), ad_storage: g(z.m), ad_user_data: g(z.m), ad_personalization: g(z.m), functionality_storage: g(z.f), personalization_storage: g(z.f) });
    window.dataLayer = window.dataLayer || [];
    window.dataLayer.push({ event: 'sh_zgody', zgoda_funkcjonalne: !!z.f, zgoda_analityczne: !!z.a, zgoda_marketingowe: !!z.m });
    if (z.m && cfg.pixel) pixel();
    if (z.f && cfg.chatbase) czat();
  }

  /* Meta Pixel (standardowy kod Meta), tylko po zgodzie marketingowej. */
  function pixel() {
    if (window.fbq) return;
    !function (f, b, e, v, n, t, s) { if (f.fbq) return; n = f.fbq = function () { n.callMethod ? n.callMethod.apply(n, arguments) : n.queue.push(arguments); }; if (!f._fbq) f._fbq = n; n.push = n; n.loaded = !0; n.version = '2.0'; n.queue = []; t = b.createElement(e); t.async = !0; t.src = v; s = b.getElementsByTagName(e)[0]; s.parentNode.insertBefore(t, s); }(window, document, 'script', 'https://connect.facebook.net/en_US/fbevents.js');
    fbq('init', cfg.pixel); fbq('track', 'PageView');
  }

  /* Czat Chatbase (loader jak w kodzie osadzenia z panelu Chatbase), po zgodzie na funkcjonalne. */
  function czat() {
    if (document.getElementById(cfg.chatbase)) return;
    if (!window.chatbase || window.chatbase('getState') !== 'initialized') {
      window.chatbase = function () { if (!window.chatbase.q) window.chatbase.q = []; window.chatbase.q.push([].slice.call(arguments)); };
      window.chatbase = new Proxy(window.chatbase, { get: function (t, p) { return p === 'q' ? t.q : function () { return t.apply(null, [p].concat([].slice.call(arguments))); }; } });
    }
    var s = document.createElement('script');
    s.src = 'https://www.chatbase.co/embed.min.js'; s.id = cfg.chatbase; s.domain = 'www.chatbase.co'; s.defer = true;
    document.body.appendChild(s);
  }

  /* Konwersja po wysłaniu formularza lub konfiguratora (wariant bez GTM). */
  document.addEventListener('sh:zapytanie', function (e) {
    var z = window.shZgody || {};
    if (!z.m) return;
    if (cfg.ads && cfg.konwersja && window.gtag) gtag('event', 'conversion', { send_to: cfg.ads + '/' + cfg.konwersja });
    if (cfg.pixel && window.fbq) fbq('track', 'Lead', { content_name: e.detail && e.detail.formularz });
  });

  function pokaz(ustawienia) {
    var z = window.shZgody || {};
    pola.forEach(function (p) { if (!p.disabled) p.checked = !!z[p.getAttribute('data-zgoda')]; });
    kat.hidden = !ustawienia; btn('ustawienia').hidden = !!ustawienia; btn('zapisz').hidden = !ustawienia;
    box.hidden = false;
    document.documentElement.classList.add('sh-zgody-on');
  }
  function ukryj() { box.hidden = true; document.documentElement.classList.remove('sh-zgody-on'); }

  btn('wszystkie').addEventListener('click', function () { zapisz({ f: 1, a: 1, m: 1 }); });
  btn('niezbedne').addEventListener('click', function () { zapisz({ f: 0, a: 0, m: 0 }); });
  btn('ustawienia').addEventListener('click', function () { pokaz(true); });
  btn('zapisz').addEventListener('click', function () {
    var z = {}; pola.forEach(function (p) { var k = p.getAttribute('data-zgoda'); if (k !== 'n') z[k] = p.checked ? 1 : 0; }); zapisz(z);
  });
  [].forEach.call(document.querySelectorAll('[data-zgody-otworz]'), function (b) {
    b.hidden = false;
    b.addEventListener('click', function () { pokaz(true); });
  });

  var z = window.shZgody;
  if (z && z.v === WERSJA) zastosuj(z, false);
  else pokaz(false);
})();
