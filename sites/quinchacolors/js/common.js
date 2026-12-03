export const WHATSAPP_NUMBER = '573223974069';

export function formatCOP(amount) {
  return '$' + Math.round(amount).toLocaleString('es-CO') + ' COP';
}

export function showToast(message) {
  const el = document.getElementById('toast');
  if (!el) return;
  el.textContent = message;
  el.classList.add('show');
  clearTimeout(showToast._t);
  showToast._t = setTimeout(() => el.classList.remove('show'), 2800);
}

export function openWhatsApp(message) {
  window.open(`https://wa.me/${WHATSAPP_NUMBER}?text=${encodeURIComponent(message)}`, '_blank', 'noopener');
}

export function initSiteChrome() {
  const header = document.getElementById('site-header');
  if (header) {
    window.addEventListener('scroll', () => {
      header.classList.toggle('scrolled', window.scrollY > 18);
    });
  }

  const mobileBtn = document.getElementById('mobile-toggle');
  const navLinks = document.getElementById('nav-links');
  if (mobileBtn && navLinks) {
    mobileBtn.addEventListener('click', () => navLinks.classList.toggle('open'));
    navLinks.querySelectorAll('a').forEach((a) => {
      a.addEventListener('click', () => navLinks.classList.remove('open'));
    });
  }

  // Catalog filter pills (if present on page)
  const filterPills = document.querySelectorAll('.filter-pill');
  const productCards = document.querySelectorAll('.product-card');
  if (filterPills.length && productCards.length) {
    filterPills.forEach((pill) => {
      pill.addEventListener('click', () => {
        const cat = pill.dataset.filter;
        filterPills.forEach((p) => p.classList.toggle('active', p === pill));
        productCards.forEach((card) => {
          card.classList.toggle('hidden', !(cat === 'all' || card.dataset.category === cat));
        });
      });
    });
  }

  // Corporate B2B form (if present on page)
  const corpForm = document.getElementById('corp-form');
  const corpQty = document.getElementById('corp-qty');
  if (corpForm && corpQty) {
    const badge = document.getElementById('corp-discount-badge');
    const text = document.getElementById('corp-discount-text');
    const updateDiscount = () => {
      const val = corpQty.value;
      if (val === '12-24') {
        badge.textContent = '15% DTO';
        text.textContent = 'Descuento Emprendedor / PyME aplicado';
      } else if (val === '25-49') {
        badge.textContent = '22% DTO';
        text.textContent = 'Tarifa Corporativa + Muestra Digital gratis';
      } else if (val === '50-99') {
        badge.textContent = '30% DTO';
        text.textContent = 'Tarifa Mayorista + Prioridad de taller';
      } else {
        badge.textContent = 'PRECIO FÁBRICA';
        text.textContent = 'Cotización especial de alto volumen';
      }
    };
    corpQty.addEventListener('change', updateDiscount);
    updateDiscount();

    corpForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const company = document.getElementById('corp-company').value.trim();
      const contact = document.getElementById('corp-contact').value.trim();
      const qty = corpQty.value;
      const notes = document.getElementById('corp-notes').value.trim();
      const items = Array.from(document.querySelectorAll('input[name="corp-item"]:checked')).map((el) => el.value);

      const msg = [
        'Hola Quincha Colors, solicito una *Cotización Corporativa (B2B)*:',
        '',
        `- Empresa / Organización: ${company || 'Por definir'}`,
        `- Contacto: ${contact || 'No especificado'}`,
        `- Productos: ${items.length ? items.join(', ') : 'Kit Corporativo completo'}`,
        `- Volumen estimado: ${qty} unidades`,
        notes ? `- Detalles: ${notes}` : ''
      ]
        .filter(Boolean)
        .join('\n');

      openWhatsApp(msg);
      showToast('Abriendo WhatsApp con tu cotización corporativa...');
    });
  }

  // Copy-to-clipboard phone buttons
  document.querySelectorAll('.brand-copy-btn').forEach((btn) => {
    btn.addEventListener('click', async () => {
      const val = btn.dataset.copy || '+57 322 397 4069';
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
      const prevHtml = btn.innerHTML;
      btn.innerHTML = '<i class="fa-solid fa-check"></i> ¡Copiado!';
      showToast('Número copiado: ' + val);
      setTimeout(() => { btn.innerHTML = prevHtml; }, 2000);
    });
  });

  // Google Reviews Carousel
  document.querySelectorAll('[data-bgr-root]').forEach((root) => {
    const track = root.querySelector('[data-bgr-track]');
    const prev = root.querySelector('[data-bgr-prev]');
    const next = root.querySelector('[data-bgr-next]');
    if (!track) return;

    const step = () => {
      const card = track.querySelector('.bgr-card');
      return card ? card.getBoundingClientRect().width + 20 : 340;
    };

    const scrollNext = () => {
      const maxScroll = track.scrollWidth - track.clientWidth - 12;
      if (track.scrollLeft >= maxScroll) track.scrollTo({ left: 0, behavior: 'smooth' });
      else track.scrollBy({ left: step(), behavior: 'smooth' });
    };

    const scrollPrev = () => {
      if (track.scrollLeft <= 12) track.scrollTo({ left: track.scrollWidth, behavior: 'smooth' });
      else track.scrollBy({ left: -step(), behavior: 'smooth' });
    };

    let timer = null;
    const start = () => { clearInterval(timer); timer = setInterval(scrollNext, 4200); };
    const stop = () => clearInterval(timer);

    if (prev) prev.addEventListener('click', () => { stop(); scrollPrev(); start(); });
    if (next) next.addEventListener('click', () => { stop(); scrollNext(); start(); });
    root.addEventListener('mouseenter', stop);
    root.addEventListener('mouseleave', start);
    root.addEventListener('touchstart', stop, { passive: true });
    root.addEventListener('touchend', start, { passive: true });
    start();
  });
}
