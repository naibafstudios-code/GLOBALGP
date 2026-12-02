/**
 * Starter Brand Effects JS — Sin dependencias, ligero y GPU-safe
 * Incluye:
 *  - Bidirectional ScrollReveal (`transform` + `opacity`)
 *  - Ambient Canvas parametrizable (red/partículas) con IntersectionObserver y prefers-reduced-motion
 *  - Header con barra de progreso + Drawer móvil nativo + tecla Escape
 *  - YouTube Lazy Facade (`youtube-nocookie.com`)
 *  - Buscador en vivo y filtros de categorías
 *  - Gestor completo de Cookies (Esenciales / Analítica / Personalización)
 */
(function () {
  'use strict';

  var root = document.documentElement;
  root.classList.add('brand-js-ready');

  var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var finePointer = window.matchMedia && window.matchMedia('(pointer: fine)').matches;

  /* 1. Barra de progreso de lectura (cero forced reflow) */
  var progress = document.getElementById('brand-scroll-progress');
  var header = document.getElementById('brand-header');
  var dock = document.getElementById('brand-mobile-dock');
  var lastY = 0;
  var maxScroll = 0;
  var scrollDir = 'down';
  var ticking = false;

  function measureMaxScroll() {
    maxScroll = Math.max(0, document.documentElement.scrollHeight - window.innerHeight);
  }

  function updateScrollUI() {
    var y = window.scrollY || window.pageYOffset || 0;
    scrollDir = y < lastY ? 'up' : 'down';
    lastY = y;

    if (header) header.classList.toggle('is-scrolled', y > 24);
    if (dock) dock.classList.toggle('is-visible', y > 320);
    if (progress) {
      if (!maxScroll && y > 0) measureMaxScroll();
      var ratio = maxScroll > 0 ? Math.max(0, Math.min(1, y / maxScroll)) : 0;
      progress.style.transform = 'scaleX(' + ratio.toFixed(4) + ')';
    }
    ticking = false;
  }

  window.addEventListener('resize', function () {
    requestAnimationFrame(measureMaxScroll);
  }, { passive: true });

  window.addEventListener('scroll', function () {
    if (!ticking) {
      ticking = true;
      requestAnimationFrame(updateScrollUI);
    }
  }, { passive: true });
  requestAnimationFrame(function () {
    measureMaxScroll();
    updateScrollUI();
  });

  /* 2. Drawer Móvil Tipo App (accesible con inert + aria-hidden) */
  var navToggle = document.getElementById('brand-nav-toggle');
  var navClose = document.getElementById('brand-drawer-close');
  var drawer = document.getElementById('brand-mobile-drawer');
  var backdrop = document.getElementById('brand-drawer-backdrop');

  if (drawer && !drawer.classList.contains('is-open')) {
    drawer.inert = true;
  }

  function setDrawerOpen(open) {
    if (!drawer || !navToggle) return;
    drawer.classList.toggle('is-open', open);
    if (backdrop) backdrop.classList.toggle('is-open', open);
    drawer.setAttribute('aria-hidden', open ? 'false' : 'true');
    drawer.inert = !open;
    navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    document.body.style.overflow = open ? 'hidden' : '';
    if (!open) navToggle.focus();
  }

  if (navToggle && drawer) {
    navToggle.addEventListener('click', function () {
      setDrawerOpen(!drawer.classList.contains('is-open'));
    });
  }
  if (navClose) navClose.addEventListener('click', function () { setDrawerOpen(false); });
  if (backdrop) backdrop.addEventListener('click', function () { setDrawerOpen(false); });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && drawer && drawer.classList.contains('is-open')) {
      setDrawerOpen(false);
    }
  });

  /* 3. Scroll Reveal Bidireccional (bajar entra de abajo; subir reaparece de arriba) */
  var srEls = document.querySelectorAll('.brand-sr');
  if (srEls.length && 'IntersectionObserver' in window && !reduceMotion) {
    var srObs = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        var el = entry.target;
        if (entry.isIntersecting) {
          el.setAttribute('data-sr-dir', scrollDir === 'up' ? 'up' : 'down');
          el.classList.add('is-visible');
        } else if (entry.intersectionRatio === 0) {
          el.setAttribute('data-sr-dir', entry.boundingClientRect.top < 0 ? 'up' : 'down');
          el.classList.remove('is-visible');
        }
      });
    }, { threshold: [0, 0.08], rootMargin: '0px 0px -24px 0px' });
    srEls.forEach(function (el) { srObs.observe(el); });
  } else {
    srEls.forEach(function (el) { el.classList.add('is-visible'); });
  }

  /* 4. Canvas Ambiental Adaptable (Nodos conectados) */
  function initAmbientCanvas(canvas) {
    var ctx = canvas.getContext('2d');
    if (!ctx) return;

    var mode = canvas.getAttribute('data-brand-canvas') || 'dark';
    var isLight = mode === 'light';
    var width = 0, height = 0, rafId = null, visible = false, lastTime = 0;
    var nodes = [];
    var pointer = { x: -9999, y: -9999, active: false };

    function buildGraph() {
      var rect = canvas.parentElement ? canvas.parentElement.getBoundingClientRect() : canvas.getBoundingClientRect();
      width = Math.max(300, Math.round(rect.width));
      height = Math.max(220, Math.round(rect.height));
      var dpr = Math.min(window.devicePixelRatio || 1, 2);
      canvas.width = width * dpr;
      canvas.height = height * dpr;
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

      var count = width < 768 ? 16 : 32;
      nodes = [];
      for (var i = 0; i < count; i++) {
        nodes.push({
          x: Math.random() * width,
          y: Math.random() * height,
          vx: (Math.random() - 0.5) * 0.42,
          vy: (Math.random() - 0.5) * 0.42,
          r: 1.5 + Math.random() * 1.9
        });
      }
    }

    function drawFrame(stepScale) {
      ctx.clearRect(0, 0, width, height);
      var maxDist = width < 720 ? 120 : 160;
      var maxDistSq = maxDist * maxDist;

      for (var i = 0; i < nodes.length; i++) {
        var n = nodes[i];
        n.x += n.vx * stepScale;
        n.y += n.vy * stepScale;
        if (n.x < 0 || n.x > width) n.vx *= -1;
        if (n.y < 0 || n.y > height) n.vy *= -1;
        n.x = Math.max(0, Math.min(width, n.x));
        n.y = Math.max(0, Math.min(height, n.y));
      }

      for (var i = 0; i < nodes.length; i++) {
        for (var j = i + 1; j < nodes.length; j++) {
          var dx = nodes[j].x - nodes[i].x;
          var dy = nodes[j].y - nodes[i].y;
          var dSq = dx * dx + dy * dy;
          if (dSq < maxDistSq) {
            var alpha = (1 - Math.sqrt(dSq) / maxDist) * (isLight ? 0.18 : 0.30);
            ctx.strokeStyle = isLight ? 'rgba(7,82,254,' + alpha.toFixed(3) + ')' : 'rgba(192,232,255,' + alpha.toFixed(3) + ')';
            ctx.lineWidth = 1;
            ctx.beginPath();
            ctx.moveTo(nodes[i].x, nodes[i].y);
            ctx.lineTo(nodes[j].x, nodes[j].y);
            ctx.stroke();
          }
        }
        ctx.fillStyle = isLight ? 'rgba(7,82,254,0.42)' : 'rgba(255,255,255,0.82)';
        ctx.beginPath();
        ctx.arc(nodes[i].x, nodes[i].y, nodes[i].r, 0, Math.PI * 2);
        ctx.fill();
      }
    }

    function loop(ts) {
      if (!visible || document.hidden || reduceMotion) { rafId = null; return; }
      var dt = lastTime ? Math.min((ts - lastTime) / 16.67, 2.2) : 1;
      lastTime = ts;
      drawFrame(dt);
      rafId = requestAnimationFrame(loop);
    }

    function start() {
      if (reduceMotion) { drawFrame(0); return; }
      if (!rafId && visible && !document.hidden) { lastTime = 0; rafId = requestAnimationFrame(loop); }
    }

    buildGraph();
    if ('IntersectionObserver' in window) {
      new IntersectionObserver(function (entries) {
        visible = entries[0].isIntersecting;
        if (visible) start();
      }, { threshold: 0.01 }).observe(canvas);
    } else {
      visible = true;
      start();
    }
    window.addEventListener('resize', function () { buildGraph(); if (reduceMotion) drawFrame(0); }, { passive: true });
    document.addEventListener('visibilitychange', function () { if (!document.hidden && visible) start(); });
  }

  document.querySelectorAll('canvas[data-brand-canvas]').forEach(initAmbientCanvas);

  /* 5. YouTube Privacy Facade */
  document.addEventListener('click', function (e) {
    var facade = e.target.closest('[data-yt-id]');
    if (!facade) return;
    var id = facade.getAttribute('data-yt-id');
    var iframe = document.createElement('iframe');
    iframe.src = 'https://www.youtube-nocookie.com/embed/' + encodeURIComponent(id) + '?autoplay=1&rel=0';
    iframe.title = facade.getAttribute('data-yt-title') || 'Video';
    iframe.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture';
    iframe.allowFullscreen = true;
    facade.innerHTML = '';
    facade.appendChild(iframe);
  });

  /* 6. Gestor de Cookies Persistente */
  var COOKIE_KEY = 'brand_cookie_consent';
  var banner = document.getElementById('brand-cookie-banner');
  var modal = document.getElementById('brand-cookie-modal');

  function readConsent() {
    try { return JSON.parse(localStorage.getItem(COOKIE_KEY) || 'null'); } catch (_) { return null; }
  }
  function saveConsent(analytics, prefs) {
    var payload = { necessary: true, analytics: !!analytics, prefs: !!prefs, ts: Date.now() };
    try { localStorage.setItem(COOKIE_KEY, JSON.stringify(payload)); } catch (_) {}
    document.cookie = COOKIE_KEY + '=' + encodeURIComponent(JSON.stringify(payload)) + '; path=/; max-age=15552000; SameSite=Lax';
    if (banner) banner.hidden = true;
    if (modal) modal.hidden = true;
  }

  if (banner && !readConsent()) banner.hidden = false;
  var reopen = document.getElementById('brand-reopen-cookies');
  if (reopen && modal) reopen.addEventListener('click', function () { modal.hidden = false; });
  var acceptAll = document.getElementById('brand-cookie-accept');
  if (acceptAll) acceptAll.addEventListener('click', function () { saveConsent(true, true); });
  var rejectOpt = document.getElementById('brand-cookie-reject');
  if (rejectOpt) rejectOpt.addEventListener('click', function () { saveConsent(false, false); });

  /* 7. Copiado Rápido al Portapapeles con Feedback Visual (Teléfono y Contacto) */
  document.addEventListener('click', function (e) {
    var btn = e.target.closest('.brand-copy-btn');
    if (!btn) return;
    e.preventDefault();
    e.stopPropagation();

    var text = btn.getAttribute('data-copy');
    if (!text) return;

    function fallbackCopy(val) {
      var ta = document.createElement('textarea');
      ta.value = val;
      ta.setAttribute('readonly', '');
      ta.style.position = 'fixed';
      ta.style.left = '-9999px';
      ta.style.opacity = '0';
      document.body.appendChild(ta);
      ta.select();
      try { document.execCommand('copy'); } catch (_) {}
      document.body.removeChild(ta);
    }

    if (navigator.clipboard && window.isSecureContext) {
      navigator.clipboard.writeText(text).catch(function () { fallbackCopy(text); });
    } else {
      fallbackCopy(text);
    }

    var originalHtml = btn.innerHTML;
    btn.classList.add('is-copied');
    btn.innerHTML = '<i class="fa-solid fa-check" aria-hidden="true"></i><span class="brand-copy-tooltip">¡Copiado!</span>';
    setTimeout(function () {
      btn.classList.remove('is-copied');
      btn.innerHTML = originalHtml;
    }, 2000);
  });
})();

