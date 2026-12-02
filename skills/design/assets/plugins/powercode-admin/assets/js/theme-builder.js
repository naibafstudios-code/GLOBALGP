/**
 * POWERCode Admin - Theme Builder & Roles Settings JS
 *
 * @package POWERCode_Admin
 * @version 3.0.0
 */

document.addEventListener('DOMContentLoaded', function() {
  'use strict';

  // 1. Navegación entre Pestañas Principales
  var tabs = document.querySelectorAll('.powercode-tab-btn');
  var tabContents = document.querySelectorAll('.powercode-tab-content');

  tabs.forEach(function(tab) {
    tab.addEventListener('click', function() {
      var target = tab.getAttribute('data-tab');
      tabs.forEach(function(t) { t.classList.remove('active'); });
      tabContents.forEach(function(tc) { tc.classList.remove('active'); });

      tab.classList.add('active');
      var activeContent = document.getElementById('tab-' + target);
      if (activeContent) activeContent.classList.add('active');
    });
  });

  // 2. Presets Corporativos (Clic para aplicar de inmediato)
  var presetCards = document.querySelectorAll('.powercode-preset-card');
  presetCards.forEach(function(card) {
    card.addEventListener('click', function() {
      var presetKey = card.getAttribute('data-preset');
      if (!presetKey || !window.powerCodeBuilder) return;

      var fd = new FormData();
      fd.append('action', 'powercode_apply_preset');
      fd.append('preset', presetKey);
      fd.append('nonce', window.powerCodeBuilder.nonce);

      card.style.opacity = '0.6';
      fetch(window.powerCodeBuilder.ajaxUrl, { method: 'POST', body: fd })
        .then(function(res) { return res.json(); })
        .then(function(data) {
          card.style.opacity = '1';
          if (data.success) {
            window.PowerCodeToast('Preset aplicado: ' + data.data.preset.name, 'success');
            setTimeout(function() { window.location.reload(); }, 600);
          } else {
            window.PowerCodeToast(data.data.message || 'Error al aplicar preset', 'danger');
          }
        })
        .catch(function() {
          card.style.opacity = '1';
          window.PowerCodeToast('Error de conexión', 'danger');
        });
    });
  });

  // 3. Sincronización de Color Pickers con Campos Hexadecimales
  document.querySelectorAll('.powercode-color-field-wrap').forEach(function(wrap) {
    var picker = wrap.querySelector('input[type="color"]');
    var hexIn  = wrap.querySelector('.powercode-hex-input');
    if (!picker || !hexIn) return;

    picker.addEventListener('input', function() {
      hexIn.value = picker.value;
    });

    hexIn.addEventListener('change', function() {
      if (/^#[0-9a-f]{6}$/i.test(hexIn.value)) {
        picker.value = hexIn.value;
      }
    });
  });

  // 4. Slider de Radio de Bordes
  var radiusSlider = document.getElementById('powercode-radius-slider');
  var radiusVal    = document.getElementById('powercode-radius-val');
  if (radiusSlider && radiusVal) {
    radiusSlider.addEventListener('input', function() {
      radiusVal.textContent = radiusSlider.value + 'px';
    });
  }

  // 5. Exportar Tema como JSON
  var exportBtn = document.getElementById('powercode-export-theme-btn');
  if (exportBtn && window.powerCodeBuilder) {
    exportBtn.addEventListener('click', function() {
      var fd = new FormData();
      fd.append('action', 'powercode_export_theme');
      fd.append('nonce', window.powerCodeBuilder.nonce);

      fetch(window.powerCodeBuilder.ajaxUrl, { method: 'POST', body: fd })
        .then(function(res) { return res.json(); })
        .then(function(data) {
          if (data.success && data.data.theme) {
            var str = "data:text/json;charset=utf-8," + encodeURIComponent(JSON.stringify(data.data.theme, null, 2));
            var downloadAnchor = document.createElement('a');
            downloadAnchor.setAttribute("href", str);
            downloadAnchor.setAttribute("download", "powercode-theme-export.json");
            document.body.appendChild(downloadAnchor);
            downloadAnchor.click();
            downloadAnchor.remove();
            window.PowerCodeToast('Tema exportado correctamente', 'success');
          }
        });
    });
  }

  // 6. Importar Tema desde JSON
  var importInput = document.getElementById('powercode-import-input');
  if (importInput && window.powerCodeBuilder) {
    importInput.addEventListener('change', function(e) {
      var file = e.target.files[0];
      if (!file) return;

      var reader = new FileReader();
      reader.onload = function(evt) {
        var jsonText = evt.target.result;
        var fd = new FormData();
        fd.append('action', 'powercode_import_theme');
        fd.append('theme_json', jsonText);
        fd.append('nonce', window.powerCodeBuilder.nonce);

        fetch(window.powerCodeBuilder.ajaxUrl, { method: 'POST', body: fd })
          .then(function(res) { return res.json(); })
          .then(function(data) {
            if (data.success) {
              window.PowerCodeToast('Tema importado con éxito', 'success');
              setTimeout(function() { window.location.reload(); }, 600);
            } else {
              window.PowerCodeToast(data.data.message || 'Error al importar JSON', 'danger');
            }
          });
      };
      reader.readAsText(file);
    });
  }

  // 7. Roles & Permisos: Cambio de Rol y Guardado AJAX
  var roleTabs = document.querySelectorAll('.powercode-role-tab');
  var rolePanels = document.querySelectorAll('.powercode-role-panel');

  roleTabs.forEach(function(rTab) {
    rTab.addEventListener('click', function() {
      var r = rTab.getAttribute('data-role');
      roleTabs.forEach(function(t) { t.classList.remove('active'); });
      rolePanels.forEach(function(p) { p.classList.remove('active'); });

      rTab.classList.add('active');
      var targetPanel = document.getElementById('role-panel-' + r);
      if (targetPanel) targetPanel.classList.add('active');
    });
  });

  var saveRolesBtn = document.getElementById('powercode-save-roles-btn');
  if (saveRolesBtn && window.powerCodeBuilder) {
    saveRolesBtn.addEventListener('click', function() {
      var matrix = {};
      document.querySelectorAll('.powercode-matrix-check input[type="checkbox"]').forEach(function(box) {
        var name = box.getAttribute('name'); // powercode_settings[roles_matrix][role][section][action]
        var matches = name.match(/\[roles_matrix\]\[([^\]]+)\]\[([^\]]+)\]\[([^\]]+)\]/) || name.match(/\[([^\]]+)\]\[([^\]]+)\]\[([^\]]+)\]/);
        if (matches && matches.length === 4) {
          var role = matches[1];
          var sec  = matches[2];
          var act  = matches[3];
          if (!matrix[role]) matrix[role] = {};
          if (!matrix[role][sec]) matrix[role][sec] = {};
          matrix[role][sec][act] = box.checked ? 1 : 0;
        }
      });

      var fd = new FormData();
      fd.append('action', 'powercode_save_roles_matrix');
      fd.append('matrix', JSON.stringify(matrix));
      fd.append('nonce', window.powerCodeBuilder.nonce);

      saveRolesBtn.disabled = true;
      saveRolesBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Guardando...';

      fetch(window.powerCodeBuilder.ajaxUrl, { method: 'POST', body: fd })
        .then(function(res) { return res.json(); })
        .then(function(data) {
          saveRolesBtn.disabled = false;
          saveRolesBtn.innerHTML = '<i class="fa-solid fa-floppy-disk"></i> Guardar Permisos';
          if (data.success) {
            window.PowerCodeToast(data.data.message, 'success');
          } else {
            window.PowerCodeToast(data.data.message || 'Error al guardar permisos', 'danger');
          }
        })
        .catch(function() {
          saveRolesBtn.disabled = false;
          saveRolesBtn.innerHTML = '<i class="fa-solid fa-floppy-disk"></i> Guardar Permisos';
          window.PowerCodeToast('Error de conexión', 'danger');
        });
    });
  }

  // 8. Selector de medios de WordPress para el logo
  function bindMediaUploader(btnId, inputId) {
    var btn = document.getElementById(btnId);
    var inputEl = document.getElementById(inputId);
    if (!btn || !inputEl || typeof wp === 'undefined' || !wp.media) return;

    btn.addEventListener('click', function(e) {
      e.preventDefault();
      var mediaFrame = wp.media({
        title: 'Seleccionar Logo Corporativo',
        button: { text: 'Usar este archivo' },
        multiple: false
      });
      mediaFrame.on('select', function() {
        var attachment = mediaFrame.state().get('selection').first().toJSON();
        inputEl.value = attachment.url;
      });
      mediaFrame.open();
    });
  }

  bindMediaUploader('powercode_upload_logo_btn', 'powercode_logo_url');
  bindMediaUploader('powercode_upload_login_logo_btn', 'powercode_login_logo_url');

});
