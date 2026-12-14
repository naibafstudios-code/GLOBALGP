(() => {
  'use strict';

  const WA_BASE = 'https://api.whatsapp.com/send?phone=573002126933&text=';
  const openWA = (text) => {
    window.open(WA_BASE + encodeURIComponent(text), '_blank', 'noopener,noreferrer');
  };

  // Accessible Mobile Drawer (inert + Escape)
  const burger = document.getElementById('bla-burger');
  const drawer = document.getElementById('bla-drawer');
  const closeBtn = document.getElementById('bla-drawer-close');
  const backdrop = document.getElementById('bla-backdrop');

  const setDrawer = (open) => {
    if (!drawer || !burger) return;
    drawer.classList.toggle('is-open', open);
    drawer.setAttribute('aria-hidden', String(!open));
    drawer.inert = !open;
    burger.setAttribute('aria-expanded', String(open));
    if (backdrop) backdrop.classList.toggle('is-open', open);
    if (!open) burger.focus();
  };

  if (burger) burger.addEventListener('click', () => setDrawer(true));
  if (closeBtn) closeBtn.addEventListener('click', () => setDrawer(false));
  if (backdrop) backdrop.addEventListener('click', () => setDrawer(false));
  if (drawer) drawer.querySelectorAll('a').forEach((a) => a.addEventListener('click', () => setDrawer(false)));
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && drawer && drawer.classList.contains('is-open')) setDrawer(false);
  });

  // One-click Copy Phone (.bla-copy-trigger)
  document.querySelectorAll('[data-copy-phone]').forEach((btn) => {
    const original = btn.dataset.copyLabel || btn.textContent.trim();
    btn.addEventListener('click', async () => {
      try {
        await navigator.clipboard.writeText('+573002126933');
      } catch {
        const tmp = document.createElement('textarea');
        tmp.value = '+573002126933';
        document.body.appendChild(tmp);
        tmp.select();
        document.execCommand('copy');
        tmp.remove();
      }
      btn.classList.add('is-copied');
      btn.textContent = '¡Copiado!';
      setTimeout(() => {
        btn.classList.remove('is-copied');
        btn.textContent = original;
      }, 2200);
    });
  });

  // Accessible Catalog Filter Tabs
  const tabs = document.querySelectorAll('[data-cat-tab]');
  const cards = document.querySelectorAll('[data-cat-item]');
  tabs.forEach((tab) => {
    tab.addEventListener('click', () => {
      const cat = tab.dataset.catTab;
      tabs.forEach((t) => t.setAttribute('aria-selected', String(t === tab)));
      cards.forEach((c) => {
        c.hidden = !(cat === 'all' || c.dataset.catItem === cat);
      });
    });
  });

  // Hero Quick Quote Console -> WhatsApp
  const heroForm = document.getElementById('bla-hero-form');
  if (heroForm) {
    heroForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const item = document.getElementById('hq-item')?.value || 'Bicicleta nueva';
      const pay = document.getElementById('hq-pay')?.value || 'Crédito fácil';
      const city = (document.getElementById('hq-city')?.value || 'Medellín').trim();
      openWA(`Hola estoy interesad@ o estoy buscando: ${item}. Modalidad de pago: ${pay}. Envío o recogida en: ${city}.`);
    });
  }

  // Product Direct Quote Buttons
  document.querySelectorAll('[data-wa-product]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const prod = btn.dataset.waProduct || 'bicicletas y repuestos';
      openWA(`Hola estoy interesad@ o estoy buscando: ${prod}. ¿Me confirmas disponibilidad, envío nacional o precio con 5% OFF en efectivo/transferencia?`);
    });
  });

  // Interactive Workshop Before / After Slider
  const baWrap = document.getElementById('bla-ba-wrap');
  const baRange = document.getElementById('bla-ba-range');
  if (baWrap && baRange) {
    const syncBa = () => baWrap.style.setProperty('--pos', baRange.value + '%');
    baRange.addEventListener('input', syncBa);
    syncBa();
  }

  // Credit vs 5% OFF Cash Interactive Simulator
  const simAmount = document.getElementById('sim-amount');
  const simMonths = document.getElementById('sim-months');
  const simAmountLbl = document.getElementById('sim-amount-val');
  const outQuota = document.getElementById('sim-out-quota');
  const outCash = document.getElementById('sim-out-cash');
  const simCta = document.getElementById('sim-wa-cta');
  const fmtCOP = (n) => '$' + Math.round(n).toLocaleString('es-CO') + ' COP';

  const updateSim = () => {
    if (!simAmount || !simMonths) return;
    const val = parseInt(simAmount.value || '1400000', 10);
    const months = parseInt(simMonths.value || '6', 10);
    const cash = val * 0.95; // 5% OFF real efectivo/transferencia
    const quota = val / months;
    if (simAmountLbl) simAmountLbl.textContent = fmtCOP(val);
    if (outQuota) outQuota.textContent = fmtCOP(quota) + ' /mes';
    if (outCash) outCash.textContent = fmtCOP(cash);
    if (simCta) {
      const msg = `Hola estoy interesad@ o estoy buscando financiar una compra aproximada de ${fmtCOP(val)} en ${months} cuotas (o pago de contado con 5% OFF a ${fmtCOP(cash)}).`;
      simCta.href = WA_BASE + encodeURIComponent(msg);
    }
  };
  if (simAmount && simMonths) {
    simAmount.addEventListener('input', updateSim);
    simMonths.addEventListener('change', updateSim);
    updateSim();
  }

  // Contact / Booking Form (Habeas Data mandatory unchecked)
  const contactForm = document.getElementById('bla-contact-form');
  if (contactForm) {
    contactForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const habeas = document.getElementById('cf-habeas');
      if (habeas && !habeas.checked) {
        habeas.focus();
        alert('Por favor autoriza la Política de Privacidad (Ley 1581) para continuar.');
        return;
      }
      const name = (document.getElementById('cf-name')?.value || 'Ciclista').trim();
      const city = (document.getElementById('cf-city')?.value || 'Medellín').trim();
      const need = document.getElementById('cf-need')?.value || 'Asesoría de compra';
      const notes = (document.getElementById('cf-notes')?.value || '').trim();
      const msg = `Hola estoy interesad@ o estoy buscando (${need}). Soy ${name} en ${city}.${notes ? ' Detalles: ' + notes : ''}`;
      openWA(msg);
    });
  }

  // Deferred Cookie Consent Banner (Zero CLS on initial paint)
  const cookieBar = document.getElementById('bla-cookie-bar');
  const acceptBtn = document.getElementById('bla-cookie-accept');
  const openCookieBtns = document.querySelectorAll('[data-open-cookies]');
  const seenCookie = (() => { try { return localStorage.getItem('bla_cookies_ok'); } catch { return '1'; } })();

  if (cookieBar && !seenCookie) {
    let shown = false;
    const onScrollShow = () => {
      if (!shown && window.scrollY > 320) {
        shown = true;
        cookieBar.hidden = false;
        window.removeEventListener('scroll', onScrollShow);
      }
    };
    window.addEventListener('scroll', onScrollShow, { passive: true });
  }
  if (acceptBtn && cookieBar) {
    acceptBtn.addEventListener('click', () => {
      try { localStorage.setItem('bla_cookies_ok', '1'); } catch {}
      cookieBar.hidden = true;
    });
  }
  openCookieBtns.forEach((b) => {
    b.addEventListener('click', (e) => {
      e.preventDefault();
      if (cookieBar) cookieBar.hidden = false;
    });
  });
})();
