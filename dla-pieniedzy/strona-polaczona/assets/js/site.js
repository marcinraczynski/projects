/* Dla Pieniędzy: site.js
   Wspólne skrypty serwisu. Zwiastun dziennika na stronie głównej: trzy widoki dziennika 3D
   (0 okładka, 1 otwarty, 2 przewrócona kartka) przełączane kropkami, kliknięciem w dziennik
   i strzałkami. Przy pierwszym wejściu w kadr dziennik otwiera się z okładki.
   Bez JS widać otwarty dziennik (widok 1) i nie ma kropek. */

document.querySelectorAll('[data-dp-jt]').forEach((viewer) => {
  const dots = [...viewer.querySelectorAll('.dp-jt__dot')];
  const captions = [...viewer.querySelectorAll('[data-caption]')];
  const book = viewer.querySelector('.dp-jt__book');
  const count = dots.length;
  let view = Number(viewer.dataset.view) || 0;

  const show = (next) => {
    view = (next + count) % count;
    viewer.dataset.view = String(view);
    dots.forEach((d, i) => d.setAttribute('aria-pressed', String(i === view)));
    captions.forEach((c, i) => { c.hidden = i !== view; });
  };

  dots.forEach((dot, i) => {
    dot.addEventListener('click', () => show(i));
    dot.addEventListener('keydown', (event) => {
      const step = { ArrowRight: 1, ArrowLeft: -1 }[event.key];
      if (!step) return;
      event.preventDefault();
      show(view + step);
      dots[view].focus();
    });
  });
  if (book) book.addEventListener('click', () => show(view + 1));

  // Wejście: zamknięty dziennik otwiera się, gdy sekcja pojawi się na ekranie.
  const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (!reduced && 'IntersectionObserver' in window && viewer.getBoundingClientRect().top > window.innerHeight) {
    show(0);
    const io = new IntersectionObserver((entries) => {
      if (!entries[0].isIntersecting) return;
      io.disconnect();
      window.setTimeout(() => { if (view === 0) show(1); }, 700);
    }, { rootMargin: '0px 0px -25% 0px' });
    io.observe(viewer);
  }
});
