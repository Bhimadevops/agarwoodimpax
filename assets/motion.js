/* Page motion: smoke, light sweep, resin line, forest drift and the brand film.
   Everything stops for visitors who ask for less motion, and from the footer button. */
(function () {
  var root = document.documentElement;
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var saved = null;
  try { saved = localStorage.getItem('still'); } catch (e) {}
  var still = saved === null ? reduce : saved === '1';
  var starters = [];
  function all(s) { return Array.prototype.slice.call(document.querySelectorAll(s)); }

  /* smoke: soft puffs that rise, widen and fade */
  var puff = document.createElement('canvas');
  puff.width = puff.height = 128;
  var pc = puff.getContext('2d'), g = pc.createRadialGradient(64, 64, 0, 64, 64, 64);
  g.addColorStop(0, 'rgba(255,246,232,.5)');
  g.addColorStop(.45, 'rgba(255,246,232,.17)');
  g.addColorStop(1, 'rgba(255,246,232,0)');
  pc.fillStyle = g;
  pc.fillRect(0, 0, 128, 128);

  /* at: where it starts (x, y), then how far it rises, how strong it is and how fast it appears */
  function smoke(canvas, box, at) {
    var ctx = canvas.getContext('2d'), w, h, seen = false, running = false, last = 0, born = 0, ps = [];
    function size() {
      w = canvas.width = Math.round(box.clientWidth * .75);
      h = canvas.height = Math.round(box.clientHeight * .75);
    }
    function frame(now) {
      if (still || !seen || document.hidden) { running = false; return; }
      var dt = Math.min(50, now - last) / 1000;
      last = now;
      born += dt;
      if (born > .07) { born = 0; ps.push({ a: 0, l: 3.6 + Math.random() * 2, s: Math.random() * 6.28, r: .7 + Math.random() * .6 }); }
      ctx.clearRect(0, 0, w, h);
      ps = ps.filter(function (p) { p.a += dt; return p.a < p.l; });
      ps.forEach(function (p) {
        var t = p.a / p.l, rise = h * (at[2] || at[1] * 1.25) * t;
        var sway = Math.sin(t * 5 + now / 1400) * w * .045 * t + Math.sin(t * 9 + p.s) * w * .012 * t;
        var r = w * (.014 + .075 * t) * p.r;
        ctx.globalAlpha = Math.min(1, t * (at[4] || 6)) * (1 - t) * (at[3] || .62);
        ctx.drawImage(puff, w * at[0] + sway - r, h * at[1] - rise - r, r * 2, r * 2);
      });
      requestAnimationFrame(frame);
    }
    function start() {
      if (still) { ctx.clearRect(0, 0, w, h); ps = []; return; }
      if (seen && !running) { running = true; last = performance.now(); requestAnimationFrame(frame); }
    }
    size();
    window.addEventListener('resize', size);
    document.addEventListener('visibilitychange', start);
    new IntersectionObserver(function (e) { seen = e[0].isIntersecting; start(); }).observe(box);
    starters.push(start);
  }
  all('[data-smoke]').forEach(function (el) {
    var at = el.getAttribute('data-smoke').split(',').map(Number), c = el;
    if (el.tagName !== 'CANVAS') {
      c = document.createElement('canvas');
      c.className = 'smoke';
      c.setAttribute('aria-hidden', 'true');
      el.appendChild(c);
    }
    smoke(c, c.parentNode, at);
  });

  /* light passes once over each product picture */
  all('.raw-main > img, .care-item > img, .ranges article > img').forEach(function (img) {
    var d = document.createElement('div');
    d.className = 'alive';
    img.parentNode.insertBefore(d, img);
    d.appendChild(img);
  });
  var light = new IntersectionObserver(function (es) {
    es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('lit'); light.unobserve(e.target); } });
  }, { threshold: .55 });
  all('.alive').forEach(function (el) { light.observe(el); });

  /* resin runs along the process steps, and the forest drifts, as you scroll */
  var steps = document.querySelector('.steps'), forest = document.querySelector('.tree-photo'), queued = false;
  function draw() {
    queued = false;
    var vh = window.innerHeight, r;
    if (steps) {
      r = steps.getBoundingClientRect();
      var p = still ? 1 : Math.max(0, Math.min(1, (vh * .82 - r.top) / (vh * .3 + r.height * .7)));
      steps.style.setProperty('--run', p.toFixed(4));
      var li = steps.children, n = li.length;
      for (var i = 0; i < n; i++) li[i].classList.toggle('reached', p >= i / (n - 1) - .01);
    }
    if (forest) {
      r = forest.getBoundingClientRect();
      var q = still ? .4 : Math.max(0, Math.min(1, (vh - r.top) / (vh + r.height)));
      forest.style.objectPosition = '50% ' + (q * 100).toFixed(1) + '%';
    }
  }
  function ask() { if (!queued) { queued = true; requestAnimationFrame(draw); } }
  window.addEventListener('scroll', ask, { passive: true });
  window.addEventListener('resize', ask);
  starters.push(ask);

  /* brand film plays only while it is on screen */
  var film = document.getElementById('film'), btn = document.getElementById('film-btn');
  if (film) {
    var held = false, inView = false;
    var label = function () { btn.textContent = film.paused ? 'Play film' : 'Pause film'; };
    var auto = function () {
      if (inView && !held && !still) { var p = film.play(); if (p) p.catch(function () {}); }
      else if (!inView || still) film.pause();
    };
    film.addEventListener('play', label);
    film.addEventListener('pause', label);
    btn.addEventListener('click', function () {
      held = !film.paused;
      if (held) film.pause(); else film.play();
    });
    new IntersectionObserver(function (e) { inView = e[0].isIntersecting; auto(); }, { threshold: .35 }).observe(film);
    starters.push(auto);
  }

  /* CO2 extraction diagram: five stages, then round again */
  var svg = document.getElementById('co2-svg');
  if (svg) (function () {
    var NS = 'http://www.w3.org/2000/svg', LEN = 4.6, narrow = window.matchMedia('(max-width: 760px)');
    var path = document.getElementById('co2-path'), out = document.getElementById('co2-out'), dots = document.getElementById('co2-dots');
    var L = path.getTotalLength(), LO = out.getTotalLength();
    /* how far the flow has reached by the end of each stage: vessel base, valve, separator */
    var REACH = [0, 620, 1070, L, L];
    var VIEW = [[370, 100], [20, 170], [470, 40], [740, 20], [700, 210]];
    var chips = all('.chip'), parts = all('.part'), items = all('.lab-steps li');
    var needle = document.getElementById('co2-needle'), oil = document.getElementById('co2-oil'), glow = document.getElementById('co2-glow');
    var play = document.getElementById('co2-play'), held = false, seen = false, running = false, last = 0, t = 0, shown = -1, cam = null;
    function ease(x) { x = Math.max(0, Math.min(1, x)); return x * x * (3 - 2 * x); }
    function dot(r) { var c = document.createElementNS(NS, 'circle'); c.setAttribute('r', r); dots.appendChild(c); return c; }
    var flow = [], gas = [], drops = [], i;
    for (i = 0; i < 64; i++) flow.push({ el: dot(i % 3 ? 4.5 : 3.4), o: i / 64 * L, a: Math.random() * 6.28, w: Math.random() * 2 - 1 });
    for (i = 0; i < 16; i++) gas.push({ el: dot(4), o: i / 16 * LO, w: Math.random() * 2 - 1 });
    for (i = 0; i < 3; i++) drops.push({ el: dot(6), o: i / 3 });
    function put(c, x, y, fill, op) { c.setAttribute('cx', x.toFixed(1)); c.setAttribute('cy', y.toFixed(1)); c.setAttribute('fill', fill); c.setAttribute('opacity', op.toFixed(2)); }

    function draw(now, dt) {
      var s = Math.min(4, Math.floor(t / LEN)), p = t / LEN - s, done = still;
      if (s !== shown) {
        shown = s;
        items.forEach(function (li, n) { li.classList.toggle('on', n === s); li.firstElementChild.setAttribute('aria-pressed', n === s ? 'true' : 'false'); });
        parts.forEach(function (g) { g.classList.toggle('on', g.getAttribute('data-s').split(' ').indexOf(String(s + 1)) > -1); });
      }
      /* wood drops in, row by row */
      chips.forEach(function (c) {
        var q = done || s > 0 ? 1 : ease(p * 2.4 - c.getAttribute('data-n') * .16);
        c.style.translate = '0 ' + ((q - 1) * 240).toFixed(1) + 'px';
      });
      var press = done || s > 1 ? 1 : s === 1 ? ease(p * 1.6) : 0;
      needle.setAttribute('transform', 'rotate(' + (-110 + press * 190 + (press === 1 && !done ? Math.sin(now / 130) * 2 : 0)).toFixed(1) + ' 310 400)');
      glow.setAttribute('opacity', (done || s > 2 ? .34 : s === 2 ? ease(p) * .34 : 0).toFixed(2));
      var reach = done ? L : s === 0 ? 0 : REACH[s - 1] + (REACH[s] - REACH[s - 1]) * Math.min(1, p * 1.5);
      flow.forEach(function (f) {
        f.o = (f.o + dt * 150) % L;
        var at = path.getPointAtLength(f.o), x = at.x, y = at.y, inside = y > 135 && y < 470 && x > 595 && x < 605;
        if (inside) x += f.w * 46 * Math.sin(Math.PI * (470 - y) / 335);
        else if (f.o > L - 80) x += f.w * 50 * (f.o - L + 80) / 80;
        else if (Math.abs(x - 310) < 50) return put(f.el, x, y, '#fff', 0);
        var rich = f.o > 800 && f.w > -.2;
        put(f.el, x, y, rich ? '#f0a12e' : '#eaf3f0', f.o < reach ? .95 * Math.min(1, (L - f.o) / 50 + .15) : 0);
      });
      var open = done || s === 4 || (s === 3 && p > .55);
      gas.forEach(function (g) {
        g.o = (g.o + dt * 120) % LO;
        var at = out.getPointAtLength(g.o);
        put(g.el, at.x + (g.o < 70 ? g.w * 16 : 0), at.y + (g.o > 160 ? g.w * 4 : 0), '#eaf3f0', open ? .85 * Math.min(1, (LO - g.o) / 110) : 0);
      });
      var fill = done ? 1 : s === 4 ? ease(p * 1.15) : 0;
      oil.setAttribute('y', (568 - fill * 62).toFixed(1));
      drops.forEach(function (d) {
        d.o = (d.o + dt * .9) % 1;
        var y = 434 + d.o * d.o * (134 - fill * 62);
        put(d.el, 900, y, '#f0a12e', !done && (s === 4 || (s === 3 && p > .75)) ? 1 : 0);
      });
      /* on phones the picture follows the stage */
      if (narrow.matches) {
        var v = VIEW[s];
        if (!cam || still) cam = v.slice();
        cam[0] += (v[0] - cam[0]) * Math.min(1, dt * 3.2);
        cam[1] += (v[1] - cam[1]) * Math.min(1, dt * 3.2);
        svg.setAttribute('viewBox', cam[0].toFixed(1) + ' ' + cam[1].toFixed(1) + ' 440 385');
      } else if (cam) { cam = null; svg.setAttribute('viewBox', '0 0 1200 600'); }
    }
    function frame(now) {
      if (still || held || !seen || document.hidden) { running = false; return; }
      var dt = Math.min(250, now - last) / 1000;
      last = now;
      t = (t + dt) % (LEN * 5 + 1.6);
      draw(now, dt);
      requestAnimationFrame(frame);
    }
    function start() {
      play.hidden = still;
      play.textContent = held ? 'Play' : 'Pause';
      if (still) draw(0, 1);
      else if (seen && !held && !running) { running = true; last = performance.now(); requestAnimationFrame(frame); }
    }
    play.addEventListener('click', function () { held = !held; start(); });
    items.forEach(function (li, n) {
      li.firstElementChild.addEventListener('click', function () { t = n * LEN + (held ? LEN * .8 : 0); draw(performance.now(), 1); start(); });
    });
    narrow.addEventListener('change', function () { draw(performance.now(), 0); });
    document.addEventListener('visibilitychange', start);
    new IntersectionObserver(function (e) { seen = e[0].isIntersecting; start(); }, { threshold: .2 }).observe(svg);
    draw(0, 0);
    starters.push(start);
  })();

  var stop = document.getElementById('still');
  function apply() {
    root.classList.toggle('still', still);
    stop.textContent = still ? 'Play animations' : 'Pause animations';
    starters.forEach(function (f) { f(); });
  }
  stop.removeAttribute('aria-pressed');
  stop.addEventListener('click', function () {
    still = !still;
    try { localStorage.setItem('still', still ? '1' : '0'); } catch (e) {}
    apply();
  });
  apply();
})();
