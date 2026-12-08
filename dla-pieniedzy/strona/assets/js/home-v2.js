/* Dla Pieniędzy: home-v2.js
   Odcinki VOD: strzałki przesuwają tor o kilka kafli (do krawędzi kafla), pasek postępu pokazuje pozycję.
   Myszą (v2.1.1): tor można chwycić i przeciągnąć, a złoty pasek działa jak suwak (chwyć albo kliknij w linię).
   Bez JS tor przewija się palcem, kółkiem i klawiaturą.
   Rytm tygodnia (v2.1.1): przy przewijaniu kropki zapalają się po kolei, światło zostaje na ostatniej. */

document.querySelectorAll('.dp-vod').forEach((section) => {
  const track = section.querySelector('[data-dp-vod-track]');
  if (!track) return;
  const items = Array.from(track.children);
  const prev = section.querySelector('[data-dp-vod="prev"]');
  const next = section.querySelector('[data-dp-vod="next"]');
  const bar = section.querySelector('[data-dp-vod-bar]');
  const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  let snapTimer;
  let moving = false;

  const maxScroll = () => Math.max(0, track.scrollWidth - track.clientWidth);
  // Pozycja kafla na torze, liczona od miejsca, w którym stoi pierwszy kafel
  const pos = (el) => el.offsetLeft - items[0].offsetLeft;

  const update = () => {
    const max = maxScroll();
    const x = track.scrollLeft;
    if (prev) prev.disabled = x <= 2;
    if (next) next.disabled = x >= max - 2;
    if (bar) {
      const w = Math.max(10, Math.min(100, (track.clientWidth / track.scrollWidth) * 100));
      bar.style.width = w + '%';
      bar.style.left = (max > 0 ? x / max : 0) * (100 - w) + '%';
    }
  };

  const go = (dir) => {
    const x = track.scrollLeft;
    const page = track.clientWidth * 0.85;
    let target;
    if (dir > 0) {
      const ahead = items.filter((el) => pos(el) > x + 4);
      const fits = ahead.filter((el) => pos(el) <= x + page);
      target = fits.length ? pos(fits[fits.length - 1]) : (ahead[0] ? pos(ahead[0]) : maxScroll());
    } else {
      const behind = items.filter((el) => pos(el) < x - 4 && pos(el) >= x - page);
      target = behind.length ? pos(behind[0]) : Math.max(0, x - page);
    }
    target = Math.max(0, Math.min(target, maxScroll()));
    // Safari: przyciąganie kafli w trakcie płynnego przewijania potrafi cofnąć tor, więc na czas ruchu je wyłączamy
    // Przyciąganie wraca dopiero, gdy tor stoi (150 ms bez zdarzenia scroll), inaczej przerwałoby animację
    moving = true;
    track.style.scrollSnapType = 'none';
    track.scrollTo({ left: target, behavior: reduced ? 'auto' : 'smooth' });
    settle();
  };
  const settle = () => {
    clearTimeout(snapTimer);
    snapTimer = setTimeout(() => {
      if (!moving) return;
      moving = false;
      track.style.scrollSnapType = '';
      update();
    }, 150);
  };

  // Przeciąganie toru myszą (dotyk przewija natywnie). Po przeciągnięciu kliknięcie w kafel nie otwiera odcinka.
  const fine = window.matchMedia('(pointer: fine)');
  let drag = null;
  let dragged = false;
  track.addEventListener('pointerdown', (e) => {
    if (e.pointerType !== 'mouse' || e.button !== 0 || !fine.matches) return;
    drag = { id: e.pointerId, x: e.clientX, left: track.scrollLeft, captured: false };
    dragged = false;
  });
  track.addEventListener('pointermove', (e) => {
    if (!drag || e.pointerId !== drag.id) return;
    const dx = e.clientX - drag.x;
    if (!drag.captured) {
      if (Math.abs(dx) < 6) return;
      drag.captured = true;
      dragged = true;
      track.setPointerCapture(e.pointerId);
      track.classList.add('is-dragging');
      track.style.scrollSnapType = 'none';
    }
    track.scrollLeft = drag.left - dx;
    e.preventDefault();
  });
  const endDrag = (e) => {
    if (!drag || (e && e.pointerId !== drag.id)) return;
    const wasCaptured = drag.captured;
    drag = null;
    if (!wasCaptured) return;
    track.classList.remove('is-dragging');
    // Po puszczeniu tor dojeżdża do najbliższego kafla
    const x = track.scrollLeft;
    let best = x;
    let bestD = Infinity;
    items.forEach((el) => {
      const d = Math.abs(pos(el) - x);
      if (d < bestD) { bestD = d; best = pos(el); }
    });
    moving = true;
    track.scrollTo({ left: Math.max(0, Math.min(best, maxScroll())), behavior: reduced ? 'auto' : 'smooth' });
    settle();
  };
  track.addEventListener('pointerup', endDrag);
  track.addEventListener('pointercancel', endDrag);
  track.addEventListener('lostpointercapture', endDrag);
  track.addEventListener('click', (e) => {
    if (dragged) { e.preventDefault(); e.stopPropagation(); dragged = false; }
  }, true);
  // Obrazki i linki nie mają się „odrywać” przy przeciąganiu
  track.addEventListener('dragstart', (e) => e.preventDefault());

  // Pasek postępu jako suwak: chwycenie złotego paska albo kliknięcie w linię przesuwa tor
  const rail = bar ? bar.parentElement : null;
  if (rail) {
    let railDrag = null;
    const railPos = (clientX) => {
      const r = rail.getBoundingClientRect();
      const w = bar.offsetWidth;
      const free = Math.max(1, r.width - w);
      return { r, w, free };
    };
    rail.addEventListener('pointerdown', (e) => {
      if (e.button !== 0) return;
      const { r, w, free } = railPos(e.clientX);
      const barLeft = bar.getBoundingClientRect().left - r.left;
      const onBar = e.clientX - r.left >= barLeft - 6 && e.clientX - r.left <= barLeft + w + 6;
      // Klik w linię obok paska: pasek centruje się pod kursorem i dalej można go ciągnąć
      const grab = onBar ? e.clientX - r.left - barLeft : w / 2;
      railDrag = { id: e.pointerId, grab };
      rail.setPointerCapture(e.pointerId);
      rail.classList.add('is-dragging');
      track.style.scrollSnapType = 'none';
      const ratio = Math.max(0, Math.min(1, (e.clientX - r.left - grab) / free));
      track.scrollLeft = ratio * maxScroll();
      e.preventDefault();
    });
    rail.addEventListener('pointermove', (e) => {
      if (!railDrag || e.pointerId !== railDrag.id) return;
      const { r, free } = railPos(e.clientX);
      const ratio = Math.max(0, Math.min(1, (e.clientX - r.left - railDrag.grab) / free));
      track.scrollLeft = ratio * maxScroll();
    });
    const endRail = (e) => {
      if (!railDrag || e.pointerId !== railDrag.id) return;
      railDrag = null;
      rail.classList.remove('is-dragging');
      track.style.scrollSnapType = '';
      update();
    };
    rail.addEventListener('pointerup', endRail);
    rail.addEventListener('pointercancel', endRail);
  }

  if (prev) prev.addEventListener('click', () => go(-1));
  if (next) next.addEventListener('click', () => go(1));
  track.addEventListener('scroll', () => { window.requestAnimationFrame(update); if (moving) settle(); }, { passive: true });
  window.addEventListener('resize', update);
  window.addEventListener('load', update);
  update();
});

// Rytm tygodnia: złota linia rośnie razem z przewijaniem, kropki zapalają się po kolei
// (pon-czw, piątek, weekend), światło zostaje na ostatniej. Ruch tylko do przodu.
// Bez JS zostaje stan z HTML (wyróżniony piątek), przy ograniczonym ruchu od razu stan końcowy.
document.querySelectorAll('.dp-week').forEach((week) => {
  const dots = Array.from(week.querySelectorAll('.dp-week__dot'));
  if (!dots.length) return;
  const items = dots.map((d) => d.closest('.dp-week__item'));
  const reducedMotion = document.documentElement.classList.contains('dp-reduced-motion')
    || window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  week.classList.add('dp-week--anim');

  let best = -1;
  const light = (n) => {
    if (n <= best) return;
    best = n;
    items.forEach((it, i) => {
      it.classList.toggle('is-lit', i <= n);
      it.classList.toggle('is-current', i === n);
    });
  };

  // Pozycja kropek wzdłuż linii (0..1)
  const dotsAt = (vertical) => {
    const wr = week.getBoundingClientRect();
    const span = (vertical ? wr.height : wr.width) || 1;
    return dots.map((d) => {
      const dr = d.getBoundingClientRect();
      return vertical ? (dr.top + dr.height / 2 - wr.top) / span : (dr.left + dr.width / 2 - wr.left) / span;
    });
  };
  const isVertical = () => getComputedStyle(week).gridTemplateColumns.split(' ').length < 2;

  if (reducedMotion) {
    const at = dotsAt(isVertical());
    week.style.setProperty('--dp-week-fill', String(at[at.length - 1]));
    light(items.length - 1);
    return;
  }

  let fill = 0;
  let ticking = false;
  const measure = () => {
    ticking = false;
    const vh = window.innerHeight;
    const r = week.getBoundingClientRect();
    const vertical = isVertical();
    let p;
    if (vertical) {
      // Telefon: kropka zapala się, gdy minie 65% wysokości okna (linia czytania)
      const at0 = dotsAt(true);
      const line = (vh * 0.65 - r.top) / Math.max(1, r.height);
      const lastAt = at0[at0.length - 1];
      p = Math.max(0, Math.min(1, (line - at0[0]) / Math.max(0.01, lastAt - at0[0])));
    } else {
      // Komputer: start, gdy góra listy minie 90% wysokości okna, koniec przy 35%
      const startY = vh * 0.9;
      const endY = vh * 0.35;
      p = Math.max(0, Math.min(1, (startY - r.top) / (startY - endY)));
    }
    if (p <= fill) return;
    fill = p;
    // Linia kończy się na ostatniej kropce
    const at = dotsAt(vertical);
    const last = at[at.length - 1];
    const first = at[0];
    const reach = first + (last - first) * p;
    week.style.setProperty('--dp-week-fill', String(reach));
    let n = -1;
    at.forEach((a, i) => { if (reach >= a - 0.002) n = i; });
    if (p > 0) n = Math.max(n, 0);
    light(n);
  };
  const onScroll = () => {
    if (ticking || fill >= 1) return;
    ticking = true;
    window.requestAnimationFrame(measure);
  };
  window.addEventListener('scroll', onScroll, { passive: true });
  window.addEventListener('resize', onScroll);
  measure();
});
