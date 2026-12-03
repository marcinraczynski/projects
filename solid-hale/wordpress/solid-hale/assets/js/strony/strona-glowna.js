/* Strona główna: kafelki „Czego potrzebujesz?” działają jak pierwszy krok konfiguratora.
   Wybór przechodzi do konfiguratora w adresie: #standard | #pod-klucz | #nie-wiem. */
(function () {
  var tiles = [].slice.call(document.querySelectorAll('.ktile'));
  var next = document.querySelector('.ktile') && document.querySelector('.ktile').closest('.cut').querySelector('a.btn-d');
  if (tiles.length !== 3 || !next) return;
  var keys = ['standard', 'pod-klucz', 'nie-wiem'], steps = ['Krok 1 z 6', 'Krok 1 z 4', 'Krok 1 z 6'];
  var mark = tiles[0].querySelector('span[aria-hidden="true"]');
  var on = tiles[0].getAttribute('style'), off = tiles[1].getAttribute('style');
  var counter = [].filter.call(tiles[0].closest('.cut').querySelectorAll('span'), function (s) { return /^Krok 1/.test(s.textContent); })[0];
  function pick(i) {
    tiles.forEach(function (t, j) { t.setAttribute('aria-checked', i === j ? 'true' : 'false'); t.setAttribute('style', i === j ? on : off); });
    tiles[i].insertBefore(mark, tiles[i].firstChild);
    next.href = next.href.split('#')[0] + '#' + keys[i];
    if (counter) counter.textContent = steps[i];
  }
  tiles.forEach(function (t, i) {
    t.addEventListener('click', function () { pick(i); });
    t.addEventListener('dblclick', function () { location.href = next.href; });
  });
  pick(0);
})();
