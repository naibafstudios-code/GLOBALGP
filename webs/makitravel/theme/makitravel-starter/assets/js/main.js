(() => {
  const cfg = window.MAKI_CFG || {};
  const WA_NUMBER = cfg.waNumber || '573114941373';
  const SITE_QUOTE_URL = cfg.quoteUrl || 'https://makitravel.naibaf.fun/#cotizar';

  function showToast(msg) {
    const el = document.getElementById('toast');
    if (!el) return;
    el.textContent = msg;
    el.classList.add('show');
    clearTimeout(showToast._t);
    showToast._t = setTimeout(() => el.classList.remove('show'), 2800);
  }

  function openWhatsApp(text) {
    window.open(`https://wa.me/${WA_NUMBER}?text=${encodeURIComponent(text)}`, '_blank', 'noopener,noreferrer');
  }

  function formatDateES(iso) {
    if (!iso) return 'Por definir';
    const [y, m, d] = iso.split('-');
    return y && m && d ? `${d}/${m}/${y}` : iso;
  }

  function toIso(d) {
    const y = d.getFullYear();
    const m = String(d.getMonth() + 1).padStart(2, '0');
    const day = String(d.getDate()).padStart(2, '0');
    return `${y}-${m}-${day}`;
  }

  // Lightweight analytics beacon (0 PageSpeed impact, respects cookie consent)
  function getCookiePrefs() {
    try {
      const raw = localStorage.getItem('maki_cookie_prefs');
      return raw ? JSON.parse(raw) : null;
    } catch { return null; }
  }

  function trackEvent(type, label) {
    if (!cfg.restTrack) return;
    const prefs = getCookiePrefs();
    if (prefs && prefs.analytics === false) return;
    const payload = JSON.stringify({
      event_type: type,
      event_label: String(label || ''),
      page_path: cfg.pagePath || window.location.pathname,
      page_title: cfg.pageTitle || document.title,
      referrer: document.referrer || ''
    });
    try {
      if (navigator.sendBeacon) {
        navigator.sendBeacon(cfg.restTrack, new Blob([payload], { type: 'application/json' }));
      } else {
        fetch(cfg.restTrack, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: payload, keepalive: true });
      }
    } catch {}
  }

  // Track pageview deferred via requestAnimationFrame (zero forced reflow)
  requestAnimationFrame(() => trackEvent('pageview', cfg.pagePath || window.location.pathname));

  // Track direct WhatsApp & Flyer clicks
  document.querySelectorAll('[data-track-wa]').forEach((el) => {
    el.addEventListener('click', () => trackEvent('whatsapp_click', el.dataset.trackWa));
  });
  document.querySelectorAll('[data-track-flyer]').forEach((el) => {
    el.addEventListener('click', () => trackEvent('flyer_click', el.dataset.trackFlyer));
  });

  // Strict max 2-year booking range on all date inputs
  const now = new Date();
  const todayIso = toIso(now);
  const maxDate = new Date(now);
  maxDate.setFullYear(now.getFullYear() + 2);
  const maxIso = toIso(maxDate);

  document.querySelectorAll('input[type="date"]').forEach((inp) => {
    inp.min = todayIso;
    inp.max = maxIso;
  });

  function pairDates(startId, endId) {
    const s = document.getElementById(startId);
    const e = document.getElementById(endId);
    if (!s || !e) return;
    s.addEventListener('change', () => {
      if (s.value) {
        e.min = s.value;
        if (!e.value || e.value < s.value) {
          const ret = new Date(s.value + 'T12:00:00');
          ret.setDate(ret.getDate() + 4);
          const retIso = toIso(ret);
          e.value = retIso <= maxIso ? retIso : maxIso;
        }
      }
    });
  }
  pairDates('qp-start', 'qp-end');
  pairDates('bf-start', 'bf-end');
  function setupYearButtons(groupSelector, targetInputId) {
    const btns = document.querySelectorAll(groupSelector);
    const input = document.getElementById(targetInputId);
    if (!btns.length || !input) return;
    btns.forEach((btn) => {
      btn.addEventListener('click', () => {
        const year = btn.dataset.year;
        btns.forEach((b) => b.classList.toggle('active', b === btn));
        const base = input.value ? input.value.slice(5) : todayIso.slice(5);
        const candidate = `${year}-${base}`;
        input.value = candidate < todayIso ? todayIso : (candidate > maxIso ? maxIso : candidate);
        input.dispatchEvent(new Event('change'));
        showToast(`Año seleccionado: ${year}`);
      });
    });
  }
  setupYearButtons('[data-qp-year]', 'qp-start');
  setupYearButtons('[data-bf-year]', 'bf-start');


  // Practical Calendar Presets (1-click season/month auto-fill bounded to max 2 years)
  function computePresetRange(preset) {
    const start = new Date(now);
    if (preset === 'next-month') {
      start.setMonth(start.getMonth() + 1);
      start.setDate(10);
    } else if (preset === '3-months') {
      start.setMonth(start.getMonth() + 3);
      start.setDate(12);
    } else if (preset === 'mid-year') {
      const y = now.getMonth() >= 5 ? now.getFullYear() + 1 : now.getFullYear();
      start.setFullYear(y, 5, 20);
    } else if (preset === 'end-year') {
      const y = now.getMonth() >= 11 ? now.getFullYear() + 1 : now.getFullYear();
      start.setFullYear(y, 11, 15);
    } else if (preset === 'next-year') {
      start.setFullYear(now.getFullYear() + 1, 2, 15);
    }
    if (toIso(start) < todayIso) start.setTime(now.getTime() + 7 * 86400000);
    if (toIso(start) > maxIso) start.setTime(maxDate.getTime() - 5 * 86400000);
    const end = new Date(start);
    end.setDate(end.getDate() + 4);
    const endIso = toIso(end) <= maxIso ? toIso(end) : maxIso;
    return [toIso(start), endIso];
  }

  document.querySelectorAll('[data-cal-preset-group]').forEach((group) => {
    const prefix = group.dataset.calPresetGroup;
    const s = document.getElementById(`${prefix}-start`);
    const e = document.getElementById(`${prefix}-end`);
    if (!s || !e) return;
    const btns = group.querySelectorAll('.cal-preset-btn');
    btns.forEach((btn) => {
      btn.addEventListener('click', () => {
        btns.forEach((b) => b.classList.toggle('active', b === btn));
        const [startIso, endIso] = computePresetRange(btn.dataset.preset);
        s.value = startIso;
        e.min = startIso;
        e.value = endIso;
        showToast(`Fechas sugeridas: ${formatDateES(startIso)} al ${formatDateES(endIso)}`);
      });
    });
  });

  // Hero Planner Tabs (accessible aria-selected)
  let heroMode = 'Todo Incluido';
  const plannerTabs = document.querySelectorAll('.planner-tab');
  const qpDest = document.getElementById('qp-dest');
  plannerTabs.forEach((tab) => {
    tab.addEventListener('click', () => {
      plannerTabs.forEach((t) => {
        const active = t === tab;
        t.classList.toggle('active', active);
        t.setAttribute('aria-selected', String(active));
      });
      heroMode = tab.dataset.mode || 'Todo Incluido';
      if (qpDest) {
        if (heroMode === 'Terrestre') qpDest.value = 'Eje Cafetero (Terrestre)';
        else if (heroMode === 'Aéreo') qpDest.value = 'San Andrés (Nacional Aéreo)';
        else qpDest.value = 'Punta Cana (Internacional Todo Incluido)';
      }
    });
  });

  // Accessible Mobile Drawer (inert + Escape)
  const toggleBtn = document.getElementById('mobile-toggle');
  const closeBtn = document.getElementById('mobile-close');
  const drawer = document.getElementById('mobile-drawer');
  const backdrop = document.getElementById('drawer-backdrop');
  function setDrawer(open) {
    if (!drawer || !toggleBtn) return;
    drawer.classList.toggle('open', open);
    drawer.setAttribute('aria-hidden', String(!open));
    drawer.inert = !open;
    toggleBtn.setAttribute('aria-expanded', String(open));
    if (backdrop) backdrop.classList.toggle('open', open);
  }
  if (toggleBtn) toggleBtn.addEventListener('click', () => setDrawer(true));
  if (closeBtn) closeBtn.addEventListener('click', () => setDrawer(false));
  if (backdrop) backdrop.addEventListener('click', () => setDrawer(false));
  if (drawer) drawer.querySelectorAll('a').forEach((a) => a.addEventListener('click', () => setDrawer(false)));

  // Sync Origin City across Hero, Catalog, Booking Form, and Destination Modal
  const originSyncEls = document.querySelectorAll('[data-origin-sync]');
  const getSelectedOrigin = () => {
    const customInput = document.getElementById('mdm-origin-custom');
    const primary = document.getElementById('dest-origin-select') || document.getElementById('qp-origin') || document.getElementById('bf-origin');
    const val = primary ? primary.value : 'Bogotá D.C.';
    if (val === 'Otra ciudad de Colombia' && customInput && customInput.value.trim()) {
      return customInput.value.trim();
    }
    return val;
  };
  originSyncEls.forEach((sel) => {
    sel.addEventListener('change', () => {
      const v = sel.value;
      originSyncEls.forEach((other) => {
        if (other !== sel) other.value = v;
      });
    });
  });

  // Hero Quick Planner Submit
  const quickForm = document.getElementById('quick-planner-form');
  if (quickForm) {
    quickForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const origin = document.getElementById('qp-origin')?.value || getSelectedOrigin();
      const dest = document.getElementById('qp-dest').value;
      const start = formatDateES(document.getElementById('qp-start').value);
      const end = formatDateES(document.getElementById('qp-end').value);
      const people = document.getElementById('qp-people').value;
      trackEvent('whatsapp_click', 'hero-planner:' + dest);
      const msg = [
        `Hola María Cristina (MAKITRAVEL), estoy en *${origin}* y quiero viajar a *${dest}*.`,
        'Me gustaría saber costos, fechas disponibles y presupuesto completo con el *35% OFF y cuotas sin intereses*:',
        '',
        `- Ciudad más cercana: ${origin}`,
        `- Modalidad: ${heroMode}`,
        `- Destino: ${dest}`,
        `- Fecha de ida: ${start}`,
        `- Fecha de regreso: ${end}`,
        `- Viajeros: ${people}`
      ].join('\n');
      openWhatsApp(msg);
      showToast('Abriendo WhatsApp con tu cotización...');
    });
  }

  // Destination Direct Quote Buttons
  document.querySelectorAll('[data-wa-dest]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const dest = btn.dataset.waDest;
      const origin = getSelectedOrigin();
      trackEvent('whatsapp_click', 'dest:' + dest);
      openWhatsApp(
        `Hola María Cristina (MAKITRAVEL), estoy en *${origin}* y quiero viajar a *${dest}*. Me gustaría saber costos, disponibilidad de cupos con *35% OFF* y presupuesto en cuotas sin intereses.`
      );
      showToast(`Cotizando ${dest} desde ${origin}...`);
    });
  });

  // Quote Inclusions highlight
  document.querySelectorAll('[data-quote-inc]').forEach((inp) => {
    const sync = () => {
      const card = inp.closest('.inc-item');
      if (card) card.classList.toggle('is-active', inp.checked);
    };
    inp.addEventListener('change', sync);
    sync();
  });

  // Full Booking Form -> Saves to WP-Admin Metrics (Radicado) + Opens WhatsApp
  const bookingForm = document.getElementById('booking-form');
  if (bookingForm) {
    bookingForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const habeas = document.getElementById('bf-habeas');
      if (habeas && !habeas.checked) {
        showToast('Por favor autoriza la Política de Privacidad para continuar.');
        habeas.focus();
        return;
      }
      const name = document.getElementById('bf-name').value.trim() || 'Viajero';
      const origin = document.getElementById('bf-origin')?.value || getSelectedOrigin();
      const phone = (document.getElementById('bf-phone')?.value || '').trim();
      const dest = document.getElementById('bf-dest').value;
      const people = document.getElementById('bf-people').value;
      const startIso = document.getElementById('bf-start').value;
      const endIso = document.getElementById('bf-end').value;
      const slot = document.getElementById('bf-slot').value;
      const pay = document.getElementById('bf-pay').value;
      const notes = document.getElementById('bf-notes').value.trim();
      const incs = Array.from(document.querySelectorAll('[data-quote-inc]:checked')).map((el) => el.value);
      const fullNotes = `Ciudad origen: ${origin}` + (notes ? ` | ${notes}` : '');

      let radicado = '';
      if (cfg.restQuote) {
        try {
          const res = await fetch(cfg.restQuote, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ name, phone, dest, people, start_date: startIso, end_date: endIso, slot, pay, inclusions: incs, notes: fullNotes })
          });
          const data = await res.json();
          if (data && data.radicado) {
            radicado = data.radicado;
            const box = document.getElementById('quote-radicado-msg');
            if (box) {
              box.textContent = `Cotización registrada con radicado ${radicado}. Abriendo WhatsApp...`;
              box.hidden = false;
            }
          }
        } catch {}
      }

      trackEvent('whatsapp_click', 'full-quote:' + dest);
      const msg = [
        `Hola María Cristina (MAKITRAVEL), soy *${name}*, estoy en *${origin}* y quiero viajar a *${dest}*. Me gustaría saber costos y presupuesto completo con el 35% OFF:`,
        radicado ? `- Radicado: ${radicado}` : '',
        `- Ciudad más cercana: ${origin}`,
        `- Destino: ${dest}`,
        `- Viajeros: ${people}`,
        `- Fecha de ida: ${formatDateES(startIso)}`,
        `- Fecha de regreso: ${formatDateES(endIso)}`,
        incs.length ? `- Servicios en cotización: ${incs.join(', ')}` : '',
        `- Forma de pago: ${pay}`,
        `- Horario de asesoría: ${slot}`,
        notes ? `- Notas: ${notes}` : ''
      ].filter(Boolean).join('\n');

      openWhatsApp(msg);
      showToast('Cotización lista en WhatsApp');
    });
  }

  // Copy Phone & QR Share
  async function copyText(val, label) {
    try { await navigator.clipboard.writeText(val); } catch {
      const ta = document.createElement('textarea');
      ta.value = val; document.body.appendChild(ta); ta.select();
      document.execCommand('copy'); document.body.removeChild(ta);
    }
    showToast(label || `Copiado: ${val}`);
  }
  document.querySelectorAll('.brand-copy-btn').forEach((btn) => {
    btn.addEventListener('click', () => {
      const val = btn.dataset.copy || '+57 311 494 1373';
      copyText(val, 'Teléfono copiado: ' + val);
      const prev = btn.textContent;
      btn.textContent = '¡Copiado!';
      setTimeout(() => { btn.textContent = prev; }, 2000);
    });
  });
  const copyQrBtn = document.getElementById('btn-copy-qr-link');
  if (copyQrBtn) copyQrBtn.addEventListener('click', () => copyText(SITE_QUOTE_URL, 'Enlace de cotización copiado'));
  const shareQrBtn = document.getElementById('btn-share-qr-wa');
  if (shareQrBtn) shareQrBtn.addEventListener('click', () => {
    const shareMsg = `Te comparto el enlace de *MAKITRAVEL* (+20 años de experiencia, reserva con 35% OFF y cuotas sin intereses) para cotizar con Consulta Gratuita:\n${SITE_QUOTE_URL}`;
    window.open(`https://wa.me/?text=${encodeURIComponent(shareMsg)}`, '_blank', 'noopener,noreferrer');
  });

  // FAQ Accordion
  document.querySelectorAll('.faq-trigger').forEach((btn) => {
    btn.addEventListener('click', () => {
      const item = btn.closest('.faq-item');
      const isOpen = item.classList.contains('open');
      document.querySelectorAll('.faq-item.open').forEach((el) => {
        el.classList.remove('open');
        el.querySelector('.faq-trigger').setAttribute('aria-expanded', 'false');
      });
      if (!isOpen) {
        item.classList.add('open');
        btn.setAttribute('aria-expanded', 'true');
      }
    });
  });

  // Reviews Carousel
  const track = document.querySelector('[data-bgr-track]');
  const prevBtn = document.querySelector('[data-bgr-prev]');
  const nextBtn = document.querySelector('[data-bgr-next]');
  if (track) {
    const step = () => {
      const card = track.querySelector('.bgr-card');
      return card ? card.getBoundingClientRect().width + 20 : 340;
    };
    const next = () => {
      const max = track.scrollWidth - track.clientWidth - 12;
      if (track.scrollLeft >= max) track.scrollTo({ left: 0, behavior: 'smooth' });
      else track.scrollBy({ left: step(), behavior: 'smooth' });
    };
    const prev = () => {
      if (track.scrollLeft <= 12) track.scrollTo({ left: track.scrollWidth, behavior: 'smooth' });
      else track.scrollBy({ left: -step(), behavior: 'smooth' });
    };
    let timer = setInterval(next, 4600);
    const stop = () => clearInterval(timer);
    const start = () => { clearInterval(timer); timer = setInterval(next, 4600); };
    if (prevBtn) prevBtn.addEventListener('click', () => { stop(); prev(); start(); });
    if (nextBtn) nextBtn.addEventListener('click', () => { stop(); next(); start(); });
    track.addEventListener('mouseenter', stop);
    track.addEventListener('mouseleave', start);
  }

  // Tips Tabs
  const tipTabs = document.querySelectorAll('.tip-tab');
  const tipPanes = document.querySelectorAll('.tips-pane');
  tipTabs.forEach((tab) => {
    tab.addEventListener('click', () => {
      const target = tab.dataset.tipTab;
      tipTabs.forEach((t) => {
        const active = t === tab;
        t.classList.toggle('active', active);
        t.setAttribute('aria-selected', String(active));
      });
      tipPanes.forEach((p) => p.classList.toggle('active', p.id === `tips-${target}`));
    });
  });

  // Blog Category Filter Tabs
  const blogBtns = document.querySelectorAll('.blog-filter-btn');
  const blogCards = document.querySelectorAll('#blog-grid .blog-card');
  blogBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      const cat = btn.dataset.cat;
      blogBtns.forEach((b) => {
        const active = b === btn;
        b.classList.toggle('active', active);
        b.setAttribute('aria-selected', String(active));
      });
      blogCards.forEach((c) => {
        const cats = (c.dataset.cats || '').split(' ');
        c.classList.toggle('hidden-card', cat !== 'all' && !cats.includes(cat));
      });
    });
  });

  // Traveler Checklist
  const checkInputs = document.querySelectorAll('[data-readiness-check]');
  const progressFill = document.getElementById('readiness-fill');
  const progressPct = document.getElementById('readiness-pct');
  const checklistBtn = document.getElementById('btn-checklist-wa');
  function updateChecklist() {
    if (!checkInputs.length) return;
    let done = 0;
    checkInputs.forEach((inp) => {
      const lbl = inp.closest('.check-opt');
      if (lbl) lbl.classList.toggle('checked', inp.checked);
      if (inp.checked) done += 1;
    });
    const pct = Math.round((done / checkInputs.length) * 100);
    if (progressFill) progressFill.style.width = `${pct}%`;
    if (progressPct) progressPct.textContent = `${pct}% listo`;
  }
  checkInputs.forEach((inp) => inp.addEventListener('change', updateChecklist));
  updateChecklist();
  if (checklistBtn) {
    checklistBtn.addEventListener('click', () => {
      const ready = [], missing = [];
      checkInputs.forEach((inp) => (inp.checked ? ready : missing).push(inp.dataset.label || inp.value));
      trackEvent('whatsapp_click', 'checklist');
      const msg = [
        'Hola María Cristina (MAKITRAVEL), completé el *Checklist del Viajero* y quiero mi *Consulta Gratuita*:',
        ready.length ? `- Ya tengo listo: ${ready.join(', ')}` : '- Estoy iniciando mi planeación',
        missing.length ? `- Necesito asesoría en: ${missing.join(', ')}` : '- ¡Listo para cotizar y reservar!'
      ].join('\n');
      openWhatsApp(msg);
    });
  }

  // Icon-Only WhatsApp Periodic Bounce + "Consulta gratuita" Bubble
  const waWrap = document.getElementById('maki-wa-wrap');
  if (waWrap) {
    const triggerCallout = () => {
      waWrap.classList.add('is-calling');
      setTimeout(() => waWrap.classList.remove('is-calling'), 3600);
    };
    setTimeout(triggerCallout, 6000);
    setInterval(triggerCallout, 14000);
  }

  // Promo Flyer Popup (opens once per session after 5s)
  const flyerPopup = document.getElementById('maki-flyer-popup');
  function setModal(el, open) {
    if (!el) return;
    el.classList.toggle('open', open);
    el.setAttribute('aria-hidden', String(!open));
    el.inert = !open;
  }
  if (flyerPopup) {
    const fid = flyerPopup.dataset.flyerId || '1';
    const seenKey = 'maki_flyer_seen_' + fid;
    flyerPopup.querySelectorAll('[data-close-flyer]').forEach((b) => {
      b.addEventListener('click', () => {
        setModal(flyerPopup, false);
        try { sessionStorage.setItem(seenKey, '1'); } catch {}
      });
    });
    const prefs = getCookiePrefs();
    let seen = false;
    try { seen = sessionStorage.getItem(seenKey) === '1'; } catch {}
    if (!seen && (!prefs || prefs.promo !== false)) {
      let opened = false;
      const openOnce = () => {
        if (opened) return;
        opened = true;
        window.removeEventListener('scroll', onScroll);
        setModal(flyerPopup, true);
      };
      const onScroll = () => { if (window.scrollY > 240) openOnce(); };
      window.addEventListener('scroll', onScroll, { passive: true });
    }
  }

  // Cookie Banner & Granular Preferences Modal
  const cookieBanner = document.getElementById('maki-cookie-banner');
  const cookieModal = document.getElementById('maki-cookie-modal');
  const optAnalytics = document.getElementById('cookie-opt-analytics');
  const optPromo = document.getElementById('cookie-opt-promo');

  function saveCookiePrefs(analytics, promo) {
    const obj = { essential: true, analytics: !!analytics, promo: !!promo, ts: Date.now() };
    try { localStorage.setItem('maki_cookie_prefs', JSON.stringify(obj)); } catch {}
    document.cookie = `maki_cookie_consent=${encodeURIComponent(JSON.stringify(obj))}; path=/; max-age=15552000; SameSite=Lax`;
    if (cookieBanner) cookieBanner.hidden = true;
    setModal(cookieModal, false);
    showToast('Preferencias de cookies guardadas');
  }

  if (cookieBanner && !getCookiePrefs()) {
    const showCookie = () => {
      cookieBanner.hidden = false;
      window.removeEventListener('scroll', showCookie);
      window.removeEventListener('pointerdown', showCookie);
    };
    window.addEventListener('scroll', showCookie, { passive: true, once: true });
    window.addEventListener('pointerdown', showCookie, { passive: true, once: true });
  }
  const btnAccept = document.getElementById('cookie-btn-accept');
  const btnConfig = document.getElementById('cookie-btn-config');
  const btnFooterCookie = document.getElementById('open-cookie-settings');
  const btnSaveEssential = document.getElementById('cookie-save-essential');
  const btnSavePrefs = document.getElementById('cookie-save-prefs');

  if (btnAccept) btnAccept.addEventListener('click', () => saveCookiePrefs(true, true));
  if (btnConfig) btnConfig.addEventListener('click', () => setModal(cookieModal, true));
  if (btnFooterCookie) btnFooterCookie.addEventListener('click', () => {
    const p = getCookiePrefs();
    if (p && optAnalytics && optPromo) {
      optAnalytics.checked = p.analytics !== false;
      optPromo.checked = p.promo !== false;
    }
    setModal(cookieModal, true);
  });
  if (btnSaveEssential) btnSaveEssential.addEventListener('click', () => saveCookiePrefs(false, false));
  if (btnSavePrefs) btnSavePrefs.addEventListener('click', () => saveCookiePrefs(optAnalytics?.checked, optPromo?.checked));
  if (cookieModal) cookieModal.querySelectorAll('[data-close-cookie]').forEach((b) => b.addEventListener('click', () => setModal(cookieModal, false)));

  // Global Escape handler
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      setDrawer(false);
      setModal(flyerPopup, false);
      setModal(cookieModal, false);
    }
  });

  // Destination Modality Filter Tabs (Todos | Aéreo | Híbrido | Terrestre)
  const destFilterBtns = document.querySelectorAll('[data-dest-filter]');
  const destCards = document.querySelectorAll('#dest-catalog-grid .dest-slider-card');
  destFilterBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      const mode = btn.dataset.destFilter;
      destFilterBtns.forEach((b) => {
        const active = b === btn;
        b.classList.toggle('active', active);
        b.setAttribute('aria-selected', String(active));
      });
      destCards.forEach((c) => {
        const match = mode === 'all' || c.dataset.mode === mode;
        c.classList.toggle('is-hidden', !match);
        if (match) c.classList.add('is-visible');
      });
    });
  });

  // Multi-Photo Interactive Sliders inside every Destination Card (arrows, dots, touch swipe, staggered autoplay)
  document.querySelectorAll('[data-dslider]').forEach((slider, idx) => {
    const slides = slider.querySelectorAll('.dslider-slide');
    const dots = slider.querySelectorAll('.dslider-dot');
    if (slides.length < 2) return;
    let cur = 0;
    const go = (n) => {
      cur = (n + slides.length) % slides.length;
      slides.forEach((s, i) => s.classList.toggle('is-active', i === cur));
      dots.forEach((d, i) => d.classList.toggle('is-active', i === cur));
    };
    const prev = slider.querySelector('[data-ds-prev]');
    const next = slider.querySelector('[data-ds-next]');
    if (prev) prev.addEventListener('click', (e) => { e.stopPropagation(); stop(); go(cur - 1); start(); });
    if (next) next.addEventListener('click', (e) => { e.stopPropagation(); stop(); go(cur + 1); start(); });
    dots.forEach((d, i) => d.addEventListener('click', (e) => { e.stopPropagation(); stop(); go(i); start(); }));

    let touchX = 0;
    let didSwipe = false;
    slider.addEventListener('touchstart', (e) => { touchX = e.touches[0].clientX; didSwipe = false; stop(); }, { passive: true });
    slider.addEventListener('touchend', (e) => {
      const dx = e.changedTouches[0].clientX - touchX;
      if (Math.abs(dx) > 28) {
        didSwipe = true;
        go(dx < 0 ? cur + 1 : cur - 1);
        setTimeout(() => { didSwipe = false; }, 320);
      }
      start();
    }, { passive: true });

    const track = slider.querySelector('[data-open-dest]');
    if (track) {
      track.addEventListener('click', (e) => {
        if (didSwipe) { e.preventDefault(); e.stopPropagation(); return; }
        if (typeof window.__makiOpenDest === 'function') {
          window.__makiOpenDest(track.dataset.openDest, cur);
        }
      });
      track.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          if (typeof window.__makiOpenDest === 'function') {
            window.__makiOpenDest(track.dataset.openDest, cur);
          }
        }
      });
    }

    let timer = null;
    const stop = () => { if (timer) { clearInterval(timer); timer = null; } };
    const start = () => { stop(); timer = setInterval(() => go(cur + 1), 4600 + (idx % 4) * 550); };
    slider.addEventListener('mouseenter', stop);
    slider.addEventListener('mouseleave', start);
    start();
  });

  // Interactive Destination Detail Modal (Opens ONLY when tapping/clicking a destination photo)
  const destModal = document.getElementById('maki-dest-modal');
  const destDataTag = document.getElementById('maki-dest-data');
  if (destModal && destDataTag) {
    let destPayload = null;
    try { destPayload = JSON.parse(destDataTag.textContent || '{}'); } catch {}
    const destMap = new Map();
    if (destPayload && Array.isArray(destPayload.items)) {
      destPayload.items.forEach((item) => destMap.set(item.slug, item));
    }

    const elClose   = document.getElementById('mdm-close');
    const elMainImg = document.getElementById('mdm-main-img');
    const elBadge   = document.getElementById('mdm-badge');
    const elThumbs  = document.getElementById('mdm-thumbs');
    const elScarc   = document.getElementById('mdm-scarcity-text');
    const elRegion  = document.getElementById('mdm-region');
    const elTitle   = document.getElementById('mdm-title');
    const elStory   = document.getElementById('mdm-story');
    const elHigh    = document.getElementById('mdm-highlights');
    const elInc     = document.getElementById('mdm-includes');
    const elOrigin  = document.getElementById('mdm-origin');
    const elCustomW = document.getElementById('mdm-origin-custom-wrap');
    const elCustom  = document.getElementById('mdm-origin-custom');
    const elPeople  = document.getElementById('mdm-people');
    const elModeW   = document.getElementById('mdm-mode-wrap');
    const elModeSel = document.getElementById('mdm-mode-select');
    const elPreview = document.getElementById('mdm-wa-preview');
    const elWaCta   = document.getElementById('mdm-wa-cta');
    const elGoto    = document.getElementById('mdm-goto-form');

    let activeItem = null;
    let lastFocus = null;

    const getModalOrigin = () => {
      const val = elOrigin ? elOrigin.value : 'Bogotá D.C.';
      if (val === 'Otra ciudad de Colombia' && elCustom && elCustom.value.trim()) {
        return elCustom.value.trim();
      }
      return val;
    };

    const syncModalWhatsApp = () => {
      if (!activeItem) return;
      const isCustom = elOrigin && elOrigin.value === 'Otra ciudad de Colombia';
      if (elCustomW) elCustomW.hidden = !isCustom;
      const origin = getModalOrigin();
      const people = elPeople ? elPeople.value : '2 personas (Pareja)';
      const modeTxt = (activeItem.mode === 'hibrido' && elModeSel)
        ? elModeSel.value
        : activeItem.badge;

      const msg = [
        `Hola María Cristina (MAKITRAVEL), estoy en *${origin}* y quiero viajar a *${activeItem.name}* (${modeTxt}, ${people}).`,
        `Vi que quedan solo *${activeItem.spots} cupos con 35% OFF* a cuotas sin intereses ni cuotas de manejo.`,
        'Me gustaría saber costos, fechas disponibles y presupuesto completo para separar mi cupo.'
      ].join(' ');

      if (elPreview) {
        elPreview.textContent = `“Estoy en ${origin} y quiero viajar a ${activeItem.name} (${people}) — quiero saber costos, cupos con 35% OFF y presupuesto.”`;
      }
      if (elWaCta) {
        elWaCta.href = 'https://wa.me/' + WA_NUMBER + '?text=' + encodeURIComponent(msg);
      }
    };

    const closeDestModal = () => {
      destModal.classList.remove('is-open');
      destModal.hidden = true;
      document.body.classList.remove('mdm-lock');
      if (lastFocus && typeof lastFocus.focus === 'function') lastFocus.focus();
    };

    window.__makiOpenDest = (slug, startSlideIdx = 0) => {
      const item = destMap.get(slug);
      if (!item || !destPayload) return;
      activeItem = item;
      lastFocus = document.activeElement;

      const base = destPayload.imgBase || '';
      const ver = destPayload.ver ? `?v=${destPayload.ver}` : '';
      const slides = item.slides || [];
      const activeIdx = Math.max(0, Math.min(startSlideIdx, slides.length - 1));

      if (elMainImg && slides[activeIdx]) {
        elMainImg.src = `${base}${slides[activeIdx]}.webp${ver}`;
        elMainImg.alt = `${item.name} — fotografía real MAKITRAVEL`;
      }
      if (elBadge) elBadge.textContent = item.badge || 'Aéreo';
      if (elScarc) elScarc.textContent = item.scarcity || `El 35% OFF se agota · Quedan solo ${item.spots || 2} cupos esta semana`;
      if (elRegion) elRegion.textContent = `${item.region} · Ideal para: ${item.best_for || 'Familias y parejas'}`;
      if (elTitle) elTitle.textContent = item.headline || `Disfruta un viaje a ${item.name}`;
      if (elStory) elStory.textContent = item.story || item.desc || '';

      if (elHigh) {
        elHigh.innerHTML = (item.highlights || []).map((h) => `<li>${h}</li>`).join('');
      }
      if (elInc) {
        elInc.innerHTML = (item.includes || []).map((h) => `<li>${h}</li>`).join('');
      }
      if (elThumbs) {
        elThumbs.innerHTML = slides.map((sl, i) => (
          `<button type="button" class="mdm-thumb${i === activeIdx ? ' is-active' : ''}" data-mdm-idx="${i}" aria-label="Ver foto ${i + 1} de ${item.name}">` +
          `<img src="${base}${sl}-480w.webp${ver}" alt="${item.name} foto ${i + 1}" width="160" height="90" loading="lazy" />` +
          `</button>`
        )).join('');
        elThumbs.querySelectorAll('.mdm-thumb').forEach((tb) => {
          tb.addEventListener('click', () => {
            const idx = parseInt(tb.dataset.mdmIdx || '0', 10);
            if (elMainImg && slides[idx]) elMainImg.src = `${base}${slides[idx]}.webp${ver}`;
            elThumbs.querySelectorAll('.mdm-thumb').forEach((x, xi) => x.classList.toggle('is-active', xi === idx));
          });
        });
      }

      if (elModeW) elModeW.hidden = item.mode !== 'hibrido';
      if (elOrigin) {
        const synced = document.getElementById('dest-origin-select')?.value;
        if (synced) elOrigin.value = synced;
      }

      syncModalWhatsApp();
      destModal.hidden = false;
      requestAnimationFrame(() => destModal.classList.add('is-open'));
      document.body.classList.add('mdm-lock');
      if (elClose) elClose.focus();
      trackEvent('dest_popup_open', slug);
    };

    [elOrigin, elPeople, elModeSel].forEach((el) => el && el.addEventListener('change', syncModalWhatsApp));
    if (elCustom) elCustom.addEventListener('input', syncModalWhatsApp);
    if (elWaCta) {
      elWaCta.addEventListener('click', () => {
        if (activeItem) trackEvent('whatsapp_click', 'dest-popup:' + activeItem.slug);
      });
    }
    if (elGoto) {
      elGoto.addEventListener('click', () => {
        const bfDest = document.getElementById('bf-dest');
        const bfOrigin = document.getElementById('bf-origin');
        if (bfDest && activeItem && activeItem.bf_value) bfDest.value = activeItem.bf_value;
        if (bfOrigin && elOrigin) bfOrigin.value = elOrigin.value;
        closeDestModal();
        const target = document.getElementById('cotizar');
        if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      });
    }
    if (elClose) elClose.addEventListener('click', closeDestModal);
    destModal.addEventListener('click', (e) => {
      if (e.target === destModal) closeDestModal();
    });
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && !destModal.hidden) closeDestModal();
    });
  }

  // Smooth GPU Scroll Reveal for Destination Cards (below-the-fold only, zero CLS)
  if ('IntersectionObserver' in window && destCards.length) {
    document.documentElement.classList.add('js-reveal-ready');
    const io = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          io.unobserve(entry.target);
        }
      });
    }, { rootMargin: '0px 0px -40px 0px', threshold: 0.08 });
    destCards.forEach((c) => io.observe(c));
  }

  // CRO Vacation Calculator (35% OFF + Cuotas Sin Intereses) for Pillar Articles
  document.querySelectorAll('[data-maki-calc]').forEach((calc) => {
    const destName = calc.dataset.dest || 'tu destino';
    const baseAir  = parseInt(calc.dataset.air || '2490000', 10);
    const baseLand = parseInt(calc.dataset.land || String(baseAir), 10);
    const sMode = calc.querySelector('[data-c-mode]');
    const sPax  = calc.querySelector('[data-c-pax]');
    const sCat  = calc.querySelector('[data-c-cat]');
    const sCuo  = calc.querySelector('[data-c-cuotas]');
    const outSave  = calc.querySelector('[data-o-save]');
    const outTotal = calc.querySelector('[data-o-total]');
    const outCuota = calc.querySelector('[data-o-cuota]');
    const btnWa    = calc.querySelector('[data-o-wa]');
    const fmtCOP   = (n) => '$' + Math.round(n).toLocaleString('es-CO') + ' COP';

    const recalc = () => {
      const base = (sMode?.value === 'terrestre') ? baseLand : baseAir;
      const pax  = Math.max(1, parseInt(sPax?.value || '2', 10));
      const mult = parseFloat(sCat?.value || '1');
      const mths = Math.max(1, parseInt(sCuo?.value || '6', 10));
      const full = base * pax * mult;
      const net  = full * 0.65; // 35% OFF real
      const save = full - net;
      const cuota = net / mths;
      if (outSave)  outSave.textContent  = fmtCOP(save);
      if (outTotal) outTotal.textContent = fmtCOP(net);
      if (outCuota) outCuota.textContent = fmtCOP(cuota) + '/mes (0% interés)';
      if (btnWa) {
        const msg = `Hola María Cristina (MAKITRAVEL), calculé mi viaje a ${destName} (${sMode?.options[sMode.selectedIndex]?.text || ''}, ${pax} personas, ${mths} cuotas sin intereses) por ${fmtCOP(net)} con 35% OFF. Quiero mi Consulta Gratuita.`;
        btnWa.href = 'https://wa.me/' + WA_NUMBER + '?text=' + encodeURIComponent(msg);
      }
    };
    [sMode, sPax, sCat, sCuo].forEach((el) => el && el.addEventListener('change', recalc));
    recalc();
  });

  // Interactive Star Rating Widget on Pillar Articles
  document.querySelectorAll('[data-maki-rate]').forEach((box) => {
    const msg = box.querySelector('[data-rate-msg]');
    box.querySelectorAll('.maki-star-btn').forEach((b) => {
      b.addEventListener('click', () => {
        const v = parseInt(b.dataset.star || '5', 10);
        box.querySelectorAll('.maki-star-btn').forEach((x) => x.classList.toggle('is-on', parseInt(x.dataset.star, 10) <= v));
        if (msg) msg.textContent = `¡Gracias! Calificaste esta guía con ${v}/5 ★.`;
      });
    });
  });

  // Lightweight Native <dialog> Lightbox for Clickable Proof Photos
  const zooms = document.querySelectorAll('[data-maki-zoom]');
  if (zooms.length && 'HTMLDialogElement' in window) {
    const dlg = document.createElement('dialog');
    dlg.className = 'maki-lightbox-dlg';
    dlg.innerHTML = '<button type="button" class="maki-lightbox-close" aria-label="Cerrar imagen">Cerrar ✕</button><img alt="" /><p class="maki-cta-sub" style="color:#B8F4FA;text-align:center;"></p>';
    document.body.appendChild(dlg);
    const dImg = dlg.querySelector('img');
    const dCap = dlg.querySelector('p');
    dlg.querySelector('button').addEventListener('click', () => dlg.close());
    dlg.addEventListener('click', (e) => { if (e.target === dlg) dlg.close(); });
    zooms.forEach((a) => {
      a.addEventListener('click', (e) => {
        e.preventDefault();
        const innerImg = a.querySelector('img');
        dImg.src = a.getAttribute('href') || (innerImg ? innerImg.src : '');
        dImg.alt = innerImg ? innerImg.alt : '';
        dCap.textContent = a.dataset.makiZoom || dImg.alt;
        dlg.showModal();
      });
    });
  }

})();
