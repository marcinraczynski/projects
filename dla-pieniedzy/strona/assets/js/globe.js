/* Dla Pieniędzy: globe.js
   Żywe tło hero: kula z kontynentami z kropek, sieć połączeń i przepływ
   punktów po łukach. Canvas 2D, bez bibliotek.

   Użycie: element z atrybutem data-dp-globe="ścieżka/do/land-mask.png",
   wewnątrz obraz zastępczy .dp-hero__globe (zostaje, gdy ruch jest
   ograniczony, canvas nie działa albo skrypt się nie załadował). */

const DEG = Math.PI / 180;
const GOLD = '198, 160, 106';
const FRAME_MS = 1000 / 30;          // spokojna animacja: 30 klatek wystarczy
const SPIN_DEG_PER_S = 0.6;          // pełny obrót w ok. 10 minut
const TILT = 10 * DEG;               // lekkie pochylenie w stronę widza
const START_LON = 32;                // na starcie Warszawa po lewej od środka kadru
const PARALLAX = { x: 6, y: 4 };     // maks. przesunięcie za myszą (px)
const PAD = 12;                      // zapas warstwy tła na paralaksę
const GLOBE_OPACITY = 1;             // przygaszenie jest już w kolorach rysunku i w cieniu .dp-hero__shade

// Węzły sieci [szerokość, długość]. Warszawa jest pierwsza i delikatnie wyróżniona.
const CITIES = [
  [52.23, 21.01],
  [51.5, -0.13], [48.86, 2.35], [52.52, 13.4], [50.11, 8.68], [40.42, -3.7], [41.9, 12.5],
  [59.33, 18.07], [59.91, 10.75], [60.17, 24.94], [50.45, 30.52], [41.0, 28.98], [37.98, 23.73],
  [48.2, 16.37], [47.37, 8.54], [52.37, 4.9], [53.35, -6.26], [38.72, -9.14], [64.15, -21.94],
  [55.75, 37.62], [44.43, 26.1], [50.08, 14.44], [55.68, 12.57], [45.46, 9.19], [47.5, 19.04],
  [54.69, 25.28], [25.2, 55.27], [24.71, 46.68], [32.08, 34.78], [30.04, 31.24], [33.57, -7.59],
  [6.52, 3.38], [-1.29, 36.82], [-26.2, 28.05], [35.69, 51.39], [43.24, 76.89], [41.3, 69.24],
  [19.08, 72.88], [28.61, 77.21], [1.35, 103.82], [22.32, 114.17], [31.23, 121.47], [39.9, 116.4],
  [35.68, 139.69], [37.57, 126.98], [55.03, 82.92], [56.84, 60.6], [47.89, 106.9], [13.75, 100.5],
  [-6.2, 106.85], [-33.87, 151.21], [43.12, 131.89], [62.03, 129.73], [40.71, -74.0], [43.65, -79.38],
  [41.88, -87.63], [38.9, -77.04], [25.76, -80.19], [29.76, -95.37], [34.05, -118.24], [37.77, -122.42],
  [49.28, -123.12], [19.43, -99.13], [-23.55, -46.63], [-34.6, -58.38], [4.71, -74.07], [-12.05, -77.04],
  [45.5, -73.57], [61.22, -149.9], [64.18, -51.69], [51.05, -114.07], [14.69, -17.44], [9.03, 38.74],
  [36.8, 10.18], [69.65, 18.96], [67.86, 33.08]
];

const toVec = (lat, lon) => {
  const p = lat * DEG;
  const l = lon * DEG;
  return [Math.cos(p) * Math.sin(l), Math.sin(p), Math.cos(p) * Math.cos(l)];
};
const dot3 = (a, b) => a[0] * b[0] + a[1] * b[1] + a[2] * b[2];
const easeInOut = (t) => (t < 0.5 ? 2 * t * t : 1 - Math.pow(-2 * t + 2, 2) / 2);
const easeOut = (t) => 1 - Math.pow(1 - t, 3);

// Deterministyczny los dla stałej siatki (ten sam wygląd przy każdym wejściu).
function seeded(seed) {
  let s = seed >>> 0;
  return () => {
    s = (s + 0x6D2B79F5) >>> 0;
    let t = s;
    t = Math.imul(t ^ (t >>> 15), t | 1);
    t ^= t + Math.imul(t ^ (t >>> 7), t | 61);
    return ((t ^ (t >>> 14)) >>> 0) / 4294967296;
  };
}

// Punkty łuku po wielkim kole, opcjonalnie uniesione nad powierzchnię.
function greatCircle(a, b, samples, lift) {
  const omega = Math.acos(Math.min(1, Math.max(-1, dot3(a, b))));
  const sinO = Math.sin(omega) || 1;
  const out = new Float32Array((samples + 1) * 3);
  for (let i = 0; i <= samples; i++) {
    const t = i / samples;
    const ka = Math.sin((1 - t) * omega) / sinO;
    const kb = Math.sin(t * omega) / sinO;
    const r = 1 + lift * Math.sin(Math.PI * t);
    out[i * 3] = (ka * a[0] + kb * b[0]) * r;
    out[i * 3 + 1] = (ka * a[1] + kb * b[1]) * r;
    out[i * 3 + 2] = (ka * a[2] + kb * b[2]) * r;
  }
  return out;
}

function makeSprite() {
  const c = document.createElement('canvas');
  c.width = c.height = 64;
  const g = c.getContext('2d');
  const grad = g.createRadialGradient(32, 32, 0, 32, 32, 32);
  grad.addColorStop(0, 'rgba(255, 240, 210, 1)');
  grad.addColorStop(0.18, `rgba(${GOLD}, .75)`);
  grad.addColorStop(0.5, `rgba(${GOLD}, .18)`);
  grad.addColorStop(1, `rgba(${GOLD}, 0)`);
  g.fillStyle = grad;
  g.fillRect(0, 0, 64, 64);
  return c;
}

function loadMask(src) {
  return new Promise((resolve, reject) => {
    const img = new Image();
    img.decoding = 'async';
    img.onload = () => {
      // Pomniejszenie z wygładzaniem zaciera cienkie granice państw na masce.
      const w = 512;
      const h = 256;
      const c = document.createElement('canvas');
      c.width = w;
      c.height = h;
      const g = c.getContext('2d', { willReadFrequently: true });
      g.drawImage(img, 0, 0, w, h);
      const data = g.getImageData(0, 0, w, h).data;
      resolve((lat, lon) => {
        const x = Math.min(w - 1, Math.max(0, Math.floor(((lon + 180) / 360) * w)));
        const y = Math.min(h - 1, Math.max(0, Math.floor(((90 - lat) / 180) * h)));
        return data[(y * w + x) * 4] > 110;
      });
    };
    img.onerror = reject;
    img.src = src;
  });
}

// Kropki lądów: równe odstępy na kuli, gęstość dobrana do promienia na ekranie.
function buildLand(isLand, stepDeg) {
  const pts = [];
  for (let lat = -58; lat <= 84; lat += stepDeg) {
    const n = Math.max(1, Math.round((360 * Math.cos(lat * DEG)) / stepDeg));
    for (let i = 0; i < n; i++) {
      const lon = -180 + ((i + 0.5) * 360) / n;
      if (isLand(lat, lon)) pts.push(...toVec(lat, lon));
    }
  }
  return new Float32Array(pts);
}

function buildNetwork() {
  const nodes = CITIES.map(([lat, lon]) => toVec(lat, lon));
  // Węzły w gęstych regionach (Europa) dostają mniejszą wagę przy losowaniu łuków,
  // dzięki temu sieć rozkłada się równo po widocznej półkuli.
  const weight = nodes.map((a) => 1 / nodes.filter((b) => dot3(a, b) > Math.cos(15 * DEG)).length);

  const edges = [];
  const seen = new Set();
  const addEdge = (i, j, lift) => {
    const key = i < j ? `${i}-${j}` : `${j}-${i}`;
    if (seen.has(key)) return;
    seen.add(key);
    edges.push({ pts: greatCircle(nodes[i], nodes[j], 18, lift), long: lift > 0 });
  };
  nodes.forEach((a, i) => {
    nodes
      .map((b, j) => ({ j, d: dot3(a, b) }))
      .filter((o) => o.j !== i && o.d > Math.cos(32 * DEG))
      .sort((p, q) => q.d - p.d)
      .slice(0, 4)
      .forEach((o) => addEdge(i, o.j, 0));
  });
  const rand = seeded(2017);
  for (let k = 0; k < 2000 && edges.filter((e) => e.long).length < 44; k++) {
    const i = Math.floor(rand() * nodes.length);
    const j = Math.floor(rand() * nodes.length);
    const d = dot3(nodes[i], nodes[j]);
    if (d < Math.cos(40 * DEG) && d > Math.cos(95 * DEG)) addEdge(i, j, 0.035 + rand() * 0.06);
  }
  return { nodes, weight, edges };
}

function initGlobe(host) {
  const fallback = host.querySelector('.dp-hero__globe');
  const reduce = window.matchMedia('(prefers-reduced-motion: reduce)');
  if (!fallback || reduce.matches) return;

  const canvas = document.createElement('canvas');
  const ctx = canvas.getContext('2d');
  if (!ctx) return;
  canvas.className = 'dp-hero__canvas';
  canvas.setAttribute('aria-hidden', 'true');

  const sprite = makeSprite();
  const net = buildNetwork();
  const bg = document.createElement('canvas');
  const bgCtx = bg.getContext('2d');

  let isLand = null;
  let land = new Float32Array(0);
  let landStep = 0;
  let w = 0;
  let h = 0;
  let dpr = 1;
  let geo = { cx: 0, cy: 0, r: 1 };
  let clock = 0;            // czas animacji w sekundach (stoi, gdy pauza)
  let last = 0;
  let raf = 0;
  let onScreen = true;
  let started = false;
  const mouse = { x: 0, y: 0, tx: 0, ty: 0 };
  let arcs = [];
  let spawnTimer = 0;
  const m = new Float32Array(9);  // macierz obrotu świat -> widok

  function updateMatrix() {
    const l0 = (START_LON - clock * SPIN_DEG_PER_S) * DEG;
    const cl = Math.cos(l0);
    const sl = Math.sin(l0);
    const ct = Math.cos(TILT);
    const st = Math.sin(TILT);
    m[0] = cl; m[1] = 0; m[2] = -sl;
    m[3] = -sl * st; m[4] = ct; m[5] = -cl * st;
    m[6] = sl * ct; m[7] = st; m[8] = cl * ct;
  }

  // Ta sama geometria co obraz zastępczy (2000×1250, object-fit: cover, dół do dołu).
  function layout() {
    const rect = host.getBoundingClientRect();
    w = Math.max(1, Math.round(rect.width));
    h = Math.max(1, Math.round(rect.height));
    dpr = Math.min(window.devicePixelRatio || 1, 1.75);
    canvas.width = Math.round(w * dpr);
    canvas.height = Math.round(h * dpr);
    const s = Math.max(w / 2000, h / 1250);
    const ox = (w - 2000 * s) / 2;
    const oy = h - 1250 * s;
    const r = 1391 * s;
    geo = { cx: ox + 1100 * s, cy: oy + 470 * s + r, r };

    const step = Math.min(1.4, Math.max(0.6, (14 / r) / DEG));
    if (isLand && Math.abs(step - landStep) > 0.05) {
      landStep = step;
      land = buildLand(isLand, step);
    }
    paintBackground();
  }

  // Stała warstwa: poświata, kula i złota krawędź. Odświeżana tylko przy zmianie rozmiaru.
  function paintBackground() {
    bg.width = Math.round((w + PAD * 2) * dpr);
    bg.height = Math.round((h + PAD * 2) * dpr);
    const g = bgCtx;
    g.setTransform(dpr, 0, 0, dpr, PAD * dpr, PAD * dpr);
    g.clearRect(-PAD, -PAD, w + PAD * 2, h + PAD * 2);
    const { cx, cy, r } = geo;

    const halo = g.createRadialGradient(cx, cy, r * 0.985, cx, cy, r * 1.16);
    halo.addColorStop(0, `rgba(${GOLD}, .34)`);
    halo.addColorStop(0.22, `rgba(${GOLD}, .12)`);
    halo.addColorStop(1, `rgba(${GOLD}, 0)`);
    g.fillStyle = halo;
    g.fillRect(-PAD, -PAD, w + PAD * 2, h + PAD * 2);

    const body = g.createRadialGradient(cx - r * 0.25, cy - r * 0.95, 0, cx, cy - r * 0.4, r * 1.25);
    body.addColorStop(0, 'rgb(30, 47, 78)');
    body.addColorStop(0.55, 'rgb(18, 30, 51)');
    body.addColorStop(1, 'rgb(12, 19, 33)');
    g.beginPath();
    g.arc(cx, cy, r, 0, Math.PI * 2);
    g.fillStyle = body;
    g.fill();

    const rim = g.createLinearGradient(cx - r, 0, cx + r, 0);
    rim.addColorStop(0, `rgba(${GOLD}, .35)`);
    rim.addColorStop(0.42, 'rgba(246, 226, 188, .95)');
    rim.addColorStop(0.62, 'rgba(236, 212, 168, .85)');
    rim.addColorStop(1, `rgba(${GOLD}, .4)`);
    g.lineWidth = 5;
    g.strokeStyle = `rgba(${GOLD}, .12)`;
    g.stroke();
    g.lineWidth = 1.5;
    g.strokeStyle = rim;
    g.stroke();
  }

  // Rzutowanie punktu (x, y, z) w układzie świata; zwraca widoczność.
  const P = { x: 0, y: 0, z: 0, vis: false };
  function project(x, y, z, cx, cy, r) {
    const vx = m[0] * x + m[1] * y + m[2] * z;
    const vy = m[3] * x + m[4] * y + m[5] * z;
    const vz = m[6] * x + m[7] * y + m[8] * z;
    P.x = cx + vx * r;
    P.y = cy - vy * r;
    P.z = vz;
    P.vis = vz > 0 || vx * vx + vy * vy > 1;
    return P;
  }

  function nodeVisible(i, cx, cy, r) {
    const n = net.nodes[i];
    project(n[0], n[1], n[2], cx, cy, r);
    return P.z > 0.12 && P.x > 8 && P.x < w - 8 && P.y > 8 && P.y < h - 8;
  }

  function pickWeighted(list) {
    let sum = 0;
    list.forEach((o) => { sum += o.w; });
    let t = Math.random() * sum;
    for (const o of list) {
      t -= o.w;
      if (t <= 0) return o.i;
    }
    return list.length ? list[list.length - 1].i : -1;
  }

  function spawnArc(age = 0) {
    const { cx, cy, r } = geo;
    const uses = new Map();
    arcs.forEach((a) => {
      uses.set(a.from, (uses.get(a.from) || 0) + 1);
      uses.set(a.to, (uses.get(a.to) || 0) + 1);
    });
    const visible = [];
    for (let i = 0; i < net.nodes.length; i++) {
      if (nodeVisible(i, cx, cy, r)) visible.push({ i, w: net.weight[i] / (1 + 2 * (uses.get(i) || 0)) });
    }
    if (visible.length < 2) return;

    let from = -1;
    if (visible.some((o) => o.i === 0) && (uses.get(0) || 0) < 3 && Math.random() < 0.28) from = 0;
    if (from < 0) from = pickWeighted(visible);
    const a = net.nodes[from];
    const targets = visible.filter((o) => {
      if (o.i === from) return false;
      const d = dot3(a, net.nodes[o.i]);
      return d < Math.cos(10 * DEG) && d > Math.cos(80 * DEG)
        && !arcs.some((x) => (x.from === from && x.to === o.i) || (x.to === from && x.from === o.i));
    });
    const to = pickWeighted(targets);
    if (to < 0) return;

    const omega = Math.acos(dot3(a, net.nodes[to]));
    arcs.push({
      from,
      to,
      pts: greatCircle(a, net.nodes[to], 48, 0.03 + omega * 0.13),
      age,
      draw: 1.8 + omega * 0.8,
      hold: 1.6 + Math.random() * 1.8,
      fade: 1.1,
      pulses: [],
      nextPulse: 0.2 + Math.random() * 0.8
    });
  }

  function drawPath(pts, from, to, cx, cy, r) {
    const n = pts.length / 3 - 1;
    const i0 = Math.max(0, Math.floor(from * n));
    const i1 = Math.min(n, Math.ceil(to * n));
    let pen = false;
    for (let i = i0; i <= i1; i++) {
      project(pts[i * 3], pts[i * 3 + 1], pts[i * 3 + 2], cx, cy, r);
      if (!P.vis) { pen = false; continue; }
      if (pen) ctx.lineTo(P.x, P.y); else ctx.moveTo(P.x, P.y);
      pen = true;
    }
  }

  function pointAt(pts, t, cx, cy, r) {
    const n = pts.length / 3 - 1;
    const f = Math.min(n, Math.max(0, t * n));
    const i = Math.min(n - 1, Math.floor(f));
    const k = f - i;
    const j = i + 1;
    return project(
      pts[i * 3] + (pts[j * 3] - pts[i * 3]) * k,
      pts[i * 3 + 1] + (pts[j * 3 + 1] - pts[i * 3 + 1]) * k,
      pts[i * 3 + 2] + (pts[j * 3 + 2] - pts[i * 3 + 2]) * k,
      cx, cy, r
    );
  }

  function glow(x, y, size, alpha) {
    ctx.globalAlpha = alpha;
    ctx.drawImage(sprite, x - size / 2, y - size / 2, size, size);
  }

  function render(dt) {
    mouse.x += (mouse.tx - mouse.x) * 0.06;
    mouse.y += (mouse.ty - mouse.y) * 0.06;
    const px = mouse.x * PARALLAX.x;
    const py = mouse.y * PARALLAX.y;
    const cx = geo.cx + px;
    const cy = geo.cy + py;
    const r = geo.r;
    updateMatrix();

    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    ctx.globalAlpha = 1;
    ctx.globalCompositeOperation = 'source-over';
    ctx.clearRect(0, 0, w, h);
    ctx.drawImage(bg, px - PAD, py - PAD, w + PAD * 2, h + PAD * 2);

    // Kontynenty: kropki pogrupowane w 4 poziomy jasności (mniej zmian stylu).
    const buckets = [[], [], [], []];
    for (let i = 0; i < land.length; i += 3) {
      const vz = m[6] * land[i] + m[7] * land[i + 1] + m[8] * land[i + 2];
      if (vz < 0.04) continue;
      const y = cy - (m[3] * land[i] + m[4] * land[i + 1] + m[5] * land[i + 2]) * r;
      if (y < -2 || y > h + 2) continue;
      const x = cx + (m[0] * land[i] + m[1] * land[i + 1] + m[2] * land[i + 2]) * r;
      if (x < -2 || x > w + 2) continue;
      buckets[vz < 0.18 ? 0 : vz < 0.38 ? 1 : vz < 0.62 ? 2 : 3].push(x, y);
    }
    const dotAlpha = [0.42, 0.65, 0.85, 1];
    const ds = 1.6;
    buckets.forEach((b, k) => {
      if (!b.length) return;
      ctx.fillStyle = `rgba(${GOLD}, ${dotAlpha[k]})`;
      ctx.beginPath();
      for (let i = 0; i < b.length; i += 2) ctx.rect(b[i] - ds / 2, b[i + 1] - ds / 2, ds, ds);
      ctx.fill();
    });

    // Stała, delikatna siatka połączeń.
    ctx.lineWidth = 0.7;
    ctx.strokeStyle = `rgba(${GOLD}, .36)`;
    ctx.beginPath();
    net.edges.forEach((e) => { if (!e.long) drawPath(e.pts, 0, 1, cx, cy, r); });
    ctx.stroke();
    ctx.strokeStyle = `rgba(${GOLD}, .26)`;
    ctx.beginPath();
    net.edges.forEach((e) => { if (e.long) drawPath(e.pts, 0, 1, cx, cy, r); });
    ctx.stroke();

    // Węzły.
    ctx.fillStyle = `rgba(${GOLD}, .75)`;
    ctx.beginPath();
    for (let i = 1; i < net.nodes.length; i++) {
      const n = net.nodes[i];
      project(n[0], n[1], n[2], cx, cy, r);
      if (P.z > 0.02) ctx.rect(P.x - 1, P.y - 1, 2, 2);
    }
    ctx.fill();

    // Aktywne łuki: dorysowanie, przepływ punktów, wygaszenie.
    spawnTimer -= dt;
    const target = w < 700 ? 4 : 7;
    if (spawnTimer <= 0 && arcs.length < target) {
      spawnArc();
      spawnTimer = 1 + Math.random() * 0.8;
    }
    ctx.lineWidth = 1;
    const lit = [];
    arcs = arcs.filter((a) => {
      a.age += dt;
      const life = a.draw + a.hold + a.fade;
      if (a.age >= life) return false;
      const head = easeOut(Math.min(1, a.age / a.draw));
      const fadeT = Math.max(0, (a.age - a.draw - a.hold) / a.fade);
      const tail = easeInOut(fadeT);
      const alpha = 0.45 * (1 - fadeT * 0.6);

      ctx.strokeStyle = `rgba(${GOLD}, ${alpha})`;
      ctx.beginPath();
      drawPath(a.pts, tail, head, cx, cy, r);
      ctx.stroke();

      if (head < 1) {
        pointAt(a.pts, head, cx, cy, r);
        if (P.vis) lit.push(P.x, P.y, 10, 0.9);
      } else if (fadeT === 0) {
        a.nextPulse -= dt;
        if (a.nextPulse <= 0) {
          a.pulses.push({ t: 0, dur: 2.2 + Math.random() * 1.2 });
          a.nextPulse = 1.6 + Math.random() * 2.2;
        }
      }
      a.pulses = a.pulses.filter((p) => {
        p.t += dt / p.dur;
        if (p.t >= 1) return false;
        const t = easeInOut(p.t);
        for (let k = 0; k < 4; k++) {
          const tt = t - k * 0.018;
          if (tt < tail) break;
          pointAt(a.pts, tt, cx, cy, r);
          if (P.vis) lit.push(P.x, P.y, k ? 5 - k : 11, k ? 0.5 - k * 0.12 : 1);
        }
        return true;
      });
      if (head > 0.98) {
        pointAt(a.pts, 1, cx, cy, r);
        if (P.vis && P.z > 0) lit.push(P.x, P.y, 9, 0.55 * (1 - fadeT));
      }
      return true;
    });

    // Światła rysowane addytywnie.
    ctx.globalCompositeOperation = 'lighter';
    for (let i = 0; i < lit.length; i += 4) glow(lit[i], lit[i + 1], lit[i + 2], lit[i + 3]);

    // Warszawa: nieco większy, spokojnie pulsujący węzeł.
    const wa = net.nodes[0];
    project(wa[0], wa[1], wa[2], cx, cy, r);
    if (P.z > 0) {
      const pulse = 0.5 + 0.5 * Math.sin(clock * 1.3);
      glow(P.x, P.y, 22 + pulse * 6, 0.55 + pulse * 0.2);
      ctx.globalAlpha = 1;
      ctx.fillStyle = 'rgb(246, 230, 200)';
      ctx.fillRect(P.x - 1.25, P.y - 1.25, 2.5, 2.5);
    }
    ctx.globalAlpha = 1;
    ctx.globalCompositeOperation = 'source-over';
  }

  function frame(now) {
    raf = window.requestAnimationFrame(frame);
    if (now - last < FRAME_MS - 2) return;
    const dt = Math.min(0.1, (now - last) / 1000);
    last = now;
    clock += dt;
    render(dt);
  }

  function start() {
    if (raf || !started || !onScreen || document.hidden) return;
    last = performance.now();
    raf = window.requestAnimationFrame(frame);
  }
  function stop() {
    if (raf) window.cancelAnimationFrame(raf);
    raf = 0;
  }

  // Pauza poza ekranem i na ukrytej karcie.
  new IntersectionObserver((entries) => {
    onScreen = entries[0].isIntersecting;
    if (onScreen) start(); else stop();
  }).observe(host);
  document.addEventListener('visibilitychange', () => (document.hidden ? stop() : start()));

  let resizeQueued = false;
  new ResizeObserver(() => {
    if (resizeQueued) return;
    resizeQueued = true;
    window.requestAnimationFrame(() => {
      resizeQueued = false;
      if (!isLand) return;
      layout();
      if (!raf) render(0);
    });
  }).observe(host);

  // Paralaksa tylko dla myszy (nie dla dotyku).
  if (window.matchMedia('(pointer: fine)').matches) {
    host.addEventListener('pointermove', (e) => {
      const rect = host.getBoundingClientRect();
      mouse.tx = ((e.clientX - rect.left) / rect.width - 0.5) * 2;
      mouse.ty = ((e.clientY - rect.top) / rect.height - 0.5) * 2;
    });
    host.addEventListener('pointerleave', () => { mouse.tx = 0; mouse.ty = 0; });
  }

  const fadeOptions = { duration: 1800, easing: 'cubic-bezier(.2, .7, .2, 1)', fill: 'both' };
  let fallbackFade = null;

  reduce.addEventListener('change', () => {
    if (!reduce.matches) return;
    stop();
    started = false;
    canvas.remove();
    if (fallbackFade) fallbackFade.cancel();
  });

  loadMask(host.dataset.dpGlobe)
    .then((fn) => {
      if (reduce.matches) return;
      isLand = fn;
      fallback.after(canvas);
      layout();
      updateMatrix();
      const target = w < 700 ? 4 : 7;
      for (let i = 0; i < target; i++) spawnArc(Math.random() * 3);
      render(0);
      started = true;
      // Przejście z obrazu zastępczego na żywy globus.
      const from = Number(getComputedStyle(fallback).opacity) || 0;
      // Globus pojawia się i wyostrza; filtr znika po zakończeniu (fill: none), więc nie obciąża dalszych klatek.
      canvas.animate(
        [
          { opacity: 0, transform: 'scale(1.04)', filter: 'blur(10px)' },
          { opacity: GLOBE_OPACITY, transform: 'none', filter: 'blur(0)' }
        ],
        { duration: 2200, easing: 'cubic-bezier(.2, .7, .2, 1)', fill: 'backwards' }
      );
      fallbackFade = fallback.animate([{ opacity: from }, { opacity: 0 }], fadeOptions);
      start();
    })
    .catch(() => { /* zostaje obraz zastępczy */ });
}

document.querySelectorAll('[data-dp-globe]').forEach(initGlobe);
