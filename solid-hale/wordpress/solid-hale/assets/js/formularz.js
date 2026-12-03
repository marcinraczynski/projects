/* Formularze zapytania w podglądzie: walidacja i przejście na stronę „Dziękujemy”.
   Nic nie jest wysyłane. W motywie WP tymczasowo (do etapu 4): wysyłka REST + wp_mail, nonce i honeypot zastąpią ten skrypt. */
(function () {
  [].forEach.call(document.querySelectorAll('form'), function (f) {
    var btn = f.querySelector('button[type="submit"], button.btn-y');
    if (!btn) return;
    var err = document.createElement('div');
    err.className = 'f-err'; err.setAttribute('role', 'alert'); err.hidden = true;
    btn.parentNode.insertBefore(err, btn);
    function val(type) { var el = f.querySelector('input[type="' + type + '"]'); return el ? el.value.trim() : ''; }
    function check(e) {
      e.preventDefault();
      var name = f.querySelector('input[type="text"]'), rodo = f.querySelector('input[type="checkbox"]');
      var tel = val('tel'), mail = val('email'), msg = '';
      [].forEach.call(f.querySelectorAll('.bad'), function (x) { x.classList.remove('bad'); });
      if (name && !name.value.trim()) { msg = 'Wpisz imię i nazwisko.'; name.classList.add('bad'); }
      else if (!tel && !mail) { msg = 'Podaj telefon albo e-mail, żebyśmy mogli odpowiedzieć.'; }
      else if (mail && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(mail)) { msg = 'Sprawdź adres e-mail.'; f.querySelector('input[type="email"]').classList.add('bad'); }
      else if (rodo && !rodo.checked) { msg = 'Zaznacz zgodę na przetwarzanie danych.'; }
      if (msg) { err.textContent = msg; err.hidden = false; return; }
      err.hidden = true;
      location.href = (window.shFormularz && shFormularz.dziekujemy) || '/dziekujemy/';
    }
    f.addEventListener('submit', check);
    if (btn.type !== 'submit') btn.addEventListener('click', check);
  });
})();
