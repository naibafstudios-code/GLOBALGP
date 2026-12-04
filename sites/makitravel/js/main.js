(() => {
  const WA_NUMBER = '573114941373';
  const SITE_QUOTE_URL = 'https://makitravel.naibaf.fun/#cotizar';

  function showToast(msg) {
    const el = document.getElementById('toast');
    if (!el) return;
    el.textContent = msg;
    el.classList.add('show');
    clearTimeout(showToast._t);
    showToast._t = setTimeout(() => el.classList.remove('show'), 2600);
  }

  function openWhatsApp(text) {
    window.open(`https://wa.me/${WA_NUMBER}?text=${encodeURIComponent(text)}`, '_blank', 'noopener,noreferrer');
  }

  function formatDateES(iso) {
    if (!iso) return 'Por definir';
    const [y, m, d] = iso.split('-');
    if (!y || !m || !d) return iso;
    return `${d}/${m}/${y}`;
  }

  // Set default min (today) and max (+2 years) on all date inputs
  const now = new Date();
  const todayIso = now.toISOString().split('T')[0];
  const maxDate = new Date(now);
  maxDate.setFullYear(now.getFullYear() + 2);
  const maxIso = maxDate.toISOString().split('T')[0];
  document.querySelectorAll('input[type="date"]').forEach((inp) => {
    inp.min = todayIso;
    inp.max = maxIso;
  });

  // Keep return date >= start date
  function pairDates(startId, endId) {
    const s = document.getElementById(startId);
    const e = document.getElementById(endId);
    if (!s || !e) return;
    s.addEventListener('change', () => {
      if (s.value) {
        e.min = s.value;
        if (e.value && e.value < s.value) e.value = s.value;
      }
    });
  }
  pairDates('qp-start', 'qp-end');
  pairDates('bf-start', 'bf-end');

  // Quick Year Selector buttons (update date picker year cleanly)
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
        input.value = candidate < todayIso ? todayIso : candidate;
        input.dispatchEvent(new Event('change'));
        showToast(`Año seleccionado: ${year}`);
      });
    });
  }
  setupYearButtons('[data-qp-year]', 'qp-start');
  setupYearButtons('[data-bf-year]', 'bf-start');

  // Hero Planner Mode Tabs (Todo Incluido | Aéreo | Terrestre)
  let heroMode = 'Todo Incluido';
  const plannerTabs = document.querySelectorAll('.planner-tab');
  const qpDest = document.getElementById('qp-dest');
  plannerTabs.forEach((tab) => {
    tab.addEventListener('click', () => {
      plannerTabs.forEach((t) => t.classList.toggle('active', t === tab));
      heroMode = tab.dataset.mode || 'Todo Incluido';
      if (qpDest) {
        if (heroMode === 'Terrestre') qpDest.value = 'Eje Cafetero (Terrestre)';
        else if (heroMode === 'Aéreo') qpDest.value = 'San Andrés (Nacional Aéreo)';
        else qpDest.value = 'Punta Cana (Internacional Todo Incluido)';
      }
    });
  });

  // Mobile Menu
  const toggle = document.getElementById('mobile-toggle');
  const nav = document.getElementById('nav-links');
  if (toggle && nav) {
    toggle.addEventListener('click', () => {
      const open = nav.classList.toggle('open');
      toggle.setAttribute('aria-expanded', String(open));
    });
    nav.querySelectorAll('a').forEach((a) => {
      a.addEventListener('click', () => {
        nav.classList.remove('open');
        toggle.setAttribute('aria-expanded', 'false');
      });
    });
  }

  // Hero Quick Planner Submit -> WhatsApp
  const quickForm = document.getElementById('quick-planner-form');
  if (quickForm) {
    quickForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const dest = document.getElementById('qp-dest').value;
      const start = formatDateES(document.getElementById('qp-start').value);
      const end = formatDateES(document.getElementById('qp-end').value);
      const people = document.getElementById('qp-people').value;
      const msg = [
        'Hola María Cristina (MAKITRAVEL), quiero solicitar mi *Consulta Gratuita*:',
        '',
        `- Modalidad: ${heroMode}`,
        `- Destino: ${dest}`,
        `- Fecha de ida: ${start}`,
        `- Fecha de regreso: ${end}`,
        `- Viajeros: ${people}`,
        '',
        'Me gustaría cotizar mi viaje de forma segura.'
      ].join('\n');
      openWhatsApp(msg);
      showToast('Abriendo WhatsApp con tu cotización...');
    });
  }

  // Direct Destination WhatsApp Buttons
  document.querySelectorAll('[data-wa-dest]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const dest = btn.dataset.waDest;
      openWhatsApp(`Hola MAKITRAVEL, quiero mi *Consulta Gratuita* y cotización para viajar a *${dest}*.`);
      showToast(`Cotizando ${dest} en WhatsApp...`);
    });
  });

  // Interactive Quote Inclusions visual highlight
  const quoteIncInputs = document.querySelectorAll('[data-quote-inc]');
  quoteIncInputs.forEach((inp) => {
    const sync = () => {
      const card = inp.closest('.inc-item');
      if (card) card.classList.toggle('is-active', inp.checked);
    };
    inp.addEventListener('change', sync);
    sync();
  });

  // Full Agenda + Quote Form -> WhatsApp
  const bookingForm = document.getElementById('booking-form');
  if (bookingForm) {
    bookingForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const name = document.getElementById('bf-name').value.trim() || 'Viajero';
      const dest = document.getElementById('bf-dest').value;
      const people = document.getElementById('bf-people').value;
      const start = formatDateES(document.getElementById('bf-start').value);
      const end = formatDateES(document.getElementById('bf-end').value);
      const apptDate = formatDateES(document.getElementById('bf-appt-date').value);
      const slot = document.getElementById('bf-slot').value;
      const pay = document.getElementById('bf-pay').value;
      const notes = document.getElementById('bf-notes').value.trim();

      const selectedIncs = Array.from(document.querySelectorAll('[data-quote-inc]:checked')).map(
        (el) => el.value
      );

      const msg = [
        'Hola María Cristina (MAKITRAVEL), quiero agendar mi *Consulta Gratuita* y cotizar mi viaje:',
        '',
        `- Nombre: ${name}`,
        `- Destino: ${dest}`,
        `- Viajeros: ${people}`,
        `- Fecha de ida: ${start}`,
        `- Fecha de regreso: ${end}`,
        selectedIncs.length ? `- Servicios en mi cotización: ${selectedIncs.join(', ')}` : '',
        `- Cita de asesoría: ${apptDate} (${slot})`,
        `- Medio de pago: ${pay}`,
        notes ? `- Detalles adicionales: ${notes}` : ''
      ].filter(Boolean).join('\n');

      openWhatsApp(msg);
      showToast('Enviando tu cotización completa a WhatsApp...');
    });
  }

  // Copy Link / Copy Phone Buttons
  async function copyText(val, label) {
    try {
      await navigator.clipboard.writeText(val);
    } catch {
      const ta = document.createElement('textarea');
      ta.value = val;
      document.body.appendChild(ta);
      ta.select();
      document.execCommand('copy');
      document.body.removeChild(ta);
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
  if (copyQrBtn) {
    copyQrBtn.addEventListener('click', () => {
      copyText(SITE_QUOTE_URL, 'Enlace de cotización copiado para compartir');
    });
  }

  const shareQrBtn = document.getElementById('btn-share-qr-wa');
  if (shareQrBtn) {
    shareQrBtn.addEventListener('click', () => {
      const shareMsg = `Te comparto el enlace de *MAKITRAVEL* (más de 20 años de experiencia en viajes seguros) para cotizar con Consulta Gratuita:\n${SITE_QUOTE_URL}`;
      window.open(`https://wa.me/?text=${encodeURIComponent(shareMsg)}`, '_blank', 'noopener,noreferrer');
    });
  }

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

  // Google Reviews Carousel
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
    let timer = setInterval(next, 4400);
    const stop = () => clearInterval(timer);
    const start = () => { clearInterval(timer); timer = setInterval(next, 4400); };

    if (prevBtn) prevBtn.addEventListener('click', () => { stop(); prev(); start(); });
    if (nextBtn) nextBtn.addEventListener('click', () => { stop(); next(); start(); });
    track.addEventListener('mouseenter', stop);
    track.addEventListener('mouseleave', start);
    track.addEventListener('touchstart', stop, { passive: true });
    track.addEventListener('touchend', start, { passive: true });
  }

  // Interactive Travel Tips Tabs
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
      tipPanes.forEach((pane) => {
        pane.classList.toggle('active', pane.id === `tips-${target}`);
      });
    });
  });

  // Live Traveler Readiness Checklist -> WhatsApp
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
      const ready = [];
      const missing = [];
      checkInputs.forEach((inp) => {
        const label = inp.dataset.label || inp.value;
        if (inp.checked) ready.push(label);
        else missing.push(label);
      });
      const msg = [
        'Hola María Cristina (MAKITRAVEL), acabo de revisar el *Checklist del Viajero* en la web y quiero mi *Consulta Gratuita*:',
        '',
        ready.length ? `- Ya tengo listo: ${ready.join(', ')}` : '- Aún estoy empezando a planear mi viaje',
        missing.length ? `- Necesito asesoría en: ${missing.join(', ')}` : '- ¡Ya tengo todo listo para cotizar y reservar!',
        '',
        '¿Me ayudas a organizarlo de forma segura?'
      ].join('\n');
      openWhatsApp(msg);
      showToast('Enviando tu checklist a WhatsApp...');
    });
  }
})();
