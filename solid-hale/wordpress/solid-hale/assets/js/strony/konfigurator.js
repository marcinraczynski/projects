/* Start konfiguratora w podglądzie. Adresy:
   konfigurator.html#magazyn | #warsztat | #produkcja | #rolnicza | #wynajem  - wybrane przeznaczenie
   konfigurator.html#wariant-1 | #wariant-2 | #wariant-3                     - gotowy wariant
   konfigurator.html#standard | #pod-klucz | #nie-wiem                       - wybór z kafelków na stronie głównej
   Wysyłka: zestawienie konfiguracji idzie do WordPressa (window.shWyslij z formularz.js, inc/formularze.php).
   Logika i stawki (konfigurator-logika.js) te same co w podglądzie. */
(function () {
  /* Wysyłka zamiast symulacji: te same komunikaty walidacji co w podglądzie, potem zapis i e-mail. */
  if (typeof Component === 'function') {
    var nazwyDachu = { dwu: 'dwuspadowy', jedno: 'jednospadowy' };
    Component.prototype.submit = function () {
      var self = this, s = this.state, msg = '', f = [];
      if (s.sending) return;
      /* puste lub błędne pola obowiązkowe są podświetlane (klasy fld err, krodo err) */
      if (!s.fname.trim()) f.push('name');
      if ((!s.fphone.trim() && !s.fmail.trim()) || (s.fmail.trim() && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(s.fmail.trim()))) f.push('contact');
      if (!s.rodo) f.push('rodo');
      if (f.length > 1) msg = 'Uzupełnij zaznaczone pola.';
      else if (f[0] === 'name') msg = 'Wpisz imię i nazwisko.';
      else if (f[0] === 'contact') msg = s.fmail.trim() ? 'Sprawdź adres e-mail.' : 'Podaj telefon albo e-mail, żebyśmy mogli wysłać zestawienie.';
      else if (f[0] === 'rodo') msg = 'Zaznacz zgodę na przetwarzanie danych.';
      if (msg) { this.setState({ err: msg, errF: f.join(' ') }); return; }
      if (!window.shWyslij) { this.setState({ err: '', sent: true }); return; }
      var v = this.renderVals(), u = (USES.find(function (x) { return x.id === s.use; }) || {}).n || s.use;
      var konf = [['Zakres', s.path === 'dib' ? 'Zaprojektuj i wybuduj' : (s.unsure ? 'Nie wiem (policzone jak hala w standardzie)' : 'Hala w standardzie')], ['Przeznaczenie', u]];
      v.spec.forEach(function (x) { if (x.k !== 'Dach') konf.push([x.k, x.v]); });
      konf.push(['Dach', nazwyDachu[s.roof] || s.roof]);
      if (s.path !== 'dib') {
        konf.push(['Drzwi i okna', s.doors + ' drzwi, okna: ' + s.windows]);
        if (s.sky) konf.push(['Świetliki', 'tak']);
      }
      if (s.zip) konf.push(['Kod pocztowy budowy', s.zip]);
      if (s.stage) konf.push(['Etap', s.stage]);
      if (s.start) konf.push(['Planowany start', s.start]);
      konf.push(['Szacunek', String(v.bigAmount).replace(/&nbsp;/g, ' ')]);
      konf.push(['Podstawa szacunku', String(v.bigLead).replace(/&nbsp;/g, ' ')]);
      var pola = [];
      if (s.fco.trim()) pola.push(['Firma', s.fco.trim()]);
      if (s.fnote.trim()) pola.push(['Uwagi', s.fnote.trim()]);
      this.setState({ err: '', errF: '', sending: true });
      window.shWyslij({ typ: 'konfigurator', imie: s.fname.trim(), telefon: s.fphone.trim(), email: s.fmail.trim(), zgoda: s.rodo, pola: pola, konfiguracja: konf })
        .then(function () { self.setState({ sending: false, sent: true }); })
        .catch(function (e) { self.setState({ sending: false, err: e.message }); });
    };
    var rv = Component.prototype.renderVals;
    Component.prototype.renderVals = function () {
      var v = rv.call(this);
      if (this.state.sending) v.sendBtn = 'Wysyłanie…';
      return v;
    };
  }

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
