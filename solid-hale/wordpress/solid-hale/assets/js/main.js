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
