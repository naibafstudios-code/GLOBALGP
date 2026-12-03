import * as THREE from 'three';
import { OrbitControls } from '../vendor/three/OrbitControls.js';
import { RoomEnvironment } from '../vendor/three/RoomEnvironment.js';

/**
 * Quincha Colors — Photorealistic Garment Mockup Studio + 3D WebGL Porcelain Mug
 * - Camiseta, Buzo, Chaqueta, Gorra: Real ghost-mannequin studio photography with
 *   per-pixel luminance-preserving recoloring, fabric-fold print blending, 3D tilt & flip.
 * - Pocillo 3D: Real 360° interactive Three.js WebGL ceramic mug with glossy clearcoat.
 * - Auto-wrapping, zero-clipping text rendering on every product & side.
 */

const GARMENT_CONFIG = {
  tshirt: {
    frontImg: './assets/mockups/tshirt-front.jpg',
    backImg: './assets/mockups/tshirt-back.jpg',
    frontBox: { cx: 0.50, cy: 0.45, w: 0.34, h: 0.44 },
    backBox: { cx: 0.50, cy: 0.44, w: 0.36, h: 0.48 }
  },
  hoodie: {
    frontImg: './assets/mockups/hoodie-front.jpg',
    backImg: './assets/mockups/hoodie-back.jpg',
    frontBox: { cx: 0.50, cy: 0.44, w: 0.30, h: 0.26 },
    backBox: { cx: 0.50, cy: 0.59, w: 0.36, h: 0.40 }
  },
  jacket: {
    frontImg: './assets/mockups/jacket-front.jpg',
    backImg: './assets/mockups/jacket-back.jpg',
    frontBox: { cx: 0.50, cy: 0.46, w: 0.34, h: 0.34 },
    backBox: { cx: 0.50, cy: 0.48, w: 0.36, h: 0.44 }
  },
  cap: {
    frontImg: './assets/mockups/cap-front.jpg',
    backImg: './assets/mockups/cap-back.jpg',
    frontBox: { cx: 0.50, cy: 0.40, w: 0.34, h: 0.24 },
    backBox: { cx: 0.50, cy: 0.40, w: 0.28, h: 0.17 }
  }
};

function hexToRgb(hex) {
  const clean = hex.replace('#', '');
  const full = clean.length === 3 ? clean.split('').map((c) => c + c).join('') : clean;
  const num = parseInt(full, 16);
  return { r: (num >> 16) & 255, g: (num >> 8) & 255, b: num & 255 };
}

/**
 * Flood-fill background mask from corners so pure white studio background becomes transparent
 * while preserving pure white garment interiors.
 */
function buildGarmentMask(imgData) {
  const { width: w, height: h, data } = imgData;
  const visited = new Uint8Array(w * h);
  const bg = new Uint8Array(w * h);
  const queue = new Int32Array(w * h);
  let head = 0;
  let tail = 0;

  const isNearWhite = (idx) => {
    const p = idx * 4;
    const r = data[p], g = data[p + 1], b = data[p + 2];
    const maxC = r > g ? (r > b ? r : b) : (g > b ? g : b);
    const minC = r < g ? (r < b ? r : b) : (g < b ? g : b);
    return r >= 251 && g >= 251 && b >= 251 && (maxC - minC) <= 5;
  };

  const seeds = [0, w - 1, (h - 1) * w, h * w - 1, Math.floor(w / 2), (h - 1) * w + Math.floor(w / 2)];
  for (const s of seeds) {
    if (!visited[s] && isNearWhite(s)) {
      visited[s] = 1;
      bg[s] = 1;
      queue[tail++] = s;
    }
  }

  while (head < tail) {
    const curr = queue[head++];
    const x = curr % w;
    const y = (curr - x) / w;
    const neighbors = [];
    if (x > 0) neighbors.push(curr - 1);
    if (x < w - 1) neighbors.push(curr + 1);
    if (y > 0) neighbors.push(curr - w);
    if (y < h - 1) neighbors.push(curr + w);
    for (const n of neighbors) {
      if (!visited[n] && isNearWhite(n)) {
        visited[n] = 1;
        bg[n] = 1;
        queue[tail++] = n;
      }
    }
  }
  return bg;
}

/**
 * Draws wrapped, never-clipped text centered around (0, yStart) within maxWidth
 */
function drawWrappedText(ctx, text, fontFamily, color, baseFontSize, maxWidth, yCenter) {
  const words = text.trim().split(/\s+/);
  let fontSize = baseFontSize;

  // Shrink slightly if a single word exceeds maxWidth
  ctx.font = `800 ${fontSize}px "${fontFamily}", sans-serif`;
  let longest = 0;
  for (const w of words) longest = Math.max(longest, ctx.measureText(w).width);
  if (longest > maxWidth) {
    fontSize = Math.max(18, Math.floor(fontSize * (maxWidth / longest) * 0.94));
  }

  ctx.font = `800 ${fontSize}px "${fontFamily}", sans-serif`;
  const lines = [];
  let current = '';
  for (const word of words) {
    const test = current ? `${current} ${word}` : word;
    if (ctx.measureText(test).width <= maxWidth || !current) {
      current = test;
    } else {
      lines.push(current);
      current = word;
    }
  }
  if (current) lines.push(current);

  const lineHeight = fontSize * 1.18;
  const totalH = lines.length * lineHeight;
  const startY = yCenter - totalH / 2 + lineHeight / 2;

  ctx.fillStyle = color || '#120B15';
  ctx.textAlign = 'center';
  ctx.textBaseline = 'middle';

  lines.forEach((line, i) => {
    ctx.fillText(line, 0, startY + i * lineHeight, maxWidth);
  });
}

export class QuinchaRealStudio {
  constructor({ garmentCanvas, garmentWrap, mugCanvas, mugWrap, onStateChange }) {
    this.garmentCanvas = garmentCanvas;
    this.garmentCtx = garmentCanvas.getContext('2d');
    this.garmentWrap = garmentWrap;
    this.mugCanvas = mugCanvas;
    this.mugWrap = mugWrap;
    this.onStateChange = onStateChange || (() => {});

    // Internal high-res canvas size for photorealistic garments
    this.size = 900;
    this.garmentCanvas.width = this.size;
    this.garmentCanvas.height = this.size;

    // Cache loaded mockup images + computed masks
    this.imageCache = new Map();
    this.tintedCache = new Map();

    // Offscreen 1024x1024 canvases for 3D Mug Front & Back
    this.mugFrontCanvas = document.createElement('canvas');
    this.mugFrontCanvas.width = 1024;
    this.mugFrontCanvas.height = 1024;
    this.mugFrontCtx = this.mugFrontCanvas.getContext('2d');

    this.mugBackCanvas = document.createElement('canvas');
    this.mugBackCanvas.width = 1024;
    this.mugBackCanvas.height = 1024;
    this.mugBackCtx = this.mugBackCanvas.getContext('2d');

    this.state = {
      product: 'tshirt',     // tshirt | hoodie | jacket | cap | mug
      color: '#FFFFFF',
      accentColor: '#BA54C4',
      mugVariant: 'classic', // classic | inner | magic
      activeSide: 'front',   // front | back
      autoRotate: false,
      sides: {
        front: {
          image: null,
          imageSrc: '',
          imageName: '',
          x: 0,
          y: 0.04,
          scale: 0.72,
          rotation: 0,
          text: '',
          textFont: 'Plus Jakarta Sans',
          textColor: '#120B15'
        },
        back: {
          image: null,
          imageSrc: '',
          imageName: '',
          x: 0,
          y: 0.04,
          scale: 0.78,
          rotation: 0,
          text: '',
          textFont: 'Syne',
          textColor: '#120B15'
        }
      }
    };

    this.setupGarmentInteraction();
    this.initMug3D();
    this.render();
  }

  /* ==================== DIRECT DRAG & 3D TILT ON GARMENT ==================== */
  setupGarmentInteraction() {
    let dragging = false;
    let startX = 0;
    let startY = 0;
    let initPosX = 0;
    let initPosY = 0;

    this.garmentCanvas.addEventListener('pointerdown', (e) => {
      if (this.state.product === 'mug') return;
      dragging = true;
      this.garmentCanvas.setPointerCapture(e.pointerId);
      startX = e.clientX;
      startY = e.clientY;
      const side = this.state.sides[this.state.activeSide];
      initPosX = side.x;
      initPosY = side.y;
    });

    this.garmentCanvas.addEventListener('pointermove', (e) => {
      if (this.state.product === 'mug') return;
      const rect = this.garmentCanvas.getBoundingClientRect();
      // Subtle interactive 3D tilt following cursor
      if (!dragging) {
        const nx = (e.clientX - rect.left) / rect.width - 0.5;
        const ny = (e.clientY - rect.top) / rect.height - 0.5;
        this.garmentWrap.style.transform = `rotateY(${nx * 10}deg) rotateX(${-ny * 8}deg)`;
        return;
      }
      const dx = (e.clientX - startX) / (rect.width * 0.22);
      const dy = (startY - e.clientY) / (rect.height * 0.22);
      const side = this.state.activeSide;
      this.state.sides[side].x = Math.max(-1, Math.min(1, initPosX + dx));
      this.state.sides[side].y = Math.max(-1, Math.min(1, initPosY + dy));
      this.renderGarment();
      this.onStateChange(this.state);
    });

    this.garmentCanvas.addEventListener('pointerup', () => { dragging = false; });
    this.garmentCanvas.addEventListener('pointerleave', () => {
      dragging = false;
      this.garmentWrap.style.transform = 'rotateY(0deg) rotateX(0deg)';
    });
  }

  /* ==================== PHOTOREALISTIC GARMENT LOADER & TINTER ==================== */
  loadGarmentAsset(url) {
    if (this.imageCache.has(url)) return Promise.resolve(this.imageCache.get(url));
    return new Promise((resolve) => {
      const img = new Image();
      img.crossOrigin = 'anonymous';
      img.onload = () => {
        const off = document.createElement('canvas');
        off.width = this.size;
        off.height = this.size;
        const octx = off.getContext('2d');
        octx.drawImage(img, 0, 0, this.size, this.size);
        const raw = octx.getImageData(0, 0, this.size, this.size);
        const bgMask = buildGarmentMask(raw);
        const entry = { img, raw, bgMask };
        this.imageCache.set(url, entry);
        resolve(entry);
      };
      img.src = url;
    });
  }

  getTintedGarmentCanvas(url, entry, hexColor) {
    const key = `${url}|${hexColor.toLowerCase()}`;
    if (this.tintedCache.has(key)) return this.tintedCache.get(key);

    const out = document.createElement('canvas');
    out.width = this.size;
    out.height = this.size;
    const octx = out.getContext('2d');
    const outImg = octx.createImageData(this.size, this.size);

    const src = entry.raw.data;
    const dst = outImg.data;
    const bg = entry.bgMask;
    const { r: tr, g: tg, b: tb } = hexToRgb(hexColor);
    const isPureWhite = tr > 246 && tg > 246 && tb > 246;

    for (let i = 0; i < bg.length; i++) {
      const p = i * 4;
      if (bg[i]) {
        dst[p] = 255;
        dst[p + 1] = 255;
        dst[p + 2] = 255;
        dst[p + 3] = 0; // Transparent studio background
      } else if (isPureWhite) {
        dst[p] = src[p];
        dst[p + 1] = src[p + 1];
        dst[p + 2] = src[p + 2];
        dst[p + 3] = 255;
      } else {
        // Luminance-preserving fabric tint (keeps real cotton folds, seams, shadows & highlights!)
        const lum = (0.299 * src[p] + 0.587 * src[p + 1] + 0.114 * src[p + 2]) / 255;
        const shade = Math.pow(Math.min(1, lum / 0.90), 1.32);
        const spec = Math.max(0, (lum - 0.86) * 1.45) * 65;
        dst[p] = Math.min(255, Math.round(tr * shade + spec));
        dst[p + 1] = Math.min(255, Math.round(tg * shade + spec));
        dst[p + 2] = Math.min(255, Math.round(tb * shade + spec));
        dst[p + 3] = 255;
      }
    }

    octx.putImageData(outImg, 0, 0);
    // Keep cache bounded
    if (this.tintedCache.size > 24) {
      const firstKey = this.tintedCache.keys().next().value;
      this.tintedCache.delete(firstKey);
    }
    this.tintedCache.set(key, out);
    return out;
  }

  async renderGarment() {
    const { product, activeSide, color } = this.state;
    const cfg = GARMENT_CONFIG[product];
    if (!cfg) return;

    const url = activeSide === 'front' ? cfg.frontImg : cfg.backImg;
    const box = activeSide === 'front' ? cfg.frontBox : cfg.backBox;
    const entry = await this.loadGarmentAsset(url);
    const tinted = this.getTintedGarmentCanvas(url, entry, color);

    const ctx = this.garmentCtx;
    ctx.clearRect(0, 0, this.size, this.size);

    // 1. Draw tinted photorealistic garment
    ctx.drawImage(tinted, 0, 0);

    // 2. Composite artwork + auto-wrapped text inside calibrated safe print area
    const sData = this.state.sides[activeSide];
    const boxW = box.w * this.size;
    const boxH = box.h * this.size;
    const cx = box.cx * this.size + sData.x * (boxW * 0.42);
    const cy = box.cy * this.size - sData.y * (boxH * 0.42);

    ctx.save();
    // Clip to garment silhouette (using source-atop on a scratch layer so print never spills off edges)
    const artCanvas = document.createElement('canvas');
    artCanvas.width = this.size;
    artCanvas.height = this.size;
    const actx = artCanvas.getContext('2d');

    actx.save();
    actx.translate(cx, cy);
    actx.rotate((sData.rotation * Math.PI) / 180);

    let imgDrawH = 0;
    if (sData.image && sData.image.complete && sData.image.naturalWidth > 0) {
      const maxDim = Math.min(boxW, boxH) * 0.88 * sData.scale;
      const ratio = sData.image.naturalWidth / sData.image.naturalHeight;
      let drawW = maxDim;
      let drawH = maxDim;
      if (ratio > 1) drawH = maxDim / ratio;
      else drawW = maxDim * ratio;
      imgDrawH = drawH;
      actx.drawImage(sData.image, -drawW / 2, -drawH / 2, drawW, drawH);
    }

    if (sData.text && sData.text.trim()) {
      const baseFont = Math.round(44 * Math.max(0.55, Math.min(1.25, sData.scale)));
      const textY = imgDrawH > 0 ? imgDrawH / 2 + baseFont * 0.85 : 0;
      drawWrappedText(actx, sData.text, sData.textFont, sData.textColor, baseFont, boxW * 0.96, textY);
    }
    actx.restore();

    // Subtle real-fabric shading pass over the print so it blends naturally into the cotton folds
    actx.globalCompositeOperation = 'source-atop';
    actx.globalAlpha = 0.22;
    actx.drawImage(entry.img, 0, 0, this.size, this.size);
    actx.globalAlpha = 1;

    // Mask print strictly to garment alpha
    ctx.globalCompositeOperation = 'source-atop';
    ctx.drawImage(artCanvas, 0, 0);
    ctx.restore();
  }

  /* ==================== 360° 3D WEBGL PORCELAIN MUG ==================== */
  initMug3D() {
    this.mugRenderer = new THREE.WebGLRenderer({
      canvas: this.mugCanvas,
      antialias: true,
      alpha: true,
      preserveDrawingBuffer: true
    });
    this.mugRenderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    this.mugRenderer.toneMapping = THREE.ACESFilmicToneMapping;
    this.mugRenderer.toneMappingExposure = 1.08;
    this.mugRenderer.shadowMap.enabled = true;

    this.mugScene = new THREE.Scene();
    const pmrem = new THREE.PMREMGenerator(this.mugRenderer);
    this.mugScene.environment = pmrem.fromScene(new RoomEnvironment(), 0.04).texture;
    this.mugScene.environmentIntensity = 0.7;

    this.mugCamera = new THREE.PerspectiveCamera(35, 1, 0.1, 100);
    this.mugCamera.position.set(0.35, 0.22, 3.95);
    this.mugTargetPos = null;

    this.mugControls = new OrbitControls(this.mugCamera, this.mugRenderer.domElement);
    this.mugControls.enableDamping = true;
    this.mugControls.dampingFactor = 0.07;
    this.mugControls.enablePan = false;
    this.mugControls.minDistance = 2.0;
    this.mugControls.maxDistance = 5.2;
    this.mugControls.addEventListener('start', () => { this.mugTargetPos = null; });

    const hemi = new THREE.HemisphereLight(0xffffff, 0xecdcf2, 0.9);
    this.mugScene.add(hemi);
    const key = new THREE.DirectionalLight(0xffffff, 1.3);
    key.position.set(3, 4.5, 4);
    key.castShadow = true;
    this.mugScene.add(key);

    this.mugFrontTex = new THREE.CanvasTexture(this.mugFrontCanvas);
    this.mugFrontTex.colorSpace = THREE.SRGBColorSpace;
    this.mugFrontTex.anisotropy = 8;

    this.mugBackTex = new THREE.CanvasTexture(this.mugBackCanvas);
    this.mugBackTex.colorSpace = THREE.SRGBColorSpace;
    this.mugBackTex.anisotropy = 8;

    this.mugGroup = new THREE.Group();
    this.mugScene.add(this.mugGroup);
    this.buildMugMesh();

    this.resizeObserver = new ResizeObserver(() => this.resizeMug());
    this.resizeObserver.observe(this.mugWrap);

    const loop = () => {
      requestAnimationFrame(loop);
      if (this.state.product !== 'mug') return;
      if (this.mugTargetPos) {
        this.mugCamera.position.lerp(this.mugTargetPos, 0.09);
        if (this.mugCamera.position.distanceTo(this.mugTargetPos) < 0.03) this.mugTargetPos = null;
      }
      this.mugControls.update();
      this.mugRenderer.render(this.mugScene, this.mugCamera);
    };
    loop();
  }

  resizeMug() {
    const w = this.mugWrap.clientWidth;
    const h = this.mugWrap.clientHeight;
    if (!w || !h) return;
    this.mugCamera.aspect = w / h;
    this.mugCamera.updateProjectionMatrix();
    this.mugRenderer.setSize(w, h, false);
  }

  buildMugMesh() {
    while (this.mugGroup.children.length) {
      const c = this.mugGroup.children[0];
      c.traverse((o) => {
        if (o.geometry) o.geometry.dispose();
        if (o.material) o.material.dispose();
      });
      this.mugGroup.remove(c);
    }

    const isMagic = this.state.mugVariant === 'magic';
    const isInner = this.state.mugVariant === 'inner';
    const outerHex = isMagic ? '#16121B' : this.state.color;
    const innerHex = isInner ? this.state.accentColor : isMagic ? '#1e1925' : '#FFFFFF';

    this.mugOuterMat = new THREE.MeshPhysicalMaterial({
      color: new THREE.Color(outerHex),
      roughness: isMagic ? 0.42 : 0.11,
      metalness: 0.02,
      clearcoat: isMagic ? 0.25 : 1.0,
      clearcoatRoughness: 0.06
    });
    this.mugInnerMat = new THREE.MeshPhysicalMaterial({
      color: new THREE.Color(innerHex),
      roughness: 0.13,
      clearcoat: 0.95
    });

    const radius = 0.62;
    const height = 1.36;

    const outerPts = [
      new THREE.Vector2(0, -height / 2),
      new THREE.Vector2(radius * 0.90, -height / 2),
      new THREE.Vector2(radius * 0.98, -height / 2 + 0.05),
      new THREE.Vector2(radius, -height / 2 + 0.14),
      new THREE.Vector2(radius, height / 2 - 0.04),
      new THREE.Vector2(radius - 0.02, height / 2),
      new THREE.Vector2(radius - 0.055, height / 2)
    ];
    this.mugGroup.add(new THREE.Mesh(new THREE.LatheGeometry(outerPts, 64), this.mugOuterMat));

    const innerPts = [
      new THREE.Vector2(radius - 0.052, height / 2),
      new THREE.Vector2(radius - 0.075, height / 2 - 0.04),
      new THREE.Vector2(radius - 0.078, -height / 2 + 0.12),
      new THREE.Vector2(0, -height / 2 + 0.08)
    ];
    this.mugGroup.add(new THREE.Mesh(new THREE.LatheGeometry(innerPts, 48), this.mugInnerMat));

    const handleCurve = new THREE.CatmullRomCurve3([
      new THREE.Vector3(radius - 0.04, 0.42, 0),
      new THREE.Vector3(radius + 0.30, 0.39, 0),
      new THREE.Vector3(radius + 0.39, 0, 0),
      new THREE.Vector3(radius + 0.30, -0.39, 0),
      new THREE.Vector3(radius - 0.04, -0.42, 0)
    ]);
    const handle = new THREE.Mesh(
      new THREE.TubeGeometry(handleCurve, 36, 0.072, 18, false),
      isInner ? this.mugInnerMat : this.mugOuterMat
    );
    handle.scale.set(1, 1, 0.72);
    this.mugGroup.add(handle);

    const makeDecalMat = (tex) =>
      new THREE.MeshStandardMaterial({
        map: tex,
        transparent: true,
        depthWrite: false,
        roughness: isMagic ? 0.5 : 0.15,
        polygonOffset: true,
        polygonOffsetFactor: -2
      });

    const decalH = height * 0.78;
    const fCyl = new THREE.CylinderGeometry(radius + 0.008, radius + 0.008, decalH, 48, 1, true, -Math.PI * 0.42, Math.PI * 0.84);
    const bCyl = new THREE.CylinderGeometry(radius + 0.008, radius + 0.008, decalH, 48, 1, true, Math.PI - Math.PI * 0.42, Math.PI * 0.84);
    this.mugGroup.add(new THREE.Mesh(fCyl, makeDecalMat(this.mugFrontTex)));
    this.mugGroup.add(new THREE.Mesh(bCyl, makeDecalMat(this.mugBackTex)));
    this.mugGroup.position.set(-0.08, 0.04, 0);
  }

  renderMugSide(side) {
    const isFront = side === 'front';
    const ctx = isFront ? this.mugFrontCtx : this.mugBackCtx;
    const tex = isFront ? this.mugFrontTex : this.mugBackTex;
    const sData = this.state.sides[side];
    const S = 1024;

    ctx.clearRect(0, 0, S, S);
    const cx = S / 2 + sData.x * (S * 0.32);
    const cy = S / 2 - sData.y * (S * 0.30);

    ctx.save();
    ctx.translate(cx, cy);
    ctx.rotate((sData.rotation * Math.PI) / 180);

    let imgDrawH = 0;
    if (sData.image && sData.image.complete && sData.image.naturalWidth > 0) {
      const maxDim = S * 0.52 * sData.scale;
      const ratio = sData.image.naturalWidth / sData.image.naturalHeight;
      let w = maxDim, h = maxDim;
      if (ratio > 1) h = maxDim / ratio;
      else w = maxDim * ratio;
      imgDrawH = h;
      ctx.drawImage(sData.image, -w / 2, -h / 2, w, h);
    }

    if (sData.text && sData.text.trim()) {
      const baseFont = Math.round(70 * Math.max(0.5, Math.min(1.25, sData.scale)));
      const textY = imgDrawH > 0 ? imgDrawH / 2 + baseFont * 0.8 : 0;
      drawWrappedText(ctx, sData.text, sData.textFont, sData.textColor, baseFont, S * 0.80, textY);
    }
    ctx.restore();
    tex.needsUpdate = true;
  }

  /* ==================== PUBLIC STUDIO API ==================== */
  render() {
    const isMug = this.state.product === 'mug';
    this.mugWrap.classList.toggle('active', isMug);
    this.garmentWrap.style.display = isMug ? 'none' : 'flex';

    if (isMug) {
      this.resizeMug();
      this.renderMugSide('front');
      this.renderMugSide('back');
    } else {
      this.renderGarment();
    }
    this.onStateChange(this.state);
  }

  setProduct(product) {
    this.state.product = product;
    if (product === 'mug') {
      this.buildMugMesh();
      this.focusMug(this.state.activeSide);
    }
    this.render();
  }

  setMugVariant(variant) {
    this.state.mugVariant = variant;
    this.buildMugMesh();
    this.render();
  }

  setColor(hex) {
    this.state.color = hex;
    if (this.state.product === 'mug') {
      if (this.state.mugVariant === 'magic') this.state.mugVariant = 'classic';
      this.buildMugMesh();
    }
    this.render();
  }

  setAccentColor(hex) {
    this.state.accentColor = hex;
    if (this.state.product === 'mug') this.buildMugMesh();
    this.render();
  }

  setActiveSide(side, animate = true) {
    const changed = this.state.activeSide !== side;
    this.state.activeSide = side;

    if (this.state.product === 'mug') {
      this.focusMug(side);
      this.onStateChange(this.state);
      return;
    }

    if (changed && animate) {
      this.garmentWrap.classList.add('flipping');
      setTimeout(() => {
        this.renderGarment();
        this.garmentWrap.classList.remove('flipping');
      }, 170);
    } else {
      this.renderGarment();
    }
    this.onStateChange(this.state);
  }

  focusMug(view) {
    if (view === 'front') this.mugTargetPos = new THREE.Vector3(0.22, 0.2, 3.85);
    else if (view === 'back') this.mugTargetPos = new THREE.Vector3(-0.22, 0.2, -3.85);
    else if (view === 'side') this.mugTargetPos = new THREE.Vector3(3.1, 0.28, 1.8);
    else this.mugTargetPos = new THREE.Vector3(0.35, 0.22, 3.95);
  }

  setAutoRotate(enabled) {
    this.state.autoRotate = enabled;
    this.mugControls.autoRotate = enabled;
    this.mugControls.autoRotateSpeed = 2.5;
    this.onStateChange(this.state);
  }

  setSideImage(side, src, name = 'Diseño personalizado') {
    if (!src) {
      this.state.sides[side].image = null;
      this.state.sides[side].imageSrc = '';
      this.state.sides[side].imageName = '';
      this.render();
      return;
    }
    const img = new Image();
    img.crossOrigin = 'anonymous';
    img.onload = () => {
      this.state.sides[side].image = img;
      this.state.sides[side].imageSrc = src;
      this.state.sides[side].imageName = name;
      this.render();
    };
    img.src = src;
  }

  updateSideTransform(side, patch) {
    Object.assign(this.state.sides[side], patch);
    if (this.state.product === 'mug') this.renderMugSide(side);
    else this.renderGarment();
    this.onStateChange(this.state);
  }

  clearSide(side) {
    Object.assign(this.state.sides[side], {
      image: null,
      imageSrc: '',
      imageName: '',
      text: '',
      x: 0,
      y: 0.04,
      scale: 0.72,
      rotation: 0
    });
    this.render();
  }

  capturePNG() {
    if (this.state.product === 'mug') {
      this.mugRenderer.render(this.mugScene, this.mugCamera);
      return this.mugCanvas.toDataURL('image/png');
    }
    return this.garmentCanvas.toDataURL('image/png');
  }
}
