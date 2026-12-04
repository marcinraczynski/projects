/* Solid Hale: wspólny skrypt motywu. Menu mobilne działa bez JS (checkbox), tu tylko dodatki. */
(function () {
  // Tło nagłówka po przewinięciu (przeglądarki bez animation-timeline).
  var h = document.querySelector('.stick');
  if (h) {
    var u = function () { h.classList.toggle('on', window.scrollY > 60); };
    window.addEventListener('scroll', u, { passive: true });
    u();
  }
  // Zamknięcie menu mobilnego po kliknięciu linku i klawiszem Esc.
  var c = document.getElementById('mnav');
  if (!c) return;
  document.querySelectorAll('.mnav a').forEach(function (a) {
    a.addEventListener('click', function () { c.checked = false; });
  });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && c.checked) c.checked = false;
  });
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
