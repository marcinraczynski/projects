/* Dla Pieniędzy: journal.js
   Podstrona dziennika: galeria rozkładówek, zdjęcia w boksie zamówienia, liczba sztuk,
   pasek zamówienia i pionowa nawigacja sekcji. Bez JS strona jest w pełni czytelna. */

// Galeria rozkładówek: zakładki (strzałki w lewo/prawo przełączają miniatury).
document.querySelectorAll('[data-dj-gallery]').forEach((gallery) => {
  const tabs = [...gallery.querySelectorAll('[role="tab"]')];
  const select = (tab, focus) => {
    tabs.forEach((t) => {
      const on = t === tab;
      t.setAttribute('aria-selected', String(on));
      t.tabIndex = on ? 0 : -1;
      const panel = document.getElementById(t.getAttribute('aria-controls'));
      if (panel) panel.hidden = !on;
    });
    if (focus) tab.focus();
  };
  tabs.forEach((tab, i) => {
    tab.tabIndex = i === 0 ? 0 : -1;
    tab.addEventListener('click', (event) => {
      event.preventDefault();
      select(tab, false);
    });
    tab.addEventListener('keydown', (event) => {
      const step = { ArrowRight: 1, ArrowLeft: -1 }[event.key];
      if (!step) return;
      event.preventDefault();
      select(tabs[(i + step + tabs.length) % tabs.length], true);
    });
  });
});

// Zdjęcia w boksie zamówienia.
document.querySelectorAll('[data-dj-shots]').forEach((box) => {
  const buttons = [...box.querySelectorAll('[data-dj-shot]')];
  buttons.forEach((btn) => btn.addEventListener('click', () => {
    buttons.forEach((b) => {
      const on = b === btn;
      b.setAttribute('aria-pressed', String(on));
      const shot = document.getElementById('dj-shot-' + b.dataset.djShot);
      if (shot) shot.hidden = !on;
    });
  }));
});

// Liczba sztuk: suma i parametr quantity w adresie zamówienia.
const order = document.querySelector('[data-dj-order]');
const buy = document.querySelector('[data-dj-buy]');
if (order && buy) {
  const out = order.querySelector('.dj-qty__val');
  const total = order.querySelector('[data-dj-total]');
  const priceEl = document.querySelector('[data-dj-price]');
  const price = parseFloat(String(priceEl ? priceEl.dataset.djPrice : '0').replace(/\s/g, '').replace(',', '.')) || 0;
  const [minus, plus] = order.querySelectorAll('[data-dj-qty]');
  const baseUrl = buy.getAttribute('href');
  const fmt = (n) => new Intl.NumberFormat('pl-PL', { maximumFractionDigits: 2 }).format(n) + ' zł';
  let qty = 1;
  const render = () => {
    out.textContent = String(qty);
    total.textContent = fmt(qty * price);
    minus.disabled = qty <= 1;
    plus.disabled = qty >= 20;
    try {
      const url = new URL(baseUrl, window.location.href);
      if (qty > 1) url.searchParams.set('quantity', String(qty)); else url.searchParams.delete('quantity');
      buy.setAttribute('href', baseUrl.startsWith('#') ? baseUrl : url.toString());
    } catch (e) { /* adres względny bez bazy: zostaje bez zmian */ }
  };
  order.querySelectorAll('[data-dj-qty]').forEach((btn) => btn.addEventListener('click', () => {
    qty = Math.min(20, Math.max(1, qty + Number(btn.dataset.djQty)));
    render();
  }));
  render();
}

// Pasek zamówienia: widoczny po zjechaniu z hero, schowany przy boksie zamówienia i na końcu strony.
// Szyna sekcji: podświetla bieżącą sekcję i zmienia kolor na jasnym tle.
const bar = document.querySelector('[data-dj-bar]');
const rail = document.querySelector('.dj-rail');
const hero = document.querySelector('.dj-hero');
const buyBox = document.getElementById('zamow');
const footer = document.querySelector('.dp-footer');
const railLinks = rail ? [...rail.querySelectorAll('[data-dj-rail]')] : [];
const railTargets = railLinks.map((a) => document.getElementById(a.dataset.djRail)).filter(Boolean);
const papers = [...document.querySelectorAll('.dj-paper')];

if (bar || rail) {
  let ticking = false;
  const visible = (el) => {
    if (!el) return false;
    const r = el.getBoundingClientRect();
    return r.top < window.innerHeight * 0.85 && r.bottom > 0;
  };
  const update = () => {
    ticking = false;
    const pastHero = hero ? hero.getBoundingClientRect().bottom < window.innerHeight * 0.35 : true;
    if (bar) bar.classList.toggle('is-visible', pastHero && !visible(buyBox) && !visible(footer));
    if (rail) {
      rail.classList.toggle('is-visible', pastHero && !visible(footer));
      const mid = window.innerHeight / 2;
      let current = null;
      railTargets.forEach((t) => { if (t.getBoundingClientRect().top <= mid) current = t.id; });
      railLinks.forEach((a) => a.classList.toggle('is-active', a.dataset.djRail === current));
      const rr = rail.getBoundingClientRect();
      const y = rr.top + rr.height / 2;
      rail.classList.toggle('is-on-paper', papers.some((p) => {
        const r = p.getBoundingClientRect();
        return r.top <= y && r.bottom >= y;
      }));
    }
  };
  window.addEventListener('scroll', () => {
    if (!ticking) {
      ticking = true;
      window.requestAnimationFrame(update);
    }
  }, { passive: true });
  window.addEventListener('resize', update);
  update();
}

// Formularz listy w prototypie nie wysyła danych (w WordPressie podmienia go akcja dj_waitlist_form).
document.querySelectorAll('.dj-waitlist').forEach((form) => {
  if (form.getAttribute('action') === '#') form.addEventListener('submit', (event) => event.preventDefault());
});
