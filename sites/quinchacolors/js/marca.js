import { initSiteChrome, openWhatsApp, showToast } from './common.js?v=20261202c';

/**
 * Quincha Colors — "Crea Tu Marca" Interactive Logo Maker & Private Label Quote
 * Pure Canvas 2D vector emblem generator + Neck Label preview + Handoff to 3D Studio
 */

const ICONS = {
  crown: (ctx, x, y, s, col) => {
    ctx.fillStyle = col;
    ctx.beginPath();
    ctx.moveTo(x - s * 0.55, y + s * 0.32);
    ctx.lineTo(x - s * 0.65, y - s * 0.25);
    ctx.lineTo(x - s * 0.24, y + s * 0.05);
    ctx.lineTo(x, y - s * 0.42);
    ctx.lineTo(x + s * 0.24, y + s * 0.05);
    ctx.lineTo(x + s * 0.65, y - s * 0.25);
    ctx.lineTo(x + s * 0.55, y + s * 0.32);
    ctx.closePath();
    ctx.fill();
  },
  mountain: (ctx, x, y, s, col) => {
    ctx.fillStyle = col;
    ctx.beginPath();
    ctx.moveTo(x - s * 0.68, y + s * 0.38);
    ctx.lineTo(x - s * 0.14, y - s * 0.42);
    ctx.lineTo(x + s * 0.14, y + s * 0.02);
    ctx.lineTo(x + s * 0.36, y - s * 0.26);
    ctx.lineTo(x + s * 0.68, y + s * 0.38);
    ctx.closePath();
    ctx.fill();
  },
  bolt: (ctx, x, y, s, col) => {
    ctx.fillStyle = col;
    ctx.beginPath();
    ctx.moveTo(x + s * 0.12, y - s * 0.52);
    ctx.lineTo(x - s * 0.38, y + s * 0.05);
    ctx.lineTo(x - s * 0.02, y + s * 0.05);
    ctx.lineTo(x - s * 0.16, y + s * 0.52);
    ctx.lineTo(x + s * 0.40, y - s * 0.06);
    ctx.lineTo(x + s * 0.04, y - s * 0.06);
    ctx.closePath();
    ctx.fill();
  },
  diamond: (ctx, x, y, s, col) => {
    ctx.fillStyle = col;
    ctx.beginPath();
    ctx.moveTo(x, y - s * 0.48);
    ctx.lineTo(x + s * 0.52, y);
    ctx.lineTo(x, y + s * 0.48);
    ctx.lineTo(x - s * 0.52, y);
    ctx.closePath();
    ctx.fill();
  },
  star: (ctx, x, y, s, col) => {
    ctx.fillStyle = col;
    ctx.beginPath();
    for (let i = 0; i < 10; i++) {
      const r = i % 2 === 0 ? s * 0.52 : s * 0.22;
      const a = (i * Math.PI) / 5 - Math.PI / 2;
      const px = x + Math.cos(a) * r;
      const py = y + Math.sin(a) * r;
      if (i === 0) ctx.moveTo(px, py);
      else ctx.lineTo(px, py);
    }
    ctx.closePath();
    ctx.fill();
  }
};

document.addEventListener('DOMContentLoaded', () => {
  initSiteChrome();

  const canvas = document.getElementById('logo-maker-canvas');
  if (!canvas) return;
  const ctx = canvas.getContext('2d');
  canvas.width = 720;
  canvas.height = 720;

  const state = {
    name: 'MI MARCA',
    tagline: 'EST. 2026 • COLOMBIA',
    icon: 'crown',
    layout: 'circle', // circle | shield | minimal
    bg: '#120B15',
    accent: '#F7A1FF',
    text: '#FFFFFF'
  };

  const elName = document.getElementById('lm-name');
  const elTag = document.getElementById('lm-tagline');
  const elLayout = document.getElementById('lm-layout');
  const elBg = document.getElementById('lm-bg');
  const elAccent = document.getElementById('lm-accent');
  const elText = document.getElementById('lm-text');
  const labelBrand = document.getElementById('label-brand-preview');
  const labelSub = document.getElementById('label-sub-preview');

  function renderLogo() {
    const W = canvas.width;
    const H = canvas.height;
    ctx.clearRect(0, 0, W, H);

    const cx = W / 2;
    const cy = H / 2;
    const brandText = (state.name || 'MI MARCA').trim().toUpperCase();
    const tagText = (state.tagline || '').trim().toUpperCase();

    if (state.layout === 'circle') {
      ctx.fillStyle = state.bg;
      ctx.beginPath();
      ctx.arc(cx, cy, 300, 0, Math.PI * 2);
      ctx.fill();

      ctx.strokeStyle = state.accent;
      ctx.lineWidth = 14;
      ctx.beginPath();
      ctx.arc(cx, cy, 272, 0, Math.PI * 2);
      ctx.stroke();

      ICONS[state.icon](ctx, cx, cy - 110, 125, state.accent);
    } else if (state.layout === 'shield') {
      ctx.fillStyle = state.bg;
      ctx.beginPath();
      ctx.moveTo(cx - 240, cy - 260);
      ctx.lineTo(cx + 240, cy - 260);
      ctx.lineTo(cx + 240, cy + 40);
      ctx.quadraticCurveTo(cx + 240, cy + 220, cx, cy + 300);
      ctx.quadraticCurveTo(cx - 240, cy + 220, cx - 240, cy + 40);
      ctx.closePath();
      ctx.fill();
      ctx.strokeStyle = state.accent;
      ctx.lineWidth = 14;
      ctx.stroke();

      ICONS[state.icon](ctx, cx, cy - 120, 120, state.accent);
    } else {
      // Minimal streetwear box
      ctx.fillStyle = state.bg;
      ctx.beginPath();
      ctx.roundRect(70, 140, W - 140, H - 280, 38);
      ctx.fill();
      ctx.strokeStyle = state.accent;
      ctx.lineWidth = 10;
      ctx.stroke();

      ICONS[state.icon](ctx, cx, cy - 95, 110, state.accent);
    }

    // Auto-fit Brand Name (zero clipping!)
    let fontSize = 74;
    ctx.font = `800 ${fontSize}px "Syne", sans-serif`;
    const maxW = 460;
    while (ctx.measureText(brandText).width > maxW && fontSize > 28) {
      fontSize -= 3;
      ctx.font = `800 ${fontSize}px "Syne", sans-serif`;
    }
    ctx.fillStyle = state.text;
    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';
    ctx.fillText(brandText, cx, cy + 48, maxW);

    if (tagText) {
      ctx.font = `700 24px "Plus Jakarta Sans", sans-serif`;
      ctx.fillStyle = state.accent;
      ctx.fillText(tagText, cx, cy + 120, 420);
    }

    if (labelBrand) labelBrand.textContent = brandText;
    if (labelSub) labelSub.textContent = tagText || '100% ALGODÓN • HECHO EN COLOMBIA';
  }

  elName.addEventListener('input', (e) => { state.name = e.target.value; renderLogo(); });
  elTag.addEventListener('input', (e) => { state.tagline = e.target.value; renderLogo(); });
  elLayout.addEventListener('change', (e) => { state.layout = e.target.value; renderLogo(); });
  elBg.addEventListener('input', (e) => { state.bg = e.target.value; renderLogo(); });
  elAccent.addEventListener('input', (e) => { state.accent = e.target.value; renderLogo(); });
  elText.addEventListener('input', (e) => { state.text = e.target.value; renderLogo(); });

  document.querySelectorAll('.icon-choice').forEach((btn) => {
    btn.addEventListener('click', () => {
      document.querySelectorAll('.icon-choice').forEach((b) => b.classList.remove('active'));
      btn.classList.add('active');
      state.icon = btn.dataset.icon;
      renderLogo();
    });
  });

  // Download PNG
  document.getElementById('btn-download-logo').addEventListener('click', () => {
    const a = document.createElement('a');
    a.download = `logo-${(state.name || 'mi-marca').toLowerCase().replace(/\s+/g, '-')}.png`;
    a.href = canvas.toDataURL('image/png');
    a.click();
    showToast('Logo descargado en PNG transparente');
  });

  // Handoff logo straight to the Photorealistic 3D Studio!
  document.getElementById('btn-send-to-studio').addEventListener('click', () => {
    try {
      localStorage.setItem('quincha_custom_logo', canvas.toDataURL('image/png'));
      window.location.href = './estudio.html?mi_logo=1';
    } catch {
      showToast('No se pudo guardar temporalmente el logo');
    }
  });

  // Bulk Private Label / Crea Tu Marca WhatsApp Form
  const brandForm = document.getElementById('brand-launch-form');
  if (brandForm) {
    brandForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const qty = document.getElementById('bl-qty').value;
      const city = document.getElementById('bl-city').value.trim();
      const notes = document.getElementById('bl-notes').value.trim();
      const garments = Array.from(document.querySelectorAll('input[name="bl-garment"]:checked')).map((el) => el.value);
      const extras = Array.from(document.querySelectorAll('input[name="bl-extra"]:checked')).map((el) => el.value);

      const msg = [
        'Hola Quincha Colors, quiero cotizar mi proyecto en *Crea Tu Marca* (producción en masa):',
        '',
        `- Nombre de mi marca: ${state.name || 'Por definir'}`,
        `- Prendas a producir: ${garments.length ? garments.join(', ') : 'Camisetas'}`,
        `- Cantidad estimada: ${qty}`,
        `- Acabados de marca propia: ${extras.length ? extras.join(', ') : 'Estampado estándar'}`,
        city ? `- Ciudad / Envío: ${city}` : '',
        notes ? `- Notas: ${notes}` : ''
      ]
        .filter(Boolean)
        .join('\n');

      openWhatsApp(msg);
      showToast('Abriendo WhatsApp con tu cotización de marca propia...');
    });
  }

  renderLogo();
});
