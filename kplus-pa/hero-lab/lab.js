/* K+ PA – laboratorium hero: wspólny „odtwarzacz” pętli.
   Lab.film({chapters:[{dur:ms}], onFrame(t, ci, p), onChapter(ci)})
   t = czas od startu pętli (ms), ci = indeks rozdziału, p = postęp rozdziału 0..1.
   Pętla stoi poza ekranem i w ukrytej karcie; prefers-reduced-motion: kadr końcowy, bez ruchu. */
window.Lab = (function () {
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function canvas(el) {
    var c = document.createElement('canvas'); el.appendChild(c);
    var ctx = c.getContext('2d'), st = { c: c, ctx: ctx, w: 0, h: 0, dpr: 1 };
    function fit() {
      var r = el.getBoundingClientRect(), d = Math.min(window.devicePixelRatio || 1, 2);
      st.w = r.width; st.h = r.height; st.dpr = d;
      c.width = Math.round(r.width * d); c.height = Math.round(r.height * d);
      ctx.setTransform(d, 0, 0, d, 0, 0);
      if (st.onResize) st.onResize();
    }
    fit(); new ResizeObserver(fit).observe(el);
    return st;
  }

  function film(o) {
    var chs = o.chapters, total = chs.reduce(function (a, c) { return a + c.dur; }, 0);
    var starts = []; chs.reduce(function (a, c, i) { starts[i] = a; return a + c.dur; }, 0);
    var btns = [].slice.call(document.querySelectorAll('.lab-ch'));
    var pause = document.querySelector('.lab-pause');
    var root = o.root || document.querySelector('.lab-box');
    var t = 0, last = 0, playing = !reduce, visible = true, ci = -1, userPaused = reduce;

    function chapterAt(tt) { for (var i = chs.length - 1; i >= 0; i--) if (tt >= starts[i]) return i; return 0; }
    function setChapter(i) {
      if (i === ci) return; ci = i;
      btns.forEach(function (b, k) {
        b.classList.toggle('is-on', k === i); b.classList.toggle('is-done', k < i);
        b.setAttribute('aria-current', k === i ? 'step' : 'false');
        b.querySelector('.topic__bar i').style.transform = k < i ? 'scaleX(1)' : 'scaleX(0)';
      });
      if (o.onChapter) o.onChapter(i);
    }
    function frame(now) {
      var dt = last ? Math.min(now - last, 50) : 16; last = now;
      if (playing && visible) { t = (t + dt) % total; }
      var i = chapterAt(t), p = (t - starts[i]) / chs[i].dur;
      setChapter(i);
      var bar = btns[i] && btns[i].querySelector('.topic__bar i');
      if (bar) bar.style.transform = 'scaleX(' + p.toFixed(4) + ')';
      o.onFrame(t, i, p, dt, playing && visible);
      raf = requestAnimationFrame(frame);
    }
    var raf;
    btns.forEach(function (b, k) { b.addEventListener('click', function () { t = starts[k] + 1; if (o.onSeek) o.onSeek(k); }); });
    if (pause) pause.addEventListener('click', function () {
      userPaused = !userPaused; playing = !userPaused; pause.setAttribute('aria-pressed', String(userPaused));
      pause.setAttribute('aria-label', userPaused ? 'Wznów animację' : 'Zatrzymaj animację');
    });
    if (reduce) { t = o.restAt != null ? o.restAt : total - 1; if (pause) { pause.setAttribute('aria-pressed', 'true'); pause.setAttribute('aria-label', 'Wznów animację'); } }
    new IntersectionObserver(function (e) { visible = e[0].isIntersecting; }).observe(root);
    document.addEventListener('visibilitychange', function () { visible = !document.hidden; });
    raf = requestAnimationFrame(frame);
    return { get t() { return t; }, total: total, starts: starts };
  }

  /* Pomocnicze */
  function ease(x) { return x < 0 ? 0 : x > 1 ? 1 : 1 - Math.pow(1 - x, 3); }
  function inout(x) { x = x < 0 ? 0 : x > 1 ? 1 : x; return x < .5 ? 4 * x * x * x : 1 - Math.pow(-2 * x + 2, 3) / 2; }
  function clamp(x, a, b) { return x < a ? a : x > b ? b : x; }
  function mix(a, b, x) { return a + (b - a) * x; }
  function seg(t, a, b) { return clamp((t - a) / (b - a), 0, 1); }

  /* Szum simplex 3D (Stefan Gustavson, domena publiczna), skrócony */
  var noise3 = (function () {
    var g = [[1,1,0],[-1,1,0],[1,-1,0],[-1,-1,0],[1,0,1],[-1,0,1],[1,0,-1],[-1,0,-1],[0,1,1],[0,-1,1],[0,1,-1],[0,-1,-1]];
    var p = [], perm = new Array(512), s = 7;
    for (var i = 0; i < 256; i++) p[i] = i;
    for (i = 255; i > 0; i--) { s = (s * 16807) % 2147483647; var j = s % (i + 1), q = p[i]; p[i] = p[j]; p[j] = q; }
    for (i = 0; i < 512; i++) perm[i] = p[i & 255];
    var F3 = 1 / 3, G3 = 1 / 6;
    return function (x, y, z) {
      var n0, n1, n2, n3, s = (x + y + z) * F3, i = Math.floor(x + s), j = Math.floor(y + s), k = Math.floor(z + s);
      var t = (i + j + k) * G3, x0 = x - i + t, y0 = y - j + t, z0 = z - k + t, i1, j1, k1, i2, j2, k2;
      if (x0 >= y0) { if (y0 >= z0) { i1=1;j1=0;k1=0;i2=1;j2=1;k2=0; } else if (x0 >= z0) { i1=1;j1=0;k1=0;i2=1;j2=0;k2=1; } else { i1=0;j1=0;k1=1;i2=1;j2=0;k2=1; } }
      else { if (y0 < z0) { i1=0;j1=0;k1=1;i2=0;j2=1;k2=1; } else if (x0 < z0) { i1=0;j1=1;k1=0;i2=0;j2=1;k2=1; } else { i1=0;j1=1;k1=0;i2=1;j2=1;k2=0; } }
      var x1=x0-i1+G3,y1=y0-j1+G3,z1=z0-k1+G3,x2=x0-i2+2*G3,y2=y0-j2+2*G3,z2=z0-k2+2*G3,x3=x0-1+3*G3,y3=y0-1+3*G3,z3=z0-1+3*G3;
      var ii=i&255,jj=j&255,kk=k&255;
      function c(tx,gx,xx,yy,zz){var tt=.6-xx*xx-yy*yy-zz*zz;if(tt<0)return 0;var gg=g[gx%12];tt*=tt;return tt*tt*(gg[0]*xx+gg[1]*yy+gg[2]*zz);}
      n0=c(0,perm[ii+perm[jj+perm[kk]]],x0,y0,z0);
      n1=c(0,perm[ii+i1+perm[jj+j1+perm[kk+k1]]],x1,y1,z1);
      n2=c(0,perm[ii+i2+perm[jj+j2+perm[kk+k2]]],x2,y2,z2);
      n3=c(0,perm[ii+1+perm[jj+1+perm[kk+1]]],x3,y3,z3);
      return 32*(n0+n1+n2+n3);
    };
  })();

  return { reduce: reduce, canvas: canvas, film: film, ease: ease, inout: inout, clamp: clamp, mix: mix, seg: seg, noise3: noise3 };
})();
