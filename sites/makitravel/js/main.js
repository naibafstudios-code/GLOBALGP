(() => {
  const WA_NUMBER = '573114941373';

  function showToast(msg) {
    const el = document.getElementById('toast');
    if (!el) return;
    el.textContent = msg;
    el.classList.add('show');
    clearTimeout(showToast._t);
    showToast._t = setTimeout(() => el.classList.remove('show'), 2600);
  }

  function openWhatsApp(text) {
    const url = `https://wa.me/${WA_NUMBER}?text=${encodeURIComponent(text)}`;
    window.open(url, '_blank', 'noopener,noreferrer');
  }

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

  // Quick Hero Planner -> WhatsApp
  const quickForm = document.getElementById('quick-planner-form');
  if (quickForm) {
    quickForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const dest = document.getElementById('qp-dest').value;
      const people = document.getElementById('qp-people').value;
      const month = document.getElementById('qp-date').value.trim() || 'Por definir';
      const msg = [
        'Hola María Cristina (MAKITRAVEL), quiero solicitar mi *Consulta Gratuita*:',
        '',
        `- Destino de interés: ${dest}`,
        `- Viajeros: ${people}`,
        `- Fecha aproximada: ${month}`,
        '',
        'Me gustaría recibir asesoría personalizada para cotizar mi viaje de forma segura.'
      ].join('\n');
      openWhatsApp(msg);
      showToast('Abriendo WhatsApp con tu solicitud...');
    });
  }

  // Destination Direct WhatsApp Buttons
  document.querySelectorAll('[data-wa-dest]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const dest = btn.dataset.waDest;
      const msg = `Hola MAKITRAVEL, quiero información y mi *Consulta Gratuita* para viajar a *${dest}*. ¿Me ayudas a cotizarlo?`;
      openWhatsApp(msg);
      showToast(`Cotizando ${dest} en WhatsApp...`);
    });
  });

  // Full Booking & Custom Quote Form -> WhatsApp
  const bookingForm = document.getElementById('booking-form');
  if (bookingForm) {
    bookingForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const name = document.getElementById('bf-name').value.trim() || 'Viajero';
      const dest = document.getElementById('bf-dest').value;
      const people = document.getElementById('bf-people').value;
      const date = document.getElementById('bf-date').value.trim() || 'Por definir';
      const slot = document.getElementById('bf-slot').value;
      const pay = document.getElementById('bf-pay').value;
      const notes = document.getElementById('bf-notes').value.trim();

      const msg = [
        'Hola María Cristina (MAKITRAVEL), quiero agendar mi *Consulta Gratuita* y cotizar mi viaje:',
        '',
        `- Nombre: ${name}`,
        `- Destino: ${dest}`,
        `- Número de viajeros: ${people}`,
        `- Fecha estimada: ${date}`,
        `- Horario preferido para asesoría: ${slot}`,
        `- Medio de pago de interés: ${pay}`,
        notes ? `- Detalles adicionales: ${notes}` : ''
      ].filter(Boolean).join('\n');

      openWhatsApp(msg);
      showToast('Redirigiendo a WhatsApp con tu cotización...');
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

  // Copy Phone Button
  document.querySelectorAll('.brand-copy-btn').forEach((btn) => {
    btn.addEventListener('click', async () => {
      const val = btn.dataset.copy || '+57 311 494 1373';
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
      const prev = btn.textContent;
      btn.textContent = '¡Copiado!';
      showToast('Teléfono copiado: ' + val);
      setTimeout(() => { btn.textContent = prev; }, 2000);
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
})();
