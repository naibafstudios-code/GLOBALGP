/**
 * POWERCode Admin - Premium Panel Experience (PIFA)
 *
 * Transiciones de carga, PIFA conversacional, tour guiado,
 * navegación por secciones y microinteracciones del panel.
 *
 * @package POWERCode_Admin
 * @version 4.0.0
 */
(function () {
  'use strict';

  if (typeof window.PCX === 'undefined') {
    return;
  }

  var PCX = window.PCX;
  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var EMOTES = ['happy', 'excited', 'cool', 'wink', 'magic', 'love', 'curious', 'work', 'alert'];
  var loaderTimer = null;
  var bubbleTimer = null;
  var emoteIndex = 0;

  function pifaSrc(emote) {
    return PCX.pifa + 'pifa-' + emote + '.png';
  }

  function pick(list) {
    return list[Math.floor(Math.random() * list.length)];
  }

  /* ======================================================================
     1. LOADER DE TRANSICIÓN ENTRE SECCIONES DEL ADMIN
     ====================================================================== */
  function ensureLoader() {
    var loader = document.querySelector('[data-pcx-loader]');
    if (loader) {
      return loader;
    }
    loader = document.createElement('div');
    loader.className = 'pcx-loader';
    loader.setAttribute('data-pcx-loader', '');
    loader.setAttribute('aria-hidden', 'true');
    loader.innerHTML =
      '<div class="pcx-loader-inner">' +
      '<img src="' + pifaSrc('work') + '" alt="" />' +
      '<p class="pcx-loader-brand">' + (PCX.brand || '') + '</p>' +
      '<p class="pcx-loader-text" data-pcx-loader-text>CARGANDO PANEL DE CONTROL</p>' +
      '<span class="pcx-loader-bar"><i></i></span>' +
      '</div>';
    document.body.appendChild(loader);
    return loader;
  }

  function showLoader(phrase) {
    var loader = ensureLoader();
    var text = loader.querySelector('[data-pcx-loader-text]');
    if (text && phrase) {
      text.textContent = phrase;
    }
    loader.classList.add('is-active');
    loader.setAttribute('aria-hidden', 'false');
  }

  function hideLoader() {
    var loader = document.querySelector('[data-pcx-loader]');
    if (!loader) {
      return;
    }
    loader.classList.remove('is-active');
    loader.setAttribute('aria-hidden', 'true');
  }

  function isInternalAdminLink(anchor) {
    if (!anchor || !anchor.getAttribute) {
      return false;
    }
    var href = anchor.getAttribute('href');
    if (!href || href.charAt(0) === '#') {
      return false;
    }
    if (anchor.target === '_blank' || anchor.hasAttribute('download')) {
      return false;
    }
    if (anchor.getAttribute('data-pcx-no-loader') !== null) {
      return false;
    }
    if (/^(mailto:|tel:|javascript:)/i.test(href)) {
      return false;
    }
    try {
      var url = new URL(href, window.location.href);
      if (url.origin !== window.location.origin) {
        return false;
      }
      if (url.pathname.indexOf('/wp-admin') === -1 && url.pathname.indexOf(PCX.panelUrl.split('?')[0]) === -1) {
        return false;
      }
      // No mostrar loader si es exactamente la misma página.
      if (url.href === window.location.href) {
        return false;
      }
    } catch (e) {
      return false;
    }
    return true;
  }

  document.addEventListener('click', function (event) {
    if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
      return;
    }
    var anchor = event.target.closest ? event.target.closest('a') : null;
    if (!isInternalAdminLink(anchor)) {
      return;
    }
    if (reduceMotion) {
      ensureLoader();
      showLoader(pick(PCX.phrases));
      return;
    }
    loaderTimer = window.setTimeout(function () {
      showLoader(pick(PCX.phrases));
    }, 120);
  });

  document.addEventListener('submit', function (event) {
    var form = event.target;
    if (!form || form.getAttribute('target') === '_blank') {
      return;
    }
    if (form.classList && (form.classList.contains('pcx-no-loader') || form.querySelector('[data-pcx-no-loader]'))) {
      return;
    }
    showLoader('GUARDANDO CAMBIOS');
  });

  window.addEventListener('pageshow', function (event) {
    if (event.persisted) {
      hideLoader();
    }
  });

  window.addEventListener('load', function () {
    if (loaderTimer) {
      window.clearTimeout(loaderTimer);
    }
    // El panel se presenta con una entrada breve y elegante.
    if (PCX.isPanel && !reduceMotion && !window.sessionStorage.getItem('pcx-seen')) {
      try {
        window.sessionStorage.setItem('pcx-seen', '1');
      } catch (e) {}
      showLoader('CARGANDO PANEL DE CONTROL');
      window.setTimeout(hideLoader, 420);
    } else {
      hideLoader();
    }
  });

  /* ======================================================================
     2. PIFA: EMOTES, FRASES Y BURBUJAS
     ====================================================================== */
  var insights = Array.isArray(PCX.insights) && PCX.insights.length ? PCX.insights : [
    { emote: 'happy', text: 'Estoy aquí para acompañarte. Toca cualquier sección del menú y te explico qué hace.' }
  ];
  var insightIndex = 0;

  function setPifaImage(img, emote) {
    if (!img) {
      return;
    }
    img.style.opacity = '0';
    img.style.transform = 'translateY(4px) scale(0.96)';
    window.setTimeout(function () {
      img.src = pifaSrc(emote);
      img.style.opacity = '1';
      img.style.transform = 'none';
    }, reduceMotion ? 0 : 130);
  }

  function initPifa() {
    var dock = document.querySelector('[data-pcx-dock]');
    var bubble = document.querySelector('[data-pcx-bubble]');
    var bubbleText = document.querySelector('[data-pcx-bubble-text]');
    var button = document.querySelector('[data-pcx-pifa]');
    var image = document.querySelector('[data-pcx-pifa-img]');
    var heroImage = document.querySelector('[data-pcx-pifa-hero]');
    var heroText = document.querySelector('[data-pcx-hero-text]');
    if (!dock || !bubble || !button) {
      return;
    }

    if (image) {
      image.style.transition = 'opacity .18s ease, transform .18s ease';
    }

    function say(index, show) {
      var insight = insights[index % insights.length];
      if (!insight) {
        return;
      }
      if (bubbleText) {
        bubbleText.textContent = insight.text;
      }
      setPifaImage(image, insight.emote);
      if (heroText && index % 2 === 0) {
        heroText.textContent = insight.text;
        setPifaImage(heroImage, insight.emote);
      }
      if (show) {
        bubble.hidden = false;
      }
    }

    button.addEventListener('click', function () {
      insightIndex++;
      bubble.hidden = false;
      say(insightIndex, true);
    });

    var close = document.querySelector('[data-pcx-close]');
    if (close) {
      close.addEventListener('click', function () {
        bubble.hidden = true;
        if (bubbleTimer) {
          window.clearInterval(bubbleTimer);
        }
      });
    }

    if (!PCX.tourDone) {
      window.setTimeout(function () {
        bubble.hidden = false;
        say(0, true);
      }, 3600);
    }

    if (!reduceMotion) {
      bubbleTimer = window.setInterval(function () {
        if (!bubble.hidden) {
          insightIndex++;
          say(insightIndex, false);
        }
      }, 16000);
    }

    // Cada tarjeta de insight cambia el emote al pasar el cursor.
    document.querySelectorAll('.pcx-insight-list li').forEach(function (item) {
      item.addEventListener('mouseenter', function () {
        var emote = item.getAttribute('data-emote');
        if (emote) {
          setPifaImage(image, emote);
        }
      });
    });
  }

  /* ======================================================================
     3. CONTADORES Y RACHA
     ====================================================================== */
  function initFlame() {
    var flame = document.querySelector('[data-pcx-flame]');
    if (!flame || reduceMotion) {
      return;
    }
    flame.style.display = 'inline-block';
    flame.style.animation = 'pcx-flicker 1.9s ease-in-out infinite';
  }

  /* ======================================================================
     4. NAVEGACIÓN POR SECCIONES
     ====================================================================== */
  function initSectionNav() {
    var links = Array.prototype.slice.call(document.querySelectorAll('.pcx-nav-item[data-section]'));
    var sections = Array.prototype.slice.call(document.querySelectorAll('.pcx-section'));
    if (!links.length || !sections.length) {
      return;
    }

    function activate(id) {
      links.forEach(function (link) {
        link.classList.toggle('is-active', link.getAttribute('data-section') === id);
      });
    }

    links.forEach(function (link) {
      link.addEventListener('click', function (event) {
        var id = link.getAttribute('data-section');
        var target = document.getElementById(id);
        if (!target) {
          return;
        }
        event.preventDefault();
        var top = target.getBoundingClientRect().top + window.pageYOffset - 52;
        window.scrollTo({ top: top, behavior: reduceMotion ? 'auto' : 'smooth' });
        activate(id);
        if (window.history && window.history.replaceState) {
          window.history.replaceState(null, '', '#' + id);
        }
      });
    });

    document.querySelectorAll('[data-pcx-jump]').forEach(function (link) {
      link.addEventListener('click', function (event) {
        var id = link.getAttribute('data-pcx-jump');
        var target = document.getElementById(id);
        if (!target) {
          return;
        }
        event.preventDefault();
        window.scrollTo({ top: target.getBoundingClientRect().top + window.pageYOffset - 52, behavior: reduceMotion ? 'auto' : 'smooth' });
        activate(id);
      });
    });

    if ('IntersectionObserver' in window) {
      var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            activate(entry.target.id);
          }
        });
      }, { rootMargin: '-45% 0px -50% 0px', threshold: 0 });
      sections.forEach(function (section) { observer.observe(section); });
    }
  }

  /* ======================================================================
     5. PASOS INTERACTIVOS Y FAQ
     ====================================================================== */
  function initSteps() {
    document.querySelectorAll('[data-pcx-steps]').forEach(function (wrapper) {
      var buttons = wrapper.querySelectorAll('[data-step]');
      var panels = wrapper.querySelectorAll('[data-panel]');
      buttons.forEach(function (button) {
        button.addEventListener('click', function () {
          var step = button.getAttribute('data-step');
          buttons.forEach(function (b) { b.classList.toggle('is-active', b === button); });
          panels.forEach(function (panel) {
            panel.classList.toggle('is-active', panel.getAttribute('data-panel') === step);
          });
        });
      });
    });
  }

  /* ======================================================================
     6. BÚSQUEDA / PALETA DE COMANDOS
     ====================================================================== */
  function initSearch() {
    document.querySelectorAll('[data-pcx-search]').forEach(function (button) {
      button.addEventListener('click', function () {
        var trigger = document.querySelector('.powercode-search-trigger-btn');
        if (trigger) {
          trigger.click();
          return;
        }
        var event = new KeyboardEvent('keydown', { key: 'k', code: 'KeyK', ctrlKey: true, bubbles: true });
        document.dispatchEvent(event);
      });
    });
  }

  /* ======================================================================
     7. TOUR GUIADO CON PIFA
     ====================================================================== */
  function initTour() {
    var overlay = document.querySelector('[data-pcx-tour-overlay]');
    var trigger = document.querySelector('[data-pcx-tour]');
    if (!overlay || !trigger) {
      return;
    }

    var steps = [
      { target: '[data-tour="nav-inicio"]', title: 'Este es tu inicio', text: 'Aquí ves de un vistazo cómo va tu web: visitantes, artículos y tu racha. Todo con datos reales.' },
      { target: '[data-tour="nav-metricas"]', title: 'Tus métricas', text: 'Entra en Métricas cuando quieras saber qué páginas leen más y desde qué dispositivo te visitan.' },
      { target: '[data-tour="nav-contenido"]', title: 'Tu repositorio', text: 'En Contenido están tus artículos. Puedes editarlos o crear uno nuevo sin tocar el diseño de la web.' },
      { target: '[data-tour="nav-guia"]', title: 'Aprende aquí', text: 'Y si algo se complica, en Aprender tienes respuestas cortas y ejemplos. Yo, PIFA, te acompaño.' }
    ];
    var index = 0;
    var current = null;

    var titleNode = overlay.querySelector('[data-pcx-tour-title]');
    var textNode = overlay.querySelector('[data-pcx-tour-text]');
    var indexNode = overlay.querySelector('[data-pcx-tour-index]');
    var totalNode = overlay.querySelector('[data-pcx-tour-total]');
    var nextButton = overlay.querySelector('[data-pcx-tour-next]');
    var skipButton = overlay.querySelector('[data-pcx-tour-skip]');

    if (totalNode) {
      totalNode.textContent = steps.length;
    }

    function clearSpot() {
      if (current) {
        current.classList.remove('pcx-spot');
        current = null;
      }
    }

    function render() {
      var step = steps[index];
      if (!step) {
        finish();
        return;
      }
      clearSpot();
      current = document.querySelector(step.target);
      if (current) {
        current.classList.add('pcx-spot');
        var rect = current.getBoundingClientRect();
        if (rect.top < 80 || rect.bottom > window.innerHeight - 140) {
          current.scrollIntoView({ block: 'center', behavior: reduceMotion ? 'auto' : 'smooth' });
        }
      }
      if (titleNode) { titleNode.textContent = step.title; }
      if (textNode) { textNode.textContent = step.text; }
      if (indexNode) { indexNode.textContent = index + 1; }
      if (nextButton) { nextButton.textContent = index === steps.length - 1 ? 'Listo' : 'Siguiente'; }
    }

    function finish() {
      overlay.hidden = true;
      clearSpot();
      try {
        window.localStorage.setItem('pcx-tour-done', '1');
      } catch (e) {}
      if (PCX.ajaxUrl && PCX.nonce) {
        var body = new URLSearchParams();
        body.append('action', 'powercode_pifa_tour');
        body.append('nonce', PCX.nonce);
        window.fetch(PCX.ajaxUrl, { method: 'POST', credentials: 'same-origin', body: body }).catch(function () {});
      }
      var bubble = document.querySelector('[data-pcx-bubble]');
      var bubbleText = document.querySelector('[data-pcx-bubble-text]');
      var image = document.querySelector('[data-pcx-pifa-img]');
      if (bubble && bubbleText) {
        bubble.hidden = false;
        bubbleText.textContent = '¡Listo! Ya conoces lo esencial. Ahora sí, vamos a hacer crecer esta web.';
        setPifaImage(image, 'magic');
      }
    }

    trigger.addEventListener('click', function () {
      index = 0;
      overlay.hidden = false;
      render();
    });

    if (nextButton) {
      nextButton.addEventListener('click', function () {
        index++;
        if (index >= steps.length) {
          finish();
        } else {
          render();
        }
      });
    }

    if (skipButton) {
      skipButton.addEventListener('click', finish);
    }

    overlay.addEventListener('click', function (event) {
      if (event.target === overlay) {
        finish();
      }
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && !overlay.hidden) {
        finish();
      }
    });

    // El tour solo se abre cuando la persona lo pide: nunca secuestra la pantalla.
  }

  /* ======================================================================
     9. ARRANQUE
     ====================================================================== */
  document.addEventListener('DOMContentLoaded', function () {
    initFlame();

    if (PCX.isPanel) {
      initPifa();
      initSectionNav();
      initSteps();
      initSearch();
      initTour();

      var hash = window.location.hash.replace('#', '');
      if (hash) {
        var target = document.getElementById(hash);
        if (target) {
          window.setTimeout(function () {
            window.scrollTo({ top: target.getBoundingClientRect().top + window.pageYOffset - 52, behavior: 'auto' });
          }, 60);
        }
      }
    }
  });
})();
