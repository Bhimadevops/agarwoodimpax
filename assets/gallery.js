(function () {
  var shots = Array.prototype.slice.call(document.querySelectorAll('.shot'));
  var filters = Array.prototype.slice.call(document.querySelectorAll('[data-cat][aria-pressed]'));
  var viewer = document.getElementById('viewer');
  var img = document.getElementById('v-img'), title = document.getElementById('v-title'), cap = document.getElementById('v-cap');
  var current = 0;

  function visible() { return shots.filter(function (s) { return !s.hidden; }); }

  filters.forEach(function (b) {
    b.addEventListener('click', function () {
      var c = b.getAttribute('data-cat');
      filters.forEach(function (x) { x.setAttribute('aria-pressed', x === b ? 'true' : 'false'); });
      shots.forEach(function (s) { s.hidden = c !== 'all' && s.getAttribute('data-cat') !== c; });
    });
  });

  function show(i) {
    var list = visible();
    current = (i + list.length) % list.length;
    var s = list[current];
    img.src = s.querySelector('img').src;
    title.textContent = s.querySelector('h2').textContent;
    cap.textContent = s.querySelector('p').textContent;
  }
  shots.forEach(function (s) {
    s.querySelector('button').addEventListener('click', function () {
      show(visible().indexOf(s));
      viewer.showModal();
    });
  });
  document.getElementById('v-prev').addEventListener('click', function () { show(current - 1); });
  document.getElementById('v-next').addEventListener('click', function () { show(current + 1); });
  document.getElementById('v-close').addEventListener('click', function () { viewer.close(); });
  viewer.addEventListener('click', function (e) { if (e.target === viewer) viewer.close(); });
  viewer.addEventListener('keydown', function (e) {
    if (e.key === 'ArrowLeft') show(current - 1);
    if (e.key === 'ArrowRight') show(current + 1);
  });
})();
