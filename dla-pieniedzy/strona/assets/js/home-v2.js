/* Dla Pieniędzy: home-v2.js
   Odcinki VOD: strzałki przewijają tor o szerokość widoku, pasek postępu pokazuje pozycję.
   Bez JS tor przewija się palcem, kółkiem i klawiaturą (scroll-snap). */

document.querySelectorAll('.dp-vod').forEach((section) => {
  const track = section.querySelector('[data-dp-vod-track]');
  if (!track) return;
  const prev = section.querySelector('[data-dp-vod="prev"]');
  const next = section.querySelector('[data-dp-vod="next"]');
  const bar = section.querySelector('[data-dp-vod-bar]');
  const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  const update = () => {
    const max = track.scrollWidth - track.clientWidth;
    const p = max > 0 ? track.scrollLeft / max : 0;
    if (prev) prev.disabled = track.scrollLeft <= 2;
    if (next) next.disabled = track.scrollLeft >= max - 2;
    if (bar) {
      const w = Math.max(10, Math.min(100, (track.clientWidth / track.scrollWidth) * 100));
      bar.style.width = w + '%';
      bar.style.left = (p * (100 - w)) + '%';
    }
  };
  const go = (dir) => track.scrollBy({ left: dir * track.clientWidth * 0.8, behavior: reduced ? 'auto' : 'smooth' });
  if (prev) prev.addEventListener('click', () => go(-1));
  if (next) next.addEventListener('click', () => go(1));
  track.addEventListener('scroll', () => window.requestAnimationFrame(update), { passive: true });
  window.addEventListener('resize', update);
  update();
});
