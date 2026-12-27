(function () {
  var $ = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };

  /* mobile sidebar */
  var burger = $('#burger'), scrim = $('#scrim');
  if (burger) burger.addEventListener('click', function () { document.body.classList.toggle('menu-open'); });
  if (scrim) scrim.addEventListener('click', function () { document.body.classList.remove('menu-open'); });

  /* confirm dialogs */
  $$('form[data-confirm]').forEach(function (f) {
    f.addEventListener('submit', function (e) {
      if (!window.confirm(f.getAttribute('data-confirm'))) e.preventDefault();
    });
  });

  /* show / hide password */
  $$('[data-toggle-pw]').forEach(function (b) {
    b.addEventListener('click', function () {
      var i = b.parentNode.querySelector('input');
      i.type = i.type === 'password' ? 'text' : 'password';
    });
  });

  /* image preview */
  $$('input[data-file]').forEach(function (inp) {
    inp.addEventListener('change', function () {
      var box = inp.closest('.img-up').querySelector('[data-preview]');
      var f = inp.files && inp.files[0];
      if (!f || !box) return;
      if (f.size > 8 * 1024 * 1024) { alert('This image is larger than 8 MB. Please choose a smaller file.'); inp.value = ''; return; }
      var r = new FileReader();
      r.onload = function (e) { box.innerHTML = '<img alt="" src="' + e.target.result + '">'; };
      r.readAsDataURL(f);
    });
  });

  /* select all rows */
  var all = $('[data-check-all]');
  if (all) all.addEventListener('change', function () {
    $$('input[name="ids[]"]').forEach(function (c) { c.checked = all.checked; });
  });
  var bulk = $('#bulk');
  if (bulk) bulk.addEventListener('submit', function (e) {
    var sel = bulk.querySelector('select[name=bulk]').value;
    var n = $$('input[name="ids[]"]:checked', bulk).length;
    if (!sel || !n) { e.preventDefault(); alert('Tick at least one enquiry and choose an action.'); return; }
    if (sel === 'delete' && !confirm('Delete ' + n + ' selected enquiries permanently?')) e.preventDefault();
  });

  /* reset another admin's password */
  $$('form[data-prompt-pw]').forEach(function (f) {
    f.addEventListener('submit', function (e) {
      var p = window.prompt('Enter a new password for this admin (min 8 characters, letters + numbers):');
      if (!p) { e.preventDefault(); return; }
      f.querySelector('input[name=password]').value = p;
    });
  });

  /* auto-hide success messages */
  setTimeout(function () {
    $$('.flash.ok').forEach(function (f) { f.style.transition = 'opacity .5s'; f.style.opacity = '0'; setTimeout(function () { f.remove(); }, 600); });
  }, 5000);
})();
