/* Unlimitage Tools – úprava produktové fotky v prohlížeči.
 * Odstraní pozadí (model ISNet přes ONNX Runtime Web), vycentruje kousek a posadí ho na krémové pozadí e-shopu.
 * Fotka neopouští počítač, dokud ji uživatel neschválí a neuloží. */
(function () {
  'use strict';
  var W = 1200, H = 1320, SIZE = 1024, CACHE = 'unl-cutout-model-v1';
  var session = null, loading = null;

  function fetchModel(url, onProgress) {
    var cacheOk = typeof caches !== 'undefined';
    var fromCache = cacheOk ? caches.open(CACHE).then(function (c) { return c.match(url); }).catch(function () { return null; }) : Promise.resolve(null);
    return fromCache.then(function (hit) {
      if (hit) return hit.arrayBuffer();
      return fetch(url, { credentials: 'same-origin' }).then(function (res) {
        if (!res.ok) throw new Error('Model se nepodařilo stáhnout (' + res.status + ').');
        var total = +res.headers.get('Content-Length') || 0, got = 0, chunks = [];
        if (!res.body || !res.body.getReader) return res.arrayBuffer();
        var reader = res.body.getReader();
        function pump() {
          return reader.read().then(function (r) {
            if (r.done) return;
            chunks.push(r.value); got += r.value.length;
            if (onProgress && total) onProgress(got / total);
            return pump();
          });
        }
        return pump().then(function () {
          var buf = new Uint8Array(got), o = 0;
          chunks.forEach(function (c) { buf.set(c, o); o += c.length; });
          if (cacheOk) caches.open(CACHE).then(function (c) { return c.put(url, new Response(buf, { headers: { 'Content-Type': 'application/octet-stream' } })); }).catch(function () {});
          return buf.buffer;
        });
      });
    });
  }

  /** Načte model (poprvé se stahuje, pak je uložený v prohlížeči). */
  function load(cfg, onProgress) {
    if (session) return Promise.resolve(session);
    if (loading) return loading;
    /* Soubory běhového prostředí načítáme sami: některé hostingy neposílají u .mjs a .wasm typ obsahu a prohlížeč je pak odmítne. */
    var wasmUrl = cfg.ortPath + 'ort-wasm-simd-threaded.wasm';
    ort.env.wasm.wasmPaths = { mjs: cfg.ortPath + 'ort-wasm-loader.js', wasm: wasmUrl };
    ort.env.wasm.proxy = cfg.proxy !== false; /* výpočet běží mimo hlavní vlákno, stránka nezamrzne */
    ort.env.wasm.numThreads = 1;
    var wasm = fetch(wasmUrl, { credentials: 'same-origin' }).then(function (r) {
      if (!r.ok) throw new Error('Soubor pro úpravu fotek se nepodařilo načíst (' + r.status + ').');
      return r.arrayBuffer();
    });
    loading = Promise.all([fetchModel(cfg.modelUrl, onProgress), wasm]).then(function (a) {
      ort.env.wasm.wasmBinary = a[1];
      return ort.InferenceSession.create(a[0], { executionProviders: ['wasm'], graphOptimizationLevel: 'all' });
    }).then(function (s) { session = s; return s; }).catch(function (e) { loading = null; throw e; });
    return loading;
  }

  function canvas(w, h) { var c = document.createElement('canvas'); c.width = w; c.height = h; return c; }

  function toBitmap(file) {
    if (typeof createImageBitmap === 'function') {
      return createImageBitmap(file, { imageOrientation: 'from-image' }).catch(function () { return createImageBitmap(file); });
    }
    return new Promise(function (ok, bad) { var i = new Image(); i.onload = function () { ok(i); }; i.onerror = bad; i.src = URL.createObjectURL(file); });
  }

  /** Zmenšená pracovní kopie fotky (nejdelší strana nejvýš max px). */
  function workCopy(bmp, max) {
    var s = Math.min(1, max / Math.max(bmp.width, bmp.height));
    var c = canvas(Math.round(bmp.width * s), Math.round(bmp.height * s));
    var x = c.getContext('2d'); x.imageSmoothingQuality = 'high'; x.drawImage(bmp, 0, 0, c.width, c.height);
    return c;
  }

  /** Maska popředí 1024×1024 (hodnoty 0–1). */
  function mask(src) {
    var c = canvas(SIZE, SIZE), x = c.getContext('2d', { willReadFrequently: true });
    x.imageSmoothingQuality = 'high'; x.drawImage(src, 0, 0, SIZE, SIZE);
    var px = x.getImageData(0, 0, SIZE, SIZE).data, n = SIZE * SIZE, f = new Float32Array(3 * n);
    for (var i = 0; i < n; i++) { f[i] = px[4 * i] / 255 - 0.5; f[n + i] = px[4 * i + 1] / 255 - 0.5; f[2 * n + i] = px[4 * i + 2] / 255 - 0.5; }
    var feeds = {}; feeds[session.inputNames[0]] = new ort.Tensor('float32', f, [1, 3, SIZE, SIZE]);
    return session.run(feeds).then(function (out) {
      var m = out[session.outputNames[0]].data, lo = Infinity, hi = -Infinity, j;
      for (j = 0; j < n; j++) { if (m[j] < lo) lo = m[j]; if (m[j] > hi) hi = m[j]; }
      var r = (hi - lo) || 1, o = new Float32Array(n);
      for (j = 0; j < n; j++) o[j] = (m[j] - lo) / r;
      return o;
    });
  }

  /** Vyříznutý kousek s průhledností, oříznutý na své obrysy. */
  function cutout(src, m) {
    var mc = canvas(SIZE, SIZE), mx = mc.getContext('2d'), id = mx.createImageData(SIZE, SIZE), n = SIZE * SIZE, i;
    for (i = 0; i < n; i++) {
      var a = (m[i] - 0.18) / 0.64; a = a < 0 ? 0 : a > 1 ? 1 : a; a = a * a * (3 - 2 * a);
      id.data[4 * i + 3] = Math.round(a * 255);
    }
    mx.putImageData(id, 0, 0);
    var w = src.width, h = src.height, c = canvas(w, h), x = c.getContext('2d', { willReadFrequently: true });
    x.drawImage(src, 0, 0);
    x.globalCompositeOperation = 'destination-in'; x.imageSmoothingQuality = 'high'; x.drawImage(mc, 0, 0, w, h);
    var d = x.getImageData(0, 0, w, h).data, x0 = w, y0 = h, x1 = -1, y1 = -1, px, py, area = 0;
    for (py = 0; py < h; py++) for (px = 0; px < w; px++) if (d[4 * (py * w + px) + 3] > 40) { area++; if (px < x0) x0 = px; if (px > x1) x1 = px; if (py < y0) y0 = py; if (py > y1) y1 = py; }
    if (x1 < 0) return null;
    var bw = x1 - x0 + 1, bh = y1 - y0 + 1, o = canvas(bw, bh);
    o.getContext('2d').drawImage(c, x0, y0, bw, bh, 0, 0, bw, bh);
    return { canvas: o, coverage: area / (w * h), touches: x0 <= 1 || y0 <= 1 || x1 >= w - 2 || y1 >= h - 2 };
  }

  function background(x) {
    var g = x.createLinearGradient(0, 0, 0, H);
    g.addColorStop(0, '#F1E8DD'); g.addColorStop(0.5, '#E6D8C8'); g.addColorStop(1, '#DCCAB8');
    x.fillStyle = g; x.fillRect(0, 0, W, H);
    var v = x.createRadialGradient(W / 2, H * 0.42, 0, W / 2, H * 0.42, W * 0.75);
    v.addColorStop(0, 'rgba(255,250,244,.35)'); v.addColorStop(1, 'rgba(255,250,244,0)');
    x.fillStyle = v; x.fillRect(0, 0, W, H);
  }

  /** Posadí vyříznutý kousek na krémové pozadí 1200×1320. */
  function compose(cut) {
    var c = canvas(W, H), x = c.getContext('2d');
    background(x);
    var s = Math.min(W * 0.76 / cut.width, H * 0.60 / cut.height), dw = cut.width * s, dh = cut.height * s;
    var dx = (W - dw) / 2, dy = H * 0.47 - dh / 2;
    var sy = Math.min(H - 70, dy + dh + 95), rx = dw * 0.42, ry = 26;
    x.save(); x.translate(W / 2, sy); x.scale(1, ry / rx);
    var sh = x.createRadialGradient(0, 0, 0, 0, 0, rx);
    sh.addColorStop(0, 'rgba(78,59,47,.42)'); sh.addColorStop(0.55, 'rgba(78,59,47,.20)'); sh.addColorStop(1, 'rgba(78,59,47,0)');
    x.fillStyle = sh; x.beginPath(); x.arc(0, 0, rx, 0, Math.PI * 2); x.fill(); x.restore();
    x.imageSmoothingQuality = 'high'; x.drawImage(cut, dx, dy, dw, dh);
    return c;
  }

  /** Fotka bez odstranění pozadí: jen ořez na formát e-shopu. */
  function cropOnly(src) {
    var c = canvas(W, H), x = c.getContext('2d'), s = Math.max(W / src.width, H / src.height);
    x.imageSmoothingQuality = 'high';
    x.drawImage(src, (W - src.width * s) / 2, (H - src.height * s) / 2, src.width * s, src.height * s);
    return c;
  }

  function toBlob(c, q) { return new Promise(function (ok) { c.toBlob(ok, 'image/jpeg', q || 0.9); }); }

  /** Celý postup pro jednu fotku. Vrací {canvas, warning}. */
  function process(file) {
    return toBitmap(file).then(function (bmp) {
      var src = workCopy(bmp, 2400);
      return mask(src).then(function (m) {
        var cut = cutout(src, m);
        if (!cut) return { canvas: cropOnly(src), original: src, warning: 'Na fotce se nepodařilo najít kousek, použili jsme ji bez úprav.' };
        var warn = '';
        if (cut.coverage < 0.03) warn = 'Kousek je na fotce hodně malý. Zkontrolujte, že je vyříznutý celý.';
        else if (cut.touches) warn = 'Kousek sahá až k okraji fotky, může být oříznutý.';
        return { canvas: compose(cut.canvas), original: src, warning: warn };
      });
    });
  }

  window.UNLCutout = { load: load, process: process, cropOnly: cropOnly, workCopy: workCopy, toBitmap: toBitmap, toBlob: toBlob, W: W, H: H };
})();
