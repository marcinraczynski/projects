/* K+ PA – hero „Warstwy” (GSAP + ScrollTrigger, pliki lokalne).
   Wejście: zdjęcie węzła i zdanie wejściowe pojawiają się same. Dalej tylko scroll (scena sticky, scrub, bez snapowania):
   4 warstwy zdjęć ze słowami, finał z H1, leadem i przyciskami, ramka zwęża się do zaokrąglonego kontenera.
   Tryb animacji włącza klasa .hero-anim na <html> (ustawiana w <head>, gdy nie ma prefers-reduced-motion).
   Bez JS i przy reduced motion zostaje statyczny stan z CSS: kadr finałowy, wyblakłe słowa, pełny pasek. */
(function () {
  var hero = document.querySelector('.hero');
  if (!hero) return;
  var root = document.documentElement;
  var nav = document.querySelector('.nav');
  var gsap = window.gsap, ST = window.ScrollTrigger;
  var anim = root.classList.contains('hero-anim') && !!gsap && !!ST;
  if (!anim) root.classList.remove('hero-anim');

  /* ---------- Nawigacja: przezroczysta nad hero, białe tło po zjechaniu ---------- */
  /* Białe tło wraca, gdy ramka zaczyna się zwężać (tryb animacji) albo po lekkim scrollu (tryb statyczny),
     żeby H1 nie wchodziło pod menu. */
  var statement = document.querySelector('.statement');
  var solidAt = 40;
  function navState() {
    if (!nav) return;
    var edge = statement ? statement.getBoundingClientRect().top : hero.getBoundingClientRect().bottom;
    nav.classList.toggle('nav--over', edge > nav.offsetHeight && window.scrollY < solidAt);
  }
  window.addEventListener('scroll', navState, { passive: true });
  window.addEventListener('resize', navState);
  navState();

  /* ---------- Zdanie pod hero: słowa zapalają się na granatowo ---------- */
  var text = document.querySelector('.statement__text');
  if (text && anim) {
    text.innerHTML = text.innerHTML.split(' ').map(function (w) { return '<span>' + w + '</span>'; }).join(' ');
    var ws = Array.prototype.slice.call(text.querySelectorAll('span'));
    ST.create({
      trigger: text, start: 'top 85%', end: 'bottom 45%', scrub: true,
      onUpdate: function (s) {
        var k = Math.round(s.progress * ws.length);
        ws.forEach(function (w, i) { w.classList.toggle('is-on', i < k); });
      }
    });
  }

  if (!anim) return;
  gsap.registerPlugin(ST);

  var $ = function (s) { return hero.querySelector(s); };
  var $$ = function (s) { return Array.prototype.slice.call(hero.querySelectorAll(s)); };
  var shots = $$('.hero__shot--layer'), last = $('.hero__shot--final'), s0 = $('.hero__shot--intro');
  var wd = $$('.hero__word'), sg = $$('.hero__layer');
  var fills = sg.map(function (s) { return s.querySelector('b i'); });
  var N = wd.length;
  var img = function (el) { return el.querySelector('img'); };
  var setOn = function (i) { sg.forEach(function (s, k) { s.classList.toggle('is-on', k <= i); }); };

  gsap.set('.hero__title', { y: 30 });
  gsap.set('.hero__frame', { clipPath: 'inset(0px 0px 0px 0px round 0px)' });

  /* Wejście bez przewijania: animacja na dzieciach .hero__intro (znikanie przy scrollu jest na kontenerze). */
  gsap.timeline()
    .to(s0, { opacity: 1, duration: 1.1, ease: 'power1.out' })
    .to(img(s0), { scale: 1.05, duration: 2.6, ease: 'power2.out' }, 0)
    .fromTo('.hero__intro p, .hero__hint', { opacity: 0, y: 18 }, { opacity: 1, y: 0, duration: .9, ease: 'power3.out', stagger: .25 }, .4);

  var tl = gsap.timeline({ scrollTrigger: { trigger: hero, start: 'top top', end: 'bottom bottom', scrub: .7 } });
  tl.fromTo('.hero__intro', { opacity: 1, y: 0 }, { opacity: 0, y: -30, duration: .35, immediateRender: false }, 0)
    .to(img(s0), { scale: 1, duration: .5, ease: 'none' }, 0);

  tl.addLabel('s0', .3);
  tl.to(shots[0], { opacity: 1, duration: .5, ease: 'power1.inOut' }, 's0')
    .fromTo(img(shots[0]), { scale: 1.14 }, { scale: 1, duration: 1.3, ease: 'none' }, 's0')
    .fromTo(wd[0], { opacity: 0, y: 50 }, { opacity: 1, y: 0, duration: .5, ease: 'power3.out' }, 's0')
    .call(function () { setOn(0); }, null, 's0')
    .fromTo(fills[0], { scaleX: 0 }, { scaleX: 1, duration: 1, ease: 'none' }, 's0');

  for (var i = 1; i < N; i++) {
    (function (i) {
      var t = 's' + i;
      tl.addLabel(t);
      tl.to(wd[i - 1], { opacity: .16, duration: .35 }, t)
        .to(shots[i], { opacity: 1, duration: .5, ease: 'power1.inOut' }, t)
        .fromTo(img(shots[i]), { scale: 1.14 }, { scale: 1, duration: 1.3, ease: 'none' }, t)
        .fromTo(wd[i], { opacity: 0, y: 50 }, { opacity: 1, y: 0, duration: .5, ease: 'power3.out' }, t + '+=.15')
        .call(function () { setOn(i); }, null, t + '+=.1')
        .fromTo(fills[i], { scaleX: 0 }, { scaleX: 1, duration: 1, ease: 'none' }, t);
    })(i);
  }

  /* Finał: słowa odpływają, wchodzi kadr finałowy, H1, lead i przyciski; ramka zwęża się do kontenera. */
  tl.addLabel('end', '+=.6');
  tl.to(wd, { opacity: .12, duration: .5 }, 'end')
    .to(last, { opacity: 1, duration: .7 }, 'end')
    .fromTo(img(last), { scale: 1.1 }, { scale: 1, duration: 1.4, ease: 'none' }, 'end')
    .to(wd, { y: -30, opacity: 0, stagger: .05, duration: .5 }, 'end+=.3')
    .to('.hero__title', { opacity: 1, y: 0, duration: .6, ease: 'power3.out' }, 'end+=.35')
    .fromTo('.hero__more', { opacity: 0, y: 16 }, { opacity: 1, y: 0, duration: .5 }, 'end+=.6')
    .to('.hero__veil', { opacity: 1, duration: .6 }, 'end')
    .to('.hero__shade', { opacity: 0, duration: .6 }, 'end')
    .addLabel('done', '+=.6')
    .to('.hero__frame', { clipPath: 'inset(24px 24px 24px 24px round 16px)', duration: .6, ease: 'none' }, 'done')
    .to('.hero__layers', { opacity: 0, duration: .3 }, 'done');

  function setSolidAt() {
    var st = tl.scrollTrigger;
    solidAt = st.start + (st.end - st.start) * (tl.labels.done / tl.duration()) + 24;
    navState();
  }
  ST.addEventListener('refresh', setSolidAt);
  setSolidAt();

  /* Pasek tematów: klik przewija płynnie do początku warstwy. */
  sg.forEach(function (s, i) {
    s.addEventListener('click', function () {
      var st = tl.scrollTrigger;
      var pos = st.start + (st.end - st.start) * (tl.labels['s' + i] / tl.duration());
      window.scrollTo({ top: pos + 2, behavior: 'smooth' });
    });
  });

  /* Zdjęcia doładowane po pierwszym: przelicz pozycje. */
  window.addEventListener('load', function () { ST.refresh(); navState(); });
})();
