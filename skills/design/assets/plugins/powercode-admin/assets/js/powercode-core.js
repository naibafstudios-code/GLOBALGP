/**
 * POWERCode Admin - Core JavaScript Framework
 * Vanilla JS - No jQuery dependency - Ultra Lightweight
 *
 * @package POWERCode_Admin
 * @version 3.0.0
 */

(function() {
  'use strict';

  /** Aviso flotante reutilizable. Antes se llamaba sin estar definido y
   *  rompía el conmutador de tema con "PowerCodeToast is not a function". */
  window.PowerCodeToast = window.PowerCodeToast || function(message, type) {
    var host = document.getElementById('powercode-toast-host');
    if (!host) {
      host = document.createElement('div');
      host.id = 'powercode-toast-host';
      host.style.cssText = 'position:fixed;right:20px;bottom:20px;z-index:1000010;display:flex;flex-direction:column;gap:8px;pointer-events:none;';
      document.body.appendChild(host);
    }
    var accent = type === 'danger' ? '#dc2626' : (type === 'success' ? '#4e9f2e' : '#f2b705');
    var toast = document.createElement('div');
    toast.setAttribute('role', 'status');
    toast.style.cssText = 'pointer-events:auto;background:#08123f;color:#fff;padding:12px 16px;border-radius:12px;border-left:4px solid ' + accent + ';font:600 13px/1.45 Manrope,Segoe UI,sans-serif;box-shadow:0 18px 40px -20px rgba(0,0,0,.65);max-width:320px;opacity:0;transform:translateY(8px);transition:opacity .22s ease,transform .22s ease;';
    toast.textContent = message;
    host.appendChild(toast);
    window.requestAnimationFrame(function() {
      toast.style.opacity = '1';
      toast.style.transform = 'translateY(0)';
    });
    window.setTimeout(function() {
      toast.style.opacity = '0';
      toast.style.transform = 'translateY(8px)';
      window.setTimeout(function() { toast.remove(); }, 260);
    }, 3600);
  };

  document.addEventListener('DOMContentLoaded', function() {
    initThemeSwitcher();
    initNoticeDrawer();
    initTopLoader();
    initStatusBadges();
    initFormInteractions();
    initInstallerConsole();
    initUploadZone();
    initPluginsSaaSScreen();
  });

  /**
   * 1. Conmutador de Tema (Dark / Light / Hybrid)
   */
  function initThemeSwitcher() {
    var htmlEl = document.documentElement;

    document.addEventListener('click', function(e) {
      var btn = e.target.closest('.powercode-theme-toggle-btn');
      if (!btn) return;

      e.preventDefault();
      var current = htmlEl.getAttribute('data-powercode-theme') || 'hybrid';
      var next = 'dark';
      if (current === 'dark') next = 'hybrid';
      else if (current === 'hybrid') next = 'light';
      else next = 'dark';

      htmlEl.setAttribute('data-powercode-theme', next);
      htmlEl.setAttribute('data-naibaf-theme', next);
      localStorage.setItem('powercode_theme_mode', next);

      // Actualizar icono SVG en el toolbar
      if (next === 'dark') {
        btn.innerHTML = '<svg style="width:14px;height:14px;vertical-align:middle;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;" viewBox="0 0 24 24"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path></svg>';
      } else if (next === 'light') {
        btn.innerHTML = '<svg style="width:14px;height:14px;vertical-align:middle;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;" viewBox="0 0 24 24"><circle cx="12" cy="12" r="5"></circle><line x1="12" y1="1" x2="12" y2="3"></line><line x1="12" y1="21" x2="12" y2="23"></line><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line><line x1="1" y1="12" x2="3" y2="12"></line><line x1="21" y1="12" x2="23" y2="12"></line><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line></svg>';
      } else {
        btn.innerHTML = '<svg style="width:14px;height:14px;vertical-align:middle;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"></circle><path d="M12 3a9 9 0 0 1 0 18z" fill="currentColor"></path></svg>';
      }

      // Persistir vía AJAX
      if (window.powerCodeData && window.powerCodeData.ajaxUrl && window.powerCodeData.nonce) {
        var data = new FormData();
        data.append('action', 'powercode_save_user_theme');
        data.append('theme_mode', next);
        data.append('nonce', window.powerCodeData.nonce);
        fetch(window.powerCodeData.ajaxUrl, { method: 'POST', body: data }).catch(function(err) {
          console.warn('POWERCode Theme save error:', err);
        });
      }

      if (typeof window.PowerCodeToast === 'function') {
        window.PowerCodeToast('Modo de tema cambiado a: ' + next.toUpperCase(), 'info');
      }
    });
  }

  /**
   * 2. Centro de Notificaciones en Cajón Deslizante (Drawer)
   */
  function initNoticeDrawer() {
    var overlay = document.getElementById('powercode-notice-drawer-overlay');
    var drawer  = document.getElementById('powercode-notice-drawer');
    var trigger = document.querySelector('.powercode-notice-trigger-btn');
    var closeB  = document.querySelector('.powercode-drawer-close');
    var content = document.querySelector('.powercode-drawer-content');
    var counter = document.querySelector('.powercode-notice-counter');

    if (!drawer || !content || !overlay) return;

    // Recoger avisos dispersos de plugins de terceros (incluyendo Converter for Media / Rank Math)
    function collectNotices() {
      var notices = document.querySelectorAll('.wrap > .notice, .wrap > div.updated, .wrap > div.error, #wpbody-content > .notice, #wpbody-content > .webpLoader-notice, [data-notice="webp-converter"], [data-notice="webp-converter-for-media"], .notice.notice-success.is-dismissible');
      if (notices.length > 0) {
        var emptyEl = content.querySelector('.powercode-drawer-empty');
        if (emptyEl) emptyEl.remove();
        notices.forEach(function(notice) {
          if (!drawer.contains(notice)) {
            notice.classList.add('inline');
            content.appendChild(notice);
          }
        });
      }

      var count = content.querySelectorAll('.notice, .updated, .error, .webpLoader-notice, [data-notice]').length;
      if (counter) {
        counter.textContent = count;
        counter.style.display = count > 0 ? 'inline-block' : 'none';
      }

      if (count === 0 && !content.querySelector('.powercode-drawer-empty')) {
        content.innerHTML = '<div class="powercode-drawer-empty" style="text-align:center; padding:48px 20px; color:var(--pc-text-muted);"><i class="fa-solid fa-circle-check" style="font-size:36px; color:var(--pc-feedback-success); margin-bottom:12px; display:inline-block;"></i><p style="font-weight:700; color:var(--pc-text-heading); margin:0 0 4px 0;">Bandeja limpia</p><p style="font-size:13px; margin:0;">No hay avisos ni alertas pendientes de plugins.</p></div>';
      }
    }

    collectNotices();
    setTimeout(collectNotices, 250);

    function openDrawer() {
      overlay.style.display = 'block';
      setTimeout(function() {
        overlay.style.opacity = '1';
        drawer.style.right = '0';
      }, 10);
    }

    function closeDrawer() {
      drawer.style.right = '-420px';
      overlay.style.opacity = '0';
      setTimeout(function() {
        overlay.style.display = 'none';
      }, 300);
    }

    if (trigger) trigger.addEventListener('click', function(e) { e.preventDefault(); openDrawer(); });
    if (closeB)  closeB.addEventListener('click', closeDrawer);
    overlay.addEventListener('click', closeDrawer);
  }

  /**
   * 3. Barra Superior de Progreso (Top Loader)
   */
  function initTopLoader() {
    var loader = document.getElementById('powercode-top-loader');
    if (!loader) return;

    function startProgress() {
      loader.style.width = '0%';
      loader.style.opacity = '1';
      setTimeout(function() { loader.style.width = '45%'; }, 50);
      setTimeout(function() { loader.style.width = '85%'; }, 250);
    }

    document.addEventListener('click', function(e) {
      var link = e.target.closest('a');
      if (!link) return;
      var href = link.getAttribute('href');
      if (!href || href.startsWith('#') || href.startsWith('javascript:') || link.getAttribute('target') === '_blank') return;
      if (href.indexOf('wp-admin') !== -1 || href.indexOf('.php') !== -1) {
        startProgress();
      }
    });

    window.addEventListener('beforeunload', function() {
      loader.style.width = '100%';
    });
  }

  /**
   * 4. Insignias de Estado Modernas (.pc-status-badge)
   */
  function initStatusBadges() {
    var spans = document.querySelectorAll('.post-state, .post-status');
    spans.forEach(function(el) {
      var text = el.textContent.trim().replace(/^—\s*/, '');
      if (!text) return;
      var lower = text.toLowerCase();
      var color = 'var(--pc-text-muted)';
      var bg = 'rgba(148, 163, 184, 0.15)';

      if (lower.indexOf('borrador') !== -1 || lower.indexOf('draft') !== -1) {
        color = 'var(--pc-feedback-warning)';
        bg = 'var(--pc-feedback-warning-bg)';
      } else if (lower.indexOf('privad') !== -1 || lower.indexOf('private') !== -1) {
        color = 'var(--pc-feedback-danger)';
        bg = 'var(--pc-feedback-danger-bg)';
      } else if (lower.indexOf('programad') !== -1 || lower.indexOf('scheduled') !== -1) {
        color = 'var(--pc-color-primary)';
        bg = 'var(--pc-color-primary-subtle)';
      }

      el.innerHTML = '<span style="display:inline-block; font-size:11px; font-weight:700; padding:2px 8px; border-radius:12px; color:' + color + '; background:' + bg + '; text-transform:uppercase; letter-spacing:0.4px;">' + text + '</span>';
    });
  }

  /**
   * 5. Prevención de doble envío y estados de carga en formularios
   */
  function initFormInteractions() {
    document.addEventListener('submit', function(e) {
      var submitBtn = e.target.querySelector('input[type="submit"], button[type="submit"]');
      if (submitBtn && !submitBtn.disabled) {
        setTimeout(function() {
          submitBtn.style.opacity = '0.7';
          submitBtn.style.pointerEvents = 'none';
        }, 50);
      }
    });
  }

  /**
   * 7. Consola Apple / macOS de Instalación y Actualización (update.php)
   */
  function initInstallerConsole() {
    var wrap = document.querySelector('.wrap');
    if (!wrap) return;

    var isUpdatePage = document.body.classList.contains('update-php') ||
                       document.body.classList.contains('update-core-php') ||
                       window.location.href.indexOf('update.php') !== -1 ||
                       window.location.href.indexOf('update-core.php') !== -1;

    if (!isUpdatePage) return;

    var h1 = wrap.querySelector('h1');
    if (!h1) return;

    // Limpiar menciones residuales de WordPress
    if (h1.textContent.indexOf('WordPress') !== -1) {
      h1.textContent = h1.textContent.replace(/WordPress/g, 'la Plataforma');
    }

    var items = [];
    var el = h1.nextElementSibling;
    while (el && (el.tagName === 'P' || el.tagName === 'H2' || el.tagName === 'IFRAME' || el.classList.contains('update-from-upload-status') || el.classList.contains('update-messages') || el.classList.contains('updated') || el.classList.contains('notice'))) {
      var links = el.querySelectorAll('a');
      var isBottomNav = false;
      links.forEach(function(a) {
        var href = a.getAttribute('href') || '';
        if (href.indexOf('plugins.php') !== -1 || href.indexOf('update-core.php') !== -1 || href.indexOf('themes.php') !== -1) {
          isBottomNav = true;
        }
      });

      if (isBottomNav) {
        el.className = 'powercode-update-bottom-actions';
        el.innerHTML = el.innerHTML.replace(/\|/g, '');
        var navLinks = el.querySelectorAll('a');
        navLinks.forEach(function(a) {
          a.className = 'powercode-quick-btn' + (a.getAttribute('href').indexOf('plugins.php') !== -1 ? ' primary' : '');
          a.textContent = a.textContent.replace(/WordPress/g, 'el Sistema');
        });
        break;
      }

      items.push(el);
      el = el.nextElementSibling;
    }

    if (items.length === 0) return;

    // Crear la ventana de consola estilo Apple/macOS
    var consoleBox = document.createElement('div');
    consoleBox.className = 'powercode-installer-console';
    consoleBox.innerHTML = 
      '<div class="powercode-console-header">' +
        '<div class="powercode-console-dots">' +
          '<span class="dot dot-red"></span>' +
          '<span class="dot dot-yellow"></span>' +
          '<span class="dot dot-green"></span>' +
        '</div>' +
        '<div class="powercode-console-title">' +
          '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="4 17 10 11 4 5"></polyline><line x1="12" y1="19" x2="20" y2="19"></line></svg>' +
          ' Consola del Centro de Instalaciones POWERCode' +
        '</div>' +
        '<div class="powercode-console-status status-done">PROCESO COMPLETADO</div>' +
      '</div>' +
      '<div class="powercode-console-body"></div>';

    var consoleBody = consoleBox.querySelector('.powercode-console-body');

    items.forEach(function(item, idx) {
      if (item.tagName === 'H2') {
        var sectionTitle = item.textContent.trim();
        var headerEl = document.createElement('div');
        headerEl.className = 'powercode-console-section-header';
        headerEl.innerHTML = '<span style="color:var(--pc-color-primary); margin-right:8px;">📦</span> ' + sectionTitle;
        consoleBody.appendChild(headerEl);
        item.parentNode.removeChild(item);
        return;
      }

      var lineText = item.innerHTML.trim();
      if (!lineText) {
        item.parentNode.removeChild(item);
        return;
      }

      lineText = lineText.replace(/WordPress/g, 'el Sistema');

      var lineEl = document.createElement('div');
      lineEl.className = 'powercode-console-line';

      var isSuccess = lineText.indexOf('correctamente') !== -1 || lineText.indexOf('ya está instalado') !== -1 || lineText.indexOf('éxito') !== -1 || lineText.indexOf('completado') !== -1;
      var isWarning = lineText.indexOf('ya existe') !== -1 || lineText.indexOf('Aviso') !== -1 || lineText.indexOf('mantenimiento') !== -1 || lineText.indexOf('necesitan actualizarse') !== -1;
      var isError = lineText.indexOf('falló') !== -1 || lineText.indexOf('Error') !== -1;

      var icon = '➜';
      var badgeClass = 'line-step';
      if (isSuccess) {
        icon = '✓';
        badgeClass = 'line-success';
      } else if (isWarning) {
        icon = '⚙';
        badgeClass = 'line-warning';
      } else if (isError) {
        icon = '✗';
        badgeClass = 'line-error';
      }

      lineEl.style.transition = 'opacity 0.2s ease, transform 0.2s ease';
      lineEl.style.opacity = '0';
      lineEl.style.transform = 'translateY(4px)';
      lineEl.innerHTML = '<span class="console-prompt ' + badgeClass + '">' + icon + '</span> <span class="console-text">' + lineText + '</span>';

      (function(el, d) {
        setTimeout(function() {
          el.style.opacity = '1';
          el.style.transform = 'translateY(0)';
        }, d);
      })(lineEl, idx * 60);

      consoleBody.appendChild(lineEl);
      item.parentNode.removeChild(item);
    });

    h1.parentNode.insertBefore(consoleBox, h1.nextSibling);
  }

  /**
   * 8. Zona Drag & Drop Apple-Style para Subida de Plugins (.wp-upload-form)
   */
  function initUploadZone() {
    var uploadForm = document.querySelector('.wp-upload-form');
    if (!uploadForm) return;

    var fileInput = uploadForm.querySelector('input[type="file"]');
    var submitBtn = uploadForm.querySelector('input[type="submit"], #install-plugin-submit, #install-theme-submit');
    if (!fileInput) return;

    // Decorar la cabecera del área de carga
    if (!uploadForm.querySelector('.pc-upload-icon-badge')) {
      var iconWrap = document.createElement('div');
      iconWrap.className = 'pc-upload-icon-badge';
      iconWrap.style.cssText = 'margin-bottom:16px; display:inline-flex; align-items:center; justify-content:center; width:56px; height:56px; border-radius:14px; background:var(--pc-color-primary-subtle); color:var(--pc-color-primary); box-shadow:0 4px 14px rgba(var(--pc-color-primary-rgb),0.25);';
      iconWrap.innerHTML = '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>';
      uploadForm.insertBefore(iconWrap, uploadForm.firstChild);
    }

    // Nombre del archivo seleccionado
    var fileNameLabel = document.createElement('div');
    fileNameLabel.className = 'pc-selected-filename';
    fileNameLabel.style.cssText = 'margin:12px 0; font-size:13px; font-weight:600; color:var(--pc-color-primary); display:none;';
    fileInput.parentNode.insertBefore(fileNameLabel, fileInput.nextSibling);

    fileInput.addEventListener('change', function() {
      if (fileInput.files && fileInput.files.length > 0) {
        var file = fileInput.files[0];
        fileNameLabel.textContent = '📄 Archivo seleccionado: ' + file.name + ' (' + (file.size / 1024).toFixed(1) + ' KB)';
        fileNameLabel.style.display = 'block';
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.style.opacity = '1';
          submitBtn.style.pointerEvents = 'all';
        }
      } else {
        fileNameLabel.style.display = 'none';
      }
    });

    // Soporte Drag & Drop
    ['dragenter', 'dragover'].forEach(function(eventName) {
      uploadForm.addEventListener(eventName, function(e) {
        e.preventDefault();
        e.stopPropagation();
        uploadForm.classList.add('pc-dragover');
      }, false);
    });

    ['dragleave', 'drop'].forEach(function(eventName) {
      uploadForm.addEventListener(eventName, function(e) {
        e.preventDefault();
        e.stopPropagation();
        uploadForm.classList.remove('pc-dragover');
      }, false);
    });

    uploadForm.addEventListener('drop', function(e) {
      var dt = e.dataTransfer;
      if (dt && dt.files && dt.files.length > 0) {
        fileInput.files = dt.files;
        var changeEv = new Event('change');
        fileInput.dispatchEvent(changeEv);
      }
    });
  }

  /**
   * 9. Transformación SaaS de la Pantalla de Plugins (plugins.php)
   */
  function initPluginsSaaSScreen() {
    var pluginTable = document.querySelector('table.plugins');
    if (!pluginTable) return;

    var rows = pluginTable.querySelectorAll('tbody tr[data-slug], tbody tr.active, tbody tr.inactive');
    rows.forEach(function(row) {
      var titleCell = row.querySelector('.plugin-title');
      if (!titleCell) return;

      var strong = titleCell.querySelector('strong');
      var name = strong ? strong.textContent.trim() : 'Plugin';
      var initial = name.charAt(0).toUpperCase();

      // Inyectar avatar de app moderno con gradiente si no existe
      if (!titleCell.querySelector('.pc-plugin-avatar')) {
        var avatar = document.createElement('div');
        avatar.className = 'pc-plugin-avatar';
        avatar.style.cssText = 'float:left; width:38px; height:38px; border-radius:10px; background:linear-gradient(135deg, var(--pc-color-primary) 0%, var(--pc-color-accent) 100%); display:flex; align-items:center; justify-content:center; color:#ffffff; font-weight:800; font-size:15px; margin-right:12px; flex-shrink:0; box-shadow:0 2px 6px rgba(var(--pc-color-primary-rgb),0.25);';
        avatar.textContent = initial;
        titleCell.insertBefore(avatar, titleCell.firstChild);
      }

      // Inyectar Status Badge (Activo / Inactivo)
      var isActive = row.classList.contains('active');
      if (!titleCell.querySelector('.pc-plugin-status-badge')) {
        var badge = document.createElement('span');
        badge.className = 'pc-plugin-status-badge';
        if (isActive) {
          badge.style.cssText = 'display:inline-flex; align-items:center; gap:5px; font-size:10px; font-weight:700; padding:2px 8px; border-radius:12px; background:rgba(16,185,129,0.12); color:#10b981; text-transform:uppercase; letter-spacing:0.4px; margin-left:8px; vertical-align:middle;';
          badge.innerHTML = '<span style="width:6px; height:6px; border-radius:50%; background:#10b981; display:inline-block;"></span> Activo';
        } else {
          badge.style.cssText = 'display:inline-flex; align-items:center; gap:5px; font-size:10px; font-weight:700; padding:2px 8px; border-radius:12px; background:rgba(148,163,184,0.15); color:var(--pc-text-muted); text-transform:uppercase; letter-spacing:0.4px; margin-left:8px; vertical-align:middle;';
          badge.innerHTML = '<span style="width:6px; height:6px; border-radius:50%; background:#94a3b8; display:inline-block;"></span> Inactivo';
        }
        if (strong) strong.appendChild(badge);
      }

      // Limpiar barras | en enlaces de acción
      var rowActions = row.querySelector('.row-actions');
      if (rowActions) {
        rowActions.childNodes.forEach(function(node) {
          if (node.nodeType === 3 && node.textContent.indexOf('|') !== -1) {
            node.textContent = node.textContent.replace(/\|/g, '');
          }
        });
      }
    });
  }

})();

