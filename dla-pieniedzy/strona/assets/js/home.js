/* Dla Pieniędzy: home.js
   Etap 1: tylko znacznik obecności JS. Animacje dochodzą w etapie 3,
   bez nich strona jest w pełni czytelna. */

const root = document.documentElement;

root.classList.add('dp-js');

if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
  root.classList.add('dp-reduced-motion');
}

// Nagłówek: tło pojawia się, gdy pasek ogłoszeń zniknie z ekranu.
const header = document.querySelector('.dp-header');
if (header) {
  let ticking = false;
  const update = () => {
    // top z CSS: 0 albo wysokość paska admina WordPressa
    const stickTop = parseFloat(window.getComputedStyle(header).top) || 0;
    header.classList.toggle('is-scrolled', header.getBoundingClientRect().top <= stickTop + 0.5 && window.scrollY > 0);
    ticking = false;
  };
  window.addEventListener('scroll', () => {
    if (!ticking) {
      ticking = true;
      window.requestAnimationFrame(update);
    }
  }, { passive: true });
  update();
}

// Menu mobilne: otwiera je sam HTML (popover), JS tylko zamyka panel po wyborze sekcji
// i gdy okno zrobi się szersze niż widok mobilny.
const menu = document.getElementById('dp-menu');
if (menu && typeof menu.hidePopover === 'function') {
  const close = () => {
    if (menu.matches(':popover-open')) menu.hidePopover();
  };
  menu.querySelectorAll('a').forEach((link) => link.addEventListener('click', close));
  window.matchMedia('(min-width: 961px)').addEventListener('change', (event) => {
    if (event.matches) close();
  });
}

// Tekst wypełniany słowo po słowie przy przewijaniu ([data-dp-scrub]).
// Bez JS, przy ograniczonym ruchu albo bez color-mix() tekst jest od razu w pełnym kolorze.
const SCRUB_START = 0.85;  // akapit zaczyna się wypełniać, gdy jego góra mija 85% wysokości okna
const SCRUB_END = 0.4;     // i kończy, gdy jego dół dochodzi do 40% wysokości okna
const SCRUB_SOFT = 3;      // na ilu słowach rozkłada się miękkie przejście

// Wywołuje update() przy przewijaniu (raz na klatkę), ale tylko gdy element jest blisko ekranu.
function whileNear(el, update) {
  let queued = false;
  const run = () => {
    queued = false;
    update();
  };
  const onScroll = () => {
    if (!queued) {
      queued = true;
      window.requestAnimationFrame(run);
    }
  };
  new IntersectionObserver((entries) => {
    const method = entries[0].isIntersecting ? 'addEventListener' : 'removeEventListener';
    window[method]('scroll', onScroll, { passive: true });
    window[method]('resize', onScroll);
    update();
  }, { rootMargin: '20% 0px' }).observe(el);
  update();
}

function initScrub(el) {
  const words = [];
  const walker = document.createTreeWalker(el, NodeFilter.SHOW_TEXT);
  const nodes = [];
  while (walker.nextNode()) nodes.push(walker.currentNode);
  nodes.forEach((node) => {
    // Dzielimy na każdej spacji. Twarde spacje zostają w tekście między słowami,
    // więc łamanie linii się nie zmienia.
    const parts = node.textContent.split(/([ \u00a0]+)/);
    const frag = document.createDocumentFragment();
    parts.forEach((part) => {
      if (!part) return;
      if (/^[ \u00a0]+$/.test(part)) {
        frag.append(part);
        return;
      }
      const span = document.createElement('span');
      span.className = 'dp-word';
      span.textContent = part;
      frag.append(span);
      words.push({ span, value: -1 });
    });
    node.replaceWith(frag);
  });
  el.classList.add('is-scrub');

  const total = words.length + SCRUB_SOFT;
  whileNear(el, () => {
    const rect = el.getBoundingClientRect();
    const vh = window.innerHeight;
    const startY = vh * SCRUB_START;           // pozycja góry akapitu na starcie
    const endY = vh * SCRUB_END - rect.height; // pozycja góry akapitu na końcu
    const progress = Math.min(1, Math.max(0, (startY - rect.top) / (startY - endY)));
    const head = progress * total;
    words.forEach((w, i) => {
      const v = Math.round(Math.min(1, Math.max(0, (head - i) / SCRUB_SOFT)) * 100) / 100;
      if (v !== w.value) {
        w.value = v;
        w.span.style.setProperty('--p', v);
      }
    });
  });
}

if (!root.classList.contains('dp-reduced-motion') && window.CSS && CSS.supports('color', 'color-mix(in srgb, red 50%, blue)')) {
  document.querySelectorAll('[data-dp-scrub]').forEach(initScrub);
}

// ---------------------------------------------------------------------------
// Animacje przy przewijaniu. Elementy widoczne już w chwili startu skryptu nie są
// chowane, więc opóźnione ładowanie JS (LiteSpeed) nie powoduje mignięcia treści.

const motionOk = !root.classList.contains('dp-reduced-motion') && 'IntersectionObserver' in window;
const inViewport = (el) => {
  const r = el.getBoundingClientRect();
  return r.top < window.innerHeight && r.bottom > 0;
};
const isEarly = () => performance.now() < 2500; // skrypt wystartował razem ze stroną

// Wejście bloków: fade + 24 px, kolejne elementy z małym opóźnieniem.
if (motionOk) {
  const items = [...document.querySelectorAll('[data-dp-reveal]')].filter((el) => !inViewport(el));
  items.forEach((el) => el.classList.add('dp-reveal'));
  const io = new IntersectionObserver((entries) => {
    entries
      .filter((e) => e.isIntersecting)
      .map((e) => e.target)
      .sort((a, b) => (a.compareDocumentPosition(b) & Node.DOCUMENT_POSITION_FOLLOWING ? -1 : 1))
      .forEach((el, i) => {
        io.unobserve(el);
        el.style.transitionDelay = `${Math.min(i, 5) * 90}ms`;
        el.classList.add('is-in');
        window.setTimeout(() => { el.style.transitionDelay = ''; }, 1500);
      });
  }, { rootMargin: '0px 0px -8% 0px', threshold: 0.12 });
  items.forEach((el) => io.observe(el));
}

// Liczniki: od 0 do wartości, z zachowaniem formatu („1,3 mln”, „+275 mln”, „od 2017”).
const COUNT_MS = 1800;
function prepareCount(el) {
  const text = el.textContent;
  const m = text.match(/^(\D*?)(\d+(?:,\d+)?)(.*)$/s);
  if (!m) return null;
  const [, pre, num, post] = m;
  const decimals = (num.split(',')[1] || '').length;
  const target = parseFloat(num.replace(',', '.'));
  const from = target >= 1900 && target <= 2100 ? 2000 : 0; // rok liczymy od 2000, nie od zera
  const format = (v) => pre + v.toFixed(decimals).replace('.', ',') + post;
  return { text, from, target, format };
}
function runCount(el, c, delay) {
  let t0 = 0;
  const step = (now) => {
    if (!t0) t0 = now + delay;
    const t = Math.min(1, Math.max(0, (now - t0) / COUNT_MS));
    const eased = 1 - Math.pow(1 - t, 4);
    el.textContent = t >= 1 ? c.text : c.format(c.from + (c.target - c.from) * eased);
    if (t < 1) window.requestAnimationFrame(step);
  };
  window.requestAnimationFrame(step);
}
if (motionOk) {
  const counters = [...document.querySelectorAll('[data-dp-count]')]
    .filter((el) => isEarly() || !inViewport(el))
    .map((el) => ({ el, c: prepareCount(el) }))
    .filter((o) => o.c);
  counters.forEach(({ el, c }) => { el.textContent = c.format(c.from); });
  const io = new IntersectionObserver((entries) => {
    entries.forEach((e) => {
      if (!e.isIntersecting) return;
      io.unobserve(e.target);
      const o = counters.find((x) => x.el === e.target);
      // Na starcie strony liczniki czekają, aż wjedzie hero.
      runCount(o.el, o.c, isEarly() ? 700 : 0);
    });
  }, { threshold: 0.6 });
  counters.forEach(({ el }) => io.observe(el));
}

// 90 dni: kółka kroków 01–05 zapalają się kolejno przy wejściu sekcji.
if (motionOk) {
  document.querySelectorAll('[data-dp-steps]').forEach((list) => {
    // Kroki zapalają się zawsze przy wejściu w kadr, także gdy strona otworzyła się na tej sekcji.
    list.classList.add('dp-steps--armed');
    const io = new IntersectionObserver((entries) => {
      if (!entries[0].isIntersecting) return;
      io.disconnect();
      list.classList.add('is-lit');
    }, { rootMargin: '0px 0px -22% 0px', threshold: 1 });
    io.observe(list);
  });
}

// Komety na okręgach: cykl startuje od nowa, gdy sekcja wejdzie w kadr, więc pierwsza
// kometa leci od razu po przewinięciu. Poza ekranem animacje są wstrzymane.
if (motionOk && typeof Element.prototype.getAnimations === 'function') {
  document.querySelectorAll('[data-dp-comets]').forEach((section) => {
    const comets = [...section.querySelectorAll('.dp-comet')];
    const animations = () => comets.flatMap((el) => el.getAnimations());
    animations().forEach((a) => a.pause());
    new IntersectionObserver((entries) => {
      if (entries[0].isIntersecting) {
        animations().forEach((a) => {
          a.currentTime = 0;
          a.play();
        });
      } else {
        animations().forEach((a) => a.pause());
      }
    }, { threshold: 0.2 }).observe(section);
  });
}

// Współpraca: złota linia rośnie z przewijaniem, a kroki zapalają się, gdy linia do nich dojdzie.
const TIMELINE_MARK = 0.62; // poziom okna (od góry), do którego „dochodzi” linia
if (motionOk) {
  document.querySelectorAll('[data-dp-timeline]').forEach((tl) => {
    const line = tl.querySelector('.dp-timeline__line');
    const fill = tl.querySelector('.dp-timeline__fill');
    const steps = [...tl.querySelectorAll('.dp-timeline__item')].map((item) => ({
      item,
      dot: item.querySelector('.dp-timeline__dot'),
      lit: null
    }));
    if (!line || !fill) return;
    tl.classList.add('dp-timeline--armed');
    whileNear(tl, () => {
      const mark = window.innerHeight * TIMELINE_MARK;
      const r = line.getBoundingClientRect();
      const p = Math.min(1, Math.max(0, (mark - r.top) / r.height));
      fill.style.transform = `scaleY(${p.toFixed(4)})`;
      steps.forEach((s) => {
        const d = s.dot.getBoundingClientRect();
        const lit = d.top + d.height / 2 < mark;
        if (lit !== s.lit) {
          s.lit = lit;
          s.item.classList.toggle('is-lit', lit);
        }
      });
    });
  });
}

// Formularz w prototypie nie wysyła danych (w WordPressie podmienia go akcja dp_newsletter_form).
const form = document.querySelector('.dp-nl-form');
if (form && form.getAttribute('action') === '#') {
  form.addEventListener('submit', (event) => event.preventDefault());
}
