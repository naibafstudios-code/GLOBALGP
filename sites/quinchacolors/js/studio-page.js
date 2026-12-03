import { QuinchaRealStudio } from './studio-real.js?v=20261202c';
import { formatCOP, showToast, openWhatsApp, initSiteChrome } from './common.js?v=20261202c';

const PRODUCTS = {
  tshirt: {
    label: 'Camiseta',
    basePrice: 38000,
    tones: [
      { name: 'Blanco Puro', hex: '#FFFFFF' },
      { name: 'Negro Carbón', hex: '#1B1722' },
      { name: 'Morado Quincha', hex: '#BA54C4' },
      { name: 'Lila Pastel', hex: '#F7A1FF' },
      { name: 'Azul Marino', hex: '#1E2D4E' }
    ]
  },
  hoodie: {
    label: 'Buzo / Hoodie',
    basePrice: 89000,
    tones: [
      { name: 'Blanco Hielo', hex: '#FFFFFF' },
      { name: 'Negro Mate', hex: '#18141E' },
      { name: 'Morado Quincha', hex: '#BA54C4' },
      { name: 'Lila Pastel', hex: '#F7A1FF' },
      { name: 'Gris Jaspe', hex: '#CFCAD8' }
    ]
  },
  jacket: {
    label: 'Chaqueta Bomber',
    basePrice: 125000,
    tones: [
      { name: 'Negro Urbano', hex: '#191520' },
      { name: 'Blanco Studio', hex: '#FFFFFF' },
      { name: 'Morado Quincha', hex: '#BA54C4' },
      { name: 'Azul Noche', hex: '#1A2742' }
    ]
  },
  cap: {
    label: 'Gorra',
    basePrice: 32000,
    tones: [
      { name: 'Blanco Clásico', hex: '#FFFFFF' },
      { name: 'Negro Carbón', hex: '#1A1620' },
      { name: 'Morado Quincha', hex: '#BA54C4' },
      { name: 'Lila Pastel', hex: '#F7A1FF' }
    ]
  },
  mug: {
    label: 'Pocillo 3D',
    basePrice: 22000,
    tones: [
      { name: 'Blanco 11oz', hex: '#FFFFFF' },
      { name: 'Morado Quincha', hex: '#BA54C4' },
      { name: 'Lila Pastel', hex: '#F7A1FF' },
      { name: 'Negro Mágico', hex: '#16121B' }
    ]
  }
};

function svgUri(svg) {
  return 'data:image/svg+xml;charset=utf-8,' + encodeURIComponent(svg.trim());
}

const SAMPLE_STAMPS = [
  { id: 'quincha', name: 'Quincha Oficial', src: './assets/logo-quincha.png?v=20261202c' },
  {
    id: 'soata',
    name: 'Soatá Boyacá',
    src: svgUri(`<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 300 300">
      <circle cx="150" cy="150" r="130" fill="none" stroke="#BA54C4" stroke-width="10"/>
      <circle cx="150" cy="150" r="112" fill="#FDF5FF" stroke="#120B15" stroke-width="4" stroke-dasharray="10 6"/>
      <path d="M85 182 L130 112 L162 155 L190 124 L222 182 Z" fill="#BA54C4"/>
      <circle cx="195" cy="95" r="16" fill="#F7A1FF"/>
      <text x="150" y="218" text-anchor="middle" font-family="sans-serif" font-weight="900" font-size="30" fill="#120B15" letter-spacing="4">SOATÁ</text>
      <text x="150" y="242" text-anchor="middle" font-family="sans-serif" font-weight="700" font-size="14" fill="#BA54C4" letter-spacing="3">BOYACÁ • COL</text>
    </svg>`)
  },
  {
    id: 'wave',
    name: 'Onda Urbana',
    src: svgUri(`<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 300 300">
      <rect x="26" y="26" width="248" height="248" rx="44" fill="#120B15"/>
      <path d="M56 178 C96 110, 146 215, 192 132 C215 90, 240 120, 248 145" fill="none" stroke="#F7A1FF" stroke-width="22" stroke-linecap="round"/>
      <path d="M56 216 C106 160, 152 246, 246 182" fill="none" stroke="#FFFFFF" stroke-width="10" stroke-linecap="round"/>
      <circle cx="96" cy="94" r="22" fill="#BA54C4"/>
    </svg>`)
  },
  {
    id: 'heart',
    name: 'Corazón Pop',
    src: svgUri(`<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 300 300">
      <path d="M150 255 C150 255 40 182 40 108 C40 66 72 38 110 38 C132 38 146 50 150 62 C154 50 168 38 190 38 C228 38 260 66 260 108 C260 182 150 255 150 255 Z" fill="#BA54C4" stroke="#120B15" stroke-width="10"/>
      <path d="M90 88 C90 72 106 62 120 68" fill="none" stroke="#F7A1FF" stroke-width="12" stroke-linecap="round"/>
      <text x="150" y="162" text-anchor="middle" font-family="sans-serif" font-weight="900" font-size="34" fill="#FFFFFF">COOL</text>
    </svg>`)
  },
  {
    id: 'corp',
    name: 'Sello Marca',
    src: svgUri(`<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 300 300">
      <polygon points="150,24 260,88 260,212 150,276 40,212 40,88" fill="#120B15" stroke="#F7A1FF" stroke-width="10"/>
      <polygon points="150,62 224,104 224,196 150,238 76,196 76,104" fill="none" stroke="#BA54C4" stroke-width="8"/>
      <text x="150" y="164" text-anchor="middle" font-family="sans-serif" font-weight="900" font-size="56" fill="#FFFFFF">QC</text>
      <text x="150" y="198" text-anchor="middle" font-family="sans-serif" font-weight="700" font-size="14" fill="#F7A1FF" letter-spacing="4">STUDIO</text>
    </svg>`)
  },
  {
    id: 'coffee',
    name: 'Café & Arte',
    src: svgUri(`<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 300 300">
      <circle cx="150" cy="150" r="126" fill="#F7A1FF" opacity="0.28"/>
      <path d="M88 124 H202 V192 C202 224 176 244 145 244 C114 244 88 224 88 192 Z" fill="#120B15"/>
      <path d="M202 140 H224 C238 140 246 150 246 164 C246 178 238 188 224 188 H202" fill="none" stroke="#120B15" stroke-width="14"/>
      <path d="M122 98 C122 82 134 78 134 62 M154 98 C154 82 166 78 166 62 M186 98 C186 82 198 78 198 62" fill="none" stroke="#BA54C4" stroke-width="10" stroke-linecap="round"/>
    </svg>`)
  }
];

document.addEventListener('DOMContentLoaded', () => {
  initSiteChrome();

  const garmentCanvas = document.getElementById('garment-canvas');
  if (!garmentCanvas) return;

  const ui = {
    garmentWrap: document.getElementById('garment-3d-wrap'),
    mugWrap: document.getElementById('mug3d-wrap'),
    mugCanvas: document.getElementById('mug3d-canvas'),
    stageHint: document.getElementById('stage-hint-text'),
    productBtns: document.querySelectorAll('[data-product]'),
    swatchGrid: document.getElementById('swatch-grid'),
    mugVariantGroup: document.getElementById('mug-variant-group'),
    mugVariantBtns: document.querySelectorAll('[data-mug-variant]'),
    customColorInput: document.getElementById('custom-color-input'),
    sideBadge: document.getElementById('stage-side-badge'),
    sideBtns: document.querySelectorAll('[data-side]'),
    mugOnlyControls: document.querySelectorAll('.mug-only-btn'),
    autoRotateBtn: document.getElementById('btn-autorotate'),
    captureBtn: document.getElementById('btn-capture'),
    tabBtns: document.querySelectorAll('.ctrl-tab'),
    tabPanes: document.querySelectorAll('.tab-pane'),
    uploadZone: document.getElementById('upload-zone'),
    fileInput: document.getElementById('logo-upload-input'),
    stampGallery: document.getElementById('stamp-gallery'),
    textInput: document.getElementById('custom-text-input'),
    fontSelect: document.getElementById('custom-font-select'),
    textColorInput: document.getElementById('custom-text-color'),
    printPad: document.getElementById('print-pad'),
    printPadMarker: document.getElementById('print-pad-marker'),
    scaleSlider: document.getElementById('slider-scale'),
    xSlider: document.getElementById('slider-x'),
    ySlider: document.getElementById('slider-y'),
    rotSlider: document.getElementById('slider-rot'),
    scaleVal: document.getElementById('val-scale'),
    xVal: document.getElementById('val-x'),
    yVal: document.getElementById('val-y'),
    rotVal: document.getElementById('val-rot'),
    qtySelect: document.getElementById('studio-qty'),
    priceAmount: document.getElementById('studio-price'),
    priceNote: document.getElementById('studio-price-note'),
    waQuoteBtn: document.getElementById('btn-studio-whatsapp'),
    downloadBtn: document.getElementById('btn-studio-download')
  };

  let studio;

  function renderToneSwatches(productKey, activeHex) {
    const prod = PRODUCTS[productKey];
    ui.swatchGrid.innerHTML = '';
    prod.tones.forEach((tone) => {
      const btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'swatch-pill' + (tone.hex.toLowerCase() === activeHex.toLowerCase() ? ' active' : '');
      btn.innerHTML = `<span class="swatch-dot" style="background:${tone.hex}"></span><span>${tone.name}</span>`;
      btn.addEventListener('click', () => {
        if (productKey === 'mug' && tone.name === 'Negro Mágico') {
          studio.setMugVariant('magic');
          studio.state.color = tone.hex;
        } else {
          studio.setColor(tone.hex);
        }
      });
      ui.swatchGrid.appendChild(btn);
    });
  }

  function updatePrice(state) {
    const prod = PRODUCTS[state.product];
    const qty = parseInt(ui.qtySelect.value, 10) || 1;
    const hasBack = Boolean(state.sides.back.imageSrc || (state.sides.back.text && state.sides.back.text.trim()));
    let unit = prod.basePrice + (hasBack ? 8000 : 0);
    let disc = 0;
    if (qty >= 50) disc = 0.28;
    else if (qty >= 24) disc = 0.20;
    else if (qty >= 12) disc = 0.14;
    else if (qty >= 6) disc = 0.08;
    const finalUnit = unit * (1 - disc);
    ui.priceAmount.textContent = formatCOP(finalUnit);
    ui.priceNote.textContent =
      qty > 1
        ? `c/u (${Math.round(disc * 100)}% dto. mayorista • Total ${formatCOP(finalUnit * qty)})`
        : hasBack
        ? 'Incluye estampado frontal + respaldo'
        : 'Estampado HD a un lado';
  }

  function syncUI(state) {
    ui.productBtns.forEach((b) => b.classList.toggle('active', b.dataset.product === state.product));
    renderToneSwatches(state.product, state.color);

    const isMug = state.product === 'mug';
    if (ui.mugVariantGroup) ui.mugVariantGroup.style.display = isMug ? 'flex' : 'none';
    ui.mugOnlyControls.forEach((el) => { el.style.display = isMug ? 'inline-flex' : 'none'; });
    if (ui.stageHint) {
      ui.stageHint.textContent = isMug
        ? 'Arrastra para girar el pocillo 360° • Rueda para zoom'
        : 'Arrastra tu diseño directamente sobre la prenda • Cambia Frontal / Respaldo';
    }

    const sideLabel = state.activeSide === 'front' ? 'Frontal' : 'Respaldo';
    ui.sideBadge.innerHTML = `<i class="fa-solid fa-layer-group"></i> Editando: ${sideLabel}`;
    ui.sideBtns.forEach((b) => b.classList.toggle('active', b.dataset.side === state.activeSide));

    const sData = state.sides[state.activeSide];
    ui.scaleSlider.value = Math.round(sData.scale * 100);
    ui.xSlider.value = Math.round(sData.x * 100);
    ui.ySlider.value = Math.round(sData.y * 100);
    ui.rotSlider.value = Math.round(sData.rotation);

    ui.scaleVal.textContent = `${Math.round(sData.scale * 100)}%`;
    ui.xVal.textContent = `${Math.round(sData.x * 100)}%`;
    ui.yVal.textContent = `${Math.round(sData.y * 100)}%`;
    ui.rotVal.textContent = `${Math.round(sData.rotation)}°`;

    if (document.activeElement !== ui.textInput) ui.textInput.value = sData.text || '';
    ui.fontSelect.value = sData.textFont || 'Plus Jakarta Sans';
    ui.textColorInput.value = sData.textColor || '#120B15';

    ui.stampGallery.querySelectorAll('.stamp-card').forEach((c) => {
      c.classList.toggle('active', c.dataset.src === sData.imageSrc);
    });

    const padX = 50 + sData.x * 40;
    const padY = 50 - sData.y * 40;
    const mSize = Math.max(30, Math.min(104, Math.round(52 * sData.scale)));
    ui.printPadMarker.style.left = `${padX}%`;
    ui.printPadMarker.style.top = `${padY}%`;
    ui.printPadMarker.style.width = `${mSize}px`;
    ui.printPadMarker.style.height = `${mSize}px`;
    ui.printPadMarker.style.transform = `translate(-50%, -50%) rotate(${sData.rotation}deg)`;
    if (sData.imageSrc) {
      ui.printPadMarker.innerHTML = `<img src="${sData.imageSrc}" alt="Estampado"/>`;
    } else if (sData.text) {
      ui.printPadMarker.innerHTML = `<span style="font-size:11px;font-weight:800;color:#BA54C4;">Aa</span>`;
    } else {
      ui.printPadMarker.innerHTML = `<span style="font-size:10px;font-weight:700;color:#73667D;">Vacío</span>`;
    }

    if (ui.autoRotateBtn) ui.autoRotateBtn.classList.toggle('active', state.autoRotate);
    updatePrice(state);
  }

  // Populate Sample Stamp Gallery
  SAMPLE_STAMPS.forEach((st) => {
    const card = document.createElement('button');
    card.type = 'button';
    card.className = 'stamp-card';
    card.dataset.src = st.src;
    card.innerHTML = `<img src="${st.src}" alt="${st.name}"/><span>${st.name}</span>`;
    card.addEventListener('click', () => {
      studio.setSideImage(studio.state.activeSide, st.src, st.name);
      showToast(`Diseño "${st.name}" aplicado en ${studio.state.activeSide === 'front' ? 'Frontal' : 'Respaldo'}`);
    });
    ui.stampGallery.appendChild(card);
  });

  // Init Studio
  studio = new QuinchaRealStudio({
    garmentCanvas,
    garmentWrap: ui.garmentWrap,
    mugCanvas: ui.mugCanvas,
    mugWrap: ui.mugWrap,
    onStateChange: syncUI
  });

  // Check URL query param (?producto=hoodie) or custom logo from "Crea Tu Marca"
  const params = new URLSearchParams(window.location.search);
  const reqProd = params.get('producto');
  if (reqProd && PRODUCTS[reqProd]) {
    studio.setProduct(reqProd);
  }
  const savedBrandLogo = localStorage.getItem('quincha_custom_logo');
  if (params.get('mi_logo') === '1' && savedBrandLogo) {
    studio.setSideImage('front', savedBrandLogo, 'Mi Logo Creado');
    showToast('Tu logo de "Crea Tu Marca" fue cargado en el Estudio');
  } else {
    studio.setSideImage('front', './assets/logo-quincha.png?v=20261202c', 'Logo Quincha Colors');
  }

  // Product switcher
  ui.productBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      const p = btn.dataset.product;
      studio.state.color = PRODUCTS[p].tones[0].hex;
      studio.setProduct(p);
      showToast(`Cambiado a ${PRODUCTS[p].label}`);
    });
  });

  // Mug variants
  ui.mugVariantBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      ui.mugVariantBtns.forEach((b) => b.classList.toggle('active', b === btn));
      studio.setMugVariant(btn.dataset.mugVariant);
    });
  });

  ui.customColorInput.addEventListener('input', (e) => studio.setColor(e.target.value));

  // Inspector Tabs
  ui.tabBtns.forEach((tab) => {
    tab.addEventListener('click', () => {
      const target = tab.dataset.tab;
      ui.tabBtns.forEach((t) => t.classList.toggle('active', t === tab));
      ui.tabPanes.forEach((p) => p.classList.toggle('active', p.id === `pane-${target}`));
    });
  });

  // Front / Back buttons
  ui.sideBtns.forEach((btn) => {
    btn.addEventListener('click', () => studio.setActiveSide(btn.dataset.side, true));
  });

  if (ui.autoRotateBtn) {
    ui.autoRotateBtn.addEventListener('click', () => studio.setAutoRotate(!studio.state.autoRotate));
  }

  // Upload dropzone
  const handleFile = (file) => {
    if (!file || !file.type.startsWith('image/')) {
      showToast('Sube una imagen PNG, JPG, SVG o WebP.');
      return;
    }
    const reader = new FileReader();
    reader.onload = (ev) => {
      studio.setSideImage(studio.state.activeSide, ev.target.result, file.name);
      showToast(`Imagen aplicada en ${studio.state.activeSide === 'front' ? 'Frontal' : 'Respaldo'}`);
    };
    reader.readAsDataURL(file);
  };

  ui.uploadZone.addEventListener('click', () => ui.fileInput.click());
  ui.fileInput.addEventListener('change', (e) => {
    if (e.target.files[0]) handleFile(e.target.files[0]);
    e.target.value = '';
  });
  ui.uploadZone.addEventListener('dragover', (e) => { e.preventDefault(); ui.uploadZone.classList.add('dragover'); });
  ui.uploadZone.addEventListener('dragleave', () => ui.uploadZone.classList.remove('dragover'));
  ui.uploadZone.addEventListener('drop', (e) => {
    e.preventDefault();
    ui.uploadZone.classList.remove('dragover');
    if (e.dataTransfer.files[0]) handleFile(e.dataTransfer.files[0]);
  });

  // Text controls
  ui.textInput.addEventListener('input', (e) => studio.updateSideTransform(studio.state.activeSide, { text: e.target.value }));
  ui.fontSelect.addEventListener('change', (e) => studio.updateSideTransform(studio.state.activeSide, { textFont: e.target.value }));
  ui.textColorInput.addEventListener('input', (e) => studio.updateSideTransform(studio.state.activeSide, { textColor: e.target.value }));

  // Sliders
  ui.scaleSlider.addEventListener('input', (e) => studio.updateSideTransform(studio.state.activeSide, { scale: parseFloat(e.target.value) / 100 }));
  ui.xSlider.addEventListener('input', (e) => studio.updateSideTransform(studio.state.activeSide, { x: parseFloat(e.target.value) / 100 }));
  ui.ySlider.addEventListener('input', (e) => studio.updateSideTransform(studio.state.activeSide, { y: parseFloat(e.target.value) / 100 }));
  ui.rotSlider.addEventListener('input', (e) => studio.updateSideTransform(studio.state.activeSide, { rotation: parseFloat(e.target.value) }));

  // 2D Print Pad Drag
  let padDrag = false;
  const movePad = (cx, cy) => {
    const r = ui.printPad.getBoundingClientRect();
    const nx = Math.max(-1, Math.min(1, ((cx - r.left) / r.width - 0.5) * 2.5));
    const ny = Math.max(-1, Math.min(1, (0.5 - (cy - r.top) / r.height) * 2.5));
    studio.updateSideTransform(studio.state.activeSide, { x: nx, y: ny });
  };
  ui.printPad.addEventListener('pointerdown', (e) => { padDrag = true; ui.printPad.setPointerCapture(e.pointerId); movePad(e.clientX, e.clientY); });
  ui.printPad.addEventListener('pointermove', (e) => { if (padDrag) movePad(e.clientX, e.clientY); });
  ui.printPad.addEventListener('pointerup', () => { padDrag = false; });

  // Quick align presets
  document.getElementById('preset-center').addEventListener('click', () => studio.updateSideTransform(studio.state.activeSide, { x: 0, y: 0.04, scale: 0.78, rotation: 0 }));
  document.getElementById('preset-pocket').addEventListener('click', () => studio.updateSideTransform(studio.state.activeSide, { x: 0.44, y: 0.34, scale: 0.34, rotation: 0 }));
  document.getElementById('preset-large').addEventListener('click', () => studio.updateSideTransform(studio.state.activeSide, { x: 0, y: 0.0, scale: 1.08, rotation: 0 }));
  document.getElementById('preset-clear').addEventListener('click', () => {
    studio.clearSide(studio.state.activeSide);
    showToast(`Lado ${studio.state.activeSide === 'front' ? 'Frontal' : 'Respaldo'} limpiado`);
  });

  ui.qtySelect.addEventListener('change', () => updatePrice(studio.state));

  const downloadMockup = () => {
    const a = document.createElement('a');
    a.download = `quincha-colors-${studio.state.product}-${studio.state.activeSide}.png`;
    a.href = studio.capturePNG();
    a.click();
    showToast('Mockup descargado en PNG');
  };
  if (ui.captureBtn) ui.captureBtn.addEventListener('click', downloadMockup);
  if (ui.downloadBtn) ui.downloadBtn.addEventListener('click', downloadMockup);

  ui.waQuoteBtn.addEventListener('click', () => {
    const st = studio.state;
    const prod = PRODUCTS[st.product];
    const toneObj = prod.tones.find((t) => t.hex.toLowerCase() === st.color.toLowerCase());
    const frontTxt = [st.sides.front.imageName, st.sides.front.text ? `Texto: "${st.sides.front.text}"` : null].filter(Boolean).join(' + ') || 'Sin estampado';
    const backTxt = [st.sides.back.imageName, st.sides.back.text ? `Texto: "${st.sides.back.text}"` : null].filter(Boolean).join(' + ') || 'Sin estampado';

    const msg = [
      'Hola Quincha Colors, quiero cotizar este diseño del Estudio:',
      '',
      `- Producto: ${prod.label}`,
      `- Color: ${toneObj ? toneObj.name : st.color}`,
      `- Cantidad: ${ui.qtySelect.value} unidad(es)`,
      `- Estampado Frontal: ${frontTxt}`,
      `- Estampado Respaldo: ${backTxt}`,
      '',
      'Me gustaría confirmar tallas y envío (Soatá o Servientrega nacional).'
    ].join('\n');
    openWhatsApp(msg);
  });

  // Catalog jump buttons on same page
  document.querySelectorAll('[data-open-studio]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const p = btn.dataset.openStudio;
      if (PRODUCTS[p]) {
        studio.state.color = PRODUCTS[p].tones[0].hex;
        studio.setProduct(p);
        document.getElementById('estudio-3d')?.scrollIntoView({ behavior: 'smooth' });
      }
    });
  });
});
