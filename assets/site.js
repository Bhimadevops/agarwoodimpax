(function () {
  var $ = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };

  /* header */
  var head = $('.site-head');
  function stick() { head.classList.toggle('stuck', window.scrollY > 50); }
  window.addEventListener('scroll', stick, { passive: true });
  stick();

  /* mobile menu */
  var burger = $('#burger'), menu = $('#menu');
  function setMenu(open) {
    menu.classList.toggle('open', open);
    burger.setAttribute('aria-expanded', open ? 'true' : 'false');
    burger.textContent = open ? 'Close' : 'Menu';
  }
  burger.addEventListener('click', function () { setMenu(!menu.classList.contains('open')); });
  menu.addEventListener('click', function (e) { if (e.target.closest('a')) setMenu(false); });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && menu.classList.contains('open')) { setMenu(false); burger.focus(); }
  });

  /* oil origins */
  var tabs = $$('.origins [role=tab]'), profile = $('#o-desc');
  function pick(i) {
    tabs.forEach(function (t, n) {
      t.setAttribute('aria-selected', n === i ? 'true' : 'false');
      t.tabIndex = n === i ? 0 : -1;
    });
    profile.textContent = tabs[i].getAttribute('data-desc');
    profile.setAttribute('aria-labelledby', tabs[i].id);
  }
  tabs.forEach(function (t, i) {
    t.addEventListener('click', function () { pick(i); });
    t.addEventListener('keydown', function (e) {
      var d = { ArrowRight: 1, ArrowLeft: -1 }[e.key];
      if (!d) return;
      e.preventDefault();
      var n = (i + d + tabs.length) % tabs.length;
      pick(n);
      tabs[n].focus();
    });
  });

  /* certificate filter */
  var filters = $$('.filters [data-f]');
  filters.forEach(function (b) {
    b.addEventListener('click', function () {
      var g = b.getAttribute('data-f');
      filters.forEach(function (x) { x.setAttribute('aria-pressed', x === b ? 'true' : 'false'); });
      $$('.cred').forEach(function (c) { c.classList.toggle('hide', g !== 'all' && c.getAttribute('data-g') !== g); });
    });
  });

  if (!$('#inq')) return; /* the rest is for the home page form */

  /* "ways to work with us" fills in the form */
  var form = $('#inq'), select = $('#p'), ways = $$('.ways button');
  function markWay() {
    ways.forEach(function (w) { w.setAttribute('aria-pressed', w.getAttribute('data-interest') === select.value ? 'true' : 'false'); });
  }
  ways.forEach(function (w) {
    w.addEventListener('click', function () {
      select.value = w.getAttribute('data-interest');
      markWay();
      $('#n').focus();
    });
  });
  select.addEventListener('change', markWay);
  $$('[data-pick]').forEach(function (a) {
    a.addEventListener('click', function () { select.value = a.getAttribute('data-pick'); markWay(); });
  });

  /* enquiry form */
  var msg = $('#msg'), send = $('#send');
  var rules = {
    n: ['Enter your name.'],
    e: ['Enter an email address like name@company.com.', /^\S+@\S+\.\S+$/],
    k: ['Enter the country you are buying for.'],
    m: ['Tell us what you need: product, quantity and destination.']
  };
  function check(id) {
    var el = $('#' + id), v = el.value.trim(), r = rules[id];
    var ok = v !== '' && (!r[1] || r[1].test(v));
    el.setAttribute('aria-invalid', ok ? 'false' : 'true');
    $('#' + id + '-err').textContent = ok ? '' : r[0];
    return ok;
  }
  Object.keys(rules).forEach(function (id) {
    $('#' + id).addEventListener('input', function () {
      if (this.getAttribute('aria-invalid') === 'true') check(id);
    });
  });
  function say(text, bad) {
    msg.className = bad ? 'bad' : '';
    msg.textContent = text;
  }
  form.addEventListener('submit', function (ev) {
    ev.preventDefault();
    var bad = Object.keys(rules).filter(function (id) { return !check(id); });
    if (bad.length) { say(''); $('#' + bad[0]).focus(); return; }
    var mail = form.getAttribute('data-email');
    send.disabled = true;
    say('Sending your enquiry…');
    fetch('contact.php', { method: 'POST', body: new FormData(form) })
      .then(function (r) { return r.json(); })
      .then(function (j) {
        if (j && j.ok) {
          form.reset();
          markWay();
          say('Enquiry sent. We will reply to the email address you gave.');
        } else {
          say((j && j.error) || 'Your enquiry was not sent. Email it to ' + mail + ' instead.', true);
        }
      })
      .catch(function () { say('Your enquiry was not sent. Check your connection and try again, or email ' + mail + '.', true); })
      .then(function () { send.disabled = false; });
  });
})();

/* If a picture fails to download, ask for it again, up to three times */
(function () {
  function retry(img) {
    var n = +(img.getAttribute('data-try') || 0);
    if (n > 2 || !/^https?:/.test(img.src)) return;
    img.setAttribute('data-try', n + 1);
    setTimeout(function () {
      img.loading = 'eager';
      img.src = img.src.split('?')[0] + '?try=' + (n + 1);
    }, 800 * (n + 1));
  }
  document.addEventListener('error', function (e) { if (e.target.tagName === 'IMG') retry(e.target); }, true);
  Array.prototype.forEach.call(document.images, function (i) { if (i.complete && !i.naturalWidth && i.getAttribute('src')) retry(i); });
})();
