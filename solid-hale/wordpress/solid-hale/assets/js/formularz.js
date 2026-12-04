/* Formularze zapytania: walidacja, wysyłka do WordPressa (REST) i przejście na stronę „Dziękujemy”.
   Dane: imię (pierwsze pole tekstowe), telefon, e-mail, zgoda, pozostałe pola jako pary [etykieta, wartość].
   Pułapka na boty: ukryte pole „www” i czas od otwarcia strony. Funkcja shWyslij jest też używana przez konfigurator. */
(function () {
  var cfg = window.shFormularz || {}, start = Date.now();

  window.shWyslij = function (dane) {
    dane.t = Date.now() - start;
    dane.strona = location.href.split('#')[0];
    dane.tytul = document.title;
    return fetch(cfg.rest || '/wp-json/solid-hale/v1/zapytanie', {
      method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(dane), credentials: 'same-origin'
    }).then(function (r) {
      return r.json().catch(function () { return {}; }).then(function (j) {
        if (!r.ok || !j.ok) throw new Error(j.blad || 'Nie udało się wysłać. Spróbuj ponownie albo zadzwoń.');
        /* Zdarzenie dla Google Tag Managera (konwersja: GA4, Google Ads, Meta Pixel). */
        window.dataLayer = window.dataLayer || [];
        window.dataLayer.push({ event: 'zapytanie_wyslane', formularz: dane.typ });
        /* Konwersje bez GTM (Google Ads, Meta Pixel) obsługuje zgody.js, po zgodzie marketingowej. */
        document.dispatchEvent(new CustomEvent('sh:zapytanie', { detail: { formularz: dane.typ } }));
        return j;
      });
    });
  };

  function etykieta(f, el) {
    var l = el.id && f.querySelector('label[for="' + el.id + '"]');
    return l ? l.textContent.replace(/\s+/g, ' ').trim() : (el.name || el.placeholder || '');
  }

  [].forEach.call(document.querySelectorAll('form'), function (f) {
    var btn = f.querySelector('button[type="submit"], button.btn-y');
    if (!btn || f.closest('#kf-root') || f.getAttribute('role') === 'search') return;
    var err = document.createElement('div');
    err.className = 'f-err'; err.setAttribute('role', 'alert'); err.hidden = true;
    btn.parentNode.insertBefore(err, btn);
    var hp = document.createElement('input');
    hp.type = 'text'; hp.name = 'www'; hp.tabIndex = -1; hp.autocomplete = 'off'; hp.setAttribute('aria-hidden', 'true');
    hp.style.cssText = 'position:absolute;left:-9999px;width:1px;height:1px;opacity:0';
    f.appendChild(hp);
    var wysyla = false, tekst = btn.innerHTML;
    function val(type) { var el = f.querySelector('input[type="' + type + '"]'); return el ? el.value.trim() : ''; }
    function pokaz(msg) { err.textContent = msg; err.hidden = false; }
    function check(e) {
      e.preventDefault();
      if (wysyla) return;
      var name = f.querySelector('input[type="text"]:not([name="www"])'), rodo = f.querySelector('input[type="checkbox"]');
      var tel = val('tel'), mail = val('email'), msg = '';
      [].forEach.call(f.querySelectorAll('.bad'), function (x) { x.classList.remove('bad'); });
      if (name && !name.value.trim()) { msg = 'Wpisz imię i nazwisko.'; name.classList.add('bad'); }
      else if (!tel && !mail) { msg = 'Podaj telefon albo e-mail, żebyśmy mogli odpowiedzieć.'; }
      else if (mail && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(mail)) { msg = 'Sprawdź adres e-mail.'; f.querySelector('input[type="email"]').classList.add('bad'); }
      else if (rodo && !rodo.checked) { msg = 'Zaznacz zgodę na przetwarzanie danych.'; }
      if (msg) { pokaz(msg); return; }
      err.hidden = true;
      var pola = [];
      [].forEach.call(f.querySelectorAll('input, select, textarea'), function (el) {
        if (el === name || el === hp || el.type === 'tel' || el.type === 'email' || el.type === 'checkbox' || el.type === 'hidden') return;
        var v = el.tagName === 'SELECT' ? (el.selectedIndex > 0 ? el.options[el.selectedIndex].text : '') : el.value.trim();
        if (v) pola.push([etykieta(f, el), v]);
      });
      wysyla = true; btn.disabled = true; btn.textContent = 'Wysyłanie…';
      window.shWyslij({ typ: 'kontakt', imie: name ? name.value.trim() : '', telefon: tel, email: mail, zgoda: rodo ? rodo.checked : true, pola: pola, www: hp.value })
        .then(function (j) { location.href = j.dziekujemy || cfg.dziekujemy || '/dziekujemy/'; })
        .catch(function (e2) { pokaz(e2.message); wysyla = false; btn.disabled = false; btn.innerHTML = tekst; });
    }
    f.addEventListener('submit', check);
    if (btn.type !== 'submit') btn.addEventListener('click', check);
  });
})();
