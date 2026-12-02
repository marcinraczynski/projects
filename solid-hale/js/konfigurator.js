/* Start konfiguratora w podglądzie. Adresy:
   konfigurator.html#magazyn | #warsztat | #produkcja | #rolnicza | #wynajem  - wybrane przeznaczenie
   konfigurator.html#wariant-1 | #wariant-2 | #wariant-3                     - gotowy wariant
   konfigurator.html#standard | #pod-klucz | #nie-wiem                       - wybór z kafelków na stronie głównej
   Wysyłka formularza jest tu tylko symulowana (backend w fazie WordPress). */
(function () {
  var root = document.getElementById('kf-root'), tpl = document.getElementById('kf-tpl');
  if (!root || !tpl || !window.dcMount) return;
  window.kf = window.dcMount(Component, tpl, root, function (c) {
    var h = decodeURIComponent(location.hash.slice(1));
    var w = h.match(/^wariant-([123])$/);
    if (w) Object.assign(c.state, PRESETS[+w[1] - 1].s, { step: 2 });
    else if (h === 'standard' || h === 'nie-wiem') Object.assign(c.state, { path: 'std', unsure: h === 'nie-wiem', step: 1 });
    else if (h === 'pod-klucz') Object.assign(c.state, { path: 'dib', unsure: false, step: 1 });
    else if (USES.some(function (u) { return u.id === h; })) { c.applyUse(h); c.state.step = 1; }
  });
  /* Płynne przejście między krokami: treść kroku wjeżdża lekko od dołu. Web Animations API,
     bo silnik podglądu nadpisuje atrybuty (klasy) przy każdym odświeżeniu. */
  var kf = window.kf, render = kf && kf._render, last = kf && kf.state.step;
  if (!render || !root.animate || !window.matchMedia || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  kf._render = function () {
    render();
    if (kf.state.step === last) return;
    last = kf.state.step;
    var main = root.querySelector('.kf-main');
    if (!main) return;
    [].slice.call(main.children, 1).forEach(function (el, i) {
      el.animate([{ opacity: 0, transform: 'translateY(12px)' }, { opacity: 1, transform: 'none' }],
        { duration: 380, delay: Math.min(i, 5) * 45, easing: 'cubic-bezier(.2,.7,.2,1)', fill: 'backwards' });
    });
    var top = main.getBoundingClientRect().top;
    if (top < 70) window.scrollBy({ top: top - 110, behavior: 'smooth' });
  };
})();
