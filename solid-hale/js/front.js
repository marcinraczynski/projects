/* Wspólny skrypt podglądu: zamknięcie menu mobilnego klawiszem Esc. */
document.addEventListener('keydown', function (e) {
  var c = document.getElementById('mnav');
  if (e.key === 'Escape' && c && c.checked) c.checked = false;
});

/* Lekkie animacje przy przewijaniu: pojawianie się kart i nagłówków, rysowane linie kroków, liczniki.
   Dotyczą tylko elementów poniżej pierwszego ekranu (nie ruszają LCP), animują tylko transform/opacity
   (bez CLS), a przy prefers-reduced-motion albo bez IntersectionObserver nic się nie dzieje. */
(function () {
  if (!('IntersectionObserver' in window) || !window.matchMedia || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  var vh = window.innerHeight;
  var SEL = '.card, .proj, .bcard, .rnav a, main h2, section h2, .stats > div, ol > li, section figure, .faq, .ktile';
  var skip = '.hdr, .mnav, #kf-root, .pol, .chk, .out, footer';
  var items = [].slice.call(document.querySelectorAll(SEL)).filter(function (el) {
    if (el.closest(skip)) return false;
    if (el.parentElement && el.parentElement.closest(SEL)) return false;
    return el.getBoundingClientRect().top > vh * 0.92;
  });

  /* Liczniki: liczba w pierwszym węźle tekstowym (np. „250” w „250+”). Szerokość ustalona z góry. */
  function prepCount(box) {
    var el = box.firstElementChild, tn = el && el.firstChild;
    if (!tn || tn.nodeType !== 3) return null;
    var m = tn.nodeValue.match(/^(\d+)(\s*)$/);
    if (!m || +m[1] < 5) return null;
    var sp = document.createElement('span');
    sp.textContent = tn.nodeValue;
    sp.style.cssText = 'display:inline-block;text-align:right;font-variant-numeric:tabular-nums';
    el.replaceChild(sp, tn);
    sp.style.minWidth = sp.getBoundingClientRect().width + 'px';
    sp.textContent = '0' + m[2];
    return function () {
      var end = +m[1], t0 = null, dur = 1400;
      function f(t) {
        if (t0 === null) t0 = t;
        var p = Math.min(1, (t - t0) / dur), e = 1 - Math.pow(1 - p, 3);
        sp.textContent = Math.round(end * e) + m[2];
        if (p < 1) requestAnimationFrame(f);
      }
      requestAnimationFrame(f);
    };
  }

  var groups = new Map();
  items.forEach(function (el) {
    var n = groups.get(el.parentElement) || 0; groups.set(el.parentElement, n + 1);
    el.style.setProperty('--rvd', Math.min(n % 6, 5) * 0.08 + 's');
    el.classList.add('rv');
    if (el.tagName === 'LI') {
      var cs = getComputedStyle(el), w = parseFloat(cs.borderTopWidth);
      if (w >= 2) { el.style.setProperty('--lw', w + 'px'); el.style.setProperty('--lc', cs.borderTopColor); el.classList.add('rv-line'); }
    }
    if (el.parentElement.classList.contains('stats')) el._count = prepCount(el);
  });

  var io = new IntersectionObserver(function (es) {
    es.forEach(function (e) {
      if (!e.isIntersecting) return;
      var el = e.target; io.unobserve(el);
      el.classList.add('rvin');
      if (el._count) setTimeout(el._count, 150);
      /* Po animacji zdejmujemy klasy, żeby wróciły zwykłe efekty hover. */
      setTimeout(function () { el.classList.remove('rv'); }, 1300 + parseFloat(el.style.getPropertyValue('--rvd')) * 1000);
    });
  }, { rootMargin: '0px 0px -8% 0px' });
  items.forEach(function (el) { io.observe(el); });
})();

/* Pasek rodzajów hal: aktywna zakładka widoczna od razu na telefonie. */
(function () {
  var cur = document.querySelector('.tabl.cur');
  if (!cur || !cur.parentElement) return;
  var nav = cur.parentElement;
  if (nav.scrollWidth > nav.clientWidth) nav.scrollLeft = Math.max(0, cur.offsetLeft - nav.offsetLeft - 20);
})();

/* Jak pracujemy: na ekranach dotykowych linia etapu ładuje się przy przewijaniu. */
(function () {
  var kroki = document.querySelectorAll('.krok');
  if (!kroki.length || !('IntersectionObserver' in window) || window.matchMedia('(hover: hover)').matches) return;
  var io = new IntersectionObserver(function (wpisy) {
    wpisy.forEach(function (w) { if (w.isIntersecting) { w.target.classList.add('on'); io.unobserve(w.target); } });
  }, { rootMargin: '0px 0px -30% 0px' });
  kroki.forEach(function (k) { io.observe(k); });
})();
