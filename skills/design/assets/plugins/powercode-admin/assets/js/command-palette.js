/**
 * POWERCode Admin - Command Palette (Ctrl+K)
 *
 * @package POWERCode_Admin
 * @version 3.0.0
 */

(function() {
  'use strict';

  var modal, input, list, overlay;
  var debounceTimer = null;
  var selectedIndex = -1;

  document.addEventListener('DOMContentLoaded', function() {
    buildPaletteDOM();
    bindEvents();
  });

  function buildPaletteDOM() {
    overlay = document.createElement('div');
    overlay.id = 'powercode-palette-overlay';
    overlay.style.cssText = 'display:none; position:fixed; top:0; left:0; width:100vw; height:100vh; background:rgba(15,23,42,0.65); backdrop-filter:blur(4px); z-index:999998; opacity:0; transition:opacity 0.2s ease;';

    modal = document.createElement('div');
    modal.id = 'powercode-palette-modal';
    modal.innerHTML = `
      <div class="powercode-palette-header">
        <i class="fa-solid fa-magnifying-glass" style="color:var(--pc-text-muted); font-size:16px;"></i>
        <input type="text" id="powercode-palette-input" placeholder="Buscar entradas, páginas, o acciones..." autocomplete="off" />
        <kbd class="powercode-palette-esc">ESC</kbd>
      </div>
      <div class="powercode-palette-results" id="powercode-palette-list">
        <div class="palette-empty-state">Comienza a escribir para buscar...</div>
      </div>
      <div class="powercode-palette-footer">
        <span><kbd>↑</kbd> <kbd>↓</kbd> Navegar</span>
        <span><kbd>↵</kbd> Seleccionar</span>
        <span><kbd>ESC</kbd> Cerrar</span>
      </div>
    `;

    document.body.appendChild(overlay);
    document.body.appendChild(modal);

    input = document.getElementById('powercode-palette-input');
    list  = document.getElementById('powercode-palette-list');
  }

  function bindEvents() {
    // Tecla rápida Ctrl+K / Cmd+K
    document.addEventListener('keydown', function(e) {
      if ((e.ctrlKey || e.metaKey) && (e.key === 'k' || e.key === 'K')) {
        e.preventDefault();
        openPalette();
      } else if (e.key === 'Escape' && isPaletteOpen()) {
        closePalette();
      }
    });

    // Clic en el botón trigger del toolbar
    document.addEventListener('click', function(e) {
      if (e.target.closest('.powercode-search-trigger-btn')) {
        e.preventDefault();
        openPalette();
      }
    });

    overlay.addEventListener('click', closePalette);

    // Navegación por teclado dentro del input
    input.addEventListener('keydown', function(e) {
      var items = list.querySelectorAll('.palette-item');
      if (e.key === 'ArrowDown') {
        e.preventDefault();
        selectedIndex = (selectedIndex + 1) % items.length;
        updateSelection(items);
      } else if (e.key === 'ArrowUp') {
        e.preventDefault();
        selectedIndex = (selectedIndex - 1 + items.length) % items.length;
        updateSelection(items);
      } else if (e.key === 'Enter') {
        e.preventDefault();
        if (selectedIndex >= 0 && items[selectedIndex]) {
          var url = items[selectedIndex].getAttribute('data-url');
          if (url) window.location.href = url;
        }
      }
    });

    // Búsqueda en vivo con debounce
    input.addEventListener('input', function() {
      clearTimeout(debounceTimer);
      var query = input.value.trim();
      if (!query) {
        list.innerHTML = '<div class="palette-empty-state">Comienza a escribir para buscar...</div>';
        return;
      }

      debounceTimer = setTimeout(function() {
        fetchResults(query);
      }, 200);
    });
  }

  function isPaletteOpen() {
    return modal.classList.contains('active');
  }

  function openPalette() {
    overlay.style.display = 'block';
    setTimeout(function() {
      overlay.style.opacity = '1';
      modal.classList.add('active');
      input.value = '';
      selectedIndex = -1;
      input.focus();
    }, 10);
  }

  function closePalette() {
    modal.classList.remove('active');
    overlay.style.opacity = '0';
    setTimeout(function() {
      overlay.style.display = 'none';
    }, 200);
  }

  function fetchResults(query) {
    if (!window.powerCodeData) return;
    list.innerHTML = '<div class="palette-loading"><i class="fa-solid fa-spinner fa-spin"></i> Buscando...</div>';

    var url = window.powerCodeData.ajaxUrl + '?action=powercode_palette_search&q=' + encodeURIComponent(query) + '&nonce=' + encodeURIComponent(window.powerCodeData.nonce);
    fetch(url)
      .then(function(res) { return res.json(); })
      .then(function(data) {
        if (!data.success || !data.data || data.data.length === 0) {
          list.innerHTML = '<div class="palette-empty-state">No se encontraron resultados para "' + query + '"</div>';
          return;
        }
        renderResults(data.data);
      })
      .catch(function() {
        list.innerHTML = '<div class="palette-empty-state">Error al buscar. Inténtalo de nuevo.</div>';
      });
  }

  function renderResults(items) {
    list.innerHTML = '';
    selectedIndex = 0;

    items.forEach(function(item, idx) {
      var div = document.createElement('div');
      div.className = 'palette-item' + (idx === 0 ? ' selected' : '');
      div.setAttribute('data-url', item.url);
      div.innerHTML = `
        <div class="palette-item-icon"><i class="${item.icon}"></i></div>
        <div class="palette-item-text">
          <div class="palette-item-title">${item.title}</div>
          <div class="palette-item-sub">${item.subtitle}</div>
        </div>
        <div class="palette-item-cat">${item.cat}</div>
      `;

      div.addEventListener('click', function() {
        window.location.href = item.url;
      });

      list.appendChild(div);
    });
  }

  function updateSelection(items) {
    items.forEach(function(el, i) {
      el.classList.toggle('selected', i === selectedIndex);
      if (i === selectedIndex) {
        el.scrollIntoView({ block: 'nearest' });
      }
    });
  }

})();
