/* Unlimitage Tools – obrazovka Přidat kousek. */
(function () {
  'use strict';
  var $ = function (s) { return document.querySelector(s); };
  var form = $('#unlt-form'); if (!form) return;
  var photos = [], uid = 0, modelReady = !!UNLT.modelReady, busy = false;
  var thumbs = $('#unlt-thumbs'), preview = $('#unlt-preview'), before = $('#unlt-before'), after = $('#unlt-after');
  var busyBox = $('#unlt-busy'), busyText = $('#unlt-busy-text'), bar = $('#unlt-bar'), warn = $('#unlt-warn'), statusEl = $('#unlt-status');

  /* ---------- Příprava úpravy fotek ---------- */
  var setup = $('#unlt-setup');
  if (!modelReady) {
    setup.hidden = false;
    if (!UNLT.canInstall) { $('#unlt-install').hidden = true; $('#unlt-install-msg').textContent = 'Požádejte správce webu, aby úpravu fotek připravil.'; }
  }
  $('#unlt-install').addEventListener('click', function () {
    var b = this, m = $('#unlt-install-msg'); b.disabled = true; m.textContent = 'Stahuji, může to trvat pár minut. Stránku nezavírejte.';
    var d = new FormData(); d.append('action', 'unlt_model_install'); d.append('nonce', UNLT.nonce);
    fetch(UNLT.ajax, { method: 'POST', body: d, credentials: 'same-origin' }).then(function (r) { return r.json(); }).then(function (r) {
      if (r.ok) { modelReady = true; setup.hidden = true; var m0 = main(); if (m0) processMain(); }
      else { m.textContent = r.msg || 'Stažení se nepovedlo.'; b.disabled = false; }
    }).catch(function () { m.textContent = 'Stažení se nepovedlo nebo trvalo příliš dlouho. Zkuste to znovu, případně soubor nahrajte přes FTP.'; b.disabled = false; });
  });

  /* ---------- Fotky ---------- */
  function main() { return photos.filter(function (p) { return p.main; })[0] || null; }
  function addFiles(list) {
    Array.prototype.forEach.call(list, function (f) {
      if (!/^image\/(jpeg|png|webp)$/.test(f.type)) { say('Soubor ' + f.name + ' není fotka ve formátu JPG, PNG nebo WebP.', true); return; }
      if (photos.length >= 20) return;
      photos.push({ id: ++uid, file: f, url: URL.createObjectURL(f), main: photos.length === 0, result: null });
    });
    render();
    if (main() && !main().result) processMain();
  }
  function render() {
    thumbs.innerHTML = '';
    photos.forEach(function (p) {
      var d = document.createElement('div'); d.className = 'unlt-thumb' + (p.main ? ' is-main' : '');
      d.innerHTML = '<img alt=""><span class="unlt-badge">Hlavní</span><div class="unlt-tools"><button type="button" data-act="main">Nastavit jako hlavní</button><button type="button" data-act="rm" aria-label="Odebrat fotku">Odebrat</button></div>';
      d.querySelector('img').src = p.url; d.dataset.id = p.id; thumbs.appendChild(d);
    });
    preview.hidden = !main();
    if (main()) before.src = main().url;
  }
  thumbs.addEventListener('click', function (e) {
    var b = e.target.closest('button'); if (!b || busy) return;
    var id = +b.closest('.unlt-thumb').dataset.id, p = photos.filter(function (x) { return x.id === id; })[0]; if (!p) return;
    if (b.dataset.act === 'rm') {
      URL.revokeObjectURL(p.url); photos = photos.filter(function (x) { return x !== p; });
      if (p.main && photos[0]) photos[0].main = true;
    } else { photos.forEach(function (x) { x.main = x === p; }); }
    render(); if (main()) { if (main().result) show(main()); else processMain(); }
  });
  var drop = $('#unlt-drop'), input = $('#unlt-files');
  input.addEventListener('change', function () { addFiles(input.files); input.value = ''; });
  ['dragenter', 'dragover'].forEach(function (ev) { drop.addEventListener(ev, function (e) { e.preventDefault(); drop.classList.add('is-over'); }); });
  ['dragleave', 'drop'].forEach(function (ev) { drop.addEventListener(ev, function (e) { e.preventDefault(); drop.classList.remove('is-over'); }); });
  drop.addEventListener('drop', function (e) { if (e.dataTransfer && e.dataTransfer.files) addFiles(e.dataTransfer.files); });

  function setUse(v) { form.querySelector('input[name=use][value=' + v + ']').checked = true; syncUse(); }
  function syncUse() { var orig = form.use.value === 'original'; $('#unlt-keep').closest('label').hidden = orig; preview.classList.toggle('use-original', orig); }
  form.addEventListener('change', function (e) { if (e.target.name === 'use') syncUse(); });

  function show(p) {
    var x = after.getContext('2d'); x.clearRect(0, 0, after.width, after.height);
    if (p.result && p.result.canvas) x.drawImage(p.result.canvas, 0, 0);
    warn.hidden = !(p.result && p.result.warning); warn.textContent = p.result ? p.result.warning : '';
    busyBox.hidden = true;
  }
  function processMain() {
    var p = main(); if (!p) return;
    var x = after.getContext('2d'); x.clearRect(0, 0, after.width, after.height); warn.hidden = true;
    if (!modelReady) { busyBox.hidden = false; busyText.textContent = 'Úprava fotek není připravená. Kousek jde uložit s původní fotkou.'; bar.parentNode.hidden = true; setUse('original'); return; }
    busy = true; busyBox.hidden = false; bar.parentNode.hidden = false; bar.style.width = '0%'; busyText.textContent = 'Připravuji úpravu fotek…';
    UNLCutout.load({ ortPath: UNLT.ortPath, modelUrl: UNLT.modelUrl }, function (f) { bar.style.width = Math.round(f * 100) + '%'; busyText.textContent = 'Stahuji pomocný soubor (jen poprvé) ' + Math.round(f * 100) + ' %'; })
      .then(function () { bar.parentNode.hidden = true; busyText.textContent = 'Upravuji fotku, trvá to zhruba 15 až 40 vteřin…'; return new Promise(function (ok) { setTimeout(ok, 60); }); })
      .then(function () { return UNLCutout.process(p.file); })
      .then(function (r) { p.result = r; busy = false; if (main() === p) { show(p); setUse('processed'); } else if (main() && !main().result) processMain(); })
      .catch(function (e) {
        busy = false; busyText.textContent = 'Fotku se nepodařilo upravit. Kousek jde uložit s původní fotkou.'; bar.parentNode.hidden = true; setUse('original');
        if (window.console) console.error(e);
      });
  }

  /* ---------- Údaje ---------- */
  var brand = $('#unlt-brand'), brandNew = $('#unlt-brand-new'), model = $('#unlt-model'), genderBox = $('#unlt-gender'), cat = $('#unlt-cat');
  (UNLT.cats || []).forEach(function (c, i) {
    var l = document.createElement('label'); l.innerHTML = '<input type="radio" name="gender" value="' + c.id + '"' + (i === 0 ? ' checked' : '') + '><span></span>';
    l.querySelector('span').textContent = c.name; genderBox.appendChild(l);
  });
  function fillCats() {
    var g = form.gender ? +form.gender.value : 0, c = (UNLT.cats || []).filter(function (x) { return x.id === g; })[0];
    cat.innerHTML = '<option value="">Vyberte kategorii</option>';
    (c ? c.kids : []).forEach(function (k) { var o = document.createElement('option'); o.value = k.id; o.textContent = k.name; cat.appendChild(o); });
  }
  genderBox.addEventListener('change', fillCats); fillCats();
  function name() {
    var b = brand.value === 'new' ? brandNew.value : (brand.value ? brand.options[brand.selectedIndex].text : '');
    $('#unlt-name').textContent = (b || model.value) ? (b.toUpperCase() + ' ' + model.value).trim() : '–';
  }
  brand.addEventListener('change', function () { brandNew.hidden = brand.value !== 'new'; if (!brandNew.hidden) brandNew.focus(); name(); });
  brandNew.addEventListener('input', name); model.addEventListener('input', name);

  /* ---------- Odeslání ---------- */
  function say(t, bad) { statusEl.textContent = t; statusEl.classList.toggle('is-bad', !!bad); }
  function shrink(file) {
    return UNLCutout.toBitmap(file).then(function (bmp) { return UNLCutout.toBlob(UNLCutout.workCopy(bmp, 2000), 0.88); });
  }
  var submitStatus = 'publish';
  form.addEventListener('click', function (e) { var b = e.target.closest('button[data-status]'); if (b) submitStatus = b.dataset.status; });
  form.addEventListener('submit', function (e) {
    e.preventDefault(); if (busy) { say('Počkejte prosím, až se dokončí úprava fotky.', true); return; }
    var m = main();
    if (!m) { say('Nahrajte prosím aspoň jednu fotku.', true); return; }
    if (!brand.value || (brand.value === 'new' && !brandNew.value.trim())) { say('Vyberte prosím značku.', true); brand.focus(); return; }
    if (!model.value.trim()) { say('Vyplňte prosím model.', true); model.focus(); return; }
    if (!(parseFloat(String($('#unlt-price').value).replace(/\s/g, '').replace(',', '.')) > 0)) { say('Vyplňte prosím cenu.', true); $('#unlt-price').focus(); return; }
    var processed = form.use.value === 'processed' && m.result && m.result.canvas;
    var d = new FormData(form); d.delete('use'); d.delete('brand');
    d.append('brand', brand.value === 'new' ? '' : brand.value);
    d.append('action', 'unlt_add_piece'); d.append('nonce', UNLT.nonce); d.append('status', submitStatus); d.append('processed', processed ? '1' : '');
    var buttons = form.querySelectorAll('button[type=submit]'); buttons.forEach(function (b) { b.disabled = true; });
    busy = true; say('Připravuji fotky…');
    var jobs = [processed ? UNLCutout.toBlob(m.result.canvas, 0.9) : shrink(m.file)];
    var rest = photos.filter(function (p) { return !p.main; });
    if (processed && $('#unlt-keep').checked) rest = [m].concat(rest);
    rest.forEach(function (p) { jobs.push(shrink(p.file)); });
    Promise.all(jobs).then(function (blobs) {
      d.append('main', blobs[0], 'main.jpg');
      blobs.slice(1).forEach(function (b, i) { d.append('gallery[]', b, 'g' + i + '.jpg'); });
      say('Ukládám kousek…');
      return fetch(UNLT.ajax, { method: 'POST', body: d, credentials: 'same-origin' });
    }).then(function (r) { return r.json(); }).then(function (r) {
      busy = false; buttons.forEach(function (b) { b.disabled = false; });
      if (!r.ok) { say(r.msg || 'Kousek se nepodařilo uložit.', true); var f = r.field && form.querySelector('[name=' + r.field + ']'); if (f) f.focus(); return; }
      form.hidden = true; setup.hidden = true; var done = $('#unlt-done'); done.hidden = false;
      $('#unlt-done-name').textContent = r.name + (r.status === 'publish' ? ' je zveřejněný na webu.' : ' je uložený jako koncept.') + (r.failed ? ' Některé fotky z galerie se nepodařilo nahrát (' + r.failed + ').' : '');
      $('#unlt-done-view').href = r.view; $('#unlt-done-view').textContent = r.status === 'publish' ? 'Zobrazit na webu' : 'Náhled';
      $('#unlt-done-edit').href = r.edit; done.scrollIntoView({ block: 'center' });
    }).catch(function () { busy = false; buttons.forEach(function (b) { b.disabled = false; }); say('Uložení se nepovedlo. Zkontrolujte připojení a zkuste to znovu.', true); });
  });
  if (!UNLT.canPublish) $('#unlt-publish').hidden = true;
})();
