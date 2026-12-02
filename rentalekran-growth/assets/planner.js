/* Rental Ekran 3.0 — progressive enhancement only; every page works without JS. */
(function (root) {
  'use strict';

  function calculate(width, height, cabinetWidth, cabinetHeight) {
    for (const n of [width, height, cabinetWidth, cabinetHeight]) {
      if (typeof n !== 'number' || !Number.isFinite(n) || n <= 0 || n > 100) throw new RangeError('Ölçüler 0 ile 100 metre arasında olmalıdır.');
    }
    const columns = Math.ceil(width / cabinetWidth - 1e-10);
    const rows = Math.ceil(height / cabinetHeight - 1e-10);
    const w = Number((columns * cabinetWidth).toFixed(4));
    const h = Number((rows * cabinetHeight).toFixed(4));
    return {columns, rows, count: columns * rows, width: w, height: h, area: Number((w * h).toFixed(4))};
  }

  /** Starting pitch range for the closest viewer (rule of thumb: metres ≈ millimetres). */
  function recommendPitch(distance) {
    const d = Number(distance);
    if (!Number.isFinite(d) || d <= 0) throw new RangeError('Mesafe pozitif olmalıdır.');
    if (d < 1.2) return {range: 'P0.93 – P1.25', min: 0.93, max: 1.25, series: 'COB'};
    if (d < 2) return {range: 'P1.25 – P1.9', min: 1.25, max: 1.953, series: 'COB / Front'};
    if (d < 3) return {range: 'P1.9 – P2.6', min: 1.9, max: 2.604, series: 'Rental LED / Front'};
    if (d < 4.5) return {range: 'P2.6 – P3.9', min: 2.6, max: 3.91, series: 'Rental LED / AIR'};
    if (d < 7) return {range: 'P3.9 – P4.8', min: 3.9, max: 4.81, series: 'AIR / dış mekân'};
    if (d < 12) return {range: 'P4.8 – P6', min: 4.8, max: 5.95, series: 'GOB / dış mekân'};
    return {range: 'P8 – P10', min: 7.8, max: 10, series: 'Stadium / dış mekân'};
  }

  /** Full screen estimate used by the calculator page. */
  function estimate(o) {
    const lay = calculate(o.width, o.height, o.cabW, o.cabH);
    const cabPxW = Math.round((o.cabW * 1000) / o.pitch);
    const cabPxH = Math.round((o.cabH * 1000) / o.pitch);
    const resW = lay.columns * cabPxW;
    const resH = lay.rows * cabPxH;
    return Object.assign(lay, {
      resW, resH, pixels: resW * resH,
      ratio: lay.width / lay.height,
      kg: Math.round(lay.area * (o.kgm2 || 30)),
      powerAvg: lay.area * (o.wm2 || 300) / 1000,
      powerMax: lay.area * (o.wm2 || 300) * 2 / 1000,
      viewMin: Math.max(1, Math.round(o.pitch * 2)),
      viewMax: Math.max(2, Math.round(o.pitch * 3)),
    });
  }

  if (typeof module !== 'undefined' && module.exports) module.exports = {calculate, recommendPitch, estimate};
  if (typeof document === 'undefined') return;

  const doc = document;
  const $ = (s, c) => (c || doc).querySelector(s);
  const $$ = (s, c) => Array.from((c || doc).querySelectorAll(s));
  const fmt = (n, d = 2) => Number(n).toLocaleString('tr-TR', {minimumFractionDigits: d, maximumFractionDigits: d});
  const int = n => Math.round(n).toLocaleString('tr-TR');
  const reduce = root.matchMedia && root.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const track = (name, params) => {
    root.dataLayer = root.dataLayer || [];
    root.dataLayer.push(Object.assign({event: name}, params || {}));
    if (typeof root.gtag === 'function') root.gtag('event', name, params || {});
  };
  doc.documentElement.classList.remove('no-js');

  /* Header: scrolled state, drawer, dropdowns */
  const header = $('[data-header]');
  const onScroll = () => { if (header) header.classList.toggle('is-scrolled', root.scrollY > 8); };
  onScroll();
  root.addEventListener('scroll', onScroll, {passive: true});
  const nav = $('#main-nav');
  const toggle = $('.menu-toggle');
  const setDrawer = open => {
    if (!toggle || !nav) return;
    toggle.setAttribute('aria-expanded', String(open));
    toggle.setAttribute('aria-label', open ? 'Menüyü kapat' : 'Menüyü aç');
    nav.classList.toggle('is-open', open);
    doc.body.classList.toggle('nav-open', open);
  };
  if (toggle) toggle.addEventListener('click', () => setDrawer(toggle.getAttribute('aria-expanded') !== 'true'));
  const items = $$('.nav-item.has-drop');
  const closeAll = except => items.forEach(i => { if (i !== except) { i.classList.remove('is-open'); const b = $('.nav-trigger', i); if (b) b.setAttribute('aria-expanded', 'false'); } });
  items.forEach(item => {
    const btn = $('.nav-trigger', item);
    btn.addEventListener('click', e => {
      e.stopPropagation();
      const open = !item.classList.contains('is-open');
      closeAll(item);
      item.classList.toggle('is-open', open);
      btn.setAttribute('aria-expanded', String(open));
    });
  });
  doc.addEventListener('click', e => { if (nav && !nav.contains(e.target)) closeAll(); });
  doc.addEventListener('keydown', e => {
    if (e.key !== 'Escape') return;
    const open = items.find(i => i.classList.contains('is-open'));
    if (open) { closeAll(); $('.nav-trigger', open).focus(); return; }
    if (toggle && toggle.getAttribute('aria-expanded') === 'true') { setDrawer(false); toggle.focus(); }
  });
  root.addEventListener('resize', () => { if (root.innerWidth > 1100) setDrawer(false); });

  /* Lightbox */
  const viewer = doc.createElement('dialog');
  viewer.className = 'rle-lightbox';
  viewer.setAttribute('aria-label', 'Görsel görüntüleyici');
  viewer.innerHTML = '<div class="rle-lightbox-bar"><span></span><button type="button" data-close aria-label="Kapat">✕</button></div><img alt=""><p aria-live="polite"></p><div class="rle-lightbox-bar"><button type="button" data-prev aria-label="Önceki görsel">←</button><button type="button" data-next aria-label="Sonraki görsel">→</button></div>';
  doc.body.appendChild(viewer);
  let group = [], index = 0, opener = null;
  const show = i => {
    index = (i + group.length) % group.length;
    const img = group[index];
    const big = img.currentSrc || img.src;
    const srcset = img.getAttribute('srcset');
    const largest = srcset ? srcset.split(',').map(s => s.trim().split(' ')[0]).pop() : big;
    $('img', viewer).src = largest;
    $('img', viewer).alt = img.alt;
    $('p', viewer).textContent = (img.alt || 'Görsel') + ' · ' + (index + 1) + ' / ' + group.length;
    $('[data-prev]', viewer).hidden = $('[data-next]', viewer).hidden = group.length < 2;
  };
  $$('[data-rle-slider] .product-slider-track, [data-lightbox-group]').forEach(container => {
    const imgs = $$('img', container);
    imgs.forEach((img, i) => {
      const btn = doc.createElement('button');
      btn.type = 'button';
      btn.className = 'rle-zoom';
      btn.setAttribute('aria-label', (img.alt || 'Görsel') + ' — büyüt');
      btn.setAttribute('aria-haspopup', 'dialog');
      img.parentNode.insertBefore(btn, img);
      btn.appendChild(img);
      btn.addEventListener('click', () => { opener = btn; group = imgs; show(i); doc.documentElement.classList.add('rle-lightbox-open'); viewer.showModal(); $('[data-close]', viewer).focus(); track('image_zoom', {image: img.alt}); });
    });
  });
  $('[data-close]', viewer).addEventListener('click', () => viewer.close());
  $('[data-prev]', viewer).addEventListener('click', () => show(index - 1));
  $('[data-next]', viewer).addEventListener('click', () => show(index + 1));
  viewer.addEventListener('click', e => { if (e.target === viewer) viewer.close(); });
  viewer.addEventListener('keydown', e => { if (e.key === 'ArrowLeft') show(index - 1); if (e.key === 'ArrowRight') show(index + 1); });
  viewer.addEventListener('close', () => { doc.documentElement.classList.remove('rle-lightbox-open'); if (opener) opener.focus(); });

  /* Product slider */
  $$('[data-rle-slider]').forEach(slider => {
    const slides = $$('.product-slider-slide', slider);
    const dots = $$('[data-slider-dot]', slider);
    const count = $('[data-slider-count]', slider);
    let current = 0;
    const go = i => {
      current = (i + slides.length) % slides.length;
      slides.forEach((s, k) => { s.hidden = k !== current; });
      dots.forEach((d, k) => { if (k === current) d.setAttribute('aria-current', 'true'); else d.removeAttribute('aria-current'); });
      if (count) count.textContent = (current + 1) + ' / ' + slides.length;
    };
    const prev = $('[data-slider-prev]', slider), next = $('[data-slider-next]', slider);
    if (prev) prev.addEventListener('click', () => go(current - 1));
    if (next) next.addEventListener('click', () => go(current + 1));
    dots.forEach((d, k) => d.addEventListener('click', () => go(k)));
    let x0 = null;
    slider.addEventListener('touchstart', e => { x0 = e.touches[0].clientX; }, {passive: true});
    slider.addEventListener('touchend', e => { if (x0 === null) return; const dx = e.changedTouches[0].clientX - x0; if (Math.abs(dx) > 40) go(current + (dx < 0 ? 1 : -1)); x0 = null; });
  });

  /* Long spec tables */
  $$('[data-spec] .spec-toggle').forEach(btn => btn.addEventListener('click', () => {
    const fig = btn.closest('[data-spec]');
    const open = !fig.classList.contains('is-open');
    fig.classList.toggle('is-open', open);
    btn.setAttribute('aria-expanded', String(open));
    if (!btn.dataset.label) btn.dataset.label = btn.textContent;
    btn.textContent = open ? 'Daha az göster' : btn.dataset.label;
    if (!open) fig.scrollIntoView({block: 'start', behavior: reduce ? 'auto' : 'smooth'});
  }));

  /* Active link for sub-nav and table of contents */
  const spy = $$('.subnav a[href^="#"], .toc a[href^="#"]');
  if (spy.length && 'IntersectionObserver' in root) {
    const map = new Map();
    spy.forEach(a => { const t = doc.getElementById(decodeURIComponent(a.hash.slice(1))); if (t) map.set(t, a); });
    const io = new IntersectionObserver(entries => entries.forEach(en => {
      if (!en.isIntersecting) return;
      const link = map.get(en.target);
      spy.forEach(a => { if (a.parentElement === link.parentElement || a.closest('nav') === link.closest('nav')) a.classList.remove('is-active'); });
      link.classList.add('is-active');
    }), {rootMargin: '-30% 0px -60% 0px'});
    map.forEach((_, t) => io.observe(t));
  }

  /* Lazy map */
  $$('[data-map-src]').forEach(frame => {
    const load = () => {
      if (frame.dataset.loaded) return;
      frame.dataset.loaded = '1';
      const f = doc.createElement('iframe');
      f.title = 'Rental Ekran İstanbul adres haritası';
      f.src = frame.dataset.mapSrc;
      f.loading = 'lazy';
      f.referrerPolicy = 'no-referrer-when-downgrade';
      frame.appendChild(f);
      const b = $('.map-load', frame); if (b) b.remove();
    };
    const b = $('.map-load', frame); if (b) b.addEventListener('click', load);
    if ('IntersectionObserver' in root) { const io = new IntersectionObserver(es => { if (es[0].isIntersecting) { load(); io.disconnect(); } }, {rootMargin: '200px'}); io.observe(frame); }
  });

  /* Mini calculator (home / catalog) */
  $$('[data-mini-calc]').forEach(box => {
    const input = $('input[type=range]', box);
    const update = () => {
      const r = recommendPitch(input.value);
      $('[data-mini-out]', box).textContent = fmt(input.value, input.value % 1 ? 1 : 0) + ' m';
      $('[data-mini-pitch]', box).textContent = r.range;
      $('[data-mini-series]', box).textContent = r.series;
    };
    input.addEventListener('input', update);
    update();
  });

  /* Full calculator */
  const calcForm = $('[data-calc]');
  if (calcForm) {
    const out = k => $('[data-out="' + k + '"]', calcForm);
    const nearest = ratio => {
      const list = [['16:9’a', 16 / 9], ['16:10’a', 1.6], ['4:3’e', 4 / 3], ['21:9’a', 21 / 9], ['1:1’e', 1], ['2:1’e', 2], ['3:1’e', 3]];
      return list.reduce((a, b) => Math.abs(b[1] - ratio) < Math.abs(a[1] - ratio) ? b : a);
    };
    const run = () => {
      const f = calcForm.elements;
      const [cw, ch] = f.cab.value.split('x').map(v => Number(v) / 1000);
      const pitch = Number(f.pitch.value);
      const d = Number(f.d.value) || 3;
      let r;
      try { r = estimate({width: Number(f.w.value), height: Number(f.h.value), cabW: cw, cabH: ch, pitch, kgm2: Number(f.kg.value), wm2: Number(f.wavg.value)}); } catch (e) { return; }
      const near = nearest(r.ratio);
      out('size').textContent = fmt(r.width) + ' × ' + fmt(r.height) + ' m';
      out('res').textContent = r.resW + ' × ' + r.resH + ' px';
      out('count').textContent = r.count + ' kabin (' + r.columns + ' × ' + r.rows + ')';
      out('area').textContent = fmt(r.area) + ' m²';
      out('px').textContent = int(r.pixels);
      out('ratio').textContent = fmt(r.ratio) + ' : 1 (' + near[0] + ' yakın)';
      out('kg').textContent = '≈ ' + int(r.kg) + ' kg';
      out('power').textContent = '≈ ' + fmt(r.powerAvg, 1) + ' / ' + fmt(r.powerMax, 1) + ' kW';
      out('view').textContent = '≈ ' + r.viewMin + '–' + r.viewMax + ' m';
      const screen = out('preview');
      const box = screen.parentElement;
      const bw = box.clientWidth - 40, bh = box.clientHeight - 40;
      const sw = Math.min(bw, bh * r.ratio);
      screen.style.width = Math.max(40, sw) + 'px';
      screen.style.height = Math.max(24, sw / r.ratio) + 'px';
      screen.style.setProperty('--cols', r.columns);
      screen.style.setProperty('--rows', r.rows);
      out('gridlabel').textContent = r.columns + ' × ' + r.rows + ' kabin';
      const rec = recommendPitch(d);
      const label = 'P' + String(pitch).replace(/\.?0+$/, '');
      let advice = 'En yakın izleyici ' + fmt(d, d % 1 ? 1 : 0) + ' m: başlangıç için ' + rec.range + ' aralığı (' + rec.series + ') uygundur. ';
      const adv = out('advice');
      adv.classList.remove('is-warn');
      if (pitch > d * 1.15 && pitch > rec.max * 1.05) { advice += 'Seçtiğiniz ' + label + ' bu mesafe için kaba kalabilir; pikseller ayrı ayrı görülebilir.'; adv.classList.add('is-warn'); }
      else if (pitch < rec.min * 0.7) advice += 'Seçtiğiniz ' + label + ' bu mesafe için gereğinden ince olabilir; küçük yazı yoksa daha geniş aralık bütçeyi rahatlatır.';
      else advice += 'Seçtiğiniz ' + label + ' bu mesafe için uygun.';
      adv.textContent = advice;
      const q = out('quote');
      const url = new URL(q.href, root.location.href);
      url.search = new URLSearchParams({w: f.w.value, h: f.h.value, d: f.d.value, pitch: f.pitch.value}).toString();
      q.href = url.toString();
      calcForm.dataset.summary = [
        'LED ekran hesap özeti (rentalekran.com)',
        'Gerçek ölçü: ' + out('size').textContent, 'Kabin: ' + out('count').textContent,
        'Çözünürlük: ' + out('res').textContent + ' (' + label + ')', 'Alan: ' + out('area').textContent,
        'Ağırlık: ' + out('kg').textContent, 'Güç: ' + out('power').textContent, advice,
      ].join('\n');
    };
    $$('[data-ratio]', calcForm).forEach(b => b.addEventListener('click', () => {
      const [a, c] = b.dataset.ratio.split(':').map(Number);
      calcForm.elements.h.value = (Number(calcForm.elements.w.value) * c / a).toFixed(2);
      run();
    }));
    calcForm.addEventListener('input', run);
    calcForm.addEventListener('change', run);
    calcForm.addEventListener('submit', e => e.preventDefault());
    root.addEventListener('resize', run);
    const copy = $('[data-copy]', calcForm);
    if (copy) copy.addEventListener('click', async () => {
      try { await navigator.clipboard.writeText(calcForm.dataset.summary || ''); copy.lastChild.textContent = ' Kopyalandı'; setTimeout(() => { copy.lastChild.textContent = ' Sonucu kopyala'; }, 2000); } catch (e) { /* clipboard unavailable */ }
    });
    out('quote').addEventListener('click', () => track('calculator_to_quote', {pitch: calcForm.elements.pitch.value}));
    run();
  }

  /* Quote planner */
  const form = $('#rle-planner-form');
  if (form) {
    const params = new URLSearchParams(root.location.search);
    const el = form.elements;
    const selected = params.get('urun');
    if (selected && Array.from(el.product.options).some(o => o.value === selected)) el.product.value = selected;
    if (params.get('talep') === 'kiralama') { const r = $$('input[name=request]', form).find(x => x.value === 'Kiralama talebi' && !x.disabled); if (r) r.checked = true; }
    if (params.get('w')) el.width.value = params.get('w');
    if (params.get('h')) el.height.value = params.get('h');
    if (params.get('d')) el.distance.value = params.get('d') + ' m';
    if (params.get('pitch')) el.note.value = 'Hesaplama aracından: P' + params.get('pitch') + ' piksel aralığı düşünülüyor.\n';
    const inline = $('[data-calc-inline]', form);
    const cab = () => el.cabinet.value.split(',').map(Number);
    const updateInline = () => {
      try {
        const [cw, ch] = cab();
        const r = calculate(Number(el.width.value), Number(el.height.value), cw, ch);
        inline.textContent = 'Örnek yerleşim: ' + r.columns + ' × ' + r.rows + ' = ' + r.count + ' kabin · gerçek ölçü ' + fmt(r.width) + ' × ' + fmt(r.height) + ' m (' + fmt(r.area) + ' m²)';
      } catch (e) { inline.textContent = ''; }
    };
    ['input', 'change'].forEach(ev => form.addEventListener(ev, e => { updateInline(); if (e.target.classList) e.target.classList.remove('is-invalid'); $('#rle-result').hidden = true; }));
    updateInline();
    const validate = () => {
      let ok = true, first = null;
      ['contact_name', 'contact_phone', 'contact_email', 'width', 'height'].forEach(n => {
        const f = el[n];
        const bad = !f.checkValidity() || (n === 'contact_phone' && f.value.replace(/\D/g, '').length < 8);
        f.classList.toggle('is-invalid', bad);
        f.setAttribute('aria-invalid', String(bad));
        if (bad) { ok = false; if (!first) first = f; }
      });
      if (first) first.focus();
      return ok;
    };
    form.addEventListener('submit', e => {
      if (!validate()) { e.preventDefault(); return; }
      track('generate_lead', {method: 'form', product: el.product.value});
      const btn = $('#rle-send'); btn.disabled = true; btn.firstChild.textContent = 'Gönderiliyor… ';
    });
    const generate = $('#rle-generate');
    if (generate) generate.addEventListener('click', () => {
      const [cw, ch] = cab();
      let r; try { r = calculate(Number(el.width.value), Number(el.height.value), cw, ch); } catch (e) { el.width.focus(); return; }
      const product = el.product.options[el.product.selectedIndex].text;
      const req = ($$('input[name=request]', form).find(x => x.checked) || {}).value || '';
      const summary = r.columns + ' sütun × ' + r.rows + ' sıra = ' + r.count + ' kabin. Örnek ekran: ' + fmt(r.width) + ' × ' + fmt(r.height) + ' m (' + fmt(r.area) + ' m²).';
      const message = [
        'Merhaba, LED ekran projem için bilgi / teklif almak istiyorum.',
        'Ad: ' + (el.contact_name.value || ''), 'Telefon: ' + (el.contact_phone.value || ''),
        'Ürün: ' + product, 'Talep: ' + req, 'Ortam: ' + el.environment.value,
        'Şehir / ilçe: ' + (el.city.value || 'Belirlenecek'), 'Tarih / süre: ' + (el.date.value || 'Belirlenecek'),
        'Hedef ölçü: ' + fmt(Number(el.width.value)) + ' × ' + fmt(Number(el.height.value)) + ' m',
        'İzleme mesafesi: ' + (el.distance.value || 'Belirlenecek'),
        'Örnek kabin: ' + (cw * 1000) + ' × ' + (ch * 1000) + ' mm', summary,
        'Proje notu: ' + (el.note.value || 'Yok'),
      ].join('\n');
      $('#rle-calculation').textContent = summary;
      $('#rle-message').value = message;
      const box = $('.planner');
      $('#rle-whatsapp').href = 'https://wa.me/' + box.dataset.wa + '?text=' + encodeURIComponent(message);
      $('#rle-email').href = 'mailto:' + box.dataset.email + '?subject=' + encodeURIComponent('LED ekran proje teklifi — ' + product) + '&body=' + encodeURIComponent(message);
      const res = $('#rle-result'); res.hidden = false;
      res.scrollIntoView({block: 'nearest', behavior: reduce ? 'auto' : 'smooth'});
      root.dispatchEvent(new CustomEvent('rentalekran:quote_prepared', {detail: {product: el.product.value, environment: el.environment.value}}));
      track('quote_prepared', {product: el.product.value});
    });
    if ($('[data-track-sent]')) track('form_submit_success', {form: 'planner'});
  }

  /* Blog category filter */
  const chips = $$('.filter-chips .chip');
  if (chips.length) chips.forEach(chip => chip.addEventListener('click', () => {
    const f = chip.dataset.filter;
    chips.forEach(c => { c.classList.toggle('is-active', c === chip); c.setAttribute('aria-pressed', String(c === chip)); });
    $$('[data-filter-grid] .blog-card').forEach(card => { card.hidden = f !== '*' && card.dataset.cat !== f; });
  }));

  /* Reading progress */
  const bar = $('[data-progress]');
  if (bar) {
    const article = $('.blog-content');
    const upd = () => { const r = article.getBoundingClientRect(); const p = Math.min(1, Math.max(0, -r.top / (r.height - root.innerHeight))); bar.style.transform = 'scaleX(' + p + ')'; };
    root.addEventListener('scroll', upd, {passive: true}); upd();
  }

  /* Copy link */
  $$('[data-copy-link]').forEach(b => b.addEventListener('click', async () => {
    try { await navigator.clipboard.writeText(b.dataset.copyLink); b.textContent = 'Kopyalandı'; } catch (e) { /* ignore */ }
  }));

  /* Contact intent tracking */
  doc.addEventListener('click', e => {
    const a = e.target.closest('a[href^="tel:"], a[href*="wa.me/"], a[href^="mailto:"]');
    if (!a) return;
    const kind = a.href.startsWith('tel:') ? 'phone' : a.href.includes('wa.me/') ? 'whatsapp' : 'email';
    track('contact_click', {method: kind, location: a.closest('header,footer,.action-bar,main') ? a.closest('header,footer,.action-bar,main').tagName.toLowerCase() : 'page'});
  });

  /* Hide the mobile action bar while the footer CTA is on screen */
  const actionBar = $('.action-bar');
  const footer = $('.site-footer');
  if (actionBar && footer && 'IntersectionObserver' in root) new IntersectionObserver(es => actionBar.classList.toggle('is-hidden', es[0].isIntersecting), {threshold: 0.05}).observe(footer);

  /* Reveal on scroll — only for elements below the first screen, so content is never hidden for crawlers */
  if (!reduce && 'IntersectionObserver' in root) {
    const io = new IntersectionObserver(es => es.forEach(en => { if (en.isIntersecting) { const t = en.target; t.classList.add('is-visible'); io.unobserve(t); setTimeout(() => { t.style.transitionDelay = ''; }, 800); } }), {rootMargin: '0px 0px -6% 0px', threshold: 0.06});
    $$('.product-card, .use-card, .guide-card, .process-step, .blog-card, .field-gallery figure, .knowledge-card, .service-card, .detail-card').forEach((el, i) => {
      if (el.getBoundingClientRect().top < root.innerHeight) return;
      el.classList.add('rle-reveal');
      el.style.transitionDelay = (i % 3) * 70 + 'ms';
      io.observe(el);
    });
  }
})(typeof window !== 'undefined' ? window : globalThis);
