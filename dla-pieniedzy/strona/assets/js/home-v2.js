/* Dla Pieniędzy: home-v2.js
   Odcinki VOD: strzałki przesuwają tor o kilka kafli (do krawędzi kafla), pasek postępu pokazuje pozycję.
   Bez JS tor przewija się palcem, kółkiem i klawiaturą. */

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

  if (prev) prev.addEventListener('click', () => go(-1));
  if (next) next.addEventListener('click', () => go(1));
  track.addEventListener('scroll', () => { window.requestAnimationFrame(update); if (moving) settle(); }, { passive: true });
  window.addEventListener('resize', update);
  window.addEventListener('load', update);
  update();
});
