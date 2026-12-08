/**
 * POWERCode Admin - Unified Premium Admin Shell
 *
 * Drawer móvil, submenús, búsqueda de menú y cierre accesible.
 *
 * @package POWERCode_Admin
 * @version 4.0.0
 */
(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
    var body = document.body;
    var drawer = document.getElementById('pcx-as');
    var burger = document.querySelector('[data-pcx-shell-toggle]');
    var overlay = document.querySelector('.pcx-as-overlay');
    if (!drawer || !burger) {
      return;
    }

    function setOpen(open) {
      body.classList.toggle('pcx-shell-open', open);
      burger.setAttribute('aria-expanded', open ? 'true' : 'false');
      burger.setAttribute('aria-label', open ? 'Cerrar menú' : 'Abrir menú');
      if (overlay) {
        overlay.hidden = !open;
      }
      if (open) {
        var first = drawer.querySelector('.pcx-as-link');
        if (first) {
          first.focus({ preventScroll: true });
        }
      } else {
        burger.focus({ preventScroll: true });
      }
    }

    burger.addEventListener('click', function () {
      setOpen(!body.classList.contains('pcx-shell-open'));
    });

    document.querySelectorAll('[data-pcx-shell-close]').forEach(function (node) {
      node.addEventListener('click', function () {
        setOpen(false);
      });
    });

    drawer.addEventListener('click', function (event) {
      var link = event.target.closest ? event.target.closest('a') : null;
      if (link && window.matchMedia('(max-width: 960px)').matches) {
        setOpen(false);
      }
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && body.classList.contains('pcx-shell-open')) {
        setOpen(false);
      }
    });

    // Submenús: el enlace navega, el chevron solo despliega.
    drawer.querySelectorAll('[data-pcx-submenu]').forEach(function (button) {
      button.addEventListener('click', function (event) {
        event.preventDefault();
        event.stopPropagation();
        var item = button.closest('.pcx-as-item');
        var submenu = item ? item.querySelector('.pcx-as-sub') : null;
        if (!submenu) {
          return;
        }
        var isOpen = submenu.classList.toggle('is-open');
        button.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
      });
    });

    // Búsqueda local del menú (sin peticiones).
    var search = drawer.querySelector('[data-pcx-shell-search]');
    var empty = drawer.querySelector('[data-pcx-shell-empty]');
    if (search) {
      search.addEventListener('input', function () {
        var term = search.value.trim().toLowerCase();
        var visible = 0;
        drawer.querySelectorAll('[data-shell-item]').forEach(function (item) {
          var label = item.getAttribute('data-label') || '';
          var children = item.querySelectorAll('.pcx-as-sub li');
          var childMatch = false;
          children.forEach(function (child) {
            var childLabel = child.getAttribute('data-label') || '';
            var match = !term || childLabel.indexOf(term) !== -1;
            child.hidden = !match;
            if (match && term) {
              childMatch = true;
            }
          });
          var selfMatch = !term || label.indexOf(term) !== -1 || childMatch;
          item.hidden = !selfMatch;
          if (selfMatch) {
            visible++;
          }
          if (term && childMatch) {
            var submenu = item.querySelector('.pcx-as-sub');
            if (submenu) {
              submenu.classList.add('is-open');
            }
          }
        });
        if (empty) {
          empty.hidden = visible !== 0;
        }
      });
    }
  });
})();
