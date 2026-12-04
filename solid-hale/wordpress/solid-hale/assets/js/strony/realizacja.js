/* Galeria na stronie realizacji: miniatura podmienia duże zdjęcie. */
(function () {
  var main = document.querySelector('.gal-main img');
  var th = [].slice.call(document.querySelectorAll('.gal-th button'));
  if (!main || !th.length) return;
  th.forEach(function (b) {
    b.addEventListener('click', function () {
      var img = b.querySelector('img');
      main.src = img.src; main.alt = img.alt;
      th.forEach(function (x) { x.setAttribute('aria-current', x === b ? 'true' : 'false'); });
    });
  });
})();
